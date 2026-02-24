<?php
session_start();

// Ensure users are logged in to access this page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Menu</title>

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
      max-width: 600px;
      color: #fff;
      text-align: center;
    }
    h1 {
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 20px;
      background: linear-gradient(to right, #00f260, #0575e6, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .menu a {
      display: block;
      margin: 12px 0;
      padding: 14px;
      border-radius: 10px;
      background: linear-gradient(90deg, #ff00cc, #333399);
      color: #fff;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }
    .menu a:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(255,0,204,0.9), 0 0 40px rgba(51,51,153,0.9);
    }
    .footer {
      margin-top: 20px;
      font-size: 0.85rem;
      color: #bbb;
    }
  </style>
</head>
<body>
  <div class="card">
    <h1> Admin Panel </h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <div class="menu">
      <a href="search_form.php"> Search for Teams or Participants</a>
      <a href="view_participants_edit_delete.php"> View / Edit / Delete Participants</a>
      <a href="index.html"> Back to Main Site</a>
      <a href="logout.php"> Logout</a>
    </div>

    <div class="footer">UK E-Sports League — Admin Portal</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
