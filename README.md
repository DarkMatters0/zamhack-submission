# Student Skill Tracker — ZamHack Web Dev Sprint

**Team:** ByteBuilders  
**Challenge:** Web Dev Sprint 2025  
**Milestone:** 3 — Final Submission  
**Submitted:** March 13, 2025  

---

## About This Project

A PHP/CSS web application that lets students track the skills they have earned from completing ZamHack challenges. Data is stored in a MySQL database and displayed in a responsive dashboard.

---

## Tech Stack

| Layer      | Technology       |
|------------|-----------------|
| Backend    | PHP 8.2          |
| Frontend   | HTML5 + CSS3     |
| Database   | MySQL 8.0        |
| Server     | Apache / XAMPP   |

---

## Features

- View all skills earned from completed ZamHack challenges
- Filter skills by category (Web, Mobile, Data, etc.)
- Submit a new skill entry via a form
- Responsive layout for mobile and desktop
- Lightweight — no JavaScript frameworks required

---

## How to Run Locally

1. **Clone this repo** into your XAMPP `htdocs` folder:
   ```
   git clone https://github.com/juandelacruz/zamhack-webdev-sprint.git
   ```

2. **Import the database schema:**
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Create a database named `zamhack_skills`
   - Import `db/schema.sql`

3. **Configure the database connection:**
   - Open `src/db.php`
   - Update `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` with your credentials

4. **Visit the app:**
   ```
   http://localhost/zamhack-webdev-sprint/
   ```

---

## Project Structure

```
zamhack-webdev-sprint/
├── src/
│   ├── index.php       # Main dashboard page
│   ├── submit.php      # Form handler for new skill entries
│   └── db.php          # Database connection helper
├── css/
│   ├── styles.css      # Main stylesheet
│   └── responsive.css  # Mobile/tablet media queries
├── db/
│   └── schema.sql      # Database schema + seed data
└── README.md
```

---

## Team Members

| Name           | Role              |
|----------------|-------------------|
| Juan Dela Cruz | Lead / Backend    |
| Maria Santos   | Frontend / CSS    |
| Carlo Reyes    | Database / Testing|

---

## Challenges We Faced

The biggest challenge was syncing the database schema across team members during development. We solved this by writing a SQL seed script and committing it directly to the repository so everyone could start from the same state.

---

## What We Would Improve

- Add a REST API layer for future mobile app integration
- Include Chart.js for a richer skills dashboard with visual graphs
- Implement user authentication so each student has a personal profile

---

> Built for ZamHack Web Dev Sprint 2025 · [zamhack.vercel.app](https://zamhack.vercel.app)
