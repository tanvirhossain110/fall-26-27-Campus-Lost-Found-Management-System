<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Dashboard">
    <meta name="author" content="Campus Lost & Found Management System">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
    
</head>
<body>

<header>
    <h1>Campus Lost & Found Management System</h1>
    <h2>Admin Panel</h2>
</header>

<nav>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="user-management.php">User Management</a>
    <a href="role-management.php">Role Management</a>
    <a href="category-management.php">Category Management</a>
    <a href="campus-locations.php">Campus Locations</a>
    <a href="reports-analytics.php">Reports & Analytics</a>
    <a href="admin-profile.php">Admin Profile</a>
</nav>

<main>
    <h2>Admin Dashboard</h2>
    <p>Welcome to the Admin Dashboard.</p>

    <section class="dashboard-cards">
        <div class="dashboard-card">
            <h3>Total Users</h3>
            <h2>250</h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Lost Items</h3>
            <h2>120</h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Found Items</h3>
            <h2>95</h2>
        </div>

        <div class="dashboard-card">
            <h3>Pending Claims</h3>
            <h2>15</h2>
        </div>

        <div class="dashboard-card">
            <h3>Resolved Claims</h3>
            <h2>70</h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Categories</h3>
            <h2>4</h2>
        </div>
    </section>

    <section class="card">
        <h3>Recent Activities</h3>

        <table>
            <tr>
                <th>Activity ID</th>
                <th>Activity</th>
                <th>User</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>A001</td>
                <td>New Lost Item Report</td>
                <td>Rahim Ahmed</td>
                <td>12-11-2026</td>
                <td>Completed</td>
            </tr>
            <tr>
                <td>A002</td>
                <td>New User Registration</td>
                <td>Karim Hasan</td>
                <td>13-11-2026</td>
                <td>Completed</td>
            </tr>
            <tr>
                <td>A003</td>
                <td>Claim Approved</td>
                <td>Tanvir Hossain</td>
                <td>14-11-2026</td>
                <td>Completed</td>
            </tr>
        </table>
    </section>

    <section class="card">
        <h3>Notice Board</h3>

        <div class="notice-board">
            <div class="notice">New users have registered in the system.</div>
            <div class="notice">New found items have been added.</div>
            <div class="notice">Please review pending claims.</div>
            <div class="notice">Check the latest system reports.</div>
        </div>
    </section>
</main>

<footer>
    <p>Campus Lost & Found Management System</p>
</footer>
<script src="../js/admin.js" defer></script>
</body>
</html>
