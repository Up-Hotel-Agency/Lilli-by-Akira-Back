<section class="menu-wrapper js-menu-toggle flex header-with-dropdowns">
	<a href="#" title="Toggle menu" class="nav-toggle js-nav-toggle flex items-center justify-center size-s"><div class="menu-icon"><span></span><span></span><span></span></div></a>

	<div class="menu-panel">
		<nav class="menu-panel__nav">
			<?php wp_nav_menu( array( 'theme_location' => 'Main Menu' , 'container' => false, 'menu_class' => 'list-reset' ) ); ?>
		</nav>
		<div class="menu-panel__media">
			<img src="/wp-content/uploads/2026/10/LONMM_0091.avif" alt="" loading="lazy" decoding="async">
		</div>
	</div>
</section>
