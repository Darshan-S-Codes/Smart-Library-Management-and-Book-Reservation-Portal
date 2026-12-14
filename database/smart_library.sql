CREATE DATABASE IF NOT EXISTS smart_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_library;

CREATE TABLE Users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','librarian') NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNIQUE,
  library_membership_id VARCHAR(30) NOT NULL UNIQUE,
  student_name VARCHAR(120) NOT NULL,
  register_number VARCHAR(50) NOT NULL UNIQUE,
  date_of_birth DATE,
  gender VARCHAR(20),
  email VARCHAR(190) NOT NULL,
  mobile VARCHAR(20),
  department VARCHAR(100),
  semester VARCHAR(20),
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE SET NULL
);

CREATE TABLE Categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(180) NOT NULL,
  isbn VARCHAR(30) NOT NULL UNIQUE,
  category_id INT,
  publisher VARCHAR(180),
  publication_year SMALLINT,
  cover_image VARCHAR(255) DEFAULT 'default-cover.svg',
  total_copies INT UNSIGNED NOT NULL DEFAULT 1,
  available_copies INT UNSIGNED NOT NULL DEFAULT 1,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES Categories(id) ON DELETE SET NULL,
  CONSTRAINT chk_copies CHECK (available_copies <= total_copies)
);

CREATE TABLE BorrowTransactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaction_number VARCHAR(40) NOT NULL UNIQUE,
  student_id INT NOT NULL,
  book_id INT NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  return_date DATE NULL,
  status ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES Students(id),
  FOREIGN KEY (book_id) REFERENCES Books(id)
);

CREATE TABLE Reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reservation_number VARCHAR(40) NOT NULL UNIQUE,
  student_id INT NOT NULL,
  book_id INT NOT NULL,
  reservation_date DATE NOT NULL,
  status ENUM('pending','approved','rejected','cancelled','fulfilled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES Students(id),
  FOREIGN KEY (book_id) REFERENCES Books(id)
);

CREATE TABLE Returns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaction_id INT NOT NULL UNIQUE,
  return_date DATE NOT NULL,
  received_by INT,
  fine_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (transaction_id) REFERENCES BorrowTransactions(id),
  FOREIGN KEY (received_by) REFERENCES Users(id) ON DELETE SET NULL
);

CREATE TABLE Fines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaction_id INT NOT NULL,
  student_id INT NOT NULL,
  fine_amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','paid','waived') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (transaction_id) REFERENCES BorrowTransactions(id),
  FOREIGN KEY (student_id) REFERENCES Students(id)
);

CREATE TABLE FinePayments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fine_id INT NOT NULL,
  receipt_number VARCHAR(40) NOT NULL UNIQUE,
  amount DECIMAL(10,2) NOT NULL,
  payment_method VARCHAR(40) NOT NULL DEFAULT 'Simulated Payment',
  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (fine_id) REFERENCES Fines(id)
);

INSERT INTO Categories (category_name) VALUES ('Computer Science'), ('Literature'), ('Science'), ('History'), ('Business');

INSERT INTO Books (title, author, isbn, category_id, publisher, publication_year, total_copies, available_copies, description) VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 1, 'Prentice Hall', 2008, 4, 4, 'A handbook of agile software craftsmanship.'),
('The Art of Computer Programming', 'Donald Knuth', '9780201896831', 1, 'Addison-Wesley', 1997, 2, 2, 'Fundamental algorithms and data structures.'),
('Pride and Prejudice', 'Jane Austen', '9780141439518', 2, 'Penguin Classics', 1813, 3, 3, 'A classic novel of manners and marriage.'),
('A Brief History of Time', 'Stephen Hawking', '9780553380163', 3, 'Bantam', 1988, 3, 3, 'An exploration of cosmology and the universe.'),
('Sapiens', 'Yuval Noah Harari', '9780062316110', 4, 'Harper', 2015, 5, 5, 'A brief history of humankind.'),
('Good to Great', 'Jim Collins', '9780066620992', 5, 'HarperBusiness', 2001, 2, 2, 'Why some companies make the leap and others do not.');
