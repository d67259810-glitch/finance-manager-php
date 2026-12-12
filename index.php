<?php
// Тек кірген пайдаланушыға ашық
require 'config.php'; require_login(); $uid = $_SESSION['uid'];
$m = cur_month(); $y = (int)date('Y');
// Сүзгілер: санат, іздеу сөзі, сұрыптау, бет нөмірі
$cat = (int)($_GET['cat'] ?? 0); $q = trim($_GET['q'] ?? '');
$dir = ($_GET['sort'] ?? 'new') === 'old' ? 'ASC' : 'DESC';
$page = max(1, (int)($_GET['p'] ?? 1)); $per = 10;
// Сұраныс шарты: тек өз жазбалары, таңдалған ай мен жыл
$where = 'WHERE t.user_id=? AND MONTH(t.tx_date)=? AND YEAR(t.tx_date)=?'; $a = [$uid, $m, $y];
if ($cat) { $where .= ' AND t.category_id=?'; $a[] = $cat; }
if ($q !== '') { $where .= ' AND t.title LIKE ?'; $a[] = "%$q%"; }
// Пагинация: жазба санын есептеу, бір бетте 10 жазба
$s = $pdo->prepare("SELECT COUNT(*) FROM transactions t $where"); $s->execute($a);
$pages = max(1, (int)ceil($s->fetchColumn() / $per)); $page = min($page, $pages); $off = ($page - 1) * $per;
// Жазбаларды санатымен бірге алу (JOIN)
$s = $pdo->prepare("SELECT t.*,c.name cname,c.icon,c.type FROM transactions t JOIN categories c ON c.id=t.category_id
  $where ORDER BY t.tx_date $dir, t.id $dir LIMIT $per OFFSET $off");
$s->execute($a); $rows = $s->fetchAll();
// Кіріс, шығыс, жинақ қосындылары (GROUP BY)
$s = $pdo->prepare('SELECT c.type, SUM(t.amount) s FROM transactions t JOIN categories c ON c.id=t.category_id
  WHERE t.user_id=? AND MONTH(t.tx_date)=? AND YEAR(t.tx_date)=? GROUP BY c.type');
$s->execute([$uid, $m, $y]); $tot = array_column($s->fetchAll(), 's', 'type');
$inc = (float)($tot['income'] ?? 0); $sp = (float)($tot['expense'] ?? 0); $sv = (float)($tot['saving'] ?? 0);
// Бос ақша және дөңгелек диаграмманың өлшемі
$free = max(0, $inc - $sp - $sv); $all = max($inc, $sp + $sv) ?: 1; $C = 2 * M_PI * 40; $off2 = 0;
$cats = $pdo->query('SELECT id,name FROM categories ORDER BY id')->fetchAll();
$title = 'FinTrack'; $sub = MONTHS[$m - 1] . ' ' . $y; include 'header.php';
echo month_chips($m); ?>
<section class="hero"><div class="top"><div><p>Айдың қалдығы</p><div class="big"><?= money($inc - $sp - $sv) ?></div></div>
<a class="topup" href="transaction_form.php?income=1" style="text-decoration:none">+ Түсім</a></div>
<div class="ringw"><div class="ring"><svg viewBox="0 0 100 100" width="132" height="132">
<circle cx="50" cy="50" r="40" fill="none" stroke="#2E2615" stroke-width="12"/>
<?php /* Диаграмма секторларын SVG арқылы салу */ ?>
<?php foreach ([[$sp, '#F7DF98'], [$sv, '#B8801F']] as [$v, $c]): $l = $v / $all * $C; ?>
<circle cx="50" cy="50" r="40" fill="none" stroke="<?= $c ?>" stroke-width="12" stroke-dasharray="<?= $l ?> <?= $C - $l ?>" stroke-dashoffset="<?= -$off2 ?>"/>
<?php $off2 += $l; endforeach; ?></svg><b><?= round(($sp + $sv) / $all * 100) ?>%</b></div>
<div class="lg"><div><i style="background:#F7DF98"></i><span><small>Жұмсалды</small><b><?= money($sp) ?></b></span></div>
<div><i style="background:#B8801F"></i><span><small>Жинаққа</small><b><?= money($sv) ?></b></span></div>
<div><i style="background:#4A3F27"></i><span><small>Бос</small><b><?= money($free) ?></b></span></div></div></div></section>
<?php /* Іздеу және сүзу формасы (GET әдісі) */ ?>
<form class="srch" style="margin-top:14px"><input type="hidden" name="m" value="<?= $m ?>">
<input name="q" value="<?= e($q) ?>" placeholder="Іздеу">
<select name="cat"><option value="0">Барлығы</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
<select name="sort"><option value="new">Жаңасы</option><option value="old" <?= $dir == 'ASC' ? 'selected' : '' ?>>Ескісі</option></select>
<button class="sm">Сүзу</button></form>
<?php if (!$rows): ?><div class="empty"><b>Бұл айда жазбалар жоқ</b>+ батырмасын басып кіріс немесе шығыс қосыңыз</div><?php endif; ?>
<?php /* Жазбалар тізімін шығару, e() XSS-тен қорғайды */ ?>
<?php foreach ($rows as $r): ?>
<div class="tx"><div class="ic"><?= icon($r['icon']) ?></div>
<div class="t"><b><?= e($r['title']) ?></b><span><?= e($r['cname']) ?>, <?= date('d.m', strtotime($r['tx_date'])) ?></span></div>
<div style="text-align:right"><div class="amt <?= $r['type'] == 'income' ? 'pos' : '' ?>"><?= $r['type'] == 'income' ? '+' : '−' ?><?= money($r['amount']) ?></div>
<?php if ($r['type'] != 'saving'): ?><div class="row" style="justify-content:flex-end;margin-top:4px">
<a class="sm" href="transaction_form.php?id=<?= $r['id'] ?>">Өзгерту</a>
<form method="post" action="delete.php" onsubmit="return confirm('Жазбаны жою керек пе?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="sm">Жою</button></form></div><?php endif; ?></div></div>
<?php endforeach; ?>
<?php /* Беттер нөмірлері */ ?>
<?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++): ?>
<a class="c<?= $i == $page ? ' on' : '' ?>" href="?<?= e(http_build_query(array_merge($_GET, ['p' => $i]))) ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
<?php include 'footer.php';
