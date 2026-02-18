<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Dashboard</title>
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --dark: #2c3e50;
            --light: #f8f9fc;
        }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; background: var(--light); }

        /* Sidebar Styles */
        .sidebar { width: 250px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 20px; font-size: 1.5rem; font-weight: bold; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: #cbd5e0; text-decoration: none; transition: 0.3s; }
        .sidebar-menu li a:hover { background: #34495e; color: white; border-left: 4px solid var(--primary); }

        /* Main Content */
        .main-content { margin-left: 250px; width: 100%; }
        .navbar { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .content-body { padding: 30px; }

        /* Stats Grid */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid var(--primary); }
        .card h3 { margin: 0; color: var(--secondary); font-size: 0.8rem; text-transform: uppercase; }
        .card p { margin: 10px 0 0; font-size: 1.5rem; font-weight: bold; color: #5a5c69; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">LMS Admin</div>
    <ul class="sidebar-menu">
        <li><a href="/dashboard">🏠 Dashboard</a></li>
        <li><a href="/students">👨‍🎓 Student Management</a></li>
        <li><a href="/lecturers">👩‍🏫 Lecturer Management</a></li>
        <li><a href="/courses">📚 Course Management</a></li>
        <li><a href="/batches">👥 Batch Management</a></li>
        <li><a href="/exams">📝 Exam & Results</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div style="font-weight: bold; color: var(--dark);">Overview</div>
        <div style="color: var(--dark);">
            Welcome, <strong>{{ session('user_name') }}</strong> |
            <a href="/logout" style="color: var(--primary); text-decoration: none;">Logout</a>
        </div>
    </div>

    <div class="content-body">
        <h2>System Overview</h2>

        <div class="grid">
            <div class="card">
                <h3>Total Students</h3>
                <p>1,240</p>
            </div>
            <div class="card" style="border-left-color: #1cc88a;">
                <h3>Active Courses</h3>
                <p>45</p>
            </div>
            <div class="card" style="border-left-color: #36b9cc;">
                <h3>Total Batches</h3>
                <p>12</p>
            </div>
            <div class="card" style="border-left-color: #f6c23e;">
                <h3>Pending Exams</h3>
                <p>3</p>
            </div>
        </div>

        <div class="card" style="border-left: none;">
            <h3>Recent Activity</h3>
            <p style="font-size: 1rem; font-weight: normal;">No new notifications for today.</p>
        </div>
    </div>
</div>

</body>
</html>
