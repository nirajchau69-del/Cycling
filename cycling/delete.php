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
    <title>Delete Participant | Cit-E Cycling</title>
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
        <h1 class="hero-title display-5">Remove Participant</h1>
        <p class="hero-subtitle lead">Permanently remove a participant's registration records.</p>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="custom-card text-center">
                    <?php
                    include 'dbconnect.php';

                    $id = isset($_GET['id']) ? trim($_GET['id']) : '';

                    if (empty($id)) {
                        echo '<div class="alert alert-danger" role="alert">';
                        echo '  <h4 class="alert-heading">Deletion Failed</h4>';
                        echo '  <p class="mb-0">No participant ID was specified for deletion.</p>';
                        echo '</div>';
                        echo '<div class="d-grid mt-4">';
                        echo '  <a href="view_participants_edit_delete.php" class="btn btn-secondary-custom">Back to Rider List</a>';
                        echo '</div>';
                    } else {
                        try {
                            $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                            // Perform DELETE statement
                            $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
                            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                            $stmt->execute();

                            echo '<div class="mb-4">';
                            echo '  <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#ef4444" class="bi bi-trash-fill" viewBox="0 0 16 16">';
                            echo '    <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/>';
                            echo '  </svg>';
                            echo '</div>';
                            echo '<h3 class="mb-3" style="color: #0f172a; font-weight:600;">Participant Removed</h3>';
                            echo '<p class="text-muted mb-4">The participant has been deleted and their records cleared from the system database.</p>';
                            echo '<a href="view_participants_edit_delete.php" class="btn btn-primary-custom px-5">Back to Rider List</a>';

                        } catch(PDOException $e) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo '  <h4 class="alert-heading">Database Error</h4>';
                            echo '  <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>';
                            echo '</div>';
                            echo '<div class="d-grid mt-4">';
                            echo '  <a href="view_participants_edit_delete.php" class="btn btn-secondary-custom">Back to Rider List</a>';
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