<?php
$top_vehicles = apply_filters('stmc_get_top_vehicles_for_mm', array(), 8);
?>

<div class="stm-mm-top-vehicles">
	<?php
	if (!empty($title)) {
	?>
		<h3><?php echo esc_html($title); ?></h3>
	<?php
	}
	?>
	<div class="stm-mm-vehicles-list">
		<?php if (!empty($top_vehicles)) : ?>
			<ul class="top-vehicles">
				<?php
				foreach ($top_vehicles as $vehicle) :
				?>
					<li>
						<a class="normal_font" href="<?php echo esc_url(get_the_permalink(stm_listings_user_defined_filter_page())) . '?make=' . esc_attr($vehicle->make_slug) . '&model=' . esc_attr($vehicle->model_slug); ?>"><?php echo esc_html($vehicle->make . ' ' . $vehicle->model); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php
		endif;
		wp_reset_postdata();
		?>
	</div>
</div>