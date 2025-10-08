# Quickstart: Expense Entry, Management, and Reporting

## Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm (for frontend tooling)

## Backend Setup (Slim + SQLite)
1. `cd backend`
2. `composer install`
3. Copy `.env.example` to `.env` and set DB path if needed
4. Run migrations to create SQLite tables (see data-model.md)
5. Start server: `php -S localhost:8080 -t public`

## Frontend Setup (Bootstrap UI)
1. `cd frontend`
2. `npm install` (if using build tools)
3. Open `public/index.html` in browser (or use a local server)

## Running Tests
- Backend: `vendor/bin/phpunit`
- Frontend: `npx cypress open`

## API Reference
- See `specs/001-the-user-can/contracts/openapi.yaml` for endpoints

## Usage
- Visit the app in your browser
- Add, edit, delete expenses
- Filter and sort expenses
- Manage categories
- View reports and export to CSV

## Notes
- Default category "NA" is used if a category is deleted
- All required fields must be filled to submit an expense
- Up to 10,000 daily expenses supported
