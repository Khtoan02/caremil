<?php
/**
 * Shared navigation bar for Caremil single-page landing.
 */

$menu_items = array(
	array( 'url' => '#khoa-hoc', 'label' => 'Khoa Học' ),
	array( 'url' => '#loi-ich', 'label' => 'Lợi Ích' ),
	array( 'url' => '#san-pham', 'label' => 'Sản Phẩm' ),
	array( 'url' => '#huong-dan', 'label' => 'Cách Dùng' ),
	array( 'url' => '#order', 'label' => 'Liên Hệ' ),
);
?>

<nav class="fixed w-full z-50 transition-all duration-300 py-2 md:py-3 top-1" id="navbar">
	<div class="container mx-auto px-4 md:px-6">
		<div class="bg-white/95 backdrop-blur-md rounded-2xl md:rounded-full shadow-soft px-4 py-2 md:px-6 md:py-3 border border-white flex justify-between items-center">

			<!-- Logo -->
			<div class="flex items-center gap-3">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 group">
					<div class="w-10 h-10 bg-brand-soft rounded-full flex items-center justify-center text-brand-gold group-hover:rotate-12 transition-transform duration-300">
						<i class="fas fa-leaf text-xl"></i>
					</div>
					<div class="flex flex-col">
						<span class="text-2xl font-display font-black text-brand-navy leading-none tracking-tight">Care<span class="text-brand-blue">MIL</span></span>
						<span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">Plant Nutrition</span>
					</div>
				</a>

				<div class="hidden lg:flex items-center gap-2 pl-4 ml-2 border-l border-gray-100">
					<span class="text-gray-300">|</span>
					<a href="https://dawnbridge.vn" target="_blank" rel="noopener" class="text-lg font-display font-black text-brand-navy tracking-tight flex items-center gap-2 hover:underline">
						<img src="https://caremil.dawnbridge.vn/wp-content/uploads/2025/12/Dawnbridge-logo-e1764735620422.png" alt="DawnBridge" class="h-5 w-auto" />
					</a>
				</div>
			</div>

			<!-- Desktop Menu -->
			<div class="hidden md:flex items-center space-x-8 font-bold text-gray-500 text-base font-sans">
				<?php
				foreach ( $menu_items as $item ) {
					echo '<a href="' . esc_url( $item['url'] ) . '" class="nav-link hover:text-brand-blue transition">' . esc_html( $item['label'] ) . '</a>';
				}
				?>
			</div>

			<!-- Action Button -->
			<div class="hidden md:flex items-center gap-3">
				<a href="https://www.facebook.com/profile.php?id=61582136323865" target="_blank" rel="noopener" class="bg-brand-navy text-white font-bold py-2.5 px-6 rounded-full shadow-md hover:bg-brand-blue hover:shadow-lg transition transform hover:-translate-y-0.5 text-sm flex items-center gap-2">
					<i class="fas fa-comments"></i> Tư vấn
				</a>
			</div>

			<!-- Mobile Menu Button -->
			<button onclick="toggleMobileMenu()" class="md:hidden text-brand-navy text-2xl p-2 focus:outline-none transition" aria-label="Menu">
				<i class="fas fa-bars" id="menu-icon"></i>
			</button>
		</div>
	</div>

	<!-- Mobile Menu -->
	<div id="mobile-menu" class="absolute top-20 left-0 w-full bg-white border-t border-gray-100 font-sans shadow-lg md:hidden">
		<div class="flex flex-col p-4 space-y-2">
			<?php
			foreach ( $menu_items as $item ) {
				echo '<a href="' . esc_url( $item['url'] ) . '" onclick="toggleMobileMenu()" class="py-3 px-4 hover:bg-gray-50 rounded-xl font-bold text-gray-600">' . esc_html( $item['label'] ) . '</a>';
			}
			?>

			<div class="h-px bg-gray-100 my-2"></div>

			<a href="https://www.facebook.com/profile.php?id=61582136323865" target="_blank" rel="noopener" onclick="toggleMobileMenu()" class="py-3 px-4 bg-brand-navy text-white rounded-xl font-bold text-center shadow-sm">
				<i class="fas fa-comments mr-2"></i> Tư vấn ngay
			</a>
		</div>
	</div>
</nav>

<!-- Navigation Scripts -->
<script>
	function toggleMobileMenu() {
		const menu = document.getElementById('mobile-menu');
		const icon = document.getElementById('menu-icon');

		if (!menu || !icon) return;

		menu.classList.toggle('open');

		if (menu.classList.contains('open')) {
			icon.classList.remove('fa-bars');
			icon.classList.add('fa-times');
		} else {
			icon.classList.remove('fa-times');
			icon.classList.add('fa-bars');
		}
	}
</script>
