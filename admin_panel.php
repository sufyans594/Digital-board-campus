<?php
session_start();
// Security Check
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit(); 
} 
include 'db.php';

$edit_mode = false;
$edit_data = [];
$status_msg = $_GET['msg'] ?? '';

// --- DYNAMIC STATS FETCH ---
$total_notices = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM notices"));
$urgent_alerts = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM notices WHERE category='Alert'"));
$posted_today  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM notices WHERE DATE(date_posted) = CURDATE()"));
$total_cats    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT category) as count FROM notices"))['count'];

// --- GRAPH DATA FETCH ---
$chart_labels = [];
$chart_values = [];
$graph_res = mysqli_query($conn, "SELECT category, COUNT(*) as total FROM notices GROUP BY category");
while($g_row = mysqli_fetch_assoc($graph_res)) {
    $chart_labels[] = $g_row['category'];
    $chart_values[] = $g_row['total'];
}

// --- DELETE LOGIC ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT image_path FROM notices WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if (!empty($row['image_path']) && file_exists($row['image_path'])) {
        unlink($row['image_path']);
    }
    mysqli_query($conn, "DELETE FROM notices WHERE id=$id");
    header("Location: admin_panel.php?msg=deleted");
    exit();
}

// --- LOAD DATA FOR UPDATE ---
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = intval($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM notices WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($res);
}

// --- UPLOAD / UPDATE LOGIC ---
if (isset($_POST['save_notice'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $date = !empty($_POST['notice_date']) ? $_POST['notice_date'] : date('Y-m-d');
    
    $event_time = mysqli_real_escape_string($conn, $_POST['event_time'] ?? '');
    $location = mysqli_real_escape_string($conn, $_POST['location'] ?? '');
    $dept = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $sem = mysqli_real_escape_string($conn, $_POST['semester'] ?? '');

    $image_path = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image_path = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
    }

    if (isset($_POST['notice_id']) && !empty($_POST['notice_id'])) {
        $id = intval($_POST['notice_id']);
        $sql = "UPDATE notices SET 
                title='$title', description='$desc', category='$cat', date_posted='$date', 
                event_time='$event_time', location='$location', department='$dept', 
                semester='$sem', image_path='$image_path' 
                WHERE id=$id";
    } else {
        $sql = "INSERT INTO notices (title, description, category, date_posted, event_time, location, department, semester, image_path) 
                VALUES ('$title', '$desc', '$cat', '$date', '$event_time', '$location', '$dept', '$sem', '$image_path')";
    }
    
    mysqli_query($conn, $sql);
    header("Location: admin_panel.php?msg=success");
    exit();
}

// --- FETCH WITH FILTERING ---
$filter = $_GET['filter'] ?? 'All';
if ($filter === 'All') {
    $sql = "SELECT * FROM notices";
} else {
    $safe_filter = mysqli_real_escape_string($conn, $filter);
    $sql = "SELECT * FROM notices WHERE category = '$safe_filter'";
}
$notices = mysqli_query($conn, $sql . " ORDER BY date_posted DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Campus Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --danger: #ef4444;
            --success: #10b981;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --sidebar-width: 260px;
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--text-main);
            margin: 0;
            display: flex;
        }

        /* Toast Styles */
        .toast-container {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            display: flex; flex-direction: column; gap: 10px;
        }
        .toast {
            padding: 16px 24px; border-radius: 12px; color: white;
            font-weight: 600; font-size: 14px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex; align-items: center; gap: 10px; animation: slideIn 0.3s ease-out forwards;
        }
        .toast-success { background: var(--success); border-left: 5px solid #059669; }
        .toast-danger { background: var(--danger); border-left: 5px solid #dc2626; }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);
            display: none; align-items: center; justify-content: center; z-index: 10000;
        }
        .modal-content {
            background: white; padding: 30px; border-radius: 20px; width: 90%; max-width: 400px;
            text-align: center; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            animation: modalPop 0.25s ease-out;
        }
        @keyframes modalPop {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .modal-icon {
            width: 60px; height: 60px; background: #fee2e2; color: var(--danger);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 24px;
        }
        .modal-btns { display: flex; gap: 12px; margin-top: 25px; }
        .btn-cancel { background: #f1f5f9; color: var(--text-main); border: none; flex: 1; padding: 12px; border-radius: 10px; font-weight: 700; cursor: pointer; }
        .btn-confirm { background: var(--danger); color: white; border: none; flex: 1; padding: 12px; border-radius: 10px; font-weight: 700; cursor: pointer; text-decoration: none; }

        /* Rest of Sidebar/Layout Styles */
        .sidebar { width: var(--sidebar-width); height: 100vh; background: #ffffff; border-right: 1px solid var(--border); position: fixed; padding: 2rem 1.5rem; display: flex; flex-direction: column; gap: 2rem; box-sizing: border-box; }
        .logo { font-weight: 800; font-size: 1.1rem; color: var(--text-main); display: flex; align-items: center; gap: 10px; }
        .logo-icon { background: var(--primary); color: white; padding: 6px; border-radius: 8px; display: flex; }
        .nav-links { display: flex; flex-direction: column; gap: 8px; }
        .nav-links a { color: var(--text-muted); text-decoration: none; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; transition: all 0.2s ease; }
        .nav-links a:hover { color: var(--primary); background: #f1f5f9; }
        .nav-links a.nav-active { background: #eef2ff; color: var(--primary); }
        .logout-btn { color: var(--danger) !important; background: #fef2f2 !important; border: 1px solid #fee2e2; margin-top: auto; text-align: center; }
        .main-wrapper { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px; box-sizing: border-box; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .stat-label { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
        .stat-value { font-size: 28px; font-weight: 800; margin-top: 10px; color: var(--text-main); }
        .graph-container { background: white; padding: 25px; border-radius: 16px; border: 1px solid var(--border); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .admin-container { display: grid; grid-template-columns: 400px 1fr; gap: 30px; }
        .upload-section { background: white; padding: 30px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05); height: fit-content; }
        h3 { margin-top: 0; font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; color: var(--text-main); }
        label { display: block; margin-top: 18px; font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        input, textarea, select { width: 100%; padding: 12px; margin-top: 6px; border: 1px solid var(--border); border-radius: 10px; box-sizing: border-box; font-family: inherit; font-size: 14px; background: #fcfdfe; transition: border 0.2s; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; width: 100%; margin-top: 25px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
        .notice-card { background: white; padding: 24px; border-radius: 16px; margin-bottom: 20px; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: flex-start; transition: transform 0.2s, box-shadow 0.2s; }
        .tag { font-size: 10px; padding: 4px 10px; border-radius: 6px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
        .tag-event { background: #e0e7ff; color: #3730a3; }
        .tag-alert { background: #fee2e2; color: #991b1b; }
        .tag-academic { background: #dcfce7; color: #166534; }
        .tag-schedule { background: #fff7ed; color: #9a3412; }
        .tag-maintenance { background: #fef9c3; color: #854d0e; }
        .tag-financial { background: #fae8ff; color: #701a75; }
        .tag-default { background: #f1f5f9; color: #475569; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .btn-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; text-decoration: none; border: 1px solid var(--border); color: var(--text-muted); transition: 0.2s; font-size: 16px; cursor: pointer; background: white; }
        .manage-desc { color: var(--text-muted); line-height: 1.6; font-size: 0.95rem; margin: 15px 0; padding: 15px; background: #f8fafc; border-radius: 10px; display: none; }
        @media (max-width: 1200px) { .admin-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div id="deleteModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-icon">⚠️</div>
            <h2 style="margin:0; font-size: 1.25rem;">Are you sure?</h2>
            <p style="color: var(--text-muted); margin-top: 10px;">This action cannot be undone. This post will be permanently removed.</p>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                <a id="confirmDeleteBtn" href="#" class="btn-confirm">Delete Post</a>
            </div>
        </div>
    </div>

    <div class="toast-container">
        <?php if($status_msg == 'success'): ?>
            <div class="toast toast-success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                Post saved successfully!
            </div>
        <?php endif; ?>
        <?php if($status_msg == 'deleted'): ?>
            <div class="toast toast-danger">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                Post deleted from board.
            </div>
        <?php endif; ?>
    </div>

    <div class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            BOARD ADMIN
        </div>
        <div class="nav-links">
            <a href="admin_panel.php" class="nav-active">Dashboard</a>
            <a href="admin_lost_found.php">Lost & Found</a>
            <a href="student_dashboard.php">Student Portal</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="stats-grid">
            <div class="stat-card"><span class="stat-label">Total Notices</span><div class="stat-value"><?php echo $total_notices; ?></div></div>
            <div class="stat-card"><span class="stat-label">Urgent Alerts</span><div class="stat-value" style="color: var(--danger);"><?php echo $urgent_alerts; ?></div></div>
            <div class="stat-card"><span class="stat-label">Posted Today</span><div class="stat-value" style="color: var(--primary);"><?php echo $posted_today; ?></div></div>
            <div class="stat-card"><span class="stat-label">Categories</span><div class="stat-value"><?php echo $total_cats; ?></div></div>
        </div>

        <div class="graph-container">
            <h3 style="margin-bottom: 15px;">Notice Analytics</h3>
            <canvas id="statChart" style="max-height: 220px;"></canvas>
        </div>

        <div class="admin-container">
            <div class="upload-section">
                <h3><?php echo $edit_mode ? "Update Post" : "Create Notice"; ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="notice_id" value="<?php echo $edit_data['id'] ?? ''; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $edit_data['image_path'] ?? ''; ?>">
                    <label>Title</label><input type="text" name="title" value="<?php echo htmlspecialchars($edit_data['title'] ?? ''); ?>" required>
                    <label>Content</label><textarea name="description" rows="5" required><?php echo htmlspecialchars($edit_data['description'] ?? ''); ?></textarea>
                    <label>Category</label>
                    <select name="category" onchange="toggleFields(this.value)" required>
                        <option value="Academic" <?php echo (isset($edit_data['category']) && $edit_data['category'] == 'Academic') ? 'selected' : ''; ?>>Academic</option>
                        <option value="Event" <?php echo (isset($edit_data['category']) && $edit_data['category'] == 'Event') ? 'selected' : ''; ?>>Event</option>
                        <option value="Alert" <?php echo (isset($edit_data['category']) && $edit_data['category'] == 'Alert') ? 'selected' : ''; ?>>Urgent Alert</option>
                        <option value="Schedule" <?php echo (isset($edit_data['category']) && $edit_data['category'] == 'Schedule') ? 'selected' : ''; ?>>Schedule Update</option>
                        <option value="Maintenance" <?php echo (isset($edit_data['category']) && $edit_data['category'] == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                        <option value="Financial Aid" <?php echo (isset($edit_data['category']) && $edit_data['category'] == 'Financial Aid') ? 'selected' : ''; ?>>Financial Aid</option>
                    </select>
                    <div id="schedule-extra" style="display:none; background: #f8fafc; padding: 15px; border-radius: 12px; margin-top:15px; border: 1px solid var(--border);">
                        <label style="margin-top:0">Upload Schedule (Image)</label><input type="file" name="image">
                        <label>Department</label><input type="text" name="department" value="<?php echo htmlspecialchars($edit_data['department'] ?? ''); ?>">
                        <label>Semester</label><input type="text" name="semester" value="<?php echo htmlspecialchars($edit_data['semester'] ?? ''); ?>">
                    </div>
                    <div id="event-extra" style="display:none; background: #f8fafc; padding: 15px; border-radius: 12px; margin-top:15px; border: 1px solid var(--border);">
                        <label style="margin-top:0">Event Time</label><input type="time" name="event_time" value="<?php echo $edit_data['event_time'] ?? ''; ?>">
                        <label>Location</label><input type="text" name="location" value="<?php echo htmlspecialchars($edit_data['location'] ?? ''); ?>">
                    </div>
                    <label>Date</label>
                    <input type="date" name="notice_date" value="<?php echo isset($edit_data['date_posted']) ? date('Y-m-d', strtotime($edit_data['date_posted'])) : date('Y-m-d'); ?>">
                    <button type="submit" name="save_notice" class="btn-primary"><?php echo $edit_mode ? "Save Changes" : "Post to Board"; ?></button>
                </form>
            </div>

            <div class="list-section">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
                    <h3 style="margin:0">Active Notices</h3>
                    <form method="GET">
                        <select name="filter" onchange="this.form.submit()" style="width: auto; height: 38px; margin: 0;">
                            <option value="All" <?php echo ($filter == 'All') ? 'selected' : ''; ?>>All Posts</option>
                            <option value="Academic" <?php echo ($filter == 'Academic') ? 'selected' : ''; ?>>Academic</option>
                            <option value="Event" <?php echo ($filter == 'Event') ? 'selected' : ''; ?>>Events</option>
                            <option value="Alert" <?php echo ($filter == 'Alert') ? 'selected' : ''; ?>>Urgent Alerts</option>
                            <option value="Schedule" <?php echo ($filter == 'Schedule') ? 'selected' : ''; ?>>Schedules</option>
                            <option value="Maintenance" <?php echo ($filter == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                            <option value="Financial Aid" <?php echo ($filter == 'Financial Aid') ? 'selected' : ''; ?>>Financial Aid</option>
                        </select>
                    </form>
                </div>

                <?php while($row = mysqli_fetch_assoc($notices)): ?>
                    <?php 
                        $cat = $row['category'];
                        $tagClass = 'tag-default';
                        if($cat == 'Event') $tagClass = 'tag-event';
                        elseif($cat == 'Academic') $tagClass = 'tag-academic';
                        elseif($cat == 'Alert') $tagClass = 'tag-alert';
                        elseif($cat == 'Schedule') $tagClass = 'tag-schedule';
                        elseif($cat == 'Maintenance') $tagClass = 'tag-maintenance';
                        elseif($cat == 'Financial Aid') $tagClass = 'tag-financial';
                    ?>
                    <div class="notice-card">
                        <div style="flex:1;">
                            <span class="tag <?php echo $tagClass; ?>"><?php echo $cat; ?></span>
                            <h4 style="margin:12px 0 8px 0; font-size: 1.1rem;"><?php echo htmlspecialchars($row['title']); ?></h4>
                            <div class="manage-desc" id="desc-<?php echo $row['id']; ?>"><?php echo nl2br(htmlspecialchars($row['description'])); ?></div>
                            <small style="color: var(--text-muted); font-weight: 600;">🗓 <?php echo date('M d, Y', strtotime($row['date_posted'])); ?></small>
                        </div>
                        <div class="actions">
                            <button onclick="toggleDetails(<?php echo $row['id']; ?>)" class="btn-icon details-btn">👁</button>
                            <a href="admin_panel.php?edit=<?php echo $row['id']; ?>" class="btn-icon edit-btn">✎</a>
                            <button onclick="openDeleteModal(<?php echo $row['id']; ?>)" class="btn-icon delete-btn">🗑</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <script>
        function toggleFields(val) {
            document.getElementById('event-extra').style.display = (val === 'Event') ? 'block' : 'none';
            document.getElementById('schedule-extra').style.display = (val === 'Schedule') ? 'block' : 'none';
        }
        function toggleDetails(id) {
            const desc = document.getElementById('desc-' + id);
            desc.style.display = (desc.style.display === 'block') ? 'none' : 'block';
        }

        // --- NEW MODAL LOGIC ---
        function openDeleteModal(id) {
            const modal = document.getElementById('deleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.href = "admin_panel.php?delete=" + id;
            modal.style.display = "flex";
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = "none";
        }

        window.onload = function() {
            toggleFields(document.querySelector('select[name="category"]').value);
            // Auto-hide toast
            const toast = document.querySelector('.toast');
            if(toast) {
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100%)';
                    toast.style.transition = 'all 0.5s ease';
                    setTimeout(() => toast.remove(), 500);
                }, 3000);
            }
        };

        const ctx = document.getElementById('statChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Number of Posts',
                    data: <?php echo json_encode($chart_values); ?>,
                    backgroundColor: '#4f46e5',
                    borderRadius: 8,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>