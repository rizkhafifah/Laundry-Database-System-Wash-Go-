<?php
// journey.php - Interactive Scrolling Experience
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journey - Let's Wash Your Clothes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Space+Grotesk:wght@300;500;700&family=JetBrains+Mono:wght@400;700&display=swap');

        :root {
            --primary: #0ea5e9;
            --secondary: #0c4a6e;
            --accent: #22d3ee;
            --neon: #38bdf8;
            --bg-dark: #020617;
            --white: #ffffff;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-dark);
            color: #e2e8f0;
            overflow-x: hidden;
            margin: 0;
            cursor: crosshair;
        }

        .journey-container {
            position: relative;
            width: 100%;
            background: linear-gradient(180deg, 
                rgba(14, 165, 233, 0.4) 0%, 
                rgba(3, 105, 161, 0.4) 25%, 
                rgba(12, 74, 110, 0.6) 50%, 
                rgba(8, 47, 73, 0.8) 75%, 
                #020617 100%);
        }

        .water-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 20%, rgba(34, 211, 238, 0.1), transparent 70%);
            pointer-events: none;
            z-index: 2;
        }

        /* Underwater Water Effects */
        .water-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 5;
        }

        .bubble {
            position: absolute;
            bottom: -100px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            animation: rise 15s infinite ease-in;
            box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(1px);
        }

        @keyframes rise {
            0% { transform: translateY(0) rotate(0deg) scale(0.5); opacity: 0; }
            10% { opacity: 0.5; }
            50% { transform: translateY(-50vh) rotate(180deg) scale(1.2); opacity: 0.7; }
            100% { transform: translateY(-120vh) rotate(360deg) scale(1); opacity: 0; }
        }

        .caustics {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            opacity: 0.2;
            background: repeating-linear-gradient(110deg, transparent, transparent 10%, rgba(34, 211, 238, 0.15) 15%, transparent 20%);
            animation: shimmer 10s infinite linear;
            mix-blend-mode: screen;
        }

        @keyframes shimmer {
            0% { background-position: 0% 0%; }
            100% { background-position: 500px 500px; }
        }

        .scroll-section {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Change from center to top */
            align-items: center;
            position: relative;
            padding-top: 180px; /* Space for fixed header */
            scroll-snap-align: start;
            z-index: 10;
        }

        .journey-header {
            position: fixed;
            top: 70px; /* Below global nav */
            left: 0;
            width: 100%;
            z-index: 1000;
            pointer-events: none;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
        }

        .journey-header-content {
            flex-grow: 1;
            text-align: left;
        }

        .journey-header h1 {
            font-size: clamp(1.2rem, 3vw, 2.2rem);
            margin: 0;
            color: #ffffff;
            text-shadow: 0 0 15px rgba(34, 211, 238, 0.6);
            animation: water-sway 4s infinite ease-in-out;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .tagline {
            color: var(--accent) !important;
            opacity: 0.8 !important;
            font-weight: 500;
            letter-spacing: 5px;
            margin-top: 5px;
            text-transform: uppercase;
            font-size: 0.7rem;
            display: block;
        }

        .hud-counter {
            background: rgba(10, 20, 35, 0.8);
            border: 1px solid var(--accent);
            padding: 10px 25px;
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.1rem;
            font-weight: 700;
            pointer-events: auto;
            clip-path: polygon(10px 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%, 0 10px);
            box-shadow: 0 0 20px rgba(34, 211, 238, 0.3);
            text-shadow: 0 0 10px var(--accent);
            white-space: nowrap;
        }

        .section-info {
            max-width: 600px;
            text-align: center;
            background: rgba(15, 23, 42, 0.2); /* Moar transparent */
            backdrop-filter: blur(10px);
            padding: 25px 40px;
            border-bottom: 2px solid rgba(34, 211, 238, 0.4); /* Like a top border/underline */
            border-top: none;
            border-left: none;
            border-right: none;
            border-radius: 0 0 30px 30px;
            color: #ffffff;
            z-index: 20;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            animation: fade-down 1s forwards;
        }

        @keyframes fade-down {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-info h2 {
            font-size: 1.8rem;
            color: var(--accent);
            text-shadow: 0 0 15px var(--accent);
            margin-bottom: 10px;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .section-info p {
            font-size: 1.1rem;
            line-height: 1.8;
            opacity: 0.9;
            margin: 0;
        }

        .clothing-container {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 15;
        }

        .floating-item {
            position: absolute;
            opacity: 0.8;
            filter: drop-shadow(0 0 10px rgba(34, 211, 238, 0.4));
            cursor: pointer;
            pointer-events: auto;
            transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.5s;
            animation: drift var(--duration, 8s) infinite ease-in-out alternate;
        }

        @keyframes drift {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(var(--dx, 30px), var(--dy, -40px)) rotate(var(--dr, 10deg)); }
            100% { transform: translate(calc(var(--dx, 30px) * -1), calc(var(--dy, -40px) * -1)) rotate(calc(var(--dr, 10deg) * -1)); }
        }

        .floating-item:hover {
            transform: scale(1.2) rotate(10deg) !important;
            opacity: 1;
            filter: drop-shadow(0 0 25px var(--accent));
        }

        .floating-item.collecting {
            animation: none !important;
            transition: all 0.8s cubic-bezier(0.19, 1, 0.22, 1);
            pointer-events: none;
            z-index: 9999;
        }

        .sparkle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            pointer-events: none;
            box-shadow: 0 0 15px white, 0 0 8px var(--accent);
            z-index: 2000;
            animation: sparkle-anim 0.8s forwards ease-out;
        }

        @keyframes sparkle-anim {
            0% { transform: scale(1) translate(0,0); opacity: 1; }
            100% { transform: scale(0) translate(var(--dx), var(--dy)); opacity: 0; }
        }

        .scroll-down {
            position: fixed;
            bottom: 120px;
            left: 50%;
            transform: translateX(-50%);
            color: #ffffff;
            text-shadow: 0 0 20px var(--accent);
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 6px;
            animation: bounce 2s infinite;
            z-index: 1000;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateX(-50%) translateY(0);}
            40% {transform: translateX(-50%) translateY(-20px);}
            60% {transform: translateX(-50%) translateY(-10px);}
        }

        .clothing-svg {
            color: var(--accent);
            stroke: var(--accent);
            fill: rgba(34, 211, 238, 0.15);
            filter: drop-shadow(0 0 8px var(--accent));
        }

        .depth-indicator {
            position: fixed;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 20px;
            z-index: 1001;
        }

        .depth-line {
            width: 3px;
            height: 120px;
            background: rgba(34, 211, 238, 0.3);
            position: relative;
        }

        .depth-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -5px;
            width: 12px;
            height: 12px;
            background: var(--accent);
            border-radius: 50%;
            box-shadow: 0 0 15px var(--accent);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            border: none;
            box-shadow: 0 0 20px rgba(14, 165, 233, 0.5);
            transition: all 0.3s ease;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-primary:hover {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 0 0 30px rgba(34, 211, 238, 0.8);
        }

        .bottom-nav {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(15px);
            padding: 10px 30px;
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            gap: 20px;
            z-index: 5000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .bottom-nav a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            padding: 8px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .bottom-nav a.active {
            color: var(--white);
            background: var(--primary);
            box-shadow: 0 0 15px rgba(14, 165, 233, 0.4);
        }
        footer {
            margin-top: 0 !important;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="caustics"></div>
    <div class="water-overlay"></div>
    <div class="water-particles" id="bubbleContainer"></div>

    <header class="journey-header">
        <div class="journey-header-content">
            <h1>Let's Wash Your Clothes</h1>
            <span class="tagline">Interactive Journey</span>
        </div>
        <div class="hud-counter">
            CLEANED: <span id="cleanCount">0</span>
        </div>
    </header>

    <div class="journey-container">
        <!-- Section: Surface / Selection -->
        <div class="scroll-section" id="section1">
            <div class="section-info">
                <h2>Sort Your Clothes</h2>
                <p>Tap the floating clothes around you to start the cleaning process at Wash & Go headquarters!</p>
            </div>
            
            <div class="clothing-container">
                <!-- Shirt -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 12%; left: 10%; --duration: 10s; --dx: 40px; --dy: -30px; --dr: 15deg;">
                    <svg class="clothing-svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                    </svg>
                </div>
                <!-- Pants -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 22%; right: 15%; --duration: 12s; --dx: -50px; --dy: -20px; --dr: -10deg;">
                    <svg class="clothing-svg" width="110" height="110" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 22h6v-8h2v8h6L17 2H7L5 22z"/>
                    </svg>
                </div>
                <!-- Socks Left -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 8%; left: 45%; --duration: 8s; --dx: 20px; --dy: -60px; --dr: 30deg;">
                    <svg class="clothing-svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 2v5.5a2.5 2.5 0 0 1-5 0V2h5z"/>
                    </svg>
                </div>
                <!-- Socks Right -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 15%; right: 35%; --duration: 9s; --dx: -30px; --dy: -45px; --dr: -20deg;">
                    <svg class="clothing-svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2v5.5a2.5 2.5 0 0 0 5 0V2h-5z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Section: Washing -->
        <div class="scroll-section" id="section2">
            <div class="section-info">
                <h2>Washing Process</h2>
                <p>Intense water aeration is in progress. Tap the fast-spinning clothes inside this whirlpool!</p>
            </div>

            <div class="clothing-container">
                <!-- Hoodie -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 10%; left: 15%; --duration: 11s; --dx: 60px; --dy: -20px; --dr: 12deg;">
                    <svg class="clothing-svg" width="110" height="110" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10l1-2 3-5h8l3 5 1 2v10c0 1.1-.9 2-2 2H6a2 2 0 0 1-2-2V10z"/>
                    </svg>
                </div>
                <!-- Skirt -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 18%; right: 10%; --duration: 14s; --dx: -40px; --dy: -50px; --dr: -15deg;">
                    <svg class="clothing-svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 3h14l2 18H3L5 3z"/>
                    </svg>
                </div>
                <!-- Vest -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 5%; right: 48%; --duration: 10s; --dx: 30px; --dy: -30px; --dr: 8deg;">
                    <svg class="clothing-svg" width="100" height="100" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L8 4v4h8V4l-4-2zM4 10v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10H4z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Section: Drying -->
        <div class="scroll-section" id="section3">
            <div class="section-info">
                <h2>Flash Drying</h2>
                <p>Stains and water are perfectly lifted. One last touch to ensure everything is flash-dried!</p>
            </div>
            
            <div class="clothing-container">
                <!-- Fabric -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 15%; left: 22%; --duration: 13s; --dx: 20px; --dy: -40px; --dr: 20deg;">
                    <svg class="clothing-svg" width="110" height="110" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3h18v18H3V3z"/>
                    </svg>
                </div>
                <!-- Shorts -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 8%; right: 28%; --duration: 9s; --dx: -45px; --dy: -30px; --dr: -10deg;">
                    <svg class="clothing-svg" width="105" height="105" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 2h14l-1 10h-4v4h-4v-4H6L5 2z"/>
                    </svg>
                </div>
                <!-- Blanket -->
                <div class="floating-item" onclick="collectItem(this)" style="bottom: 12%; left: 48%; --duration: 15s; --dx: 50px; --dy: -25px; --dr: 15deg;">
                    <svg class="clothing-svg" width="125" height="125" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Section: Done -->
        <div class="scroll-section" id="section4" style="height: auto; padding-bottom: 100px;">
            <div class="section-info">
                <h2>Oxygen & Freshness!</h2>
                <p>Your clothes are back to their peak performance. Fragrant, clean, and high-energy.</p>
                <div style="margin-top: 40px;">
                    <a href="index.php" class="btn-primary" style="text-decoration: none; display: inline-block;">BACK TO BASE</a>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-down">SCROLL DOWN TO DIVE INTO CLEANLINESS</div>

    <div class="depth-indicator">
        <div class="depth-line"></div>
        <div class="depth-line"></div>
        <div class="depth-line"></div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        let cleanCount = 0;

        function createBubbles() {
            const container = document.getElementById('bubbleContainer');
            const bubbleCount = 40;
            for (let i = 0; i < bubbleCount; i++) {
                const bubble = document.createElement('div');
                bubble.className = 'bubble';
                const size = Math.random() * 50 + 15 + 'px';
                bubble.style.width = size;
                bubble.style.height = size;
                bubble.style.left = Math.random() * 100 + '%';
                bubble.style.animationDuration = Math.random() * 8 + 10 + 's';
                bubble.style.animationDelay = Math.random() * 15 + 's';
                container.appendChild(bubble);
            }
        }
        createBubbles();

        function collectItem(element) {
            if (element.classList.contains('collecting')) return;
            
            element.classList.add('collecting');

            // Fly to HUD effect
            const rect = element.getBoundingClientRect();
            const counter = document.getElementById('cleanCount');
            const hud = document.querySelector('.hud-counter');
            const counterRect = hud.getBoundingClientRect();

            const targetX = counterRect.left + counterRect.width / 2;
            const targetY = counterRect.top + counterRect.height / 2;

            const flyX = targetX - (rect.left + rect.width / 2);
            const flyY = targetY - (rect.top + rect.height / 2);

            element.style.transform = `translate(${flyX}px, ${flyY}px) scale(0.1) rotate(720deg)`;
            element.style.opacity = '0';

            setTimeout(() => {
                cleanCount++;
                document.getElementById('cleanCount').innerText = cleanCount;
                element.style.display = 'none';
                
                // Pulse effect on counter
                hud.style.transform = 'scale(1.1)';
                setTimeout(() => hud.style.transform = 'scale(1)', 200);
            }, 800);

            // Create sparkle effect
            for (let i = 0; i < 15; i++) {
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.style.left = (rect.left + rect.width / 2) + 'px';
                sparkle.style.top = (rect.top + rect.height / 2) + 'px';
                
                const dx = (Math.random() - 0.5) * 500 + 'px';
                const dy = (Math.random() - 0.5) * 500 + 'px';
                sparkle.style.setProperty('--dx', dx);
                sparkle.style.setProperty('--dy', dy);
                
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 1200);
            }
        }

        window.addEventListener('scroll', () => {
            const scrollPercent = window.scrollY / (document.documentElement.scrollHeight - window.innerHeight);
            const scrollDown = document.querySelector('.scroll-down');
            
            if (scrollPercent > 0.9) {
                if (scrollDown) scrollDown.style.opacity = '0';
            } else {
                if (scrollDown) scrollDown.style.opacity = '1';
            }

            // Interactive depth scaling for bubbles
            const bubbles = document.querySelectorAll('.bubble');
            bubbles.forEach(b => {
                b.style.transform = `scale(${1 + scrollPercent * 1})`;
                b.style.filter = `blur(${scrollPercent * 3}px)`;
            });
        });
    </script>

    <?php include 'footer.php'; ?>
