<?php
global $listing_id;

$listing_id    = (is_null($listing_id)) ? get_the_ID() : $listing_id;
$as_label      = apply_filters('motors_vl_get_nuxy_mod', false, 'show_generated_title_as_label');
$listing_title = apply_filters('stm_generate_title_from_slugs', get_the_title($listing_id), $listing_id, $as_label);
$listing_condition = get_post_meta($listing_id, 'condition', true);
$listing_year = get_post_meta($listing_id, 'ca-year', true);

$term_by_condition = get_term_by('slug', $listing_condition, 'condition');
$term_by_year = get_term_by('slug', $listing_year, 'ca-year');
?>

<div class="stm-listing-single-price-title heading-font clearfix">
	<div class="stm-single-title-wrap">
		<<?php echo esc_attr($title_tag); ?> class="title">
			<?php if ($listing_condition === 'uj') : ?>
				<div class="mb-1 stmc-single-title-meta"><?php echo $term_by_condition->name; ?></div>
			<?php endif; ?>
			<?php echo wp_kses_post($listing_title); ?>
			<div class="mt-2 stmc-single-title-meta"><?php echo $term_by_year->name; ?></div>
		</<?php echo esc_attr($title_tag); ?>>

		<?php if ($added_date) : ?>
			<span class="normal_font">
				<?php echo wp_kses($date_added_icon, apply_filters('stm_ew_kses_svg', array())); ?>
				<?php
				// translators: %s: Added date.
				printf(esc_html__('ADDED: %s', 'motors'), wp_kses_post(get_the_date('F d, Y')));
				?>
			</span>
		<?php endif; ?>
	</div>
</div>