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
    <title>Search Participants & Clubs | Cit-E Cycling</title>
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
        <h1 class="hero-title display-5">Search Portal</h1>
        <p class="hero-subtitle lead">Look up participants by name or query clubs for rosters and metrics.</p>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            <!-- Search Participant -->
            <div class="col-md-6">
                <div class="card custom-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--accent-teal)" class="bi bi-person-search" viewBox="0 0 16 16">
                                <path d="M11 14a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM3.5 1a.5.5 0 0 0-.5.5v12a.5.5 0 0 0 .5.5h6a.5.5 0 0 0 0-1H4V2h6v2.5a.5.5 0 0 0 1 0V1.5a.5.5 0 0 0-.5-.5h-6z"/>
                                <path d="M5.5 5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1h-4zm0 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1h-4zm0 2.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1h-2z"/>
                            </svg>
                        </div>
                        <h3 class="card-title h4 mb-3" style="font-weight: 600;">Search Participant</h3>
                        <p class="card-text text-muted mb-4">Search for individual riders using either their first name or surname. Shows full name, email, stats, and club details.</p>
                        
                        <form action="search_result.php" method="POST" class="needs-validation mt-auto" novalidate>
                            <input type="hidden" name="participant" value="1">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">Firstname or Surname</label>
                                <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter name to search..." required>
                                <div class="invalid-feedback">Please enter a name to search.</div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary-custom">Search Participant</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Search Club -->
            <div class="col-md-6">
                <div class="card custom-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="var(--accent-teal)" class="bi bi-shield-shaded" viewBox="0 0 16 16">
                                <path d="M8 1a2 2 0 0 0-2 2v2H5V3a3 3 0 0 1 6 0v2h-1V3a2 2 0 0 0-2-2zM5.072 12.51a1 1 0 0 1-.774-1.127l.5-4a1 1 0 0 1 1.127-.775l4 .5a1 1 0 0 1 .775 1.127l-.5 4a1 1 0 0 1-1.127.775l-4-.5z"/>
                                <path d="M8 0.5c-.066 0-.13.01-.194.025A7.472 7.472 0 0 0 5.185 2.5h5.63a7.472 7.472 0 0 0-2.62-1.975A.824.824 0 0 0 8 0.5zM2.872 4.417A7.453 7.453 0 0 0 1 8c0 3.327 2.186 6.14 5.215 7.12a.825.825 0 0 0 .57-.02 7.453 7.453 0 0 0 4.343-4.343.825.825 0 0 0-.02-.57A7.453 7.453 0 0 0 15 8c0-3.327-2.186-6.14-5.215-7.12a.825.825 0 0 0-.57.02A7.453 7.453 0 0 0 4.872 5.24a.825.825 0 0 0 .02.57L2.872 4.417z"/>
                            </svg>
                        </div>
                        <h3 class="card-title h4 mb-3" style="font-weight: 600;">Search Club / Team</h3>
                        <p class="card-text text-muted mb-4">Lookup cycling clubs by name. Displays all associated riders, total and average power outputs, and total and average distance travelled.</p>
                        
                        <form action="search_result.php" method="POST" class="needs-validation mt-auto" novalidate>
                            <div class="mb-3">
                                <label for="club" class="form-label">Club Name</label>
                                <input type="text" class="form-control" id="club" name="club" placeholder="Enter club name to search..." required>
                                <div class="invalid-feedback">Please enter a club name to search.</div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary-custom">Search Club</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4 justify-content-center">
            <div class="col-md-3 text-center">
                <a href="admin_menu.php" class="btn btn-secondary-custom w-100">Back to Dashboard</a>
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
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>