<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>J&S Wirelinks Pvt. Ltd. | Redesign</title>

    <!-- Tailwind CSS CDN (for development only) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Custom Config (optional starter) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#0f2a44',
                        accent: '#e11d48',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans text-gray-800 bg-white">

    <!-- Header / Navbar -->
    <?php include __DIR__ . '/includes2/header.php'; ?>
    <?php include __DIR__ . '/includes2/hero1.php'; ?>
    <?php include __DIR__ . '/includes2/welcome.php'; ?>
    <?php include __DIR__ . '/includes2/manufacturing-strength.php'; ?>
    <?php include __DIR__ . '/includes2/products.php'; ?>
    <?php include __DIR__ . '/includes2/certifications.php'; ?>
    <?php include __DIR__ . '/includes2/downloads.php'; ?>


    <!-- Main Content -->
    <!-- <main>
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-6">
                
            </div>
        </section>
    </main> -->

    <!-- Footer -->
    <?php include __DIR__ . '/includes2/footer.php'; ?>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>

</html>