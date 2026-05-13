// validate.js — Register form client-side validation

document.addEventListener('DOMContentLoaded', () => {

  const form = document.getElementById('register-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    const name     = form.querySelector('[name="name"]').value.trim();
    const email    = form.querySelector('[name="email"]').value.trim();
    const password = form.querySelector('[name="password"]').value;
    const confirm  = form.querySelector('[name="confirm_password"]').value;
    const goal     = form.querySelector('[name="primary_goal"]').value.trim();

    const errors = [];

    if (name.length < 2)
      errors.push('Please enter your full name (at least 2 characters).');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
      errors.push('Please enter a valid email address.');
    if (password.length < 8)
      errors.push('Password must be at least 8 characters long.');
    if (password !== confirm)
      errors.push('Passwords do not match — please re-enter.');
    if (goal.length < 10)
      errors.push('Please describe your goal in at least 10 characters.');

    if (errors.length > 0) {
      e.preventDefault();
      let errorBox = document.getElementById('client-errors');
      if (!errorBox) {
        errorBox = document.createElement('div');
        errorBox.id = 'client-errors';
        errorBox.className = 'alert alert-danger';
        form.prepend(errorBox);
      }
      errorBox.innerHTML = '<ul>' + errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
      errorBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
