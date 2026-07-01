      <?php
      $products = [
          [
              "name" => "Wire Harness",
              "desc" => "High-quality wire harness solutions for automotive and industrial applications.",
              "img" => "assets/images/wireharness.png"
          ],
          [
              "name" => "Battery Cables",
              "desc" => "Durable and reliable battery cables designed for safety and efficiency.",
              "img" => "assets/images/batterycables.png"
          ],
          [
              "name" => "Wires and Cables",
              "desc" => "Wide range of wires and cables for multiple sectors and purposes.",
              "img" => "assets/images/wire-and-cables.png"
          ],
          [
              "name" => "Car Antenna & Cables",
              "desc" => "Premium car antenna solutions with matching cables for all vehicle types.",
              "img" => "assets/images/car-antenna.webp"
            ],
            [
                "name" => "Custom Cable Over Molded Assemblies",
                "desc" => "Tailor-made cable assemblies for specialized electronic applications.",
                "img" => "assets/images/custom-cable.webp"
            ],
            [
                "name" => "Power Cords",
                "desc" => "Reliable power cords engineered for performance and safety.",
                "img" => "assets/images/power-cord.webp"
            ],
            [
                "name" => "Fiber Optic Solutions",
                "desc" => "High-speed fiber optic solutions for modern communication networks.",
                "img" => "assets/images/fiber-optic.webp"
            ],
            [
                "name" => "RF Solutions",
                "desc" => "Advanced RF components and solutions for wireless communication.",
                "img" => "assets/images/rf-solutions.webp"
            ],
            [
                "name" => "IBS Solutions",
                "desc" => "Integrated building solutions for infrastructure and telecom.",
                "img" => "assets/images/ibs-solutions.webp"
            ],
            [
                "name" => "Networking Solutions",
                "desc" => "Reliable networking products for robust connectivity.",
                "img" => "assets/images/networking-solutions.webp"
            ],
            [
                "name" => "Telecom & Hardware Installation Material",
                "desc" => "Comprehensive telecom and installation materials for smooth operations.",
                "img" => "assets/images/telecom.webp"
          ]
      ];
?>
<section class="products-section py-16 bg-white">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl font-semibold text-center text-[#0170C3] mb-4">
      Our Products
    </h2>
    <!-- Divider -->
<div class="flex justify-center items-center mb-4 text-[#0170C3]">
  <span class="w-12 h-[1px] bg-[#0170C3]"></span>
  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mx-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
  </svg>
  <span class="w-12 h-[1px] bg-[#0170C3]"></span>
</div>

<p class="text-center text-gray-700 max-w-7xl mx-auto mb-12 text-xl">
  We offer a comprehensive range of <span class="font-semibold text-[#0170C3]">high-performance wiring and connectivity solutions</span>
  <br>engineered to meet the demands of automotive, telecom, and industrial applications.<br>
  Every product is designed with a focus on <span class="font-semibold">quality, reliability, and long-term performance</span>.
</p>

    <div class="flex flex-wrap justify-center gap-3">
      <?php foreach($products as $product): ?>
        <div class="product-card bg-slate-200 rounded-lg shadow-md hover:shadow-lg transition flex flex-col w-full sm:w-1/2 md:w-1/3 lg:w-1/4 mb-8">
          <img src="<?= $product['img'] ?>" alt="<?= $product['name'] ?>" class="rounded-t-lg w-full h-48 object-contain">
          <div class="p-6 flex flex-col flex-grow bg-white">
            <h3 class="text-xl font-semibold mb-2 text-[#0170C3]"><?= $product['name'] ?></h3>
            <p class="text-gray-700 mb-4 flex-grow"><?= $product['desc'] ?></p>
            <a href="#" class="mt-auto inline-block text-white bg-[#0170C3] hover:bg-[#015a99] px-4 py-2 rounded transition text-center">
              Know More
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
