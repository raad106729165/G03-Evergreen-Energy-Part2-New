-- Jobs table for jobs.php
-- Lists (responsibilities and requirements) are stored as items separated by |

CREATE TABLE IF NOT EXISTS jobs (
    job_ref          CHAR(5)      NOT NULL PRIMARY KEY,
    title            VARCHAR(100) NOT NULL,
    salary           VARCHAR(100) NOT NULL,
    reporting_line   VARCHAR(100) NOT NULL,
    about_role       TEXT         NOT NULL,
    responsibilities TEXT         NOT NULL,
    essential_req    TEXT         NOT NULL,
    preferable_req   TEXT         NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
