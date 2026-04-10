<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-top">
            Free shipping on orders over 100,000 UGX! 🎉
        </div>
        <div class="header-main">
            <a href="<?php echo SITE_URL; ?>" class="logo">Baby<span>Bliss</span></a>
            
            <form class="search-bar" action="<?php echo SITE_URL; ?>shop.php" method="GET">
                <input type="text" name="search" placeholder="Search for baby products..."
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            
            <div class="header-icons" style="display:flex; gap:20px; align-items:center;">
                <a href="<?php echo SITE_URL; ?>wishlist.php" style="text-decoration:none; color:inherit;">
                    <i class="fas fa-heart" style="font-size:24px;"></i>
                </a>

                <div class="cart-icon" onclick="window.location.href='<?php echo SITE_URL; ?>cart.php'"
                     style="position:relative; cursor:pointer;">
                    <i class="fas fa-shopping-cart" style="font-size:24px;"></i>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Badge only shown for logged-in users; JS will fill the count -->
                        <span class="cart-count" id="cartCount"
                              style="display:none; position:absolute; top:-8px; right:-8px;
                                     background:#e74c3c; color:white; border-radius:50%;
                                     width:20px; height:20px; font-size:11px; font-weight:bold;
                                     align-items:center; justify-content:center;">0</span>
                    <?php endif; ?>
                </div>

                <?php if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])): ?>
                    <a href="<?php echo SITE_URL; ?>account.php" style="text-decoration:none; color:inherit;">
                        <i class="fas fa-user" style="font-size:24px;"></i>
                    </a>
                    <a href="<?php echo SITE_URL; ?>logout.php" style="text-decoration:none; color:inherit; margin-left:12px;">
                        <i class="fas fa-sign-out-alt" style="font-size:24px;"></i>
                    </a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>admin_login.php" style="text-decoration:none; color:inherit; border:1px solid rgba(255,255,255,0.7); padding:4px 8px; border-radius:6px; font-size:13px;">
                        Admin Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <nav class="nav-menu">
            <ul class="nav-links">
                <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>shop.php">Shop</a></li>
                <li><a href="<?php echo SITE_URL; ?>categories.php">Categories</a></li>
                <li><a href="<?php echo SITE_URL; ?>new-arrivals.php">New Arrivals</a></li>
                <li><a href="<?php echo SITE_URL; ?>best-sellers.php">Best Sellers</a></li>
                <li><a href="<?php echo SITE_URL; ?>about.php">About Us</a></li>
                <li><a href="<?php echo SITE_URL; ?>contact.php">Contact</a></li>
                <li><a href="<?php echo SITE_URL; ?>faqs.php">FAQs</a></li>
            </ul>
        </nav>
    </header>
    <main>

<?php if (isset($_SESSION['user_id'])): ?>
<script>
// ── Runs on EVERY page that includes header.php ────────────────────────────
// Always reads from the database — never from localStorage
(async function initCartBadge() {
    try {
        const res  = await fetch('<?php echo SITE_URL; ?>api/get_cart_count.php');
        const data = await res.json();
        const el   = document.getElementById('cartCount');
        if (el && data.success) {
            el.textContent    = data.count;
            el.style.display  = data.count > 0 ? 'inline-flex' : 'none';
        }

        // FIX: clear any stale localStorage cart so it can never ghost the badge again
        localStorage.removeItem('cart');

    } catch (e) {
        console.error('Cart badge error:', e);
    }
})();

// Expose globally so shop.php / cart.php can refresh it after actions
window.updateCartBadge = async function() {
    try {
        const res  = await fetch('<?php echo SITE_URL; ?>api/get_cart_count.php');
        const data = await res.json();
        const el   = document.getElementById('cartCount');
        if (el && data.success) {
            el.textContent   = data.count;
            el.style.display = data.count > 0 ? 'inline-flex' : 'none';
        }
    } catch (e) {
        console.error('Cart badge refresh error:', e);
    }
};
</script>
<?php endif; ?>
