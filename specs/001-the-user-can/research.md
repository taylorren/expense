# Research for Expense Entry, Management, and Reporting

## Technical Unknowns & Clarifications

- **Testing (UI):** Cypress and Playwright are both popular for UI testing. Cypress is easier for most web apps, but Playwright supports more browsers. For this project, Cypress is recommended for its simplicity and strong documentation for Bootstrap-based UIs.

## Technology Choices

- **Slim Framework**
  - **Decision:** Use Slim for backend routing and API.
  - **Rationale:** Lightweight, modern, and well-documented PHP micro-framework. Good fit for small web apps.
  - **Alternatives:** Laravel (heavier), Lumen (also micro), Symfony (more complex)

- **Bootstrap**
  - **Decision:** Use Bootstrap 5 for UI components and layout.
  - **Rationale:** Provides modern, responsive UI out of the box. Well-supported and accessible.
  - **Alternatives:** Tailwind CSS (utility-first, more custom work), Bulma, Materialize

- **SQLite**
  - **Decision:** Use SQLite for data storage.
  - **Rationale:** Simple, file-based, no server required. Ideal for single-user or small-scale apps.
  - **Alternatives:** MySQL/MariaDB (multi-user, more setup), PostgreSQL

- **Testing**
  - **Backend:** PHPUnit (standard for PHP)
  - **Frontend:** Cypress (chosen for ease of use with Bootstrap)

## Summary

All major technical unknowns are resolved. Choices are justified for project scale and requirements. No blockers for design phase.
