<?php
// Include the database connection
require_once 'db_connection.php';

// Fetch menu items from the database
$menuItems = getMenuItems();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="Shortcut Icon" type="image/png" href="QuickSeanLogo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickSean - Delicious Meal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS remains unchanged - keep all your existing CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #d22d2dff;
            --secondary: #281c0eff;
            --dark: #2d2d2d;
            --light: #f8f9fa;
            --success: #48504aff;
            --error: #ff4444;
        }

        body {
            color: var(--dark);
            overflow-x: hidden;
        }

        #loading-spinner {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("backgroundGif.gif");
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            z-index: 9999;
            transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
            animation: gradientShift 5s ease infinite;
        }

        .spinner-logo {
            width: 100px;
            height: 100px;
            background-image: url('QuickSeanSpinner.png');
            background-size: cover;
            background-position: center;
            animation: heartbeat 1.5s ease-in-out infinite;
            margin: 0 auto 20px;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        @keyframes heartbeat {
            0% {
                transform: scale(1);
            }

            20% {
                transform: scale(1.3);
            }

            40% {
                transform: scale(1);
            }

            60% {
                transform: scale(1.3);
            }

            80% {
                transform: scale(1);
            }

            100% {
                transform: scale(1);
            }
        }

        .loading-text {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .loading-dots:after {
            content: '';
            animation: dots 1.5s steps(5, end) infinite;
        }

        @keyframes dots {

            0%,
            20% {
                content: '';
            }

            40% {
                content: '.';
            }

            60% {
                content: '..';
            }

            80%,
            100% {
                content: '...';
            }
        }

        header {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .logo img {
            width: 40px;
            height: 40px;
        }

        .logo i {
            font-size: 2.2rem;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 4px;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .cart-icon {
            position: relative;
            cursor: pointer;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: white;
            color: var(--primary);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .cta-button {
            background: white;
            color: var(--primary);
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .toggle-form-btn {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            display: none;
        }

        .toggle-form-btn.visible {
            display: inline-block;
        }

        .toggle-form-btn:hover {
            background: var(--secondary);
            color: white;
        }

        .hero {
            background-image: url('landscapebg.png');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 6rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            z-index: 2;
            position: relative;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease-out;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .food-gallery {
            position: relative;
            overflow: hidden;
            max-width: 1200px;
            margin: 2rem auto;
            user-select: none;
            cursor: grab;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
        }

        .gallery-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .gallery-item {
            flex: 0 0 300px;
            margin: 0 15px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: white;
        }

        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.08);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-item-content {
            padding: 1.5rem;
            text-align: left;
        }

        .gallery-item-content h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .gallery-item-content p {
            font-size: 0.95rem;
            color: #666;
            line-height: 1.4;
        }

        .section-title {
            text-align: center;
            margin: 3rem 0;
            font-size: 2.5rem;
            color: var(--dark);
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary);
            margin: 10px auto;
            border-radius: 2px;
        }

        .menu-categories {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .category-btn {
            background: white;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-btn.active,
        .category-btn:hover {
            background: var(--primary);
            color: white;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .menu-item {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s ease forwards;
        }

        .menu-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .menu-item-content {
            padding: 1.5rem;
        }

        .menu-item h3 {
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
        }

        .menu-item p {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .menu-item-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .add-to-cart {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .add-to-cart:hover {
            background: var(--secondary);
        }

        .generate-food-section {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: none;
            position: relative;
        }

        .generate-food-section.active {
            display: block;
        }

        .form-loading {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .form-loading.active {
            display: flex;
        }

        .form-loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .generate-food-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .generate-food-form label {
            font-weight: 600;
            color: var(--dark);
        }

        .generate-food-form input,
        .generate-food-form textarea,
        .generate-food-form select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .generate-food-form input:invalid,
        .generate-food-form textarea:invalid,
        .generate-food-form select:invalid {
            border-color: var(--error);
        }

        .generate-food-form .error-message {
            color: var(--error);
            font-size: 0.9rem;
            margin-top: 0.2rem;
            display: none;
        }

        .generate-food-form input:invalid+.error-message,
        .generate-food-form textarea:invalid+.error-message {
            display: block;
        }

        .generate-food-form textarea {
            height: 100px;
            resize: vertical;
        }

        .generate-food-form button {
            background: var(--primary);
            color: white;
            padding: 0.8rem;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .generate-food-form button:hover {
            background: var(--secondary);
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 100%;
            max-width: 400px;
            height: 100%;
            background: white;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.active {
            right: 0;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .close-cart {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .cart-items {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
            transition: transform 0.3s ease;
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .cart-item-price {
            color: var(--primary);
            font-weight: 600;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .quantity-btn:hover {
            background: var(--primary);
            color: white;
        }

        .cart-footer {
            padding: 1.5rem;
            border-top: 1px solid #eee;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .cart-total.animate {
            color: var(--success);
            animation: pulse 0.5s ease;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .checkout-btn {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .checkout-btn:hover {
            background: var(--secondary);
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--success);
            color: white;
            padding: 1rem 2rem;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 2000;
            opacity: 0;
            transform: translateY(100px);
            transition: all 0.3s ease;
        }

        .toast.error {
            background: var(--error);
        }

        .toast.active {
            opacity: 1;
            transform: translateY(0);
        }

        .about {
            background: white;
            padding: 5rem 2rem;
            margin-top: 4rem;
        }

        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .about-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }

        .about-content p {
            line-height: 1.6;
            margin-bottom: 1.5rem;
            color: #666;
        }

        .contact {
            padding: 5rem 2rem;
            background: #f8f9fa;
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 1.2rem;
        }

        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        footer {
            background: var(--dark);
            color: white;
            padding: 3rem 2rem;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-column h3:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 0.8rem;
        }

        .footer-column a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column a:hover {
            color: white;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
        }

        @media (max-width: 992px) {

            .about-container,
            .contact-container {
                grid-template-columns: 1fr;
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .food-gallery {
                max-width: 100%;
            }

            .gallery-item {
                flex: 0 0 250px;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-wrap: wrap;
            }

            nav {
                width: 100%;
                margin-top: 1rem;
                display: none;
            }

            nav.active {
                display: block;
            }

            nav ul {
                flex-direction: column;
                gap: 0.5rem;
            }

            .mobile-menu {
                display: block;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .footer-container {
                grid-template-columns: 1fr;
            }

            .cart-sidebar {
                max-width: 100%;
            }

            .gallery-item {
                flex: 0 0 200px;
            }
        }

        @media (max-width: 576px) {
            .menu-container {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 4rem 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .menu-categories {
                flex-direction: column;
                align-items: center;
            }

            .gallery-item {
                flex: 0 0 150px;
            }

            .toast {
                width: calc(100% - 40px);
                left: 20px;
                right: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Loading Spinner -->
    <div id="loading-spinner">
        <div class="spinner-logo"></div>
        <div class="loading-text">Loading<span class="loading-dots"></span></div>
    </div>

    <!-- Cart Sidebar -->
    <div class="overlay"></div>
    <div class="cart-sidebar">
        <div class="cart-header">
            <h2>Your Cart</h2>
            <button class="close-cart"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items">
            <!-- Cart items will be added here dynamically -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cart-total-price">₱0.00</span>
            </div>
            <button class="checkout-btn">Proceed to Checkout</button>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="QuickSeanLogo.png" alt="QuickSeanLogo">
                <span>QuickSean</span>
            </div>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="Menu.php">Menu</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="Contact.php">Contact</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <button class="toggle-form-btn">Add Menu Item</button>
                <div class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section with Swiping Gallery -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Delicious Fast Food Made Fresh Daily</h1>
        </div>
        <div class="food-gallery">
            <div class="gallery-track">
                <!-- Gallery items will be added here dynamically -->
            </div>
        </div>
    </section>

    <!-- Generate Food Section -->
    <section class="generate-food-section" id="generate-food-section">
        <h2 class="section-title">Add New Menu Item</h2>
        <div class="form-loading">
            <div class="form-loading-spinner"></div>
        </div>
        <form class="generate-food-form" id="generateFoodForm">
            <div class="form-group">
                <label for="foodName">Food Name</label>
                <input type="text" id="foodName" required minlength="3" maxlength="50">
                <span class="error-message">Name must be 3-50 characters</span>
            </div>
            <div class="form-group">
                <label for="foodDescription">Description</label>
                <textarea id="foodDescription" required minlength="10" maxlength="200"></textarea>
                <span class="error-message">Description must be 10-200 characters</span>
            </div>
            <div class="form-group">
                <label for="foodPrice">Price (₱)</label>
                <input type="number" id="foodPrice" step="0.01" min="10" max="10000" required>
                <span class="error-message">Price must be between ₱10 and ₱10,000</span>
            </div>
            <div class="form-group">
                <label for="foodCategory">Category</label>
                <select id="foodCategory" required>
                    <option value="burgers">Burgers</option>
                    <option value="sides">Sides</option>
                    <option value="drinks">Drinks</option>
                    <option value="desserts">Desserts</option>
                </select>
            </div>
            <div class="form-group">
                <label for="foodImage">Image URL</label>
                <input type="url" id="foodImage" required pattern="https?://.+">
                <span class="error-message">Please enter a valid URL</span>
            </div>
            <button type="submit">Generate Food Item</button>
        </form>
    </section>

    <!-- Menu Section -->
    <section class="menu" id="menu">
        <h2 class="section-title">Our Menu</h2>
        <div class="menu-categories">
            <button class="category-btn active" data-category="all">All</button>
            <button class="category-btn" data-category="burgers">Burgers</button>
            <button class="category-btn" data-category="sides">Sides</button>
            <button class="category-btn" data-category="drinks">Drinks</button>
            <button class="category-btn" data-category="desserts">Desserts</button>
        </div>
        <div class="menu-container">
            <!-- Menu items will be loaded here -->
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container" style="text-align: center;">
            <div class="footer-column" style="display: inline-block; vertical-align: top; margin: 0 1rem; text-align: left;">
                <h3>QuickSean</h3>
                <p>Delicious fast food made with love and the finest ingredients. Serving satisfaction since 2025.</p>
                <div class="social-icons" style="justify-content: center;">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-column" style="display: inline-block; vertical-align: top; margin: 0 1rem; text-align: left;">
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2025 QuickSean. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Currency formatter for Philippine Peso
        const pesoFormatter = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
            minimumFractionDigits: 2
        });

        // Menu items from database - ensure IDs are properly passed
        let menuItems = <?php echo json_encode($menuItems); ?>;

        // Make sure menuItems have proper IDs and price is numeric
        menuItems = menuItems.map(item => {
            return {
                ...item,
                id: parseInt(item.id) || Date.now() + Math.random(),
                price: parseFloat(item.price) || 0
            };
        });

        // Initialize cart and admin status
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let isAdmin = localStorage.getItem('isAdmin') === 'true';
        const cartIcon = document.querySelector('.cart-icon');
        const cartCount = document.querySelector('.cart-count');
        const cartSidebar = document.querySelector('.cart-sidebar');
        const closeCart = document.querySelector('.close-cart');
        const overlay = document.querySelector('.overlay');
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartTotalPrice = document.querySelector('#cart-total-price');
        const toggleFormBtn = document.querySelector('.toggle-form-btn');
        const generateFoodSection = document.querySelector('#generate-food-section');
        const generateFoodForm = document.getElementById('generateFoodForm');
        const formLoading = document.querySelector('.form-loading');

        // Admin Authentication
        function checkAdmin() {
            if (!isAdmin) {
                const password = prompt('Enter admin password:');
                if (password === 'admin123') { // In production, use proper authentication
                    isAdmin = true;
                    localStorage.setItem('isAdmin', 'true');
                    toggleFormBtn.classList.add('visible');
                    showToast('Admin access granted', 'success');
                } else {
                    showToast('Invalid password', 'error');
                }
            }
        }

        // Toast Notification
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('active');
                setTimeout(() => {
                    toast.classList.remove('active');
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 3000);
            }, 100);
        }

        // Loading Spinner
        window.addEventListener('load', function() {
            const loadingSpinner = document.getElementById('loading-spinner');
            setTimeout(() => {
                loadingSpinner.style.opacity = '0';
                loadingSpinner.style.visibility = 'hidden';
            }, 1500);

            // Check admin status on load
            if (isAdmin) {
                toggleFormBtn.classList.add('visible');
            }
        });

        // Mobile Menu Toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const nav = document.querySelector('nav');

        mobileMenu.addEventListener('click', function() {
            nav.classList.toggle('active');
        });

        // Toggle Generate Food Form
        toggleFormBtn.addEventListener('click', function() {
            checkAdmin();
            if (isAdmin) {
                generateFoodSection.classList.toggle('active');
                this.textContent = generateFoodSection.classList.contains('active') ? 'Hide Form' : 'Add Menu Item';
            }
        });

        // Real-time Form Validation
        function setupFormValidation() {
            const inputs = generateFoodForm.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.validity.valid) {
                        this.style.borderColor = '#ddd';
                        this.nextElementSibling.style.display = 'none';
                    } else {
                        this.style.borderColor = 'var(--error)';
                        this.nextElementSibling.style.display = 'block';
                    }
                });
            });
        }

        // Smooth Scrolling for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });

                    if (nav.classList.contains('active')) {
                        nav.classList.remove('active');
                    }
                }
            });
        });

        // Enhanced Swiping Gallery
        function setupGallery() {
            const galleryTrack = document.querySelector('.gallery-track');
            const galleryItems = menuItems.slice(0, 6);
            galleryTrack.innerHTML = '';

            galleryItems.forEach(item => {
                const galleryItem = document.createElement('div');
                galleryItem.classList.add('gallery-item');
                galleryItem.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <div class="gallery-item-content">
                            <h3>${item.name}</h3>
                            <p>${item.description}</p>
                            <div class="menu-item-price">
                                <span class="price">${pesoFormatter.format(item.price)}</span>
                                <button class="add-to-cart" data-id="${item.id}">Add to Cart</button>
                            </div>
                        </div>
                    `;
                galleryTrack.appendChild(galleryItem);
            });

            let isDragging = false;
            let startPos = 0;
            let currentTranslate = 0;
            let prevTranslate = 0;
            let animationID;

            galleryTrack.addEventListener('mousedown', startDragging);
            galleryTrack.addEventListener('touchstart', startDragging);
            galleryTrack.addEventListener('mouseup', stopDragging);
            galleryTrack.addEventListener('touchend', stopDragging);
            galleryTrack.addEventListener('mousemove', drag);
            galleryTrack.addEventListener('touchmove', drag);
            galleryTrack.addEventListener('mouseleave', stopDragging);

            function startDragging(e) {
                isDragging = true;
                startPos = getPositionX(e);
                galleryTrack.style.cursor = 'grabbing';
                animationID = requestAnimationFrame(animation);
            }

            function stopDragging() {
                isDragging = false;
                prevTranslate = currentTranslate;
                galleryTrack.style.cursor = 'grab';
                cancelAnimationFrame(animationID);

                const itemWidth = galleryTrack.children[0].offsetWidth + 30;
                const snapPosition = Math.round(currentTranslate / itemWidth) * itemWidth;
                currentTranslate = snapPosition;
                prevTranslate = snapPosition;
                setSliderPosition();
            }

            function drag(e) {
                if (isDragging) {
                    const currentPosition = getPositionX(e);
                    currentTranslate = prevTranslate + currentPosition - startPos;
                    setSliderPosition();
                }
            }

            function getPositionX(e) {
                return e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
            }

            function animation() {
                setSliderPosition();
                if (isDragging) requestAnimationFrame(animation);
            }

            function setSliderPosition() {
                galleryTrack.style.transform = `translateX(${currentTranslate}px)`;
            }

            galleryTrack.querySelectorAll('img').forEach(img => {
                img.addEventListener('dragstart', e => e.preventDefault());
            });

            galleryTrack.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    confirmAddToCart(itemId);
                });
            });
        }

        // Display menu items
        function displayMenuItems(category = 'all') {
            const menuContainer = document.querySelector('.menu-container');
            menuContainer.innerHTML = '';

            const filteredItems = category === 'all' ?
                menuItems :
                menuItems.filter(item => item.category === category);

            filteredItems.forEach((item, index) => {
                const menuItem = document.createElement('div');
                menuItem.classList.add('menu-item');
                menuItem.style.animationDelay = `${index * 0.1}s`;

                menuItem.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <div class="menu-item-content">
                            <h3>${item.name}</h3>
                            <p>${item.description}</p>
                            <div class="menu-item-price">
                                <span class="price">${pesoFormatter.format(item.price)}</span>
                                <button class="add-to-cart" data-id="${item.id}">Add to Cart</button>
                            </div>
                        </div>
                    `;

                menuContainer.appendChild(menuItem);
            });

            // Re-attach event listeners after DOM update
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    confirmAddToCart(itemId);
                });
            });
        }

        // Generate new food item
        generateFoodForm?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const foodName = document.getElementById('foodName').value;
            const foodDescription = document.getElementById('foodDescription').value;
            const foodPrice = parseFloat(document.getElementById('foodPrice').value);
            const foodCategory = document.getElementById('foodCategory').value;
            const foodImage = document.getElementById('foodImage').value;

            // Validation
            if (foodName.length < 3) {
                showToast('Food name must be 3-50 characters', 'error');
                return;
            }
            if (foodDescription.length < 10) {
                showToast('Description must be 10-200 characters', 'error');
                return;
            }
            if (foodPrice < 10 || foodPrice > 10000) {
                showToast('Price must be between ₱10 and ₱10,000', 'error');
                return;
            }
            if (!foodImage.match(/^https?:\/\/.+/)) {
                showToast('Please enter a valid URL', 'error');
                return;
            }

            formLoading.classList.add('active');

            // Send data to server to add to database
            try {
                const response = await fetch('add_menu_item.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name: foodName,
                        description: foodDescription,
                        price: foodPrice,
                        category: foodCategory,
                        image: foodImage
                    })
                });

                const result = await response.json();

                if (result.success) {
                    const newItem = {
                        id: result.id,
                        name: foodName,
                        description: foodDescription,
                        price: foodPrice,
                        category: foodCategory,
                        image: foodImage
                    };

                    menuItems.push(newItem);
                    displayMenuItems();
                    setupGallery();

                    formLoading.classList.remove('active');
                    showToast('New food item added successfully!', 'success');
                    this.reset();
                    generateFoodSection.classList.remove('active');
                    toggleFormBtn.textContent = 'Add Menu Item';
                } else {
                    formLoading.classList.remove('active');
                    showToast('Failed to add food item', 'error');
                }
            } catch (error) {
                formLoading.classList.remove('active');
                showToast('Error adding food item', 'error');
            }
        });

        // Category filtering
        document.querySelectorAll('.category-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                const category = this.getAttribute('data-category');
                displayMenuItems(category);
            });
        });

        // Cart functionality - FIXED
        function confirmAddToCart(itemId) {
            const item = menuItems.find(i => i.id === itemId);
            if (item) {
                if (confirm(`Add ${item.name} (${pesoFormatter.format(item.price)}) to cart?`)) {
                    addToCart(itemId);
                }
            } else {
                showToast('Item not found!', 'error');
            }
        }

        function addToCart(itemId) {
            const item = menuItems.find(i => i.id === itemId);

            if (!item) {
                showToast('Item not found!', 'error');
                return;
            }

            const existingItem = cart.find(i => i.id === itemId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: item.id,
                    name: item.name,
                    price: item.price,
                    image: item.image,
                    quantity: 1
                });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCart();

            // Find all buttons with this item ID
            const buttons = document.querySelectorAll(`.add-to-cart[data-id="${itemId}"]`);
            buttons.forEach(button => {
                const originalText = button.textContent;
                button.textContent = 'Added!';
                button.style.background = 'var(--success)';
                button.disabled = true;

                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = 'var(--primary)';
                    button.disabled = false;
                }, 1500);
            });

            showToast(`${item.name} added to cart!`, 'success');
        }

        function updateCart() {
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;

            cartItemsContainer.innerHTML = '';

            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<p style="text-align: center; color: #666; padding: 2rem;">Your cart is empty</p>';
                cartTotalPrice.textContent = pesoFormatter.format(0);
                return;
            }

            let totalPrice = 0;

            cart.forEach(item => {
                const itemTotal = parseFloat(item.price) * item.quantity;
                totalPrice += itemTotal;

                const cartItem = document.createElement('div');
                cartItem.classList.add('cart-item');
                cartItem.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-details">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">${pesoFormatter.format(parseFloat(item.price))} each</div>
                            <div class="cart-item-controls">
                                <button class="quantity-btn minus" data-id="${item.id}">-</button>
                                <input type="number" class="quantity-input" data-id="${item.id}" value="${item.quantity}" min="1" max="99">
                                <button class="quantity-btn plus" data-id="${item.id}">+</button>
                                <button class="remove-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                            </div>
                            <div style="margin-top: 5px; font-weight: 600; color: var(--dark);">
                                Subtotal: ${pesoFormatter.format(itemTotal)}
                            </div>
                        </div>
                    `;

                cartItemsContainer.appendChild(cartItem);
            });

            cartTotalPrice.textContent = pesoFormatter.format(totalPrice);
            cartTotalPrice.parentElement.classList.add('animate');
            setTimeout(() => {
                cartTotalPrice.parentElement.classList.remove('animate');
            }, 500);

            document.querySelectorAll('.minus').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    decreaseQuantity(itemId);
                });
            });

            document.querySelectorAll('.plus').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    increaseQuantity(itemId);
                });
            });

            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    const value = parseInt(this.value);
                    if (value >= 1 && value <= 99) {
                        updateQuantity(itemId, value);
                    } else {
                        this.value = cart.find(i => i.id === itemId).quantity;
                        showToast('Quantity must be between 1 and 99', 'error');
                    }
                });
            });

            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    removeFromCart(itemId);
                });
            });
        }

        function updateQuantity(itemId, quantity) {
            const item = cart.find(i => i.id === itemId);
            if (item) {
                item.quantity = quantity;
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
                showToast('Quantity updated!', 'success');
            }
        }

        function increaseQuantity(itemId) {
            const item = cart.find(i => i.id === itemId);
            if (item && item.quantity < 99) {
                item.quantity += 1;
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
            } else {
                showToast('Maximum quantity is 99', 'error');
            }
        }

        function decreaseQuantity(itemId) {
            const item = cart.find(i => i.id === itemId);
            if (item) {
                if (item.quantity > 1) {
                    item.quantity -= 1;
                    localStorage.setItem('cart', JSON.stringify(cart));
                    updateCart();
                } else {
                    removeFromCart(itemId);
                }
            }
        }

        function removeFromCart(itemId) {
            if (confirm('Remove this item from cart?')) {
                cart = cart.filter(i => i.id !== itemId);
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
                showToast('Item removed from cart', 'success');
            }
        }

        // Cart sidebar toggle
        cartIcon.addEventListener('click', function() {
            cartSidebar.classList.add('active');
            overlay.classList.add('active');
        });

        closeCart.addEventListener('click', function() {
            cartSidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        overlay.addEventListener('click', function() {
            cartSidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Checkout button
        document.querySelector('.checkout-btn').addEventListener('click', function() {
            if (cart.length === 0) {
                showToast('Your cart is empty!', 'error');
                return;
            }

            const totalAmount = cart.reduce((total, item) => total + (parseFloat(item.price) * item.quantity), 0);

            if (confirm(`Proceed to checkout? Total: ${pesoFormatter.format(totalAmount)}`)) {
                showToast('Thank you for your order! Your food will be ready soon.', 'success');
                cart = [];
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
                cartSidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Initialize the page
        setupGallery();
        displayMenuItems();
        updateCart();
        setupFormValidation();
    </script>
</body>

</html>

<?php
// Close the database connection
closeConnection();
?>