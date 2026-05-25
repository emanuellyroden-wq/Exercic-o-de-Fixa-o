
<?php
// index.php — página principal
require_once "config.php";    // Aqui é criada a conexão $pdo
include      "cabecalho.php"; 
include_once "funcoes.php";   

// ALTERE A LINHA ABAIXO PARA PASSAR O $pdo:
$contatos = obterContatos($pdo); 

exibirTabelaContatos($contatos);
?>

<a href="editar_contato.php?id=<?= $c['id'] ?>" style="background-color:rgb(49, 7, 105); color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;">Editar</a>





<?php include __DIR__ . '/rodapé.php'; ?>
