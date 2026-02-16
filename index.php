<html>
<head>
<title>Exemplo PHP Refatorado</title>
</head>
<body>

<?php
ini_set("display_errors", 1);
header('Content-Type: text/html; charset=iso-8859-1');

echo 'Versao Atual do PHP: ' . phpversion() . '<br>';

// Coletando dados das variáveis de ambiente do container
$servername = getenv('DB_HOST') ?: "db";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "Senha123";
$database = getenv('DB_NAME') ?: "meubanco";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Criar conexão
    $link = new mysqli($servername, $username, $password, $database);

    $valor_rand2 = strtoupper(substr(bin2hex(random_bytes(4)), 1));
    $host_name = gethostname();

    // Utilizando Prepared Statement para maior segurança
    $stmt = $link->prepare("INSERT INTO dados (Nome, Sobrenome, Endereco, Cidade, Host) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $valor_rand2, $valor_rand2, $valor_rand2, $valor_rand2, $host_name);

    if ($stmt->execute()) {
      echo "Novo registro criado com sucesso pelo Host: " . $host_name;
    } else {
      echo "Erro: " . $stmt->error;
    }

    $stmt->close();
    $link->close();

} catch (mysqli_sql_exception $e) {
    echo "Falha na conexão: " . $e->getMessage();
    exit();
}
?>

</body>
</html>