<!DOCTYPE html>
<html lang="en">
<head>
    
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="icon" type="image/png" href="bestlog.png" />
  <title>Apply Now</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
      min-height: 100vh;
    }

    form {
      background: white;
      padding: 30px;
      border-radius: 12px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    form h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #0066cc;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px 14px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #0066cc;
      box-shadow: 0 0 5px rgba(0, 102, 204, 0.3);
    }

    button {
      width: 100%;
      background-color: #0066cc;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 10px;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #004d99;
    }

    @media (max-width: 600px) {
      form {
        padding: 20px;
      }

      input, select, textarea {
        font-size: 0.95rem;
      }

      button {
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

  <form action="applys.php" method="POST">
    <h2>Apply Now  <span style="background:blue;color:#fff;padding:10px 12px;"> Tekini_X </span></h2>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="phone" placeholder="Phone Number" required>

    <select name="course" required>
      <option value="">Select Course</option>
      <option value="FULL-stack Web2">FULL-stack Web2</option>
      <option value="Web3 Development">Web3 Development</option>
      <option value="UI/UX Design">UI/UX Design</option>
      <option value="Electrical Technology">Electrical Technology</option>
      <option value="Mobile Technology">Mobile Technology</option>
    </select>

    <textarea name="message" rows="4" placeholder="Why do you want to join?" required></textarea>

    <button type="submit" name="submit">Submit Application</button>
  </form>

</body>
</html>
