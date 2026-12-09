# OMRAN YAADAK — Project Master

## 1. Project identity
- Project name: OMRAN YAADAK (عمران یدک)
- Purpose: Build a professional, fast, intelligent e-commerce platform for automotive spare parts.
- This repository is the canonical shared source of truth for project documentation and code.
- Keep this project separate from NOVA-WIN and all other repositories.

## 2. Business scope
- Vehicle coverage: Iranian, Chinese, Japanese, Korean, European, and other imported vehicles.
- Sales channels: retail and wholesale, including repair shops and parts retailers.
- Supply sources: the business's own inventory and external suppliers.
- The catalog must support products that are in stock, supplier-sourced, or temporarily unavailable.

## 3. Critical catalog and fitment requirements
- A part may fit multiple vehicle makes, models, generations, years, trims, engines, and variants.
- A vehicle may accept many parts. Model this as a deliberate many-to-many fitment relationship.
- Support OEM numbers, manufacturer part numbers, alternative numbers, and cross-reference numbers.
- Search should support part name, SKU, OEM/reference number, and vehicle selection.
- Never invent or infer vehicle compatibility from an AI guess. Fitment must come from verified, curated data and be clearly marked when unverified.
- Preserve source/provenance for fitment and cross-reference records where practical.

## 4. Current implementation direction
- Current preferred site direction: WordPress with custom modular code, using the Code Snippets plugin.
- Use the default lightweight WordPress theme unless a documented requirement justifies changing it.
- Do not use Elementor.
- WooCommerce is not part of the current plan; do not introduce it without explicit approval.
- Build custom modules incrementally and keep them maintainable.
- This is the current direction, not a claim that implementation is complete. Confirm before making major architectural changes.

## 5. Quality requirements
- Prioritize speed, security, responsive mobile UX, accessibility, maintainability, and clear Persian-language UX.
- Use AJAX where it materially improves the workflow; avoid unnecessary complexity.
- Validate and sanitize all inputs; escape output; enforce authorization and nonces for state-changing WordPress actions.
- Do not store credentials, API keys, passwords, private tokens, or customer secrets in this repository.
- Do not publish unverified compatibility, stock, price, or delivery claims.

## 6. AI and cost policy
- Desired workflow: Claude as the initial working model, with the ability to continue through ChatGPT, Gemini, Z.ai, or local Ollama when Claude usage is exhausted.
- Prefer free tools and free/local model endpoints.
- Paid APIs and paid usage must remain disabled unless the owner explicitly approves the specific provider, cost, and use.
- A Claude Project's GitHub integration is a context/sync mechanism, not an automatic model failover router. Do not claim automatic failover exists unless separately implemented and tested.

## 7. Repository baseline (2026-12-09)
- Repository: https://github.com/habibsahne-cmd/OMRANYADAK
- Default branch: main
- Repository was empty before these starter documents.
- No application code has been implemented in this repository yet.
- Hosting/domain and WordPress preparation have been discussed as already arranged; verify actual environment details before deployment.

## 8. Working rule
Before implementation, review AI_INSTRUCTIONS.md, CURRENT_STATUS.md, TASK_QUEUE.md, DECISIONS.md, and HANDOFF.md. Update relevant project records after meaningful changes.
