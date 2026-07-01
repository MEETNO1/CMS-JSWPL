<?php
$meta_title = 'Plastic Moulded Items';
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
            Plastic Moulded Items
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Plastic Moulded Items</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Plastic moulded items are products made by shaping melted plastic into a specific form using a mould. After cooling, the plastic hardens and takes the shape of the mould.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                This process allows the production of strong, lightweight, and precise plastic parts.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                Plastic moulded items are widely used in automotive parts, electronics, household products, and industrial components.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/plastic-1.png" data-lightbox="plastic-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/plastic-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/plastic-2.png" data-lightbox="plastic-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/plastic-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/plastic-3.png" data-lightbox="plastic-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/plastic-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/plastic-4.png" data-lightbox="plastic-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/plastic-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>