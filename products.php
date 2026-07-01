<?php
require_once __DIR__ . '/product-data.php';
$products = jswpl_products();
$palette = [
  ['#0170C3', '#02ABF2'],
  ['#7C3AED', '#EC4899'],
  ['#059669', '#84CC16'],
  ['#EA580C', '#FACC15'],
  ['#DC2626', '#FB7185'],
  ['#0F766E', '#22D3EE'],
];
?>

<section class="products-section py-20 bg-gradient-to-br from-white via-sky-50 to-indigo-50">
  <div class="max-w-7xl mx-auto px-6">
    <div class="max-w-3xl mx-auto text-center mb-12">
      <span class="inline-flex px-4 py-2 rounded-full bg-white text-[#0170C3] text-sm font-semibold shadow-sm border border-sky-100">
        Complete Product Portfolio
      </span>
      <h2 class="text-3xl md:text-4xl font-semibold text-slate-900 mt-5 mb-4">
        Engineered Connectivity Products
      </h2>
      <p class="text-gray-700 text-lg">
        Wire harnesses, cables, moulded parts, antenna solutions, and electrical components manufactured for industrial reliability.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
      <?php foreach ($products as $index => $product): ?>
        <?php
          $colors = $palette[$index % count($palette)];
          $image = $product['images'][0] ?? 'assets/images/logo.png';
        ?>
        <article class="group bg-white rounded-lg overflow-hidden border border-slate-200 shadow-sm hover:shadow-2xl transition duration-300">
          <a href="<?= htmlspecialchars($product['href']) ?>" class="block">
            <div class="relative h-56 bg-slate-100 overflow-hidden">
              <img
                src="<?= htmlspecialchars($image) ?>"
                alt="<?= htmlspecialchars($product['name']) ?>"
                class="w-full h-full object-contain p-5 transition duration-500 group-hover:scale-105"
              >
              <div class="absolute inset-x-0 bottom-0 h-16" style="background: linear-gradient(0deg, <?= $colors[0] ?>cc, transparent);"></div>
              <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold text-white shadow" style="background: linear-gradient(135deg, <?= $colors[0] ?>, <?= $colors[1] ?>);">
                <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
              </span>
            </div>
            <div class="p-6">
              <h3 class="text-xl font-semibold text-slate-900 mb-3 group-hover:text-[#0170C3]">
                <?= htmlspecialchars($product['name']) ?>
              </h3>
              <p class="text-gray-600 leading-relaxed min-h-[76px]">
                <?= htmlspecialchars($product['desc']) ?>
              </p>
              <div class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#0170C3]">
                Know More
                <span aria-hidden="true">-&gt;</span>
              </div>
            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
