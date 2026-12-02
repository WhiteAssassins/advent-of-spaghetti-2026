<?php
$a=str_split(trim(file_get_contents('input.txt')));
$b='roygbv';
$p=0;
$d=0;
foreach($a as $n){
    $i=strpos($b,$n);
    $d+=($i-$p+6)%6?:6;
    $p=$i;
}
echo "Part 1: ".$d.PHP_EOL;
?>