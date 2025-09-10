<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'entete.php';
include('../model/connexion.php');
include_once('../model/fonction.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $mot_de_passe = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifier si username ou email existe déjà
    $stmt = $connexion->prepare("SELECT * FROM utilisateurs WHERE username = :username OR email = :email");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "<script>alert('Ce nom d\'utilisateur ou cet email est déjà utilisé');</script>";
    } else {
        // Insérer l'utilisateur
        $stmt = $connexion->prepare("INSERT INTO utilisateurs (username, email, password, role) VALUES (:username, :email, :password, 'membre')");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $mot_de_passe);
        $stmt->execute();

        echo "<script>alert('Inscription réussie !'); window.location.href = 'login.php';</script>";

        if ($stmt->execute()) {
            $message = "<p style='color:green; text-align:center;'>Inscription réussie !</p>";
        } else {
            $message = "<p style='color:red; text-align:center;'>Une erreur s'est produite lors de l'inscription.</p>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign up</title>
  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-color: #fcecd8;
      --secondary-color: #444;
      --black-color: #000;
    }

    body {
      background-color: #f6f6f6;
      font-family: Arial, sans-serif;
    }

    a {
      color: black;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .container {
      display: flex;
      width: 100%;
      min-height: 100vh;
      justify-content: center;
      align-items: center;
      background-color: rgb(251, 218, 169);
    }

    .login_container {
      position: relative;
      backdrop-filter: blur(15px);
      width: 450px;
      border-radius: 15px;
      padding: 7.5em 2.5em 4em 2.5em;
      box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
      background-color: rgb(227, 220, 208);
    }

    .login_title {
      position: absolute;
      left: 50%;
      top: 0;
      transform: translateX(-50%);
      width: 140px;
      height: 70px;
      background-color: #333;
      border-radius: 0 0 20px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login_title span {
      color: white;
      font-size: 24px;
    }

    .input_wrapper {
      position: relative;
      margin: 20px 0;
    }

    .input_field {
      width: 100%;
      height: 50px;
      padding: 0 20px;
      font-size: 16px;
      color: var(--secondary-color);
      border: 1px solid #ccc;
      border-radius: 8px;
      background: white;
      outline: none;
    }

    .label {
      position: absolute;
      top: 13px;
      left: 20px;
      pointer-events: none;
      transition: 0.2s ease;
      background: white;
      padding: 0 5px;
      color: #888;
    }

    .input_field:focus + .label,
    .input_field:valid + .label {
      top: -10px;
      left: 15px;
      font-size: 14px;
      color: #333;
    }

    .icon {
      position: absolute;
      font-size: 15px;
      top: 25px;
      right: 10px;
      color: #999;
    }

    .input-submit {
      background: #333;
      color: white;
      width: 100%;
      height: 50px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
      border: none;
      transition: background 0.3s;
    }

    .input-submit:hover {
      background: #555;
    }

    .signup {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    @media only screen and (max-width: 564px) {
      .container {
        padding: 20px;
      }

      .login_container {
        padding: 7.5em 1.5em 4em 1.5em;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="login_container">
      <div class="login_title">
        <span><b>Sign Up</b></span>
      </div>

      <!-- Affichage du message PHP -->
      <?= $message ?>

      <form method="POST" action="">
        <div class="input_wrapper">
          <input type="text" id="username" name="username" class="input_field" required>
          <label for="username" class="label"><b><i>Username</i></b></label>
          <i class="fa-regular fa-user icon"></i>
        </div>

        <div class="input_wrapper">
          <input type="text" id="email" name="email" class="input_field" required>
          <label for="email" class="label"><b><i>Email</i></b></label>
          <i class="fa-regular fa-user icon"></i>
        </div>

        <div class="input_wrapper">
          <input type="password" id="pass" name="password" class="input_field" required>
          <label for="pass" class="label"><b><i>Password</i></b></label>
          <i class="fa-solid fa-lock icon"></i>
        </div>


        <div class="input_wrapper">
          <input type="submit" class="input-submit" value="Sign up">
        </div>

        <div class="signup">
          <span>Already have an account <a href="login.php"><b>Login</b></a></span>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

<?php include 'pied.php'; ?>
