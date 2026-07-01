<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Heading -->
    <div class="text-center mb-14">
      <span class="inline-block text-sm font-semibold tracking-wider text-[#0170C3] uppercase mb-3">
        Quality & Certifications
      </span>

      <h2 class="text-3xl lg:text-4xl font-semibold text-gray-900 mb-4">
        Quality That Drives Confidence
      </h2>

      <div class="flex justify-center mb-6">
        <div class="w-40 h-[2px] bg-gradient-to-r from-transparent via-[#0170C3] to-transparent"></div>
      </div>

      <p class="text-lg text-gray-700 max-w-3xl mx-auto leading-relaxed">
        Quality is embedded into every stage of our manufacturing process.
        Our systems, controls, and testing protocols are aligned with
        internationally recognized standards, ensuring consistency,
        compliance, and dependable field performance.
      </p>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

      <!-- Left: Quality Highlights -->
      <div class="space-y-6">

        <div class="flex items-start gap-4">
          <span class="mt-1 w-3 h-3 bg-[#0170C3] rounded-full"></span>
          <div>
            <h4 class="font-semibold text-gray-900">
              Certified Quality Management Systems
            </h4>
            <p class="text-gray-600 text-sm">
              Structured systems aligned with global standards to ensure repeatability and control.
            </p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <span class="mt-1 w-3 h-3 bg-[#0170C3] rounded-full"></span>
          <div>
            <h4 class="font-semibold text-gray-900">
              Structured Testing & Inspection Processes
            </h4>
            <p class="text-gray-600 text-sm">
              In-process and final inspections designed to validate performance and reliability.
            </p>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <span class="mt-1 w-3 h-3 bg-[#0170C3] rounded-full"></span>
          <div>
            <h4 class="font-semibold text-gray-900">
              Compliance with Customer & Industry Norms
            </h4>
            <p class="text-gray-600 text-sm">
              Adherence to regulatory, OEM, and customer-specific requirements across sectors.
            </p>
          </div>
        </div>

        <!-- CTA -->
        <div class="pt-6">
          <a href="quality"
             class="inline-flex items-center gap-2 px-7 py-3 bg-[#0170C3] text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
            View Certifications
            <span aria-hidden="true">→</span>
          </a>
        </div>

      </div>

<!-- Right: Certifications (Visual Proof) -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-8">

<?php
$certifications = [
  [
    "img"   => "assets/images/certificates/3.webp",
    "title" => "ISO 45001:2018"
  ],
  [
    "img"   => "assets/images/BIS-1.png",
    "title" => "IS 694"
  ],
  [
    "img"   => "assets/images/ic3.png",
    "title" => "MSIL Green"
  ]
];

foreach ($certifications as $cert): ?>
  
  <div class="relative overflow-hidden rounded-xl h-56 sm:h-64 md:h-72">

    <!-- Certificate Image -->
    <img
      src="<?= $cert['img'] ?>"
      alt="<?= $cert['title'] ?>"
      class="w-full h-full object-contain bg-white"
    >

    <!-- Bottom Overlay -->
    <div class="absolute bottom-0 inset-x-0 bg-black/60 px-4 py-3">
      <h4 class="text-white text-sm sm:text-base font-semibold text-center">
        <?= $cert['title'] ?>
      </h4>
    </div>

  </div>

<?php endforeach; ?>

</div>

    </div>
  </div>
</section>
