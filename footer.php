<!-- Footer -->
<?php
$footer_phone = $site_phone ?? '+91-7840084603';
$footer_email = $site_email ?? 'sales@jswpl.com';
$footer_address = $site_settings['address'] ?? 'D-37, Sector-59, Noida, Uttar Pradesh, 201307, INDIA';
$footer_products = function_exists('jswpl_products') ? jswpl_products() : [];
?>
<footer class="bg-slate-800 text-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">

        <!-- Logo & About -->
        <div class="space-y-4">
            <img src="assets/images/logo.png" alt="J&S Wirelinks Pvt. Ltd. Logo" width="150px">
            <p class="text-gray-400 text-sm">
                J&S Wirelinks Pvt. Ltd. provides high-quality industrial wiring and connectivity solutions.
                We empower businesses with reliable products and expertise.
            </p>
            <p class="text-gray-400 text-sm">
                We prioritize quality to stay competitive and deliver cost-effective products.
                Our commitment drives defect prevention and excellence across employees, suppliers, and services.
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="font-semibold text-gray-200 mb-4">Quick Links</h3>
            <ul class="space-y-2 text-gray-400 text-sm">
                <li><a href="" class="hover:text-blue-400">Home</a></li>
                <li><a href="about" class="hover:text-blue-400">About</a></li>
                <!-- <li><a href="products" class="hover:text-blue-400">Products</a></li> -->
                <li><a href="manufacturing" class="hover:text-blue-400">Manufacturing</a></li>
                <li><a href="quality" class="hover:text-blue-400">Quality</a></li>
                <li><a href="careers" class="hover:text-blue-400">Careers</a></li>
                <li><a href="contact" class="hover:text-blue-400">Contact</a></li>
            </ul>
        </div>
        <!-- Manufacturing -->
        <!-- <h3 class="font-semibold text-gray-200 mt-6 mb-4">Manufacturing</h3>
            <ul class="space-y-2 text-gray-400 text-sm">
                <li><a href="#" class="hover:text-blue-400">Wire Harness Manufacturing</a></li>
                <li><a href="#" class="hover:text-blue-400">Product Validation &amp; Improvement</a></li>
                <li><a href="#" class="hover:text-blue-400">Testing Facilities</a></li>
                <li><a href="#" class="hover:text-blue-400">Value Analysis</a></li>
            </ul>
        </div> -->
        <!-- Products -->
        <div>
            <h3 class="font-semibold text-gray-200 mb-4">Products</h3>
            <ul class="space-y-2 text-gray-400 text-sm">
                <?php foreach ($footer_products as $footer_product): ?>
                    <li><a href="<?= htmlspecialchars($footer_product['href']) ?>" class="hover:text-blue-400"><?= htmlspecialchars($footer_product['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Contact Info + Social -->
        <div>
            <h3 class="font-semibold text-gray-200 mb-4">Contact Us</h3>
            <ul class="space-y-3 text-gray-400 text-sm">
                <li class="flex items-center gap-2">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:<?= htmlspecialchars($footer_phone) ?>" class="hover:text-blue-400">
                        <?= htmlspecialchars($footer_phone) ?>
                    </a>
                </li>

                <li class="flex items-center gap-2">
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:<?= htmlspecialchars($footer_email) ?>" class="hover:text-blue-400">
                        <?= htmlspecialchars($footer_email) ?>
                    </a>
                </li>

                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-location-dot mt-1"></i>
                    <span><?= htmlspecialchars($footer_address) ?></span>
                </li>
            </ul>


            <!-- </div>
<div> -->
            <div class="w-full rounded-lg overflow-hidden shadow-md mt-6">
                <iframe
                    class="w-full border-0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q=J%26S%20Wirelinks%20Pvt.%20Ltd,%20D-37,%20D%20Block,%20Sector%2059,%20Noida,%20Uttar%20Pradesh%20201309&output=embed">
                </iframe>
            </div>
            <!-- Social Media -->
            <div class="mt-6">
                <h4 class="font-semibold text-gray-200 mb-3">Follow Us</h4>
                <div class="flex gap-4 text-lg">
                    <a href="#" class="hover:text-blue-500" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="hover:text-sky-400" aria-label="Twitter">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                    <a href="#" class="hover:text-pink-500" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="hover:text-blue-600" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-gray-700 mt-6">
        <div class="max-w-7xl mx-auto px-6 py-4 text-center text-gray-500 text-xs">
            &copy; <span id="year">2026</span> J&S Wirelinks Pvt. Ltd.. All rights reserved.
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<script>
    const year = document.getElementById('year');
    if (year) year.textContent = new Date().getFullYear();
</script>

</body>

</html>
