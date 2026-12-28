<?php 
/** Tukar nombor kepada format Ringgit | Convert a number to Ringgit format */
 function formatRinggit(float $amount): string 
{     return 'RM ' . number_format($amount, 2); 
} 
