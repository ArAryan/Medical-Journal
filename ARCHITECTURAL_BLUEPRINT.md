# Medical Journal: Comprehensive Architectural Blueprint

This document serves as the high-level design specification for the **Medical Journal** platform, consolidating research, engineering standards, and the long-term technical vision.

## 1. Technical Pillars
The platform is built on three core modules that ensure academic rigor and operational efficiency.

### A. The Submission & Processing Engine (The "DIY" Wizard)
- **Multi-step Wizard:** State-managed submission form (TypeScript) that saves drafts via AJAX.
- **Reference Parser:** PHP/TS utility that fetches metadata from DOI links or PubMed IDs.
- **Compliance Gates:** Mandatory Ethics/COI declarations and IRB approval number validation.

### B. The Peer Review Management System (The "Editorial Cockpit")
- **Role-Based Access Control (RBAC):** Inherited base logic sets for Authors, Reviewers, Editors, and Admins.
- **State Machine Workflow:** Manuscript transitions through `Submitted` -> `Technical Check` -> `Under Review` -> `Decision Pending` -> `Accepted/Rejected`.
- **Anonymization Logic:** Automated stripping of author identities for "Double-Blind" reviews.

### C. The Metrics & Community Layer (SIQ™)
- **Scholarly Impact Quotient™:** A proprietary scoring engine weighting community ratings based on user credentials.
- **Automated XML/PDF Export:** One-click generation of JATS XML for indexing and polished PDFs via Dompdf.

---

## 2. Global Tech Stack (XAMPP/cPanel Optimized)
| Layer | Technology | Justification |
| :--- | :--- | :--- |
| **Frontend** | HTML5 / Tailwind CSS | Zero-inline, semantic clinical UI. |
| **Logic/State** | TypeScript | Type-safe handling of complex multi-step forms. |
| **Backend** | PHP 8.x (PDO) | High-performance relational processing on shared hosting. |
| **Database** | MySQL (InnoDB) | Full-text weighted search and relational integrity. |
| **Security** | PHP Sanitization | usage of PDO Prepared Statements and HTML Purifier. |

---

## 3. Advanced Search & Optimization
To deliver "Cureus-level" accuracy on shared hosting without Elasticsearch:
- **MySQL FULLTEXT:** Add indexes to `title`, `abstract`, and `content`.
- **Relevance Weighting:** 
  - *Title:* Score x 3.0
  - *Keywords:* Score x 2.0
  - *Abstract:* Score x 1.5
- **Phonetic Matching:** Use `metaphone()` in PHP to handle medical terminology spelling variations.
- **Faceted Selection:** Sidebars for Date Range, Specialty, and Article Type.

---

## 4. Comprehensive Database Schema (SQL)
The "spine" of the journal uses a relational-heavy model to track manuscript lifecycles.

```sql
-- 1. Users & Roles
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password_hash VARCHAR(255),
    role ENUM('Author', 'Reviewer', 'Editor', 'Admin'),
    specialty_id INT,
    is_verified BOOLEAN DEFAULT FALSE
);

-- 2. Core Manuscript Table
CREATE TABLE manuscripts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_id INT,
    editor_id INT,
    title VARCHAR(255),
    abstract TEXT,
    content LONGTEXT,
    current_status ENUM('Draft', 'Submitted', 'Technical_Check', 'Under_Review', 'Decision_Pending', 'Accepted', 'Rejected'),
    doi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FULLTEXT(title, abstract, content)
);

-- 3. Submission Versions
CREATE TABLE manuscript_versions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manuscript_id INT,
    version_number INT,
    file_path VARCHAR(500),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Multi-Dimensional Peer Review
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manuscript_id INT,
    reviewer_id INT,
    score_originality INT(1),
    score_methodology INT(1),
    comments_to_author TEXT,
    comments_to_editor TEXT,
    is_completed BOOLEAN DEFAULT FALSE,
    due_date DATE
);

-- 5. Community Scoring (SIQ)
CREATE TABLE siq_votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manuscript_id INT,
    user_id INT,
    score DECIMAL(3,2),
    weight DECIMAL(3,2)
);
```

---

## 5. Security & Clinical Protocols
1. **File Privacy:** Uploaded manuscripts are stored **ABOVE the public web root** to prevent direct URL access.
2. **Audit Trail:** Every action is logged in an `audit_trail` table (User ID, Action, Manuscript ID, Timestamp).
3. **Double-Blind Toggle:** Global system setting to hide author names from reviewers automatically.

## 6. UI/UX Strategy: Vanilla CSS Design System
The platform utilizes a structured, scalable Vanilla CSS architecture ([core.css](file:///c:/xampp/htdocs/Medical%20journal/assets/css/core.css)) that replaces the Tailwind dependency.

### Design Principles:
- **Zero-Inline Styles:** 100% architectural purity. No `style="..."` attributes allowed in HTML.
- **Fluid Design Tokens:** All spacing, typography, and colors are managed via `:root` CSS variables.
- **Scalability:** Utility-medium component classes (e.g., `.btn-primary`, `.card-surface`) ensure consistency across the editorial dashboard.
- **Indentation & Format:** Strict 2-space indentation and expanded line format for optimal readability and compilation efficiency.

---

*Generated for Learning & Development | Medical Journal Engineering Team*
