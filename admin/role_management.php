<?php
session_start();
include '../config.php';

// Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle role change
if (isset($_POST['change_role'])) {
    $target_id = intval($_POST['user_id']);
    $new_role  = mysqli_real_escape_string($conn, $_POST['new_role']);

    // Only allow valid roles
    if (in_array($new_role, ['admin', 'user'])) {
        mysqli_query($conn, "UPDATE users SET role = '$new_role' WHERE user_id = $target_id");
    }
    header("Location: role_management.php");
    exit();
}

// Count admins
$admin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users WHERE role = 'admin'"))['t'];

// Fetch all users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY role DESC, name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Management - SkillsConnect Admin</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="admin-logo">
            <div class="admin-logo-icon">✕</div>
            <div class="admin-logo-text">
                <h4>Admin Console</h4>
                <p>Management Suite</p>
            </div>
        </div>

<nav class="admin-nav">
    <a href="admin_dashboard.php" class="admin-link active">
        <i class="fa fa-chart-pie admin-icon"></i> Overview
    </a>
    <a href="manage_users.php" class="admin-link">
        <i class="fa fa-users admin-icon"></i> Manage Users
    </a>
    <a href="manage_services.php" class="admin-link">
        <i class="fa fa-wrench admin-icon"></i> Manage Services
    </a>
    <a href="role_management.php" class="admin-link">
        <i class="fa fa-lock admin-icon"></i> Role Management
    </a>
</nav>

<a href="../logout.php" class="admin-link logout">
    <i class="fa fa-sign-out-alt admin-icon"></i> Logout
</a>

    </aside>

    <!-- MAIN -->
    <div class="admin-main">

        <!-- TOP BAR -->
        <div class="admin-topbar">
            <div class="admin-topbar-left">
                <span class="admin-topbar-title">SkillsConnect Admin</span>
                <div class="admin-search">
                    <i class="fa fa-search search-icon"></i>
                    <input type="text" placeholder="Search members or roles...">
                </div>
            </div>
            <div class="admin-topbar-right">
                <i class="fa fa-bell admin-topbar-icon"></i>
                <i class="fa fa-cog admin-topbar-icon"></i>
                 <div class="admin-avatar">
                 <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                </div>>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="admin-content">

            <!-- PAGE HEADER -->
            <div class="admin-page-header">
                <div>
                    <h1>Role Based Access Control</h1>
                    <p>Controls user roles and permissions to ensure secure access using role-based access control (RBAC).</p>
                </div>
                <button class="btn-admin-green"><i class="fa fa-plus"></i> Create Custom Role</button>
            </div>

            <!-- ACTIVE ADMINS CARD -->
            <div style="background:#FFF3D3; border:1px solid #e8dfc0; border-radius:12px; padding:24px; display:inline-block; margin-bottom:24px; min-width:160px;">
                <h2 style="font-size:2.5rem; color:#526441; font-weight:bold;"><?php echo $admin_count; ?></h2>
                <p style="font-size:0.75rem; color:#888; text-transform:uppercase; letter-spacing:0.5px;">Active Admins</p>
            </div>

            <!-- MEMBER PERMISSIONS TABLE -->
            <div class="role-table-wrap">

                <div class="role-table-header">
                    <h4>Member Permissions</h4>
                    <div style="display:flex; gap:10px;">
                        <button class="btn-admin-outline"><i class="fa fa-filter"></i> Filter</button>
                        <button class="btn-admin-outline"><i class="fa fa-arrow-up"></i> Export</button>
                    </div>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Current Role</th>
                            <th>Last Active</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($user = mysqli_fetch_assoc($result)) {

                            // Get initials
                            $parts    = explode(' ', $user['name']);
                            $initials = strtoupper(substr($parts[0], 0, 1));
                            if (isset($parts[1])) {
                                $initials .= strtoupper(substr($parts[1], 0, 1));
                            }

                            $avatar_class = $user['role'] === 'admin' ? 'admin-color' : '';

                            echo "
                            <tr>
                                <td>
                                    <div class='user-row'>
                                        <div class='user-avatar-sm $avatar_class'>$initials</div>
                                        <div class='user-info'>
                                            <strong>" . htmlspecialchars($user['name']) . "</strong>
                                            <span>" . htmlspecialchars($user['email']) . "</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class='badge badge-admin'>ADMIN</span>
                                    <span class='badge badge-user'>USER</span>
                                </td>
                                <td style='color:#888; font-size:0.82rem;'>Just now</td>
                                <td>
                                    <div class='status-dot'>
                                        <span class='dot dot-online'></span> ONLINE
                                    </div>
                                </td>
                                <td>
                                    <!-- Change role form -->
                                    <form method='POST' action='role_management.php' style='display:inline;'>
                                        <input type='hidden' name='user_id' value='" . $user['user_id'] . "'>
                                        <select name='new_role' class='admin-filter-select' style='padding:4px 8px; font-size:0.78rem;'>
                                            <option value='user'" . ($user['role'] === 'user' ? ' selected' : '') . ">User</option>
                                            <option value='admin'" . ($user['role'] === 'admin' ? ' selected' : '') . ">Admin</option>
                                        </select>
                                        <button type='submit' name='change_role' class='btn-admin-green' style='padding:5px 12px; font-size:0.78rem;'>
                                            Save
                                        </button>
                                    </form>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <!-- TABLE FOOTER -->
                <div class="admin-table-footer">
                    <span>Showing members</span>
                    <div class="pagination">
                        <button class="page-btn">‹</button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">›</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
        </footer>

    </div>
</div>

</body>
</html>