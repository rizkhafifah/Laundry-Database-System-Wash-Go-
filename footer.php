<!-- Footer -->
<footer class="mt-20 border-t border-white/5 bg-slate-950 text-center overflow-hidden relative">
    <style>
        /* Clothesline Redesign */
        .clothesline-wrapper {
            position: relative;
            padding: 80px 0 40px;
            background: linear-gradient(to bottom, transparent, rgba(14, 165, 233, 0.05));
            overflow: hidden;
            width: 100%;
        }
        .rope {
            position: absolute;
            top: 78px; /* Adjusted to align with pins */
            left: -5%;
            width: 110%;
            height: 2px;
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(2deg);
            z-index: 1;
        }
        .pole {
            position: absolute;
            top: 20px;
            left: 5%;
            width: 14px;
            height: 140px;
            background: #1e293b;
            border-radius: 4px;
            z-index: 2;
            box-shadow: 4px 0 15px rgba(0,0,0,0.5);
        }
        .pole::after {
            content: '';
            position: absolute;
            top: 58px; /* Adjusted to follow rope tilt */
            left: -6px;
            width: 26px;
            height: 5px;
            background: #334155;
            border-radius: 2px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        .clothes-hang {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 1.25rem;
            padding-left: 10%;
            position: relative;
            z-index: 2;
            transform: rotate(2deg);
        }
        .cloth-item {
            position: relative;
            animation: sway-new 4s infinite ease-in-out alternate;
            transform-origin: top center;
            filter: drop-shadow(0 8px 12px rgba(0,0,0,0.6));
        }
        .cloth-item svg {
            fill: #0c4a6e;
            stroke: #0ea5e9;
            stroke-width: 0.5;
            transition: all 0.3s;
        }
        .cloth-item:hover svg {
            fill: #0ea5e9;
            filter: drop-shadow(0 0 10px #0ea5e9);
        }
        /* Clothespins - Made longer to stay attached during sway */
        .cloth-item::before, .cloth-item::after {
            content: '';
            position: absolute;
            top: -10px;
            width: 4px;
            height: 16px;
            background: #64748b;
            border-radius: 2px;
            border: 1px solid rgba(0,0,0,0.2);
            z-index: 2;
        }
        .cloth-item::before { left: 25%; }
        .cloth-item::after { right: 25%; }

        @keyframes sway-new {
            from { transform: rotate(-3deg) translateY(0); }
            to { transform: rotate(3deg) translateY(3px); }
        }
    </style>
    <!-- Glowing Animation Section -->
    <div class="footer-animation">
        <div class="bubble-text-container">
            <div class="bubble-text" id="footer-text-wash">
                <span>W</span><span>A</span><span>S</span><span>H</span>
            </div>
            <div class="footer-icon-glow">
                <i data-lucide="washing-machine" class="washing-machine-icon"></i>
            </div>
            <div class="bubble-text" id="footer-text-go">
                <span>G</span><span>O</span>
            </div>
        </div>
    </div>

    <!-- Info Section -->
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 text-left relative z-10 pt-16 border-t border-white/5 mt-[-1px]">
        <div class="flex flex-col gap-4">
            <a href="#" class="flex items-center gap-2 group">
                <i data-lucide="washing-machine" class="text-blue-500 w-8 h-8"></i>
                <span class="text-2xl font-black text-slate-100">Wash & Go</span>
            </a>
            <p class="text-slate-400 text-sm leading-relaxed">
                Future laundry solutions. <span class="pulse font-bold">Clean, Fast, and Professional</span>.
            </p>
        </div>
        <div>
            <h4 class="text-lg font-bold text-slate-100 mb-6">Services</h4>
            <ul class="text-slate-400 text-sm space-y-3">
                <li><a href="services.php" class="hover:text-blue-400 transition-colors">Dry Clean</a></li>
                <li><a href="services.php" class="hover:text-blue-400 transition-colors">Full Wash</a></li>
                <li><a href="services.php" class="hover:text-blue-400 transition-colors">Iron Only</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-lg font-bold text-slate-100 mb-6">Contact</h4>
            <ul class="text-slate-400 text-sm space-y-3">
                <li class="flex items-center gap-3"><i data-lucide="phone" class="w-4 h-4 text-blue-400"></i> +62 812 345 678</li>
                <li class="flex items-center gap-3"><i data-lucide="mail" class="w-4 h-4 text-blue-400"></i> hello@washngo.id</li>
            </ul>
        </div>
        <div>
            <h4 class="text-lg font-bold text-slate-100 mb-6">Social</h4>
            <div class="flex gap-4">
                <a href="https://instagram.com" target="_blank" class="w-10 h-10 glass rounded-lg flex items-center justify-center hover:bg-gradient-to-tr hover:from-yellow-400 hover:via-pink-500 hover:to-purple-600 transition-all cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                </a>
                <a href="https://wa.me/62812345678" target="_blank" class="w-10 h-10 glass rounded-lg flex items-center justify-center hover:bg-green-600 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                </a>
            </div>
        </div>
        </div>
    </div>

    <!-- Redesigned Clothesline Illustration -->
    <div class="clothesline-wrapper">
        <div class="pole"></div>
        <div class="rope"></div>
        <div class="clothes-hang">
            <!-- Undershirt -->
            <div class="cloth-item" style="animation-delay: 0.1s;">
                <svg width="45" height="55" viewBox="0 0 24 24">
                    <path d="M7 2h10l2 6v14H5V8l2-6zM9 4L7 8h10l-2-4H9z"/>
                </svg>
            </div>
            <!-- T-Shirt -->
            <div class="cloth-item" style="animation-delay: 0.4s;">
                <svg width="55" height="50" viewBox="0 0 24 24">
                    <path d="M6 4h12l3 3-1 4-2-1v10H6V10L4 11l-1-4 3-3z"/>
                </svg>
            </div>
            <!-- Large Fabric/Towel -->
            <div class="cloth-item" style="animation-delay: 0.7s;">
                <svg width="65" height="45" viewBox="0 0 24 24">
                    <path d="M4 4h16v16H4z"/>
                </svg>
            </div>
            <!-- Shorts -->
            <div class="cloth-item" style="animation-delay: 0.2s;">
                <svg width="40" height="45" viewBox="0 0 24 24">
                    <path d="M5 4h14l-1 12h-5v-4h-2v4H6L5 4z"/>
                </svg>
            </div>
            <!-- Dress -->
            <div class="cloth-item" style="animation-delay: 1.1s;">
                <svg width="50" height="65" viewBox="0 0 24 24">
                    <path d="M9 2l-2 4-3 14h16l-3-14-2-4H9z"/>
                </svg>
            </div>
            <!-- Small Item/Sock -->
            <div class="cloth-item" style="animation-delay: 1.5s;">
                <svg width="25" height="40" viewBox="0 0 24 24">
                    <path d="M10 4h4v12h4v4h-8V4z"/>
                </svg>
            </div>
            <!-- Another Shirt -->
            <div class="cloth-item" style="animation-delay: 0.9s;">
                <svg width="50" height="50" viewBox="0 0 24 24">
                    <path d="M6 4h12l2 4v14H4V8l2-4z"/>
                </svg>
            </div>
            <!-- Wide Towel -->
            <div class="cloth-item" style="animation-delay: 1.3s;">
                <svg width="70" height="40" viewBox="0 0 24 24">
                    <path d="M2 5h20v14H2z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="mt-8 text-xs text-slate-600 pb-8">&copy; 2024 Wash & Go Premium Laundry. All Rights Reserved.</div>
</footer>

<script>
    lucide.createIcons();
    const washSpans = document.querySelectorAll('#footer-text-wash span');
    const goSpans = document.querySelectorAll('#footer-text-go span');
    
    washSpans.forEach((span, i) => {
        span.style.animationDelay = `${i * 0.15}s`;
    });
    
    goSpans.forEach((span, i) => {
        // Delay GO spans to start after WASH
        span.style.animationDelay = `${(washSpans.length + i) * 0.15 + 0.5}s`;
    });
</script>
</body>
</html>
