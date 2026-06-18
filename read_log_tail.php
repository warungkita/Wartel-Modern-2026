<?php
$lines = file('storage/logs/laravel.log');
$error = '';
for ($i = count($lines)-1; $i >= 0; $i--) {
    if (strpos($lines[$i], 'local.ERROR:') !== false) {
        for ($j = $i; $j < min($i+20, count($lines)); $j++) {
            $error .= $lines[$j];
        }
        break;
    }
}
echo $error;
