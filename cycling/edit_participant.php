<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update Participant Scores | Cit-E Cycling</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="admin_menu.php">Cit-E Cycling Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <span class="nav-link text-light me-3">Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-danger-custom" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header Banner -->
    <header class="hero-header text-center">
        <h1 class="hero-title display-5">Update Participant Scores</h1>
        <p class="hero-subtitle lead">Modify the power outputs and distance travelled parameters for a participant.</p>
    </header>

    <main class="container my-5">
        <?php
        // including connection variables
        include 'dbconnect.php';

        try {
            $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // UPDATE Section
                $id = isset($_POST['id']) ? trim($_POST['id']) : '';
                $power_output = isset($_POST['power_output']) ? trim($_POST['power_output']) : '';
                $distance = isset($_POST['distance_travelled']) ? trim($_POST['distance_travelled']) : '';

                $errors = [];
                if (empty($id)) {
                    $errors[] = "Participant ID is missing.";
                }
                if ($power_output === '' || !is_numeric($power_output) || floatval($power_output) < 0) {
                    $errors[] = "Power output must be a valid non-negative number.";
                }
                if ($distance === '' || !is_numeric($distance) || floatval($distance) < 0) {
                    $errors[] = "Distance must be a valid non-negative number.";
                }

                if (!empty($errors)) {
                    echo '<div class="row justify-content-center"><div class="col-md-6">';
                    echo '<div class="alert alert-danger" role="alert">';
                    echo '  <h4 class="alert-heading">Update Failed</h4>';
                    echo '  <ul>';
                    foreach ($errors as $error) {
                        echo '    <li>' . htmlspecialchars($error) . '</li>';
                    }
                    echo '  </ul>';
                    echo '</div>';
                    echo '<div class="d-grid mt-3">';
                    echo '  <a href="view_participants_edit_delete.php" class="btn btn-secondary-custom">Back to List</a>';
                    echo '</div>';
                    echo '</div></div>';
                } else {
                    // Update query
                    $stmt = $conn->prepare("UPDATE participant SET power_output = :power, distance = :dist WHERE id = :id");
                    $stmt->bindParam(':power', $power_output);
                    $stmt->bindParam(':dist', $distance);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();

                    echo '<div class="row justify-content-center"><div class="col-md-6">';
                    echo '  <div class="custom-card text-center py-4">';
                    echo '    <div class="mb-4">';
                    echo '      <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#0d9488" class="bi bi-check-circle-fill" viewBox="0 0 16 16">';
                    echo '        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>';
                    echo '      </svg>';
                    echo '    </div>';
                    echo '    <h3 class="mb-3" style="color: #0f172a; font-weight:600;">Scores Updated</h3>';
                    echo '    <p class="text-muted mb-4">Rider scores have been updated successfully in the system database.</p>';
                    echo '    <a href="view_participants_edit_delete.php" class="btn btn-primary-custom px-5">Back to Rider List</a>';
                    echo '  </div>';
                    echo '</div></div>';
                }
            } else {
                // SELECT Section
                $id = isset($_GET['id']) ? trim($_GET['id']) : '';

                if (empty($id)) {
                    echo '<div class="row justify-content-center"><div class="col-md-6">';
                    echo '  <div class="alert alert-danger" role="alert">';
                    echo '    <h4 class="alert-heading">Error</h4>';
                    echo '    <p class="mb-0">No participant ID was specified.</p>';
                    echo '  </div>';
                    echo '  <div class="d-grid mt-3">';
                    echo '    <a href="view_participants_edit_delete.php" class="btn btn-secondary-custom">Back to List</a>';
                    echo '  </div>';
                    echo '</div></div>';
                } else {
                    $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id LIMIT 1");
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $participant = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($participant) {
                        $firstname = $participant['firstname'];
                        $surname = $participant['surname'];
                        $power_output = $participant['power_output'];
                        $distance = $participant['distance'];

                        // Include form
                        include "edit_participant_form.php";
                    } else {
                        echo '<div class="row justify-content-center"><div class="col-md-6">';
                        echo '  <div class="alert alert-danger" role="alert">';
                        echo '    <h4 class="alert-heading">Rider Not Found</h4>';
                        echo '    <p class="mb-0">No participant matches the ID specified.</p>';
                        echo '  </div>';
                        echo '  <div class="d-grid mt-3">';
                        echo '    <a href="view_participants_edit_delete.php" class="btn btn-secondary-custom">Back to List</a>';
                        echo '  </div>';
                        echo '</div></div>';
                    }
                }
            }
        } catch(PDOException $e) {
            echo '<div class="row justify-content-center"><div class="col-md-6">';
            echo '  <div class="alert alert-danger" role="alert">';
            echo '    <h4 class="alert-heading">Database Error</h4>';
            echo '    <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '  </div>';
            echo '  <div class="d-grid mt-3">';
            echo '    <a href="view_participants_edit_delete.php" class="btn btn-secondary-custom">Back to List</a>';
            echo '  </div>';
            echo '</div></div>';
        }
        ?>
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