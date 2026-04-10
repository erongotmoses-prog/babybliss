    </main>
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-section">
                <h3>About BabyBliss</h3>
                <p>Your one-stop shop for premium baby products. We provide safe, high-quality items for your little ones.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-tiktko"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo SITE_URL; ?>contact.php">Contact Us</a></li>
                    <li><a href="<?php echo SITE_URL; ?>faqs.php">FAQs</a></li>
                    <li><a href="<?php echo SITE_URL; ?>blog.php">Blog</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Customer Service</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>shipping-policy.php">Shipping Policy</a></li>
                    <li><a href="<?php echo SITE_URL; ?>return-policy.php">Return & Refund Policy</a></li>
                    <li><a href="<?php echo SITE_URL; ?>privacy-policy.php">Privacy Policy</a></li>
                    <li><a href="<?php echo SITE_URL; ?>terms.php">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-phone"></i> +256 700 123456</li>
                    <li><i class="fas fa-envelope"></i> info@babybliss.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> Kampala, Uganda</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Newsletter</h3>
                <div class="newsletter">
                    <p>Subscribe for baby care tips and exclusive offers!</p>
                    <form action="<?php echo SITE_URL; ?>subscribe.php" method="POST">
                        <input type="email" name="email" placeholder="Your email address" required>
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; <?php echo date('Y'); ?> BabyBliss. All rights reserved.</p>
            <div style="margin-top: 10px;">
                <i class="fab fa-cc-visa" style="font-size: 24px; margin: 0 5px;"></i>
                <i class="fab fa-cc-mastercard" style="font-size: 24px; margin: 0 5px;"></i>
                <i class="fab fa-cc-paypal" style="font-size: 24px; margin: 0 5px;"></i>
                <i class="fas fa-lock" style="font-size: 24px; margin: 0 5px;"></i>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo SITE_URL; ?>assets/js/main.js"></script>
</body>
</html>