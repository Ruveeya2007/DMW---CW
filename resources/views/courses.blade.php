<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management</title>
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --light: #f8f9fc; --info: #36b9cc; --warning: #f6c23e; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--light); }

        /* Sidebar (Matching your Dashboard) */
        .sidebar { width: 250px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 20px; font-size: 1.5rem; font-weight: bold; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: #cbd5e0; text-decoration: none; }
        .sidebar-menu li a:hover { background: #34495e; color: white; }

        /* Main Content */
        .main-content { margin-left: 250px; width: 100%; }
        .header { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .container { padding: 30px; }

        /* Table & Tools */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .top-bar { display: flex; justify-content: space-between; margin-bottom: 20px; align-items: center; }
        .search-input { padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px; width: 250px; }

        .btn { padding: 8px 16px; border-radius: 5px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; color: white; }
        .btn-add { background: var(--primary); }
        .btn-view { background: var(--info); }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #edf2f7; }
        th { background-color: #f1f5f9; color: var(--dark); text-transform: uppercase; font-size: 11px; letter-spacing: 1px; }

        /* Status Badges */
        .badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; }
        .badge-active { background: #e3fcef; color: #1cc88a; }
        .badge-draft { background: #fff4e5; color: #f6c23e; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">LMS Admin</div>
    <ul class="sidebar-menu">
        <li><a href="/dashboard">🏠 Dashboard</a></li>
        <li><a href="/students">👨‍🎓 Students</a></li>
        <li><a href="/lecturers">👩‍🏫 Lecturers</a></li>
        <li><a href="/courses" style="color: white; background: #34495e;">📚 Courses</a></li>
        <li><a href="/batches">👥 Batches</a></li>
        <li><a href="/exams">📝 Exams</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="header">
        <h2 style="margin: 0;">Course Catalog</h2>
        <div>Admin: <strong>{{ session('user_name') }}</strong></div>
    </div>

    <div class="container">
        <div class="card">
            <div class="top-bar">
                <input type="text" class="search-input" placeholder="Search courses...">
                <a href="/courses/create" class="btn btn-add">+ Create New Course</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>Credits</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>CS101</strong></td>
                        <td>Introduction to PHP & Laravel</td>
                        <td>6 Months</td>
                        <td>4.0</td>
                        <td><span class="badge badge-active">ACTIVE</span></td>
                        <td>
                            <a href="#" class="btn btn-view">Details</a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>WD202</strong></td>
                        <td>Advanced UI/UX Design</td>
                        <td>4 Months</td>
                        <td>3.0</td>
                        <td><span class="badge badge-active">ACTIVE</span></td>
                        <td>
                            <a href="#" class="btn btn-view">Details</a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>DS305</strong></td>
                        <td>Data Science Fundamentals</td>
                        <td>8 Months</td>
                        <td>5.0</td>
                        <td><span class="badge badge-draft">DRAFT</span></td>
                        <td>
                            <a href="#" class="btn btn-view">Details</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
