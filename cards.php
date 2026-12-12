<?php
require 'config.php'; require_login(); $uid = $_SESSION['uid']; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    // Картаны жою (тек өзінікін)
    if (($_POST['act'] ?? '') === 'del') $pdo->prepare('DELETE FROM cards WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $uid]);
    else {
        // Форма деректерін алу және бос орындарды кесу
        $b = trim($_POST['bank'] ?? ''); $l = trim($_POST['last4'] ?? ''); $h = trim($_POST['holder'] ?? '');
        if ($b === '' || $h === '' || mb_strlen($b) > 60 || mb_strlen($h) > 60) $err = 'Банк пен иесінің атын жазыңыз';
        // Қауіпсіздік: тек соңғы 4 цифр қабылданады
        elseif (!preg_match('/^\d{4}$/', $l)) $err = 'Соңғы 4 цифрды ғана енгізіңіз';
        else $pdo->prepare('INSERT INTO cards(user_id,bank,last4,holder) VALUES(?,?,?,?)')->execute([$uid, $b, $l, mb_strtoupper($h)]);
    }
    if (!$err) { header('Location: cards.php'); exit; }
}
// Пайдаланушының карталарын алу
$s = $pdo->prepare('SELECT * FROM cards WHERE user_id=? ORDER BY id'); $s->execute([$uid]); $rows = $s->fetchAll();
$title = 'Карталар'; include 'header.php'; ?>
<?php foreach ($rows as $r): ?><div class="bc"><div style="display:flex;justify-content:space-between"><span><?= e($r['bank']) ?></span>
<form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="del"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="sm" onclick="return confirm('Картаны жою керек пе?')">Жою</button></form></div>
<div><div class="no">•••• <?= e($r['last4']) ?></div><small><?= e($r['holder']) ?></small></div></div><?php endforeach; ?>
<form class="form" method="post"><?= csrf_field() ?><div class="err"><?= e($err) ?></div>
<label>Банк немесе карта атауы</label><input name="bank" maxlength="60" required>
<label>Соңғы 4 цифр</label><input name="last4" inputmode="numeric" maxlength="4" pattern="\d{4}" required>
<label>Иесінің аты</label><input name="holder" maxlength="60" required>
<button class="save">Картаны қосу</button></form>
<p class="note">Қауіпсіздік үшін толық нөмір сақталмайды.</p>
<p style="margin-top:14px"><a href="logout.php" class="sm">Аккаунттан шығу</a></p>
<?php include 'footer.php';
