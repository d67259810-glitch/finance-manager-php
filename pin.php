<?php
require 'config.php';
// Алдымен email мен пароль арқылы кіру керек
if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['uid'];
// Пайдаланушының PIN хэшін алу (бос болса PIN әлі құрылмаған)
$s = $pdo->prepare('SELECT pin_hash FROM users WHERE id=?'); $s->execute([$uid]);
$hash = $s->fetchColumn(); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $pin = $_POST['pin'] ?? '';
    // PIN дәл 4 сан болуы керек
    if (!preg_match('/^\d{4}$/', $pin)) $err = 'PIN 4 саннан тұруы керек';
    elseif ($hash) {
        // PIN дұрыс болса қосымшаға кіргізу
        if (password_verify($pin, $hash)) { $_SESSION['pin_ok'] = true; header('Location: index.php'); exit; }
        $err = 'PIN қате';
    } elseif ($pin !== ($_POST['pin2'] ?? '')) $err = 'Кодтар сәйкес емес';
    else {
        // Жаңа PIN-ді хэштеп сақтау
        $pdo->prepare('UPDATE users SET pin_hash=? WHERE id=?')->execute([password_hash($pin, PASSWORD_DEFAULT), $uid]);
        $_SESSION['pin_ok'] = true; header('Location: index.php'); exit;
    }
}
$public = true; $title = 'PIN'; include 'header.php'; ?>
<div class="lock"><?= icon('lock') ?>
<h2><?= $hash ? 'PIN-код енгізіңіз' : '4 санды PIN-код құрыңыз' ?></h2>
<form method="post"><?= csrf_field() ?>
<input name="pin" type="password" inputmode="numeric" maxlength="4" pattern="\d{4}" autofocus required>
<?php if (!$hash): ?><input name="pin2" type="password" inputmode="numeric" maxlength="4" pattern="\d{4}" placeholder="қайталаңыз" required><?php endif; ?>
<div class="err"><?= e($err) ?></div><button class="save">Жалғастыру</button></form>
<a href="logout.php" style="color:#FFE9A3">Шығу</a></div>
<?php include 'footer.php';
