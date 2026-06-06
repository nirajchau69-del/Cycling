<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registration Status | Cit-E Cycling</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <!-- Header Banner -->
    <header class="hero-header text-center">
        <h1 class="hero-title display-4">Cit-E Cycling</h1>
        <p class="hero-subtitle lead">National Cycling Competition</p>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-lg-6 col-md-8 mx-auto">
                <div class="custom-card">
                    <?php
                    // including connection variables
                    include 'dbconnect.php';

                    // Server-side validation
                    $errors = [];
                    $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
                    $surname = isset($_POST['surname']) ? trim($_POST['surname']) : '';
                    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
                    $terms = isset($_POST['terms']) ? $_POST['terms'] : '';

                    if ($firstname === '') {
                        $errors[] = "First name is required.";
                    } elseif (mb_strlen($firstname) > 50) {
                        $errors[] = "First name must be at most 50 characters.";
                    } elseif (!preg_match('/^[a-zA-Z\s\'-]+$/', $firstname)) {
                        $errors[] = "First name contains invalid characters.";
                    }

                    if ($surname === '') {
                        $errors[] = "Surname is required.";
                    } elseif (mb_strlen($surname) > 50) {
                        $errors[] = "Surname must be at most 50 characters.";
                    } elseif (!preg_match('/^[a-zA-Z\s\'-]+$/', $surname)) {
                        $errors[] = "Surname contains invalid characters.";
                    }

                    if ($email === '') {
                        $errors[] = "Email is required.";
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Invalid email format.";
                    } elseif (mb_strlen($email) > 100) {
                        $errors[] = "Email must be at most 100 characters.";
                    }

                    if ($terms !== 'yes') {
                        $errors[] = "You must accept the terms and conditions.";
                    }

                    if (!empty($errors)) {
                        // Display validation errors
                        echo '<div class="alert alert-danger mb-4" role="alert">';
                        echo '<h4 class="alert-heading">Registration Failed</h4>';
                        echo '<ul>';
                        foreach ($errors as $error) {
                            echo '<li>' . htmlspecialchars($error) . '</li>';
                        }
                        echo '</ul>';
                        echo '</div>';
                        echo '<div class="d-grid">';
                        echo '  <a href="register_form.html" class="btn btn-secondary-custom">Go Back</a>';
                        echo '</div>';
                    } else {
                        try {
                            // build connection object
                            $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
                            // set the PDO error mode to exception
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                            // PDO INSERT statement
                            $stmt = $conn->prepare("INSERT INTO interest (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
                            
                            $termsVal = 1; // since terms is 'yes' and verified
                            $stmt->bindParam(':firstname', $firstname);
                            $stmt->bindParam(':surname', $surname);
                            $stmt->bindParam(':email', $email);
                            $stmt->bindParam(':terms', $termsVal, PDO::PARAM_INT);

                            $stmt->execute();

                            echo '<div class="text-center py-4">';
                            echo '  <div class="mb-4">';
                            echo '    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#0d9488" class="bi bi-check-circle-fill" viewBox="0 0 16 16">';
                            echo '      <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>';
                            echo '    </svg>';
                            echo '  </div>';
                            echo '  <h3 class="mb-3" style="color: #0f172a; font-weight:600;">Thank You!</h3>';
                            echo '  <p class="text-muted mb-4">Your interest has been successfully registered. We will keep you updated with the latest news and announcements.</p>';
                            echo '  <a href="index.html" class="btn btn-primary-custom px-5">Back to Home</a>';
                            echo '</div>';

                        } catch(PDOException $e) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo '  <h4 class="alert-heading">Database Error</h4>';
                            echo '  <p>' . htmlspecialchars($e->getMessage()) . '</p>';
                            echo '</div>';
                            echo '<div class="d-grid mt-3">';
                            echo '  <a href="register_form.html" class="btn btn-secondary-custom">Go Back</a>';
                            echo '</div>';
                        }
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