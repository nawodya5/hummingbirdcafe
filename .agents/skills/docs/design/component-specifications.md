# Reusable Component Specifications — HummingBirdCafe Sri Lanka

These are Blade/Bootstrap 5 component contracts, not React or Tailwind specifications. Each component defines its anatomy, states, accessible behaviour and AJAX contract where relevant. `cafe-developer` owns the final Blade partial names; the proposed names below should be kept unless there is a strong reason to change them.

## 1. Implementation conventions

### 1.1 File organisation (proposed)

```text
resources/views/
├── layouts/
│   ├── customer.blade.php
│   └── admin.blade.php
├── components/
│   ├── customer/
│   ├── admin/
│   └── shared/
├── partials/
│   ├── customer/
│   └── admin/
└── pages/
    ├── customer/
    └── admin/
```

- `components/` holds self-contained reusable UI with props.
- `partials/` holds HTML returned by AJAX endpoints.
- `pages/` holds full page views that compose components.
- A partial must be renderable both inside a page and as an AJAX response.

### 1.2 Naming

- Blade component: `<x-shared.status-badge :status="$booking->status" />`
- Partial: `resources/views/partials/admin/bookings/table.blade.php`
- AJAX container ID: `#bookings-results`, `#products-results`, `#cart-summary`.
- JS module: `resources/js/modules/bookings.js`, initialised from a `data-module` attribute.
- Route names: `admin.bookings.index`, `admin.bookings.status`, `customer.cart.update`.

### 1.3 Required markup attributes

Every AJAX-enabled region declares:

```html
<div id="bookings-results"
     data-endpoint="{{ route('admin.bookings.index') }}"
     data-partial="admin.bookings.table"
     aria-live="polite"
     aria-busy="false">
```

Every AJAX trigger declares:

```html
<button type="button"
        data-action="booking.confirm"
        data-url="{{ route('admin.bookings.status', $booking) }}"
        data-method="PATCH"
        data-confirm="Confirm booking {{ $booking->reference }}?">
```

- Never hardcode a URL path in JavaScript. Always render `route()` into a `data-*` attribute.
- Never embed a CSRF token in a URL. Use the meta tag and the AJAX setup below.

### 1.4 AJAX response envelope

All JSON responses use one shape:

```json
{
  "ok": true,
  "message": "Booking confirmed.",
  "html": "<tr id=\"booking-12\">...</tr>",
  "redirect": null,
  "data": { "status": "confirmed" },
  "errors": {}
}
```

Failure:

```json
{
  "ok": false,
  "message": "That table was just booked. Choose another table.",
  "code": "table_conflict",
  "errors": {},
  "data": { "table_code": "T4" }
}
```

Rules:

- HTTP status is meaningful: `200` success, `201` created, `422` validation, `403` forbidden, `404` missing, `409` conflict, `419` session expired, `429` throttled, `500` server error.
- `message` is safe to show to the user.
- `html` contains only the replaced fragment, escaped server-side.
- `errors` maps field names to arrays of messages for `422`.
- Never return a full page for an AJAX request.

### 1.5 Global jQuery setup

```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

```js
$.ajaxSetup({
  headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
  headers: { "X-Requested-With": "XMLHttpRequest" }
});
```

Use `$.ajaxSetup` once; do not duplicate headers per request. The developer should use the project's existing bootstrap file if one exists.

### 1.6 Shared AJAX helper contract

A single helper handles loading, success, validation and failure so every module behaves the same.

| Concern | Behaviour |
|---|---|
| Loading | Add `aria-busy="true"` and a `.is-loading` class to the target; disable the trigger; show a spinner in the trigger if it is a button |
| Success | Replace `target` with `response.html` when present; show `response.message` as a toast; run `response.redirect` if present |
| Validation (422) | Render field messages under each input, add `.is-invalid`, focus the first invalid field, show a summary alert at the top of the form |
| Conflict (409) | Show a persistent amber alert inside the relevant panel; refresh availability or reload the row; never auto-resolve |
| Forbidden (403) | Toast "You do not have access to that action." and revert optimistic UI |
| Session expired (419) | Open the session modal; preserve the intended action; retry after sign-in only with user consent |
| Throttled (429) | Show the retry-after countdown |
| Server error (500) | Show a neutral alert with the reference from `X-Request-Id` if available; keep user input |
| Network error | "We could not reach the server. Check your connection and try again." with Retry |
| Timeout | Abort after 15 seconds and show the network error with Retry |

- All handlers use delegated events on a stable ancestor: `$(document).on('click', '[data-action="..."]', handler)`.
- Handlers must be idempotent and must not stack after partial replacement.
- Do not use `window.location.reload()` for routine updates. A redirect is allowed after create/delete when the current view no longer exists.
- Scroll position is preserved on partial replacement.
- Focus is moved to the updated region only when the action removed the trigger; otherwise focus stays on the trigger.

### 1.7 Optimistic UI

Allowed only for low-risk toggles (availability switch, read/unread). Always:

1. Update the control immediately.
2. Send the request.
3. On failure, revert the control and show an error.
4. On conflict, reload the row rather than guessing.

Never use optimistic UI for bookings, payments, stock quantities or deletions.

## 2. Layout components

### 2.1 Customer shell

**Partial:** `layouts/customer.blade.php`

- Skip link, header, flash region, main, footer, toast region, modal root.
- Header variants: transparent over the home hero (optional), solid elsewhere.
- Props: `$title`, `$description`, `$activeNav`.
- States: signed in/out, cart count, unread notification count.

### 2.2 Admin shell

**Partial:** `layouts/admin.blade.php`

- Sidebar, top bar, breadcrumbs, page header slot, content slot.
- Props: `$title`, `$breadcrumbs` array, `$activeNav`, `$pageActions` slot.
- Sidebar collapsed state from `localStorage`; offcanvas below `lg`.
- Unread notification count in the top bar.

### 2.3 Page header

**Component:** `<x-shared.page-header title description>`

```text
H1 title                         [secondary] [primary]
description (optional)
```

- Title 28–32px, description 14–16px muted.
- Actions right-aligned on desktop; full-width stacked below `md`.
- Only one primary action.
- Optional back link above the title for detail pages.

### 2.4 Breadcrumbs

**Component:** `<x-shared.breadcrumbs :items="$items" />`

- Items: label + optional route.
- Last item is plain text with `aria-current="page"`.
- Separator is a chevron icon, hidden from assistive technology.
- Collapse middle items to an ellipsis on mobile.

### 2.5 Flash and toast region

**Partials:** `partials/shared/flash.blade.php`, `partials/shared/toast.blade.php`

- Flash messages are server-rendered into `#flash-region` on page load.
- AJAX messages use `#toast-region`.
- Types: success, error, warning, info.
- Auto-dismiss 6 seconds, pause on hover/focus, manual close.
- Maximum three visible; oldest is removed first.
- `aria-live="polite"` for success/info, `role="alert"` for errors.
- Never use a toast as the only feedback for a form validation error.

### 2.6 Confirmation modal

**Component:** `<x-shared.confirm-modal id title message confirmLabel variant />`

- Trigger: `data-bs-toggle="modal" data-bs-target="#confirm-delete-12"`.
- Title states the action and object: "Delete table T4?"
- Body states the consequence: "This cannot be undone. Future bookings for this table must be moved first."
- Confirm button label repeats the action: "Delete table", not "OK".
- Destructive variant uses danger styling.
- Focus starts on Cancel, not Confirm, for destructive actions.
- `Esc` and backdrop close cancel the action.
- While submitting, both buttons disable and the confirm shows a spinner.

## 3. Navigation components

### 3.1 Customer navbar

**Component:** `<x-customer.navbar :cartCount="$cartCount" :unreadCount="$unreadCount" />`

- 72px desktop, 56px compact on scroll.
- Logo link to `customer.home`.
- Links with active underline.
- Cart link with badge.
- Account dropdown or sign-in link.
- Mobile offcanvas with links, account actions, and a primary "Book a table".
- Active state: coffee text plus 2px underline; `aria-current="page"`.

### 3.2 Admin sidebar

**Component:** `<x-admin.sidebar :items="$nav" />`

- Grouped items, 44px rows, icons 20px.
- Active: oat cream 10% background, 3px caramel left border, white text, `aria-current="page"`.
- Badge counts right-aligned.
- Collapse toggle with `aria-expanded`; tooltips when collapsed.
- Keyboard: `Tab` through items; `Enter` follows; no custom roving tabindex needed.

### 3.3 Tabs

**Component:** `<x-shared.tabs :items="$tabs" :active="$active" />`

- Bootstrap nav-tabs restyled: underline indicator, no boxes.
- Each tab is a link with `role="tab"` only if it controls an in-page panel; otherwise a normal link with `aria-current`.
- Counts in a pill after the label.
- Mobile: horizontal scroll with edge fade; never wrap to two lines.

### 3.4 Pagination

**Component:** `<x-shared.pagination :paginator="$paginator" />`

- Previous/Next with labels on desktop, icons with accessible names on mobile.
- Page numbers with ellipsis for long ranges.
- Current page: coffee background, ivory text, `aria-current="page"`.
- AJAX pagination preserves filters and scrolls to the top of the results container, not the page top.
- Result summary: "Showing 21–40 of 132".

### 3.5 Filter toolbar

**Component:** `<x-shared.filter-bar :filters="$filters" />`

- Desktop: inline controls in a card row, search grows, filters fixed width, "Clear" text button.
- Mobile: a "Filters" button with an active count opens a full-screen sheet; Apply and Clear at the bottom.
- Active filters appear as removable chips above the results.
- Changing a filter debounces search by 300ms; selects apply immediately.
- The URL query string is updated with `replaceState` for shareable state.
- Loading keeps the toolbar interactive and shows skeletons in the results only.

## 4. Data display components

### 4.1 Data table

**Component:** `<x-shared.data-table :columns="$columns" :rows="$rows" />`

- Desktop: real `<table>` with `<caption class="visually-hidden">`, `<thead>`, `<tbody>`.
- Header: 12px uppercase muted; sortable headers are buttons with `aria-sort`.
- Rows: 48–56px, hover oat cream, focus-within warm beige.
- Numeric columns right-aligned, tabular numerals.
- Actions column: icon buttons with tooltips and accessible names.
- Empty: a single row spanning all columns with the empty state.
- Loading: skeleton rows, `aria-busy="true"`.
- Mobile (`<md`): stacked cards generated from the same data, with labels for each value. Do not use horizontal scrolling unless the data is genuinely tabular and a scroll hint is visible.
- Row selection: checkbox column, header select-all with indeterminate state, bulk bar appears above the table when one or more rows are selected.

### 4.2 Status badge

**Component:** `<x-shared.status-badge :status="$status" :label="$label" />`

- Variants: success, warning, danger, info, neutral.
- Dot + text, 12px semibold, pill radius.
- Unknown status falls back to neutral with the raw label, never a blank badge.
- Optional icon variant for larger contexts.
- Mapping is centralised in one PHP enum or config array so customer and admin labels match.

### 4.3 Summary card

**Component:** `<x-shared.stat-card label value sublabel icon trend />`

- Label 12px uppercase, value 28px semibold tabular, sublabel 12px muted.
- Optional trend: arrow + percentage with text ("up 12%"), never colour alone.
- Whole card is a link when it leads to a filtered list.
- Loading: skeleton value and sublabel.
- Error: "Unavailable" with a retry icon button.

### 4.4 Empty state

**Component:** `<x-shared.empty-state icon title message actionLabel actionUrl />`

- Icon 40–48px muted sage, title 18px, message 14px muted, one primary action, optional secondary link.
- Centred, 48px vertical padding.
- Copy is specific to the context.
- Never use an empty state for a loading or error condition.

### 4.5 Skeleton

**Component:** `<x-shared.skeleton variant="text|card|table|map" />`

- Warm light ash base with a subtle shimmer.
- Shapes match the final content to avoid layout shift.
- Shimmer disabled under `prefers-reduced-motion`.
- Never show a skeleton for longer than 10 seconds without a "still loading" message and Retry.

### 4.6 Alert

**Component:** `<x-shared.alert type title message dismissible action />`

- Icon, title, message, optional action, optional close.
- Tinted semantic background, 1px border, dark semantic text.
- `role="alert"` for errors and warnings, `role="status"` for success and info.
- Stacks at the top of the relevant panel, not at the top of the page, unless it is a page-level error.

## 5. Form components

### 5.1 Text input

**Component:** `<x-shared.input name label type value required help error />`

- Label above, input, help text, error message.
- `id` derived from `name`; `aria-describedby` links help and error.
- Error state adds `is-invalid` and `aria-invalid="true"`.
- Max length shown as a counter only when the limit is tight (e.g. notes).
- Autocomplete attributes set for name, email, tel, current-password, new-password.

### 5.2 Currency input

**Component:** `<x-shared.currency-input name label value currency="LKR" />`

- Prefix "Rs." inside the input group.
- Accepts digits and one decimal point; formats on blur to two decimals.
- Stores a decimal string, never a float.
- Min 0, max 999999.99 for menu prices.
- Error message names the valid range.

### 5.3 Date and time inputs

- Use native `<input type="date">` and `<input type="time">` for reliability.
- Set `min` and `max` from the server.
- Display human-readable values elsewhere ("Sat, 29 Nov 2026").
- Time zone is fixed to `Asia/Colombo`; do not show a time zone selector to customers.
- Invalid or past dates show a field error, not a silent clamp.

### 5.4 Select

**Component:** `<x-shared.select name label :options="$options" placeholder />`

- Native select by default.
- Searchable select only for lists over 15 items (ingredients, customers), implemented with a lightweight accessible combobox, not a heavy plugin.
- Placeholder option is disabled and selected by default.
- Inactive records are labelled "(inactive)" and remain selectable only where historical data requires it.

### 5.5 Quantity stepper

**Component:** `<x-shared.quantity-stepper name value min max />`

- Layout: `[−] [value] [+]`, 44px height on customer, 36px admin.
- Minus disabled at min; plus disabled at max.
- Direct input allowed; invalid values clamp on blur with a message.
- `aria-label` on buttons: "Decrease quantity", "Increase quantity".
- Live region announces the new quantity and line total on customer screens.
- Never allow an empty value on submit.

### 5.6 Image upload

**Component:** `<x-shared.image-upload name label accept maxSize preview />`

- Drop zone with dashed border, upload icon, "Drag an image here or browse".
- Accepted types and max size stated in help text.
- Client-side type and size check before upload; server validates again.
- Preview 4:3 with replace and remove actions.
- Alt text field appears when an image is present (product images).
- Upload progress bar; failure shows the reason and Retry.
- Never trust the file extension alone.

### 5.7 Validation summary

**Component:** `<x-shared.validation-summary :errors="$errors" />`

- Appears at the top of the form after a failed submit.
- "There are 3 problems with this form" with a list of links to each field.
- Field-level messages also appear inline.
- First invalid field receives focus.
- `role="alert"` so it is announced.

### 5.8 Form actions bar

**Component:** `<x-shared.form-actions primaryLabel cancelUrl />`

- Sticky on long forms: ivory background, top border, 16px padding.
- Primary right, cancel left of it, destructive action separated to the far left.
- On mobile, primary is full-width and sticky above the safe area.
- While submitting, primary shows a spinner and all actions disable.

## 6. Ordering components

### 6.1 Product card

**Component:** `<x-customer.product-card :product="$product" />`

- Media 4:3, category eyebrow, name, two-line description, price, availability badge, add/view action.
- Whole card is a link; the add button is a separate focusable control.
- Hover: border strong, shadow sm, translateY(-2px).
- Focus: ring around the card.
- Unavailable: muted image, badge, disabled add.
- Loading skeleton variant.

### 6.2 Product detail panel

**Component:** `<x-customer.product-panel :product="$product" />`

- Offcanvas desktop, full-screen sheet mobile.
- Image, name, price, description, dietary/allergen notes, quantity stepper, add button.
- Sticky footer with the total in the button label.
- Close button 44px, `Esc` closes, focus returns to the trigger.
- Add success closes the panel and shows a toast with "View cart".

### 6.3 Cart item

**Component:** `<x-customer.cart-item :item="$item" />`

- Thumbnail, name, options, unit price, stepper, line total, remove.
- Mobile layout stacks name and price above the controls.
- Unavailable variant with an amber row and a required remove action.
- Price-change variant showing old and new price.
- Updating state disables only that row's controls.

### 6.4 Order summary

**Component:** `<x-customer.order-summary :cart="$cart" />`

- Line items (compact), subtotal, discount, points, total.
- Optional notes about final confirmation.
- Primary action slot: "Proceed to checkout" or "Place order".
- Sticky desktop; fixed bottom bar mobile with expandable details.
- `aria-live="polite"` on the total so changes are announced.
- Never show a total that disagrees with the server response.

### 6.5 Order status timeline

**Component:** `<x-shared.order-timeline :steps="$steps" :current="$current" />`

- Ordered list, each step: icon, label, timestamp, optional note.
- Completed: sage check; current: espresso dot with ring; upcoming: muted outline.
- Cancelled: terminal red marker with reason.
- `aria-current="step"` on the current item.
- Vertical on all sizes; horizontal only on wide detail pages if labels remain readable.

## 7. Booking components

### 7.1 Date, time and guest selector

**Component:** `<x-customer.booking-search :date="$date" :time="$time" :guests="$guests" />`

- Date input with min today and max advance window.
- Time select or slot grid; slots disabled with reasons.
- Guest stepper 1–12 with a "More than 12?" link.
- "Check availability" primary button.
- Inline validation and a summary on failure.
- Date change triggers a slot refresh via AJAX; guests do not.

### 7.2 Floor map

**Component:** `<x-customer.floor-map :floor="$floor" :tables="$tables" />`

- Aspect-ratio stage, image, marker layer.
- Markers are buttons with code, capacity and state in the accessible name.
- Legend above or beside the map.
- List toggle always visible.
- Loading, empty, error and conflict states.
- Full detail in `floor-map-design.md`.

### 7.3 Table marker

**Component:** `<x-customer.table-marker :table="$table" />`

- 44px minimum, code label, capacity pill on focus/hover.
- Variants: available, selected, too-small, reserved, held.
- State includes an icon or pattern, not colour alone.
- `aria-pressed` reflects selection.
- Disabled markers remain focusable for discovery? No: disabled tables are announced through the list; on the map they use `aria-disabled="true"` and explain the reason on activation.

### 7.4 Table availability legend

**Component:** `<x-customer.table-legend />`

- Items: Available, Selected, Too small, Reserved, On hold.
- Each item has a swatch, shape/pattern sample and text label.
- Collapsible on mobile; expanded by default on desktop.
- Not the only place states are explained; the list repeats them in text.

### 7.5 Selected table summary

**Component:** `<x-customer.selected-table :table="$table" :booking="$booking" />`

- Table code, floor, capacity, date, time, guests, duration.
- "Continue" primary, "Choose another table" secondary.
- Empty state explains how to select.
- Sticky on mobile above the safe area.

### 7.6 Table list alternative

**Component:** `<x-customer.table-list :tables="$tables" :selected="$selectedId" />`

- Real table with caption.
- Columns: Table, Floor, Seats, State, Action.
- Available rows have a Select button; selected rows show Selected with `aria-pressed`.
- Disabled rows state the reason in text.
- Sorted by capacity then code.
- Updates in sync with the map selection.

## 8. Inventory and equipment components

### 8.1 Stock level indicator

**Component:** `<x-admin.stock-level :balance="$balance" :minimum="$minimum" :unit="$unit" />`

- Text: "12.5 kg" with a status label "Low" and a small bar.
- Bar: sage when above minimum, amber at or below minimum, red at zero.
- Percentage width capped at 100%; when minimum is zero, show "No minimum set".
- The bar is decorative; the text carries the meaning.

### 8.2 Ingredient row/card

**Component:** `<x-admin.ingredient-row :ingredient="$ingredient" />`

- Desktop row: name + SKU, unit, balance, minimum, status, nearest expiry, supplier, actions.
- Mobile card: name, balance large, status, minimum, supplier.
- Actions: View, Adjust, Receive.
- Expired batch: red "Expired" badge plus the date.

### 8.3 Stock movement row

**Component:** `<x-admin.movement-row :movement="$movement" />`

- Date/time, ingredient, type badge, signed change, balance after, reason, user, reference.
- Positive changes prefixed "+", negative "−"; colour reinforces but text is explicit.
- Reference links to the receipt when present.
- No edit action; corrections use a new adjustment.

### 8.4 Receiving line

**Component:** `<x-admin.receiving-line :index="$i" :ingredients="$ingredients" />`

- Ingredient select, quantity, fixed unit label, unit cost, expiry (conditional), line total, remove.
- Add line appends and focuses the new ingredient select.
- Duplicate ingredient lines are flagged inline and block submit.
- Numeric inputs use `inputmode="decimal"`.
- Line total updates on input without a server call.

### 8.5 Equipment asset card

**Component:** `<x-admin.asset-card :asset="$asset" />`

- Asset code, name, category, location, condition badge, next maintenance.
- Condition badge: Excellent/Good (sage), Fair (amber), Needs repair (red), Retired (neutral).
- Actions: View, Add maintenance.
- Never shows stock units or quantities.

### 8.6 Maintenance timeline

**Component:** `<x-admin.maintenance-timeline :records="$records" />`

- Vertical timeline, newest first.
- Entry: type icon, date, summary, cost, performer, next due.
- Scheduled future entries use an outlined marker.
- Empty: "No maintenance recorded yet."

## 9. AJAX contract index

| Component | Trigger | Route | Method | Payload | Response | Target |
|---|---|---|---|---|---|---|
| Menu results | Filter/search/sort/page | `customer.menu.results` | GET | query string | HTML | `#menu-results` |
| Product add | Add to cart | `customer.cart.store` | POST | `product_id`, `quantity`, `notes?` | JSON + cart count | badge, toast |
| Cart update | Quantity change | `customer.cart.update` | PATCH | `item_id`, `quantity` | JSON + summary HTML | row, `#cart-summary` |
| Cart remove | Remove | `customer.cart.destroy` | DELETE | `item_id` | JSON + summary HTML | `#cart-items`, `#cart-summary` |
| Cart type | Takeaway/dine-in | `customer.cart.type` | PATCH | `type`, `booking_id?` | HTML | `#order-type-panel` |
| Offer apply | Apply code | `customer.checkout.offer` | POST | `code` | JSON totals | `#checkout-summary` |
| Points apply | Apply points | `customer.checkout.points` | POST | `points` | JSON totals | `#checkout-summary` |
| Place order | Submit | `customer.orders.store` | POST | checkout payload + idempotency key | JSON redirect or 422 | form |
| Booking slots | Date change | `customer.booking.slots` | GET | `date` | HTML options | `#arrival-time` |
| Booking availability | Load/refresh | `customer.booking.availability` | GET | `date`, `time`, `guests`, `floor?` | JSON + list HTML | map, list |
| Booking confirm | Confirm | `customer.bookings.store` | POST | selection + idempotency key | JSON redirect or 409 | form |
| Cancel booking | Cancel | `customer.bookings.cancel` | PATCH | `reason?` | JSON + row HTML | row/card |
| Notifications read | Open/mark | `customer.notifications.read` | PATCH | `id` or `all` | JSON + count | list, badge |
| Admin bookings list | Filter/page | `admin.bookings.index` | GET | query string | HTML | `#bookings-results` |
| Booking status | Confirm/cancel/arrive | `admin.bookings.status` | PATCH | `status`, `reason?` | JSON + row/detail HTML | row/detail |
| Booking reassign | Change table | `admin.bookings.table` | PATCH | `cafe_table_id` | JSON + detail HTML | detail panel |
| Floor layout save | Save layout | `admin.floors.layout` | PUT | layout JSON + version | JSON canonical layout | editor state |
| Floor image upload | Upload | `admin.floors.image` | POST | multipart image | JSON temp path + dimensions | preview |
| Product list | Filter/page | `admin.products.index` | GET | query string | HTML | `#products-results` |
| Product availability | Toggle | `admin.products.availability` | PATCH | `is_available` | JSON + row | row |
| Order status | Advance/cancel | `admin.orders.status` | PATCH | `status`, `reason?` | JSON + row/detail | row/detail |
| Ingredient list | Filter/page | `admin.inventory.ingredients.index` | GET | query string | HTML | `#ingredients-results` |
| Stock adjustment | Submit | `admin.inventory.movements.store` | POST | ingredient, direction, quantity, reason | JSON + balance HTML | balance, toast |
| Receipt post | Submit | `admin.inventory.receipts.store` | POST | receipt payload | JSON redirect or 422 | form |
| Offer toggle | Activate/pause | `admin.offers.status` | PATCH | `status` | JSON + row | row |
| Notifications read | Mark read/all | `admin.notifications.read` | PATCH | `id` or `all` | JSON + count | list, badge |
| Dashboard widgets | Date range/refresh | `admin.dashboard.widgets` | GET | `range`, `from`, `to` | HTML partials | `#dashboard-widgets` |

The developer must confirm every route name against the implemented `routes/web.php` and update this table if a name changes.

## 10. JavaScript module pattern

Each page initialises only the modules it needs.

```html
<div data-module="bookings-index" data-endpoint="{{ route('admin.bookings.index') }}">...</div>
```

```js
const modules = {
  "bookings-index": function (root) {
    // Bind only inside root, using delegated handlers.
  }
};

document.querySelectorAll("[data-module]").forEach(function (root) {
  const name = root.getAttribute("data-module");
  if (modules[name]) {
    modules[name](root);
  }
});
```

Rules:

- One module per feature area.
- Delegated handlers bind to `document` or the module root, never to elements that may be replaced.
- No inline `onclick` attributes.
- No global variables except the single app namespace.
- Use `const`/`let`; the project may use ES modules via Vite.
- Keep formatting, validation feedback and DOM replacement in shared helpers.
- Do not duplicate CSRF or error handling per module.

## 11. Component accessibility requirements

| Component | Requirement |
|---|---|
| Data table | Caption, column headers, sortable header buttons with `aria-sort` |
| Tabs | `aria-selected`, `aria-controls`, arrow-key navigation when used as tabs |
| Modal | `role="dialog"`, `aria-modal="true"`, labelled by title, focus trap |
| Offcanvas | Same as modal plus `aria-expanded` on the trigger |
| Toast | `role="status"` or `role="alert"`, not both |
| Stepper | Labelled buttons, live announcement of value |
| Floor map | Group label, button markers, keyboard order, list alternative |
| Status badge | Text label, not colour alone |
| Pagination | `nav` with `aria-label="Pagination"`, `aria-current="page"` |
| Filter chips | Remove button with an accessible name including the filter |
| Image upload | Label, accepted types, error linked to the input |
| Confirmation modal | Focus starts on Cancel for destructive actions |
| Loading region | `aria-busy="true"` while loading, removed on completion |

## 12. Component delivery checklist

For every component, `cafe-developer` should provide:

- [ ] Blade component or partial with documented props
- [ ] Default, hover, focus, active, disabled, loading, empty and error states
- [ ] Mobile and desktop layouts
- [ ] Accessible name, role and keyboard behaviour
- [ ] Server-rendered fallback when JavaScript is unavailable, where practical
- [ ] AJAX contract implemented exactly as specified
- [ ] Feature test for the endpoint and the validation path
- [ ] No hardcoded route paths or colours
