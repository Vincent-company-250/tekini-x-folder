<?php
include 'db.php'; // Ensure this file connects $conn to your database

$courses = [];
$result = $conn->query("SELECT * FROM courses ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="bestlog.png" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Tekini_x Coding Solutions</title>
    <link rel="stylesheet" href="style12.css" />
    <script>
      function toggleMenu() {
        const nav = document.getElementById('nav');
        nav.classList.toggle('show');
      }

      function scrollToCourses() {
        document.getElementById('courses').scrollIntoView({ behavior: 'smooth' });
      }
    </script>
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <span style="background-color: blue;border-radius: 5px;
        width: 300px;
        padding:10px 12px;
        cursor: pointer;
      ;">
       Tekini_x Solution
      <!--</span><br> Tekini_x Coding Solutions-->
    </div>
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <nav id="nav">
      <a href="#about">About</a>
      <a href="#courses">Courses</a>
      <a href="staff.php">👮‍♀️ View Staff</a>
      <a href="#contact">Contact</a>
      <a href="auth.php"><button>Login</button></a>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Unlock Your Future in Tech</h1>
      <p>Join Tekini_x Coding Solutions to master Web2 and Web3 development</p>
      <button onclick="scrollToCourses()">Get Started</button>
    </div>
  </section>

  <section class="features" id="about">
    <h2>Why Choose Us?</h2>
    <div class="feature-grid">
      <div class="feature">
        <img src="https://img.icons8.com/ios-filled/50/000000/classroom.png"/>
        <h3>Expert Instructors</h3>
        <p>Learn from real industry professionals.</p>
      </div>
      <div class="feature">
        <img src="https://img.icons8.com/ios-glyphs/50/000000/source-code.png"/>
        <h3>Hands-On Projects</h3>
        <p>Practice with real coding challenges.</p>
      </div>
      <div class="feature">
        <img src="https://img.icons8.com/ios/50/000000/blockchain-technology.png"/>
        <h3>Web3 Ready</h3>
        <p>Understand blockchain & smart contracts.</p>
      </div>
      <div class="feature">
        <img src="https://img.icons8.com/ios-glyphs/50/000000/job.png"/>
        <h3>Career Support</h3>
        <p>Get guidance to land your dream job.</p>
      </div>
    </div>
  </section>

  <section class="courses" id="courses">
    <h2>Our Courses</h2>
    <div class="course-list">
      <?php if (count($courses) > 0): ?>
        <?php foreach ($courses as $course): ?>
          <div class="course-card">
            <h3><?= htmlspecialchars($course['title']) ?></h3>
            <?php if (!empty($course['subtitle'])): ?>
              <h4><?= htmlspecialchars($course['subtitle']) ?></h4>
            <?php endif; ?>
            <p><strong>Topics:</strong> <?= nl2br(htmlspecialchars($course['topics'])) ?></p>
            <p><strong>Duration:</strong> <?= htmlspecialchars($course['duration']) ?></p>
            <p><strong>Amount:</strong> <?= htmlspecialchars($course['amount']) ?></p>
            <a href="apply.php"><button class="apply-btn">Apply</button></a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No courses available at the moment.</p>
      <?php endif; ?>
    </div>
  </section>

  <footer id="contact">
    <div class="footer-container">
      <div class="footer-text">
        <p>&copy; 2025 Bugesera Coding Academy. All rights reserved.</p>
      </div>
      <div class="footer-social">
        <a href="#" target="_blank" aria-label="Facebook">
          <img src="https://img.icons8.com/ios-filled/30/ffffff/facebook.png" alt="Facebook" />
        </a>
        <a href="#" target="_blank" aria-label="Twitter">
          <img src="https://img.icons8.com/ios-filled/30/ffffff/twitter.png" alt="Twitter" />
        </a>
        <a href="https://www.instagram.com/direct/t/17844807083827372/" target="_blank" aria-label="Instagram">
          <img src="https://img.icons8.com/ios-filled/30/ffffff/instagram-new.png" alt="Instagram" />
        </a>
        <a href="#" target="_blank" aria-label="LinkedIn">
          <img src="https://img.icons8.com/ios-filled/30/ffffff/linkedin.png" alt="LinkedIn" />
        </a>
      </div>
    </div>
  </footer>
</body>
</html>
