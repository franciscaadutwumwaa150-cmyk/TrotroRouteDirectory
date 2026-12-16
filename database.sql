CREATE DATABASE IF NOT EXISTS trotro_db;
USE trotro_db;

DROP TABLE IF EXISTS stops;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);
CREATE TABLE routes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_name VARCHAR(100) NOT NULL UNIQUE,
    station VARCHAR(100) NOT NULL
);
CREATE TABLE stops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_id INT NOT NULL,
    stop_name VARCHAR(100) NOT NULL,
    stop_order INT NOT NULL,
    fare_from_start DECIMAL(6,2) NOT NULL,
    FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE
);
INSERT INTO users (username, password_hash) VALUES 
('admin', '$2y$10$KZZnIV/2rSeKq9EqL87g9OBf6qJze5qgSDLNcH5uwqbnlLPkqkRha');
INSERT INTO routes (id, route_name, station) VALUES
(1, 'Kejetia - Tech', 'Kejetia Terminal'),
(2, 'Adum - Santasi', 'Adum Station'),
(3, 'Kejetia - Tafo', 'Kejetia Terminal');
INSERT INTO stops (route_id, stop_name, stop_order, fare_from_start) VALUES
(1, 'Kejetia', 1, 0.00),
(1, 'Amakom', 2, 3.00),
(1, 'Bomso', 3, 5.00),
(1, 'Tech Junction', 4, 6.00),
(2, 'Adum', 1, 0.00),
(2, 'Bantama', 2, 2.50),
(2, 'Sofoline', 3, 3.50),
(2, 'Santasi', 4, 5.00),
(3, 'Kejetia', 1, 0.00),
(3, 'Manhyia', 2, 2.50),
(3, 'Ashtown', 3, 3.00),
(3, 'Tafo', 4, 4.50);

