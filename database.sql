CREATE DATABASE IF NOT EXISTS pustaka_siswa
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pustaka_siswa;

CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    member_code VARCHAR(30) NOT NULL UNIQUE,
    class_name VARCHAR(50) NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    CONSTRAINT fk_members_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE racks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rack_code VARCHAR(30) NOT NULL UNIQUE,
    location VARCHAR(100) NULL,
    description VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    rack_id INT UNSIGNED NOT NULL,
    isbn VARCHAR(20) NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    publisher VARCHAR(150) NULL,
    publish_year YEAR NULL,
    stock_total INT UNSIGNED NOT NULL DEFAULT 0,
    stock_available INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_books_rack FOREIGN KEY (rack_id) REFERENCES racks(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_books_stock CHECK (stock_available <= stock_total)
) ENGINE=InnoDB;

CREATE TABLE loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id INT UNSIGNED NOT NULL,
    processed_by INT UNSIGNED NOT NULL,
    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('aktif', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_loans_member_status (member_id, status),
    CONSTRAINT fk_loans_member FOREIGN KEY (member_id) REFERENCES members(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_staff FOREIGN KEY (processed_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE loan_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loan_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    returned_at DATETIME NULL,
    received_by INT UNSIGNED NULL,
    late_days INT UNSIGNED NOT NULL DEFAULT 0,
    fine_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam',
    INDEX idx_loan_details_book_status (book_id, status),
    CONSTRAINT fk_loan_details_loan FOREIGN KEY (loan_id) REFERENCES loans(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loan_details_book FOREIGN KEY (book_id) REFERENCES books(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loan_details_receiver FOREIGN KEY (received_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO roles (name) VALUES ('admin'), ('petugas'), ('anggota');
INSERT INTO categories (name, description) VALUES
    ('Fiksi', 'Novel dan cerita'),
    ('Nonfiksi', 'Buku pengetahuan umum');
INSERT INTO racks (rack_code, location, description) VALUES
    ('A1', 'Ruang baca', 'Rak buku fiksi'),
    ('B1', 'Ruang baca', 'Rak buku nonfiksi');
