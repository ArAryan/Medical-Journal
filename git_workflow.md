# Medical Journal: Git Workflow & GitHub Integration

This document defines the standard operating procedures for code management, remote synchronization, and medical-grade software integrity.

## 1. Local Initialization
Initialize your project root using PowerShell or Bash:

```powershell
# Initialize git repository
git init

# (Optional) Create .gitignore for XAMPP environments
# - /vendor
# - /node_modules
# - config.local.php
# - uploads/ (Above web root)
```

---

## 2. Staging & Committing (The Clinical Standard)
Commits must be atomic, descriptive, and follow a standard prefixing system.

```powershell
# Stage all changes
git add .

# Commit with a clear "Feature," "Fix," or "Refactor" prefix
git commit -m "feat: implement weighted search logic for medical terminology"
```

### Commit Types:
- `feat`: A new feature (e.g., submission wizard).
- `fix`: A bug or security patch.
- `refactor`: Code changes that neither fix a bug nor add a feature (e.g., Zero-Inline CSS migration).
- `docs`: Documentation updates.
- `perf`: Performance improvements.

---

## 3. GitHub Remote Push
Follow these steps to connect your local environment to a remote GitHub repository.

1. **Create Repository on GitHub:**
   - Name: `Medical-Journal-Alpha`
   - Visibility: `Private` (Recommended for sensitive medical systems).
2. **Link Local to Remote:**
   ```powershell
   git remote add origin https://github.com/USER/Medical-Journal-Alpha.git
   git branch -M main
   ```
3. **Execute Initial Push:**
   ```powershell
   git push -u origin main
   ```

---

## 4. Branching Strategy: Feature-Driven Development (FDD)
Never develop directly on the `main` branch. Use a feature-branch workflow for stability.

### Workflow Steps:
1. **Create Feature Branch:**
   `git checkout -b feature/submission-ui`
2. **Commit Changes:**
   `git add .`
   `git commit -m "feat: develop multi-step wizard UI"`
3. **Merge back to Main (via Pull Request or Local Merge):**
   `git checkout main`
   `git merge feature/submission-ui`
   `git push origin main`
4. **Cleanup:**
   `git branch -d feature/submission-ui`

---

## 5. Security & Privacy Protocols
> [!CAUTION]
> **Data Leakage Risk:** NEVER commit sensitive database credentials (`db_conn.php`) or clinician personal IDs.
> Use environment variables or a `config.local.php` file excluded via `.gitignore`.

---

*Generated for Learning & Development | Version 1.1 - Clinical Engineering*

