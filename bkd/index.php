<?php

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_dtbs = "lkd";

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_dtbs);

$nidn = $_SESSION["nidn"] ?? '';
$m    = $_GET["m"] ?? '';
$a    = $_GET["a"] ?? '';
 
if (empty($user_level)) {
    login();
} else {
    if ($m=='') { dashaboard(); }
    if ($m=='tambah_lkd') { input_lkd(); }
}

// fungsi menampilkan halaman login
function login() {
    
}

// fungsi menampilkan dashboard

function dashaboard() {

}

// fungsi menampilkan tambah lkd
function input_lkd() {

}


?>
