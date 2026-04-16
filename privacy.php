<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | CampusBoard</title>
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

        .last-updated { 
            color: var(--text-muted); 
            font-size: 0.9rem; 
            margin-bottom: 50px; 
            display: block;
        }

        section { margin-bottom: 40px; }

        h2 { 
            font-size: 1.4rem; 
            font-weight: 700; 
            margin-bottom: 15px; 
            color: var(--primary); 
        }

        p { color: var(--text-muted); margin-bottom: 15px; }

        ul { list-style: none; margin-bottom: 15px; }
        ul li { 
            color: var(--text-muted); 
            padding-left: 20px; 
            position: relative; 
            margin-bottom: 10px;
        }
        ul li::before { 
            content: "•"; 
            color: var(--primary); 
            font-weight: bold; 
            position: absolute; 
            left: 0; 
        }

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
        
        <h1>Privacy Policy</h1>
        <span class="last-updated">Last Updated: January 01, 2026</span>

        <section>
            <h2>1. Information We Collect</h2>
            <p>To provide a functional campus notice board, we collect limited personal information from students and administrators:</p>
            <ul>
                <li><strong>Account Data:</strong> Name, institutional email, and department.</li>
                <li><strong>Content Data:</strong> Notices, events, and lost & found reports posted by authorized users.</li>
                <li><strong>Log Data:</strong> IP addresses and access timestamps for security monitoring.</li>
            </ul>
        </section>

        <section>
            <h2>2. How We Use Your Data</h2>
            <p>Your information is used strictly to maintain the integrity of the notice board:</p>
            <ul>
                <li>To verify student and administrator identity.</li>
                <li>To display notice authorship (e.g., "Posted by Dean's Office").</li>
                <li>To send critical campus alerts via the platform dashboard.</li>
            </ul>
        </section>

        <section>
            <h2>3. Data Protection</h2>
            <p>We implement security measures to protect your information from unauthorized access. We do not sell, trade, or share your personal data with third-party advertisers.</p>
        </section>

        <section>
            <h2>4. Cookies</h2>
            <p>CampusBoard uses essential session cookies to keep you logged in and remember your dashboard preferences. These do not track your activity outside of this platform.</p>
        </section>

        <div class="footer-note">
            © 2026 CampusBoard Inc. All rights reserved.
        </div>
    </div>

</body>
</html>