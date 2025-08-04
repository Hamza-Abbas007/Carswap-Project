<?php
mvl_enqueue_header_scripts_styles('sell-a-car-form');

$trade_in_nonce = wp_create_nonce('stm_trade_in_nonce');
$action_hash    = (isset($args['is_modal']) && $args['is_modal']) ? '#error-fields' : '';
$uniqid         = uniqid();

// Generating mail.
$recaptcha_enabled    = apply_filters('motors_vl_get_nuxy_mod', 0, 'enable_recaptcha');
$recaptcha_public_key = apply_filters('motors_vl_get_nuxy_mod', '', 'recaptcha_public_key');
$recaptcha_secret_key = apply_filters('motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key');
$stm_errors           = array();

$taxonomy_for_car_replacement = array('make', 'serie', 'ca-year', 'mileage', 'fuel', 'engine', 'transmission', 'drive', 'exterior-color', 'interior-color');
$_taxonomy = (!$taxonomy_for_car_replacement) ? array() : $taxonomy_for_car_replacement;
$filter = apply_filters('stm_listings_filter_func', null);

// phpcs:ignore WordPress.Security
if ($recaptcha_enabled && isset($_POST['g-recaptcha-response']) && ! stm_motors_check_recaptcha($recaptcha_secret_key, sanitize_text_field($_POST['g-recaptcha-response']))) {
	$stm_errors['recaptcha_error'] = esc_html__('Please prove you\'re not a robot', 'stm_vehicles_listing') . '<br />';
}

$required_fields = array(
	'make' => __('Make', 'motors-child'),
	'serie' => __('Serie', 'motors-child'),
	'ca-year' => __('Year', 'motors-child'),
	'mileage' => __('Mileage', 'motors-child'),
	'fuel' => __('Fuel', 'motors-child'),
	'first_name' => __('First name', 'motors-child'),
	'last_name' => __('Last name', 'motors-child'),
	'email' => __('Email', 'motors-child'),
	'phone' => __('Phone', 'motors-child'),
);

if (class_exists('\\STM_GDPR\\STM_GDPR')) {
	$required_fields['motors-gdpr-agree'] = __('GDPR', 'motors-child');
}

$non_required_fields = array(
	'transmission' => __('Transmission', 'motors-child'),
	'engine' => __('Engine', 'motors-child'),
	'drive' => __('Drive', 'motors-child'),
	'vin' => __('Vin', 'motors-child'),
	'video_url'          => __('Video url', 'motors-child'),
	'exterior-color' => __('Exterior color', 'motors-child'),
	'interior-color' => __('Interior color', 'motors-child'),
	'owner' => __('Owner', 'motors-child'),
	'exterior_condition' => __('Exterior condition', 'motors-child'),
	'interior_condition' => __('Interior condition', 'motors-child'),
	'accident' => __('Accident', 'motors-child'),
	'comments' => __('Comments', 'motors-child'),
);

/* translators: listing title */
$args = (is_singular(apply_filters('stm_listings_post_type', 'listings'))) ? array('car' => sprintf(__('Request for %s', 'stm_vehicles_listing'), get_the_title())) : array();

$mail_send = false;

// Sanitize required fields.
foreach ($required_fields as $key => $field) {
	// Check default fields.
	if (!empty($_POST[$key])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ($key === 'make' || $key === 'serie' || $key === 'fuel') {
			$term = get_term_by('slug', $_POST[$key], $key);
			$args[$key] = sanitize_text_field($term->name);
		} else {
			$args[$key] = sanitize_text_field($_POST[$key]); // phpcs:ignore WordPress.Security
		}
	} else {
		$stm_errors[$key] = __('Please fill', 'motors-child') . ' ' . $field . ' ' . __('field', 'motors-child') . '<br/>';
	}
}

// Check email.
if (!empty($_POST['email']) && is_email(sanitize_email(wp_unslash($_POST['email'])))) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$args['email'] = sanitize_email(wp_unslash($_POST['email'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
} else {
	$stm_errors['email'] = __('Your email address is invalid', 'motors-child') . '<br/>';
}

// Check phone.
if (!empty($_POST['phone']) && is_numeric($_POST['phone'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$args['phone'] = sanitize_text_field(wp_unslash($_POST['phone'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
} else {
	$stm_errors['phone'] = __('Your phone is invalid', 'motors-child') . '<br/>';
}

// Non required fields.
foreach ($non_required_fields as $key => $field) {
	if (!empty($_POST[$key])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ('video_url' === $key) {
			$args['video_url'] = esc_url(sanitize_text_field($_POST['video_url'])); // phpcs:ignore WordPress.Security
		} else if ($key === 'transmission' || $key === 'drive' || $key === 'exterior-color' || $key === 'interior-color') {
			$term = get_term_by('slug', $_POST[$key], $key);
			$args[$key] = sanitize_text_field($term->name);
		} else {
			$args[$key] = sanitize_text_field($_POST[$key]); // phpcs:ignore WordPress.Security
		}
	}
}

$files = array();

if (!empty($_FILES)) {
	$stm_urls = '';

	foreach ($_FILES as $file) {
		if (is_array($file)) {
			$attachment_id = apply_filters('stm_upload_user_file', false, $file);
			$files[]       = get_attached_file($attachment_id);
			$url           = wp_get_attachment_url($attachment_id);
			$stm_urls     .= $url . '<br/>';
		}
	}

	$args['image_urls'] = esc_url($stm_urls);
}

$body = apply_filters('get_generate_template_view', '', 'trade_in', $args);

if (!empty($_POST) && !wp_verify_nonce($_POST['_wpnonce'], 'stm_trade_in_nonce')) {
	$stm_errors['nonce'] = __('Nonce is expired', 'stm_vehicles_listing') . '<br/>';
}

if (!empty($body) && empty($stm_errors)) {
	// $to = get_bloginfo('admin_email');
	$author_id = get_post_field('post_author', get_the_ID());
	$to = get_the_author_meta('user_email', $author_id);

	if (is_singular(apply_filters('stm_listings_post_type', 'listings'))) {
		$subject = apply_filters('get_generate_subject_view', '', 'trade_in', $args);
	} else {
		$subject = apply_filters('get_generate_subject_view', '', 'sell_a_car', $args);
	}

	add_filter('wp_mail_content_type', 'stm_set_html_content_type_mail');

	$stm_blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);
	$wp_email     = 'wordpress@' . preg_replace('#^www\.#', '', strtolower(apply_filters('stm_get_global_server_val', 'SERVER_NAME')));
	$headers[]    = 'From: ' . $stm_blogname . ' <' . $wp_email . '>' . "\r\n";

	wp_mail($to, $subject, $body, $headers, $files);

	remove_filter('wp_mail_content_type', 'stm_set_html_content_type_mail');

	$mail_send = true;
	$_POST     = array();
	$_FILES    = array();
}
?>

<!-- Load image on load preventing lags-->

<?php if (!$mail_send) { ?>
	<div class="stm-sell-a-car-form stm-sell-a-car-form-<?php echo esc_attr($uniqid); ?> trade-offer-function-selection-form" data-form-id="<?php echo esc_attr($uniqid); ?>">

		<div id="trade-offer-function-selection-box">
			<div class="row">
				<div class="col-xs-12 col-md-6 mb-8 mb-lg-0 v-divider">
					<div class="flex flex-col justify-center items-center">
						<img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/garage.png'); ?>" alt="<?php esc_html_e('Garage', 'motors-child'); ?>" class="trade-offer-function-selection-icon" />
						<?php if (is_user_logged_in()) : ?>
							<button type="button" id="select-car-from-my-garage-button" class="custom-button-primary"><?php esc_html_e('Select car from my garage', 'motors-child'); ?></button>
						<?php else : ?>
							<p style="color: #888888; font-size: 12px;"><?php esc_html_e('Please, log in to select your car.', 'motors-child'); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<div class="col-xs-12 col-md-6">
					<div class="flex flex-col justify-center items-center">
						<img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/upload.png'); ?>" alt="<?php esc_html_e('Upload', 'motors-child'); ?>" class="trade-offer-function-selection-icon" />
						<button type="button" id="enter-my-car-details-button" class="custom-button-primary"><?php esc_html_e('Enter my car details', 'motors-child'); ?></button>
					</div>
				</div>
			</div>
		</div>

		<div id="select-car-from-my-garage-message" class="hidden wpcf7-response-output wpcf7-mail-sent-ok">
			<?php esc_html_e('Trade offer successfully sent!', 'motors-child'); ?>
		</div>
		<div id="select-car-from-my-garage-box" class="hidden">
			<div class="form-navigation">
				<div class="row">
					<div id="select-car-from-my-garage-box-step-one" class="col d-md-flex">
						<a href="#step-one-in-select-car-from-my-garage" class="form-navigation-unit active" data-tab="step-one-in-select-car-from-my-garage">
							<div class="number heading-font">1.</div>
							<div class="title heading-font"><?php esc_html_e('Your car', 'motors-child'); ?></div>
							<div class="sub-title"><?php esc_html_e('Select car from your garage', 'motors-child'); ?></div>
						</a>
					</div>
					<div id="select-car-from-my-garage-box-step-two" class="col d-none d-md-flex">
						<a href="#step-two-in-select-car-from-my-garage" class="form-navigation-unit" data-tab="step-two-in-select-car-from-my-garage">
							<div class="number heading-font">2.</div>
							<div class="title heading-font"><?php esc_html_e('Contact details', 'motors-child'); ?></div>
							<div class="sub-title"><?php esc_html_e('Enter your contact details', 'motors-child'); ?></div>
						</a>
					</div>
				</div>
			</div>

			<div class="form-content">
				<form id="select-car-from-my-garage-form" enctype="multipart/form-data">
					<!-- STEP ONE -->
					<div id="step-one-in-select-car-from-my-garage" class="form-content-unit active">
						<input type="hidden" name="_wpnonce" value="<?php echo esc_attr($trade_in_nonce); ?>" />
						<input type="hidden" name="ID" value="<?php echo get_the_ID(); ?>" />

						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<select id="select-car-from-my-garage-value" name="select-car-from-my-garage-value" aria-label="<?php esc_attr_e('Select your car', 'motors-child'); ?>" class="form-control" required>
										<option value="" selected disabled><?php esc_html_e('Select your car', 'motors-child'); ?></option>

										<?php
										global $current_user;

										$args = array(
											'post_type' => 'listings',
											'author' => $current_user->ID,
											'orderby' => 'post_title',
											'order' => 'ASC',
											'posts_per_page' => -1
										);

										$wp_query = new WP_Query($args);

										if ($wp_query->have_posts()) : ?>
											<?php while ($wp_query->have_posts()) : ?>
												<?php $wp_query->the_post(); ?>
												<option value=<?php echo get_the_ID(); ?>>
													<?php echo get_the_title(); ?>
												</option>
											<?php endwhile; ?>
										<?php else : ?>
											<p><?php esc_html_e('No cars', 'motors-child'); ?></p>
										<?php endif; ?>
										<?php wp_reset_postdata(); ?>

									</select>
								</div>

								<div class="flex flex-col flex-md-row">
									<button type="button" id="step-two" class="button mb-4 mb-md-0 mr-md-4">
										<?php esc_html_e('Continue', 'motors-child'); ?>
									</button>

									<button type="button" class="back-to-trade-offer-button"><?php esc_html_e('Back to trade offer', 'motors-child'); ?></button>
								</div>
							</div>
						</div>
					</div>

					<!-- STEP TWO -->
					<div class="form-content-unit" id="step-two-in-select-car-from-my-garage">
						<div class="contact-details-in-select-car-from-my-garage">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<div class="stm-label heading-font">
											<?php esc_html_e('First name', 'motors-child'); ?>
											<sup>*</sup>
										</div>
										<input type="text" name="car_from_my_garage_first_name" />
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<div class="stm-label heading-font">
											<?php esc_html_e('Last name', 'motors-child'); ?>
											<sup>*</sup>
										</div>
										<input type="text" name="car_from_my_garage_last_name" />
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<div class="stm-label heading-font">
											<?php esc_html_e('Email address', 'motors-child'); ?>
											<sup>*</sup>
										</div>
										<input type="email" name="car_from_my_garage_email" />
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<div class="stm-label heading-font">
											<?php esc_html_e('Phone number', 'motors-child'); ?>
											<sup>*</sup>
										</div>
										<input type="text" name="car_from_my_garage_phone" />
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<div class="stm-label heading-font"><?php esc_html_e('Comments', 'motors-child'); ?></div>
										<textarea name="car_from_my_garage_comments"></textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="clearfix">
							<div id="select-car-from-my-garage-action">
								<div class="pull-left">
									<?php
									if (!empty($recaptcha_enabled) && $recaptcha_enabled && !empty($recaptcha_public_key) && !empty($recaptcha_secret_key)) :
										wp_enqueue_script('stm_grecaptcha');
									?>
										<script>
											function onSubmit(token) {
												jQuery("form#select-car-from-my-garage-form").trigger('submit');
											}
										</script>
										<input class="g-recaptcha" data-sitekey="<?php echo esc_attr($recaptcha_public_key); ?>" data-callback='onSubmit' type="submit" value="<?php esc_html_e('Send', 'motors-child'); ?>" />
									<?php else : ?>
										<div class="flex flex-col flex-md-row">
											<input type="submit" id="send-trade-offer-of-select-car-from-my-garage" class="mr-0" value="<?php esc_html_e('Send', 'motors-child'); ?>" />

											<button type="button" class="back-button mb-4 mb-md-0 mr-0 mr-md-4"><?php esc_html_e('Back', 'motors-child'); ?></button>

											<button type="button" class="back-to-trade-offer-button"><?php esc_html_e('Back to trade offer', 'motors-child'); ?></button>
										</div>
									<?php endif; ?>
								</div>
								<div id="loading" class="hidden text-center">
									<svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
										<style>
											.spinner_ajPY {
												transform-origin: center;
												animation: spinner_AtaB .75s infinite linear
											}

											@keyframes spinner_AtaB {
												100% {
													transform: rotate(360deg)
												}
											}
										</style>
										<path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" opacity=".25" />
										<path d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" class="spinner_ajPY" />
									</svg>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>

		<div id="enter-my-car-details-box" class="hidden">
			<div class="form-navigation">
				<div class="row">
					<div id="enter-my-car-details-box-step-one" class="col d-md-flex">
						<a href="#step-one-in-enter-my-car-details" class="form-navigation-unit active" data-tab="step-one-in-enter-my-car-details">
							<div class="number heading-font">1.</div>
							<div class="title heading-font"><?php esc_html_e('Car Information', 'motors'); ?></div>
							<div class="sub-title"><?php esc_html_e('Add your vehicle details', 'motors'); ?></div>
						</a>
					</div>
					<div id="enter-my-car-details-box-step-two" class="col d-none d-md-flex">
						<a href="#step-two-in-enter-my-car-details" class="form-navigation-unit" data-tab="step-two-in-enter-my-car-details">
							<div class="number heading-font">2.</div>
							<div class="title heading-font"><?php esc_html_e('Vehicle Condition', 'motors'); ?></div>
							<div class="sub-title"><?php esc_html_e('Add your vehicle details', 'motors'); ?></div>
						</a>
					</div>
					<div id="enter-my-car-details-box-step-three" class="col d-none d-md-flex">
						<a href="#step-three-in-enter-my-car-details" class="form-navigation-unit" data-tab="step-three-in-enter-my-car-details">
							<div class="number heading-font">3.</div>
							<div class="title heading-font"><?php esc_html_e('Contact details', 'motors'); ?></div>
							<div class="sub-title"><?php esc_html_e('Your contact details', 'motors'); ?></div>
						</a>
					</div>
				</div>
			</div>

			<div class="form-content">
				<form method="POST" action="<?php echo esc_attr($action_hash); ?>" id="enter-my-car-details-form" enctype="multipart/form-data">

					<!-- STEP ONE -->
					<div id="step-one-in-enter-my-car-details" class="form-content-unit active">
						<input type="hidden" name="_wpnonce" value="<?php echo esc_attr($trade_in_nonce); ?>" />
						<input type="hidden" name="sell_a_car" value="filled" />

						<?php
						$post_make_value = '';
						if (!empty($_POST['make'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_make_value = sanitize_text_field(wp_unslash($_POST['make'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_serie_value = '';
						if (!empty($_POST['serie'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_serie_value = sanitize_text_field(wp_unslash($_POST['serie'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_year_value = '';
						if (!empty($_POST['ca-year'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_year_value = sanitize_text_field(wp_unslash($_POST['ca-year'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_mileage_value = '';
						if (!empty($_POST['mileage'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_mileage_value = sanitize_text_field(wp_unslash($_POST['mileage'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_fuel_value = '';
						if (!empty($_POST['fuel'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_fuel_value = sanitize_text_field(wp_unslash($_POST['fuel'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_engine_value = '';
						if (!empty($_POST['engine'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_engine_value = sanitize_text_field(wp_unslash($_POST['engine'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_transmission_value = '';
						if (!empty($_POST['transmission'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_transmission_value = sanitize_text_field(wp_unslash($_POST['transmission'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_drive_value = '';
						if (!empty($_POST['drive'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_drive_value = sanitize_text_field(wp_unslash($_POST['drive'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}

						$post_vin_value = '';
						if (!empty($_POST['vin'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
							$post_vin_value = sanitize_text_field(wp_unslash($_POST['vin'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
						}
						?>

						<?php if (!empty($_taxonomy)) : ?>
							<div class="stm-form1-intro-unit">
								<div class="row">
									<?php
									foreach ($_taxonomy as $_tax) :
										$tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $_tax);
										$terms = array();

										if (empty($tax_info['listing_taxonomy_parent'])) {
											$terms = apply_filters('stmc_get_category_by_slug_all', array(), $_tax, true);
										}

										$number_field = false;
										$number_field_affix = '';

										if (!empty($tax_info['numeric']) && $tax_info['numeric']) {
											$number_field = true;
											$number_field_affix = $tax_info['number_field_affix'];
										}

										if ($custom_listing_type) {
											$tax_name = $required_fields[$_tax];
										} else {
											$tax_name = stm_get_name_by_slug($_tax);
										}
									?>
										<div class="col-md-4 col-sm-4 mb-4">
											<div class="stm-label heading-font">
												<?php esc_html_e($tax_name); ?>

												<?php
												if ($number_field && !empty($number_field_affix)) :
													esc_html_e('(' . $number_field_affix . ')');
												endif;
												?>

												<?php if (array_key_exists($_tax, $required_fields)) : ?>
													<sup>*</sup>
												<?php endif; ?>
											</div>
											<?php if ($number_field) : ?>
												<input type="number" name="<?php echo esc_attr($_tax); ?>" data-need="true" required />
											<?php else : ?>
												<select class="add_a_car-select" data-class="stm_select_overflowed" name="<?php echo esc_attr($_tax); ?>" <?php if ($_tax === 'serie') {
																																																																		echo 'disabled';
																																																																	} ?>>
													<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
													<?php
													if (!empty($terms)) :
														foreach ($terms as $_term) :
													?>
															<option value="<?php echo esc_attr($_term->slug); ?>">
																<?php esc_html_e(trim($_term->name)); ?>
															</option>
														<?php endforeach; ?>
													<?php endif; ?>
												</select>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>


						<!-- <div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Make', 'motors-child'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_make_value); ?>" name="make" data-need="true" required />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Model', 'motors-child'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_model_value); ?>" name="model" data-need="true" required />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Year', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_stm_year_value); ?>" name="stm_year" />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Transmission', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_transmission_value); ?>" name="transmission" />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label">
										<?php esc_html_e('Mileage', 'stm_vehicles_listing'); ?>
									</div>
									<input type="text" value="<?php echo esc_attr($post_mileage_value); ?>" name="mileage" />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('VIN', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_vin_value); ?>" name="vin" />
								</div>
							</div> -->
						<!-- </div> -->

						<div class="row">
							<div class="col-sm-12">
								<?php
								$post_video_url_value = '';
								if (!empty($_POST['video_url'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
									$post_video_url_value = sanitize_text_field($_POST['video_url']); // phpcs:ignore WordPress.Security
								}

								// $post_exterior_color_value = '';
								// if (!empty($_POST['exterior_color'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								// 	$post_exterior_color_value = sanitize_text_field(wp_unslash($_POST['exterior_color'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
								// }

								// $post_interior_color_value = '';
								// if (!empty($_POST['interior_color'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								// 	$post_interior_color_value = sanitize_text_field(wp_unslash($_POST['interior_color'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
								// }

								$post_owner_value = '';
								if (!empty($_POST['owner'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
									$post_owner_value = sanitize_text_field(wp_unslash($_POST['owner'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
								}
								?>
								<div class="form-upload-files">
									<div class="clearfix">
										<div class="stm-unit-photos">
											<h5 class="stm-label-type-2"><?php esc_html_e('Upload your car Photos', 'stm_vehicles_listing'); ?></h5>
											<div class="upload-photos">
												<div class="stm-pseudo-file-input" data-placeholder="<?php esc_html_e('Choose file...', 'stm_vehicles_listing'); ?>">
													<div class="stm-filename"><?php esc_html_e('Choose file...', 'stm_vehicles_listing'); ?></div>
													<div class="stm-plus"></div>
													<input class="stm-file-realfield" type="file" name="gallery_images_0" />
												</div>
											</div>
										</div>
										<div class="stm-unit-url">
											<h5 class="stm-label-type-2">
												<?php esc_html_e('Provide a hosted video url of your car', 'stm_vehicles_listing'); ?>
											</h5>
											<input type="text" value="<?php echo esc_attr($post_video_url_value); ?>" name="video_url" />
										</div>
									</div>
								</div>
								<img src="<?php echo esc_url(STM_LISTINGS_URL . '/assets/images/radio.png'); ?>" style="opacity:0; width:0; height:0;" alt="" />

							</div>
						</div>

						<div class="row">
							<!-- <div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Exterior color', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_exterior_color_value); ?>" name="exterior_color" />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Interior color', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_interior_color_value); ?>" name="interior_color" />
								</div>
							</div> -->
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('VIN', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_vin_value); ?>" name="vin" />
								</div>
							</div>
							<div class="col-md-4 col-sm-4">
								<div class="form-group">
									<div class="contact-us-label"><?php esc_html_e('Owner', 'stm_vehicles_listing'); ?></div>
									<input type="text" value="<?php echo esc_attr($post_owner_value); ?>" name="owner" />
								</div>
							</div>
						</div>

						<div class="flex flex-col flex-md-row">
							<button type="button" id="step-two" class="button mb-4 mb-md-0 mr-md-4">
								<?php esc_html_e('Continue', 'motors-child'); ?>
							</button>

							<button type="button" class="back-to-trade-offer-button"><?php esc_html_e('Back to trade offer', 'motors-child'); ?></button>
						</div>
					</div>

					<?php // phpcs:disable 
					?>
					<script type="text/javascript">
						jQuery(document).ready(function($) {
							let options = <?php echo wp_json_encode(apply_filters('stmc_data_binding_func', array(), true, true)); ?>;

							$.each(options, function(slug, config) {
								config.selector = '[name="' + slug + '"]';
							});

							$('#step-one-in-enter-my-car-details .stm-form1-intro-unit').each(function() {
								new STMCascadingSelect(this, options);
							});
						});
					</script>
					<?php // phpcs:enable 
					?>

					<!-- STEP TWO -->
					<div id="step-two-in-enter-my-car-details" class="form-content-unit">
						<div class="vehicle-condition">
							<div class="vehicle-condition-unit">
								<div class="icon"><i class="motors-icons-car-relic"></i></div>
								<div class="title h5"><?php esc_html_e('What is the Exterior Condition?', 'stm_vehicles_listing'); ?></div>
								<label>
									<input type="radio" name="exterior_condition" value="<?php esc_attr_e('Extra clean', 'stm_vehicles_listing'); ?>" checked />
									<?php esc_html_e('Extra clean', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="exterior_condition" value="<?php esc_attr_e('Clean', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Clean', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="exterior_condition" value="<?php esc_attr_e('Average', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Average', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="exterior_condition" value="<?php esc_attr_e('Below Average', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Below Average', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="exterior_condition" value="<?php esc_attr_e('I don\'t know', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('I don\'t know', 'stm_vehicles_listing'); ?>
								</label>
							</div>
							<div class="vehicle-condition-unit">
								<div class="icon buoy"><i class="motors-icons-buoy"></i></div>
								<div class="title h5"><?php esc_html_e('What is the Interior Condition?', 'stm_vehicles_listing'); ?></div>
								<label>
									<input type="radio" name="interior_condition" value="<?php esc_attr_e('Extra clean', 'stm_vehicles_listing'); ?>" checked />
									<?php esc_html_e('Extra clean', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="interior_condition" value="<?php esc_attr_e('Clean', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Clean', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="interior_condition" value="<?php esc_attr_e('Average', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Average', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="interior_condition" value="<?php esc_attr_e('Below Average', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Below Average', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="interior_condition" value="<?php esc_attr_e('I don\'t know', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('I don\'t know', 'stm_vehicles_listing'); ?>
								</label>
							</div>
							<div class="vehicle-condition-unit">
								<div class="icon buoy-2"><i class="motors-icons-buoy-2"></i></div>
								<div class="title h5"><?php esc_html_e('Has vehicle been in accident', 'stm_vehicles_listing'); ?></div>
								<label>
									<input type="radio" name="accident" value="<?php esc_attr_e('Yes', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('Yes', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="accident" value="<?php esc_attr_e('No', 'stm_vehicles_listing'); ?>" checked />
									<?php esc_html_e('No', 'stm_vehicles_listing'); ?>
								</label>
								<label>
									<input type="radio" name="accident" value="<?php esc_attr_e('I don\'t know', 'stm_vehicles_listing'); ?>" />
									<?php esc_html_e('I don\'t know', 'stm_vehicles_listing'); ?>
								</label>
							</div>
						</div>

						<div class="flex flex-col flex-md-row">
							<button type="button" id="step-three" class="button mb-4 mb-md-0 mr-md-4">
								<?php esc_html_e('Continue', 'motors-child'); ?>
							</button>

							<button type="button" class="back-button mb-4 mb-md-0 mr-md-4"><?php esc_html_e('Back', 'motors-child'); ?></button>

							<button type="button" class="back-to-trade-offer-button"><?php esc_html_e('Back to trade offer', 'motors-child'); ?></button>
						</div>
					</div>

					<!-- STEP THREE -->
					<div id="step-three-in-enter-my-car-details" class="form-content-unit">
						<div class="contact-details">
							<?php
							$post_first_name_value = '';
							if (!empty($_POST['first_name'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								$post_first_name_value = sanitize_text_field(wp_unslash($_POST['first_name'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
							}

							$post_last_name_value = '';
							if (!empty($_POST['last_name'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								$post_last_name_value = sanitize_text_field(wp_unslash($_POST['last_name'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
							}

							$post_email_value = '';
							if (!empty($_POST['email'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								$post_email_value = sanitize_text_field(wp_unslash($_POST['email'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
							}

							$post_phone_value = '';
							if (!empty($_POST['phone'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								$post_phone_value = sanitize_text_field(wp_unslash($_POST['phone'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
							}

							$post_comments_value = '';
							if (!empty($_POST['comments'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
								$post_comments_value = sanitize_text_field(wp_unslash($_POST['comments'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
							}
							?>
							<div class="row">
								<div class="col-md-6 col-sm-6">
									<div class="form-group">
										<div class="contact-us-label"><?php esc_html_e('First name', 'motors-child'); ?>
											*
										</div>
										<input type="text" value="<?php echo esc_attr($post_first_name_value); ?>" name="first_name" data-need="true" required />
									</div>
								</div>
								<div class="col-md-6 col-sm-6">
									<div class="form-group">
										<div class="contact-us-label"><?php esc_html_e('Last name', 'motors-child'); ?>
											*
										</div>
										<input type="text" value="<?php echo esc_attr($post_last_name_value); ?>" name="last_name" data-need="true" required />
									</div>
								</div>
								<div class="col-md-6 col-sm-6">
									<div class="form-group">
										<div class="contact-us-label"><?php esc_html_e('Email address', 'motors-child'); ?>
											*
										</div>
										<input type="text" value="<?php echo esc_attr($post_email_value); ?>" name="email" data-need="true" required />
									</div>
								</div>
								<div class="col-md-6 col-sm-6">
									<div class="form-group">
										<div class="contact-us-label"><?php esc_html_e('Phone number', 'motors-child'); ?>
											*
										</div>
										<input type="text" value="<?php echo esc_attr($post_phone_value); ?>" name="phone" data-need="true" required />
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<div class="contact-us-label"><?php esc_html_e('Comments', 'motors-child'); ?></div>
										<textarea name="comments"><?php echo esc_attr($post_comments_value); ?></textarea>
									</div>
								</div>
							</div>
						</div>

						<div class="clearfix">
							<?php
							if (class_exists('\\STM_GDPR\\STM_GDPR')) {
								echo do_shortcode('[motors_gdpr_checkbox]');
							}
							?>
							<div class="pull-left">
								<?php
								if (!empty($recaptcha_enabled) && !empty($recaptcha_public_key) && !empty($recaptcha_secret_key)) :
									wp_enqueue_script('stm_grecaptcha');
								?>
									<script>
										function onSubmit(token) {
											jQuery('form#enter-my-car-details-form').trigger('submit');
										}
									</script>
									<input class="g-recaptcha" data-sitekey="<?php echo esc_attr($recaptcha_public_key); ?>" data-callback='onSubmit' type="submit" value="<?php esc_html_e('Save and finish', 'stm_vehicles_listing'); ?>" />
								<?php else : ?>
									<div class="flex flex-col flex-md-row">
										<input type="submit" class="mb-4 mb-md-0" value="<?php esc_html_e('Send', 'motors-child'); ?>" />

										<button type="button" class="back-button mb-4 mb-md-0 mr-md-4"><?php esc_html_e('Back', 'motors-child'); ?></button>

										<button type="button" class="back-to-trade-offer-button"><?php esc_html_e('Back to trade offer', 'motors-child'); ?></button>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>

	</div>
<?php } ?>

<?php if (!empty($stm_errors) && !empty($_POST['sell_a_car'])) : // phpcs:ignore WordPress.Security.NonceVerification.Missing 
?>
	<div class="wpcf7-response-output wpcf7-validation-errors" id="error-fields">
		<?php foreach ($stm_errors as $stm_error) : ?>
			<?php echo wp_kses_post($stm_error); ?>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php if ($mail_send) { ?>
	<div class="wpcf7-response-output wpcf7-mail-sent-ok" id="error-fields">
		<?php esc_html_e('Mail successfully sent', 'motors-child'); ?>
	</div>

	<script type="text/javascript">
		jQuery(document).ready(function() {
			jQuery('#stm-trade-in-actions > div:first-child .btn').trigger('click');
		});
	</script>
<?php } ?>