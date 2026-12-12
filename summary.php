<?php
require 'config.php'; require_login(); $m = cur_month(); $y = (int)date('Y');
// Шығыстарды санат бойынша қосып, үлкенінен бастап реттеу
$s = $pdo->prepare("SELECT c.name,c.icon,SUM(t.amount) s FROM transactions t JOIN categories c ON c.id=t.category_id
  WHERE t.user_id=? AND c.type='expense' AND MONTH(t.tx_date)=? AND YEAR(t.tx_date)=? GROUP BY c.id ORDER BY s DESC");
$s->execute([$_SESSION['uid'], $m, $y]); $rows = $s->fetchAll();
// Жалпы шығыс (пайыз үшін) және ең үлкен сома (жолақ үшін)
$all = array_sum(array_column($rows, 's')) ?: 1; $mx = $rows ? $rows[0]['s'] : 1;
$title = 'Қорытынды'; $sub = MONTHS[$m - 1] . ' ' . $y; include 'header.php'; echo month_chips($m); ?>
<?php if (!$rows): ?><div class="empty"><b>Деректер жоқ</b>Шығыс қосқан соң қорытынды осында шығады</div><?php endif; ?>
<?php /* Әр санаттың пайызы мен жолағы */ ?>
<?php foreach ($rows as $r): ?>
<div class="tx" style="display:block"><div class="row"><div class="ic"><?= icon($r['icon']) ?></div>
<div class="t"><b><?= e($r['name']) ?></b><span><?= round($r['s'] / $all * 100) ?>%</span></div><div class="amt"><?= money($r['s']) ?></div></div>
<div class="bar"><i style="width:<?= $r['s'] / $mx * 100 ?>%"></i></div></div>
<?php endforeach; include 'footer.php';
