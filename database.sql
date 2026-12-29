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
  `feedback` ENUM("LIKE","DISLIKE","NEITHER"),
  `review_title` VARCHAR(100) NOT NULL, 
  `review` TEXT,
  `is_favorite` boolean NOT NULL DEFAULT 0,
  `user_category` VARCHAR(100),
  UNIQUE (`user_id`, `book_id`),
  FOREIGN KEY (`user_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `book`(`book_id`) ON DELETE CASCADE
);

INSERT INTO user ( user_id, user_name, email, password_hash, is_public, can_review, is_mod) 
VALUES (1,'admin','admin@gmail.com','$2y$12$M1XF6ocgCih6r70ApcDpwOOrfmVf4w.BO6FPqdKdpSn4xWPWAu0Lq',1,1,1
);