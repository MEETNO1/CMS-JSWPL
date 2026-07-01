<?php
declare(strict_types=1);

function jswpl_default_products(): array
{
    return [
        [
            'name' => 'Wire Harness',
            'href' => 'wire-harness',
            'desc' => 'High-quality wire harness solutions for automotive and industrial applications.',
            'images' => [
                'assets/images/products/wire-harness-1.png',
                'assets/images/products/wire-harness-2.png',
                'assets/images/products/wire-harness-3.png',
                'assets/images/products/wire-harness-4.png',
            ],
        ],
        [
            'name' => 'Battery Cables',
            'href' => 'battery-cables',
            'desc' => 'Battery cables engineered to deliver consistent electrical performance under demanding operating conditions.',
            'images' => [
                'assets/images/products/battery-cables-1.png',
                'assets/images/products/battery-cables-2.png',
                'assets/images/products/battery-cables-3.png',
                'assets/images/products/battery-cables-4.png',
            ],
        ],
        [
            'name' => 'Wires & Cables',
            'href' => 'wires-and-cables',
            'desc' => 'A wide range of industrial wires and cables engineered for power, control, and electrical applications.',
            'images' => [
                'assets/images/products/wire-cables-1.png',
                'assets/images/products/wire-cables-2.png',
                'assets/images/products/wire-cables-3.png',
                'assets/images/products/wire-cables-4.png',
            ],
        ],
        [
            'name' => 'Antenna & Antenna Cables',
            'href' => 'antenna-and-antenna-cables',
            'desc' => 'Precision antenna and antenna cable solutions supporting reliable signal transmission.',
            'images' => [
                'assets/images/products/antenna-1.png',
                'assets/images/products/antenna-2.png',
                'assets/images/products/antenna-3.png',
                'assets/images/products/antenna-4.png',
            ],
        ],
        [
            'name' => 'Spiral Cables',
            'href' => 'spiral-cables',
            'desc' => 'Flexible spiral cable assemblies designed for movement, durability, and clean cable management.',
            'images' => [
                'assets/images/products/spiral-cable-1.png',
                'assets/images/products/spiral-cable-2.png',
                'assets/images/products/spiral-cable-3.png',
                'assets/images/products/spiral-cable-4.png',
            ],
        ],
        [
            'name' => 'Custom Cable Overmolding Assemblies',
            'href' => 'custom-cable-overmolding-assemblies',
            'desc' => 'Tailor-made overmolded cable assemblies for specialized electronic and industrial applications.',
            'images' => [
                'assets/images/products/custom-1.png',
                'assets/images/products/custom-2.png',
                'assets/images/products/custom-3.png',
                'assets/images/products/custom-4.png',
            ],
        ],
        [
            'name' => 'Power Cords',
            'href' => 'power-cords',
            'desc' => 'Reliable power cords engineered for performance, insulation quality, and safety.',
            'images' => [
                'assets/images/products/power-cord-1.png',
                'assets/images/products/power-cord-2.png',
                'assets/images/products/power-cord-3.png',
                'assets/images/products/power-cord-4.png',
            ],
        ],
        [
            'name' => 'Patch Cords',
            'href' => 'patch-cords',
            'desc' => 'Patch cord assemblies built for neat routing, dependable connectivity, and repeatable performance.',
            'images' => [
                'assets/images/products/patch-cord-1.png',
                'assets/images/products/patch-cord-2.png',
                'assets/images/products/patch-cord-3.png',
                'assets/images/products/patch-cord-4.png',
            ],
        ],
        [
            'name' => 'Plastic Moulded Items',
            'href' => 'plastic-moulded-items',
            'desc' => 'Plastic moulded components designed for fit, finish, repeatability, and application-specific requirements.',
            'images' => [
                'assets/images/products/plastic-1.png',
                'assets/images/products/plastic-2.png',
                'assets/images/products/plastic-3.png',
                'assets/images/products/plastic-4.png',
            ],
        ],
        [
            'name' => 'Cable Welded Solutions',
            'href' => 'cable-welded-solutions',
            'desc' => 'Cable welded solutions supporting strength, conductivity, and consistent production quality.',
            'images' => [
                'assets/images/products/cable-welded-1.png',
                'assets/images/products/cable-welded-2.png',
                'assets/images/products/cable-welded-3.png',
                'assets/images/products/cable-welded-4.png',
            ],
        ],
        [
            'name' => 'Rubber Moulded Items',
            'href' => 'rubber-moulded-items',
            'desc' => 'Rubber moulded items for protection, sealing, flexibility, and rugged industrial use.',
            'images' => [
                'assets/images/products/rubber-1.png',
                'assets/images/products/rubber-2.png',
                'assets/images/products/rubber-3.png',
                'assets/images/products/rubber-4.png',
            ],
        ],
        [
            'name' => 'Electrical & Electronic Components',
            'href' => 'electrical-and-electronic-components',
            'desc' => 'Electrical and electronic components selected for dependable integration and long service life.',
            'images' => [
                'assets/images/products/electrical-1.png',
                'assets/images/products/electrical-2.png',
                'assets/images/products/electrical-3.png',
                'assets/images/products/electrical-4.png',
            ],
        ],
    ];
}

function jswpl_content_data(): array
{
    $file = __DIR__ . '/../content.json';
    if (!is_file($file)) {
        return [];
    }

    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function jswpl_products(): array
{
    $data = jswpl_content_data();
    $products = $data['products'] ?? jswpl_default_products();

    return array_values(array_filter(array_map(function ($product) {
        if (!is_array($product)) {
            return null;
        }

        $images = $product['images'] ?? [];
        if (!is_array($images)) {
            $images = [];
        }

        return [
            'name' => trim((string) ($product['name'] ?? '')),
            'href' => trim((string) ($product['href'] ?? '#')),
            'desc' => trim((string) ($product['desc'] ?? '')),
            'images' => array_values(array_filter(array_map('strval', $images))),
        ];
    }, $products)));
}
