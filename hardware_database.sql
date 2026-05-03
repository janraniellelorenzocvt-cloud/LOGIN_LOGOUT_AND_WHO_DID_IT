CREATE DATABASE hardware_database;
USE hardware_database;

CREATE TABLE categories ( -- creates Categories Table
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE tools ( -- creates Tools Table
    tool_id INT AUTO_INCREMENT PRIMARY KEY,
    tool_name VARCHAR(100) NOT NULL,
    brand VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) 
    ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO categories (category_name, description) VALUES 
('Power Tools', 'Electric and battery-operated machinery'),
('Hand Tools', 'Manual tools for basic construction');

INSERT INTO tools (tool_name, brand, price, category_id) VALUES 
('Cordless Drill', 'Makita', 4500.00, 1),
('Angle Grinder', 'Bosch', 3200.00, 2);