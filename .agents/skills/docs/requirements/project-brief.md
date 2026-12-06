# HummingBirdCafe Sri Lanka — Project Brief

## Purpose

Create a cafe operations and customer experience system for HummingBirdCafe Sri Lanka. The first release is intended for one cafe location, with an architecture that does not prevent future expansion.

## User groups

- Customer: browses menu, books tables, places orders, earns/redeems points and receives notifications.
- Administrator: configures the cafe, menu, floor, bookings, orders, inventory, equipment, offers and loyalty.
- Staff roles may be introduced after the first release; do not invent role permissions without approval.

## Functional modules

### Customer experience

- Customer registration/login.
- Menu and product browsing.
- Dine-in ordering.
- Takeaway ordering.
- Advance dine-in booking.
- Visual floor plan and table selection.
- Order and booking history.
- Loyalty points balance and history.
- Offers.
- Notifications.

### Administration

- Dashboard.
- Floor and table setup.
- Floor plan image upload.
- Table marker editor.
- Booking management.
- Menu category and product CRUD.
- Price and availability updates.
- Order management.
- Customer management.
- Inventory and supplier management.
- Stock receiving and movements.
- Machine/equipment asset register.
- Maintenance history.
- Offers and loyalty configuration.
- Notifications.

### Inventory scope

Consumable stock:
- Ingredients and packaging supplies.
- Units of measure.
- Suppliers.
- Purchase/receiving records.
- Stock adjustments and movement ledger.
- Minimum stock alerts.
- Expiry tracking where relevant.
- Recipe ingredient mapping and automatic deduction in a later approved milestone.

Fixed assets:
- Machines and equipment.
- Asset code and category.
- Purchase details.
- Condition and location.
- Maintenance and repair history.

Do not treat equipment as consumable stock.

## Initial exclusions

- Online card payment gateway.
- Storing card numbers, CVV or sensitive payment credentials.
- Multi-branch operations.
- Complex accounting/general ledger.
- Delivery fleet/driver management.
- Advanced procurement automation.

Cash or pay-at-counter can be represented as an operational payment method if approved. Keep order/payment records extensible for a future gateway.

## Important unresolved business questions

The project owner must decide these before the corresponding feature is implemented:

1. Booking duration and time-slot interval.
2. Reservation buffer time between bookings.
3. Whether customers can reserve multiple tables in one booking.
4. Whether a booking is held temporarily during checkout.
5. Booking cancellation and no-show policy.
6. Whether dine-in orders require a booking or can be walk-in.
7. When an order is considered completed.
8. When loyalty points are earned and whether tax/discounts are excluded.
9. Points-to-currency conversion and redemption limits.
10. Whether offers can be combined.
11. When ingredient stock is deducted: order placed, accepted, prepared or completed.
12. Whether inventory uses weighted-average, FIFO or another costing method.
13. Whether staff accounts and permissions are required in the first release.
14. Notification channels: in-app, email, SMS or WhatsApp.

Do not silently invent answers. Record assumptions and request approval.
