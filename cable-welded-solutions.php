<?php
$meta_title = 'Cable Welded Solutions';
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
            Cable Welded Solutions
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Cable Welded Solutions</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Cable welded solutions are cable assemblies where wires or cables are permanently joined using a welding process. This creates strong, reliable, and low-resistance electrical connections.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                Welding improves durability, conductivity, and mechanical strength, making the connection more secure than normal joining methods.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                These solutions are commonly used in automotive systems, battery connections, industrial equipment, and electrical assemblies.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/cable-welded-1.png" data-lightbox="cable-welded-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/cable-welded-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/cable-welded-2.png" data-lightbox="cable-welded-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/cable-welded-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/cable-welded-3.png" data-lightbox="cable-welded-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/cable-welded-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/cable-welded-4.png" data-lightbox="cable-welded-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/cable-welded-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>