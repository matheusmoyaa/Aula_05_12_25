<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Agendamentos</title>
    </head>
<body>
    
    <h2>Agendamentos</h2>
    <pre><?php echo file_get_contents(filename: "agendamento.txt"); ?></pre>
    <a class="botao-lista" href="index.php">Voltar ao formulário</a>
    <a class="botao-lista" href="salvar.php">Novo Agendamento</a>
    <div class="container-table">
    <table>
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Serviço</th>
            <th>Data</th>
            <th>Hora</th>
        </tr>
        <?php
        if(file_exists(filename: "agendamento.txt")){
            $linhas = file(filename: "agendamento.txt", flags: FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach($linhas as $linha);
            $dados = explode(separator: " | ",string: $linha);
            echo "<tr>";
            foreach($dados as $d){
                echo "<td>".trim(string: $d)."</td>";
            }
            echo "</tr>";
        
        }else{
            echo "<tr><td colspan='5'>Nenhum agendamento encontrado.</td></tr>";
        }
        ?>

    </table>
    <a class="botao-lista" href="index.php">Voltar ao formulário</a>
    </div>
    <footer>

        <p>&copy; 2025 Meu Serviço de Agendamento</p>
    </footer>
    

    </script>
</body>
</html>