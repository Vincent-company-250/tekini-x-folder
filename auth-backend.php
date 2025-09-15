<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "bugesera_db";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$message = "";

function is_valid_email($email) {
  return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_strong_password($password) {
  return strlen($password) >= 6;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $action = $_POST["action"];
  $email = trim($_POST["email"]);
  $password_input = $_POST["password"];

  if ($action === "signup") {
    $fullname = trim($_POST["fullname"]);

    if (empty($fullname) || empty($email) || empty($password_input)) {
      $message = "<p class='error'>❌ All fields are required.</p>";
    } elseif (!is_valid_email($email)) {
      $message = "<p class='error'>❌ Invalid email format.</p>";
    } elseif (!is_strong_password($password_input)) {
      $message = "<p class='error'>❌ Password must be at least 6 characters long.</p>";
    } else {
      $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
      $check->bind_param("s", $email);
      $check->execute();
      $check->store_result();

      if ($check->num_rows > 0) {
        $message = "<p class='error'>❌ Email already registered.</p>";
      } else {
        $password = password_hash($password_input, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $fullname, $email, $password);

        if ($stmt->execute()) {
          $message = "<p class='success'>✅ Account created successfully.</p>";
        } else {
          $message = "<p class='error'>❌ Error: " . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
      }

      $check->close();
    }

  } elseif ($action === "login") {
    if (empty($email) || empty($password_input)) {
      $message = "<p class='error'>❌ Both email and password are required.</p>";
    } elseif (!is_valid_email($email)) {
      $message = "<p class='error'>❌ Invalid email format.</p>";
    } else {
      $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $stmt->store_result();

      if ($stmt->num_rows === 1) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        if (password_verify($password_input, $hashed_password)) {
            header("Location: apply.php");
           exit(); // STOP script after redirect
          //$message = "<p class='success'>✅ Login successful!</p>";


        } else {
          $message = "<p class='error'>❌ Incorrect password.</p>";
        }
      } else {
        $message = "<p class='error'>❌ Email not found.</p>";
      }

      $stmt->close();
    }
  }
}

$conn->close();
?>
