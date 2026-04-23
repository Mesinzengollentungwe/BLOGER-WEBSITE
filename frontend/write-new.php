<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write New Story - BlogNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Source Sans 3', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* Main Container */
        .write-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 40px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-5px);
        }

        /* Card Styles */
        .card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        h1 {
            font-family: 'Merriweather', serif;
            font-size: 2rem;
            margin-bottom: 10px;
            color: #1a202c;
        }

        h1 span {
            color: #e05a2b;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        /* User Info Bar */
        .user-info {
            background: #f7f8fa;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border: 1px solid #e2e8f0;
        }

        .user-info span i {
            color: #e05a2b;
            margin-right: 8px;
        }

        .user-info strong {
            color: #e05a2b;
        }

        .login-status {
            font-size: 0.8rem;
        }

        .login-status a {
            color: #e05a2b;
            text-decoration: none;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2d3748;
        }

        .form-group label i {
            color: #e05a2b;
            margin-right: 8px;
        }

        .required {
            color: #e53e3e;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #e05a2b;
            box-shadow: 0 0 0 3px rgba(224, 90, 43, 0.1);
        }

        textarea {
            min-height: 250px;
            resize: vertical;
        }

        /* Category Grid */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .cat-option {
            padding: 12px;
            text-align: center;
            background: #f7f8fa;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
        }

        .cat-option:hover {
            border-color: #e05a2b;
            background: #fff5ed;
        }

        .cat-option.selected {
            background: #e05a2b;
            color: white;
            border-color: #e05a2b;
        }

        .cat-option i {
            margin-right: 6px;
        }

        /* Custom Category Input */
        .custom-category-container {
            display: none;
            margin-top: 15px;
        }

        .custom-category-container.active {
            display: block;
        }

        .custom-category-input {
            display: flex;
            gap: 10px;
        }

        .custom-category-input input {
            flex: 1;
        }

        .btn-add-category {
            background: #e05a2b;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-add-category:hover {
            background: #c44a1f;
        }

        /* Image Upload Area */
        .image-upload-area {
            border: 2px dashed #e2e8f0;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #f7f8fa;
        }

        .image-upload-area:hover {
            border-color: #e05a2b;
            background: #fff5ed;
        }

        .image-upload-area.dragover {
            border-color: #e05a2b;
            background: #fff5ed;
        }

        .upload-icon {
            font-size: 48px;
            color: #e05a2b;
            margin-bottom: 15px;
        }

        .upload-text {
            color: #718096;
            font-size: 0.95rem;
        }

        .upload-hint {
            color: #a0aec0;
            font-size: 0.75rem;
            margin-top: 8px;
        }

        .image-preview {
            margin-top: 15px;
            position: relative;
            display: inline-block;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 250px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .remove-image {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #e53e3e;
            color: white;
            border: none;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .remove-image:hover {
            transform: scale(1.1);
        }

        /* Publish Button */
        .btn-publish {
            background: #e05a2b;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-publish:hover {
            background: #c44a1f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(224, 90, 43, 0.3);
        }

        .btn-publish:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Modal Popup */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 450px;
            width: 90%;
            padding: 30px;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            font-family: 'Merriweather', serif;
            font-size: 1.3rem;
            color: #1a202c;
        }

        .modal-close {
            font-size: 1.5rem;
            cursor: pointer;
            color: #718096;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: #e05a2b;
        }

        .modal-body {
            margin-bottom: 25px;
        }

        .modal-body label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2d3748;
        }

        .modal-body input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
        }

        .modal-body input:focus {
            outline: none;
            border-color: #e05a2b;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-modal-confirm {
            flex: 1;
            background: #e05a2b;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-modal-confirm:hover {
            background: #c44a1f;
        }

        .btn-modal-cancel {
            flex: 1;
            background: #e2e8f0;
            color: #4a5568;
            border: none;
            padding: 12px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-modal-cancel:hover {
            background: #cbd5e0;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: #1a202c;
            color: white;
            padding: 14px 28px;
            border-radius: 50px;
            display: none;
            z-index: 1000;
            animation: fadeInUp 0.3s ease;
            font-size: 0.9rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .toast i {
            margin-right: 8px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .card {
                padding: 25px;
            }
            
            body {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="write-container">
        <a href="dashboard.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>

        <div class="card">
            <h1>Write Your <span>Story</span></h1>
            <p class="subtitle">Share your voice with the world</p>
            
            <!-- User Info -->
            <div class="user-info" id="userInfo">
                <span>
                    <i class="fas fa-user-circle"></i> 
                    Writing as: <strong id="authorName">Loading...</strong>
                </span>
                <span class="login-status" id="loginStatus"></span>
            </div>

            <!-- Title -->
            <div class="form-group">
                <label><i class="fas fa-heading"></i> Title <span class="required">*</span></label>
                <input type="text" id="title" placeholder="Enter a catchy title..." autocomplete="off">
            </div>

            <!-- Featured Image -->
            <div class="form-group">
                <label><i class="fas fa-image"></i> Featured Image (Optional)</label>
                <div class="image-upload-area" id="imageUploadArea">
                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                    <div class="upload-text">Click or drag & drop an image</div>
                    <div class="upload-hint">Supports JPG, PNG, GIF (Max 5MB)</div>
                    <input type="file" id="imageInput" accept="image/*" style="display: none;">
                </div>
                <div class="image-preview" id="imagePreview" style="display: none;">
                    <img id="previewImg" src="">
                    <button type="button" class="remove-image" onclick="removeImage()">×</button>
                </div>
            </div>

            <!-- Category -->
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Category <span class="required">*</span></label>
                <div class="category-grid" id="categoryGrid">
                    <div class="cat-option" data-cat="tech"><i class="fas fa-laptop-code"></i> Technology</div>
                    <div class="cat-option" data-cat="lifestyle"><i class="fas fa-heart"></i> Lifestyle</div>
                    <div class="cat-option" data-cat="health"><i class="fas fa-leaf"></i> Health</div>
                    <div class="cat-option" data-cat="travel"><i class="fas fa-plane"></i> Travel</div>
                    <div class="cat-option" data-cat="business"><i class="fas fa-briefcase"></i> Business</div>
                    <div class="cat-option" data-cat="food"><i class="fas fa-utensils"></i> Food</div>
                    <div class="cat-option" data-cat="other"><i class="fas fa-plus-circle"></i> Other</div>
                </div>
                <div class="custom-category-container" id="customCategoryContainer">
                    <div class="custom-category-input">
                        <input type="text" id="customCategory" placeholder="Enter your custom category...">
                        <button class="btn-add-category" onclick="addCustomCategory()">Add</button>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Content <span class="required">*</span></label>
                <textarea id="content" placeholder="Write your amazing story here..."></textarea>
            </div>

            <!-- Tags -->
            <div class="form-group">
                <label><i class="fas fa-tags"></i> Tags (Optional)</label>
                <input type="text" id="tags" placeholder="writing, creativity, inspiration (comma separated)">
            </div>

            <!-- Publish Button -->
            <button class="btn-publish" id="publishBtn">
                <i class="fas fa-paper-plane"></i> Publish Article
            </button>
        </div>
    </div>

    <!-- Custom Category Modal Popup -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus-circle"></i> Add Custom Category</h3>
                <span class="modal-close" onclick="closeCategoryModal()">&times;</span>
            </div>
            <div class="modal-body">
                <label>Category Name</label>
                <input type="text" id="modalCategoryInput" placeholder="e.g., Photography, Gaming, Art, etc.">
            </div>
            <div class="modal-buttons">
                <button class="btn-modal-confirm" onclick="confirmCustomCategory()">Add Category</button>
                <button class="btn-modal-cancel" onclick="closeCategoryModal()">Cancel</button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i> <span id="toastMsg">Success!</span>
    </div>

    <script>
        // ============================================
        // GLOBAL VARIABLES
        // ============================================
        let currentUser = null;
        let selectedCategory = 'tech';
        let selectedImage = null;
        let customCategories = JSON.parse(localStorage.getItem('customCategories') || '[]');

        // ============================================
        // GET CURRENT USER
        // ============================================
        async function getCurrentUser() {
            try {
                const userStr = localStorage.getItem('user');
                if (userStr) {
                    currentUser = JSON.parse(userStr);
                    updateUserDisplay();
                    console.log('User loaded from localStorage:', currentUser.name);
                    return;
                }
                
                const response = await fetch('../backend/api/check-session.php');
                const data = await response.json();
                
                if (data.logged_in) {
                    currentUser = data.user;
                    localStorage.setItem('user', JSON.stringify(currentUser));
                    updateUserDisplay();
                    console.log('User loaded from session:', currentUser.name);
                } else {
                    document.getElementById('authorName').innerHTML = 'Guest Writer';
                    document.getElementById('loginStatus').innerHTML = '<a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>';
                }
            } catch(e) {
                console.error('Error getting user:', e);
                document.getElementById('authorName').innerHTML = 'Guest Writer';
                document.getElementById('loginStatus').innerHTML = '<a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>';
            }
        }

        function updateUserDisplay() {
            if (currentUser) {
                document.getElementById('authorName').innerHTML = currentUser.name;
                document.getElementById('loginStatus').innerHTML = '<i class="fas fa-check-circle" style="color: green;"></i> Logged in';
            }
        }

        // ============================================
        // CATEGORY HANDLING
        // ============================================
        function loadCustomCategories() {
            const customContainer = document.getElementById('customCategoryContainer');
            // Clear existing custom category buttons
            const existingCustom = document.querySelectorAll('.cat-option.custom');
            existingCustom.forEach(btn => btn.remove());
            
            // Add custom categories to grid
            customCategories.forEach((cat, index) => {
                const catOption = document.createElement('div');
                catOption.className = 'cat-option custom';
                catOption.setAttribute('data-cat', cat.toLowerCase().replace(/\s/g, '_'));
                catOption.setAttribute('data-custom', 'true');
                catOption.setAttribute('data-original-name', cat);
                catOption.innerHTML = `<i class="fas fa-tag"></i> ${escapeHtml(cat)}`;
                catOption.onclick = () => selectCategory(catOption);
                document.getElementById('categoryGrid').appendChild(catOption);
            });
        }

        function selectCategory(element) {
            // Remove selected class from all categories
            document.querySelectorAll('.cat-option').forEach(opt => opt.classList.remove('selected'));
            element.classList.add('selected');
            
            // Get category value
            if (element.getAttribute('data-custom') === 'true') {
                selectedCategory = element.getAttribute('data-original-name');
            } else {
                selectedCategory = element.getAttribute('data-cat');
            }
            
            console.log('Category selected:', selectedCategory);
            
            // Hide custom category container if showing
            document.getElementById('customCategoryContainer').classList.remove('active');
        }

        function openCategoryModal() {
            document.getElementById('categoryModal').classList.add('active');
            document.getElementById('modalCategoryInput').value = '';
            document.getElementById('modalCategoryInput').focus();
        }

        function closeCategoryModal() {
            document.getElementById('categoryModal').classList.remove('active');
        }

        function confirmCustomCategory() {
            const newCategory = document.getElementById('modalCategoryInput').value.trim();
            
            if (!newCategory) {
                showToast('Please enter a category name', true);
                return;
            }
            
            if (newCategory.length < 2) {
                showToast('Category name must be at least 2 characters', true);
                return;
            }
            
            // Check if category already exists
            const existingCategories = [...document.querySelectorAll('.cat-option')].map(opt => 
                opt.getAttribute('data-custom') === 'true' ? opt.getAttribute('data-original-name') : opt.getAttribute('data-cat')
            );
            
            if (existingCategories.includes(newCategory.toLowerCase())) {
                showToast('Category already exists', true);
                return;
            }
            
            // Add to custom categories
            customCategories.push(newCategory);
            localStorage.setItem('customCategories', JSON.stringify(customCategories));
            
            // Reload categories
            loadCustomCategories();
            
            // Select the new category
            const newCatElement = document.querySelector(`.cat-option[data-original-name="${newCategory}"]`);
            if (newCatElement) {
                selectCategory(newCatElement);
            }
            
            closeCategoryModal();
            showToast(`Category "${newCategory}" added!`);
        }

        function addCustomCategory() {
            openCategoryModal();
        }

        // ============================================
        // IMAGE UPLOAD HANDLING
        // ============================================
        const uploadArea = document.getElementById('imageUploadArea');
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');

        uploadArea.addEventListener('click', () => imageInput.click());

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                handleImageFile(file);
            } else {
                showToast('Please drop an image file', true);
            }
        });

        imageInput.addEventListener('change', (e) => {
            if (e.target.files[0]) {
                handleImageFile(e.target.files[0]);
            }
        });

        function handleImageFile(file) {
            if (file.size > 5 * 1024 * 1024) {
                showToast('Image must be less than 5MB', true);
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(event) {
                selectedImage = event.target.result;
                previewImg.src = selectedImage;
                imagePreview.style.display = 'inline-block';
                uploadArea.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        function removeImage() {
            selectedImage = null;
            imagePreview.style.display = 'none';
            uploadArea.style.display = 'block';
            imageInput.value = '';
            previewImg.src = '';
        }

        // ============================================
        // CATEGORY SELECTION EVENT LISTENERS
        // ============================================
        document.querySelectorAll('.cat-option').forEach(opt => {
            opt.addEventListener('click', function() {
                if (this.getAttribute('data-cat') === 'other') {
                    openCategoryModal();
                } else {
                    selectCategory(this);
                }
            });
        });

        // Set default selected category
        document.querySelector('.cat-option[data-cat="tech"]').classList.add('selected');

        // Load custom categories on page load
        loadCustomCategories();

        // ============================================
        // TOAST NOTIFICATION
        // ============================================
        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMsg');
            toastMsg.innerHTML = message;
            toast.style.background = isError ? '#e53e3e' : '#1a202c';
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // ============================================
        // LOGOUT FUNCTION
        // ============================================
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

        // ============================================
        // PUBLISH POST
        // ============================================
        document.getElementById('publishBtn').addEventListener('click', async function() {
            const title = document.getElementById('title').value.trim();
            const content = document.getElementById('content').value.trim();
            const tags = document.getElementById('tags').value.trim();

            if (!title) {
                showToast('Please enter a title', true);
                return;
            }
            if (!content) {
                showToast('Please write your story', true);
                return;
            }

            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publishing...';
            btn.disabled = true;

            let currentUserData = null;
            try {
                const userStr = localStorage.getItem('user');
                if (userStr) {
                    currentUserData = JSON.parse(userStr);
                }
            } catch(e) {}
            
            const postData = {
                title: title,
                content: content,
                category: selectedCategory,
                tags: tags,
                status: 'pending',
                image_url: selectedImage || null
            };
            
            if (currentUserData && currentUserData.name) {
                postData.author_name = currentUserData.name;
                postData.author_avatar = currentUserData.avatar;
                console.log('Publishing as:', currentUserData.name);
                console.log('Category:', selectedCategory);
            }

            try {
                const response = await fetch('../backend/api/create-post.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify(postData)
                });

                const data = await response.json();
                console.log('Server response:', data);
                
                if (data.success) {
                    showToast(`🎉 Article submitted! Category: ${selectedCategory}. It will appear after admin approval.`);
                    
                    document.getElementById('title').value = '';
                    document.getElementById('content').value = '';
                    document.getElementById('tags').value = '';
                    removeImage();
                    
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 2000);
                } else {
                    showToast(data.message || 'Failed to publish. Please try again.', true);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Publish error:', error);
                showToast('Cannot connect to server. Make sure backend is running.', true);
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });

        // ============================================
        // ESCAPE HTML
        // ============================================
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // ============================================
        // CLOSE MODAL ON OUTSIDE CLICK
        // ============================================
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCategoryModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('categoryModal').classList.contains('active')) {
                closeCategoryModal();
            }
        });

        // ============================================
        // INITIALIZE
        // ============================================
        getCurrentUser();
    </script>
</body>
</html>