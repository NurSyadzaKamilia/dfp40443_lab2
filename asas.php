<?php 
const LULUS = 50;                                  // pemalar | constant 
$markah  = [78, 45, 90];                           // berindeks | indexed 
$pelajar = ['nama' => 'Aisyah', 'aktif' => true];  // bersekutu | associative 
 var_dump('5' == 5);     // true: nilai sahaja | value only 
 var_dump('5' === 5);    // false: nilai dan jenis | value and type 
 echo "<h1>Keputusan {$pelajar['nama']}</h1>"; 
 foreach ($markah as $i => $m) { 
    $gred = $m >= LULUS ? 'Lulus' : 'Gagal';     
    echo 'Ujian ' . ($i + 1) . ": $m ($gred)<br>"; 
} 
 
