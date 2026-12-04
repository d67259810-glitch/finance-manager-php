<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'FinTrack — Жеке қаржыны басқару жүйесі';
$incomingFlash = $_SESSION['incoming_flash'] ?? null;
unset($_SESSION['incoming_flash']);
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand">
            <span class="brand-dot"></span>
            <span>FinTrack</span>
        </a>
        <nav class="nav">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Журнал</a>
            <a href="transaction_form.php" class="<?= $currentPage === 'transaction_form.php' ? 'active' : '' ?>">+ Жазба</a>
            <a href="summary.php" class="<?= $currentPage === 'summary.php' ? 'active' : '' ?>">Қорытынды</a>
            <a href="debts.php" class="<?= $currentPage === 'debts.php' ? 'active' : '' ?>">Қарыздар</a>
            <a href="budget.php" class="<?= $currentPage === 'budget.php' ? 'active' : '' ?>">Бюджет</a>
        </nav>
    </div>
</header>

<?php if ($incomingFlash): ?>
<div id="incomingToast" class="toast-banner show" role="status">
    <div class="toast-title">Картаға түсім тіркелді</div>
    <div class="toast-amount">+<?= number_format((float)$incomingFlash['amount'], 0, '.', ' ') ?> ₸</div>
    <div class="toast-sub"><?= htmlspecialchars($incomingFlash['source'], ENT_QUOTES, 'UTF-8') ?></div>
</div>
<?php endif; ?>

<main class="main-content">
    <div class="container">