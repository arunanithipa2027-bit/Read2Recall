# Read2Recall – Master Module Development Plan

**Project Title:** Read2Recall – AI-Powered Gamified Active Recall Learning System  
**Project Type:** Final-Year Diploma Project  
**Document Status:** Updated Development Plan (v1.1)
**Last Updated:** 15 December 2026  

> **Note on Technical Decisions:** All confirmed project requirements are stated directly below. Any implementation detail not yet finalized by the team is explicitly labeled **"Proposed – Requires Team Approval"**.

---

## 1. Project Overview

### 1.1 Project Purpose
Read2Recall is a web-based educational platform that transforms uploaded study documents into structured, interactive active recall learning experiences. Instead of passive reading, learners study AI-organized learning maps, complete active recall challenges, receive AI-evaluated feedback, revise weak concepts, and track progress through gamification.

### 1.2 Target End Users
- **Primary End Users:** School and college students.
- **Secondary End Users:** Competitive exam aspirants and self-learners.

### 1.3 Supported Document Formats & Scope
- **Confirmed Initial File Formats:** `PDF`, `DOCX`, `PPTX`, `TXT`
- **Confirmed Maximum Upload Size:** 100 MB per document (104,857,600 bytes).
- **Confirmed Future Scope:** Image uploads, scanned PDF OCR, and additional file formats.

---

### 1.4 Additional Confirmed Project Requirements

- **Language Support:** English, Tamil, and Bilingual (Tamil + English). Students can select their preferred language mode for learning materials and relevant AI-generated content.
- **Subject-Based Methodology:** Students select their subject and preferred learning methodology. AI adapts or recommends learning resources based on those selections; the system does not make the methodology choice entirely on the student's behalf.
- **Learning Resources:** The platform supports terminology, definitions, explanations, summaries, and visual learning aids. Infographics may be AI-generated images or programmatically generated diagrams/flowcharts, depending on the concept.
- **Personal Library:** Each student has a user-specific library. Uploaded documents and AI-generated learning materials are saved automatically. Personal notes and other optional resources are saved when the student chooses.
- **Library Ownership:** Every personal-library item must be associated with its owning `user_id`; users must only be able to access their own items.

---

## 2. Confirmed Technology Stack & Responsibilities

| Layer / Tool | Technology | Confirmed Responsibilities |
|---|---|---|
| **Frontend** | HTML, CSS, JavaScript, Bootstrap | Responsive user interface, forms, learning map display, reading/active recall views, feedback display, and progress dashboards. |
| **Backend** | PHP | Server-side request handling, user authentication and sessions, file upload validation/storage, business logic, database operations, and orchestration with the Python service. |
| **Database** | MySQL | Persistent storage for user accounts, uploaded document metadata, generated learning maps, study/recall records, evaluations, weak concepts, and gamification progress. |
| **AI & Document Processing** | Python + Gemini API | Extracting clean text from `PDF`, `DOCX`, `PPTX`, and `TXT` files; interacting with the Gemini API to generate learning maps, recall prompts, and answer evaluations. |
| **Development Environment** | XAMPP, VS Code, Git, GitHub | Local Apache/MySQL hosting (XAMPP), code editing (VS Code), and version control / team collaboration (Git & GitHub). |

**Proposed – Requires Team Approval (Technical Integration Details):**
- **PHP ↔ Python Communication:** Expose the Python service over localhost HTTP (e.g., Flask or FastAPI on `127.0.0.1:5000`, matching `.env.example`) returning JSON payloads to PHP via cURL, *or* invoke Python CLI scripts from PHP.
- **MySQL Access Layer in PHP:** Use PHP PDO with prepared statements across all backend modules.
- **Gemini Model Selection:** Select a specific Gemini model (e.g., `gemini-2.5-flash` or current stable free-tier/project-approved model) and standardized JSON response schemas.

---

## 3. The Five Approved Master Modules

The Read2Recall project is organized into the following **five approved master modules**:

1. **User Authentication & Document Management**
2. **AI Document Processing & Learning Map Generation**
3. **Reading, Comprehension & Active Recall**
4. **AI Evaluation, Weak Concept Detection & Gamification**
5. **Integration, Progress Tracking & Quality Assurance**

---

### Module 1: User Authentication & Document Management

#### Purpose
Provide secure user account access (registration, login, logout, session management) and allow authenticated users to upload, store, view, and manage supported study documents (`PDF`, `DOCX`, `PPTX`, `TXT`).

#### Submodules
1. **User Registration & Login**
2. **Session & Access Control**
3. **Document Upload & Format Validation**
4. **Document Library & Management** *(view list, metadata, delete)*
5. **Personal Library** *(automatically saved uploads/generated materials; user-selected notes and optional resources)*

#### Main Responsibilities
- Register new student/learner accounts and authenticate existing users.
- Maintain authenticated user sessions and restrict protected pages/endpoints to logged-in users.
- Accept document uploads in `PDF`, `DOCX`, `PPTX`, and `TXT` formats, validate file types and enforce the confirmed 100 MB maximum per file, and store files safely in `uploads/`.
- Record document metadata (owner, original filename, stored path, file type, upload timestamp, processing status) in MySQL.
- Allow users to view and manage only their own uploaded documents.
- Provide a user-specific Personal Library for uploaded documents, AI-generated learning materials, personal notes, and other optional saved resources.
- Automatically save uploaded documents and AI-generated materials; save personal notes and optional resources only when the user chooses.
- Enforce ownership checks using the authenticated `user_id` for every Personal Library read, update, and delete operation.

#### Expected Inputs and Outputs
- **Inputs:**
  - Registration/login credentials (name, email/username, password).
  - Uploaded study file (`PDF`, `DOCX`, `PPTX`, `TXT`, up to 100 MB) and optional document title/subject.
  - Personal notes or optional resources selected by the learner for saving.
- **Outputs:**
  - Authenticated PHP session and user profile reference.
  - Saved file in `uploads/` and corresponding document record in MySQL.
  - User-specific Personal Library entries for automatically saved and user-selected resources.
  - Validation messages or document/library list JSON/views for the frontend.

#### Dependencies on Other Modules
- **Depends on:** Shared PHP configuration and MySQL database foundation (`backend/config/`, `database/read2recall.sql`).
- **Depended on by:** Modules 2, 3, 4, and 5 (all downstream modules require an authenticated user context and valid document records).

#### Completion Criteria
- Users can register, log in, stay authenticated across pages, and log out.
- Unauthenticated access to protected endpoints is blocked.
- Valid `PDF`, `DOCX`, `PPTX`, and `TXT` uploads succeed and appear in the user's document list; unsupported formats are rejected with clear messages.
- Users cannot access or delete another user's documents or Personal Library items.
- Upload validation accepts supported file types up to 100 MB and rejects files exceeding the limit.

#### Testing Requirements
- Registration validation tests (duplicate email, missing fields, weak/short passwords — *exact rules Proposed – Requires Team Approval*).
- Login/logout and protected-route authorization tests.
- Upload tests for valid `PDF`, `DOCX`, `PPTX`, and `TXT` files, including files near the 100 MB limit, plus rejection tests for files over 100 MB and invalid extensions (e.g., `.exe`, `.jpg`, `.zip`).
- Personal Library tests for automatic saving, user-selected saving, and cross-user access isolation.
- Cross-user ownership check (verifying User A cannot open or delete User B's document).

---

### Module 2: AI Document Processing & Learning Map Generation

#### Purpose
Extract readable text from uploaded `PDF`, `DOCX`, `PPTX`, and `TXT` documents using Python and use the Gemini API to transform that content into a structured, hierarchical Learning Map of topics and concepts.

#### Submodules
1. **Document Text Extraction Service** *(Python: PDF, DOCX, PPTX, TXT parsers)*
2. **Text Cleaning & Chunking**
3. **Gemini Learning Map Generator**
4. **Learning Map Storage & Retrieval** *(PHP + MySQL)*
5. **Subject & Methodology-Aware Resource Generation**
6. **Multilingual Content Generation** *(English, Tamil, Bilingual)*
7. **Visual Learning Resource Generation** *(AI-generated infographics and programmatic diagrams/flowcharts)*

#### Main Responsibilities
- Read uploaded documents from `uploads/` and extract clean plain text per format (`PDF`, `DOCX`, `PPTX`, `TXT`).
- Handle empty, corrupted, or unreadable/image-only files gracefully with informative status messages (noting scanned PDF OCR is deferred to future scope).
- Send structured prompts with extracted text to the Gemini API to identify main topics, subtopics, key concepts, and logical study order.
- Use the student's selected subject, learning methodology, and language mode (English, Tamil, or Bilingual) as inputs when generating learning resources.
- Generate terminology, definitions, explanations, summaries, and other suitable learning resources in the selected language mode.
- Generate visual aids using AI-generated educational images or programmatically generated diagrams/flowcharts, as appropriate for the concept.
- Parse and validate the AI response into a consistent Learning Map structure and store it in MySQL linked to the source document.

#### Expected Inputs and Outputs
- **Inputs:**
  - Document ID and file path from Module 1.
  - Student-selected subject, learning methodology, and language mode.
- **Outputs:**
  - Extracted plain text (cleaned and structured).
  - Structured Learning Map (chapters/topics/concepts/levels and key points) saved in MySQL and returned to the frontend.
  - Subject- and methodology-adapted learning resources in the selected English, Tamil, or Bilingual mode.
  - Suitable visual learning aids, including AI-generated infographics and/or programmatic diagrams/flowcharts.
  - Document processing status (`pending`, `processing`, `completed`, `failed` — *Proposed – Requires Team Approval*).

#### Dependencies on Other Modules
- **Depends on:** Module 1 (uploaded documents and document ownership).
- **Depended on by:** Module 3 (uses the generated Learning Map and extracted concepts for guided reading and active recall).

#### Completion Criteria
- Text extraction works reliably on sample `PDF`, `DOCX`, `PPTX`, and `TXT` files.
- Gemini API generates a valid, structured Learning Map for each processed document without crashing on formatting edge cases.
- Generated learning resources respect the student's selected subject, methodology, and language mode.
- Tamil text extraction and English, Tamil, and Bilingual content generation are verified using representative supported documents.
- Generated Learning Maps are stored in MySQL and displayed cleanly in the frontend.
- Failed or empty-text extractions update document status cleanly without exposing raw stack traces or API keys.

#### Testing Requirements
- Unit tests on `document_extractor.py` using sample `.pdf`, `.docx`, `.pptx`, and `.txt` files, including Tamil text samples, plus empty/corrupted file tests.
- AI generation tests for English, Tamil, and Bilingual output, and for different student-selected subjects and methodologies.
- Visual-resource tests to verify the appropriate generation path for AI-generated images versus programmatic diagrams/flowcharts.
- Integration test verifying PHP sends a document to Python, receives a valid Learning Map structure, and persists it in MySQL.
- Error-handling test for missing/invalid Gemini API key or unreachable Python service.

---

### Module 3: Reading, Comprehension & Active Recall

#### Purpose
Provide an interactive study workspace where learners read concept summaries/source sections guided by the Learning Map and practice Active Recall through AI-generated questions and flashcards.

#### Submodules
1. **Interactive Learning Map Viewer**
2. **Guided Reading & Concept Summary View**
3. **Active Recall Question & Flashcard Generator** *(via Python + Gemini API)*
4. **Active Recall Practice Session Interface**
5. **Terminology, Definitions & Visual Learning Aids**
6. **Language-Aware Reading & Recall Interface**

#### Main Responsibilities
- Display the document's Learning Map so learners can navigate topic by topic.
- Present focused reading notes/concept summaries alongside comprehension aids so learners understand the concept before testing recall.
- Display terminology, definitions, explanations, infographics, diagrams, and flowcharts generated for the selected subject and methodology.
- Display learning content in the student's selected English, Tamil, or Bilingual mode.
- Present flashcards and active recall questions in the selected language mode.
- Generate and retrieve active recall prompts (e.g., short-answer recall questions, conceptual prompts, or flashcards — *exact question types Proposed – Requires Team Approval*) for the selected topic.
- Provide an active recall practice mode where answers are hidden until the learner attempts a response and submits it.
- Record each learning and recall attempt for evaluation in Module 4.

#### Expected Inputs and Outputs
- **Inputs:**
  - Selected document and Learning Map node/topic ID.
  - Student's selected subject, learning methodology, and language mode.
  - Learner's recall mode selection and submitted answer(s).
- **Outputs:**
  - Rendered Learning Map, reading/comprehension content, terminology, definitions, visual learning aids, flashcards, and active recall questions in the selected language mode.
  - Submitted learner response payload passed to Module 4 for AI evaluation and scoring.

#### Dependencies on Other Modules
- **Depends on:** Module 1 (authenticated learner), Module 2 (extracted content and Learning Map).
- **Depended on by:** Module 4 (evaluates learner responses submitted during active recall sessions).

#### Completion Criteria
- Learners can open a processed document, browse its Learning Map, and read topic-level study content.
- Learners can view subject- and methodology-adapted resources and switch/use the selected English, Tamil, or Bilingual learning mode consistently.
- Active recall prompts are generated/loaded per topic without showing answers prematurely.
- Learners can submit answers cleanly from the UI, and attempts are logged in MySQL.

#### Testing Requirements
- UI/functional tests for navigating between Learning Map nodes on desktop and mobile viewports.
- UI and content-rendering tests for Tamil Unicode text, English text, and mixed Tamil-English content across reading, flashcards, and recall screens.
- Recall session flow test: load topic → view comprehension summary → enter recall mode → submit answer → verify attempt is saved.
- Edge-case test for empty answer submission or repeated session attempts.

---

### Module 4: AI Evaluation, Weak Concept Detection & Gamification

#### Purpose
Evaluate learner active recall responses using the Gemini API, provide constructive feedback, detect weak concepts for personalized revision, and reward learning consistency through gamification.

#### Submodules
1. **AI Answer Evaluation Engine** *(Python + Gemini API)*
2. **Feedback & Ideal Answer Display**
3. **Weak Concept Detector & Personalized Revision Queue**
4. **Gamification Engine** *(XP, streaks, badges/levels — exact rules Proposed – Requires Team Approval)*
5. **Multilingual Semantic Answer Evaluation** *(English, Tamil, and mixed-language answers)*

#### Main Responsibilities
- Compare the learner's submitted answer against the source concept/expected answer using the Gemini API and return a score/verdict plus clear explanatory feedback.
- Semantically evaluate answers written in English, Tamil, or a mixture of Tamil and English; evaluation must focus on meaning rather than exact keyword matching.
- Return feedback and missing key points in the selected language mode where supported.
- Flag topics or concepts where learner accuracy falls below a mastery threshold as **weak concepts** and surface them in a personalized revision queue.
- Award experience points (XP), update daily study streaks, and unlock milestones/levels based on completed recall sessions and improvements.
- Persist evaluation scores, feedback, weak-concept status, and gamification rewards in MySQL.

#### Expected Inputs and Outputs
- **Inputs:**
  - Question/concept context, reference concept text, and learner's submitted answer from Module 3.
  - Selected language mode and the language used in the learner's answer (English, Tamil, or mixed).
  - Learner's historical attempt data and study activity dates.
- **Outputs:**
  - Evaluation result (score/correctness status, personalized feedback, key missing points), including semantic evaluation of English, Tamil, and mixed-language answers.
  - Updated weak-concept list and recommended revision topics.
  - Updated XP, streak count, mastery status, and earned achievements.

#### Dependencies on Other Modules
- **Depends on:** Module 1 (user identity), Module 2 (source concepts), Module 3 (submitted recall responses).
- **Depended on by:** Module 5 (consumes evaluation scores, weak concepts, and gamification stats for dashboards and end-to-end integration).

#### Completion Criteria
- Submitted recall answers receive structured AI feedback and a persisted score.
- Semantic evaluation is tested for English, Tamil, and mixed Tamil-English answers without relying only on exact keyword matching.
- Low-scoring concepts are automatically marked for personalized revision and cleared/upgraded when the learner demonstrates improvement.
- XP and streak metrics update accurately in MySQL without duplicate awards on page refresh.

#### Testing Requirements
- Evaluation accuracy and robustness tests across strong, partially correct, and incorrect sample answers in English, Tamil, and mixed Tamil-English.
- Weak-concept detection tests verifying a concept is flagged on poor performance and resolved after successful revision.
- Gamification integrity tests verifying XP and streak calculations do not double-count on resubmission or refresh.

---

### Module 5: Integration, Progress Tracking & Quality Assurance

#### Purpose
Unify all modules into a cohesive, end-to-end application, deliver visual progress and revision dashboards, and verify overall functionality, usability, security, and stability across XAMPP and supported browsers.

#### Submodules
1. **End-to-End Frontend-Backend-AI Integration**
2. **Student Progress & Analytics Dashboard** *(mastery, XP, streaks, weak topics)*
3. **Error Handling & Logging Standardization**
4. **System Testing, Security Review & Documentation**
5. **Cross-Module Language & Personal Library QA**

#### Main Responsibilities
- Connect navigation, authentication, document upload, learning map generation, active recall, evaluation, revision, and gamification into one seamless user flow.
- Build the student dashboard displaying overall mastery, recent documents, weak concepts needing revision, XP, and streaks.
- Standardize JSON responses, user-friendly error messages, and backend/Python logging.
- Conduct end-to-end testing across desktop, tablet, and mobile layouts on XAMPP localhost, and finalize user/setup documentation.
- Verify consistent English, Tamil, and Bilingual behavior across document processing, learning resources, reading, recall, evaluation, and the Personal Library.
- Verify Personal Library ownership, automatic saving of uploads/generated materials, and user-controlled saving of notes/optional resources.

#### Expected Inputs and Outputs
- **Inputs:**
  - Aggregated user, document, session, evaluation, weak-concept, and gamification data from Modules 1–4.
- **Outputs:**
  - Unified dashboard views and progress metrics.
  - Verified end-to-end user journeys, QA test checklist results, and updated project documentation (`README.md`, `read2recall.sql`).

#### Dependencies on Other Modules
- **Depends on:** Modules 1, 2, 3, and 4.
- **Depended on by:** Final project release/deployment readiness.

#### Completion Criteria
- A new user can complete the full journey from registration → upload → learning map → reading & active recall → AI evaluation → weak concept revision → dashboard tracking without manual database edits.
- All pages are responsive (desktop, tablet, mobile) and free of console/PHP/Python fatal errors.
- QA checklist and security checks pass with no hardcoded secrets or unvalidated inputs.

#### Testing Requirements
- Full end-to-end walkthrough test for all 4 initial formats (`PDF`, `DOCX`, `PPTX`, `TXT`), including Tamil-readable text samples where available.
- End-to-end language-mode tests for English, Tamil, and Bilingual workflows, including answer evaluation.
- Personal Library tests covering automatic saves, optional manual saves, and user-to-user access isolation.
- Upload size boundary tests confirming the 100 MB maximum.
- Cross-device responsiveness check (desktop, tablet, mobile breakpoints).
- Regression testing after bug fixes and verification of clean setup from `database/read2recall.sql` and `.env.example`.

---

## 4. Complete End-to-End Project Workflow

1. **Account Access (Module 1):** Student registers or logs into Read2Recall; PHP establishes a secure session.
2. **Document Upload (Module 1):** Student uploads a `PDF`, `DOCX`, `PPTX`, or `TXT` study file (maximum 100 MB). PHP validates the file, saves it in `uploads/`, and creates a document record in MySQL. The upload is automatically represented in the student's Personal Library.
3. **Text Extraction & Learning Map Generation (Module 2):** PHP triggers the Python service. Python extracts text from the file and sends structured prompts to the Gemini API to generate a Learning Map and learning resources using the student's selected subject, methodology, and language mode (English, Tamil, or Bilingual). Results are saved in MySQL and relevant generated materials are automatically saved to the Personal Library.
4. **Reading & Comprehension (Module 3):** Student opens the Learning Map, explores topics, and reviews concept summaries, terminology, definitions, and suitable visual learning aids in the selected language mode.
5. **Active Recall Practice (Module 3):** Student enters active recall mode, views generated recall questions/flashcards, and submits answers.
6. **AI Evaluation & Feedback (Module 4):** Python + Gemini API semantically evaluates the learner's response against the concept material, supporting English, Tamil, and mixed Tamil-English answers, and returns a score and targeted feedback.
7. **Weak Concept Detection & Gamification (Module 4):** Low-scoring concepts are added to the personalized revision queue; XP, streaks, and mastery progress are updated in MySQL.
8. **Progress Tracking & Revision Loop (Modules 4 & 5):** Student reviews weak concepts via personalized revision and monitors overall mastery, streaks, and completed documents on the dashboard.

---

## 5. Security Requirements

### Confirmed Security Rules
1. **Secret Management:** Never commit real Gemini API keys, database passwords, or `.env` files to GitHub. Keep `.env` ignored in `.gitignore` and maintain placeholder-only values in `.env.example`.
2. **Upload Isolation:** Keep user-uploaded files out of Git tracking (`uploads/*` ignored except `.gitkeep`).

### Proposed – Requires Team Approval (Implementation Security Standards)
1. **Password Security:** Hash all user passwords using PHP `password_hash()` (PASSWORD_DEFAULT / bcrypt) and verify with `password_verify()`.
2. **SQL Injection Prevention:** Use PDO prepared statements with parameterized queries for all MySQL operations.
3. **Session & Authorization:** Regenerate session IDs on login (`session_regenerate_id(true)`), enforce session checks on all protected endpoints, and verify document/session ownership (`user_id`) on every query.
4. **File Upload Hardening:** Validate both file extension and MIME type, enforce the confirmed maximum file size limit of 100 MB (104,857,600 bytes), generate randomized server-side filenames, and prevent script execution inside `uploads/`.
5. **XSS & CSRF Protection:** Escape rendered user/AI content safely on output (`htmlspecialchars` in PHP / safe DOM text insertion in JS) and include CSRF tokens on state-changing forms/requests.
6. **Error Handling:** Log detailed errors server-side while returning safe, non-sensitive error messages to the browser.

---

## 6. GitHub Development and Code Maintenance Rules

### Confirmed Rules
- Use Git and GitHub for source control alongside VS Code and XAMPP.
- Never push `.env`, `uploads/` contents, Python virtual environments, or local cache files.

### Proposed – Requires Team Approval (Team Workflow Rules)
1. **Branching Strategy:** Keep `main` (or `master`) stable and deployable; develop each module or feature on dedicated branches (e.g., `feature/module-1-auth-uploads`, `feature/module-2-ai-maps`).
2. **Pull Requests & Review:** Merge feature branches via Pull Requests with at least one teammate review and local XAMPP smoke testing before merging.
3. **Commit Messages:** Write clear, descriptive commit messages referencing the module/area (e.g., `feat(module-1): add document upload validation`).
4. **Database Migrations:** Update `database/read2recall.sql` whenever schema changes are made so teammates can re-import a working database cleanly.
5. **Code Style & Comments:** Keep PHP, Python, HTML, CSS, and JS modular, cleanly formatted, and commented in a beginner-friendly manner; keep `README.md` updated as setup steps evolve.

---

## 7. Module-by-Module Development Order

To avoid circular dependencies and keep testing straightforward, modules should be developed in strict sequential order:

| Phase | Module | Rationale |
|---|---|---|
| **Phase 1** | **Module 1: User Authentication & Document Management** | Establishes database connection, user accounts, sessions, and file uploads required by every subsequent module. |
| **Phase 2** | **Module 2: AI Document Processing & Learning Map Generation** | Turns uploaded files (`PDF`, `DOCX`, `PPTX`, `TXT`) into extracted text and structured Learning Maps in MySQL. |
| **Phase 3** | **Module 3: Reading, Comprehension & Active Recall** | Builds the learner-facing study flow using the Learning Maps and recall prompts. |
| **Phase 4** | **Module 4: AI Evaluation, Weak Concept Detection & Gamification** | Adds intelligence and motivation on top of active recall attempts (AI grading, weak concept revision, XP/streaks). |
| **Phase 5** | **Module 5: Integration, Progress Tracking & Quality Assurance** | Unifies all workflows into the full dashboard, completes cross-module QA, responsiveness checks, and final documentation. |

---

## 8. Open Decisions Requiring Team Approval

Before starting Module 1 implementation, the team should confirm the following **"Proposed – Requires Team Approval"** items:
1. Exact MySQL table schema (`read2recall.sql`) for users, documents, learning maps, questions, attempts, weak concepts, and gamification stats.
2. Python service architecture (Flask vs. FastAPI HTTP endpoint vs. CLI script) and exact JSON request/response contract with PHP.
3. Maximum allowed upload file size and character/page limits per document.
4. Specific Gemini model ID and prompt/evaluation rubric design.
5. Exact gamification rules (XP per recall attempt, streak criteria, mastery percentage threshold for weak concepts).
6. Exact Git branching/PR rules and individual team member module ownership.


---

## 9. Confirmed Requirement Updates & Development Status (15 December 2026)

### 9.1 Recently Confirmed Requirements

The following decisions have been confirmed and must be reflected in implementation, testing, and related documentation:

- Language modes: English, Tamil, and Bilingual (Tamil + English).
- Students select their subject and preferred learning methodology; AI adapts resources based on those selections.
- Visual learning aids include both AI-generated educational images and programmatically generated diagrams/flowcharts.
- Personal Library uses a hybrid save model: uploaded documents and AI-generated materials are saved automatically; personal notes and other optional resources are saved when the student chooses.
- Personal Library content is private to its owning authenticated user.
- Maximum document upload size: 100 MB per file (104,857,600 bytes).
- Initial supported document formats remain `PDF`, `DOCX`, `PPTX`, and `TXT`.

### 9.2 Current Development Status

**Current phase: Module 1 – User Authentication & Document Management (In Progress).**

Confirmed progress as of this document update:

- MySQL database created.
- `users` and `documents` tables created.
- PHP PDO database connection tested successfully.
- Registration interface implemented.
- Password show/hide functionality implemented.
- Client-side registration validation checks completed.
- Document upload interface created.
- PHP upload configuration adjusted for a 100 MB upload limit.
- SRS Functional Requirements for English, Tamil, and Bilingual language support added.

Items that still require implementation verification or completion:

- Login, logout, session management, and protected-page access.
- Server-side document upload validation, secure storage, and database integration.
- Actual upload testing at the 100 MB boundary.
- User-specific document listing and management.
- Module 1 integration and end-to-end testing.

**Status accuracy note:** A configured PHP upload limit does not by itself prove that 100 MB uploads work end to end. Verify PHP settings, Apache restart, web-server request limits, backend validation, storage, and database recording before marking the 100 MB upload feature complete.

### 9.3 Documentation and Implementation Alignment

When updating related project artifacts, keep these items consistent:

- SRS: language support, subject/methodology selection, visual resources, Personal Library, and 100 MB upload limit.
- Database design: language preference and Personal Library data ownership, after reviewing the actual current schema.
- API/prompt design: pass the selected subject, methodology, and language mode to the AI service.
- Test plan: English, Tamil, Bilingual, mixed-language answer evaluation, Personal Library ownership, and 100 MB upload boundary tests.
- README: reflect only features and development tasks whose status has been verified.
