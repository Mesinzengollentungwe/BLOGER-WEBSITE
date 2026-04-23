document.addEventListener('DOMContentLoaded', function () {
  setupNavbarScroll();
  setupScrollAnimation();
});

var menuOpen = false;

function setupNavbarScroll() {
  var navbar = document.getElementById('navbar');

  window.addEventListener('scroll', function () {
    if (window.scrollY > 40) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    toggleBackTopButton();
  });
}

function toggleMenu() {
  var navLinks = document.getElementById('navLinks');
  var menuIcon = document.getElementById('menuIcon');

  if (menuOpen) {
    navLinks.classList.remove('open');
    menuIcon.className = 'fa fa-bars';
    document.body.style.overflow = '';
    menuOpen = false;
  } else {
    navLinks.classList.add('open');
    menuIcon.className = 'fa fa-times';
    document.body.style.overflow = 'hidden';
    menuOpen = true;
  }
}

document.addEventListener('DOMContentLoaded', function () {
  var navLinks = document.getElementById('navLinks');
  var links = navLinks.querySelectorAll('a');

  links.forEach(function (link) {
    link.addEventListener('click', function () {
      navLinks.classList.remove('open');
      var menuIcon = document.getElementById('menuIcon');
      if (menuIcon) {
        menuIcon.className = 'fa fa-bars';
      }
      document.body.style.overflow = '';
      menuOpen = false;
    });
  });
});

function filterCategory(clickedButton, category) {
  var allButtons = document.querySelectorAll('.cat-btn');
  
  allButtons.forEach(function (btn) {
    btn.classList.remove('active');
  });

  clickedButton.classList.add('active');

  var allCards = document.querySelectorAll('.post-card');

  allCards.forEach(function (card) {
    var cardCategory = card.getAttribute('data-category');

    if (category === 'all' || cardCategory === category) {
      card.style.display = 'flex';
      card.style.opacity = '0';
      card.style.transform = 'translateY(10px)';

      setTimeout(function () {
        card.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, 50);
    } else {
      card.style.display = 'none';
    }
  });
}

function toggleLike(button) {
  var countSpan = button.querySelector('span');
  var currentCount = parseInt(countSpan.textContent);

  if (button.classList.contains('liked')) {
    button.classList.remove('liked');
    countSpan.textContent = currentCount - 1;
  } else {
    button.classList.add('liked');
    countSpan.textContent = currentCount + 1;
  }
}

var loadMoreCount = 0;

function loadMore() {
  var grid = document.getElementById('postsGrid');
  var button = document.getElementById('loadMoreBtn');

  button.disabled = true;
  button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Loading...';

  var newArticles = [
    {
      category: 'tech',
      imageClass: 'ci-blue',
      icon: 'fa-robot',
      tag: 'Technology',
      date: 'Mar 18',
      readTime: '6 min',
      title: "The Beginner's Guide to AI Writing Assistants",
      excerpt: "Learning to use AI tools is the new writing skill. Here's where to start without getting lost in the jargon or hype.",
      avClass: 'av-blue',
      avInitials: 'GI',
      author: 'Grace Ibe',
      likes: 193
    },
    {
      category: 'health',
      imageClass: 'ci-olive',
      icon: 'fa-dumbbell',
      tag: 'Health',
      date: 'Mar 16',
      readTime: '5 min',
      title: '5 Free Online Courses That Can Change Your Career in 2026',
      excerpt: "Self-learning is powerful when you know where to look. These platforms cover everything from coding to creative writing.",
      avClass: 'av-olive',
      avInitials: 'JO',
      author: 'James Okafor',
      likes: 87
    },
    {
      category: 'food',
      imageClass: 'ci-rust',
      icon: 'fa-utensils',
      tag: 'Food',
      date: 'Mar 14',
      readTime: '4 min',
      title: '30-Minute Jollof Rice That Tastes Like It Cooked All Day',
      excerpt: "Quick doesn't have to mean bland. This streamlined method keeps all the smoky depth and rich flavour of the classic dish.",
      avClass: 'av-rust',
      avInitials: 'NA',
      author: 'Nora Abara',
      likes: 401
    }
  ];

  setTimeout(function () {
    newArticles.forEach(function (article) {
      var cardHTML = '<article class="post-card" data-category="' + article.category + '">'
        + '  <div class="card-image ' + article.imageClass + '">'
        + '    <i class="fa ' + article.icon + '"></i>'
        + '    <span class="read-badge">' + article.readTime + '</span>'
        + '  </div>'
        + '  <div class="card-body">'
        + '    <div class="article-meta">'
        + '      <span class="tag">' + article.tag + '</span>'
        + '      <span><i class="fa fa-calendar"></i> ' + article.date + '</span>'
        + '    </div>'
        + '    <h3 class="card-title">' + article.title + '</h3>'
        + '    <p class="card-excerpt">' + article.excerpt + '</p>'
        + '    <div class="card-footer">'
        + '      <div class="mini-author">'
        + '        <div class="mini-avatar ' + article.avClass + '">' + article.avInitials + '</div>'
        + '        <span>' + article.author + '</span>'
        + '      </div>'
        + '      <button class="like-btn" onclick="toggleLike(this)">'
        + '        <i class="fa fa-heart"></i> <span>' + article.likes + '</span>'
        + '      </button>'
        + '    </div>'
        + '  </div>'
        + '</article>';

      var temp = document.createElement('div');
      temp.innerHTML = cardHTML;
      var newCard = temp.firstElementChild;

      newCard.style.opacity = '0';
      newCard.style.transform = 'translateY(20px)';

      grid.appendChild(newCard);

      setTimeout(function () {
        newCard.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        newCard.style.opacity = '1';
        newCard.style.transform = 'translateY(0)';
      }, 80);
    });

    loadMoreCount++;

    button.disabled = false;

    if (loadMoreCount >= 2) {
      button.innerHTML = '<i class="fa fa-check"></i> All Articles Loaded';
      button.disabled = true;
    } else {
      button.innerHTML = '<i class="fa fa-rotate-right"></i> Load More Articles';
    }
  }, 900);
}

function handleSubscribe() {
  var input = document.getElementById('emailInput');
  var button = input.nextElementSibling;
  var email = input.value.trim();

  if (email === '' || !email.includes('@') || !email.includes('.')) {
    input.style.outline = '2px solid #fc8181';
    input.placeholder = 'Please enter a valid email address!';
    input.value = '';

    setTimeout(function () {
      input.style.outline = 'none';
      input.placeholder = 'Enter your email address...';
    }, 2500);

    return;
  }

  button.innerHTML = '<i class="fa fa-check"></i> Subscribed!';
  button.style.backgroundColor = '#276749';
  input.value = '';
  input.placeholder = 'Thank you! Check your inbox.';

  setTimeout(function () {
    button.innerHTML = '<i class="fa fa-paper-plane"></i> Subscribe';
    button.style.backgroundColor = '';
    input.placeholder = 'Enter your email address...';
  }, 4000);
}

function toggleFollow(button) {
  if (button.classList.contains('following')) {
    button.classList.remove('following');
    button.innerHTML = '<i class="fa fa-plus"></i> Follow';
  } else {
    button.classList.add('following');
    button.innerHTML = '<i class="fa fa-check"></i> Following';
  }
}

function setupScrollAnimation() {
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.08
  });

  var cards = document.querySelectorAll('.post-card, .step-card, .writer-card');

  cards.forEach(function (card) {
    observer.observe(card);
  });
}

function toggleBackTopButton() {
  var button = document.getElementById('backTop');

  if (window.scrollY > 300) {
    button.classList.add('show');
  } else {
    button.classList.remove('show');
  }
}