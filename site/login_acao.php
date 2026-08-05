<?php
    header("Content-type: text/html;charset=utf-8");
 
    // Trazer as variaveis do form
    $email = $_POST['email'];
    $senha = $_POST['senha'];
 
    echo $email."<br>";
    echo $senha. "<br>";
 
    // Chamado a conexão com o banco
    include_once("connect.php");
 
    // Criando uma variavel que vai conter o comando mySQL para inserir registros
    $sql = "SELECT `id`, `nome`, `email`, `senha`, `telefone`, `cpf`, `dataNascimento`, `genero`, `dataCadastro`, `status` FROM `usuarios` WHERE email = '$email' AND senha = '$senha'";
 
    echo $sql;
 
    $result = mysqli_query($link,$sql);
    foreach ($result as $value) {
        $id = $value['id'];
        $nome = $value['nome'];
    }
 
    if ($id>0) {
        session_start();
        $_SESSION['nome'] = $nome;
        $_SESSION['logado'] = true;
        $_SESSION['id'] = $id;
        echo "Usuário autenticado! Redirecionamento para a Home!<br>";
        var_dump($_SESSION);
        echo '<meta http-equiv="refresh" content="3; url=http://localhost/miho/site/index.php">';
    } else {
        echo "Usuário ou senha incorretos, tente novamente!";
        echo '<meta http-equiv="refresh" content="3; url=http://localhost/miho/site/form_login.php?logado=error">';
    }
?>