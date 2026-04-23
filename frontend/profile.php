<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-container { max-width: 900px; margin: 100px auto 60px; padding: 0 20px; }
        .profile-header { background: white; border-radius: 20px; padding: 40px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; background: #e05a2b; display: inline-flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: bold; color: white; margin-bottom: 20px; }
        .profile-name { font-size: 2rem; font-weight: bold; margin-bottom: 10px; }
        .profile-bio { color: #718096; margin-bottom: 20px; font-size: 1.1rem; }
        .profile-stats { display: flex; justify-content: center; gap: 40px; margin-top: 20px; }
        .profile-stat { text-align: center; }
        .profile-stat-num { font-size: 1.5rem; font-weight: bold; color: #e05a2b; }
        .profile-stat-label { color: #718096; font-size: 0.9rem; }
        .profile-posts { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .profile-post-item { padding: 20px; border-bottom: 1px solid #e2e8f0; }
        .profile-post-item:last-child { border-bottom: none; }
        .profile-post-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 8px; }
        .profile-post-title a { color: #2d3748; text-decoration: none; }
        .profile-post-title a:hover { color: #e05a2b; }
        .profile-post-meta { display: flex; gap: 20px; color: #718096; font-size: 0.85rem; }
        .profile-actions { margin-top: 20px; }
        .btn-follow { background: #e05a2b; color: white; border: none; padding: 12px 30px; border-radius: 40px; font-size: 1rem; cursor: pointer; }
        .btn-follow.following { background: #2b6cb0; }
        .loading { text-align: center; padding: 60px; font-size: 1.2rem; color: #718096; }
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

    <div class="profile-container" id="profileContainer">
        <div class="loading">Loading profile...</div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const profileName = urlParams.get('name');
        
        let currentUser = null;
        try { currentUser = JSON.parse(localStorage.getItem('user')); } catch(e) {}
        
        let following = JSON.parse(localStorage.getItem('following') || '[]');
        
        async function loadProfile() {
            if (!profileName) {
                document.getElementById('profileContainer').innerHTML = '<div class="error-message">No profile specified</div>';
                return;
            }
            
            try {
                const response = await fetch(`./backend/api/get-profile.php?name=${encodeURIComponent(profileName)}`);
                const data = await response.json();
                
                if (data.success) {
                    renderProfile(data.profile);
                } else {
                    document.getElementById('profileContainer').innerHTML = '<div class="error-message">Profile not found</div>';
                }
            } catch (error) {
                document.getElementById('profileContainer').innerHTML = `<div class="error-message">Error: ${error.message}</div>`;
            }
        }
        
        function renderProfile(profile) {
            const container = document.getElementById('profileContainer');
            const isOwnProfile = currentUser && currentUser.name === profile.name;
            const isFollowing = following.includes(profile.name);
            
            let actionButton = '';
            if (!isOwnProfile && currentUser) {
                actionButton = `<button class="btn-follow ${isFollowing ? 'following' : ''}" onclick="toggleFollow()">
                    ${isFollowing ? 'Following' : 'Follow'}
                </button>`;
            } else if (!currentUser) {
                actionButton = `<a href="login.php" class="btn-follow">Login to Follow</a>`;
            }
            
            container.innerHTML = `
                <div class="profile-header">
                    <div class="profile-avatar">${escapeHtml(profile.avatar)}</div>
                    <h1 class="profile-name">${escapeHtml(profile.name)}</h1>
                    <p class="profile-bio">${escapeHtml(profile.bio)}</p>
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-num">${profile.post_count}</div>
                            <div class="profile-stat-label">Posts</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-num">${profile.followers}</div>
                            <div class="profile-stat-label">Followers</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-num">${profile.following}</div>
                            <div class="profile-stat-label">Following</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-num">${profile.total_views}</div>
                            <div class="profile-stat-label">Views</div>
                        </div>
                    </div>
                    <div class="profile-actions">${actionButton}</div>
                </div>
                
                <div class="profile-posts">
                    <h2 style="margin-bottom: 20px;">Posts by ${escapeHtml(profile.name)}</h2>
                    ${profile.posts.length > 0 ? profile.posts.map(post => `
                        <div class="profile-post-item">
                            <div class="profile-post-title">
                                <a href="post.php?id=${post.id}">${escapeHtml(post.title)}</a>
                            </div>
                            <div class="profile-post-meta">
                                <span><i class="fa fa-calendar"></i> ${post.created_at}</span>
                                <span><i class="fa fa-eye"></i> ${post.views} views</span>
                                <span><i class="fa fa-heart"></i> ${post.likes} likes</span>
                            </div>
                        </div>
                    `).join('') : '<p style="text-align:center;color:#718096;padding:20px;">No posts yet</p>'}
                </div>
            `;
        }
        
        async function toggleFollow() {
            const action = following.includes(profileName) ? 'unfollow' : 'follow';
            const username = currentUser ? currentUser.name : null;
            
            if (!username) {
                window.location.href = 'login.html';
                return;
            }
            
            try {
                const response = await fetch('../backend/api/follow-writer.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ writer_name: profileName, username: username, action: action })
                });
                const data = await response.json();
                
                if (data.success) {
                    if (action === 'follow') {
                        following.push(profileName);
                    } else {
                        const idx = following.indexOf(profileName);
                        if (idx > -1) following.splice(idx, 1);
                    }
                    localStorage.setItem('following', JSON.stringify(following));
                    loadProfile();
                }
            } catch (error) {
                console.error('Follow error:', error);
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
        
        loadProfile();
    </script>
</body>
</html>