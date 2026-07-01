<?php
$meta_title = 'Rubber Moulded Items';
$meta_description = '';
$meta_keywords = '';

require __DIR__ . '/includes/header.php';
?>
<!-- Hero Section -->
<section class="relative h-[30vh] min-h-[240px] flex items-center">
    <div class="absolute inset-0">
        <img
            src="<?= BASE_URL ?>/assets/images/hero-slide-2.png"
            alt="J&S Wirelinks Pvt. Ltd. Products"
            class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/65"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-white">
        <h1 class="text-3xl md:text-4xl font-bold">
            Rubber Moulded Items
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Rubber Moulded Items</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Rubber moulded items are products made by shaping rubber into specific forms using a moulding process. After curing, the rubber becomes flexible, durable, and resistant to heat, chemicals, and wear.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                These items are commonly used in seals, gaskets, bushings, protective covers, and automotive or industrial components to provide insulation, cushioning, and protection.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/rubber-1.png" data-lightbox="rubber-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/rubber-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/rubber-2.png" data-lightbox="rubber-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/rubber-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/rubber-3.png" data-lightbox="rubber-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/rubber-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/rubber-4.png" data-lightbox="rubber-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/rubber-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>