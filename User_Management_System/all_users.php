<?php
require_once 'config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Redirect if not admin
if (!isAdmin()) {
    header('Location: index.php');
    exit;
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users - User Management System</title>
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .content-card {
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #e1e8ed;
            padding: 32px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
        }

        .btn-primary {
            background: #64748b;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: #475569;
        }

        .form-control {
            height: 44px;
            border: 1px solid #e1e8ed;
            border-radius: 6px;
            padding: 0 14px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #94a3b8;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.1);
        }

        .table {
            font-size: 14px;
            margin-top: 24px;
        }

        .table thead {
            background: #f8fafc;
            border-bottom: 2px solid #e1e8ed;
        }

        .table thead th {
            font-weight: 600;
            color: #475569;
            padding: 12px 16px;
            border: none;
        }

        .table tbody td {
            padding: 16px;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge.bg-success {
            background: #d1fae5 !important;
            color: #065f46;
        }

        .badge.bg-secondary {
            background: #f1f5f9 !important;
            color: #64748b;
        }

        .modal-content {
            border: none;
            border-radius: 8px;
        }

        .modal-header {
            border-bottom: 1px solid #e1e8ed;
            padding: 24px;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid #e1e8ed;
            padding: 20px 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 8px;
        }

        .btn-secondary {
            background: #f1f5f9;
            border: none;
            color: #64748b;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: #475569;
        }

        .form-check-input:checked {
            background-color: #64748b;
            border-color: #64748b;
        }

        .form-check-label {
            font-size: 13px;
            color: #475569;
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
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="all_users.php">All Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="logoutBtn">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="content-card">
            <div class="page-header">
                <h2 class="page-title">All Users</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    Add User
                </button>
            </div>

            <div class="search-box">
                <input type="text" class="form-control" id="searchInput" placeholder="Search users...">
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Admin</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr>
                            <td colspan="6" class="text-center" style="color: #94a3b8;">Loading users...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="mb-3">
                            <label for="newUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="newUsername" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="newFirstname" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="newFirstname" name="firstname" required>
                        </div>
                        <div class="mb-3">
                            <label for="newLastname" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="newLastname" name="lastname" required>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="newPassword" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="newConfirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="newConfirmPassword" name="confirm_password" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="newIsAdmin" name="is_admin">
                            <label class="form-check-label" for="newIsAdmin">Administrator</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveUserBtn">Save User</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let addUserModalInstance;

        document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('addUserModal');
            addUserModalInstance = new bootstrap.Modal(modalElement);
            loadUsers();
        });

        async function loadUsers() {
            try {
                const response = await fetch('api.php?action=get_all_users');
                const data = await response.json();

                if (data.success) {
                    displayUsers(data.users);
                } else {
                    document.getElementById('usersTableBody').innerHTML =
                        '<tr><td colspan="6" class="text-center" style="color: #ef4444;">Error loading users</td></tr>';
                }
            } catch (error) {
                document.getElementById('usersTableBody').innerHTML =
                    '<tr><td colspan="6" class="text-center" style="color: #ef4444;">Error loading users</td></tr>';
            }
        }

        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');

            if (users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center" style="color: #94a3b8;">No users found</td></tr>';
                return;
            }

            tbody.innerHTML = users.map(user => `
                <tr>
                    <td>${user.id}</td>
                    <td>${escapeHtml(user.username)}</td>
                    <td>${escapeHtml(user.firstname)}</td>
                    <td>${escapeHtml(user.lastname)}</td>
                    <td>
                        ${user.is_admin == 1 
                            ? '<span class="badge bg-success">Yes</span>' 
                            : '<span class="badge bg-secondary">No</span>'}
                    </td>
                    <td>${formatDate(user.date_added)}</td>
                </tr>
            `).join('');
        }

        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const searchTerm = e.target.value.trim();

            searchTimeout = setTimeout(async () => {
                if (searchTerm === '') {
                    loadUsers();
                    return;
                }

                try {
                    const response = await fetch(`api.php?action=search_users&search=${encodeURIComponent(searchTerm)}`);
                    const data = await response.json();

                    if (data.success) {
                        displayUsers(data.users);
                    }
                } catch (error) {
                    console.error('Search error:', error);
                }
            }, 300);
        });

        document.getElementById('saveUserBtn').addEventListener('click', async function() {
            const username = document.getElementById('newUsername').value.trim();
            const firstname = document.getElementById('newFirstname').value.trim();
            const lastname = document.getElementById('newLastname').value.trim();
            const password = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('newConfirmPassword').value;
            const isAdmin = document.getElementById('newIsAdmin').checked;

            if (!username || !firstname || !lastname || !password || !confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'All fields are required',
                    confirmButtonColor: '#64748b'
                });
                return;
            }

            if (password.length < 8) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Password must be at least 8 characters long',
                    confirmButtonColor: '#64748b'
                });
                return;
            }

            if (password !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Passwords do not match',
                    confirmButtonColor: '#64748b'
                });
                return;
            }

            const checkData = new FormData();
            checkData.append('action', 'check_username');
            checkData.append('username', username);

            try {
                const checkResponse = await fetch('api.php', {
                    method: 'POST',
                    body: checkData
                });

                const checkResult = await checkResponse.json();

                if (checkResult.exists) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Username already exists',
                        confirmButtonColor: '#64748b'
                    });
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'add_user');
                formData.append('username', username);
                formData.append('firstname', firstname);
                formData.append('lastname', lastname);
                formData.append('password', password);
                if (isAdmin) {
                    formData.append('is_admin', '1');
                }

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    addUserModalInstance.hide();
                    document.getElementById('addUserForm').reset();
                    loadUsers();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#64748b'
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#64748b'
                });
            }
        });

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

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
        }
    </script>
</body>

</html>