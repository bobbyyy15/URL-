<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ken Patrick Joshua N. Gaa - Resume</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #0d1117;
      color: #e6edf3;
      margin: 0;
      padding: 0;
    }
    .container {
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: 20px;
      padding: 40px;
    }
    .box {
      background-color: #161b22;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 122, 204, 0.4);
    }
    h1, h2 {
      margin: 0 0 10px;
      color: #58a6ff;
    }
    h3 {
      margin: 10px 0 5px;
      color: #79c0ff;
    }
    p, li {
      font-size: 14px;
      line-height: 1.6;
    }
    ul {
      padding-left: 20px;
    }
    a {
      color: #58a6ff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    .language-bar {
      margin: 10px 0;
    }
    .bar {
      background: #30363d;
      border-radius: 5px;
      overflow: hidden;
      height: 10px;
    }
    .bar span {
      display: block;
      height: 100%;
      background: #58a6ff;
    }
    .profile-pic {
      display: block;
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      margin: 0 auto 15px;
      border: 3px solid #58a6ff;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left Column -->
    <div>
      <div class="box">
        <img src="me.jpg" alt="Ken Patrick Joshua N. Gaa" class="profile-pic">
        <h2>Ken Patrick Joshua N. Gaa</h2>
        <p><strong>Summary of Qualifications</strong><br>
          Experienced in database administration, ensuring security, integrity, and performance. Skilled in database design, optimization, and automation for efficient data management. Strong problem-solving skills and ability to collaborate with developers and IT teams.
        </p>
      </div>

      <div class="box">
        <h3>Contact</h3>
        <p>042 Tulip St<br>Balayan, Batangas</p>
        <p>📞 09939585196</p>
        <p>✉️ <a href="mailto:kengaa1517@gmail.com">kengaa1517@gmail.com</a></p>
        <p><a href="https://linkedin.com/in/kengaa17" target="_blank">LinkedIn</a></p>
        <p><a href="https://behance.net/kengaa15" target="_blank">Behance</a></p>
      </div>

      <div class="box">
        <h3>Skills</h3>
        <ul>
          <li>Programming</li>
          <li>Mastery of Data Science</li>
          <li>Graphic Design</li>
          <li>Database Management Systems: MySQL, PostgreSQL, SQL Server</li>
          <li>Database Administration: Performance tuning, query optimization, indexing</li>
          <li>Security & Access Control: User roles, authentication, encryption</li>
          <li>Backup & Recovery: Recovery planning, data integrity management</li>
        </ul>
      </div>
    </div>

    <!-- Right Column -->
    <div>
      <div class="box">
        <h3>Profile</h3>
        <p>An aspiring data scientist with a strong foundation in computer science and exposure to data analysis, SQL, and problem-solving. Skilled in collaborative projects, leadership, and applying technical knowledge to real-world problems.</p>
      </div>

      <div class="box">
        <h3>Education</h3>
        <p><strong>Batangas State University - Alangilan Campus</strong><br>
        Bachelor of Science in Computer Science (2023 - Present)<br>
        <em>Relevant Coursework:</em> Database Management Systems, System Analysis and Design, Data Structures and Algorithms, Information Security and Data Privacy</p>
      </div>

      <div class="box">
        <h3>Organizations</h3>
        <p>JPCS Member (2023 - Present)</p>
      </div>

      <div class="box">
        <h3>Languages</h3>
        <p>Filipino</p>
        <div class="language-bar">
          <div class="bar"><span style="width:100%"></span></div>
        </div>
        <p>English</p>
        <div class="language-bar">
          <div class="bar"><span style="width:80%"></span></div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>