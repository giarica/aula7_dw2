<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
?>
<form method="post" action="cadastro.php">
Usuário: <input name="usuario"><br>
Senha: <input name="senha" type="password"><br>
Nome: <input name="nome"><br>
Nascimento: <input type="date" name="nasc"><br>
CEP: <input name="cep"><br>
Número: <input name="numero"><br>
<button>Cadastrar</button>
</form>
<?php
exit; 
}

$server='localhost';
$banco='ctsite';
$user='root';
$pass='';

$con = new PDO("mysql:host=$server;dbname=$banco", $user, $pass);

$cmd = "INSERT INTO usuarios VALUES 
(NULL, :usuario, :senha, :nome, :nascimento, :cep, :numero)";

$sth = $con->prepare($cmd);

$sth->execute([
  'usuario' => $_POST['usuario'],
  'senha' => $_POST['senha'],
  'nome' => $_POST['nome'],
  'nascimento' => $_POST['nasc'],
  'cep' => $_POST['cep'],
  'numero' => $_POST['numero']
]);

echo "Usuário cadastrado!";

?>
