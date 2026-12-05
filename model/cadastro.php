<?php
include __DIR__ . '/../dao/usuarios.php';
$nome=$_POST["nome"];
$email=$_POST["email"];
$senha=$_POST["senha"];
if (empty($nome)|| empty($senha)|| empty($email)){
       
       echo json_encode(['mensagem'=>'campo nao preenchido']);
       }
else if(mb_strlen($senha)<6){
       echo json_encode(['mensagem'=>'senha tem que ter 6 ou mais digitos']);
}
else{
       if (filter_var($email, FILTER_VALIDATE_EMAIL)){

              $senha_hash=password_hash($senha,PASSWORD_DEFAULT);
              cadastrarUsuario($nome,$email,$senha_hash);
              session_start();

              session_regenerate_id(true);
              $email_banco=pegarEmail($email);
              $_SESSION['usuario_id'] = $email_banco['id'];
              $_SESSION['usuario_email'] = $email;
              echo json_encode(['redirect'=>'../anime-api/catalogo.html']);

              exit();
       }
       else{
              echo json_encode(['mensagem'=>'digite um email valido']);
       }
}
?>
