# ExchangeHub Marketplace

## Project Overview

ExchangeHub is a Consumer-to-Consumer (C2C) online marketplace designed to connect buyers and sellers across South Africa. The platform allows users to browse products, search for items, view seller information, and contact sellers directly for transactions.

The goal of ExchangeHub is to provide a simple, secure, and user-friendly platform for buying, selling, and exchanging products.

---

## Features

### Home Page

* Responsive navigation menu
* Hero section with welcome message
* Product search functionality
* Featured product listings
* Seller information and ratings

### Product Categories

* Electronics
* Vehicles
* Property
* Gaming
* Fashion
* Books

### Product Listings

Each listing includes:

* Product Name
* Price
* Product Description
* Seller Name
* Seller Location
* Product Rating
* View Details Button
* Contact Seller Button

### About Section

Provides information about the purpose and benefits of using ExchangeHub.

### Contact Information

Users can contact support through:

* Email: [support@exchangehub.co.za](mailto:support@exchangehub.co.za)
* Phone: +27 11 123 4567

---

## Technologies Used

### Front-End

* HTML5
* CSS3
* JavaScript

### Back-End (Future Enhancement)

* PHP
* MySQL

### Development Tools

* Visual Studio Code
* XAMPP
* phpMyAdmin
* GitHub

---

## Project Structure

```text
ExchangeHub/
│
├── index.html
├── products.html
├── locations.html
├── contact.html
├── styles.css
│
├── images/
│   ├── laptop.jpg
│   ├── phone.jpg
│   ├── chair.jpg
│   └── other product images
│
└── README.md
```

---

## Installation

### Prerequisites

Ensure the following software is installed:

* Web Browser (Chrome, Firefox, Edge)
* Visual Studio Code
* XAMPP (for PHP and MySQL support)

### Running the Website

1. Download or clone the project files.
2. Open the project folder in Visual Studio Code.
3. Open `index.html` in your browser.

OR

If using XAMPP:

1. Place the project folder inside:

```text
xampp/htdocs/
```

2. Start Apache and MySQL in XAMPP.
3. Open your browser and visit:

```text
http://localhost/ExchangeHub
```

---

## Search Function

The website includes a JavaScript search function that allows users to search products by product name.

Example:

* Search "Laptop" → Displays Dell Inspiron Laptop
* Search "Chair" → Displays Gaming Chair

---

## Future Improvements

The following enhancements can be added:

* User Registration and Login
* Product Posting System
* Product Image Uploads
* Product Categories Database
* Seller Messaging System
* Wishlist Functionality
* Product Reviews
* Payment Integration
* Admin Dashboard
* Mobile Application

---

## Database Design (Future Version)

### Users Table

* user_id
* full_name
* email
* password
* phone
* location

### Products Table

* product_id
* user_id
* product_name
* description
* category
* price
* image
* location

### Messages Table

* message_id
* sender_id
* receiver_id
* message
* sent_date

---

## Author

Name: Junior Vusi

Programme: Software Engineering

Institution: Eduvos

Project: ExchangeHub Marketplace Website

Year: 2026

---

## License

This project was developed for educational and academic purposes. It may be modified, extended, and reused for learning and portfolio development.
