<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "includes/db.php";

if (isset($_SESSION["police_id"])) {
    header("Location: police_dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter email and password.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, officer_name, email, phone, password, station_name, station_address, status
             FROM police
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {
            $error = "Database query error: " . mysqli_error($conn);
        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) === 1) {

                mysqli_stmt_bind_result(
                    $stmt,
                    $police_id,
                    $officer_name,
                    $police_email,
                    $police_phone,
                    $hashed_password,
                    $station_name,
                    $station_address,
                    $status
                );

                mysqli_stmt_fetch($stmt);

                if ($status !== "active") {

                    $error = "Your police account is inactive.";

                } elseif (!password_verify($password, $hashed_password)) {

                    $error = "Invalid email or password.";

                } else {

                    session_regenerate_id(true);

                    $_SESSION["police_id"] = $police_id;
                    $_SESSION["police_name"] = $officer_name;
                    $_SESSION["police_email"] = $police_email;
                    $_SESSION["police_phone"] = $police_phone;
                    $_SESSION["police_station"] = $station_name;
                    $_SESSION["police_station_address"] = $station_address;
                    $_SESSION["police_login_time"] = time();

                    header("Location: police_dashboard.php");
                    exit;
                }

            } else {

                $error = "Police account not found.";

            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Police Login - Nari Raksha</title>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #fff0f5, #ffe1eb);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-wrapper {
    width: 100%;
    max-width: 1050px;
    min-height: 600px;
    background: #ffffff;
    border-radius: 28px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 20px 60px rgba(255, 46, 99, 0.18);
}

.left-section {
    width: 50%;
    background: linear-gradient(145deg, #ff2e63, #ff5f8a);
    color: white;
    padding: 55px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo {
    width: 190px;
    margin-bottom: 35px;
}

.left-section h1 {
    font-size: 42px;
    margin-bottom: 15px;
}

.left-section p {
    font-size: 17px;
    line-height: 1.7;
    opacity: 0.95;
}

.security-box {
    margin-top: 35px;
    display: flex;
    align-items: center;
    gap: 15px;
    background: rgba(255,255,255,0.15);
    padding: 18px;
    border-radius: 15px;
}

.security-box i {
    font-size: 30px;
}

.right-section {
    width: 50%;
    padding: 55px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.right-section h2 {
    color: #222;
    font-size: 32px;
    margin-bottom: 8px;
}

.subtitle {
    color: #777;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.input-box {
    position: relative;
}

.input-box i {
    position: absolute;
    left: 15px;
    top: 15px;
    color: #ff2e63;
}

.input-box input {
    width: 100%;
    height: 50px;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 0 15px 0 45px;
    font-size: 15px;
    outline: none;
}

.input-box input:focus {
    border-color: #ff2e63;
    box-shadow: 0 0 0 3px rgba(255,46,99,0.1);
}

.login-btn {
    width: 100%;
    height: 52px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #ff2e63, #ff5f8a);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 8px;
}

.login-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(255,46,99,0.25);
}

.error-box {
    background: #fff0f0;
    color: #d62828;
    border: 1px solid #ffcaca;
    padding: 13px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

.back-link {
    text-align: center;
    margin-top: 25px;
}

.back-link a {
    color: #ff2e63;
    text-decoration: none;
    font-weight: 600;
}

@media(max-width: 800px) {

    .login-wrapper {
        flex-direction: column;
    }

    .left-section,
    .right-section {
        width: 100%;
    }

    .left-section {
        padding: 35px;
    }

    .right-section {
        padding: 35px;
    }

    .left-section h1 {
        font-size: 32px;
    }
}

</style>

</head>

<body>

<div class="login-wrapper">

    <div class="left-section">

        <img src="images/logo.png"
             alt="Nari Raksha"
             class="logo">

        <h1>Police Portal</h1>

        <p>
            Secure police dashboard for monitoring and responding
            to emergency SOS alerts from Nari Raksha users.
        </p>

        <div class="security-box">
            <i class="fa-solid fa-shield-halved"></i>

            <div>
                <strong>Secure Access</strong>
                <br>
                Authorized police personnel only.
            </div>
        </div>

    </div>


    <div class="right-section">

        <h2>Police Login</h2>

        <p class="subtitle">
            Login to access the emergency alert dashboard.
        </p>

        <?php if ($error !== ""): ?>

            <div class="error-box">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="">

            <div class="form-group">

                <label>Police Email</label>

                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter police email"
                        required
                    >

                </div>

            </div>


            <div class="form-group">

                <label>Password</label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        required
                    >

                </div>

            </div>


            <button type="submit" class="login-btn">

                <i class="fa-solid fa-right-to-bracket"></i>
                Login to Police Dashboard

            </button>

        </form>


        <div class="back-link">

            <a href="index.php">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Nari Raksha
            </a>

        </div>

    </div>

</div>

</body>
</html>