<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ReMarket - Second-Hand Marketplace</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        header {
            background: #17365d;
            color: white;
            padding: 18px 7%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 29px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffc107;
        }

        .hero {
            background: linear-gradient(135deg, #17365d, #2874a6);
            color: white;
            text-align: center;
            padding: 85px 20px;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .search-box {
            margin: 25px auto 0;
            max-width: 700px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box input,
        .search-box select {
            padding: 16px;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            flex: 1;
            min-width: 180px;
            outline: none;
        }

        .search-box input:focus,
        .search-box select:focus {
            box-shadow: 0 0 0 3px rgba(255,193,7,0.5);
        }

        .section {
            padding: 50px 7%;
        }

        .section h2 {
            text-align: center;
            color: #17365d;
            font-size: 27px;
            margin-bottom: 30px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 22px;
        }

        .category {
            background: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.07);
            cursor: pointer;
            font-weight: bold;
            font-size: 17px;
            transition: 0.3s;
            border: 1px solid #eee;
        }

        .category:hover {
            background: #e8f0fe;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.12);
        }

        .category-icon {
            display: block;
            font-size: 40px;
            margin-bottom: 12px;
        }

        #searchResults {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .listing-card {
            background: white;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            transition: 0.3s;
            overflow: hidden;
        }

        .listing-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 7px 18px rgba(0,0,0,0.13);
        }

        .listing-card h3 {
            color: #17365d;
            font-size: 20px;
        }

        .listing-card p {
            color: #555;
            line-height: 1.5;
        }

        .search-product-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 9px;
            margin-bottom: 12px;
        }

        .search-no-image {
            width: 100%;
            height: 210px;
            background: #eeeeee;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #666;
            border-radius: 9px;
            margin-bottom: 12px;
        }

        .listing-card a {
            display: inline-block;
            margin-top: 12px;
            background: #17365d;
            color: white;
            padding: 11px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .listing-card a:hover {
            background: #2874a6;
        }

        footer {
            background: #17365d;
            color: white;
            text-align: center;
            padding: 30px 20px;
            margin-top: 40px;
        }

        footer h3 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        footer p {
            color: #e0e6ed;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 15px;
            }

            .hero {
                padding: 55px 15px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero p {
                font-size: 15px;
            }

            .search-box {
                flex-direction: column;
            }

            .search-box input,
            .search-box select {
                width: 100%;
            }

            .section {
                padding: 35px 5%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="navbar">

        <div class="logo">ReMarket</div>

        <nav>
            <a href="index.php">Home</a>

            <a href="listings/read.php">Browse Products</a>

            <?php if ($isLoggedIn): ?>

                <a href="dashboard.php">Dashboard</a>
                <a href="messages/read.php">Messages</a>
                <a href="profile.php">My Profile</a>

            <?php else: ?>

                <a href="login.php">Login</a>
                <a href="register.php">Register</a>

            <?php endif; ?>
        </nav>

    </div>
</header>

<section class="hero">

    <h1>Find Second-Hand Products</h1>

    <p>
        Buy and sell quality second-hand products at affordable prices.
    </p>

    <div class="search-box">

        <input
            type="text"
            id="searchInput"
            placeholder="Search products..."
        >

        <select id="categoryFilter">
            <option value="">All Categories</option>
            <option value="Electronics">Electronics</option>
            <option value="Furniture">Furniture</option>
            <option value="Clothing">Clothing</option>
            <option value="Books">Books</option>
            <option value="Other">Other</option>
        </select>

    </div>

</section>

<section class="section">

    <h2>Browse Categories</h2>

    <div class="categories">

        <div class="category" data-category="Electronics">
            <span class="category-icon">💻</span>
            Electronics
        </div>

        <div class="category" data-category="Furniture">
            <span class="category-icon">🪑</span>
            Furniture
        </div>

        <div class="category" data-category="Clothing">
            <span class="category-icon">👕</span>
            Clothing
        </div>

        <div class="category" data-category="Books">
            <span class="category-icon">📚</span>
            Books
        </div>

    </div>

</section>

<section class="section">

    <h2>Available Products</h2>

    <div id="searchResults" data-api="api/search.php">
        <p>Loading available products...</p>
    </div>

</section>

<footer>

    <h3>ReMarket</h3>

    <p>Your trusted second-hand marketplace.</p>

    <p>&copy; 2026 ReMarket. All Rights Reserved.</p>

</footer>

<script src="js/search.js"></script>

<script>
    document.querySelectorAll(".category").forEach(function(category) {

        category.addEventListener("click", function() {

            document.getElementById("categoryFilter").value =
                this.dataset.category;

            document.getElementById("categoryFilter")
                .dispatchEvent(new Event("change"));

        });

    });
</script>

</body>
</html>