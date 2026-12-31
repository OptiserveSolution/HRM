<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['dark' => ($appearance ?? 'system') == 'dark']); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <script>
        (function() {
            const appearance = '<?php echo e($appearance ?? 'system'); ?>';

            if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    
    <style>
        html {
            background-color: oklch(1 0 0);
        }

        html.dark {
            background-color: oklch(0.145 0 0);
        }
    </style>

    <?php if(request()->routeIs('home') || request()->routeIs('custom-page.show') || request()->routeIs('login') || request()->routeIs('register')): ?>
        <?php
            $seoSettings = get_seo_setting();
        ?>

        <meta name="title" content="<?php echo e($seoSettings['meta_title'] ?? ''); ?>">
        <meta name="description" content="<?php echo e($seoSettings['meta_description'] ?? ''); ?>">
        <meta name="keywords" content="<?php echo e($seoSettings['meta_keywords'] ?? ''); ?>">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?php echo e(url()->current()); ?>">
        <meta property="og:title" content="<?php echo e($seoSettings['meta_title'] ?? ''); ?>">
        <meta property="og:description" content="<?php echo e($seoSettings['meta_description'] ?? ''); ?>">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="<?php echo e(url()->current()); ?>">
        <meta property="twitter:title" content="<?php echo e($seoSettings['meta_title'] ?? ''); ?>">
        <meta property="twitter:description" content="<?php echo e($seoSettings['meta_description'] ?? ''); ?>">
        <?php if(!empty($seoSettings['meta_image'])): ?>
            <meta property="twitter:image" content="<?php echo e($seoSettings['meta_image']); ?>">
            <meta property="og:image" content="<?php echo e($seoSettings['meta_image']); ?>">
        <?php endif; ?>
    <?php endif; ?>

    <title inertia><?php echo e(config('app.name', 'Laravel')); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="<?php echo e(asset('js/jquery.min.js')); ?>"></script>
    <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
    <?php if(app()->environment('local')): ?>
        <?php echo app('Illuminate\Foundation\Vite')->reactRefresh(); ?>
    <?php endif; ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"]); ?>
    <script>
        // Ensure base URL is correctly set for assets
        window.baseUrl = '<?php echo e(url('/')); ?>';

        // Define asset helper function
        window.asset = function(path) {
            return "<?php echo e(asset('')); ?>" + path;
        };

        // Define storage helper function
        window.storage = function(path) {
            return "<?php echo e(asset('storage')); ?>/" + path;
        };

        // Set initial locale for i18next
        fetch('<?php echo e(route('initial-locale')); ?>')
            .then(response => response.text())
            .then(locale => {
                window.initialLocale = locale;
            })
            .catch(() => {
                window.initialLocale = 'en';
            });
    </script>
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->head; } ?>
</head>

<body class="font-sans antialiased !mb-0">
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->body; } else { ?><div id="app" data-page="<?php echo e(json_encode($page)); ?>"></div><?php } ?>
</body>

</html>
<?php /**PATH C:\Users\Saubhagya\OneDrive\Desktop\OptiServe\HRM\resources\views/app.blade.php ENDPATH**/ ?>