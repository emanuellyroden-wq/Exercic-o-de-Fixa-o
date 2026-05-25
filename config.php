 
<?php
// Configurações de credenciais do banco de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agenda'); // Certifique-se de que o nome do banco criado no MySQL é 'agenda'

try {
    // Montagem do DSN (Data Source Name)
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    
    // Criação da conexão PDO com as opções solicitadas
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em caso de erro
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna os dados como array associativo
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Desativa a emulação de prepared statements (mais seguro)
    ]);

} catch (PDOException $e) {
    // Captura o erro de conexão de forma controlada
    die('Erro de conexão: ' . $e->getMessage());
}
         