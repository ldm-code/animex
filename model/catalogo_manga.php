

<?php
include __DIR__ . '../../api/anilist.php';

header('Content-Type: application/json; charset=utf-8');



$nome = $_GET['q'] ?? '';

$dados = ObterDadosManga($nome);

// Verifica se ocorreu algum erro
if (isset($dados['erro'])) {

    http_response_code($dados['status'] ?? 500);

}

echo json_encode($dados);
?>