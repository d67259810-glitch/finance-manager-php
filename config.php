<?php
// config.php: дерекқорға қосылу, сессия және ортақ функциялар
// Сессияны бастау: кірген пайдаланушыны есте сақтайды
session_start();
// PDO арқылы MySQL дерекқорына қосылу
$pdo = new PDO('mysql:host=sql304.infinityfree.com;dbname=if0_43655737_fintrack;charset=utf8mb4', 'if0_43655737', 'Diana2026', [
    // Қате болса exception шығарады
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    // Нәтиже баған атауы бар массив болып келеді
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
const MONTHS = ['Қаңтар','Ақпан','Наурыз','Сәуір','Мамыр','Маусым','Шілде','Тамыз','Қыркүйек','Қазан','Қараша','Желтоқсан'];
const GOAL = 1000000;
// XSS-тен қорғау: HTML таңбаларын қауіпсіз түрге айналдырады
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }          // XSS қорғанысы
// Соманы әдемі форматтау: 450 000 ₸
function money($n) { return number_format((float)$n, 0, '', ' ') . ' ₸'; }
function icon($n) { return '<svg class="i"><use href="#i-' . e($n) . '"/></svg>'; }
// CSRF-токен: формаға жасырын кездейсоқ код қосады
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
// Формадан келген токенді сессиядағымен салыстырады
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('CSRF қатесі'); }
}
// Бетті қорғау: алдымен кіру, содан кейін PIN тексеріледі
function require_login() {
    if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; }
    if (empty($_SESSION['pin_ok'])) { header('Location: pin.php'); exit; }
}
// Ай таңдау түймелері
function month_chips($m) {
    $h = '<div class="months">';
    foreach (MONTHS as $i => $n)
        $h .= '<a class="m' . ($i + 1 == $m ? ' on' : '') . '" href="?' . e(http_build_query(array_merge($_GET, ['m' => $i + 1, 'p' => 1]))) . '">' . $n . '</a>';
    return $h . '</div>';
}
// Таңдалған ай (1-12), берілмесе ағымдағы ай
function cur_month() { return min(12, max(1, (int)($_GET['m'] ?? date('n')))); }