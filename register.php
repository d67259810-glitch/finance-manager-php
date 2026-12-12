<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF тексеру
    check_csrf();
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? ''; $pass2 = $_POST['password2'] ?? '';
    // Сервер жағындағы валидация: аты, email, пароль
    if ($name === '' || mb_strlen($name) > 60) $err = 'Атыңызды жазыңыз (60 таңбаға дейін)';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Email дұрыс емес';
    elseif (strlen($pass) < 8) $err = 'Пароль кемінде 8 таңба болуы керек';
    elseif ($pass !== $pass2) $err = 'Парольдер сәйкес емес';
    else {
        // Бұл email бұрын тіркелген бе?
        $s = $pdo->prepare('SELECT id FROM users WHERE email=?'); $s->execute([$email]);
        if ($s->fetch()) $err = 'Бұл email тіркелген';
        else {
            // Жаңа пайдаланушы: пароль тек хэш түрінде сақталады
            $pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)')
                ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            // Жаңа пайдаланушының id-ін сессияға жазу
            $_SESSION['uid'] = (int)$pdo->lastInsertId(); $_SESSION['pin_ok'] = false;
            header('Location: pin.php'); exit;
        }
    }
}
$public = true; $title = 'Тіркелу'; include 'header.php'; ?>
<h1 style="margin:20px 0 4px">FinTrack</h1><p class="note">Жеке қаржыңызды бір жерде басқарыңыз</p>
<form class="form" method="post"><?= csrf_field() ?>
<div class="err"><?= e($err) ?></div>
<label>Аты</label><input name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
<label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
<label>Пароль</label><input type="password" name="password" minlength="8" required>
<label>Парольді қайталаңыз</label><input type="password" name="password2" required>
<button class="save">Тіркелу</button></form>
<p class="note" style="text-align:center;margin-top:14px">Аккаунт бар ма? <a href="login.php">Кіру</a></p>
<?php include 'footer.php';
