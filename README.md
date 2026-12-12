# ScanMo

### Play. Learn. Compete.

ScanMo is a playful, interactive web-based quiz platform designed for elementary-school students aged 6–12.

It allows teachers to create multiple-choice quizzes, host live classroom competitions, and assign self-paced activities. Students can join using a room code, QR code, or invitation link without creating an account.

Built with Laravel, ScanMo aims to make classroom learning more engaging through interactive quizzes, instant feedback, friendly competition, and real-time leaderboards.

---

## 📌 Project Overview

| Information        | Details                          |
| ------------------ | -------------------------------- |
| Project Name       | ScanMo                           |
| Project Type       | Educational Web Application      |
| Target Users       | Elementary Students (6–12)       |
| Primary Users      | Teachers and Students            |
| Platform           | Web-based, responsive            |
| Development Status | Planning / Initial Development   |
| Backend            | Laravel 12                       |
| Frontend           | Blade, Tailwind CSS 4, Alpine.js |
| Database           | MySQL                            |
| Real-time          | Laravel Reverb & Laravel Echo    |
| Caching / Queues   | Redis                            |
| Build Tool         | Vite                             |

## ✨ Core Features

### 👩‍🏫 Teacher Features

- Teacher registration and authentication.
- Teacher dashboard and quiz library.
- Create, edit, duplicate, and archive quizzes.
- Create multiple-choice questions with four answer choices.
- Set correct answers, explanations, points, and timers.
- Preview quizzes before publishing.
- Publish versioned quizzes.
- Generate live quiz rooms.
- Share room links and QR codes.
- Monitor participating students.
- Start, pause, resume, and end quiz sessions.
- View student performance and quiz reports.

### 🧑‍🎓 Student Features

- Join quizzes using room codes, QR codes, or invitation links.
- Join without creating an account.
- Choose a nickname and avatar.
- Participate in live classroom competitions.
- Complete self-paced quizzes.
- Answer questions independently.
- Receive instant answer feedback.
- View earned points and leaderboards.
- See final quiz results.

### 🏆 Quiz & Gamification Features

- Multiple-choice questions.
- Configurable question timers.
- Manual and automatic question progression.
- Correct-answer feedback.
- Optional answer explanations.
- Speed-based bonus scoring.
- Real-time leaderboards.
- Final rankings and performance summaries.
- Future support for achievements, badges, and avatar rewards.

## 🎯 Quiz Modes

ScanMo supports two primary quiz experiences.

### 1. Live Classroom Competition

Teachers create a room and invite students to join. Once the teacher starts the session, students answer questions independently while the teacher monitors their progress.

Features:

- Room-based participation.
- Real-time player monitoring.
- Independent student progression.
- Live scoring and leaderboards.
- Teacher-controlled session management.

### 2. Individual / Self-Paced Quiz

Teachers publish quizzes that students can complete independently.

Features:

- Shareable quiz links.
- Individual attempts.
- Configurable timers.
- Immediate feedback.
- Individual results and performance tracking.

## ⚙️ Session Controls

ScanMo uses a hybrid session-control approach.

| Control               | Description                                                        |
| --------------------- | ------------------------------------------------------------------ |
| Start                 | Teacher activates the quiz session.                                |
| Pause                 | Teacher temporarily suspends the session.                          |
| Resume                | Teacher continues a paused session.                                |
| End                   | Teacher closes the session.                                        |
| Manual Progression    | Student moves to the next question after answering.                |
| Automatic Progression | Questions advance automatically when the configured timer expires. |

The teacher controls the overall session, while students can progress independently.

## 🧮 Scoring System

Default scoring configuration:

| Answer Result    |           Points |
| ---------------- | ---------------: |
| Correct Answer   |  500 base points |
| Incorrect Answer |         0 points |
| Unanswered       |         0 points |
| Speed Bonus      | Up to 500 points |

Speed bonus is optional and applies only to correct answers.

Leaderboard ranking:

1. Highest total points.
2. Highest number of correct answers.
3. Lowest total response time.
4. Shared ranking when all ranking criteria are tied.

## 🛠️ Technology Stack

| Technology     | Purpose                           |
| -------------- | --------------------------------- |
| Laravel 13+    | Backend framework                 |
| PHP 8.3+       | Server-side programming           |
| Blade          | Server-rendered templates         |
| Tailwind CSS 4 | UI styling                        |
| Alpine.js      | Lightweight frontend interactions |
| Vite           | Asset compilation                 |
| MySQL 8+       | Relational database               |
| Laravel Reverb | WebSocket server                  |
| Laravel Echo   | Real-time event listening         |
| Redis          | Caching and queues                |
| PHPUnit / Pest | Automated testing                 |
