# Technical Architecture — Planning Baseline

This is a planning document, not permission to implement every module immediately. The developer must inspect the actual Laravel project and propose version-compatible details before coding.

## Application style

Full-stack Laravel monolith:
- Laravel routes/controllers.
- Blade views and partials.
- Bootstrap 5.
- jQuery AJAX.
- MySQL.
- Eloquent models and relationships.

Avoid separate frontend/backend applications for the initial release.

## Request lifecycle

1. Browser requests a named Laravel route.
2. Route middleware authenticates and authorizes the request.
3. Controller validates input.
4. Controller performs business logic using Eloquent.
5. Controller returns a Blade view, partial HTML or JSON.
6. For AJAX, jQuery updates only the relevant component/container.
7. UI displays success or validation/error feedback.

## Route conventions

Use named routes such as:
- `customer.menu.index`
- `customer.bookings.store`
- `customer.orders.store`
- `admin.dashboard`
- `admin.floors.index`
- `admin.tables.store`
- `admin.bookings.index`
- `admin.products.index`
- `admin.inventory.ingredients.index`

These are naming examples. Confirm route naming before implementation.

Never hardcode URL paths in JavaScript. Render generated route URLs from Blade into `data-*` attributes or a safely encoded route map.

## Controller conventions

- One focused controller per functional area.
- Business logic stays in controllers as requested.
- Use Eloquent models and relationships.
- Use transactions for multi-record business operations.
- Keep validation and authorization explicit.
- Do not introduce service/repository layers without approval.

## Blade and AJAX conventions

- Full page views provide the initial page structure.
- Reusable partials render table rows, lists, cards, forms or dashboard widgets.
- AJAX endpoints return JSON or partial HTML.
- Replace only the target component.
- Use delegated jQuery handlers after partial replacement.
- Include CSRF tokens for state-changing requests.
- Do not use full page reloads for normal CRUD/filter/status interactions.

## Data integrity

- Use foreign keys and indexes.
- Use decimal columns for currency, not floating-point.
- Snapshot product name and unit price in order items.
- Store booking start/end timestamps.
- Record inventory movements.
- Record loyalty transactions.
- Use transactions and locking/constraint strategies for concurrent reservations and redemptions.

## Proposed model groups

Final model/table names must be designed after reviewing the requirements and ERD.

Identity:
- User
- CustomerProfile (if customer-specific data requires it)

Floor:
- Floor
- CafeTable

Booking:
- Booking
- BookingTable (only if multiple tables per booking are approved)

Menu:
- ProductCategory
- Product

Ordering:
- Order
- OrderItem
- OrderStatusHistory (if approved)

Inventory:
- Ingredient
- Unit
- Supplier
- StockReceipt
- StockReceiptItem
- StockMovement

Equipment:
- EquipmentCategory
- EquipmentAsset
- EquipmentMaintenance

Recipes:
- Recipe
- RecipeItem (later milestone)

Loyalty:
- LoyaltyAccount
- LoyaltyTransaction

Offers:
- Offer
- OfferRedemption

Notifications:
- Use Laravel notifications where appropriate.

## Relationship design

Use Eloquent relationships for ordinary application operations. The developer must document each model's relationships and use eager loading when listing related records.

## Security

- Authentication and authorization.
- CSRF protection.
- Server-side validation.
- Safe file upload validation and storage.
- Output escaping in Blade.
- Rate limiting for sensitive endpoints where appropriate.
- Never store card numbers or CVV.
