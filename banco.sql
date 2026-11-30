CREATE DATABASE IF NOT EXISTS `biblioteca` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `biblioteca`;

DROP TABLE IF EXISTS `livros`;
CREATE TABLE `livros` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(180) NOT NULL,
  `autor` varchar(150) NOT NULL,
  `genero` varchar(80) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `imagem` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  `arquivo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `livros` (`id`, `titulo`, `autor`, `genero`, `descricao`, `preco`, `imagem`, `criado_em`, `arquivo`) VALUES ('5', 'Pai Contra Mãe', 'Machado de Assis', 'Realismo', 'Um conto que apresenta uma história\r\n                        marcada pelas contradições sociais\r\n                        do Brasil escravocrata, abordando\r\n                        escolhas difíceis e conflitos humanos.', '50.00', 'imagens/pai-contra-mae.png', '2026-11-27 13:56:41', 'pai-contra-mae.html');
INSERT INTO `livros` (`id`, `titulo`, `autor`, `genero`, `descricao`, `preco`, `imagem`, `criado_em`, `arquivo`) VALUES ('6', 'O Alienista', 'Machado de Assis', 'Realismo', 'O Alienista conta a história do Dr. Simão Bacamarte, um médico renomado que retorna da Europa à pequena vila de Itaguaí (no Rio de Janeiro) com o objetivo de estudar a mente humana e descobrir a cura universal para as doenças mentais.\r\n\r\nPara realizar suas pesquisas, ele funda a Casa Verde, um hospício financiado pela câmara local. Inicialmente, o médico interna apenas casos graves e evidentes. Porém, conforme suas teorias científicas se tornam cada vez mais rígidas e obsessivas, ele passa a considerar qualquer desvio mínimo de comportamento, vaidade, generosidade excessiva ou opinião divergente como um sintoma de desequilíbrio psíquico.\r\n\r\nEm pouco tempo, a Casa Verde fica superlotada com grande parte da população da cidade — incluindo figuras influentes, comerciantes, políticos e até a própria esposa do doutor, Dona Evarista. O autoritarismo científico de Bacamarte gera revoltas populares (como a Revolta dos Canjicas) e disputas de poder na vila.\r\n\r\nNo desfecho da narrativa, ao perceber que quase toda a cidade estava trancada, o médico conclui que sua teoria estava invertida: a verdadeira anormalidade seria o equilíbrio perfeito e a ausência total de defeitos morais. Ele então liberta todos os internos, prende as poucas pessoas consideradas \"perfeitamente equilibradas\" e, por fim, ao analisar a si mesmo e não encontrar nenhum desvio de caráter, tranca-se sozinho na Casa Verde até a morte.\r\n\r\nA obra utiliza a ironia e o exagero para questionar os limites entre a razão e a loucura, criticar o fanatismo científico e expor a fragilidade do poder político e das convenções sociais.', '30.00', 'imagens/o-alienista.png', '2026-11-30 12:37:28', 'o-alienista.html');
INSERT INTO `livros` (`id`, `titulo`, `autor`, `genero`, `descricao`, `preco`, `imagem`, `criado_em`, `arquivo`) VALUES ('7', 'Noite Na Taverna', 'Álvares de Azevedo', 'Romantismo', '***Noite na Taverna*** reúne cinco relatos macabros contados por um grupo de jovens boêmios e céticos — Solfieri, Bertram, Gennaro, Claudius Hermann e Johann — durante uma madrugada regada a vinho em uma taverna sombria.\r\n\r\nEnquanto conversam sobre a vida, a morte e o amor, cada personagem narra uma tragédia pessoal marcada por paixões obsessivas e crimes extremos. As histórias envolvem amores impossíveis, traições, necrofilia, incesto, duelos, loucura e assassinatos, culminando em uma reviravolta final que conecta o passado de dois dos narradores dentro da própria taverna.\r\n\r\nA obra é o principal exemplo da prosa ultrarromântica e gótica no Brasil, mergulhando no lado mais sombrio e melancólico da alma humana.', '50.00', 'imagens/noite-na-taverna.png', '2026-11-30 13:02:24', 'noite-na-taverna.html');

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `criado_em`) VALUES ('1', 'Usuário Teste', 'teste@biblioteca.com', '$2y$10$0wSvmRVWRfZRjP7Ufq8we.753JVEheZGEBQgLtj7yzgI6RbT95aTS', '2026-11-26 15:48:14');
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `criado_em`) VALUES ('3', 'PAULO HENRIQUE MACHADO', 'teste@siteblib.com', '$2y$10$lW597l57igo6O23/MnHHguFx4HYplf3FjzbFh91k3iM.FMRnIDzSa', '2026-11-27 11:16:55');

