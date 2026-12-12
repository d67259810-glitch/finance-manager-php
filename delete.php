<?php
require 'config.php'; require_login();
// Жою тек POST сұранысымен және CSRF тексерумен орындалады
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    // user_id шарты: басқа адамның жазбасын жоюға болмайды
    $pdo->prepare('DELETE FROM transactions WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $_SESSION['uid']]);
}
header('Location: index.php');
