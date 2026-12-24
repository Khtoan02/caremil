<?php
/**
 * Template Name: Trang CareMIL
 * Template Post Type: page
 * Description: Trang Sản phẩm với thiết kế đầy đủ
 *
 * @package Caremil
 */
?>
<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareMIL - Dinh Dưỡng Chuyên Biệt cho Trẻ Đặc Biệt</title>
    <meta name="description" content="Thức uống dinh dưỡng thực vật CareMIL - Công thức không Gluten, không Casein, không Lactose, hỗ trợ tiêu hóa dịu nhẹ và bổ sung 23 vitamin & khoáng chất.">
    <?php wp_head(); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            navy: '#1a4f8a',
                            blue: '#4cc9f0',
                            gold: '#ffd166',
                            soft: '#e0fbfc',
                            cream: '#fffdf2',
                            pink: '#ef476f',
                            green: '#4ade80',
                            metal: '#C5A028' 
                        }
                    },
                    fontFamily: {
                        sans: ['Quicksand', 'sans-serif'],
                        display: ['Baloo 2', 'cursive'],
                    },
                    animation: {
                        'float': 'float 4s ease-in-out infinite',
                        'bounce-slow': 'bounce 3s infinite',
                        'wiggle': 'wiggle 1s ease-in-out infinite',
                        'spin-slow': 'spin 10s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-15px)' },
                        },
                        wiggle: {
                            '0%, 100%': { transform: 'rotate(-3deg)' },
                            '50%': { transform: 'rotate(3deg)' },
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(76, 201, 240, 0.3)',
                    }
                }
            }
        }
    </script>
    <style>
        /* --- General Styles --- */
        body/* Space for disclaimer bar */
        .nutrition-table th { font-family: 'Baloo 2', cursive; color: #1a4f8a; white-space: nowrap; }
        .nutrition-table td { font-family: 'Quicksand', sans-serif; font-weight: 600; }
        .overflow-x-auto { -webkit-overflow-scrolling: touch; scrollbar-width: thin; }
        
        /* Shared Nav */
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #ffd166;
            transition: width 0.3s;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        
        /* Mobile Menu */
        #mobile-menu { transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out; max-height: 0; opacity: 0; overflow: hidden; }
        #mobile-menu.open { max-height: 400px; opacity: 1; }
        
        /* Modal & Reveals */
        #expert-modal, #trial-modal { background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(5px); }
        .modal-show { display: flex; animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        /* Scroll Reveal */
        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
        .reveal.active { opacity: 1; transform: translateY(0); }
        
        /* Utilities */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .tab-btn { transition: all 0.3s ease; }
        .tab-btn.active { background-color: #4cc9f0; color: white; box-shadow: 0 4px 10px rgba(76, 201, 240, 0.3); }
        .tab-content { display: none; animation: fadeIn 0.5s ease; }
        .tab-content.active { display: block; }
        
        .sticker { background: white; border: 3px solid #f0f4f8; border-radius: 24px; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .sticker:hover { transform: translateY(-5px); border-color: #ffd166; box-shadow: 0 10px 20px rgba(255, 209, 102, 0.2); }
        .disclaimer-bar { background: #fff3cd; color: #856404; font-size: 0.75rem; padding: 0.5rem 0; border-bottom: 1px solid #ffeeba; overflow: hidden; white-space: nowrap; position: relative; }
        .disclaimer-wrapper { display: flex; width: fit-content; }
        .disclaimer-content { display: inline-flex; animation: marquee 40s linear infinite; }
        .disclaimer-content span { display: inline-block; padding-right: 4rem; white-space: nowrap; }
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-50%); }
        }
        /* Mobile Responsive for Disclaimer Bar */
        @media (max-width: 768px) {
            .disclaimer-bar { font-size: 0.65rem; padding: 0.4rem 0; }
            .disclaimer-content span { padding-right: 2.5rem; }
            .disclaimer-content { animation-duration: 35s; }
        }
        @media (max-width: 480px) {
            .disclaimer-bar { font-size: 0.6rem; padding: 0.35rem 0; }
            .disclaimer-content span { padding-right: 2rem; }
            .disclaimer-content { animation-duration: 30s; }
        }
        
        /* Form Styles (CareMIL Theme) */
        .form-input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 2px solid #e0fbfc; /* Soft Blue Border */
            background-color: #f8fafc;
            outline: none;
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
            color: #1a4f8a;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #4cc9f0;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(76, 201, 240, 0.1);
        }
        .form-input::placeholder { color: #94a3b8; font-weight: 500; }
        .form-label {
            color: #1a4f8a; /* Brand Navy */
            font-weight: 700;
            margin-bottom: 6px;
            display: block;
            font-size: 0.95rem;
        }
        .gold-gradient-btn {
            background: linear-gradient(to bottom, #ffd166, #f59e0b); /* Brand Gold */
            color: #1a4f8a;
            font-weight: 800;
            text-transform: uppercase;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 2px solid #fff;
        }
        .gold-gradient-btn:hover {
            background: linear-gradient(to bottom, #f59e0b, #ffd166);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px rgba(255, 209, 102, 0.4);
        }
        
        /* --- Gut Simulation Animations --- */
        @keyframes organicSway { 
            0% { transform: rotate(0deg) skewX(0deg); } 
            25% { transform: rotate(2deg) skewX(1deg); } 
            50% { transform: rotate(0deg) skewX(0deg); } 
            75% { transform: rotate(-2deg) skewX(-1deg); } 
            100% { transform: rotate(0deg) skewX(0deg); } 
        }
        @keyframes floatChaos { 
            0% { transform: translate(0, 0) rotate(0deg); } 
            20% { transform: translate(5px, -3px) rotate(15deg); } 
            40% { transform: translate(-4px, 5px) rotate(-10deg); } 
            60% { transform: translate(3px, 4px) rotate(5deg); } 
            80% { transform: translate(-3px, -4px) rotate(-15deg); } 
            100% { transform: translate(0, 0) rotate(0deg); } 
        }
        @keyframes flowRight { 
            0% { transform: translateX(-100px) translateY(0) rotate(0deg); opacity: 0; } 
            10% { opacity: 0.5; } 90% { opacity: 0.5; } 
            100% { transform: translateX(120vw) translateY(20px) rotate(180deg); opacity: 0; } 
        }
        @keyframes battleFlow { 0% { left: -20%; } 100% { left: 120%; } }
        @keyframes neutralizeToxin { 
            0% { transform: scale(1) rotate(0deg); opacity: 1; } 
            40% { transform: scale(1) rotate(0deg); } 
            50% { transform: scale(0.8); filter: brightness(1.5); } 
            100% { transform: scale(0); opacity: 0; } 
        }
        @keyframes antibodyBind { 
            0% { transform: translate(60px, -40px) rotate(30deg); opacity: 0; } 
            30% { opacity: 1; } 
            40% { transform: translate(2px, 2px) rotate(0deg); } 
            50% { transform: translate(0, 0) scale(1.1); filter: drop-shadow(0 0 8px white); } 
            100% { transform: translate(0, 0) scale(0); opacity: 0; } 
        }
        @keyframes softGlow { 
            0%, 45% { opacity: 0; transform: scale(0.5); } 
            50% { opacity: 0.8; transform: scale(1.5); background-color: rgba(255, 255, 255, 0.8); box-shadow: 0 0 15px white; } 
            100% { opacity: 0; transform: scale(2); } 
        }
        
        .particle { position: absolute; transition: top 3s cubic-bezier(0.4, 0, 0.2, 1); animation: floatChaos 4s infinite ease-in-out; z-index: 15; }
        .particle.leaking { top: 120% !important; z-index: 50; transition: top 2s ease-in !important; }
        .blood-cell { 
            position: absolute; 
            background: radial-gradient(circle at 30% 30%, #ff6b6b, #991b1b); 
            border-radius: 45% 55% 50% 50% / 45% 50% 55% 55%; 
            box-shadow: inset -2px -2px 6px rgba(0,0,0,0.2); 
            animation-name: flowRight; 
            animation-timing-function: linear; 
            animation-iteration-count: infinite; 
        }
        .cell-container { transform-origin: bottom center; }
        .cell-body { 
            width: 100%; height: 120%; border: 2px solid; border-bottom: none; position: relative; 
            transition: background-color 1s ease, border-color 1s ease; 
            background-image: linear-gradient(to bottom, rgba(255,255,255,0.6), rgba(255,255,255,0.1)); 
            border-top-left-radius: 30px; border-top-right-radius: 30px; 
            transform-origin: bottom center; animation: organicSway 6s infinite ease-in-out; 
        }
        .mode-normal .cell-body { background-color: #fce7f3; border-color: #fbcfe8; } 
        .mode-normal .cell-nucleus { background-color: #db2777; } 
        .mode-normal .tight-junction { opacity: 1; height: 40%; top: 20%; background-color: #3b82f6; width: 3px; box-shadow: 0 0 5px #60a5fa; }
        .mode-leaky #mucosal-cells { gap: 20px; } 
        .mode-leaky .cell-body { background-color: #fee2e2; border-color: #fca5a5; animation-duration: 3s; }
        .mode-leaky .cell-nucleus { background-color: #b91c1c; }
        .mode-leaky .tight-junction { opacity: 0; height: 0; }
        .battle-pair { position: absolute; animation-name: battleFlow; animation-timing-function: linear; animation-iteration-count: infinite; display: flex; align-items: center; justify-content: center; width: 100px; height: 100px; }
        .toxin-target { animation: neutralizeToxin linear infinite; z-index: 10; }
        .antibody-actor { position: absolute; animation: antibodyBind linear infinite; z-index: 20; width: 30px; height: 30px; }
        .antibody-svg { width: 100%; height: 100%; fill: none; stroke: #60a5fa; stroke-width: 4; stroke-linecap: round; stroke-linejoin: round; filter: drop-shadow(0 0 2px rgba(37, 99, 235, 0.5)); }
        .glow-effect { position: absolute; width: 40px; height: 40px; border-radius: 50%; animation: softGlow linear infinite; pointer-events: none; z-index: 5; }
    </style>
    
</head>
<body class="bg-brand-cream text-gray-600 font-sans selection:bg-brand-gold selection:text-white">

    <!-- Legal Disclaimer Bar -->
    <div class="fixed bottom-0 left-0 w-full z-[60] disclaimer-bar font-bold">
        <div class="disclaimer-wrapper">
            <div class="disclaimer-content">
                <span>⚠ Sản phẩm này là thực phẩm tự nhiên, không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh.</span>
                <span>💚 Sữa mẹ là thức ăn tốt nhất cho sức khỏe và sự phát triển toàn diện của trẻ sơ sinh và trẻ nhỏ.</span>
            </div>
            <div class="disclaimer-content">
                <span>⚠ Sản phẩm này là thực phẩm tự nhiên, không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh.</span>
                <span>💚 Sữa mẹ là thức ăn tốt nhất cho sức khỏe và sự phát triển toàn diện của trẻ sơ sinh và trẻ nhỏ.</span>
            </div>
        </div>
    </div>

    <!-- 1. NAVIGATION -->
    <?php get_template_part( 'template-parts/navbar' ); ?>

    <!-- 2. HERO SECTION -->
    <header class="relative pt-32 pb-16 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-blue-50 via-white to-brand-cream -z-20"></div>
        <div class="absolute top-20 -left-10 text-brand-blue opacity-20 text-6xl lg:text-8xl animate-bounce-slow"><i class="fas fa-cloud"></i></div>
        <div class="absolute top-40 right-0 text-brand-gold opacity-30 text-5xl lg:text-7xl animate-float"><i class="fas fa-sun"></i></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col-reverse lg:flex-row items-center gap-10 lg:gap-20">
                <div class="lg:w-1/2 text-center lg:text-left reveal active space-y-6">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-brand-blue/30 text-brand-navy font-bold shadow-sm text-sm lg:text-base mx-auto lg:mx-0">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Công thức chuyên biệt (Specially Formulated)
                    </div>
                    <h1 class="text-3xl md:text-5xl lg:text-6xl font-display font-black text-brand-navy leading-tight lg:leading-none tracking-tight">
                        Dinh Dưỡng Thực Vật <br>
                        <span class="text-brand-blue relative inline-block mt-2 lg:mt-0">
                            Cho Trẻ Đặc Biệt
                            <svg class="absolute w-full h-3 -bottom-2 left-0 text-brand-gold" viewBox="0 0 200 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.00025 6.99997C33.5003 3.49997 73.5002 -2.00003 198 3.99999" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>
                        </span>
                    </h1>
                    <p class="text-lg md:text-xl text-gray-600 font-medium leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Thức uống dinh dưỡng từ thực vật dịu nhẹ — kết hợp đạm đậu Hà Lan phân lập, gạo nảy mầm, dầu MCT, chất xơ FOS &amp; Fibregum™, lợi khuẩn kép và 23 vitamin &amp; khoáng chất.
                        <br>
                        <strong>Gluten Free • Casein Free • Lactose Free • Soy Free</strong>
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4">
                        <a href="#thanh-phan" class="bg-brand-navy text-white text-lg font-bold py-4 px-8 rounded-full shadow-lg hover:bg-brand-blue transition-all duration-300 flex items-center justify-center gap-2 w-full sm:w-auto">
                            <i class="fas fa-flask"></i>
                            Xem Thành Phần
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=61582136323865" target="_blank" rel="noopener" class="bg-white text-brand-navy border-2 border-brand-gold text-lg font-bold py-4 px-8 rounded-full hover:bg-brand-gold hover:text-white transition-all duration-300 flex items-center justify-center gap-2 w-full sm:w-auto shadow-md group">
                            <i class="fas fa-comments animate-pulse"></i> 
                            Tư vấn
                        </a>
                    </div>

                    <div class="pt-4 flex flex-wrap justify-center lg:justify-start gap-3 text-sm font-bold text-brand-navy/80">
                        <div class="flex items-center gap-2 bg-white/80 px-4 py-2 rounded-xl border border-blue-50 shadow-sm"><i class="fas fa-shield-alt text-brand-blue"></i> Tiêu Hóa Êm Dịu</div>
                        <div class="flex items-center gap-2 bg-white/80 px-4 py-2 rounded-xl border border-blue-50 shadow-sm"><i class="fas fa-capsules text-purple-500"></i> 23 Vitamin &amp; Khoáng</div>
                        <div class="flex items-center gap-2 bg-white/80 px-4 py-2 rounded-xl border border-blue-50 shadow-sm"><i class="fas fa-leaf text-green-500"></i> Không Đường Bổ Sung</div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 relative reveal delay-200 text-center w-full max-w-md lg:max-w-full mx-auto">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[350px] lg:w-[600px] h-[350px] lg:h-[600px] bg-gradient-to-tr from-brand-soft to-white rounded-full filter blur-3xl -z-10 opacity-80"></div>
                    
                    <div class="relative inline-block">
                        <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Hop-sua.png" 
                             onerror="this.src='https://placehold.co/600x600/e0fbfc/1a4f8a?text=CareMIL+Product&font=baloo2'" 
                             alt="Hộp bột dinh dưỡng CareMIL - Plant Based" 
                             class="w-full h-auto max-h-[350px] lg:max-h-[500px] object-contain drop-shadow-2xl transform hover:scale-105 transition duration-500 relative z-10">
                        
                        <!-- Sachet Image -->
                        <div class="absolute -bottom-3 lg:bottom-4 -left-4 lg:-left-16 w-40 lg:w-64 transform rotate-6 hover:rotate-0 transition duration-500 z-20 group">
                            <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Goi-sua.png" 
                                 alt="Gói tiện lợi CareMIL" 
                                 class="w-full drop-shadow-xl group-hover:scale-110 transition">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none"><svg class="relative block w-[calc(100%+1.3px)] h-[60px] lg:h-[120px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#ffffff"></path></svg></div>
    </header>

    <!-- 2.5. BRAND STORY + QUICK PILLAR SHELF -->
    <section id="cau-chuyen" class="py-16 lg:py-24 bg-gradient-to-b from-white via-brand-cream/60 to-white relative overflow-hidden">
        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <!-- Story Image (Left) -->
                <div class="lg:col-span-5 reveal">
                    <div class="relative">
                        <img src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/story-caremil.webp"
                             alt="CareMIL - Dinh dưỡng thực vật dịu nhẹ từ thiên nhiên"
                             class="w-full h-auto object-contain transform hover:scale-105 transition duration-700">
                    </div>
                </div>

                <!-- Story Copy (Right) -->
                <div class="lg:col-span-7 space-y-5 reveal delay-200">
                    <span class="inline-block py-1 px-4 rounded-full bg-brand-gold/20 text-brand-navy font-bold text-xs lg:text-sm tracking-wider uppercase border border-brand-gold/30">
                        Câu Chuyện CareMIL
                    </span>
                    <h2 class="text-2xl md:text-4xl lg:text-5xl font-display font-black text-brand-navy leading-tight">
                        Dinh dưỡng công thức thực vật <br>
                        <span class="text-brand-blue">Trọn vẹn &amp; dịu nhẹ từ thiên nhiên</span>
                    </h2>
                    <div class="space-y-4 text-gray-600 text-sm md:text-base lg:text-lg leading-relaxed">
                        <p>
                            Với nhiều trẻ nhỏ có hệ tiêu hóa nhạy cảm hoặc cần chế độ ăn hạn chế đạm sữa động vật (<strong>Casein</strong>), đường sữa (<strong>Lactose</strong>) hay <strong>Gluten</strong>, mỗi ly sữa hàng ngày đôi khi lại trở thành nỗi băn khoăn của ba mẹ.
                        </p>
                        <p>
                            <strong>Dawn Bridge® CareMIL</strong> được phát triển như một giải pháp thay thế tinh tế từ nền <strong>đạm đậu Hà Lan phân lập (Pea Protein Isolate)</strong> và <strong>gạo nảy mầm (Germinated Rice)</strong> — cung cấp năng lượng sạch, vị Vanilla thơm nhẹ, <strong>không đường tinh luyện bổ sung</strong> và <strong>không chứa đậu nành</strong>.
                        </p>
                        <p>
                            Bổ sung thêm hệ chất xơ hòa tan kép (<strong>FOS, Fibregum™ từ Nexira – Pháp &amp; chất xơ sắn</strong>), 2 chủng lợi khuẩn <strong>Lactobacillus acidophilus NCFM &amp; Bifidobacterium lactis Bi-07</strong> cùng <strong>23 vitamin &amp; khoáng chất</strong> thiết yếu, CareMIL đồng hành cùng hành trình tiêu hóa êm dịu và phát triển toàn diện mỗi ngày.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SCIENTIFIC: GUT-BRAIN & LEAKY GUT -->
    <section id="khoa-hoc" class="py-16 lg:py-24 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4 lg:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center mb-14 lg:mb-20">
                <!-- Left: Content from 8099 -->
                <div class="lg:col-span-7 space-y-6 reveal">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-block py-1 px-3 rounded-full bg-teal-600 text-white font-bold text-xs tracking-wider uppercase">Hệ Tiêu Hóa Êm Dịu</span>
                        <span class="inline-block py-1 px-3 rounded-full bg-brand-blue/15 text-brand-navy font-bold text-xs tracking-wider uppercase">Kết Nối Ruột – Não</span>
                    </div>
                    <h2 class="text-2xl md:text-4xl lg:text-5xl font-display font-black text-brand-navy leading-tight">
                        Tại sao chọn công thức <br>
                        <span class="text-brand-pink">không chứa Gluten</span> &amp; <span class="text-brand-blue">Casein</span>?
                    </h2>
                    <p class="text-sm md:text-base lg:text-lg text-gray-600 leading-relaxed">
                        Một số trẻ nhạy cảm với <strong>Casein</strong> (protein trong sữa động vật) và <strong>Gluten</strong> (protein trong lúa mì, lúa mạch) dễ gặp khó chịu đường ruột như đầy bụng, rối loạn tiêu hóa — từ đó ảnh hưởng đến sự thoải mái và tâm trạng hằng ngày.
                    </p>

                    <!-- 2-Column Comparison Card -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-red-50/80 border border-red-200/80 rounded-2xl p-5">
                            <h3 class="font-display font-bold text-brand-navy text-base mb-3">Đạm động vật / Gluten (với trẻ nhạy cảm)</h3>
                            <ul class="space-y-2 text-sm text-gray-700 list-disc pl-4">
                                <li>Có thể gây đầy bụng, khó chịu tiêu hóa</li>
                                <li>Phản ứng bất dung nạp Casein / Lactose</li>
                                <li>Nguy cơ kích ứng niêm mạc đường ruột</li>
                                <li>Gián tiếp ảnh hưởng ăn ngon &amp; cảm xúc</li>
                            </ul>
                        </div>
                        <div class="bg-teal-50/80 border border-teal-200/80 rounded-2xl p-5">
                            <h3 class="font-display font-bold text-brand-navy text-base mb-3">Giải pháp thực vật CareMIL</h3>
                            <ul class="space-y-2 text-sm text-gray-700 list-disc pl-4">
                                <li>Đạm đậu Hà Lan &amp; gạo nảy mầm dễ dung nạp</li>
                                <li>0% Gluten · 0% Casein · 0% Lactose · 0% Đậu nành</li>
                                <li>Hệ chất xơ kép FOS + Fibregum™ nuôi lợi khuẩn</li>
                                <li>NCFM, Bi-07 &amp; L-glutamine hỗ trợ hàng rào ruột</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 4 Benefit Mini Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3.5 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-brand-blue/15 text-brand-navy font-bold text-xs flex items-center justify-center flex-shrink-0">01</span>
                            <span class="text-xs md:text-sm text-gray-700 font-medium">Hỗ trợ giảm đầy bụng, khó tiêu và rối loạn tiêu hóa thông thường</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3.5 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-brand-blue/15 text-brand-navy font-bold text-xs flex items-center justify-center flex-shrink-0">02</span>
                            <span class="text-xs md:text-sm text-gray-700 font-medium">Bổ sung lợi khuẩn &amp; prebiotic, góp phần cân bằng hệ vi sinh ruột</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3.5 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-brand-blue/15 text-brand-navy font-bold text-xs flex items-center justify-center flex-shrink-0">03</span>
                            <span class="text-xs md:text-sm text-gray-700 font-medium">Cung cấp L-glutamine nuôi dưỡng tế bào niêm mạc ruột khỏe mạnh</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3.5 flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-brand-blue/15 text-brand-navy font-bold text-xs flex items-center justify-center flex-shrink-0">04</span>
                            <span class="text-xs md:text-sm text-gray-700 font-medium">Đồng hành chăm sóc sức khỏe thể chất, ăn ngon và năng lượng bền</span>
                        </div>
                    </div>

                    <p class="text-xs text-gray-400 italic leading-relaxed">
                        * CareMIL là thực phẩm dinh dưỡng bổ sung, không phải thuốc và không thay thế chẩn đoán hay điều trị y khoa đối với các bệnh lý tiêu hóa hoặc rối loạn phát triển thần kinh.
                    </p>
                </div>

                <!-- Right: Downloaded Image -->
                <div class="lg:col-span-5 reveal delay-200">
                    <div class="relative flex items-center justify-center">
                        <img src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/gut-brain-caremil.png"
                             alt="Minh họa hệ tiêu hóa khỏe mạnh và trục ruột – não hài hòa ở trẻ nhỏ"
                             class="w-full h-auto object-contain transform hover:scale-105 transition duration-700">
                    </div>
                </div>
            </div>
            <div class="mx-auto bg-slate-50 rounded-[40px] overflow-hidden shadow-2xl border border-slate-200 mb-16 reveal delay-100">
                <div class="p-4 lg:p-8 text-center bg-white border-b border-slate-100 relative z-10 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-center md:text-left w-full">
                        <h3 class="text-xl md:text-2xl font-display font-bold text-brand-navy flex items-center gap-2 md:justify-start justify-center">
                            <i class="fas fa-microscope text-brand-blue"></i> Mô Phỏng Hàng Rào Niêm Mạc Ruột
                        </h3>
                        <p class="text-sm text-gray-600 mt-2 mb-1 w-full md:text-left text-center">
                            Minh họa trực quan cách hàng rào niêm mạc ruột bảo vệ cơ thể trước Gluten / Casein. Ấn vào nút <strong class="text-brand-pink">Rò Rỉ Ruột</strong> để xem sự khác biệt.
                        </p>
                    </div>
                    <div class="inline-flex bg-slate-100 p-1 rounded-full shadow-inner gap-1">
                        <button onclick="setGutMode('normal')" id="btn-normal" class="flex items-center gap-2 px-4 py-2 rounded-full font-bold text-sm transition-all duration-300 bg-white text-brand-blue shadow-md"><i class="fas fa-check-circle"></i> Ruột Khỏe Mạnh</button>
                        <button onclick="setGutMode('leaky')" id="btn-leaky" class="flex items-center gap-2 px-4 py-2 rounded-full font-bold text-sm transition-all duration-300 text-gray-500 hover:text-gray-800"><i class="fas fa-exclamation-circle"></i> Rò Rỉ Ruột</button>
                    </div>
                </div>
                <div class="relative h-[500px] md:h-[600px] select-none bg-white w-full overflow-hidden" id="gut-visualizer">
                    <div class="absolute top-0 w-full h-[60%] bg-blue-50/30 z-10 overflow-hidden border-b border-blue-100/50">
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-xs font-bold text-brand-navy border border-blue-100 shadow-sm z-20">LÒNG RUỘT (LUMEN)</div>
                        <div class="absolute top-4 right-4 flex flex-col gap-2 text-[10px] md:text-xs font-bold text-slate-500 bg-white/90 p-3 rounded-xl border border-slate-100 z-20 shadow-sm">
                            <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-yellow-400 animate-wiggle"></div> Gluten</div>
                            <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-green-500 animate-wiggle"></div> Độc tố</div>
                            <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-purple-500 animate-wiggle"></div> Vi khuẩn</div>
                            <div class="flex items-center gap-2 border-t pt-1 mt-1"><div class="text-blue-200 text-sm"><i class="fas fa-shield-virus"></i></div> Kháng thể</div>
                        </div>
                        <div id="lumen-particles"></div>
                    </div>
                    <div class="absolute top-[30%] w-full h-[40%] z-0 flex items-end justify-center px-2" style="-webkit-mask-image: linear-gradient(to bottom, black 80%, transparent 100%); mask-image: linear-gradient(to bottom, black 80%, transparent 100%);">
                        <div id="mucosal-cells" class="flex w-full h-full items-end justify-center gap-[1px] transition-all duration-1000"></div>
                    </div>
                    <div class="absolute bottom-0 w-full h-[45%] bg-gradient-to-r from-red-800 via-red-600 to-red-800 z-20 overflow-hidden shadow-[0_-10px_30px_rgba(220,38,38,0.2)]">
                        <!-- Gradient overlay to soften cell base -->
                        <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-white/50 via-red-100/30 to-transparent z-30 pointer-events-none blur-sm"></div>
                        
                        <div class="absolute top-4 left-4 bg-red-900/40 backdrop-blur text-white/90 text-xs font-bold uppercase tracking-widest border border-white/20 px-3 py-1 rounded-full z-20">Dòng Máu (Bloodstream)</div>
                        <div id="blood-cells-bg" class="w-full h-full relative z-0"></div>
                        <div id="immune-zone" class="absolute inset-0 z-10 opacity-0 transition-opacity duration-500 pointer-events-none"></div>
                        <div id="immune-alert" class="absolute bottom-4 right-4 flex flex-col items-end gap-2 z-20 opacity-0 transition-all duration-500 transform translate-y-4">
                            <div class="flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-lg text-xs md:text-sm shadow-lg font-bold animate-pulse border border-red-400"><i class="fas fa-heartbeat"></i><span>HỆ MIỄN DỊCH PHẢN ỨNG (IgG/IgA)!</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="max-w-6xl mx-auto reveal delay-200">
                <h3 id="impact-title" class="text-center text-xl md:text-3xl font-display font-bold text-brand-navy mb-8 transition-all duration-500">
                    <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-bold uppercase mr-2 align-middle border border-green-200"><i class="fas fa-smile"></i> Tích Cực</span> Khi Hệ Tiêu Hóa Khỏe Mạnh &amp; Êm Dịu
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4" id="impact-grid"></div>
            </div>
        </div>
        <script>
            const impactData = { normal: { titleHTML: '<span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-bold uppercase mr-2 align-middle border border-green-200"><i class="fas fa-smile"></i> Tích Cực</span> Khi Hệ Tiêu Hóa Khỏe Mạnh &amp; Êm Dịu', cards: [ { icon: '😌', title: 'Cảm Xúc Thoải Mái', desc: 'Bé vui vẻ, dễ chịu hơn và ít cáu gắt trong sinh hoạt hằng ngày.', colorClass: 'border-green-400', iconBg: 'bg-green-50', iconColor: 'text-green-500' }, { icon: '👀', title: 'Tương Tác Tích Cực', desc: 'Tinh thần cởi mở, chủ động giao tiếp và vui chơi cùng ba mẹ.', colorClass: 'border-green-400', iconBg: 'bg-green-50', iconColor: 'text-green-500' }, { icon: '🛌', title: 'Ngủ Ngon Giấc', desc: 'Cơ thể dễ chịu giúp bé dễ vào giấc và ngủ sâu giấc hơn.', colorClass: 'border-green-400', iconBg: 'bg-green-50', iconColor: 'text-green-500' }, { icon: '🧠', title: 'Tỉnh Táo &amp; Tiếp Thu', desc: 'Năng lượng ổn định giúp bé tập trung và học hỏi mỗi ngày.', colorClass: 'border-green-400', iconBg: 'bg-green-50', iconColor: 'text-green-500' }, { icon: '😋', title: 'Tiêu Hóa Nhẹ Nhàng', desc: 'Bụng êm, hấp thu dưỡng chất tốt và ăn uống ngon miệng hơn.', colorClass: 'border-green-400', iconBg: 'bg-green-50', iconColor: 'text-green-500' } ] }, leaky: { titleHTML: '<span class="bg-red-100 text-red-600 px-4 py-1 rounded-full text-sm font-bold uppercase mr-2 align-middle border border-red-200"><i class="fas fa-exclamation-triangle"></i> Lưu Ý</span> Khi Hàng Rào Ruột Nhạy Cảm Với Gluten / Casein', cards: [ { icon: '😫', title: 'Khó Chịu Tâm Trạng', desc: 'Cơ thể bức bối dễ khiến bé cáu gắt, khó giữ bình tĩnh.', colorClass: 'border-red-400', iconBg: 'bg-red-50', iconColor: 'text-red-500' }, { icon: '🔊', title: 'Nhạy Cảm Giác Quan', desc: 'Dễ bị quá tải trước âm thanh, ánh sáng hoặc môi trường xung quanh.', colorClass: 'border-red-400', iconBg: 'bg-red-50', iconColor: 'text-red-500' }, { icon: '😶', title: 'Giảm Hứng Thú Giao Tiếp', desc: 'Khi bụng không êm, bé thường ít muốn trò chuyện hay tương tác.', colorClass: 'border-red-400', iconBg: 'bg-red-50', iconColor: 'text-red-500' }, { icon: '😵‍💫', title: 'Kém Tập Trung', desc: 'Mệt mỏi tiêu hóa gián tiếp làm giảm sự tỉnh táo và khả năng tiếp thu.', colorClass: 'border-red-400', iconBg: 'bg-red-50', iconColor: 'text-red-500' }, { icon: '🤢', title: 'Đầy Bụng &amp; Khó Tiêu', desc: 'Dễ gặp tình trạng chướng bụng, khó tiêu hoặc đi ngoài thất thường.', colorClass: 'border-red-400', iconBg: 'bg-red-50', iconColor: 'text-red-500' } ] } };
            const gutState = { mode: 'normal' };
            const particleTypes = [ { type: 'gluten', color: 'text-yellow-600 bg-yellow-100 border-yellow-300', icon: '<i class="fas fa-bread-slice"></i>' }, { type: 'toxin', color: 'text-green-700 bg-green-100 border-green-300', icon: '<i class="fas fa-biohazard"></i>' }, { type: 'microbe', color: 'text-purple-700 bg-purple-100 border-purple-300', icon: '<i class="fas fa-bug"></i>' } ];
            function initGutSimulation() {
                const lumen = document.getElementById('lumen-particles'); lumen.innerHTML = ''; const gapPositions = [12, 25, 37, 50, 62, 75, 87];
                for(let i=0; i<45; i++) { const p = document.createElement('div'); const pType = particleTypes[Math.floor(Math.random() * particleTypes.length)]; p.className = `particle absolute w-4 h-4 lg:w-6 lg:h-6 rounded-full flex items-center justify-center border ${pType.color} text-[10px] lg:text-xs shadow-sm z-10`; p.innerHTML = pType.icon; const isLeaker = i % 2 !== 0; if (isLeaker) { const gap = gapPositions[Math.floor(Math.random() * gapPositions.length)]; p.style.left = (gap + (Math.random() * 6 - 3)) + '%'; p.style.top = (Math.random() * 30 + 40) + '%'; p.classList.add('will-leak'); } else { p.style.left = Math.random() * 95 + '%'; p.style.top = Math.random() * 40 + '%'; } p.style.animationDuration = (3 + Math.random() * 4) + 's'; p.style.animationDelay = -Math.random() * 5 + 's'; lumen.appendChild(p); }
                const container = document.getElementById('mucosal-cells'); container.innerHTML = '';
                for(let i=0; i<8; i++) { const cellWrapper = document.createElement('div'); cellWrapper.className = "cell-container relative h-full flex-1 flex flex-col justify-end group min-w-[30px] max-w-[100px]"; const swayDuration = 5 + Math.random() * 3; const swayDelay = -Math.random() * 5; cellWrapper.innerHTML = `${i < 7 ? '<div class="tight-junction absolute -right-[2px] z-30 rounded-full transition-all duration-700"></div>' : ''}<div class="cell-body rounded-t-3xl shadow-inner flex items-center justify-center" style="animation-duration: ${swayDuration}s; animation-delay: ${swayDelay}s;"><div class="absolute -top-2 w-full flex justify-center gap-[2px] overflow-hidden px-1 opacity-60"><div class="w-1 h-2 bg-pink-400 rounded-full"></div><div class="w-1 h-3 bg-pink-400 rounded-full"></div><div class="w-1 h-2 bg-pink-400 rounded-full"></div><div class="w-1 h-3 bg-pink-400 rounded-full"></div></div><div class="cell-nucleus w-3 h-3 lg:w-5 lg:h-5 rounded-full shadow-sm border border-white/30 transition-colors duration-1000"></div></div>`; container.appendChild(cellWrapper); }
                const bloodBg = document.getElementById('blood-cells-bg'); bloodBg.innerHTML = '';
                for(let i=0; i<18; i++) { const rbc = document.createElement('div'); rbc.className = "blood-cell flex items-center justify-center opacity-80"; const size = 15 + Math.random()*25; rbc.style.width = size + 'px'; rbc.style.height = size + 'px'; rbc.style.top = Math.random() * 85 + '%'; rbc.style.animationDuration = (8 + Math.random() * 12) + 's'; rbc.style.animationDelay = -Math.random() * 20 + 's'; rbc.innerHTML = '<div class="w-1/2 h-1/2 bg-red-900/20 rounded-full shadow-inner blur-[1px]"></div>'; bloodBg.appendChild(rbc); }
                const immuneZone = document.getElementById('immune-zone'); immuneZone.innerHTML = '';
                for(let i=0; i<12; i++) { const pair = document.createElement('div'); const enemyType = particleTypes[Math.floor(Math.random() * particleTypes.length)]; pair.className = "battle-pair"; pair.style.top = (5 + Math.random() * 75) + '%'; const duration = 5 + Math.random() * 6; pair.style.animationDuration = duration + 's'; pair.style.animationDelay = -Math.random() * 20 + 's'; pair.innerHTML = `<div class="toxin-target w-8 h-8 rounded-full flex items-center justify-center border-2 ${enemyType.color} bg-white shadow-md z-10" style="animation-duration: ${duration}s">${enemyType.icon}</div><div class="antibody-actor" style="animation-duration: ${duration}s"><svg class="antibody-svg" viewBox="0 0 24 24"><path d="M12 22V12 M12 12L5 5 M12 12L19 5" /></svg></div><div class="glow-effect" style="animation-duration: ${duration}s"></div>`; immuneZone.appendChild(pair); }
            }
            function setGutMode(mode) { gutState.mode = mode; const visualizer = document.getElementById('gut-visualizer'); const btnNormal = document.getElementById('btn-normal'); const btnLeaky = document.getElementById('btn-leaky'); const immuneZone = document.getElementById('immune-zone'); const immuneAlert = document.getElementById('immune-alert');
                if (mode === 'normal') { visualizer.classList.remove('mode-leaky'); visualizer.classList.add('mode-normal'); btnNormal.className = "flex items-center gap-2 px-4 py-2 rounded-full font-bold transition-all bg-white text-brand-blue shadow-md transform scale-105"; btnLeaky.className = "flex items-center gap-2 px-4 py-2 rounded-full font-bold transition-all text-gray-500 hover:text-gray-800 hover:bg-slate-50"; immuneZone.style.opacity = '0'; immuneAlert.style.opacity = '0'; immuneAlert.style.transform = 'translateY(1rem)'; document.querySelectorAll('.particle').forEach(p => { p.classList.remove('leaking'); p.style.transitionDelay = '0s'; });
                } else { visualizer.classList.remove('mode-normal'); visualizer.classList.add('mode-leaky'); btnNormal.className = "flex items-center gap-2 px-4 py-2 rounded-full font-bold transition-all text-gray-500 hover:text-gray-800 hover:bg-slate-50"; btnLeaky.className = "flex items-center gap-2 px-4 py-2 rounded-full font-bold transition-all bg-white text-red-500 shadow-md transform scale-105"; immuneZone.style.opacity = '1'; immuneAlert.style.opacity = '1'; immuneAlert.style.transform = 'translateY(0)'; document.querySelectorAll('.particle.will-leak').forEach(p => { setTimeout(() => { if(gutState.mode === 'leaky') { p.classList.add('leaking'); } }, Math.random() * 5000); }); }
                const data = impactData[mode]; const titleEl = document.getElementById('impact-title'); const gridEl = document.getElementById('impact-grid'); titleEl.style.opacity = '0'; gridEl.style.opacity = '0'; setTimeout(() => { titleEl.innerHTML = data.titleHTML; gridEl.innerHTML = data.cards.map((card, index) => `<div class="bg-white rounded-2xl p-6 text-center border-b-4 ${card.colorClass} shadow-sm hover:-translate-y-1 transition duration-300 ${index === 4 ? 'md:col-span-1 lg:col-span-1 col-span-2' : ''}"><div class="w-14 h-14 mx-auto ${card.iconBg} rounded-full flex items-center justify-center text-3xl mb-3 ${card.iconColor}">${card.icon}</div><h4 class="font-bold text-brand-navy text-base mb-2">${card.title}</h4><p class="text-sm text-gray-600">${card.desc}</p></div>`).join(''); titleEl.style.opacity = '1'; gridEl.style.opacity = '1'; }, 300);
            }
            document.addEventListener('DOMContentLoaded', () => { 
                initGutSimulation(); 
                setGutMode('normal');
            });
        </script>
    </section>

    <!-- 4. SOLUTION: 8 NOs -->
    <section id="cam-ket" class="py-12 lg:py-20 bg-brand-soft/30 relative">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-16 reveal">
                <div class="inline-block bg-white text-brand-navy px-4 py-1 rounded-full text-xs lg:text-sm font-bold mb-3 border border-brand-blue/20">GIẢI PHÁP AN TOÀN TUYỆT ĐỐI</div>
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-display font-black text-brand-navy mb-3">8 Cam Kết "KHÔNG"</h2>
                <p class="text-sm lg:text-lg text-gray-500">Loại bỏ hoàn toàn các tác nhân gây kích ứng đường ruột và thần kinh.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-100"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-blue-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🍞</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">Gluten Free</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Gluten</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-150"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-pink-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">💧</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">Casein Free</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Casein</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-200"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-green-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🌱</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">Soy Free</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Đậu Nành</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-250"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-yellow-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🍬</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">No Added Sugar</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Thêm Đường</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-300"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-orange-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🧀</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">Dairy Free</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Sữa Bò</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-300"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-purple-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🧪</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">No Preservative</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Bảo Quản</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-300"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-red-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🎨</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">No Colouring</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Phẩm Màu</p></div>
                <div class="sticker p-4 lg:p-6 flex flex-col items-center text-center group cursor-pointer reveal delay-300"><div class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-teal-100 flex items-center justify-center mb-3 lg:mb-4 text-2xl lg:text-3xl">🧬</div><h3 class="font-display font-bold text-base lg:text-xl text-brand-navy">Non GMO</h3><p class="text-xs lg:text-sm text-gray-400 font-medium">Không Biến Đổi Gen</p></div>
            </div>
        </div>
    </section>

    <!-- 7. CÔNG BỐ THÀNH PHẦN DINH DƯỠNG CAREMIL -->
    <section id="thanh-phan" class="py-16 lg:py-24 bg-gradient-to-b from-brand-soft/60 via-blue-50/50 to-white relative overflow-hidden">
        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12 reveal">
                <span class="inline-block py-1 px-4 rounded-full bg-white text-brand-blue font-bold text-xs lg:text-sm tracking-wider uppercase border border-brand-blue/20 mb-3">
                    Công Bố Thành Phần Dinh Dưỡng
                </span>
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-display font-black text-brand-navy mb-4">
                    CÔNG BỐ THÀNH PHẦN DINH DƯỠNG CareMIL
                </h2>
                <p class="text-sm lg:text-lg text-gray-600">
                    Lọc theo nhóm chất và chạm vào từng dưỡng chất để xem hàm lượng trên <strong>100g bột</strong> và mỗi <strong>khẩu phần 36g</strong>.
                </p>

                <!-- Filter Bar -->
                <div class="flex flex-wrap justify-center gap-2 lg:gap-3 mt-7" role="group" aria-label="Lọc nhóm dưỡng chất">
                    <button type="button" class="nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-brand-navy text-white shadow-md" data-filter="all">Tất cả (27)</button>
                    <button type="button" class="nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-white text-brand-navy border border-blue-100 hover:bg-blue-50" data-filter="core">Nền &amp; Lợi khuẩn</button>
                    <button type="button" class="nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-white text-brand-navy border border-blue-100 hover:bg-blue-50" data-filter="vitamin">13 Vitamin</button>
                    <button type="button" class="nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-white text-brand-navy border border-blue-100 hover:bg-blue-50" data-filter="mineral">10 Khoáng chất</button>
                    <button type="button" class="nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-white text-brand-navy border border-blue-100 hover:bg-blue-50" data-filter="amino">Acid amin &amp; Choline</button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start max-w-6xl mx-auto">
                <!-- Left: Interactive Nutrient Bubble Cloud -->
                <div class="lg:col-span-7 bg-white/80 backdrop-blur-sm rounded-3xl p-5 lg:p-7 border border-blue-100 shadow-soft">
                    <div id="caremilBubbleCloud" class="flex flex-wrap gap-2.5 lg:gap-3" aria-label="Danh sách các dưỡng chất CareMIL"></div>
                </div>

                <!-- Right: Nutrient Detail Inspector -->
                <aside class="lg:col-span-5 bg-white rounded-3xl p-6 lg:p-8 border-2 border-brand-blue/20 shadow-xl lg:sticky lg:top-28" id="caremilBubbleInspector" aria-live="polite">
                    <span id="cbiCat" class="inline-block px-3 py-1 rounded-full bg-brand-blue/10 text-brand-blue font-bold text-xs uppercase tracking-wider mb-3">Khoáng chất</span>
                    <h3 id="cbiName" class="text-2xl lg:text-3xl font-display font-black text-brand-navy mb-5">Canxi</h3>
                    <div class="grid grid-cols-2 gap-3 mb-5">
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                            <small class="block text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-1">Mỗi 100g bột</small>
                            <strong id="cbi100g" class="text-lg lg:text-xl font-display font-black text-brand-navy">535.7 mg</strong>
                        </div>
                        <div class="bg-blue-50 rounded-2xl p-4 border border-brand-blue/20">
                            <small class="block text-[11px] font-bold text-brand-blue uppercase tracking-wide mb-1">Mỗi 36g / ly</small>
                            <strong id="cbi36g" class="text-lg lg:text-xl font-display font-black text-brand-blue">192.9 mg</strong>
                        </div>
                    </div>
                    <p id="cbiDesc" class="text-sm lg:text-base text-gray-600 leading-relaxed mb-4">
                        Khoáng chất thiết yếu hình thành hệ xương, răng chắc khỏe ở trẻ đang lớn (từ Calcium carbonate &amp; Tricalcium phosphate).
                    </p>
                    <p class="text-xs text-gray-400 italic border-t border-gray-100 pt-3">
                        Nguồn dữ liệu: Bảng công bố thành phần dinh dưỡng CareMIL (Lon 800g · Khẩu phần 36g).
                    </p>
                </aside>
            </div>
        </div>
    </section>

    <!-- 7.5. PRODUCT FORMULA & 3-TAB DECLARATION PANEL -->
    <section id="detail-formula" class="py-16 lg:py-24 bg-gradient-to-b from-white to-blue-50/60 relative overflow-hidden">
        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start max-w-6xl mx-auto">
                <!-- Left Visual: Real Canister & Sachet (matching Hero) -->
                <div class="lg:col-span-5 relative reveal text-center w-full max-w-md lg:max-w-full mx-auto pt-4 lg:pt-8">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[300px] lg:w-[440px] h-[300px] lg:h-[440px] bg-gradient-to-tr from-brand-soft to-white rounded-full filter blur-3xl -z-10 opacity-80"></div>
                    <div class="relative inline-block">
                        <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Hop-sua.png"
                             onerror="this.src='https://placehold.co/600x600/e0fbfc/1a4f8a?text=CareMIL+Product&font=baloo2'"
                             alt="Hộp bột dinh dưỡng CareMIL - Plant Based"
                             class="w-full h-auto max-h-[340px] lg:max-h-[460px] object-contain drop-shadow-2xl transform hover:scale-105 transition duration-500 relative z-10">

                        <!-- Sachet Image -->
                        <div class="absolute -bottom-3 lg:bottom-4 -left-4 lg:-left-12 w-36 lg:w-52 transform rotate-6 hover:rotate-0 transition duration-500 z-20 group">
                            <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Goi-sua.png"
                                 alt="Gói tiện lợi CareMIL"
                                 class="w-full drop-shadow-xl group-hover:scale-110 transition">
                        </div>
                    </div>
                </div>

                <!-- Right: Info + 3-Tab Panel -->
                <div class="lg:col-span-7 reveal delay-200">
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full bg-brand-gold/25 text-brand-navy font-bold text-xs uppercase tracking-wide">Lon 800g</span>
                        <span class="px-3 py-1 rounded-full bg-brand-blue/15 text-brand-blue font-bold text-xs uppercase tracking-wide">Vị Vanilla</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-brand-navy font-bold text-xs uppercase tracking-wide">Số CB: 01/NPF/2026</span>
                    </div>
                    <h2 class="text-2xl md:text-3xl lg:text-4xl font-display font-black text-brand-navy mb-3">
                        CareMIL <span class="text-brand-blue font-bold">Plant-Based Nutrition</span>
                    </h2>
                    <p class="text-sm lg:text-base text-gray-600 leading-relaxed mb-6">
                        Công thức bột pha dinh dưỡng từ đạm đậu Hà Lan phân lập, gạo nảy mầm, dầu thực vật (hướng dương &amp; MCT), chất xơ hòa tan, lợi khuẩn kép và 23 vitamin – khoáng chất.
                    </p>

                    <!-- 3-Tab Bar -->
                    <div class="bg-white rounded-3xl border border-blue-100 shadow-soft overflow-hidden">
                        <div class="flex border-b border-slate-100 bg-slate-50/70 px-3 lg:px-5 pt-3 gap-1 overflow-x-auto" role="tablist" aria-label="Thông số sản phẩm CareMIL">
                            <button type="button" class="formula-tab-btn px-4 py-3 text-xs lg:text-sm font-bold whitespace-nowrap border-b-2 border-brand-gold text-brand-navy bg-white rounded-t-xl" data-formula-tab="ingredients" role="tab" aria-selected="true">Thành phần</button>
                            <button type="button" class="formula-tab-btn px-4 py-3 text-xs lg:text-sm font-bold whitespace-nowrap border-b-2 border-transparent text-gray-500 hover:text-brand-navy" data-formula-tab="nutrition" role="tab" aria-selected="false">Thông tin dinh dưỡng</button>
                            <button type="button" class="formula-tab-btn px-4 py-3 text-xs lg:text-sm font-bold whitespace-nowrap border-b-2 border-transparent text-gray-500 hover:text-brand-navy" data-formula-tab="declaration" role="tab" aria-selected="false">Bản công bố &amp; Nhãn</button>
                        </div>

                        <!-- Tab 1: Ingredients -->
                        <div id="formula-panel-ingredients" class="formula-panel p-5 lg:p-7 space-y-4">
                            <p class="text-xs lg:text-sm text-gray-500">
                                Danh sách thành phần theo <strong>Bản tự công bố sản phẩm số 01/NPF/2026</strong>:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 text-xs lg:text-sm">
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                    <h4 class="font-bold text-brand-navy mb-1">Nền ngũ cốc &amp; Đạm thực vật</h4>
                                    <p class="text-gray-600">Gạo nảy mầm (Germinated Rice), protein đậu Hà Lan phân lập (Pea Protein Isolate).</p>
                                </div>
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                    <h4 class="font-bold text-brand-navy mb-1">Chất béo thực vật</h4>
                                    <p class="text-gray-600">Bột dầu thực vật gồm dầu hướng dương (Sunflower Oil) và chất béo chuỗi trung bình MCT từ dừa.</p>
                                </div>
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                    <h4 class="font-bold text-brand-navy mb-1">Chất xơ hòa tan (Prebiotic)</h4>
                                    <p class="text-gray-600">Chất xơ hòa tan từ củ sắn, Fructooligosaccharides (FOS), gôm Acacia (<strong>Fibregum™</strong> – Nexira, Pháp).</p>
                                </div>
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                    <h4 class="font-bold text-brand-navy mb-1">Acid amin, Choline &amp; Lợi khuẩn</h4>
                                    <p class="text-gray-600">L-glutamine, L-lysine, Choline bitartrate; <em>L. acidophilus</em> NCFM &amp; <em>B. lactis</em> Bi-07.</p>
                                </div>
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 md:col-span-2">
                                    <h4 class="font-bold text-brand-navy mb-1">13 Vitamin &amp; 10 Khoáng chất</h4>
                                    <p class="text-gray-600">
                                        <strong>Vitamin:</strong> A, D3, E, K1, C, B1, B2, B3 (Niacin), B5, B6, B7 (D-biotin), B9 (Acid folic), B12.<br>
                                        <strong>Khoáng chất:</strong> Canxi, Kali, Magie, Sắt, Kẽm, I-ốt, Selen, Natri, Clorua, Phốt pho.
                                    </p>
                                </div>
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 md:col-span-2">
                                    <h4 class="font-bold text-brand-navy mb-1">Hương vị &amp; ổn định tự nhiên</h4>
                                    <p class="text-gray-600">Chất tạo ngọt giống tự nhiên (INS 968 / Erythritol), bột hạt vani tự nhiên, INS 415 (Xanthan gum), INS 551.</p>
                                </div>
                            </div>
                            <div class="bg-teal-50 border border-teal-200 rounded-2xl p-3.5 text-xs lg:text-sm text-brand-navy">
                                <strong>Không chứa:</strong> Gluten · Casein · Lactose · Sữa động vật · Đậu nành · Phẩm màu · Chất bảo quản · Đường tinh luyện bổ sung.*
                            </div>
                            <p class="text-[11px] text-gray-400 italic">
                                * &ldquo;Không bổ sung đường&rdquo; không đồng nghĩa không có đường tổng (đường tổng tự nhiên từ nguyên liệu là 2,8 g / khẩu phần 36g).
                            </p>
                        </div>

                        <!-- Tab 2: Nutrition Facts -->
                        <div id="formula-panel-nutrition" class="formula-panel p-5 lg:p-7 hidden">
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <span class="text-xs lg:text-sm font-bold text-gray-600">Đơn vị hiển thị:</span>
                                <div class="inline-flex bg-slate-100 p-1 rounded-full gap-1" role="group" aria-label="Chọn cột dinh dưỡng">
                                    <button type="button" class="nutri-unit-btn px-3 py-1 rounded-full text-xs font-bold bg-brand-navy text-white shadow-sm" data-unit="both">Cả hai</button>
                                    <button type="button" class="nutri-unit-btn px-3 py-1 rounded-full text-xs font-bold text-gray-600 hover:text-brand-navy" data-unit="serving">36g / ly</button>
                                    <button type="button" class="nutri-unit-btn px-3 py-1 rounded-full text-xs font-bold text-gray-600 hover:text-brand-navy" data-unit="100g">100g bột</button>
                                </div>
                            </div>
                            <div class="overflow-x-auto max-h-[420px] overflow-y-auto rounded-2xl border border-slate-100">
                                <table class="w-full text-left border-collapse text-xs lg:text-sm" id="caremilNutriTable">
                                    <thead class="bg-brand-navy text-white sticky top-0 z-10">
                                        <tr>
                                            <th class="p-3">Chỉ tiêu dinh dưỡng</th>
                                            <th class="p-3 text-right col-100g">100 g bột</th>
                                            <th class="p-3 text-right col-serving">Khẩu phần 36 g</th>
                                        </tr>
                                    </thead>
                                    <tbody id="caremilNutriTableBody" class="divide-y divide-slate-100 text-gray-700"></tbody>
                                </table>
                            </div>
                            <p class="text-[11px] text-gray-400 italic mt-3">
                                Hàm lượng chất dinh dưỡng trên thực tế không thấp hơn 80% giá trị công bố trên nhãn.
                            </p>
                        </div>

                        <!-- Tab 3: Declaration & Label (3 Uploaded Images) -->
                        <div id="formula-panel-declaration" class="formula-panel p-5 lg:p-7 hidden">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <button type="button"
                                        class="doc-img-trigger group bg-slate-50 rounded-2xl p-2 border border-slate-200 hover:border-brand-blue hover:shadow-lg transition"
                                        data-doc-src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/cong-bo-trang-1.jpg"
                                        data-doc-title="Bản Tự Công Bố Sản Phẩm — Trang 1"
                                        aria-label="Xem Bản tự công bố trang 1">
                                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-white">
                                        <img src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/cong-bo-trang-1.jpg"
                                             alt="Bản tự công bố sản phẩm CareMIL trang 1"
                                             class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                                    </div>
                                </button>

                                <button type="button"
                                        class="doc-img-trigger group bg-slate-50 rounded-2xl p-2 border border-slate-200 hover:border-brand-blue hover:shadow-lg transition"
                                        data-doc-src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/cong-bo-trang-2.jpg"
                                        data-doc-title="Bản Tự Công Bố Sản Phẩm — Trang 2"
                                        aria-label="Xem Bản tự công bố trang 2">
                                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-white">
                                        <img src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/cong-bo-trang-2.jpg"
                                             alt="Bản tự công bố sản phẩm CareMIL trang 2"
                                             class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                                    </div>
                                </button>

                                <button type="button"
                                        class="doc-img-trigger group bg-slate-50 rounded-2xl p-2 border border-slate-200 hover:border-brand-blue hover:shadow-lg transition"
                                        data-doc-src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/nhan-san-pham-caremil.jpg"
                                        data-doc-title="Mẫu Nhãn Sản Phẩm CareMIL 800g"
                                        aria-label="Xem Mẫu nhãn sản phẩm CareMIL">
                                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-white">
                                        <img src="<?php echo esc_url( function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '' ); ?>/assets/img/nhan-san-pham-caremil.jpg"
                                             alt="Mẫu nhãn sản phẩm CareMIL 800g"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: USP TRIO (Lysine, Choline, Glutamine) -->
    <section class="py-16 lg:py-24 bg-gradient-to-b from-white to-blue-50 relative">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-12 lg:mb-16 reveal">
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-display font-black text-brand-navy mb-4">
                    Bộ 3 Dưỡng Chất Vàng <br>
                    <span class="text-brand-blue">Hỗ Trợ Trí Não & Thể Chất</span>
                </h2>
                <p class="text-sm lg:text-lg text-gray-600">Công thức bổ sung bộ 3 L-lysine, Choline và L-glutamine với hàm lượng minh bạch, đồng hành cùng sức khỏe tiêu hóa, trí não và thể chất mỗi ngày.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
                <!-- Card 1: L-lysine -->
                <div class="bg-white rounded-[30px] p-8 shadow-xl border-t-4 border-brand-blue hover:-translate-y-2 transition duration-300 reveal delay-100 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center text-4xl mb-5 text-brand-blue shadow-inner"><i class="fas fa-smile-beam"></i></div>
                    <h3 class="text-2xl font-display font-bold text-brand-blue mb-1">L-lysine</h3>
                    <p class="text-xs font-semibold text-gray-500 mb-2">Acid amin thiết yếu cho hấp thu Canxi &amp; tăng trưởng</p>
                    <span class="inline-block text-[11px] font-bold text-brand-navy bg-blue-50 px-3 py-1 rounded-full mb-4">67,0 mg / 100g · 24,1 mg / 36g</span>
                    <p class="text-xs lg:text-sm text-gray-600 text-left leading-relaxed mb-4">
                        L-lysine là acid amin thiết yếu cơ thể không tự tổng hợp được, tham gia tổng hợp collagen, hỗ trợ hấp thu Canxi và phát triển khối cơ (lượng ghi riêng chưa tính lysine có sẵn trong protein đậu Hà Lan).
                    </p>
                    <ul class="text-left space-y-2.5 w-full text-xs lg:text-sm">
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Hỗ trợ tăng cường hấp thu Canxi &amp; tạo collagen</span></li>
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Góp phần phát triển cơ bắp và cảm giác ăn ngon</span></li>
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Đồng hành cân bằng cảm xúc trong sinh hoạt hằng ngày</span></li>
                    </ul>
                </div>

                <!-- Card 2: Choline -->
                <div class="bg-white rounded-[30px] p-8 shadow-xl border-t-4 border-blue-600 hover:-translate-y-2 transition duration-300 reveal delay-200 flex flex-col items-center text-center transform lg:scale-105 z-10 relative">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 bg-brand-gold text-brand-navy text-xs font-bold px-4 py-1 rounded-full shadow-md">QUAN TRỌNG CHO NÃO BỘ</div>
                    <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-4xl mb-5 text-white shadow-lg"><i class="fas fa-brain"></i></div>
                    <h3 class="text-2xl font-display font-bold text-blue-800 mb-1">Choline</h3>
                    <p class="text-xs font-semibold text-gray-500 mb-2">Tiền chất dẫn truyền thần kinh &amp; phát triển não bộ</p>
                    <span class="inline-block text-[11px] font-bold text-blue-800 bg-blue-50 px-3 py-1 rounded-full mb-4">150,0 mg / 100g · 54,0 mg / 36g</span>
                    <p class="text-xs lg:text-sm text-gray-600 text-left leading-relaxed mb-4">
                        Choline (dạng Choline Bitartrate trên nhãn CareMIL) tham gia cấu tạo màng tế bào và tổng hợp acetylcholine — chất dẫn truyền thần kinh liên quan đến trí nhớ, học tập, kiểm soát vận động và sự tập trung ở trẻ.
                    </p>
                    <ul class="text-left space-y-2.5 w-full text-xs lg:text-sm">
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Hỗ trợ cân bằng kết nối và dẫn truyền thần kinh</span></li>
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Đồng hành cùng kỹ năng vận động và khả năng tập trung</span></li>
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Góp phần vào nền tảng dinh dưỡng não bộ cho trẻ nhỏ</span></li>
                    </ul>
                </div>

                <!-- Card 3: L-glutamine -->
                <div class="bg-white rounded-[30px] p-8 shadow-xl border-t-4 border-purple-500 hover:-translate-y-2 transition duration-300 reveal delay-300 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center text-4xl mb-5 text-purple-600 shadow-inner"><i class="fas fa-shield-alt"></i></div>
                    <h3 class="text-2xl font-display font-bold text-purple-600 mb-1">L-glutamine</h3>
                    <p class="text-xs font-semibold text-gray-500 mb-2">Nguồn năng lượng ưu tiên cho niêm mạc ruột &amp; miễn dịch</p>
                    <span class="inline-block text-[11px] font-bold text-purple-700 bg-purple-50 px-3 py-1 rounded-full mb-4">5.000 mg / 100g · 1.800 mg / 36g</span>
                    <p class="text-xs lg:text-sm text-gray-600 text-left leading-relaxed mb-4">
                        L-glutamine là acid amin dồi dào nhất trong cơ thể, đóng vai trò quan trọng trong việc duy trì cấu trúc hàng rào niêm mạc ruột, hỗ trợ hệ thống miễn dịch tự nhiên, phát triển cơ bắp và phục hồi thể chất.
                    </p>
                    <ul class="text-left space-y-2.5 w-full text-xs lg:text-sm">
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Hỗ trợ bảo vệ toàn vẹn niêm mạc tiêu hóa</span></li>
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Đồng hành cùng hệ miễn dịch khỏe mạnh</span></li>
                        <li class="flex items-start gap-2.5 text-gray-600"><i class="fas fa-check-circle text-brand-gold mt-1 flex-shrink-0"></i><span>Góp phần phát triển khối cơ và cân nặng lành mạnh</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. FIBREGUM SPOTLIGHT -->
    <section class="py-16 lg:py-24 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-brand-soft/30 -skew-x-12 transform origin-top-right z-0"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="lg:w-1/2 relative reveal">
                    <div class="relative bg-gradient-to-br from-green-50 to-white border-2 border-green-100 rounded-[40px] p-8 lg:p-12 shadow-xl">
                        <div class="text-center mb-8">
                            <h3 class="text-4xl lg:text-6xl font-sans font-thin text-green-600 tracking-tighter mb-2">Fibregum<span class="text-lg align-top">™</span></h3>
                            <div class="h-1 w-24 bg-brand-gold mx-auto rounded-full"></div>
                        </div>
                        <div class="flex justify-center mb-8">
                            <div class="w-48 h-48 bg-green-100 rounded-full flex items-center justify-center text-8xl text-green-600 relative overflow-hidden border-4 border-white shadow-inner">
                                <i class="fas fa-tree"></i><div class="absolute top-4 right-4 text-brand-gold text-4xl animate-spin-slow"><i class="fas fa-sun"></i></div>
                            </div>
                        </div>
                        <div class="absolute -bottom-6 -right-6 bg-white py-3 px-6 rounded-2xl shadow-lg border border-gray-100 flex items-center gap-3 animate-bounce-slow">
                            <span class="text-3xl">🇫🇷</span>
                            <div class="text-left"><p class="text-xs font-bold text-gray-400 uppercase">Trademark of</p><p class="text-brand-navy font-bold font-display">Nexira, France</p></div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 space-y-6 reveal delay-200">
                    <div class="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold text-sm mb-2"><i class="fas fa-star mr-2"></i> Thành Phần Vàng</div>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-black text-brand-navy leading-tight">Chất Xơ Thế Hệ Mới <br><span class="text-green-500">Nuôi Dưỡng Đường Ruột</span></h2>
                    <p class="text-lg text-gray-600 leading-relaxed"><strong>Fibregum™</strong> (nhãn hiệu từ Nexira, Pháp) là chất xơ hòa tan 100% từ nhựa cây Acacia tự nhiên, kết hợp cùng FOS và chất xơ củ sắn trong CareMIL — dịu nhẹ cho hệ tiêu hóa nhạy cảm.</p>
                    <ul class="space-y-4 mt-6">
                        <li class="flex items-start gap-4"><div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-500 flex-shrink-0 text-xl"><i class="fas fa-leaf"></i></div><div><h4 class="font-bold text-brand-navy text-lg">Prebiotic Tự Nhiên</h4><p class="text-sm text-gray-500">Nguồn dinh dưỡng cho lợi khuẩn <em>L. acidophilus</em> NCFM &amp; <em>B. lactis</em> Bi-07, góp phần cân bằng hệ vi sinh.</p></div></li>
                        <li class="flex items-start gap-4"><div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-brand-blue flex-shrink-0 text-xl"><i class="fas fa-check-double"></i></div><div><h4 class="font-bold text-brand-navy text-lg">Dung Nạp Êm Ái</h4><p class="text-sm text-gray-500">Hòa tan mịn, ít gây sinh hơi đột ngột, giúp bụng nhỏ dễ chịu và hạn chế đầy hơi.</p></div></li>
                        <li class="flex items-start gap-4"><div class="w-10 h-10 rounded-full bg-yellow-50 flex items-center justify-center text-brand-gold flex-shrink-0 text-xl"><i class="fas fa-shield-cat"></i></div><div><h4 class="font-bold text-brand-navy text-lg">Hỗ Trợ Hàng Rào Ruột</h4><p class="text-sm text-gray-600">Đồng hành nuôi dưỡng niêm mạc tiêu hóa khỏe mạnh và hấp thu dưỡng chất ổn định mỗi ngày.</p></div></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: PRODUCT VARIANTS (Podium) -->
    <section id="san-pham" class="py-16 lg:py-24 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-12 lg:mb-16 reveal">
                <span class="inline-block py-1 px-3 rounded-full bg-brand-gold/20 text-brand-navy font-bold text-sm mb-4 border border-brand-gold/30">LỰA CHỌN CỦA MẸ</span>
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-display font-black text-brand-navy mb-4">Phiên Bản Phù Hợp Mọi Nhu Cầu</h2>
                <p class="text-sm lg:text-lg text-gray-600">Dù dùng tại nhà hay mang đi xa, CareMIL luôn sẵn sàng đồng hành cùng bé.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24 items-end max-w-5xl mx-auto">
                
                <!-- Product 1: Can 800g -->
                <div class="flex flex-col items-center group reveal delay-100 relative">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-blue-100 rounded-full filter blur-3xl opacity-0 group-hover:opacity-50 transition duration-700"></div>
                    <div class="relative w-full flex justify-center items-end h-[350px] lg:h-[450px] mb-8 perspective-1000">
                        <div class="absolute bottom-0 w-56 lg:w-72 h-16 bg-gradient-to-b from-white to-gray-200 rounded-[100%] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border-t border-white z-0 group-hover:scale-110 transition duration-700 ease-out"></div>
                        <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Hop-sua.png" class="relative z-10 w-52 lg:w-72 drop-shadow-2xl transform group-hover:-translate-y-6 transition duration-700 ease-out" alt="CareMIL Hộp 800g">
                        <div class="absolute top-10 right-10 bg-brand-gold text-brand-navy font-bold text-xs px-3 py-1 rounded-full shadow-md animate-bounce-slow z-20">Tiết Kiệm</div>
                    </div>
                    <h3 class="text-2xl lg:text-3xl font-display font-black text-brand-navy mb-2">Hộp 800g</h3>
                    <p class="text-gray-500 text-sm lg:text-base mb-6 text-center px-8 max-w-sm">Giải pháp dinh dưỡng kinh tế cho bé sử dụng hàng ngày tại nhà. Bảo quản tốt, dễ dàng pha chế.</p>
                </div>

                <!-- Product 2: Sachet 36g -->
                <div class="flex flex-col items-center group reveal delay-200 relative">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-pink-100 rounded-full filter blur-3xl opacity-0 group-hover:opacity-50 transition duration-700"></div>
                    <div class="relative w-full flex justify-center items-end h-[350px] lg:h-[450px] mb-8 perspective-1000">
                         <div class="absolute bottom-0 w-48 lg:w-64 h-14 bg-gradient-to-b from-white to-gray-200 rounded-[100%] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border-t border-white z-0 group-hover:scale-110 transition duration-700 ease-out"></div>
                        <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/3-Goi-sua.png" class="relative z-10 w-40 lg:w-56 drop-shadow-2xl transform group-hover:rotate-0 group-hover:-translate-y-6 transition duration-700 ease-out" alt="CareMIL Gói 36g">
                        <div class="absolute top-40 right-16 bg-brand-pink text-white font-bold text-xs px-3 py-1 rounded-full shadow-md animate-wiggle z-20">Tiện Lợi</div>
                    </div>
                    <h3 class="text-2xl lg:text-3xl font-display font-black text-brand-navy mb-2">Gói Tiện Lợi 36g</h3>
                    <p class="text-gray-500 text-sm lg:text-base mb-6 text-center px-8 max-w-sm">1 gói = 1 lần pha chuẩn (180ml). Hoàn hảo để mang đi học, đi du lịch.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- 10. PREPARATION -->
    <section id="huong-dan" class="py-12 lg:py-24 bg-white relative overflow-hidden">
        <!-- ... same content as before ... -->
        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="text-2xl md:text-3xl lg:text-5xl font-display font-black text-brand-navy mb-3 lg:mb-4 reveal">Pha Chế Đúng Chuẩn</h2>
            <p class="text-sm lg:text-lg text-gray-500 mb-8 lg:mb-16 max-w-2xl mx-auto reveal">4 bước đơn giản để có ly thức uống dinh dưỡng thơm ngon.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="bg-brand-cream rounded-[20px] lg:rounded-[30px] p-6 lg:p-8 border-4 border-white shadow-soft group reveal delay-100"><div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center text-2xl lg:text-3xl text-brand-blue mb-4 lg:mb-6"><i class="fas fa-hands-wash"></i></div><div class="inline-block bg-brand-blue text-white text-xs lg:text-sm font-bold px-3 py-1 rounded-full mb-3">Bước 1</div><h3 class="text-lg lg:text-xl font-display font-bold text-brand-navy mb-2">Vệ Sinh</h3><p class="text-gray-500 text-sm">Rửa sạch tay và dụng cụ.</p></div>
                <div class="bg-brand-cream rounded-[20px] lg:rounded-[30px] p-6 lg:p-8 border-4 border-white shadow-soft group reveal delay-200"><div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto bg-pink-100 rounded-full flex items-center justify-center text-2xl lg:text-3xl text-brand-pink mb-4 lg:mb-6"><i class="fas fa-temperature-low"></i></div><div class="inline-block bg-brand-pink text-white text-xs lg:text-sm font-bold px-3 py-1 rounded-full mb-3">Bước 2</div><h3 class="text-lg lg:text-xl font-display font-bold text-brand-navy mb-2">Nước Ấm</h3><p class="text-gray-500 text-sm">Đun sôi 5 phút, để nguội 45°C.</p></div>
                <div class="bg-brand-cream rounded-[20px] lg:rounded-[30px] p-6 lg:p-8 border-4 border-white shadow-soft group reveal delay-300"><div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto bg-yellow-100 rounded-full flex items-center justify-center text-2xl lg:text-3xl text-brand-gold mb-4 lg:mb-6"><span class="font-black font-sans">x3</span></div><div class="inline-block bg-brand-gold text-white text-xs lg:text-sm font-bold px-3 py-1 rounded-full mb-3">Bước 3</div><h3 class="text-lg lg:text-xl font-display font-bold text-brand-navy mb-2">Pha Bột</h3><p class="text-gray-500 text-sm">3 muỗng (36g) + 180ml nước.</p></div>
                <div class="bg-brand-cream rounded-[20px] lg:rounded-[30px] p-6 lg:p-8 border-4 border-white shadow-soft group reveal delay-400"><div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center text-2xl lg:text-3xl text-green-500 mb-4 lg:mb-6"><i class="fas fa-mug-hot"></i></div><div class="inline-block bg-green-500 text-white text-xs lg:text-sm font-bold px-3 py-1 rounded-full mb-3">Bước 4</div><h3 class="text-lg lg:text-xl font-display font-bold text-brand-navy mb-2">Hoàn Tất</h3><p class="text-gray-500 text-sm">Khuấy đều và dùng ngay.</p></div>
            </div>
        </div>
    </section>

    <!-- 11. STORAGE & ORIGIN -->
    <section id="bao-quan" class="py-12 lg:py-20 bg-gray-50 border-t border-gray-100">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="reveal"><h3 class="text-2xl lg:text-3xl font-display font-black text-brand-navy mb-6 flex items-center gap-3"><i class="fas fa-box-open text-brand-gold"></i> Bảo Quản Đúng Cách</h3><div class="space-y-6"><div class="flex items-start gap-4"><div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-brand-blue shadow-sm flex-shrink-0 text-xl"><i class="fas fa-temperature-empty"></i></div><div><h4 class="font-bold text-brand-navy text-lg">Chưa mở nắp</h4><p class="text-sm text-gray-600">Nơi khô ráo, thoáng mát.</p></div></div><div class="flex items-start gap-4"><div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-brand-blue shadow-sm flex-shrink-0 text-xl"><i class="fas fa-calendar-check"></i></div><div><h4 class="font-bold text-brand-navy text-lg">Sau khi mở nắp</h4><p class="text-sm text-gray-600">Dùng hết trong 1 tháng. Không để tủ lạnh.</p></div></div></div></div>
                <div class="bg-white rounded-3xl p-8 shadow-soft border border-brand-soft reveal delay-200">
                    <h3 class="text-2xl lg:text-3xl font-display font-black text-brand-navy mb-6 flex items-center gap-3"><i class="fas fa-certificate text-brand-gold"></i> Nguồn Gốc Xuất Xứ</h3>
                    <div class="space-y-4">
                        <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100 flex items-center gap-4"><div class="text-3xl">🇲🇾</div><div><p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Xuất Xứ</p><p class="text-brand-navy font-bold">Malaysia</p></div></div>
                        <div class="p-4 bg-yellow-50 rounded-2xl border border-yellow-100 flex items-center gap-4"><div class="w-12 h-12 flex items-center justify-center bg-white rounded-full shadow-sm text-brand-gold font-bold border-2 border-brand-gold">GMP</div><div><p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Tiêu Chuẩn</p><p class="text-brand-navy font-bold">GMP & Halal</p></div></div>
                        <div class="pt-4 border-t border-gray-100 text-sm text-gray-500">
                            <p><strong>Owner:</strong> DAWN BRIDGE SDN BHD</p>
                            <p><strong>Manufacturer:</strong> OMEGA HEALTH PRODUCTS SDN BHD</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11.5. FAQ ACCORDION -->
    <section id="faq" class="py-16 lg:py-24 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 lg:px-6 max-w-4xl">
            <div class="text-center mb-10 lg:mb-14 reveal">
                <span class="inline-block py-1 px-4 rounded-full bg-brand-blue/10 text-brand-blue font-bold text-xs lg:text-sm tracking-wider uppercase mb-3">
                    Hỏi Đáp Cùng Phụ Huynh
                </span>
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-display font-black text-brand-navy">
                    Những Câu Hỏi Thường Gặp
                </h2>
            </div>

            <div class="space-y-4 reveal delay-100" id="caremilFaqList">
                <div class="caremil-faq-item bg-slate-50/80 rounded-2xl border border-slate-200/80 overflow-hidden transition">
                    <button type="button" class="caremil-faq-q w-full flex items-center justify-between gap-4 p-5 lg:p-6 text-left font-display font-bold text-base lg:text-lg text-brand-navy hover:text-brand-blue transition" aria-expanded="true">
                        <span>CareMIL khác gì so với sữa bò công thức thông thường?</span>
                        <span class="caremil-faq-icon w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-brand-blue flex-shrink-0 text-lg font-bold">−</span>
                    </button>
                    <div class="caremil-faq-a px-5 lg:px-6 pb-5 lg:pb-6 text-sm lg:text-base text-gray-600 leading-relaxed">
                        CareMIL hoàn toàn có nguồn gốc từ thực vật (đạm đậu Hà Lan phân lập, gạo nảy mầm, dầu hướng dương &amp; dầu dừa MCT), không chứa <strong>Casein</strong>, <strong>Lactose</strong>, <strong>Gluten</strong> hay <strong>đậu nành</strong>. Sản phẩm đồng thời kết hợp 2 chủng lợi khuẩn, hệ chất xơ hòa tan kép (FOS, Fibregum™) cùng bộ 3 L-glutamine, Choline và L-lysine.
                    </div>
                </div>

                <div class="caremil-faq-item bg-slate-50/80 rounded-2xl border border-slate-200/80 overflow-hidden transition">
                    <button type="button" class="caremil-faq-q w-full flex items-center justify-between gap-4 p-5 lg:p-6 text-left font-display font-bold text-base lg:text-lg text-brand-navy hover:text-brand-blue transition" aria-expanded="false">
                        <span>Nhãn ghi &ldquo;Không bổ sung đường&rdquo;, vì sao bảng dinh dưỡng vẫn có 2,8g đường tổng?</span>
                        <span class="caremil-faq-icon w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-brand-blue flex-shrink-0 text-lg font-bold">+</span>
                    </button>
                    <div class="caremil-faq-a hidden px-5 lg:px-6 pb-5 lg:pb-6 text-sm lg:text-base text-gray-600 leading-relaxed">
                        &ldquo;No Added Sugar&rdquo; nghĩa là không thêm đường tinh luyện (như sucrose) trong công thức; sản phẩm dùng <strong>Erythritol</strong> và bột hạt vani tự nhiên để tạo vị dịu nhẹ. Lượng đường tổng 7,7g/100g (2,8g/khẩu phần 36g) đến tự nhiên từ các nguyên liệu nền thực vật như gạo nảy mầm.
                    </div>
                </div>

                <div class="caremil-faq-item bg-slate-50/80 rounded-2xl border border-slate-200/80 overflow-hidden transition">
                    <button type="button" class="caremil-faq-q w-full flex items-center justify-between gap-4 p-5 lg:p-6 text-left font-display font-bold text-base lg:text-lg text-brand-navy hover:text-brand-blue transition" aria-expanded="false">
                        <span>Trẻ mấy tuổi có thể dùng CareMIL?</span>
                        <span class="caremil-faq-icon w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-brand-blue flex-shrink-0 text-lg font-bold">+</span>
                    </button>
                    <div class="caremil-faq-a hidden px-5 lg:px-6 pb-5 lg:pb-6 text-sm lg:text-base text-gray-600 leading-relaxed">
                        Theo bảng khẩu phần gợi ý trên bao bì, CareMIL phù hợp tham khảo cho trẻ <strong>3–4 tuổi (2 ly/ngày)</strong> và <strong>5–12 tuổi (3 ly/ngày)</strong>. Với trẻ từ 1–3 tuổi hoặc trẻ có nhu cầu dinh dưỡng đặc biệt, phụ huynh nên tham khảo thêm ý kiến bác sĩ hoặc chuyên gia dinh dưỡng.
                    </div>
                </div>

                <div class="caremil-faq-item bg-slate-50/80 rounded-2xl border border-slate-200/80 overflow-hidden transition">
                    <button type="button" class="caremil-faq-q w-full flex items-center justify-between gap-4 p-5 lg:p-6 text-left font-display font-bold text-base lg:text-lg text-brand-navy hover:text-brand-blue transition" aria-expanded="false">
                        <span>Nên pha bằng nước nóng sôi để bột tan nhanh hơn không?</span>
                        <span class="caremil-faq-icon w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-brand-blue flex-shrink-0 text-lg font-bold">+</span>
                    </button>
                    <div class="caremil-faq-a hidden px-5 lg:px-6 pb-5 lg:pb-6 text-sm lg:text-base text-gray-600 leading-relaxed">
                        Không nên pha trực tiếp bằng nước đang sôi. Hãy đun sôi nước 5 phút rồi để nguội xuống khoảng <strong>40–45°C</strong> trước khi cho bột vào khuấy tan — điều này giúp bảo toàn hoạt lực của hai chủng lợi khuẩn <em>Lactobacillus acidophilus</em> NCFM và <em>Bifidobacterium lactis</em> Bi-07 cũng như các vitamin nhạy nhiệt.
                    </div>
                </div>

                <div class="caremil-faq-item bg-slate-50/80 rounded-2xl border border-slate-200/80 overflow-hidden transition">
                    <button type="button" class="caremil-faq-q w-full flex items-center justify-between gap-4 p-5 lg:p-6 text-left font-display font-bold text-base lg:text-lg text-brand-navy hover:text-brand-blue transition" aria-expanded="false">
                        <span>CareMIL được sản xuất ở đâu và bảo quản thế nào?</span>
                        <span class="caremil-faq-icon w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-brand-blue flex-shrink-0 text-lg font-bold">+</span>
                    </button>
                    <div class="caremil-faq-a hidden px-5 lg:px-6 pb-5 lg:pb-6 text-sm lg:text-base text-gray-600 leading-relaxed">
                        Sản phẩm do <strong>Omega Health Products Sdn Bhd</strong> (Bandar Teknologi Kajang, Selangor, Malaysia) sản xuất đạt chuẩn <strong>GMP &amp; Halal</strong>, thuộc sở hữu của <strong>Dawn Bridge Sdn Bhd</strong> (Johor Bahru, Malaysia) và phân phối chính thức tại Việt Nam bởi <strong>Công ty TNHH Thực Phẩm NP</strong>. Chưa mở nắp bảo quản nơi khô ráo thoáng mát; sau khi mở nắp đậy kín, không để tủ lạnh và dùng hết trong vòng 1 tháng.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. FOOTER -->
    <footer class="bg-white pt-12 lg:pt-20 pb-8 lg:pb-10 mt-0 relative" id="order">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-blue via-brand-pink to-brand-gold"></div>
        <div class="container mx-auto px-6">
            <!-- Footer Content -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 border-t border-gray-100 pt-8 lg:pt-12 text-center lg:text-left">
                
                <!-- Brand & Contact (Left - 4 cols) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center justify-center lg:justify-start gap-4">
                        <a href="https://caremil.dawnbridge.vn" class="text-2xl font-display font-black text-brand-navy tracking-tight flex items-center gap-2 hover:underline">
                            <i class="fas fa-leaf text-brand-gold"></i> Care<span class="text-brand-blue">MIL</span>
                        </a>
                        <span class="text-2xl font-display font-black text-gray-300">|</span>
                        <a href="https://dawnbridge.vn" class="text-2xl font-display font-black text-brand-navy tracking-tight flex items-center gap-2 hover:underline" target="_blank" rel="noopener">
                            <img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Dawnbridge-logo-e1764735620422.png" alt="DawnBridge Logo" class="h-4 w-auto inline-block align-middle" />
                        </a>
                    </div>
                    <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100 inline-block w-full">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Tổng đài CSKH</p>
                        <p class="text-2xl font-black text-brand-pink">0869 858 268</p>
                        <p class="text-sm text-brand-navy font-bold mt-1">cskh.dawnbridge@gmail.com</p>
                    </div>
                    <div class="flex justify-center lg:justify-start space-x-3 mt-4">
                        <a href="https://www.facebook.com/caremilvietnam/" target="_blank" class="w-10 h-10 rounded-full bg-brand-navy text-white flex items-center justify-center hover:bg-brand-blue transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://caremil.dawnbridge.vn" target="_blank" class="w-10 h-10 rounded-full bg-brand-navy text-white flex items-center justify-center hover:bg-brand-blue transition"><i class="fas fa-globe"></i></a>
                    </div>
                </div>

                <!-- Distributor Info (Middle - 5 cols) -->
                <div class="lg:col-span-5 text-sm space-y-4 text-gray-600">
                    <div>
                        <h4 class="font-bold text-lg mb-2 text-brand-navy font-display">Nhập Khẩu & Phân Phối Tại Việt Nam</h4>
                        <p class="font-bold text-gray-800">CÔNG TY TNHH NP FOOD (NP FOOD COMPANY LIMITED)</p>
                        <p><i class="fas fa-map-marker-alt text-brand-gold mr-2"></i> Group 4, Quang Minh, Ha Noi, Vietnam.</p>
                        <p><i class="fas fa-id-card text-brand-gold mr-2"></i> TIN: 0109082378</p>
                    </div>
                    <div class="pt-4 border-t border-gray-100 mt-4">
                        <h4 class="font-bold text-base mb-2 text-brand-navy">Chủ Sở Hữu & Sản Xuất (Malaysia)</h4>
                        <p><strong>Owner:</strong> DAWN BRIDGE SDN BHD</p>
                        <p class="text-xs">29 & 29-01, Jalan Kempas Utama 1/3, Taman Kempas Utama, 81300 Johor Bahru, Johor.</p>
                        <p class="mt-2"><strong>Manufacturer:</strong> OMEGA HEALTH PRODUCTS SDN BHD</p>
                        <p class="text-xs">No. 30, Jalan Mega A, Bandar Teknologi Kajang, 43500 Semenyih, Selangor.</p>
                    </div>
                </div>

                <!-- Certifications (Right - 3 cols) -->
                <div class="lg:col-span-3 flex flex-col items-center lg:items-end gap-4">
                    <h4 class="font-bold text-lg text-brand-navy font-display">Chứng Nhận Quốc Tế</h4>
                    <div class="flex gap-3">
                        <div class="w-16 h-16 bg-white border-2 border-green-600 rounded-full flex items-center justify-center p-1" title="Halal Certified">
                            <!-- Simple CSS Halal Icon Representation -->
                            <div class="text-center leading-none">
                                <span class="block text-[8px] font-bold text-green-700">HALAL</span>
                                <span class="block text-xl font-bold text-green-700">حلال</span>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-white border-2 border-brand-gold rounded-full flex items-center justify-center shadow-sm">
                            <span class="font-bold text-brand-gold">GMP</span>
                        </div>
                        <div class="w-16 h-16 bg-white border-2 border-blue-800 rounded-full flex items-center justify-center shadow-sm text-xs text-center font-bold text-blue-900 p-1">
                            Made in<br>Malaysia
                        </div>
                    </div>
                    <div class="mt-4 p-2 bg-white border border-gray-200 rounded-lg">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=http://www.dawnbridge.com.my" alt="QR Code" class="w-20 h-20">
                        <p class="text-[10px] text-center mt-1 text-gray-500">Scan for info</p>
                    </div>
                </div>
            </div>
            
            <div class="pt-8 text-center text-gray-400 text-xs lg:text-sm font-medium border-t border-gray-100 mt-8">
                &copy; 2025 DawnBridge Vietnam. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Document Image Lightbox Modal -->
    <div id="caremilDocModal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="caremilDocModalTitle">
        <div class="bg-white rounded-3xl shadow-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 id="caremilDocModalTitle" class="font-display font-bold text-base lg:text-lg text-brand-navy">Hồ sơ sản phẩm</h3>
                <button type="button" id="caremilDocModalClose" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-gray-600 flex items-center justify-center text-lg" aria-label="Đóng">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4 lg:p-6 overflow-auto bg-slate-50 flex justify-center">
                <img id="caremilDocModalImg" src="" alt="Tài liệu công bố CareMIL" class="max-w-full h-auto rounded-xl shadow-md">
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        function reveal() { var reveals = document.querySelectorAll(".reveal"); for (var i = 0; i < reveals.length; i++) { var windowHeight = window.innerHeight; var elementTop = reveals[i].getBoundingClientRect().top; var elementVisible = 50; if (elementTop < windowHeight - elementVisible) { reveals[i].classList.add("active"); } } }
        window.addEventListener("scroll", reveal); reveal();
        function toggleMobileMenu() { const menu = document.getElementById('mobile-menu'); const icon = document.getElementById('menu-icon'); menu.classList.toggle('open'); if (menu.classList.contains('open')) { icon.classList.remove('fa-bars'); icon.classList.add('fa-times'); } else { icon.classList.remove('fa-times'); icon.classList.add('fa-bars'); } }

        // Nutrient Disclosure Map (27 nutrients)
        (function initCaremilNutrientMap() {
            const NUTRIENT_BUBBLES = [
                { cat: 'core', name: 'Đạm thực vật', p100: '14.6 g', p36: '5.3 g', desc: 'Cung cấp từ protein đậu Hà Lan phân lập (Pea Protein Isolate) kết hợp nền gạo nảy mầm, dễ dung nạp cho trẻ kiêng sữa động vật.' },
                { cat: 'core', name: 'L. acidophilus NCFM', p100: '1 × 10⁹ cfu', p36: '3.6 × 10⁸ cfu', desc: 'Chủng lợi khuẩn đường ruột giúp hỗ trợ cân bằng hệ vi sinh và tiêu hóa khỏe mạnh.' },
                { cat: 'core', name: 'B. lactis Bi-07', p100: '1 × 10⁹ cfu', p36: '3.6 × 10⁸ cfu', desc: 'Chủng lợi khuẩn kết hợp cùng L. acidophilus NCFM, đồng hành bảo vệ và cân bằng hệ vi sinh đường ruột.' },
                { cat: 'core', name: 'Chất xơ & FOS', p100: '10.5 g (FOS 1.1g)', p36: '3.8 g (FOS 0.4g)', desc: 'Hệ chất xơ hòa tan kép gồm chất xơ từ sắn, FOS và gôm Acacia Fibregum™ (nhãn hiệu của Nexira, Pháp).' },
                { cat: 'core', name: 'MCT & Dầu hướng dương', p100: 'Chất béo 10.8 g', p36: 'Chất béo 3.9 g', desc: 'Bột dầu thực vật cung cấp năng lượng nhanh từ MCT dầu dừa và acid béo thiết yếu từ dầu hướng dương. 0 mg Cholesterol.' },
                { cat: 'amino', name: 'L-glutamine', p100: '5000 mg', p36: '1800 mg', desc: 'Acid amin hỗ trợ hàng rào niêm mạc ruột, hệ miễn dịch tự nhiên và phát triển cơ bắp ở trẻ em.' },
                { cat: 'amino', name: 'Choline', p100: '150.0 mg', p36: '54.0 mg', desc: 'Tiền chất dẫn truyền thần kinh acetylcholine, góp phần hỗ trợ phát triển não bộ, trí nhớ và vận động.' },
                { cat: 'amino', name: 'L-lysine', p100: '67.0 mg', p36: '24.1 mg', desc: 'Ghi riêng trên bảng nhãn (chưa tính lysine trong protein nền). Hỗ trợ hấp thu Canxi, tạo collagen và phát triển cơ.' },
                { cat: 'mineral', name: 'Canxi', p100: '535.7 mg', p36: '192.9 mg', desc: 'Khoáng chất thiết yếu hình thành hệ xương, răng chắc khỏe ở trẻ đang lớn (từ Calcium carbonate & Tricalcium phosphate).' },
                { cat: 'mineral', name: 'Phốt pho', p100: '234 mg', p36: '84 mg', desc: 'Phối hợp cùng Canxi duy trì cấu trúc xương răng và chuyển hóa năng lượng tế bào.' },
                { cat: 'mineral', name: 'Magie', p100: '88.9 mg', p36: '32.0 mg', desc: 'Tham gia hơn 300 phản ứng enzyme, hỗ trợ chức năng cơ, dẫn truyền thần kinh và thư giãn.' },
                { cat: 'mineral', name: 'Sắt', p100: '7.5 mg', p36: '2.7 mg', desc: 'Hỗ trợ tạo hồng cầu, vận chuyển oxy và duy trì năng lượng tỉnh táo mỗi ngày.' },
                { cat: 'mineral', name: 'Kẽm', p100: '8.1 mg', p36: '2.9 mg', desc: 'Đóng vai trò quan trọng đối với hệ miễn dịch, vị giác (ăn ngon miệng) và phát triển thể chất.' },
                { cat: 'mineral', name: 'Kali', p100: '370.0 mg', p36: '133.2 mg', desc: 'Khoáng chất điện giải duy trì cân bằng dịch và hoạt động bình thường của cơ.' },
                { cat: 'mineral', name: 'Natri', p100: '84 mg', p36: '30.2 mg', desc: 'Hàm lượng natri thấp, cân đối điện giải tự nhiên cho trẻ nhỏ.' },
                { cat: 'mineral', name: 'Clorua', p100: '215 mg', p36: '77 mg', desc: 'Hỗ trợ cân bằng điện giải và môi trường dịch vị tiêu hóa.' },
                { cat: 'mineral', name: 'I-ốt', p100: '80.4 µg', p36: '28.9 µg', desc: 'Thiết yếu cho tổng hợp hormone tuyến giáp, tăng trưởng thể chất và phát triển nhận thức.' },
                { cat: 'mineral', name: 'Selen', p100: '12.9 µg', p36: '4.6 µg', desc: 'Chất chống oxy hóa vi lượng bảo vệ tế bào và hỗ trợ miễn dịch.' },
                { cat: 'vitamin', name: 'Vitamin A', p100: '540.0 µg', p36: '194.4 µg', desc: 'Hỗ trợ thị lực khỏe mạnh, biểu mô niêm mạc và sức đề kháng.' },
                { cat: 'vitamin', name: 'Vitamin D3', p100: '9.4 µg', p36: '3.4 µg', desc: 'Tăng cường hấp thu Canxi và Phốt pho, hỗ trợ hệ xương và miễn dịch.' },
                { cat: 'vitamin', name: 'Vitamin E', p100: '6.3 mg', p36: '2.3 mg', desc: 'Chống oxy hóa, góp phần bảo vệ màng tế bào trước gốc tự do.' },
                { cat: 'vitamin', name: 'Vitamin K1', p100: '30.0 µg', p36: '10.8 µg', desc: 'Tham gia vào quá trình đông máu bình thường và khoáng hóa xương.' },
                { cat: 'vitamin', name: 'Vitamin C', p100: '67.5 mg', p36: '24.3 mg', desc: 'Tăng cường sức đề kháng tự nhiên, hỗ trợ tổng hợp collagen và hấp thu sắt thực vật.' },
                { cat: 'vitamin', name: 'Vitamin B1', p100: '0.8 mg', p36: '0.3 mg', desc: 'Thiamine hỗ trợ chuyển hóa carbohydrate thành năng lượng.' },
                { cat: 'vitamin', name: 'Vitamin B2', p100: '1.1 mg', p36: '0.4 mg', desc: 'Riboflavin giúp duy trì chuyển hóa năng lượng và sức khỏe da, niêm mạc.' },
                { cat: 'vitamin', name: 'Vitamin B3', p100: '6.0 mg', p36: '2.2 mg', desc: 'Niacin góp phần duy trì chức năng hệ thần kinh và giảm mệt mỏi.' },
                { cat: 'vitamin', name: 'Vitamin B5', p100: '4.2 mg', p36: '1.5 mg', desc: 'Pantothenic acid tham gia tổng hợp năng lượng và hoạt động tinh thần.' },
                { cat: 'vitamin', name: 'Vitamin B6', p100: '7.2 mg', p36: '2.6 mg', desc: 'Hỗ trợ chuyển hóa protein và tổng hợp chất dẫn truyền thần kinh.' },
                { cat: 'vitamin', name: 'Vitamin B7', p100: '16.5 µg', p36: '5.9 µg', desc: 'Biotin góp phần duy trì chuyển hóa đa lượng và sức khỏe tóc, da.' },
                { cat: 'vitamin', name: 'Folic Acid (B9)', p100: '165.0 µg', p36: '59.4 µg', desc: 'Quan trọng cho quá trình phân chia tế bào và tạo máu.' },
                { cat: 'vitamin', name: 'Vitamin B12', p100: '2.7 µg', p36: '1.0 µg', desc: 'Vitamin nhóm B thiết yếu trong chế độ ăn thực vật, hỗ trợ tạo máu và thần kinh.' },
            ];
            const CAT_LABELS = { core: 'Nền & Lợi khuẩn', vitamin: 'Vitamin', mineral: 'Khoáng chất', amino: 'Acid amin & Choline' };
            const cloud = document.getElementById('caremilBubbleCloud');
            if (!cloud) return;
            const cbiCat = document.getElementById('cbiCat');
            const cbiName = document.getElementById('cbiName');
            const cbi100g = document.getElementById('cbi100g');
            const cbi36g = document.getElementById('cbi36g');
            const cbiDesc = document.getElementById('cbiDesc');

            const showNutrient = (name) => {
                const item = NUTRIENT_BUBBLES.find((x) => x.name === name);
                if (!item) return;
                cbiCat.textContent = CAT_LABELS[item.cat];
                cbiName.textContent = item.name;
                cbi100g.textContent = item.p100;
                cbi36g.textContent = item.p36;
                cbiDesc.textContent = item.desc;
                cloud.querySelectorAll('.caremil-nb').forEach((btn) => {
                    const active = btn.dataset.name === name;
                    btn.className = active
                        ? 'caremil-nb px-3.5 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-brand-navy text-white shadow-md ring-2 ring-brand-blue/40 scale-105'
                        : 'caremil-nb px-3.5 py-2 rounded-full text-xs lg:text-sm font-semibold transition bg-blue-50/70 text-brand-navy border border-blue-100 hover:bg-brand-blue/15';
                });
            };

            const renderBubbles = (filter) => {
                const list = filter === 'all' ? NUTRIENT_BUBBLES : NUTRIENT_BUBBLES.filter((n) => n.cat === filter);
                cloud.innerHTML = list.map((n) => `<button type="button" class="caremil-nb" data-name="${n.name}">${n.name}</button>`).join('');
                cloud.querySelectorAll('.caremil-nb').forEach((btn) => {
                    btn.addEventListener('click', () => showNutrient(btn.dataset.name));
                });
                if (list[0]) showNutrient(list[0].name);
            };

            const allBtn = document.querySelector('.nutri-filter-pill[data-filter="all"]');
            if (allBtn) allBtn.textContent = `Tất cả (${NUTRIENT_BUBBLES.length})`;
            renderBubbles('all');

            document.querySelectorAll('.nutri-filter-pill').forEach((pill) => {
                pill.addEventListener('click', () => {
                    document.querySelectorAll('.nutri-filter-pill').forEach((p) => {
                        p.className = 'nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-white text-brand-navy border border-blue-100 hover:bg-blue-50';
                    });
                    pill.className = 'nutri-filter-pill px-4 py-2 rounded-full text-xs lg:text-sm font-bold transition bg-brand-navy text-white shadow-md';
                    renderBubbles(pill.dataset.filter);
                });
            });
        })();

        // Formula 3-Tab Switcher, Nutrition Table & Document Lightbox
        (function initCaremilFormulaTabs() {
            const tabBtns = document.querySelectorAll('.formula-tab-btn');
            const panels = document.querySelectorAll('.formula-panel');
            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.formulaTab;
                    tabBtns.forEach((b) => {
                        const active = b.dataset.formulaTab === target;
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                        b.className = active
                            ? 'formula-tab-btn px-4 py-3 text-xs lg:text-sm font-bold whitespace-nowrap border-b-2 border-brand-gold text-brand-navy bg-white rounded-t-xl'
                            : 'formula-tab-btn px-4 py-3 text-xs lg:text-sm font-bold whitespace-nowrap border-b-2 border-transparent text-gray-500 hover:text-brand-navy';
                    });
                    panels.forEach((p) => {
                        p.classList.toggle('hidden', p.id !== 'formula-panel-' + target);
                    });
                });
            });

            const NUTRITION_ROWS = [
                { type: 'sec', name: 'Năng lượng & Đa lượng' },
                { name: 'Năng lượng (Energy)', p100: '389 kcal', p36: '140 kcal' },
                { name: 'Chất béo (Fat)', p100: '10.8 g', p36: '3.9 g' },
                { name: 'Acid béo không bão hòa đơn', p100: '0.4 g', p36: '0.1 g', sub: true },
                { name: 'Acid béo không bão hòa đa', p100: '1.3 g', p36: '0.5 g', sub: true },
                { name: 'Acid béo bão hòa', p100: '9.3 g', p36: '3.3 g', sub: true },
                { name: 'Acid béo trans', p100: '0 g', p36: '0 g', sub: true },
                { name: 'Cholesterol', p100: '0 mg', p36: '0 mg' },
                { name: 'Chất đạm (Protein)', p100: '14.6 g', p36: '5.3 g' },
                { name: 'Carbohydrate', p100: '52.3 g', p36: '18.8 g' },
                { name: 'Đường tổng (Total Sugars)', p100: '7.7 g', p36: '2.8 g', sub: true },
                { name: 'Chất xơ (Dietary Fibre)', p100: '10.5 g', p36: '3.8 g' },
                { name: 'Fructooligosaccharides (FOS)', p100: '1.1 g', p36: '0.4 g', sub: true },
                { type: 'sec', name: '13 Vitamin' },
                { name: 'Vitamin A', p100: '540.0 µg', p36: '194.4 µg' },
                { name: 'Vitamin D3', p100: '9.4 µg', p36: '3.4 µg' },
                { name: 'Vitamin E', p100: '6.3 mg', p36: '2.3 mg' },
                { name: 'Vitamin K1', p100: '30.0 µg', p36: '10.8 µg' },
                { name: 'Vitamin C', p100: '67.5 mg', p36: '24.3 mg' },
                { name: 'Vitamin B9 (Folic Acid)', p100: '165.0 µg', p36: '59.4 µg' },
                { name: 'Vitamin B1 (Thiamine)', p100: '0.8 mg', p36: '0.3 mg' },
                { name: 'Vitamin B2 (Riboflavin)', p100: '1.1 mg', p36: '0.4 mg' },
                { name: 'Vitamin B6 (Pyridoxine)', p100: '7.2 mg', p36: '2.6 mg' },
                { name: 'Vitamin B12 (Cyanocobalamin)', p100: '2.7 µg', p36: '1.0 µg' },
                { name: 'Vitamin B3 (Niacin)', p100: '6.0 mg', p36: '2.2 mg' },
                { name: 'Vitamin B5 (Pantothenic Acid)', p100: '4.2 mg', p36: '1.5 mg' },
                { name: 'Vitamin B7 (Biotin)', p100: '16.5 µg', p36: '5.9 µg' },
                { type: 'sec', name: '10 Khoáng chất' },
                { name: 'Natri (Sodium)', p100: '84 mg', p36: '30.2 mg' },
                { name: 'Kali (Potassium)', p100: '370.0 mg', p36: '133.2 mg' },
                { name: 'Clorua (Chloride)', p100: '215 mg', p36: '77 mg' },
                { name: 'Canxi (Calcium)', p100: '535.7 mg', p36: '192.9 mg' },
                { name: 'Phốt pho (Phosphorus)', p100: '234 mg', p36: '84 mg' },
                { name: 'Magie (Magnesium)', p100: '88.9 mg', p36: '32.0 mg' },
                { name: 'Sắt (Iron)', p100: '7.5 mg', p36: '2.7 mg' },
                { name: 'Kẽm (Zinc)', p100: '8.1 mg', p36: '2.9 mg' },
                { name: 'I-ốt (Iodine)', p100: '80.4 µg', p36: '28.9 µg' },
                { name: 'Selen (Selenium)', p100: '12.9 µg', p36: '4.6 µg' },
                { type: 'sec', name: 'Dưỡng chất chuyên biệt' },
                { name: 'Choline', p100: '150.0 mg', p36: '54.0 mg' },
                { name: 'L-lysine', p100: '67.0 mg', p36: '24.1 mg' },
                { name: 'L-glutamine', p100: '5000 mg', p36: '1800 mg' },
                { name: 'Probiotic (NCFM & Bi-07)', p100: '1 × 10⁹ cfu', p36: '3.6 × 10⁸ cfu' },
            ];

            const tbody = document.getElementById('caremilNutriTableBody');
            if (tbody) {
                tbody.innerHTML = NUTRITION_ROWS.map((row) => {
                    if (row.type === 'sec') {
                        return `<tr class="bg-blue-50/80"><td colspan="3" class="px-3 py-2 font-display font-bold text-brand-navy text-xs uppercase tracking-wider">${row.name}</td></tr>`;
                    }
                    return `<tr class="hover:bg-slate-50"><td class="p-3 ${row.sub ? 'pl-6 text-gray-500' : 'font-semibold text-brand-navy'}">${row.name}</td><td class="p-3 text-right col-100g">${row.p100}</td><td class="p-3 text-right font-semibold text-brand-blue col-serving">${row.p36}</td></tr>`;
                }).join('');
            }

            const unitBtns = document.querySelectorAll('.nutri-unit-btn');
            const tableEl = document.getElementById('caremilNutriTable');
            unitBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const mode = btn.dataset.unit;
                    unitBtns.forEach((b) => {
                        const active = b.dataset.unit === mode;
                        b.className = active
                            ? 'nutri-unit-btn px-3 py-1 rounded-full text-xs font-bold bg-brand-navy text-white shadow-sm'
                            : 'nutri-unit-btn px-3 py-1 rounded-full text-xs font-bold text-gray-600 hover:text-brand-navy';
                    });
                    if (!tableEl) return;
                    tableEl.querySelectorAll('.col-100g').forEach((el) => { el.style.display = mode === 'serving' ? 'none' : ''; });
                    tableEl.querySelectorAll('.col-serving').forEach((el) => { el.style.display = mode === '100g' ? 'none' : ''; });
                });
            });

            // Lightbox Modal for Declaration Images
            const modal = document.getElementById('caremilDocModal');
            const modalImg = document.getElementById('caremilDocModalImg');
            const modalTitle = document.getElementById('caremilDocModalTitle');
            const closeBtn = document.getElementById('caremilDocModalClose');
            if (modal && modalImg && modalTitle) {
                document.querySelectorAll('.doc-img-trigger').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        modalImg.src = btn.dataset.docSrc || '';
                        modalTitle.textContent = btn.dataset.docTitle || 'Hồ sơ sản phẩm';
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    });
                });
                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                };
                if (closeBtn) closeBtn.addEventListener('click', closeModal);
                modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            }

            // FAQ Accordion
            document.querySelectorAll('.caremil-faq-q').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const item = btn.closest('.caremil-faq-item');
                    const answer = item ? item.querySelector('.caremil-faq-a') : null;
                    const icon = btn.querySelector('.caremil-faq-icon');
                    if (!answer) return;
                    const isOpen = btn.getAttribute('aria-expanded') === 'true';
                    btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                    answer.classList.toggle('hidden', isOpen);
                    if (icon) icon.textContent = isOpen ? '+' : '−';
                });
            });
        })();
    </script>
</body>
<?php wp_footer(); ?>
</html>