    </main>

    <!-- Footer -->
    <footer class="footer">
        <!-- Footer Top - Features -->
        <div class="footer-features">
            <div class="container">
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h4>১০০% অরিজিনাল</h4>
                            <p>সকল পণ্য সরাসরি ব্র্যান্ড থেকে</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-truck"></i>
                        <div>
                            <h4>দ্রুত ডেলিভারি</h4>
                            <p>সারা বাংলাদেশে ডেলিভারি</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-undo"></i>
                        <div>
                            <h4>সহজ রিটার্ন</h4>
                            <p>৭ দিনের মধ্যে রিটার্ন</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-headset"></i>
                        <div>
                            <h4>২৪/৭ সাপোর্ট</h4>
                            <p>যেকোনো সময় যোগাযোগ করুন</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Main -->
        <div class="footer-main">
            <div class="container">
                <div class="footer-grid">
                    <!-- About -->
                    <div class="footer-column">
                        <div class="footer-logo">
                            <span class="logo-icon"><i class="fas fa-spa"></i></span>
                            <span class="logo-text"><?php echo SITE_NAME; ?></span>
                        </div>
                        <p class="footer-about">আমরা বাংলাদেশের অন্যতম বিশ্বস্ত অনলাইন স্কিনকেয়ার শপ। আমাদের কাছে পাবেন ১০০% অরিজিনাল ও মানসম্পন্ন বিউটি প্রোডাক্ট।</p>
                        <div class="footer-social">
                            <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                            <a href="#" title="TikTok"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="footer-column">
                        <h4>ক্যাটাগরি</h4>
                        <ul>
                            <li><a href="<?php echo SITE_URL; ?>/category.php?slug=skin-care">স্কিন কেয়ার</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/category.php?slug=hair-care">হেয়ার কেয়ার</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/category.php?slug=makeup">মেকআপ</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/category.php?slug=body-care">বডি কেয়ার</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/category.php?slug=sunscreen">সানস্ক্রিন</a></li>
                        </ul>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-column">
                        <h4>দ্রুত লিংক</h4>
                        <ul>
                            <li><a href="<?php echo SITE_URL; ?>/about.php">আমাদের সম্পর্কে</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/contact.php">যোগাযোগ</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/faq.php">সাধারণ জিজ্ঞাসা</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/shipping.php">শিপিং নীতি</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/return.php">রিটার্ন পলিসি</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/privacy.php">গোপনীয়তা নীতি</a></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div class="footer-column">
                        <h4>যোগাযোগ</h4>
                        <ul class="contact-info">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo getSetting('site_address', 'ঢাকা, বাংলাদেশ'); ?></span>
                            </li>
                            <li>
                                <i class="fas fa-phone-alt"></i>
                                <a href="tel:<?php echo getSetting('site_phone'); ?>"><?php echo getSetting('site_phone', '+880 1700-000000'); ?></a>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:<?php echo getSetting('site_email'); ?>"><?php echo getSetting('site_email', 'info@golpoo.com'); ?></a>
                            </li>
                        </ul>

                        <!-- Payment Methods -->
                        <div class="payment-methods">
                            <h5>পেমেন্ট মেথড</h5>
                            <div class="payment-icons">
                                <img src="<?php echo SITE_URL; ?>/images/bkash.png" alt="bKash" title="bKash">
                                <img src="<?php echo SITE_URL; ?>/images/nagad.png" alt="Nagad" title="Nagad">
                                <img src="<?php echo SITE_URL; ?>/images/rocket.png" alt="Rocket" title="Rocket">
                                <img src="<?php echo SITE_URL; ?>/images/cod.png" alt="Cash on Delivery" title="ক্যাশ অন ডেলিভারি">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>। সর্বস্বত্ব সংরক্ষিত।</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button id="backToTop" class="back-to-top" title="উপরে যান">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- JavaScript -->
    <script src="<?php echo SITE_URL; ?>/js/main.js"></script>
</body>
</html>
