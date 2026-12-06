# Admin User Flows — HummingBirdCafe Sri Lanka

These flows describe the administrator experience for the first release. They assume a single administrator role unless the project manager approves staff roles. Every state-changing action is authorised on the server and protected by CSRF.

## Flow index

| # | Flow | Primary route (proposed) |
|---|---|---|
| A1 | Sign in and sign out | `admin.login`, `admin.logout` |
| A2 | Dashboard review | `admin.dashboard` |
| A3 | Floor and floor-plan setup | `admin.floors.index` |
| A4 | Table marker editing | `admin.floors.edit` |
| A5 | Booking management | `admin.bookings.index` |
| A6 | Menu category and product management | `admin.categories.index`, `admin.products.index` |
| A7 | Order management | `admin.orders.index` |
| A8 | Customer management | `admin.customers.index` |
| A9 | Ingredient and stock overview | `admin.inventory.ingredients.index` |
| A10 | Supplier and stock receiving | `admin.inventory.receipts.index` |
| A11 | Stock adjustments and movement history | `admin.inventory.movements.index` |
| A12 | Equipment asset register | `admin.equipment.assets.index` |
| A13 | Equipment maintenance history | `admin.equipment.assets.show` |
| A14 | Offers management | `admin.offers.index` |
| A15 | Loyalty rules and points ledger | `admin.loyalty.rules`, `admin.loyalty.transactions.index` |
| A16 | Notifications | `admin.notifications.index` |
| A17 | Settings | `admin.settings.edit` |

## Global admin rules

1. **Authorisation first.** Every admin route is behind the admin middleware. Direct URL access by a non-admin returns `403` with a safe page, not a redirect loop.
2. **Partial refresh.** Filtering, searching, paginating, opening modals, changing status and refreshing widgets replace only the relevant container. Full navigation is used only when opening a different page.
3. **Preserve context.** After a create/update/delete inside a filtered list, the list reloads with the same filters and page. If the current page becomes empty, move to the previous page.
4. **Destructive actions.** Delete, deactivate, cancel and remove-table actions require a confirmation modal that names the object and states the consequence. High-impact deletions (floor with tables, product with order history) are blocked or require deactivation instead.
5. **Unsaved changes.** Editors (floor layout, product form, offer form) warn before leaving with unsaved changes.
6. **Double submission.** Submit buttons disable and show progress. Server-side unique constraints and idempotency guards back this up.
7. **Error honesty.** Show a safe message and a reference code for `500` errors. Never display SQL, file paths or stack traces.
8. **Audit visibility.** Where the schema supports it, show "Created by / Updated by / Updated at" in detail views.
9. **No fabricated data.** If a metric has no data, show an empty state, not a zero that implies real activity. Zero is shown only when the query genuinely returned zero for a defined period.
10. **Bulk actions.** Only offered where the flow defines them; every bulk action states how many records are affected.

## A1 — Sign in and sign out

1. Administrator opens `/admin` while signed out and is redirected to the admin sign-in page.
2. Sign-in form: email, password, "Remember me".
3. Server validates credentials and admin status.
4. On success, redirect to the dashboard or the originally requested admin URL.
5. On failure, a generic message appears; no field-specific hint.
6. Sign out is in the account menu and requires no confirmation; it invalidates the session and returns to the sign-in page.
7. After five failed attempts, throttle for 60 seconds with a visible countdown.

**States**

- Non-admin account: "This account does not have admin access." with a link to the customer site.
- Disabled account: "This account is disabled. Contact the owner."
- Session expired: modal, then return to sign-in with the intended URL preserved.

**Acceptance criteria**

- Admin pages are never cached in a way that exposes data after sign-out.
- The browser back button after sign-out does not show admin content.

## A2 — Dashboard review

1. Administrator lands on the dashboard after sign-in.
2. Top row: four summary cards — Today's bookings, Active orders, Today's sales, Low-stock items.
3. Each card shows the value, the comparison period if available, and a "View" link to the filtered list.
4. Main area: Today's bookings timeline, Orders needing attention, Low-stock list, Upcoming maintenance, Recent activity.
5. Date filter defaults to today and can be changed to a preset range or a custom range.
6. Changing the date refreshes the widgets through AJAX without a full reload.
7. Selecting a booking or order opens its detail page.

**States**

| State | Behaviour |
|---|---|
| No bookings today | "No bookings for today." with "Create booking" |
| No orders | "No orders yet today." with "View all orders" |
| No sales data | Card shows "—" with "No sales recorded" rather than Rs. 0.00 when the period is undefined |
| Low stock none | "All ingredients are above minimum stock." |
| Widget error | Only that widget shows a retry panel; the rest of the dashboard stays usable |
| Loading | Widget-level skeletons, not a full-page spinner |

**Acceptance criteria**

- Every number links to the list that produced it.
- Date filter state is reflected in the URL so the view can be bookmarked.
- No placeholder or demo metrics appear.

## A3 — Floor and floor-plan setup

**Preconditions:** Administrator is signed in.

1. Administrator opens Floor & Tables.
2. Page lists floors with name, table count, image thumbnail, active state and actions.
3. "Add floor" opens a modal with name (required, unique), optional description and active toggle.
4. Creating a floor adds it to the list through AJAX and shows a success toast.
5. Selecting a floor opens the floor editor.
6. In the editor, the administrator uploads or replaces the floor-plan image.
7. Upload accepts PNG, JPG or WebP, maximum 5 MB, minimum 1200 px on the shorter side recommended.
8. After upload, a preview appears with the image's natural dimensions and an aspect-ratio warning if it is extremely wide or tall.
9. The administrator enters edit mode to manage table markers (see A4).
10. Deactivating a floor hides it from customer booking but keeps its history.
11. Deleting a floor is allowed only when it has no tables and no bookings; otherwise offer deactivation.

**States**

- No floors: empty state with "Add your first floor".
- Upload in progress: progress bar and disabled save.
- Invalid file: inline error naming the accepted types and size.
- Image replaced: warn that existing marker positions are relative percentages and may need adjustment.
- Floor name duplicate: field-level error.
- Delete blocked: modal explains why and offers deactivate.

**Acceptance criteria**

- Image replacement does not silently delete tables.
- Inactive floors never appear in customer booking.
- Only one image per floor in the first release.

## A4 — Table marker editing

1. Administrator opens a floor in edit mode.
2. The image is displayed in a responsive canvas with `object-fit: contain`; the editable area matches the rendered image, not the letterbox.
3. The toolbar contains: Add table, Select, Undo (optional), Save layout, Cancel, and a zoom control if the image is dense.
4. "Add table" places a marker at the centre of the visible image and selects it.
5. The properties panel shows: table code (required, unique within the floor), capacity (1–30), shape (round/square), active toggle, and X/Y percentages.
6. The administrator drags the marker to position it; the X/Y fields update live.
7. The administrator can also type X/Y values for keyboard precision.
8. Selecting a marker highlights it and loads its properties.
9. Delete removes the marker from the draft with a confirmation; the deletion is persisted only on Save.
10. Save validates all markers, then sends the complete layout in one request inside a transaction.
11. On success, show "Layout saved" with a timestamp and exit edit mode or remain, per the administrator's choice.
12. Cancel restores the last saved layout after confirmation.

**States**

- Unsaved changes: a persistent "Unsaved changes" badge and a leave guard.
- Duplicate code: the offending marker is highlighted and the panel shows the error; save is blocked.
- Marker outside bounds: clamped to 0–100 and explained.
- Overlapping markers: allowed but a warning lists the pair; the administrator can ignore.
- Save conflict: another administrator changed the layout; show a conflict panel with "Reload latest" and "Keep my changes" (the latter only if merge is safe; default is reload).
- Empty layout: save is allowed with a warning that customers will see no tables.
- Image missing: markers cannot be placed; prompt to upload first.

**Acceptance criteria**

- Marker positions remain visually correct after resizing the browser and on tablet.
- Positions are stored as normalized percentages, never pixels.
- Keyboard users can select a marker, move it by 0.5% with arrow keys, and edit exact values.
- The draft is not lost on an accidental page refresh without warning.

## A5 — Booking management

1. Administrator opens Bookings.
2. Default view is today, sorted by start time.
3. Filters: date range, status, floor, table, customer search, booking reference.
4. The list shows reference, customer, date/time, guests, table, status and quick actions.
5. Opening a booking shows customer details, booking details, linked table, order history for the visit, notes, and status timeline.
6. Allowed status transitions are shown as buttons: Confirm, Mark arrived, Complete, Cancel, No-show.
7. Each transition asks for confirmation where it has side effects (cancel releases the slot; no-show may affect loyalty).
8. Cancelling requires a reason from a fixed list plus optional note.
9. Table reassignment opens a modal with availability for the same interval; conflicts are blocked by the server.
10. All status changes update the row/detail through AJAX and preserve filters.

**States**

- Conflict on confirm or reassign: amber panel naming the conflicting booking.
- Booking already cancelled by customer: actions reflect the current state; no stale buttons.
- Past booking: only Complete/No-show actions if still pending.
- No bookings: "No bookings match these filters." with Clear filters.
- Bulk actions: not offered in the first release.
- Customer deleted: show a safe "Customer account removed" label, keep the booking record.

**Acceptance criteria**

- Status transitions are enforced by the server, not only hidden in the UI.
- A cancelled booking no longer blocks the table interval.
- The administrator cannot assign a table below the booking's guest count without an explicit override that is logged (default: not allowed).

## A6 — Menu category and product management

### Categories

1. Open Menu → Categories.
2. List shows order, name, product count, active state, actions.
3. Create/edit opens a modal with name, slug (auto-generated, editable), description, sort order, active toggle.
4. Reordering uses up/down buttons in the first release; drag reordering is optional.
5. Deleting a category with products is blocked; offer deactivation or moving products.

### Products

1. Open Menu → Products.
2. List shows image thumbnail, name, category, price, availability, updated date, actions.
3. Filters: search, category, availability, price range.
4. Create/edit opens a full page form with sections: Basics, Pricing, Media, Availability.
5. Fields: name, category, short description, long description, price (LKR), compare-at price (optional), image, availability toggle, preparation time (optional), dietary/allergen notes (optional).
6. Image upload shows a preview and validates type and size.
7. Price is entered as decimal with two places; the form rejects negative or non-numeric values.
8. Save validates and persists; the list updates through AJAX if the form was opened in a modal, otherwise redirect to the list with a flash message.
9. Toggling availability from the list updates the badge immediately and shows a toast with an Undo action for 5 seconds (if implemented) or a confirmation.
10. Price changes never modify historical order items.

**States**

- Duplicate product name in the same category: warning, not necessarily an error; the project manager decides.
- Image too large: field error with the limit.
- No products: "No products yet." with "Add product".
- No categories: block product creation with "Create a category first."
- Unsaved changes: leave guard.
- Availability toggle failure: revert the switch and show an error.

**Acceptance criteria**

- Prices are stored with two decimals and displayed with `Rs.`.
- A product with order history can be deactivated but not deleted.
- Category and product changes are reflected on the customer menu after refresh.

## A7 — Order management

1. Administrator opens Orders.
2. Tabs or filters: All, New, Preparing, Ready, Completed, Cancelled; type filter for Dine-in/Takeaway.
3. List shows reference, time, customer, type, table/booking, items count, total, payment status, order status.
4. Default sort is newest first for active orders; completed orders sort by completion time.
5. Opening an order shows items with snapshotted names and prices, quantities, modifiers if approved, totals, payment status, customer, booking/table, and status timeline.
6. Allowed transitions: Confirm → Preparing → Ready → Completed; Cancel with reason from any non-completed state.
7. Each transition is a single action with a confirmation only for Cancel.
8. The list and detail update through AJAX; a status change in the detail updates the list row when returning.
9. Printing a kitchen ticket or receipt is out of scope unless approved; provide a print-friendly view only if requested.

**States**

- New order arrives while the list is open: show a "1 new order" pill that refreshes the list on click; do not reorder rows under the administrator's cursor automatically.
- Payment unpaid at completion: warn and require confirmation that payment was collected.
- Cancelled order: read-only with reason.
- Refund: out of scope; payment status can be set to Refunded only if approved.
- Conflict (order already advanced): refresh the detail and explain.
- Empty: "No orders match these filters."

**Acceptance criteria**

- Totals are read from the order, never recalculated in the view.
- Status history is append-only.
- The administrator cannot edit item prices on a placed order.

## A8 — Customer management

1. Administrator opens Customers.
2. List shows name, email, phone, joined date, last order, points balance, status.
3. Search by name, email or phone; filter by status and joined date.
4. Opening a customer shows profile, order history, booking history, points ledger and notifications summary.
5. The administrator can edit name and phone, and deactivate the account with confirmation.
6. Email changes are restricted to the customer or require a strong confirmation, per security policy.
7. Points adjustments are allowed only through the loyalty adjustment flow with a reason and are recorded as transactions.

**States**

- No customers: "No customers yet."
- Deactivated customer: banner explains the account cannot sign in; history remains.
- Customer with active booking: deactivation warns about upcoming bookings.
- Empty history sections: each shows its own empty message.

**Acceptance criteria**

- The administrator cannot see customer passwords or reset tokens.
- Points adjustments always create a ledger entry.
- Personal data is not exposed in list URLs or logs.

## A9 — Ingredient and stock overview

1. Administrator opens Inventory → Ingredients.
2. List shows ingredient name, SKU, unit, current balance, minimum stock, status indicator, expiry of the nearest batch if tracked, supplier.
3. Status indicator: OK (sage), Low (amber), Out (red). Text labels accompany colour.
4. Filters: search, supplier, stock status, category.
5. Create/edit opens a form with name, SKU, unit (g, kg, ml, L, piece, pack), minimum stock, reorder quantity, supplier, storage location, expiry tracking toggle, active toggle.
6. Current balance is read-only; it changes only through receipts, adjustments and (later) recipe deductions.
7. Selecting an ingredient opens a detail drawer with balance, recent movements and linked recipes (read-only placeholder until recipes are approved).
8. Low-stock items also appear on the dashboard.

**States**

- No ingredients: empty state with "Add ingredient".
- Unit changed after movements exist: blocked, because historical movements would become ambiguous; require a new ingredient.
- Negative balance attempt: blocked by validation.
- Expired stock: red "Expired" badge and a warning on the detail.
- No supplier: allow saving with "No supplier assigned" and show it in the list.

**Acceptance criteria**

- The displayed balance is derived from the movement ledger, not manually typed.
- Ingredients and equipment never appear in the same list.
- Stock status uses text plus colour.

## A10 — Supplier and stock receiving

1. Administrator opens Inventory → Suppliers to create or edit suppliers: name, contact person, phone, email, address, notes, active.
2. Administrator opens Inventory → Receiving.
3. "New receipt" form: supplier, received date/time, reference/invoice number, notes, and line items.
4. Each line: ingredient, quantity, unit cost, expiry date if tracked, optional batch code.
5. Totals show line cost and receipt total.
6. Saving validates all lines, then creates the receipt, its items and corresponding stock movements inside one transaction.
7. The ingredient balances update immediately and the movement history shows "Received".
8. Receipts can be viewed but not edited after posting; corrections use an adjustment with a reason.
9. Deleting a receipt is not allowed; reverse it with an adjustment if approved.

**States**

- Empty lines: save blocked with "Add at least one ingredient."
- Duplicate ingredient lines: merge prompt or block; default block with an explanation.
- Zero or negative quantity/cost: field error.
- Supplier inactive: still selectable for historical receipts, marked inactive.
- Save failure: nothing is persisted; show a transaction error and keep the form.
- Unit mismatch: the line unit is fixed to the ingredient's unit.

**Acceptance criteria**

- Posting a receipt is atomic.
- Stock movements reference the receipt.
- Cost history is preserved per receipt line.

## A11 — Stock adjustments and movement history

1. Administrator opens an ingredient detail or Inventory → Movements.
2. Movement list shows date/time, ingredient, type (Receipt, Adjustment in, Adjustment out, Consumption later, Wastage), quantity change, balance after, reason, user, reference.
3. Filters: ingredient, type, date range, user.
4. "New adjustment" requires ingredient, direction (increase/decrease), quantity, reason category, note.
5. The form shows the current balance and the resulting balance before saving.
6. A decrease cannot take the balance below zero.
7. Saving creates a movement and updates the balance in a transaction.
8. Adjustments are immutable; a mistake is corrected with an opposite adjustment, not an edit.

**States**

- Reason missing: blocked.
- Resulting balance negative: blocked with the maximum allowed quantity.
- Concurrent adjustment: server recalculates and rejects if the balance would go negative; the form refreshes with the latest balance.
- Empty history: "No stock movements recorded."

**Acceptance criteria**

- No screen allows editing the stored balance directly.
- Every movement has a type, quantity, resulting balance and user.
- The ledger can reconstruct the balance.

## A12 — Equipment asset register

1. Administrator opens Equipment → Assets.
2. List shows asset code, name, category, location, condition, last maintenance, next maintenance, status.
3. Filters: search, category, condition, location, active.
4. Create/edit form: asset code (unique), name, category, brand/model, serial number, purchase date, purchase cost, supplier, location, condition, warranty expiry, notes, active.
5. Condition options: Excellent, Good, Fair, Needs repair, Retired.
6. Assets are never measured in stock units and never appear in ingredient balances.
7. Decommissioning sets status Retired and hides the asset from active maintenance lists but keeps history.

**States**

- Duplicate asset code: field error.
- No categories: prompt to create one.
- Retired asset: banner and read-only core fields, maintenance history still visible.
- Missing purchase data: allowed with "Not recorded" rather than fake values.
- No assets: empty state.

**Acceptance criteria**

- Equipment and ingredients are separate navigation areas and separate tables.
- Condition changes are timestamped.
- Asset history is preserved after retirement.

## A13 — Equipment maintenance history

1. Administrator opens an asset and selects "Add maintenance".
2. Form: maintenance type (Preventive, Repair, Inspection, Cleaning), date, performed by (internal or external), cost, description, downtime start/end optional, next due date optional, attachment optional if approved.
3. Saving appends a maintenance record and updates the asset's last/next maintenance fields.
4. The timeline shows newest first with type icon, date, summary, cost and performer.
5. Editing a past record is allowed only within a short correction window if approved; default is append-only with a correction note.

**States**

- Future maintenance date: allowed for scheduled maintenance, labelled "Scheduled".
- Cost blank: allowed, displayed as "—".
- Attachment too large: field error.
- No history: "No maintenance recorded yet."

**Acceptance criteria**

- Maintenance records never alter ingredient stock.
- Next maintenance date drives the dashboard reminder.
- Cost is stored as decimal currency.

## A14 — Offers management

1. Administrator opens Offers & Loyalty → Offers.
2. List shows title, code if any, type, value, validity, status, redemptions, actions.
3. Create/edit form: title, description, terms, type (percentage, fixed amount, free item if approved), value, minimum spend, applicable products/categories, start/end date/time, usage limit total, per-customer limit, combinability, active toggle.
4. Validation prevents end before start, negative values, and percentage above 100.
5. Saving as draft is allowed; activation validates completeness.
6. Status is derived: Draft, Scheduled, Active, Paused, Expired.
7. Deactivating an active offer stops new redemptions but preserves history.
8. The detail view shows redemption count and recent redemptions.

**States**

- Overlapping identical offers: warning, not blocked unless the business rule says otherwise.
- Offer used already: editing terms is blocked after the first redemption except for description/terms text; default is block critical fields.
- No offers: empty state.
- Expired offer: read-only with a "Duplicate" action.

**Acceptance criteria**

- Customers can never redeem an inactive, expired or ineligible offer.
- Redemption is recorded once per order.
- Deleting an offer with redemptions is blocked.

## A15 — Loyalty rules and points ledger

1. Administrator opens Offers & Loyalty → Loyalty rules.
2. Rules form: earn rate (points per Rs. X), redemption value (Rs. per point), minimum redemption, maximum redemption per order, expiry months, earning trigger (completed and paid), active toggle.
3. Changing rules requires confirmation and shows the effective date.
4. Rule changes never rewrite past transactions.
5. Points ledger lists customer, date, type, points change, balance after, order reference, reason, user.
6. Filters: customer, type, date range.
7. Manual adjustment requires customer, direction, points, reason and note; it creates a transaction and cannot create a negative balance.

**States**

- Invalid rate (zero or negative): field error.
- Rule change while orders are in progress: warning that only future completions use the new rule.
- Adjustment would make balance negative: blocked.
- Empty ledger: "No points activity yet."

**Acceptance criteria**

- The balance is always the sum of transactions.
- Earning is idempotent per order.
- Redemption and earning for the same order cannot double-count.

## A16 — Notifications

1. The top bar bell shows unread admin notifications (new bookings, cancellations, low stock, new orders, maintenance due).
2. Opening the bell shows the ten most recent with type, title, time and link.
3. "View all" opens the notification page with filters by type and read state.
4. Selecting a notification marks it read and opens the related record.
5. "Mark all as read" is available.
6. Notification preferences are out of scope unless multiple channels are approved.

**States**

- Empty: "No notifications."
- Related record deleted: notification stays, link removed.
- Load failure: retry inside the dropdown.

**Acceptance criteria**

- Unread counts match the list.
- Notifications are per administrator account.
- No customer personal data appears in the dropdown beyond what is necessary.

## A17 — Settings

1. Administrator opens Settings.
2. Sections: Cafe details (name, address, phone, email, opening hours), Booking rules (duration, buffer, slot interval, cancellation window), Ordering (preparation lead time, takeaway enabled, dine-in enabled), Currency and time zone (read-only defaults), Notifications.
3. Each section saves independently through AJAX with inline success.
4. Changing booking rules warns that existing bookings are not recalculated.
5. Opening hours support per-day open/closed and one service period per day in the first release; split service requires approval.

**States**

- Invalid time range: field error.
- All days closed: warning but allowed.
- Save conflict: reload latest values.
- Unauthorised: section hidden or read-only.

**Acceptance criteria**

- Customer-facing hours and pickup slots derive from these settings.
- Booking rule changes are timestamped.
- Settings never expose secrets or environment values.

## Admin state matrix

| State | Treatment | Recovery |
|---|---|---|
| Loading | Container-level skeleton/spinner; controls disabled only where needed | Automatic |
| Empty | Explanation plus the primary create/browse action | Action provided |
| Validation | Field message plus summary; first invalid field focused | Correct input |
| Conflict | Amber panel naming the record and the conflicting change | Reload or choose another |
| Forbidden | Safe page with "You do not have access" | Return to dashboard |
| Session expired | Modal with sign-in | Sign in, return to URL |
| Server error | Error panel with reference code | Retry |
| Bulk action | Count shown in confirmation | Confirm or cancel |
| Unsaved changes | Badge plus leave guard | Save, discard or stay |
