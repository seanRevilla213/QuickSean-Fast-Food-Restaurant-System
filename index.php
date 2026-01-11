<?php
// Include the database connection
require_once 'db_connection.php';

// Get menu items from database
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
        /* CSS Reset and Base Styles */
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
        }

        body {
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Loading Spinner */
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
        }

        .spinner {
            width: 80px;
            height: 80px;
            border: 8px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 1px;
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

        /* Header Styles */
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
            margin-left: 1rem;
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

        .auth-buttons {
            display: flex;
            gap: 1rem;
            margin-left: 1rem;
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

        /* Hero Section */
        .hero {
            background-image: url('landscapebg.png');
            background-size: cover;
            background-position: center;
            color: rgba(151, 38, 192, 0.82);
            padding: 6rem 2rem;
            text-align: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease-out;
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

        /* Featured Items Carousel */
        .featured-section {
            padding: 3rem 2rem;
            background: var(--light);
        }

        .carousel-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease;
        }

        .carousel-item {
            min-width: 33.33%;
            padding: 1rem;
            box-sizing: border-box;
        }

        .carousel-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
        }

        .carousel-item h3 {
            text-align: center;
            margin-top: 1rem;
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 1rem;
            cursor: pointer;
            z-index: 10;
        }

        .carousel-btn.prev {
            left: 0;
        }

        .carousel-btn.next {
            right: 0;
        }

        /* What's New Section */
        .whats-new {
            padding: 3rem 2rem;
            background: white;
        }

        .news-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .news-item {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .news-item h3 {
            margin-bottom: 1rem;
        }

        /* Menu Section */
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
            cursor: pointer;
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

        /* Cart Sidebar */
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

        /* Image Popup Modal */
        .image-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        .image-modal.active {
            display: flex;
        }

        .modal-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .modal-content img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 10px;
            color: white;
            font-size: 2rem;
            cursor: pointer;
        }

        /* Auth Modals */
        .auth-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 2000;
            display: none;
            width: 90%;
            max-width: 400px;
        }

        .auth-modal.active {
            display: block;
        }

        .auth-modal h2 {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .auth-form .form-group {
            margin-bottom: 1rem;
        }

        .auth-form input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .auth-form button {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 1rem;
        }

        .auth-switch {
            text-align: center;
            margin-top: 1rem;
        }

        .auth-switch a {
            color: var(--primary);
            text-decoration: none;
            cursor: pointer;
        }

        /* About Section */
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

        /* Contact Section */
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

        /* Footer */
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

        /* Responsive Design */
        @media (max-width: 992px) {

            .about-container,
            .contact-container {
                grid-template-columns: 1fr;
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .carousel-item {
                min-width: 50%;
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

            .carousel-item {
                min-width: 100%;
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
        }
    </style>
</head>

<body>
    <!-- Loading Spinner -->
    <div id="loading-spinner">
        <div class="spinner"></div>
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

    <!-- Image Popup Modal -->
    <div class="image-modal">
        <div class="modal-content">
            <span class="close-modal"><i class="fas fa-times"></i></span>
            <img id="modal-image" src="" alt="Enlarged Image">
        </div>
    </div>

    <!-- Login Modal -->
    <div id="login-modal" class="auth-modal">
        <h2>Login</h2>
        <form class="auth-form">
            <div class="form-group">
                <label for="login-email">Email</label>
                <input type="email" id="login-email" required>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <div class="auth-switch">
            Don't have an account? <a id="switch-to-register">Register</a>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="register-modal" class="auth-modal">
        <h2>Register</h2>
        <form class="auth-form">
            <div class="form-group">
                <label for="register-name">Name</label>
                <input type="text" id="register-name" required>
            </div>
            <div class="form-group">
                <label for="register-email">Email</label>
                <input type="email" id="register-email" required>
            </div>
            <div class="form-group">
                <label for="register-password">Password</label>
                <input type="password" id="register-password" required>
            </div>
            <button type="submit">Register</button>
        </form>
        <div class="auth-switch">
            Already have an account? <a id="switch-to-login">Login</a>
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
                    <li><a href="Login.php" id="Login-link">Login</a></li>
                    <li><a href="Register.php" id="Register-link">Register</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>ㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤ</h1>
            <div class="hero-buttons">
                <a href="Menu.php"><button class="cta-button">View Menu</button></a>
            </div>
        </div>
    </section>

    <!-- Featured Food Items Carousel -->
    <section class="featured-section">
        <h2 class="section-title">Featured Items</h2>
        <div class="carousel-container">
            <button class="carousel-btn prev"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-track">
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Classic Burger">
                    <h3>Classic Burger</h3>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1551782450-17144efb9c50?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Bacon Cheeseburger">
                    <h3>Bacon Cheeseburger</h3>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1526234362653-3b75a0c07438?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Veggie Delight">
                    <h3>Veggie Delight</h3>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="French Fries">
                    <h3>French Fries</h3>
                </div>
            </div>
            <button class="carousel-btn next"><i class="fas fa-chevron-right"></i></button>
        </div>
    </section>

    <!-- What's New Section -->
    <section class="whats-new">
        <h2 class="section-title">What's New</h2>
        <div class="news-container">
            <div class="news-item">
                <h3>New Spicy Burger Launch</h3>
                <p>Introducing our new spicy burger with jalapenos and hot sauce. Available now!</p>
            </div>
            <div class="news-item">
                <h3>Seasonal Milkshake Flavors</h3>
                <p>Try our limited-time pumpkin spice and peppermint shakes this fall.</p>
            </div>
            <div class="news-item">
                <h3>Delivery Partnership</h3>
                <p>We've partnered with new delivery services for faster delivery.</p>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h3>QuickSean</h3>
                <p>Delicious fast food made with love and the finest ingredients. Serving satisfaction since 2025.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="Menu.php">Menu</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="Contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Quick Contact Info</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Food Street, Cityville</li>
                    <li><i class="fas fa-phone"></i> (555) 123-4567</li>
                    <li><i class="fas fa-envelope"></i> info@burgerhub.com</li>
                    <li><i class="fas fa-clock"></i> Mon-Sun: 9AM-10PM</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 BurgerHub. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Menu Data from PHP
        const menuItems = <?php echo json_encode($menuItems); ?>;

        // Initialize variables
        let cart = [];
        const cartIcon = document.querySelector('.cart-icon');
        const cartCount = document.querySelector('.cart-count');
        const cartSidebar = document.querySelector('.cart-sidebar');
        const closeCart = document.querySelector('.close-cart');
        const overlay = document.querySelector('.overlay');
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartTotalPrice = document.querySelector('#cart-total-price');

        // Loading Spinner
        window.addEventListener('load', function() {
            const loadingSpinner = document.getElementById('loading-spinner');
            setTimeout(() => {
                loadingSpinner.style.opacity = '0';
                loadingSpinner.style.visibility = 'hidden';
            }, 1500);
        });

        // Mobile Menu Toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const nav = document.querySelector('nav');

        mobileMenu.addEventListener('click', function() {
            nav.classList.toggle('active');
        });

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

                    // Close mobile menu after clicking a link
                    if (nav.classList.contains('active')) {
                        nav.classList.remove('active');
                    }
                }
            });
        });

        // Display menu items
        function displayMenuItems(category = 'all') {
            const menuContainer = document.querySelector('.menu-container');
            menuContainer.innerHTML = '';

            const filteredItems = category === 'all' ?
                menuItems :
                menuItems.filter(item => item.category === category);

            if (filteredItems.length === 0) {
                menuContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; padding: 2rem;">No items found in this category.</p>';
                return;
            }

            filteredItems.forEach((item, index) => {
                const menuItem = document.createElement('div');
                menuItem.classList.add('menu-item');
                menuItem.style.animationDelay = `${index * 0.1}s`;

                menuItem.innerHTML = `
                    <img src="${item.image_url}" alt="${item.name}" class="menu-image">
                    <div class="menu-item-content">
                        <h3>${item.name}</h3>
                        <p>${item.description}</p>
                        <div class="menu-item-price">
                            <span class="price">₱${parseFloat(item.price).toFixed(2)}</span>
                            <button class="add-to-cart" data-id="${item.id}" 
                                    data-name="${item.name}"
                                    data-price="${item.price}"
                                    data-image="${item.image_url}">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                `;

                menuContainer.appendChild(menuItem);
            });

            // Add event listeners to Add to Cart buttons
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    addToCart(itemId);
                });
            });

            // Add event listeners to menu images for popup
            document.querySelectorAll('.menu-image').forEach(img => {
                img.addEventListener('click', function() {
                    showImagePopup(this.src);
                });
            });
        }

        // Category filtering
        document.querySelectorAll('.category-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active');
                });

                // Add active class to clicked button
                this.classList.add('active');

                // Get category and display items
                const category = this.getAttribute('data-category');
                displayMenuItems(category);
            });
        });

        // Cart functionality
        function addToCart(itemId) {
            const item = menuItems.find(i => i.id == itemId);
            const existingItem = cart.find(i => i.id == itemId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: item.id,
                    name: item.name,
                    price: parseFloat(item.price),
                    image: item.image_url,
                    quantity: 1
                });
            }

            updateCart();

            // Animation feedback
            const button = document.querySelector(`.add-to-cart[data-id="${itemId}"]`);
            const originalText = button.textContent;
            button.textContent = 'Added!';
            button.style.background = 'var(--success)';

            setTimeout(() => {
                button.textContent = originalText;
                button.style.background = 'var(--primary)';
            }, 1500);
        }

        function updateCart() {
            // Update cart count
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;

            // Update cart sidebar
            cartItemsContainer.innerHTML = '';

            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<p style="text-align: center; padding: 2rem;">Your cart is empty</p>';
                cartTotalPrice.textContent = '₱0.00';
                return;
            }

            let totalPrice = 0;

            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                totalPrice += itemTotal;

                const cartItem = document.createElement('div');
                cartItem.classList.add('cart-item');
                cartItem.innerHTML = `
                    <img src="${item.image}" alt="${item.name}">
                    <div class="cart-item-details">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">₱${item.price.toFixed(2)}</div>
                        <div class="cart-item-controls">
                            <button class="quantity-btn minus" data-id="${item.id}">-</button>
                            <span>${item.quantity}</span>
                            <button class="quantity-btn plus" data-id="${item.id}">+</button>
                            <button class="remove-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                `;

                cartItemsContainer.appendChild(cartItem);
            });

            // Update total price
            cartTotalPrice.textContent = `₱${totalPrice.toFixed(2)}`;

            // Add event listeners to cart controls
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

            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    removeFromCart(itemId);
                });
            });
        }

        function increaseQuantity(itemId) {
            const item = cart.find(i => i.id == itemId);
            if (item) {
                item.quantity += 1;
                updateCart();
            }
        }

        function decreaseQuantity(itemId) {
            const item = cart.find(i => i.id == itemId);
            if (item) {
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    removeFromCart(itemId);
                    return;
                }
                updateCart();
            }
        }

        function removeFromCart(itemId) {
            cart = cart.filter(i => i.id != itemId);
            updateCart();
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
                alert('Your cart is empty!');
                return;
            }

            // In a real application, you would submit this to your PHP backend
            alert('Thank you for your order! Your food will be ready soon.');
            cart = [];
            updateCart();
            cartSidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Image Popup Functionality
        const imageModal = document.querySelector('.image-modal');
        const modalImage = document.querySelector('#modal-image');
        const closeModal = document.querySelector('.close-modal');

        function showImagePopup(src) {
            modalImage.src = src;
            imageModal.classList.add('active');
            overlay.classList.add('active');
        }

        closeModal.addEventListener('click', function() {
            imageModal.classList.remove('active');
            overlay.classList.remove('active');
        });

        imageModal.addEventListener('click', function(e) {
            if (e.target === imageModal) {
                imageModal.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Carousel Functionality
        const carouselTrack = document.querySelector('.carousel-track');
        const carouselItems = document.querySelectorAll('.carousel-item');
        const prevBtn = document.querySelector('.carousel-btn.prev');
        const nextBtn = document.querySelector('.carousel-btn.next');
        let currentIndex = 0;
        const itemWidth = 100 / 3; // Assuming 3 items visible

        function updateCarousel() {
            carouselTrack.style.transform = `translateX(-${currentIndex * itemWidth}%)`;
        }

        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex > 0) ? currentIndex - 1 : carouselItems.length - 3;
            updateCarousel();
        });

        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex < carouselItems.length - 3) ? currentIndex + 1 : 0;
            updateCarousel();
        });

        // Auth Modals
        const loginLink = document.querySelector('#login-link');
        const registerLink = document.querySelector('#register-link');
        const loginModal = document.querySelector('#login-modal');
        const registerModal = document.querySelector('#register-modal');
        const switchToRegister = document.querySelector('#switch-to-register');
        const switchToLogin = document.querySelector('#switch-to-login');

        loginLink.addEventListener('click', function(e) {
            e.preventDefault();
            loginModal.classList.add('active');
            overlay.classList.add('active');
            if (nav.classList.contains('active')) {
                nav.classList.remove('active');
            }
        });

        registerLink.addEventListener('click', function(e) {
            e.preventDefault();
            registerModal.classList.add('active');
            overlay.classList.add('active');
            if (nav.classList.contains('active')) {
                nav.classList.remove('active');
            }
        });

        switchToRegister.addEventListener('click', function() {
            loginModal.classList.remove('active');
            registerModal.classList.add('active');
        });

        switchToLogin.addEventListener('click', function() {
            registerModal.classList.remove('active');
            loginModal.classList.add('active');
        });

        overlay.addEventListener('click', function() {
            loginModal.classList.remove('active');
            registerModal.classList.remove('active');
            imageModal.classList.remove('active');
            cartSidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Handle Login Form
        document.querySelector('#login-modal .auth-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Logged in successfully!');
            loginModal.classList.remove('active');
            overlay.classList.remove('active');
            this.reset();
        });

        // Handle Register Form
        document.querySelector('#register-modal .auth-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Registered successfully! Please login.');
            registerModal.classList.remove('active');
            loginModal.classList.add('active');
            this.reset();
        });

        // Handle Contact Form
        document.querySelector('#contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
        });

        // Initialize the page
        displayMenuItems();
    </script>
</body>

</html>

<?php
// Close database connection at the end
closeConnection();
?>