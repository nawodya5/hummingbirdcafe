# Open Questions and Decisions — HummingBirdCafe Sri Lanka

## How to use this document

These are product and business decisions the project manager must make. The designer has not silently decided them. Where a recommendation is given, it is a proposal for approval, clearly marked, not an approved rule.

To answer, reply with the ID and your decision, for example: `B1: 90 minutes`. The project manager may also edit the Status column directly. Until a question is answered, the design assumes the recommendation and flags the assumption in the relevant document.

## Decision status key

| Status | Meaning |
|---|---|
| Open | No decision; recommendation is provisional |
| Approved | Project manager confirmed the recommendation |
| Changed | Project manager chose a different option; record it in Notes |
| Deferred | Not needed for the first release |
| Blocked | Cannot proceed until answered |

## Priority summary

| Priority | IDs | Needed before |
|---|---|---|
| Critical | B1, B2, B3, B4, B6, B7, B8, B12 | Milestone 2 (bookings) and Milestone 3 (orders) |
| High | B5, B9, B10, B11, B14, B15, B16 | Milestone 3 and Milestone 5 |
| Medium | B13, B17–B22, B23–B26 | Milestone 4 |
| Low | B27–B40 | Any milestone; can be decided during implementation |

## Decision register

| ID | Area | Question | Recommendation | Blocks | Status |
|---|---|---|---|---|---|
| B1 | Booking | Standard reservation duration | 90 minutes | M2 | Open |
| B2 | Booking | Slot interval | 30 minutes | M2 | Open |
| B3 | Booking | Buffer between bookings | 15 minutes | M2 | Open |
| B4 | Booking | Multiple tables per booking | One table per booking | M2 | Open |
| B5 | Booking | Temporary hold during confirmation | 5-minute hold, optional | M2 | Open |
| B6 | Booking | Cancellation and no-show policy | Free cancel up to 2 hours before; no-show recorded | M2 | Open |
| B7 | Booking | Walk-in dine-in orders | Allowed, optional booking link | M2/M3 | Open |
| B8 | Orders | When an order is completed | After handover/served and payment recorded | M3 | Open |
| B9 | Loyalty | When points are earned | On completion and confirmed payment | M5 | Open |
| B10 | Loyalty | Points conversion, limits, expiry | 1 point per Rs. 100; 1 point = Rs. 1; max 50% of order; 12-month expiry | M5 | Open |
| B11 | Offers | Can offers combine with points or each other | No stacking in the first release | M5 | Open |
| B12 | Inventory | When ingredient stock is deducted | On order completion, only after recipes are approved | M4/later | Open |
| B13 | Inventory | Costing method | Weighted average, displayed only; no ledger accounting | M4 | Open |
| B14 | Access | Staff roles in the first release | Single admin role only | M1 | Open |
| B15 | Notifications | Channels | In-app only | M5 | Open |
| B16 | Payments | Payment recording | Cash/card-at-counter recorded manually; no gateway | M3 | Open |
| B17 | Floor | Number of floors and images | One floor, one image; schema supports more | M2 | Open |
| B18 | Floor | Capacity equals chairs | Yes, capacity is the maximum guests | M2 | Open |
| B19 | Floor | Staff-only or non-selectable tables | Not in the first release | M2 | Open |
| B20 | Orders | Order ahead of arrival | Takeaway pickup slots only; dine-in order-ahead deferred | M3 | Open |
| B21 | Orders | Notes and modifiers | Order-level note only; item modifiers deferred | M3 | Open |
| B22 | Orders | Status vocabulary and who updates it | Placed → Confirmed → Preparing → Ready → Completed; admin only | M3 | Open |
| B23 | Inventory | Units of measure | g, kg, ml, L, piece, pack | M4 | Open |
| B24 | Inventory | Batches and expiry in the first release | Expiry date per receipt line; no full batch tracking | M4 | Open |
| B25 | Inventory | Stock transfers between storage areas | Not in the first release | M4 | Open |
| B26 | Inventory | Recipes and automatic deduction | Later milestone; design placeholder only | Later | Deferred |
| B27 | Loyalty | Show pending points | Hide pending; show only posted points | M5 | Open |
| B28 | Menu | Deep links to product panels | Yes, shareable product URLs | M1 | Open |
| B29 | Orders | Reorder a past order | Deferred | M3 | Open |
| B30 | Booking | Customer edits booking time | Deferred; cancel and rebook instead | M2 | Open |
| B31 | Menu | Show unavailable products to customers | Hide by default; admin sees all | M1 | Open |
| B32 | Checkout | Terms acceptance checkbox | Not required unless legal advice says so | M3 | Open |
| B33 | Admin | Activity/audit log | Record status changes and stock movements; full audit deferred | M3/M4 | Open |
| B34 | Admin | Print kitchen ticket/receipt | Deferred | M3 | Open |
| B35 | Floor | Multiple images per floor | No; one image | M2 | Open |
| B36 | Booking | Floor selection | Customer chooses a floor tab; system does not auto-pick | M2 | Open |
| B37 | Orders | Table QR walk-in ordering | Deferred | Later | Open |
| B38 | Menu | Duplicate product names in a category | Allow with a warning | M1 | Open |
| B39 | Pricing | Are menu prices tax-inclusive | Yes, displayed prices are final | M1 | Open |
| B40 | Brand | Fonts and photography assets | Inter + Fraunces; owner supplies photography | M1 | Open |

## Detailed questions

### B1 — Booking duration

**Question:** How long is a standard reservation?

**Why it matters:** Defines the occupied interval, availability, conflict checks and the end time shown to customers.

**Options**

| Option | Effect |
|---|---|
| 60 minutes | Faster table turns; may feel rushed for meals |
| 90 minutes (recommended) | Balanced for a cafe meal |
| 120 minutes | More relaxed; fewer turns |
| Per booking choice | More complex UI and capacity planning |

**Recommendation:** 90 minutes, configurable in Settings. Show the duration in the booking summary.

**If unanswered:** 90 minutes.

### B2 — Slot interval

**Question:** Are bookings made in fixed slots or arbitrary times?

**Options**

| Option | Effect |
|---|---|
| Fixed 15-minute slots | More granular, more rows in the selector |
| Fixed 30-minute slots (recommended) | Simple and predictable |
| Arbitrary time picker | Maximum flexibility, harder to scan and staff |

**Recommendation:** 30-minute slots within service hours, configurable.

**If unanswered:** 30 minutes.

### B3 — Buffer between bookings

**Question:** How much cleaning/reset time is required between reservations?

**Options:** 0, 10, 15 (recommended), 30 minutes.

**Effect:** The buffer is added to the occupied interval for conflict checks but is not shown as part of the customer's dining duration. It must be applied consistently on the server.

**If unanswered:** 15 minutes.

### B4 — Multiple tables per booking

**Question:** Can one booking reserve more than one table?

**Recommendation:** No in the first release. One booking = one table. Groups above the largest table contact the cafe.

**Why:** Multiple tables complicate availability, pricing, cancellation and the map UI. The schema can add a pivot later.

**If unanswered:** One table only; guest count above the largest capacity shows a contact message.

### B5 — Temporary hold

**Question:** Should a table be held while the customer completes the booking?

**Options**

| Option | Effect |
|---|---|
| No hold | Simplest; conflicts possible at confirmation |
| 5-minute hold (recommended) | Reduces disappointment; needs expiry handling |
| 10-minute hold | More forgiving; ties up tables longer |

**Recommendation:** Implement only if conflict rates are a real problem. If implemented, 5 minutes, visible countdown, advisory only, and never a substitute for the transactional check.

**If unanswered:** No hold in the first release; show conflict messaging instead.

### B6 — Cancellation and no-show policy

**Question:** When can customers cancel, and what happens on no-show?

**Recommendation:**

- Free cancellation up to 2 hours before the start time.
- After that, the customer sees "Contact the cafe to cancel" with the phone number.
- No-show is an admin status, recorded with a timestamp.
- Repeated no-shows may be restricted later; no automatic penalty in the first release.
- Cancellation reason is optional for customers, required for admin cancellations.

**If unanswered:** The recommendation, displayed on the review and confirmation screens.

### B7 — Walk-in dine-in

**Question:** Can customers order dine-in without a booking?

**Options**

| Option | Effect |
|---|---|
| No walk-in orders | Dine-in requires a booking; simpler table association |
| Walk-in at the counter only | Staff place the order; customer app is takeaway-only |
| Walk-in from the app (recommended later) | Needs table identification, e.g. QR code |

**Recommendation:** Allow walk-in orders only through staff in the first release, or defer dine-in ordering entirely until table identification is approved. Do not let customers type an arbitrary table number.

**If unanswered:** Dine-in ordering requires a linked booking; walk-in shows "Order at the counter".

### B8 — Order completion

**Question:** When is an order considered completed?

**Recommendation:** When the order is handed over (takeaway) or served and closed (dine-in), and payment is recorded. Completion is the trigger for loyalty earning and, later, recipe deduction.

**If unanswered:** Admin marks Completed manually after handover; payment must be confirmed first.

### B9 — Loyalty earning

**Question:** When are points earned, and are taxes/discounts excluded?

**Recommendation:** Earn on the final paid amount after discounts, excluding any tax line if tax is ever added. Points post only when the order is Completed and payment status is Paid. Never earn on cancelled orders.

**If unanswered:** The recommendation; no points on unpaid or cancelled orders.

### B10 — Points conversion and limits

**Question:** How many points per rupee, what is a point worth, and what limits apply?

**Recommendation:**

- Earn 1 point per Rs. 100 spent, rounded down.
- 1 point = Rs. 1 at redemption.
- Minimum redemption 100 points.
- Maximum redemption 50% of the order total.
- Points expire 12 months after earning.
- No negative balance, no cash value, no transfer.

**Why:** Simple to explain and test. All values configurable in admin.

**If unanswered:** The recommendation, disabled by default until approved.

### B11 — Offer stacking

**Question:** Can offers combine with each other or with points?

**Recommendation:** No stacking in the first release. One offer per order, and either an offer or points, not both. Show a clear message when the customer tries to combine.

**If unanswered:** No stacking.

### B12 — Stock deduction point

**Question:** When should ingredient stock be deducted?

**Options:** Order placed, accepted, preparation started, completed.

**Recommendation:** On completion, only after recipes are approved and only for traceable order items. Do not deduct on creation. Until then, stock changes only through receipts and adjustments.

**Why:** Deducting early creates waste on cancellations; deducting at completion matches the business rule in AGENTS.md.

**If unanswered:** No automatic deduction at all in the first release.

### B13 — Costing method

**Question:** Which inventory costing method is required?

**Recommendation:** Weighted average for display and reporting; no general ledger. Keep receipt-line cost history so a different method can be added later.

**If unanswered:** Weighted average display only.

### B14 — Staff roles

**Question:** Are staff accounts and permissions required in the first release?

**Recommendation:** No. One administrator role. Design the authorisation layer so roles can be added without rewriting controllers.

**If unanswered:** Single admin role.

### B15 — Notification channels

**Question:** In-app, email, SMS or WhatsApp?

**Recommendation:** In-app only in the first release. Design notification records so email/SMS can be added later. Do not promise channels that are not implemented.

**If unanswered:** In-app only.

### B16 — Payments

**Question:** How are payments recorded before a gateway exists?

**Recommendation:** Payment method (cash, card at counter) and status (unpaid, paid, refunded) recorded manually by an admin. Never collect or store card numbers, CVV or expiry. The schema keeps a payment reference field for a future gateway.

**If unanswered:** Manual payment status; takeaway orders start Unpaid.

### B17 — Floors

**Question:** How many floors are there initially, and does each have one image?

**Recommendation:** One floor with one image in the first release. The schema supports multiple floors and the UI shows floor tabs when more than one exists.

**If unanswered:** One floor.

### B18 — Capacity

**Question:** Does chair count always equal table capacity?

**Recommendation:** Yes. Capacity is the maximum number of guests. Do not model individual chairs in the first release.

**If unanswered:** Capacity = maximum guests.

### B19 — Staff-only tables

**Question:** Are some tables unavailable to customers?

**Recommendation:** Not in the first release. Use the active flag to hide a table entirely. If staff-only tables are needed later, add a visibility field.

**If unanswered:** All active tables are customer-selectable.

### B20 — Order ahead

**Question:** Can customers order before arriving?

**Recommendation:** Takeaway pickup slots are supported. Dine-in order-ahead is deferred until the booking and table association rules are proven.

**If unanswered:** Takeaway only.

### B21 — Notes and modifiers

**Question:** Can customers add notes or choose modifiers (milk, size, extras)?

**Recommendation:** Order-level note only in the first release, max 280 characters. Item modifiers add pricing and kitchen complexity; defer them and design the order item schema to allow a modifiers JSON snapshot later.

**If unanswered:** Order note only.

### B22 — Order statuses

**Question:** What are the statuses and who can update them?

**Recommendation:** Placed → Confirmed → Preparing → Ready → Completed, plus Cancelled. Admin updates only. The customer sees the same labels. Payment status is separate.

**If unanswered:** The recommendation.

### B23 — Units

**Question:** Which units are needed?

**Recommendation:** g, kg, ml, L, piece, pack. Store a canonical unit per ingredient and do not convert automatically in the first release; display the ingredient's unit.

**If unanswered:** The list above.

### B24 — Batches and expiry

**Question:** Are ingredient batches and expiry dates required?

**Recommendation:** Expiry date per receipt line and a nearest-expiry indicator. Full batch-level consumption tracking is deferred.

**If unanswered:** Receipt-line expiry only.

### B25 — Stock transfers

**Question:** Are transfers between storage areas needed?

**Recommendation:** No in the first release. Record storage location as a text field on the ingredient.

**If unanswered:** No transfers.

### B26 — Recipes

**Question:** When do recipes and automatic deduction arrive?

**Recommendation:** A later milestone after orders and inventory are stable. The first release shows a read-only "Recipes coming later" placeholder in the ingredient detail, or omits the tab entirely.

**Status:** Deferred.

### B27 — Pending points

**Question:** Should customers see points that are earned but not yet posted?

**Recommendation:** No. Show only posted transactions. Pending points create support questions and require a second balance.

**If unanswered:** Hide pending.

### B28 — Product deep links

**Question:** Should product panels have shareable URLs?

**Recommendation:** Yes. `/menu/{product}` renders the full page on direct load and opens the panel when navigated from the menu. This helps sharing and accessibility.

**If unanswered:** Yes.

### B29 — Reorder

**Question:** Can customers reorder a past order?

**Recommendation:** Defer. It needs availability, price-change and cart-merge rules.

**If unanswered:** No reorder action.

### B30 — Edit booking

**Question:** Can customers change the time of an existing booking?

**Recommendation:** Defer. Cancel and rebook is simpler and avoids a second conflict path. The UI offers "Cancel" and "Book again".

**If unanswered:** No edit; cancel and rebook.

### B31 — Unavailable products

**Question:** Should unavailable products appear on the customer menu?

**Recommendation:** Hide them from browsing and search by default. Admin sees them with an availability filter. This avoids dead ends.

**If unanswered:** Hidden from customers.

### B32 — Terms checkbox

**Question:** Is a terms acceptance checkbox required at checkout?

**Recommendation:** No unless legal advice requires it. Show policy links in the footer and booking review instead. If added, it must not be pre-checked.

**If unanswered:** No checkbox.

### B33 — Audit log

**Question:** How much activity history is required?

**Recommendation:** Record booking status changes, order status changes, stock movements and loyalty transactions with user and timestamp. A full before/after audit of every admin edit is deferred.

**If unanswered:** The recommendation.

### B34 — Printing

**Question:** Are kitchen tickets or receipts required?

**Recommendation:** Defer. Provide a print-friendly order detail only if requested; do not build a printing integration.

**If unanswered:** No printing.

### B35 — Multiple floor images

**Question:** Can a floor have more than one image (e.g. sections)?

**Recommendation:** No. One image per floor. Split large areas into separate floors instead.

**If unanswered:** One image.

### B36 — Floor selection

**Question:** Does the customer choose a floor, or does the system pick the best floor?

**Recommendation:** Show floor tabs when more than one floor has matching tables. Default to the floor with the most matching availability. Never hide a floor with available tables.

**If unanswered:** Customer chooses; default tab is the first floor with availability.

### B37 — QR ordering

**Question:** Should tables have QR codes for walk-in ordering?

**Recommendation:** Defer. It requires table identification, session security and staff confirmation.

**Status:** Deferred.

### B38 — Duplicate product names

**Question:** Can two products share a name in the same category?

**Recommendation:** Allow with a non-blocking warning. Names are not unique identifiers; the product id is. This handles seasonal variants and sizes.

**If unanswered:** Allow with warning.

### B39 — Tax-inclusive pricing

**Question:** Are displayed menu prices inclusive of all taxes?

**Recommendation:** Yes. Display final prices. If tax must be shown separately later, add a tax line without changing the stored item price snapshot.

**If unanswered:** Tax-inclusive.

### B40 — Brand assets

**Question:** Are fonts and photography approved and supplied?

**Recommendation:** Use Inter for UI and Fraunces for display, self-hosted. The owner supplies real cafe photography; until then use warm placeholders, not stock images that misrepresent the menu.

**If unanswered:** Inter + Fraunces with placeholders.

## Assumptions currently used in the design package

If a question remains unanswered, the design documents assume:

1. 90-minute bookings, 30-minute slots, 15-minute buffer.
2. One table per booking, no temporary hold.
3. Free cancellation up to 2 hours before; no automatic penalty.
4. Dine-in ordering requires a booking; walk-in ordering is counter-only.
5. Order completion is manual after handover and payment.
6. Points post on completion and paid status.
7. No offer stacking, no points plus offer.
8. No automatic ingredient deduction in the first release.
9. Single admin role.
10. In-app notifications only.
11. Manual payment status, no gateway, no card data.
12. One floor, one image.
13. Prices are tax-inclusive.
14. Inter and Fraunces with placeholder photography.

## Sign-off

| Item | Decision | Date | Initials |
|---|---|---|---|
| Design package approved | | | |
| B1–B7 booking rules | | | |
| B8–B11 order and loyalty rules | | | |
| B12–B13 inventory rules | | | |
| B14–B16 access, notifications, payments | | | |
| B17–B19 floor rules | | | |
| B20–B22 order flow rules | | | |
| Remaining questions | | | |

Approval of this package authorises `cafe-developer` to prepare the technical architecture and implementation plan. It does not authorise skipping tests or QA.
