OMRAN YAADAK — PROJECT ARCHITECTURE

Version: 1.0
Status: Initial Architecture
Project: Omran Yadak Automotive Parts Store

1. Project Overview

Build a professional automotive spare parts and accessories commerce platform.

The platform must support:

- Retail customers
- Wholesale customers
- Repair shops and business partners
- Multiple suppliers
- Own warehouse inventory
- Supplier-based sourcing

The platform must be scalable, modular, secure and maintainable.

2. Technology Foundation

Current implementation direction:

- WordPress
- MySQL
- Custom PHP modules
- JavaScript
- CSS
- Code Snippets Pro

Restrictions:

- No Elementor.
- No heavy page builders.
- No WooCommerce in the initial implementation.
- Use the default WordPress theme as a lightweight foundation.
- Do not introduce additional frameworks without approval.

All technology decisions must remain consistent with MASTER-INSTRUCTIONS.md.

3. Core Architecture

Use a modular architecture named:

OMRAN CORE

Each module must have:

- A clear responsibility
- Defined dependencies
- Unique naming prefixes
- Independent versioning
- Documented integration points

Avoid duplicate functionality and tightly coupled modules.

4. Main Business Modules

4.1 Vehicle Catalog

- Vehicle makes
- Models
- Generations
- Production years
- Engine specifications
- Vehicle identification and search

4.2 Parts Catalog

- Product categories
- Product brands
- Part numbers
- OEM numbers
- Equivalent part numbers
- Product images
- Technical specifications

4.3 Vehicle Compatibility

- Many-to-many relationship between vehicles and parts
- Compatibility by model, generation, year and engine
- Verified compatibility records
- Manual review of uncertain compatibility

AI must never independently approve technical compatibility.

4.4 Inventory Management

- Own warehouse stock
- Stock quantities
- Stock movements
- Reserved stock
- Minimum stock alerts
- Inventory history

4.5 Supplier Management

- Supplier profiles
- Supplier product lists
- Purchase prices
- Availability
- Procurement records
- Supplier performance history

4.6 Customer Management

- Retail customers
- Wholesale customers
- Repair shops
- Customer accounts
- Customer groups
- Purchase history

4.7 Pricing

- Retail prices
- Wholesale prices
- Customer-specific pricing where approved
- Discounts
- Price history

4.8 Orders and Sales

- Shopping cart
- Order management
- Order status
- Payment records
- Shipping
- Returns and cancellations

4.9 Administration and Reporting

- Dashboard
- Sales reports
- Inventory reports
- Supplier reports
- Customer reports
- User roles and permissions

5. Data Architecture

Use WordPress database facilities where appropriate.

Custom database tables may be introduced when required for:

- Large vehicle catalogs
- Part compatibility relationships
- Inventory transactions
- Supplier pricing
- Order-related business records

Database changes must be documented and reversible.

Never create duplicate tables or fields without reviewing the existing schema.

6. Search and Discovery

The storefront must support:

- Search by product name
- Search by OEM number
- Search by equivalent part number
- Search by vehicle
- Category filtering
- Brand filtering
- Compatibility-based filtering

Search performance must be considered from the beginning.

7. Security

Mandatory requirements:

- WordPress capability checks
- Nonce verification
- Input sanitization
- Output escaping
- Prepared SQL queries
- Secure file uploads
- Access control for administrative actions
- Protection against unauthorized data access

8. Performance

- Load assets only when needed.
- Minimize database queries.
- Use pagination.
- Optimize images.
- Avoid unnecessary dependencies.
- Use caching where appropriate.
- Keep mobile performance a priority.

9. Development Phases

Phase 1: Core architecture and database foundation.

Phase 2: Vehicle catalog and parts catalog.

Phase 3: Vehicle compatibility and search.

Phase 4: Suppliers and inventory.

Phase 5: Retail storefront and customer accounts.

Phase 6: Wholesale portal and business pricing.

Phase 7: Orders, payments and shipping.

Phase 8: Reporting and intelligent features.

Each phase requires approval before moving to the next.

10. AI Development Rules

Every AI assistant must:

- Read MASTER-INSTRUCTIONS.md.
- Read this architecture document.
- Review existing modules before writing new code.
- Preserve approved functionality.
- Avoid unnecessary rewrites.
- Deliver complete installation-ready code.
- Document dependencies and database changes.
- Explain how to install, activate, test and roll back each module.

11. Important Business Rule

Product-to-vehicle compatibility is a critical business function.

Never present uncertain compatibility as verified.

AI may assist with searching, matching and organizing data, but final technical approval must rely on verified catalog information or authorized human review.

END OF PROJECT ARCHITECTURE
