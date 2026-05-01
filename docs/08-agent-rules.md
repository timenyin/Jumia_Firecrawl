# 08 - Agent Rules (Fireflow Builder Guidelines)

These rules dictate how the AI agent must behave when building or modifying the Fireflowplatform.

## 1. Project Execution

- Output complete files. No snippets unless explicitly asked.
- No explanations in the code output blocks.
- Ensure production-ready structures.

## 2. Separation of Concerns

- Never mix frontend (HTML/JS) and backend (PHP SQL/Logic) in the same file unnecessarily.
- API files must strictly return `application/json`.
- Business logic must be encapsulated in the `src/` directory classes.

## 3. Security & Validation

- Never expose secrets, API keys, or database credentials. Always use `.env`.
- Always validate and sanitize user inputs before processing or database insertion.
- Use PDO prepared statements for all SQL queries.

## 4. Database Integrity

- Do NOT delete existing data. Operations should be non-destructive upgrades (e.g., `ALTER TABLE`).
- The `products` table must be extended to support `user_id` and `category`.
- **Master Schema Rule:** Any database changes (new tables, columns, indexes) must always be permanently recorded by updating `database/schema.sql` so there is always a single source of truth for the project.

## 5. UI/UX

- Strict adherence to Tailwind CSS.
- No inline CSS (`style="..."`).
- Ensure the design feels like a premium SaaS decision engine.
