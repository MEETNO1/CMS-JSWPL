<?php
$meta_title = 'Wires & Cables';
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
            Wires & Cables
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Wires & Cables</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Wires and cables are electrical conductors used to transmit electrical power or signals from one point to another.
            </p>

            <ul class="list-disc pl-5 mt-3 text-gray-700">
                <li><strong>Wire:</strong> A single electrical conductor, usually made of copper or aluminum, used for simple electrical connections.</li>
                <li><strong>Cable:</strong> A group of two or more insulated wires bundled together within a protective outer covering.</li>
            </ul>

            <p class="text-gray-700 leading-relaxed mt-3">
                They are widely used in homes, industries, electronics, and power distribution systems to ensure safe and efficient electricity flow.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/wire-cables-1.png" data-lightbox="wire-cables-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/wire-cables-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/wire-cables-2.png" data-lightbox="wire-cables-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/wire-cables-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/wire-cables-3.png" data-lightbox="wire-cables-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/wire-cables-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/wire-cables-4.png" data-lightbox="wire-cables-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/wire-cables-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>