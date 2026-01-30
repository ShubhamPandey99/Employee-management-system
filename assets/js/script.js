// Delete Modal Handler
document.addEventListener('DOMContentLoaded', function () {
  var deleteModal = document.getElementById('deleteModal');
  if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var id = button.getAttribute('data-id');
      var name = button.getAttribute('data-name') || '';
      var input = document.getElementById('deleteUserId');
      var body = document.getElementById('deleteModalBody');
      if (input) input.value = id;
      if (body) body.textContent = 'Are you sure you want to delete "' + name + '"? This action cannot be undone.';
    });
  }

  // Smooth animations for page load
  const cards = document.querySelectorAll('.card, .user-card');
  cards.forEach((card, index) => {
    card.style.animation = 'fadeIn 0.3s ease-out ' + (index * 0.05) + 's both';
  });

  // Add form validation feedback
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      const requiredFields = form.querySelectorAll('[required]');
      let isValid = true;

      requiredFields.forEach(field => {
        if (!field.value.trim()) {
          field.classList.add('is-invalid');
          isValid = false;
        } else {
          field.classList.remove('is-invalid');
        }
      });

      if (!isValid) {
        e.preventDefault();
      }
    });

    // Remove validation feedback on input
    form.querySelectorAll('input, textarea, select').forEach(field => {
      field.addEventListener('input', function() {
        if (this.value.trim()) {
          this.classList.remove('is-invalid');
        }
      });
    });
  });

  // Add tooltips for action buttons
  const tooltips = document.querySelectorAll('[title]');
  tooltips.forEach(element => {
    if (element.classList.contains('btn')) {
      new bootstrap.Tooltip(element);
    }
  });

  // Make email links more interactive
  const emailLinks = document.querySelectorAll('a[href^="mailto:"]');
  emailLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      console.log('Email clicked: ' + this.href);
    });
  });

  // Responsive table behavior
  const table = document.querySelector('.table');
  if (table && window.innerWidth <= 991) {
    // Mobile optimizations
    console.log('Mobile view detected');
  }

  // Add keyboard shortcuts
  document.addEventListener('keydown', function(e) {
    // Alt + N for new user (when not in form)
    if (e.altKey && e.key === 'n') {
      if (!document.querySelector('form')) {
        window.location.href = 'create.php';
      }
    }
    // Escape to go back
    if (e.key === 'Escape') {
      const backButton = document.querySelector('a[href="index.php"]');
      if (backButton && document.querySelector('form')) {
        window.location.href = 'index.php';
      }
    }
  });
});

// Confirm Delete function (fallback)
function confirmDelete() {
  return confirm('Are you sure you want to delete this user? This action cannot be undone.');
}
