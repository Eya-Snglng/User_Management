<?php
require_once 'config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/core-js/3.32.0/minified.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e1e8ed;
            padding: 16px 0;
        }

        .navbar-brand {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
        }

        .nav-link {
            font-size: 14px;
            color: #64748b;
            padding: 8px 16px;
            transition: color 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #1e293b;
        }

        .main-content {
            max-width: 800px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .welcome-card {
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #e1e8ed;
            padding: 48px 40px;
            text-align: center;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 40px;
        }

        .user-info-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 32px;
            text-align: left;
        }

        .info-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e1e8ed;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
            min-width: 140px;
        }

        .info-value {
            font-size: 13px;
            color: #1e293b;
        }

        .btn-outline-primary {
            border: 1px solid #64748b;
            color: #64748b;
            background: transparent;
            border-radius: 6px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-outline-primary:hover {
            background: #64748b;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">User Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Dashboard</a>
                    </li>
                    <?php if ($user['is_admin']): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="all_users.php">All Users</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="logoutBtn">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="welcome-card">
            <h1 class="welcome-title">Hello, <?php echo htmlspecialchars($user['username']); ?></h1>
            <p class="welcome-subtitle">Welcome to your dashboard</p>

            <div class="user-info-card">
                <div class="info-title">Account Information</div>
                <div class="info-row">
                    <div class="info-label">Username</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">First Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['firstname']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Last Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['lastname']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Account Type</div>
                    <div class="info-value"><?php echo $user['is_admin'] ? 'Administrator' : 'Regular User'; ?></div>
                </div>
            </div>

            <?php if ($user['is_admin']): ?>
                <div class="mt-4">
                    <a href="all_users.php" class="btn btn-outline-primary">Manage Users</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('logoutBtn').addEventListener('click', async function(e) {
            e.preventDefault();

            const result = await Swal.fire({
                title: 'Confirm Logout',
                text: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#64748b',
                cancelButtonColor: '#94a3b8'
            });

            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('action', 'logout');

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again.',
                        confirmButtonColor: '#64748b'
                    });
                }
            }
        });
    </script>
</body>

</html>