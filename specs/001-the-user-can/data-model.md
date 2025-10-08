# Data Model for Expense Entry, Management, and Reporting

## Entities

### Expense
- **id**: integer, primary key
- **amount**: decimal, required
- **date**: date, required
- **category_id**: integer, required (foreign key to Category)
- **description**: string, optional

### Category
- **id**: integer, primary key
- **name**: string, required, unique
- **color**: string, optional (for UI)

### Report (virtual)
- **start_date**: date
- **end_date**: date
- **total_amount**: decimal
- **breakdown_by_category**: array of {category, total}

## Validation Rules
- All required fields must be present; missing fields trigger alert.
- Duplicate expenses (same amount, date, category) are allowed.
- When a category is deleted, all related expenses are assigned to the default "NA" category (id=0).
- Daily expense entry is expected not to exceed 10,000.

## Relationships
- Each Expense belongs to one Category.
- Each Category can have many Expenses.
- Reports aggregate Expenses by date range and category.
