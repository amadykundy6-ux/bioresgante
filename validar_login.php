<?php
// 1. Inicia a sessão para que o PHP se lembre que o utilizador está logado nas outras páginas
session_start();

// 2. Inclui a nossa ponte com o banco de dados
include("conexao.php");

// 3. Verifica se o formulário de login foi enviado corretamente via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pega os dados enviados pelo formulário e protege contra códigos maliciosos (SQL Injection)
    $perfil = $conexao->real_escape_string($_POST['perfil']);
    $email = $conexao->real_escape_string($_POST['email']);
    $senha = $_POST['senha']; // A senha digitada pelo utilizador

    // 4. Monta a consulta SQL para procurar o utilizador no banco de dados
    // Procura por alguém com o mesmo e-mail E o mesmo perfil selecionado
    $sql = "SELECT * FROM utilizadores WHERE email = '$email' AND perfil = '$perfil'";
    $resultado = $conexao->query($sql);

    // 5. Verifica se encontrou exatamente 1 utilizador
    if ($resultado->num_rows == 1) {
        $utilizador = $resultado->fetch_assoc();

        // 6. Verifica se a senha coincide (Como inserimos texto puro '123456', comparamos direto)
        if ($senha === $utilizador['senha']) {
            
            // Guarda as informações do utilizador na Sessão do servidor
            $_SESSION['usuario_id'] = $utilizador['id'];
            $_SESSION['usuario_nome'] = $utilizador['nome'];
            $_SESSION['usuario_perfil'] = $utilizador['perfil'];

            // Login com sucesso! Redireciona o utilizador para a página principal (Home)
            header("Location: index.php");
            exit();

        } else {
            // Se a senha estiver errada
            echo "<script>alert('Senha incorreta!'); window.location.href='login.php';</script>";
        }
    } else {
        // Se o e-mail ou o perfil não existirem no banco
        echo "<script>alert('Utilizador não encontrado ou perfil incorreto!'); window.location.href='login.php';</script>";
    }
} else {
    // Se tentarem aceder a este arquivo direto pela URL, manda de volta para o login
    header("Location: login.php");
    exit();
}
?>
