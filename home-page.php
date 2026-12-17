<?php
/**
 * File: home-page.php
 * Purpose: Home page 
 * Theme: BizFlex
 * Author: Naveed Anjum
 * 
 * 
 * Template Name: Home Page Template
 * 
 * @link    https://developer.wordpress.org/themes/basics/template-hierarchy/
 * @package BizFlex
 */

get_header();
?>

<main class="bf-main">
	<?php get_template_part('template-parts/content', 'banner');?>

	<?php get_template_part('template-parts/content', 'reviews');?>

	<section class="bf-call-to-action-services bf-sec-space">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-6">
					<p class="bf-call-btn">Call STS Electric to schedule services for your home or business.</p>
				</div>
				<div class="col-md-6">
					<div class="bixflex-action">
						<a href="<?php echo get_bizflex_home_url('service'); ?>" class="bf-btn bf-btn-large bf-secondary-btn" >View Full Range Of Services</a>
						<div class="bixflex-action-number">
							<?php echo get_sop_icon('phone-call', 25, 'var(--bf-primary-color)'); ?>
							<a href="tel:7737211111" >(773) 721-1111</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="bf-primary-services bf-sec-space">
		<div class="container">
			<h3 style="font-size: 4rem; color: var(--bf-text-color, #000000); font-weight: 600; line-height: 1.2; text-align: center; margin-bottom: 25px;">Explore Our <span style="color: var(--bf-primary-color);">Full Range</span> of Services</h3>
			<div class="row">
				<div class="col-md-6 services-left">
					<div class="bf-services-wrapper">
						<?php
						$service_ids = [10889, 10893, 10903, 10905, 10902];
						foreach ($service_ids as $service_id) :
							$post =  get_post( $service_id );
							$permalink = get_permalink( $service_id );
							$service_name = $post->post_name;
							$service_title = $post->post_title;
							?>
							<div class="bf-services">
								<div class="bf-services-inner">
									<div class="bf-service-icon">
										<?php echo get_bizflex_svg_icon($service_name, 50, '#209F51'); ?>
									</div>
									<div class="bf-service-name">
										<a href="<?php echo $permalink; ?>" aria-label="<?php echo $service_title; ?>">
											<?php echo $service_title; ?>
										</a>
									</div>
								</div>
								<div class="bf-services-arrow">
									<a href="<?php echo $permalink; ?>" aria-label="<?php echo $service_title; ?>">
										<?php echo get_bizflex_svg_icon('right-long-arrow', 24, '#0081b5'); ?>
									</a>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="col-md-6 services-right">
					<div class="bf-services-wrapper">
						<?php
						$service_ids = [10906, 10891, 10890, 10900, 10907];
						foreach ($service_ids as $service_id) :
							$post =  get_post( $service_id );
							$permalink = get_permalink( $service_id );
							$service_name = $post->post_name;
							$service_title = $post->post_title;
							?>
							<div class="bf-services">
								<div class="bf-services-inner">
									<div class="bf-service-icon">
										<?php echo get_bizflex_svg_icon($service_name, 50, '#209F51'); ?>
									</div>
									<div class="bf-service-name">
										<a href="<?php echo $permalink; ?>" aria-label="<?php echo $service_title; ?>">
											<?php echo $service_title; ?>
										</a>
									</div>
								</div>
								<div class="bf-services-arrow">
									<a href="<?php echo $permalink; ?>" aria-label="<?php echo $service_title; ?>">
										<?php echo get_bizflex_svg_icon('right-long-arrow', 24, '#0081b5'); ?>
									</a>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="bf-secondary-services">
		<div class="container">
			<h4>Regardless of your electrical needs, our staff has the knowledge and skills to get you back up and running, whether it's a <span>residential</span>, <span>commercial</span>, or <span>industrial</span> property.</h4>
			<div class="row">
				<div class="col-md-6">
					<div class="accordion" id="accordion-services">
						<?php
						$service_ids = [10910, 10908, 10909];

						foreach ($service_ids as $index => $service_id) :
							$post = get_post($service_id);
							$permalink = get_permalink($service_id);
							$service_name = $post->post_name;
							$service_title = $post->post_title;
							$service_summary = $post->post_excerpt;
							$collapse = ($index === 0) ? '' : 'collapsed';
							?>
							<div class="accordion-item">
								<h3 class="accordion-header">
									<button class="accordion-button <?php echo $collapse; ?>" type="button" 
										onclick="document.querySelectorAll('.service-image-col').forEach(el => el.classList.remove('active'));
										document.getElementById('image-col-<?php echo $service_id; ?>').classList.add('active');"
										data-bs-toggle="collapse" 
										data-bs-target="#collapse-service-<?php echo $service_id; ?>">
										<?php echo get_bizflex_svg_icon($service_name, 40, ''); ?>
										<?php echo esc_html($service_title); ?>
									</button>
								</h3>
								<div id="collapse-service-<?php echo $service_id; ?>" 
									class="accordion-collapse collapse <?php echo ($index === 0) ? 'show' : ''; ?>"
									data-bs-parent="#accordion-services"> <!-- ← ADD THIS -->
									<div class="accordion-body">
										<?php echo wp_kses_post($service_summary); ?>
										<p>
											<a href="<?php echo $permalink; ?>">
												Explore <?php echo esc_html($service_title); ?> <?php echo get_bizflex_svg_icon('right-long-arrow', 24, '#ffffff'); ?>
											</a>
										</p>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="col-md-6">
					<?php
					foreach ($service_ids as $index => $service_id) :
						$post = get_post($service_id);
						$service_title = $post->post_title;
						$thumbnail_url = get_the_post_thumbnail_url($service_id, 'large');
						$service_image = $thumbnail_url ?: get_bizflex_image('electrician-near-me.jpg');
						?>
						<div id="image-col-<?php echo $service_id; ?>" 
							class="service-image-col <?php echo ($index === 0) ? 'active' : ''; ?>">
							<img src="<?php echo esc_url($service_image); ?>" 
							width="555"
							height="453"
							alt="<?php echo esc_html($service_title); ?>" 
							class="bf-market-image img-fluid"
							loading="eager">
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	
	
	<section class="bf-industries bf-sec-space bg-gray ">
		<div class="container">
			<h2>Powering Businesses Across Industries</h2>

			<div class="row">
				<div class="col-md-4">
					<div class="bf-industries-inner">
						<div>
						<?php echo get_bizflex_svg_icon('medical-facilities', 40, '#ffffff'); ?>
						<h3>Medical Facilities</h3>
					</div>
						<p>STS Electric team has extensive experience and is certified to work with nurse call systems, MRI, X-ray equipment, fire alarm systems, automatic power transfer switches, emergency power distribution and fire alarm and safety systems.</p>
					</div>
				</div>
				<div class="col-md-4">
					<div class="bf-industries-inner">
						<div>
						<?php echo get_bizflex_svg_icon('bars-and-restaurants', 40, '#ffffff'); ?>
						<h3>Bars & Restaurants</h3>
					</div>
						<p>Through years of experience, we have acquired a clear understanding of the technical requirements of commercial kitchens. We can design, build, and maintain the entire electrical system including power installation, lighting controls, audio systems, and low voltage cabling.</p>
					</div>
				</div>
				<div class="col-md-4">
					<div class="bf-industries-inner">
						<div>
						<?php echo get_bizflex_svg_icon('retail-stores', 40, '#ffffff'); ?>
						<h3>Retail Stores</h3>
					</div>
						<p>STS Electric has a skilled & qualified team of licensed electricians & dedicated project managers, to efficiently deal with specific requirements of the retail industry. We can design, build, & maintain the entire electrical system including power installation, lighting controls, audio systems, & low voltage cabling.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="bf-why-sts bf-sec-space">
		<div class="container">
			<h2>Why Choose <span>STS Electric?</span></h2>
			<p>When you hire a licensed electrician with STS Electric, we answer all your questions in layman’s terms because you deserve to understand what you’re paying for. We keep you updated throughout the process so you’re never surprised or wondering what’s going on. Our job is to serve you, and we take that job seriously from the moment you call us until the job is completed to everyone’s satisfaction.</p>
			<div class="row">
				<div class="col-md-4 col-6">
					<div class="bf-why-sts-inner">
						<?php echo get_bizflex_svg_icon('tiem-jar', 40, '#ffffff'); ?>
						<h3>Fastest response times in the industry</h3>
					</div>
				</div>
				<div class="col-md-4 col-6">
					<div class="bf-why-sts-inner">
						<?php echo get_bizflex_svg_icon('wallet', 40, '#ffffff'); ?>
						<h3><h3>Competitive Pricing</h3></h3>
					</div>
				</div>

				<div class="col-md-4 col-6">
					<div class="bf-why-sts-inner">
						<?php echo get_bizflex_svg_icon('security', 40, '#ffffff'); ?>
						<h3>Precision in every detail</h3>
					</div>
				</div>
				<div class="col-md-4 col-6">
					<div class="bf-why-sts-inner">
						<?php echo get_bizflex_svg_icon('chat', 40, '#ffffff'); ?>
						<h3>Clear, client-focused communication</h3>
					</div>
				</div>
				<div class="col-md-4 col-6">
					<div class="bf-why-sts-inner">
						<?php echo get_bizflex_svg_icon('light', 40, '#ffffff'); ?>
						<h3>Done right the first time — so you can move on with ease</h3>
					</div>
				</div>
				<div class="col-md-4 col-6">
					<div class="bf-why-sts-inner">
						<?php echo get_bizflex_svg_icon('hand-shake', 40, '#ffffff'); ?>
						<h3>Expertise You can trust</h3>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php get_template_part('template-parts/content', 'benefits');?>

	<section class="bf-sec-space bf-members">
		<div class="container">
			<div class="row">
				<div class="col-md-4">
					<div class="bf-members-inner">
						<img src="<?php echo get_bizflex_image('ftl-finance.svg'); ?>" width="180" height="67" alt="FTL Finance Logo">
						<p>FTL Finance offers convenient fixed interest rate financing for residential installations</p>
						<div class="ftl-finance-btn">
							<a href="https://beta.apptracker.ftlfinance.com/new/C18808" class="bf-btn bf-secondary-btn" target="_blank">Apply Now</a>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="bf-members-inner">
						<img src="<?php echo get_bizflex_image('lutron-electronics-logo.svg'); ?>" width="180" height="67" alt="Lutron Electronics Logo">
						<p>Control individual lights, shades, thermostats, and speakers even when you’re away from home. Experience high quality service from conception through completion and ongoing support.</p>
					</div>
				</div>
				<div class="col-md-4">
					<div class="bf-members-inner">
						<img src="<?php echo get_bizflex_image('bbb-logo.svg'); ?>" width="180" height="67" alt="BBB A+ Rating">
						<p>Accredited Member of the Better Business Bureau with an “A+” rating. We strive to provide the very best customer service and we serve all our clients with honesty and fairness.</p>
						<div class="ftl-finance-btn">
							<a href="https://www.bbb.org/us/il/chicago/profile/electrician/sts-electric-0654-12007995" class="bf-btn bf-secondary-btn" target="_blank">View BBB Profile</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
</main>


<?php get_footer(); ?>