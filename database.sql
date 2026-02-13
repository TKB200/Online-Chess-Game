CREATE DATABASE IF NOT EXISTS chess_db;
USE chess_db;

CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id VARCHAR(50) UNIQUE NOT NULL,
    white_player VARCHAR(100) DEFAULT NULL,
    black_player VARCHAR(100) DEFAULT NULL,
    fen VARCHAR(255) DEFAULT 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1',
    status ENUM('waiting', 'active', 'finished') DEFAULT 'waiting',
    winner VARCHAR(10) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS moves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id VARCHAR(50) NOT NULL,
    move_san VARCHAR(10) NOT NULL,
    color ENUM('w', 'b') NOT NULL,
    move_from VARCHAR(5) NOT NULL,
    move_to VARCHAR(5) NOT NULL,
    move_number INT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE
);
