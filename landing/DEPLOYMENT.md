# CodeIgniter landing pages

Public URLs: `/`, `/solutions`, `/services`, `/programs`, `/projects`, `/workflow`, `/research`.

Controller: `application/controllers/Landing.php`
Model: `application/models/Landing_model.php` (database loaded by controller; add content queries here).
PHP views: `application/views/landing/`
Link destinations: `application/config/landing.php` (rendered on the server, including without JavaScript).
Static images/styles/scripts: `landing/assets/`.

Existing `.html` URLs redirect permanently to their extensionless routes. Original HTML source files are retained for reference; live pages use PHP views. Existing internal pages and `/frontend` remain intact.

Previous /landing/<page> and .html URLs redirect to root URLs. The original project portfolio remains at /project-portfolio; /projects/dhaka, /projects/khulna and /projects/rajshahi retain their original routes.
