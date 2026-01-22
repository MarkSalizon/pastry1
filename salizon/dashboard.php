<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Determine the active page from URL, default is 'menu'
$page = $_GET['page'] ?? 'menu';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dough Re Mi | Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Dough Re Mi</h2>
        <nav>
            <a href="dashboard.php?page=menu" class="<?= $page === 'menu' ? 'active' : '' ?>">
                <span class="icon"></span> Our Menu
            </a>
            <a href="dashboard.php?page=orders" class="<?= $page === 'orders' ? 'active' : '' ?>">
                <span class="icon"></span> My Orders
            </a>
            <a href="dashboard.php?page=about" class="<?= $page === 'about' ? 'active' : '' ?>">
                <span class="icon"></span> About Us
            </a>
            <a href="dashboard.php?page=contact" class="<?= $page === 'contact' ? 'active' : '' ?>">
                <span class="icon"></span> Contact
            </a>
            <a href="logout.php">
                <span class="icon"></span> Logout
            </a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <?php
        switch ($page) {

            // ---------- MENU ----------
            case 'menu':
                ?>
                <div class="header">
                    <h1>Our Menu</h1>
                    <div class="user">👋 Hello, <?= htmlspecialchars($_SESSION['user']); ?></div>
                </div>

                <div class="welcome">
                    <h2>Freshly Baked Just for You 🍰</h2>
                    <p>
                        Discover our handcrafted pastries made with love,
                        premium ingredients, and a touch of Dough Re Mi magic.
                    </p>
                </div>

                <h2 class="section-title">🍩 Our Products</h2>

                <div class="products">
                    <div class="product-card">
                        <img src="img/2.jpg" alt="Vanilla Cupcake">
                        <h3>Vanilla Cupcake</h3>
                        <p>Soft vanilla sponge topped with creamy frosting.</p>
                        <span class="price">₱120</span>
                    </div>

                    <div class="product-card">
                        <img src="img/3.png" alt="Butter Croissant">
                        <h3>Butter Croissant</h3>
                        <p>Flaky, buttery, baked fresh every morning.</p>
                        <span class="price">₱95</span>
                    </div>

                    <div class="product-card">
                        <img src="img/4.jpg" alt="Chocolate Chip Cookie">
                        <h3>Chocolate Chip Cookie</h3>
                        <p>Golden baked cookie loaded with chocolate chips.</p>
                        <span class="price">₱80</span>
                    </div>

                    <div class="product-card">
                        <img src="img/5.jpg" alt="Strawberry Cheesecake">
                        <h3>Strawberry Cheesecake</h3>
                        <p>Rich cheesecake topped with fresh strawberries.</p>
                        <span class="price">₱180</span>
                    </div>
                </div>
                <?php
                break;

            // ---------- ORDERS ----------
            case 'orders':
                ?>
                <div class="header">
                    <h1>My Orders</h1>
                    <div class="user">👋 Hello, <?= htmlspecialchars($_SESSION['user']); ?></div>
                </div>

                <div class="welcome">
                    <p>You have no orders yet. Start ordering your favorite pastries! 🧁</p>
                </div>
                <?php
                break;

            // ---------- ABOUT ----------
            case 'about':
                ?>
                <div class="header">
                    <h1>About Dough Re Mi</h1>
                    <div class="user">👋 Hello, <?= htmlspecialchars($_SESSION['user']); ?></div>
                </div>

                <div class="welcome">
                    <p>
                        Dough Re Mi is a home-style bakery crafting fresh pastries
                        with love, passion, and premium ingredients. Every bite
                        brings a taste of happiness! 🥐🍰
                    </p>
                </div>
                <?php
                break;

            // ---------- CONTACT ----------
            // ---------- CONTACT ----------
case 'contact':
    ?>
    <div class="header">
        <h1>Contact Us</h1>
        <div class="user">👋 Hello, <?= htmlspecialchars($_SESSION['user']); ?></div>
    </div>

    <div class="welcome contact-welcome">
        <h2>Get in Touch 📨</h2>
        <p>
            We'd love to hear from you! Whether it's a question about our pastries,
            a custom order, or just to say hi, drop us a message below.
        </p>

        <div class="contact-info">
            <p>📧 <strong>Email:</strong> doughremi@gmail.com</p>
            <p>📞 <strong>Phone:</strong> +63 912 345 6789</p>
            <p>📍 <strong>Visit us:</strong> 123 Sweet Street, Pastryville</p>
        </div>

        <form class="contact-form" method="POST" action="contact_submit.php">
            <div class="input-group">
                <input type="text" name="name" required placeholder=" ">
                <label>Your Name</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" required placeholder=" ">
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <textarea name="message" rows="4" required placeholder=" "></textarea>
                <label>Your Message</label>
            </div>

            <button type="submit" name="send">Send Message</button>
        </form>

        <!-- Optional: Map placeholder -->
        <div class="map-placeholder">
            <p>📍 Map coming soon...</p>
        </div>
    </div>
    <?php
    break;


            default:
                echo "<p>Page not found.</p>";
        }
        ?>

    </div>
</div>

</body>
</html>
