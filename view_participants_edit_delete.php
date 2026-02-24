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
  <title>View Participants</title>

   <!-- Bootstrap 5  -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      font-family: 'Poppins', sans-serif;
      color: #fff;
      min-height: 100vh;
      padding: 20px;
    }
    .card {
      border-radius: 20px;
      background: rgba(20, 20, 35, 0.9);
      backdrop-filter: blur(8px);
      box-shadow: 0 0 25px rgba(138, 43, 226, 0.8);
      padding: 30px;
      color: #fff;
      margin: auto;
      max-width: 1100px;
    }
    h1 {
      font-weight: 700;
      margin-bottom: 20px;
      background: linear-gradient(to right, #00f260, #0575e6, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .btn-custom {
      display: inline-block;
      margin-bottom: 15px;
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
    table {
      width: 100%;
    }
    table th, table td {
      padding: 12px;
      text-align: left;
    }
    table thead {
      background: rgba(255,255,255,0.1);
    }
    table tbody tr:hover {
      background: rgba(255,255,255,0.05);
    }
    .action-btn {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 0.9rem;
      text-decoration: none;
      margin-right: 6px;
      font-weight: 600;
      transition: 0.3s;
    }
    .action-edit {
      background: linear-gradient(90deg, #00c6ff, #0072ff);
      color: #fff;
    }
    .action-edit:hover {
      box-shadow: 0 0 12px rgba(0,198,255,0.8);
    }
    .action-delete {
      background: linear-gradient(90deg, #ff416c, #ff4b2b);
      color: #fff;
    }
    .action-delete:hover {
      box-shadow: 0 0 12px rgba(255,65,108,0.8);
    }
  </style>
</head>
<body>
  <div class="card">
    <h1> View All Participants</h1>
    <a href="admin_menu.php" class="btn-custom">Back to Admin Menu</a>

    <?php
    include 'dbconnect.php';
    try {
        $conn = new PDO("mysql:host=$servername;port=3307;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Select all participants with their team information
        $stmt = $conn->prepare("
            SELECT p.id, p.firstname, p.surname, p.email, p.kills, p.deaths, 
                   t.name as team_name, t.location 
            FROM participant p 
            LEFT JOIN team t ON p.team_id = t.id 
            ORDER BY p.surname, p.firstname
        ");
        $stmt->execute();
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($participants) > 0) {
            echo "<div class='table-responsive'><table class='table table-dark table-hover table-bordered'>";
            echo "<thead><tr>";
            echo "<th>ID</th><th>Name</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team</th><th>Location</th><th>Actions</th>";
            echo "</tr></thead><tbody>";

            foreach ($participants as $participant) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($participant['id']) . "</td>";
                echo "<td>" . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . "</td>";
                echo "<td>" . htmlspecialchars($participant['email']) . "</td>";
                echo "<td>" . htmlspecialchars($participant['kills'] ?? '0') . "</td>";
                echo "<td>" . htmlspecialchars($participant['deaths'] ?? '0') . "</td>";
                echo "<td>" . htmlspecialchars($participant['team_name'] ?? 'No Team') . "</td>";
                echo "<td>" . htmlspecialchars($participant['location'] ?? 'N/A') . "</td>";
                echo "<td>";
                echo "<a href='edit_participant.php?id=" . $participant['id'] . "' class='action-btn action-edit'>Edit</a>";
                echo "<a href='delete.php?id=" . $participant['id'] . "' onclick='return confirm(\"Are you sure you want to delete this participant?\")' class='action-btn action-delete'>Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</tbody></table></div>";
        } else {
            echo "<p>No participants found.</p>";
        }
    } catch(PDOException $e) {
        echo "<p style='color: #ff4b5c;'>Database error: " . $e->getMessage() . "</p>";
    }
    ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
