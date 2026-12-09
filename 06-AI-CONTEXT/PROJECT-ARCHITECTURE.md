OMRAN YAADAK

MASTER PROJECT ARCHITECTURE

Document Version: 2.0
Status: Approved
Project: OMRAN YAADAK
Platform: WordPress + PHP + MySQL
Development Architecture: Modular OMRAN CORE

---

1. Project Vision

OMRAN YAADAK is a professional, intelligent and high-performance automotive parts e-commerce platform.

The system must support:

- Online automotive parts sales.
- Vehicle and parts compatibility management.
- Product catalog and inventory management.
- Purchase and sales management.
- Supplier management.
- Invoices and financial operations.
- Customer accounts and dashboards.
- Marketplace integrations.
- SMS notifications.
- Business analytics and intelligent automation.

The system must be scalable, modular, secure and maintainable.

2. Approved Technology Stack

- WordPress as the application foundation.
- PHP for backend development.
- MySQL for database storage.
- JavaScript for frontend interactions.
- CSS for interface styling.
- Code Snippets Pro for manually installing and managing PHP modules.
- AJAX for internal navigation and dynamic operations.
- GitHub as the central source repository.

Restrictions

- Do not require Elementor.
- Do not require heavy page builders.
- Do not require WooCommerce unless explicitly approved.
- Use the default WordPress theme as the initial foundation.
- Do not introduce additional frameworks or dependencies without architectural justification and approval.

3. Core Architecture — OMRAN CORE

All modules must operate through a centralized architecture called:

OMRAN CORE

The core is responsible for:

- Module registration.
- Module identification and versioning.
- Dependency management.
- Module activation and deactivation.
- Shared services and utilities.
- Centralized configuration.
- Permission management.
- Error handling and logging.
- Database installation and migration coordination.
- Module health checks.

Each module must remain independent wherever possible.

Disabling one module must not break unrelated modules.

Core Rules

- Every module must have a unique ID.
- Every module must have a version.
- Every module must declare its dependencies.
- Shared functions must not be duplicated.
- Module conflicts must be detected and documented.
- Critical shared services must be managed centrally.

4. WordPress Administration Structure

The WordPress dashboard must contain clearly separated management sections.

4.1 OMRAN Settings

Central configuration for:

- Store information.
- Contact information.
- Currency and pricing.
- Tax configuration where applicable.
- General business settings.
- Language and regional settings.
- Security settings.
- Performance settings.
- External service credentials.

4.2 Header and Footer Management

Independent management of:

- Website header.
- Logo and branding.
- Main navigation.
- Search interface.
- Account links.
- Shopping cart indicator.
- Footer sections.
- Contact and social links.

4.3 Website Pages Management

Central management of website pages, including:

- Homepage.
- About us.
- Contact us.
- Product-related pages.
- Support pages.
- Custom landing pages.

Each page must support independently configurable sections.

Requirements:

- Enable and disable sections.
- Change section order.
- Configure section content.
- Inject approved reusable components.
- Manage page-specific settings.
- Preview changes before publication.

Do not require a heavy visual page builder.

4.4 Store Management

- Product catalog.
- Product categories.
- Product attributes.
- Product images.
- Brands.
- Vehicle compatibility.
- Pricing.
- Inventory.
- Shopping cart.
- Checkout.

4.5 User Management

- Registration.
- Login and logout.
- Mobile verification.
- Password recovery.
- Customer dashboard.
- Customer profile.
- Addresses.
- Order history.
- Invoices.
- Wishlist.
- Loyalty and wallet features.

The customer-facing account system must have an independently designed interface.

4.6 Purchase Management

- Purchase orders.
- Supplier records.
- Purchase invoices.
- Purchase returns.
- Purchase costs.
- Supplier balances.

4.7 Sales Management

- Customer orders.
- Sales processing.
- Order status management.
- Sales returns.
- Discounts.
- Payments.
- Customer balances.

4.8 Invoice Management

- Sales invoices.
- Purchase invoices.
- Pro forma invoices.
- Invoice numbering.
- Printable invoices.
- PDF output.
- Invoice history.
- Financial reporting.

5. Product Catalog Architecture

The central product catalog is the authoritative source for the store's own products.

Each product may contain:

- Product name.
- Unique internal ID.
- SKU.
- OEM number.
- Brand.
- Category.
- Description.
- Technical specifications.
- Images.
- Purchase price.
- Selling price.
- Inventory information.
- Supplier relationships.
- Vehicle compatibility.
- Product status.
- External marketplace identifiers.

Product Data Integrity

- Prevent duplicate products.
- Maintain product history where necessary.
- Track information sources.
- Separate verified and unverified information.
- Do not publish unverified compatibility information.
- Keep external marketplace data separate from authoritative internal product data.

6. Vehicle and Parts Compatibility

The platform must provide a structured vehicle database.

Possible fields:

- Manufacturer.
- Model.
- Generation.
- Production year.
- Engine.
- Trim or version.
- Technical identifiers where available.

Parts must be linked to compatible vehicles through explicit compatibility records.

Compatibility statuses:

- Verified.
- Pending verification.
- Rejected.
- Requires additional information.

AI-generated compatibility suggestions must never be treated as verified without an authorized review.

7. Inventory and Supplier Management

Inventory

- Multiple inventory locations where required.
- Available stock.
- Reserved stock.
- Incoming stock.
- Minimum stock levels.
- Stock movement history.
- Inventory adjustments.
- Low-stock alerts.

Suppliers

- Supplier profiles.
- Contact information.
- Supplier products.
- Purchase prices.
- Purchase history.
- Payment balances.
- Supplier performance records.

Inventory operations must be traceable.

8. Marketplace Integration Architecture

The platform must support two-way integration with external marketplaces.

Initial target platforms:

- Torob (ترب).
- Basalam (باسلام).
- Digikala (دیجی‌کالا).

Additional marketplaces may be integrated in the future.

8.1 Independent Connectors

Each marketplace must have an independent connector.

A connector is responsible for:

- Authentication.
- Product export.
- Product import where officially supported.
- Price synchronization.
- Inventory synchronization.
- Order synchronization where officially supported.
- External product identifiers.
- Error handling.
- Synchronization logs.
- Retry management.

One connector failure must not disable the entire store.

8.2 Two-Way Synchronization

The system must support:

Outbound synchronization:

- Sending approved store products.
- Updating product information.
- Updating prices.
- Updating inventory.
- Processing supported marketplace operations.

Inbound synchronization:

- Receiving available product information.
- Importing supported product data.
- Receiving supported orders.
- Recording external identifiers.
- Detecting duplicate products.
- Reviewing imported information.

8.3 Imported Product Approval

All imported products must initially enter:

Pending Review

An authorized administrator must review and approve products before publication in the store.

Imported information must not automatically overwrite verified internal product information.

8.4 Synchronization Rules

- Use official APIs and authorized integration methods.
- Follow each platform's permissions and technical limitations.
- Never assume that all marketplace features are available through an API.
- Support independent synchronization policies.
- Track price and inventory conflicts.
- Maintain synchronization history.
- Use background processing for large operations.
- Prevent duplicate requests and repeated imports.

9. SMS Gateway — Behin Payam

The system must include a dedicated SMS integration module for Behin Payam (بهین پیام).

Configuration

- API credentials.
- Connection settings.
- Sender number or approved sender identity.
- Test message functionality.
- Connection status.
- Secure credential storage.

SMS Features

- Login verification codes.
- Mobile number verification.
- Registration notifications.
- Order confirmation.
- Order status updates.
- Payment notifications.
- Invoice notifications.
- Inventory alerts.
- Promotional messages where legally permitted.
- Administrator notifications.

SMS Management

- Reusable message templates.
- Enable and disable individual message types.
- Message delivery reports where supported.
- Failed message tracking.
- Retry policies.
- Sending logs.

Implementation must follow the official Behin Payam API documentation.

10. Customer and Account Management

The customer account system must be independently designed.

Features:

- Registration.
- Login and logout.
- Mobile verification.
- Password recovery.
- Customer dashboard.
- Profile management.
- Address management.
- Order history.
- Invoice history.
- Wishlist.
- Customer support.
- Loyalty features.
- Wallet and credit features where approved.

All sensitive account operations must be authorized and logged appropriately.

11. E-commerce Features

The online store must support:

- Advanced product search.
- Filters and sorting.
- Product categories.
- Product detail pages.
- Vehicle-based product search.
- Product compatibility display.
- Shopping cart.
- Checkout.
- Discounts and coupon codes.
- Payment integration.
- Shipping options.
- Order tracking.
- Product reviews.
- Related product suggestions.
- Returns and refund workflows.

12. Financial Management

The financial architecture must support:

- Purchase records.
- Sales records.
- Purchase invoices.
- Sales invoices.
- Payment records.
- Refunds.
- Expenses.
- Supplier balances.
- Customer balances.
- Profit and loss reports.
- Transaction history.

Financial records must be traceable.

Completed financial transactions must not be silently overwritten or deleted. Corrections must be recorded through appropriate adjustment or reversal operations.

13. Intelligent Features

The system should support future intelligent services, including:

- Product recommendations.
- Related product suggestions.
- Intelligent search.
- Sales analysis.
- Inventory forecasting.
- Low-stock predictions.
- Customer behavior analysis.
- Automated business alerts.
- AI-assisted product descriptions.
- Customer support assistance.

AI Safety Rules

- AI suggestions must be distinguishable from verified data.
- AI must not independently approve product compatibility.
- AI must not change financial records without authorization.
- AI must not publish products without approval.
- Sensitive business operations require authorized confirmation.
- All automated actions must be logged.

14. Performance Architecture

Performance is a core requirement.

Requirements:

- Load only necessary modules.
- Load assets only on relevant pages.
- Avoid unnecessary database queries.
- Use appropriate database indexes.
- Use pagination for large datasets.
- Use caching where appropriate.
- Optimize images and font files.
- Minimize JavaScript and CSS.
- Avoid unnecessary external requests.
- Use background processing for heavy tasks.
- Prevent duplicate AJAX requests.
- Monitor slow database operations.

The system must remain responsive as products, customers and transactions increase.

15. AJAX and Navigation

All normal internal interactions must operate without full-page reloads.

This includes:

- Internal navigation.
- Search and filtering.
- Product operations.
- Forms.
- Shopping cart.
- Account operations.
- Dashboard updates.
- Notifications.
- Dynamic page sections.

Requirements:

- SPA architecture or equivalent AJAX-based navigation.
- Correct browser history.
- Direct URL support.
- Loading and error states.
- Server-side validation.
- Permission checks.
- CSRF protection.
- Proper request handling.

Refer to UI-UX-DESIGN-SYSTEM.md.

16. UI/UX and Typography

The complete interface must follow:

- Mobile-first design.
- Responsive layouts.
- Consistent components.
- Persian RTL support.
- Vazirmatn font.
- IRANYekan font.
- Centralized design tokens.
- Accessible forms and navigation.
- Fast and predictable interactions.

Refer to UI-UX-DESIGN-SYSTEM.md for detailed requirements.

17. Security and Permissions

Mandatory security requirements:

- Input validation.
- Appropriate sanitization.
- Output escaping.
- Nonce verification.
- Capability checks.
- Prepared SQL queries.
- Secure credential storage.
- Rate limiting where appropriate.
- Authentication protection.
- Audit logs for sensitive actions.
- Secure file uploads.
- Backup and recovery procedures.

Never trust frontend validation alone.

18. Snippet Delivery Architecture

Each major management section must be delivered as a separate Code Snippets Pro snippet.

Initial proposed structure:

ID| Snippet
001| OMRAN CORE
002| OMRAN SETTINGS
003| HEADER & FOOTER
004| PAGE MANAGEMENT
005| PRODUCT CATALOG
006| VEHICLE COMPATIBILITY
007| STORE & SHOPPING CART
008| USER ACCOUNT & DASHBOARD
009| INVENTORY MANAGEMENT
010| SUPPLIER MANAGEMENT
011| PURCHASE MANAGEMENT
012| SALES & ORDER MANAGEMENT
013| INVOICE MANAGEMENT
014| PAYMENT & SHIPPING
015| SMS — BEHIN PAYAM
016| MARKETPLACE CONNECTORS
017| DISCOUNTS & LOYALTY
018| CUSTOMER SUPPORT
019| SEO & CONTENT
020| REPORTS & INTELLIGENCE
021| SECURITY, LOGGING & BACKUPS

This is the initial module map. Internal submodules may be grouped where technically appropriate without sacrificing independent management.

Snippet Requirements

Every delivered snippet must include:

- Unique ID.
- Module name.
- Version.
- Complete source code.
- Dependencies.
- Installation instructions.
- Activation instructions.
- Configuration instructions.
- Test cases.
- Rollback instructions.

The OMRAN CORE must manage shared functionality and module dependencies.

No incomplete code may be presented as production-ready.

19. Database Architecture

Use dedicated, well-designed database tables for high-volume business data where appropriate.

Examples:

- Products.
- Product attributes.
- Vehicle records.
- Compatibility records.
- Inventory.
- Inventory movements.
- Suppliers.
- Purchase orders.
- Sales orders.
- Invoice records.
- Payments.
- Marketplace mappings.
- Synchronization logs.
- SMS logs.
- Audit logs.

Use WordPress native tables for appropriate WordPress entities.

Avoid storing all business data in generic post metadata.

All schema changes must be versioned and documented.

20. GitHub and AI Collaboration

GitHub is the central source of truth.

All AI assistants must:

- Read the project reference documents before implementation.
- Follow the same architecture.
- Use the latest committed code.
- Avoid conflicting changes.
- Document modifications.
- Respect approved decisions.
- Never claim unexecuted tests have passed.

Only reviewed and approved changes may enter the production branch.

21. Development Roadmap

Phase 1 — Foundation

- Project structure.
- OMRAN CORE.
- Module registry.
- Shared services.
- Configuration system.
- Permission system.
- Logging.

Phase 2 — Administration and Interface

- Admin navigation.
- OMRAN settings.
- Header and footer.
- Page management.
- Reusable interface components.

Phase 3 — Product Management

- Product catalog.
- Categories and brands.
- Vehicle database.
- Compatibility management.
- Supplier product records.

Phase 4 — Store and Customers

- Frontend store.
- Search and filters.
- Product pages.
- Shopping cart.
- Checkout.
- Customer accounts.
- Customer dashboard.

Phase 5 — Business Operations

- Inventory.
- Suppliers.
- Purchase management.
- Sales management.
- Invoices.
- Payments and shipping.

Phase 6 — External Integrations

- Behin Payam SMS.
- Payment gateways.
- Shipping services.
- Torob.
- Basalam.
- Digikala.

Phase 7 — Intelligence and Optimization

- Analytics.
- Recommendations.
- Intelligent search.
- Business automation.
- Performance optimization.
- Security testing.

22. Final Architectural Rules

1. OMRAN CORE is the central foundation.
2. Every major management section must be independently manageable.
3. Every major section must be delivered as a complete, separately identifiable snippet.
4. Shared functionality must be centralized.
5. The central product catalog is the authoritative source for internal products.
6. Marketplace connectors must be independent and support authorized two-way operations.
7. Imported products require administrator approval.
8. Behin Payam must be integrated through a dedicated SMS module.
9. AJAX is mandatory for normal internal interactions.
10. Vazirmatn and IRANYekan must be supported.
11. Security, performance and maintainability are mandatory.
12. All AI assistants must follow the same approved reference documents.
13. No architectural change may be made silently.
14. No feature may be declared complete without appropriate verification.

---

END OF MASTER PROJECT ARCHITECTURE
