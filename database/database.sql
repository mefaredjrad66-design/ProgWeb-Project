CREATE DATABASE IF NOT EXISTS bibliounv
 
 USE bibliounv ;

 CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY , 
    last_name VARCHAR(50)  ,
    first_name VARCHAR(50)  ,
    registration_number VARCHAR(20) ,
    groupe_name VARCHAR(10),
    email VARCHAR(100) ,
    password VARCHAR(100) ,
    role VARCHAR(20)
    
 );

 CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(80) ,
    description text );

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    title VARCHAR(150)  ,
    author VARCHAR(100)  ,
    publisher VARCHAR(100),
    year INT ,
    quantity INT ,
    category_id INT ,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE reservations(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    user_id INT,
    book_id INT,
    reservation_date DATE ,
    status VARCHAR(20),
    FOREIGN KEY(user_id) REFERENCES users(id),
    FOREIGN KEY(book_id) REFERENCES books(id)
);

CREATE TABLE leans(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    borrow_date DATE ,
    return_date DATE,
    status VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    name VARCHAR(50),
    email VARCHAR(50),
    subject VARCHAR(100),
    message TEXT 

);







 