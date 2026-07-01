<?php
$meta_title = 'Quality & Certifications | ISO 9001 Manufacturer – J&S Wirelinks Pvt. Ltd.';
$meta_description = 'J&S Wirelinks Pvt. Ltd. operates with ISO 9001 certified quality systems, ensuring compliance, consistency, and dependable performance.';
$meta_keywords = 'jswpl quality, iso 9001 manufacturer, quality systems manufacturing';

require __DIR__ . '/includes/header.php';
?>
<!-- Hero Section -->
<section class="relative h-[30vh] min-h-[240px] flex items-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img
            src="<?= BASE_URL ?>/assets/images/hero-slide-2.png"
            alt="Quality and Certifications at J&S Wirelinks Pvt. Ltd."
            class="w-full h-full object-cover" />
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/65"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-6xl mx-auto px-6 text-white">
        <h1 class="text-3xl md:text-4xl font-bold">
            Quality and Certifications
        </h1>
    </div>
</section>

<!-- Quality Content -->
<section class="bg-white py-16">
    <div class="max-w-5xl mx-auto px-6">

        <p class="text-lg text-gray-700 leading-relaxed mb-6">
            Quality at <strong>J&S Wirelinks Pvt. Ltd.</strong> is embedded into every stage of engineering
            and manufacturing. Our certified systems, structured testing protocols,
            and disciplined process controls ensure dependable performance and compliance.
        </p>

        <p class="text-lg text-gray-700 leading-relaxed mb-6">
            We operate with an <strong>ISO 9001 certified quality management system</strong>,
            ensuring consistency, traceability, and continuous improvement across all
            manufacturing activities.
        </p>

        <p class="text-lg text-gray-700 leading-relaxed">
            Through validation at defined checkpoints and accountability at every level,
            we ensure that products leaving our facility meet both customer specifications
            and real world operating demands with reliability and confidence.
        </p>

    </div>
</section>
<!-- Certifications Section -->
<section class="bg-gray-50 py-16">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Section Heading -->
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">
                Certifications & Compliance
            </h2>
            <p class="text-gray-700 max-w-2xl mx-auto">
                <!-- Our quality systems and certifications reflect our commitment to
                compliance, consistency, and engineered reliability. -->
                We are certified and recognized by trusted authorities, ensuring quality and reliability in our services.
            </p>
        </div>

        <!-- Certification Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

            <?php
            $certifications = [
                [
                    "img"   => "assets/images/certificates/1.webp",
                    "title" => "ISO 9001:2015 Certified Quality Management System"
                ],
                [
                    "img"   => "assets/images/certificates/2.webp",
                    "title" => "IATF 16949:2016"
                ],
                [
                    "img"   => "assets/images/certificates/3.webp",
                    "title" => "ISO 45001:2018 Certified Quality Management System"
                ],
                [
                    "img"   => "assets/images/certificates/4.webp",
                    "title" => "ISO 14001:2015 Certified Quality Management System"
                ],
                [
                    "img"   => "assets/images/certificates/5.webp",
                    "title" => "MSME ZED Certification"
                ],
                [
                    "img"   => "assets/images/certificates/6.webp",
                    "title" => "IS 1293"
                ],
                [
                    "img"   => "assets/images/BIS-1.png",
                    "title" => "IS 694"
                ],
                [
                    "img"   => "assets/images/ic3.png",
                    "title" => "MSIL Green"
                ],
            ];

            foreach ($certifications as $cert): ?>
                <a href="<?= $cert['img'] ?>" target="_blank"
                    class="group block bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden border border-slate-200">

                    <div class="rounded-lg bg-white p-6 flex flex-col items-center text-center">

                        <!-- Certificate Image -->
                        <div class="h-32 flex items-center justify-center mb-4">
                            <img
                                src="<?= $cert['img'] ?>"
                                alt="<?= $cert['title'] ?>"
                                class="max-h-full object-contain" />
                        </div>

                        <!-- Certificate Title -->
                        <h4 class="text-base font-semibold text-gray-900">
                            <?= $cert['title'] ?>
                        </h4>

                    </div>
                </a>
            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- Footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>