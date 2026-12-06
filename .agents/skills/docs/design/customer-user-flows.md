# Customer User Flows — HummingBirdCafe Sri Lanka

All flows assume the customer layout, mobile-first behaviour and the components defined in `component-specifications.md`. Route names are proposals for `cafe-developer` to confirm against `routes/web.php`. Currency is LKR and times use `Asia/Colombo`.

## Flow index

| # | Flow | Entry point | Requires sign-in |
|---|---|---|---|
| C1 | Discover the cafe | Home | No |
| C2 | Browse the menu | Menu | No |
| C3 | View a product | Menu card | No |
| C4 | Manage the cart | Add to cart | No |
| C5 | Checkout — takeaway | Cart | Yes |
| C6 | Checkout — dine-in | Cart or booking confirmation | Yes |
| C7 | Book a table | Book a Table | Yes at confirm |
| C8 | View, edit or cancel a booking | My Bookings | Yes |
| C9 | Track an order | Order confirmation or My Orders | Yes |
| C10 | Earn and redeem loyalty points | Rewards / checkout | Yes |
| C11 | View and apply offers | Offers / checkout | No to view, yes to apply |
| C12 | Read notifications | Notification bell / Notifications | Yes |
| C13 | Register, sign in, reset password | Account | No |
| C14 | Manage profile | Profile | Yes |

## Global flow rules

1. **Return-to-intent.** If a signed-out customer starts checkout or confirms a booking, send them to sign in and return them to the exact step with their input preserved in the session where safe.
2. **Server recalculation.** Cart totals shown in the browser are provisional. The checkout review always recalculates prices, availability, points and offer eligibility on the server.
3. **No silent failure.** Every AJAX action has a visible loading state, a success message and an error state.
4. **Preserve context.** Filtering, searching and paginating the menu or order history never resets scroll position or loses the chosen category.
5. **Idempotent confirmation.** The "Place order" and "Confirm booking" buttons disable on submit and use a server-side guard against double submission.
6. **Session expiry.** A `419` response opens a small modal: "Your session expired. Sign in again to continue." The intended action is retried only after sign-in.
7. **Network failure.** A failed request shows an inline alert with a Retry action; the form values remain in place.
8. **Empty cart.** Checkout is unreachable with an empty cart; direct navigation shows an empty state with "Browse menu".

## C1 — Discover the cafe

**Goal:** Understand what the cafe offers and reach menu or booking in one action.

1. Customer opens `/`.
2. Page shows hero with cafe name, one-line promise, primary "View menu" and secondary "Book a table".
3. Below the hero: opening hours, location, featured categories, up to four featured products, up to two active offers.
4. If no offers are active, the offers strip is omitted rather than showing an empty box.
5. Customer selects a call to action.

**States**

| State | Behaviour |
|---|---|
| Loading | Hero text is server-rendered; product and offer strips show skeleton cards |
| No featured products | Strip is hidden; category grid remains |
| No active offers | Offers strip hidden |
| Image failure | Neutral coffee-toned placeholder with the product name |

**Acceptance criteria**

- Hero primary action reaches the menu in one tap.
- Opening hours and address are rendered from settings, not hardcoded in the view.
- All images have alt text or are marked decorative.

## C2 — Browse the menu

**Goal:** Find products by category, search or price.

1. Customer opens Menu.
2. Category chips appear horizontally scrollable on mobile, wrapped on desktop: All, Coffee, Tea, Cold drinks, Breakfast, Mains, Desserts, Snacks (actual categories come from the database).
3. Product grid shows image, name, short description, price, and availability badge.
4. Customer can search by name and filter by category, availability, and price range.
5. Filters apply through AJAX and replace only the product grid and result count.
6. Pagination or "Load more" appends the next page without losing filters.
7. Selecting a card opens the product detail.

**States**

| State | Behaviour |
|---|---|
| Loading | Six skeleton cards in the grid; filter bar stays interactive |
| Empty search | "No dishes match 'latte'. Try a different word or clear filters." with Clear filters |
| Empty category | "Nothing is available in Desserts right now." with "Browse all" |
| Unavailable product | Card remains visible with a muted image and "Currently unavailable" badge; the add action is disabled |
| Error | Inline alert above the grid with Retry; existing results remain visible |

**Rules**

- Unavailable products are hidden from the default grid but remain findable through search only if the project manager approves; default is hidden everywhere for customers.
- Price sort is optional; if added, it is server-side and reflected in the URL query string.
- The URL reflects category and search so the page can be shared and back/forward works.

**Acceptance criteria**

- Category change updates the grid without a full page reload.
- Back button restores the previous category and search.
- Keyboard users can reach every card and the add action.

## C3 — View a product

**Goal:** Decide whether to add the product and choose a quantity.

1. Customer selects a product card.
2. On `≥992px`, a right-side offcanvas opens with the product image, name, full description, price, allergens/notes if supplied, quantity stepper and "Add to cart".
3. On `<992px`, a full-screen sheet opens with the same content and a sticky bottom "Add to cart" bar.
4. The URL updates with a shareable product identifier only if the project manager wants deep links; otherwise the panel is local state.
5. Customer changes quantity with the stepper or by typing; quantity is an integer from 1 to 20.
6. Customer adds to cart.
7. The offcanvas closes, the cart badge increments, and a toast confirms: "2 × Flat White added to cart." with a "View cart" link.

**States**

| State | Behaviour |
|---|---|
| Unavailable | Add button disabled with "Currently unavailable"; quantity disabled |
| Quantity invalid | Inline message "Enter a quantity between 1 and 20"; add disabled |
| Add in progress | Button shows spinner and "Adding…"; stepper disabled |
| Add failed | Inline alert inside the panel; quantity preserved; Retry available |
| Signed-out | Add to cart works; cart is stored in the session |

**Acceptance criteria**

- Adding the same product twice increments the existing cart line rather than duplicating it.
- The toast is announced by a polite live region.
- Closing the panel returns focus to the product card that opened it.

## C4 — Manage the cart

**Goal:** Review and adjust the order before checkout.

1. Customer opens Cart from the navbar badge or the add-to-cart toast.
2. Cart shows line items: thumbnail, name, unit price, quantity stepper, line total, remove action.
3. Order type selector appears as two segmented buttons: "Dine-in" and "Takeaway". Default is Takeaway until a booking is linked.
4. For Dine-in, a booking selector appears: "Link a booking" or "Walk-in".
5. Summary panel shows subtotal, discount, points redemption (if applied), total, and a short "Prices are confirmed at checkout" note.
6. Quantity changes and removals update the cart and summary through AJAX.
7. Emptying the cart shows the empty state.
8. Customer selects "Proceed to checkout".

**States**

| State | Behaviour |
|---|---|
| Empty | Illustration, "Your cart is empty", "Browse menu" primary action |
| Quantity 0 | Line is removed after confirmation if the cart has other items; no confirmation if it is the only line |
| Item became unavailable | Line is flagged "No longer available" and excluded from the total; customer must remove it before checkout |
| Price changed | Line shows "Price updated from Rs. X to Rs. Y" and the new price is used after acknowledgment |
| Update failed | Inline alert, previous quantity restored, Retry |
| Maximum quantity | Stepper caps at 20 per line; message explains the limit |

**Rules**

- Cart line identity is product + selected options (options only if approved later).
- The cart persists for the session and for a signed-in customer across devices only if the project manager approves server-side carts; default is session cart plus server-side order at checkout.
- Removing the last item collapses the summary and shows the empty state without navigation.

**Acceptance criteria**

- Totals always match the server response after every mutation.
- Removing an item is announced to screen readers.
- Cart badge and summary never disagree.

## C5 — Checkout: takeaway

**Goal:** Place a takeaway order and know when to collect it.

1. Customer selects Takeaway and proceeds.
2. If signed out, sign-in modal or page appears with return to checkout.
3. Checkout shows: contact details (name, phone), pickup time selector, order notes, payment method (Pay at counter by default), points redemption if eligible, offer code if eligible, and order summary.
4. Pickup time options are generated from opening hours and a preparation lead time. The earliest selectable slot is now + lead time, rounded to the next 15 minutes.
5. Customer reviews and selects "Place order".
6. Server revalidates product availability, prices, points balance and offer eligibility inside a transaction.
7. On success, show the confirmation screen with order reference, pickup time, items, total and status "Placed".
8. A notification is created and, if enabled, an in-app notification badge updates.

**States**

| State | Behaviour |
|---|---|
| Closed cafe | Pickup selector disabled with "We are closed now. Ordering resumes at 8:00 am." and an option to browse only |
| No pickup slots today | Message "No pickup slots left today" with next available day |
| Phone invalid | Field-level message and summary error |
| Product became unavailable | Review step lists the affected items and offers "Remove and continue" or "Return to cart" |
| Price changed | Review step shows old and new total with explicit acknowledgment |
| Points balance changed | Redemption is recalculated; customer is told the new total before confirming |
| Duplicate submit | Button disabled; server rejects a second identical request within the idempotency window |
| Payment | No card data is collected. Payment status is "Unpaid" until counter payment is recorded |
| Server error | Error panel with reference number and Retry; cart is preserved |

**Acceptance criteria**

- The confirmation is reachable only after a successful server response.
- Refreshing the confirmation page does not create another order.
- The order reference is visible and copyable.
- The total on the confirmation equals the stored order total.

## C6 — Checkout: dine-in

**Goal:** Order food for consumption at the cafe, linked to a booking or as a walk-in.

1. Customer selects Dine-in in the cart.
2. Customer either links an upcoming confirmed booking or chooses Walk-in.
3. If a booking is linked, the table and guest count are shown read-only.
4. If Walk-in, the customer may optionally enter a table number only if staff-assisted ordering is approved; otherwise walk-in orders are placed at the counter and the customer sees "Order at the counter" instead of checkout. Default design: walk-in orders can be placed from the table using a table QR code later; not in the first release.
5. Remaining checkout steps match C5, with "Serve time" replaced by "Send to kitchen now".
6. Confirmation shows "We are preparing your order" and the linked table if any.

**States**

- Booking cancelled while ordering: block checkout with "This booking was cancelled. Choose another booking or order takeaway."
- Booking time passed: allow order only if the cafe policy permits; otherwise explain and offer takeaway.
- No booking and walk-in disabled: show a clear message and a "Book a table" action.

**Acceptance criteria**

- A dine-in order can never reference a booking belonging to another customer.
- The linked table is displayed on the confirmation and in order history.
- The order type is stored immutably on the order.

## C7 — Book a table

**Goal:** Reserve a table for a date, time and guest count with confidence that it is available.

### Step 1 — When and how many

1. Customer opens Book a Table.
2. Fields: date (default today), arrival time (slot list), guest count (1–12, then "More than 12? Contact us").
3. Inline help: "Bookings are held for 90 minutes." once approved.
4. Customer selects "Check availability".
5. The form validates locally and on the server; invalid dates/times show field errors.
6. On success, go to Step 2 and fetch availability.

**States**

- Date in the past: field error "Choose today or a future date."
- Closed day: "We are closed on this date. Choose another day."
- Time outside service: disabled slots with the reason in a tooltip/help text.
- Guest count above the largest table: "No table seats 13 guests. Contact us for group bookings."
- Loading availability: skeleton map and list, controls disabled.

### Step 2 — Choose a table

1. Show floor tabs if more than one floor.
2. Show the floor map with markers coloured and shaped by state, plus a synchronized list view below or beside the map.
3. Only tables with capacity ≥ guest count are selectable.
4. Selecting a marker or list row selects the table in both views.
5. Selected summary panel shows table code, floor, capacity, date, time and guests, with "Continue".
6. Customer may change date/time/guests with a "Change search" action that returns to Step 1 with values preserved.

**States**

| State | Map | List | Message |
|---|---|---|---|
| Available | Filled sage outline | Selectable row with capacity | — |
| Selected | Espresso fill, white code, focus ring | Highlighted row, check icon | Summary panel appears |
| Too small | Muted, not selectable | Row disabled with "Seats 2, needs 4" | Helper text when hovered/focused |
| Reserved | Diagonal hatch, lock icon | Row with "Reserved" badge, disabled | — |
| Held | Caramel dashed outline with clock | "On hold" badge, disabled | "Someone else is choosing this table." |
| Inactive | Hidden from customer map | Hidden | — |
| No tables | Empty map illustration | Empty state | "No tables are available for this time. Try another time." |
| Load error | Error panel over map | Error row | Retry |

### Step 3 — Review and confirm

1. Show date, time, guests, table, floor, duration, and the cancellation policy.
2. Show contact details from the profile with an "Edit" link.
3. Optional note field (max 280 characters) only if approved.
4. Customer selects "Confirm booking".
5. Server locks and rechecks the table interval inside a transaction.
6. On success: confirmation screen with booking reference, add-to-calendar action (optional), "View my bookings" and "Order ahead" if dine-in ordering before arrival is approved.
7. Notification is created.

**Conflict handling**

- If the table was taken between Step 2 and confirmation, return `409` with a clear message: "Table T4 was just booked for 7:30 pm. Choose another table." Keep Step 1 values and reload Step 2 availability.
- Do not auto-select a different table.
- Do not charge or hold without telling the customer.

**Acceptance criteria**

- Guest count can never exceed the selected table capacity, enforced on the client and server.
- Two concurrent requests for the same table and overlapping interval cannot both succeed.
- The confirmation page is idempotent and shows the stored booking.
- The list alternative offers the same tables and states as the map.

## C8 — View, edit or cancel a booking

1. Customer opens My Bookings.
2. List is grouped into Upcoming and Past, with status badges.
3. Customer opens a booking to see details and allowed actions.
4. Allowed actions depend on policy: Cancel, Edit time (if approved), Add to calendar.
5. Cancel opens a confirmation modal naming the date, time and table.
6. On confirmation, the booking status becomes Cancelled and the slot is released.
7. A success alert appears and the list updates through AJAX.

**States**

- Cannot cancel within the policy window: the action is disabled with the reason and a contact link.
- Already cancelled: actions hidden; status explains.
- No-show: read-only.
- Edit not approved: no edit action.
- Concurrent cancellation: server returns a conflict; the list refreshes and shows the current status.

**Acceptance criteria**

- A customer can never view or act on another customer's booking.
- Cancelling twice is safe and does not produce an error page.

## C9 — Track an order

1. Customer opens My Orders or the confirmation link.
2. Order list shows reference, date, type, total, status badge.
3. Order detail shows items, quantities, unit price snapshots, totals, payment status, and a status timeline: Placed → Confirmed → Preparing → Ready → Completed.
4. For takeaway, the pickup time is prominent.
5. For dine-in, the table is prominent.
6. Status refreshes through polling or an explicit Refresh action; the default is a Refresh button plus automatic refresh every 60 seconds while the tab is visible.
7. Customer can reorder a past order if approved; default is not included.

**States**

- Cancelled: timeline stops with a clear cancelled marker and reason if supplied.
- Empty history: "You have not placed an order yet." with Browse menu.
- Refresh failure: keep the last known status and show "Last updated 2 minutes ago. Retry."

**Acceptance criteria**

- Status labels match the admin vocabulary exactly.
- The customer never sees internal notes.
- Polling stops when the tab is hidden and after the order is completed.

## C10 — Earn and redeem loyalty points

1. Customer opens Rewards.
2. Balance card shows current points, equivalent value if approved, and "How points work" help.
3. Transaction table shows date, type (Earned, Redeemed, Adjusted, Expired), order reference, points change, balance after.
4. At checkout, an eligible customer sees "Use points" with a slider or input capped by balance and the order's redemption limit.
5. Applying points recalculates the total on the server.
6. Removing points restores the original total.
7. On order completion and payment confirmation, points are earned and a transaction appears.

**States**

- Zero balance: "You have no points yet. Earn points when your order is completed."
- Points not yet available: pending points are shown separately if the business rule includes pending; otherwise they are not shown at all.
- Redemption exceeds limit: input clamps and helper text explains the cap.
- Balance changed during checkout: server rejects with a message and the new balance; the customer can reapply.
- Negative balance: impossible by design; server enforces.

**Acceptance criteria**

- The points ledger is the only source of the balance.
- A redemption cannot be applied twice to the same order.
- The customer can see exactly which order earned or spent points.

## C11 — View and apply offers

1. Customer opens Offers.
2. Active offers appear as cards with title, description, validity dates, eligibility summary and terms link.
3. Expired offers are hidden by default; a "Show expired" toggle may reveal them.
4. If an offer is applied automatically, the card says "Applied at checkout when eligible".
5. If a code is required, the customer copies it or applies it in the cart/checkout.
6. Invalid or ineligible codes show a clear reason without revealing internal rules.

**States**

- No active offers: "No offers right now. Check back soon." with menu action.
- Code expired: "This code expired on 30 Nov 2026."
- Minimum spend not met: "Add Rs. 500 more to use this offer."
- Already used: "You have already used this offer."
- Not combinable: "This offer cannot be combined with points."

**Acceptance criteria**

- Offer eligibility is validated on the server.
- The discount is always shown as a separate line in the summary.
- The final total never goes below zero.

## C12 — Read notifications

1. The navbar bell shows an unread count for signed-in customers.
2. Opening Notifications lists newest first with type icon, title, short body, relative time and read state.
3. Selecting a notification marks it read and opens the related booking or order if it still exists.
4. "Mark all as read" is available.
5. The unread count updates without a full reload.

**States**

- Empty: "You are all caught up."
- Related record deleted: notification remains readable but the link is removed.
- Load failure: inline retry.

**Acceptance criteria**

- Unread count matches the list.
- Opening a notification does not mark unrelated notifications read.
- Notifications never expose another customer's data.

## C13 — Register, sign in, reset password

1. Sign in page: email, password, "Remember me", "Forgot password?", link to register.
2. Register page: name, email, phone, password, password confirmation, terms acceptance.
3. Validation is inline and server-side.
4. Successful registration signs the customer in and returns to the intended page.
5. Forgot password sends a reset link; the confirmation message is deliberately generic.
6. Reset password page validates token, email and new password.

**States**

- Invalid credentials: "The email or password is incorrect." No indication of which field.
- Rate limited: "Too many attempts. Try again in 60 seconds."
- Email already registered: field-level message with a sign-in link.
- Expired reset link: explanation and a new link action.
- Weak password: requirements listed and enforced.

**Acceptance criteria**

- Return-to-intent works for checkout and booking.
- Password fields support password managers and show/hide.
- Errors are announced to assistive technology.

## C14 — Manage profile

1. Profile shows name, email, phone, optional marketing preferences.
2. Email change requires current password confirmation.
3. Phone change is validated.
4. Saving shows an inline success message and updates the navbar name.
5. Notification preferences are shown only if multiple channels are approved; in-app notifications cannot be disabled in the first release.

**States**

- Validation errors inline.
- Save failure keeps values and offers retry.
- Session expiry prompts sign-in.

## Cross-flow state matrix

| State | Visual treatment | Recovery |
|---|---|---|
| Loading | Skeleton or spinner inside the affected container only | Automatic |
| Empty | Illustration or icon, one sentence, one primary action | Action provided |
| Validation | Red border, icon, field message, summary at top of form | Correct field |
| Conflict (409) | Amber alert with the specific conflict | Choose another option |
| Unauthorised (401/403) | Sign-in prompt or "You do not have access" | Sign in or return |
| Session expired (419) | Modal with sign-in action | Sign in and retry |
| Server error (500) | Neutral error panel with reference | Retry or contact |
| Offline | Persistent banner "You are offline" | Retry when online |
| Success | Green alert or toast with the result and next action | Continue |
