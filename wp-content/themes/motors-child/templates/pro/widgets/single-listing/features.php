<?php
global $listing_id;

$listing_id       = (is_null($listing_id)) ? get_the_ID() : $listing_id;
$features         = get_post_meta($listing_id, 'additional_features', true);
$features         = explode(',', $features);
$feature_settings = apply_filters('motors_vl_get_nuxy_mod', array(), 'fs_user_features');
$grouped_list     = (! empty($feature_settings)) ? 'grouped_features' : '';
$mlt_post_type    = get_post_type(get_the_ID());

if ('listings' !== $mlt_post_type) {
	$mlt_theme_options = get_option('stm_motors_listing_types', array());

	if (! empty($mlt_theme_options[$mlt_post_type . '_fs_user_features'])) {
		$feature_settings = $mlt_theme_options[$mlt_post_type . '_fs_user_features'];
	} else {
		$features = array();
	}
}

$car_data_for_replacement = apply_filters('stmc_get_car_data_for_replacement', $listing_id);

$filter_options = get_option('stm_vehicle_listing_options');
?>

<div class="stm-single-listing-car-features <?php echo esc_attr($grouped_list); ?>">
	<?php if (! empty($features)) : ?>
		<div class="lists-<?php echo esc_attr($features_type); ?>">
			<?php if (! empty($feature_settings)) : ?>
				<?php
				foreach ($feature_settings as $k => $values) :
					if (count($values['tab_title_selected_labels']) === 0 || count(array_intersect($features, array_column($values['tab_title_selected_labels'], 'label'))) === 0) {
						continue;
					}
				?>
					<div class="grouped_checkbox-<?php echo esc_attr($features_rows); ?>">
						<h4><?php echo (! empty($values['tab_title_single'])) ? esc_html($values['tab_title_single']) : ''; ?></h4>
						<ul>
							<?php foreach ($values['tab_title_selected_labels'] as $key => $feature) : ?>
								<?php if (in_array($feature['label'], $features, true)) : ?>
									<li>
										<?php echo wp_kses($features_icon, apply_filters('stm_ew_kses_svg', array())); ?>
										<span><?php echo esc_html(apply_filters('stm_dynamic_string_translation', $feature['label'], 'Car feature ' . $feature['label'])); ?></span>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<ul>
					<?php foreach ($features as $key => $feature) : ?>
						<?php
						if (empty($feature)) {
							continue;
						}
						?>
						<li class="row-<?php echo esc_attr($features_rows); ?>">
							<?php echo wp_kses($features_icon, apply_filters('stm_ew_kses_svg', array())); ?>
							<span><?php echo esc_html(apply_filters('stm_dynamic_string_translation', $feature, 'Car feature ' . $feature)); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

<?php if (array_filter($car_data_for_replacement)) : ?>
	<div class="stm-single-listing-car-replacement">
		<div class="stm-border-top-unit mb-12">
			<h5 class="title"><?php esc_html_e('What I would trade for', 'motors-child'); ?></h5>
			<div class="stm-single-car-listing-data">
				<?php foreach ($car_data_for_replacement as $key => $data) : ?>
					<h4><?php echo esc_html__('Car', 'motors-child') . ' ' . $key; ?></h4>
					<ul class="data-list-wrap cols-2 tablet-cols-2 mobile-cols-1">
						<?php foreach ($data as $data_key => $data_value) :
							foreach ($filter_options as $index => $option) :
								if ($option['slug'] === $data_key) :
									$value = get_post_meta($listing_id, 'stm_for_car_replacement_' . $key . '_' . $option['slug'], true);

									if ($value !== '') {
										if (!empty($option['numeric']) && $option['numeric']) {
											if (!empty($option['use_delimiter'])) {
												$value = number_format(abs($value), 0, '', ' ');
											}

											if (!empty($option['number_field_affix'])) {
												$value .= ' ' . $option['number_field_affix'];
											}
										} else {
											$term_slugs = explode(',', $value);
											$values     = array();

											foreach ($term_slugs as $term_slug) {
												$_term = get_term_by('slug', $term_slug, $option['slug']);

												if (!empty($_term->name)) {
													$values[] = $_term->name;
												}
											}

											$value = implode(', ', $values);
										}
									} else {
										$value = esc_html__('N/A', 'motors-child');
									}
						?>
									<li class="data-list-item">
										<span class="item-label">
											<?php if (!empty($option['font'])) : ?>
												<i class="<?php echo esc_attr($option['font']); ?>"></i>
											<?php endif; ?>
											<?php
											if ($option['slug'] === 'ca-year') :
												$text = __('Min', 'motors-child') . ' <span class="lowercase">' . esc_html(apply_filters('stm_dynamic_string_translation', $option['single_name'], 'Listing Category ' . $option['single_name'])) . '</span>';
												echo $text;
											else :
												echo esc_html(apply_filters('stm_dynamic_string_translation', $option['single_name'], 'Listing Category ' . $option['single_name']));
											endif; ?>
										</span>
										<span class="heading-font" title="<?php echo esc_attr(apply_filters('stm_dynamic_string_translation', $value, 'Listing Term ' . $value)); ?>">
											<?php if (!empty($option['link'])) : ?>
												<a href="<?php echo esc_url($option['link']); ?>" target="_blank">
												<?php endif; ?>
												<?php echo esc_html(apply_filters('stm_dynamic_string_translation', $value, 'Listing Term ' . $value)); ?>
												<?php if (!empty($option['link'])) : ?>
												</a>
											<?php endif; ?>
										</span>
									</li>
									<?php break; ?>
								<?php endif; ?>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</ul>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
<?php endif; ?>