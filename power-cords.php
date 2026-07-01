<?php
$meta_title = 'Power Cords';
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
            Power Cords
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Power Cords</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Power cords are electrical cables used to connect devices to a power source. They carry electricity from a wall outlet or power supply to appliances or equipment.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                A typical power cord includes insulated wires, a plug, and sometimes a connector for the device. They are designed to ensure safe and reliable power transmission.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                Power cords are commonly used for computers, household appliances, industrial machines, and electronic devices.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/power-cord-1.png" data-lightbox="power-cord-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/power-cord-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/power-cord-2.png" data-lightbox="power-cord-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/power-cord-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/power-cord-3.png" data-lightbox="power-cord-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/power-cord-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/power-cord-4.png" data-lightbox="power-cord-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/power-cord-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>