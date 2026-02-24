<?php
session_start();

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
  <title>Update Participant Score</title>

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
    h1, h2 {
      font-weight: 700;
      margin-bottom: 20px;
      background: linear-gradient(to right, #00f260, #0575e6, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .btn-custom {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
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
    .message {
      margin: 15px 0;
      padding: 12px;
      border-radius: 10px;
      background: rgba(0,0,0,0.3);
    }
    .success { color: #0f0; }
    .error { color: #ff4b5c; }
  </style>
</head>
<body>
  <div class="card">
    <a href="view_participants_edit_delete.php" class="btn-custom mb-3"> Back to view participant</a>
    <h1>Update Participant Score</h1>

    <?php
      include 'dbconnect.php';

      try {
          $conn = new PDO("mysql:host=$servername;port=3307;dbname=$database", $username, $password);
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          if ($_SERVER['REQUEST_METHOD'] == 'POST') {
              $id = $_POST['id'];
              $kills = $_POST['kills'];
              $deaths = $_POST['deaths'];

              $stmt = $conn->prepare("UPDATE participant SET kills = ?, deaths = ? WHERE id = ?");
              $result = $stmt->execute([$kills, $deaths, $id]);

              if ($result) {
                  echo "<h2> Participant updated successfully!</h2>";
                  echo "<div class='message success'>Kills: " . htmlspecialchars($kills) . " | Deaths: " . htmlspecialchars($deaths) . "</div>";
                  echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
              } else {
                  echo "<div class='message error'> Update failed. Please try again.</div>";
                  echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
              }
          } else {
              if (isset($_GET['id'])) {
                  $id = $_GET['id'];
                  $stmt = $conn->prepare("SELECT * FROM participant WHERE id = ?");
                  $stmt->execute([$id]);
                  $participant = $stmt->fetch(PDO::FETCH_ASSOC);

                  if ($participant) {
                      $firstname = $participant['firstname'];
                      $surname = $participant['surname'];
                      $kills = $participant['kills'] ?? 0;
                      $deaths = $participant['deaths'] ?? 0;
                      $participant_id = $participant['id'];

                      include "edit_participant_form.php";
                  } else {
                      echo "<div class='message error'> Participant not found.</div>";
                      echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
                  }
              } else {
                  echo "<div class='message error'>⚠ No participant ID provided.</div>";
                  echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
              }
          }
      } catch(PDOException $e) {
          echo "<div class='message error'>Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
      }
    ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
