<!DOCTYPE html>
<!--
    about.php - About Us page for the Evergreen Energy website (converted to php by Marwah)
    Author:  Rayahen Raad (Team leader), Group G03
    Unit:    COS10026 Web Technology Project
    Purpose: Introduces the group, its members, their roles and contributions

-->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Meet Group G03, the team behind the Evergreen Energy careers website: members, roles, contributions and how we worked together.">
    <meta name="keywords" content="Evergreen Energy, about us, Group G03, team, sustainable energy, clean energy careers">
    <meta name="author" content="Rayahen Raad, Group G03">
    <title>About Us | Evergreen Energy</title>
    <!-- 1. EXTERNAL CSS: the one shared stylesheet for every page -->
    <link rel="stylesheet" href="css/styles.css">
    <!-- 2. INTERNAL (embedded) CSS: a <style> block used only on the About Us page -->
    <style>
        .slogan {
            margin-top: -8px;
            font-size: 1.1em;
            font-style: italic;
            color: #2e7d46;
        }
    </style>
</head>
<body class="about">
    <a href="#main" class="skip-link">Skip to main content</a>

    <!-- ===== Shared header and navigation (header.inc) ===== -->
    <?php include 'header.inc'; ?>

    <main id="main">
        <h1>About Us</h1>
        <p class="slogan">Your Career. Our Future. One Clean Energy Future</p>

        <!-- ===== Group introduction ===== -->
        <section class="group-intro" aria-labelledby="group-heading">
            <div class="group-logo">
                <img src="images/logo.png" alt="Evergreen Energy logo: a wind turbine, sun, leaves and water inside a circle" width="200" height="200">
                <p class="logo-caption">Our shared brand, used across every page</p>
            </div>
            <div>
                <h2 id="group-heading">Our Group</h2>
                <p>We are Group G03, five students who came together to build the careers website for <strong>Evergreen Energy</strong>, a clean energy company growing its technology team. Each of us owned one part of the site, and we shared one brand, one stylesheet and one goal: a site that makes applying for a clean energy career simple.</p>
                <!-- Nested list: group details, with the class details inside -->
                <ul class="group-info">
                    <li><strong>Group name:</strong> G03
                        <ul>
                            <li><strong>Team leader:</strong> Rayahen Raad</li>
                            <li><strong>Unit:</strong> COS10026 Web Technology Project</li>
                            <li><strong>Class:</strong>
                                <ul>
                                    <li><strong>Days:</strong> Sunday and Tuesday</li>
                                    <li><strong>Time:</strong> 9:00 am to 11:00 am</li>
                                    <li><strong>Tutor:</strong> Dr Hamada Al Absi</li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== Project at a glance ===== -->
        <section aria-labelledby="glance-heading">
            <h2 id="glance-heading">Project at a Glance</h2>
            <ul class="team-stats">
                <li><strong>5</strong> team members</li>
                <li><strong>4</strong> web pages</li>
                <li><strong>1</strong> shared stylesheet</li>
                <li><strong>1</strong> GitHub repository</li>
            </ul>
        </section>

        <!-- ===== Members and contributions ===== -->
        <section aria-labelledby="members-heading">
            <h2 id="members-heading">Members and Contributions</h2>
            <div class="table-wrapper">
            <table class="members-table">
                <caption>Group G03 members, their roles and the part of the site each person built</caption>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Team role</th>
                        <th>Contribution</th>
                        <th>Main file</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- 3. INLINE CSS: a style attribute that bolds the team leader's row -->
                    <tr style="font-weight: bold;">
                        <th>Rayahen Raad</th>
                        <td><span class="student-id">106729165</span></td>
                        <td>Team leader</td>
                        <td>About Us page, shared stylesheet</td>
                        <td><code>about.php</code></td>
                    </tr>
                    <tr>
                        <th>Redha Waseem</th>
                        <td><span class="student-id">106389158</span></td>
                        <td>Team member</td>
                        <td>Home page</td>
                        <td><code>index.php</code></td>
                    </tr>
                    <tr>
                        <th>Marwa Noor Nasir</th>
                        <td><span class="student-id">106245690</span></td>
                        <td>Team member</td>
                        <td>Shared header and footer, assisted with redha</td>
                        <td><code>header.inc</code>, <code>footer.inc</code></td>
                    </tr>
                    <tr>
                        <th>Hiba Imran Ahmad</th>
                        <td><span class="student-id">106246499</span></td>
                        <td>Team member</td>
                        <td>Job application page</td>
                        <td><code>apply.php</code></td>
                    </tr>
                    <tr>
                        <th>Zainab Umar</th>
                        <td><span class="student-id">106194213</span></td>
                        <td>Team member</td>
                        <td>Job descriptions page</td>
                        <td><code>jobs.php</code></td>
                    </tr>
                </tbody>
            </table>
            </div>

            <!-- Definition list: each member's contribution and a quote in their first language.
                 lang marks the language (ar = Arabic, ur = Urdu) and dir="rtl" sets right-to-left text. -->
            <h3>What Each of Us Built, in Our Own Words</h3>
            <dl class="contributions">
                <dt>Rayahen Raad <span class="member-role">(team leader)</span></dt>
                <dd>Built the About Us page and the shared stylesheet, owned the GitHub repository, and reviewed and merged each member's pull request into the main branch.</dd>
                <dd class="member-quote">
                    <p class="quote-original" lang="ar" dir="rtl">
                        الي يزرع شجر وهو يدري ماراح يگعد بظلها، هذا على الأقل بدأ يفهم معنى الحياة.
                    </p>
                    <p class="quote-translation">English translation: <q>The one who plants trees knowing they will never sit in their shade has at least begun to understand the meaning of life.</q></p>
                </dd>

                <dt>Redha</dt>
                <dd>Built the Home page, including the hero banner, the projects and branch tables, the office locations and the team testimonial.</dd>
                <dd class="member-quote">
                    <p class="quote-original" lang="ur" dir="rtl">
                        ہر چیز ہے محوِ خود نمائی<br>
                        ہر ذرہ شہیدِ کبریائی
                    </p>
                    <p class="quote-translation">English translation: <q>Every particle of nature reflects the greatness of its Creator, so nature deserves respect.</q></p>
                </dd>

                <dt>Marwa</dt>
                <dd>Designed the shared header, navigation bar and footer used on every page, and added the Renewable Energy Project Engineer and Data Analyst job listings and the Home page sustainability section.</dd>
                <dd class="member-quote">
                    <p class="quote-original" lang="ur" dir="rtl">
                        وقت تو وقت پر بدلتا ہے لیکن انسان کسی بھی وقت بدل سکتا ہے۔
                    </p>
                    <p class="quote-roman" lang="ur-Latn"><em>Waqt to waqt per badalta hai lekin insaan kisi bhi waqt badal sakta hai.</em></p>
                    <p class="quote-translation">English translation: <q>Time changes at its time but a person can change any time.</q></p>
                </dd>

                <dt>Hiba</dt>
                <dd>Built the Job Application page: the form, its validation patterns and its Grid and Flexbox layout.</dd>
                <dd class="member-quote">
                    <p class="quote-original" lang="ur" dir="rtl">
                        قدرت كا تحفظ، انسانيت كا تحفظ ہے
                    </p>