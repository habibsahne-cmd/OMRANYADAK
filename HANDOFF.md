# Cross-Model Handoff

Last updated: 2026-12-09

## Project
OMRAN YAADAK (عمران یدک) — automotive spare-parts e-commerce.

## Current phase
Repository bootstrap and project-context setup. No application code has been written in this repository yet.

## Completed
- Created the initial shared project documentation.
- Recorded the current WordPress/custom-code direction and free-first AI policy.
- Defined the critical requirement for verified vehicle/part fitment data.

## Files
- PROJECT_MASTER.md — business scope, requirements, and project baseline.
- AI_INSTRUCTIONS.md — instructions for all AI contributors.
- CURRENT_STATUS.md — current progress and gaps.
- TASK_QUEUE.md — provisional work queue.
- DECISIONS.md — recorded owner direction and constraints.
- HANDOFF.md — this cross-model handoff.

## Pending owner action
1. Add this private GitHub repository to the OMRAN YAADAK project in Claude.ai using Project Knowledge (+ → GitHub).
2. Authorize Claude's GitHub integration for this repository if prompted.
3. Select/sync the starter files and confirm that Claude can read them.

## Next action after sync
Agree on the first implementation milestone. Before writing code, inspect the live WordPress environment and document its actual versions, theme, plugins, and safe deployment/backup workflow.

## Important constraints
- Current direction is WordPress + custom modular code snippets, default lightweight theme, no Elementor, no WooCommerce unless explicitly approved.
- No verified fitment dataset or application code exists in this repository yet.
- Prefer free/local tools. No paid API use without explicit approval.
- No automatic Claude-to-other-model failover is currently implemented.
- Do not store credentials or secrets in GitHub.

## For the next AI model
Read PROJECT_MASTER.md, AI_INSTRUCTIONS.md, CURRENT_STATUS.md, TASK_QUEUE.md, and DECISIONS.md before acting. Continue from this handoff; do not assume access to previous chat history.
