<?php
require 'config.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $pdo->prepare('DELETE FROM transactions WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $_SESSION['uid']]);
}
header('Location: index.php');
