<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'FinTrack — Журнал және Виртуалды карта';
$userId = (int)($_SESSION['user_id'] ?? 1);
$userName = $_SESSION['user_name'] ?? 'ДИАНА АХМЕТ';

// Ақша түсу симуляторын өңдеу (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['instant_deposit'])) {
    $amount = (float)($_POST['amount'] ?? 0);
    $sourceNote = trim($_POST['source_note'] ?? 'Картаға аударым');
    $txDate = date('Y-m-d');

    if ($amount > 0) {
        if ($sourceNote === '') {
            $sourceNote = 'Картаға түсім';
        }

        // Санатты табу немесе автоматты алу
        $categoryId = null;
        if (isset($pdo) && $pdo instanceof PDO) {
            $catStmt = $pdo->prepare("SELECT id FROM categories WHERE type = 'income' ORDER BY id ASC LIMIT 1");
            $catStmt->execute();
            $categoryId = $catStmt->fetchColumn() ?: null;

            $stmt = $pdo->prepare("
                INSERT INTO transactions (user_id, category_id, type, amount, note, tx_date)
                VALUES (:user_id, :category_id, 'income', :amount, :note, :tx_date)
            ");
            $stmt->execute([
                ':user_id' => $userId,
                ':category_id' => $categoryId,
                ':amount' => $amount,
                ':note' => $sourceNote,
                ':tx_date' => $txDate,
            ]);
        }

        $_SESSION['incoming_flash'] = [
            'amount' => $amount,
            'source' => $sourceNote,
        ];
        $_SESSION['card_pulse'] = true;
    }

    header('Location: index.php');
    exit;
}

// Сүзу және іздеу параметрлері
$search = trim($_GET['q'] ?? '');
$typeFilter = $_GET['type'] ?? 'all';

$transactions = [];
$totalIncome = 0.0;
$totalExpense = 0.0;

if (isset($pdo) && $pdo instanceof PDO) {
    $sumStmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income_sum,
            COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expense_sum
        FROM transactions
        WHERE user_id = :user_id
    ");
    $sumStmt->execute([':user_id' => $userId]);
    $sums = $sumStmt->fetch(PDO::FETCH_ASSOC) ?: [];
    $totalIncome = (float)($sums['income_sum'] ?? 0);
    $totalExpense = (float)($sums['expense_sum'] ?? 0);

    $sql = "
        SELECT t.id, t.type, t.amount, t.note, t.tx_date, c.name AS category_name
        FROM transactions t
        LEFT JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = :user_id
    ";
    $params = [':user_id' => $userId];

    if ($typeFilter === 'income' || $typeFilter === 'expense') {
        $sql .= " AND t.type = :type";
        $params[':type'] = $typeFilter;
    }

    if ($search !== '') {
        $sql .= " AND (t.note LIKE :q OR c.name LIKE :q)";
        $params[':q'] = '%' . $search . '%';
    }

    $sql .= " ORDER BY t.tx_date DESC, t.id DESC LIMIT 30";
    $listStmt = $pdo->prepare($sql);
    $listStmt->execute($params);
    $transactions = $listStmt->fetchAll(PDO::FETCH_ASSOC);
}

$balance = $totalIncome - $totalExpense;
$cardPulse = !empty($_SESSION['card_pulse']);
unset($_SESSION['card_pulse']);

require_once 'header.php';
?>

<div class="top-grid">
    <!-- Виртуалды ақ-қара карта -->
    <div class="bank-card <?= $cardPulse ? 'pulse' : '' ?>" id="virtualCard">
        <div class="bank-card-top">
            <span>FINTRACK BLACK</span>
            <span class="live-badge">
                <span class="live-dot"></span>
                <span>Live баланс</span>
            </span>
        </div>

        <div>
            <div class="bank-balance-label">Қолжетімді қалдық</div>
            <div class="bank-balance" id="cardBalance">
                <?= number_format($balance, 0, '.', ' ') ?> ₸
            </div>
        </div>

        <div class="bank-card-bottom">
            <span><?= htmlspecialchars(mb_strtoupper($userName, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></span>
            <span class="card-number">•••• •••• •••• 4821</span>
        </div>
    </div>

    <!-- Картаға лезде ақша түсіру симуляторы -->
    <div class="card">
        <div class="card-title">Картаға ақша түсу симуляторы</div>

        <div class="quick-presets">
            <button type="button" class="preset-btn" onclick="fillDeposit(25000, 'Kaspi аударым')">+25 000 ₸ Аударым</button>
            <button type="button" class="preset-btn" onclick="fillDeposit(47000, 'Шәкіртақы түсімі')">+47 000 ₸ Шәкіртақы</button>
            <button type="button" class="preset-btn" onclick="fillDeposit(50000, 'Жоба төлемі')">+50 000 ₸ Төлем</button>
        </div>

        <form method="POST" action="index.php" class="sim-form">
            <input type="number" name="amount" id="depositAmount" class="input" min="1" step="any" placeholder="Сома (₸)" required>
            <input type="text" name="source_note" id="depositNote" class="input" placeholder="Түсім атауы (мыс: Аударым)">
            <button type="submit" name="instant_deposit" value="1" class="btn full">
                Картаға ақша түсіру
            </button>
        </form>
    </div>
</div>

<!-- Қысқаша көрсеткіштер -->
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-label">Жалпы кіріс</div>
        <div class="stat-value">+<?= number_format($totalIncome, 0, '.', ' ') ?> ₸</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Жалпы шығыс</div>
        <div class="stat-value">-<?= number_format($totalExpense, 0, '.', ' ') ?> ₸</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Таза баланс</div>
        <div class="stat-value"><?= number_format($balance, 0, '.', ' ') ?> ₸</div>
    </div>
</div>

<!-- Транзакциялар журналы -->
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
        <h2 class="card-title" style="margin:0;">Операциялар журналы</h2>
        <form method="GET" action="index.php" style="display:flex; gap:8px; flex-wrap:wrap;">
            <input type="text" name="q" class="input" style="width:210px;" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Іздеу...">
            <select name="type" class="select" style="width:150px;">
                <option value="all" <?= $typeFilter === 'all' ? 'selected' : '' ?>>Барлығы</option>
                <option value="income" <?= $typeFilter === 'income' ? 'selected' : '' ?>>Кірістер</option>
                <option value="expense" <?= $typeFilter === 'expense' ? 'selected' : '' ?>>Шығыстар</option>
            </select>
            <button type="submit" class="btn btn-outline">Сүзу</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Күні</th>
                    <th>Сипаттама</th>
                    <th>Санат</th>
                    <th>Түрі</th>
                    <th style="text-align:right;">Сома</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--muted); padding:24px;">
                            Әзірге жазбалар жоқ. Жоғарыдағы панельден картаға ақша түсіріп көр!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                        <?php $isIncome = ($tx['type'] === 'income'); ?>
                        <tr>
                            <td><?= htmlspecialchars($tx['tx_date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($tx['note'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="pill-tag"><?= htmlspecialchars($tx['category_name'] ?? 'Түсім', ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= $isIncome ? 'Кіріс' : 'Шығыс' ?></td>
                            <td style="text-align:right;" class="<?= $isIncome ? 'amount-plus' : 'amount-minus' ?>">
                                <?= ($isIncome ? '+' : '-') . number_format((float)$tx['amount'], 0, '.', ' ') ?> ₸
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function fillDeposit(amount, note) {
    document.getElementById('depositAmount').value = amount;
    document.getElementById('depositNote').value = note;
}
</script>

<?php require_once 'footer.php'; ?>