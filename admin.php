<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/product-data.php';

$root = __DIR__;
$contentFile = $root . '/content.json';
$backupDir = $root . '/cms-backups';
$uploadDir = $root . '/assets/images';
$productUploadDir = $root . '/assets/images/products';

$editableFiles = [
    'index.php' => 'Home layout',
    'about.php' => 'About page',
    'products.php' => 'Products page',
    'manufacturing.php' => 'Manufacturing page',
    'quality.php' => 'Quality page',
    'careers.php' => 'Careers page',
    'contact.php' => 'Contact page',
    'includes/header.php' => 'Header / navigation',
    'includes/hero2.php' => 'Home hero video',
    'includes/welcome.php' => 'Home about section',
    'includes/products.php' => 'Home product cards',
    'includes/footer.php' => 'Footer',
    'wire-harness.php' => 'Wire Harness page',
    'battery-cables.php' => 'Battery Cables page',
    'wires-and-cables.php' => 'Wires and Cables page',
    'antenna-and-antenna-cables.php' => 'Antenna and Antenna Cables page',
    'spiral-cables.php' => 'Spiral Cables page',
    'custom-cable-overmolding-assemblies.php' => 'Custom Cable Overmolding page',
    'power-cords.php' => 'Power Cords page',
    'patch-cords.php' => 'Patch Cords page',
    'plastic-moulded-items.php' => 'Plastic Moulded Items page',
    'cable-welded-solutions.php' => 'Cable Welded Solutions page',
    'rubber-moulded-items.php' => 'Rubber Moulded Items page',
    'electrical-and-electronic-components.php' => 'Electrical and Electronic Components page',
];

function load_content(string $file): array
{
    if (!is_file($file)) {
        return [];
    }

    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function save_content(string $file, array $content): void
{
    file_put_contents($file, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

function clean_relative_path(string $path, array $allowed): string
{
    $path = str_replace('\\', '/', $path);
    return array_key_exists($path, $allowed) ? $path : array_key_first($allowed);
}

function abs_edit_path(string $root, string $relative): string
{
    return $root . '/' . str_replace('/', DIRECTORY_SEPARATOR, $relative);
}

function ensure_dir(string $dir): void
{
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function safe_upload_name(string $name): string
{
    $safe = preg_replace('/[^A-Za-z0-9._-]/', '-', basename($name));
    return $safe ?: ('upload-' . time());
}

function uploaded_slot_file(string $field, int $slot): ?array
{
    if (!isset($_FILES[$field]['name'][$slot]) || $_FILES[$field]['error'][$slot] !== UPLOAD_ERR_OK) {
        return null;
    }

    return [
        'name' => $_FILES[$field]['name'][$slot],
        'tmp_name' => $_FILES[$field]['tmp_name'][$slot],
    ];
}

$content = load_content($contentFile);
$content['products'] = $content['products'] ?? jswpl_default_products();
$products = is_array($content['products']) ? $content['products'] : jswpl_default_products();
$selectedFile = clean_relative_path($_GET['file'] ?? $_POST['file'] ?? 'includes/welcome.php', $editableFiles);
$activePanel = $_GET['panel'] ?? $_POST['panel'] ?? 'products';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_site'])) {
        $content['site']['title'] = trim($_POST['site_title'] ?? '');
        $content['site']['description'] = trim($_POST['site_description'] ?? '');
        $content['site']['phone'] = trim($_POST['site_phone'] ?? '');
        $content['site']['email'] = trim($_POST['site_email'] ?? '');
        $content['site']['address'] = trim($_POST['site_address'] ?? '');
        $content['cms']['updated_at'] = date('c');
        save_content($contentFile, $content);
        $message = 'Site settings save ho gayi.';
        $activePanel = 'settings';
    }

    if (isset($_POST['save_products'])) {
        $newProducts = [];
        foreach (($_POST['products'] ?? []) as $product) {
            if (!is_array($product)) {
                continue;
            }

            $images = [];
            foreach (($product['images'] ?? []) as $image) {
                $image = trim((string) $image);
                if ($image !== '') {
                    $images[] = $image;
                }
            }

            $newProducts[] = [
                'name' => trim((string) ($product['name'] ?? '')),
                'href' => trim((string) ($product['href'] ?? '')),
                'desc' => trim((string) ($product['desc'] ?? '')),
                'images' => $images,
            ];
        }

        $content['products'] = $newProducts;
        $content['cms']['updated_at'] = date('c');
        save_content($contentFile, $content);
        $products = $newProducts;
        $message = 'Products save ho gaye. Website aur dropdown dono update hain.';
        $activePanel = 'products';
    }

    if (isset($_POST['save_product'])) {
        $productIndex = (int) ($_POST['product_index'] ?? -1);

        if (!isset($products[$productIndex])) {
            $error = 'Product sahi nahi mila.';
        } else {
            ensure_dir($productUploadDir);

            $postedProduct = $_POST['product'] ?? [];
            $images = [];

            for ($slot = 0; $slot < 4; $slot++) {
                $currentImage = trim((string) (($postedProduct['images'][$slot] ?? $products[$productIndex]['images'][$slot] ?? '')));

                if (isset($_POST['remove_image'][$slot])) {
                    $currentImage = '';
                }

                $uploaded = uploaded_slot_file('product_images', $slot);
                if ($uploaded !== null) {
                    $safeName = time() . '-' . $productIndex . '-' . $slot . '-' . safe_upload_name((string) $uploaded['name']);
                    $destination = $productUploadDir . '/' . $safeName;

                    if (move_uploaded_file($uploaded['tmp_name'], $destination)) {
                        $currentImage = 'assets/images/products/' . $safeName;
                    } else {
                        $error = 'Photo upload nahi ho paayi. Folder permission check karo.';
                    }
                }

                if ($currentImage !== '') {
                    $images[] = $currentImage;
                }
            }

            if ($error === '') {
                $products[$productIndex] = [
                    'name' => trim((string) ($postedProduct['name'] ?? '')),
                    'href' => trim((string) ($postedProduct['href'] ?? '')),
                    'desc' => trim((string) ($postedProduct['desc'] ?? '')),
                    'images' => $images,
                ];

                $content['products'] = $products;
                $content['cms']['updated_at'] = date('c');
                save_content($contentFile, $content);
                $message = $products[$productIndex]['name'] . ' product update ho gaya.';
            }
        }

        $activePanel = 'products';
    }

    if (isset($_POST['upload_product_image'])) {
        $productIndex = (int) ($_POST['product_index'] ?? -1);
        $imageIndex = (int) ($_POST['image_index'] ?? -1);

        if (!isset($products[$productIndex]) || $imageIndex < 0) {
            $error = 'Product image slot sahi nahi mila.';
        } elseif (!isset($_FILES['product_image']) || $_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload nahi hui. File select karo.';
        } else {
            ensure_dir($productUploadDir);
            $safeName = time() . '-' . safe_upload_name((string) $_FILES['product_image']['name']);
            $destination = $productUploadDir . '/' . $safeName;

            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $destination)) {
                $products[$productIndex]['images'][$imageIndex] = 'assets/images/products/' . $safeName;
                $content['products'] = $products;
                $content['cms']['updated_at'] = date('c');
                save_content($contentFile, $content);
                $message = 'Product photo update ho gayi: ' . $products[$productIndex]['name'];
            } else {
                $error = 'Image move nahi ho paayi. Folder permission check karo.';
            }
        }
        $activePanel = 'products';
    }

    if (isset($_POST['save_file'])) {
        $target = abs_edit_path($root, $selectedFile);

        if (!is_file($target) || !is_writable($target)) {
            $error = 'Selected file writable nahi hai.';
        } else {
            ensure_dir($backupDir);
            $backupName = str_replace(['/', '\\'], '__', $selectedFile) . '.' . date('Ymd-His') . '.bak';
            copy($target, $backupDir . '/' . $backupName);
            file_put_contents($target, $_POST['file_content'] ?? '');
            $message = $selectedFile . ' save ho gaya. Backup: cms-backups/' . $backupName;
        }
        $activePanel = 'files';
    }

    if (isset($_POST['upload_image'])) {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload nahi hui. File select karo.';
        } else {
            ensure_dir($uploadDir);
            $safeName = safe_upload_name((string) $_FILES['image']['name']);
            $destination = $uploadDir . '/' . $safeName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $message = 'Image upload ho gayi: assets/images/' . $safeName;
            } else {
                $error = 'Image move nahi ho paayi. Folder permission check karo.';
            }
        }
        $activePanel = 'files';
    }
}

$site = $content['site'] ?? [];
$currentPath = abs_edit_path($root, $selectedFile);
$currentContent = is_file($currentPath) ? (string) file_get_contents($currentPath) : '';
$images = is_dir($uploadDir) ? array_values(array_filter(scandir($uploadDir), function ($file) use ($uploadDir) {
    return is_file($uploadDir . '/' . $file) && preg_match('/\.(jpe?g|png|webp|gif|svg|mp4|pdf)$/i', $file);
})) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local CMS - J&S Wirelinks</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: radial-gradient(circle at top left, #e0f2fe, transparent 32%), linear-gradient(135deg, #f8fbff, #eef2ff); color: #172033; }
        header { background: linear-gradient(135deg, #0170c3, #02abf2, #7c3aed); color: #fff; padding: 22px 28px; display: flex; justify-content: space-between; gap: 16px; align-items: center; }
        header a { color: #fff; text-decoration: none; font-weight: 700; }
        main { display: grid; grid-template-columns: 290px 1fr; gap: 20px; padding: 20px; }
        section, aside, .panel-card { background: rgba(255,255,255,0.94); border: 1px solid #dce4ef; border-radius: 8px; padding: 18px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06); }
        label { display: block; font-weight: 700; margin: 12px 0 6px; }
        input, textarea, select { width: 100%; border: 1px solid #c8d3df; border-radius: 6px; padding: 10px; font: inherit; }
        textarea { min-height: 160px; font-family: Consolas, monospace; font-size: 14px; line-height: 1.45; }
        .codebox { min-height: 560px; }
        button, .button { background: linear-gradient(135deg, #0170c3, #02abf2); color: #fff; border: 0; border-radius: 6px; padding: 11px 16px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
        .button.alt, button.alt { background: linear-gradient(135deg, #172033, #334155); }
        .muted { color: #5c6b7a; font-size: 13px; }
        .message { background: #e7f8ed; border: 1px solid #9ad8ad; color: #155d2b; padding: 12px; border-radius: 6px; margin-bottom: 14px; }
        .error { background: #fff0f0; border: 1px solid #e6aaaa; color: #8a1f1f; padding: 12px; border-radius: 6px; margin-bottom: 14px; }
        .nav-tabs { display: grid; gap: 10px; }
        .nav-tabs a { padding: 12px 14px; color: #1f3a56; border-radius: 8px; text-decoration: none; font-weight: 700; }
        .nav-tabs a.active { color: #fff; background: linear-gradient(135deg, #0170c3, #7c3aed); box-shadow: 0 10px 24px rgba(1, 112, 195, 0.22); }
        .file-list { display: grid; gap: 6px; max-height: 420px; overflow: auto; }
        .file-list a { color: #1f3a56; padding: 7px 8px; border-radius: 6px; text-decoration: none; }
        .file-list a.active, .file-list a:hover { background: #e9f4ff; color: #0170c3; }
        .asset-list { max-height: 170px; overflow: auto; font-size: 13px; color: #34495e; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 14px; flex-wrap: wrap; }
        .products-grid { display: grid; gap: 22px; }
        .product-card { border: 1px solid #dbe7f3; border-radius: 8px; overflow: hidden; background: #fff; box-shadow: 0 14px 34px rgba(15,23,42,0.08); }
        .product-head { display: flex; justify-content: space-between; gap: 12px; align-items: center; color: #fff; padding: 16px 18px; background: linear-gradient(135deg, #0170c3, #02abf2, #7c3aed); }
        .product-body { padding: 18px; display: grid; gap: 16px; }
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .image-slots { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .image-slot { border: 1px solid #dbe7f3; border-radius: 8px; padding: 10px; background: linear-gradient(180deg, #ffffff, #f8fbff); }
        .image-slot img { width: 100%; height: 128px; object-fit: contain; background: #f1f5f9; border-radius: 6px; display: block; border: 1px solid #e2e8f0; }
        .slot-title { display: flex; justify-content: space-between; gap: 8px; align-items: center; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
        .remove-line { display: flex; gap: 8px; align-items: center; margin-top: 8px; color: #b91c1c; font-size: 13px; font-weight: 700; }
        .remove-line input { width: auto; }
        .file-input { background: #f8fafc; border-style: dashed; }
        .product-save-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding-top: 4px; }
        .pill { display: inline-flex; align-items: center; padding: 6px 10px; border-radius: 999px; background: #e0f2fe; color: #0369a1; font-size: 12px; font-weight: 700; }
        .hidden { display: none; }
        @media (max-width: 980px) { main, .two-col, .image-slots { grid-template-columns: 1fr; } .codebox { min-height: 420px; } }
    </style>
</head>
<body>
    <header>
        <div>
            <strong>J&S Wirelinks Local CMS</strong>
            <div class="muted" style="color:#e8f5ff;">Products, photos, pages aur settings sab local file se manage hote hain.</div>
        </div>
        <div class="actions" style="margin:0;">
            <a class="button alt" href="index.php" target="_blank">Website</a>
            <a class="button alt" href="products.php" target="_blank">Products Preview</a>
        </div>
    </header>

    <main>
        <aside>
            <?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <nav class="nav-tabs">
                <a class="<?= $activePanel === 'products' ? 'active' : '' ?>" href="?panel=products">Products CMS</a>
                <a class="<?= $activePanel === 'settings' ? 'active' : '' ?>" href="?panel=settings">Site Settings</a>
                <a class="<?= $activePanel === 'files' ? 'active' : '' ?>" href="?panel=files&file=<?= urlencode($selectedFile) ?>">Page Files</a>
            </nav>

            <h3>Quick Pages</h3>
            <div class="file-list">
                <?php foreach ($editableFiles as $file => $label): ?>
                    <a class="<?= $file === $selectedFile ? 'active' : '' ?>" href="?panel=files&file=<?= urlencode($file) ?>">
                        <?= htmlspecialchars($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>

        <section class="<?= $activePanel === 'settings' ? '' : 'hidden' ?>">
            <h2>Site Settings</h2>
            <form method="post">
                <input type="hidden" name="panel" value="settings">
                <label>Title</label>
                <input name="site_title" value="<?= htmlspecialchars($site['title'] ?? '') ?>">
                <label>Description</label>
                <input name="site_description" value="<?= htmlspecialchars($site['description'] ?? '') ?>">
                <div class="two-col">
                    <div>
                        <label>Phone</label>
                        <input name="site_phone" value="<?= htmlspecialchars($site['phone'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Email</label>
                        <input name="site_email" value="<?= htmlspecialchars($site['email'] ?? '') ?>">
                    </div>
                </div>
                <label>Address</label>
                <textarea name="site_address"><?= htmlspecialchars($site['address'] ?? '') ?></textarea>
                <div class="actions"><button name="save_site">Save Settings</button></div>
            </form>
        </section>

        <section class="<?= $activePanel === 'products' ? '' : 'hidden' ?>">
            <h2>Products CMS</h2>
            <p class="muted">Har product card apna mini editor hai. Text edit karo, photo path badlo, nayi photo upload karo, ya remove tick karke slot empty kar do.</p>

            <div class="products-grid">
                <?php foreach ($products as $index => $product): ?>
                    <?php $productImages = $product['images'] ?? []; ?>
                    <form method="post" enctype="multipart/form-data" class="product-card">
                        <input type="hidden" name="panel" value="products">
                        <input type="hidden" name="product_index" value="<?= $index ?>">
                        <div class="product-head">
                            <div>
                                <strong><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>. <?= htmlspecialchars($product['name'] ?? 'Product') ?></strong>
                                <div style="font-size:12px;opacity:.86;margin-top:4px;">Dropdown, home card, products tab, footer sab yahin se sync hote hain.</div>
                            </div>
                            <a href="<?= htmlspecialchars($product['href'] ?? '#') ?>" target="_blank" style="color:#fff;font-weight:700;">Preview</a>
                        </div>
                        <div class="product-body">
                            <div class="two-col">
                                <div>
                                    <label>Product Name</label>
                                    <input name="product[name]" value="<?= htmlspecialchars($product['name'] ?? '') ?>">
                                </div>
                                <div>
                                    <label>Page Link / Slug</label>
                                    <input name="product[href]" value="<?= htmlspecialchars($product['href'] ?? '') ?>">
                                </div>
                            </div>
                            <label>Description</label>
                            <textarea name="product[desc]"><?= htmlspecialchars($product['desc'] ?? '') ?></textarea>
                            <div class="image-slots">
                                <?php for ($slot = 0; $slot < 4; $slot++): ?>
                                    <?php $imagePath = $productImages[$slot] ?? ''; ?>
                                    <div class="image-slot">
                                        <div class="slot-title">
                                            <span>Photo <?= $slot + 1 ?></span>
                                            <span class="pill"><?= $imagePath ? 'Active' : 'Empty' ?></span>
                                        </div>
                                        <?php if ($imagePath): ?>
                                            <img src="<?= htmlspecialchars($imagePath) ?>" alt="">
                                        <?php else: ?>
                                            <div style="height:128px;background:#f1f5f9;border-radius:6px;display:grid;place-items:center;color:#64748b;border:1px dashed #cbd5e1;">No image</div>
                                        <?php endif; ?>
                                        <label>Current Path</label>
                                        <input name="product[images][<?= $slot ?>]" value="<?= htmlspecialchars($imagePath) ?>">
                                        <label>Replace Upload</label>
                                        <input class="file-input" type="file" name="product_images[<?= $slot ?>]" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
                                        <label class="remove-line">
                                            <input type="checkbox" name="remove_image[<?= $slot ?>]" value="1">
                                            Remove this photo
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <div class="product-save-bar">
                                <span class="muted">Save karte hi website par update aa jayega.</span>
                                <button name="save_product">Save This Product</button>
                            </div>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="<?= $activePanel === 'files' ? '' : 'hidden' ?>">
            <h2>Edit: <?= htmlspecialchars($editableFiles[$selectedFile]) ?></h2>
            <p class="muted">Save karne par pehle backup `cms-backups` folder mein banega.</p>
            <form method="post">
                <input type="hidden" name="panel" value="files">
                <input type="hidden" name="file" value="<?= htmlspecialchars($selectedFile) ?>">
                <textarea class="codebox" name="file_content" spellcheck="false"><?= htmlspecialchars($currentContent) ?></textarea>
                <div class="actions">
                    <button name="save_file">Save File</button>
                    <a class="button alt" href="<?= htmlspecialchars($selectedFile) ?>" target="_blank">Preview selected page</a>
                </div>
            </form>

            <h2>Upload Media</h2>
            <form method="post" enctype="multipart/form-data" class="panel-card">
                <input type="hidden" name="panel" value="files">
                <input type="hidden" name="file" value="<?= htmlspecialchars($selectedFile) ?>">
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,.svg,.mp4,.pdf">
                <div class="actions"><button name="upload_image">Upload</button></div>
            </form>

            <h3>Available Assets</h3>
            <div class="asset-list panel-card">
                <?php foreach (array_slice($images, 0, 160) as $image): ?>
                    <div>assets/images/<?= htmlspecialchars($image) ?></div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('input[type="file"][name^="product_images"]').forEach((input) => {
            input.addEventListener('change', () => {
                const file = input.files && input.files[0];
                if (!file) return;

                const slot = input.closest('.image-slot');
                const preview = slot ? slot.querySelector('img') : null;
                if (preview) {
                    preview.src = URL.createObjectURL(file);
                }
            });
        });
    </script>
</body>
</html>
