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
    <title>Search Results | Cit-E Cycling</title>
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
        <h1 class="hero-title display-5">Search Results</h1>
        <p class="hero-subtitle lead">Query results for your participant or club search parameters.</p>
    </header>

    <main class="container my-5">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h2 class="h4 mb-0 text-primary-custom" style="color: #0f172a; font-weight: 600;">Results Matches</h2>
                <a href="search_form.php" class="btn btn-secondary-custom">Back to Search</a>
            </div>

            <?php
            include 'dbconnect.php';
            
            try {
                $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    // Check which form was posted
                    if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                        // Participant Search
                        $search_name = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
                        
                        if ($search_name === '') {
                            echo '<div class="alert alert-warning" role="alert">Please enter a valid search keyword.</div>';
                        } else {
                            $stmt = $conn->prepare("SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, c.name AS club_name 
                                                    FROM participant p 
                                                    LEFT JOIN club c ON p.club_id = c.id 
                                                    WHERE p.firstname LIKE :search OR p.surname LIKE :search
                                                    ORDER BY p.id ASC");
                            $like_search = '%' . $search_name . '%';
                            $stmt->bindParam(':search', $like_search);
                            $stmt->execute();
                            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            echo '<h3 class="h5 mb-4 text-muted">Searching for participant matching: "<strong>' . htmlspecialchars($search_name) . '</strong>"</h3>';

                            if (count($results) > 0) {
                                echo '<div class="table-responsive">';
                                echo '<table class="table table-custom align-middle">';
                                echo '  <thead>';
                                echo '    <tr>';
                                echo '      <th>ID</th>';
                                echo '      <th>Name</th>';
                                echo '      <th>Email Address</th>';
                                echo '      <th>Club / Team</th>';
                                echo '      <th>Power Output</th>';
                                echo '      <th>Distance</th>';
                                echo '    </tr>';
                                echo '  </thead>';
                                echo '  <tbody>';

                                foreach ($results as $row) {
                                    echo '    <tr>';
                                    echo '      <td class="fw-bold text-muted">#' . htmlspecialchars($row['id']) . '</td>';
                                    echo '      <td>' . htmlspecialchars($row['firstname'] . ' ' . $row['surname']) . '</td>';
                                    echo '      <td>' . htmlspecialchars($row['email']) . '</td>';
                                    echo '      <td>' . htmlspecialchars($row['club_name'] ? $row['club_name'] : 'Individual') . '</td>';
                                    echo '      <td><span class="badge bg-info text-dark">' . htmlspecialchars($row['power_output'] ?? '0') . ' W</span></td>';
                                    echo '      <td><span class="badge bg-success text-white">' . htmlspecialchars($row['distance'] ?? '0') . ' KM</span></td>';
                                    echo '    </tr>';
                                }

                                echo '  </tbody>';
                                echo '</table>';
                                echo '</div>';
                            } else {
                                echo '<div class="text-center py-5">';
                                echo '  <p class="text-muted fs-5">No participants matching "' . htmlspecialchars($search_name) . '" were found.</p>';
                                echo '</div>';
                            }
                        }
                    } else {
                        // Club Search
                        $search_club = isset($_POST['club']) ? trim($_POST['club']) : '';

                        if ($search_club === '') {
                            echo '<div class="alert alert-warning" role="alert">Please enter a valid club name.</div>';
                        } else {
                            $stmt = $conn->prepare("SELECT * FROM club WHERE name LIKE :search");
                            $like_search = '%' . $search_club . '%';
                            $stmt->bindParam(':search', $like_search);
                            $stmt->execute();
                            $clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            echo '<h3 class="h5 mb-4 text-muted">Searching for clubs matching: "<strong>' . htmlspecialchars($search_club) . '</strong>"</h3>';

                            if (count($clubs) > 0) {
                                foreach ($clubs as $club) {
                                    $club_id = $club['id'];
                                    
                                    // Get all players for this club
                                    $player_stmt = $conn->prepare("SELECT * FROM participant WHERE club_id = :club_id ORDER BY id ASC");
                                    $player_stmt->bindParam(':club_id', $club_id);
                                    $player_stmt->execute();
                                    $players = $player_stmt->fetchAll(PDO::FETCH_ASSOC);

                                    // Compute stats
                                    $total_players = count($players);
                                    $total_power = 0;
                                    $total_dist = 0;
                                    $avg_power = 0;
                                    $avg_dist = 0;

                                    if ($total_players > 0) {
                                        foreach ($players as $p) {
                                            $total_power += floatval($p['power_output']);
                                            $total_dist += floatval($p['distance']);
                                        }
                                        $avg_power = $total_power / $total_players;
                                        $avg_dist = $total_dist / $total_players;
                                    }

                                    // Render club details, metrics summary, and roster table
                                    echo '<div class="card bg-light border-0 rounded-3 p-4 mb-5 shadow-sm">';
                                    echo '  <div class="row align-items-center mb-4">';
                                    echo '    <div class="col-md-6">';
                                    echo '      <h4 class="mb-1 text-primary-custom" style="color:#0f172a; font-weight:600;">' . htmlspecialchars($club['name']) . '</h4>';
                                    echo '      <span class="text-muted"><i class="bi bi-geo-alt"></i> Location: ' . htmlspecialchars($club['location']) . '</span>';
                                    echo '    </div>';
                                    echo '    <div class="col-md-6 text-md-end mt-2 mt-md-0">';
                                    echo '      <span class="badge bg-secondary-custom fs-6">Roster: ' . $total_players . ' Active Riders</span>';
                                    echo '    </div>';
                                    echo '  </div>';

                                    // Roster Grid
                                    echo '  <h5 class="h6 mb-3 text-muted" style="text-transform: uppercase; letter-spacing:0.5px;">Club Statistics</h5>';
                                    echo '  <div class="row g-3 mb-4">';
                                    echo '    <div class="col-sm-6 col-md-3">';
                                    echo '      <div class="bg-white p-3 rounded shadow-sm text-center">';
                                    echo '        <span class="text-muted d-block small">Total Power</span>';
                                    echo '        <strong class="fs-5 text-dark">' . number_format($total_power, 2) . ' W</strong>';
                                    echo '      </div>';
                                    echo '    </div>';
                                    echo '    <div class="col-sm-6 col-md-3">';
                                    echo '      <div class="bg-white p-3 rounded shadow-sm text-center">';
                                    echo '        <span class="text-muted d-block small">Average Power</span>';
                                    echo '        <strong class="fs-5 text-dark">' . number_format($avg_power, 2) . ' W</strong>';
                                    echo '      </div>';
                                    echo '    </div>';
                                    echo '    <div class="col-sm-6 col-md-3">';
                                    echo '      <div class="bg-white p-3 rounded shadow-sm text-center">';
                                    echo '        <span class="text-muted d-block small">Total Distance</span>';
                                    echo '        <strong class="fs-5 text-dark">' . number_format($total_dist, 2) . ' KM</strong>';
                                    echo '      </div>';
                                    echo '    </div>';
                                    echo '    <div class="col-sm-6 col-md-3">';
                                    echo '      <div class="bg-white p-3 rounded shadow-sm text-center">';
                                    echo '        <span class="text-muted d-block small">Average Distance</span>';
                                    echo '        <strong class="fs-5 text-dark">' . number_format($avg_dist, 2) . ' KM</strong>';
                                    echo '      </div>';
                                    echo '    </div>';
                                    echo '  </div>';

                                    echo '  <h5 class="h6 mb-3 text-muted" style="text-transform: uppercase; letter-spacing:0.5px;">Club Roster Members</h5>';
                                    if ($total_players > 0) {
                                        echo '  <div class="table-responsive bg-white rounded p-3 shadow-sm">';
                                        echo '    <table class="table align-middle mb-0">';
                                        echo '      <thead class="table-light">';
                                        echo '        <tr>';
                                        echo '          <th>ID</th>';
                                        echo '          <th>Name</th>';
                                        echo '          <th>Email Address</th>';
                                        echo '          <th>Power Output</th>';
                                        echo '          <th>Distance Cycled</th>';
                                        echo '        </tr>';
                                        echo '      </thead>';
                                        echo '      <tbody>';

                                        foreach ($players as $p) {
                                            echo '        <tr>';
                                            echo '          <td class="text-muted">#' . htmlspecialchars($p['id']) . '</td>';
                                            echo '          <td class="fw-medium">' . htmlspecialchars($p['firstname'] . ' ' . $p['surname']) . '</td>';
                                            echo '          <td>' . htmlspecialchars($p['email']) . '</td>';
                                            echo '          <td><span class="badge bg-info text-dark">' . htmlspecialchars($p['power_output'] ?? '0') . ' W</span></td>';
                                            echo '          <td><span class="badge bg-success text-white">' . htmlspecialchars($p['distance'] ?? '0') . ' KM</span></td>';
                                            echo '        </tr>';
                                        }

                                        echo '      </tbody>';
                                        echo '    </table>';
                                        echo '  </div>';
                                    } else {
                                        echo '  <div class="alert alert-info py-3 text-center mb-0">No players registered for this club yet.</div>';
                                    }
                                    echo '</div>';
                                }
                            } else {
                                echo '<div class="text-center py-5">';
                                echo '  <p class="text-muted fs-5">No clubs matching "' . htmlspecialchars($search_club) . '" were found.</p>';
                                echo '</div>';
                            }
                        }
                    }
                } else {
                    echo '<div class="alert alert-warning" role="alert">No search query has been submitted.</div>';
                }
            } catch(PDOException $e) {
                echo '<div class="alert alert-danger" role="alert">';
                echo '  <h4 class="alert-heading">Database Error</h4>';
                echo '  <p class="mb-0">' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '</div>';
            }
            ?>
        </div>
    </main>

    <footer class="text-center mt-auto">
        <div class="container">
            <p class="mb-0">&copy; 2026 Cit-E Cycling. All Rights Reserved. Event portal admin area.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>