<!-- cabecalho.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Contatos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Georgia, serif; margin: 20px;background-color: #C0C0C0; }
        table { border-collapse: collapse; width: 100%; background-color:#C0C0C0;}
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color:white;color:#261157 ;}
    </style>
</head>
<body>

<p><header>Lista de Contatos</header><?php
echo '<button id="button_cadastro" onclick="window.location.href=\'cadastro_contato.php\';"> Adicionar Contato </button>';
?></p>

<p>
<button id="themeBtn">Mudar para Tema Escuro</button>
<script>
        const themeBtn = document.getElementById('themeBtn'); 
        
        themeBtn.addEventListener('click', () => { 
            document.body.classList.toggle('dark-theme');
            if (document.body.classList.contains('dark-theme')) {
                themeBtn.textContent = 'Mudar para Tema Claro';
            } else {
                themeBtn.textContent = 'Alterar Tema';
            }
        });
</script>

</p>
    

