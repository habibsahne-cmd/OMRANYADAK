# Task Queue

Priorities are provisional. Reorder only when the owner agrees or a dependency makes the order necessary.

## P0 — Project foundation
- [ ] Connect the private GitHub repository to the OMRAN YAADAK Claude Project.
- [ ] Confirm the current WordPress version, hosting/PHP/MySQL versions, and available access method.
- [ ] Confirm the site's current theme and installed plugins; do not change them without need.
- [ ] Define the first milestone and acceptance criteria.
- [ ] Establish a safe development/staging workflow and backup/rollback procedure.

## P1 — Domain and data design
- [ ] Define vehicle taxonomy: make, model, generation, model year, trim, engine, and market/region as required.
- [ ] Define product catalog fields: SKU, title, description, brand, OEM number, alternate numbers, price, stock status, images, and supplier source.
- [ ] Design many-to-many vehicle-to-part fitment data.
- [ ] Define fitment verification status and evidence/provenance.
- [ ] Define own-stock versus supplier-sourced product workflows.
- [ ] Define retail and wholesale customer types and pricing rules.

## P2 — Storefront foundations
- [ ] Define information architecture and Persian navigation.
- [ ] Design mobile-first product and vehicle search.
- [ ] Define product listing, product detail, cart, checkout, and customer account requirements.
- [ ] Define performance, accessibility, SEO, and security acceptance checks.

## P3 — Integrations (only after requirements and owner approval)
- [ ] Evaluate payment, shipping, SMS/messaging, analytics, and supplier integrations.
- [ ] Evaluate AI-assisted search only with verified catalog/fitment grounding.
- [ ] Keep paid services disabled until explicit provider and budget approval.

## AI model continuity
- [ ] Document a reliable manual handoff process using HANDOFF.md.
- [ ] Evaluate free/local model options and their actual access limits.
- [ ] Design an API/local endpoint router only if the owner chooses a separate development interface and approves the required setup.
- [ ] Do not represent Claude.ai Projects as having automatic cross-model failover.
