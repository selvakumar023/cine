CREATE DATABASE IF NOT EXISTS cinescope CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinescope;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE movies (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 genre VARCHAR(80) NOT NULL DEFAULT 'Drama',
 release_year SMALLINT NOT NULL,
 director VARCHAR(120) DEFAULT '',
 language VARCHAR(60) DEFAULT 'English',
 poster_url VARCHAR(1000) DEFAULT NULL,
 description TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_movie_title(title),
 INDEX idx_movie_genre(genre)
);

CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 movie_id INT NOT NULL,
 rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
 review_text TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY unique_user_movie(user_id,movie_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE watchlist (
 user_id INT NOT NULL,
 movie_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(user_id,movie_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

INSERT INTO movies(title,genre,release_year,director,language,description) VALUES
('The Last Frame','Drama',2024,'A. Kumar','Tamil','A young filmmaker returns to his hometown and rediscovers the stories that shaped him.'),
('Midnight Signal','Thriller',2023,'R. Menon','English','A late-night radio host receives a mysterious call that changes the course of one evening.'),
('Paper Skies','Romance',2022,'S. Rao','Hindi','Two strangers connect through handwritten letters and a shared love of cinema.');
