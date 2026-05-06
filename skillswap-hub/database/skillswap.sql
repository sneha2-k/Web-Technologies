-- ============================================================
--  SkillSwap Hub — MySQL Database Schema
--  File: database/skillswap.sql
--  Description: Full schema with sample data.
--               Run this in phpMyAdmin or MySQL CLI to set up
--               the database before running the application.
-- ============================================================

-- ── Create & select database ─────────────────────────────
CREATE DATABASE IF NOT EXISTS skillswap_hub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE skillswap_hub;

-- ── Drop tables if they exist (for clean re-run) ─────────
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS users;

-- ============================================================
--  TABLE: users
--  Stores registered user accounts.
-- ============================================================
CREATE TABLE users (
    id          INT           UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(180)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,          -- bcrypt hash
    bio         VARCHAR(300)  DEFAULT NULL,
    skills_offered VARCHAR(300) DEFAULT NULL,    -- optional quick summary
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: skills
--  Stores skill swap listings posted by users.
-- ============================================================
CREATE TABLE skills (
    id             INT          UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id        INT          UNSIGNED NOT NULL,
    skill_offered  VARCHAR(100) NOT NULL,        -- what the user can teach
    skill_wanted   VARCHAR(100) NOT NULL,        -- what the user wants to learn
    description    TEXT         DEFAULT NULL,    -- detailed description
    category       ENUM(
                       'Technology',
                       'Design',
                       'Languages',
                       'Music',
                       'Business',
                       'Other'
                   ) NOT NULL DEFAULT 'Other',
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                                ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY fk_skill_user (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    INDEX idx_user_id    (user_id),
    INDEX idx_category   (category),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: contact_messages
--  Stores messages submitted via the contact form.
-- ============================================================
CREATE TABLE contact_messages (
    id           INT          UNSIGNED NOT NULL AUTO_INCREMENT,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(180) NOT NULL,
    subject      VARCHAR(200) NOT NULL,
    message      TEXT         NOT NULL,
    is_read      TINYINT(1)   NOT NULL DEFAULT 0,
    submitted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SAMPLE DATA — Users
--  Passwords are bcrypt hashes of "Password123" for all
--  demo accounts so you can log in during testing.
-- ============================================================
INSERT INTO users (name, email, password, bio) VALUES
(
    'Arjun Sharma',
    'arjun@example.com',
    '$2y$12$KIXQ7O5F3VPuOWe9aQHQxOlMCMoqFAdVPfTjqRLilOJiWsVS2jI1i',
    '3rd year CSE student. Passionate about web development and open-source.'
),
(
    'Priya Mehta',
    'priya@example.com',
    '$2y$12$KIXQ7O5F3VPuOWe9aQHQxOlMCMoqFAdVPfTjqRLilOJiWsVS2jI1i',
    'B.Des student specialising in UI/UX. Love coffee and good design.'
),
(
    'Rahul Kumar',
    'rahul@example.com',
    '$2y$12$KIXQ7O5F3VPuOWe9aQHQxOlMCMoqFAdVPfTjqRLilOJiWsVS2jI1i',
    'MBA 1st year. Background in commerce, keen to learn tech skills.'
),
(
    'Sneha Reddy',
    'sneha@example.com',
    '$2y$12$KIXQ7O5F3VPuOWe9aQHQxOlMCMoqFAdVPfTjqRLilOJiWsVS2jI1i',
    'ECE 2nd year. Competitive programmer and classical dancer.'
),
(
    'Mohammed Ali',
    'ali@example.com',
    '$2y$12$KIXQ7O5F3VPuOWe9aQHQxOlMCMoqFAdVPfTjqRLilOJiWsVS2jI1i',
    'Design student, freelance illustrator. Interested in AI and ML.'
),
(
    'Lakshmi Patel',
    'lakshmi@example.com',
    '$2y$12$KIXQ7O5F3VPuOWe9aQHQxOlMCMoqFAdVPfTjqRLilOJiWsVS2jI1i',
    'French language enthusiast, MBA student. Loves travelling and cooking.'
);

-- ============================================================
--  SAMPLE DATA — Skills
-- ============================================================
INSERT INTO skills (user_id, skill_offered, skill_wanted, description, category) VALUES

-- Arjun: React ↔ Guitar
(1, 'React.js & Frontend Development', 'Guitar Basics', 
 'I can teach React from scratch — components, hooks, state management, and deploying apps. 2+ years of experience. Looking to learn acoustic guitar as a hobby.', 
 'Technology'),

-- Arjun: Python ↔ Graphic Design
(1, 'Python Programming', 'Graphic Design (Canva/Photoshop)', 
 'Python tutorials covering basics to intermediate — OOP, file handling, APIs. Happy to teach online. Want to improve my visual design skills for presentations.', 
 'Technology'),

-- Priya: UI/UX ↔ Python
(2, 'UI/UX Design in Figma', 'Python Programming', 
 'I can teach Figma from scratch — wireframes, prototypes, design systems, and user research. Portfolio available. Want to build a data visualisation project in Python.', 
 'Design'),

-- Priya: Illustration ↔ Music Theory
(2, 'Digital Illustration (Procreate)', 'Music Theory Basics', 
 'I will teach you digital drawing and character design using Procreate on iPad. Beginner to intermediate level. Interested in learning music theory for creative projects.', 
 'Design'),

-- Rahul: Excel ↔ Web Dev
(3, 'Advanced Excel & Data Analytics', 'HTML/CSS/JavaScript Basics', 
 'Excel power user — pivot tables, VLOOKUP, Power Query, dashboards. Can also introduce you to basic SQL. Want to learn web development to build simple business tools.', 
 'Business'),

-- Sneha: DSA ↔ Spoken English
(4, 'C++ & Data Structures & Algorithms', 'Spoken English & Communication', 
 'I can help with DSA from scratch — arrays, trees, graphs, DP — perfect for placement prep. 2 years of competitive programming. Want to improve spoken English confidence.', 
 'Technology'),

-- Sneha: Classical Dance ↔ Keyboard
(4, 'Bharatanatyam Dance Basics', 'Keyboard / Piano Basics', 
 'Certified Bharatanatyam dancer with 10 years of training. Can teach basic mudras, footwork, and expressions. Looking to start learning piano.', 
 'Other'),

-- Mohammed: Figma ↔ ML
(5, 'Figma & Design Systems', 'Machine Learning Fundamentals', 
 'I specialise in building scalable design systems in Figma. I have worked with 3 startups as a freelancer. Keen to learn ML basics and how to apply AI to design tools.', 
 'Design'),

-- Lakshmi: French ↔ Stock Market
(6, 'French Language (A1–B2)', 'Stock Market & Investing Basics', 
 'I can teach conversational French for beginners. I live in Paris for 2 years. Can coach for DELF A1/A2. Looking to understand stock markets and personal finance.', 
 'Languages'),

-- Lakshmi: Baking ↔ Video Editing
(6, 'Baking & Pastry Making', 'Video Editing (Premiere Pro / CapCut)', 
 'Professional-quality baking lessons including sourdough, croissants, and pastries. Perfect for beginners. Looking for someone to teach video editing for my food vlog.', 
 'Other');

-- ============================================================
--  SAMPLE DATA — Contact Messages
-- ============================================================
INSERT INTO contact_messages (name, email, subject, message) VALUES
(
    'Test User',
    'test@example.com',
    'General Inquiry',
    'This is a test message to confirm the contact form is working correctly. Thanks!'
);

-- ── Verification queries ──────────────────────────────────
-- Run these to confirm data loaded successfully:
-- SELECT COUNT(*) FROM users;           -- should be 6
-- SELECT COUNT(*) FROM skills;          -- should be 10
-- SELECT COUNT(*) FROM contact_messages; -- should be 1
