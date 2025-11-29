<?php
session_start();

$id = $_SESSION['id'] ?? null;

if ($id === null) {
    echo "Você precisa estar logado.";
    exit;
}

$server = 'localhost';
$banco  = 'ctsite';
$user   = 'root';
$pass   = '';

$con = new PDO("mysql:host=$server;dbname=$banco", $user, $pass);

$hoje = date("Y-m-d");

$cmd = "SELECT * FROM tarefas WHERE data = :d AND id_usuario = :id";
$sth = $con->prepare($cmd);
$sth->execute([
    'd' => $hoje,
    'id' => $id
]);

$tarefas = $sth->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Tarefas de hoje ($hoje)</h2>";

if (count($tarefas) == 0) {
    echo "Nenhuma tarefa para hoje.";
    exit;
}

foreach($tarefas as $t) {
    echo "<p>{$t['nome']} - {$t['data']}</p>";
}
