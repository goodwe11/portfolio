CREATE DATABASE IF NOT EXISTS simple_blog;
USE simple_blog;

DROP TABLE IF EXISTS posts;
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (title, content, image_path) VALUES 
('初めての投稿', 'これは最初の投稿です。', ''),
('もう一つの投稿', 'これは二番目の投稿です。', '');
