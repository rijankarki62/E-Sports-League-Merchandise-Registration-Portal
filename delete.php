<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Participant</title>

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
      box-shadow: 0 0 25px rgba(255, 0, 102, 0.8);
      padding: 30px;
      width: 100%;
      max-width: 600px;
      text-align: center;
    }
    h1, h2 {
      font-weight: 700;
      margin-bottom: 20px;
      background: linear-gradient(to right, #ff416c, #ff4b2b, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .message {
      margin: 15px 0;
      padding: 12px;
      border-radius: 10px;
      background: rgba(0,0,0,0.3);
    }
    .success { color: #0f0; }
    .error { color: #ff4b5c; }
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
  </style>
</head>
<body>
  <div class="card">
    <h1>🗑 Delete Participant</h1>

    <?php
      include 'dbconnect.php';

      try {
          $conn = new PDO("mysql:host=$servername;port=3307;dbname=$database", $username, $password);
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          if (isset($_GET['id'])) {
              $id = $_GET['id'];

              // Get participant details for confirmation
              $stmt = $conn->prepare("SELECT firstname, surname FROM participant WHERE id = ?");
              $stmt->execute([$id]);
              $participant = $stmt->fetch(PDO::FETCH_ASSOC);

              if ($participant) {
                  // Delete the participant
                  $stmt = $conn->prepare("DELETE FROM participant WHERE id = ?");
                  $result = $stmt->execute([$id]);

                  if ($result) {
                      echo "<h2> Participant deleted successfully!</h2>";
                      echo "<div class='message success'>" . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . " has been removed from the database.</div>";
                      echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
                  } else {
                      echo "<div class='message error'> Delete failed. Please try again.</div>";
                      echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
                  }
              } else {
                  echo "<div class='message error'>⚠ Participant not found.</div>";
                  echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
              }
          } else {
              echo "<div class='message error'>⚠ No participant ID provided.</div>";
              echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
          }
      } catch(PDOException $e) {
          echo "<div class='message error'>Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
          echo "<a href='view_participants_edit_delete.php' class='btn-custom'> Back to Participants List</a>";
      }
    ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
