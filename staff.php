<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
    <link rel="icon" type="image/png" href="bestlog.png" />    <link rel="stylesheet" href="style.css" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Our Staff | Tekini_x Coding Solutions</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #eef2f6;
      line-height: 1.6;
    }

    header {
      background: linear-gradient(135deg, #0077cc, #005fa3);
      color: white;
      padding: 60px 20px;
      text-align: center;
      border-bottom: 4px solid #004a7f;
    }

    header h1 {
      font-size: 40px;
      margin-bottom: 10px;
    }

    header p {
      font-size: 18px;
      opacity: 0.9;
    }

    .staff-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      padding: 50px 20px;
      max-width: 1200px;
      margin: auto;
    }

    .staff-card {
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      text-align: center;
      padding: 30px 20px;
      transition: all 0.3s ease;
    }

    .staff-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 16px 24px rgba(0,0,0,0.15);
    }

    .staff-card img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #0077cc;
      margin-bottom: 15px;
    }

    .staff-card h2 {
      font-size: 22px;
      margin: 10px 0 5px;
      color: #222;
    }

    .staff-card .position {
      font-size: 16px;
      font-weight: bold;
      color: #0077cc;
      margin-bottom: 15px;
    }

    .staff-card p {
      font-size: 15px;
      color: #555;
      padding: 0 10px;
    }

    @media screen and (max-width: 480px) {
      header h1 {
        font-size: 30px;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Meet Our Staff</h1>
  <p>Passionate mentors shaping the next generation of developers.</p>
</header>

<?php include 'db.php'; ?>
<section class="staff-grid">
  <?php
  $result = $conn->query("SELECT * FROM staff ORDER BY id ");
  while ($row = $result->fetch_assoc()):
  ?>
    <div class="staff-card">
      <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['staff_name']); ?>">
      <h2><?php echo htmlspecialchars($row['staff_name']); ?></h2>
      <p class="position"><?php echo htmlspecialchars($row['role']); ?></p>
        <p class="position"><?php echo htmlspecialchars($row['contact']); ?></p>
      <p><?php echo htmlspecialchars($row['description']); ?></p>
    </div>
  <?php endwhile; ?>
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
