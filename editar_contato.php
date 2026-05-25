<?php
// editar.php — Edição de um contato existente

require_once 'config.php';

// CORREÇÃO: O correto é $_GET e não $__GET
$id = $_GET['id'] ?? 0;

// CORREÇÃO: Faltava o ponto e vírgula (;) no final da linha do prepare
$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
// CORREÇÃO: Passar a variável $id (sem aspas simples), caso contrário o PHP buscaria o texto '$id' literal
$stmt->execute([$id]);
// CORREÇÃO: Sintaxe correta de atribuição é $contato = ...
$contato = $stmt->fetch();

if (!$contato) {
    die('Contato não encontrado!');
}

// CORREÇÃO: O correto é $_SERVER e $_POST (com apenas um underline)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // CORREÇÃO: Faltava o ponto e vírgula (;) no prepare e ajustado o nome da tabela para 'contatos' (no plural)
    $update = $pdo->prepare("UPDATE contatos SET nome=?, email=?, telefone=? WHERE id=?");
    $update->execute([$nome, $email, $telefone, $id]);

    // CORREÇÃO: Faltava o ponto e vírgula (;) no header
    header('Location: index.php');
    exit;
}

/* Aqui eu incluo outro arquivo no sistema */
include 'cabecalho.php';
?>

<h2>Editar Contato</h2>

<form method="POST">
    <label for="nome">Nome:</label><br>
    <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($contato['nome'] ?? '') ?>" required><br><br>

    <label for="email">E-mail:</label><br>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($contato['email'] ?? '') ?>" required><br><br>

    <label for="telefone">Telefone:</label><br>
    <input type="text" name="telefone" id="telefone" value="<?= htmlspecialchars($contato['telefone'] ?? '') ?>"><br><br>

    <button type="submit">Salvar Alterações</button>
    <a href="index.php" style="margin-left: 10px;">Cancelar</a>
</form>

</body>
</html>