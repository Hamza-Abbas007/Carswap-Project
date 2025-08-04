<?php
defined('ABSPATH') || exit;

$item_id = $id ?? 0;

if (! empty(apply_filters('stm_listings_input', null, 'item_id'))) {
	$item_id = apply_filters('stm_listings_input', null, 'item_id');
}

$content = apply_filters('motors_vl_get_nuxy_mod', '', 'addl_gallery_content');
?>

<div class="stm-form-3-photos clearfix">
	<?php
	$vars['step_title']  = __('Upload photo and documents', 'motors-child');
	$vars['step_number'] = 3;

	do_action('stm_listings_load_template', 'add_car/step-title', $vars);
	?>
	<div class="stm-media-car-add-nitofication">
		<?php
		if (! empty($content)) {
			echo wp_kses_post($content);
		}
		?>
	</div>

	<ul class="nav nav-tabs">
		<li class="active"><a data-toggle="tab" href="#photos"><?php esc_html_e('Photos', 'motors-child'); ?></a></li>
		<li><a data-toggle="tab" href="#documents"><?php esc_html_e('Documents', 'motors-child'); ?></a></li>
	</ul>

	<div class="tab-content">
		<div id="photos" class="tab-pane fade py-4 in active">
			<input
				type="file"
				id="stm_car_gallery_add"
				accept=".png, .jpg, .jpeg"
				name="stm_car_gallery_add"
				multiple />

			<!--Check if user not editing existing images-->
			<div class="stm-add-media-car">
				<div class="stm-media-car-gallery clearfix">
					<?php
					if (empty($item_id)) :
						do_action('stm_listings_load_template', 'add_car/image-gallery');
					else :
						$_thumbnail_id = get_post_thumbnail_id($item_id);
						$gallery       = get_post_meta($item_id, 'gallery', true);

						if (empty($gallery) || !is_array($gallery)) {
							$gallery = array();
						}

						if (!empty($_thumbnail_id)) {
							array_unshift($gallery, $_thumbnail_id);
						}

						$images_js = array();

						if (!empty($gallery)) :
							$gallery   = array_values(array_unique($gallery));
							$increment = 0;

							foreach ($gallery as $gallery_key => $gallery_id) :
								if (!wp_attachment_is_image($gallery_id)) {
									continue;
								}

								$images_js[] = intval($gallery_id);

								do_action(
									'stm_listings_load_template',
									'add_car/image-gallery',
									array(
										'attachment_id' => $gallery_id,
										'item_id'       => $increment,
									)
								);

								$increment++;
							endforeach;
						endif;

						do_action('stm_listings_load_template', 'add_car/image-gallery');
					?>

						<?php // phpcs:disable 
						?>
						<script type="text/javascript">
							var stmUserImageFilesLoaded = [
								<?php echo implode(',', $images_js); ?>
							]
						</script>
						<?php // phpcs:enable 
						?>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div id="documents" class="tab-pane fade py-4">
			<!-- <div class="stm-media-car-add-nitofication">
				<h4 class="uppercase"><?php esc_html_e('Guide', 'motors-child'); ?></h4>
				<p><?php esc_html_e('Please upload files in photo or PDF format only.', 'motors-child'); ?></p>
				<p><strong><?php esc_html_e('For images, the recommended minimum resolution is', 'motors-child'); ?> 800 x 600 px</strong></p>
				<p><strong><?php esc_html_e('Maximum file size:', 'motors-child'); ?> 10 MB</strong></p>
				<p><strong><?php esc_html_e('Supported file types:', 'motors-child'); ?> .jpg, .jpeg, .png, .pdf</strong></p>
			</div> -->

			<input
				type="file"
				id="stmc_car_document_add"
				accept=".png, .jpg, .jpeg"
				name="stmc_car_document_add"
				multiple />

			<!--Check if user not editing existing images-->
			<div class="stm-add-media-car">
				<div class="stmc-media-car-document clearfix">
					<?php
					if (empty($item_id)) :
						do_action('stmc_listings_load_template', 'pro/widgets/add-listing/parts/document-gallery');
					else :
						$_thumbnail_id = get_post_thumbnail_id($item_id);
						$gallery       = get_post_meta($item_id, 'document', true);

						if (empty($gallery) || !is_array($gallery)) {
							$gallery = array();
						}

						if (!empty($_thumbnail_id)) {
							array_unshift($gallery, $_thumbnail_id);
						}

						$images_js = array();

						if (!empty($gallery)) :
							$gallery   = array_values(array_unique($gallery));
							$increment = 0;

							foreach ($gallery as $gallery_key => $gallery_id) :
								if (!wp_attachment_is_image($gallery_id)) {
									continue;
								}

								$images_js[] = intval($gallery_id);

								do_action(
									'stmc_listings_load_template',
									'pro/widgets/add-listing/parts/document-gallery',
									array(
										'attachment_id' => $gallery_id,
										'item_id'       => $increment,
									)
								);

								$increment++;
							endforeach;
						endif;

						do_action('stmc_listings_load_template', 'pro/widgets/add-listing/parts/document-gallery');
					?>

						<?php // phpcs:disable 
						?>
						<script type="text/javascript">
							var stmUserDocumentFilesLoaded = [
								<?php echo implode(',', $images_js); ?>
							]
						</script>
						<?php // phpcs:enable 
						?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>