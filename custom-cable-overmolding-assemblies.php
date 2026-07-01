<?php
$meta_title = 'Custom Cable Overmolding Assemblies';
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
            Custom Cable Overmolding Assemblies
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Custom Cable Overmolding Assemblies</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Custom cable overmoulding assemblies are specially designed cable assemblies where connectors and cables are molded together with protective material (usually plastic or rubber).
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                Overmoulding provides extra strength, protection, and sealing for the cable connections. It helps protect against moisture, dust, vibration, and mechanical damage.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                These assemblies are commonly used in automotive, medical devices, industrial equipment, and electronics to ensure reliable and durable connections.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/custom-1.png" data-lightbox="custom-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/custom-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/custom-2.png" data-lightbox="custom-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/custom-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/custom-3.png" data-lightbox="custom-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/custom-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/custom-4.png" data-lightbox="custom-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/custom-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>