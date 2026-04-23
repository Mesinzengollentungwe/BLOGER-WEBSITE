<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../frontend/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Posts - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { margin-bottom: 20px; }
        .post-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .post-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 5px; }
        .post-meta { color: #718096; font-size: 0.8rem; margin-bottom: 10px; }
        .guest-badge { background: #e05a2b; color: white; padding: 2px 8px; border-radius: 20px; font-size: 0.7rem; display: inline-block; margin-left: 10px; }
        .post-content { margin: 15px 0; line-height: 1.6; }
        .actions { display: flex; gap: 10px; margin-top: 15px; }
        .btn-approve { background: #38a169; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; }
        .btn-reject { background: #e53e3e; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; }
        .btn-view { background: #2b6cb0; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; }
        .loading { text-align: center; padding: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Guest Posts Pending Approval</h1>
        <div id="postsList">Loading...</div>
    </div>

    <script>
        async function loadGuestPosts() {
            const response = await fetch('../backend/api/get-posts.php?status=pending&guest=true');
            const data = await response.json();
            const container = document.getElementById('postsList');
            
            if (data.success && data.posts.length > 0) {
                container.innerHTML = data.posts.map(post => `
                    <div class="post-card">
                        <div class="post-title">
                            ${escapeHtml(post.title)}
                            <span class="guest-badge"><i class="fas fa-user-friends"></i> Guest Post</span>
                        </div>
                        <div class="post-meta">
                            ${post.guest_name ? `👤 ${escapeHtml(post.guest_name)}` : '👤 Anonymous'} | 
                            ${post.guest_email ? `📧 ${escapeHtml(post.guest_email)}` : ''} | 
                            📅 ${post.created_at} | 
                            🏷️ ${escapeHtml(post.category)}
                        </div>
                        <div class="post-content">${escapeHtml(post.excerpt)}</div>
                        <div class="actions">
                            <button class="btn-approve" onclick="approvePost('${post.id}')">✅ Approve & Publish</button>
                            <button class="btn-reject" onclick="rejectPost('${post.id}')">❌ Reject</button>
                            <button class="btn-view" onclick="viewPost('${post.id}')">👁️ View Full</button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div style="text-align:center;padding:40px;">No pending guest posts.</div>';
            }
        }
        
        async function approvePost(postId) {
            const response = await fetch('../backend/api/approve-guest-post.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, action: 'approve' })
            });
            const data = await response.json();
            if (data.success) {
                alert('Post approved and published!');
                loadGuestPosts();
            } else {
                alert('Error: ' + data.message);
            }
        }
        
        async function rejectPost(postId) {
            if (confirm('Reject this post? It will be deleted.')) {
                const response = await fetch('../backend/api/approve-guest-post.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postId, action: 'reject' })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Post rejected and removed.');
                    loadGuestPosts();
                } else {
                    alert('Error: ' + data.message);
                }
            }
        }
        
        function viewPost(postId) {
            window.open(`../frontend/post.php?id=${postId}`, '_blank');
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
        
        loadGuestPosts();
    </script>
</body>
</html>