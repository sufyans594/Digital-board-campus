<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit(); 
}

// --- DATABASE ACTIONS (Original Logic Maintained) ---
if (isset($_GET['returned'])) {
    $id = intval($_GET['returned']);
    mysqli_query($conn, "UPDATE notices SET status = 'Returned' WHERE id = $id");
    header("Location: admin_lost_found.php?msg=updated");
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM notices WHERE id = $id");
    header("Location: admin_lost_found.php?msg=deleted");
    exit();
}

if (isset($_POST['add_item'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $date = $_POST['date'];
    
    // Force 'LostFound' category to ensure it appears in all board filters
    $sql = "INSERT INTO notices (title, description, category, date_posted, status) 
            VALUES ('$title', '$desc', 'LostFound', '$date', 'Not Collected')";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: admin_lost_found.php?msg=success");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found | Command Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --danger: #ef4444;
            --success: #166534;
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

        /* --- SIDEBAR (Matched to Dashboard) --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid var(--border);
            position: fixed;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            box-sizing: border-box;
        }
        
        .logo { font-weight: 800; font-size: 1.1rem; color: var(--text-main); display: flex; align-items: center; gap: 10px; }
        .logo-icon { background: var(--primary); color: white; padding: 6px; border-radius: 8px; display: flex; }

        .nav-links { display: flex; flex-direction: column; gap: 8px; }
        .nav-links a { 
            color: var(--text-muted); 
            text-decoration: none; 
            padding: 12px 16px;
            font-size: 14px; 
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease; 
        }
        .nav-links a:hover { color: var(--primary); background: #f1f5f9; }
        .nav-links a.nav-active { background: #eef2ff; color: var(--primary); }

        .logout-btn {
            color: var(--danger) !important;
            background: #fef2f2 !important;
            border: 1px solid #fee2e2;
            margin-top: auto;
            text-align: center;
        }

        /* --- MAIN CONTENT WRAPPER --- */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
            box-sizing: border-box;
        }

        .header-title { margin-top: 0; margin-bottom: 30px; }

        /* --- LAYOUT GRID --- */
        .admin-container { 
            display: grid; 
            grid-template-columns: 400px 1fr; 
            gap: 30px; 
        }

        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 16px; 
            border: 1px solid var(--border); 
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        h3 { margin-top: 0; font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; color: var(--text-main); }

        label { display: block; margin-top: 18px; font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        input, textarea { 
            width: 100%; padding: 12px; margin-top: 6px; 
            border: 1px solid var(--border); border-radius: 10px; 
            box-sizing: border-box; font-family: inherit; font-size: 14px;
            background: #fcfdfe; transition: border 0.2s;
        }
        input:focus, textarea:focus { outline: none; border-color: var(--primary); }
        
        .btn-primary { 
            background: var(--primary); color: white; border: none; 
            padding: 14px; border-radius: 10px; font-weight: 700; 
            cursor: pointer; transition: 0.3s; width: 100%; margin-top: 25px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }

        /* --- INVENTORY LIST --- */
        .item-row { 
            padding: 24px; 
            border-bottom: 1px solid var(--border); 
            transition: 0.2s;
        }
        .item-row:last-child { border: none; }
        .item-row:hover { background: #fcfdfe; }

        .item-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .item-name { font-size: 1.1rem; font-weight: 700; color: var(--text-main); }
        
        .status-badge { 
            font-size: 10px; padding: 4px 12px; border-radius: 6px; 
            font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .status-pending { background: #fee2e2; color: #991b1b; }
        .status-returned { background: #dcfce7; color: #166534; }

        .item-meta { color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px; }
        .item-meta strong { color: var(--text-main); font-weight: 600; }

        /* Action Buttons */
        .action-group { display: flex; gap: 8px; }
        .btn-action {
            padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border);
            text-decoration: none; font-size: 13px; font-weight: 700;
            transition: 0.2s; cursor: pointer; background: white; color: var(--text-main);
        }
        .btn-action:hover { background: #f1f5f9; }
        .btn-delete { color: var(--danger); }
        .btn-delete:hover { background: #fef2f2; border-color: var(--danger); }

        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); font-weight: 500; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            BOARD ADMIN
        </div>
        <div class="nav-links">
            <a href="admin_panel.php">Dashboard</a>
            <a href="admin_lost_found.php" class="nav-active">Lost & Found</a>
            <a href="student_dashboard.php">Student Portal</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="main-wrapper">
        <h2 class="header-title">Lost & Found Management</h2>

        <div class="admin-container">
            <section class="card">
                <h3>✨ Post Found Item</h3>
                <form method="POST">
                    <label>Item Name / Description</label>
                    <input type="text" name="title" placeholder="e.g., Blue HydroFlask Bottle" required>
                    
                    <label>Finding Location</label>
                    <textarea name="description" placeholder="Specify room, building, or landmarks..." rows="4" required></textarea>
                    
                    <label>Date Discovered</label>
                    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>">
                    
                    <button type="submit" name="add_item" class="btn-primary">Publish to Board</button>
                </form>
            </section>

            <section class="card" style="padding: 0;">
                <div style="padding: 25px 30px; border-bottom: 1px solid var(--border);">
                    <h3 style="margin: 0;">📦 Active Inventory</h3>
                </div>

                <div class="inventory-list">
                    <?php
                    $sql = "SELECT * FROM notices 
                            WHERE category = 'LostFound' 
                            OR category IS NULL 
                            OR category = '' 
                            ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($result) > 0):
                        while ($item = mysqli_fetch_assoc($result)): 
                            $isReturned = ($item['status'] == 'Returned');
                    ?>
                        <div class="item-row">
                            <div class="item-header">
                                <span class="item-name"><?php echo htmlspecialchars($item['title']); ?></span>
                                <span class="status-badge <?php echo $isReturned ? 'status-returned' : 'status-pending'; ?>">
                                    <?php echo $isReturned ? 'Returned' : 'Not Collected'; ?>
                                </span>
                            </div>
                            
                            <div class="item-meta">
                                Found on <strong><?php echo date('F j, Y', strtotime($item['date_posted'])); ?></strong> <br>
                                Location: <strong><?php echo htmlspecialchars($item['description']); ?></strong>
                            </div>
                            
                            <div class="action-group">
                                <?php if(!$isReturned): ?>
                                    <a href="admin_lost_found.php?returned=<?php echo $item['id']; ?>" class="btn-action">
                                        Mark Returned
                                    </a>
                                <?php endif; ?>
                                <a href="admin_lost_found.php?delete=<?php echo $item['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Permanently delete this record?')">
                                    Delete
                                </a>
                            </div>
                        </div>
                    <?php 
                        endwhile; 
                    else: ?>
                        <div class="empty-state">
                            <p>No items currently listed in inventory.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>

</body>
</html>