CREATE DATABASE IF NOT EXISTS pawmart;

USE pawmart;

-- =========================
-- USERS
-- =========================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =========================
-- CATEGORIES
-- =========================

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =========================
-- PRODUCTS
-- =========================

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    rating DECIMAL(2,1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE CASCADE
);


-- =========================
-- CATEGORIES DATA
-- =========================

INSERT INTO categories (name, description, image) VALUES
('Dogs', 'Food, toys and accessories for dogs', 'dog.jpg'),
('Cats', 'Food, toys and accessories for cats', 'cat.jpg'),
('Birds', 'Food, cages and toys for birds', 'bird.jpg'),
('Fish', 'Aquarium supplies and fish food', 'fish.jpg'),
('Small Pets', 'Products for rabbits, hamsters and guinea pigs', 'small-pets.jpg');


-- =========================
-- PRODUCTS DATA
-- =========================

INSERT INTO products
(category_id, name, description, price, stock, image, rating)
VALUES

(1,
 'Premium Dog Food',
 'Nutritious and delicious food for adult dogs.',
 1850.00,
 25,
 'dog-food.jpg',
 4.8),

(1,
 'Rope Chew Toy',
 'Durable rope toy perfect for active dogs.',
 450.00,
 40,
 'dog-toy.jpg',
 4.5),

(1,
 'Adjustable Dog Collar',
 'Comfortable adjustable collar for everyday use.',
 650.00,
 30,
 'dog-collar.jpg',
 4.6),

(2,
 'Premium Cat Food',
 'Balanced nutrition for healthy and happy cats.',
 1450.00,
 20,
 'cat-food.jpg',
 4.7),

(2,
 'Interactive Cat Toy',
 'Fun interactive toy to keep your cat entertained.',
 550.00,
 35,
 'cat-toy.jpg',
 4.4),

(2,
 'Cat Scratching Post',
 'Strong scratching post designed for indoor cats.',
 2200.00,
 12,
 'cat-scratcher.jpg',
 4.9),

(3,
 'Bird Seed Mix',
 'Healthy mixed seeds suitable for pet birds.',
 700.00,
 30,
 'bird-food.jpg',
 4.5),

(3,
 'Bird Cage',
 'Spacious and comfortable cage for small birds.',
 3500.00,
 8,
 'bird-cage.jpg',
 4.7),

(4,
 'Aquarium Fish Food',
 'Nutritional flakes for freshwater aquarium fish.',
 500.00,
 45,
 'fish-food.jpg',
 4.6),

(4,
 'Aquarium Decoration',
 'Beautiful decoration for your aquarium.',
 850.00,
 20,
 'aquarium-decoration.jpg',
 4.3),

(5,
 'Rabbit Food',
 'Healthy food specially formulated for rabbits.',
 900.00,
 25,
 'rabbit-food.jpg',
 4.6),

(5,
 'Small Pet Tunnel',
 'Fun tunnel for rabbits, hamsters and guinea pigs.',
 750.00,
 18,
 'pet-tunnel.jpg',
 4.5);