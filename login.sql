-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05/06/2025 às 17:42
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
-- Banco de dados: `login`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cadastro`
--

CREATE TABLE `cadastro` (
  `nome` char(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `matricula` int(255) NOT NULL,
  `periodo` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cadastro`
--

INSERT INTO `cadastro` (`nome`, `email`, `senha`, `matricula`, `periodo`) VALUES
('avantonio56@gmail.com', '$2y$10$2yuPfP8LnGjpkbmfSof9MePA4S.2CtzIpJct8MNtN4mTxJuAt2hkW', 'antonio', 2525, 5),
('g@gmail.com', '$2y$10$L6q8lsq5TOyDb53GGuoIT.iTJyKc5h5pCfnqQJqBxLUdDOC57ONG6', 'a', 123, 2),
('gf@gmail.com', '$2y$10$JjNXWgfli5u1yBrAt9O1E.KICc0TWQfaLKtIsxG1grYZB7TMp5uui', 'g', 1234, 12),
('jk', 'j@hotmail.com', '$2y$10$ZZUt9FeopdxUFcbwdXSyC.drl9JK9ISLlXWOkpOQLZo3o6FFy6eRS', 22222, 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
