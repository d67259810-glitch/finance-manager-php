<?php /* Ортақ шапка; public беттерде (кіру, PIN) мәзір көрсетілмейді */ ?>
<?php $public = $public ?? false; $title = $title ?? 'FinTrack'; ?>
<!DOCTYPE html>
<html lang="kk"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;800&display=swap">
<link rel="stylesheet" href="style.css"></head><body>
<?php include 'sprite.inc.php'; ?>
<div class="app">
<?php if (!$public): ?>
<header><div><h1><?= e($title) ?></h1><small><?= e($sub ?? '') ?></small></div>
<div style="display:flex"><a class="ib" href="cards.php" aria-label="Карталар"><?= icon('card') ?></a><a class="ib" href="lock.php" aria-label="Құлыптау"><?= icon('lock') ?></a></div></header>
<?php endif; ?>
