<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Agendamento de horário</h2>
        <form action="salvar.php" method="post">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required><br><br>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" required><br><br>

            <label for="servico">Serviço:</label>
            <select type="text" name="servico" required><br><br>

                <option value="">Serviço:</option>
                <option>Corte</option>">
                <option>Barba</option>
                <option>Corte e Barba</option>
                <option>Só maquina</option>
                <option>Platinado</option>

            </select><br><br>

                <label for="data">Data:</label>
                <input type="date" id="data" name="data" required><br><br>

                <label for="hora">Hora:</label>
                <input type="time" id="hora" name="hora" required><br><br>
                <button type="submit">Agendar</button>


        </form>

        <a class="botao-lista" href="listar.php">Ver agendamentos</a>
    </div>
</body>

</html>