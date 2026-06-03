<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resgate de Animais - Alerta Silvestre</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <h1>🐾 Resgate e Adoção</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="lista_animal.php">Ver Animais</a>
            <a href="cadastro_animal.php">cadastrar_domestico</a>
            <a href="Registro_selvagem.php">alerta_silvestre</a>
            <a href="login.php">login / minha conta</a>
        </nav>
    </header>

    <main>
        <section class="conteudo-login">
            <div class="card-login" style="max-width: 600px; border-top: 5px solid #ff9800;"> 
                <h2>🚨 Alerta de Fauna Silvestre</h2>
                <p>Avistou um animal selvagem ferido, fora do seu habitat ou em situação de risco? Notifique as autoridades aqui.</p>

                <form action="salvar_alerta.php" method="POST">
                    
                    <div class="campo-grupo">
                        <label for="tipo_animal">Tipo de Animal (Se souber):</label>
                        <select name="tipo_animal" id="tipo_animal" required>
                            <option value="" disabled selected>-- Selecione o grupo --</option>
                            <option value="Ave">Ave (Ex: Coruja, Gavião, Garça)</option>
                            <option value="Reptil">Réptil (Ex: Cobra, Lagarto, Dinossauro)</option>
                            <option value="Mamifero">Mamífero (Ex: Raposa, Ouriço, Morcego)</option>
                            <option value="NaoIdentificado">Não sei identificar</option>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="localizacao">Localização / Endereço Próximo:</label>
                        <input type="text" name="localizacao" id="localizacao" placeholder="Ex: Rua Direita, próximo à mata do Parque" required>
                    </div>

                    <div class="campo-grupo">
                        <label for="urgencia">Nível de Urgência estimado:</label>
                        <select name="urgencia" id="urgencia" required>
                            <option value="Baixo">Baixo (Animal saudável apenas fora do sítio comum)</option>
                            <option value="Medio">Médio (Animal assustado ou preso em propriedade)</option>
                            <option value="Alto">Alto (Animal visivelmente ferido ou em perigo imediato)</option>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="detalhes">Descrição do Cenário:</label>
                        <input type="text" name="detalhes" id="detalhes" placeholder="Ex: A ave está com a asa partida em cima do muro..." required>
                    </div>

                    <button type="submit" class="btn-entrar" style="background-color: #e65100;">Enviar Alerta Imediato</button>
                </form>

                <div class="links-ajuda">
                    <p><a href="index.php">← Cancelar e Voltar</a></p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 - Sistema de Resgate e Adoção de Animais</p>
    </footer>

</body>
</html>
