-- File: members_table.sql
-- Author: Marwa Noor Nasir, Group G03
-- Purpose: Creates the members table and adds the five group members
--          shown in the "Members and Contributions" table on about.php.

USE g03_evergreen;

DROP TABLE IF EXISTS members;

CREATE TABLE members (
    member_id    INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,  -- automatic number, keeps the page order
    full_name    VARCHAR(60)  NOT NULL,                             -- member's full name
    student_id   CHAR(9)      NOT NULL UNIQUE,                      -- 9-digit Swinburne student ID
    team_role    VARCHAR(30)  NOT NULL,                             -- Team leader, Team member
    contribution VARCHAR(150) NOT NULL,                             -- what the member built
    main_file    VARCHAR(150) NOT NULL                              -- file(s) the member was responsible for
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- The five members from the About Us page
INSERT INTO members (full_name, student_id, team_role, contribution, main_file) VALUES
('Rayahen Raad',     '106729165', 'Team leader', 'About Us page (Part 1), HR manager login, logout and the users database',
                                                 'login.php, logout.php, users.sql'),
('Redha Waseem',     '106389158', 'Team member', 'Home page and the HR manager page',
                                                 'index.php, manage.php'),
('Marwa Noor Nasir', '106245690', 'Team member', 'Shared header and footer, About Us page in PHP with the members table, branches table, assisted Redha',
                                                 'header.inc, footer.inc, about.php'),
('Hiba Imran Ahmad', '106246499', 'Team member', 'Job application page, application processing and the EOI database',
                                                 'apply.php, process_eoi.php, eoi_table.sql'),
('Zainab Umar',      '106194213', 'Team member', 'Job descriptions page, job application page and the jobs database',
                                                 'jobs.php, apply.php, jobs_table.sql');