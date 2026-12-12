<?php
require 'config.php'; require_login(); $uid = $_SESSION['uid'];
// id болса өзгерту, болмаса жаңа жазба қосу
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0); $err = '';
$t = ['title' => '', 'amount' => '', 'tx_date' => date('Y-m-d'), 'category_id' => 0];
if ($id) {
    // Тек өзіне тиесілі жазбаны ашуға болады
    $s = $pdo->prepare('SELECT * FROM transactions WHERE id=? AND user_id=?'); $s->execute([$id, $uid]);
    $t = $s->fetch(); if (!$t) { http_response_code(404); exit('Табылмады'); }
}
// Санаттар тізімі (жинақ санаты қолмен таңдалмайды)
$cats = $pdo->query("SELECT * FROM categories WHERE type<>'saving' ORDER BY type DESC, id")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $cid = (int)$_POST['category_id']; $amount = (float)str_replace(' ', '', $_POST['amount'] ?? '0');
    $date = $_POST['tx_date'] ?? ''; $title = trim($_POST['title'] ?? '');
    $c = null; foreach ($cats as $x) if ($x['id'] == $cid) $c = $x;
    $d = DateTime::createFromFormat('Y-m-d', $date);
    // Валидация: санат, сома, күн, мәтін ұзындығы
    if (!$c) $err = 'Санатты таңдаңыз';
    elseif ($amount <= 0 || $amount > 999999999) $err = 'Соманы дұрыс енгізіңіз';
    elseif (!$d || $d->format('Y-m-d') !== $date) $err = 'Күнін дұрыс таңдаңыз';
    elseif (mb_strlen($title) > 100) $err = 'Түсініктеме тым ұзын';
    else {
        if ($title === '') $title = $c['name'];
        // CRUD: өзгерту (Update)
        if ($id) $pdo->prepare('UPDATE transactions SET category_id=?,title=?,amount=?,tx_date=? WHERE id=? AND user_id=?')->execute([$cid, $title, $amount, $date, $id, $uid]);
        else {
            // CRUD: қосу (Create)
            $pdo->prepare('INSERT INTO transactions(user_id,category_id,title,amount,tx_date) VALUES(?,?,?,?,?)')->execute([$uid, $cid, $title, $amount, $date]);
            $u = $pdo->prepare('SELECT auto_save,save_pct FROM users WHERE id=?'); $u->execute([$uid]); $u = $u->fetch();
            // Автожинақ: жалақыдан таңдалған пайыз жинаққа аударылады
            if ($c['is_salary'] && $u['auto_save']) {   // жалақы түскенде жинаққа автоматты аударым
                $sc = $pdo->query("SELECT id FROM categories WHERE type='saving' LIMIT 1")->fetchColumn();
                $pdo->prepare('INSERT INTO transactions(user_id,category_id,title,amount,tx_date) VALUES(?,?,?,?,?)')
                    ->execute([$uid, $sc, 'Автожинақ ' . $u['save_pct'] . '%', round($amount * $u['save_pct'] / 100, 2), $date]);
            }
        }
        header('Location: index.php?m=' . (int)date('n', strtotime($date))); exit;
    }
    $t = ['title' => $title, 'amount' => $amount, 'tx_date' => $date, 'category_id' => $cid];
}
$title = $id ? 'Өзгерту' : 'Жаңа жазба'; include 'header.php'; ?>
<form class="form" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
<div class="err"><?= e($err) ?></div>
<label>Санат</label><select name="category_id"><?php foreach ($cats as $c): ?>
<option value="<?= $c['id'] ?>" <?= ($t['category_id'] == $c['id'] || (!$t['category_id'] && isset($_GET['income']) && $c['is_salary'])) ? 'selected' : '' ?>><?= $c['type'] == 'income' ? 'Кіріс: ' : '' ?><?= e($c['name']) ?></option><?php endforeach; ?></select>
<label>Сома, ₸</label><input name="amount" type="number" step="0.01" min="1" value="<?= e($t['amount']) ?>" required>
<label>Күні</label><input name="tx_date" type="date" value="<?= e($t['tx_date']) ?>" required>
<label>Түсініктеме</label><input name="title" maxlength="100" value="<?= e($t['title']) ?>">
<button class="save">Сақтау</button></form>
<?php include 'footer.php';
