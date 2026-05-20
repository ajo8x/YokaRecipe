# 🍳 YokaRecipe

A complete recipe-sharing web application that allows users to discover, share, and manage culinary recipes with ratings, favorites, and community features.

## 🚀 Features
* **User Authentication:** Secure login and registration with password hashing
* **Recipe Management:** Create, edit, and delete recipes with categories and regional cuisines
* **Recipe Discovery:** Browse recipes by food type and region with advanced filtering
* **Rating & Comments:** Rate recipes and leave comments for community engagement
* **Favorites System:** Save favorite recipes to personal collection
* **User Profiles:** Manage personal information and recipe collection
* **Dark Theme:** Toggle between light and dark themes
* **Responsive Design:** Fully mobile-friendly interface with hamburger navigation
* **Search Functionality:** Real-time recipe search across title and category
* **Admin Moderation:** Community report system for flagged recipes

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3, Vanilla JavaScript (modular architecture)
* **Backend:** PHP with prepared statements for security
* **Database:** MySQL
* **Security:** Password hashing, session management, input validation

## 📁 Project Structure

### JavaScript Files (Modular Organization)
- **shared.js** - Global functionality (theme toggle, search, slideshow)
- **add-recipe.js** - Dynamic recipe form fields
- **recipe-detail.js** - Rating system and comments
- **profile.js** - Profile management and updates

### CSS Organization
- **style.css** - Centralized styling with organized sections:
  - Root color variables for theme switching
  - Component-based classes (buttons, cards, forms)
  - Responsive layout utilities
  - Dark theme support

### PHP Pages
- **index.php** - Homepage with featured recipes slideshow
- **login.php** / **register.php** - Authentication pages
- **category.php** - Recipe browsing with filters
- **recipe.php** - Individual recipe details with ratings and comments
- **add_recipe.php** / **edit_recipe.php** - Recipe management
- **profile.php** - User dashboard with recipes, favorites, and reports
- **search.php** - AJAX search results
- **admin_reports.php** - Community moderation panel
- **header.php** - Navigation bar with search
- **sidebar.php** - Mobile navigation drawer
- **footer.php** - Footer with links and scripts

## 💻 How to Run Locally
1. Clone this repository
2. Place the folder in your local server directory (e.g., `htdocs` for XAMPP)
3. Create a MySQL database and import the database schema
4. Update database connection in `db.php` with your credentials
5. Open `index.php` in your browser

## 🔧 Configuration
- Update `db.php` with your MySQL connection details
- Configure upload directory for recipe images in `uploads/`

## 🎨 Styling Standards
All inline styles have been moved to `style.css`. The CSS is organized by:
- **Component Classes** - `.recipe-card`, `.form-box`, `.auth-form-wrapper`
- **Layout Classes** - `.container`, `.recipe-grid`, `.dual-tags`
- **State Classes** - `.active`, `.hover`, `.dark-theme`
- **Utility Classes** - `.btn-main`, `.btn-view`, `.tag`

## ⚙️ Key Features Explained
- **Dynamic Form Fields** - Add/remove recipe ingredients and instructions on the fly
- **Theme System** - CSS variables enable instant theme switching without page reload
- **Modular JavaScript** - Separate concerns into feature-specific files for maintainability
- **Mobile Navigation** - Hamburger menu with smooth slide-out sidebar
- **Responsive Grid** - Recipe cards auto-adjust to screen size

## 🐛 Troubleshooting
- **Hamburger menu not working?** - Check that sidebar.php and shared.js are loaded
- **Styles not applying?** - Clear browser cache and verify style.css link in header.php
- **Search not working?** - Ensure search.php is accessible and database query runs correctly
- **Images not uploading?** - Check permissions on `uploads/` folder (chmod 777)