<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .contact-container {
            max-width: 1200px;
            margin: 100px auto 60px;
            padding: 0 20px;
        }
        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
        }
        .contact-info h2 {
            font-family: 'Merriweather', serif;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        .contact-info p {
            margin-bottom: 30px;
            line-height: 1.6;
            opacity: 0.9;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        .info-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .info-text h4 {
            margin-bottom: 5px;
            font-size: 1rem;
        }
        .info-text p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.8;
        }
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            color: white;
            text-decoration: none;
        }
        .social-link:hover {
            background: #e05a2b;
            transform: translateY(-3px);
        }
        .contact-form {
            padding: 40px;
        }
        .contact-form h2 {
            font-family: 'Merriweather', serif;
            font-size: 1.8rem;
            color: #1a202c;
            margin-bottom: 10px;
        }
        .contact-form > p {
            color: #718096;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2d3748;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e05a2b;
        }
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #e05a2b;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-submit:hover {
            background: #c44a1f;
            transform: translateY(-2px);
        }
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }
        .alert.success {
            background: #c6f6d5;
            color: #22543d;
            display: block;
        }
        .alert.error {
            background: #fed7d7;
            color: #742a2a;
            display: block;
        }
        .required {
            color: #e53e3e;
        }
        @media (max-width: 768px) {
            .contact-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<nav id="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></a>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#posts">Articles</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
            <li id="writeLink"><a href="dashboard.php" class="btn-nav">Dashboard</a></li>
            <li id="dashboardLink" style="display:none;"><a href="dashboard.php">Dashboard</a></li>
            <li id="logoutLink" style="display:none;"><a href="#" onclick="logout()">Logout</a></li>
        </ul>
        <button class="hamburger" id="hamburger" onclick="toggleMenu()"><i class="fa fa-bars" id="menuIcon"></i></button>
    </div>
</nav>

<section class="contact-container">
    <div class="contact-wrapper">
        <div class="contact-info">
            <h2><i class="fa fa-envelope"></i> Get in Touch</h2>
            <p>Have questions, concerns, or feedback? We'd love to hear from you. Fill out the form and our team will get back to you within 24-48 hours.</p>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa fa-envelope"></i></div>
                <div class="info-text">
                    <h4>Email Us</h4>
                    <p>support@blognest.com</p>
                    <p>admin@blognest.com</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa fa-clock"></i></div>
                <div class="info-text">
                    <h4>Response Time</h4>
                    <p>Monday - Friday: 9am - 6pm</p>
                    <p>Weekend: Within 48 hours</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fa fa-comments"></i></div>
                <div class="info-text">
                    <h4>Common Issues</h4>
                    <p>Account Issues • Technical Problems<br>Content Questions • Partnership Inquiries</p>
                </div>
            </div>
            
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        
        <div class="contact-form">
            <h2>Send us a <span style="color:#e05a2b">Message</span></h2>
            <p>Fill out the form below and we'll get back to you as soon as possible.</p>
            
            <div id="alertMessage" class="alert"></div>
            
            <form id="contactForm">
                <div class="form-group">
                    <label>Your Name <span class="required">*</span></label>
                    <input type="text" id="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" id="email" placeholder="your@email.com" required>
                </div>
                
                <div class="form-group">
                    <label>Subject <span class="required">*</span></label>
                    <select id="subject" required>
                        <option value="">Select a subject</option>
                        <option value="account">Account Issue</option>
                        <option value="technical">Technical Problem</option>
                        <option value="content">Content Question</option>
                        <option value="partnership">Partnership Inquiry</option>
                        <option value="report">Report Content</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Message <span class="required">*</span></label>
                    <textarea id="message" placeholder="Describe your issue or question in detail..." required></textarea>
                </div>
                
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fa fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</section>

<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <div class="footer-logo"><i class="fa fa-feather-alt"></i> Blog<span>Nest</span></div>
            <p>A welcoming space for every kind of writer.</p>
        </div>
        <div class="footer-col">
            <h5>Quick Links</h5>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#posts">Articles</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Support</h5>
            <ul>
                <li><a href="contact.php">Help Center</a></li>
                <li><a href="contact.php">Report Issue</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom"><p>&copy; 2026 BlogNest — A home for every writer</p></div>
</footer>

<button type="button" id="backTop" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"><i class="fa fa-chevron-up"></i></button>

<script>
let currentUser = null;

// Get current user
async function getCurrentUser() {
    try {
        const response = await fetch('../backend/api/check-session.php');
        const data = await response.json();
        if (data.logged_in) {
            currentUser = data.user;
            document.getElementById('name').value = currentUser.name;
            document.getElementById('email').value = currentUser.email;
            document.getElementById('name').readOnly = true;
            document.getElementById('email').readOnly = true;
        }
    } catch(e) {
        console.error('Error getting user:', e);
    }
}

// Toggle menu
function toggleMenu() {
    const navLinks = document.getElementById('navLinks');
    const menuIcon = document.getElementById('menuIcon');
    if (navLinks && menuIcon) {
        navLinks.classList.toggle('open');
        menuIcon.className = navLinks.classList.contains('open') ? 'fa fa-times' : 'fa fa-bars';
    }
}

// Show alert
function showAlert(message, type) {
    const alertDiv = document.getElementById('alertMessage');
    alertDiv.textContent = message;
    alertDiv.className = `alert ${type}`;
    setTimeout(() => {
        alertDiv.style.display = 'none';
        alertDiv.className = 'alert';
    }, 5000);
}

// Submit form
document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value.trim();
    
    // Validation
    if (!name || !email || !subject || !message) {
        showAlert('Please fill in all required fields', 'error');
        return;
    }
    
    if (!email.includes('@') || !email.includes('.')) {
        showAlert('Please enter a valid email address', 'error');
        return;
    }
    
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('../backend/api/contact.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, subject, message })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Message sent successfully! We\'ll get back to you soon.', 'success');
            document.getElementById('contactForm').reset();
            if (currentUser) {
                document.getElementById('name').value = currentUser.name;
                document.getElementById('email').value = currentUser.email;
            }
        } else {
            showAlert(data.message || 'Failed to send message. Please try again.', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Connection error. Please try again.', 'error');
    } finally {
        submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Message';
        submitBtn.disabled = false;
    }
});

// Check session for navigation
async function checkSession() {
    try {
        const response = await fetch('../backend/api/check-session.php');
        const data = await response.json();
        
        const writeLink = document.getElementById('writeLink');
        const loginLink = document.getElementById('loginLink');
        const dashboardLink = document.getElementById('dashboardLink');
        const logoutLink = document.getElementById('logoutLink');
        
        if (data.logged_in) {
            if (writeLink) writeLink.style.display = 'block';
            if (loginLink) loginLink.style.display = 'none';
            if (dashboardLink) dashboardLink.style.display = 'block';
            if (logoutLink) logoutLink.style.display = 'block';
        } else {
            if (writeLink) writeLink.style.display = 'block';
            if (loginLink) loginLink.style.display = 'block';
            if (dashboardLink) dashboardLink.style.display = 'none';
            if (logoutLink) logoutLink.style.display = 'none';
        }
    } catch(e) {}
}

async function logout() {
    await fetch('../backend/api/logout.php');
    localStorage.removeItem('user');
    location.reload();
}

// Back to top button
window.addEventListener('scroll', function() {
    const btn = document.getElementById('backTop');
    if (btn) {
        if (window.scrollY > 300) btn.classList.add('show');
        else btn.classList.remove('show');
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    getCurrentUser();
    checkSession();
});
</script>
</body>
</html>