# G03 Evergreen Energy: Part 2

COS10026 Web Technology Project, Group G03.

Part 2 converts the Part 1 HTML and CSS careers website for **Evergreen Energy**, a sustainable energy solutions company, into a server-side PHP website backed by a MySQL database.

## Team

| Member | Student ID | Part 2 work | Main files |
|---|---|---|---|
| Rayahen Raad (team leader) | 106729165 | HR manager login and logout, users database, merging and testing | `login.php`, `logout.php`, `functions.inc`, `users.sql` |
| Redha Waseem | 106389158 | Home page with greeting banner, HR manager page | `index.php`, `manage.php`, `css/manage-styles.css` |
| Marwa Noor Nasir | 106245690 | About Us page in PHP, shared header and footer, database settings, members and branches tables | `about.php`, `header.inc`, `footer.inc`, `settings.php`, `members_table.sql`, `branch_info.sql` |
| Hiba Imran Ahmad | 106246499 | Job application processing and the EOI database | `process_eoi.php`, `eoi_table.sql` |
| Zainab Umar | 106194213 | Job descriptions page, apply page and the jobs database | `jobs.php`, `apply.php`, `jobs_table.sql` |

The shared stylesheet `css/styles.css` was built by everyone, with each member styling their own page.

Project board: [Jira G03 backlog](https://dragqon.atlassian.net/jira/software/projects/G03/boards/4/backlog)

## Folder structure

```
project2/
├── index.php            Home page (greeting banner, branch contacts from the database)
├── jobs.php             Job descriptions, loaded from the jobs table
├── apply.php            Job application form (EOI)
├── process_eoi.php      Validates the form and saves the EOI
├── about.php            About Us, team table loaded from the members table
├── login.php            HR manager login
├── logout.php           Ends the manager session
├── manage.php           HR manager page: list, sort and delete EOIs
├── header.inc           Shared header and navigation bar
├── footer.inc           Shared footer
├── settings.php         Database connection settings
├── functions.inc        Shared database and session helpers
├── branch_info.inc      Prints the branch rows on the Home page
├── members_table.inc    Prints the team rows on About Us
├── *.sql                Table definitions and starting data
├── css/
│   ├── styles.css       Shared stylesheet for every page
│   └── manage-styles.css
└── images/
```

## Running the site locally (XAMPP)

1. Copy the `project2` folder into XAMPP's `htdocs` folder.
   - Mac: `/Applications/XAMPP/xamppfiles/htdocs/project2`
   - Windows: `C:\xampp\htdocs\project2`
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Create the database `g03_evergreen` (for example in phpMyAdmin at `http://localhost/phpmyadmin`).
4. Import these files from `project2/` into `g03_evergreen`, in this order:
   1. `jobs_table.sql`
   2. `eoi_table.sql`
   3. `users.sql`
   4. `members_table.sql`
   5. `branch_info.sql`

   Each file can be re-imported safely; it replaces its own table.
5. Open `http://localhost/project2/index.php`.

The connection details in `settings.php` match a default XAMPP install: host `localhost`, user `root`, empty password, database `g03_evergreen`.

## HR manager login (test accounts)

Log in at `login.php` to reach `manage.php`.

| Username | Password |
|---|---|
| `manager` | `Manager@2026` |
| `admin` | `Admin@2026` |

Passwords are stored as bcrypt hashes, never as plain text. Repeated wrong passwords lock the account for 5 minutes.

## Features

- Shared PHP header and footer on every page, with the current page highlighted
- Job listings, team members and branch contacts all come from MySQL tables
- Server-side validation and sanitising of every application field
- Each application is saved with an EOI number shown to the applicant
- HR manager area protected by login, with session timeout and logout
- Managers can list, sort and delete EOIs
- Innovations: time-based greeting on the Home page, and "Show more" job cards whose Apply buttons pre-select the job
