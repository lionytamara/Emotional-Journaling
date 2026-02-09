<?php

// ambil url
$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// lokasi folder public
$public = __DIR__ . "/public";

// file yang diminta browser
$file = $public . $uri;

/*
 |-----------------------------------------
 | Kalau file / asset ada → kirim langsung
 |-----------------------------------------
*/
if ($uri !== "/" && file_exists($file) && !is_dir($file)) {
    return false; // biar PHP server melayani file css/js/image
}

/*
 |-----------------------------------------
 | Default halaman utama
 |-----------------------------------------
*/
require $public . "/login.html";
