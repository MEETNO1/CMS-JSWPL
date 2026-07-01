<?php
$meta_title = 'Battery Cables';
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
            Battery Cables
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Battery Cables</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Battery cables are thick electrical cables used to connect a battery to a vehicle or electrical system.
                They carry high current from the battery to the starter, engine, or other electrical components.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                These cables usually have two types:
            </p>

            <ul class="list-disc pl-5 mt-2 text-gray-700">
                <li><strong>Positive cable (+)</strong> – carries power from the battery.</li>
                <li><strong>Negative cable (–)</strong> – connects the battery to the ground or chassis.</li>
            </ul>

            <p class="text-gray-700 leading-relaxed mt-3">
                Battery cables are designed to be strong, heat-resistant, and capable of handling high electrical loads.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/battery-cables-1.png" data-lightbox="battery-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/battery-cables-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/battery-cables-2.png" data-lightbox="battery-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/battery-cables-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/battery-cables-3.png" data-lightbox="battery-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/battery-cables-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/battery-cables-4.png" data-lightbox="battery-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/battery-cables-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>