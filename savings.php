<?php
require 'config.php'; require_login(); $uid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Автожинақ баптауын сақтау
    check_csrf(); $pct = (int)($_POST['save_pct'] ?? 10);
    // Тек 5, 10, 15, 20 пайызға рұқсат
    if (in_array($pct, [5, 10, 15, 20], true))
        $pdo->prepare('UPDATE users SET auto_save=?,save_pct=? WHERE id=?')->execute([isset($_POST['auto_save']) ? 1 : 0, $pct, $uid]);
    header('Location: savings.php'); exit;
}
// Барлық уақыттағы жинақ сомасы және мақсатқа жету пайызы
$s = $pdo->prepare("SELECT COALESCE(SUM(t.amount),0) FROM transactions t JOIN categories c ON c.id=t.category_id WHERE t.user_id=? AND c.type='saving'");
$s->execute([$uid]); $tot = (float)$s->fetchColumn(); $p = min(100, $tot / GOAL * 100);
$u = $pdo->prepare('SELECT auto_save,save_pct FROM users WHERE id=?'); $u->execute([$uid]); $u = $u->fetch();
$title = 'Жинақ'; include 'header.php'; ?>
<section class="sv"><p style="font-weight:800;font-size:13px">Жинақ депозиті</p><div class="big"><?= money($tot) ?></div>
<div class="bar"><i style="width:<?= $p ?>%"></i></div><p style="font-weight:700;font-size:13px;margin-top:8px">Мақсат <?= money(GOAL) ?>, жиналды <?= round($p) ?>%</p></section>
<form class="form" method="post"><?= csrf_field() ?>
<label><input type="checkbox" name="auto_save" style="width:auto;margin-right:8px" <?= $u['auto_save'] ? 'checked' : '' ?>>Автожинақ: жалақы түскенде өзі аударылады</label>
<select name="save_pct"><?php foreach ([5, 10, 15, 20] as $v): ?><option value="<?= $v ?>" <?= $u['save_pct'] == $v ? 'selected' : '' ?>><?= $v ?>%</option><?php endforeach; ?></select>
<button class="save">Сақтау</button></form>
<?php /* 12% тек болжамды есеп, дерекқорға қосылмайды */ ?>
<p class="note" style="margin-top:12px">Жылдық 12%: айына шамамен <?= money($tot * 12 / 1200) ?> қосылады.</p>
<?php include 'footer.php';
