# Admin Screen Specifications — HummingBirdCafe Sri Lanka

Screen-by-screen specification for the admin Blade views. Each screen lists its route, layout, components, columns, states and AJAX targets. All admin screens require authentication and admin authorisation.

## Global admin shell

**Layout file:** `resources/views/layouts/admin.blade.php`

```text
<a class="skip-link" href="#admin-main">Skip to content</a>
<div class="admin-shell">
  <aside id="admin-sidebar" class="admin-sidebar">brand, grouped nav, footer</aside>
  <div class="admin-body">
    <header class="admin-topbar">menu toggle, page title, search?, bell, account</header>
    <main id="admin-main" tabindex="-1">
      breadcrumbs
      page header (title, description, primary action)
      @yield('content')
    </main>
  </div>
</div>
<div id="flash-region" aria-live="polite"></div>
<div id="toast-region" aria-live="polite" aria-atomic="true"></div>
<div id="modal-root"></div>
```

**Sidebar**

- Width 260 px; espresso `#3B2A24` background; oat-cream text.
- Brand block 64 px high with logo and "HummingBirdCafe" wordmark, plus "Admin" label.
- Group labels: uppercase, 11 px, letter-spacing 0.08em, 60% opacity.
- Items 44 px high, 12 px horizontal padding, 8 px radius, 12 px gap between icon and label.
- Active: oat-cream background at 10% opacity, 3 px caramel left border, white text.
- Hover: white at 6% opacity.
- Badge for counts (e.g. new bookings) uses caramel background with espresso text.
- Footer: signed-in name and role, sign-out icon button.
- Collapse toggle on desktop persists in `localStorage`; collapsed width 76 px with icons and tooltips.

**Top bar**

- Height 64 px, ivory background, 1 px bottom border `#E8E8E5`.
- Left: menu toggle (below `lg`), breadcrumb or page title.
- Right: global search (optional, only if approved), notification bell with unread dot and count, account dropdown.
- Account dropdown: name, email, Profile, Sign out.

**Page header**

- H1 28 px, optional description 14 px muted, primary action right-aligned; stacks on mobile with the action full-width.

**Content**

- Padding 24 px desktop, 16 px mobile.
- Cards with 1 px border, 12 px radius, no heavy shadows.
- Max-width 1320 px, left-aligned inside the body.

**Responsive**

- `<992px`: sidebar becomes an offcanvas, top bar gains the menu button.
- `<768px`: page header stacks, tables become cards, filters collapse into a sheet, modals become full-screen sheets.
- Dense editors (floor editor, receiving) show a notice recommending a tablet or desktop, but remain operable.

## 1. Admin sign in

**Route:** `admin.login`

**Layout**

- Centred card 420 px on an oat-cream background with a subtle coffee-bean pattern.
- Brand above the card.
- Fields: email, password, remember.
- Primary "Sign in".
- Link "Go to customer site".

**States**

- Invalid: generic alert.
- Throttled: countdown.
- Non-admin: specific safe message.
- Session expired: info alert above the form.

## 2. Dashboard

**Route:** `admin.dashboard`

**Layout**

- Page header: "Dashboard", date range control, "Refresh" icon button.
- Summary row: 4 cards, each 3/12 desktop, 6/12 tablet, 12/12 mobile.
- Main grid: left 8/12 (bookings timeline, orders needing attention), right 4/12 (low stock, maintenance, recent activity).

**Summary cards**

| Card | Value | Sub-label | Link |
|---|---|---|---|
| Today's bookings | Count | Guests total | `admin.bookings.index` filtered today |
| Active orders | Count | New + preparing | `admin.orders.index` filtered active |
| Today's sales | Rs. total | Paid orders only | `admin.orders.index` filtered today/paid |
| Low-stock items | Count | Out-of-stock count | `admin.inventory.ingredients.index` filtered low |

- Each card: label 12 px uppercase, value 28 px semibold, sub-label 12 px muted, arrow icon.
- Loading: skeleton bars inside the card.
- Error: card shows "Unavailable" and a retry icon.

**Today's bookings timeline**

- Vertical list sorted by start time.
- Row: time, customer, guests, table, status badge, link.
- Current/next booking highlighted with a caramel left border.
- Empty: "No bookings for today." + "Create booking".

**Orders needing attention**

- Rows for New and Preparing orders, oldest first.
- Row: reference, type, table/pickup, elapsed time, total, status, "Open".
- Elapsed over 15 minutes shows an amber "Waiting 18 min" badge.
- Empty: "No orders waiting."

**Low stock**

- Rows: ingredient, balance/unit, minimum, status.
- Empty: "All ingredients are above minimum stock."

**Upcoming maintenance**

- Rows: asset, type, due date, condition.
- Overdue: red date.
- Empty: "No maintenance due in the next 30 days."

**Recent activity**

- Last 8 events: booking created, order completed, stock received, product updated.
- Each row has an icon, sentence and relative time.
- Only shown if activity logging is approved; otherwise omit the panel.

**Date filter**

- Presets: Today, Yesterday, Last 7 days, This month, Custom.
- Custom opens a date range picker.
- Changing the range updates all widgets via AJAX and the URL query string.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Date range change | `admin.dashboard.widgets` | GET | HTML partials | `#dashboard-widgets` |
| Refresh | same | GET | HTML | `#dashboard-widgets` |

**Acceptance criteria**

- No fabricated numbers.
- Each card links to the exact filtered list.
- Widget failure is isolated.

## 3. Bookings list

**Route:** `admin.bookings.index`

**Layout**

- Page header with "New booking" primary action.
- Filter bar: date range (default today), status multi-select, floor, table, search, "Clear".
- Result count and active filter chips.
- Desktop table, mobile cards.
- Pagination 20 per page.

**Table columns**

| Column | Content |
|---|---|
| Reference | Mono link to detail |
| Customer | Name + phone (phone hidden below `lg`) |
| Date & time | `29 Nov 2026`, `7:30 pm` |
| Guests | Number |
| Table | Code + floor |
| Status | Badge |
| Actions | View, quick confirm/cancel based on state |

**Status badges**

| Status | Style | Text |
|---|---|---|
| Pending | Amber tint | Pending |
| Confirmed | Sage tint | Confirmed |
| Arrived | Blue tint | Arrived |
| Completed | Neutral tint | Completed |
| Cancelled | Red tint | Cancelled |
| No-show | Red outline | No-show |

**Row actions**

- View always.
- Confirm for pending.
- Cancel for pending/confirmed.
- Actions collapse into a `⋯` dropdown below `md`.

**States**

- Loading: table skeleton with 8 rows.
- Empty: "No bookings match these filters." + Clear filters + New booking.
- Error: alert with retry; filters preserved.
- New booking arrives: a "1 new booking" pill appears above the table; clicking refreshes. No automatic reordering.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Filter/page | `admin.bookings.index` | GET (AJAX) | HTML partial | `#bookings-results` |
| Quick confirm | `admin.bookings.status` | PATCH | JSON + row HTML | row + toast |
| Quick cancel | `admin.bookings.status` | PATCH | JSON + row HTML | row + toast |

## 4. Booking detail

**Route:** `admin.bookings.show`

**Layout**

- Two columns: main 8/12, side 4/12.
- Header: reference, status badge, created time, actions.
- Main: customer card, booking card, linked orders, notes, status timeline.
- Side: table card, quick actions, policy summary.

**Customer card**

- Name, phone, email, customer since, points balance, link to customer.
- "Call" and "Email" actions using `tel:` and `mailto:`.

**Booking card**

- Date, start time, end time, duration, guests, floor, table, source (online/admin), special requests.
- "Change table" opens a modal with availability for the same interval.
- "Edit time" only if approved.

**Actions by status**

| Current | Allowed |
|---|---|
| Pending | Confirm, Cancel, No-show |
| Confirmed | Mark arrived, Cancel, No-show, Change table |
| Arrived | Complete, Cancel |
| Completed | View only |
| Cancelled | View only, Rebook |
| No-show | View only |

- Cancel opens a modal with reason select (Customer request, Cafe closure, Duplicate, Other) and note.
- Change table modal lists available tables with capacity ≥ guests; conflicting tables disabled with reason.

**Timeline**

- Created → Confirmed → Arrived → Completed, with timestamps and actor.
- Cancelled/no-show shown as a terminal branch.

**States**

- Conflict on table change: amber alert naming the conflicting booking.
- Stale action: `409`, reload detail with a message.
- Customer deleted: safe label.
- No linked orders: "No orders linked to this booking."

## 5. Floor list

**Route:** `admin.floors.index`

**Layout**

- Page header with "Add floor".
- Grid of floor cards, 3 per row desktop, 2 tablet, 1 mobile.
- Card: image thumbnail 16:9, name, table count, active badge, actions (Edit layout, Edit details, Deactivate).
- Empty: illustration + "Add your first floor".

**Add/edit floor modal**

- Fields: name (required, max 80, unique), description (optional, max 255), active toggle.
- Save button disabled while submitting.
- Validation inline.

**States**

- Image missing: placeholder with "No floor plan" and "Upload image".
- Delete blocked: modal explains table/booking dependencies and offers deactivate.
- Deactivate confirmation names the floor and states that customers will no longer see it.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Create floor | `admin.floors.store` | POST | JSON + card HTML | `#floor-grid` |
| Update floor | `admin.floors.update` | PATCH | JSON + card HTML | card |
| Deactivate | `admin.floors.status` | PATCH | JSON + card HTML | card |

## 6. Floor editor

**Route:** `admin.floors.edit`

**Layout**

- Full-width editor with a toolbar above the canvas and a properties panel on the right.
- Desktop: canvas flexible, panel 320 px fixed.
- Tablet: panel becomes a bottom sheet.
- Mobile: editor is read-only with a notice; use a larger screen.

**Toolbar**

- Back to floors.
- Floor name and active badge.
- Edit/View toggle.
- Add table.
- Undo/redo (optional).
- Zoom out, percentage, zoom in, reset (only if zoom is implemented).
- Save layout (primary), Cancel (secondary).
- Unsaved changes badge.

**Canvas**

- Checkerboard or oat-cream backdrop; image centred with `object-fit: contain`.
- Marker layer exactly overlays the rendered image box, not the letterbox.
- Markers: round or square, 40 px minimum, code label, capacity below on hover/selection.
- Selected marker: 2 px espresso ring plus 4 px white halo.
- Drag handle is the whole marker; cursor `grab`/`grabbing`.
- Snap to 0.5% when Shift is held (optional).

**Properties panel**

- Empty state: "Select a table or add one."
- Fields: table code, capacity, shape, active, X %, Y %.
- X/Y inputs are number inputs with 0.01 step, clamped 0–100.
- "Delete table" danger text button.
- Validation messages inline.
- Panel footer: "Apply" updates the draft (not saved), "Revert" restores the selected marker's last saved values.

**Save flow**

1. Validate all markers: codes present, unique, capacity 1–30, positions in range.
2. If invalid, focus the first problem and do not send.
3. Send the complete layout as JSON.
4. On success: toast "Layout saved", update the saved snapshot, clear the unsaved badge.
5. On conflict: panel with "Reload latest" (default) and "Download my changes" as JSON (optional).
6. On failure: keep the draft, show retry.

**States**

- No image: canvas empty with "Upload a floor plan to place tables."
- Uploading: progress bar, save disabled.
- Image replaced: confirm because marker positions are relative.
- Empty layout: save allowed with a warning.
- Leave guard: browser `beforeunload` plus in-app modal.

Full interaction detail is in `floor-map-design.md`.

## 7. Menu — categories

**Route:** `admin.categories.index`

**Layout**

- Page header with "Add category".
- Table: order, name, slug, products count, active, updated, actions.
- Drag handle optional; up/down buttons in the first release.

**Modal fields**

- Name (required, max 80), slug (auto from name, editable, unique), description (optional), sort order (integer), active.

**States**

- Delete with products: blocked modal with "Move products" link.
- Empty: "No categories yet."
- Duplicate slug: field error.
- Reorder: optimistic update with rollback on failure.

## 8. Menu — products list

**Route:** `admin.products.index`

**Layout**

- Page header with "Add product".
- Filter bar: search, category, availability, price range.
- Table columns: image 48 px, name + short description, category, price, availability, updated, actions.
- Mobile cards with image, name, price, availability switch.

**Actions**

- Edit.
- Toggle availability (switch with optimistic UI and rollback).
- Duplicate (optional).
- Delete only if no order history; otherwise deactivate.

**States**

- No products: empty state.
- No categories: banner "Create a category before adding products" with link.
- Toggle failure: switch reverts and toast explains.
- Filter empty: clear filters action.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Filter/page | `admin.products.index` | GET | HTML | `#products-results` |
| Toggle availability | `admin.products.availability` | PATCH | JSON + row | row |
| Delete | `admin.products.destroy` | DELETE | JSON | row removal |

## 9. Menu — product form

**Route:** `admin.products.create`, `admin.products.edit`

**Layout**

- Two columns: form 8/12, side 4/12.
- Form sections as cards: Basics, Pricing, Media, Availability.
- Side: save card (sticky) with Save, Save and add another, Cancel; status summary; last updated.

**Basics**

- Name (required, 2–120), category (required select with "Add category" link), short description (required, 160), long description (optional, rich text limited to bold/italic/lists or plain textarea per approval).

**Pricing**

- Price (required, decimal, min 0, max 999999.99), compare-at price (optional, must be greater than price), tax note if applicable.

**Media**

- Image upload with drag-and-drop, preview, replace, remove.
- Accepted JPG/PNG/WebP, max 3 MB, recommended 1200 × 900.
- Alt text field (required if image present).

**Availability**

- Available toggle, preparation time minutes (optional 0–120), dietary tags (optional multi-select), allergen notes (optional).

**Validation**

- Server-side authoritative; inline messages; summary at top.
- Slug generated and unique; not user-editable unless approved.

**States**

- Saving: sticky save disabled with spinner.
- Unsaved changes: leave guard.
- Upload failure: inline retry.
- Deleted by another admin: `409` with reload option.

## 10. Orders list

**Route:** `admin.orders.index`

**Layout**

- Tabs: All, New, Preparing, Ready, Completed, Cancelled, each with a count.
- Secondary filters: type, date range, payment status, search.
- Table columns: reference, time, customer, type, table/pickup, items, total, payment, status, actions.
- New orders have a subtle sage left border for the first 2 minutes.

**Actions**

- Open.
- Advance status inline: Confirm, Start preparing, Mark ready, Complete.
- Cancel with reason modal.

**States**

- Live new order: pill "1 new order" with refresh; no auto-reorder.
- Empty tab: "No orders in this state."
- Payment unpaid at completion: confirmation modal "Payment of Rs. X has been collected?".
- Conflict: reload row and explain.
- Bulk actions: not in the first release.

## 11. Order detail

**Route:** `admin.orders.show`

**Layout**

- Main 8/12: items table, totals, status timeline, notes.
- Side 4/12: customer, fulfilment, payment, actions.

**Items table**

- Name snapshot, unit price snapshot, quantity, line total.
- Footer: subtotal, discount, points, total.
- Prices are read-only.

**Status timeline**

- Placed → Confirmed → Preparing → Ready → Completed with timestamps and actor.
- Cancelled shown as terminal with reason.

**Actions**

- Primary next status.
- Cancel (danger, reason required).
- Print (optional).
- "Mark paid" if payment status allows and the administrator confirms.

**States**

- Completed/cancelled: read-only.
- Unpaid completion: warning.
- Stale status: `409` and refresh.

## 12. Customers list

**Route:** `admin.customers.index`

**Layout**

- Filter bar: search, status, joined date.
- Table: name, email, phone, joined, last order, points, status, actions.
- Mobile cards with name, contact, points, status.

**States**

- Empty: "No customers yet."
- Deactivated: muted row with badge.
- Search no results: clear search.

## 13. Customer detail

**Route:** `admin.customers.show`

**Layout**

- Header: name, contact, status, actions (Edit, Deactivate).
- Tabs: Overview, Orders, Bookings, Points, Notifications.
- Overview cards: total spend, order count, last visit, points balance.

**Rules**

- Email editing restricted.
- Deactivation confirmation lists upcoming bookings.
- Points adjustment opens a modal with direction, points, reason, note.
- No password or token fields.

**States**

- Empty tabs have their own messages.
- Adjustment would make balance negative: blocked with the maximum.
- Deactivated: banner, actions limited.

## 14. Inventory — ingredients

**Route:** `admin.inventory.ingredients.index`

**Layout**

- Page header with "Add ingredient" and "Receive stock" secondary.
- Summary strip: total ingredients, low stock, out of stock, expiring soon.
- Filters: search, supplier, stock status, category.
- Table: name, SKU, unit, balance, minimum, status, nearest expiry, supplier, actions.
- Mobile cards with balance emphasized.

**Status**

- OK: sage dot + "OK".
- Low: amber dot + "Low".
- Out: red dot + "Out".
- Expired: red badge + "Expired".

**Add/edit modal or page**

- Name, SKU, unit, minimum stock, reorder quantity, supplier, storage location, expiry tracking, active.
- Balance is not editable here; link "Adjust stock".

**States**

- No ingredients: empty state.
- Unit change blocked when movements exist.
- Delete blocked when movements exist; deactivate instead.
- Filter empty: clear filters.

## 15. Ingredient detail

**Route:** `admin.inventory.ingredients.show`

**Layout**

- Header: name, SKU, status badge, actions (Edit, Adjust stock, Receive).
- Cards: current balance, minimum, supplier, location, nearest expiry.
- Tabs: Movements, Receipts, Recipes (placeholder until approved).
- Movements table: date, type, change, balance after, reason, user, reference.

**States**

- No movements: "No stock movements yet."
- Expired batches: warning banner.
- Low stock: amber banner with reorder quantity.

## 16. Suppliers

**Route:** `admin.inventory.suppliers.index`

**Layout**

- Table: name, contact person, phone, email, ingredients count, active, actions.
- Create/edit modal with name, contact person, phone, email, address, notes, active.
- Delete blocked when receipts exist; deactivate instead.

## 17. Stock receiving

**Route:** `admin.inventory.receipts.create`

**Layout**

- Header: "Receive stock", back link.
- Form card: supplier, received date/time, reference, notes.
- Line items table with add-row:
  - Ingredient select (searchable if many).
  - Quantity.
  - Unit (fixed from ingredient).
  - Unit cost.
  - Expiry date (if tracked).
  - Line total.
  - Remove.
- Footer: add line, receipt total, "Post receipt" primary, Cancel.

**Behaviour**

- Adding a line focuses the ingredient select.
- Duplicate ingredient selection shows an inline warning and blocks save.
- Posting is atomic; on success redirect to the receipt detail with a flash.
- The receipt detail is read-only and lists movements created.

**States**

- No lines: save disabled with helper text.
- Zero/negative values: field errors.
- Supplier inactive: marked in the select.
- Post failure: form preserved, error panel.

## 18. Stock movements

**Route:** `admin.inventory.movements.index`

**Layout**

- Filters: ingredient, type, date range, user.
- Table: date/time, ingredient, type, change, balance after, reason, user, reference.
- Export: out of scope unless approved.

**Adjustment modal**

- Ingredient (prefilled from context), direction, quantity, reason category, note.
- Shows current and resulting balance live.
- Save disabled if the result is negative.
- Creates an immutable movement.

**States**

- Empty: "No stock movements recorded."
- Concurrent change: reload balance and explain.

## 19. Equipment — assets

**Route:** `admin.equipment.assets.index`

**Layout**

- Summary strip: total assets, needs repair, maintenance due, retired.
- Filters: search, category, condition, location.
- Table: asset code, name, category, location, condition, last/next maintenance, status, actions.
- Mobile cards with condition badge.

**Add/edit form**

- Sections: Identity (code, name, category, brand/model, serial), Purchase (date, cost, supplier, warranty), Placement (location, condition, active), Notes.
- Condition select with badge preview.
- Retire action with confirmation.

**States**

- Duplicate code: field error.
- No categories: create-first prompt.
- Retired: read-only banner.

## 20. Equipment detail and maintenance

**Route:** `admin.equipment.assets.show`

**Layout**

- Header: name, code, condition badge, actions (Edit, Add maintenance, Retire).
- Cards: identity, purchase, location, warranty.
- Maintenance timeline newest first: type, date, summary, cost, performer, next due.
- "Add maintenance" opens a modal or page with type, date, performer, cost, description, downtime, next due, attachment optional.

**States**

- No maintenance: "No maintenance recorded yet."
- Overdue next maintenance: red banner.
- Retired: banner; maintenance can still be recorded for history.

## 21. Offers

**Route:** `admin.offers.index`

**Layout**

- Tabs by status: All, Active, Scheduled, Draft, Expired.
- Cards or table: title, code, type, value, validity, redemptions, status, actions.
- Create/edit full-page form: Details, Value, Eligibility, Schedule, Limits.

**Form fields**

- Title, description, terms.
- Code (optional, unique, uppercase).
- Type: percentage, fixed amount, free item (only if approved).
- Value, minimum spend, maximum discount.
- Applicable categories/products.
- Start/end date and time.
- Total usage limit, per-customer limit.
- Combinable with points (default no).
- Active.

**States**

- Draft saved: toast, remains on form.
- Activation invalid: inline errors.
- First redemption made: critical fields locked.
- Expired: read-only + Duplicate.

## 22. Loyalty rules

**Route:** `admin.loyalty.rules`

**Layout**

- Form card: earn rate, redemption value, minimum redemption, maximum per order, expiry months, active.
- Explanation panel with a worked example using current values.
- "Save rules" with confirmation because it affects future orders.
- History of rule changes if approved; otherwise show last updated.

**States**

- Invalid values: inline errors.
- Save success: toast and updated example.
- Rule change while active orders exist: warning.

## 23. Points ledger

**Route:** `admin.loyalty.transactions.index`

**Layout**

- Filters: customer search, type, date range.
- Table: date, customer, type, change, balance after, order, reason, user.
- "Adjust points" primary action.

**Adjustment modal**

- Customer (searchable), direction, points, reason, note.
- Shows current and resulting balance.
- Blocked if negative.

**States**

- Empty: "No points activity yet."
- Customer with no account: not selectable.

## 24. Notifications

**Route:** `admin.notifications.index`

**Layout**

- Filters: type, read state, date.
- List rows: icon, title, body, time, related link, unread dot.
- "Mark all as read".
- Pagination.

**Bell dropdown**

- Ten most recent, unread first.
- Footer: "View all notifications".
- Empty: "No notifications."

## 25. Settings

**Route:** `admin.settings.edit`

**Layout**

- Vertical tabs or sections on one page: Cafe, Booking, Ordering, Notifications.
- Each section is a card with its own Save button.
- Sticky section navigation on desktop.

**Cafe**

- Name, address, phone, email, map link, opening hours per day (closed toggle, open/close time).

**Booking**

- Duration minutes (30–240), buffer minutes (0–60), slot interval (15/30/60), advance window days, cancellation window hours, allow customer cancellation.

**Ordering**

- Dine-in enabled, takeaway enabled, preparation lead minutes, pickup interval minutes, walk-in ordering enabled.

**Notifications**

- Admin notification toggles per event type if approved.

**States**

- Invalid time range: field error.
- All days closed: warning.
- Save success: inline confirmation per section.
- Unsaved changes: leave guard per section.

## Admin screen inventory

| # | Screen | Route |
|---|---|---|
| 1 | Sign in | `admin.login` |
| 2 | Dashboard | `admin.dashboard` |
| 3 | Bookings list | `admin.bookings.index` |
| 4 | Booking detail | `admin.bookings.show` |
| 5 | Floor list | `admin.floors.index` |
| 6 | Floor editor | `admin.floors.edit` |
| 7 | Categories | `admin.categories.index` |
| 8 | Products list | `admin.products.index` |
| 9 | Product form | `admin.products.create/edit` |
| 10 | Orders list | `admin.orders.index` |
| 11 | Order detail | `admin.orders.show` |
| 12 | Customers list | `admin.customers.index` |
| 13 | Customer detail | `admin.customers.show` |
| 14 | Ingredients | `admin.inventory.ingredients.index` |
| 15 | Ingredient detail | `admin.inventory.ingredients.show` |
| 16 | Suppliers | `admin.inventory.suppliers.index` |
| 17 | Stock receiving | `admin.inventory.receipts.create` |
| 18 | Stock movements | `admin.inventory.movements.index` |
| 19 | Equipment assets | `admin.equipment.assets.index` |
| 20 | Equipment detail | `admin.equipment.assets.show` |
| 21 | Offers | `admin.offers.index` |
| 22 | Loyalty rules | `admin.loyalty.rules` |
| 23 | Points ledger | `admin.loyalty.transactions.index` |
| 24 | Notifications | `admin.notifications.index` |
| 25 | Settings | `admin.settings.edit` |
