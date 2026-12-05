<?php
include "conexao.php";
function cadastrarUsuario($nome, $email, $senha)
{
    $conn = conexao();

    $sql = "INSERT INTO usuarios (nome, email, senha)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {

        return false;
    }

    $stmt->bind_param("sss", $nome, $email, $senha);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return true;
    }

    $stmt->close();
    $conn->close();
    return false;
}


function pegarSenha($email)
{
    $conn = conexao();

    $sql = "SELECT senha FROM usuarios WHERE email = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $email);

    if (!$stmt->execute()) {
        $stmt->close();
        $conn->close();
        return false;
    }

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        $stmt->close();
        $conn->close();
        return false;
    }

    $usuario = $resultado->fetch_assoc();

    $stmt->close();
    $conn->close();

    return $usuario["senha"];
}


function pegarEmail($email)
{
    $conn = conexao();

    $sql = "SELECT email,id FROM usuarios WHERE email = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $email);

    if (!$stmt->execute()) {
        $stmt->close();
        $conn->close();
        return false;
    }

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        $stmt->close();
        $conn->close();
        return false;
    }

    $usuario = $resultado->fetch_assoc();

    $stmt->close();
    $conn->close();

    return ['email'=>$usuario["email"],'id'=>$usuario['id']];
}

?>