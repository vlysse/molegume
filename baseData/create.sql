CREATE TABLE products (
    prod_id INT AUTO_INCREMENT PRIMARY KEY,
    prod_name VARCHAR(255) NOT NULL,
    prod_type VARCHAR(100) NOT NULL,
    prod_unit VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    image VARCHAR(255),
    date_added DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(255) NOT NULL,
    lname VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    admin TINYINT(1) DEFAULT 0
)

CREATE TABLE cart (
      user_id INT NOT NULL,
      prod_id INT NOT NULL,
      quantity INT NOT NULL,
      PRIMARY KEY (user_id, prod_id),
      FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE ,
      FOREIGN KEY (prod_id) REFERENCES products(product_id) ON DELETE CASCADE
);

CREATE TABLE customer_order(
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    payment VARCHAR(255) NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE table order_items(
    order_id INT NOT NULL,
    prod_id INT NOT NULL,
    quantity INT NOT NULL,
    PRIMARY KEY (order_id, prod_id),
    FOREIGN KEY (prod_id) REFERENCES products(prod_id) ON DELETE CASCADE
)