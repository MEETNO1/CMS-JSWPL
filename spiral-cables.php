<?php
$meta_title = 'Spiral Cables';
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
            Spiral Cables
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Spiral Cables</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Spiral cables are flexible electrical cables coiled in a spiral shape that can stretch and return to their original form.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                They are used where cables need to extend and retract without tangling or damage. Spiral cables help save space, improve flexibility, and protect the wires inside.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                They are commonly used in telephones, vehicles, industrial machines, and electronic equipment.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/spiral-cable-1.png" data-lightbox="spiral-cable-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/spiral-cable-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/spiral-cable-2.png" data-lightbox="spiral-cable-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/spiral-cable-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/spiral-cable-3.png" data-lightbox="spiral-cable-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/spiral-cable-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/spiral-cable-4.png" data-lightbox="spiral-cable-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/spiral-cable-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>