<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Authentication Status | Cit-E Cycling</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <!-- Header Banner -->
    <header class="hero-header text-center">
        <h1 class="hero-title display-4">Cit-E Cycling</h1>
        <p class="hero-subtitle lead">National Cycling Competition - Admin Portal</p>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-lg-6 col-md-8 mx-auto">
                <div class="custom-card text-center">
                    <?php
                    include 'dbconnect.php';

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $user_input = isset($_POST['username']) ? trim($_POST['username']) : '';
                        $pass_input = isset($_POST['password']) ? trim($_POST['password']) : '';

                        $errors = [];

                        if ($user_input === '') {
                            $errors[] = "Username is required.";
                        } elseif (mb_strlen($user_input) < 3 || mb_strlen($user_input) > 50) {
                            $errors[] = "Username must be between 3 and 50 characters.";
                        } elseif (!preg_match('/^[\w@.\-]+$/', $user_input)) {
                            $errors[] = "Username contains invalid characters.";
                        }

                        if ($pass_input === '') {
                            $errors[] = "Password is required.";
                        } elseif (mb_strlen($pass_input) < 5 || mb_strlen($pass_input) > 100) {
                            $errors[] = "Password must be between 5 and 100 characters.";
                        }

                        if (!empty($errors)) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo '  <h4 class="alert-heading">Login Failed</h4>';
                            echo '  <ul class="mb-0">';
                            foreach ($errors as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '  </ul>';
                            echo '</div>';
                            echo '<div class="d-grid mt-3">';
                            echo '  <a href="admin_login.html" class="btn btn-secondary-custom">Try Again</a>';
                            echo '</div>';
                        } else {
                            try {
                                $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                                $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password LIMIT 1");
                                $stmt->bindParam(':username', $user_input);
                                $stmt->bindParam(':password', $pass_input);
                                $stmt->execute();
                                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                                if ($admin) {
                                    $_SESSION['admin_logged_in'] = true;
                                    $_SESSION['admin_username'] = $admin['username'];
                                    header("Location: admin_menu.php");
                                    exit();
                                } else {
                                    echo '<div class="alert alert-danger" role="alert">';
                                    echo '  <h4 class="alert-heading">Login Failed</h4>';
                                    echo '  <p class="mb-0">Invalid username or password.</p>';
                                    echo '</div>';
                                    echo '<div class="d-grid mt-3">';
                                    echo '  <a href="admin_login.html" class="btn btn-secondary-custom">Try Again</a>';
                                    echo '</div>';
                                }
                            } catch(PDOException $e) {
                                echo '<div class="alert alert-danger" role="alert">';
                                echo '  <h4 class="alert-heading">Database Error</h4>';
                                echo '  <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>';
                                echo '</div>';
                                echo '<div class="d-grid mt-3">';
                                echo '  <a href="admin_login.html" class="btn btn-secondary-custom">Try Again</a>';
                                echo '</div>';
                            }
                        }
                    } else {
                        echo '<div class="alert alert-warning" role="alert">';
                        echo '  <h4 class="alert-heading">Notice</h4>';
                        echo '  <p class="mb-0">You arrived here by mistake.</p>';
                        echo '</div>';
                        echo '<div class="d-grid mt-3">';
                        echo '  <a href="index.html" class="btn btn-primary-custom">Go to Home</a>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center">
        <div class="container">
            <p class="mb-0">&copy; 2026 Cit-E Cycling. All Rights Reserved. Event portal admin area.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>