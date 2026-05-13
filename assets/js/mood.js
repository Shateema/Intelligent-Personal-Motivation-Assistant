// mood.js — Mood selection, message display, and save-to-favourites logic

document.addEventListener('DOMContentLoaded', () => {

  const moodButtons   = document.querySelectorAll('.mood-btn');
  const messageBox    = document.getElementById('message-display');

  // Track current raw message (for saving)
  let currentRawMessage  = '';
  let currentMoodCategory = '';

  // ── Mood Button Click Handler ──────────────────────────────
  moodButtons.forEach(btn => {
    btn.addEventListener('click', function () {

      // Visual: deactivate all, activate clicked
      moodButtons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const selectedMood = this.dataset.mood;
      currentMoodCategory = selectedMood;

      // Show loading spinner
      messageBox.className = 'message-box filled';
      messageBox.innerHTML = `
        <div class="loading-msg">
          <div class="spinner"></div>
          <p style="margin-top:0.75rem;">Building your message...</p>
        </div>`;

      // AJAX call to message_generate.php
      fetch('message_generate.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    'mood=' + encodeURIComponent(selectedMood)
      })
      .then(r => {
        if (!r.ok) throw new Error('Network response was not ok');
        return r.json();
      })
      .then(data => {
        if (data.error) {
          showError(data.error);
          return;
        }

        currentRawMessage = data.raw_message; // plain text for DB save

        messageBox.innerHTML = `
          <div class="message-card">
            <span class="mood-tag">${escapeHtml(selectedMood)}</span>
            <blockquote class="motivation-msg">${data.message}</blockquote>
            <button id="save-btn" class="btn-save">⭐ Save to Favourites</button>
            <p class="save-feedback" id="save-feedback"></p>
          </div>`;

        // Attach save handler to newly rendered button
        document.getElementById('save-btn').addEventListener('click', saveMessage);
      })
      .catch(() => showError('Something went wrong. Please check your connection and try again.'));
    });
  });

  // ── Save Message Handler ───────────────────────────────────
  function saveMessage() {
    const saveBtn = document.getElementById('save-btn');
    const feedback = document.getElementById('save-feedback');

    if (!currentRawMessage) return;

    saveBtn.disabled   = true;
    saveBtn.textContent = '⭐ Saving...';

    fetch('save_message.php', {
      method:  'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body:    'message_content=' + encodeURIComponent(currentRawMessage)
             + '&mood_category='  + encodeURIComponent(currentMoodCategory)
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        saveBtn.textContent = '✅ Saved!';
        feedback.className  = 'save-feedback success';
        feedback.textContent = 'Added to your Favourites. ⭐';
      } else if (data.error === 'already_saved') {
        saveBtn.disabled    = false;
        saveBtn.textContent = '⭐ Save to Favourites';
        feedback.className  = 'save-feedback error';
        feedback.textContent = 'You already saved this one!';
      } else {
        saveBtn.disabled    = false;
        saveBtn.textContent = '⭐ Save to Favourites';
        feedback.className  = 'save-feedback error';
        feedback.textContent = data.error || 'Could not save. Try again.';
      }
    })
    .catch(() => {
      saveBtn.disabled    = false;
      saveBtn.textContent = '⭐ Save to Favourites';
      feedback.className  = 'save-feedback error';
      feedback.textContent = 'Network error. Please try again.';
    });
  }

  // ── Helpers ────────────────────────────────────────────────
  function showError(msg) {
    messageBox.innerHTML = `
      <div class="message-box empty">
        <p class="placeholder-text" style="color:var(--color-error);">
          ⚠️ ${escapeHtml(msg)}
        </p>
      </div>`;
  }

  function escapeHtml(str) {
    return str
      .replace(/&/g,  '&amp;')
      .replace(/</g,  '&lt;')
      .replace(/>/g,  '&gt;')
      .replace(/"/g,  '&quot;')
      .replace(/'/g,  '&#039;');
  }
});
