<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="antialiased text-slate-900 bg-[#fdfdfd]">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        
        <div class="mb-10 text-center">
            <a href="/" class="group">
                <span class="text-4xl font-black tracking-tighter text-emerald-600 group-hover:text-emerald-500 transition-colors italic">
                    <?php echo e(config('app.name', 'LAPOR!')); ?>

                </span>
                <div class="h-1 w-12 bg-slate-200 mx-auto mt-2 rounded-full group-hover:w-20 transition-all duration-500"></div>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-2 px-10 py-12 bg-white border border-slate-100 shadow-[0_20px_50px_rgba(0,0,0,0.03)] sm:rounded-[40px]">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-800">Masuk Aplikasi</h2>
                <p class="text-slate-400 text-sm mt-2 font-medium">Layanan Aspirasi & Pengaduan Online</p>
            </div>

            <?php echo e($slot); ?>

        </div>

        <div class="mt-12">
            <p class="text-xs font-bold tracking-widest text-slate-300 uppercase">&copy; <?php echo e(date('Y')); ?> Sistem Pengaduan Masyarakat</p>
        </div>
    </div>
</body>

</html><?php /**PATH C:\Silvi\pengaduan\resources\views/layouts/guest.blade.php ENDPATH**/ ?>