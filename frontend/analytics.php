<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .analytics-container {
            max-width: 1200px;
            margin: 100px auto 60px;
            padding: 0 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #e05a2b;
        }
        .top-posts {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .post-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .loading { text-align: center; padding: 40px; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="nav-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></a>
            <ul class="nav-links">
                <li><a href="write-new.php">Write</a></li>
                <li><a href="my-stories.php">My Stories</a></li>
                <li><a href="community.php">Community</a></li>
                <li><a href="#" onclick="logout()">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="analytics-container">
        <h1>Writer's <span style="color:#e05a2b">Analytics</span></h1>
        <p>Track your readership and engagement.</p>
        <div id="analyticsData"><div class="loading">Loading analytics...</div></div>
    </div>

    <script>
        async function loadAnalytics() {
            try {
                const response = await fetch('../backend/api/get-analytics.php');
                const data = await response.json();
                
                const container = document.getElementById('analyticsData');
                
                if (data.success) {
                    container.innerHTML = `
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number">${data.stats.total_views}</div>
                                <div class="stat-label">Total Views</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">${data.stats.total_likes}</div>
                                <div class="stat-label">Total Likes</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">0</div>
                                <div class="stat-label">Followers</div>
                            </div>
                        </div>
                        
                        <div class="top-posts">
                            <h3>Top Performing Articles</h3>
                            ${data.top_posts.map(post => `
                                <div class="post-row">
                                    <span>${escapeHtml(post.title)}</span>
                                    <span style="color: #e05a2b; font-weight: bold;">${post.views} views</span>
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    container.innerHTML = '<div class="error-message">Could not load analytics</div>';
                }
            } catch (error) {
                document.getElementById('analyticsData').innerHTML = '<div class="error-message">Error loading analytics</div>';
            }
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        async function logout() {
            try {
                await fetch('../backend/api/logout.php');
                localStorage.removeItem('user');
                window.location.href = 'login.php';
            } catch (error) {
                localStorage.removeItem('user');
                window.location.href = 'login.php';
            }
        }
        
        loadAnalytics();
    </script>
</body>
</html>
