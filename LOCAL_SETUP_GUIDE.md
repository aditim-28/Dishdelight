# DishDelight - Local XAMPP Setup Guide

## ✅ Everything Converted to MySQL!

All MongoDB code removed. Now using:
- **Backend:** PHP 8.0.30
- **Database:** MySQL (XAMPP)
- **Server:** Apache (XAMPP)

---

## 🚀 Quick Start (3 Steps)

### Step 1: Create Database

1. Open XAMPP Control Panel
2. Make sure **Apache** and **MySQL** are running (green)
3. Click "Admin" next to MySQL (opens phpMyAdmin)
4. Click "SQL" tab
5. Copy and paste contents from `database/schema.sql`
6. Click "Go"
7. Database `dishdelight` created with 4 tables!

### Step 2: Load Recipes

1. Open your browser
2. Go to: `http://localhost/dishdelight/php/init_mysql.php`
3. Wait for it to insert all 32 recipes
4. You'll see "Setup Complete!"

### Step 3: Open Website

Go to: `http://localhost/dishdelight/html-css-simply-recipes-main/starter/index.html`

**That's it! Your website is now running locally!**

---

## 📱 Test Everything

1. **Browse Recipes** - See all 32 recipes with images ✅
2. **Search** - Try "butter chicken" or "pizza" ✅
3. **Filter** - Select cuisine (Indian, Italian, etc.) ✅
4. **Register** - Create account ✅
5. **Login** - Sign in ✅
6. **Save Recipe** - Click heart icon (must be logged in) ✅
7. **View Profile** - See saved recipes ✅
8. **About Page** - Professional design with team ✅
9. **Contact Page** - Contact form ✅

---

## 🗂️ Database Tables

**users** - User accounts
**recipes** - All 32 recipes  
**user_favorites** - Saved recipes
**user_recipe_views** - Recipe viewing history

---

## 🔧 Troubleshooting

**Recipes not loading?**
→ Run `http://localhost/dishdelight/php/init_mysql.php` first

**Login/Register not working?**
→ Make sure MySQL is running in XAMPP

**Blank page?**
→ Check Apache is running in XAMPP Control Panel

**Connection error?**
→ Database credentials in config.php:
- Host: localhost
- Username: root  
- Password: (empty)
- Database: dishdelight

---

## 📂 File Structure

```
dishdelight/
├── php/                    
│   ├── config.php          → MySQL connection
│   ├── get_recipes.php     → Fetch recipes with filters
│   ├── get_recipe.php      → Single recipe
│   ├── login.php           → User login
│   ├── register.php        → User registration
│   ├── save_recipe.php     → Save favorites
│   ├── record_view.php     → Track views
│   ├── get_user_profile.php → User profile
│   └── init_mysql.php      → Database initialization
│
├── database/
│   └── schema.sql          → Database structure
│
└── html-css-simply-recipes-main/starter/
    ├── index.html          → Home
    ├── recipes.html        → Recipe list
    ├── about.html          → About us
    ├── contact.html        → Contact
    ├── login.html          → Login
    ├── register.html       → Register
    ├── profile.html        → User profile
    ├── css/                → Styles
    └── js/
        └── dishdelight.js  → Frontend logic
```

---

## 🎉 All Features Working!

✅ 32 recipes with unique Unsplash images
✅ User authentication (register, login, logout)
✅ Save favorite recipes
✅ User profile with saved/viewed recipes
✅ Search recipes by keyword
✅ Filter by cuisine (Indian, Italian, American, etc.)
✅ Filter by dietary (vegetarian, vegan)
✅ Filter by cooking time
✅ Professional About Us page
✅ Contact page
✅ Responsive design
✅ No MongoDB - pure MySQL!

---

## 🌐 URLs

- **Home:** http://localhost/dishdelight/html-css-simply-recipes-main/starter/index.html
- **Recipes:** http://localhost/dishdelight/html-css-simply-recipes-main/starter/recipes.html
- **About:** http://localhost/dishdelight/html-css-simply-recipes-main/starter/about.html
- **Login:** http://localhost/dishdelight/html-css-simply-recipes-main/starter/login.html
- **Register:** http://localhost/dishdelight/html-css-simply-recipes-main/starter/register.html
- **Profile:** http://localhost/dishdelight/html-css-simply-recipes-main/starter/profile.html

---

**Enjoy your recipe website! 🍽️**
