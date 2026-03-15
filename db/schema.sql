-- ============================================================
-- schema.sql — ZamHack Skill Tracker
-- Team ByteBuilders · Web Dev Sprint 2025
--
-- Run this in phpMyAdmin after creating a database named:
--   zamhack_skills
-- ============================================================

CREATE DATABASE IF NOT EXISTS zamhack_skills
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE zamhack_skills;

-- ── Skills table ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS skills (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100)  NOT NULL,
  category       ENUM('Web', 'Mobile', 'Data', 'Design', 'Other') NOT NULL DEFAULT 'Other',
  challenge_name VARCHAR(150)  NOT NULL,
  level          ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL DEFAULT 'Beginner',
  earned_at      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Seed data (sample rows) ───────────────────────────────────
INSERT INTO skills (name, category, challenge_name, level, earned_at) VALUES
  ('PHP',               'Web',    'Web Dev Sprint 2025',       'Intermediate', '2025-03-13 22:00:00'),
  ('MySQL',             'Data',   'Web Dev Sprint 2025',       'Beginner',     '2025-03-13 22:00:00'),
  ('CSS Grid',          'Web',    'Web Dev Sprint 2025',       'Intermediate', '2025-03-13 22:10:00'),
  ('Responsive Design', 'Web',    'Web Dev Sprint 2025',       'Intermediate', '2025-03-13 22:10:00'),
  ('REST API Design',   'Web',    'API Builder Challenge',     'Advanced',     '2025-02-20 18:30:00'),
  ('Python',            'Data',   'Data Scraper Hackathon',    'Beginner',     '2025-01-15 10:00:00'),
  ('Data Cleaning',     'Data',   'Data Scraper Hackathon',    'Beginner',     '2025-01-15 10:00:00'),
  ('Figma Prototyping', 'Design', 'UI/UX Speed Challenge',     'Intermediate', '2024-12-05 14:00:00'),
  ('Git & GitHub',      'Other',  'Open Source Contributor',   'Advanced',     '2024-11-01 09:00:00'),
  ('React Native',      'Mobile', 'Mobile App Sprint',         'Beginner',     '2024-10-10 16:00:00');
