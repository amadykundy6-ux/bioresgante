<?php
session_start();
include("conexao.php");

// Verifica se o utilizador está logado para saber quem está a registar o animal
if (!isset($_SESSION['usuario_id'])) {
    echo "<script>alert('Precisa fazer login para cadastrar um animal!'); window.location.href='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $conexao->real_escape_string($_POST['name']);
    $especie = $conexao->real_escape_string($_POST['especie']);
    $status = $conexao->real_escape_string($_POST['status']);
    $descricao = $conexao->real_escape_string($_POST['descricao']);
    
    // Pega o ID de quem está logado (criámos isso no validar_login.php)
    $utilizador_id = $_SESSION['usuario_id']; 

    // ---- PROCESSAMENTO DA IMAGEM ----
    $arquivo_foto = $_FILES['foto'];
    
    // Extrai a extensão da imagem (ex: jpg, png)
    $extensao = strtolower(pathinfo($arquivo_foto['name'], PATHINFO_EXTENSION));
    
    // Cria um nome único aleatório para a foto não substituir outra com o mesmo nome
    $nome_foto_unico = uniqid() . "." . $extensao;
    
    // Define a rota para onde a foto vai: pasta uploads/ + nome único
    $diretorio_destino = "uploads/" . $nome_foto_unico;

    // Move o ficheiro temporário para a pasta real 'uploads'
    if (move_uploaded_file($arquivo_foto['tmp_name'], $diretorio_destino)) {
        
        // Faz o INSERT na tabela 'animais' (Certifica-te de que a coluna 'foto' já foi criada no MySQL)
        $sql = "INSERT INTO animais (utilizador_id, nome, especie, status, descricao, foto) 
                VALUES ('$utilizador_id', '$nome', '$especie', '$status', '$descricao', '$nome_foto_unico')";
        
        if ($conexao->query($sql)) {
            echo "<script>alert('Animal anunciado com sucesso!'); window.location.href='index.php';</script>";
        } else {
            echo "Erro ao salvar no banco de dados: " . $conexao->error;
        }
        
    } else {
        echo "<script>alert('Erro ao fazer o upload da imagem. Verifique a pasta uploads!'); window.location.href='cadastro_animal.php';</script>";
    }
} else {
    header("Location: cadastro_animal.php");
    exit();
}
?>