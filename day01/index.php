<?php
$a=file('input.txt');
$b=[];
foreach($a as $n){
    $b[+$n]=($b[+$n]??0)+1;
}
arsort($b);
echo "Parte 1: ".array_product(array_keys(array_slice($b,0,3,true))).PHP_EOL;
asort($b);
echo "Parte 2: ".array_product(array_keys(array_slice($b,0,3,true))).PHP_EOL;
?>