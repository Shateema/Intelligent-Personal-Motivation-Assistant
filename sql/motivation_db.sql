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
