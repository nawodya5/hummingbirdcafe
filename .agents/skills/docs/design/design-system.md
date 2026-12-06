# Design System — HummingBirdCafe Sri Lanka

The design system is the single source of truth for colour, type, spacing, components and interaction states. It targets Bootstrap 5.3, Blade and jQuery. Do not use Tailwind classes, CSS frameworks or component libraries that conflict with Bootstrap.

## 1. Foundations

### 1.1 Brand attributes

| Attribute | Expression |
|---|---|
| Warm | Oat cream surfaces, coffee tones, soft photography |
| Premium | Generous spacing, restrained accents, precise alignment |
| Modern | Clean sans-serif UI, flat cards, subtle motion |
| Welcoming | Rounded corners, friendly copy, clear actions |
| Calm | One accent per context, no loud gradients, no visual noise |

### 1.2 Design tokens

Tokens are exposed as CSS custom properties on `:root` and mapped to Bootstrap variables. Application code references tokens, not raw hex values.

```css
:root {
  --hb-espresso: #3B2A24;
  --hb-coffee: #6F4E37;
  --hb-coffee-hover: #5B3F2C;
  --hb-coffee-active: #4A3324;
  --hb-caramel: #B8875B;
  --hb-caramel-soft: #E7D2BC;
  --hb-warm-beige: #E9D8C3;
  --hb-oat-cream: #F5EFE6;
  --hb-ivory: #FFFCF7;
  --hb-light-ash: #E8E8E5;
  --hb-charcoal: #292724;
  --hb-sage: #78866B;
  --hb-sage-deep: #4F5D45;
  --hb-text: #292724;
  --hb-text-muted: #6B655E;
  --hb-border: #D8D2C9;
  --hb-border-strong: #BDB5AA;
  --hb-success: #2E6B4F;
  --hb-success-bg: #E6F2EA;
  --hb-warning: #8A5A00;
  --hb-warning-bg: #FFF1D6;
  --hb-danger: #A33A32;
  --hb-danger-bg: #FBE7E5;
  --hb-info: #2F5D7C;
  --hb-info-bg: #E6F0F6;
  --hb-neutral: #5A554F;
  --hb-neutral-bg: #EFEDE9;
  --hb-focus: #3B2A24;
  --hb-radius-sm: 4px;
  --hb-radius-md: 8px;
  --hb-radius-lg: 12px;
  --hb-radius-xl: 16px;
  --hb-radius-pill: 999px;
  --hb-shadow-xs: 0 1px 2px rgba(41, 39, 36, 0.06);
  --hb-shadow-sm: 0 2px 6px rgba(41, 39, 36, 0.08);
  --hb-shadow-md: 0 8px 24px rgba(41, 39, 36, 0.10);
  --hb-shadow-lg: 0 16px 40px rgba(41, 39, 36, 0.14);
  --hb-font-ui: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
  --hb-font-display: "Fraunces", Georgia, "Times New Roman", serif;
  --hb-font-mono: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  --hb-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
  --hb-duration-fast: 120ms;
  --hb-duration-base: 200ms;
  --hb-duration-slow: 320ms;
}
```

### 1.3 Colour usage rules

| Token | Use | Do not use |
|---|---|---|
| Espresso | Primary text, admin sidebar, selected map marker, focus ring | Large decorative backgrounds on customer pages |
| Coffee | Primary buttons, links, active nav, brand accents | Small text on caramel or sage |
| Caramel | Highlights, offer labels, secondary accents, large text | Small body text on light surfaces |
| Warm beige | Section backgrounds, image placeholders, soft dividers | Text backgrounds behind small text without checking contrast |
| Oat cream | Page background, hover rows, admin content background | Primary button background |
| Ivory | Cards, inputs, modals | Page background behind cards without a border |
| Light ash | Borders, disabled surfaces, skeletons | Body text |
| Charcoal | Body text alternative, dark surfaces | Brand primary actions |
| Muted sage | Available states, calm confirmation, decorative accents | Normal-size text without the deep variant |
| Sage deep | Text for available/success-adjacent labels | Large filled backgrounds |
| Semantic colours | Status only | Brand decoration |

### 1.4 Contrast matrix

Calculated against WCAG 2.2 relative luminance. Re-verify in implementation with a contrast tool.

| Foreground | Background | Ratio | Normal text | Large text / UI |
|---|---|---|---|---|
| Espresso `#3B2A24` | Ivory `#FFFCF7` | 13.29:1 | Pass | Pass |
| Espresso | Oat cream `#F5EFE6` | 11.90:1 | Pass | Pass |
| Coffee `#6F4E37` | Ivory | 7.29:1 | Pass | Pass |
| Coffee | White | 7.46:1 | Pass | Pass |
| Charcoal `#292724` | Ivory | 14.56:1 | Pass | Pass |
| Muted text `#6B655E` | Ivory | 5.63:1 | Pass | Pass |
| Muted text | Oat cream | 5.04:1 | Pass | Pass |
| Sage deep `#4F5D45` | Ivory | 6.80:1 | Pass | Pass |
| Sage `#78866B` | Ivory | 3.88:1 | Fail | Pass (large/UI) |
| Caramel `#B8875B` | Ivory | 3.15:1 | Fail | Pass (large/UI) |
| Caramel | Espresso | 4.31:1 | Fail | Pass (large/UI) |
| Ivory | Coffee | 7.29:1 | Pass | Pass |
| Ivory | Espresso | 13.29:1 | Pass | Pass |
| Success `#2E6B4F` | Success bg `#E6F2EA` | 5.49:1 | Pass | Pass |
| Warning `#8A5A00` | Warning bg `#FFF1D6` | 5.31:1 | Pass | Pass |
| Danger `#A33A32` | Danger bg `#FBE7E5` | 5.50:1 | Pass | Pass |
| Info `#2F5D7C` | Info bg `#E6F0F6` | 6.03:1 | Pass | Pass |
| Neutral `#5A554F` | Neutral bg `#EFEDE9` | 6.31:1 | Pass | Pass |

Rules:

- Normal text requires ≥ 4.5:1; large text (≥ 24 px regular or ≥ 19 px bold) and UI boundaries require ≥ 3:1.
- Never use caramel or sage for normal-size text on light surfaces.
- Placeholder text uses `#6B655E` at minimum, not a lighter grey.
- Disabled text may be below 4.5:1 but must still be recognisable as text and paired with a non-colour cue.
- Focus indicators must reach 3:1 against adjacent colours; espresso on ivory is 13.29:1.

### 1.5 Semantic status colours

| Status | Text | Background | Border | Icon |
|---|---|---|---|---|
| Success / Available | `#2E6B4F` | `#E6F2EA` | `#A9CDB8` | check-circle |
| Warning / Low / Held | `#8A5A00` | `#FFF1D6` | `#E8C27A` | exclamation-triangle |
| Danger / Cancelled / Out | `#A33A32` | `#FBE7E5` | `#E3A9A4` | x-circle |
| Info / Arrived | `#2F5D7C` | `#E6F0F6` | `#A9C6D8` | info-circle |
| Neutral / Completed | `#5A554F` | `#EFEDE9` | `#CFCAC2` | dash-circle |

Every badge includes text. Icons reinforce but never replace the label.

## 2. Typography

### 2.1 Families

| Role | Family | Fallback | Use |
|---|---|---|---|
| UI | Inter | system-ui, Segoe UI, Roboto, sans-serif | Body, forms, tables, navigation, admin |
| Display | Fraunces | Georgia, serif | Customer hero and marketing section titles only |
| Mono | System mono | Menlo, Consolas | References, codes, booking/order numbers |

Load at most 400, 500, 600, 700 for Inter and 600 for Fraunces. Self-host in production; avoid blocking render. If Fraunces is not approved, use Inter 700 with tighter tracking for display.

### 2.2 Scale

| Token | Size / line-height | Weight | Use |
|---|---|---|---|
| Display XL | clamp(2.5rem, 6vw, 3.5rem) / 1.1 | 600 display | Home hero |
| Display L | clamp(2rem, 4vw, 2.5rem) / 1.15 | 600 display | Section heroes |
| H1 | 2rem / 1.2 (admin 1.75rem) | 700 | Page title |
| H2 | 1.5rem / 1.25 | 600 | Section title |
| H3 | 1.25rem / 1.3 | 600 | Card group title |
| H4 | 1.125rem / 1.35 | 600 | Card title |
| Body L | 1.125rem / 1.6 | 400 | Lead paragraph |
| Body | 1rem / 1.6 | 400 | Default |
| Body S | 0.875rem / 1.5 | 400 | Secondary text, table cells |
| Caption | 0.75rem / 1.4 | 500 | Help text, timestamps |
| Overline | 0.6875rem / 1.2, tracking 0.08em | 600 uppercase | Group labels, eyebrows |

Rules:

- Maximum body line length 72 characters; forms 60.
- Do not use more than three sizes in one card.
- Prices use tabular numerals: `font-variant-numeric: tabular-nums`.
- Headings use `text-wrap: balance` where supported; paragraphs use `text-wrap: pretty`.
- Never centre-align paragraphs longer than two lines.

### 2.3 Bootstrap mapping

```css
body {
  font-family: var(--hb-font-ui);
  color: var(--hb-text);
  background-color: var(--hb-oat-cream);
  font-size: 1rem;
  line-height: 1.6;
}

h1, h2, h3, h4, h5, h6 {
  color: var(--hb-espresso);
  font-weight: 600;
  letter-spacing: -0.01em;
}
```

## 3. Spacing and layout

### 3.1 Spacing scale

| Token | Value | Use |
|---|---|---|
| space-1 | 4px | Icon gaps, badge padding |
| space-2 | 8px | Inline gaps, compact padding |
| space-3 | 12px | Input padding, card gaps |
| space-4 | 16px | Default gap, mobile page padding |
| space-5 | 20px | Card padding |
| space-6 | 24px | Section gap, desktop page padding |
| space-8 | 32px | Between sections |
| space-10 | 40px | Large section gap |
| space-12 | 48px | Hero padding |
| space-16 | 64px | Marketing section padding |
| space-20 | 80px | Page-level separation |

Use the Bootstrap spacing utilities (`p-3`, `gap-4`, `mb-5`) mapped to these values. Do not use arbitrary pixel values in views; add a token if a new value is genuinely needed.

### 3.2 Containers

| Context | Max width | Padding |
|---|---|---|
| Customer page | 1140px | 16px mobile, 24px tablet, 32px desktop |
| Customer reading content | 720px | 16px |
| Admin content | 1320px | 16px mobile, 24px desktop |
| Modal | 560px default, 720px wide | 24px |
| Offcanvas | 480px product, 320px admin nav | 20px |

### 3.3 Grid

- Use Bootstrap's 12-column grid.
- Customer forms: 1 column below `md`, 2 columns at `md+`.
- Admin forms: 2 columns at `lg+`, 1 below.
- Never nest more than two grid levels.
- Gutters: 24px desktop, 16px mobile.

### 3.4 Radius

| Token | Value | Use |
|---|---|---|
| sm | 4px | Badges, small chips |
| md | 8px | Inputs, buttons |
| lg | 12px | Cards, modals, map stage |
| xl | 16px | Hero media, large panels |
| pill | 999px | Status pills, filter chips, avatars |

### 3.5 Borders and elevation

- Default border: 1px `#D8D2C9`.
- Strong border: 1px `#BDB5AA` for inputs and selected cards.
- Cards use a border and no shadow by default; shadow appears on hover or for floating elements.
- Shadows: xs for inputs on focus, sm for dropdowns, md for popovers and sticky summaries, lg for modals and offcanvas.
- Never combine a heavy border and a heavy shadow on the same surface.

## 4. Iconography

- Use Bootstrap Icons 1.11 or newer, one set only.
- Sizes: 16px inline with caption, 20px default with body, 24px in navigation and page headers, 32px in empty states.
- Icons are decorative by default (`aria-hidden="true"`); icon-only buttons require an accessible name.
- Stroke and fill styles are not mixed within one screen.
- Common icons: cup-hot (menu), calendar-check (booking), cart3 (cart), bell (notifications), geo-alt (location), clock (time), people (guests), table (tables), box-seam (inventory), tools (equipment), tag (offers), stars (loyalty), graph-up (dashboard), search, funnel, pencil-square, trash3, check-circle, exclamation-triangle, x-circle, arrow-clockwise.

## 5. Bootstrap 5 configuration

### 5.1 SCSS variable overrides

Apply before importing Bootstrap so generated utilities and components use the brand.

```scss
$primary: #6F4E37;
$secondary: #78866B;
$success: #2E6B4F;
$info: #2F5D7C;
$warning: #8A5A00;
$danger: #A33A32;
$light: #F5EFE6;
$dark: #292724;

$body-bg: #F5EFE6;
$body-color: #292724;
$body-secondary-color: #6B655E;
$border-color: #D8D2C9;
$link-color: #6F4E37;
$link-hover-color: #4A3324;

$font-family-sans-serif: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
$font-size-base: 1rem;
$line-height-base: 1.6;

$border-radius: 0.5rem;
$border-radius-sm: 0.25rem;
$border-radius-lg: 0.75rem;
$border-radius-xl: 1rem;
$border-radius-pill: 50rem;

$input-btn-padding-y: 0.625rem;
$input-btn-padding-x: 1rem;
$input-btn-focus-width: 0.1875rem;
$input-btn-focus-color: rgba(111, 78, 55, 0.25);
$input-border-color: #BDB5AA;
$input-placeholder-color: #6B655E;

$card-border-color: #D8D2C9;
$card-border-radius: 0.75rem;
$card-cap-bg: #FFFCF7;
$card-bg: #FFFCF7;

$table-hover-bg: #F5EFE6;
$table-border-color: #E8E8E5;
$table-th-font-weight: 600;
```

### 5.2 CSS variable overrides for runtime

Bootstrap 5.3 exposes CSS variables; use them for theme adjustments without rebuilding SCSS.

```css
:root {
  --bs-primary: #6F4E37;
  --bs-primary-rgb: 111, 78, 55;
  --bs-secondary: #78866B;
  --bs-secondary-rgb: 120, 134, 107;
  --bs-body-bg: #F5EFE6;
  --bs-body-color: #292724;
  --bs-border-color: #D8D2C9;
  --bs-border-radius: 0.5rem;
  --bs-border-radius-lg: 0.75rem;
  --bs-link-color: #6F4E37;
  --bs-link-hover-color: #4A3324;
  --bs-focus-ring-color: rgba(59, 42, 36, 0.35);
}
```

### 5.3 Component customisation rules

- Buttons: radius 8px, font-weight 600, min-height 40px (44px customer primary), horizontal padding 16px (20px large).
- Inputs: min-height 44px, radius 8px, 1px strong border, focus ring 3px at 25% coffee.
- Cards: ivory background, 1px border, 12px radius, 20–24px padding.
- Modals: 16px radius on desktop, full-screen sheet below `sm`, header with close button, footer actions right-aligned with the primary last.
- Tables: no vertical borders, 1px horizontal borders, header 12px uppercase muted, row hover oat cream, sticky header in long lists.
- Navbar: ivory background, 1px bottom border, no heavy shadow.
- Offcanvas: ivory, 16px radius on the inner edge for desktop, full-screen mobile.
- Dropdowns: 8px radius, sm shadow, 8px padding, item height 40px.
- Pagination: pill buttons, active coffee, disabled muted.
- Alerts: tinted background, dark semantic text, 1px border, icon on the left.
- Toasts: ivory, 12px radius, md shadow, 4px semantic left border.
- Progress: coffee fill on light ash track, 8px height, rounded.
- Tooltips: espresso background, ivory text, 6px radius, 8px padding.

## 6. Component states

### 6.1 Buttons

| Variant | Default | Hover | Active | Disabled | Focus |
|---|---|---|---|---|---|
| Primary | Coffee bg, ivory text | Coffee hover `#5B3F2C` | Coffee active `#4A3324` | 40% opacity, no shadow | 3px coffee ring at 25% + 2px offset |
| Secondary | Ivory bg, espresso text, strong border | Oat cream bg | Warm beige bg | 40% opacity | Same ring |
| Tertiary/text | Transparent, coffee text | Coffee 8% bg | Coffee 12% bg | Muted text | Same ring |
| Danger | Danger bg, white text | Darker `#8C3029` | `#772822` | 40% opacity | Danger ring |
| Ghost on dark | Transparent, ivory text | White 10% | White 16% | 40% opacity | Ivory ring |

- Loading: keep the label width, replace the icon with a spinner, append "…" or use visually hidden "Loading". Never change the button width.
- Icon-only: 40 × 40 minimum, 44 × 44 for customer, accessible name required.
- Button groups and segmented controls: 1px border, active segment espresso bg with ivory text, `aria-pressed` on each segment.

### 6.2 Links

- Coffee, underlined by default in body copy; navigation links are not underlined but gain an underline on hover/focus.
- Visited links keep the same colour to avoid confusion in booking flows.
- Never use colour alone to indicate a link in body text.

### 6.3 Forms

| Element | Spec |
|---|---|
| Label | 14px, 500, espresso, 6px below |
| Required marker | Text "Required" in the label for screen readers; visual asterisk only if explained |
| Help text | 12px muted, 6px below the input |
| Input | 44px min height, 8px radius, 16px horizontal padding, 16px text |
| Textarea | Min 96px, resize vertical |
| Select | Native select styled by Bootstrap; custom searchable select only where needed |
| Checkbox/radio | 18px control, 8px gap, label clickable |
| Switch | Bootstrap form-switch, 40 × 22 track, label to the right |
| Error | 1px danger border, danger icon, 12px message below, `aria-describedby` |
| Success | 1px success border only after server confirmation, never while typing |
| Disabled | Light ash background, muted text, not-allowed cursor, no focus |
| Read-only | Ivory background, normal text, selectable |
| File upload | Drop zone 120px dashed border, browse button, file name and size after selection |

- Placeholders are examples, never labels.
- Validate on blur and on submit; do not validate every keystroke.
- Show a summary at the top of long forms with links to each invalid field.
- Keep the first invalid field focused after a failed submit.

### 6.4 Cards

- Ivory surface, 1px border, 12px radius, 20–24px padding.
- Optional media at the top with 12px top radius and 4:3 or 16:9 ratio.
- Hover (interactive cards only): border strong, shadow sm, translateY(-2px) over 120ms.
- Selected: 2px espresso border plus check icon in the corner.
- Do not nest cards more than one level.

### 6.5 Tables

- Header: 12px uppercase, 600, muted, 12px vertical padding.
- Row: 48–56px, 16px horizontal padding, 1px bottom border.
- Numeric columns right-aligned with tabular numerals.
- Actions column right-aligned, icon buttons with tooltips.
- Sticky header in lists longer than 15 rows.
- Empty state spans all columns with a centred message and action.
- Mobile: convert to stacked cards with a label/value pair per row; do not shrink text below 14px.
- Selection checkboxes have a header select-all with an indeterminate state.

### 6.6 Badges and status pills

- Height 22px, padding 2px 8px, 12px semibold, pill radius.
- Dot 6px before the text for status badges.
- Semantic tint background, dark semantic text, 1px border.
- Long labels truncate with a tooltip; never truncate to an ambiguous abbreviation.

### 6.7 Modals

- Width 560px default; 720px for complex forms; full-screen below `sm`.
- Header: title 18px semibold, close button 40px.
- Body scrolls; footer is sticky with a top border.
- Primary action on the right; destructive primary uses the danger variant and names the object.
- Focus trap, `Esc` to close (except while submitting), restore focus to trigger.
- Backdrop: espresso at 40% opacity, no blur on low-end devices.

### 6.8 Toasts and alerts

- Toast: bottom-right desktop, bottom-centre mobile, max 3, auto-dismiss 6s, pause on hover/focus, close button.
- Alert: inline, full container width, icon + message + optional action.
- Success is green, error red, warning amber, info blue; all include text.
- Do not use a toast for validation errors that belong to a field.

### 6.9 Empty states

- Icon 40–48px in muted sage, title 18px, one sentence, one primary action, optional secondary link.
- Vertically centred with 48px padding.
- Never show a bare "No data".

### 6.10 Loading states

- Skeletons for cards, tables and lists; spinner for buttons and small regions.
- Skeleton colour: light ash with a subtle warm shimmer; disabled under reduced motion.
- Do not replace the whole page with a spinner for partial updates.
- After 10 seconds, show "This is taking longer than usual" with Retry.

## 7. Motion

| Token | Duration | Use |
|---|---|---|
| Fast | 120ms | Hover, focus, small toggles |
| Base | 200ms | Dropdowns, offcanvas, toasts |
| Slow | 320ms | Modals, page-level transitions |

- Easing: `cubic-bezier(0.2, 0.8, 0.2, 1)`.
- Animate opacity and transform only; avoid animating width, height or box-shadow on large surfaces.
- Reduced motion: remove transforms and shimmer, keep instant state changes.
- No parallax, auto-playing carousels or attention-seeking loops.

## 8. Focus and keyboard

- Focus ring: 3px espresso at 35% opacity plus a 2px ivory offset, or a 2px solid espresso outline with 2px offset on light surfaces.
- Never remove focus outlines without a replacement.
- Tab order follows visual order.
- Skip link is the first focusable element.
- Modals and offcanvas trap focus and restore it.
- Custom controls (steppers, segmented buttons, map markers) implement expected arrow/space/enter behaviour.
- `Esc` closes overlays and cancels drags.
- All interactive targets: 44 × 44 customer, 32 × 32 admin minimum with 8px spacing.

## 9. Imagery

- Photography: warm, natural light, real cafe setting, people optional, no heavy filters.
- Aspect ratios: hero 16:9 or 3:2, product 4:3, avatar 1:1, floor plan natural.
- Formats: AVIF/WebP with JPEG fallback; `srcset` for 400/800/1200/1600 widths.
- Product images: consistent background, centred subject, no text baked into the image.
- Placeholders: warm beige block with a coffee cup icon and the product initial; never a broken image icon.
- Alt text describes the content or is empty for decoration.

## 10. Data visualisation (if added)

- Palette order: coffee, sage deep, caramel, info blue, muted neutral.
- Always include axis labels, units and a text summary.
- Do not rely on colour alone; use direct labels or patterns.
- Charts are out of scope for the first release unless approved; the dashboard uses numeric cards and lists.

## 11. Z-index scale

| Layer | Value |
|---|---|
| Base content | 0 |
| Sticky table header | 10 |
| Sticky summary | 20 |
| Dropdown | 1000 |
| Sticky header | 1020 |
| Offcanvas backdrop | 1040 |
| Offcanvas | 1045 |
| Modal backdrop | 1050 |
| Modal | 1055 |
| Toast | 1080 |
| Skip link | 1090 |

Do not invent values outside this scale.

## 12. Accessibility checklist

- [ ] Colour contrast verified for every text/background pair.
- [ ] Focus visible on all controls, including custom ones.
- [ ] Every input has a label and help text is linked with `aria-describedby`.
- [ ] Errors are announced and linked to fields.
- [ ] Status uses text plus colour.
- [ ] Tables have captions and row/column headers.
- [ ] The floor map has a list alternative.
- [ ] Drag actions have a keyboard/numeric alternative.
- [ ] Modals trap and restore focus.
- [ ] Images have appropriate alt text.
- [ ] Motion respects `prefers-reduced-motion`.
- [ ] Zoom to 200% does not lose content or function.
- [ ] Touch targets meet the minimum size.
- [ ] Language is set on `<html lang="en">`.

## 13. Do and do not

| Do | Do not |
|---|---|
| Use one primary button per screen | Use two filled primary buttons side by side |
| Use tokens for every colour | Hardcode hex values in Blade or JS |
| Keep cards flat with a border | Stack shadows and gradients |
| Use sentence case for labels | Use ALL CAPS for sentences |
| Show a specific error and next step | Show "Something went wrong" alone |
| Use sage for availability with text | Use green alone to mean available |
| Use 16px body text | Use 12px for primary content |
| Align form labels above inputs | Use placeholder-only forms |
| Confirm destructive actions by name | Use a generic "Are you sure?" |
