<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wash & Go - Premium Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --brand-500: #0e8ce9;
            --brand-400: #38a9f8;
            --white: #ffffff;
            --accent: #38a9f8;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #020617;
            color: #f8fafc;
            overflow-x: hidden;
        }
        .glass {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glow-text {
            color: var(--brand-400);
            text-shadow: 0 0 10px rgba(56, 169, 248, 0.4);
        }
        .footer-animation {
            padding: 100px 0;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.05), transparent);
        }
        .bubble-text span {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: var(--white);
            opacity: 0.1;
            transition: 0.5s;
            animation: scan-light 4s infinite linear;
            display: inline-block;
        }
        @keyframes scan-light {
            0%, 100% { opacity: 0.1; text-shadow: none; }
            50% { opacity: 0.8; text-shadow: 0 0 20px var(--accent); }
        }
        .washing-machine-icon {
            filter: drop-shadow(0 0 10px var(--accent));
        }
        .pulse { animation: pulse-neon 2s infinite alternate; }
        @keyframes pulse-neon {
            from { color: var(--accent); text-shadow: 0 0 5px var(--accent); }
            to { color: var(--white); text-shadow: 0 0 20px var(--accent); }
        }
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: white;
            filter: blur(1px);
            opacity: 0.05;
            pointer-events: none;
            animation: float 20s infinite linear;
        }
        @keyframes float {
            from { transform: translateY(100vh) scale(1); }
            to { transform: translateY(-20vh) scale(1.5); }
        }
    </style>
</head>
<?php include 'header.php'; ?>

    <main class="pt-32 relative z-10 px-6">
        <div class="max-w-7xl mx-auto flex flex-col items-center text-center py-20">
            <h1 class="text-6xl md:text-8xl font-black mb-8 leading-tight">
                Express Wash <br/>
                <span class="bg-gradient-to-r from-blue-400 via-sky-500 to-indigo-500 bg-clip-text text-transparent">
                    Digital System
                </span>
            </h1>
            <p class="text-slate-400 text-lg md:text-xl max-w-2xl mb-12">
                Premium laundry solutions with real-time tracking. Your clothes are handled professionally with the best technology.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="track.php" class="px-8 py-4 bg-blue-600 rounded-2xl font-bold flex items-center gap-3 shadow-xl shadow-blue-600/20 hover:scale-105 transition-all">
                    Track Your Order
                    <i data-lucide="search" class="w-5 h-5"></i>
                </a>
                <a href="services.php" class="px-8 py-4 glass border border-white/5 rounded-2xl font-bold hover:bg-white/5 transition-all">
                    Our Services
                </a>
            </div>
        </div>

        <!-- Features -->
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 py-20">
            <div class="glass p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform">
                <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-400 mb-6">
                    <i data-lucide="clock"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">24-Hour Express</h3>
                <p class="text-slate-400 text-sm">Lightning-fast completion with a guarantee of the best quality in every fabric fiber.</p>
            </div>
            <div class="glass p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform">
                <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-400 mb-6">
                    <i data-lucide="shield-check"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Security Guarantee</h3>
                <p class="text-slate-400 text-sm">Every order is protected by insurance for your peace of mind.</p>
            </div>
            <div class="glass p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform">
                <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-400 mb-6">
                    <i data-lucide="map-pin"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Smart Tracking</h3>
                <p class="text-slate-400 text-sm">Monitor your laundry status real-time from anywhere on the web.</p>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
