<?php
// 🔹 Original logic copied here
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $firstname = $_POST["firstname"];
  $surname = $_POST["surname"];
  $email = $_POST["email"];
  if (!empty($firstname) && !empty($surname) && !empty($email)) {
    $message = "Registration Successful Thank you, $firstname for registering your interest in merchandise. ";
  } else {
    $message = "Error: There is missing fields.";
  }
}

// start output buffer
ob_start();
if (isset($message)) {
  echo $message;
}
$original_output = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Result</title>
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
    .output-box {
      background: rgba(0,0,0,0.3);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
      color: #fff;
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
    <h1>Registration Status</h1>
    <div class="output-box">
      <?php echo $original_output; ?>
    </div>
    <a href="register_form.html" class="btn-custom"> Back to Register</a>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
