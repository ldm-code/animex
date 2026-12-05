<?php



function conexao(){

    $env = parse_ini_file(__DIR__ . '/../.env');

    if ($env === false) {
        throw new RuntimeException('Arquivo de configuração não encontrado.');
    }

    $host     = $env["DB_HOST"];
    $dbname   = $env["DB_NAME"];
    $username = $env["DB_USERNAME"];
    $password = $env["DB_PASSWORD"];
    $port     = $env["DB_PORT"];

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {

        $conn = new mysqli(
            $host,
            $username,
            $password,
            $dbname,
            (int) $port
        );

        $conn->set_charset("utf8mb4");

        return $conn;

    } catch (mysqli_sql_exception $erro) {

        error_log("Erro na conexão com o banco: " . $erro->getMessage());

        throw new RuntimeException('Não foi possível conectar ao banco de dados.');

    }

}







?>