<?php
// $currency_symbol = apply_filters('stm_get_price_currency', apply_filters('motors_vl_get_nuxy_mod', '$', 'price_currency'));
$currency_name = apply_filters('motors_vl_get_nuxy_mod', 'USD', 'price_currency_name');
$currency_list = apply_filters('motors_vl_get_nuxy_mod', '', 'currency_list');

$id = apply_filters('stm_listings_input', null, 'item_id');
$selected_currency = get_post_meta($id, 'currency', true);

if (!empty($selected_currency)) {
	$price = apply_filters('convert_price_to_specified_currency', $price, $selected_currency);
}

?>

<div class="col-md-4 col-sm-6">
	<div class="stm_price_input">
		<div class="stm_label heading-font"><?php esc_html_e('Price', 'motors-elementor-widgets'); ?>*
			<!-- (<?php echo wp_kses_post(apply_filters('stm_get_price_currency', apply_filters('motors_vl_get_nuxy_mod', '$', 'price_currency'))); ?>) -->
		</div>
		<div class="d-flex flex-col">
			<input type="text" class="heading-font" name="stm_car_price" value="<?php echo esc_attr($price); ?>" required />
			<!-- <select name="stmc_currency">
				<?php
				$selected = '';
				?>

				<option value="" <?php echo esc_attr($selected); ?>><?php echo $currency_symbol; ?></option>

				<?php if (!empty($currency_list)) : ?>
					<?php foreach ($currency_list as $currency) :
						$currency['currency'] = strtolower($currency['currency']);

						if ($selected_currency === $currency['currency']) {
							$selected = 'selected';
						}
					?>
						<option value="<?php echo strtolower($currency['currency']); ?>" <?php echo esc_attr($selected); ?>><?php echo $currency['symbol']; ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select> -->

			<div class="stmc-currency">
				<div>
					<input type="radio" id="<?php echo strtolower($currency_name); ?>" name="stmc_currency" value="" checked />
					<label for="<?php echo strtolower($currency_name); ?>"><?php echo strtoupper($currency_name); ?></label>
				</div>

				<?php if (!empty($currency_list)) : ?>
					<?php foreach ($currency_list as $currency) :
						$currency['currency'] = strtolower($currency['currency']);
					?>

						<div>
							<input type="radio" id="<?php echo strtolower($currency['currency']) ?>" name="stmc_currency" value="<?php echo strtolower($currency['currency']) ?>" />
							<label for="<?php echo strtolower($currency['currency']) ?>"><?php echo strtoupper($currency['currency']); ?></label>
						</div>

					<?php endforeach; ?>
				<?php endif; ?>
			</div>

		</div>
	</div>
</div>
<?php if (empty($show_sale_price_label) && empty($show_custom_label)) : ?>
	<div class="col-md-8 col-sm-6">
		<?php if (!empty($stm_title_price)) : ?>
			<h4><?php echo esc_attr($stm_title_price); ?></h4>
		<?php endif; ?>
		<?php if (!empty($stm_title_desc)) : ?>
			<p><?php echo wp_kses_post($stm_title_desc); ?></p>
		<?php endif; ?>
	</div>
<?php endif; ?>