# Design Overview — HummingBirdCafe Sri Lanka

## 1. Document status

| Item | Value |
|---|---|
| Status | Draft for project manager approval |
| Author | cafe-designer |
| Date | 2026-11-29 |
| Scope | One cafe location, first release |
| Implementation target | Laravel 12, PHP 8.2, Blade, Bootstrap 5, jQuery AJAX, MySQL |
| Related documents | `docs/requirements/project-brief.md`, `docs/design/*`, `docs/architecture/technical-architecture.md` |

This package defines the customer and admin experience. It does not authorise implementation. Application source code is owned by `cafe-developer` after design approval.

## 2. Skill usage record

Required by `cafe-designer.md` and `docs/design/README.md`.

| Item | Value |
|---|---|
| UX/UI skill used | None available |
| Skills discovered in this environment | `browser`, `opencode`, `report` |
| Why no skill was used | No UX/UI, product-design, accessibility or frontend-design skill is installed in this OpenCode project. |
| Date checked | 2026-11-29 |
| Design basis | Project brief, AGENTS.md, this design pack, and the designer's own UX practice |
| Guidelines applied manually | WCAG 2.2 AA, Bootstrap 5.3 component conventions, Nielsen's ten usability heuristics, mobile-first responsive design |
| Limitation | No automated design-tool validation, no third-party design-system audit, no visual regression tooling. Colour contrast values in `design-system.md` were calculated manually and must be re-checked in implementation. |

If the project manager installs a UX/UI skill later, this package should be re-reviewed against it before implementation starts. The designer must not claim a skill was used when it was not.

## 3. Product summary

HummingBirdCafe Sri Lanka needs one responsive application that serves two very different audiences:

- Customers on phones, usually in a hurry, browsing the menu, booking a table, ordering, and checking rewards.
- Administrators on desktop or tablet, managing floors, bookings, menu, orders, stock, equipment, loyalty and notifications.

The same Laravel application serves both through separate route groups, layouts and navigation. Customer pages are public or customer-authenticated. Admin pages require an authorised admin account.

## 4. Design objectives

1. Make the menu and the booking path understandable within one screen of arrival.
2. Make table selection visual but never dependent on the visual map alone.
3. Make admin operations fast: few clicks, clear status, safe destructive actions.
4. Keep the interface calm and premium without slowing down operational work.
5. Be honest about state: loading, empty, unavailable, conflict, success and failure must all be visible.
6. Never hide a business rule behind colour alone.
7. Be implementable with Blade partials and jQuery AJAX, with no frontend framework.

## 5. Audience and context

### 5.1 Customer

| Attribute | Design consequence |
|---|---|
| Mostly mobile, often on mobile data | Mobile-first layouts, compressed images, minimal steps, large tap targets |
| May be new to the cafe | Clear menu categories, prices in LKR, photos, short descriptions |
| Booking for a group | Guest count first, capacity-aware table filtering |
| Wants confirmation | Explicit confirmation screens, booking/order references, notification centre |
| Sri Lankan context | LKR currency, Asia/Colombo time, English UI, local phone format `+94 7X XXX XXXX` |
| May be signed out | Browsing and cart work signed out; checkout and booking require sign-in with return-to-intent |

### 5.2 Administrator

| Attribute | Design consequence |
|---|---|
| Works on desktop or tablet at the counter | Desktop-first admin shell, usable at 768 px, sidebar collapses below 992 px |
| Performs repetitive tasks | Persistent filters, keyboard-friendly forms, inline status actions, no full reloads |
| Needs confidence before destructive actions | Confirmation modals with explicit object names, undo where practical |
| Needs operational overview | Dashboard with real data only, clear empty states, date filter |
| May have limited technical skill | Plain labels, no internal jargon, inline help text |

## 6. Experience principles

1. **One primary action per screen.** Every screen has a single visually dominant action; secondary actions are outlined or text buttons.
2. **Progressive disclosure.** Long admin forms are grouped into sections; advanced options sit behind "Show more". Customer checkout reveals only the fields needed for the chosen order type.
3. **State is always visible.** A table, order, booking or stock item never appears in an ambiguous state.
4. **The server is the authority.** The UI shows availability as a convenience; conflict and capacity errors are designed as first-class states, not edge cases.
5. **No dead ends.** Every empty or error state offers the next useful action.
6. **Consistency over novelty.** Reuse the components in `component-specifications.md`; do not invent a new pattern per screen.
7. **Accessible by default.** Keyboard order, visible focus, labelled controls, non-colour status cues, reduced motion support.
8. **Warm, not decorative.** Coffee tones create identity; content and actions carry the hierarchy.

## 7. Information architecture

### 7.1 Customer site map

```text
Home
├── Menu
│   ├── Category filter (query string)
│   └── Product detail (modal on desktop, page on mobile)
├── Book a Table
│   ├── Step 1: date, time, guests
│   ├── Step 2: choose table (map + list)
│   └── Step 3: review and confirm
├── Offers
├── Cart
│   └── Checkout (dine-in or takeaway)
├── Account (authenticated)
│   ├── Profile
│   ├── My Bookings → Booking detail
│   ├── My Orders → Order detail / status
│   ├── Rewards (balance + transactions)
│   └── Notifications
└── Sign in / Register
```

### 7.2 Admin site map

```text
Dashboard
Bookings
├── Booking list (filters)
└── Booking detail (status actions, table assignment)
Floor & Tables
├── Floor list
└── Floor editor (image + markers)
Orders
├── Order list (filters)
└── Order detail (status timeline, items, totals)
Menu
├── Categories
└── Products → Product form
Customers
├── Customer list
└── Customer detail (orders, bookings, points)
Inventory
├── Ingredients
├── Suppliers
├── Receiving
├── Stock movements
└── Adjustments
Equipment
├── Assets
├── Asset detail
└── Maintenance history
Offers & Loyalty
├── Offers
├── Loyalty rules
└── Points ledger
Notifications
Settings
```

## 8. Navigation models

### 8.1 Customer navigation

- Desktop (`≥992px`): sticky top navbar, 72 px high. Logo left, primary links centre, cart and account right.
- Tablet (`768–991px`): same navbar, links collapse into an offcanvas menu opened from a menu button.
- Mobile (`<768px`): logo left, cart icon and menu button right. Navigation opens in a Bootstrap offcanvas panel. A persistent bottom action bar is **not** used to avoid covering content and to keep one navigation model.
- Active page is indicated by colour plus a 2 px underline, not colour alone.
- Cart shows a numeric badge only when the cart is non-empty; the badge is included in the accessible name ("Cart, 3 items").
- Account menu: Profile, My Bookings, My Orders, Rewards, Notifications, Sign out.
- Signed-out state: "Sign in" text link plus "Book a table" primary button on desktop; both inside the offcanvas on mobile.

### 8.2 Admin navigation

- Desktop (`≥992px`): fixed left sidebar, 260 px, espresso background, grouped sections with uppercase group labels. Content area offset by 260 px. Top bar 64 px with page title, notification bell and account menu.
- Tablet (`768–991px`): sidebar collapses to an offcanvas panel opened by a menu button in the top bar. Content uses the full width.
- Mobile (`<768px`): admin is supported for urgent actions (view bookings, update order status) but complex editors (floor editor, receiving) show a notice recommending a larger screen. The notice does not block the action unless the control is genuinely unusable.
- Sidebar group order: Operations (Dashboard, Bookings, Orders), Catalog (Menu), Space (Floor & Tables), Stock (Inventory, Equipment), Growth (Customers, Offers & Loyalty), System (Notifications, Settings).
- Current item uses an oat-cream left border and lighter text; hover uses a subtle white overlay.
- Sidebar state (collapsed/expanded) is remembered in `localStorage` on desktop; offcanvas state is not persisted.

## 9. Responsive strategy

| Breakpoint | Width | Primary target |
|---|---|---|
| `xs` | `<576px` | Customer phones, admin urgent actions |
| `sm` | `≥576px` | Large phones |
| `md` | `≥768px` | Tablets, admin minimum for full workflows |
| `lg` | `≥992px` | Small laptops, admin sidebar appears |
| `xl` | `≥1200px` | Standard desktop |
| `xxl` | `≥1400px` | Wide desktop; content max-width caps at 1320 px |

Rules:

- Use Bootstrap's grid and containers; do not invent custom breakpoints.
- Customer content max-width: 1140 px. Admin content max-width: 1320 px.
- Tables become stacked cards below `md`; horizontal scrolling is a last resort and must have a visible scroll hint.
- Forms use one column below `md` and two columns at `md` and above, except short fields that pair naturally (date + time).
- Modals are full-screen sheets below `sm` for forms with more than four fields.
- Sticky elements must not cover the on-screen keyboard; sticky summaries are disabled below `md`.

## 10. Locale, currency and formatting

| Concern | Rule |
|---|---|
| Currency | Sri Lankan Rupee, displayed `Rs. 1,250.00`; store as decimal, never float |
| Time zone | `Asia/Colombo` (UTC+05:30) for all displayed times |
| Date format | `Sat, 29 Nov 2026` in prose; `2026-11-29` in inputs and tables |
| Time format | 12-hour with lowercase `am`/`pm`, e.g. `7:30 pm` |
| Phone | Accept local and international; display `+94 77 123 4567` |
| Numbers | Thousands separators, no space before `%` |
| Language | English (en-LK) for the first release; copy must avoid idioms |
| Text direction | Left-to-right only in the first release |

## 11. Accessibility commitments

Target: WCAG 2.2 AA for all customer flows and all admin create/edit flows.

- Every input has a visible, associated `<label>`; placeholders are never the only label.
- Focus is visible on every interactive element with a 2 px espresso outline and 2 px offset.
- Status is conveyed by text plus colour plus icon or shape.
- The floor map has a keyboard-operable list alternative with the same data.
- Drag-and-drop has a numeric position fallback in the marker properties panel.
- Modals trap focus, close on `Esc`, and restore focus to the trigger.
- Live regions announce AJAX results: polite for success, assertive for errors.
- Motion respects `prefers-reduced-motion`; no essential information is conveyed by animation.
- Minimum target size 44 × 44 px for customer touch actions and 32 × 32 px for dense admin table actions with adequate spacing.
- Images have meaningful `alt` text; decorative images use empty `alt`.

## 12. Content and tone

- Short, direct sentences. "Choose a table" not "Kindly proceed to select your preferred seating arrangement".
- Buttons describe the result: "Confirm booking", "Place order", "Save layout", not "Submit".
- Errors say what happened and what to do next: "That table was just booked. Choose another table." not "Error 409".
- Never blame the user. Never expose stack traces, SQL or route names.
- Empty states are informative: explain why the area is empty and offer the next action.
- Prices always include the currency and two decimals.
- Use "table" for physical seating, "booking" for the reservation, "order" for food and drink.

## 13. Visual direction

Modern, warm, premium, welcoming. The identity comes from a restrained coffee palette, generous whitespace, soft ivory surfaces, and a single accent colour per context. Photography carries warmth; the interface itself stays quiet.

- Espresso and coffee are for primary actions and strong text.
- Oat cream and ivory are the default page and card surfaces.
- Caramel is an accent for highlights and large text only, never small body text.
- Muted sage is reserved for calm secondary confirmation and "available" cues.
- Semantic colours are reserved for status and never reused as brand decoration.

Full tokens and usage rules are in `design-system.md`.

## 14. Key design decisions

| # | Decision | Rationale |
|---|---|---|
| D1 | Customer booking is a three-step wizard, not one long form | Keeps mobile focus and allows availability to load only when date, time and guests are valid |
| D2 | Table selection always offers a list alternative beside the map | Accessibility and small-screen reliability |
| D3 | Admin uses a fixed sidebar with grouped navigation | Fast scanning of many modules; familiar operations pattern |
| D4 | Routine admin actions update partials, never the whole page | Required by AGENTS.md and preserves filter/pagination state |
| D5 | Destructive actions use a typed or named confirmation modal | Prevents accidental deletion of floors, tables and products |
| D6 | Dashboard shows only real data with explicit empty states | Requirement forbids fabricated metrics |
| D7 | Cart is client-side until checkout, then persisted server-side | Avoids orphaned orders and keeps browsing fast; server recalculates totals |
| D8 | All availability is revalidated server-side inside a transaction | Frontend state is advisory only |
| D9 | Inventory and equipment are separate navigation areas and visual languages | Business rule: machines are assets, not stock |
| D10 | Status vocabulary is fixed per module and documented | Prevents inconsistent labels between screens |

## 15. Assumptions requiring approval

These are design assumptions, not approved business rules. They are tracked in `open-questions.md`.

1. A standard booking is 90 minutes with a 15-minute buffer, configurable in settings.
2. One booking reserves one table; multiple tables require a separate approval.
3. A table hold during checkout lasts 5 minutes if implemented.
4. Dine-in orders can be walk-in; a booking is optional but can be linked.
5. Loyalty points are earned when an order is marked completed and paid.
6. Points are 1 point per Rs. 100 spent, redeemed at 1 point = Rs. 1, subject to approval.
7. Offers and points cannot be combined in the first release.
8. Ingredient stock is deducted when an order is marked completed, and only after recipes are approved.
9. Staff roles beyond a single administrator role are out of scope for the first release.
10. Notifications are in-app only for the first release.

## 16. Deliverables map

| File | Contents |
|---|---|
| `design-overview.md` | This document: objectives, audience, IA, navigation, principles |
| `customer-user-flows.md` | End-to-end customer journeys and state handling |
| `admin-user-flows.md` | End-to-end administrator journeys and state handling |
| `customer-screen-specifications.md` | Screen-by-screen customer layouts and behaviour |
| `admin-screen-specifications.md` | Screen-by-screen admin layouts and behaviour |
| `floor-map-design.md` | Floor editor, marker model and customer table selection |
| `design-system.md` | Tokens, typography, spacing, Bootstrap overrides, accessibility |
| `component-specifications.md` | Reusable components and AJAX contracts |
| `open-questions.md` | Decisions needed from the project manager |

## 17. Approval checklist

The project manager should confirm:

- [ ] Navigation labels and information architecture
- [ ] Booking wizard structure and guest-count-first order
- [ ] Floor map interactions and the list alternative
- [ ] Admin sidebar grouping
- [ ] Currency, date and time formats
- [ ] Assumptions in section 15
- [ ] Answers in `open-questions.md` for Milestone 2 and later
- [ ] Permission to proceed to technical architecture and implementation planning

No application code has been created or modified as part of this design package.
