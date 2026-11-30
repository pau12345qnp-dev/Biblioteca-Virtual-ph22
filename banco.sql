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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `livros` (`id`, `titulo`, `autor`, `genero`, `descricao`, `preco`, `imagem`, `criado_em`, `arquivo`) VALUES ('5', 'Pai Contra Mãe', 'Machado de Assis', 'Realismo', 'Um conto que apresenta uma história\r\n                        marcada pelas contradições sociais\r\n                        do Brasil escravocrata, abordando\r\n                        escolhas difíceis e conflitos humanos.', '50.00', 'imagens/pai-contra-mae.png', '2026-11-27 13:56:41', 'pai-contra-mae.html');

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

