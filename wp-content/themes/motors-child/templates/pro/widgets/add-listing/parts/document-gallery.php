<?php

/**
 * @var $attachment_id
 * @var $item_id
 * */

if (!isset($attachment_id)) {
	$attachment_id = 0;
}

if (!isset($item_id)) {
	$item_id = 0;
}

$classes     = 'stm-placeholder-native';
$document       = '';
$empty_document = false;

if (!empty($attachment_id)) {
	$classes = 'stm-placeholder-generated stm-placeholder-generated-php';
	$document   = wp_get_attachment_image_src($attachment_id, 'stm-img-796-466');

	if ($document && !empty($document[0])) {
		$document = 'style=background:url("' . $image[0] . '")';
	}

	if (empty($document)) {
		$empty_document = true;
	}
}

if (!$empty_document) : ?>

	<div class="stm-placeholder <?php echo esc_attr($classes); ?>">
		<?php if (! empty($document)) : ?>
			<div class="inner">
				<div class="stm-image-preview" data-media="<?php echo absint($attachment_id); ?>" data-id="<?php echo esc_attr($item_id); ?>" <?php echo esc_attr($image); ?>>
					<i class="fas fa-times fa-remove-loaded" data-id="<?php echo esc_attr($item_id); ?>" data-media="<?php echo absint($attachment_id); ?>"></i>
				</div>
			</div>
		<?php else : ?>
			<label for="stmc_car_document_add" class="inner">
				<i class="stm-service-icon-photos"></i>
				<span class="stm-placeholder__text">
					<?php esc_html_e('Add document', 'motors-child'); ?>
				</span>
			</label>
		<?php endif; ?>
	</div>
<?php
endif;
