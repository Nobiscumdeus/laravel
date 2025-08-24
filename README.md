Product Inventory System
A Laravel-based product inventory management system with Ajax functionality and Bootstrap styling.
Features

✅ Add products with name, quantity, and price
✅ Real-time data display ordered by submission date
✅ Automatic total value calculation (quantity × price)
✅ Sum total of all product values
✅ Edit functionality for each product
✅ Delete products with confirmation
✅ Ajax form submission without page refresh
✅ Bootstrap responsive design
✅ Data saved to both database and JSON file
✅ Form validation with error handling
✅ Professional UI with loading states

Technologies Used

Backend: PHP, Laravel Framework
Frontend: HTML5, CSS3, JavaScript, jQuery
Styling: Twitter Bootstrap 5.3
Database: SQLite (easily changeable to MySQL)
Icons: Font Awesome
Data Storage: Database + JSON file backup

Installation

Clone the repository:
git clone <your-repo-url>
cd product-inventory

Install dependencies:
bashcomposer install

Set up environment:
bashcp .env.example .env
php artisan key:generate

Configure database:
bashtouch database/database.sqlite