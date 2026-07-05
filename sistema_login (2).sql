-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05-Jul-2026 às 22:52
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_login`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `calendario`
--

CREATE TABLE `calendario` (
  `id` int(11) NOT NULL,
  `disciplina` varchar(20) NOT NULL,
  `data` date NOT NULL,
  `horario` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `calendario`
--

INSERT INTO `calendario` (`id`, `disciplina`, `data`, `horario`) VALUES
(1, 'Matemática', '2026-07-15', '08:30'),
(2, 'T.L.P', '2026-07-15', '10:15'),
(3, 'T.I.C', '2026-07-15', '12:00'),
(4, 'P.T', '2026-07-16', '08:30'),
(5, 'Empreendedorismo', '2026-07-16', '10:15'),
(6, 'O.G.I', '2026-07-16', '12:00'),
(7, 'Eletrotécnia', '2026-07-17', '08:30'),
(8, 'Física', '2026-07-17', '10:15'),
(9, 'Redes', '2026-07-17', '12:00'),
(10, 'S.I', '2026-07-18', '08:30');

-- --------------------------------------------------------

--
-- Estrutura da tabela `estudantes`
--

CREATE TABLE `estudantes` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `numero` int(11) NOT NULL,
  `curso` varchar(50) NOT NULL,
  `classe` int(11) NOT NULL,
  `turma` varchar(1) NOT NULL,
  `estado` enum('Aprovado','Reprovado','Recurso','Pendente') DEFAULT NULL,
  `disciplina1` varchar(20) DEFAULT NULL,
  `disciplina2` varchar(20) DEFAULT NULL,
  `disciplina3` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `estudantes`
--

INSERT INTO `estudantes` (`id`, `nome`, `numero`, `curso`, `classe`, `turma`, `estado`, `disciplina1`, `disciplina2`, `disciplina3`) VALUES
(1, 'Jacinto Pembele', 3782, 'GSI', 12, 'A', 'Aprovado', '', '', ''),
(10, 'Manuel António', 1111, 'EIE', 10, 'A', 'Recurso', 'Matemática', 'O.G.I', ''),
(11, 'Emanuel', 1666, 'EIE', 10, 'B', 'Aprovado', '', '', ''),
(12, 'António Garcia Domingos ', 7, 'Mecânica Automovista ', 10, 'A', 'Recurso', 'Matemática', 'Física', '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `senha`) VALUES
(1, 'admin', '$argon2i$v=19$m=65536,t=4,p=1$dHFtajJJMzhTNjlDMU9Hbg$keE3X91BBdUi+J5wKdRrbHkZMprwNP50wZIXKMODc9k'),
(5, 'Admin', '$argon2i$v=19$m=65536,t=4,p=1$LkF2M0t2M3FSUlJ2bE4uLg$BFNYdTqeMWEHgYE55G+40GQotSDKjno8qKwcywJ5y7k'),
(6, 'Admin', '$argon2i$v=19$m=65536,t=4,p=1$NEdoNXVZdnVPRlZEb2F2Tw$heci7obrPnWnIJIGG+rzq9maZiKkNcBQSyTxj0qLt38');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `calendario`
--
ALTER TABLE `calendario`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `estudantes`
--
ALTER TABLE `estudantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `calendario`
--
ALTER TABLE `calendario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `estudantes`
--
ALTER TABLE `estudantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
