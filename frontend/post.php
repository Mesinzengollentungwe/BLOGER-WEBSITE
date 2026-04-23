<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Article - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .post-container {
            max-width: 800px;
            margin: 100px auto 60px;
            padding: 0 20px;
        }
        .post-header {
            margin-bottom: 30px;
        }
        .post-category {
            display: inline-block;
            background: #e05a2b;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }
        .post-title {
            font-family: 'Merriweather', serif;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .post-meta {
            display: flex;
            gap: 20px;
            color: #718096;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }
        .post-author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
            cursor: pointer;
        }
        .author-avatar-lg {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #e05a2b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }
        .post-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #2d3748;
            margin-bottom: 40px;
        }
        .post-content p {
            margin-bottom: 20px;
        }
        .post-actions {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 40px;
        }
        .like-btn-post {
            background: none;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #718096;
            transition: all 0.2s;
        }
        .like-btn-post:hover { color: #e05a2b; }
        .like-btn-post.liked { color: #e05a2b; }
        .comments-section h3 { margin-bottom: 20px; }
        .comment-form { margin-bottom: 30px; }
        .comment-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 10px;
            min-height: 100px;
            font-family: inherit;
        }
        .comment {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 15px;
            background: white;
            border-radius: 12px;
        }
        .comment-author {
            font-weight: bold;
            margin-bottom: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .comment-date {
            font-size: 0.8rem;
            color: #718096;
            margin-bottom: 8px;
        }
        .btn-submit {
            background: #e05a2b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 40px;
            cursor: pointer;
        }
        .follow-author-btn {
            background: #2b6cb0;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            cursor: pointer;
            margin-left: auto;
        }
        .follow-author-btn.following {
            background: #1a202c;
        }
        .loading { text-align: center; padding: 40px; }
        .error-message { background: #fed7d7; color: #742a2a; padding: 20px; border-radius: 10px; text-align: center; margin: 20px; }
        .comment-actions { display: flex; gap: 15px; margin-top: 8px; }
        .comment-action-btn {
            background: none;
            border: none;
            color: #718096;
            cursor: pointer;
            font-size: 0.85rem;
            transition: color 0.2s;
            padding: 4px 8px;
            border-radius: 6px;
        }
        .comment-action-btn:hover { color: #e05a2b; background: #f7f8fa; }
        .comment-action-btn.liked { color: #e05a2b; }
        .reply-form {
            margin-top: 10px;
            margin-left: 40px;
            display: none;
            gap: 10px;
            padding: 10px;
            background: #f7f8fa;
            border-radius: 12px;
        }
        .reply-form.active {
            display: flex;
        }
        .reply-form input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .reply-form button {
            background: #e05a2b;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
        }
        .comment-replies {
            margin-left: 50px;
            margin-top: 15px;
            padding-left: 15px;
            border-left: 3px solid #e05a2b;
        }
        .reply-item {
            padding: 10px;
            margin-bottom: 10px;
            background: #f7f8fa;
            border-radius: 10px;
        }
        .reply-author {
            font-weight: bold;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .reply-date {
            font-size: 0.7rem;
            color: #718096;
        }
        .reply-content {
            margin-top: 5px;
            font-size: 0.9rem;
        }
        .reply-actions {
            margin-top: 5px;
            display: flex;
            gap: 10px;
        }
        .heart-icon {
            transition: transform 0.2s;
        }
        .heart-icon.liked {
            color: #e53e3e;
            animation: heartBeat 0.3s ease;
        }
        @keyframes heartBeat {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }
        .clickable {
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .clickable:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="nav-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="write-new.php">Write</a></li>
            </ul>
        </div>
    </nav>

    <div class="post-container" id="postContainer">
        <div class="loading">Loading article...</div>
    </div>

    <!-- Writer Profile Modal -->
    <div id="writerModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:2000; justify-content:center; align-items:center;">
        <div style="background:white; border-radius:20px; max-width:500px; width:90%; max-height:85vh; overflow-y:auto; position:relative;">
            <span onclick="closeWriterModal()" style="position:absolute; top:15px; right:20px; font-size:28px; cursor:pointer;">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const postId = urlParams.get('id');
        
        let currentUser = null;
        let currentWriterId = null;
        let userLikedPost = false;
        
        try {
            const userStr = localStorage.getItem('user');
            if (userStr) {
                currentUser = JSON.parse(userStr);
            }
        } catch(e) {}
        
        // Load post data
        async function loadPost() {
            if (!postId) {
                document.getElementById('postContainer').innerHTML = '<div class="error-message">No post ID specified</div>';
                return;
            }
            
            try {
                const response = await fetch(`../backend/api/get-post.php?id=${postId}`);
                const data = await response.json();
                
                if (data.success) {
                    renderPost(data.post);
                    // Track view
                    fetch('../backend/api/track-view.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ post_id: postId })
                    });
                    // Check if user liked this post
                    checkUserLikedPost();
                } else {
                    document.getElementById('postContainer').innerHTML = '<div class="error-message">Post not found</div>';
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('postContainer').innerHTML = `<div class="error-message">Error: ${error.message}<br>Check that PHP server is running: php -S localhost:8000</div>`;
            }
        }
        
        async function checkUserLikedPost() {
            if (!currentUser) return;
            try {
                const response = await fetch(`../backend/api/check-user-liked.php?post_id=${postId}&user_id=${currentUser.id}`);
                const data = await response.json();
                if (data.liked) {
                    userLikedPost = true;
                    const likeBtn = document.querySelector('.like-btn-post');
                    if (likeBtn) {
                        likeBtn.classList.add('liked');
                    }
                }
            } catch(e) {}
        }
        
        function renderPost(post) {
            const container = document.getElementById('postContainer');
            
            container.innerHTML = `
                <div class="post-header">
                    <span class="post-category">${escapeHtml(post.category)}</span>
                    <h1 class="post-title">${escapeHtml(post.title)}</h1>
                    <div class="post-meta">
                        <span><i class="fa fa-calendar"></i> ${post.created_at}</span>
                        <span><i class="fa fa-eye"></i> ${post.views} views</span>
                        <span><i class="fa fa-thumbs-up" id="likeCountIcon"></i> <span id="likeCount">${post.likes}</span> likes</span>
                        <span><i class="fa fa-comment"></i> ${post.comments_count} comments</span>
                    </div>
                </div>
                
                <div class="post-author" onclick="openWriterProfile(null, '${escapeHtml(post.author_name)}')">
                    <div class="author-avatar-lg">${escapeHtml(post.author_avatar)}</div>
                    <div>
                        <div style="font-weight: bold; font-size: 1.1rem;">${escapeHtml(post.author_name)}</div>
                        <div style="color: #718096;">${escapeHtml(post.author_bio || 'Writer on BlogNest')}</div>
                    </div>
                    <button class="follow-author-btn" onclick="event.stopPropagation(); toggleFollow('${post.author_name}')" id="followBtn">Follow Writer</button>
                </div>
                
                <div class="post-content">
                    ${formatContent(post.content)}
                </div>
                
                <div class="post-actions">
                    <button class="like-btn-post ${userLikedPost ? 'liked' : ''}" onclick="toggleLikePost()">
                        <i class="fa fa-heart heart-icon"></i> <span id="likeCount">${post.likes}</span> Likes
                    </button>
                </div>
                
                <div class="comments-section">
                    <h3>Comments (${post.comments_count})</h3>
                    <div class="comment-form">
                        <textarea id="commentContent" placeholder="Share your thoughts..."></textarea>
                        <button class="btn-submit" onclick="addComment()">Post Comment</button>
                    </div>
                    <div id="commentsList">
                        ${renderComments(post.comments)}
                    </div>
                </div>
            `;
            
            // Check if user is following this writer
            checkFollowStatus(post.author_name);
        }
        
        function renderComments(comments, level = 0) {
            if (!comments || comments.length === 0) return '<p style="color: #718096; text-align: center;">No comments yet. Be the first to comment!</p>';
            
            return comments.map(comment => `
                <div class="comment" data-comment-id="${comment.id}" data-level="${level}">
                    <div class="comment-author" onclick="openWriterProfile(null, '${escapeHtml(comment.author_name)}')">
                        <div class="author-avatar-lg" style="width: 35px; height: 35px; font-size: 0.9rem; display: inline-flex; align-items: center; justify-content: center;">${escapeHtml(comment.author_avatar)}</div>
                        ${escapeHtml(comment.author_name)}
                    </div>
                    <div class="comment-date">${comment.created_at}</div>
                    <p>${escapeHtml(comment.content)}</p>
                    <div class="comment-actions">
                        <button class="comment-action-btn" onclick="toggleLikeComment('${comment.id}')" id="likeCommentBtn-${comment.id}">
                            <i class="fa fa-heart"></i> <span id="commentLikeCount-${comment.id}">${comment.likes || 0}</span> Likes
                        </button>
                        <button class="comment-action-btn" onclick="toggleReplyForm('${comment.id}')">
                            <i class="fa fa-reply"></i> Reply
                        </button>
                    </div>
                    <div id="reply-form-${comment.id}" class="reply-form">
                        <input type="text" id="reply-input-${comment.id}" placeholder="Write a reply...">
                        <button onclick="addReply('${comment.id}')">Reply</button>
                    </div>
                    ${comment.replies && comment.replies.length > 0 ? `
                        <div class="comment-replies">
                            ${renderComments(comment.replies, level + 1)}
                        </div>
                    ` : ''}
                </div>
            `).join('');
        }
        
        // Toggle Like/Unlike for Post
        async function toggleLikePost() {
            if (!currentUser) {
                alert('Please login to like posts');
                window.location.href = 'login.php';
                return;
            }
            
            const likeBtn = document.querySelector('.like-btn-post');
            const likeSpan = document.getElementById('likeCount');
            const currentLikes = parseInt(likeSpan.textContent);
            const isLiked = likeBtn.classList.contains('liked');
            
            // Optimistic UI update
            if (isLiked) {
                likeBtn.classList.remove('liked');
                likeSpan.textContent = currentLikes - 1;
            } else {
                likeBtn.classList.add('liked');
                likeSpan.textContent = currentLikes + 1;
                // Add heart animation
                const heartIcon = likeBtn.querySelector('.heart-icon');
                heartIcon.style.animation = 'heartBeat 0.3s ease';
                setTimeout(() => { heartIcon.style.animation = ''; }, 300);
            }
            
            try {
                const response = await fetch('../backend/api/toggle-like-post.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postId, user_id: currentUser.id })
                });
                const data = await response.json();
                if (!data.success) {
                    // Revert if error
                    if (isLiked) {
                        likeBtn.classList.add('liked');
                        likeSpan.textContent = currentLikes;
                    } else {
                        likeBtn.classList.remove('liked');
                        likeSpan.textContent = currentLikes;
                    }
                    alert(data.message || 'Error toggling like');
                }
            } catch (error) {
                console.error('Like error:', error);
                // Revert on error
                if (isLiked) {
                    likeBtn.classList.add('liked');
                    likeSpan.textContent = currentLikes;
                } else {
                    likeBtn.classList.remove('liked');
                    likeSpan.textContent = currentLikes;
                }
            }
        }
        
        // Toggle Like/Unlike for Comment
        async function toggleLikeComment(commentId) {
            if (!currentUser) {
                alert('Please login to like comments');
                window.location.href = 'login.php';
                return;
            }
            
            const likeBtn = document.getElementById(`likeCommentBtn-${commentId}`);
            const likeSpan = document.getElementById(`commentLikeCount-${commentId}`);
            const currentLikes = parseInt(likeSpan.textContent);
            const isLiked = likeBtn.classList.contains('liked');
            
            // Optimistic UI update
            if (isLiked) {
                likeBtn.classList.remove('liked');
                likeSpan.textContent = currentLikes - 1;
            } else {
                likeBtn.classList.add('liked');
                likeSpan.textContent = currentLikes + 1;
            }
            
            try {
                const response = await fetch('../backend/api/toggle-like-comment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ comment_id: commentId, user_id: currentUser.id })
                });
                const data = await response.json();
                if (!data.success) {
                    // Revert if error
                    if (isLiked) {
                        likeBtn.classList.add('liked');
                        likeSpan.textContent = currentLikes;
                    } else {
                        likeBtn.classList.remove('liked');
                        likeSpan.textContent = currentLikes;
                    }
                }
            } catch (error) {
                console.error('Comment like error:', error);
                if (isLiked) {
                    likeBtn.classList.add('liked');
                    likeSpan.textContent = currentLikes;
                } else {
                    likeBtn.classList.remove('liked');
                    likeSpan.textContent = currentLikes;
                }
            }
        }
        
        // Toggle Reply Form
        function toggleReplyForm(commentId) {
            const form = document.getElementById(`reply-form-${commentId}`);
            form.classList.toggle('active');
            if (form.classList.contains('active')) {
                document.getElementById(`reply-input-${commentId}`).focus();
            }
        }
        
        // Add Reply to Comment
        async function addReply(commentId) {
            const input = document.getElementById(`reply-input-${commentId}`);
            const content = input.value.trim();
            if (!content) {
                alert('Please enter a reply');
                return;
            }
            
            const authorName = currentUser ? currentUser.name : 'Guest Reader';
            const authorAvatar = currentUser ? currentUser.avatar : 'GR';
            
            try {
                const response = await fetch('../backend/api/add-reply.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        comment_id: commentId, 
                        content, 
                        author_name: authorName,
                        author_avatar: authorAvatar,
                        post_id: postId
                    })
                });
                const data = await response.json();
                if (data.success) {
                    input.value = '';
                    toggleReplyForm(commentId);
                    loadPost(); // Reload to show new reply
                } else {
                    alert(data.message || 'Error adding reply');
                }
            } catch (error) {
                alert('Error adding reply');
            }
        }
        
        async function checkFollowStatus(writerName) {
            try {
                const response = await fetch(`../backend/api/check-follow.php?writer_name=${encodeURIComponent(writerName)}`);
                const data = await response.json();
                if (data.is_following) {
                    const btn = document.getElementById('followBtn');
                    if (btn) {
                        btn.textContent = 'Following';
                        btn.classList.add('following');
                    }
                }
            } catch(e) {}
        }
        
        async function toggleFollow(writerName) {
            if (!currentUser) {
                alert('Please login to follow writers');
                window.location.href = 'login.php';
                return;
            }
            
            const btn = document.getElementById('followBtn');
            const isCurrentlyFollowing = btn.textContent === 'Following';
            const action = isCurrentlyFollowing ? 'unfollow' : 'follow';
            
            btn.textContent = '...';
            btn.disabled = true;
            
            try {
                const response = await fetch('../backend/api/toggle-follow.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ writer_name: writerName, action: action })
                });
                const data = await response.json();
                
                if (data.success) {
                    if (action === 'follow') {
                        btn.textContent = 'Following';
                        btn.classList.add('following');
                    } else {
                        btn.textContent = 'Follow Writer';
                        btn.classList.remove('following');
                    }
                } else {
                    btn.textContent = isCurrentlyFollowing ? 'Following' : 'Follow Writer';
                    alert(data.message || 'Action failed');
                }
            } catch (error) {
                console.error('Error:', error);
                btn.textContent = isCurrentlyFollowing ? 'Following' : 'Follow Writer';
                alert('Connection error. Please try again.');
            } finally {
                btn.disabled = false;
            }
        }
        
        async function addComment() {
            const content = document.getElementById('commentContent').value;
            if (!content.trim()) {
                alert('Please enter a comment');
                return;
            }
            
            const authorName = currentUser ? currentUser.name : 'Guest Reader';
            const authorAvatar = currentUser ? currentUser.avatar : 'GR';
            
            try {
                const response = await fetch('../backend/api/add-comment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        post_id: postId, 
                        content, 
                        author_name: authorName,
                        author_avatar: authorAvatar
                    })
                });
                const data = await response.json();
                if (data.success) {
                    document.getElementById('commentContent').value = '';
                    loadPost(); // Reload to show new comment
                } else {
                    alert(data.message || 'Error adding comment');
                }
            } catch (error) {
                alert('Error adding comment');
            }
        }
        
        // Writer Profile Modal Functions
        async function openWriterProfile(writerId, writerName) {
            const modal = document.getElementById('writerModal');
            modal.style.display = 'flex';
            
            const modalContent = document.getElementById('modalContent');
            modalContent.innerHTML = '<div style="padding:40px; text-align:center;">Loading writer profile...</div>';
            
            try {
                let url;
                if (writerId) {
                    url = `../backend/api/get-writer-profile.php?id=${writerId}`;
                } else {
                    url = `../backend/api/get-writer-profile.php?name=${encodeURIComponent(writerName)}`;
                }
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    const writer = data.writer;
                    currentWriterId = writer.id;
                    
                    modalContent.innerHTML = `
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 20px 20px 0 0;">
                            <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: bold; margin: 0 auto 15px; border: 3px solid white;">${escapeHtml(writer.avatar)}</div>
                            <h2>${escapeHtml(writer.name)}</h2>
                        </div>
                        <div style="padding: 25px;">
                            <p style="color: #4a5568; line-height: 1.6; margin-bottom: 20px;">${escapeHtml(writer.bio)}</p>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px; text-align: center;">
                                <div style="background: #f7f8fa; padding: 12px; border-radius: 12px;">
                                    <div style="font-size: 1.5rem; font-weight: 700; color: #e05a2b;">${writer.post_count}</div>
                                    <div style="font-size: 0.7rem; color: #718096;">Posts</div>
                                </div>
                                <div style="background: #f7f8fa; padding: 12px; border-radius: 12px;">
                                    <div style="font-size: 1.5rem; font-weight: 700; color: #e05a2b;">${writer.followers}</div>
                                    <div style="font-size: 0.7rem; color: #718096;">Followers</div>
                                </div>
                                <div style="background: #f7f8fa; padding: 12px; border-radius: 12px;">
                                    <div style="font-size: 1.5rem; font-weight: 700; color: #e05a2b;">${writer.total_views}</div>
                                    <div style="font-size: 0.7rem; color: #718096;">Views</div>
                                </div>
                            </div>
                            <button id="modalFollowBtn" onclick="toggleFollowFromModal('${escapeHtml(writer.name)}')" style="width: 100%; padding: 12px; background: ${writer.is_following ? '#2b6cb0' : '#e05a2b'}; color: white; border: none; border-radius: 40px; font-size: 1rem; font-weight: 600; cursor: pointer; margin-bottom: 20px;">
                                ${writer.is_following ? 'Following ✓' : '+ Follow Writer'}
                            </button>
                            <div style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
                                <h4 style="margin-bottom: 15px;">Recent Posts</h4>
                                ${writer.recent_posts && writer.recent_posts.length > 0 ? writer.recent_posts.map(post => `
                                    <div style="padding: 10px 0; border-bottom: 1px solid #e2e8f0;">
                                        <a href="post.php?id=${post.id}" onclick="closeWriterModal(); return true;" style="color: #2b6cb0; text-decoration: none;">${escapeHtml(post.title)}</a>
                                        <div style="font-size: 0.7rem; color: #718096; margin-top: 4px;">${post.created_at}</div>
                                    </div>
                                `).join('') : '<p style="color: #718096;">No posts yet.</p>'}
                            </div>
                            <div style="text-align: center; color: #718096; font-size: 0.8rem; margin-top: 15px;">Joined ${writer.joined_date}</div>
                        </div>
                    `;
                } else {
                    modalContent.innerHTML = '<div style="padding:40px; text-align:center; color:red;">Writer not found</div>';
                }
            } catch (error) {
                modalContent.innerHTML = '<div style="padding:40px; text-align:center; color:red;">Error loading profile</div>';
            }
        }
        
        async function toggleFollowFromModal(writerName) {
            if (!currentUser) {
                alert('Please login to follow writers');
                window.location.href = 'login.php';
                return;
            }
            
            const btn = document.getElementById('modalFollowBtn');
            const isFollowing = btn.textContent === 'Following ✓';
            const action = isFollowing ? 'unfollow' : 'follow';
            
            btn.textContent = '...';
            btn.disabled = true;
            
            try {
                const response = await fetch('../backend/api/toggle-follow.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ writer_name: writerName, action: action })
                });
                const data = await response.json();
                
                if (data.success) {
                    if (action === 'follow') {
                        btn.textContent = 'Following ✓';
                        btn.style.background = '#2b6cb0';
                    } else {
                        btn.textContent = '+ Follow Writer';
                        btn.style.background = '#e05a2b';
                    }
                    const mainFollowBtn = document.getElementById('followBtn');
                    if (mainFollowBtn) {
                        if (action === 'follow') {
                            mainFollowBtn.textContent = 'Following';
                            mainFollowBtn.classList.add('following');
                        } else {
                            mainFollowBtn.textContent = 'Follow Writer';
                            mainFollowBtn.classList.remove('following');
                        }
                    }
                } else {
                    btn.textContent = isFollowing ? 'Following ✓' : '+ Follow Writer';
                    alert(data.message || 'Action failed');
                }
            } catch (error) {
                btn.textContent = isFollowing ? 'Following ✓' : '+ Follow Writer';
                alert('Connection error. Please try again.');
            } finally {
                btn.disabled = false;
            }
        }
        
        function closeWriterModal() {
            document.getElementById('writerModal').style.display = 'none';
            currentWriterId = null;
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
        
        function formatContent(content) {
            if (!content) return '';
            return content.replace(/\n/g, '<br>');
        }
        
        // Close modal when clicking outside
        document.getElementById('writerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeWriterModal();
            }
        });
        
        // Escape key to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('writerModal').style.display === 'flex') {
                closeWriterModal();
            }
        });
        
        loadPost();
    </script>
</body>
</html>