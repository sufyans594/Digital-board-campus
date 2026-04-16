<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | CampusBoard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #9061F9;
            --primary-dark: #7c3aed;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg: #ffffff;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background: var(--bg); 
            color: var(--text-main);
            line-height: 1.8;
            padding: 80px 10%;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* --- FIXED BACK BUTTON --- */
        .btn-back {
            display: inline-block;
            text-decoration: none;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 40px;
            font-size: 0.9rem;
            transition: 0.3s ease;
        }

        .btn-back:hover { 
            transform: translateX(-5px); 
            color: var(--primary-dark);
        }

        h1 { 
            font-size: 2.5rem; 
            font-weight: 800; 
            margin-bottom: 10px; 
            letter-spacing: -1px; 
        }

        .date { 
            color: var(--text-muted); 
            font-size: 0.9rem; 
            margin-bottom: 50px; 
            display: block;
        }

        h2 { 
            font-size: 1.4rem; 
            font-weight: 700; 
            margin-top: 30px;
            margin-bottom: 15px; 
            color: var(--primary); 
        }

        p { color: var(--text-muted); margin-bottom: 15px; }

        .footer-note {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <a href="index.html" class="btn-back">← Back to Home</a>
        
        <h1>Terms of Service</h1>
        <p class="date">Last updated: January 2026</p>

        <section>
            <h2>1. Acceptance of Terms</h2>
            <p>By accessing CampusBoard, you agree to comply with campus communication policies. Unauthorized posting of content is strictly prohibited.</p>
        </section>

        <section>
            <h2>2. User Conduct</h2>
            <p>Users must not post defamatory, offensive, or inaccurate information. Admin accounts are responsible for the validity of all announcements.</p>
        </section>

        <section>
            <h2>3. Privacy</h2>
            <p>We respect your data. Information collected is used solely for campus identification and notification purposes.</p>
        </section>

        <div class="footer-note">
            © 2026 CampusBoard Inc. All rights reserved.
        </div>
    </div>

</body>
</html>