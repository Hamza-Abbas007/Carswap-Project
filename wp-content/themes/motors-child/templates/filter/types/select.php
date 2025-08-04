<?php

/**
 * @var $name
 * @var $multiple
 * @var $placeholder
 */

$multiple = $multiple ?? false;
$sel_name = ((isset($maxify) && $maxify)) ? 'max_' . $name : $name;
$class    = 'filter-select';

$keys = array('mileage', 'battery-capacity', 'range', 'engine', 'performance');

if (!in_array($sel_name, $keys)) {
	ksort($options);
}

if ($name === 'ca-year') {
	usort($options, function ($a, $b) {
		if ($a['option'] === $b['option']) return 0;

		return ($a['option'] < $b['option']) ? -1 : 1;
	});
}

if (isset($multiple) && true === boolval($multiple)) {
	$sel_name         = $sel_name . '[]';
	$placeholder      = array_shift($options);
	$data_placeholder = 'data-placeholder=" ' . esc_attr($placeholder['label']) . '"';
	$class            = $class . ' stm-multiple-select';
}

$aria_label = '';

if ($multiple) {
	$aria_label = $placeholder['label'];
} elseif (!empty($options)) {
	$option     = reset($options);
	$aria_label = $option['label'];
}

$aria_label = sprintf(
	/* translators: %s label */
	__('Select %s', 'stm_vehicles_listing'),
	strtolower($aria_label)
);
?>
<select aria-label="<?php echo esc_attr($aria_label); ?>" <?php echo $multiple ? 'multiple="multiple"' : ''; ?> <?php echo $multiple ? 'data-placeholder="' . esc_attr($placeholder['label']) . '"' : ''; ?> name="<?php echo esc_attr($sel_name); ?>" class="<?php echo esc_attr($class); ?>" <?php if ($sel_name === 'serie') {
																																																																																																																																																	echo 'disabled';
																																																																																																																																																} ?> data-class="stm_select_overflowed" data-sel-type="<?php echo esc_attr($sel_name); ?>">
	<?php
	if (!empty($options)) :
		foreach ($options as $value => $option) :
			$parent_attr = (!empty($option['parent'])) ? $option['parent'] : '';
			$value_attr  = (!empty($option['option'])) ? $option['option'] : '';
	?>
			<option data-parent="<?php echo esc_attr($parent_attr); ?>" value="<?php echo esc_attr($value_attr); ?>" <?php selected($option['selected']); ?> <?php disabled($option['disabled']); ?>>
				<?php
				$label = $option['label'] ?? '';

				if (apply_filters('stm_is_listing_price_field', false, $name)) {
					if (!empty($option['option'])) {
						echo esc_html(apply_filters('stm_filter_price_view', '', $option['option']));
					} else {
						echo esc_html(apply_filters('stm_dynamic_string_translation', $label, 'Filter Option Label for ' . $label));
					}
				} else {
					echo esc_html(apply_filters('stm_dynamic_string_translation', $label, 'Filter Option Label for ' . $label));
				}
				?>
			</option>
		<?php
		endforeach;
		if (in_array($sel_name, $keys)) : ?>
			<input type="hidden" name="min_<?php echo esc_attr($sel_name); ?>" />
			<input type="hidden" name="max_<?php echo esc_attr($sel_name); ?>" />
	<?php
		endif;
	endif;
	?>
</select>