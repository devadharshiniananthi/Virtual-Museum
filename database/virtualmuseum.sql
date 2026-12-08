-- Create database
CREATE DATABASE IF NOT EXISTS virtualmuseum;
USE virtualmuseum;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Art categories
CREATE TABLE types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Arts table
CREATE TABLE arts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES types(id)
);

-- Enquiries table
CREATE TABLE enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100),
    user_email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample categories
INSERT INTO types (name) VALUES ('Ancient'),('Modern'),('Sculpture');

-- Sample arts
INSERT INTO arts (title, category_id, image, description)
VALUES 
('Ancient Vase',1,'ancient1.jpg','Beautiful ancient vase.'),
('Ancient Statue',1,'ancient2.jpg','Stone statue from ancient times.'),
('Modern Painting',2,'modern1.jpg','Modern art painting.'),
('Sculpture Piece',3,'sculpture1.jpg','Sculpture art example.');