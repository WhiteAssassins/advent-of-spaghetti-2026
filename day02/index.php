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

$c=array_count_values($a);
$p=0;
$d=0;
foreach($a as $n){
    for($i=6;$i>0;$i--){
        $j=($p+$i)%6;
        if($c[$b[$j]]??0){
            $c[$b[$j]]--;
            $d+=$i;
            $p=$j;
            break;
        }
    }
}
echo "Part 2: ".$d.PHP_EOL;
?>