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
    <title>View Participants | Cit-E Cycling</title>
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
        <h1 class="hero-title display-5">Rider Management</h1>
        <p class="hero-subtitle lead">View, update performance statistics, or remove tournament participants.</p>
    </header>

    <main class="container my-5">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 mb-0" style="color: #0f172a; font-weight: 600;">Registered Participants</h2>
                <a href="admin_menu.php" class="btn btn-secondary-custom">Back to Menu</a>
            </div>

            <?php
            include 'dbconnect.php';
            
            try {
                $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Fetch participants with their corresponding club name
                $sql = "SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, c.name AS club_name 
                        FROM participant p 
                        LEFT JOIN club c ON p.club_id = c.id
                        ORDER BY p.id ASC";
                
                $stmt = $conn->query($sql);
                $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($participants) > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-custom align-middle">';
                    echo '  <thead>';
                    echo '    <tr>';
                    echo '      <th>ID</th>';
                    echo '      <th>Name</th>';
                    echo '      <th>Email Address</th>';
                    echo '      <th>Club / Team</th>';
                    echo '      <th>Power (Watts)</th>';
                    echo '      <th>Distance (KM)</th>';
                    echo '      <th class="text-center">Actions</th>';
                    echo '    </tr>';
                    echo '  </thead>';
                    echo '  <tbody>';
                    
                    foreach ($participants as $row) {
                        $fullname = htmlspecialchars($row['firstname'] . ' ' . $row['surname']);
                        echo '    <tr>';
                        echo '      <td class="fw-bold text-muted">#' . htmlspecialchars($row['id']) . '</td>';
                        echo '      <td>' . $fullname . '</td>';
                        echo '      <td>' . htmlspecialchars($row['email']) . '</td>';
                        echo '      <td>' . htmlspecialchars($row['club_name'] ? $row['club_name'] : 'Individual') . '</td>';
                        echo '      <td><span class="badge bg-info text-dark px-2 py-1.5 fs-7">' . htmlspecialchars($row['power_output'] ?? '0') . ' W</span></td>';
                        echo '      <td><span class="badge bg-success text-white px-2 py-1.5 fs-7">' . htmlspecialchars($row['distance'] ?? '0') . ' KM</span></td>';
                        echo '      <td class="text-center">';
                        echo '        <a href="edit_participant.php?id=' . urlencode($row['id']) . '" class="btn btn-sm btn-primary-custom me-2">Edit</a>';
                        echo '        <a href="delete.php?id=' . urlencode($row['id']) . '" class="btn btn-sm btn-danger-custom" onclick="return confirm(\'Are you sure you want to permanently delete ' . addslashes($fullname) . '?\');">Delete</a>';
                        echo '      </td>';
                        echo '    </tr>';
                    }
                    
                    echo '  </tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo '<div class="text-center py-5">';
                    echo '  <p class="text-muted fs-5">No participants found in the database.</p>';
                    echo '</div>';
                }
            } catch(PDOException $e) {
                echo '<div class="alert alert-danger" role="alert">';
                echo '  <h4 class="alert-heading">Database Connection Error</h4>';
                echo '  <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '</div>';
            }
            ?>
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