<?php
session_start();
if (empty($_SESSION['usuario_id'])){
    echo json_encode(['redirect'=>'../anime-api/login.html']);
    exit();
} 
echo json_encode([
    'autenticado' => true
]);

exit();
?>