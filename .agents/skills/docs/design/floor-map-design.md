# Floor Map and Table Selection Design — HummingBirdCafe Sri Lanka

## 1. Purpose

Define how administrators build a floor plan and how customers choose a table from it, with enough precision for `cafe-developer` to implement without guessing. The design covers data, coordinates, interactions, accessibility, validation and concurrency.

## 2. Goals and non-goals

**Goals**

- One floor-plan image per floor in the first release.
- Table markers positioned relative to the image, stable across screen sizes.
- Fast marker editing with clear save and unsaved states.
- Customer table selection that respects guest count and live availability.
- A fully keyboard- and screen-reader-operable list alternative.
- Server-authoritative conflict prevention.

**Non-goals**

- CAD-style drawing, walls, doors or arbitrary shapes.
- Rotating or resizing the floor image inside the editor.
- Multi-floor drag between floors.
- Multiple images per floor.
- Real-time collaborative editing.
- Customer-side table holds unless separately approved.

## 3. Data model proposal

`cafe-developer` owns the final schema; this is the design contract the UI depends on.

### floors

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(80) | Required, unique among active floors |
| description | varchar(255) nullable | |
| image_path | varchar(2048) nullable | Public disk path |
| image_width | unsigned int nullable | Natural pixel width at upload |
| image_height | unsigned int nullable | Natural pixel height at upload |
| layout_version | unsigned int default 1 | Incremented on every layout save |
| is_active | boolean default true | Inactive floors hidden from customers |
| timestamps | | |

### cafe_tables

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| floor_id | FK floors, cascade on delete | |
| code | varchar(20) | Unique per floor |
| capacity | unsigned tinyint | 1–30 |
| shape | enum('round','square') default 'round' | Visual only |
| x_percent | decimal(5,2) | 0.00–100.00 |
| y_percent | decimal(5,2) | 0.00–100.00 |
| is_active | boolean default true | Inactive hidden from customers |
| timestamps | | |

Indexes: `unique(floor_id, code)`, `index(floor_id, is_active)`, `index(capacity)`.

### Optional table_holds (only if approved)

| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| cafe_table_id | FK | |
| booking_session_id | varchar(64) | Opaque session token |
| starts_at | datetime | |
| ends_at | datetime | |
| expires_at | datetime | Short TTL, e.g. 5 minutes |
| timestamps | | |

Holds are advisory and must expire automatically. They never replace the booking conflict check.

## 4. Coordinate system

### 4.1 Rule

Store marker positions as percentages of the rendered image box: `x_percent` from the left edge, `y_percent` from the top edge, both 0–100 with two decimals. Never store pixels, viewport units or absolute offsets.

### 4.2 Recommended rendering: aspect-ratio stage

Avoid `object-fit: contain` letterboxing inside a larger container, because markers must then compensate for empty bands. Instead, make the stage exactly the image's aspect ratio:

```html
<div class="floor-stage" style="--floor-ratio: 1600 / 1000;">
  <img src="..." alt="Floor plan for Ground Floor" class="floor-stage__image">
  <div class="floor-stage__markers">
    <button class="table-marker" style="--x: 42.5; --y: 63.0;">T4</button>
  </div>
</div>
```

```css
.floor-stage {
  position: relative;
  width: 100%;
  max-height: 70vh;
  aspect-ratio: var(--floor-ratio);
  margin-inline: auto;
  background: #F5EFE6;
  border: 1px solid #E8E8E5;
  border-radius: 12px;
  overflow: hidden;
}

.floor-stage__image {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: fill;
}

.floor-stage__markers {
  position: absolute;
  inset: 0;
}

.table-marker {
  position: absolute;
  left: calc(var(--x) * 1%);
  top: calc(var(--y) * 1%);
  transform: translate(-50%, -50%);
}
```

`object-fit: fill` is safe here because the stage already has the image's exact ratio; the image is not distorted. If the implementation prefers `contain`, it must compute and apply the letterbox offsets described in 4.3.

`max-height: 70vh` can break the ratio on very wide screens; when the height caps, the stage width should be derived from the height (`width: auto`) or the wrapper should use `max-width: min(100%, calc(70vh * ratio))`. The developer must verify markers stay aligned at 360 px, 768 px, 1024 px, 1440 px and with browser zoom at 200%.

### 4.3 Fallback math for a letterboxed container

If the stage is fixed-size and the image uses `object-fit: contain`:

```text
scale      = min(containerWidth / imageWidth, containerHeight / imageHeight)
renderedW  = imageWidth * scale
renderedH  = imageHeight * scale
offsetX    = (containerWidth - renderedW) / 2
offsetY    = (containerHeight - renderedH) / 2

markerLeft = offsetX + (xPercent / 100) * renderedW
markerTop  = offsetY + (yPercent / 100) * renderedH

xPercent   = ((pointerX - rect.left - offsetX) / renderedW) * 100
yPercent   = ((pointerY - rect.top - offsetY) / renderedH) * 100
```

Clamp the result to 0–100 and round to two decimals. Never derive percentages from the container including the letterbox bands.

### 4.4 Marker sizing

- Base marker: 44 × 44 px on touch, 36 × 36 px on precise pointers, minimum hit area 44 × 44.
- Marker size does not scale with the image; it stays legible. Dense plans may need a zoom control.
- Label: table code, 12–14 px semibold, centred. If the code exceeds four characters, show the first four plus a tooltip/accessible full name.
- Capacity shown in a small pill below the marker on hover, focus or selection, and always in the list.
- Markers must not overlap the stage edge by more than half their width; clamp centres to 3–97% for usability.

## 5. Admin editor layout

```text
┌──────────────────────────────────────────────────────────────┐
│ Back  Ground Floor [Active]      [Edit] [Add table] [Save]   │
├───────────────────────────────────────────────┬──────────────┤
│                                               │ Table        │
│              floor image + markers            │ properties   │
│                                               │              │
│                                               │ Code  [T4]   │
│                                               │ Seats [4]    │
│                                               │ Shape (o) ([])│
│                                               │ X [42.50] %  │
│                                               │ Y [63.00] %  │
│                                               │ [Delete]     │
├───────────────────────────────────────────────┴──────────────┤
│ Unsaved changes · Last saved 12:04 pm                         │
└──────────────────────────────────────────────────────────────┘
```

### 5.1 Toolbar states

| Mode | Controls |
|---|---|
| View | Add table (disabled), Edit layout, Upload image, back |
| Edit, clean | Add table, Save (disabled), Cancel, zoom |
| Edit, dirty | Add table, Save (primary), Cancel, "Unsaved changes" badge |
| Saving | All disabled except Cancel (asks to wait), spinner on Save |
| Error | Save enabled for retry, error panel with reference |

### 5.2 Add table

1. Administrator selects "Add table".
2. A marker appears at the centre of the image (50%, 50%), offset by 3% if that point is occupied.
3. The marker is selected and the code field is focused with a suggested next code (highest numeric code + 1, e.g. T5).
4. Code and capacity are empty/1 until entered; Save is blocked while any marker is invalid.
5. Adding is local to the draft; nothing is persisted until Save.

### 5.3 Select

- Click/tap selects; clicking the stage background clears the selection.
- `Tab` moves through markers; `Shift+Tab` reverses.
- The selected marker is scrolled into view in the list panel if one exists.
- The properties panel shows the selected table; with nothing selected it shows instructions.

### 5.4 Drag

- Pointer down on a marker starts a drag after a 3 px threshold to distinguish from a click.
- Use Pointer Events with `setPointerCapture`.
- Disable page scroll with `touch-action: none` on markers only.
- While dragging, update the marker transform directly for 60 fps; update the X/Y inputs at most every animation frame.
- On pointer up, write the final percentages to the draft, mark dirty, and announce the new position politely.
- `Esc` during drag cancels and restores the starting position.
- Dragging outside the image clamps to 0–100.
- No drag on the customer map.

### 5.5 Keyboard positioning

- With a marker focused in edit mode, arrow keys move it by 0.5%; `Shift+Arrow` moves by 2%.
- `Enter` opens/focuses the properties panel.
- `Delete` opens the delete confirmation.
- The X/Y number inputs allow exact values; `ArrowUp`/`ArrowDown` step by 0.5.

### 5.6 Delete

- Delete opens a confirmation naming the table code.
- If the table has future bookings, deletion is blocked; offer deactivation instead. The server enforces this.
- Deleting is local until Save. Cancel restores it.

### 5.7 Undo

- Undo/redo is optional for the first release.
- If implemented, keep a bounded history (50 steps) of draft snapshots for add, move, edit and delete.
- Undo never crosses a save boundary.

## 6. Draft, dirty and save model

- On entering edit mode, snapshot the server layout as `savedLayout`.
- All edits mutate `draftLayout`.
- Dirty = deep inequality between draft and saved, compared by id, code, capacity, shape, active, x, y.
- `beforeunload` warns only while dirty.
- In-app navigation uses a modal: "You have unsaved layout changes." with Save, Discard, Stay.
- Save sends the whole draft, not individual deltas, so the server can validate the complete layout atomically.
- On success, replace `savedLayout` with the server response and clear dirty.
- On failure, keep the draft and show the error.

### 6.1 Save payload

```json
{
  "layout_version": 7,
  "tables": [
    { "id": 12, "code": "T1", "capacity": 2, "shape": "round", "is_active": true, "x_percent": 18.25, "y_percent": 32.5 },
    { "id": null, "code": "T5", "capacity": 4, "shape": "square", "is_active": true, "x_percent": 55.0, "y_percent": 61.75 }
  ],
  "deleted_table_ids": [9]
}
```

- `id: null` creates.
- Present ids update.
- `deleted_table_ids` deletes after dependency checks.
- `layout_version` enables optimistic concurrency: if it does not match, return `409` and do not save.

### 6.2 Server rules

1. Authorise the admin.
2. Validate: array size ≤ 200, codes 1–20 characters, unique within the payload, capacity 1–30, coordinates numeric 0–100, shape in the allowed set.
3. Open a transaction.
4. Lock the floor row (`lockForUpdate`) and compare `layout_version`.
5. Apply creates, updates and deletes.
6. For each delete, reject if the table has future active bookings; return a `422` naming the table.
7. Increment `layout_version`.
8. Commit.
9. Return the canonical layout with ids and version.

Never trust the client's percentages as physically valid; only validate the numeric range and uniqueness. The administrator is responsible for visual placement.

## 7. Image upload and replacement

- Accept JPG, PNG, WebP. Max 5 MB. Validate MIME type and extension server-side.
- Recommended minimum 1200 px on the shorter side; warn below 1000 px.
- Store on the public disk under `floors/{floor_id}/plan-{timestamp}.{ext}`; never trust the original filename.
- Store natural width and height for the aspect ratio.
- Replacing the image:
  1. Confirmation: "Replacing the floor plan does not move your tables. Check their positions after saving."
  2. Upload and preview the new image.
  3. Existing percentages remain; markers may need adjustment.
  4. Save applies both the image and the layout atomically, or image first with a separate save; the developer must choose one and document it. Recommended: upload returns a temporary path, layout save commits both.
- Provide "Remove image" only when the floor has no tables, or warn that markers will be hidden.
- Optimise images on upload (resize to max 2400 px wide, convert to WebP if the server supports it) while keeping the stored width/height accurate.

## 8. Customer booking map

### 8.1 Inputs and flow

1. Customer chooses date, arrival time and guest count.
2. The client requests availability for the floor.
3. The server returns table states for the requested interval.
4. The customer selects an available table with capacity ≥ guests.
5. The client shows a summary and requests review.
6. On confirm, the server rechecks inside a transaction and creates the booking.

### 8.2 Availability request

`GET customer.booking.availability?date=2026-11-29&time=19:30&guests=4&floor=1`

Response (JSON):

```json
{
  "ok": true,
  "interval": { "starts_at": "2026-11-29T19:30:00+05:30", "ends_at": "2026-11-29T21:00:00+05:30" },
  "floors": [
    {
      "id": 1,
      "name": "Ground Floor",
      "image_url": "/storage/floors/1/plan.webp",
      "image_width": 1600,
      "image_height": 1000,
      "tables": [
        { "id": 12, "code": "T1", "capacity": 2, "shape": "round", "x_percent": 18.25, "y_percent": 32.5, "state": "available" },
        { "id": 13, "code": "T4", "capacity": 6, "shape": "square", "x_percent": 55.0, "y_percent": 61.75, "state": "reserved", "reason": "Reserved 7:00–8:30 pm" },
        { "id": 14, "code": "T7", "capacity": 4, "shape": "round", "x_percent": 72.0, "y_percent": 40.0, "state": "too_small", "reason": "Seats 4, needs 6" }
      ]
    }
  ]
}
```

States: `available`, `too_small`, `reserved`, `held`, `inactive` (inactive tables are omitted), `unavailable` (generic block such as maintenance).

The server computes `reserved` from overlapping active bookings using the configured duration and buffer. The client never infers availability from the marker alone.

### 8.3 Visual states

| State | Fill | Border | Icon/shape | Label |
|---|---|---|---|---|
| Available | Sage 12% | 2 px sage solid | None | Code + capacity |
| Selected | Espresso solid | 3 px espresso | Check | White code |
| Too small | Ash solid | 1 px ash | None, 60% opacity | Code + capacity |
| Reserved | Diagonal hatch | 1 px muted | Lock | Code |
| Held | Caramel 10% | 2 px caramel dashed | Clock | Code |
| Unavailable | Ash hatch | 1 px ash | Slash | Code |

Do not rely on colour alone: each state also has an icon, pattern or text. Hover/focus shows a tooltip with code, capacity and state.

### 8.4 Selection rules

- Selecting an available table sets the selection; selecting another replaces it (single table per booking unless approved).
- Selecting a too-small, reserved or held table does nothing except announce the reason.
- The selected table is mirrored in the list and the summary.
- If the guest count changes after selection and the table becomes too small, clear the selection and explain.
- If availability refreshes and the selected table is no longer available, clear the selection and show an alert.

### 8.5 Legend

Always visible on desktop; collapsible on mobile. Text labels with colour swatches and shape samples. The legend is not the only explanation; the list includes states as text.

### 8.6 List alternative

- A real `<table>` with `<caption>` "Tables for 4 guests on 29 Nov at 7:30 pm".
- Columns: Table, Floor, Seats, State, Action.
- Rows sorted by capacity ascending, then code.
- Available rows contain a "Select" button; selected row shows "Selected" and `aria-pressed="true"`.
- Disabled rows contain the reason as text, not a tooltip only.
- The list is the primary accessible mechanism; the map is an enhancement.
- A "Show map" / "Show list" toggle controls visibility, but both are rendered or the list is fetched on demand with a loading state.

### 8.7 Mobile

- Map height capped at 55vh; pinch zoom is not implemented unless the image is dense. Provide zoom buttons and reset if added.
- The selected summary is sticky above the safe area with "Continue".
- The list toggle is a full-width segmented control above the map.
- Marker hit area at least 44 px; if markers overlap at small sizes, show a zoom hint and the list.

## 9. Conflict and concurrency

- The availability endpoint is a snapshot and may be stale by the time of confirmation.
- Booking creation runs in a transaction with `SELECT ... FOR UPDATE` on the table row and an overlap query for active statuses.
- Overlap condition: `existing.starts_at < requested.ends_at AND existing.ends_at > requested.starts_at`, excluding cancelled and no-show.
- If a conflict exists, return `409` with the conflicting table code and interval.
- The client shows: "Table T4 was just booked for 7:30 pm. Choose another table." and refreshes availability. It must not auto-pick another table.
- Idempotency: the confirm request carries a client-generated token; a repeated request with the same token returns the already-created booking instead of creating a second one.
- Holds, if implemented, reduce but do not eliminate conflicts; the transaction remains authoritative.

## 10. Edge cases

| Case | Behaviour |
|---|---|
| Floor image deleted | Customer booking shows "Floor plan unavailable" and the list only |
| Table deactivated with future bookings | Deactivation blocked or existing bookings preserved and flagged; admin sees a warning |
| Capacity reduced below an existing booking's guests | Block the change until affected bookings are resolved, or warn and allow with a logged exception; default block |
| Table moved after bookings exist | Allowed; positions are presentational |
| Two admins editing the same floor | `layout_version` conflict on save; second admin reloads |
| Browser resize during drag | Cancel drag and restore the last committed position |
| Zoom at 200% | Markers remain aligned because positions are percentage-based |
| Very wide image | Stage max-width and max-height keep it usable; list remains available |
| Very small image | Warn on upload; markers may overlap, list remains usable |
| No tables on a floor | Customers see the empty state; admin save warns |
| Time zone | All intervals computed in `Asia/Colombo`; no DST |

## 11. Performance

- Serve floor images in WebP/AVIF with a width appropriate to the container; use `srcset` for 800/1200/1600/2400 px.
- Lazy-load the map image on the customer page; preload it when the booking step 2 is likely next.
- Availability query: index `cafe_table_id`, `starts_at`, `ends_at`, `status`; eager-load floor and tables.
- Do not poll availability on the customer map; refresh on input change and on conflict.
- Marker DOM: up to 200 tables is acceptable; above that, consider clustering or the list default. 200 is the validation cap.

## 12. Security

- Admin layout endpoints require admin authorisation and CSRF.
- Validate every coordinate, code and capacity server-side.
- Store uploaded images outside the codebase with random names; validate MIME with `getimagesize` or Laravel image rules.
- Do not expose inactive floors or tables to customers.
- Do not leak other customers' booking details in availability reasons; show only the interval, not the customer name.
- Escape table codes in Blade and in JSON responses.

## 13. Acceptance criteria

1. An administrator can upload an image, add a table, drag it, edit code/capacity, delete a table and save, all without a page reload.
2. Marker positions are identical proportionally at 360, 768, 1024 and 1440 px widths.
3. Reloading after save restores the exact positions.
4. Duplicate table codes are rejected with the offending marker highlighted.
5. A customer sees only tables with capacity ≥ guest count as selectable.
6. The list and map always agree on state and selection.
7. A second customer confirming the same table receives a clear conflict and no duplicate booking exists.
8. Keyboard-only operation can select a table on the customer map and in the list.
9. Screen-reader output names each table's code, capacity and state.
10. Unsaved layout changes trigger a leave warning.
11. Replacing the image does not silently delete tables.
12. A table with future bookings cannot be deleted.

## 14. Open decisions

These block final implementation details and are tracked in `open-questions.md`:

- Booking duration and buffer.
- Slot interval and service hours.
- Multiple tables per booking.
- Temporary hold implementation and duration.
- Whether inactive tables are visible to admins in the customer preview.
- Whether customers can choose a floor or the system auto-selects the best floor.
- Whether walk-in ordering uses table QR codes.
