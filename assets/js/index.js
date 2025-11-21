
// Cache DOM elements
const navItems = document.querySelectorAll('.nav-item.has-dropdown > a');
const langBtn = document.querySelector('.language-select .btn');
const langSelect = document.querySelector('.language-select');
const anchorLinks = document.querySelectorAll('a[href^="#"]');

document.addEventListener('DOMContentLoaded', function() {
  // Navigation Dropdowns - use event delegation
  document.addEventListener('click', function(e) {
    if (e.target.matches('.nav-item.has-dropdown > a')) {
      e.preventDefault();
      const parent = e.target.parentElement;
      const open = parent.classList.contains('open');
      document.querySelectorAll('.nav-item.has-dropdown.open').forEach(function(item) {
        item.classList.remove('open');
      });
      if (!open) parent.classList.add('open');
    }
  });

  // Language Dropdown
  if (langBtn && langSelect) {
    langBtn.addEventListener('click', function(e) {
      e.preventDefault();
      langSelect.classList.toggle('open');
    });
  }

  // Close dropdowns when clicking outside
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.has-dropdown')) {
      document.querySelectorAll('.has-dropdown.open').forEach(function(item) {
        item.classList.remove('open');
      });
    }
  });

  // Smooth scrolling for anchor links
  anchorLinks.forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href !== '#' && href !== '#de' && href !== '#en') {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });
});
