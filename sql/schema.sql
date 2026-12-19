CREATE DATABASE IF NOT EXISTS lost_found_db;
USE lost_found_db;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(100) NOT NULL,
    item_type ENUM('Lost', 'Found') NOT NULL,
    item_name VARCHAR(120) NOT NULL,
    location VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    contact_info VARCHAR(100) NOT NULL,
    status ENUM('Open', 'Claimed', 'Returned') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample entries
INSERT INTO items (reporter_name, item_type, item_name, location, description, contact_info, status) VALUES
('Rohan Deshmukh', 'Lost', 'Black Casio Calculator', 'MCA Lab 2', 'Left on the third row desk after practical exam.', 'rohan.d@example.com', 'Open'),
('Priya Joshi', 'Found', 'Blue Water Bottle', 'Central Library', 'Found near the reading room entrance. Steel bottle.', 'priya.j@example.com', 'Open');