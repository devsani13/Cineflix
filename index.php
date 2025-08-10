<?php
    require "connect.php";

    // Trata requisições POST (adição, votos)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Adiciona filme ou série
        if (isset($_POST['tipo'], $_POST['titulo'], $_POST['descricao'], $_POST['genero'], $_POST['imagem'])) {
            // Pega dados do formulário
            $titulo = $_POST['titulo'];
            $descricao = $_POST['descricao'];
            $genero = $_POST['genero'];
            $imagem = $_POST['imagem'];
            $tipo = $_POST['tipo'];

            // Insere no banco conforme o tipo
            if ($tipo === 'filmes') {
                $sql = "INSERT INTO filmes (titulo, descricao, genero, imagem, gostei, naoGostei) VALUES ('$titulo', '$descricao', '$genero', '$imagem', 0, 0)";
            } else {
                $sql = "INSERT INTO series (titulo, descricao, genero, imagem, gostei, naoGostei) VALUES ('$titulo', '$descricao', '$genero', '$imagem', 0, 0)";
            }
            // Retorna mensagem de sucesso ou erro
            if (mysqli_query($conexao, $sql)) {
                echo "Adicionado com sucesso!";
            } else {
                echo "Erro ao adicionar!";
            }
            exit;
        }

        // Voto em filme
        if (isset($_POST['filme_id'], $_POST['voto'])) {
            $filme_id = intval($_POST['filme_id']);
            $voto = $_POST['voto'];

            // Atualiza votos no banco
            if ($voto === 'like') {
                mysqli_query($conexao, "UPDATE filmes SET gostei = gostei + 1, naoGostei = IF(naoGostei > 0, naoGostei - 1, 0) WHERE id = $filme_id");
            } elseif ($voto === 'dislike') {
                mysqli_query($conexao, "UPDATE filmes SET naoGostei = naoGostei + 1, gostei = IF(gostei > 0, gostei - 1, 0) WHERE id = $filme_id");
            }

            // Busca votos atualizados
            $result = mysqli_query($conexao, "SELECT gostei, naoGostei FROM filmes WHERE id = $filme_id");
            $row = mysqli_fetch_assoc($result);

            // Busca totais gerais
            $totalGosteiFilmes = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT SUM(gostei) AS total_gostei FROM filmes"))['total_gostei'];
            $totalNaoGosteiFilmes = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT SUM(naoGostei) AS total_nao_gostei FROM filmes"))['total_nao_gostei'];

            // Retorna dados em JSON para o JS
            echo json_encode([
                'gostei' => $row['gostei'],
                'naoGostei' => $row['naoGostei'],
                'totalGosteiFilmes' => $totalGosteiFilmes,
                'totalNaoGosteiFilmes' => $totalNaoGosteiFilmes
            ]);
            exit;
        }

        // Voto em série (igual ao de filme, mas para séries)
        if (isset($_POST['serie_id'], $_POST['voto'])) {
            $serie_id = intval($_POST['serie_id']);
            $voto = $_POST['voto'];

            if ($voto === 'like') {
                mysqli_query($conexao, "UPDATE series SET gostei = gostei + 1, naoGostei = IF(naoGostei > 0, naoGostei - 1, 0) WHERE id = $serie_id");
            } elseif ($voto === 'dislike') {
                mysqli_query($conexao, "UPDATE series SET naoGostei = naoGostei + 1, gostei = IF(gostei > 0, gostei - 1, 0) WHERE id = $serie_id");
            }

            $result = mysqli_query($conexao, "SELECT gostei, naoGostei FROM series WHERE id = $serie_id");
            $row = mysqli_fetch_assoc($result);

            $totalGosteiSeries = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT SUM(gostei) AS total_gostei FROM series"))['total_gostei'];
            $totalNaoGosteiSeries = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT SUM(naoGostei) AS total_nao_gostei FROM series"))['total_nao_gostei'];

            echo json_encode([
                'gostei' => $row['gostei'],
                'naoGostei' => $row['naoGostei'],
                'totalGosteiSeries' => $totalGosteiSeries,
                'totalNaoGosteiSeries' => $totalNaoGosteiSeries
            ]);
            exit;
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Cineflix</title>
</head>
<body>
    <div id="menu">
        <div id="opcoes">
            <div id="menufilmes">
                <p>Filmes</p>
            </div>
            <div id="menuseries">
                <p>Séries</p>
            </div>
        </div>
        <div id="contadoresGerais">
            <div id="contadoresFilmes" style="display: flex;">
                <p id="contagemGosteiFilmes">
                    <?php 
                        $query = "SELECT SUM(gostei) AS total_gostei FROM filmes";
                        $result = mysqli_query($conexao, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo "Total de 'Gostei' em Filmes: " . ($row['total_gostei'] !== null ? $row['total_gostei'] : 0);
                    ?>
                </p>
                <p id="contagemNaoGosteiFilmes">
                    <?php 
                        $query = "SELECT SUM(naoGostei) AS total_nao_gostei FROM filmes";
                        $result = mysqli_query($conexao, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo "Total de 'Não Gostei' em Filmes: " . ($row['total_nao_gostei'] !== null ? $row['total_nao_gostei'] : 0);
                    ?>
                </p>
            </div>
            <div id="contadoresSeries" style="display: none;">
                <p id="contagemGosteiSeries">
                    <?php 
                        $query = "SELECT SUM(gostei) AS total_gostei FROM series";
                        $result = mysqli_query($conexao, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo "Total de 'Gostei' em Séries: " . ($row['total_gostei'] !== null ? $row['total_gostei'] : 0);
                    ?>
                </p>
                <p id="contagemNaoGosteiSeries">
                    <?php 
                        $query = "SELECT SUM(naoGostei) AS total_nao_gostei FROM series";
                        $result = mysqli_query($conexao, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo "Total de 'Não Gostei' em Séries: " . ($row['total_nao_gostei'] !== null ? $row['total_nao_gostei'] : 0);
                    ?>
                </p>
            </div>
        </div>
    </div>

    <article>
        <section id="filmes" style="display: flex;">
                <?php
                    $query = "SELECT * FROM filmes";
                    $result = mysqli_query($conexao, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='filme'>";
                        echo "<img class='imagem' src='" . $row['imagem'] . "' alt='" . $row['titulo'] . "'>";
                        echo "<div class='infos'>";
                        echo "<h2>" . $row['titulo'] . "</h2>";
                        echo "<p>" . $row['descricao'] . "</p>";
                        echo "</div>";
                        echo "<div class='rodape'>";
                        echo "<div id='gostei'>";
                        echo "<button class='bgostei' data-filme-id='" . $row['id'] . "'></button>";
                        echo "<p class='gostei-count' data-filme-id='" . $row['id'] . "'>" . $row['gostei'] . "</p>";
                        echo "</div>";
                        echo "<p>" . $row['genero'] . "</p>";
                        echo "<div id='naogostei'>";
                        echo "<button class='bngostei' data-filme-id='" . $row['id'] . "'></button>";
                        echo "<p class='naogostei-count' data-filme-id='" . $row['id'] . "'>" . $row['naoGostei'] . "</p>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                    }
                ?>
        </section>
        <section id="series" style="display: none;">
                <?php
                    $query = "SELECT * FROM series";
                    $result = mysqli_query($conexao, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='serie'>";
                        echo "<img class='imagem' src='" . $row['imagem'] . "' alt='" . $row['titulo'] . "'>";
                        echo "<div class='infos'>";
                        echo "<h2>" . $row['titulo'] . "</h2>";
                        echo "<p>" . $row['descricao'] . "</p>";
                        echo "</div>";
                        echo "<div class='rodape'>";
                        echo "<div id='gostei'>";
                        echo "<button class='bgostei' data-serie-id='" . $row['id'] . "'></button>";
                        echo "<p class='gostei-count' data-serie-id='" . $row['id'] . "'>" . $row['gostei'] . "</p>";
                        echo "</div>";
                        echo "<p>" . $row['genero'] . "</p>";
                        echo "<div id='naogostei'>";
                        echo "<button class='bngostei' data-serie-id='" . $row['id'] . "'></button>";
                        echo "<p class='naogostei-count' data-serie-id='" . $row['id'] . "'>" . $row['naoGostei'] . "</p>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                    }
                ?>
        </section>
    </article>

    <button id="btnAdicionar" title="Adicionar">+</button>

    <div id="popupAdicionar" class="popup-overlay" style="display: none;">
        <div class="popup-content">
            <span id="fecharPopup" class="fechar-popup">&times;</span>
            <h2 id="tituloPopup">Adicionar</h2>
            <form id="formAdicionar">
                <input type="text" name="titulo" placeholder="Título" required><br>
                <input type="text" name="descricao" placeholder="Descrição"><br>
                <input type="text" name="genero" placeholder="Gênero" required><br>
                <input type="text" name="imagem" placeholder="URL da Imagem" required><br>
                <button type="submit">Salvar</button>
            </form>
        </div>
    </div>
</body>

<script src="config.js"></script>

</html>