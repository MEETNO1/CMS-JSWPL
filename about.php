<?php
$meta_title = 'About J&S Wirelinks Pvt. Ltd. | Engineering-Driven Connectivity Manufacturer';
$meta_description = 'Learn about J&S Wirelinks Pvt. Ltd., an engineering-led manufacturer built on disciplined processes, quality systems, and reliable connectivity solutions.';
?>
<!-- Header / Navbar -->
<?php include __DIR__ . '/includes/header.php'; ?>
<!-- Hero Section -->
<section class="relative h-[30vh] min-h-[450px] flex items-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img
            src="<?= BASE_URL ?>/assets/images/hero-slide-1.png"
            alt="J&S Wirelinks Manufacturing"
            class="w-full h-full object-cover" />
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">
            About Us
        </h1>

    </div>
</section>

<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-16">

        <!-- Top Content (Text Left, Image Right) -->
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <div>
                <p class="text-slate-600 leading-relaxed mb-4">
                    J&S Wirelinks is an ISO 9001:2015, IS:1293:2019, IS:694:2010, ISO 14001:2015, ISO 45001:2018,
                    Maruti Suzuki Green Certified, and ZED Certified company. Established in 1998 by
                    <span class="font-semibold text-slate-800">Mr. Sudhir Srivastava</span>.
                </p>

                <p class="text-slate-600 leading-relaxed mb-4">
                    With cutting-edge technology and skilled craftsmanship, J&S Wirelinks delivers reliable,
                    high-quality solutions exceeding modern industry standards.
                </p>

                <p class="text-slate-600 leading-relaxed">
                    We aim to be a trusted supplier by providing innovative, efficient, and durable products.
                </p>

                <!-- Quote -->
                <div class="mt-6 border-l-4 border-orange-500 pl-4">
                    <p class="text-slate-700 italic">
                        "We aim to deliver technically superior and commercially viable products that exceed expectations."
                    </p>
                </div>
            </div>

            <div>
                <img src="assets/images/about-2.webp"
                     alt="About Company"
                     class="rounded-xl shadow-lg w-full h-full object-cover">
            </div>
        </div>

        <!-- Vision (Image Left, Text Right) -->
        <div class="grid md:grid-cols-2 gap-10 items-center rounded-xl overflow-hidden bg-gray-100">
            <div class="order-2 md:order-1">
                <img src="assets/images/about-3.webp"
                     alt="Vision"
                     class="rounded-xl shadow-lg w-full h-full object-cover">
            </div>

            <div class="order-1 md:order-2">
                <h3 class="text-xl font-semibold text-orange-600 mb-2">
                    Vision
                </h3>

                <p class="text-slate-600 leading-relaxed">
                    Continuous upgradation of technology, implementation of effective quality systems,
                    and ensuring employee growth in harmony with long-term company success.
                </p>
            </div>
        </div>

        <!-- Mission (Text Left, Image Right) -->
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h3 class="text-xl font-semibold text-orange-600 mb-2">
                    Mission
                </h3>

                <p class="text-slate-600 leading-relaxed">
                    We aim to be a reliable supplier offering technically superior and commercially viable products.
                    Through innovation and craftsmanship, we consistently exceed customer expectations.
                </p>
            </div>

            <div>
                <img src="assets/images/about-1.webp"
                     alt="Mission"
                     class="rounded-xl shadow-lg w-full h-full object-cover">
            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>