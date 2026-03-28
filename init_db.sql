-- Création de la base de données
CREATE DATABASE IF NOT EXISTS coursero;
USE coursero;

-- Création de la table des soumissions
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_email VARCHAR(255) NOT NULL,
    course VARCHAR(100) NOT NULL,
    exercise_id INT NOT NULL,
    language VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'awaiting correction',
    grade INT DEFAULT NULL,
    filepath VARCHAR(255) NOT NULL,
    submission_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Création de l'utilisateur sécurisé pour l'application web
CREATE USER IF NOT EXISTS 'coursero_app'@'localhost' IDENTIFIED BY 'coursero2026';
GRANT ALL PRIVILEGES ON coursero.* TO 'coursero_app'@'localhost';
FLUSH PRIVILEGES;