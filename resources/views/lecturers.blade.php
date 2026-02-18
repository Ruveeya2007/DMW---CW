<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Management</title>
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --light: #f8f9fc; --success: #1cc88a; --danger: #e74a3b; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--light); }

        /* Sidebar (Same as Dashboard for consistency) */
        .sidebar { width: 250px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 20px; font-size: 1.5rem; font-weight: bold; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: #cbd5e0; text-decoration: none; }
        .sidebar-menu li a:hover { background: #34495e; color: white; }

        /* Main Content */
        .main-content { margin-left: 250px; width: 100%; }
        .header { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .container { padding: 30px; }

        /* Table & Action Styles */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn { padding: 8px 16px; border-radius: 5px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; color: white; }
        .btn-add { background: var(--primary); margin-bottom: 20px; display: inline-block; }
        .btn-edit { background: var(--success); margin-right: 5px; }
        .btn-delete { background: var(--danger); }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #edf2f7; }
        th { background-color: #f1f5f9; color: var(--dark); text-transform: uppercase; font-size: 12px; }
        tr:hover { background-color: #f8fafc; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">LMS Admin</div>
    <ul class="sidebar-menu">
        <li><a href="/dashboard">🏠 Dashboard</a></li>
        <li><a href="/students">👨‍🎓 Students</a></li>
        <li><a href="/lecturers" style="color: white; background: #34495e;">👩‍🏫 Lecturers</a></li>
        <li><a href="/courses">📚 Courses</a></li>
        <li><a href="/exams">📝 Exams</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="header">
        <h2 style="margin: 0;">Lecturer Management</h2>
        <div>Logged in as: <strong>{{ session('user_name') }}</strong></div>
    </div>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Lecturer List</h3>
                <a href="/lecturers/create" class="btn btn-add">+ Add New Lecturer</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Expertise</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#L001</td>
                        <td>Dr. Sarah Connor</td>
                        <td>Computer Science</td>
                        <td>sarah.c@lms.com</td>
                        <td>Cyber Security</td>
                        <td>
                            <a href="#" class="btn btn-edit">Edit</a>
                            <a href="#" class="btn btn-delete">Delete</a>
                        </td>
                    </tr>
                    <tr>
                        <td>#L002</td>
                        <td>Prof. James Wilson</td>
                        <td>Mathematics</td>
                        <td>j.wilson@lms.com</td>
                        <td>Statistics</td>
                        <td>
                            <a href="#" class="btn btn-edit">Edit</a>
                            <a href="#" class="btn btn-delete">Delete</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
