<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features | CampusBoard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #9061F9;
            --primary-light: #f3f4ff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg: #ffffff;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background: var(--bg); 
            color: var(--text-main);
            line-height: 1.6;
            padding: 60px 10%;
        }

        .header { text-align: center; max-width: 800px; margin: 0 auto 80px; }
        
        .header h1 { 
            font-size: 3rem; 
            font-weight: 800; 
            letter-spacing: -2px; 
            margin-bottom: 20px;
        }

        .header h1 span { color: var(--primary); }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .feature-card {
            padding: 40px;
            border-radius: 24px;
            border: 1px solid var(--border);
            transition: 0.3s;
            background: white;
        }

        .feature-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -15px rgba(144, 97, 249, 0.15);
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: var(--primary-light);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 25px;
        }

        .feature-card h3 { font-size: 1.25rem; margin-bottom: 15px; color: var(--primary); }
        .feature-card p { color: var(--text-muted); font-size: 0.95rem; }

        .cta-section {
            background: var(--primary);
            padding: 60px;
            border-radius: 30px;
            text-align: center;
            color: white;
        }

        .cta-section h2 { font-size: 2rem; margin-bottom: 20px; }
        
        .btn-white {
            display: inline-block;
            background: white;
            color: var(--primary);
            padding: 15px 35px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 800;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-white:hover { transform: scale(1.05); }

        .back-link { 
            display: inline-block; 
            margin-bottom: 30px; 
            text-decoration: none; 
            color: var(--primary); 
            font-weight: 700; 
        }
    </style>
</head>
<body>

    <a href="index.php" class="back-link">← Back to Home</a>

    <div class="header">
        <h1>Everything you need in <span>one place.</span></h1>
        <p>CampusBoard is built to ensure you never miss an update. From academic deadlines to campus events, we keep you in the loop.</p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="icon-circle">📢</div>
            <h3>Live Announcements</h3>
            <p>Get instant updates from different departments including Academic, Facilities, and Financial Aid.</p>
        </div>

        <div class="feature-card">
            <div class="icon-circle">📅</div>
            <h3>Event Discovery</h3>
            <p>Stay informed about concerts, seminars, and workshops. Check locations and times at a glance.</p>
        </div>

        <div class="feature-card">
            <div class="icon-circle">🔎</div>
            <h3>Lost & Found</h3>
            <p>Report lost items or check if your missing belongings have been found by the campus community.</p>
        </div>

        <div class="feature-card">
            <div class="icon-circle">⏱</div>
            <h3>Smart Schedules</h3>
            <p>Quickly search for your department's latest timetables and academic schedules without scrolling.</p>
        </div>

        <div class="feature-card">
            <div class="icon-circle">🚨</div>
            <h3>Instant Alerts</h3>
            <p>Receive high-priority emergency notifications and maintenance alerts directly on your dashboard.</p>
        </div>

        <div class="feature-card">
            <div class="icon-circle">🎨</div>
            <h3>Modern Interface</h3>
            <p>A clean, user-friendly design tailored for students to find information in seconds.</p>
        </div>
    </div>

    <div class="cta-section">
        <h2>Ready to stay informed?</h2>
        <p>Access the portal now and join your campus digital community.</p>
        <a href="student_dashboard.php" class="btn-white">Go to Student Portal</a>
    </div>

</body>
</html>