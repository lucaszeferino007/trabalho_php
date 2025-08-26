<?php
session_start();
// dados "corretos" do sistema
$usuario_correto="admin";
$senha_correta="1234";
$token_valido="TOKEN123";

$mensagem = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
   $usuario=$_POST["usuario"];
   $senha=$_POST["senha"];
   $token=$_POST["token"];

   if(($usuario==$usuario_correto && $senha==$senha_correta) || $token==$token_valido){
     $mensagem = "<p class='sucesso'>✅ Acesso permitido!</p>";
   }else{
     $mensagem = "<p class='erro'>❌ Acesso negado!</p>";
   }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login Simples</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 320px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 14px;
      transition: border 0.3s;
    }

    input:focus {
      border-color: #4a90e2;
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 12px;
      background: #d31111ff;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #bd3535ff;
    }

    .sucesso {
      color: green;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .erro {
      color: red;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Sistema de Cadastro</h2>

    <?php echo $mensagem; ?>

    <form method="post">
      <input type="text" name="usuario" placeholder="Usuário">
      <input type="password" name="senha" placeholder="Senha">
      <input type="text" name="token" placeholder="Token">
      <button type="submit">Entrar</button>
    </form>
  </div>

</body>
</html>
