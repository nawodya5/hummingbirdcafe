# HummingBirdCafe — Small-Team AI Workflow

## Roles

### Project manager (human)
- Owns product decisions.
- Approves requirements, designs and architecture.
- Chooses milestone priorities.
- Reviews changes and authorizes releases.

### cafe-designer
- Reads requirements.
- Uses an available UX/UI skill.
- Produces design documentation.
- Does not edit application source code.

### cafe-developer
- Inspects the existing Laravel repository.
- Implements approved tasks.
- Adds migrations, models, controllers, Blade views, Bootstrap styles and AJAX interactions.
- Writes automated tests.
- Reports actual test results.

### cafe-qa
- Reviews acceptance criteria.
- Tests completed features.
- Reports reproducible defects.
- Does not modify application source code.

## Sequential workflow

1. Project manager writes/approves requirements.
2. Designer creates user flows and screen specifications.
3. Project manager approves design.
4. Developer prepares technical architecture and database ERD.
5. Project manager approves architecture.
6. Developer implements one milestone.
7. QA tests the milestone.
8. Developer fixes defects.
9. QA retests.
10. Project manager approves milestone and Git merge/release.

## First milestones

### Milestone 0 — Project inspection and design
- Inspect repository and Laravel version.
- Confirm available UX/UI skill.
- Complete design documents.
- Approve design.

### Milestone 1 — Foundation and menu
- Authentication/authorization.
- Admin shell/dashboard.
- Categories and products.
- Price and availability management.

### Milestone 2 — Floor and bookings
- Floor image management.
- Table marker editor.
- Capacity management.
- Customer visual table selection.
- Booking conflict prevention.

### Milestone 3 — Orders
- Cart.
- Dine-in.
- Takeaway.
- Order management and status.
- Order item price snapshots.

### Milestone 4 — Inventory and equipment
- Ingredients and units.
- Suppliers and receiving.
- Stock movement ledger.
- Minimum stock indicators.
- Equipment assets and maintenance.

### Milestone 5 — Loyalty, offers and notifications
- Loyalty rules and transactions.
- Redemption.
- Offers.
- Notifications.

### Later
- Recipe-based stock deduction.
- Card payment gateway.
- Additional branches if needed.

## Task completion rule

A task is not complete merely because code was generated. It must have:
- Approved acceptance criteria.
- Implementation.
- Relevant automated tests.
- QA results.
- Project manager review.
