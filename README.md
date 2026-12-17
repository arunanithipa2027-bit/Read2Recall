# Read2Recall – AI-Powered Gamified Active Reading and Recall Learning System

**Tagline:** Learn Smarter. Remember Better.

## 📌 Project Overview

Read2Recall is an AI-powered gamified learning platform designed for school and college students. It transforms study documents into structured, interactive learning materials using Artificial Intelligence and Active Recall techniques.

The system helps students understand concepts, improve memory retention, identify weak areas, and track their learning progress through personalized learning experiences.

## 🎯 Key Objectives

- Convert study documents into structured learning materials.
- Generate AI-powered summaries, flashcards, quizzes, and explanations.
- Support active recall and closed-book learning.
- Provide subject-specific learning methodologies.
- Identify weak concepts through AI-based answer evaluation.
- Improve student engagement through gamification.
- Maintain a personal library for each student.

## ✨ Planned Features

### 1. User Authentication & Document Management

- Student registration and login.
- Secure session management.
- Document upload and management.
- Supported formats: PDF, DOCX, PPTX, TXT.
- Maximum upload size: 100 MB.

### 2. AI Document Processing & Learning Map Generation

- Extract text from supported study documents.
- Generate structured learning maps.
- Organize content into Chapters → Topics → Concepts → Levels.
- Generate AI-powered learning resources.

### 3. Reading, Comprehension & Active Recall

- Interactive study material reading.
- Contextual AI reading assistance.
- Closed-book active recall mode.
- Flashcards and interactive learning activities.

### 4. AI Evaluation, Weak Concept Detection & Gamification

- Semantic evaluation of student answers.
- Personalized feedback and improvement suggestions.
- Weak concept identification.
- Gamified learning progression and challenges.

### 5. Integration, Progress Tracking & Quality Assurance

- Student learning progress tracking.
- Personalized revision support.
- Integration of all system modules.
- Functional and usability testing.

## 🌐 Language Support

Read2Recall is planned to support three language modes:

- **English** – Learning materials generated in English.
- **Tamil** – Learning materials generated in Tamil.
- **Bilingual** – Learning materials presented in both Tamil and English.

AI-generated summaries, terminology, definitions, explanations, flashcards, quizzes, and active recall questions will support the selected language mode.

## 📚 Subject-Based Learning

Students can select their subject and preferred learning methodology.

The AI system will adapt learning resources according to the selected subject and methodology, supporting different learning needs across subjects such as Mathematics, Biology, History, and Computer Science.

## 🗂️ Personal Library

Each student will have an individual Personal Library.

- Uploaded documents are saved automatically.
- AI-generated learning materials are saved automatically.
- Personal notes and optional resources can be saved manually.
- Each student's library is accessible only to the respective authenticated user.

## 🛠️ Technology Stack

| Component                 | Technology                       |
| ------------------------- | -------------------------------- |
| Frontend                  | HTML, CSS, JavaScript, Bootstrap |
| Backend                   | PHP                              |
| Database                  | MySQL                            |
| Document Processing       | Python, PyMuPDF                  |
| AI Integration            | Gemini API                       |
| Local Development         | XAMPP                            |
| Code Editor               | Visual Studio Code               |
| Version Control           | Git & GitHub                     |

## 🏗️ Project Architecture

The system follows a modular architecture:

- Frontend handles the user interface and interactions.
- PHP handles backend operations and REST endpoints.
- Python handles document text extraction.
- Gemini API supports AI-powered content generation and evaluation.
- MySQL stores user accounts, document metadata, and application data.

## 👥 Development Team

| Member      | Role                  |
| ----------- | --------------------- |
| Karthikeyan | Team Lead & Developer |
| Gokul       | Developer             |
| Jeeva       | Developer             |
| Arunanithi  | Developer             |

All team members contribute to the development and integration of the project.

## 📂 Project Structure

```text
Read2Recall/
├── assets/
├── backend/
├── database/
├── docs/
├── frontend/
├── python/
├── uploads/
├── .gitignore
└── README.md
```

*The directory structure may evolve during development.*

## 📋 Development Modules

The project follows five approved Master Modules:

1. User Authentication & Document Management
2. AI Document Processing & Learning Map Generation
3. Reading, Comprehension & Active Recall
4. AI Evaluation, Weak Concept Detection & Gamification
5. Integration, Progress Tracking & Quality Assurance

## 🚧 Current Development Status

**Current Phase: Module 1 – User Authentication & Document Management**

Progress so far:

- [x] Project setup and initial folder structure.
- [x] MySQL database creation.
- [x] Users and Documents tables creation.
- [x] PHP PDO database connection tested successfully.
- [x] Registration interface implemented.
- [x] Password show/hide functionality.
- [x] Client-side registration validation.
- [x] Document upload interface created.
- [x] PHP upload configuration adjusted for a 100 MB upload limit.
- [x] SRS updated with English, Tamil, and Bilingual language requirements.
- [ ] Complete backend document upload validation and storage.
- [ ] Complete login and session management.
- [ ] Complete Module 1 integration and testing.

*Note: Checked items represent work confirmed as completed; remaining items must be verified before marking complete.*

## 🔮 Future Scope

- OCR support for scanned and image-based documents.
- Additional document formats.
- Advanced personalized learning recommendations.
- Enhanced learning analytics.

## 📄 Project Documentation

Project documentation is maintained in the `docs/` directory, including the Software Requirements Specification (SRS), development plan, database design, and other technical documents.

## 📜 License

This project is currently developed as an academic diploma final-year project.

---

**Read2Recall – Learn Smarter. Remember Better.**
