# AI Collaboration Instructions — OMRAN YAADAK

These instructions apply to every AI model or human contributor working in this repository.

## Start every work session
1. Read PROJECT_MASTER.md.
2. Read CURRENT_STATUS.md, TASK_QUEUE.md, DECISIONS.md, and HANDOFF.md.
3. Inspect the existing repository before proposing or editing files.
4. Identify the current task and its acceptance criteria. If the task is ambiguous or would change an approved decision, ask the owner before proceeding.

## Source-of-truth rules
- GitHub is the canonical shared source of truth. Do not assume another model's chat history is available.
- Treat repository files and recorded decisions as authoritative over undocumented assumptions.
- Do not overwrite or restructure existing work without inspecting it and explaining the reason.
- Keep changes focused, modular, and compatible with the current architecture.
- Do not mix OMRAN YAADAK with NOVA-WIN.

## Engineering rules
- Current direction is WordPress + custom modular code snippets, default lightweight theme, no Elementor, and no WooCommerce unless the owner explicitly changes this decision.
- Do not silently migrate to Laravel, another CMS, or a different stack.
- For WordPress code, follow secure coding practices: capability checks, nonce verification, sanitization, validation, escaping, prepared database queries, and safe AJAX/REST permissions.
- Prefer small, testable modules and document installation order, dependencies, settings, and rollback steps.
- Do not claim code is tested unless it was actually tested. State the test performed and its result.
- Never fabricate product data, OEM references, vehicle fitment, inventory, supplier details, prices, or legal/compliance status.
- AI-generated fitment suggestions are not verified fitment data. Require reliable source evidence and explicit verification status.

## Cost and credentials
- Prefer free/local tools and endpoints.
- Do not call, configure, or recommend paid APIs as if approved. Keep paid API use disabled until the owner explicitly authorizes a named provider and budget.
- Never commit secrets, credentials, API keys, tokens, private customer data, or production database dumps.
- Use placeholders and an example environment file when configuration documentation is needed.

## Cross-model handoff
- Write durable progress into repository files, not only in chat.
- After meaningful work, update CURRENT_STATUS.md, TASK_QUEUE.md, and HANDOFF.md; update DECISIONS.md when a decision is made or changed.
- HANDOFF.md must state the exact completed work, changed paths, tests, known issues, next action, and any owner decision needed.
- Do not assume Claude, ChatGPT, Gemini, Z.ai, or local Ollama can see another model's conversation. The repository is the handoff mechanism.
- Do not claim that Claude Projects automatically switches models when its quota is exhausted.

## Communication
- Communicate with the owner in Persian unless asked otherwise.
- Give exact file paths, commands, and ordered steps.
- Separate verified facts, assumptions, and recommendations.
- Ask only the most important clarification when blocked.
