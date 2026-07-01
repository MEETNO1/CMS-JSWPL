<?php
$meta_title = 'Engineering-Led Manufacturing | J&S Wirelinks Pvt. Ltd. Capabilities';
$meta_description = 'Discover J&S Wirelinks Pvt. Ltd.’s engineering-led manufacturing approach, combining technical accountability, scalable infrastructure, and quality-driven processes.';
$meta_keywords = 'engineering led manufacturing, wire harness manufacturing, J&S Wirelinks Pvt. Ltd. manufacturing';

require __DIR__ . '/includes/header.php';
?>
<!-- Hero Section -->
<section class="relative h-[30vh] min-h-[450px] flex items-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img
            src="<?= BASE_URL ?>/assets/images/hero-slide-2.png"
            alt="Engineering-Led Manufacturing at J&S Wirelinks Pvt. Ltd."
            class="w-full h-full object-cover"
        />
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/65"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">
            Manufacturing Capabilities
        </h1>

    </div>
</section>

<!-- Manufacturing Content -->
<section class="bg-white py-16">
    <div class="max-w-5xl mx-auto px-6">

        <p class="text-lg text-gray-700 leading-relaxed mb-6">
            Our manufacturing approach is led by <strong>engineering intent</strong>,
            not just production volume. At <strong>J&amp;S Wirelinks Pvt. Ltd.</strong>,
            we translate design requirements into consistent, scalable, and compliant
            manufacturing outcomes.
        </p>

        <p class="text-lg text-gray-700 leading-relaxed mb-6">
            Through structured processes, clear technical ownership, and validation at
            every stage of production, we ensure that what is engineered performs
            exactly as intended in real world operating environments.
        </p>

        <p class="text-lg text-gray-700 leading-relaxed">
            Our focus on process discipline, traceability, and quality systems enables
            reliable manufacturing that supports <span class="font-semibold text-gray-900">
                performance, safety, and long-term operational reliability
            </span>.
        </p>

    </div>
</section>

<!-- Manufacturing Images -->
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-6">

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">

<?php for ($i = 1; $i <= 15; $i++): ?>
    <a href="<?= BASE_URL ?>/assets/images/manufacturing/manufacturing-<?= $i ?>.jpeg" data-lightbox="gallery">
        <img src="<?= BASE_URL ?>/assets/images/manufacturing/manufacturing-<?= $i ?>.jpeg"
             class="w-full h-48 object-cover rounded-lg shadow hover:shadow-lg transition">
    </a>
<?php endfor; ?>

</div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>
