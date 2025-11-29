<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
?>
<form method="post" action="login.php">
Usuário: <input name="usuario"><br>
Senha: <input type="password" name="senha"><br>
<button>Entrar</button>
</form>
<?php
exit;
}


$server='localhost';
$banco='ctsite';
$user='root';
$pass='';

$con = new PDO("mysql:host=$server;dbname=$banco", $user, $pass);


$cmd = "SELECT * FROM usuarios WHERE usuario = :usuario AND senha = :senha";
$sth = $con->prepare($cmd);
$sth->execute([
    'usuario' => $_POST['usuario'],
    'senha' => $_POST['senha']
]);

$dados = $sth->fetch(PDO::FETCH_ASSOC);

if ($dados) {
    echo "Login realizado com sucesso!";
} else {
    echo "Usuário ou senha inválidos!";
}
?>
