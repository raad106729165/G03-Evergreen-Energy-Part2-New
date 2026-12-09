-- File: branches_table.sql
-- Author: Marwa Noor Nasir, Group G03
-- Purpose: Creates the branches table and adds the three branch contacts
--          shown in the "Our Branch Details" table on index.php.

USE g03_evergreen;

DROP TABLE IF EXISTS branches;

CREATE TABLE branches (
    branch_id   INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,  -- automatic number, keeps the page order
    branch_name VARCHAR(50)  NOT NULL UNIQUE,  -- city name, e.g. Melbourne
    email       VARCHAR(100) NOT NULL,         -- branch email address
    phone       VARCHAR(20)  NOT NULL          -- phone number as shown on the page
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- The three branches from the Part 1 home page
INSERT INTO branches (branch_name, email, phone) VALUES
('Melbourne', 'melbourne@evergreenenergy.com', '+61 3 1234 5678'),
('Sydney',    'sydney@evergreenenergy.com',    '+61 2 2345 6789'),
('Brisbane',  'brisbane@evergreenenergy.com',  '+61 7 3456 7890');