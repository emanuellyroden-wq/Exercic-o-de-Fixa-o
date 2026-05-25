<?php
// cadastro_contato.php
require_once 'config.php';
include 'cabecalho.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome) || empty($email)) {
        $erro = 'Os campos Nome e E-mail são obrigatórios!';
    } else {
        $stmt = $pdo->prepare('INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)');
        
        if ($stmt->execute([$nome, $email, $telefone])) {
            header('Location: index.php');
            exit;
        } else {
            $erro = 'Erro ao cadastrar o contato no banco de dados.';
        }
    }
}
?>

<style>
    .cadastro-container {
        max-width: 500px;
        margin: 30px auto;
        padding: 25px;
        background-color: #fcfaff; 
        border: 1px solid #e1d5f5; 
        border-radius: 8px;
        font-family: Arial, sans-serif;
        box-shadow: 0 4px 6px rgba(110, 68, 255, 0.05);
    }

    .cadastro-container h2 {
        color: #4a148c; 
        margin-bottom: 20px;
        border-bottom: 2px solid #7b1fa2; 
        padding-bottom: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        color: #6a1b9a; 
        margin-bottom: 5px;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #b39ddb; 
        border-radius: 4px;
        box-sizing: border-box;
        transition: all 0.3s ease; /* Transição suave para o efeito do JS */
    }

    .btn-salvar {
        background-color: #6a1b9a; 
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background 0.3s;
    }

    .btn-salvar:hover {
        background-color: #4a148c; 
    }

    .btn-cancelar {
        color: #7b1fa2;
        text-decoration: none;
        margin-left: 15px;
        font-size: 15px;
    }

    .btn-cancelar:hover {
        text-decoration: underline;
        color: #4a148c;
    }

    .alert-erro {
        background-color: #fedeeb;
        color: #c2185b;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 4px solid #d81b60;
    }
</style>

<div class="cadastro-container">
    <h2>Cadastrar Novo Contato</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert-erro">
            <?php echo $erro; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome" placeholder="Digite o nome completo" required>
        </div>

        <div class="form-group">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" placeholder="exemplo@email.com" required>
        </div>

        <div class="form-group">
            <label for="telefone">Telefone</label>
            <input type="text" id="telefone" name="telefone" placeholder="(00) 00000-0000" maxlength="15">
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" class="btn-salvar">Salvar Contato</button>
            <a href="index.php" class="btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Efeito visual nos inputs usando manipulação de estilos via JS
        const inputs = document.querySelectorAll(".form-group input");

        inputs.forEach(input => {
            // Quando o usuário clica no campo (Focus)
            input.addEventListener("focus", function() {
                this.style.borderColor = "#7b1fa2";
                this.style.boxShadow = "0 0 8px rgba(123, 31, 162, 0.4)";
                this.style.backgroundColor = "#fff";
            });

            // Quando o usuário sai do campo (Blur)
            input.addEventListener("blur", function() {
                this.style.borderColor = "#b39ddb";
                this.style.boxShadow = "none";
            });
        });

        // 2. Máscara de Telefone Inteligente em tempo de execução
        const campoTelefone = document.getElementById("telefone");
        
        campoTelefone.addEventListener("input", function(e) {
            let num = e.target.value.replace(/\D/g, ""); // Remove tudo que não for número
            let f = "";

            if (num.length > 0) {
                f += "(" + num.substring(0, 2);
            }
            if (num.length > 2) {
                f += ") " + num.substring(2, 7);
            }
            if (num.length > 7) {
                f += "-" + num.substring(7, 11);
            }
            
            e.target.value = f;
        });
    });
</script>