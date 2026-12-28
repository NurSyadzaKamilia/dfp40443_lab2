<?php 
// Papar semua ralat semasa pembangunan sahaja | Show all errors during development only error_reporting(E_ALL); 
ini_set('display_errors', '1'); 
 define('APP_NAME', 'Katalog Bengkel Web'); 
 define('APP_VERSION', '1.0.0'); 
 
$workshops = [
    ['tajuk' => 'Asas HTML & CSS', 'tarikh' => '12 Jan 2026', 'yuran' => 50.00],
    ['tajuk' => 'PHP & MySQL Dinamik', 'tarikh' => '19 Jan 2026', 'yuran' => 80.00],
    ['tajuk' => 'Keselamatan Web', 'tarikh' => '26 Jan 2026', 'yuran' => 100.00],
];