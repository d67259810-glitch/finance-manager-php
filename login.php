<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Форма өз сайтымыздан келгенін тексеру
    check_csrf();
    // Email бойынша пайдаланушыны іздеу (prepared statement, SQL-инъекциядан қорғау)
    $s = $pdo->prepare('SELECT id,password_hash FROM users WHERE email=?'); $s->execute([trim($_POST['email'] ?? '')]);
    $u = $s->fetch();
    // Енгізілген парольді дерекқордағы хэшпен салыстыру
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        // Сессия ID-ін жаңарту: сессияны ұрлаудан қорғау
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id']; $_SESSION['pin_ok'] = false;
        header('Location: pin.php'); exit;
    }
    // Қай өріс қате екенін әдейі айтпаймыз
    $err = 'Email немесе пароль қате';
}
$public = true; $title = 'Кіру'; include 'header.php'; ?>
<h1 style="margin:20px 0 4px">FinTrack</h1><p class="note">Қайта оралуыңызбен</p>
<form class="form" method="post"><?= csrf_field() ?>
<div class="err"><?= e($err) ?></div>
<label>Email</label><input type="email" name="email" required>
<label>Пароль</label><input type="password" name="password" required>
<button class="save">Кіру</button></form>
<p class="note" style="text-align:center;margin-top:14px">Аккаунт жоқ па? <a href="register.php">Тіркелу</a></p>
<?php include 'footer.php';
