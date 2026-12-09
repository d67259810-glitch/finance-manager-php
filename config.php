<?php
// config.php: дерекқорға қосылу, сессия және ортақ функциялар
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=fintrack;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
const MONTHS = ['Қаңтар','Ақпан','Наурыз','Сәуір','Мамыр','Маусым','Шілде','Тамыз','Қыркүйек','Қазан','Қараша','Желтоқсан'];
const GOAL = 1000000;
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }          // XSS қорғанысы
function money($n) { return number_format((float)$n, 0, '', ' ') . ' ₸'; }
function icon($n) { return '<svg class="i"><use href="#i-' . e($n) . '"/></svg>'; }
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('CSRF қатесі'); }
}
function require_login() {
    if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
    if (empty($_SESSION['pin_ok'])) { header('Location: pin.php'); exit; }
}
function month_chips($m) {
    $h = '<div class="months">';
    foreach (MONTHS as $i => $n)
        $h .= '<a class="m' . ($i + 1 == $m ? ' on' : '') . '" href="?' . e(http_build_query(array_merge($_GET, ['m' => $i + 1, 'p' => 1]))) . '">' . $n . '</a>';
    return $h . '</div>';
}
function cur_month() { return min(12, max(1, (int)($_GET['m'] ?? date('n')))); }
