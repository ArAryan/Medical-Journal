# Medical Journal: Technical Scratchpad & Brainstorming

This document is a living "Brain Dump" for experimentation, architectural decisions, and code snippets for the **Medical Journal** platform.

## 1. Core Technical Decisions (Ongoing)
- **[x] DB Layer:** **PDO** (Mandatory for prepared statements and cross-system portability).
- **[x] Styling:** **Zero-Inline CSS**. All Tailwind classes migrated to `@apply` in `admin/style.css`.
- **[ ] Search:** **MySQL FULLTEXT**. Weighted relevance (Title 3x, Keywords 2x, Abstract 1.5x).
- **[ ] Metrics:** **SIQ™ (Scholarly Impact Quotient)**. Weighted community ratings.

---

## 2. Technical Fragments (The Snippets)

### A. Weighted Search Logic (MySQL)
```sql
SELECT *, 
       (MATCH(title) AGAINST ('+diabetes' IN BOOLEAN MODE) * 3) + 
       (MATCH(keywords) AGAINST ('+diabetes' IN BOOLEAN MODE) * 2) + 
       (MATCH(abstract) AGAINST ('+diabetes' IN BOOLEAN MODE) * 1.5) AS relevance
FROM manuscripts
WHERE MATCH(title, keywords, abstract) AGAINST ('+diabetes' IN BOOLEAN MODE)
ORDER BY relevance DESC;
```

### B. Phonetic Terminology Handler (PHP)
```php
<?php
// Handle medical misspellings (e.g., Pneumonia vs. Numonia)
$searchTerm = "Numonia";
$phoneticKey = metaphone($searchTerm);

// Query would look for manuscripts with matching phonetic keys in a 'phonetic_index' table
```

### C. Zero-Inline Compliance Check
To find any remaining inline styles in the project:
`grep -r 'style="' . --exclude-dir=node_modules`

---

## 3. Brainstorming: The "SIQ™" Scoring Weights
- **Credential Weight:**
  - *Board Certified MD:* 1.2x
  - *PhD Researcher:* 1.0x
  - *Resident/Post-doc:* 0.7x
  - *Student:* 0.3x
- **Volume Weight:** Users who have published more peer-reviewed articles have slightly higher weight (capped at 1.5x).

---

## 4. Pending POCs (Proof of Concepts)
- [ ] **DOI Metadata Fetcher:** Implementation using Crossref REST API.
- [ ] **State Machine Visualizer:** A small script to track manuscript transitions in the DB.
- [ ] **PDF Generator:** Comparing `Dompdf` vs. `TCPDF` for medical symbol support (Alpha/Beta/Gamma).

---

*Generated for Learning & Development | Continuous Engineering Log*

