<?php
$meta_title = 'Careers at J&S Wirelinks Pvt. Ltd. | Engineering & Manufacturing Jobs';
$meta_description = 'Join J&S Wirelinks Pvt. Ltd.’s engineering-led team. Explore career opportunities in manufacturing, quality, and technical roles.';
$meta_keywords = 'careers at jswpl, manufacturing jobs, engineering jobs, quality jobs';

require __DIR__ . '/includes/header.php';
?>
<!-- Hero Section -->
<section class="relative h-[30vh] min-h-[240px] flex items-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img
            src="<?= BASE_URL ?>/assets/images/hero-slide-2.png"
            alt="Careers at J&S Wirelinks Pvt. Ltd."
            class="w-full h-full object-cover"
        />
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/65"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 text-white">
        <h1 class="text-3xl md:text-4xl font-bold">
            Careers
        </h1>
    </div>
</section>

<!-- Careers Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <!-- Left Content -->
            <div>
                <p class="text-lg text-gray-700 leading-relaxed mb-6">
                    At <strong>J&S Wirelinks Pvt. Ltd.</strong>, we believe strong systems are built by disciplined people.
                    We offer an environment where <strong>engineering rigor</strong>,
                    <strong>accountability</strong>, and <strong>quality thinking</strong>
                    define everyday work.
                </p>

                <p class="text-lg text-gray-700 leading-relaxed mb-6">
                    Our teams work closely across engineering, manufacturing, and quality functions
                    to translate intent into reliable outcomes. We value structured thinking,
                    ownership of responsibility, and continuous improvement at every level.
                </p>

                <p class="text-lg text-gray-700 leading-relaxed">
                    If you are driven by precision, process discipline, and the satisfaction of
                    building systems that perform in real world environments,
                    <span class="font-semibold text-gray-900">
                        J&S Wirelinks Pvt. Ltd. offers a place to grow and contribute.
                    </span>
                </p>
            </div>

            <!-- Right Image -->
            <div>
                <img src="assets/images/career-1.webp"
                     alt="Careers at J&S Wirelinks"
                     class="rounded-xl shadow-lg w-full h-full object-cover">
            </div>

        </div>

    </div>
</section>
<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>
