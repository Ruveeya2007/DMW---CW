<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exams & Results Management</title>
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --light: #f8f9fc; --danger: #e74a3b; --success: #1cc88a; --warning: #f6c23e; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--light); }

        /* Sidebar (Matching previous modules) */
        .sidebar { width: 250px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 20px; font-size: 1.5rem; font-weight: bold; text-align: center; border-bottom: 1px solid #3e4f5f; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: #cbd5e0; text-decoration: none; transition: 0.3s; }
        .sidebar-menu li a:hover { background: #34495e; color: white; }

        /* Main Content */
        .main-content { margin-left: 250px; width: 100%; }
        .header { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .container { padding: 30px; }

        /* Table & Action Components */
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn { padding: 8px 16px; border-radius: 5px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; color: white; display: inline-block; }
        .btn-add { background: var(--primary); margin-bottom: 20px; }
        .btn-view { background: var(--success); }
        .btn-edit { background: var(--dark); }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #edf2f7; }
        th { background-color: #f8f9fc; color: var(--dark); text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; }

        /* Status Pills */
        .status { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .status-upcoming { background: #e0e7ff; color: #4e73df; }
        .status-completed { background: #e3fcef; color: #1cc88a; }
        .status-grading { background: #fff4e5; color: #f6c23e; }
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
        <li><a href="/batches">👥 Batches</a></li>
        <li><a href="/exams" style="background: #34495e; color: white;">📝 Exams & Results</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="header">
        <h2 style="margin: 0;">Examination Management</h2>
        <div>Logged in: <strong>{{ session('user_name') }}</strong></div>
    </div>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Exam Schedules & Results</h3>
                <a href="/exams/create" class="btn btn-add">+ Schedule New Exam</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Exam Title</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Mid-Term 2024</strong></td>
                        <td>Advanced Laravel</td>
                        <td>Batch 05</td>
                        <td>2024-05-15</td>
                        <td><span class="status status-completed">PUBLISHED</span></td>
                        <td>
                            <a href="#" class="btn btn-view">View Marks</a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Final Theory</strong></td>
                        <td>UI/UX Design</td>
                        <td>Batch 02</td>
                        <td>2024-06-10</td>
                        <td><span class="status status-grading">GRADING</span></td>
                        <td>
                            <a href="#" class="btn btn-edit">Enter Marks</a>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Monthly Quiz</strong></td>
                        <td>Data Science</td>
                        <td>Batch 08</td>
                        <td>2024-07-01</td>
                        <td><span class="status status-upcoming">UPCOMING</span></td>
                        <td>
                            <a href="#" class="btn btn-edit" style="background: #858796;">Reschedule</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
