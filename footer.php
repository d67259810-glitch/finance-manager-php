</div>
<?php /* Төменгі навигация мәзірі, ашық тұрған бет белгіленеді */ ?>
<?php if (empty($public)):
  $cur = basename($_SERVER['SCRIPT_NAME']);
  $n = fn($f, $i, $l) => '<a class="nb' . ($cur == $f ? ' on' : '') . '" href="' . $f . '">' . icon($i) . $l . '</a>'; ?>
<nav><?= $n('index.php','list','Журнал') ?><?= $n('summary.php','pie','Қорытынды') ?>
<a class="fab" href="transaction_form.php" aria-label="Жазба қосу"><?= icon('plus') ?></a>
<?= $n('debts.php','users','Қарыздар') ?><?= $n('savings.php','trend','Жинақ') ?></nav>
<?php endif; ?></body></html>
