<?php
$meta_title = 'Engineered Connectivity Products | J&S Wirelinks Pvt. Ltd. India';
$meta_description = 'Explore J&S Wirelinks Pvt. Ltd.’s engineered connectivity products including wire harnesses, battery cables, antennas, industrial wires, power cords, and telecom materials.';
$meta_keywords = 'wire harness assemblies, battery cables, antenna cables, industrial wires, power cords, telecom materials';

require __DIR__ . '/includes/header.php';
?>
<!-- Hero Section -->
<section class="relative h-[30vh] min-h-[240px] flex items-center">
    <div class="absolute inset-0">
        <img
            src="<?= BASE_URL ?>/assets/images/hero-slide-2.png"
            alt="J&S Wirelinks Pvt. Ltd. Products"
            class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-black/65"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-white">
        <h1 class="text-3xl md:text-4xl font-bold">
            Engineered Connectivity Products
        </h1>
    </div>
</section>

<!-- Products Content -->
<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-20">

        <!-- Product Block -->
        <div id="wire-harness" class="grid md:grid-cols-2 gap-10 items-center">

            <!-- Slider -->
            <div class="slider overflow-hidden rounded-lg">
                <div class="slides flex transition-transform duration-700 ease-in-out">
                    <img src="assets/images/wire-harness-1.png" class="w-full flex-shrink-0">
                    <img src="assets/images/wire-harness-2.png" class="w-full flex-shrink-0">
                    <img src="assets/images/wire-harness-3.jpg" class="w-full flex-shrink-0">
                    <img src="assets/images/wire-harness-4.jpg" class="w-full flex-shrink-0">
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold mb-3">Wire Harness</h2>
                <p class="text-gray-700 leading-relaxed">
                    J&S Wirelinks Pvt. Ltd. manufactures custom wire harness assemblies designed to integrate
                    seamlessly into complex electrical and electronic systems. Each harness
                    is engineered for reliability, ease of integration, and long-term
                    performance, supporting applications where failure is not an option.
                </p>
            </div>
        </div>

        <!-- Product Block -->
        <div id="laser" class="grid md:grid-cols-2 gap-10 bg-slate-100 items-center">

            <div class="px-10">
                <h2 class="text-2xl font-bold mb-3">Laser & Ultrasonic Welding</h2>
                <p class="text-gray-700 leading-relaxed">
                    Our battery cable solutions are engineered to deliver consistent
                    electrical performance under demanding operating conditions.
                </p>
            </div>

            <!-- Slider -->
            <div class="slider overflow-hidden rounded-lg">
                <div class="slides flex transition-transform duration-700 ease-in-out">
                    <img src="assets/images/laser-1.png" class="w-full flex-shrink-0">
                    <img src="assets/images/laser-2.jpeg" class="w-full flex-shrink-0">
                    <img src="assets/images/laser-3.jpeg" class="w-full flex-shrink-0">
                    <img src="assets/images/laser-4.jpeg" class="w-full flex-shrink-0">
                </div>
            </div>

        </div>


        <!-- Product Block -->
        <div id="antenna" class="grid md:grid-cols-2 gap-10 items-center">

            <!-- Slider -->
            <div class="slider overflow-hidden rounded-lg">
                <div class="slides flex transition-transform duration-700 ease-in-out">
                    <img src="assets/images/antenna-1.jpeg" class="w-full flex-shrink-0">
                    <img src="assets/images/antenna-2.jpg" class="w-full flex-shrink-0">
                    <img src="assets/images/antenna-3.jpg" class="w-full flex-shrink-0">
                    <img src="assets/images/antenna-4.jpg" class="w-full flex-shrink-0">
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold mb-3">Antenna and Antenna Cables</h2>
                <p class="text-gray-700 leading-relaxed">
                    J&S Wirelinks Pvt. Ltd. provides precision-engineered antenna and antenna cable solutions
                    supporting reliable signal transmission.
                </p>
            </div>

        </div>


        <!-- Product Block -->
        <div id="wire-cables" class="grid md:grid-cols-2 bg-slate-100 gap-10 items-center">

            <div class="px-10">
                <h2 class="text-2xl font-bold mb-3">Wires and Cables</h2>
                <p class="text-gray-700 leading-relaxed">
                    We manufacture a wide range of industrial wires and cables engineered
                    for power, control, and electrical applications.
                </p>
            </div>

            <!-- Slider -->
            <div class="slider overflow-hidden rounded-lg">
                <div class="slides flex transition-transform duration-700 ease-in-out">
                    <img src="assets/images/cables-1.png" class="w-full flex-shrink-0">
                    <img src="assets/images/cables-2.png" class="w-full flex-shrink-0">
                    <img src="assets/images/cables-3.png" class="w-full flex-shrink-0">
                    <img src="assets/images/cables-4.png" class="w-full flex-shrink-0">
                </div>
            </div>

        </div>

    </div>
</section>
<script>
window.addEventListener("load", function () {
    if (window.location.hash) {
        const el = document.querySelector(window.location.hash);
        if (el) {
            setTimeout(() => {
                el.scrollIntoView({ behavior: "smooth", block: "start" });
            }, 100);
        }
    }
});
document.querySelectorAll('.slider').forEach((slider) => {

    const slides = slider.querySelector('.slides');
    const totalSlides = slides.children.length;

    let index = 0;

    setInterval(() => {
        index++;
        if (index >= totalSlides) {
            index = 0;
        }
        slides.style.transform = `translateX(-${index * 100}%)`;
    }, 3000);

});
</script>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>
