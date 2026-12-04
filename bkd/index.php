<?php

require "config.php";

$user_level = $_SESSION["user_level"] ?? '';

if (empty($user_level)) {
    require "login.php";
    exit();
}


?>
