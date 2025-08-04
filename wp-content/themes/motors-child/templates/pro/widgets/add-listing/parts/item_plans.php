<?php

// if (false === apply_filters('stm_me_get_nuxy_mod', false, 'enable_plans') || false === apply_filters('stm_is_multiple_plans', false)) {
// 	return;
// }

$_id = apply_filters('stm_listings_input', null, 'item_id');

$plans         = \MotorsVehiclesListing\Features\MultiplePlan::getPlans();
$selected_plan = \MotorsVehiclesListing\Features\MultiplePlan::getCurrentPlan($_id);
$is_editing    = (!empty($_GET['edit_car']) && !empty($_GET['item_id'])) ? true : false;

$taxonomy_for_car_replacement = array('make', 'serie', 'body', 'ca-year', 'fuel', 'engine', 'transmission', 'drive');
$number_as_input = apply_filters('stm_me_get_nuxy_mod', '', 'addl_number_as_input');

$_taxonomy = (!$taxonomy_for_car_replacement) ? array() : $taxonomy_for_car_replacement;

$car_data_for_replacement = apply_filters('stmc_get_car_data_for_replacement', $_id);

$stm_show_name = get_post_meta($_id, 'stm_show_name', true);

$filter = apply_filters('stm_listings_filter_func', null);
?>

<div class="stm-form-plans">

	<div class="stm-car-listing-data-single stm-border-top-unit">

		<div class="title heading-font"><?php esc_html_e('What I would trade for', 'motors-child'); ?></div>

		<p><?php esc_html_e('Specify your preferences for the car you would trade your current one for. If you do not wish to trade, please leave this field empty.', 'motors-child'); ?></p>

	</div>

	<?php if (!empty($_taxonomy)) : ?>

		<div class="stm_for_car_replacement_form mb-12">

			<div class="stm-form1-intro-unit">

				<!-- Car replacement 1 -->
				<div id="stm_for_car_replacement_1" class="row my-4">

					<div class="col-md-12 col-sm-12 mb-4">
						<div class="heading-font">
							<span class="stm-label">
								<?php esc_html_e('Car', 'motors-child'); ?> 1
							</span>
						</div>
					</div>

					<?php
					foreach ($_taxonomy as $_tax) :
						$tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $_tax);
						$terms = array();

						if (empty($tax_info['listing_taxonomy_parent'])) {
							$terms = apply_filters('stmc_get_category_by_slug_all', array(), $_tax, true);
						} else {
							$terms = array();
						}

						$has_selected = '';

						if (!empty($_id)) {
							// $post_terms = wp_get_post_terms($_id, $_tax);

							// if (!empty($post_terms[0])) {
							// $has_selected = $post_terms[0]->slug;
							// } elseif (!empty('stm_for_car_replacement_1_' . $tax_info['slug'])) {
							$has_selected = get_post_meta($_id, 'stm_for_car_replacement_1_' . $tax_info['slug'], true);
							// }
						}

						$number_field = false;
						$number_field_affix = '';

						// if ($number_as_input && !empty($tax_info['numeric']) && $tax_info['numeric']) {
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
						<div class="col-md-3 col-sm-3 stm-form-1-selects">
							<div class="stm-label heading-font">
								<?php
								if ($_tax === 'ca-year') :
									echo __('Min', 'motors-child') . ' <span class="lowercase">' . $tax_name . '</span>';
								else :
									esc_html_e($tax_name);
								endif;
								?>
								<?php
								if ($number_field && !empty($number_field_affix)) :
									esc_html_e('(' . $number_field_affix . ')');
								endif;
								?>
							</div>
							<?php if ($number_field) : ?>
								<!-- <?php $value = get_post_meta($_id, 'stm_for_car_replacement_1_' . $tax_info['slug'], true); ?> -->
								<!-- <input value="<?php echo esc_attr($value); ?>" min="0" type="number" name="stm_for_car_replacement_1[<?php echo esc_attr($_tax); ?>]" /> -->

								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_1[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>


									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									$taxes = $filter['options'][$_tax];

									foreach ($taxes as $key => $tax) :
										if ($key === '') :
											unset($taxes[$key]);
										endif;
									endforeach;

									foreach ($taxes as $key => $tax) : ?>
										<option value="<?php echo esc_attr($tax['option']); ?>" <?php
																																						if (!empty($has_selected) && $tax['option'] === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
											<?php echo esc_html(trim($tax['label'])); ?>
										</option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<?php
								$has_serie_selected = get_post_meta($_id, 'stm_for_car_replacement_1_serie', true);
								?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_1[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>
									<!-- <option value="" selected="selected"><?php esc_html_e('Select', 'motors-elementor-widgets'); ?> <?php echo esc_html($tax_name); ?></option> -->
									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									if (!empty($terms)) :
										foreach ($terms as $_term) :
									?>
											<option value="<?php echo esc_attr($_term->slug); ?>" <?php
																																						if (!empty($has_selected) && $_term->slug === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
												<?php echo esc_html(trim($_term->name)); ?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<!-- <script type="text/javascript">
							jQuery(document).ready(function($) {
								let options = <?php echo wp_json_encode(apply_filters('stmc_data_binding_func', array(), true, true)); ?>;

								$.each(options, function(slug, config) {
									config.selector = '[name="stm_for_car_replacement_1[' + slug.replace('-', '_pre_') + ']"]';
								});

								$('.stm_for_car_replacement_form .stm-form1-intro-unit .row').each(function() {
									new STMCascadingSelect(this, options);
								});
							});
						</script> -->
					<hr />

				</div>

				<!-- Car replacement 2 -->
				<div id="stm_for_car_replacement_2" class="row my-4 <?php if (empty($car_data_for_replacement[2])) {
																															echo 'hidden';
																														} ?>">

					<div class="col-md-12 col-sm-12 mb-4">
						<div class="heading-font">
							<span class="stm-label">
								<?php esc_html_e('Car', 'motors-child'); ?> 2
							</span>
						</div>
					</div>

					<?php
					foreach ($_taxonomy as $_tax) :
						$tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $_tax);
						$terms = array();

						if (empty($tax_info['listing_taxonomy_parent'])) {
							$terms = apply_filters('stmc_get_category_by_slug_all', array(), $_tax, true);
						} else {
							$terms = array();
						}

						$has_selected = '';

						if (!empty($_id)) {
							$has_selected = get_post_meta($_id, 'stm_for_car_replacement_2_' . $tax_info['slug'], true);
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
						<div class="col-md-3 col-sm-3 stm-form-1-selects">
							<div class="stm-label heading-font">
								<?php
								if ($_tax === 'ca-year') :
									$text = __('Min', 'motors-child') . ' <span class="lowercase">' . $tax_name . '</span>';
									echo $text;
								else :
									esc_html_e($tax_name);
								endif;
								?>
								<?php
								if ($number_field && !empty($number_field_affix)) :
									esc_html_e('(' . $number_field_affix . ')');
								endif;
								?>
							</div>
							<?php if ($number_field) : ?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_2[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>


									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									$taxes = $filter['options'][$_tax];

									foreach ($taxes as $key => $tax) :
										if ($key === '') :
											unset($taxes[$key]);
										endif;
									endforeach;

									foreach ($taxes as $key => $tax) : ?>
										<option value="<?php echo esc_attr($tax['option']); ?>" <?php
																																						if (!empty($has_selected) && $tax['option'] === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
											<?php echo esc_html(trim($tax['label'])); ?>
										</option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<?php
								$has_serie_selected = get_post_meta($_id, 'stm_for_car_replacement_2_serie', true);
								?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_2[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>
									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									if (!empty($terms)) :
										foreach ($terms as $_term) :
									?>
											<option value="<?php echo esc_attr($_term->slug); ?>" <?php
																																						if (!empty($has_selected) && $_term->slug === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
												<?php echo esc_html(trim($_term->name)); ?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<hr />

				</div>

				<!-- Car replacement 3 -->
				<div id="stm_for_car_replacement_3" class="row my-4 <?php if (empty($car_data_for_replacement[3])) {
																															echo 'hidden';
																														} ?>">

					<div class="col-md-12 col-sm-12 mb-4">
						<div class="heading-font">
							<span class="stm-label">
								<?php esc_html_e('Car', 'motors-child'); ?> 3
							</span>
						</div>
					</div>

					<?php
					foreach ($_taxonomy as $_tax) :
						$tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $_tax);
						$terms = array();

						if (empty($tax_info['listing_taxonomy_parent'])) {
							$terms = apply_filters('stmc_get_category_by_slug_all', array(), $_tax, true);
						} else {
							$terms = array();
						}

						$has_selected = '';

						if (!empty($_id)) {
							$has_selected = get_post_meta($_id, 'stm_for_car_replacement_3_' . $tax_info['slug'], true);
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
						<div class="col-md-3 col-sm-3 stm-form-1-selects">
							<div class="stm-label heading-font">
								<?php
								if ($_tax === 'ca-year') :
									$text = __('Min', 'motors-child') . ' <span class="lowercase">' . $tax_name . '</span>';
									echo $text;
								else :
									esc_html_e($tax_name);
								endif;
								?>
								<?php
								if ($number_field && !empty($number_field_affix)) :
									esc_html_e('(' . $number_field_affix . ')');
								endif;
								?>
							</div>
							<?php if ($number_field) : ?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_3[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>


									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									$taxes = $filter['options'][$_tax];

									foreach ($taxes as $key => $tax) :
										if ($key === '') :
											unset($taxes[$key]);
										endif;
									endforeach;

									foreach ($taxes as $key => $tax) : ?>
										<option value="<?php echo esc_attr($tax['option']); ?>" <?php
																																						if (!empty($has_selected) && $tax['option'] === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
											<?php echo esc_html(trim($tax['label'])); ?>
										</option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<?php
								$has_serie_selected = get_post_meta($_id, 'stm_for_car_replacement_3_serie', true);
								?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_3[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>
									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									if (!empty($terms)) :
										foreach ($terms as $_term) :
									?>
											<option value="<?php echo esc_attr($_term->slug); ?>" <?php
																																						if (!empty($has_selected) && $_term->slug === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
												<?php echo esc_html(trim($_term->name)); ?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<hr />

				</div>

				<!-- Car replacement 4 -->
				<div id="stm_for_car_replacement_4" class="row my-4 <?php if (empty($car_data_for_replacement[4])) {
																															echo 'hidden';
																														} ?>">

					<div class="col-md-12 col-sm-12 mb-4">
						<div class="heading-font">
							<span class="stm-label">
								<?php esc_html_e('Car', 'motors-child'); ?> 4
							</span>
						</div>
					</div>

					<?php
					foreach ($_taxonomy as $_tax) :
						$tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $_tax);
						$terms = array();

						if (empty($tax_info['listing_taxonomy_parent'])) {
							$terms = apply_filters('stmc_get_category_by_slug_all', array(), $_tax, true);
						} else {
							$terms = array();
						}

						$has_selected = '';

						if (!empty($_id)) {
							$has_selected = get_post_meta($_id, 'stm_for_car_replacement_4_' . $tax_info['slug'], true);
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
						<div class="col-md-3 col-sm-3 stm-form-1-selects">
							<div class="stm-label heading-font">
								<?php
								if ($_tax === 'ca-year') :
									$text = __('Min', 'motors-child') . ' <span class="lowercase">' . $tax_name . '</span>';
									echo $text;
								else :
									esc_html_e($tax_name);
								endif;
								?>
								<?php
								if ($number_field && !empty($number_field_affix)) :
									esc_html_e('(' . $number_field_affix . ')');
								endif;
								?>
							</div>
							<?php if ($number_field) : ?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_4[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>


									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									$taxes = $filter['options'][$_tax];

									foreach ($taxes as $key => $tax) :
										if ($key === '') :
											unset($taxes[$key]);
										endif;
									endforeach;

									foreach ($taxes as $key => $tax) : ?>
										<option value="<?php echo esc_attr($tax['option']); ?>" <?php
																																						if (!empty($has_selected) && $tax['option'] === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
											<?php echo esc_html(trim($tax['label'])); ?>
										</option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<?php
								$has_serie_selected = get_post_meta($_id, 'stm_for_car_replacement_4_serie', true);
								?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_4[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>
									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									if (!empty($terms)) :
										foreach ($terms as $_term) :
									?>
											<option value="<?php echo esc_attr($_term->slug); ?>" <?php
																																						if (!empty($has_selected) && $_term->slug === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
												<?php echo esc_html(trim($_term->name)); ?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<hr />

				</div>

				<!-- Car replacement 5 -->
				<div id="stm_for_car_replacement_5" class="row my-4 <?php if (empty($car_data_for_replacement[5])) {
																															echo 'hidden';
																														} ?>">

					<div class="col-md-12 col-sm-12 mb-4">
						<div class="heading-font">
							<span class="stm-label">
								<?php esc_html_e('Car', 'motors-child'); ?> 5
							</span>
						</div>
					</div>

					<?php
					foreach ($_taxonomy as $_tax) :
						$tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $_tax);
						$terms = array();

						if (empty($tax_info['listing_taxonomy_parent'])) {
							$terms = apply_filters('stmc_get_category_by_slug_all', array(), $_tax, true);
						} else {
							$terms = array();
						}

						$has_selected = '';

						if (!empty($_id)) {
							$has_selected = get_post_meta($_id, 'stm_for_car_replacement_5_' . $tax_info['slug'], true);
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
						<div class="col-md-3 col-sm-3 stm-form-1-selects">
							<div class="stm-label heading-font">
								<?php
								if ($_tax === 'ca-year') :
									$text = __('Min', 'motors-child') . ' <span class="lowercase">' . $tax_name . '</span>';
									echo $text;
								else :
									esc_html_e($tax_name);
								endif;
								?>
								<?php
								if ($number_field && !empty($number_field_affix)) :
									esc_html_e('(' . $number_field_affix . ')');
								endif;
								?>
							</div>
							<?php if ($number_field) : ?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_5[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>


									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									$taxes = $filter['options'][$_tax];

									foreach ($taxes as $key => $tax) :
										if ($key === '') :
											unset($taxes[$key]);
										endif;
									endforeach;

									foreach ($taxes as $key => $tax) : ?>
										<option value="<?php echo esc_attr($tax['option']); ?>" <?php
																																						if (!empty($has_selected) && $tax['option'] === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
											<?php echo esc_html(trim($tax['label'])); ?>
										</option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<?php
								$has_serie_selected = get_post_meta($_id, 'stm_for_car_replacement_5_serie', true);
								?>
								<select class="add_a_car-select" data-class="stm_select_overflowed" data-selected="<?php echo esc_attr($has_selected); ?>" name="stm_for_car_replacement_5[<?php echo esc_attr(str_replace('-', '_pre_', $_tax)); ?>]" <?php if ($_tax === 'serie') {
																																																																																																																					echo $has_selected ? '' : 'disabled';
																																																																																																																				} ?>>
									<option value="" selected="selected"><?php esc_html_e('Select', 'motors-child'); ?></option>
									<?php
									if (!empty($terms)) :
										foreach ($terms as $_term) :
									?>
											<option value="<?php echo esc_attr($_term->slug); ?>" <?php
																																						if (!empty($has_selected) && $_term->slug === $has_selected) {
																																							echo 'selected';
																																						}
																																						?>>
												<?php echo esc_html(trim($_term->name)); ?>
											</option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<hr />

				</div>

				<div class="my-4 text-center">
					<div class="stm-after-car-replacement-deletion mr-4"></div>
					<div class="stm-after-car-replacement-addition"></div>
				</div>

			</div>

		<?php endif; ?>

		<script type="text/javascript">
			jQuery(document).ready(function($) {
				let options = <?php echo wp_json_encode(apply_filters('stmc_data_binding_func', array(), true, true)); ?>;

				$('.stm_for_car_replacement_form .stm-form1-intro-unit .row').each(function(index, item) {
					index++;

					$.each(options, function(slug, config) {
						config.selector = '[name="stm_for_car_replacement_' + index + '[' + slug.replace('-', '_pre_') + ']"]';
					});

					$(item).each(function() {
						new STMCascadingSelect(this, options);
					});
				});
			});
		</script>
		</div>

		<div class="stm-car-listing-data-single stm-border-top-unit mb-12">
			<div class="title heading-font"><?php esc_html_e('Personal data', 'motors-child'); ?></div>

			<?php
			$checked = '';

			if (!empty($stm_show_name) && $stm_show_name === 'on') {
				$checked = 'checked';
			}
			?>

			<label for="stm_show_name" class="cursor-pointer">
				<input type="checkbox" id="stm_show_name" name="stm_show_name" <?php echo esc_attr($checked); ?> />
				<span><?php esc_html_e('Show your name in the ad', 'motors-child'); ?></span>
			</label>
		</div>

		<div class="stm-car-listing-data-single stm-border-top-unit ">
			<div class="title heading-font"><?php esc_html_e('Subscription', 'motors-child'); ?></div>
		</div>

		<div id="user_plans_select_wrap">
			<?php if (is_user_logged_in()) : ?>
				<div class="user-plans-list">
					<select name="selectedPlan">
						<option value=""><?php echo esc_html__('Select Plan', 'motors-elementor-widgets'); ?></option>
						<?php
						$count = 0;

						foreach ($plans['plans'] as $plan) :
							$selected = '';

							// if ($plan['plan_id'] === 'free') {
							// 	$plan['label'] = 'Ingyenes';
							// }

							if (1 === count($plans['plans']) - $count) {
								$selected = 'selected';
							}

							if ((string) $plan['plan_id'] === (string) $selected_plan && $plan['used_quota'] < $plan['total_quota']) {
								$selected = 'selected';
							} elseif ((string) $plan['used_quota'] >= (string) $plan['total_quota']) {
								$selected = 'disabled';
								$count++;
							}

							if ($is_editing && (string) $plan['plan_id'] === (string) $selected_plan && $plan['used_quota'] <= $plan['total_quota']) {
								$selected = 'selected';
							}
						?>

							<option value="<?php echo esc_attr($plan['plan_id']); ?>" <?php echo esc_attr($selected); ?>>
								<?php echo wp_kses_post(sprintf(('%s %s / %s'), $plan['label'], $plan['used_quota'], $plan['total_quota'])); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php else : ?>
				<p style="color: #888888; font-size: 13px;"><?php echo esc_html__('Please, log in to view your available plans', 'motors-elementor-widgets'); ?></p>
			<?php endif; ?>
		</div>

</div>