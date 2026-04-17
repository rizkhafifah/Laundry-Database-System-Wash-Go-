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
            --light-blue: #e0f2fe;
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
            padding: 120px 0;
            background: radial-gradient(circle at center, rgba(14, 165, 233, 0.15), transparent 70%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .bubble-text-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 4rem;
        }
        .bubble-text {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 8rem;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: -2px;
            display: flex;
            gap: 0.5rem;
        }
        .bubble-text span {
            opacity: 0.1;
            transition: 0.5s;
            animation: scan-light 3s infinite linear;
        }
        @keyframes scan-light {
            0%, 100% { opacity: 0.1; text-shadow: none; transform: scale(1); }
            50% { 
                opacity: 1; 
                text-shadow: 0 0 20px var(--accent), 0 0 40px var(--accent), 0 0 60px var(--accent); 
                transform: scale(1.05);
            }
        }
        .footer-icon-glow {
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse-icon 3s infinite alternate;
        }
        @keyframes pulse-icon {
            from { transform: scale(1); filter: drop-shadow(0 0 10px rgba(56, 169, 248, 0.4)); }
            to { transform: scale(1.15); filter: drop-shadow(0 0 40px var(--accent)); }
        }
        .washing-machine-icon {
            color: white;
            width: 100px;
            height: 100px;
            stroke-width: 1.5;
            opacity: 0.9;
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
        @media (max-width: 768px) {
            .bubble-text { font-size: 4rem; }
            .bubble-text-container { flex-direction: column; gap: 1rem; }
            .footer-icon { width: 100px; height: 100px; }
            .washing-machine-icon { width: 60px; height: 60px; }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Bubble Effect -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <script>
            for(let i=0; i<15; i++) {
                let size = Math.random() * 60 + 20;
                let left = Math.random() * 100;
                let delay = Math.random() * 15;
                document.write(`<div class="bubble" style="width:${size}px; height:${size}px; left:${left}%; animation-delay:${delay}s"></div>`);
            }
        </script>
    </div>

    <!-- Header -->
    <header class="fixed top-0 left-0 w-full z-50 px-4 py-4">
        <nav class="max-w-7xl mx-auto glass rounded-2xl px-6 py-4 flex items-center justify-between shadow-2xl">
            <a href="index.php" class="flex items-center gap-2 group">
                <div class="p-2 bg-blue-600 rounded-lg group-hover:rotate-12 transition-transform">
                    <i data-lucide="washing-machine" class="text-white w-6 h-6 washing-machine-icon-small"></i>
                </div>
                <span class="text-2xl font-black tracking-tight bg-gradient-to-r from-blue-400 to-blue-600 bg-clip-text text-transparent">
                    Wash & Go
                </span>
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="index.php" class="text-sm font-medium hover:text-blue-400 transition-colors">Home</a>
                <a href="journey.php" class="text-sm font-medium hover:text-blue-400 transition-colors">Journey</a>
                <a href="track.php" class="text-sm font-medium hover:text-blue-400 transition-colors">Track Order</a>
                <a href="services.php" class="text-sm font-medium hover:text-blue-400 transition-colors">Services</a>
                <a href="admin/login.php" class="px-5 py-2 bg-blue-600 rounded-xl text-white font-semibold hover:bg-blue-700 transition-all">Admin Port</a>
            </div>
            <style>
                .washing-machine-icon-small {
                    color: white;
                    filter: drop-shadow(0 0 5px var(--accent));
                }
            </style>
        </nav>
    </header>
