# HummingBirdCafe Sri Lanka — Project Instructions

## 1. Project identity

Project: HummingBirdCafe Sri Lanka

Build a responsive cafe management and customer ordering system for one cafe initially. Keep the design and database extensible for additional floors or branches later, but do not build multi-branch complexity unless approved.

## 2. Product scope

### Customer-facing features

- Browse food and beverage categories and products.
- View product descriptions, images, availability and current prices.
- Place dine-in orders.
- Place takeaway orders and select a pickup time where enabled.
- Make advance dine-in reservations.
- View an interactive cafe floor plan and select available tables/seats.
- Choose the number of guests/chairs without exceeding table capacity.
- View bookings and order history.
- Earn loyalty points for eligible completed orders.
- View points balance and points transaction history.
- Redeem points against eligible orders.
- View active offers.
- Receive booking, order and promotional notifications.

### Admin features

- Dashboard with operational summaries.
- Manage floors and floor-plan images.
- Place, move, number and configure tables on the floor plan.
- Manage bookings and booking statuses.
- Manage menu categories, products, images, prices and availability.
- Manage dine-in and takeaway orders.
- Manage customers.
- Manage ingredients and consumable stock.
- Manage suppliers and stock receiving.
- Record stock movements and adjustments.
- Manage machines and equipment as assets, separately from consumable inventory.
- Record equipment condition, location and maintenance history.
- Manage recipes and ingredient quantities per menu item in a later inventory milestone.
- Manage loyalty rules, points transactions and redemption.
- Manage offers and promotions.
- Manage notifications.

## 3. Technology — mandatory

- Full-stack Laravel application.
- Laravel Blade for server-rendered pages and reusable Blade partials/components.
- Bootstrap 5 for styling and responsive layout.
- JavaScript and jQuery AJAX for asynchronous page interactions.
- MySQL.
- Laravel Eloquent ORM for database queries and relationships.
- Laravel named routes for all application routes.
- Use Laravel's built-in authentication/security features where suitable.

Do not introduce React, Inertia, Vue, Tailwind CSS, Livewire, or another frontend framework unless the project manager explicitly approves the change.

## 4. AJAX and partial-refresh rules

- Do not reload the entire page for routine actions such as filtering, searching, pagination, opening a modal, changing a status, or refreshing a table/list.
- Return JSON or rendered Blade partial HTML from Laravel controller endpoints.
- Replace only the relevant DOM container with the returned partial.
- Use a consistent AJAX response structure and error handling.
- Show loading, empty, success and error states.
- Preserve filters and pagination state where appropriate.
- Use delegated jQuery event handlers for controls that are inserted dynamically.
- Include CSRF protection for state-changing requests.
- For form validation errors, show field-level messages and a useful summary without a full-page refresh.
- A full-page navigation is acceptable when the user intentionally opens a different page or when a full navigation is required.

## 5. Named-route rules

- Define routes with meaningful names in `routes/web.php` (and other route files only when justified).
- Generate URLs using Laravel's `route()` helper.
- Do not hardcode route path strings in JavaScript, AJAX calls, forms or links.
- For JavaScript, expose generated named-route URLs through Blade data attributes or a safely encoded JavaScript route configuration.
- Keep route names consistent, for example `admin.products.index`, `admin.products.store`, `admin.bookings.update`.
- Use route model binding where it makes the code clearer and safer.

## 6. Backend and code organization

- Put business logic in controllers, as requested by the project owner.
- Use focused controllers and small private controller methods where useful.
- Do not create service classes, repository classes, action classes or unnecessary abstraction layers unless approved.
- Use Form Request classes only when they materially improve validation organization; otherwise use controller validation consistently.
- Use Eloquent models for data access and relationships.
- Avoid raw SQL unless there is a clear performance or query-complexity reason.
- Use database transactions for operations that must succeed or fail together, including reservation creation, order completion, loyalty redemption and stock movements.
- Use policies/gates or middleware for authorization.
- Keep controllers readable; do not put unrelated modules into one large controller.

## 7. Eloquent relationship rules

- Define relationships in Eloquent models using the appropriate `belongsTo`, `hasMany`, `belongsToMany`, `hasOne` or polymorphic relationship.
- Use relationship methods rather than manually joining tables for ordinary application operations.
- Avoid N+1 queries with eager loading.
- Define casts for dates, decimals, booleans and structured JSON fields as appropriate.
- Use database foreign keys and indexes.
- Document important relationship choices in `docs/architecture/`.

## 8. Comment convention

- Use single-line comments only.
- Do not write block comments.
- Do not write PHPDoc comment blocks.
- Prefer clear naming and readable code over excessive comments.
- When a comment is necessary, use one-line `//` comments in PHP/JavaScript or one-line `<!-- -->` comments in Blade/HTML.

## 9. Design direction

Use a modern, warm, premium cafe visual identity.

Suggested starting palette:
- Espresso: `#3B2A24`
- Coffee: `#6F4E37`
- Caramel: `#B8875B`
- Warm beige: `#E9D8C3`
- Oat cream: `#F5EFE6`
- Ivory: `#FFFCF7`
- Light ash: `#E8E8E5`
- Charcoal: `#292724`
- Muted sage accent: `#78866B`

Use accessible contrast. Do not use every color everywhere. Keep surfaces calm and use coffee/espresso tones for primary actions and selected states. Validate colors and typography with the UX/UI skill and design review.

## 10. Inventory business rules

- Consumable ingredients are stock items measured in units such as g, kg, ml, L, pieces or packs.
- Machines and equipment are fixed assets, not ingredient stock.
- Stock changes must be recorded as movements; do not silently overwrite stock balances.
- Keep purchase/receiving cost history.
- Support minimum stock levels and expiry dates where applicable.
- Recipe-based automatic ingredient deductions are a later milestone and must be traceable to completed orders.
- Never deduct ingredients merely because an order was created if the agreed rule is to deduct on preparation/completion. Confirm the deduction point before implementing recipes.

## 11. Booking and table rules

- A floor can have a floor-plan image.
- A table belongs to a floor and has a unique table code/number within the agreed scope.
- Store marker positions relative to the image using normalized percentages or another responsive coordinate system.
- Table capacity is the maximum number of guests/chairs.
- A booking must not exceed table capacity.
- Prevent overlapping active reservations for the same table and time interval on the backend, inside a database transaction.
- Frontend availability is only a display aid; backend validation is authoritative.
- Decide and document booking duration, buffer time, cancellation rules and statuses before implementation.
- Support more than one table per booking only if the product owner approves that business rule.

## 12. Ordering and loyalty rules

- Orders must distinguish dine-in and takeaway.
- Dine-in orders must be associated with the relevant booking/table when applicable.
- Store item name, unit price and quantity snapshots in order items so historical orders do not change when menu prices change.
- Points must be recorded as immutable earning/redemption transactions.
- Do not allow a negative points balance.
- Define when points are earned (recommended: after an order is completed and eligible payment is confirmed).
- Define redemption conversion, limits, expiry and offer stacking before implementing redemption.
- Card payment gateway integration is out of initial scope. Keep payment method/status fields extensible without collecting or storing card details.

## 13. Security and quality

- Validate all user input server-side.
- Authorize every admin operation.
- Escape output in Blade.
- Protect state-changing routes with CSRF.
- Do not expose secrets or API keys.
- Use database transactions for multi-step business operations.
- Add automated tests for booking conflicts, capacity, order totals, points and inventory movements.
- Do not claim a feature is complete until tests and QA checks pass.

## 14. AI team collaboration

- `cafe-designer` owns design documentation only.
- `cafe-developer` owns implementation and technical documentation.
- `cafe-qa` tests and reports defects; it must not fix application code.
- The main agent coordinates and delegates.
- The project manager (user) approves scope, designs, architecture and milestone completion.
- Each agent must read this file and the relevant documents before working.
- Agents must not silently change approved requirements.

## 15. Current working rule

Work in small, reviewable tasks. Before implementation, inspect the existing repository, Laravel version, installed packages and current code. Never assume the project is empty or overwrite existing work.
