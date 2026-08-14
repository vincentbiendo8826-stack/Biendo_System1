# System 1 — Main CRUD Application (Inventory Management)

Full CRUD app for managing products. Runs on **port 80** inside the Docker
environment defined in the companion `YourLastName_DockerCodebase` repo.

- `index.html` — landing page
- `read.php` — list all products
- `create.php` — add a product (Supplier dropdown loaded live from System 2's API)
- `update.php` — edit a product
- `delete.php` — delete a product
- `db_config.php` — connects to the `main_db` MySQL database
- `fetch_api.php` — server-side proxy that calls System 2's `api.php` (this is the microservice integration point)
- `script.js` — populates the Supplier dropdown from `fetch_api.php`
- `style.css` — styling

To run this system, place this folder at `app/main_system/` inside the
Docker Codebase repo and run `docker compose up -d --build` from there.
