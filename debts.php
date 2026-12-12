<?php
require 'config.php'; require_login(); $uid = $_SESSION['uid']; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf(); $act = $_POST['act'] ?? '';
    // Жаңа қарыз қосу және деректерін тексеру
    if ($act === 'add') {
        $p = trim($_POST['person'] ?? ''); $a = (float)($_POST['amount'] ?? 0); $k = $_POST['kind'] ?? '';
        if ($p === '' || mb_strlen($p) > 80) $err = 'Атын жазыңыз';
        elseif ($a <= 0) $err = 'Соманы дұрыс енгізіңіз';
        elseif (!in_array($k, ['owe', 'lent'], true)) $err = 'Түрін таңдаңыз';
        else { $pdo->prepare('INSERT INTO debts(user_id,person,amount,kind) VALUES(?,?,?,?)')->execute([$uid, $p, $a, $k]); header('Location: debts.php'); exit; }
    } elseif ($act === 'pay') $pdo->prepare('UPDATE debts SET paid=1 WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $uid]);
    elseif ($act === 'del') $pdo->prepare('DELETE FROM debts WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $uid]);
    if (!$err) { header('Location: debts.php'); exit; }
}
// Төленбегендері жоғарыда тұрады
$s = $pdo->prepare('SELECT * FROM debts WHERE user_id=? ORDER BY paid, id DESC'); $s->execute([$uid]); $rows = $s->fetchAll();
// Төленбеген қарыздардың қосындысы: owe - мен қарыз, lent - маған қарыз
$sum = fn($k) => array_sum(array_map(fn($r) => $r['kind'] == $k && !$r['paid'] ? $r['amount'] : 0, $rows));
$title = 'Қарыздар'; include 'header.php'; ?>
<div class="two"><div class="box"><span class="note">Мен беруім керек</span><b class="neg"><?= money($sum('owe')) ?></b></div>
<div class="box"><span class="note">Маған беруі керек</span><b class="pos"><?= money($sum('lent')) ?></b></div></div>
<?php if (!$rows): ?><div class="empty"><b>Қарыз жоқ</b></div><?php endif; ?>
<?php foreach ($rows as $r): ?><div class="tx <?= $r['paid'] ? 'done' : '' ?>"><div class="ic"><?= e(mb_strtoupper(mb_substr($r['person'], 0, 1))) ?></div>
<div class="t"><b><?= e($r['person']) ?></b><span><?= $r['kind'] == 'owe' ? 'Мен беруім керек' : 'Маған беруі керек' ?></span></div>
<div class="amt <?= $r['kind'] == 'owe' ? 'neg' : 'pos' ?>"><?= money($r['amount']) ?></div>
<form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
<?php if (!$r['paid']): ?><button class="ok" name="act" value="pay">Төленді</button><?php endif; ?>
<button class="sm" name="act" value="del" onclick="return confirm('Жою керек пе?')">Жою</button></form></div><?php endforeach; ?>
<form class="form" method="post"><?= csrf_field() ?><input type="hidden" name="act" value="add"><div class="err"><?= e($err) ?></div>
<label>Кім</label><input name="person" maxlength="80" required>
<label>Сома, ₸</label><input name="amount" type="number" min="1" required>
<label>Түрі</label><select name="kind"><option value="owe">Мен қарызбын</option><option value="lent">Маған қарыз</option></select>
<button class="save">Қарыз қосу</button></form>
<?php include 'footer.php';
