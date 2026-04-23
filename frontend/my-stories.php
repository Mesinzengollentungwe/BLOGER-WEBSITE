<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Stories - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .stories-container {
            max-width: 1000px;
            margin: 100px auto 60px;
            padding: 0 20px;
        }
        .story-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .story-info h3 { margin-bottom: 8px; }
        .story-info h3 a { color: #2d3748; text-decoration: none; }
        .story-info h3 a:hover { color: #e05a2b; }
        .story-meta { display: flex; gap: 15px; font-size: 0.8rem; color: #718096; }
        .story-actions { display: flex; gap: 10px; }
        .btn-edit, .btn-delete { padding: 8px 16px; border-radius: 40px; border: none; cursor: pointer; }
        .btn-edit { background: #2b6cb0; color: white; }
        .btn-delete { background: #e53e3e; color: white; }
        .status { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
        .status-published { background: #c6f6d5; color: #22543d; }
        .loading { text-align: center; padding: 40px; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="nav-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></a>
            <ul class="nav-links">
                <li><a href="write-new.php">Write</a></li>
                <li><a href="my-stories.php" class="active">My Stories</a></li>
                <li><a href="community.php">Community</a></li>
                <li><a href="#" onclick="logout()">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="stories-container">
        <h1>My <span style="color:#e05a2b">Stories</span></h1>
        <p>Manage and edit your published articles and drafts.</p>
        <div id="storiesList"><div class="loading">Loading your stories...</div></div>
    </div>

    <script>
        let currentUser = null;
        
        async function loadStories() {
            try {
                const userStr = localStorage.getItem('user');
                if (userStr) {
                    currentUser = JSON.parse(userStr);
                }
                
                const response = await fetch('../backend/api/get-posts.php?limit=50');
                const data = await response.json();
                
                const container = document.getElementById('storiesList');
                
                if (data.success && data.posts) {
                    const userPosts = currentUser 
                        ? data.posts.filter(p => p.author_name === currentUser.name)
                        : data.posts;
                    
                    if (userPosts.length > 0) {
                        container.innerHTML = userPosts.map(post => `
                            <div class="story-card">
                                <div class="story-info">
                                    <h3><a href="post.php?id=${post.id}">${escapeHtml(post.title)}</a></h3>
                                    <div class="story-meta">
                                        <span><i class="fa fa-calendar"></i> ${post.created_at}</span>
                                        <span><i class="fa fa-eye"></i> ${post.views || 0} views</span>
                                        <span><i class="fa fa-heart"></i> ${post.likes || 0} likes</span>
                                        <span class="status status-published">Published</span>
                                    </div>
                                </div>
                                <div class="story-actions">
                                    <button class="btn-edit" onclick="editPost('${post.id}')">Edit</button>
                                    <button class="btn-delete" onclick="deletePost('${post.id}')">Delete</button>
                                </div>
                            </div>
                        `).join('');
                    } else {
                        container.innerHTML = '<div class="no-posts">You haven\'t written any stories yet. <a href="write-new.php">Write your first story!</a></div>';
                    }
                } else {
                    container.innerHTML = '<div class="error-message">Could not load stories</div>';
                }
            } catch (error) {
                document.getElementById('storiesList').innerHTML = `
                    <div class="error-message">
                        Could not connect to server. Make sure backend is running.<br>
                        Run: php -S localhost:8000
                    </div>
                `;
            }
        }
        
        function editPost(postId) {
            window.location.href = `edit-post.html?id=${postId}`;
        }
        
        async function deletePost(postId) {
            if (confirm('Are you sure you want to delete this post?')) {
                alert('Delete functionality - API endpoint needed');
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
        
        loadStories();
    </script>
</body>
</html>
