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

$top_banner_text = 'Serving Homeowners, Landlords & Developers All Over the UK';

$scopes = array(
	array( 'title' => 'Party Wall Notice', 'sub' => 'Sections 1, 3 & 6 notices' ),
	array( 'title' => 'Schedule of Condition', 'sub' => 'Pre-works photographic record' ),
	array( 'title' => 'Building Survey', 'sub' => 'Defect & structural inspections' ),
	array( 'title' => 'Party Wall Award', 'sub' => 'Agreed surveyor process' ),
);

$notices = array(
	array( 'time' => '1 MONTH', 'title' => 'Section 1 — Line of Junction Notice', 'desc' => 'Usually needed before building a new wall up to or along a shared boundary line.' ),
	array( 'time' => '2 MONTHS', 'title' => 'Section 3 — Party Structure Notice', 'desc' => 'Usually needed for structural work, steel beam supports, or cutting into a shared wall.' ),
	array( 'time' => '1 MONTH', 'title' => 'Section 6 — Adjacent Excavation Notice', 'desc' => 'Usually needed when digging foundations within 3m or 6m of neighbouring buildings.' ),
);

$default_estimate_url = add_query_arg( 'scope', rawurlencode( $scopes[0]['title'] ), $pulse['estimate'] );
$whatsapp_expert_url  = add_query_arg( 'text', rawurlencode( 'Hi VPDL, I would like to speak to an expert about my building survey or Party Wall notice.' ), $brand['whatsapp'] );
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
			<span><?php echo esc_html( $top_banner_text ); ?></span>
			<span>
				<a href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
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
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Building Surveying Logo">
				<?php endif; ?>
				<span class="bsm-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="bsm-actions">
				<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
				<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="bsm-btn bsm-btn-primary" id="bsmHeaderEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Trust Hero -->
		<section class="bsm-hero">
			<div class="bsm-wrap bsm-hero-grid">
				<div>
					<span class="bsm-kicker">Building Surveys &amp; Party Wall · All Over the UK</span>
					<h1>Clear <span>building surveys &amp; Party Wall</span> advice before work begins.</h1>
					<p class="bsm-lead">From Schedules of Condition and Party Wall etc. Act 1996 notices to defect inspections and surveyor coordination, we keep every document organised and easy to access in your Pulse account.</p>
					<div class="bsm-actions">
						<a class="bsm-btn bsm-btn-primary" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
						<a class="bsm-btn bsm-btn-blue" id="bsmHeroEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
						<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
					</div>
					<div class="bsm-quick-checks">
						<span><i>✓</i> Party Wall etc. Act 1996</span>
						<span><i>✓</i> Registered in England</span>
						<span><i>✓</i> All Over the UK</span>
					</div>
				</div>
				<div class="bsm-hero-media">
					<img src="<?php echo esc_url( $img_base . '4.jpg' ); ?>" alt="UK Building Survey and Adjoining Property Party Wall Inspection">
				</div>
			</div>
		</section>

		<!-- Section 2: Interactive Scope Checklist & Statutory Notices -->
		<section class="bsm-section">
			<div class="bsm-wrap bsm-split-layout">
				<div>
					<div class="bsm-section-head">
						<h2>Party Wall Notice &amp; Building Survey Guide</h2>
						<p>Choose the survey or notice type you need below to create your budget estimate in Pulse.</p>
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
					<img src="<?php echo esc_url( $img_base . '2.jpg' ); ?>" alt="Schedule of Condition Photographic Survey Record">
					<div class="bsm-aside-body">
						<h3>Your Project Document Vault</h3>
						<p>Keep every Party Wall notice, Schedule of Condition, and estimate stored in one secure place for easy viewing and PDF downloads.</p>
						<ul class="bsm-aside-list">
							<li>Boundary and adjoining owner checks</li>
							<li>Dated photographic baseline records</li>
							<li>Quick online budget estimates</li>
							<li>Direct PDF report downloads</li>
						</ul>
						<a class="bsm-btn bsm-btn-primary bsm-btn-full" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs ↗</a>
					</div>
				</aside>
			</div>
		</section>

		<!-- Section 3: Pulse Customer Band -->
		<section class="bsm-cta-section">
			<div class="bsm-wrap">
				<div class="bsm-cta-band">
					<div>
						<span class="bsm-kicker bsm-kicker-light">Start Your Project</span>
						<h2>View your building survey &amp; Party Wall estimates.</h2>
						<p>Get started online below, or reach our team at <?php echo esc_html( $brand['email'] ); ?> and WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="bsm-actions">
						<a class="bsm-btn bsm-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs ↗</a>
						<a class="bsm-btn bsm-btn-ghost" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="bsm-footer">
		<div class="bsm-wrap bsm-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · All Over the UK</span>
			<span class="bsm-footer-links">
				<a href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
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