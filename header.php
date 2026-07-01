<!-- ===== PASTE #1 : WPCode -> Header & Footer -> HEADER box me ye paste karo ===== -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: { extend: {
      colors: { brand: '#0f2a44', accent: '#e11d48' },
      fontFamily: { sans: ['Inter','system-ui','sans-serif'] }
    }}
  }
</script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<?php
$content_file = __DIR__ . '/../content.json';
$site_content = is_file($content_file) ? json_decode((string) file_get_contents($content_file), true) : [];
$site_settings = is_array($site_content) ? ($site_content['site'] ?? []) : [];

$meta_title = $meta_title ?? ($site_settings['title'] ?? 'J&S Wirelinks Pvt. Ltd.');
$meta_description = $meta_description ?? ($site_settings['description'] ?? 'ENGINEERING THE WIRELINK');
$site_phone = $site_settings['phone'] ?? '+91-7840084603';
$site_email = $site_settings['email'] ?? 'sales@jswpl.com';
$product_data_file = __DIR__ . '/product-data.php';
if (is_file($product_data_file)) {
    require_once $product_data_file;
    $nav_products = jswpl_products();
} else {
    $nav_products = [];
}
$base_path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if ($base_path === '' || $base_path === '.') {
    $base_path = '';
}

if (!defined('BASE_URL')) {
    define('BASE_URL', $base_path);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($meta_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($meta_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($meta_description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars(($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '')) ?>">
    <base href="<?= htmlspecialchars((BASE_URL ?: '') . '/') ?>">

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Custom Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#0f2a44',
                        accent: '#e11d48',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans text-gray-800 bg-white">
    <header class="w-full sticky top-0 z-50 shadow-sm">

        <!-- Top Row: Logo + Contact -->
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl  mx-auto px-6">
                <div class="flex items-center justify-between h-20">

                    <!-- Logo -->
                    <a href="<?= BASE_URL ?>/" class="flex items-center">
                        <img src="assets/images/logo.png" alt="J&S Wirelinks Pvt. Ltd. Logo" class="h-16 w-auto">
                    </a>

                    <!-- Contact Info + Social Icons -->
                    <div class="hidden md:flex items-center gap-6 text-sm text-gray-700">

                        <!-- Phone -->
                        <a href="tel:<?= htmlspecialchars($site_phone) ?>" class="flex items-center gap-2 hover:text-[#0170C3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 5a2 2 0 012-2h2.28a1 1 0 01.948.684l1.498 4.494a1 1 0 01-.502 1.21l-1.27.635a11.042 11.042 0 005.516 5.516l.635-1.27a1 1 0 011.21-.502l4.494 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <?= htmlspecialchars($site_phone) ?>
                        </a>

                        <span class="text-gray-300">|</span>

                        <!-- Email -->
                        <a href="mailto:<?= htmlspecialchars($site_email) ?>" class="flex items-center gap-2 hover:text-[#0170C3]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <?= htmlspecialchars($site_email) ?>
                        </a>

                        <span class="text-gray-300">|</span>

                        <!-- Social Icons -->
                        <div class="flex items-center gap-4 text-base">
                            <a href="#" class="hover:text-[#0170C3]" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="hover:text-gray-900" aria-label="Twitter / X">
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

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden" id="mobileMenuBtn">
                        <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                </div>
            </div>
        </div>

        <!-- Navigation Bar -->
        <div class="bg-[#02ABF2]">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex"> <!-- 👈 THIS IS REQUIRED -->

                    <nav class="hidden md:flex ml-auto items-center gap-10 h-14 text-sm font-medium text-white">

                        <a href="<?= BASE_URL ?>/" class="hover:text-blue-200">Home</a>

                        <a href="<?= BASE_URL ?>/about" class="hover:text-blue-200">About</a>
                        <!-- Products -->
                        <div class="relative group">
                                <button class="flex items-center gap-1 hover:text-blue-200">
                                    Products
                                    <svg class="w-4 h-4 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                            </button>
                            <div class="absolute left-0 top-full py-3 w-80 bg-white text-gray-700 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition">
                                <a href="products" class="block px-5 py-2 font-semibold text-[#0170C3] hover:bg-sky-50">
                                    All Products
                                </a>
                                <?php foreach ($nav_products as $nav_product): ?>
                                    <a href="<?= htmlspecialchars($nav_product['href']) ?>" class="block px-5 py-2 hover:bg-sky-50 hover:text-[#0170C3]">
                                        <?= htmlspecialchars($nav_product['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <a href="<?= BASE_URL ?>/manufacturing" class="hover:text-blue-200">Manufacturing</a>
                        <a href="<?= BASE_URL ?>/quality" class="hover:text-blue-200">Quality</a>
                        <a href="<?= BASE_URL ?>/careers" class="hover:text-blue-200">Careers</a>
                        <a href="<?= BASE_URL ?>/contact" class="hover:text-blue-200">Contact</a>

                    </nav>

                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
            <div class="px-6 py-4 space-y-3 text-sm font-medium text-gray-700">
                <a href="<?= BASE_URL ?>/" class="block">Home</a>
                <a href="<?= BASE_URL ?>/about" class="block">About</a>
                <a href="<?= BASE_URL ?>/products" class="block">Products</a>
                <a href="<?= BASE_URL ?>/manufacturing" class="block">Manufacturing</a>
                <a href="<?= BASE_URL ?>/quality" class="block">Quality</a>
                <a href="<?= BASE_URL ?>/careers" class="block">Careers</a>
                <a href="<?= BASE_URL ?>/contact" class="block">Contact</a>
            </div>
        </div>

    </header>

    <script>
        document.getElementById('mobileMenuBtn').addEventListener('click', () => {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
    </script>
