<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
?>
<h2>Nova Tarefa</h2>

<form method="post" action="tarefa_nova.php">
  Nome da tarefa: <input name="nome"><br>
  Data da tarefa: <input type="date" name="data"><br>
  <button>Cadastrar</button>
</form>

<?php
exit; 
}


$server = 'localhost';
$banco  = 'ctsite';
$user   = 'root';
$pass   = '';

$con = new PDO("mysql:host=$server;dbname=$banco", $user, $pass);

$cmd = "INSERT INTO tarefas VALUES (NULL, :nome, :data)";
$sth = $con->prepare($cmd);

$sth->execute([
    'nome' => $_POST['nome'],
    'data' => $_POST['data']
]);

echo "Tarefa cadastrada!";
