<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id'])) {
    header('Location: adminlogin.php');
    exit;
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../frontend/dashboard.php');
    exit;
}

$adminName = $_SESSION['user_name'] ?? 'Administrator';
$adminAvatar = $_SESSION['user_avatar'] ?? 'AD';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Source Sans 3', sans-serif; background: #f0f2f5; }
        
        .admin-header {
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .admin-header h1 { font-size: 1.5rem; }
        .admin-header h1 span { color: #e05a2b; }
        
        .admin-container { max-width: 1400px; margin: 30px auto; padding: 0 20px; }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .stat-card:hover { transform: translateY(-3px); }
        .stat-number { font-size: 2rem; font-weight: bold; color: #e05a2b; }
        .stat-label { color: #718096; font-size: 0.8rem; margin-top: 5px; }
        .stat-icon { font-size: 2rem; color: #e05a2b; }
        
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card-header {
            border-bottom: 2px solid #f0f2f5;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .nav-links {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .nav-btn {
            background: #e2e8f0;
            color: #4a5568;
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .nav-btn:hover { background: #cbd5e0; }
        .nav-btn.active {
            background: #e05a2b;
            color: white;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th, .data-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table th { background: #f7f8fa; font-weight: 600; }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-block;
        }
        .status-published { background: #c6f6d5; color: #22543d; }
        .status-pending { background: #fefcbf; color: #744210; }
        .status-active { background: #c6f6d5; color: #22543d; }
        .status-blocked { background: #fed7d7; color: #742a2a; }
        
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            margin: 0 3px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-approve { background: #38a169; color: white; }
        .btn-approve:hover { background: #2f855a; }
        .btn-reject { background: #e53e3e; color: white; }
        .btn-reject:hover { background: #c53030; }
        .btn-block { background: #e53e3e; color: white; }
        .btn-unblock { background: #38a169; color: white; }
        .btn-message { background: #2b6cb0; color: white; }
        .btn-view { background: #718096; color: white; }
        
        .logout-btn { background: #e05a2b; color: white; border: none; padding: 8px 20px; border-radius: 40px; cursor: pointer; }
        
        .section { display: none; }
        .section.active { display: block; }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            padding: 25px;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .modal-close { cursor: pointer; font-size: 1.5rem; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }
        
        .post-preview {
            line-height: 1.6;
        }
        .post-preview h2 { color: #e05a2b; margin-bottom: 15px; }
        .post-preview .meta { color: #718096; font-size: 0.85rem; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
        .post-preview .content { margin-top: 20px; }
        
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #1a202c;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            z-index: 1100;
            display: none;
        }
        
        @media (max-width: 768px) {
            .data-table { font-size: 0.75rem; }
            .data-table th, .data-table td { padding: 6px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        .loading { text-align: center; padding: 40px; color: #718096; }
        .empty-message { text-align: center; padding: 40px; color: #718096; }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1><i class="fas fa-shield-alt"></i> BlogNest <span>Admin</span></h1>
        <div>
            <span>Welcome, <?php echo htmlspecialchars($adminName); ?></span>
            <a href="adminlogin.php?logout=1" class="logout-btn" style="margin-left: 15px; text-decoration: none;">Logout</a>
        </div>
    </div>

    <div class="admin-container">
        <div class="nav-links">
            <button class="nav-btn active" onclick="showSection('overview')">📊 Overview</button>
            <button class="nav-btn" onclick="showSection('posts')">📝 Pending Posts</button>
            <button class="nav-btn" onclick="showSection('users')">👥 Users</button>
            <button class="nav-btn" onclick="showSection('guest')">✍️ Guest Posts</button>
            <button class="nav-btn" onclick="showSection('messages')">💬 Messages</button>
            <button class="nav-btn" onclick="showSection('allposts')">📰 All Posts</button>
        </div>

        <!-- Overview Section -->
        <div id="overviewSection" class="section active">
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card"><div><div class="stat-number" id="totalUsers">0</div><div class="stat-label">Total Users</div></div><div class="stat-icon"><i class="fas fa-users"></i></div></div>
                <div class="stat-card"><div><div class="stat-number" id="totalPosts">0</div><div class="stat-label">Total Posts</div></div><div class="stat-icon"><i class="fas fa-newspaper"></i></div></div>
                <div class="stat-card"><div><div class="stat-number" id="pendingPosts">0</div><div class="stat-label">Pending Posts</div></div><div class="stat-icon"><i class="fas fa-clock"></i></div></div>
                <div class="stat-card"><div><div class="stat-number" id="guestPosts">0</div><div class="stat-label">Guest Posts</div></div><div class="stat-icon"><i class="fas fa-user-friends"></i></div></div>
                <div class="stat-card"><div><div class="stat-number" id="blockedUsers">0</div><div class="stat-label">Blocked Users</div></div><div class="stat-icon"><i class="fas fa-ban"></i></div></div>
                <div class="stat-card"><div><div class="stat-number" id="totalViews">0</div><div class="stat-label">Total Views</div></div><div class="stat-icon"><i class="fas fa-eye"></i></div></div>
                <div class="stat-card"><div><div class="stat-number" id="totalLikes">0</div><div class="stat-label">Total Likes</div></div><div class="stat-icon"><i class="fas fa-heart"></i></div></div>
            </div>
            <div class="content-card">
                <div class="card-header"><h3><i class="fas fa-chart-line"></i> Platform Overview</h3></div>
                <p>Welcome to the Admin Dashboard. Here you can manage all aspects of BlogNest platform.</p>
                <div style="margin-top: 15px; background: #f7f8fa; padding: 15px; border-radius: 10px;">
                    <h4>Recent Activity</h4>
                    <div id="recentActivityList">Loading...</div>
                </div>
            </div>
        </div>

        <!-- Pending Posts Section -->
        <div id="postsSection" class="section">
            <div class="content-card">
                <div class="card-header"><h3><i class="fas fa-clock"></i> Posts Pending Approval</h3></div>
                <div id="pendingPostsList"><div class="loading">Loading posts...</div></div>
            </div>
        </div>

        <!-- Users Section -->
        <div id="usersSection" class="section">
            <div class="content-card">
                <div class="card-header"><h3><i class="fas fa-users"></i> All Users</h3></div>
                <div id="usersList"><div class="loading">Loading users...</div></div>
            </div>
        </div>

        <!-- Guest Posts Section -->
        <div id="guestSection" class="section">
            <div class="content-card">
                <div class="card-header"><h3><i class="fas fa-user-friends"></i> Guest Post Submissions</h3></div>
                <div id="guestList"><div class="loading">Loading guest posts...</div></div>
            </div>
        </div>

        <!-- Messages Section -->
        <div id="messagesSection" class="section">
            <div class="content-card">
                <div class="card-header"><h3><i class="fas fa-envelope"></i> Messages from Users</h3></div>
                <div id="messagesList"><div class="loading">Loading messages...</div></div>
            </div>
        </div>

        <!-- All Posts Section -->
        <div id="allpostsSection" class="section">
            <div class="content-card">
                <div class="card-header"><h3><i class="fas fa-newspaper"></i> All Published Posts</h3></div>
                <div id="allPostsList"><div class="loading">Loading posts...</div></div>
            </div>
        </div>
    </div>

    <!-- Reject Reason Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-comment-dots"></i> Rejection Reason</h3>
                <span class="modal-close" onclick="closeRejectModal()">&times;</span>
            </div>
            <form id="rejectForm">
                <input type="hidden" id="rejectPostId">
                <div class="form-group">
                    <label>Reason for Rejection:</label>
                    <textarea id="rejectReason" rows="4" placeholder="Please explain why this post is being rejected..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Suggestions for Improvement (Optional):</label>
                    <textarea id="rejectSuggestions" rows="3" placeholder="Suggestions to help the writer improve..."></textarea>
                </div>
                <button type="submit" class="action-btn btn-reject" style="width: 100%; padding: 10px;">Submit Rejection</button>
            </form>
        </div>
    </div>

    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-paper-plane"></i> Send Message</h3>
                <span class="modal-close" onclick="closeMessageModal()">&times;</span>
            </div>
            <form id="sendMessageForm">
                <input type="hidden" id="messageUserId">
                <div class="form-group">
                    <label>To:</label>
                    <input type="text" id="messageTo" readonly>
                </div>
                <div class="form-group">
                    <label>Subject:</label>
                    <input type="text" id="messageSubject" required>
                </div>
                <div class="form-group">
                    <label>Message:</label>
                    <textarea id="messageContent" rows="5" required></textarea>
                </div>
                <button type="submit" class="action-btn btn-approve" style="width: 100%; padding: 10px;">Send Message</button>
            </form>
        </div>
    </div>

    <!-- Post Preview Modal -->
    <div id="postPreviewModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3><i class="fas fa-eye"></i> Post Preview</h3>
                <span class="modal-close" onclick="closePostPreview()">&times;</span>
            </div>
            <div id="postPreviewContent" class="post-preview"></div>
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button class="action-btn btn-approve" id="previewApproveBtn" onclick="approveFromPreview()">Approve</button>
                <button class="action-btn btn-reject" id="previewRejectBtn" onclick="rejectFromPreview()">Reject</button>
                <button class="action-btn btn-view" onclick="closePostPreview()">Close</button>
            </div>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        let currentPostId = null;
        let currentMessageUserId = null;
        let currentRejectPostId = null;

        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.background = isError ? '#e53e3e' : '#1a202c';
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 3000);
        }

        function showSection(sectionName) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
            
            document.getElementById(sectionName + 'Section').classList.add('active');
            event.target.classList.add('active');
            
            if (sectionName === 'overview') loadOverview();
            if (sectionName === 'posts') loadPendingPosts();
            if (sectionName === 'users') loadUsers();
            if (sectionName === 'guest') loadGuestPosts();
            if (sectionName === 'messages') loadMessages();
            if (sectionName === 'allposts') loadAllPosts();
        }
        
    async function loadOverview() {
    try {
        const response = await fetch('../backend/api/admin-stats.php');
        const data = await response.json();
        if (data.success) {
            document.getElementById('totalUsers').innerText = data.stats.total_users || 0;
            document.getElementById('totalPosts').innerText = data.stats.total_posts || 0;
            document.getElementById('pendingPosts').innerText = data.stats.pending_posts || 0;
            document.getElementById('guestPosts').innerText = data.stats.guest_posts || 0;
            document.getElementById('blockedUsers').innerText = data.stats.blocked_users || 0;
            document.getElementById('totalViews').innerText = data.stats.total_views || 0;
            document.getElementById('totalLikes').innerText = data.stats.total_likes || 0;
        }
        
        // Load recent activity
        const activityResponse = await fetch('../backend/api/get-recent-activity.php');
        const activityData = await activityResponse.json();
        console.log('Activity data:', activityData); // Debug log
        
        if (activityData.success && activityData.activities && activityData.activities.length > 0) {
            document.getElementById('recentActivityList').innerHTML = activityData.activities.map(act => `
                <div style="padding: 10px 0; border-bottom: 1px solid #e2e8f0;">
                    <i class="fas ${act.icon}" style="color: #e05a2b; width: 25px;"></i>
                    <strong>${escapeHtml(act.action)}</strong>
                    <span style="color: #4a5568;"> - ${escapeHtml(act.details)}</span>
                    <span style="float: right; font-size: 0.7rem; color: #718096;">${act.time}</span>
                </div>
            `).join('');
        } else {
            document.getElementById('recentActivityList').innerHTML = '<div class="empty-message">No recent activity</div>';
        }
    } catch(e) { 
        console.error('Overview error:', e);
        document.getElementById('recentActivityList').innerHTML = '<div class="empty-message">Unable to load activity</div>';
    }
}
        
        async function loadPendingPosts() {
            const container = document.getElementById('pendingPostsList');
            try {
                const response = await fetch('../backend/api/get-posts.php?status=pending');
                const data = await response.json();
                if (data.success && data.posts && data.posts.length > 0) {
                    container.innerHTML = `<div style="overflow-x: auto;"><table class="data-table">
                        <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Date</th><th>Actions</th></tr></thead>
                        <tbody>
                            ${data.posts.map(post => `
                                <tr>
                                    <td><strong>${escapeHtml(post.title)}</strong>${post.is_guest ? ' <span style="color:#e05a2b; font-size:0.7rem;">(Guest)</span>' : ''}</td>
                                    <td>${escapeHtml(post.author_name)}${post.is_guest ? ' <span style="color:#e05a2b;">✍️</span>' : ''}</td>
                                    <td><span class="status-badge status-pending">${escapeHtml(post.category)}</span></td>
                                    <td>${post.created_at}</td>
                                    <td>
                                        <button class="action-btn btn-view" onclick="previewPost('${post.id}')"><i class="fas fa-eye"></i> Preview</button>
                                        <button class="action-btn btn-approve" onclick="approvePost('${post.id}')"><i class="fas fa-check"></i> Approve</button>
                                        <button class="action-btn btn-reject" onclick="openRejectModal('${post.id}')"><i class="fas fa-times"></i> Reject</button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table></div>`;
                } else {
                    container.innerHTML = '<div class="empty-message"><i class="fas fa-check-circle"></i> No pending posts.</div>';
                }
            } catch(e) { container.innerHTML = '<div class="empty-message">Error loading posts</div>'; }
        }
        
        async function loadAllPosts() {
            const container = document.getElementById('allPostsList');
            try {
                const response = await fetch('../backend/api/get-posts.php?status=published');
                const data = await response.json();
                if (data.success && data.posts && data.posts.length > 0) {
                    container.innerHTML = `<div style="overflow-x: auto;"><table class="data-table">
                        <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Views</th><th>Likes</th><th>Date</th><th>Actions</th></tr></thead>
                        <tbody>
                            ${data.posts.map(post => `
                                <tr>
                                    <td><strong>${escapeHtml(post.title)}</strong>${post.is_guest ? ' <span style="color:#e05a2b; font-size:0.7rem;">(Guest)</span>' : ''}</td>
                                    <td>${escapeHtml(post.author_name)}${post.is_guest ? ' ✍️' : ''}</td>
                                    <td><span class="status-badge status-published">${escapeHtml(post.category)}</span></td>
                                    <td>${post.views || 0}</td>
                                    <td>${post.likes || 0}</td>
                                    <td>${post.created_at}</td>
                                    <td><button class="action-btn btn-view" onclick="viewPost('${post.id}')"><i class="fas fa-eye"></i> View</button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table></div>`;
                } else {
                    container.innerHTML = '<div class="empty-message">No published posts yet.</div>';
                }
            } catch(e) { container.innerHTML = '<div class="empty-message">Error loading posts</div>'; }
        }
        
        async function loadUsers() {
            const container = document.getElementById('usersList');
            try {
                const response = await fetch('../backend/api/get-users.php');
                const data = await response.json();
                if (data.success && data.users && data.users.length > 0) {
                    container.innerHTML = `<div style="overflow-x: auto;"><table class="data-table">
                        <thead><tr><th>Avatar</th><th>Name</th><th>Email</th><th>Posts</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                        <tbody>
                            ${data.users.map(user => `
                                <tr>
                                    <td><div style="width: 35px; height: 35px; background: #e05a2b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">${escapeHtml(user.avatar)}</div></td>
                                    <td><strong>${escapeHtml(user.name)}</strong>${user.role === 'admin' ? ' <span style="color:#e05a2b;">(Admin)</span>' : ''}</td>
                                    <td>${escapeHtml(user.email)}</td>
                                    <td>${user.post_count}</td>
                                    <td><span class="status-badge ${user.status === 'active' ? 'status-active' : 'status-blocked'}">${user.status}</span></td>
                                    <td>${user.joined_date}</td>
                                    <td>
                                        <button class="action-btn btn-message" onclick="openMessageModal('${user.id}', '${escapeHtml(user.name)}')"><i class="fas fa-envelope"></i> Message</button>
                                        ${user.role !== 'admin' ? (
                                            user.status === 'active' ? 
                                                `<button class="action-btn btn-block" onclick="blockUser('${user.id}', '${escapeHtml(user.name)}')"><i class="fas fa-ban"></i> Block</button>` : 
                                                `<button class="action-btn btn-unblock" onclick="unblockUser('${user.id}', '${escapeHtml(user.name)}')"><i class="fas fa-check"></i> Unblock</button>`
                                        ) : '<span class="status-badge status-published">Admin</span>'}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table></div>`;
                } else {
                    container.innerHTML = '<div class="empty-message">No users found.</div>';
                }
            } catch(e) { container.innerHTML = '<div class="empty-message">Error loading users</div>'; }
        }
        
        async function loadGuestPosts() {
            const container = document.getElementById('guestList');
            try {
                const response = await fetch('../backend/api/get-posts.php?guest=true');
                const data = await response.json();
                if (data.success && data.posts && data.posts.length > 0) {
                    const guestOnly = data.posts.filter(post => post.is_guest === true);
                    if (guestOnly.length > 0) {
                        container.innerHTML = `<div style="overflow-x: auto;"><table class="data-table">
                            <thead><tr><th>Title</th><th>Guest Name</th><th>Email</th><th>Category</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                ${guestOnly.map(post => `
                                    <tr>
                                        <td><strong>${escapeHtml(post.title)}</strong></td>
                                        <td>${escapeHtml(post.guest_name || 'Anonymous')}</td>
                                        <td>${escapeHtml(post.guest_email || '-')}</td>
                                        <td><span class="status-badge ${post.status === 'published' ? 'status-published' : 'status-pending'}">${escapeHtml(post.category)}</span></td>
                                        <td>${post.created_at}</td>
                                        <td><span class="status-badge ${post.status === 'published' ? 'status-published' : 'status-pending'}">${post.status}</span></td>
                                        <td>
                                            ${post.status === 'pending' ? 
                                                `<button class="action-btn btn-approve" onclick="approveGuestPost('${post.id}')">Approve</button>
                                                 <button class="action-btn btn-reject" onclick="rejectGuestPost('${post.id}')">Reject</button>` : 
                                                `<span class="status-badge status-published">Approved</span>`
                                            }
                                            <button class="action-btn btn-view" onclick="viewPost('${post.id}')">View</button>
                                         </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table></div>`;
                    } else {
                        container.innerHTML = '<div class="empty-message">No guest post submissions.</div>';
                    }
                } else {
                    container.innerHTML = '<div class="empty-message">No guest post submissions.</div>';
                }
            } catch(e) { container.innerHTML = '<div class="empty-message">Error loading guest posts</div>'; }
        }
        
        async function loadMessages() {
            const container = document.getElementById('messagesList');
            try {
                const response = await fetch('../backend/api/get-all-messages.php');
                const data = await response.json();
                if (data.success && data.messages && data.messages.length > 0) {
                    container.innerHTML = `<div style="overflow-x: auto;"><table class="data-table">
                        <thead><tr><th>From</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            ${data.messages.map(msg => `
                                <tr>
                                    <td><strong>${escapeHtml(msg.from_name)}</strong></td>
                                    <td>${escapeHtml(msg.subject)}</td>
                                    <td>${escapeHtml(msg.message.substring(0, 50))}...</td>
                                    <td>${msg.created_at}</td>
                                    <td><span class="status-badge ${msg.status === 'unread' ? 'status-pending' : 'status-published'}">${msg.status}</span></td>
                                    <td><button class="action-btn btn-message" onclick="replyToMessage('${msg.from_name}')"><i class="fas fa-reply"></i> Reply</button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table></div>`;
                } else {
                    container.innerHTML = '<div class="empty-message">No messages from users.</div>';
                }
            } catch(e) { container.innerHTML = '<div class="empty-message">Error loading messages</div>'; }
        }
        
        async function previewPost(postId) {
            currentPostId = postId;
            try {
                const response = await fetch(`../backend/api/get-post.php?id=${postId}`);
                const data = await response.json();
                if (data.success) {
                    const post = data.post;
                    document.getElementById('postPreviewContent').innerHTML = `
                        <h2>${escapeHtml(post.title)}</h2>
                        <div class="meta">
                            <span><i class="fas fa-user"></i> ${escapeHtml(post.author_name)}</span> |
                            <span><i class="fas fa-tag"></i> ${escapeHtml(post.category)}</span> |
                            <span><i class="fas fa-calendar"></i> ${post.created_at}</span>
                        </div>
                        <div class="content">
                            ${formatContent(post.content)}
                        </div>
                        <div style="margin-top: 20px; padding-top: 10px; border-top: 1px solid #e2e8f0; color: #718096;">
                            <small><i class="fas fa-eye"></i> ${post.views} views | <i class="fas fa-heart"></i> ${post.likes} likes</small>
                        </div>
                    `;
                    document.getElementById('postPreviewModal').classList.add('active');
                }
            } catch(e) {
                showToast('Error loading post preview', true);
            }
        }
        
        function formatContent(content) {
            if (!content) return '';
            return content.replace(/\n/g, '<br>');
        }
        
        function closePostPreview() {
            document.getElementById('postPreviewModal').classList.remove('active');
            currentPostId = null;
        }
        
        function approveFromPreview() {
            if (currentPostId) {
                approvePost(currentPostId);
                closePostPreview();
            }
        }
        
        function rejectFromPreview() {
            if (currentPostId) {
                openRejectModal(currentPostId);
                closePostPreview();
            }
        }
        
        async function approvePost(postId) {
            const response = await fetch('../backend/api/approve-post.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, action: 'approve' })
            });
            const data = await response.json();
            if (data.success) {
                showToast('Post approved and published!');
                loadPendingPosts();
                loadOverview();
                loadAllPosts();
            } else {
                showToast(data.message || 'Error approving post', true);
            }
        }
        
        function openRejectModal(postId) {
            currentRejectPostId = postId;
            document.getElementById('rejectReason').value = '';
            document.getElementById('rejectSuggestions').value = '';
            document.getElementById('rejectModal').classList.add('active');
        }
        
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('active');
            currentRejectPostId = null;
        }
        
        document.getElementById('rejectForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const reason = document.getElementById('rejectReason').value;
            const suggestions = document.getElementById('rejectSuggestions').value;
            
            const response = await fetch('../backend/api/approve-post.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    post_id: currentRejectPostId, 
                    action: 'reject',
                    reason: reason,
                    suggestions: suggestions
                })
            });
            const data = await response.json();
            if (data.success) {
                showToast('Post rejected. Notification sent to writer.');
                closeRejectModal();
                loadPendingPosts();
                loadOverview();
            } else {
                showToast(data.message || 'Error rejecting post', true);
            }
        });
        
        async function approveGuestPost(postId) {
            const response = await fetch('../backend/api/approve-guest-post.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, action: 'approve' })
            });
            const data = await response.json();
            if (data.success) {
                showToast('Guest post approved and published!');
                loadGuestPosts();
                loadOverview();
            }
        }
        
        async function rejectGuestPost(postId) {
            if (confirm('Reject this guest post?')) {
                const response = await fetch('../backend/api/approve-guest-post.php', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postId, action: 'reject' })
                });
                const data = await response.json();
                if (data.success) {
                    showToast('Guest post rejected');
                    loadGuestPosts();
                    loadOverview();
                }
            }
        }
        
        async function blockUser(userId, userName) {
            if (confirm(`Block ${userName}? They will not be able to write or comment.`)) {
                const response = await fetch('../backend/api/toggle-block-user.php', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, action: 'block' })
                });
                const data = await response.json();
                if (data.success) {
                    showToast(`${userName} has been blocked`);
                    loadUsers();
                    loadOverview();
                } else {
                    showToast(data.message || 'Error blocking user', true);
                }
            }
        }
        
        async function unblockUser(userId, userName) {
            if (confirm(`Unblock ${userName}?`)) {
                const response = await fetch('../backend/api/toggle-block-user.php', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId, action: 'unblock' })
                });
                const data = await response.json();
                if (data.success) {
                    showToast(`${userName} has been unblocked`);
                    loadUsers();
                    loadOverview();
                } else {
                    showToast(data.message || 'Error unblocking user', true);
                }
            }
        }
        
        function openMessageModal(userId, userName) {
            currentMessageUserId = userId;
            document.getElementById('messageTo').value = userName;
            document.getElementById('messageSubject').value = '';
            document.getElementById('messageContent').value = '';
            document.getElementById('messageModal').classList.add('active');
        }
        
        function closeMessageModal() {
            document.getElementById('messageModal').classList.remove('active');
        }
        
        document.getElementById('sendMessageForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const subject = document.getElementById('messageSubject').value;
            const message = document.getElementById('messageContent').value;
            
            const response = await fetch('../backend/api/admin-send-message.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: currentMessageUserId, subject, message })
            });
            const data = await response.json();
            if (data.success) {
                showToast('Message sent successfully!');
                closeMessageModal();
            } else {
                showToast(data.message || 'Error sending message', true);
            }
        });
        
        function replyToMessage(userName) {
            openMessageModal(null, userName);
            document.getElementById('messageSubject').value = 'RE: Your message to BlogNest';
        }
        
        function viewPost(postId) {
            window.open(`../frontend/post.php?id=${postId}`, '_blank');
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>]/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;' }[m]));
        }
        
        // Close modals on outside click
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) closeRejectModal();
        });
        document.getElementById('messageModal').addEventListener('click', function(e) {
            if (e.target === this) closeMessageModal();
        });
        document.getElementById('postPreviewModal').addEventListener('click', function(e) {
            if (e.target === this) closePostPreview();
        });
        
        loadOverview();
    </script>
</body>
</html>