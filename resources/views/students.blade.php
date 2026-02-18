<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --light: #f8f9fc; --success: #1cc88a; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--light); }

        /* Sidebar Consistency */
        .sidebar { width: 250px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 20px; font-size: 1.5rem; font-weight: bold; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: #cbd5e0; text-decoration: none; }
        .sidebar-menu li a:hover { background: #34495e; color: white; }

        /* Main Content */
        .main-content { margin-left: 250px; width: 100%; }
        .header { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .container { padding: 30px; }

        /* Controls & Table */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-bar input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }

        .btn { padding: 8px 16px; border-radius: 5px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; color: white; }
        .btn-add { background: var(--primary); }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #edf2f7; }
        th { background-color: #f8f9fc; color: var(--dark); text-transform: uppercase; font-size: 11px; }

        .status-badge { padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: bold; }
        .status-active { background: #e3fcef; color: #1cc88a; }
        .status-inactive { background: #ffe5e5; color: #e74a3b; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">LMS Admin</div>
    <ul class="sidebar-menu">
        <li><a href="/dashboard">🏠 Dashboard</a></li>
        <li><a href="/students" style="background: #34495e; color: white;">👨‍🎓 Students</a></li>
        <li><a href="/lecturers">👩‍🏫 Lecturers</a></li>
        <li><a href="/courses">📚 Courses</a></li>
        <li><a href="/batches">👥 Batches</a></li>
        <li><a href="/exams">📝 Exams</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="header">
        <h2 style="margin: 0;">Student Management</h2>
        <div>Admin: <strong>{{ session('user_name') }}</strong></div>
    </div>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3>Enrolled Students</h3>
                <a href="#" class="btn btn-add">+ Add New Student</a>
            </div>

            <div class="search-bar">
                <input type="text" placeholder="Search by name, ID or email...">
                <button class="btn" style="background: var(--dark);">Search</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Current Batch</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#STU-001</strong></td>
                        <td>John Doe</td>
                        <td>john.d@email.com</td>
                        <td>Batch 2024-A</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <a href="#" style="color: var(--primary); font-size: 13px;">View</a> |
                            <a href="#" style="color: var(--dark); font-size: 13px;">Edit</a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#STU-002</strong></td>
                        <td>Jane Smith</td>
                        <td>jane.s@email.com</td>
                        <td>Batch 2024-B</td>
                        <td><span class="status-badge status-active">ACTIVE</span></td>
                        <td>
                            <a href="#" style="color: var(--primary); font-size: 13px;">View</a> |
                            <a href="#" style="color: var(--dark); font-size: 13px;">Edit</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
