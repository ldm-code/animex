
<?php

include  __DIR__ . "/../dao/usuarios.php";
$email = $_POST["email"];
$senha = $_POST["senha"];

$email_banco = pegarEmail($email);

if ($email_banco === false) {

    echo json_encode(['mensagem'=>'Email não cadastrado']);

} else {

    $senha_banco = pegarSenha($email);

    if ($senha_banco !== false && password_verify($senha, $senha_banco)) {
        session_start();

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $email_banco['id'];
        $_SESSION['usuario_email'] = $email;
        echo json_encode(['redirect'=>'../anime-api/catalogo.html']);
        exit();

    } else {

        echo json_encode(['mensagem'=>'Senha incorreta']);

    }
}
?>
