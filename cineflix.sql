-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 10/08/2025 às 22:42
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `cineflix`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `filmes`
--

CREATE TABLE `filmes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `genero` varchar(20) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `imagem` varchar(200) NOT NULL,
  `gostei` int(11) NOT NULL,
  `naoGostei` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `filmes`
--

INSERT INTO `filmes` (`id`, `titulo`, `genero`, `descricao`, `imagem`, `gostei`, `naoGostei`) VALUES
(1, 'Teen Beach Movie', 'Musical', 'Brady e McKenie são dois jovens surfistas que magicamente se tornam parte de um filme musical. Ao perceber que sua presença está alterando o roteiro original do filme, eles se esforçam para fazer tudo voltar ao normal e acabam se apaixonando.', 'https://m.media-amazon.com/images/M/MV5BMTQzMjc1OTU5NF5BMl5BanBnXkFtZTgwODIwMTEwMDE@._V1_.jpg', 1, 0),
(2, 'La La Land', 'Musical', 'O pianista Sebastian conhece a atriz Mia, e os dois se apaixonam perdidamente. Em busca de oportunidades para suas carreiras na competitiva Los Angeles, os jovens tentam fazer o relacionamento amoroso dar certo, enquanto perseguem fama e sucesso.', 'https://upload.wikimedia.org/wikipedia/pt/c/c0/La_La_Land_%28filme%29.png', 0, 0),
(3, 'Interestelar', 'Sci-fi', 'Com a Terra à beira do colapso, o astronauta Cooper lidera uma missão para encontrar um novo planeta habitável e garantir o futuro da humanidade.', 'https://upload.wikimedia.org/wikipedia/pt/3/3a/Interstellar_Filme.png', 1, 0),
(4, 'Moana - Um Mar de Aventuras', 'Animação', 'Uma jovem parte em uma missão para salvar seu povo. Durante a jornada, Moana conhece o outrora poderoso semideus Maui, que a guia em sua busca para se tornar uma mestre em encontrar caminhos. Juntos, eles navegam pelo oceano em uma viagem incrível.', 'https://upload.wikimedia.org/wikipedia/pt/4/46/Moana_movie_poster_p_2016.jpg', 1, 0),
(5, '(500) Dias com Ela', 'Romance', 'Um romântico escritor se surpreende quando sua namorada Summer termina o namoro repentinamente. Com isso, ele relembra vários momentos dos 500 dias que passaram juntos para tentar descobrir onde seu caso de amor se perdeu e vai redescobrindo suas verdadeiras paixões.', 'https://images.justwatch.com/poster/301292020/s718/500-dias-com-ela.jpg', 1, 0),
(6, 'Vingadores: Ultimato', 'Sci-fi', 'Após Thanos eliminar metade das criaturas vivas, os Vingadores têm de lidar com a perda de amigos e entes queridos. Com Tony Stark vagando perdido no espaço sem água e comida, Steve Rogers e Natasha Romanov lideram a resistência contra o titã louco.', 'https://cdn.awsli.com.br/2500x2500/1610/1610163/produto/177685234/poster-os-vingadores-ultimato-e-e845a7aa.jpg', 0, 0),
(7, 'Descendentes 2', 'Fantasia', 'Mal, Jay, Carlos e Evie tentam encontrar seus lugares em Auradon, mas a pressão de se tornar um membro perfeito da realeza deixa Mal deslocada.', 'https://br.web.img3.acsta.net/pictures/17/01/17/09/25/305456.jpg', 0, 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `series`
--

CREATE TABLE `series` (
  `id` int(11) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `genero` varchar(20) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `imagem` varchar(200) NOT NULL,
  `gostei` int(11) NOT NULL,
  `naoGostei` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `series`
--

INSERT INTO `series` (`id`, `titulo`, `genero`, `descricao`, `imagem`, `gostei`, `naoGostei`) VALUES
(1, 'The Walking Dead', 'Terror', 'Um grupo de sobreviventes, liderado pelo policial Rick Grimes, segue viajando em busca de uma nova moradia segura e distante dos mortos-vivos. A pressão para permanecerem vivos e lutarem pela sobrevivência faz com que muitos do grupo sejam submetidos às mais profundas formas de crueldade humana.', 'https://m.media-amazon.com/images/M/MV5BYWQwMGRhNGEtZTNhMy00MzVjLWJhMjItYjcwMDljMTkyNTg2XkEyXkFqcGc@._V1_.jpg', 1, 0),
(2, 'Black Mirror', 'Sci-fi', 'Contos de ficção científica que refletem o lado negro das telas e da tecnologia, mostrando que nem toda novidade traz só benefícios.\r\n', 'https://m.media-amazon.com/images/M/MV5BODcxMWI2NDMtYTc3NC00OTZjLWFmNmUtM2NmY2I1ODkxYzczXkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', 1, 0),
(3, 'Stranger Things', 'Terror', 'Na década de 1980, um grupo de amigos se envolve em uma série de eventos sobrenaturais na pacata cidade de Hawkins. Eles enfrentam criaturas monstruosas, agências secretas do governo e se aventuram em dimensões paralelas.', 'https://m.media-amazon.com/images/M/MV5BMjg2NmM0MTEtYWY2Yy00NmFlLTllNTMtMjVkZjEwMGVlNzdjXkEyXkFqcGc@._V1_.jpg', 0, 0),
(4, 'You', 'Suspense', 'Obsessivo e mortalmente charmoso, Joe vai ao extremo para entrar na vida de quem o fascina. Por trás de seus modos gentis, há uma fúria assassina e um passado perturbador.', 'https://br.web.img2.acsta.net/pictures/19/11/12/09/11/1193498.jpg', 0, 0),
(5, 'Alquimia das Almas', 'Romance', 'Uma feiticeira poderosa que habita o corpo de uma mulher cega é convocada a mudar o destino de um homem de uma renomada família.', 'https://br.web.img3.acsta.net/c_310_420/pictures/22/06/14/04/39/4262976.png', 1, 0),
(6, 'Alice in Borderland', 'Drama', 'Um gamer e dois amigos são transportados para uma versão paralela de Tóquio, onde precisam participar de diversos jogos mortais caso queiram sobreviver.', 'https://br.web.img2.acsta.net/pictures/20/12/07/16/35/0566338.jpg', 0, 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `series`
--
ALTER TABLE `series`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
