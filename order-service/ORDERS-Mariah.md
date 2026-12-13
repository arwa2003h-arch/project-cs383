# Orders part — Mariah Alharbi

Orders live in `order-service` (port 8001, database `orders_db`).
The website never reads the database: it calls this API and gets JSON.

## API (routes/api.php)

| Method | URL | Who | What it does |
|---|---|---|---|
| GET | `/api/orders` | customer | her own orders |
| POST | `/api/orders` | customer | new order (price is calculated on the server) |
| GET | `/api/orders/{id}` | customer | one of her orders |
| PUT | `/api/orders/{id}` | customer | edit, only while `Pending` |
| PATCH | `/api/orders/{id}/cancel` | customer | cancel, only while `Pending` |
| GET | `/api/orders/all?status=` | admin, staff | all orders, optional filter |
| PATCH | `/api/orders/{id}/status` | admin, staff | change status (+ fix number of items), sends a notification |
| GET | `/api/orders/stats` | admin, staff | numbers for Layan's dashboard |

Statuses: `Pending`, `In Progress`, `Ready for Pickup`, `Completed`, `Cancelled`.

## Security

- `auth:api` checks the JWT from auth-service (shared `JWT_SECRET`). No token → **401**.
- `role:customer` / `role:admin,staff` check the role in the token. Wrong role → **403**.
- A customer only sees her own orders: every query uses `user_id` from the token.
- Validation: `item_count` 1–100, `status` must be one of the 5 statuses → **422** if wrong.

## Talking to other services

- **notification-service (Arwa, 8002):** when staff change a status, `POST /api/notifications`
  with the token. If it is off, the order is still saved (short timeout + try/catch).
- **dashboard-service (Layan, 8003):** reads `GET /api/orders/stats`.
- **website (8080):** `OrderPageController` calls this API with the token from the session.

## Files I made (for the Development Journal)

order-service
- `app/Http/Controllers/OrderController.php` — index, show, store, update, cancel, all, updateStatus, stats, notify
- `app/Http/Resources/OrderResource.php`, `app/Models/Order.php`
- migration `create_orders_table`, `database/seeders/OrderSeeder.php`
- orders routes in `routes/api.php` (under `Orders (Mariah)`)
- `config/services.php` → `notification.url`

website
- `app/Http/Controllers/OrderPageController.php` — the orders pages call the API
- `app/Http/Middleware/LoggedIn.php` — orders pages need login
- `resources/views/orders/` — `index` (customer), `create`, `edit`, `manage` (staff/admin)
- `lang/en/orders.php`, `lang/ar/orders.php` — English / Arabic
- `public/css/theme.css` — one teal theme for the whole website
- `config/services.php` → `order.url`

postman
- `postman/Fresh-Laundry-Mariah.postman_collection.json` — run "0. Login first", then the folders in order
