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
  <title>Search Results</title>

  <!-- Bootstrap 5 -->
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
      max-width: 1000px;
    }
    h1, h2, h3 {
      font-weight: 700;
      margin-bottom: 20px;
      background: linear-gradient(to right, #00f260, #0575e6, #ff00cc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    table {
      width: 100%;
      margin-bottom: 20px;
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
    .btn-custom {
      display: inline-block;
      margin-top: 10px;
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
    <a href="search_form.php" class="btn-custom mb-3"> Back to search menu</a>

    <?php
      include 'dbconnect.php';

      try {
          $conn = new PDO("mysql:host=$servername;port=3307;dbname=$database", $username, $password);
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

          if (isset($_POST['participant']) && $_POST['participant'] == "1") {
              // 🔹 Search for a participant
              $search_term = $_POST['firstname_surname'];
              $stmt = $conn->prepare("
                  SELECT p.id, p.firstname, p.surname, p.email, p.kills, p.deaths, 
                         t.name as team_name, t.location 
                  FROM participant p 
                  LEFT JOIN team t ON p.team_id = t.id 
                  WHERE p.firstname LIKE ? OR p.surname LIKE ?
                  ORDER BY p.surname, p.firstname
              ");
              $search_pattern = "%$search_term%";
              $stmt->execute([$search_pattern, $search_pattern]);
              $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

              if (count($participants) > 0) {
                  echo "<h2>Search Results for: " . htmlspecialchars($search_term) . "</h2>";
                  echo "<div class='table-responsive'><table class='table table-dark table-hover table-bordered'>";
                  echo "<thead><tr>";
                  echo "<th>Name</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team</th><th>Location</th>";
                  echo "</tr></thead><tbody>";

                  foreach ($participants as $participant) {
                      echo "<tr>";
                      echo "<td>" . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . "</td>";
                      echo "<td>" . htmlspecialchars($participant['email']) . "</td>";
                      echo "<td>" . htmlspecialchars($participant['kills'] ?? '0') . "</td>";
                      echo "<td>" . htmlspecialchars($participant['deaths'] ?? '0') . "</td>";
                      echo "<td>" . htmlspecialchars($participant['team_name'] ?? 'No Team') . "</td>";
                      echo "<td>" . htmlspecialchars($participant['location'] ?? 'N/A') . "</td>";
                      echo "</tr>";
                  }
                  echo "</tbody></table></div>";
              } else {
                  echo "<h2>No participants found for: " . htmlspecialchars($search_term) . "</h2>";
                  echo "<p>Please try a different search term.</p>";
              }
          } else {
              // 🔹 Search for a team
              $team_name = $_POST['team'];
              $stmt = $conn->prepare("
                  SELECT t.id, t.name, t.location, 
                         COUNT(p.id) as member_count,
                         AVG(p.kills) as avg_kills,
                         AVG(p.deaths) as avg_deaths,
                         SUM(p.kills) as total_kills,
                         SUM(p.deaths) as total_deaths
                  FROM team t 
                  LEFT JOIN participant p ON t.id = p.team_id 
                  WHERE t.name LIKE ?
                  GROUP BY t.id, t.name, t.location
              ");
              $search_pattern = "%$team_name%";
              $stmt->execute([$search_pattern]);
              $team = $stmt->fetch(PDO::FETCH_ASSOC);

              if ($team) {
                  echo "<h2>Team Search Results for: " . htmlspecialchars($team_name) . "</h2>";
                  echo "<h3>Team Information</h3>";
                  echo "<div class='table-responsive'><table class='table table-dark table-hover table-bordered'>";
                  echo "<thead><tr>";
                  echo "<th>Team Name</th><th>Location</th><th>Members</th><th>Total Kills</th><th>Total Deaths</th><th>Avg Kills</th><th>Avg Deaths</th>";
                  echo "</tr></thead><tbody>";
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($team['name']) . "</td>";
                  echo "<td>" . htmlspecialchars($team['location']) . "</td>";
                  echo "<td>" . htmlspecialchars($team['member_count']) . "</td>";
                  echo "<td>" . htmlspecialchars(number_format($team['total_kills'] ?? 0, 1)) . "</td>";
                  echo "<td>" . htmlspecialchars(number_format($team['total_deaths'] ?? 0, 1)) . "</td>";
                  echo "<td>" . htmlspecialchars(number_format($team['avg_kills'] ?? 0, 1)) . "</td>";
                  echo "<td>" . htmlspecialchars(number_format($team['avg_deaths'] ?? 0, 1)) . "</td>";
                  echo "</tr></tbody></table></div>";

                  // 🔹 Get team members
                  $stmt = $conn->prepare("
                      SELECT p.id, p.firstname, p.surname, p.email, p.kills, p.deaths 
                      FROM participant p 
                      WHERE p.team_id = ?
                      ORDER BY p.surname, p.firstname
                  ");
                  $stmt->execute([$team['id']]);
                  $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

                  if (count($members) > 0) {
                      echo "<h3>Team Members</h3>";
                      echo "<div class='table-responsive'><table class='table table-dark table-hover table-bordered'>";
                      echo "<thead><tr>";
                      echo "<th>Name</th><th>Email</th><th>Kills</th><th>Deaths</th>";
                      echo "</tr></thead><tbody>";

                      foreach ($members as $member) {
                          echo "<tr>";
                          echo "<td>" . htmlspecialchars($member['firstname'] . ' ' . $member['surname']) . "</td>";
                          echo "<td>" . htmlspecialchars($member['email']) . "</td>";
                          echo "<td>" . htmlspecialchars($member['kills'] ?? '0') . "</td>";
                          echo "<td>" . htmlspecialchars($member['deaths'] ?? '0') . "</td>";
                          echo "</tr>";
                      }
                      echo "</tbody></table></div>";
                  } else {
                      echo "<p>No members found for this team.</p>";
                  }
              } else {
                  echo "<h2>No team found for: " . htmlspecialchars($team_name) . "</h2>";
                  echo "<p>Please try a different team name.</p>";
              }
          }
      } catch(PDOException $e) {
          echo "<p style='color: #ff4b5c;'>Database error: " . $e->getMessage() . "</p>";
      }
    ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
