<?php
require "config.php";
// Құлыптау: PIN белгісін өшіріп, қайта сұрау
$_SESSION["pin_ok"] = false;
header("Location: pin.php");
