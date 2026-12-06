# Customer Screen Specifications — HummingBirdCafe Sri Lanka

Screen-by-screen specification for the customer-facing Blade views. Each screen lists its route name, layout, components, data, states and responsive behaviour. Route names are proposals; `cafe-developer` confirms them in `routes/web.php`.

## Global customer shell

**Layout file:** `resources/views/layouts/customer.blade.php`

**Structure**

```text
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
  navbar: logo | primary nav | cart | account | menu toggle
</header>
<div id="flash-region" aria-live="polite"></div>
<main id="main" tabindex="-1">
  @yield('content')
</main>
<footer>
  cafe details | opening hours | links | social
</footer>
<div id="toast-region" aria-live="polite" aria-atomic="true"></div>
<div id="modal-root"></div>
```

**Header**

| Element | Desktop | Mobile |
|---|---|---|
| Logo | 40 px mark + wordmark | Mark + short wordmark |
| Primary nav | Home, Menu, Book a Table, Offers | Inside offcanvas |
| Cart | Icon + badge + "Cart" | Icon + badge only |
| Account | Avatar/initial dropdown, or "Sign in" | Inside offcanvas |
| Menu toggle | Hidden | 44 × 44 button, `aria-expanded` |

**Behaviour**

- Header becomes compact (56 px) after 120 px of scroll, with a subtle shadow; it never hides completely.
- Offcanvas closes on navigation, `Esc`, backdrop click, and returns focus to the toggle.
- Cart badge updates from a shared cart state; the accessible name includes the count.
- Flash messages auto-dismiss after 6 seconds, pause on hover/focus, and can be dismissed manually.
- Toasts stack bottom-right on desktop, bottom-centre above the safe area on mobile; maximum three visible.

**Footer**

- Four columns on desktop: brand and short description, opening hours, quick links, contact.
- Accordion on mobile.
- Copyright with current year.

**Accessibility**

- One `<h1>` per page, inside `<main>`.
- Landmarks: `header`, `nav` with `aria-label`, `main`, `footer`.
- Skip link visible on focus.

## 1. Home

**Route:** `customer.home` (`/`)

**Purpose:** Establish the brand, route to menu or booking, surface offers.

**Layout**

| Region | Desktop | Mobile |
|---|---|---|
| Hero | 2 columns: copy 55%, image 45%, min-height 520 px | Stacked: copy over image, 420 px |
| Category strip | 6–8 tiles in a row | Horizontal scroll with snap |
| Featured products | 4 cards in a row | 2 columns, then 1 below 400 px |
| Offers | 2 cards side by side | Stacked |
| Info strip | 3 columns: hours, location, contact | Stacked |

**Hero content**

- Eyebrow: "Colombo · Sri Lanka" (from settings).
- H1: cafe name or approved tagline.
- Supporting line, maximum two lines.
- Primary button "View menu" (`customer.menu.index`).
- Secondary button "Book a table" (`customer.booking.create`).
- Background image with a warm overlay; text contrast must remain AA at all sizes.

**Featured products**

- Product card: image 4:3, name, short description clamped to two lines, price, availability.
- "View full menu" text link after the grid.

**Offers strip**

- Card: label "Offer", title, one-line description, validity, "View offers".
- Hidden entirely when no active offer exists.

**States**

- Skeleton cards for products/offers on slow connections; hero is server-rendered.
- Image error shows a coffee-toned placeholder with initials.
- No featured products: section hidden.
- No offers: section hidden.

**AJAX:** None on initial load. Optional "load more" is not used here.

**Acceptance criteria**

- Primary action above the fold at 360 × 640.
- LCP image is compressed and served in WebP/AVIF where supported.
- All copy comes from settings or content tables, not hardcoded view text, where the brief requires admin management.

## 2. Menu

**Route:** `customer.menu.index` (`/menu`)

**Purpose:** Browse, search and filter products.

**Layout**

- Page header: H1 "Menu", short line, result count.
- Sticky filter bar below the header on desktop; collapsible filter panel on mobile with an "Filters" button showing an active count.
- Category chips: horizontally scrollable, `aria-pressed` on the active chip.
- Search input with a search icon and a clear button.
- Optional sort select: Recommended, Price low to high, Price high to low.
- Product grid: 4 columns `≥1200`, 3 `≥992`, 2 `≥576`, 1 below 576.
- Pagination: numbered on desktop, "Load more" on mobile (choose one per implementation; do not mix).

**Product card**

```text
[image 4:3, lazy]
[category eyebrow]
[name]
[short description, 2 lines]
[price]                 [availability badge]
[Add button / View]
```

- Entire card is clickable except the Add button.
- Hover raises the card 2 px and strengthens the border; focus shows the same plus ring.
- Unavailable: image at 60% opacity, "Currently unavailable" badge, Add disabled.

**Filter behaviour**

- Changing a filter updates the URL query string with `replaceState` and fetches results via AJAX.
- Only `#menu-results` is replaced, containing the count, grid and pagination.
- The filter bar remains focused and unchanged.
- Clearing filters resets category, search, availability and price.

**States**

| State | Rendering |
|---|---|
| Loading | 6 skeleton cards; result count shows "Searching…" |
| Empty search | Icon, "No dishes match your search", Clear filters |
| Empty category | "Nothing available in this category right now", Browse all |
| Error | Inline alert above the grid, Retry, existing results retained |
| Slow network | Skeletons remain until the response or a 10-second timeout |

**Responsive**

- Filter panel becomes a full-screen sheet below `md` with Apply and Clear buttons.
- Chips scroll horizontally with visible edge fade.
- Product grid never causes horizontal page scroll.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Filter/search/sort/page | `customer.menu.results` | GET | HTML partial | `#menu-results` |

**Accessibility**

- Result count announced politely after each update.
- Active filters summarized in text above the grid on mobile.
- Cards are links with descriptive accessible names, not divs with click handlers.

## 3. Product panel

**Route:** `customer.menu.show` (`/menu/{product}`) for deep links; panel otherwise.

**Purpose:** Inspect a product and add it to the cart.

**Desktop (`≥992px`)**

- Bootstrap offcanvas from the right, 480 px wide.
- Header: close button, category.
- Body: image 4:3, name as H2, price, full description, allergen/dietary notes, quantity stepper.
- Footer: sticky "Add to cart — Rs. 1,250.00" full-width primary button.

**Mobile (`<992px`)**

- Full-screen sheet sliding from the bottom.
- Sticky footer above the safe area.
- Close button 44 × 44 with "Close" accessible name.

**Fields**

| Field | Rules |
|---|---|
| Quantity | Integer 1–20, default 1, stepper and direct input |
| Notes | Only if approved; max 200 characters |

**States**

- Unavailable: Add disabled; text "Currently unavailable" replaces the price CTA.
- Adding: spinner, "Adding…", controls disabled.
- Success: panel closes, toast "2 × Flat White added", cart badge increments.
- Failure: alert inside panel, quantity preserved.
- Image error: placeholder.

**Acceptance criteria**

- Focus moves into the panel on open and returns to the trigger on close.
- `Esc` closes without adding.
- Quantity cannot be empty or zero when submitting.

## 4. Cart

**Route:** `customer.cart.index` (`/cart`)

**Purpose:** Review and adjust the order before checkout.

**Layout**

- Desktop: two columns — items 8/12, sticky summary 4/12.
- Mobile: items stacked, summary becomes a fixed bottom bar with total and "Checkout"; expanding the bar reveals the full summary.
- Page H1 "Your cart" with item count.

**Item row**

```text
[thumb 72] [name, options, unit price] [stepper] [line total] [remove]
```

- Below `md`: thumbnail 56 px, name and price on one line, stepper and remove below.
- Remove is a text button with a trash icon and accessible name "Remove Flat White".
- Quantity stepper uses `−` and `+` buttons with `aria-label`, plus a readonly display or input.

**Order type**

- Segmented control: Takeaway (default), Dine-in.
- Dine-in reveals booking selector:
  - "Link a booking" select of upcoming confirmed bookings.
  - "Walk-in" option, disabled with an explanation if walk-in ordering is not approved.

**Summary**

- Subtotal, offer discount, points redemption, total.
- Small print: "Final prices and availability are confirmed at checkout."
- Primary "Proceed to checkout".
- Secondary "Continue shopping".

**States**

- Empty: large icon, "Your cart is empty", "Browse menu".
- Item unavailable: amber row, "No longer available — remove to continue", checkout disabled.
- Price changed: info row with old and new price.
- Updating: row-level spinner, controls disabled for that row only.
- Error: alert above the list, previous state restored.
- Maximum quantity: stepper `+` disabled at 20 with helper text.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Change quantity | `customer.cart.update` | PATCH | JSON + summary HTML | row + `#cart-summary` |
| Remove item | `customer.cart.destroy` | DELETE | JSON + summary HTML | `#cart-items` + `#cart-summary` |
| Change order type | `customer.cart.type` | PATCH | HTML partial | `#order-type-panel` |

**Accessibility**

- Quantity changes announced: "Flat White quantity 2, line total Rs. 2,500.00."
- Remove confirmation only when removing the last item or an unavailable item.
- Sticky summary does not cover the last item; add bottom padding equal to its height.

## 5. Checkout

**Route:** `customer.checkout.show` (`/checkout`)

**Purpose:** Confirm details, choose fulfilment, place the order.

**Layout**

- Desktop: form 7/12, summary 5/12 sticky.
- Mobile: single column, summary collapsible at the top, submit bar at the bottom.

**Sections**

1. **Fulfilment** — read-only chips for Takeaway/Dine-in with "Change" returning to cart.
2. **Contact** — name, phone; email prefilled and read-only for signed-in customers.
3. **Timing** — takeaway pickup slot select; dine-in shows linked booking or walk-in notice.
4. **Notes** — optional, 280 characters, with counter.
5. **Payment** — "Pay at counter" selected; explanatory text that no card details are collected.
6. **Rewards and offers** — points redemption input, offer code input, applied summary.
7. **Review** — items compact list, totals, terms checkbox if required.

**Validation**

- Name required, 2–100 characters.
- Phone required, valid Sri Lankan or international format.
- Pickup slot required for takeaway and must be within available slots.
- Terms checkbox required only if the project manager requires it.

**States**

- Closed cafe: pickup select disabled, alert with next opening time, "Browse menu" action; "Place order" disabled.
- Slot expired while filling: alert "That pickup time is no longer available" and refreshed slots.
- Product unavailable: blocking panel listing items with "Remove and continue" or "Return to cart".
- Points/offer changed: recalculation panel showing the new total before confirm.
- Submitting: full-width button spinner, all inputs disabled, back navigation guarded.
- Success: redirect to `customer.orders.show` with a flash.
- Conflict: `409` panel with the reason and next action.
- Server error: reference code, Retry, cart preserved.

**Summary panel**

- Line items with quantity and line total.
- Subtotal, discount, points, total in large type.
- "Place order" primary button with total in the label on mobile.
- Secure-payment note is not used because there is no gateway.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Apply offer | `customer.checkout.offer` | POST | JSON totals + messages | `#checkout-summary` |
| Apply points | `customer.checkout.points` | POST | JSON totals | `#checkout-summary` |
| Refresh slots | `customer.checkout.slots` | GET | HTML partial | `#pickup-slot` |
| Place order | `customer.orders.store` | POST | JSON redirect URL or validation | form + errors |

**Acceptance criteria**

- The place-order button is disabled until required fields are valid.
- Double submission is impossible.
- The confirmation total equals the stored order total.
- No card fields exist anywhere in the DOM.

## 6. Order confirmation

**Route:** `customer.orders.show` (`/orders/{order}`) with `?placed=1`

**Purpose:** Reassure the customer and set expectations.

**Layout**

- Centred success panel, max-width 720 px.
- Check icon in sage circle, H1 "Order placed".
- Reference in large mono type with a copy button.
- Fulfilment summary: type, pickup time or table, items, total, payment status.
- Status timeline (current step highlighted).
- Primary "Track order" scrolls to the timeline; secondary "Back to menu".
- For takeaway, a prominent pickup time card.

**States**

- Just placed: success banner and confetti-free calm design.
- Returning later: no success banner; shows current status.
- Cancelled: red panel with reason if supplied.
- Not found or not owned: `404` page, never another customer's order.

## 7. Booking — step 1: date, time, guests

**Route:** `customer.booking.create` (`/book`)

**Purpose:** Collect the three inputs that determine availability.

**Layout**

- Stepper at top: 1 When → 2 Table → 3 Confirm.
- Form card max-width 640 px, centred.
- Desktop: date and time side by side; guests full width below.
- Mobile: stacked, large controls.

**Fields**

| Field | Control | Rules |
|---|---|---|
| Date | Native date input with min today, max +90 days | Required, not in the past, within booking window |
| Arrival time | Select of slots, or a slot grid | Required, within service hours, respects lead time |
| Guests | Stepper 1–12 plus "More than 12?" link | Required, at least 1 |

**Behaviour**

- Changing date refreshes available time slots through AJAX.
- Changing guests does not refetch availability until "Check availability".
- "Check availability" validates and navigates to step 2 with query parameters or a signed session payload.
- Helper text shows booking duration and cancellation policy once approved.

**States**

- Date closed: inline message and disabled continue.
- No slots: "No times available on this date. Try another day." with the next three available dates as chips.
- Guests exceed largest table: inline message and contact link.
- Loading slots: select disabled with spinner.
- Validation: field-level plus summary.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Date change | `customer.booking.slots` | GET | HTML options | `#arrival-time` |

## 8. Booking — step 2: choose a table

**Route:** `customer.booking.tables` (`/book/tables`)

**Purpose:** Select an available table that fits the party.

**Layout**

- Stepper: step 2 active.
- Search summary bar: date, time, guests, "Change" button.
- Floor tabs if multiple floors.
- Desktop: map 7/12, right panel 5/12 with legend, selected summary and list toggle.
- Mobile: map first with a "List view" toggle; selected summary sticky at the bottom; legend collapsible.
- The list alternative is always available through a clearly labelled toggle, not hidden in a menu.

**Map**

- Container preserves the floor image aspect ratio.
- Markers are 40 px minimum, 48 px on touch, positioned by normalized percentages.
- States: available (sage outline), selected (espresso fill), too small (muted, not selectable), reserved (hatched, lock), held (caramel dashed, clock), inactive (hidden).
- Selecting a marker updates the list and summary.
- Pan/zoom only if the image is dense; provide zoom buttons and reset.

**List alternative**

- Table code, floor, capacity, state, action.
- Sorted by capacity then code.
- Disabled rows explain why: "Seats 2, needs 4", "Reserved 7:00–8:30 pm".
- The list uses the same selection state as the map.

**Selected summary**

- Table code, floor, capacity, date, time, guests, duration.
- "Continue" primary; "Choose another table" secondary.
- If nothing selected, the panel explains how to choose and the Continue button is disabled.

**States**

- Loading: skeleton map with a spinner and disabled list.
- No availability: empty illustration, "No tables for this time", "Change search", next available times.
- Conflict on continue: amber panel, reload availability, keep inputs.
- Error: retry panel; the list remains usable if only the map fails.
- Sold out floor: tab shows a count badge; selecting shows the empty state.

**AJAX contract**

| Trigger | Route | Method | Response | Target |
|---|---|---|---|---|
| Load/refresh availability | `customer.booking.availability` | GET | JSON states + HTML list | map + list |
| Select table | none (client state) | — | — | summary panel |
| Continue | `customer.booking.review` | POST | redirect | — |

**Accessibility**

- The map has `role="group"` with an accessible name and instructions.
- Markers are buttons with accessible names including code, capacity and state.
- Arrow-key navigation moves between markers in reading order; `Enter`/`Space` selects.
- The list is a real table with row headers and a caption.
- State changes are announced.

## 9. Booking — step 3: review and confirm

**Route:** `customer.booking.review` (`/book/review`)

**Purpose:** Final check before creating the booking.

**Content**

- Booking summary card: date, time, guests, table, floor, duration.
- Contact card: name, phone, email, "Edit" link to profile.
- Policy card: cancellation window, arrival grace period, no-show note.
- Optional note field if approved.
- Primary "Confirm booking"; secondary "Back".

**States**

- Table no longer available: blocking conflict panel with "Choose another table" and "Change search".
- Session expired: sign-in modal, then return to review.
- Submitting: spinner, controls disabled, duplicate prevention.
- Success: redirect to confirmation.
- Failure: error panel with retry; selection preserved.

**Acceptance criteria**

- The server revalidates capacity, time and overlap inside a transaction.
- The customer cannot edit the table code or capacity in the request payload.
- The confirmation is idempotent.

## 10. Booking confirmation

**Route:** `customer.bookings.show` (`/bookings/{booking}`) with `?created=1`

**Content**

- Success icon, H1 "Table booked".
- Reference, date, time, guests, table, floor.
- "Add to calendar" if approved (downloads `.ics`).
- Policy reminder.
- Primary "View my bookings"; secondary "Order ahead" only if approved; tertiary "Back to home".

**States**

- Created: success banner.
- Existing: no banner, details plus allowed actions.
- Cancelled: status banner and no actions except rebook.
- Not owned: `404`.

## 11. My bookings

**Route:** `customer.bookings.index` (`/bookings`)

**Layout**

- Tabs: Upcoming, Past, Cancelled.
- Cards on mobile, table on desktop.
- Each row: reference, date/time, guests, table, status, actions.

**States**

- Empty upcoming: "No upcoming bookings", "Book a table".
- Empty past: "No past bookings yet."
- Cancellation success: toast and row updated.
- Cancel blocked by policy: disabled action with reason.

**Actions**

- View details.
- Cancel (confirmation modal naming date/time/table).
- Add to calendar.
- Edit time only if approved.

## 12. My orders

**Route:** `customer.orders.index` (`/orders`)

**Layout**

- Filter chips: All, Active, Completed, Cancelled.
- Order cards: reference, date, type, item count, total, status badge, "View".
- Order detail: status timeline, items, totals, payment status, pickup/table, notes.

**States**

- Empty: "No orders yet", "Browse menu".
- Active order: timeline auto-refreshes every 60 seconds while visible.
- Refresh error: keep last data, show "Last updated X minutes ago" and Retry.
- Cancelled: red marker and reason.
- Reorder: only if approved.

**Accessibility**

- Timeline is an ordered list with `aria-current="step"`.
- Auto-refresh does not move focus or announce every poll; only status changes are announced.

## 13. Rewards

**Route:** `customer.rewards.index` (`/rewards`)

**Layout**

- Balance hero card: large points number, "points", equivalent value if approved, "How points work" disclosure.
- Two small cards: earned this month, redeemed this month.
- Transactions table: date, type, order, change, balance.
- Mobile: transactions become stacked rows.

**States**

- Zero balance: explain how to earn; no empty table.
- Loading: skeleton for the table only.
- Error: inline retry.
- Expiring points: info banner if expiry is approved.

## 14. Offers

**Route:** `customer.offers.index` (`/offers`)

**Layout**

- H1 "Offers", short line.
- Cards in a 2-column grid desktop, 1 column mobile.
- Card: image or pattern, title, description, validity, eligibility, terms disclosure, code with copy button.
- Expired toggle at the bottom.

**States**

- None active: friendly empty state with menu action.
- Expired: muted card with "Expired" badge.
- Copy success: toast "Code copied".
- Code not applicable: explanation in checkout, not here.

## 15. Notifications

**Route:** `customer.notifications.index` (`/notifications`)

**Layout**

- Header with unread count and "Mark all as read".
- List grouped by Today, Earlier.
- Row: type icon, title, body, relative time, unread dot, link.

**States**

- Empty: "You are all caught up."
- Unread: bold title, sage dot, left border.
- Related record missing: no link, body only.
- Load error: retry.
- Mark-all success: unread styling removed, count zero.

## 16. Profile

**Route:** `customer.profile.edit` (`/profile`)

**Layout**

- Two-column on desktop: navigation tabs (Profile, Security) and form card.
- Mobile: tabs become a select or stacked links.

**Fields**

- Name, email (read-only with "Change email" flow), phone, marketing preference if approved.
- Security: current password, new password, confirmation.

**States**

- Saved: inline success alert, navbar name updates.
- Validation: inline errors.
- Wrong current password: field error.
- Session expired: sign-in modal.

## 17. Authentication screens

**Routes:** `login`, `register`, `password.request`, `password.reset`

**Layout**

- Split screen on desktop: brand panel left (image + quote), form right.
- Mobile: logo above a single-column form.
- Max-width 440 px form.

**Fields and rules**

- Sign in: email, password, remember.
- Register: name, email, phone, password (min 8, confirmed), terms.
- Forgot: email.
- Reset: email, password, confirmation.

**States**

- Invalid credentials: generic alert.
- Throttled: countdown message.
- Link expired: explanation and resend.
- Success: redirect to intended page.

## 18. Error and system pages

| Page | Content | Actions |
|---|---|---|
| 404 | "We could not find that page." | Home, Menu |
| 403 | "You do not have access to this page." | Home, Sign in |
| 419 | "Your session expired." | Sign in |
| 429 | "Too many requests. Try again shortly." | Retry |
| 500 | "Something went wrong on our side." + reference | Retry, Home |
| Offline | Persistent banner | Retry when online |
| Maintenance | Cafe name, message, hours | Refresh |

All error pages use the customer shell where possible, keep the header and footer, and never show technical details.

## Screen inventory summary

| # | Screen | Route | Auth |
|---|---|---|---|
| 1 | Home | `customer.home` | No |
| 2 | Menu | `customer.menu.index` | No |
| 3 | Product panel | `customer.menu.show` | No |
| 4 | Cart | `customer.cart.index` | No |
| 5 | Checkout | `customer.checkout.show` | Yes |
| 6 | Order confirmation/detail | `customer.orders.show` | Yes |
| 7 | Booking step 1 | `customer.booking.create` | No |
| 8 | Booking step 2 | `customer.booking.tables` | No |
| 9 | Booking step 3 | `customer.booking.review` | Yes |
| 10 | Booking confirmation/detail | `customer.bookings.show` | Yes |
| 11 | My bookings | `customer.bookings.index` | Yes |
| 12 | My orders | `customer.orders.index` | Yes |
| 13 | Rewards | `customer.rewards.index` | Yes |
| 14 | Offers | `customer.offers.index` | No |
| 15 | Notifications | `customer.notifications.index` | Yes |
| 16 | Profile | `customer.profile.edit` | Yes |
| 17 | Auth | `login`, `register`, etc. | No |
| 18 | Errors | framework + custom | Mixed |
