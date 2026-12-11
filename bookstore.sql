cat << 'EOF' > bookstore.sql
CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  category VARCHAR(80) NOT NULL,
  year INT NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  cover VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reader_name VARCHAR(100) NOT NULL,
  book_title VARCHAR(150) NOT NULL,
  rating INT NOT NULL,
  comment TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, category, year, price, cover) VALUES
('Clean Code', 'Robert C. Martin', 'Programming', 2008, 350.00, 'book1.jpg'),
('Designing Data-Intensive Applications', 'Martin Kleppmann', 'Databases', 2017, 450.00, 'book2.jpg'),
('The Pragmatic Programmer', 'Andrew Hunt', 'Programming', 1999, 320.00, 'book3.jpg'),
('Atomic Habits', 'James Clear', 'Self Development', 2018, 220.00, 'book4.jpg'),
('1984', 'George Orwell', 'Fiction', 1949, 180.00, 'book5.jpg');

INSERT INTO reviews (reader_name, book_title, rating, comment) VALUES
('Ahmed Ali', 'Clean Code', 5, 'A must-read book for every software developer!'),
('Sara Mahmoud', 'Atomic Habits', 4, 'Very practical and easy to apply in daily life.');
EOF