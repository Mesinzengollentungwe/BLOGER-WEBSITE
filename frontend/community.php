<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .community-container {
            max-width: 1000px;
            margin: 100px auto 60px;
            padding: 0 20px;
        }
        .writer-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .writer-avatar-lg {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #e05a2b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            flex-shrink: 0;
        }
        .writer-info {
            flex: 1;
        }
        .writer-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .writer-bio {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        .writer-stats {
            display: flex;
            gap: 20px;
            font-size: 0.8rem;
            color: #718096;
        }
        .follow-btn {
            background: #e05a2b;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
        }
        .follow-btn.following {
            background: #2b6cb0;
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
                <li><a href="community.php" class="active">Community</a></li>
                <li><a href="#" onclick="logout()">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="community-container">
        <h1>Writer's <span style="color:#e05a2b">Community</span></h1>
        <p>Connect with fellow writers and grow together.</p>
        <div id="writersList"><div class="loading">Loading writers...</div></div>
    </div>

    <script>
        let following = JSON.parse(localStorage.getItem('following') || '[]');
        
        async function loadWriters() {
            try {
                const response = await fetch('../backend/api/get-writers.php');
                const data = await response.json();
                
                const container = document.getElementById('writersList');
                
                if (data.success && data.writers) {
                    container.innerHTML = data.writers.map(writer => {
                        const isFollowing = following.includes(writer.name);
                        return `
                            <div class="writer-card">
                                <div class="writer-avatar-lg">${escapeHtml(writer.avatar)}</div>
                                <div class="writer-info">
                                    <div class="writer-name">${escapeHtml(writer.name)}</div>
                                    <div class="writer-bio">${escapeHtml(writer.bio)}</div>
                                    <div class="writer-stats">
                                        <span><i class="fa fa-book"></i> ${writer.post_count} posts</span>
                                        <span><i class="fa fa-users"></i> ${writer.followers} followers</span>
                                    </div>
                                </div>
                                <button class="follow-btn ${isFollowing ? 'following' : ''}" onclick="toggleFollow('${escapeHtml(writer.name)}', this)">
                                    ${isFollowing ? 'Following' : 'Follow'}
                                </button>
                            </div>
                        `;
                    }).join('');
                } else {
                    container.innerHTML = '<div class="error-message">Could not load writers</div>';
                }
            } catch (error) {
                document.getElementById('writersList').innerHTML = '<div class="error-message">Error loading writers. Make sure backend is running.</div>';
            }
        }
        
function toggleFollow(writerName, button) {
            const index = following.indexOf(writerName);
            const action = index === -1 ? 'follow' : 'unfollow';
            
            const userStr = localStorage.getItem('user');
            const currentUser = userStr ? JSON.parse(userStr) : null;
            const username = currentUser ? currentUser.name : null;
            
            if (index === -1) {
                following.push(writerName);
                button.textContent = 'Following';
                button.classList.add('following');
                showToast(`Now following ${writerName}`);
            } else {
                following.splice(index, 1);
                button.textContent = 'Follow';
                button.classList.remove('following');
                showToast(`Unfollowed ${writerName}`);
            }
            localStorage.setItem('following', JSON.stringify(following));
            
            fetch('../backend/api/follow-writer.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ writer_name: writerName, username: username, action: action })
            }).catch(e => console.error('API error:', e));
        }
        
        function showToast(message) {
            let toast = document.getElementById('toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toast';
                toast.style.cssText = 'position:fixed;bottom:30px;left:50%;transform:translateX(-50%);background:#1a202c;color:white;padding:12px 24px;border-radius:50px;z-index:1000;';
                document.body.appendChild(toast);
            }
            toast.textContent = message;
            toast.style.display = 'block';
            setTimeout(() => { toast.style.display = 'none'; }, 2000);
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
        
        loadWriters();
    </script>
</body>
</html>
