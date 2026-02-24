<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login Result</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      font-family: 'Poppins', sans-serif;
      color: #fff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .card {
      border-radius: 20px;
      background: rgba(20, 20, 35, 0.9);
      backdrop-filter: blur(8px);
      box-shadow: 0 0 25px rgba(138, 43, 226, 0.8);
      padding: 30px;
      width: 100%;
      max-width: 500px;
      color: #fff;
      text-align: center;
    }
    h1 {
      font-weight: 700;
      font-size: 1.8rem;
      margin-bottom: 20px;
      background: linear-gradient(to right, #00f260, #0575e6, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .message {
      background: rgba(0,0,0,0.3);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
    }
    .btn-custom {
      display: inline-block;
      padding: 12px 24px;
      border-radius: 10px;
      background: linear-gradient(90deg, #ff00cc, #333399);
      border: none;
      color: #fff;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn-custom:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(255,0,204,0.9), 0 0 40px rgba(51,51,153,0.9);
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Admin Login</h1>
    <div class="message">
      <?php
        include 'dbconnect.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            try {
                $conn = new PDO("mysql:host=$servername;port=3307;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $username_input = $_POST['username'];
                $password_input = $_POST['password'];
                $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
                $stmt->execute([$username_input]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && $user['password'] === $password_input) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['logged_in'] = true;

                    header("Location: admin_menu.php");
                    exit();
                } else {
                    echo "<p style='color: #ff4b5c;'>❌ Invalid username or password. Please try again.</p>";
                    echo "<a href='admin_login.html' class='btn-custom'>⬅ Back to login</a>";
                }
            }
            catch(PDOException $e) {
                echo "<p style='color: #ff4b5c;'>Database error: " . $e->getMessage() . "</p>";
                echo "<a href='admin_login.html' class='btn-custom'> Back to login</a>";
            }
        }
        else {
            echo "<p>Please use the login form to access this page.</p>";
            echo "<a href='admin_login.html' class='btn-custom'>Go to login form</a>";
        }
      ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
