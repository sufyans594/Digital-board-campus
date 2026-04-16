<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support | CampusBoard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #9061F9;
            --primary-dark: #7c3aed;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg: #F8F9FF;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background: var(--bg); 
            color: var(--text-main);
            line-height: 1.8;
            padding: 80px 10%;
            background-image: radial-gradient(circle at 10% 10%, #efeeff 0%, transparent 30%);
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

        p.intro { color: var(--text-muted); font-size: 1.1rem; margin-bottom: 40px; }

        .contact-card { 
            background: white;
            border: 1px solid var(--border); 
            padding: 40px; 
            border-radius: 24px; 
            max-width: 500px; 
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .contact-card h3 { 
            font-size: 1.25rem; 
            font-weight: 700; 
            margin-bottom: 10px; 
            color: var(--text-main);
        }

        .status { 
            color: #10b981; /* Green for response time */
            font-size: 0.85rem; 
            font-weight: 600;
            margin-bottom: 25px; 
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .contact-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .contact-item:last-child { border-bottom: none; }

        .contact-item strong { display: block; font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.5px; }
        .contact-item span { font-size: 1rem; font-weight: 600; color: var(--text-main); }

        .footer-note {
            margin-top: 60px;
            padding-top: 30px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <a href="index.html" class="btn-back">← Back to Home</a>
        
        <h1>Support Center</h1>
        <p class="intro">Need help with the notice board? Our team is here to assist you.</p>
        
        <div class="contact-card">
            <h3>Contact Technical Support</h3>
            <div class="status">● Response time: Within 24 hours</div>
            
            <div class="contact-item">
                <strong>Email Address</strong>
                <span>stmu@.edu.pk</span>
            </div>
            
            <div class="contact-item">
                <strong>Phone Number</strong>
                <span>+92 332 423434</span>
            </div>
        </div>

        <div class="footer-note">
            © 2026 CampusBoard Inc. All rights reserved.
        </div>
    </div>

</body>
</html>