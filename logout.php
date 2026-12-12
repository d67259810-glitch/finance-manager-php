<?php
require "config.php";
// Шығу: сессия деректерін толық жою
$_SESSION = [];
session_destroy();
header("Location: login.php");
