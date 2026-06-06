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
    <title>Admin Dashboard | Cit-E Cycling</title>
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
        <h1 class="hero-title display-5">Admin Control Panel</h1>
        <p class="hero-subtitle lead">Manage participants, search teams, update records, and configure event details.</p>
    </header>

    <main class="container my-5">
        <div class="row g-4 justify-content-center">
            <!-- Search Card -->
            <div class="col-md-6 col-lg-5">
                <div class="card custom-card h-100 dash-card">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--accent-teal)" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </div>
                        <h3 class="card-title h4 mb-3" style="font-weight: 600;">Participant & Club Search</h3>
                        <p class="card-text text-muted mb-4">Lookup registered participants by name, view full profiles, or search cycling clubs to compute scores, statistics, and averages.</p>
                        <a href="search_form.php" class="btn btn-primary-custom mt-auto w-100">Access Search</a>
                    </div>
                </div>
            </div>

            <!-- View, Edit & Delete Card -->
            <div class="col-md-6 col-lg-5">
                <div class="card custom-card h-100 dash-card">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--accent-teal)" class="bi bi-people-fill" viewBox="0 0 16 16">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                            </svg>
                        </div>
                        <h3 class="card-title h4 mb-3" style="font-weight: 600;">Manage Riders</h3>
                        <p class="card-text text-muted mb-4">List all registered riders. Update power output scores (watts) and distance cycled (KM) or remove participants who withdrew from the tournament.</p>
                        <a href="view_participants_edit_delete.php" class="btn btn-primary-custom mt-auto w-100">View Rider List</a>
                    </div>
                </div>
            </div>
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