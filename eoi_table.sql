-- eoi_table.sql - Expression of Interest table for the apply form.
-- Author: Hiba Imran, Group G03, COS10026 Part 2.
-- One column per field on apply.php, plus EOInumber (auto-generated)
-- status (New / Current / Final, default New) and submitted_at
-- (filled in automatically with the date and time it arrived).
-- Must stay identical to the CREATE TABLE in process_eoi.php.

CREATE TABLE IF NOT EXISTS eoi (
  EOInumber INT AUTO_INCREMENT PRIMARY KEY,
  job_ref CHAR(5) NOT NULL, first_name VARCHAR(20) NOT NULL, last_name VARCHAR(20) NOT NULL,
  dob DATE NOT NULL, gender VARCHAR(12) NOT NULL, street VARCHAR(40) NOT NULL,
  suburb VARCHAR(40) NOT NULL, state VARCHAR(3) NOT NULL, postcode CHAR(4) NOT NULL,
  email VARCHAR(100) NOT NULL, phone VARCHAR(12) NOT NULL,
  skill_html5 TINYINT(1) DEFAULT 0, skill_css3 TINYINT(1) DEFAULT 0,
  skill_accessibility TINYINT(1) DEFAULT 0, skill_git TINYINT(1) DEFAULT 0,
  skill_teamwork TINYINT(1) DEFAULT 0, other_skills TEXT,
  status ENUM('New','Current','Final') DEFAULT 'New',
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample applications so manage.php has data to list, search, sort,
-- change status and delete. Job refs match the jobs table
-- (WD101, UX202, RE201, DA301). Status covers New, Current and Final.
INSERT INTO eoi
  (job_ref, first_name, last_name, dob, gender, street, suburb, state, postcode,
   email, phone, skill_html5, skill_css3, skill_accessibility, skill_git,
   skill_teamwork, other_skills, status, submitted_at)
VALUES
  ('WD101', 'Aisha',   'Khan',     '1998-04-12', 'female',      '12 Collins Street',  'Melbourne',   'VIC', '3000', 'aisha.khan@example.com',     '0412345678', 1, 1, 1, 1, 0, 'React and Vue experience', 'New', '2026-11-20 09:15:00'),
  ('WD101', 'Liam',    'Nguyen',   '2001-09-03', 'male',        '45 George Street',   'Sydney',      'NSW', '2000', 'liam.nguyen@example.com',    '0423456789', 1, 1, 0, 1, 1, NULL,                       'Current', '2026-11-21 14:02:00'),
  ('UX202', 'Sara',    'Ahmed',    '1995-01-25', 'female',      '8 Queen Street',     'Brisbane',    'QLD', '4000', 'sara.ahmed@example.com',     '0434567890', 0, 1, 1, 0, 1, 'Figma, user research',     'New', '2026-11-23 10:47:00'),
  ('UX202', 'Noah',    'Smith',    '1990-11-30', 'male',        '23 Hay Street',      'Perth',       'WA',  '6000', 'noah.smith@example.com',     '0445678901', 1, 1, 1, 0, 1, 'Adobe XD',                 'Final', '2026-11-24 16:30:00'),
  ('RE201', 'Fatima',  'Ali',     '1988-06-14', 'female',      '101 King William St','Adelaide',    'SA',  '5000', 'fatima.ali@example.com',     '0456789012', 0, 0, 0, 1, 1, 'Solar farm commissioning', 'Current', '2026-11-26 11:05:00'),
  ('RE201', 'Jack',    'Brown',    '1985-02-08', 'male',        '7 Elizabeth Street', 'Hobart',      'TAS', '7000', 'jack.brown@example.com',     '0467890123', 0, 0, 0, 0, 1, 'Wind turbine maintenance', 'New', '2026-11-28 08:40:00'),
  ('DA301', 'Mei',     'Chen',     '1999-07-19', 'female',      '33 Smith Street',    'Darwin',      'NT',  '0800', 'mei.chen@example.com',       '0478901234', 0, 0, 0, 1, 1, 'Python, SQL, Power BI',    'New', '2026-12-01 13:22:00'),
  ('DA301', 'Omar',    'Hassan',   '1993-12-02', 'male',        '5 Northbourne Ave',  'Canberra',    'ACT', '2600', 'omar.hassan@example.com',    '0489012345', 1, 0, 0, 1, 1, 'Tableau',                  'Final', '2026-12-02 15:10:00'),
  ('WD101', 'Zara',    'Smith',    '2003-03-27', 'undisclosed', '19 Chapel Street',   'Geelong',     'VIC', '3220', 'zara.smith@example.com',     '0490123456', 1, 1, 1, 0, 0, NULL,                       'New', '2026-12-04 09:55:00'),
  ('DA301', 'Ethan',   'Wilson',   '1997-08-15', 'male',        '60 Flinders Street', 'Townsville',  'QLD', '4810', 'ethan.wilson@example.com',   '0401234567', 0, 0, 1, 1, 0, 'R and statistics',         'Current', '2026-12-05 17:35:00');
