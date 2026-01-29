<?php
if ( ! function_exists( 'wp_personal_project_render_hero' ) ) {
	function wp_personal_project_render_hero( $args = array() ) {
		$compact = ! empty( $args['compact'] );
		$compact_class = $compact ? ' compact' : '';
		?>
		<?php
		// Determine CTA URL dynamically by page slug 'appointments'.
		// Falls back to a Page ID or to a permalink-safe slug URL if needed.
		$cta_url = home_url( '/appointments/' );
		$appointments_page = get_page_by_path( 'appointments' );
		if ( $appointments_page && 'publish' === get_post_status( $appointments_page ) ) {
			$cta_url = get_permalink( $appointments_page );
		} else {
			// Fallback: replace 42 with a real page ID if you have one
			$fallback_page_id = 42;
			if ( $fallback_page_id && get_post_status( $fallback_page_id ) ) {
				$cta_url = get_permalink( $fallback_page_id );
			} else {
				// Last-resort: use a slug-based URL which works regardless of permalinks
				$cta_url = home_url( '/appointments/' );
			}
		}
		$cta_url = esc_url( $cta_url );
		?>
		<section class="hero-section<?php echo esc_attr( $compact_class ); ?>" role="banner" aria-label="Welcome to Our Children's Medical Clinic">
			<div class="hero-container">
				<div class="hero-content">
					<h1 class="hero-headline">Caring for Your Little Heroes</h1>
					<p class="hero-subheading">Expert pediatric care with love, compassion, and a touch of magic to make every visit special.</p>
					<a href="<?php echo $cta_url; ?>" class="hero-cta" aria-label="Book an appointment with our clinic">Book an Appointment</a>
				</div>
				<div class="hero-shapes">
					<!-- Subtle playful shapes -->
					<div class="shape shape-1"></div>
					<div class="shape shape-2"></div>
					<div class="shape shape-3"></div>
				</div>
			</div>
		</section>

		<style>
		.hero-section {
			position: relative;
			background: linear-gradient(135deg, #4A90E2 0%, #FF6B8A 50%, #FFFFFF 100%);
			overflow: hidden;
			padding: 100px 20px;
			min-height: 60vh;
			display: flex;
			align-items: center;
			justify-content: center;
			color: #000000;
		}

		.hero-container {
			max-width: 1200px;
			width: 100%;
			position: relative;
			z-index: 2;
			text-align: center;
		}

		.hero-content {
			opacity: 0;
			transform: translateY(30px);
			animation: fadeInUp 1s ease-out 0.5s forwards;
		}

		.hero-headline {
			font-size: 3.5rem;
			font-weight: 700;
			margin-bottom: 1rem;
			color: #FFFFFF;
			text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
			line-height: 1.2;
		}

		.hero-subheading {
			font-size: 1.5rem;
			margin-bottom: 2rem;
			color: #FFFFFF;
			max-width: 600px;
			margin-left: auto;
			margin-right: auto;
			line-height: 1.6;
			opacity: 0.9;
		}

		.hero-cta {
			display: inline-block;
			background: linear-gradient(135deg, #FF6B8A, #4A90E2);
			color: #FFFFFF;
			padding: 15px 30px;
			text-decoration: none;
			font-size: 1.2rem;
			font-weight: 600;
			border-radius: 50px;
			box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
			transition: all 0.3s ease;
			position: relative;
			overflow: hidden;
		}

		.hero-cta::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
			transition: left 0.5s;
		}

		.hero-cta:hover {
			transform: translateY(-3px);
			box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
		}

		.hero-cta:hover::before {
			left: 100%;
		}

		.hero-shapes {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			pointer-events: none;
			z-index: 1;
		}

		.shape {
			position: absolute;
			border-radius: 50%;
			background: rgba(255, 255, 255, 0.1);
			animation: float 6s ease-in-out infinite;
		}

		.shape-1 {
			width: 80px;
			height: 80px;
			top: 10%;
			left: 10%;
			animation-delay: 0s;
		}

		.shape-2 {
			width: 60px;
			height: 60px;
			top: 60%;
			right: 15%;
			animation-delay: 2s;
			background: rgba(255, 107, 138, 0.2);
		}

		.shape-3 {
			width: 100px;
			height: 100px;
			bottom: 20%;
			left: 20%;
			animation-delay: 4s;
			background: rgba(74, 144, 226, 0.15);
		}

		@keyframes fadeInUp {
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		@keyframes float {
			0%, 100% {
				transform: translateY(0px);
			}
			50% {
				transform: translateY(-20px);
			}
		}

		/* Compact (smaller) variant for non-front pages */
		.hero-section.compact {
			padding: 40px 12px;
			min-height: 30vh;
		}
		.hero-section.compact .hero-container {
			max-width: 900px;
		}
		.hero-section.compact .hero-headline {
			font-size: 1.8rem;
		}
		.hero-section.compact .hero-subheading {
			font-size: 0.95rem;
			max-width: 480px;
		}
		.hero-section.compact .hero-cta {
			padding: 9px 18px;
			font-size: 0.95rem;
		}
		.hero-section.compact .shape-1,
		.hero-section.compact .shape-2,
		.hero-section.compact .shape-3 {
			/* reduce shapes size for compact */
			display: none;
		}

		/* Ensure responsive tweaks for compact */
		@media (max-width: 768px) {
			.hero-section.compact {
				padding: 40px 12px;
				min-height: 30vh;
			}
			.hero-section.compact .hero-headline {
				font-size: 1.8rem;
			}
			.hero-section.compact .hero-subheading {
				font-size: 0.95rem;
			}
			.hero-section.compact .hero-cta {
				padding: 9px 18px;
				font-size: 0.95rem;
			}
		}
		</style>

		<script>
		document.addEventListener('DOMContentLoaded', function() {
			// Add slide-in animation for shapes on load
			const shapes = document.querySelectorAll('.shape');
			shapes.forEach((shape, index) => {
				shape.style.opacity = '0';
				shape.style.transform = 'translateY(50px)';
				setTimeout(() => {
					shape.style.transition = 'all 1s ease-out';
					shape.style.opacity = '1';
					shape.style.transform = 'translateY(0)';
				}, 500 + index * 200);
			});
		});
		</script>
		<?php
	}
}

// Avoid printing in admin and avoid duplicate on front page if theme already includes this template there.
if ( ! is_admin() ) {
	if ( is_front_page() || is_home() ) {
		// If this file is included directly on the front page, print the full hero.
		// If the theme already included this file for front page, this ensures existing behavior stays identical.
		wp_personal_project_render_hero( array( 'compact' => false ) );
	} else {
		// For every other public page (services, contact, doctors, appointments, etc.)
		// print a slightly smaller variant hooked to wp_body_open so it appears near top of page content.
		add_action( 'wp_body_open', function() {
			if ( ! is_admin() ) {
				wp_personal_project_render_hero( array( 'compact' => true ) );
			}
		} );
	}
}
?>
