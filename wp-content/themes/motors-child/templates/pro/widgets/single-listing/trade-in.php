<?php
$user_favourites = get_the_author_meta('stm_user_favourites', get_current_user_id());
$my_favourites = array_unique(explode(',', $user_favourites));
?>

<div class="stm-car_dealer-buttons heading-font">

	<div id="stm-trade-in-actions" class="flex gap-4">

		<div class="flex-1 flex flex-row justify-center items-center">
			<div class="w-full" data-toggle="tooltip" data-placement="bottom">
				<div class="btn" data-toggle="modal" data-target="#trade-in">
					<div class="elementor-icon">
						<i aria-hidden="true" class="stmicon- stm-icon-ac-trade-in"></i>
					</div>
					<span><?php esc_html_e('Trade in', 'motors-child'); ?></span>
				</div>
			</div>
		</div>

		<div class="flex-1 flex flex-row justify-center items-center">
			<div class="btn stm-listing-favorite" data-id="<?php echo esc_attr($listing_id); ?>" data-toggle="tooltip" data-placement="bottom">
				<div class="elementor-icon">
					<i aria-hidden="true" class="stmservice-icon- stm-service-icon-staricon"></i>
				</div>
				<?php if (in_array($listing_id, $my_favourites)) : ?>
					<span><?php esc_html_e('Remove from favourites', 'motors-child'); ?></span>
				<?php else : ?>
					<span><?php esc_html_e('Add to favourites', 'motors-child'); ?></span>
				<?php endif; ?>
			</div>
		</div>

	</div>

	<!-- <a href="#trade-in" data-toggle="modal" data-target="#trade-in">
		<span class="label"><?php echo esc_html($tif_btn_label); ?></span>
		<i class="stm-moto-icon-trade"></i>
	</a> -->
</div>