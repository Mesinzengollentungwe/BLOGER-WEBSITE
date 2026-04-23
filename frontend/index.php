<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BlogNest — A Home for Every Writer</title>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,400;0,700;0,900;1,400&family=Source+Sans+3:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>

<nav id="navbar">
  <div class="nav-container">
    <a href="index.php" class="nav-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="nav-link">Home</a></li>
      <li><a href="javascript:void(0)" onclick="scrollToSection('posts'); return false;" class="nav-link">Articles</a></li>
      <li id="writerSignupLink"><a href="register.php" class="btn-nav">Writer Signup</a></li>
      <li id="loginLink"><a href="contact.php">Contact</a></li>
      <li id="logoutLink" style="display:none;"><a href="#" onclick="logout()">Logout</a></li>
    </ul>
    <button class="hamburger" id="hamburger" onclick="toggleMenu()"><i class="fa fa-bars" id="menuIcon"></i></button>
  </div>
</nav>

<section class="hero" id="home">
  <div class="hero-content">
    <div class="hero-badge"><i class="fa fa-star"></i> Open Platform for All Writers</div>
    <h1 class="hero-title">Your Story <br /><span>Deserves to Be Read</span></h1>
    <p class="hero-desc">BlogNest is a beginner-friendly space where anyone can write, publish, and build an audience.</p>
    <div class="hero-buttons">
      <a href="javascript:void(0)" onclick="scrollToSection('posts'); return false;" class="btn-primary"><i class="fa fa-compass"></i> Explore Articles</a>
     <a href="javascript:void(0)" onclick="openGuestModal(); return false;" class="btn-secondary">
    <i class="fa fa-pen"></i> Write for Free
</a>
    </div>
    <div class="hero-stats" id="heroStats">
      <div class="stat"><span class="stat-number" id="statWriters">--</span><span class="stat-label">Writers</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-number" id="statArticles">--</span><span class="stat-label">Articles</span></div>
      <div class="stat-divider"></div>
      <div class="stat"><span class="stat-number" id="statReaders">--</span><span class="stat-label">Readers</span></div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="visual-card vc-top"><i class="fa fa-quote-left"></i><p>"Write without fear,<br>edit without mercy."</p></div>
    <div class="visual-card vc-mid"><i class="fa fa-users"></i><strong id="newWritersCount">--</strong> writers joined this week</div>
    <div class="visual-card vc-bot"><i class="fa fa-fire"></i><strong>Trending:</strong> <span id="trendingTopics">Loading...</span></div>
  </div>
</section>

<div class="category-bar">
  <div class="category-inner">
    <span class="cat-label"><i class="fa fa-filter"></i> Browse:</span>
    <button type="button" class="cat-btn active" data-filter="all">All</button>
    <button type="button" class="cat-btn" data-filter="tech"><i class="fa fa-laptop-code"></i> Tech</button>
    <button type="button" class="cat-btn" data-filter="lifestyle"><i class="fa fa-heart"></i> Lifestyle</button>
    <button type="button" class="cat-btn" data-filter="health"><i class="fa fa-leaf"></i> Health</button>
    <button type="button" class="cat-btn" data-filter="travel"><i class="fa fa-plane"></i> Travel</button>
    <button type="button" class="cat-btn" data-filter="business"><i class="fa fa-briefcase"></i> Business</button>
    <button type="button" class="cat-btn" data-filter="food"><i class="fa fa-utensils"></i> Food</button>
    <button type="button" class="cat-btn" data-filter="other"><i class="fa fa-tag"></i> Other</button>
  </div>
</div>

<section class="featured-section">
  <div class="section-header">
    <h2 class="section-title">Editor's <span>Pick</span></h2>
    <p class="section-sub">The most loved article by our community this week</p>
  </div>
  <div class="featured-card" id="featuredCard">
    <div class="loading">Loading featured post...</div>
  </div>
</section>

<section class="posts-section" id="posts">
  <div class="section-header-row">
    <div>
      <h2 class="section-title">Latest <span>Articles</span></h2>
      <p class="section-sub">Fresh posts from our growing community</p>
    </div>
  </div>
  <div class="posts-grid" id="postsGrid">
    <div class="loading">📡 Loading articles from database...</div>
  </div>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></div>
      <p>A welcoming space for every kind of writer.</p>
    </div>
  </div>
  <div class="footer-bottom"><p>&copy; 2026 BlogNest — A home for every writer</p></div>
</footer>

<button type="button" id="backTop" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"><i class="fa fa-chevron-up"></i></button>

<!-- Writer Profile Modal -->
<div id="writerModal" class="writer-modal">
    <div class="modal-container">
        <span class="modal-close" onclick="closeWriterModal()">&times;</span>
        <div id="modalContent">
            <div class="modal-header">
                <div class="modal-avatar" id="modalAvatar">JD</div>
                <h2 id="modalName">Loading...</h2>
            </div>
            <div class="modal-body">
                <p class="writer-bio" id="modalBio"></p>
                <div class="writer-stats-grid">
                    <div class="writer-stat">
                        <div class="writer-stat-number" id="modalPosts">0</div>
                        <div class="writer-stat-label">Posts</div>
                    </div>
                    <div class="writer-stat">
                        <div class="writer-stat-number" id="modalFollowers">0</div>
                        <div class="writer-stat-label">Followers</div>
                    </div>
                    <div class="writer-stat">
                        <div class="writer-stat-number" id="modalViews">0</div>
                        <div class="writer-stat-label">Views</div>
                    </div>
                </div>
                <button class="modal-follow-btn" id="modalFollowBtn" onclick="toggleFollowFromModal()">Follow</button>
                <div class="recent-posts">
                    <h4>Recent Posts</h4>
                    <div id="modalRecentPosts"></div>
                </div>
                <div class="joined-date" id="modalJoinedDate"></div>
            </div>
        </div>
    </div>
</div>
<!-- Guest Writer Modal -->
<div id="guestModal" class="guest-modal">
    <div class="guest-modal-content">
        <span class="guest-close" onclick="closeGuestModal()">&times;</span>
        <div class="guest-modal-header">
            <h2><i class="fas fa-pen-fancy"></i> Write as Guest</h2>
            <p>Share your story without creating an account</p>
        </div>
        <div class="guest-modal-body">
            <form id="guestPostForm">
                <div class="guest-name-row">
                    <div class="guest-form-group">
                        <label><i class="fas fa-user"></i> Your Name (Optional)</label>
                        <input type="text" id="guestName" placeholder="e.g., John">
                    </div>
                    <div class="guest-form-group">
                        <label><i class="fas fa-envelope"></i> Email (Optional)</label>
                        <input type="email" id="guestEmail" placeholder="your@email.com">
                    </div>
                </div>
                
                <div class="guest-form-group">
                    <label><i class="fas fa-heading"></i> Title *</label>
                    <input type="text" id="guestTitle" placeholder="Enter a catchy title..." required>
                </div>
                
                <div class="guest-form-group">
                    <label><i class="fas fa-image"></i> Featured Image (Optional)</label>
                    <div class="guest-image-upload" id="guestImageUpload">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 30px; color: #e05a2b;"></i>
                        <p style="margin-top: 8px;">Click to upload an image</p>
                        <input type="file" id="guestImageInput" accept="image/*" style="display: none;">
                    </div>
                    <div class="guest-image-preview" id="guestImagePreview">
                        <img id="guestPreviewImg" src="">
                        <button type="button" onclick="removeGuestImage()" style="margin-top: 8px; background: #e53e3e; color: white; border: none; padding: 4px 12px; border-radius: 20px; cursor: pointer;">Remove</button>
                    </div>
                </div>
                
                <div class="guest-form-group">
                    <label><i class="fas fa-tag"></i> Category *</label>
                    <div class="guest-category-grid" id="guestCategoryGrid">
                        <div class="guest-cat-option" data-cat="tech">💻 Technology</div>
                        <div class="guest-cat-option" data-cat="lifestyle">❤️ Lifestyle</div>
                        <div class="guest-cat-option" data-cat="health">🌿 Health</div>
                        <div class="guest-cat-option" data-cat="travel">✈️ Travel</div>
                        <div class="guest-cat-option" data-cat="business">💼 Business</div>
                        <div class="guest-cat-option" data-cat="food">🍳 Food</div>
                        <div class="guest-cat-option" data-cat="food">👥Other</div>
                    </div>
                </div>
                
                <div class="guest-form-group">
                    <label><i class="fas fa-align-left"></i> Content *</label>
                    <textarea id="guestContent" placeholder="Write your amazing story here..." required></textarea>
                </div>
                
                <div class="guest-form-group">
                    <label><i class="fas fa-tags"></i> Tags (Optional)</label>
                    <input type="text" id="guestTags" placeholder="writing, creativity, inspiration">
                </div>
                
                <div class="guest-modal-actions">
                    <button type="submit" class="btn-guest-submit" id="guestSubmitBtn">
                        <i class="fas fa-paper-plane"></i> Submit for Review
                    </button>
                    <button type="button" class="btn-guest-cancel" onclick="closeGuestModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// ============================================
// GLOBAL VARIABLES
// ============================================
let postsLoaded = false;
let currentWriterId = null;
let currentWriterName = null;
let isFollowing = false;
let allPosts = [];

// ============================================
// UTILITY FUNCTIONS
// ============================================
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) element.scrollIntoView({ behavior: 'smooth' });
}

function toggleMenu() {
    const navLinks = document.getElementById('navLinks');
    const menuIcon = document.getElementById('menuIcon');
    if (navLinks && menuIcon) {
        navLinks.classList.toggle('open');
        menuIcon.className = navLinks.classList.contains('open') ? 'fa fa-times' : 'fa fa-bars';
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

function formatNumber(num) {
    if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
    if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
    return num.toString();
}

function showToast(message, isError = false) {
    let toast = document.getElementById('customToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'customToast';
        toast.style.cssText = `
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: ${isError ? '#e53e3e' : '#1a202c'};
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            z-index: 2001;
            font-size: 0.9rem;
            animation: fadeInUp 0.3s ease;
        `;
        document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
}

// ============================================
// WRITER PROFILE MODAL FUNCTIONS
// ============================================
async function openWriterProfile(writerId, writerName) {
    currentWriterId = writerId;
    currentWriterName = writerName;
    
    const modal = document.getElementById('writerModal');
    modal.classList.add('active');
    
    document.getElementById('modalName').innerHTML = 'Loading...';
    document.getElementById('modalBio').innerHTML = 'Fetching writer information...';
    
    try {
        let url = writerId ? `../backend/api/get-writer-profile.php?id=${writerId}` : `../backend/api/get-writer-profile.php?name=${encodeURIComponent(writerName)}`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.success) {
            const writer = data.writer;
            currentWriterId = writer.id;
            isFollowing = writer.is_following;
            
            document.getElementById('modalAvatar').innerHTML = writer.avatar;
            document.getElementById('modalName').innerHTML = escapeHtml(writer.name);
            document.getElementById('modalBio').innerHTML = escapeHtml(writer.bio);
            document.getElementById('modalPosts').innerHTML = writer.post_count;
            document.getElementById('modalFollowers').innerHTML = writer.followers;
            document.getElementById('modalViews').innerHTML = writer.total_views;
            document.getElementById('modalJoinedDate').innerHTML = `Joined ${writer.joined_date}`;
            
            const followBtn = document.getElementById('modalFollowBtn');
            if (isFollowing) {
                followBtn.innerHTML = 'Following ✓';
                followBtn.classList.add('following');
            } else {
                followBtn.innerHTML = '+ Follow Writer';
                followBtn.classList.remove('following');
            }
            
            const recentPostsDiv = document.getElementById('modalRecentPosts');
            if (writer.recent_posts && writer.recent_posts.length > 0) {
                recentPostsDiv.innerHTML = writer.recent_posts.map(post => `
                    <div class="recent-post-item">
                        <a href="post.php?id=${post.id}" onclick="closeWriterModal(); return true;">${escapeHtml(post.title)}</a>
                        <div class="recent-post-date">${post.created_at}</div>
                    </div>
                `).join('');
            } else {
                recentPostsDiv.innerHTML = '<p style="color: #718096; font-size: 0.9rem;">No posts yet.</p>';
            }
        } else {
            document.getElementById('modalBio').innerHTML = 'Writer not found.';
        }
    } catch (error) {
        console.error('Error loading writer profile:', error);
        document.getElementById('modalBio').innerHTML = 'Error loading profile. Please try again.';
    }
}

function closeWriterModal() {
    const modal = document.getElementById('writerModal');
    modal.classList.remove('active');
    currentWriterId = null;
}

async function toggleFollowFromModal() {
    if (!currentWriterId && !currentWriterName) return;
    
    const followBtn = document.getElementById('modalFollowBtn');
    const newAction = isFollowing ? 'unfollow' : 'follow';
    
    try {
        const sessionCheck = await fetch('../backend/api/check-session.php');
        const sessionData = await sessionCheck.json();
        if (!sessionData.logged_in) {
            alert('Please login to follow writers');
            window.location.href = 'login.php';
            return;
        }
    } catch(e) {
        alert('Please login to follow writers');
        window.location.href = 'login.php';
        return;
    }
    
    followBtn.innerHTML = '...';
    followBtn.disabled = true;
    
    try {
        const requestBody = currentWriterId 
            ? { writer_id: currentWriterId, action: newAction }
            : { writer_name: currentWriterName, action: newAction };
            
        const response = await fetch('../backend/api/toggle-follow.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify(requestBody)
        });
        
        const data = await response.json();
        
        if (data.success) {
            isFollowing = !isFollowing;
            if (isFollowing) {
                followBtn.innerHTML = 'Following ✓';
                followBtn.classList.add('following');
                showToast(`Now following ${currentWriterName}`);
                const currentCount = parseInt(document.getElementById('modalFollowers').innerHTML);
                document.getElementById('modalFollowers').innerHTML = currentCount + 1;
            } else {
                followBtn.innerHTML = '+ Follow Writer';
                followBtn.classList.remove('following');
                showToast(`Unfollowed ${currentWriterName}`);
                const currentCount = parseInt(document.getElementById('modalFollowers').innerHTML);
                document.getElementById('modalFollowers').innerHTML = currentCount - 1;
            }
        } else if (data.redirect) {
            window.location.href = data.redirect;
        } else {
            showToast(data.message || 'Action failed', true);
            followBtn.innerHTML = isFollowing ? 'Following ✓' : '+ Follow Writer';
            if (isFollowing) followBtn.classList.add('following');
            else followBtn.classList.remove('following');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Connection error. Please try again.', true);
        followBtn.innerHTML = isFollowing ? 'Following ✓' : '+ Follow Writer';
        if (isFollowing) followBtn.classList.add('following');
        else followBtn.classList.remove('following');
    } finally {
        followBtn.disabled = false;
    }
}

// ============================================
// GET MOST LIKED POST (EDITOR'S PICK)
// ============================================
function getMostLikedPost(posts) {
    if (!posts || posts.length === 0) return null;
    
    // Sort by likes (highest first)
    const sortedByLikes = [...posts].sort((a, b) => (b.likes || 0) - (a.likes || 0));
    return sortedByLikes[0];
}

// ============================================
// DISPLAY EDITOR'S PICK (MOST LIKED)
// ============================================
function displayEditorsPick(post) {
    if (!post) {
        document.getElementById('featuredCard').innerHTML = `
            <div class="featured-image">
                <span class="featured-badge"><i class="fa fa-bookmark"></i> Editor's Pick</span>
                <div class="img-icon-wrap"><i class="fa fa-brain"></i></div>
            </div>
            <div class="featured-body">
                <p class="featured-excerpt">No posts available yet. Be the first to write!</p>
            </div>
        `;
        return;
    }
    
    let bgClass = 'ci-blue';
    let icon = 'fa-newspaper';
    
    if (post.category === 'tech') { bgClass = 'ci-blue'; icon = 'fa-laptop-code'; }
    else if (post.category === 'lifestyle') { bgClass = 'ci-green'; icon = 'fa-heart'; }
    else if (post.category === 'health') { bgClass = 'ci-olive'; icon = 'fa-leaf'; }
    else if (post.category === 'travel') { bgClass = 'ci-teal'; icon = 'fa-plane'; }
    else if (post.category === 'business') { bgClass = 'ci-navy'; icon = 'fa-briefcase'; }
    else if (post.category === 'food') { bgClass = 'ci-rust'; icon = 'fa-utensils'; }
    
    document.getElementById('featuredCard').innerHTML = `
        <div class="featured-image ${bgClass}" style="position: relative;">
            <span class="editors-pick-badge"><i class="fa fa-crown"></i> Editor's Pick</span>
            <span class="most-liked-indicator"><i class="fa fa-heart"></i> ${post.likes || 0} likes</span>
            <div class="img-icon-wrap"><i class="fa ${icon}"></i></div>
        </div>
        <div class="featured-body">
            <div class="article-meta">
                <span class="tag">${escapeHtml(post.category)}</span>
                <span><i class="fa fa-clock"></i> ${post.read_time}</span>
                <span><i class="fa fa-eye"></i> ${post.views || 0} views</span>
                <span><i class="fa fa-heart" style="color: #e05a2b;"></i> ${post.likes || 0} likes</span>
            </div>
            <h2 class="featured-title">
                <a href="post.php?id=${post.id}" style="color: inherit; text-decoration: none;">
                    ${escapeHtml(post.title)}
                </a>
            </h2>
            <p class="featured-excerpt">${escapeHtml(post.excerpt)}</p>
            <div class="author-strip">
                <div class="author-avatar av-orange clickable-avatar" onclick="openWriterProfile(null, '${escapeHtml(post.author_name)}')">${escapeHtml(post.author_avatar)}</div>
                <div>
                    <div class="author-name clickable-name" onclick="openWriterProfile(null, '${escapeHtml(post.author_name)}')">${escapeHtml(post.author_name)}</div>
                    <div class="author-date">${post.created_at}</div>
                </div>
                <div style="margin-left: auto; font-size: 0.8rem; color: #718096;">
                    <i class="fa fa-comment"></i> ${post.comments_count || 0} comments
                </div>
            </div>
        </div>
    `;
}

// ============================================
// DISPLAY POSTS FUNCTION
// ============================================
function displayPosts(posts) {
    const grid = document.getElementById('postsGrid');
    grid.innerHTML = '';
    
    posts.forEach((post, index) => {
        let bgClass = 'ci-blue';
        let icon = 'fa-newspaper';
        
        if (post.category === 'tech') { bgClass = 'ci-blue'; icon = 'fa-laptop-code'; }
        else if (post.category === 'lifestyle') { bgClass = 'ci-green'; icon = 'fa-heart'; }
        else if (post.category === 'health') { bgClass = 'ci-olive'; icon = 'fa-leaf'; }
        else if (post.category === 'travel') { bgClass = 'ci-teal'; icon = 'fa-plane'; }
        else if (post.category === 'business') { bgClass = 'ci-navy'; icon = 'fa-briefcase'; }
        else if (post.category === 'food') { bgClass = 'ci-rust'; icon = 'fa-utensils'; }
        
        const avatarClass = ['av-orange', 'av-blue', 'av-green', 'av-teal'][index % 4];
        
        // Check if this is a high-liked post (for visual indicator)
        const isHighLiked = (post.likes || 0) >= 10;
        
        grid.innerHTML += `
            <article class="post-card">
                <div class="card-image ${bgClass}" style="position: relative;">
                    ${isHighLiked ? '<span class="most-liked-indicator" style="top: 10px; right: 10px; font-size: 0.6rem; padding: 3px 8px;"><i class="fa fa-heart"></i> Popular</span>' : ''}
                    <i class="fa ${icon}"></i>
                    <span class="read-badge">${post.read_time || '3 min'}</span>
                </div>
                <div class="card-body">
                    <div class="article-meta">
                        <span class="tag">${escapeHtml(post.category)}</span>
                        <span><i class="fa fa-calendar"></i> ${post.created_at}</span>
                    </div>
                    <h3 class="card-title">
                        <a href="post.php?id=${post.id}" style="color: inherit; text-decoration: none;">
                            ${escapeHtml(post.title)}
                        </a>
                    </h3>
                    <p class="card-excerpt">${escapeHtml(post.excerpt)}</p>
                    <div class="card-footer">
                        <div class="mini-author">
                            <div class="mini-avatar ${avatarClass} clickable-avatar" onclick="openWriterProfile(null, '${escapeHtml(post.author_name)}')">${escapeHtml(post.author_avatar || 'WR')}</div>
                            <span class="clickable-name" onclick="openWriterProfile(null, '${escapeHtml(post.author_name)}')">${escapeHtml(post.author_name)}</span>
                        </div>
                        <div class="card-stats">
                            <span><i class="fa fa-thumbs-up"></i> ${post.likes || 0}</span>
                            <span><i class="fa fa-comment"></i> ${post.comments_count || 0}</span>
                            <span><i class="fa fa-eye"></i> ${post.views || 0}</span>
                        </div>
                    </div>
                </div>
            </article>
        `;
    });
}

// ============================================
// STATS FUNCTIONS
// ============================================
async function loadStats() {
    try {
        const response = await fetch('../backend/api/get-analytics.php');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('statWriters').innerHTML = data.stats.total_writers || 1;
            document.getElementById('statArticles').innerHTML = data.stats.total_posts || 0;
            document.getElementById('statReaders').innerHTML = formatNumber(data.stats.total_views || 0);
            document.getElementById('newWritersCount').innerHTML = formatNumber(data.new_writers_this_week || 2400);
            document.getElementById('trendingTopics').innerHTML = data.top_categories ? data.top_categories.slice(0,3).join(', ') : 'Tech, Travel, Food';
        }
    } catch (error) {
        console.error('Error loading stats:', error);
        document.getElementById('statWriters').innerHTML = '5';
        document.getElementById('statArticles').innerHTML = '16';
        document.getElementById('statReaders').innerHTML = '1.2K';
        document.getElementById('newWritersCount').innerHTML = '2,400';
        document.getElementById('trendingTopics').innerHTML = 'Tech, Travel, Food';
    }
}

// ============================================
// LOAD POSTS FUNCTION
// ============================================
async function loadPosts() {
    if (postsLoaded) return;
    
    const grid = document.getElementById('postsGrid');
    if (!grid) return;
    
    grid.innerHTML = '<div class="loading">📡 Loading articles...</div>';
    
    try {
        const response = await fetch('../backend/api/get-posts.php');
        const data = await response.json();
        
        if (data.success && data.posts && data.posts.length > 0) {
            allPosts = data.posts;
            document.getElementById('statArticles').innerHTML = data.total || data.posts.length;
            
            // Display all posts
            displayPosts(allPosts);
            
            // Get and display Editor's Pick (Most Liked Post)
            const mostLikedPost = getMostLikedPost(allPosts);
            displayEditorsPick(mostLikedPost);
            
            postsLoaded = true;
        } else {
            grid.innerHTML = '<div class="no-posts">✨ No articles yet. <a href="write-new.php">Write your first post!</a></div>';
            displayEditorsPick(null);
        }
    } catch (error) {
        console.error('Error:', error);
        grid.innerHTML = `<div class="error-message">Error: ${error.message}<br>Check PHP server: php -S localhost:8000</div>`;
    }
}

// ============================================
// CATEGORY FILTER
// ============================================
document.querySelectorAll('.cat-btn').forEach(btn => {
    btn.addEventListener('click', async function(e) {
        e.preventDefault();
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const category = this.dataset.filter;
        const grid = document.getElementById('postsGrid');
        grid.innerHTML = '<div class="loading">📡 Filtering...</div>';
        
        try {
            const url = category === 'all' ? '../backend/api/get-posts.php' : `../backend/api/get-posts.php?category=${category}`;
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.success && data.posts) {
                displayPosts(data.posts);
                
                // Also update Editor's Pick based on filtered posts
                const mostLikedInCategory = getMostLikedPost(data.posts);
                if (mostLikedInCategory) {
                    displayEditorsPick(mostLikedInCategory);
                }
            } else {
                grid.innerHTML = '<div class="no-posts">✨ No articles found in this category.</div>';
            }
        } catch (error) {
            grid.innerHTML = '<div class="error-message">Error filtering</div>';
        }
    });
});

// ============================================
// SESSION & AUTHENTICATION
// ============================================
async function checkSession() {
    try {
        const response = await fetch('../backend/api/check-session.php');
        const data = await response.json();
        
        const writerLink = document.getElementById('writerSignupLink');
        const loginLink = document.getElementById('loginLink');
        const logoutLink = document.getElementById('logoutLink');
        
        if (data.logged_in) {
            if (writerLink) writerLink.querySelector('a').textContent = 'Dashboard';
            if (loginLink) loginLink.style.display = 'none';
            if (logoutLink) logoutLink.style.display = 'block';
        } else {
            if (writerLink) writerLink.querySelector('a').textContent = 'Writer Signup';
            if (loginLink) loginLink.style.display = 'block';
            if (logoutLink) logoutLink.style.display = 'none';
        }
    } catch (error) {
        console.error('Session check failed:', error);
    }
}

async function logout() {
    try {
        await fetch('../backend/api/logout.php');
        localStorage.removeItem('user');
        location.reload();
    } catch (error) {
        localStorage.removeItem('user');
        location.reload();
    }
}

// ============================================
// MODAL EVENT LISTENERS
// ============================================
document.getElementById('writerModal').addEventListener('click', function(e) {
    if (e.target === this) closeWriterModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('writerModal').classList.contains('active')) {
        closeWriterModal();
    }
});

// ============================================
// INITIALIZATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    loadStats();
    loadPosts();
    checkSession();
});

window.addEventListener('scroll', function() {
    const btn = document.getElementById('backTop');
    if (btn) {
        if (window.scrollY > 300) btn.classList.add('show');
        else btn.classList.remove('show');
    }
});
// ============================================
// GUEST WRITER MODAL FUNCTIONS
// ============================================
let guestSelectedCategory = 'tech';
let guestSelectedImage = null;

function openGuestModal() {
    document.getElementById('guestModal').classList.add('active');
    // Reset form
    document.getElementById('guestName').value = '';
    document.getElementById('guestEmail').value = '';
    document.getElementById('guestTitle').value = '';
    document.getElementById('guestContent').value = '';
    document.getElementById('guestTags').value = '';
    guestSelectedImage = null;
    document.getElementById('guestImagePreview').style.display = 'none';
    document.getElementById('guestImageUpload').style.display = 'block';
    
    // Reset category selection
    document.querySelectorAll('.guest-cat-option').forEach(opt => opt.classList.remove('selected'));
    document.querySelector('.guest-cat-option[data-cat="tech"]').classList.add('selected');
    guestSelectedCategory = 'tech';
}

function closeGuestModal() {
    document.getElementById('guestModal').classList.remove('active');
}

// Guest category selection
document.querySelectorAll('.guest-cat-option').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.guest-cat-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
        guestSelectedCategory = this.dataset.cat;
    });
});

// Guest image upload
const guestImageUpload = document.getElementById('guestImageUpload');
const guestImageInput = document.getElementById('guestImageInput');
const guestImagePreview = document.getElementById('guestImagePreview');
const guestPreviewImg = document.getElementById('guestPreviewImg');

guestImageUpload.addEventListener('click', () => guestImageInput.click());

guestImageInput.addEventListener('change', (e) => {
    if (e.target.files[0]) {
        const file = e.target.files[0];
        if (file.size > 5 * 1024 * 1024) {
            showToast('Image must be less than 5MB', true);
            return;
        }
        const reader = new FileReader();
        reader.onload = function(event) {
            guestSelectedImage = event.target.result;
            guestPreviewImg.src = guestSelectedImage;
            guestImagePreview.style.display = 'block';
            guestImageUpload.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

function removeGuestImage() {
    guestSelectedImage = null;
    guestImagePreview.style.display = 'none';
    guestImageUpload.style.display = 'block';
    guestImageInput.value = '';
    guestPreviewImg.src = '';
}

// Guest post submission
document.getElementById('guestPostForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const title = document.getElementById('guestTitle').value.trim();
    const content = document.getElementById('guestContent').value.trim();
    const tags = document.getElementById('guestTags').value.trim();
    const guestName = document.getElementById('guestName').value.trim();
    const guestEmail = document.getElementById('guestEmail').value.trim();
    
    if (!title) {
        showToast('Please enter a title', true);
        return;
    }
    if (!content) {
        showToast('Please write your story', true);
        return;
    }
    
    const submitBtn = document.getElementById('guestSubmitBtn');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    submitBtn.disabled = true;
    
    const postData = {
        title: title,
        content: content,
        category: guestSelectedCategory,
        tags: tags,
        image_url: guestSelectedImage || null,
        guest_name: guestName || null,
        email: guestEmail || null
    };
    
    try {
        const response = await fetch('../backend/api/create-guest-post.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(postData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('🎉 Your story has been submitted for review! It will appear after admin approval.');
            closeGuestModal();
            // Clear form
            document.getElementById('guestTitle').value = '';
            document.getElementById('guestContent').value = '';
            document.getElementById('guestTags').value = '';
            removeGuestImage();
        } else {
            showToast(data.message || 'Failed to submit', true);
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Connection error. Please try again.', true);
    } finally {
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit for Review';
        submitBtn.disabled = false;
    }
});

// Close modal on outside click
document.getElementById('guestModal').addEventListener('click', function(e) {
    if (e.target === this) closeGuestModal();
}); 
</script>
</body>
</html>