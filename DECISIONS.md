# Architecture and Product Decisions

Record decisions here with date, status, rationale, and owner approval. Do not silently reverse an approved decision.

## D-001 — Project identity
- Date: 2026-12-09
- Status: Confirmed
- Decision: This repository is exclusively for OMRAN YAADAK (عمران یدک), an automotive spare-parts e-commerce project.
- Rationale: Keep project context, code, and AI collaboration separate from NOVA-WIN.

## D-002 — Current website implementation direction
- Date: 2026-12-09
- Status: Current owner direction; reconfirm before major architecture changes
- Decision: Use WordPress with custom modular code via Code Snippets; keep the default lightweight WordPress theme; do not use Elementor; do not introduce WooCommerce at this stage.
- Rationale: Prefer a fast, custom, lean implementation.
- Constraint: Do not migrate to Laravel or another platform without explicit owner approval.

## D-003 — Free-first AI/tooling policy
- Date: 2026-12-09
- Status: Confirmed
- Decision: Prefer free and local options. Paid API usage requires explicit owner approval for the provider and cost.
- Rationale: Respect the project budget.

## D-004 — GitHub as shared project source
- Date: 2026-12-09
- Status: Confirmed
- Decision: Use this private GitHub repository as the canonical source for project code, decisions, status, tasks, and AI handoffs.
- Constraint: Each AI service must be separately authorized; repository access in one service does not imply access in another.

## D-005 — Fitment data integrity
- Date: 2026-12-09
- Status: Confirmed requirement
- Decision: Vehicle compatibility must be represented explicitly and backed by verified data. Do not publish AI guesses as confirmed fitment.
- Rationale: Incorrect part compatibility can cause financial loss, returns, and safety problems.

## D-006 — AI quota continuity
- Date: 2026-12-09
- Status: Desired capability; not implemented
- Decision: The owner wants to continue work with another model when Claude usage is exhausted.
- Constraint: Claude.ai Projects GitHub sync does not itself provide automatic model routing or quota failover. Any router would be a separate system and must use separately available/authorized API or local endpoints.
