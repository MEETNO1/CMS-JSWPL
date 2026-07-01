<?php
$meta_title = 'Electrical & Electronic Components';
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
            Electrical & Electronic Components
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">
        <!-- Product Block -->
        <div>
            <!-- <h2 class="text-2xl font-bold mb-3">Electrical & Electronic Components</h2> -->
            <p class="text-gray-700 leading-relaxed">
                Electrical and electronic components are individual parts used in electrical circuits or electronic devices to perform specific functions like controlling, directing, or converting electricity.
            </p>

            <p class="text-gray-700 leading-relaxed mt-3">
                Examples include:
            </p>

            <ul class="list-disc pl-5 mt-2 text-gray-700">
                <li><strong>Resistors, capacitors, and inductors</strong> – control current and voltage.</li>
                <li><strong>Diodes and transistors</strong> – switch or amplify signals.</li>
                <li><strong>Relays, switches, and connectors</strong> – manage circuit connections.</li>
                <li><strong>Sensors and microchips</strong> – detect signals or process data.</li>
            </ul>

            <p class="text-gray-700 leading-relaxed mt-3">
                These components are essential in appliances, computers, vehicles, industrial machines, and consumer electronics.
            </p>
        </div>
        <!-- Image Grid -->
        <div class="grid grid-cols-2 gap-4 mt-3">
            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/electrical-1.png" data-lightbox="electrical-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/electrical-1.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/electrical-2.png" data-lightbox="electrical-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/electrical-2.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/electrical-3.png" data-lightbox="electrical-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/electrical-3.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>

            <div class="bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                <a href="<?= BASE_URL ?>/assets/images/products/electrical-4.png" data-lightbox="electrical-gallery">
                    <img src="<?= BASE_URL ?>/assets/images/products/electrical-4.png"
                        class="w-full h-full object-contain hover:scale-105 transition duration-300">
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>