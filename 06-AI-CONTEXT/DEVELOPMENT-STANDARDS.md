DEVELOPMENT STANDARDS

OMRAN YAADAK — Coding, Security & Quality Standards

Document Version: 1.0
Status: Approved Baseline

---

1. General Development Principles

All development must follow these principles:

- Clean, readable and maintainable code.
- Modular and reusable architecture.
- Security-first development.
- Performance-oriented implementation.
- No unnecessary dependencies.
- No duplicated functionality.
- Consistent naming conventions.
- Compatibility with the approved WordPress environment.

Never sacrifice security or maintainability for faster implementation.

2. Technology Stack

Approved technologies:

- WordPress as the application foundation.
- PHP for backend development.
- MySQL for data storage.
- JavaScript for frontend interactions.
- CSS for styling.
- Code Snippets Pro for manually installing PHP modules.
- AJAX for asynchronous operations.

Do not introduce Laravel, React, Vue, Node.js or other frameworks into the production architecture without explicit approval.

3. Modular Architecture

The project must use a centralized core architecture named:

OMRAN CORE

Requirements:

- Each module must have a unique identifier.
- Modules must be independent wherever possible.
- Shared functions must be centralized.
- Avoid duplicate function and class names.
- Use prefixes and namespaces to prevent conflicts.
- Modules must communicate through defined interfaces.
- Disabling one module must not break unrelated modules.
- Dependencies must be documented.

Every module must declare:

1. Module name.
2. Module ID.
3. Version.
4. Dependencies.
5. Database requirements.
6. AJAX actions.
7. Permissions.
8. Installation instructions.
9. Testing instructions.

4. PHP Coding Standards

- Follow WordPress PHP coding conventions where applicable.
- Use meaningful function and variable names.
- Avoid global variables unless necessary.
- Use classes and namespaces when appropriate.
- Avoid unnecessary database queries.
- Handle errors explicitly.
- Keep backend logic separate from presentation logic.
- Never expose sensitive information.

For Code Snippets Pro:

- Provide PHP code without the opening "<?php" tag.
- Clearly identify the execution scope.
- Avoid duplicate declarations.
- Ensure safe activation and deactivation.
- Provide complete, self-contained code when practical.

5. JavaScript Standards

- Use modern JavaScript.
- Avoid unnecessary global variables.
- Use modular and reusable functions.
- Prevent duplicate event listeners.
- Handle asynchronous requests properly.
- Handle network and server errors.
- Avoid blocking the main interface.
- Keep JavaScript independent from PHP implementation details.

All internal interactions must comply with "UI-UX-DESIGN-SYSTEM.md".

6. Database Standards

- Use MySQL-compatible database structures.
- Use "$wpdb" for WordPress database operations.
- Use "$wpdb->prepare()" for queries containing dynamic values.
- Use appropriate indexes.
- Use unique constraints where required.
- Avoid unnecessary database tables.
- Define relationships and data ownership clearly.
- Use transactions when multiple database changes must succeed or fail together.
- Document schema changes and migrations.

Never assume that user-submitted data is safe.

7. Security Standards

Security is mandatory.

Input Handling

- Validate all incoming data.
- Sanitize data according to its intended use.
- Never trust browser-side validation alone.

Output Handling

- Escape output using appropriate WordPress escaping functions.
- Prevent XSS vulnerabilities.

Authorization

- Check user capabilities on every protected operation.
- Never rely only on hidden buttons or frontend permissions.

AJAX Security

- Use WordPress nonces.
- Verify permissions server-side.
- Validate all parameters.
- Return structured responses.
- Prevent unauthorized operations.

Database Security

- Use prepared queries.
- Never concatenate untrusted input into SQL.
- Protect sensitive records.

8. AJAX and Navigation Standards

- No full-page reload for normal internal interactions.
- Use asynchronous requests for data operations.
- Maintain browser history correctly.
- Support direct URLs.
- Handle loading, success and failure states.
- Prevent duplicate requests where necessary.
- Ensure server-side validation and authorization.

Refer to "UI-UX-DESIGN-SYSTEM.md" for the complete interaction requirements.

9. Code Delivery Requirements

Every code delivery must include:

1. Module name and version.
2. Purpose and functionality.
3. Dependencies.
4. Complete code.
5. Installation instructions.
6. Activation instructions.
7. Configuration requirements.
8. Test cases.
9. Expected results.
10. Rollback or removal instructions.

Never provide incomplete code while presenting it as production-ready.

Clearly identify any placeholders or assumptions.

10. Testing and Quality Assurance

Before declaring a module complete, evaluate:

- PHP syntax.
- JavaScript errors.
- Database operations.
- Security and authorization.
- AJAX functionality.
- Mobile responsiveness.
- Browser navigation.
- Module conflicts.
- Performance.
- Error handling.

Testing must be performed whenever the required environment is available.

If a test has not actually been executed, explicitly state that it has not been tested.

Never claim successful testing without evidence.

11. Version Control

Use GitHub as the central source repository.

Requirements:

- Keep source code organized.
- Use meaningful commit messages.
- Version every module.
- Document significant changes.
- Avoid overwriting approved code without review.
- Keep backups before major modifications.
- Record database migrations.
- Maintain a clear development history.

12. AI Collaboration Rules

Multiple AI assistants may contribute to this project.

All AI assistants must:

- Read the project reference documents before coding.
- Follow the same architecture and standards.
- Use GitHub as the shared source of truth.
- Avoid independently changing approved architectural decisions.
- Identify conflicts before implementing changes.
- Explain assumptions.
- Document modifications.
- Never invent test results.
- Avoid duplicating work already completed by another assistant.

Only approved changes may become part of the production project.

13. Definition of Done

A module is complete only when:

1. Its requirements are documented.
2. Its architecture is consistent with OMRAN CORE.
3. Its code is complete.
4. Security checks are addressed.
5. Database changes are documented.
6. AJAX behavior is implemented correctly.
7. Tests are executed or outstanding tests are clearly identified.
8. Installation and rollback instructions are provided.
9. No known critical conflicts remain.
10. The module version and changes are recorded.

---

Final Rule: Security, correctness, maintainability and compatibility take priority over implementation speed. These standards apply to every current and future module of OMRAN YAADAK.
