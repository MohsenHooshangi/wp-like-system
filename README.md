# WP Like System – WordPress AJAX Like & Favorites Plugin

A custom WordPress plugin that allows users to **like posts** and **add them to their favorites list** without page reload using **AJAX**.  
The plugin stores user interactions and provides an admin settings page to manage the feature.

---

## 🔧 Project Overview

- 👨‍💻 **Role:** Full plugin development (PHP + CSS + JS + AJAX)
- 📅 **Status:** Completed
- 🌐 **Test Environment:** [Localhost Development – mh-develop.local](http://mh-develop.local)

---

## 🧰 Technologies Used

- **PHP** – WordPress hooks, custom AJAX handlers.
- **CSS** – Frontend and admin styling.
- **JavaScript (jQuery + AJAX)** – Like & favorite button functionality without page reload.
- **jQuery Toast** – User-friendly notifications for interactions.

---

## 🧠 Features

- **Like button** for each post (AJAX-powered).
- **Favorites list** for logged-in users.
- Stores likes in the database linked to user ID.
- Admin settings page to configure plugin options.
- Toast notifications for success/error feedback.
- Fully responsive design.


---

## 📄 File Details

### **`core.php`**
Main plugin loader:
- Registers and enqueues frontend & admin CSS/JS.
- Loads AJAX handlers for like/unlike actions.
- Includes required PHP files from `_inc` and `view`.

### **`assets/css/front/style.css`**
Frontend styling for:
- Like button
- Favorites list
- Toast notifications

### **`assets/css/admin/admin-style.css`**
Styling for the plugin’s admin settings page.

### **`assets/js/front/ajax.js`**
Handles:
- Sending AJAX requests for like/unlike actions.
- Updating button states without reloading the page.

### **`assets/js/front/jquery.toast.js`**
Library for displaying styled toast notifications.

### **`assets/js/front/main.js`**
Initializes the like system and binds event listeners.

### **`_inc/like/like-post.php`**
Processes AJAX request to **like** a post and store it in the database.

### **`_inc/like/unlike-post.php`**
Processes AJAX request to **remove like** from a post.

### **`_inc/setting/setting.php`**
Registers plugin options and settings fields.

### **`_inc/setting/menu.php`**
Registers admin menu for the plugin settings.

### **`view/front/like.php`**
HTML template for rendering the like button and favorites list.

---

## 🗂️ Installation

1. Download the `wp-like-system` folder.
2. Place it inside your WordPress `wp-content/plugins/` directory.
3. Go to **WordPress Dashboard > Plugins** and activate **WP Like System**.
4. Configure plugin settings from the **WP Like System** menu in the admin panel.

---

## 📌 Notes

- Requires users to be logged in to like or favorite posts.
- Fully AJAX-powered for smooth UX.
- Tested with WordPress 6.x and PHP 8.x.

---

## 📬 Contact

If you’d like to learn more or collaborate:

- 📧 Email: **mr.hooshangi.official@gmail.com**  
- 🌐 Website: [www.mohsenhooshangi.ir](https://www.mohsenhooshangi.ir)  
- 🖥️ GitHub: [github.com/MohsenHooshangi](https://github.com/MohsenHooshangi)
- 🖥️ Linkedin: [linkedin.com/in/mohsen-houshangi](https://linkedin.com/in/mohsen-houshangi)
