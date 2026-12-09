-- File: jobs_table.sql
-- Author: Zainab Umar, Group G03
-- Purpose: Creates the jobs table and adds the four job listings
--          shown on jobs.php (WD101 and UX202 by Zainab Umar,
--          RE201 and DA301 originally written by Marwah in Part 1).
-- Lists (responsibilities and requirements) are stored as items separated by |

DROP TABLE IF EXISTS jobs;
CREATE TABLE jobs (
    job_id           INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,  -- automatic number, keeps the Part 1 order
    job_ref          CHAR(5)      NOT NULL UNIQUE,  -- reference number, e.g. WD101
    title            VARCHAR(100) NOT NULL,  -- job title
    salary           VARCHAR(100) NOT NULL,  -- salary range as shown on the page
    reporting_line   VARCHAR(100) NOT NULL,  -- who the role reports to
    about_role       TEXT         NOT NULL,  -- "About the Role" paragraph
    responsibilities TEXT         NOT NULL,  -- Key Responsibilities list
    essential_req    TEXT         NOT NULL,  -- Essential Requirements list
    preferable_req   TEXT         NOT NULL   -- Preferable Requirements list
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- The four job listings from the Part 1 jobs page
INSERT INTO jobs (job_ref, title, salary, reporting_line, about_role, responsibilities, essential_req, preferable_req) VALUES
(
    'WD101',
    'Front-End Web Developer',
    'AUD $85,000 to $100,000 per year, plus superannuation',
    'Head of Digital Platforms',
    'Build and maintain our public websites so people can learn about our clean energy solutions, follow our solar and wind projects, and join community programs. You will turn designs into fast, accessible and responsive web pages.',
    'Build responsive web pages from design mock-ups using semantic HTML5 and CSS3.|Keep project information pages up to date, including project locations, capacity and progress.|Make sure pages follow WCAG 2.2 AA guidelines so people with disabilities can use them.|Improve page speed and reduce unnecessary resource use through lightweight code and optimised images.|Use Git and GitHub to manage code and review teammates'' work.|Work with designers and the communications team on public campaigns.',
    'Bachelor''s degree in IT, Computer Science or a related field, or equivalent experience.|At least two years of front-end development experience.|Strong skills in HTML5, CSS3 and responsive design.|Working knowledge of web accessibility standards.|Experience with Git version control.',
    'Experience with JavaScript frameworks such as React or Vue.|Knowledge of sustainable web design practices.|Experience with a content management system such as WordPress.|Interest in renewable energy or climate action.'
),
(
    'UX202',
    'UX/UI Designer',
    'AUD $90,000 to $110,000 per year, plus superannuation',
    'Head of Digital Platforms',
    'Design clear, inclusive digital experiences that help the public understand clean energy and take part in community programs. You will research user needs and design layouts for our websites and engagement tools.',
    'Run user research and usability testing with community members and customers.|Create wireframes, prototypes and final designs for web pages and online forms.|Design clear visual displays of energy data, including savings calculators and project dashboards.|Maintain the company design system so pages look consistent and on-brand.|Design for accessibility, including colour contrast, readable text and keyboard use.|Hand finished designs over to developers and support them during implementation.',
    'Degree in Design, Human-Computer Interaction or a related field.|At least three years of UX/UI design experience.|Skills in Figma or a similar design tool.|A portfolio demonstrating user-centred design work.|Understanding of inclusive and accessible design.',
    'Experience designing data visualisations.|Basic knowledge of HTML and CSS.|Experience with community or public-sector engagement projects.|Knowledge of the renewable energy industry.'
),
(
    'RE201',
    'Renewable Energy Project Engineer',
    'AUD $95,000 to $115,000 per year, plus superannuation',
    'Director of Operations',
    'Lead the design and implementation of solar and wind energy projects across Australia. You will work closely with contractors, local councils, and community groups to deliver sustainable energy solutions that reduce carbon emissions and improve energy efficiency.',
    'Design and oversee renewable energy installations including solar farms and wind turbines.|Conduct feasibility studies and prepare technical reports for stakeholders.|Ensure compliance with Australian energy regulations and safety standards.|Collaborate with project managers and engineers to meet deadlines and budgets.|Monitor system performance and recommend improvements.',
    'Bachelor''s degree in Electrical, Mechanical, or Renewable Energy Engineering.|Minimum three years of project engineering experience.|Strong knowledge of solar PV and wind energy systems.|Excellent communication and teamwork skills.',
    'Experience with energy storage solutions.|Knowledge of sustainable construction practices.|Interest in community-based renewable projects.'
),
(
    'DA301',
    'Data Analyst – Energy Systems',
    'AUD $75,000 to $90,000 per year, plus superannuation',
    'Head of Analytics',
    'Analyse energy production and consumption data to help optimise renewable energy systems. You will provide insights that guide decision-making, improve efficiency, and support the company''s mission of delivering affordable clean energy solutions.',
    'Collect and analyse data from solar, wind, and storage systems.|Develop dashboards and reports for management and stakeholders.|Identify trends and recommend strategies to improve efficiency.|Work with engineers to validate system performance data.|Ensure data accuracy and maintain secure databases.',
    'Bachelor''s degree in Data Science, Statistics, or a related field.|Proficiency in SQL and data visualisation tools.|Strong analytical and problem-solving skills.|Ability to communicate insights clearly to non-technical audiences.',
    'Experience with Python or R for data analysis.|Knowledge of renewable energy systems.|Interest in sustainability and climate action.'
);
