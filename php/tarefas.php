<?php
// -------------------------------------------------------------
//  Exemplo simples de gerenciamento de tarefas em PHP
//  Autor: Célio Bastian
// -------------------------------------------------------------

// Lista inicial de tarefas (simulando um banco de dados)
$tarefas = [
    "Estudar PHP",
    "Revisar SQL",
    "Praticar lógica de programação",
];

// Função para listar tarefas
function listarTarefas($lista) {
    echo "<h2>Lista de Tarefas</h2>";
    echo "<ul>";
    foreach ($lista as $tarefa) {
        echo "<li>" . htmlspecialchars($tarefa) . "</li>";
    }
    echo "</ul>";
}

// Função para adicionar tarefa
function adicionarTarefa(&$lista, $novaTarefa) {
    if (!empty($novaTarefa)) {
        $lista[] = $novaTarefa;
        echo "<p><strong>Tarefa adicionada:</strong> " . htmlspecialchars($novaTarefa) . "</p>";
    } else {
        echo "<p style='color:red;'>Digite uma tarefa válida!</p>";
    }
}

// Captura envio do formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nova = trim($_POST["tarefa"] ?? "");
    adicionarTarefa($tarefas, $nova);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Estudo PHP - Lista de Tarefas</title>
</head>
<body>

<h1>Gerenciador de Tarefas (Estudo)</h1>

<form action="" method="POST">
    <input type="text" name="tarefa" placeholder="Digite uma nova tarefa">
    <button type="submit">Adicionar</button>
</form>

<?php listarTarefas($tarefas); ?>

</body>
</html>
