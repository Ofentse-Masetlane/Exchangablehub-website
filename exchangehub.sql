CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    location VARCHAR(100),
    date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products
(user_id, product_name, description, price, location)
VALUES
(1,'Dell Inspiron Laptop','Intel Core i5, 8GB RAM, 256GB SSD',4500,'Johannesburg'),

(2,'Samsung Galaxy S22','128GB Storage, Excellent Condition',3000,'Pretoria'),

(3,'Gaming Chair','Adjustable Height, Ergonomic Design',1800,'Durban');