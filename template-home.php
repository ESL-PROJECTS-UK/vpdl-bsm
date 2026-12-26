<?php
/*
Template Name: Front Page
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand    = vpdl_bsm_brand_info();
$pulse    = vpdl_bsm_pulse_urls();
$img_base = get_stylesheet_directory_uri() . '/assets/img/';
$logo_url = $img_base . 'logo.png';

$scopes = array(
	array( 'title' => 'Party Wall Notice', 'sub' => 'Sections 1, 2 & 6 notices' ),
	array( 'title' => 'Schedule of Condition', 'sub' => 'Pre-works photographic log' ),
	array( 'title' => 'Building Survey', 'sub' => 'Defect & structural checks' ),
	array( 'title' => 'Party Wall Award', 'sub' => 'Agreed surveyor workflow' ),
);

$notices = array(
	array( 'time' => '1 MONTH', 'title' => 'Section 1 — Line of Junction Notice', 'desc' => 'Required before building a new wall up to or astride the boundary line.' ),
	array( 'time' => '2 MONTHS', 'title' => 'Section 3 — Party Structure Notice', 'desc' => 'Required for structural alterations, steel beam pockets, or cutting into a shared wall.' ),
	array( 'time' => '1 MONTH', 'title' => 'Section 6 — Adjacent Excavation Notice', 'desc' => 'Required for foundations excavated within 3m or 6m of neighbouring structures.' ),
);

$default_estimate_url = add_query_arg( 'scope', rawurlencode( $scopes[0]['title'] ), $pulse['estimate'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<div class="bsm-topbar">
		<div class="bsm-wrap bsm-topbar-inner">
			<span><?php echo esc_html( $brand['host'] ); ?> · <?php echo esc_html( $brand['vat_note'] ); ?></span>
			<span>
				<a href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</div>

	<header class="bsm-header">
		<div class="bsm-wrap bsm-nav-inner">
			<a class="bsm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Logo">
				<?php endif; ?>
				<span class="bsm-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="bsm-actions">
				<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $pulse['expert'] ); ?>">Speak to Expert</a>
				<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="bsm-btn bsm-btn-primary" id="bsmHeaderEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Estimate in 60s</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Trust Hero -->
		<section class="bsm-hero">
			<div class="bsm-wrap bsm-hero-grid">
				<div>
					<span class="bsm-kicker">Building Survey &amp; Party Wall · <?php echo esc_html( $brand['vat_note'] ); ?></span>
					<h1>Clear <span>surveys &amp; Party Wall</span> compliance before works start.</h1>
					<p class="bsm-lead">Schedules of condition, statutory Party Wall Act 1996 notices, defect diagnostics, and surveyor coordination — tracked cleanly in your Pulse dashboard.</p>
					<div class="bsm-actions">
						<a class="bsm-btn bsm-btn-primary" href="<?php echo esc_url( $pulse['expert'] ); ?>">Speak to Expert</a>
						<a class="bsm-btn bsm-btn-blue" id="bsmHeroEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Estimate in 60s</a>
						<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard</a>
					</div>
					<div class="bsm-quick-checks">
						<span><i>✓</i> Party Wall etc. Act 1996</span>
						<span><i>✓</i> Registered in England</span>
						<span><i>✓</i> No VAT Charged</span>
					</div>
				</div>
				<div class="bsm-hero-media">
					<img src="<?php echo esc_url( $img_base . '4.jpg' ); ?>" alt="Building Survey and Adjoining Property Inspection">
				</div>
			</div>
		</section>

		<!-- Section 2: Interactive Scope Checklist & Statutory Notices -->
		<section class="bsm-section">
			<div class="bsm-wrap bsm-split-layout">
				<div>
					<div class="bsm-section-head">
						<h2>Party Wall Notice &amp; Survey Guide</h2>
						<p>Select your survey or notice type below to launch a 60-second estimate inside Pulse.</p>
					</div>

					<div class="bsm-scope-grid" role="group" aria-label="BSM scope selector">
						<?php foreach ( $scopes as $idx => $scope ) : ?>
							<button
								type="button"
								class="bsm-scope-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>"
								data-estimate-url="<?php echo esc_url( add_query_arg( 'scope', rawurlencode( $scope['title'] ), $pulse['estimate'] ) ); ?>"
							>
								<strong><?php echo esc_html( $scope['title'] ); ?></strong>
								<small><?php echo esc_html( $scope['sub'] ); ?></small>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="bsm-notice-list">
						<?php foreach ( $notices as $notice ) : ?>
							<article class="bsm-notice-card">
								<span class="bsm-notice-badge"><?php echo esc_html( $notice['time'] ); ?></span>
								<div>
									<h4><?php echo esc_html( $notice['title'] ); ?></h4>
									<p><?php echo esc_html( $notice['desc'] ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>

				<aside class="bsm-aside-card">
					<img src="<?php echo esc_url( $img_base . '2.jpg' ); ?>" alt="Schedule of Condition Record">
					<div class="bsm-aside-body">
						<h3>Pulse Document Vault</h3>
						<p>Every notice, schedule of condition, and customer estimate is stored for read and PDF download inside Pulse.</p>
						<ul class="bsm-aside-list">
							<li>Boundary &amp; adjoining owner checks</li>
							<li>Dated photographic baseline logs</li>
							<li>Instant 60-second estimate routing</li>
							<li>Direct customer PDF downloads</li>
						</ul>
						<a class="bsm-btn bsm-btn-primary bsm-btn-full" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard ↗</a>
					</div>
				</aside>
			</div>
		</section>

		<!-- Section 3: Pulse Customer Band -->
		<section class="bsm-cta-section">
			<div class="bsm-wrap">
				<div class="bsm-cta-band">
					<div>
						<span class="bsm-kicker bsm-kicker-light">Pulse Customer Portal</span>
						<h2>Access your survey &amp; Party Wall estimates.</h2>
						<p>Sign in to Pulse to read and download estimates, or contact <?php echo esc_html( $brand['email'] ); ?> / WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="bsm-actions">
						<a class="bsm-btn bsm-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard ↗</a>
						<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="bsm-footer">
		<div class="bsm-wrap bsm-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · <?php echo esc_html( $brand['vat_note'] ); ?></span>
			<span class="bsm-footer-links">
				<a href="<?php echo esc_url( $brand['main_site'] ); ?>">Main Site</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard</a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</footer>

	<script>
	(function() {
		var btns = document.querySelectorAll('.bsm-scope-btn');
		var hBtn = document.getElementById('bsmHeaderEstimateBtn');
		var heroBtn = document.getElementById('bsmHeroEstimateBtn');

		function updateEstimateUrls(url) {
			if (!url) return;
			if (hBtn) hBtn.setAttribute('href', url);
			if (heroBtn) heroBtn.setAttribute('href', url);
		}

		var activeBtn = document.querySelector('.bsm-scope-btn.is-active');
		if (activeBtn) {
			updateEstimateUrls(activeBtn.getAttribute('data-estimate-url'));
		}

		btns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				btns.forEach(function(b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				updateEstimateUrls(btn.getAttribute('data-estimate-url'));
			});
		});
	})();
	</script>

<?php wp_footer(); ?>
</body>
</html>