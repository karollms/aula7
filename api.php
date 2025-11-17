<?php 
header("Content-Type:aplication/json");

$data = [
    'status' => 'ok',
    'hora'  => date('H:i:s'),
    'servidor' => 'local + nuvem'
];

echo json_encode($data);