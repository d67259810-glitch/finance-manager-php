-- Дерекқор жасау, utf8mb4 қазақ әріптерін қолдайды
CREATE DATABASE IF NOT EXISTS fintrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fintrack;
-- Пайдаланушылар: пароль мен PIN хэш түрінде
CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(60) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, pin_hash VARCHAR(255) NULL,
 auto_save TINYINT(1) NOT NULL DEFAULT 1, save_pct TINYINT NOT NULL DEFAULT 10,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
-- Санаттар: шығыс, кіріс, жинақ
CREATE TABLE categories(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(60) NOT NULL, icon VARCHAR(20) NOT NULL,
 type ENUM('expense','income','saving') NOT NULL, is_salary TINYINT(1) NOT NULL DEFAULT 0);
-- Жазбалар: FOREIGN KEY арқылы users пен categories-ке байланысады
CREATE TABLE transactions(
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, category_id INT NOT NULL,
 title VARCHAR(100) NOT NULL, amount DECIMAL(12,2) NOT NULL, tx_date DATE NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(category_id) REFERENCES categories(id),
 INDEX(user_id,tx_date));
-- Қарыздар; ON DELETE CASCADE: пайдаланушымен бірге жойылады
CREATE TABLE debts(
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, person VARCHAR(80) NOT NULL,
 amount DECIMAL(12,2) NOT NULL, kind ENUM('owe','lent') NOT NULL, paid TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
-- Карталар: тек соңғы 4 цифр
CREATE TABLE cards(
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, bank VARCHAR(60) NOT NULL,
 last4 CHAR(4) NOT NULL, holder VARCHAR(60) NOT NULL, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
-- Бастапқы 12 санат
INSERT INTO categories(name,icon,type,is_salary) VALUES
('Отбасы','users','expense',0),('Азық-түлік','cart','expense',0),('Үй және заттар','home','expense',0),
('Көлік және жол','fuel','expense',0),('Жазылымдар және сервистер','phone','expense',0),
('Сапар және билеттер','compass','expense',0),('Үйден тыс тамақ','food','expense',0),
('Демалыс','star','expense',0),('Басқа','dots','expense',0),
('Жинаққа аударым','trend','saving',0),('Жалақы','down','income',1),('Сыйлық','gift','income',0);
