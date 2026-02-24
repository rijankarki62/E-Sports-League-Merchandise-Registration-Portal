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
  <title>Search</title>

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
    }
    h1, h2 {
      font-weight: 700;
      margin-bottom: 15px;
      background: linear-gradient(to right, #00f260, #0575e6, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    label, p {
      margin-top: 10px;
      font-weight: 500;
    }
    input[type="text"] {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: none;
      margin: 8px 0 16px;
    }
    .btn-custom {
      display: inline-block;
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      background: linear-gradient(90deg, #ff00cc, #333399);
      border: none;
      color: #fff;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-custom:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(255,0,204,0.9), 0 0 40px rgba(51,51,153,0.9);
    }
    .back-link {
      display: block;
      text-align: center;
      margin-bottom: 20px;
      color: #0dcaf0;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="card">
    <a href="admin_menu.php" class="back-link">⬅ Back to Admin Menu</a>
    <h1>Search Portal</h1>

    <h2> Search for a Participant</h2>
    <form action="search_result.php" method="POST">
      <p>Participant firstname or surname</p>
      <input type="text" name="firstname_surname">
      <!-- keep hidden input -->
      <input type="hidden" name="participant" value="1">
      <input type="submit" value="Search Participant" class="btn-custom">
    </form>

    <h2> Search for a Team</h2>
    <form action="search_result.php" method="POST">
      <p>Team name</p>
      <input type="text" name="team">
      <input type="submit" value="Search Team" class="btn-custom">
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
