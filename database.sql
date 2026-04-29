CREATE DATABASE IF NOT EXISTS fireflow;

USE fireflow;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name TEXT NOT NULL,
    price VARCHAR(50),
    url TEXT,
    image TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
