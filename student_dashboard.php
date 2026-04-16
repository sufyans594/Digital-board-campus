<?php 
include 'db.php'; 

// Get current view and category from URL
$view = $_GET['view'] ?? 'home'; 
$cat = $_GET['cat'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | CampusBoard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary: #9061F9;
            --primary-dark: #7c3aed;
            --primary-light: #f3f4ff;
            --accent: #ff4d94;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --white: #ffffff;
            --border: rgba(226, 232, 240, 0.8);
            --brand-gradient: linear-gradient(135deg, #9061F9 0%, #ff4d94 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background: #fdfdff; 
            color: var(--text-main);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Background Orbs */
        .orb {
            position: fixed;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.3;
            animation: float 20s infinite alternate;
        }
        .orb-1 { background: #d8b4fe; top: -100px; right: -100px; }
        .orb-2 { background: #fee2e2; bottom: -100px; left: -100px; animation-delay: -5s; }

        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 100px); }
        }

        /* --- Navbar --- */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo { 
            font-weight: 800; 
            font-size: 1.4rem; 
            display: flex;
            align-items: center;
            gap: 12px;
            color: #0f172a; /* Dark text for 'CAMPUSBOARD' */
            text-decoration: none;
        }

        .logo-icon-box {
            background: var(--primary);
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .nav-links { display: flex; gap: 8px; align-items: center; }
        .nav-links a { 
            color: var(--text-muted); 
            text-decoration: none; 
            padding: 10px 18px;
            font-size: 14px; 
            font-weight: 700;
            border-radius: 12px;
            transition: 0.3s;
        }
        .nav-links a:hover { color: var(--primary); background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .nav-links a.active { color: var(--primary); background: white; box-shadow: 0 4px 12px rgba(144, 97, 249, 0.15); }

        .admin-pill { 
            border: 1px solid var(--primary) !important; 
            color: var(--primary) !important;
            margin-left: 10px;
        }

        /* --- Hero Banner --- */
        .banner-section {
            padding: 80px 8% 40px;
            text-align: center;
        }

        .badge-tag {
            background: var(--primary-light);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 20px;
            border: 1px solid rgba(144, 97, 249, 0.2);
        }

        .gradient-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            letter-spacing: -2px;
            color: var(--text-main);
        }

        .gradient-title span {
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .banner-text {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 40px;
        }

        .btn-solid {
            background: var(--brand-gradient);
            color: white;
            padding: 16px 32px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(144, 97, 249, 0.4);
            transition: 0.3s;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        .btn-solid:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(144, 97, 249, 0.5); }

        .btn-outline {
            background: white;
            border: 1px solid var(--border);
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 700;
            text-decoration: none;
            color: var(--text-main);
            display: inline-block;
            transition: 0.3s;
        }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-3px); }

        /* --- Content Area --- */
        .main-content { max-width: 1100px; margin: 40px auto; padding: 0 8%; }
        .content-header h2 { font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin-bottom: 10px; }

        .status-badge { 
            font-size: 10px; 
            padding: 6px 12px; 
            border-radius: 8px; 
            font-weight: 800; 
            float: right; 
            text-transform: uppercase;
        }
        .collected { background: #dcfce7; color: #166534; }
        .not-collected { background: #fee2e2; color: #991b1b; }
        
        .notice-card { 
            background: white; 
            padding: 35px; 
            border-radius: 28px; 
            margin-bottom: 24px; 
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .notice-card:hover { 
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border-color: var(--primary);
        }
        .post-date { color: var(--text-muted); font-size: 0.85rem; font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 6px; }
        
        .pill-container { display: flex; gap: 10px; margin: 25px 0 40px; flex-wrap: wrap; }
        .pill { 
            text-decoration: none; 
            padding: 10px 22px; 
            background: white; 
            color: var(--text-muted); 
            border: 1px solid var(--border);
            border-radius: 50px; 
            font-size: 0.9rem; 
            font-weight: 700;
            transition: 0.3s;
        }
        .pill:hover, .pill.active { background: var(--primary); color: white; border-color: var(--primary); box-shadow: 0 8px 20px rgba(144, 97, 249, 0.3); }

        .empty-state { text-align: center; padding: 80px; color: var(--text-muted); background: white; border-radius: 30px; border: 2px dashed var(--border); }

        .search-box { display: flex; gap: 12px; margin: 30px 0; background: white; padding: 10px; border-radius: 20px; border: 1px solid var(--border); }
        .search-box input { padding: 15px 20px; border-radius: 12px; border: 1px solid transparent; background: #f8fafc; flex: 1; outline: none; font-weight: 600; font-size: 1rem; }
        .search-box input:focus { background: white; border-color: var(--primary); }

        .learn-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-top: 40px; }
        .icon-box { width: 60px; height: 60px; background: var(--primary-light); border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 20px; color: var(--primary); }
        
        .cat-tag {
            font-size: 10px;
            font-weight: 800;
            background: #eef2ff;
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 6px;
            margin-left: 10px;
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .navbar { padding: 1rem 5%; }
            .nav-links { display: none; }
            .gradient-title { font-size: 2.8rem; }
        }
    </style>
</head>
<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <nav class="navbar">
        <a href="student_dashboard.php" class="logo">
            <div class="logo-icon-box">
                <i class="fa-solid fa-grip"></i>
            </div>
            CAMPUSBOARD
        </a>
        <div class="nav-links">
            <a href="student_dashboard.php" class="<?php echo ($view == 'home') ? 'active' : ''; ?>">Home</a>
            <a href="?view=announcements" class="<?php echo ($view == 'announcements') ? 'active' : ''; ?>">Announcements</a>
            <a href="?view=events" class="<?php echo ($view == 'events') ? 'active' : ''; ?>">Events</a>
            <a href="?view=alerts" class="<?php echo ($view == 'alerts') ? 'active' : ''; ?>">Alerts</a>
            <a href="?view=schedules" class="<?php echo ($view == 'schedules') ? 'active' : ''; ?>">Schedules</a>
            <a href="?view=lostfound" class="<?php echo ($view == 'lostfound') ? 'active' : ''; ?>">Lost & Found</a>
            <a href="login.php" class="admin-pill">Admin Login</a>
        </div>
    </nav>

    <?php if ($view == 'home'): ?>
    <header class="banner-section">
        <div class="banner-inner">
            <span class="badge-tag">Student Command Center</span>
            <h1 class="gradient-title">Stay Connected <br> <span>& Informed.</span></h1>
            <p class="banner-text">The all-in-one digital hub for real-time announcements, campus events, and academic schedules.</p>
            <div class="banner-btns">
                <a href="?view=announcements" class="btn-solid">Explore Feed</a>
                <a href="?view=learn" class="btn-outline">Platform Guide</a>
            </div>
        </div>
    </header>
    <?php endif; ?>

    <main class="main-content">
        
        <?php if ($view == 'home'): ?>
            <div class="content-header">
                <h2>Recent Updates</h2>
                <p style="color:var(--text-muted)">Latest news and reports from across the campus.</p>
            </div>
            <div class="notice-list">
                <?php
                $sql = "SELECT * FROM notices WHERE category NOT IN ('Schedule', 'LostFound') AND category NOT LIKE '%Lost%' AND category NOT LIKE '%Found%' ORDER BY date_posted DESC LIMIT 10";
                $res = mysqli_query($conn, $sql);
                if(mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $c = !empty($row['category']) ? $row['category'] : 'General';
                        echo "<div class='notice-card'>
                                <span class='post-date'><i class='fa-regular fa-calendar-check'></i> ".date('M d, Y', strtotime($row['date_posted']))." <span class='cat-tag'>$c</span></span>
                                <h3>".htmlspecialchars($row['title'])."</h3>
                                <p style='color:var(--text-muted); margin-top:10px;'>".nl2br(htmlspecialchars($row['description']))."</p>
                              </div>";
                    }
                } else { echo "<p class='empty-state'>No recent updates available.</p>"; }
                ?>
            </div>

        <?php elseif ($view == 'announcements'): ?>
            <div class="content-header">
                <h2>Announcements</h2>
                <div class="pill-container">
                    <a href="?view=announcements" class="pill <?php echo ($cat == '') ? 'active' : ''; ?>">All Feed</a>
                    <a href="?view=announcements&cat=Academic" class="pill <?php echo ($cat == 'Academic') ? 'active' : ''; ?>">Academic</a>
                    <a href="?view=announcements&cat=Financial Aid" class="pill <?php echo ($cat == 'Financial Aid') ? 'active' : ''; ?>">Financial Aid</a>
                    <a href="?view=announcements&cat=Maintenance" class="pill <?php echo ($cat == 'Maintenance') ? 'active' : ''; ?>">Maintenance</a>
                </div>
            </div>
            <div class="notice-list">
                <?php
                $sql = "SELECT * FROM notices WHERE category NOT IN ('Event', 'Schedule', 'Alert', 'LostFound') 
                        AND category NOT LIKE '%Lost%' 
                        AND category NOT LIKE '%Found%'
                        AND category != ''";
                if ($cat) {
                    $safe_cat = mysqli_real_escape_string($conn, $cat);
                    $sql .= " AND category = '$safe_cat'";
                }
                $res = mysqli_query($conn, $sql . " ORDER BY date_posted DESC");
                if(mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $display_cat = !empty($row['category']) ? $row['category'] : 'Announcement';
                        echo "<div class='notice-card'>
                                <span class='post-date'><i class='fa-regular fa-calendar'></i> ".date('M d, Y', strtotime($row['date_posted']))." <span class='cat-tag'>$display_cat</span></span>
                                <h3>".htmlspecialchars($row['title'])."</h3>
                                <p style='color:var(--text-muted); margin-top:10px;'>".nl2br(htmlspecialchars($row['description']))."</p>
                              </div>";
                    }
                } else { echo "<p class='empty-state'>No announcements found.</p>"; }
                ?>
            </div>

        <?php elseif ($view == 'events'): ?>
            <div class="content-header"><h2>Upcoming Events</h2></div>
            <div class="notice-list">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM notices WHERE category = 'Event' ORDER BY date_posted DESC");
                if (mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<div class='notice-card'>
                                <span class='post-date'><i class='fa-regular fa-calendar-days'></i> ".date('M d, Y', strtotime($row['date_posted']))."</span>
                                <h3>".htmlspecialchars($row['title'])."</h3>";
                        if(!empty($row['location']) || !empty($row['event_time'])) {
                            echo "<div style='display:flex; gap:20px; color:var(--primary); font-weight:800; font-size:0.85rem; margin:15px 0;'>";
                            if(!empty($row['location'])) echo "<span><i class='fa-solid fa-location-dot'></i> ".htmlspecialchars($row['location'])."</span>";
                            if(!empty($row['event_time'])) echo "<span><i class='fa-regular fa-clock'></i> ".date('h:i A', strtotime($row['event_time']))."</span>";
                            echo "</div>";
                        }
                        echo "<p style='color:var(--text-muted)'>".nl2br(htmlspecialchars($row['description']))."</p></div>";
                    }
                } else { echo "<p class='empty-state'>No events scheduled. Check back later!</p>"; }
                ?>
            </div>

        <?php elseif ($view == 'lostfound'): ?>
            <div class="content-header"><h2>Lost & Found</h2></div>
            <div class="notice-list">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM notices WHERE category = 'LostFound' OR category LIKE '%Lost%' OR category LIKE '%Found%' ORDER BY date_posted DESC");
                if (mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $status = !empty($row['status']) ? $row['status'] : 'Available';
                        $status_class = (strtolower($status) == 'collected') ? 'collected' : 'not-collected';
                        echo "<div class='notice-card'>
                                <span class='status-badge $status_class'>".htmlspecialchars($status)."</span>
                                <span class='post-date'>Reported: ".date('M d, Y', strtotime($row['date_posted']))."</span>
                                <h3><i class='fa-solid fa-box-archive'></i> ".htmlspecialchars($row['title'])."</h3>
                                <p style='color:var(--text-muted); margin-top:10px;'>".nl2br(htmlspecialchars($row['description']))."</p>
                              </div>";
                    }
                } else { echo "<p class='empty-state'>No items reported in Lost & Found.</p>"; }
                ?>
            </div>

        <?php elseif ($view == 'schedules'): ?>
            <div class="content-header">
                <h2>Campus Timetables</h2>
                <form method="POST" class="search-box">
                    <input type="text" name="dept" placeholder="Department (e.g. CS)" required>
                    <input type="text" name="sem" placeholder="Semester" required>
                    <button type="submit" name="find_sche" class="btn-solid" style="padding:10px 25px; border-radius:10px;">Search</button>
                </form>
            </div>
            <div class="notice-list">
                <?php
                if (isset($_POST['find_sche'])) {
                    $dept = mysqli_real_escape_string($conn, $_POST['dept']);
                    $sem = mysqli_real_escape_string($conn, $_POST['sem']);
                    $res = mysqli_query($conn, "SELECT * FROM notices WHERE category='Schedule' AND department LIKE '%$dept%' AND semester LIKE '%$sem%'");
                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            echo "<div class='notice-card'><h3>".htmlspecialchars($row['title'])."</h3>";
                            if(!empty($row['image_path'])) echo "<img src='{$row['image_path']}' style='width:100%; border-radius:18px; margin-top:20px; border:1px solid var(--border);'>";
                            echo "</div>";
                        }
                    } else { echo "<p class='empty-state'>No schedules found for this search.</p>"; }
                } else {
                    echo "<p class='empty-state'>Please enter your Department and Semester to view your timetable.</p>";
                }
                ?>
            </div>

        <?php elseif ($view == 'alerts'): ?>
            <div class="content-header"><h2>Important Alerts</h2></div>
            <div class="notice-list">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM notices WHERE category = 'Alert' ORDER BY date_posted DESC");
                if (mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<div class='notice-card' style='border-left:6px solid #ef4444'>
                                <h3 style='color:#ef4444'><i class='fa-solid fa-triangle-exclamation'></i> ".htmlspecialchars($row['title'])."</h3>
                                <p style='color:var(--text-muted); margin-top:10px;'>".nl2br(htmlspecialchars($row['description']))."</p>
                              </div>";
                    }
                } else { echo "<p class='empty-state'>No active alerts.</p>"; }
                ?>
            </div>

        <?php elseif ($view == 'learn'): ?>
            <div class="content-header" style="text-align: center;">
                <h2>Platform <span>Guide.</span></h2>
                <p>Master your digital campus experience.</p>
            </div>
            <div class="learn-grid">
                <div class="notice-card">
                    <div class="icon-box"><i class="fa-solid fa-bullhorn"></i></div>
                    <h3 style="color: var(--primary);">Announcements</h3>
                    <p style="color:var(--text-muted)">Filter news by department to find academic or maintenance updates relevant to you.</p>
                </div>
                <div class="notice-card">
                    <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
                    <h3 style="color: var(--primary);">Events</h3>
                    <p style="color:var(--text-muted)">Find seminars and workshops. Check the pinned location and time for each entry.</p>
                </div>
                <div class="notice-card">
                    <div class="icon-box"><i class="fa-solid fa-box-open"></i></div>
                    <h3 style="color: var(--primary);">Lost & Found</h3>
                    <p style="color:var(--text-muted)">Check reported items. 'Collected' items have already been successfully returned.</p>
                </div>
                <div class="notice-card">
                    <div class="icon-box"><i class="fa-solid fa-table-list"></i></div>
                    <h3 style="color: var(--primary);">Schedules</h3>
                    <p style="color:var(--text-muted)">Search by Department and Semester to retrieve your specific class timetable.</p>
                </div>
            </div>
            <div style="text-align: center; margin: 40px 0;">
                <a href="student_dashboard.php" class="btn-solid">Return to Home</a>
            </div>
        <?php endif; ?>

    </main>

    <footer style="text-align: center; padding: 40px; color: var(--text-muted); font-size: 0.9rem; border-top: 1px solid var(--border); background: white; margin-top: 50px;">
        © 2026 CampusBoard Hub. Empowering Student Communication.
    </footer>
</body>
</html>