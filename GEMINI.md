# GEMINI.md — Intelligent Personal Motivation Assistant
## Complete Build Specification for Gemini CLI

---

## 🎯 PROJECT IDENTITY

**Project Name:** Intelligent Personal Motivation Assistant  
**Stack:** PHP 8 · MySQL 8 · HTML5 · CSS3 · Vanilla JavaScript (AJAX/Fetch API) · Bootstrap 5  
**Server:** Apache via XAMPP (local) → any standard LAMP host (production)  
**Database Name:** `motivation_db`  
**Root Folder:** `intelligent-motivation-assistant/`

---

## 🧠 THE SOUL OF THIS SYSTEM — READ THIS FIRST

Before writing a single line of code, understand what this system **feels like** to the person using it.

A student named **Amina** has been studying for 6 hours. It is 11 PM. She is exhausted, her notes are blurred, and she is seriously considering giving up on her dream of graduating with a first-class degree. She opens her laptop, navigates to this app, and clicks one button: **"Feeling Tired."**

Instantly — no page reload, no loading screen that takes 5 seconds — the following appears:

> *"Amina, rest is part of the process. Recharge, because* ***graduating with first-class honours*** *is waiting for you on the other side of this fatigue. You have already proven you are capable — tonight's exhaustion is evidence of your dedication, not your defeat."*

That message is not a random quote. It has **her name**. It has **her exact goal**. It acknowledges **her exact emotional state**. She saves it. Three weeks later, during her exam, she rereads it in her Favourites tab.

**This is what you are building.** Every design decision — the colours, the animation speed, the font weight of the message — must serve this moment. This is not a CRUD app. It is a digital companion that speaks to people in their most vulnerable moments.

---

## 📁 COMPLETE FOLDER STRUCTURE

Build **exactly** this structure. Do not add, rename, or reorganise without a reason:

```
intelligent-motivation-assistant/
│
├── index.php                    ← Public landing page (no login required)
├── register.php                 ← Registration page + handler
├── login.php                    ← Login page + handler
├── logout.php                   ← Destroys session, redirects to login
├── dashboard.php                ← Main authenticated page (mood selector + goal reminder)
├── message_generate.php         ← AJAX endpoint ONLY — returns JSON, no HTML
├── save_message.php             ← AJAX endpoint ONLY — saves favourite, returns JSON
├── favourites.php               ← Authenticated page — saved messages history
├── db_connect.php               ← MySQLi connection — included everywhere
│
├── assets/
│   ├── css/
│   │   └── style.css            ← All custom styles (imports Bootstrap via CDN)
│   └── js/
│       ├── validate.js          ← Client-side form validation only
│       └── mood.js              ← Mood button AJAX handler + save handler
│
├── sql/
│   └── motivation_db.sql        ← Complete schema + seed data (run once)
│
└── README.md                    ← Setup instructions
```

---

## 🗄️ DATABASE SPECIFICATION

### Create and seed with this **exact SQL** in `sql/motivation_db.sql`:

```sql
-- ============================================================
-- motivation_db — Complete Schema + Seed Data
-- Intelligent Personal Motivation Assistant
-- ============================================================

CREATE DATABASE IF NOT EXISTS motivation_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE motivation_db;

-- ── TABLE 1: tbl_users ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS tbl_users (
    user_id       INT(11)      NOT NULL AUTO_INCREMENT,
    name          VARCHAR(150) NOT NULL,
    email         VARCHAR(200) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    primary_goal  TEXT         NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB;

-- ── TABLE 2: tbl_mood_templates ──────────────────────────────
-- [NAME] and [GOAL] are placeholders replaced at runtime by PHP
CREATE TABLE IF NOT EXISTS tbl_mood_templates (
    template_id       INT(11)       NOT NULL AUTO_INCREMENT,
    mood_category     VARCHAR(100)  NOT NULL UNIQUE,
    mood_emoji        VARCHAR(10)   NOT NULL DEFAULT '💬',
    message_structure TEXT          NOT NULL,
    PRIMARY KEY (template_id)
) ENGINE=InnoDB;

-- ── TABLE 3: tbl_saved_messages ──────────────────────────────
CREATE TABLE IF NOT EXISTS tbl_saved_messages (
    save_id         INT(11)       NOT NULL AUTO_INCREMENT,
    user_id         INT(11)       NOT NULL,
    message_content TEXT          NOT NULL,
    mood_category   VARCHAR(100)  NOT NULL,
    saved_at        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (save_id),
    CONSTRAINT fk_saved_user
        FOREIGN KEY (user_id) REFERENCES tbl_users(user_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── SEED: Mood Templates ─────────────────────────────────────
-- These are the 6 mood categories with their message blueprints.
-- IMPORTANT: [NAME] → user's actual name, [GOAL] → user's actual goal
-- Messages must feel warm, specific, and human — not corporate.

INSERT INTO tbl_mood_templates (mood_category, mood_emoji, message_structure) VALUES

('Exam Stress', '😰',
'[NAME], I hear you — exams are one of the heaviest pressures a person can carry. But here is what I need you to remember: you have already survived every difficult day that came before this one. Take it one topic at a time, one hour at a time, because [GOAL] is not just a dream — it is a destination you are actively moving towards, right now, tonight. You are more prepared than you feel.'),

('Feeling Tired', '😴',
'[NAME], rest is not a retreat — it is a strategy. Your body is telling you something important, and you are wise enough to listen. Recharge without guilt, because [GOAL] will still be there when you wake up, and so will every ounce of strength you are rebuilding right now. Tonight''s exhaustion is tomorrow''s fuel. You are not giving up — you are refuelling.'),

('Needing Focus', '🎯',
'[NAME], the noise is loud today — but you have silenced it before. Here is the truth: you do not need to focus for the whole day. You only need the next 25 minutes. Set a timer. Close everything else. Let [GOAL] be the only thing that exists for the next 25 minutes. Momentum is built one focused block at a time. Start the clock.'),

('Self-Doubt', '🌧️',
'[NAME], doubt is not your enemy — it is proof that you care deeply about something meaningful. The fact that you are questioning yourself means [GOAL] matters to you, and things that matter are worth fighting through the uncertainty for. Every person you admire has sat exactly where you are sitting right now. They kept going. So will you.'),

('Feeling Overwhelmed', '🌊',
'[NAME], when everything feels like it is crashing at once, the instinct is to solve all of it. Resist that instinct. You do not need to reach [GOAL] today. You need to do exactly one thing — just one — that moves you forward. Write it down. Do that one thing. Then breathe. The mountain does not move all at once; it moves one step at a time. What is your one step?'),

('Lack of Motivation', '🔋',
'[NAME], motivation is a guest, not a resident — it comes and goes, and that is completely normal. Here is the secret that the most driven people know: you do not wait for motivation before you act. You act, and motivation follows. Take one small step towards [GOAL] right now. It does not have to be impressive. It just has to be real. Five minutes. Begin.');
```

---

## 🔒 `db_connect.php` — Database Connection

```php
<?php
// db_connect.php
// ── Shared database connection — require_once this in every PHP file ──

$host   = 'localhost';
$dbname = 'motivation_db';
$user   = 'root';
$pass   = '';           // Change for production

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    // Do not expose raw error in production
    error_log('DB Connection Failed: ' . $conn->connect_error);
    die(json_encode(['error' => 'Database connection failed. Please try again later.']));
}

$conn->set_charset('utf8mb4');
?>
```

---

## 🏠 `index.php` — Landing Page

**Emotional brief:** This is the first thing a stressed or demotivated person sees. It must feel calm, warm, and immediately trustworthy. No clutter. No 10-feature bullet list. Just a single, honest proposition: *"Tell us your goal. Tell us how you feel. We'll do the rest."*

**Must contain:**
- Full-width hero section with:
  - Headline: `"Your goal. Your name. Your message."` (bold, large)
  - Subheadline: `"Not a random quote. A message built for you — right now."` (lighter weight)
  - Two CTA buttons side by side: **"Get Started — Register"** (primary, filled) and **"Log In"** (secondary, outline)
- A brief "How it works" section — 3 steps with icons:
  1. 📝 **Register once** — tell us your name and your big goal
  2. 😊 **Pick your mood** — one click, no typing
  3. 💌 **Read your message** — personalised to you, instantly
- Soft footer with: `© [Year] Intelligent Motivation Assistant` and links to Register / Login
- **No login required to view this page**
- If `$_SESSION['user_id']` is already set, redirect to `dashboard.php`

---

## 📝 `register.php` — Registration Page + Handler

**Emotional brief:** This page is a **promise**. The user is about to type out the thing they want most in their life — their primary goal. The form must treat this with weight. The goal field label should read: *"What is your primary goal right now? Be specific — this is what your messages will reference."*

**Form fields (all required):**
| Field | Input Type | Validation |
|---|---|---|
| Full Name | `text` | Min 2 chars, max 150 |
| Email Address | `email` | Valid format, unique in DB |
| Password | `password` | Min 8 chars |
| Confirm Password | `password` | Must match Password |
| My Primary Goal | `textarea` (3 rows) | Min 10 chars, max 500 |

**PHP logic (same file, top of page):**
```php
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}
require_once 'db_connect.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $goal     = htmlspecialchars(trim($_POST['primary_goal'] ?? ''));

    // Validate
    if (strlen($name) < 2)         $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8)     $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm)    $errors[] = 'Passwords do not match.';
    if (strlen($goal) < 10)        $errors[] = 'Please describe your goal in at least 10 characters.';

    if (empty($errors)) {
        // Check duplicate email
        $chk = $conn->prepare('SELECT user_id FROM tbl_users WHERE email = ? LIMIT 1');
        $chk->bind_param('s', $email);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $errors[] = 'This email is already registered. Please log in instead.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $ins = $conn->prepare(
                'INSERT INTO tbl_users (name, email, password_hash, primary_goal)
                 VALUES (?, ?, ?, ?)'
            );
            $ins->bind_param('ssss', $name, $email, $hashed, $goal);
            if ($ins->execute()) {
                header('Location: login.php?registered=1'); exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
```

**UI notes:**
- Show `$errors` as a red alert box at top of form if not empty
- If arriving from `login.php?registered=1`, show a green success banner: *"Account created! Welcome aboard — log in to receive your first message."*
- Goal textarea should have a soft placeholder: *e.g., "Graduate with a first-class degree by July 2026" or "Launch my business by December"*
- Password fields: show a toggle (👁) to reveal/hide

---

## 🔑 `login.php` — Login Page + Handler

**Emotional brief:** Someone is returning because they need encouragement **right now**. Every second of friction is a second they might close the tab. This page must be minimal: email, password, one button.

**PHP logic (top of file):**
```php
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}
require_once 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        'SELECT user_id, name, password_hash, primary_goal
         FROM tbl_users WHERE email = ? LIMIT 1'
    );
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);   // Prevent session fixation
            $_SESSION['user_id']      = $row['user_id'];
            $_SESSION['name']         = $row['name'];
            $_SESSION['primary_goal'] = $row['primary_goal'];
            header('Location: dashboard.php'); exit;
        }
    }
    // Generic error — never reveal which field is wrong
    $error = 'Invalid email or password. Please try again.';
}
?>
```

**UI notes:**
- Show `$error` as a red inline alert if set
- Show green banner if `$_GET['registered'] === '1'`
- Link below form: `"Don't have an account? Register here →"`
- Show subtle encouraging text near the form: *"Welcome back. Your goal is waiting for you."*

---

## 🏠 `dashboard.php` — Main Authenticated Page

**Emotional brief:** This is the heart of the system. When the user lands here, they see their name and their goal displayed prominently at the top — a daily reminder that they chose to pursue something meaningful. Below it, six mood buttons. The entire page communicates: *"I know who you are. Tell me how you feel."*

**PHP session guard (top of every authenticated page):**
```php
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
$user_name = htmlspecialchars($_SESSION['name']);
$user_goal = htmlspecialchars($_SESSION['primary_goal']);
?>
```

**Page sections:**

### 1. Top Navigation Bar
- Left: App name/logo — `✨ MotivateMe`
- Right: `👤 [User's First Name]` · `⭐ My Favourites` · `🚪 Log Out`

### 2. Goal Reminder Banner
This is the most important UI element on the page. It must feel warm and prominent — not like a label, like a declaration.

```html
<div class="goal-banner">
  <p class="goal-label">🎯 Your Goal</p>
  <h2 class="goal-text">"<?= $user_goal ?>"</h2>
  <p class="goal-sub">Every message you receive today is built around this.</p>
</div>
```
Style: warm gradient background (deep blue → soft purple), white text, rounded corners, subtle box shadow.

### 3. Mood Selection Section
Headline: `"How are you feeling right now, <?= $user_name ?>?"`  
Sub-text: `"Select your current state. No typing needed. Your message will appear instantly."`

**Six mood buttons — displayed as a 2×3 or 3×2 responsive card grid:**

| Mood | Emoji | Button label |
|---|---|---|
| Exam Stress | 😰 | Exam Stress |
| Feeling Tired | 😴 | Feeling Tired |
| Needing Focus | 🎯 | Needing Focus |
| Self-Doubt | 🌧️ | Self-Doubt |
| Feeling Overwhelmed | 🌊 | Feeling Overwhelmed |
| Lack of Motivation | 🔋 | Lack of Motivation |

Each button is a `<button>` element with:
- `class="mood-btn"`
- `data-mood="Exam Stress"` (exact string matching DB `mood_category`)
- Emoji displayed large (2rem) above the label text
- Hover: lifts with box-shadow (`translateY(-3px)`)
- Active/selected state: highlighted border + background tint

### 4. Message Display Area
Below the mood grid. Initially shows a subtle placeholder:
```html
<div id="message-display" class="message-box empty">
  <p class="placeholder-text">
    ✨ Select a mood above to receive your personalised message.
  </p>
</div>
```

When a message arrives (via AJAX), this div transforms:
```html
<div id="message-display" class="message-box filled">
  <div class="message-card">
    <span class="mood-tag">😰 Exam Stress</span>
    <blockquote class="motivation-msg">[Generated message text here]</blockquote>
    <button id="save-btn" class="btn-save">⭐ Save to Favourites</button>
    <p class="save-feedback" id="save-feedback"></p>
  </div>
</div>
```

**Message card styling:**
- White card with very soft warm shadow
- Left border: 4px solid (accent colour — gold/amber `#F5A623`)
- `<blockquote>`: font-size 1.15rem, line-height 1.9, italic, colour `#2C3E50`
- The user's **name** within the message should render in bold (PHP inserts `<strong>` tags around [NAME] replacement)
- Entrance animation: `fadeInUp` 0.4s ease

### 5. How It Works (collapsed/footer area)
Small, unobtrusive reminder of the 3-step process for new users.

---

## ⚡ `message_generate.php` — AJAX Message Engine

**This file returns JSON ONLY. It must never output HTML.**

```php
<?php
// message_generate.php — Core intelligence endpoint
// Called via AJAX POST from mood.js
// Returns: {"message": "...", "mood": "..."} OR {"error": "..."}

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorised. Please log in.']);
    exit;
}

require_once 'db_connect.php';

$mood      = htmlspecialchars(trim($_POST['mood'] ?? ''));
$user_name = $_SESSION['name'];
$user_goal = $_SESSION['primary_goal'];

if (empty($mood)) {
    echo json_encode(['error' => 'No mood selected.']);
    exit;
}

$stmt = $conn->prepare(
    'SELECT message_structure FROM tbl_mood_templates
     WHERE mood_category = ? LIMIT 1'
);
$stmt->bind_param('s', $mood);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Inject user's name and goal into the message template
    $message = str_replace(
        ['[NAME]', '[GOAL]'],
        [$user_name, $user_goal],
        $row['message_structure']
    );

    // Wrap the user's name in <strong> for bold rendering in the browser
    $message_html = str_replace(
        $user_name,
        '<strong>' . htmlspecialchars($user_name) . '</strong>',
        htmlspecialchars($message)
    );

    echo json_encode([
        'message'      => $message_html,
        'mood'         => $mood,
        'raw_message'  => $message   // plain text version — used for saving to DB
    ]);
} else {
    echo json_encode(['error' => 'Mood template not found. Please try a different mood.']);
}
?>
```

---

## 💾 `save_message.php` — Save Favourite (AJAX)

```php
<?php
// save_message.php — Saves a generated message to tbl_saved_messages
// Called via AJAX POST from mood.js after user clicks "Save"
// Returns: {"success": true} OR {"error": "..."}

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorised.']);
    exit;
}

require_once 'db_connect.php';

$user_id  = (int) $_SESSION['user_id'];
$content  = htmlspecialchars(trim($_POST['message_content'] ?? ''));
$mood     = htmlspecialchars(trim($_POST['mood_category'] ?? ''));

if (empty($content) || empty($mood)) {
    echo json_encode(['error' => 'No message to save.']);
    exit;
}

// Prevent exact duplicate saves for this user
$chk = $conn->prepare(
    'SELECT save_id FROM tbl_saved_messages
     WHERE user_id = ? AND message_content = ? LIMIT 1'
);
$chk->bind_param('is', $user_id, $content);
$chk->execute();
$chk->store_result();

if ($chk->num_rows > 0) {
    echo json_encode(['error' => 'already_saved', 'message' => 'You have already saved this message.']);
    exit;
}

$ins = $conn->prepare(
    'INSERT INTO tbl_saved_messages (user_id, message_content, mood_category)
     VALUES (?, ?, ?)'
);
$ins->bind_param('iss', $user_id, $content, $mood);

if ($ins->execute()) {
    echo json_encode(['success' => true, 'message' => 'Saved to your Favourites! ⭐']);
} else {
    echo json_encode(['error' => 'Could not save message. Please try again.']);
}
?>
```

---

## ⭐ `favourites.php` — Saved Messages History

**Emotional brief:** This page is a **personal archive of strength**. Each saved message was the right words at the right moment. The design should feel like a private journal — calm, warm, personal.

**PHP session guard + data fetch:**
```php
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
require_once 'db_connect.php';

$user_id   = (int) $_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['name']);

$stmt = $conn->prepare(
    'SELECT save_id, message_content, mood_category, saved_at
     FROM tbl_saved_messages
     WHERE user_id = ?
     ORDER BY saved_at DESC'
);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$messages = $stmt->get_result();
?>
```

**UI layout:**
- Page heading: `"⭐ Your Favourites, <?= $user_name ?>"`
- Sub-text: `"These are the messages that mattered. Keep them close."`
- If no saved messages: show a warm empty state:
  ```
  💬 You haven't saved any messages yet.
  Head back to your dashboard, select a mood, and save the ones that resonate.
  [Go to Dashboard →]
  ```
- Each saved message renders as a card:
  ```
  ┌──────────────────────────────────────────┐
  │  😰 Exam Stress          📅 12 May 2026  │
  │                                          │
  │  "Amina, I hear you — exams are one of  │
  │   the heaviest pressures..."             │
  │                                          │
  │                            [🗑 Remove]   │
  └──────────────────────────────────────────┘
  ```
- Cards listed vertically, most recent at top
- "Remove" button: AJAX call to `delete_message.php` (see below), removes card from DOM without page reload

**Create `delete_message.php`:**
```php
<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['error'=>'Unauthorised']); exit; }
require_once 'db_connect.php';

$save_id = (int)($_POST['save_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

$del = $conn->prepare(
    'DELETE FROM tbl_saved_messages WHERE save_id = ? AND user_id = ?'
);
$del->bind_param('ii', $save_id, $user_id);
echo $del->execute()
    ? json_encode(['success' => true])
    : json_encode(['error'   => 'Could not remove message.']);
?>
```

---

## 🚪 `logout.php`

```php
<?php
session_start();
session_unset();
session_destroy();
header('Location: login.php?logged_out=1');
exit;
?>
```

---

## 🎨 `assets/css/style.css` — Complete Design Language

### Colour Palette
```css
:root {
  /* Primary — deep calm navy */
  --color-primary:       #1E3A5F;
  --color-primary-light: #2C5F8A;

  /* Accent — warm gold (used on message border, save button, stars) */
  --color-accent:        #F5A623;
  --color-accent-light:  #FFF2CC;

  /* Background */
  --color-bg:            #F7F9FC;
  --color-bg-card:       #FFFFFF;

  /* Text */
  --color-text-primary:  #2C3E50;
  --color-text-muted:    #6C757D;

  /* Mood button colours (one per mood) */
  --mood-exam:       #E74C3C;   /* red      — stress */
  --mood-tired:      #7F8C8D;   /* grey     — fatigue */
  --mood-focus:      #2980B9;   /* blue     — clarity */
  --mood-doubt:      #8E44AD;   /* purple   — introspection */
  --mood-overwhelm:  #16A085;   /* teal     — calm */
  --mood-motivation: #E67E22;   /* orange   — energy */

  /* Status */
  --color-success:  #27AE60;
  --color-error:    #E74C3C;

  /* Spacing & shape */
  --radius-sm:   6px;
  --radius-md:  12px;
  --radius-lg:  20px;
  --shadow-sm:  0 2px 8px rgba(0,0,0,0.06);
  --shadow-md:  0 6px 24px rgba(0,0,0,0.10);
  --shadow-lg:  0 12px 40px rgba(0,0,0,0.14);
}
```

### Typography
```css
body {
  font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
  font-size:   16px;
  line-height: 1.7;
  color:       var(--color-text-primary);
  background:  var(--color-bg);
}

/* Import Google Font for the message text specifically */
@import url('https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&display=swap');

.motivation-msg {
  font-family: 'Lora', Georgia, serif;  /* Warm, trustworthy, editorial */
  font-size:   1.15rem;
  line-height: 1.9;
  font-style:  italic;
  color:       var(--color-text-primary);
}
```

### Goal Banner
```css
.goal-banner {
  background:    linear-gradient(135deg, var(--color-primary) 0%, #4A1D96 100%);
  color:         #FFFFFF;
  border-radius: var(--radius-lg);
  padding:       2rem 2.5rem;
  margin-bottom: 2.5rem;
  box-shadow:    var(--shadow-lg);
  position:      relative;
  overflow:      hidden;
}

.goal-banner::before {
  /* Decorative background pattern */
  content:         '';
  position:        absolute;
  top: -50px; right: -50px;
  width: 200px; height: 200px;
  border-radius:   50%;
  background:      rgba(255,255,255,0.05);
}

.goal-label {
  font-size:      0.85rem;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  opacity:        0.75;
  margin-bottom:  0.5rem;
}

.goal-text {
  font-size:   1.5rem;
  font-weight: 700;
  line-height: 1.4;
  margin:      0.25rem 0 0.75rem;
  font-style:  italic;
}

.goal-sub {
  font-size: 0.9rem;
  opacity:   0.7;
  margin:    0;
}
```

### Mood Buttons
```css
.mood-grid {
  display:               grid;
  grid-template-columns: repeat(3, 1fr);
  gap:                   1rem;
  margin-bottom:         2rem;
}

@media (max-width: 576px) {
  .mood-grid { grid-template-columns: repeat(2, 1fr); }
}

.mood-btn {
  display:        flex;
  flex-direction: column;
  align-items:    center;
  gap:            0.5rem;
  padding:        1.25rem 1rem;
  border:         2px solid transparent;
  border-radius:  var(--radius-md);
  background:     var(--color-bg-card);
  cursor:         pointer;
  font-size:      0.9rem;
  font-weight:    600;
  color:          var(--color-text-primary);
  box-shadow:     var(--shadow-sm);
  transition:     all 0.2s ease;
}

.mood-btn .emoji { font-size: 2rem; line-height: 1; }

.mood-btn:hover {
  transform:  translateY(-3px);
  box-shadow: var(--shadow-md);
}

/* Each mood button gets its own accent colour on hover/active */
.mood-btn[data-mood="Exam Stress"]:hover        { border-color: var(--mood-exam);       background: #FDECEA; }
.mood-btn[data-mood="Feeling Tired"]:hover       { border-color: var(--mood-tired);      background: #F2F3F4; }
.mood-btn[data-mood="Needing Focus"]:hover       { border-color: var(--mood-focus);      background: #EBF5FB; }
.mood-btn[data-mood="Self-Doubt"]:hover          { border-color: var(--mood-doubt);      background: #F5EEF8; }
.mood-btn[data-mood="Feeling Overwhelmed"]:hover { border-color: var(--mood-overwhelm);  background: #E8F8F5; }
.mood-btn[data-mood="Lack of Motivation"]:hover  { border-color: var(--mood-motivation); background: #FEF9E7; }

.mood-btn.active {
  border-width: 2px;
  transform:    translateY(-3px);
  box-shadow:   var(--shadow-md);
}
```

### Message Display Box
```css
.message-box {
  min-height:    160px;
  border-radius: var(--radius-md);
  padding:       2rem;
  transition:    all 0.3s ease;
}

.message-box.empty {
  border:          2px dashed #D5D8DC;
  display:         flex;
  align-items:     center;
  justify-content: center;
  background:      transparent;
}

.placeholder-text {
  color:       var(--color-text-muted);
  font-size:   0.95rem;
  text-align:  center;
}

.message-box.filled {
  border:     none;
  background: transparent;
  padding:    0;
}

.message-card {
  background:     var(--color-bg-card);
  border-radius:  var(--radius-md);
  border-left:    4px solid var(--color-accent);
  padding:        2rem 2rem 1.5rem;
  box-shadow:     var(--shadow-md);
  animation:      fadeInUp 0.4s ease forwards;
}

.mood-tag {
  display:        inline-block;
  font-size:      0.8rem;
  font-weight:    600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  color:          var(--color-text-muted);
  margin-bottom:  1rem;
}

.motivation-msg {
  margin:        0 0 1.5rem;
  padding:       0;
  border:        none;
}

/* Bold the user's name within the message */
.motivation-msg strong {
  font-style:  normal;
  font-weight: 700;
  color:       var(--color-primary);
}

.btn-save {
  background:    var(--color-accent);
  color:         #FFFFFF;
  border:        none;
  border-radius: var(--radius-sm);
  padding:       0.6rem 1.4rem;
  font-size:     0.9rem;
  font-weight:   600;
  cursor:        pointer;
  transition:    all 0.2s ease;
}

.btn-save:hover       { background: #D4891A; transform: translateY(-1px); }
.btn-save:disabled    { background: var(--color-success); cursor: default; }

.save-feedback {
  font-size:   0.85rem;
  margin-top:  0.75rem;
  font-weight: 500;
}

.save-feedback.success { color: var(--color-success); }
.save-feedback.error   { color: var(--color-error); }

/* ── Keyframes ── */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── Loading spinner ── */
.loading-msg {
  text-align: center;
  color:      var(--color-text-muted);
  padding:    2rem;
}

.spinner {
  display:      inline-block;
  width:        24px; height: 24px;
  border:       3px solid #D5D8DC;
  border-top:   3px solid var(--color-primary);
  border-radius: 50%;
  animation:    spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}
```

### Favourites Cards
```css
.favourites-grid { display: flex; flex-direction: column; gap: 1.25rem; }

.favourite-card {
  background:    var(--color-bg-card);
  border-radius: var(--radius-md);
  border-left:   4px solid var(--color-accent);
  padding:       1.5rem;
  box-shadow:    var(--shadow-sm);
  transition:    box-shadow 0.2s ease;
}

.favourite-card:hover { box-shadow: var(--shadow-md); }

.favourite-card .card-header {
  display:         flex;
  justify-content: space-between;
  align-items:     center;
  margin-bottom:   1rem;
}

.favourite-card .card-mood  { font-weight: 600; font-size: 0.9rem; }
.favourite-card .card-date  { font-size: 0.8rem; color: var(--color-text-muted); }
.favourite-card .card-msg   { font-style: italic; line-height: 1.8; margin: 0 0 1rem; }

.btn-remove {
  background:    transparent;
  border:        1px solid #D5D8DC;
  border-radius: var(--radius-sm);
  padding:       0.3rem 0.75rem;
  font-size:     0.8rem;
  color:         var(--color-text-muted);
  cursor:        pointer;
  float:         right;
  transition:    all 0.2s ease;
}

.btn-remove:hover { background: #FDECEA; border-color: var(--color-error); color: var(--color-error); }

/* Empty state */
.empty-state {
  text-align:  center;
  padding:     4rem 2rem;
  color:       var(--color-text-muted);
}

.empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; display: block; }
.empty-state h3          { margin-bottom: 0.5rem; }
.empty-state .btn-primary{ margin-top: 1.5rem; }
```

---

## ⚡ `assets/js/mood.js` — AJAX Mood Handler

```javascript
// mood.js — Mood selection, message display, and save-to-favourites logic

document.addEventListener('DOMContentLoaded', () => {

  const moodButtons   = document.querySelectorAll('.mood-btn');
  const messageBox    = document.getElementById('message-display');
  const saveFeedback  = document.getElementById('save-feedback');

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
```

---

## ✅ `assets/js/validate.js` — Client-Side Form Validation

```javascript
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
```

---

## 📋 HTML PAGE TEMPLATE (Use for all authenticated pages)

Every PHP page that has HTML should use this consistent shell:

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>[Page Title] — MotivateMe</title>

  <!-- Bootstrap 5 (CDN) -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  <!-- Google Fonts: Lora for message text -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&display=swap"
        rel="stylesheet">

  <!-- Custom styles -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- ── Navbar ── -->
  <nav class="navbar navbar-expand-lg" style="background:var(--color-primary);">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="dashboard.php">✨ MotivateMe</a>
      <div class="ms-auto d-flex align-items-center gap-3">
        <a href="favourites.php" class="text-white text-decoration-none">⭐ My Favourites</a>
        <a href="logout.php"     class="text-white text-decoration-none">🚪 Log Out</a>
      </div>
    </div>
  </nav>

  <!-- ── Main Content ── -->
  <main class="container my-4">
    <!-- [PAGE CONTENT HERE] -->
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS (include only on dashboard) -->
  <!-- <script src="assets/js/mood.js"></script> -->

</body>
</html>
```

---

## 🔐 SECURITY CHECKLIST

Apply every item below — no exceptions:

| # | Security Measure | Where Applied |
|---|---|---|
| 1 | `password_hash($pass, PASSWORD_BCRYPT)` | `register.php` |
| 2 | `password_verify($pass, $hash)` | `login.php` |
| 3 | `session_regenerate_id(true)` after login | `login.php` |
| 4 | MySQLi prepared statements (`bind_param`) on ALL DB queries | Every PHP file |
| 5 | `htmlspecialchars()` on all user data before output | Every PHP file |
| 6 | Session guard (`if (!isset($_SESSION['user_id']))`) at top | All authenticated pages |
| 7 | AJAX endpoints check session before any DB operation | `message_generate.php`, `save_message.php`, `delete_message.php` |
| 8 | Generic error messages — never reveal DB structure | `login.php` |
| 9 | `header('Content-Type: application/json')` on all AJAX endpoints | All `*_generate` / `*_save` files |
| 10 | User can only delete **their own** saved messages | `delete_message.php` (WHERE user_id = ?) |

---

## 🧪 TESTING VERIFICATION

After building, verify these 15 scenarios pass:

```
TC-01  Register with valid data               → account created, redirect to login
TC-02  Register with existing email           → error: "Email already registered"
TC-03  Register with empty fields             → client + server validation fires
TC-04  Login with correct credentials         → redirect to dashboard, name visible
TC-05  Login with wrong password              → "Invalid email or password"
TC-06  SQL injection in login field           → neutralised by prepared statement
TC-07  Inspect DB password column             → bcrypt hash (never plain text)
TC-08  Click mood button on dashboard         → AJAX fires, no page reload, spinner shows
TC-09  "Abdulaziz" + goal "Finish Final Proj" + "Exam Stress" → message contains both
TC-10  Login to dashboard                     → goal reminder banner shows stored goal
TC-11  Click "Save to Favourites"             → message saved, button shows ✅ Saved!
TC-12  Click "Save" twice on same message     → "You already saved this one!"
TC-13  Open Favourites page                   → saved messages appear newest-first
TC-14  Direct URL access to dashboard.php     → redirect to login (session guard)
TC-15  Open on mobile browser (375px)         → layout responsive, no horizontal scroll
```

---

## 📖 `README.md` — Setup Instructions

```markdown
# Intelligent Personal Motivation Assistant

A web-based system that generates personalised motivational messages
by combining a user's stored long-term goal with their current mood.

## Quick Setup (XAMPP)

1. Clone or download this repository into your XAMPP `htdocs` folder:
   ```
   htdocs/intelligent-motivation-assistant/
   ```

2. Start Apache and MySQL in the XAMPP Control Panel.

3. Open phpMyAdmin at `http://localhost/phpmyadmin`

4. Click **Import**, select `sql/motivation_db.sql`, and click **Go**.
   - This creates the `motivation_db` database and seeds all 6 mood templates.

5. Open your browser and navigate to:
   ```
   http://localhost/intelligent-motivation-assistant/
   ```

6. Register an account, enter your goal, select a mood, and receive your first message.

## Production Deployment

- Upload all files to your web host's `public_html` (or `www`) directory.
- Create the database via your host's phpMyAdmin and import `motivation_db.sql`.
- Update `db_connect.php` with your production database credentials.
- Ensure PHP 7.4+ and MySQL 5.7+ are available on the server.

## Tech Stack
- **Frontend:** HTML5 · CSS3 · Bootstrap 5 · Vanilla JavaScript (Fetch API)
- **Backend:** PHP 8
- **Database:** MySQL 8.0
- **Dev Environment:** XAMPP

## GitHub Repository
[https://github.com/[your-username]/intelligent-motivation-assistant](https://github.com/[your-username]/intelligent-motivation-assistant)
```

---

## 🚀 BUILD ORDER FOR GEMINI CLI

Execute the build in this exact sequence to avoid dependency errors:

```
STEP 1  → Create sql/motivation_db.sql         (schema + seed data)
STEP 2  → Create db_connect.php                (needed by all PHP files)
STEP 3  → Create assets/css/style.css          (needed by all HTML pages)
STEP 4  → Create assets/js/validate.js         (needed by register.php)
STEP 5  → Create assets/js/mood.js             (needed by dashboard.php)
STEP 6  → Create index.php                     (public landing page)
STEP 7  → Create register.php                  (registration form + handler)
STEP 8  → Create login.php                     (login form + handler)
STEP 9  → Create logout.php                    (session destroy)
STEP 10 → Create dashboard.php                 (mood selector + goal banner)
STEP 11 → Create message_generate.php          (AJAX: message engine)
STEP 12 → Create save_message.php              (AJAX: save favourite)
STEP 13 → Create delete_message.php            (AJAX: remove from favourites)
STEP 14 → Create favourites.php                (favourites history page)
STEP 15 → Create README.md                     (setup instructions)
STEP 16 → Import SQL, start XAMPP, test all 15 scenarios
```

---

## ⚠️ CRITICAL REMINDERS FOR GEMINI

1. **AJAX endpoints return JSON only** — `message_generate.php` and `save_message.php` must never echo HTML. Start them with `header('Content-Type: application/json')`.

2. **The message is the product** — Every pixel of the UI exists to deliver one thing: a personalised, emotionally resonant message to a person in need. Never compromise the message display area for layout convenience.

3. **[NAME] and [GOAL] are literal placeholders** in the database `message_structure` column — PHP replaces them with `str_replace()`. They must match exactly (uppercase, square brackets).

4. **The goal banner is non-negotiable** — It must appear at the top of the dashboard on every login. This is the psychological anchor of the entire system.

5. **No page reloads on mood selection** — The Fetch API call must update the DOM in place. A page reload on mood click is a functional failure.

6. **Session guard on every authenticated page** — If `$_SESSION['user_id']` is not set, redirect immediately. No exceptions.

7. **The `raw_message` field in the AJAX response** is the plain-text version used for saving to the DB. The `message` field contains HTML (`<strong>` tags). Save the plain text, display the HTML.

8. **Mood button colour on hover must match the emotional tone** — red for stress, grey for tired, blue for focus. This is intentional UX, not decoration.

9. **The Lora serif font is mandatory for the message text** — It signals that the message is considered, editorial, and personal — not a widget output.

10. **Test TC-09 last and manually** — It is the single most important test case. It validates the entire intelligence pipeline end-to-end.
```
