
CREATE DATABASE IF NOT EXISTS personal_tasks_db;

USE personal_tasks_db;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    deadline DATE,
    priority VARCHAR(50),
    status VARCHAR(50) DEFAULT 'Pending'
);