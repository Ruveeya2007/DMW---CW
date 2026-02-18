<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batch Management</title>
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --light: #f8f9fc; --warning: #f6c23e; }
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

        /* UI Components */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn { padding: 8px 16px; border-radius: 5px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; color: white; }
        .btn-add { background: var(--primary); }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #edf2f7; }
        th { background-color: #f8f9fc; color: var(--dark); text-transform: uppercase; font-size: 11px; }

        .capacity-bar { background: #eee; border-radius: 10px; height: 8px; width: 100px; overflow: hidden; }
        .capacity-fill { background: var(--primary); height: 100%; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">LMS Admin</div>
    <ul class="sidebar-menu">
        <li><a href="/dashboard">🏠 Dashboard</a></li>
        <li><a href="/students">👨‍🎓 Students</a></li>
        <li><a href="/lecturers">👩‍🏫 Lecturers</a></li>
        <li><a href="/courses">📚 Courses</a></li>
        <li><a href="/batches" style="background: #34495e; color: white;">👥 Batches</a></li>
        <li><a href="/exams">📝 Exams</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="header">
        <h2 style="margin: 0;">Batch Management</h2>
        <div>Admin: <strong>{{ session('user_name') }}</strong></div>
    </div>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Active Batches</h3>
                <a href="#" class="btn btn-add">+ Create New Batch</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Batch Code</th>
                        <th>Course</th>
                        <th>Start Date</th>
                        <th>Students</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>B24-WEB-01</strong></td>
                        <td>Full-Stack Development</td>
                        <td>2024-01-10</td>
                        <td>24 / 30</td>
                        <td>
                            <div class="capacity-bar"><div class="capacity-fill" style="width: 80%;"></div></div>
                        </td>
                        <td>
                            <a href="#" style="color: var(--primary);">Manage</a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>B24-UX-05</strong></td>
                        <td>UI/UX Design</td>
                        <td>2024-02-15</td>
                        <td>12 / 20</td>
                        <td>
                            <div class="capacity-bar"><div class="capacity-fill" style="width: 60%; background: var(--warning);"></div></div>
                        </td>
                        <td>
                            <a href="#" style="color: var(--primary);">Manage</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
