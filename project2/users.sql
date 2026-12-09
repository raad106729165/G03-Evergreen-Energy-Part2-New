-- users.sql - HR manager accounts for login.php / manage.php
-- Author: Rayahen Raad, Group G03, COS10026 Web Technology Project, Part 2.
--
-- Passwords are stored as bcrypt hashes made with PHP password_hash(),
-- never as plain text. login.php checks them with password_verify().
--
-- Test accounts (for markers / group testing only):
--   username: admin     password: Admin@2026
--   username: manager   password: Manager@2026

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(30)  NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until    DATETIME NULL DEFAULT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password_hash) VALUES
('admin',   '$2y$10$8ZKZJlPDtlAg7p7SqKMLPemdXzVmUEftUHA6NGWYfVzNWRySO5972'),
('manager', '$2y$10$o8CTZdtt0mYC3rBeBhnzHOeuce52Xr2Smtd0ecpFM/WfMlzb0q0Qy');
