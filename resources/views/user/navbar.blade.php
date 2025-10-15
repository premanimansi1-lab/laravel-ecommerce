<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    <!-- Custom Page CSS -->
    @yield('styles')
    <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    /* Navbar Container */
    nav {
      background-color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 40px;
      box-shadow: 0 4px 5px rgba(34, 30, 30, 0.1);
    }

    /* Logo */
    nav .logo img {
      height: 100px;
      width: auto;
      object-fit: contain;
    }

    /* Menu Links */
    nav .menu {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    nav .menu a {
      color: rgb(12, 12, 12);
      text-decoration: none;
      padding: 14px 8px;
      transition: background 0.3s, color 0.3s;
      font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
      font-size: 17px;
    }

    nav .menu a:hover {
      background-color: #ddd;
      color: black;
      border-radius: 4px;
    }

    /* Sign-up & Login Button */
    .btn-signup {
      background-color: #4CAF50;
      color: white !important;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
      border-radius: 4px;
      transition: background 0.3s;
      font-size: 14px;
    }
    .btn-signup:hover {
      background-color: #45a049;
    }

    /* Cart Icon */
    .cart-link {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
    }

    .cart-link i {
      font-size: 22px;
      color: black;
      transition: color 0.3s;
    }

    .cart-link:hover i {
      color: #4CAF50;
    }

    /* Cart Badge */
    .cart-count {
      position: absolute;
      top: -8px;
      right: -10px;
      background-color: red;
      color: white;
      font-size: 12px;
      font-weight: bold;
      padding: 2px 6px;
      border-radius: 50%;
    }
    .footer {
        text-align: center;
        padding: 10px;
        background-color: #e2d9d9;
        position: fixed;
        bottom: 0;
        width: 100%;
    }

    /* Responsive for Mobile */
    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
      }
      nav .menu {
        flex-direction: column;
        width: 100%;
        gap: 10px;
      }
      nav .menu a, .btn-signup {
        width: 100%;
        text-align: left;
      }
      .cart-link {
        margin-left: auto;
      }

    }
  </style>
  
   
</head>
<body>

    

    <!-- Navbar -->
    <nav>
    <!-- Logo -->
    <a href="home.html" class="logo">
      <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </a>

    <!-- Menu Links -->
    <div class="menu">
      <a href="home.html">Home</a>
      <a href="categories.html">Categories</a>
      <a href="products.html">Products</a>
      <a href="cart.html">Cart</a>
      <a href="contact.html">Contact Us</a>

      <!-- Cart with Badge -->
      <a href="cart.html" class="cart-link">
        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
        <span class="cart-count">3</span> <!-- change number dynamically later -->
      </a>
      <!-- Sign-up & Login Buttons -->
       
      <button class="btn-signup" href="register.html">Sign-up</button>
      <button class="btn-signup">Login</button>
    </div>
  </nav>
 

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    <div class="footer">
        @2025 Ecommerce Website | All rights reserved.
    </div>
</body>
</html>
