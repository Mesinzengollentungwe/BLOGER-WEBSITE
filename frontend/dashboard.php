<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writer's Dashboard - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Source Sans 3', sans-serif;
            background: #f0f2f5;
            color: #1a202c;
            overflow-x: hidden;
        }

        /* Dashboard Layout */
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a202c 0%, #2d3748 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            cursor: pointer;
        }

        .sidebar-header .avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #e05a2b, #f7a05a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            margin: 0 auto 15px;
            border: 3px solid rgba(255,255,255,0.2);
            transition: transform 0.2s;
        }

        .sidebar-header .avatar:hover {
            transform: scale(1.05);
        }

        .sidebar-header h3 {
            font-family: 'Merriweather', serif;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(224, 90, 43, 0.2);
            color: white;
            border-left: 3px solid #e05a2b;
        }

        .nav-item i {
            width: 20px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 20px 30px;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-title h2 {
            font-family: 'Merriweather', serif;
            font-size: 1.5rem;
        }

        .page-title p {
            color: #718096;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-badge {
            position: relative;
            cursor: pointer;
        }

        .notification-badge .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e05a2b;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 50%;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-info h4 {
            font-size: 0.8rem;
            color: #718096;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #e05a2b;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: #fff5ed;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e05a2b;
            font-size: 1.5rem;
        }

        /* Content Cards */
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2f5;
        }

        .card-header h3 {
            font-family: 'Merriweather', serif;
            font-size: 1.2rem;
        }

        /* Post Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-published {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-pending {
            background: #fefcbf;
            color: #744210;
        }

        .status-draft {
            background: #e2e8f0;
            color: #4a5568;
        }

        /* Post Items */
        .post-item {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .post-info h4 {
            margin-bottom: 5px;
        }

        .post-meta {
            display: flex;
            gap: 15px;
            font-size: 0.75rem;
            color: #718096;
        }

        .post-actions {
            display: flex;
            gap: 10px;
        }

        .btn-icon {
            padding: 8px 15px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit { background: #2b6cb0; color: white; }
        .btn-delete { background: #e53e3e; color: white; }
        .btn-download { background: #38a169; color: white; }
        .btn-primary { background: #e05a2b; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }

        /* Analytics Chart */
        .chart-bar {
            margin-bottom: 15px;
        }

        .chart-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 0.8rem;
        }

        .bar {
            height: 30px;
            background: linear-gradient(90deg, #e05a2b, #f7a05a);
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 10px;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            transition: width 0.5s ease;
        }

        /* Profile Popup Modal */
        .profile-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .profile-modal.active {
            display: flex;
        }

        .profile-modal-content {
            background: white;
            border-radius: 30px;
            max-width: 550px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        .profile-cover {
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 30px 30px 0 0;
        }

        .profile-avatar-container {
            position: relative;
            margin-top: -50px;
            text-align: center;
        }

        .profile-avatar-img {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #e05a2b, #f7a05a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 auto;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.2s;
        }

        .profile-avatar-img:hover {
            transform: scale(1.05);
        }

        .avatar-edit-icon {
            position: absolute;
            bottom: 5px;
            right: 35%;
            background: #e05a2b;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
        }

        .profile-name {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 10px;
        }

        .profile-role {
            text-align: center;
            color: #e05a2b;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            padding: 15px 20px;
            background: #f7f8fa;
            margin: 15px 20px;
            border-radius: 20px;
        }

        .profile-stats .stat {
            text-align: center;
        }

        .profile-stats .stat-value {
            font-size: 1.3rem;
            font-weight: bold;
            color: #e05a2b;
        }

        .profile-stats .stat-label {
            font-size: 0.7rem;
            color: #718096;
        }

        .profile-info-section {
            padding: 0 20px 20px;
        }

        .info-row {
            display: flex;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-label {
            width: 100px;
            font-weight: 600;
            color: #4a5568;
        }

        .info-value {
            flex: 1;
            color: #2d3748;
        }

        .edit-field {
            width: 100%;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
        }

        .edit-field:focus {
            outline: none;
            border-color: #e05a2b;
        }

        .profile-actions {
            display: flex;
            gap: 10px;
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f7f8fa;
            border-radius: 0 0 30px 30px;
        }

        .profile-action-btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-message { background: #2b6cb0; color: white; }
        .btn-edit-profile { background: #e05a2b; color: white; }
        .btn-save-profile { background: #38a169; color: white; }
        .btn-cancel { background: #e2e8f0; color: #4a5568; }

        .profile-view-mode .edit-field { display: none; }
        .profile-edit-mode .info-value { display: none; }
        .profile-edit-mode .edit-field { display: block; }
        .profile-view-mode .edit-field { display: none; }

        /* Footer */
        .footer {
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            text-align: center;
            color: #718096;
            font-size: 0.8rem;
            margin-top: 30px;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #1a202c;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            z-index: 2100;
            display: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .mobile-menu-btn {
                display: block;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header" onclick="openProfileModal()">
                <div class="avatar" id="userAvatar">JD</div>
                <h3 id="userName">Loading...</h3>
                <p>Writer</p>
            </div>
            <nav class="sidebar-nav">
                <a class="nav-item active" onclick="showSection('overview')">
                    <i class="fas fa-tachometer-alt"></i> Overview
                </a>
                <a class="nav-item" onclick="showSection('stories')">
                    <i class="fas fa-book"></i> My Stories
                </a>
                <a class="nav-item" onclick="showSection('analytics')">
                    <i class="fas fa-chart-line"></i> Analytics
                </a>
                <a class="nav-item" onclick="showSection('saved')">
                    <i class="fas fa-bookmark"></i> Saved Articles
                </a>
                <a class="nav-item" onclick="showSection('followers')">
                    <i class="fas fa-users"></i> Followers
                </a>
                <a class="nav-item" href="write-new.php">
                    <i class="fas fa-pen"></i> Write New
                </a>
                <a class="nav-item" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <div style="display: flex; align-items: center;">
                    <button class="mobile-menu-btn" id="mobileMenuBtn" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="page-title">
                        <h2>Writer's Dashboard</h2>
                        <p>Manage your writing journey</p>
                    </div>
                </div>
                <div class="user-menu">
                    <div class="notification-badge" onclick="showNotifications()">
                        <i class="fas fa-bell"></i>
                        <span class="badge" id="notificationCount">0</span>
                    </div>
                </div>
            </div>

            <!-- Overview Section -->
            <div id="overviewSection">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Articles</h4>
                            <div class="stat-number" id="totalArticles">0</div>
                        </div>
                        <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Views</h4>
                            <div class="stat-number" id="totalViews">0</div>
                        </div>
                        <div class="stat-icon"><i class="fas fa-eye"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Total Likes</h4>
                            <div class="stat-number" id="totalLikes">0</div>
                        </div>
                        <div class="stat-icon"><i class="fas fa-heart"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Comments</h4>
                            <div class="stat-number" id="totalComments">0</div>
                        </div>
                        <div class="stat-icon"><i class="fas fa-comment"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Followers</h4>
                            <div class="stat-number" id="totalFollowers">0</div>
                        </div>
                        <div class="stat-icon"><i class="fas fa-user-friends"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info">
                            <h4>Pending Approval</h4>
                            <div class="stat-number" id="pendingArticles">0</div>
                        </div>
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-line"></i> Performance Analytics</h3>
                        <select id="analyticsPeriod" onchange="loadAnalytics()" style="padding: 5px 10px; border-radius: 8px;">
                            <option value="7">Last 7 Days</option>
                            <option value="30">Last 30 Days</option>
                            <option value="90">Last 90 Days</option>
                        </select>
                    </div>
                    <div id="analyticsChart"></div>
                </div>
            </div>

            <!-- My Stories Section -->
            <div id="storiesSection" style="display: none;">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-book"></i> My Stories</h3>
                        <a href="write-new.php" class="btn-primary" style="text-decoration: none;">+ Write New</a>
                    </div>
                    <div id="storiesList">Loading...</div>
                </div>
            </div>

            <!-- Analytics Section -->
            <div id="analyticsSection" style="display: none;">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar"></i> Detailed Analytics</h3>
                    </div>
                    <div id="detailedAnalytics"></div>
                </div>
            </div>

            <!-- Saved Articles Section -->
            <div id="savedSection" style="display: none;">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-bookmark"></i> Saved Articles</h3>
                        <button class="btn-primary" onclick="clearAllSaved()">Clear All</button>
                    </div>
                    <div id="savedList">Loading...</div>
                </div>
            </div>

            <!-- Followers Section -->
            <div id="followersSection" style="display: none;">
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-users"></i> My Followers</h3>
                    </div>
                    <div id="followersList">Loading...</div>
                </div>
            </div>

            <div class="footer">
                <p>&copy; 2026 BlogNest — Empowering Writers Worldwide</p>
            </div>
        </main>
    </div>

    <!-- Profile Modal -->
    <div id="profileModal" class="profile-modal">
        <div class="profile-modal-content">
            <div class="profile-cover"></div>
            <div class="profile-avatar-container">
                <div class="profile-avatar-img" id="modalAvatar" onclick="openAvatarUpload()">JD</div>
                <div class="avatar-edit-icon" onclick="openAvatarUpload()">
                    <i class="fas fa-camera" style="font-size: 12px;"></i>
                </div>
            </div>
            <div class="profile-name" id="modalName">Loading...</div>
            <div class="profile-role" id="modalRole">Writer</div>
            
            <div class="profile-stats">
                <div class="stat">
                    <div class="stat-value" id="modalPosts">0</div>
                    <div class="stat-label">Posts</div>
                </div>
                <div class="stat">
                    <div class="stat-value" id="modalFollowers">0</div>
                    <div class="stat-label">Followers</div>
                </div>
                <div class="stat">
                    <div class="stat-value" id="modalFollowing">0</div>
                    <div class="stat-label">Following</div>
                </div>
            </div>
            
            <div class="profile-info-section" id="profileInfoSection">
                <!-- View Mode -->
                <div id="viewMode">
                    <div class="info-row"><div class="info-label"><i class="fas fa-user"></i> Name</div><div class="info-value" id="viewName"></div></div>
                    <div class="info-row"><div class="info-label"><i class="fas fa-envelope"></i> Email</div><div class="info-value" id="viewEmail"></div></div>
                    <div class="info-row"><div class="info-label"><i class="fas fa-calendar"></i> Birthday</div><div class="info-value" id="viewBirthday">Not set</div></div>
                    <div class="info-row"><div class="info-label"><i class="fas fa-map-marker-alt"></i> Location</div><div class="info-value" id="viewLocation">Not set</div></div>
                    <div class="info-row"><div class="info-label"><i class="fas fa-align-left"></i> Bio</div><div class="info-value" id="viewBio"></div></div>
                    <div class="info-row"><div class="info-label"><i class="fas fa-globe"></i> Website</div><div class="info-value" id="viewWebsite">Not set</div></div>
                    <div class="info-row"><div class="info-label"><i class="fab fa-twitter"></i> Twitter</div><div class="info-value" id="viewTwitter">Not set</div></div>
                    <div class="info-row"><div class="info-label"><i class="fab fa-instagram"></i> Instagram</div><div class="info-value" id="viewInstagram">Not set</div></div>
                    <div class="info-row"><div class="info-label"><i class="fab fa-github"></i> GitHub</div><div class="info-value" id="viewGithub">Not set</div></div>
                    <div class="info-row"><div class="info-label"><i class="fas fa-calendar-alt"></i> Member Since</div><div class="info-value" id="viewJoined"></div></div>
                </div>
                <!-- Edit Mode -->
                <div id="editMode" style="display: none;">
                    <div class="info-row"><div class="info-label">Name</div><input type="text" id="editName" class="edit-field"></div>
                    <div class="info-row"><div class="info-label">Email</div><input type="email" id="editEmail" class="edit-field"></div>
                    <div class="info-row"><div class="info-label">Birthday</div><input type="date" id="editBirthday" class="edit-field"></div>
                    <div class="info-row"><div class="info-label">Location</div><input type="text" id="editLocation" class="edit-field" placeholder="City, Country"></div>
                    <div class="info-row"><div class="info-label">Bio</div><textarea id="editBio" class="edit-field" rows="3" placeholder="Tell us about yourself..."></textarea></div>
                    <div class="info-row"><div class="info-label">Website</div><input type="url" id="editWebsite" class="edit-field" placeholder="https://..."></div>
                    <div class="info-row"><div class="info-label">Twitter</div><input type="text" id="editTwitter" class="edit-field" placeholder="@username"></div>
                    <div class="info-row"><div class="info-label">Instagram</div><input type="text" id="editInstagram" class="edit-field" placeholder="@username"></div>
                    <div class="info-row"><div class="info-label">GitHub</div><input type="text" id="editGithub" class="edit-field" placeholder="username"></div>
                </div>
            </div>
            
            <div class="profile-actions" id="profileActions">
                <button class="profile-action-btn btn-message" onclick="openMessageModal()">
                    <i class="fas fa-envelope"></i> Message Admin
                </button>
                <button class="profile-action-btn btn-edit-profile" id="editProfileBtn" onclick="toggleEditMode()">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
            </div>
            <div class="profile-actions" id="profileSaveActions" style="display: none;">
                <button class="profile-action-btn btn-save-profile" onclick="saveProfileChanges()">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <button class="profile-action-btn btn-cancel" onclick="toggleEditMode()">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- Avatar Upload Modal -->
    <div id="avatarModal" class="profile-modal">
        <div class="profile-modal-content" style="max-width: 400px; text-align: center;">
            <div class="profile-cover"></div>
            <div style="padding: 30px;">
                <div id="avatarPreview" style="width: 120px; height: 120px; background: #e05a2b; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: white;"></div>
                <input type="file" id="avatarInput" accept="image/*" style="margin-bottom: 15px;">
                <button class="profile-action-btn btn-save-profile" onclick="uploadAvatar()" style="margin-bottom: 10px;">Upload New Avatar</button>
                <button class="profile-action-btn btn-cancel" onclick="deleteAvatar()">Remove Avatar</button>
                <button class="profile-action-btn btn-cancel" onclick="closeAvatarModal()" style="margin-top: 10px;">Close</button>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    <div id="messageModal" class="profile-modal">
        <div class="profile-modal-content" style="max-width: 450px;">
            <div style="padding: 25px;">
                <h3 style="margin-bottom: 20px;"><i class="fas fa-paper-plane"></i> Send Message to Admin</h3>
                <form id="messageForm">
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Subject</label>
                        <input type="text" id="msgSubject" class="edit-field" required placeholder="What is this about?">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Message</label>
                        <textarea id="msgContent" class="edit-field" rows="4" required placeholder="Write your message here..."></textarea>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="profile-action-btn btn-save-profile">Send</button>
                        <button type="button" class="profile-action-btn btn-cancel" onclick="closeMessageModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        let currentUser = null;
        let userPosts = [];
        let savedArticles = JSON.parse(localStorage.getItem('savedArticles') || '[]');
        let isEditMode = false;
        let fullUserData = {};

        function toggleMobileMenu() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        function showSection(section) {
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            event.target.closest('.nav-item').classList.add('active');
            
            document.getElementById('overviewSection').style.display = 'none';
            document.getElementById('storiesSection').style.display = 'none';
            document.getElementById('analyticsSection').style.display = 'none';
            document.getElementById('savedSection').style.display = 'none';
            document.getElementById('followersSection').style.display = 'none';
            
            document.getElementById(section + 'Section').style.display = 'block';
            
            if (section === 'stories') loadStories();
            if (section === 'analytics') loadAnalytics();
            if (section === 'saved') loadSavedArticles();
            if (section === 'followers') loadFollowers();
        }

        async function getCurrentUser() {
            try {
                const response = await fetch('../backend/api/check-session.php');
                const data = await response.json();
                if (data.logged_in) {
                    currentUser = data.user;
                    document.getElementById('userName').innerText = currentUser.name;
                    document.getElementById('userAvatar').innerText = currentUser.avatar;
                    return true;
                }
                return false;
            } catch(e) {
                return false;
            }
        }

        async function loadUserPosts() {
            try {
                const response = await fetch('../backend/api/get-posts.php?limit=100');
                const data = await response.json();
                if (data.success && data.posts) {
                    userPosts = data.posts.filter(post => post.author_name === currentUser?.name);
                    return userPosts;
                }
                return [];
            } catch (error) {
                return [];
            }
        }

        async function loadStats() {
            await loadUserPosts();
            const published = userPosts.filter(p => p.status === 'published');
            const pending = userPosts.filter(p => p.status === 'pending');
            const totalViews = userPosts.reduce((sum, p) => sum + (p.views || 0), 0);
            const totalLikes = userPosts.reduce((sum, p) => sum + (p.likes || 0), 0);
            const totalComments = userPosts.reduce((sum, p) => sum + (p.comments_count || 0), 0);
            
            document.getElementById('totalArticles').innerText = published.length;
            document.getElementById('totalViews').innerText = totalViews;
            document.getElementById('totalLikes').innerText = totalLikes;
            document.getElementById('totalComments').innerText = totalComments;
            document.getElementById('pendingArticles').innerText = pending.length;
        }

        async function loadStories() {
            const container = document.getElementById('storiesList');
            await loadUserPosts();
            if (userPosts.length === 0) {
                container.innerHTML = '<div style="text-align: center; padding: 40px;">No stories yet. <a href="write-new.php">Write your first story!</a></div>';
                return;
            }
            container.innerHTML = userPosts.map(post => `
                <div class="post-item">
                    <div class="post-info">
                        <h4>${escapeHtml(post.title)}</h4>
                        <div class="post-meta">
                            <span><i class="fas fa-calendar"></i> ${post.created_at}</span>
                            <span><i class="fas fa-eye"></i> ${post.views || 0} views</span>
                            <span><i class="fas fa-heart"></i> ${post.likes || 0} likes</span>
                            <span class="status-badge status-${post.status === 'published' ? 'published' : 'pending'}">
                                ${post.status === 'published' ? 'Published' : 'Pending Approval'}
                            </span>
                        </div>
                    </div>
                    <div class="post-actions">
                        <button class="btn-icon btn-edit" onclick="editPost('${post.id}')"><i class="fas fa-edit"></i> Edit</button>
                        <button class="btn-icon btn-download" onclick="downloadArticle('${post.id}', '${escapeHtml(post.title)}')"><i class="fas fa-download"></i> Download</button>
                        <button class="btn-icon btn-delete" onclick="deletePost('${post.id}')"><i class="fas fa-trash"></i> Delete</button>
                    </div>
                </div>
            `).join('');
        }

        function downloadArticle(postId, title) {
            const post = userPosts.find(p => p.id === postId);
            if (post) {
                const content = `<!DOCTYPE html><html><head><title>${title}</title><style>body{font-family:Georgia;max-width:800px;margin:50px auto;padding:20px;line-height:1.6;}h1{color:#e05a2b;}.meta{color:#666;border-bottom:1px solid #ccc;padding-bottom:10px;margin-bottom:20px;}</style></head><body><h1>${escapeHtml(post.title)}</h1><div class="meta">By ${escapeHtml(post.author_name)} | ${post.created_at} | ${post.views || 0} views</div><div>${post.content.replace(/\n/g, '<br>')}</div><hr><p>Source: BlogNest | Downloaded on ${new Date().toLocaleDateString()}</p></body></html>`;
                const blob = new Blob([content], { type: 'text/html' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${title.replace(/[^a-z0-9]/gi, '_')}.html`;
                a.click();
                URL.revokeObjectURL(url);
                showToast('Article downloaded successfully!');
            }
        }

        async function deletePost(postId) {
            if (confirm('Are you sure you want to delete this post?')) {
                try {
                    const response = await fetch('../backend/api/delete-post.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ post_id: postId })
                    });
                    if (response.ok) {
                        showToast('Post deleted');
                        loadStories();
                        loadStats();
                    }
                } catch(e) { showToast('Error deleting post', true); }
            }
        }

        async function loadSavedArticles() {
            const container = document.getElementById('savedList');
            const response = await fetch('../backend/api/get-posts.php?limit=100');
            const data = await response.json();
            if (data.success && data.posts) {
                const savedPosts = data.posts.filter(post => savedArticles.includes(post.id));
                container.innerHTML = savedPosts.length ? savedPosts.map(post => `
                    <div class="post-item">
                        <div class="post-info">
                            <h4><a href="post.php?id=${post.id}" style="color: inherit;">${escapeHtml(post.title)}</a></h4>
                            <div class="post-meta"><span>By ${escapeHtml(post.author_name)}</span><span>${post.created_at}</span></div>
                        </div>
                        <div class="post-actions">
                            <button class="btn-icon btn-download" onclick="downloadArticle('${post.id}', '${escapeHtml(post.title)}')"><i class="fas fa-download"></i> Download</button>
                            <button class="btn-icon btn-delete" onclick="removeSaved('${post.id}')"><i class="fas fa-trash"></i> Remove</button>
                        </div>
                    </div>
                `).join('') : '<div style="text-align:center;padding:40px;">No saved articles.</div>';
            }
        }

        function removeSaved(postId) {
            savedArticles = savedArticles.filter(id => id !== postId);
            localStorage.setItem('savedArticles', JSON.stringify(savedArticles));
            loadSavedArticles();
            showToast('Removed from saved');
        }

        function clearAllSaved() {
            if (confirm('Clear all saved articles?')) {
                savedArticles = [];
                localStorage.setItem('savedArticles', JSON.stringify(savedArticles));
                loadSavedArticles();
                showToast('All saved articles cleared');
            }
        }

        async function loadAnalytics() {
            const container = document.getElementById('analyticsChart');
            await loadUserPosts();
            const sortedPosts = [...userPosts].sort((a,b) => (b.views||0) - (a.views||0)).slice(0,5);
            container.innerHTML = `
                <div style="margin-bottom:30px;">
                    <h4 style="margin-bottom:15px;">Top Performing Articles</h4>
                    ${sortedPosts.map(post => `
                        <div class="chart-bar">
                            <div class="chart-label"><span>${escapeHtml(post.title.substring(0,30))}...</span><span>${post.views || 0} views</span></div>
                            <div class="bar" style="width: ${Math.min(100, ((post.views||0)/Math.max(...userPosts.map(p=>p.views||0),1))*100)}%">${post.views||0}</div>
                        </div>
                    `).join('')}
                </div>
                <div><h4>Engagement Summary</h4><div class="stats-grid" style="grid-template-columns:repeat(2,1fr);margin-top:15px;">
                    <div class="stat-card"><div>Average Views</div><div class="stat-number">${Math.round(userPosts.reduce((s,p)=>s+(p.views||0),0)/Math.max(userPosts.length,1))}</div></div>
                    <div class="stat-card"><div>Average Likes</div><div class="stat-number">${Math.round(userPosts.reduce((s,p)=>s+(p.likes||0),0)/Math.max(userPosts.length,1))}</div></div>
                </div></div>`;
        }

        async function loadFollowers() {
            document.getElementById('followersList').innerHTML = '<div style="text-align:center;padding:40px;">Followers feature coming soon!</div>';
        }

        function editPost(postId) { window.location.href = `edit-post.php?id=${postId}`; }
        function showNotifications() { alert(`You have ${userPosts.filter(p => p.status === 'pending').length} post(s) pending approval.`); }

        // Profile Modal Functions
        async function openProfileModal() {
            document.getElementById('profileModal').classList.add('active');
            await loadFullProfile();
        }

        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('active');
            if (isEditMode) toggleEditMode();
        }

        async function loadFullProfile() {
            try {
                const response = await fetch('../backend/api/get-full-profile.php');
                const data = await response.json();
                if (data.success) {
                    fullUserData = data.profile;
                    document.getElementById('modalAvatar').innerText = fullUserData.avatar;
                    document.getElementById('modalName').innerText = fullUserData.name;
                    document.getElementById('modalRole').innerText = fullUserData.role === 'admin' ? 'Administrator' : 'Writer';
                    document.getElementById('modalPosts').innerText = fullUserData.stats?.posts || 0;
                    document.getElementById('modalFollowers').innerText = fullUserData.stats?.followers || 0;
                    document.getElementById('modalFollowing').innerText = fullUserData.stats?.following || 0;
                    
                    document.getElementById('viewName').innerText = fullUserData.name;
                    document.getElementById('viewEmail').innerText = fullUserData.email;
                    document.getElementById('viewBirthday').innerHTML = fullUserData.birthday || '<span style="color:#a0aec0;">Not set</span>';
                    document.getElementById('viewLocation').innerHTML = fullUserData.location || '<span style="color:#a0aec0;">Not set</span>';
                    document.getElementById('viewBio').innerHTML = fullUserData.bio || '<span style="color:#a0aec0;">No bio yet</span>';
                    document.getElementById('viewWebsite').innerHTML = fullUserData.website ? `<a href="${fullUserData.website}" target="_blank">${fullUserData.website}</a>` : '<span style="color:#a0aec0;">Not set</span>';
                    document.getElementById('viewTwitter').innerHTML = fullUserData.twitter ? `<a href="https://twitter.com/${fullUserData.twitter}" target="_blank">${fullUserData.twitter}</a>` : '<span style="color:#a0aec0;">Not set</span>';
                    document.getElementById('viewInstagram').innerHTML = fullUserData.instagram ? `<a href="https://instagram.com/${fullUserData.instagram}" target="_blank">${fullUserData.instagram}</a>` : '<span style="color:#a0aec0;">Not set</span>';
                    document.getElementById('viewGithub').innerHTML = fullUserData.github ? `<a href="https://github.com/${fullUserData.github}" target="_blank">${fullUserData.github}</a>` : '<span style="color:#a0aec0;">Not set</span>';
                    document.getElementById('viewJoined').innerHTML = fullUserData.joined_date;
                    
                    document.getElementById('editName').value = fullUserData.name;
                    document.getElementById('editEmail').value = fullUserData.email;
                    document.getElementById('editBirthday').value = fullUserData.birthday || '';
                    document.getElementById('editLocation').value = fullUserData.location || '';
                    document.getElementById('editBio').value = fullUserData.bio || '';
                    document.getElementById('editWebsite').value = fullUserData.website || '';
                    document.getElementById('editTwitter').value = fullUserData.twitter || '';
                    document.getElementById('editInstagram').value = fullUserData.instagram || '';
                    document.getElementById('editGithub').value = fullUserData.github || '';
                }
            } catch(e) { console.error(e); }
        }

        function toggleEditMode() {
            isEditMode = !isEditMode;
            document.getElementById('viewMode').style.display = isEditMode ? 'none' : 'block';
            document.getElementById('editMode').style.display = isEditMode ? 'block' : 'none';
            document.getElementById('profileActions').style.display = isEditMode ? 'none' : 'flex';
            document.getElementById('profileSaveActions').style.display = isEditMode ? 'flex' : 'none';
        }

        async function saveProfileChanges() {
            const updatedData = {
                name: document.getElementById('editName').value,
                email: document.getElementById('editEmail').value,
                birthday: document.getElementById('editBirthday').value,
                location: document.getElementById('editLocation').value,
                bio: document.getElementById('editBio').value,
                website: document.getElementById('editWebsite').value,
                twitter: document.getElementById('editTwitter').value,
                instagram: document.getElementById('editInstagram').value,
                github: document.getElementById('editGithub').value
            };
            try {
                const response = await fetch('../backend/api/update-full-profile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(updatedData)
                });
                const data = await response.json();
                if (data.success) {
                    showToast('Profile updated!');
                    toggleEditMode();
                    loadFullProfile();
                    document.getElementById('userName').innerText = updatedData.name;
                    document.getElementById('userAvatar').innerText = updatedData.name.substring(0,2).toUpperCase();
                } else { showToast(data.message || 'Update failed', true); }
            } catch(e) { showToast('Error updating profile', true); }
        }

        function openAvatarUpload() {
            document.getElementById('avatarModal').classList.add('active');
            document.getElementById('avatarPreview').innerText = fullUserData.avatar;
        }
        function closeAvatarModal() { document.getElementById('avatarModal').classList.remove('active'); }

        async function uploadAvatar() {
            const file = document.getElementById('avatarInput').files[0];
            if (!file) { showToast('Select an image', true); return; }
            const reader = new FileReader();
            reader.onload = async function(e) {
                const response = await fetch('../backend/api/update-avatar.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ avatar: e.target.result })
                });
                const data = await response.json();
                if (data.success) {
                    showToast('Avatar updated!');
                    const avatarText = fullUserData.name.substring(0,2).toUpperCase();
                    document.getElementById('modalAvatar').innerText = avatarText;
                    document.getElementById('userAvatar').innerText = avatarText;
                    closeAvatarModal();
                    loadFullProfile();
                }
            };
            reader.readAsDataURL(file);
        }

        async function deleteAvatar() {
            if (confirm('Remove profile picture?')) {
                const response = await fetch('../backend/api/update-avatar.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ avatar: null })
                });
                if (response.ok) {
                    showToast('Avatar removed');
                    const avatarText = fullUserData.name.substring(0,2).toUpperCase();
                    document.getElementById('modalAvatar').innerText = avatarText;
                    document.getElementById('userAvatar').innerText = avatarText;
                    closeAvatarModal();
                    loadFullProfile();
                }
            }
        }

        function openMessageModal() {
            document.getElementById('messageModal').classList.add('active');
            document.getElementById('msgSubject').value = '';
            document.getElementById('msgContent').value = '';
        }
        function closeMessageModal() { document.getElementById('messageModal').classList.remove('active'); }

        document.getElementById('messageForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const response = await fetch('../backend/api/send-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ subject: document.getElementById('msgSubject').value, message: document.getElementById('msgContent').value, to: 'admin' })
            });
            const data = await response.json();
            if (data.success) { showToast('Message sent to admin!'); closeMessageModal(); }
            else { showToast(data.message || 'Failed to send', true); }
        });

        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.background = isError ? '#e53e3e' : '#1a202c';
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 3000);
        }

        function escapeHtml(str) { if (!str) return ''; return String(str).replace(/[&<>]/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;' }[m])); }

        async function logout() { await fetch('../backend/api/logout.php'); localStorage.removeItem('user'); window.location.href = 'index.php'; }

        document.getElementById('profileModal').addEventListener('click', e => { if (e.target === document.getElementById('profileModal')) closeProfileModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeProfileModal(); closeMessageModal(); closeAvatarModal(); } });

        async function init() {
            const loggedIn = await getCurrentUser();
            if (!loggedIn) { window.location.href = 'login.php'; return; }
            await loadStats();
            loadAnalytics();
        }
        init();
    </script>
</body>
</html>