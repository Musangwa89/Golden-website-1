CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests INT NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Chicken', 'Main Course', 'Juicy grilled chicken served with vegetables and potatoes.', 8000, 'chicken.svg'),
('Beef Steak', 'Main Course', 'Tender beef steak served with fresh salad and potatoes.', 10000, 'beef.svg'),
('Fish and Chips', 'Main Course', 'Crispy fish served with golden chips and salad.', 8500, 'fish.svg'),
('Chicken Pizza', 'Pizza', 'Freshly baked pizza topped with chicken, cheese and vegetables.', 9000, 'pizza.svg'),
('Vegetable Pizza', 'Pizza', 'Delicious pizza with fresh vegetables and melted cheese.', 7500, 'pizza.svg'),
('Fresh Juice', 'Beverage', 'A refreshing glass of fresh mixed fruit juice.', 3000, 'juice.svg'),
('Passion Juice', 'Beverage', 'Fresh passion fruit juice served chilled.', 2500, 'juice.svg'),
('Chocolate Cake', 'Dessert', 'Soft chocolate cake with a rich chocolate topping.', 4000, 'cake.svg'),
('Fruit Salad', 'Dessert', 'A fresh combination of seasonal fruits.', 3500, 'fruit.svg');

-- If you import this SQL more than once, remove the INSERT statements
-- or clear the menu_items table first to avoid duplicate menu items.
