<?php
    $mensagem =  "";
    $tipoMensagem = "";
    $host = "aws-1-sa-east-1.pooler.supabase.com";
    $port = "6543";
    $database = "postgres";
    $user = "postgres.nzunzeidirnerajjmrsx";
    $password = "yf3aURjK45ElT0ea";
try{
    $dsn = "pgsql:host=$host;port=$port;dbname=$database;sslmode=require";
    $pdo = new PDO($dsn, $user, $password);
        $mensagem="conectado com sucesso!";
        $tipomensagem="sucesso!";
    }catch(PDOException $e){
        die("erro ao conectar no supabase: ". $e->getMessage());
        $mensagem="falha ao conectar ao supabase!";
        $tipomensagem="erro!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Sistema de login</title>
</head>
<body>
    <h1>Cadastro</h1>
    <form method="post" action"">
        <label for="nome">Nome</label>
    <input type="tex" id="nome" name="nome"><br/>
    <label for="email">Email</label>
        <input type="email" id="email" name="email"><br/>
        <label for="senha">Senha</label> 
        <input type="password" id="senha" name="senha"></br>
        <label for="reptsenha">Repetir Senha</label>
        <input type="password" id="reptsenha" name="reptsenha"><br/>
        <input type="submit" value="Entrar">
        <input type="resert" value="Limpar"><br/>
        <a href="index.php">Já é de casa? Entre!</a>
    </form>
</body>
</html>
