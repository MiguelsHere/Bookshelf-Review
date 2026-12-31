CREATE DATABASE `bookshelf_db`;

USE `bookshelf_db`;

CREATE TABLE `user` (
  `user_id` BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  `user_name` VARCHAR(50) UNIQUE NOT NULL,
  `email` VARCHAR(320) UNIQUE NOT NULL,
  `password_hash` VARCHAR(60) NOT NULL,
  `user_description` TEXT,
  `birth_date` DATE,
  `is_public` boolean NOT NULL DEFAULT 0,
  `can_review` boolean NOT NULL DEFAULT 1,
  `is_mod` boolean NOT NULL DEFAULT 0,
  `created_in` DATE NOT NULL DEFAULT CURRENT_DATE,
  `privacy` DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `book` (
  `book_id` BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  `ISBN` VARCHAR(13) NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `publisher` VARCHAR(100) NOT NULL,
  `genre` SET(
  'Terror', 'Ação', 'Aventura', 'Fantasia', 'Ficção Científica',
  'Mistério', 'Thriller', 'Policial', 'Romântico', 'Drama',
  'Comédia', 'Sátira', 'Ficção Histórica', 'Guerra', 'Western',
  'Distopia', 'Jovem Adulto', 'Infantil', 'Poesia', 'Biografia',
  'Autobiografia', 'Memórias', 'Não Ficção', 'Autoajuda', 'Filosofia',
  'Psicologia', 'Religião', 'Mitologia', 'Conto de Fadas', 'Folclore',
  'Realismo Mágico', 'Fantasia Urbana', 'Paranormal', 'Steampunk', 'Cyberpunk',
  'Ópera Espacial', 'Novela Gráfica', 'Romance de Formação', 'Família', 'Jurídico',
  'Médico', 'Político', 'Espionagem', 'Desporto', 'Viagens',
  'Culinária', 'Arte', 'Música', 'Ciência', 'Tecnologia',
  'Negócios', 'Educação', 'Referência', 'Épico', 'Tragédia') NOT NULL,
  `author` VARCHAR(100) NOT NULL,
  `book_description` TEXT
);

CREATE TABLE `shelf` (
  `shelf_id` BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `book_id` BIGINT UNSIGNED NOT NULL,
  `feedback` ENUM("LIKE","DISLIKE","NEITHER") NOT NULL,
  `review_title` VARCHAR(100) NOT NULL, 
  `review` TEXT,
  `is_favorite` boolean NOT NULL DEFAULT 0,
  UNIQUE (`user_id`, `book_id`),
  FOREIGN KEY (`user_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `book`(`book_id`) ON DELETE CASCADE
);

INSERT INTO user ( user_id, user_name, email, password_hash, can_review, is_mod) 
VALUES (1,'admin','admin@gmail.com','$2y$12$M1XF6ocgCih6r70ApcDpwOOrfmVf4w.BO6FPqdKdpSn4xWPWAu0Lq',1,1
);

INSERT INTO `book` (`ISBN`, `title`, `publisher`, `genre`, `author`, `book_description`) VALUES
('9780000000001', 'O Último Farol', 'Editora Aurora', 'Fantasia,Aventura', 'Mariana Costa', 'Uma jovem descobre um farol mágico que guarda a entrada para um reino esquecido.'),
('9780000000002', 'Sombras de Lisboa', 'Livros do Tejo', 'Mistério,Thriller', 'João Pereira', 'Um inspetor investiga desaparecimentos misteriosos nos becos históricos de Lisboa.'),
('9780000000003', 'A Órbita de Casimiro', 'Cosmos Editora', 'Ficção Científica,Ópera Espacial', 'Inês Rocha', 'Uma tripulação parte numa missão interestelar para salvar uma colónia em colapso.'),
('9780000000004', 'Cartas do Douro', 'Editorial Norte', 'Romântico,Drama', 'Ana Ribeiro', 'Duas pessoas separadas pelo tempo encontram-se através de cartas esquecidas numa casa antiga.'),
('9780000000005', 'O Guardião do Reino Perdido', 'Editora Lunar', 'Jovem Adulto,Fantasia', 'Pedro Almeida', 'Um adolescente descobre que é o herdeiro de um reino ameaçado por forças antigas.'),
('9780000000006', 'Código Néon', 'Pixels & Letras', 'Cyberpunk,Tecnologia', 'Tiago Mendes', 'Numa metrópole futurista, uma hacker tenta expor uma conspiração corporativa.'),
('9780000000007', 'Histórias da Avó', 'Editora Infantil Brincar', 'Infantil,Conto de Fadas', 'Sofia Lopes', 'Uma coleção de contos curtos para crianças, cheia de animais falantes e lições simples.'),
('9780000000008', 'O Estandarte de Roma', 'Clio Editora', 'Ficção Histórica,Guerra', 'Carlos Nunes', 'Um oficial romano vive os dilemas de uma guerra que pode mudar o destino do império.'),
('9780000000009', 'Manual de Vida Simples', 'Editora Equilíbrio', 'Não Ficção,Autoajuda', 'Rita Fernandes', 'Um guia prático para reduzir o stress, organizar prioridades e viver com mais intenção.'),
('9780000000010', 'O Jardim Mágico', 'Editora Encanto', 'Realismo Mágico,Fantasia', 'Luís Carvalho', 'Num jardim que muda com as emoções dos visitantes, uma família redescobre o seu passado.'),
('9780000000011', 'As Crónicas de Viana', 'Estúdio Traço', 'Novela Gráfica,Aventura', 'Miguel Santos', 'Uma novela gráfica sobre uma expedição juvenil por terras cheias de lendas.'),
('9780000000012', 'O Silêncio dos Pinhais', 'Editora Névoa', 'Policial,Mistério', 'Beatriz Oliveira', 'Uma detetive regressa à sua aldeia natal para investigar um caso antigo nunca resolvido.');