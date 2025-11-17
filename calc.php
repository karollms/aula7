<?php 

$nu1 = ($_POST ['NU1']);
$nu2 = ($_POST ['NU2']);

$adi = $nu1 + $nu2;
$sub = $nu1 - $nu2;
$mult = $nu1 * $nu2;
$div = $nu1 / $nu2;

echo "O resultado da adição é: " . $adi."<br>";
echo "O resultado da subtração é: " . $sub."<br>";
echo "O resultado da multiplicação é: " . $mult."<br>";
echo "O resultado da divisão é: " . $div."<br>";

$data = [
    'soma' => $adi,
    'divisao' => $div,
    'multiplicacao' => $mult,
    'subtracao' => $sub
];

echo json_encode($data);