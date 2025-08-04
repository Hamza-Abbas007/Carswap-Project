<?php
if (!function_exists('stmc_add_a_car')) {
  // ADD A CAR
  function stmc_add_a_car() {
    $response['message'] = '';
    $error = false;
    $demo = stm_is_site_demo_mode();

    if ($demo) {
      $error = true;
      $response['message'] = esc_html__('Site is on demo mode', 'motors-child');

      wp_send_json($response);
    }

    check_ajax_referer('stm_security_nonce', 'security', false);

    $response     = array();
    $first_step   = array(); // needed fields
    $second_step  = array(); // secondary fields
    $car_features = array(); // array of features car
    $videos       = array(); /*videos links*/
    $notes        = esc_html__('N/A', 'motors-child');
    $registered   = '';
    $vin          = '';

    $history = array(
      'label' => '',
      'link'  => '',
    );

    $location = array(
      'label'   => '',
      'lat'     => '',
      'lng'     => '',
      'address' => '',
    );

    if (!is_user_logged_in()) {
      $response['message'] = esc_html__('Please, log in', 'motors-child');

      wp_send_json($response);
    } else {
      $user         = stm_get_user_custom_fields('');
      // $restrictions = apply_filters(
      //   'stm_get_post_limits',
      //   array(
      //     'premoderation' => true,
      //     'posts_allowed' => 0,
      //     'posts'         => 0,
      //     'images'        => 0,
      //     'role'          => 'user',
      //   ),
      //   $user['user_id']
      // );
    }

    $is_add_car_to_garage = false;

    if (!empty($_POST['add_car_to_garage']) && $_POST['add_car_to_garage'] === '1') {
      $is_add_car_to_garage = true;
    }

    $update = false;

    if (!empty($_POST['stm_current_car_id'])) {
      $post_id  = intval(filter_var($_POST['stm_current_car_id'], FILTER_SANITIZE_NUMBER_INT));
      $car_user = get_post_meta($post_id, 'stm_car_user', true);
      $update   = true;

      /*Check if current user edits his car*/
      if (intval($car_user) !== intval($user['user_id'])) {
        wp_die();
      }
    }

    /*Get first step*/
    $first_empty = '';

    if (!empty($_POST['stm_f_s'])) {
      foreach ($_POST['stm_f_s'] as $post_key => $post_value) {
        $post_value   = sanitize_text_field(urldecode($post_value));
        $replaced_key = str_replace('_pre_', '-', $post_key);

        if (!empty($post_value)) {
          $keys = array('mileage', 'battery-capacity', 'range', 'engine', 'performance');

          if (in_array($post_key, $keys)) {
            $first_step[sanitize_title($replaced_key)] = intval(str_replace(' ', '', $post_value));
          } else {
            $first_step[sanitize_title($replaced_key)] = $post_value;
          }
        } else {
          if (empty($first_empty)) {
            $first_empty = sanitize_title($replaced_key);
          }

          $non_required_fields = array('battery-capacity', 'range', 'exterior-color', 'interior-color');

          if (!in_array($replaced_key, $non_required_fields)) {
            $error = true;
            $response['message'] = sprintf(
              /* translators: %s name field */
              // esc_html__('Enter required %s field', 'motors-child'),
              esc_html__('Enter required fields', 'motors-child'),
              strtoupper($first_empty)
            );
          }
        }
      }
    }

    $stm_for_car_replacement_1 = array();

    if (!empty($_POST['stm_for_car_replacement_1'])) {
      foreach ($_POST['stm_for_car_replacement_1'] as $post_key => $post_value) {
        $post_value = sanitize_text_field(urldecode($post_value));
        $replaced_key = str_replace('_pre_', '-', $post_key);

        $stm_for_car_replacement_1['stm_for_car_replacement_1_' . sanitize_title($replaced_key)] = sanitize_text_field(urldecode($post_value));
      }
    }

    $stm_for_car_replacement_2 = array();

    if (!empty($_POST['stm_for_car_replacement_2'])) {
      foreach ($_POST['stm_for_car_replacement_2'] as $post_key => $post_value) {
        $post_value = sanitize_text_field(urldecode($post_value));
        $replaced_key = str_replace('_pre_', '-', $post_key);

        $stm_for_car_replacement_2['stm_for_car_replacement_2_' . sanitize_title($replaced_key)] = sanitize_text_field(urldecode($post_value));
      }
    }

    $stm_for_car_replacement_3 = array();

    if (!empty($_POST['stm_for_car_replacement_3'])) {
      foreach ($_POST['stm_for_car_replacement_3'] as $post_key => $post_value) {
        $post_value = sanitize_text_field(urldecode($post_value));
        $replaced_key = str_replace('_pre_', '-', $post_key);

        $stm_for_car_replacement_3['stm_for_car_replacement_3_' . sanitize_title($replaced_key)] = sanitize_text_field(urldecode($post_value));
      }
    }

    $stm_for_car_replacement_4 = array();

    if (!empty($_POST['stm_for_car_replacement_4'])) {
      foreach ($_POST['stm_for_car_replacement_4'] as $post_key => $post_value) {
        $post_value = sanitize_text_field(urldecode($post_value));
        $replaced_key = str_replace('_pre_', '-', $post_key);

        $stm_for_car_replacement_4['stm_for_car_replacement_4_' . sanitize_title($replaced_key)] = sanitize_text_field(urldecode($post_value));
      }
    }

    $stm_for_car_replacement_5 = array();

    if (!empty($_POST['stm_for_car_replacement_5'])) {
      foreach ($_POST['stm_for_car_replacement_5'] as $post_key => $post_value) {
        $post_value = sanitize_text_field(urldecode($post_value));
        $replaced_key = str_replace('_pre_', '-', $post_key);

        $stm_for_car_replacement_5['stm_for_car_replacement_5_' . sanitize_title($replaced_key)] = sanitize_text_field(urldecode($post_value));
      }
    }

    if (empty($first_step)) {
      $error               = true;
      $response['message'] = sprintf(
        /* translators: %s name field */
        // esc_html__('Enter required %s field', 'motors-child'),
        esc_html__('Enter required fields', 'motors-child'),
        strtoupper($first_empty)
      );
    }

    /*Getting second step*/
    foreach ($_POST as $second_step_key => $second_step_value) {
      if (strpos($second_step_key, 'stm_s_s_') !== false) {
        if (!apply_filters('is_empty_value', $second_step_value) && '' !== $second_step_value) {
          $original_key                                   = str_replace('stm_s_s_', '', $second_step_key);
          $second_step[sanitize_title($original_key)] = sanitize_text_field(urldecode($second_step_value));
        }
      }
    }

    /*Getting car features*/
    if (!empty($_POST['stm_car_features_labels'])) {
      foreach ($_POST['stm_car_features_labels'] as $car_feature) {
        $car_features[] = sanitize_text_field($car_feature);
      }
    }

    /*Videos*/
    if (! empty($_POST['stm_video'])) {
      foreach ($_POST['stm_video'] as $video) {
        if ((strpos($video, 'youtu')) > 0) {
          $is_youtube = array();
          parse_str(wp_parse_url($video, PHP_URL_QUERY), $is_youtube);

          if (!empty($is_youtube['v'])) {
            $video = 'https://www.youtube.com/embed/' . $is_youtube['v'];
          }
        }

        $videos[] = esc_url($video);
        $videos   = array_filter($videos);
      }
    }

    /*Note*/
    if (!empty($_POST['stm_seller_notes'])) {
      $notes = wp_kses_post($_POST['stm_seller_notes']);
    }

    /*Registration date*/
    if (!empty($_POST['stm_registered'])) {
      $registered = sanitize_text_field($_POST['stm_registered']);
    }
    /*Price label*/
    if (!empty($_POST['price_label'])) {
      $price_label = sanitize_text_field($_POST['price_label']);
    }

    /*Sale Price label*/
    if (!empty($_POST['sale_price_label'])) {
      $sale_price_label = sanitize_text_field($_POST['sale_price_label']);
    }

    /*Vin*/
    if (!empty($_POST['stm_vin'])) {
      $vin = sanitize_text_field($_POST['stm_vin']);
    }

    /*History*/
    if (!empty($_POST['stm_history_label'])) {
      $history['label'] = sanitize_text_field($_POST['stm_history_label']);
    }

    if (!empty($_POST['stm_history_link'])) {
      $history['link'] = sanitize_text_field($_POST['stm_history_link']);
    }

    /*Location*/
    if (!empty($_POST['stm_location_text'])) {
      $location['label'] = sanitize_text_field($_POST['stm_location_text']);
    }

    if (!empty($_POST['stm_lat'])) {
      $location['lat'] = sanitize_text_field($_POST['stm_lat']);
    }

    if (!empty($_POST['stm_lng'])) {
      $location['lng'] = sanitize_text_field($_POST['stm_lng']);
    }

    if (!empty($_POST['stm_location_address'])) {
      $location['address'] = wp_filter_nohtml_kses($_POST['stm_location_address']);
    }

    if (!empty($_POST['stm_show_name']) && 'on' === $_POST['stm_show_name']) {
      $show_name = sanitize_text_field($_POST['stm_show_name']);
    } else {
      $show_name = '';
    }

    if (empty($_POST['stm_car_price'])) {
      $error               = true;
      $response['message'] = esc_html__('Please add item price', 'motors-child');
      $price               = '';
      $normal_price        = '';
    } else {
      $replaced_price = intval(str_replace(' ', '', $_POST['stm_car_price']));
      $price = stm_convert_to_normal_price(abs($replaced_price));

      if (!empty($_POST['stmc_currency'])) {
        $currency = $_POST['stmc_currency'];
        $price = apply_filters('convert_price_to_default_currency', $price, $currency);
      }
    }

    if (!empty($_POST['car_price_form_label'])) {
      $location['car_price_form_label'] = sanitize_text_field($_POST['car_price_form_label']);
    }

    if (!empty($_POST['stm_car_sale_price'])) {
      $replaced_sale_price = intval(str_replace(' ', '', $_POST['stm_car_sale_price']));
      // $location['stm_car_sale_price'] = stm_convert_to_normal_price(abs(sanitize_text_field($replaced_sale_price)));
      $location['stm_car_sale_price'] = stm_convert_to_normal_price(abs($replaced_sale_price));

      if (!empty($_POST['stmc_currency'])) {
        $currency = $_POST['stmc_currency'];
        $location['stm_car_sale_price'] = apply_filters('convert_price_to_default_currency', $location['stm_car_sale_price'], $currency);
      }
    }

    $generic_title = '';

    if (!empty($_POST['stm_car_main_title'])) {
      $generic_title = sanitize_text_field($_POST['stm_car_main_title']);
    }

    $_id = apply_filters('stm_listings_input', null, 'item_id');
    $pey_per_listing = get_post_meta($_id, 'pay_per_listing', true);

    if (apply_filters('motors_vl_get_nuxy_mod', false, 'enable_plans') && apply_filters('stm_is_multiple_plans', false) && 'pay' !== $_POST['btn-type'] && !empty($pey_per_listing)) {
      if (empty($_POST['selectedPlan'])) {
        $error               = true;
        $response['message'] = esc_html__('Please select plan', 'motors');
      }
    }

    $validation = apply_filters('stm_add_car_validation', compact('error', 'response'));

    $error    = $validation['error'];
    $response = $validation['response'];

    /*Generating post*/
    if (!$error) {
      // if ($restrictions['premoderation']) {
        // $status = 'pending';
        // $user   = stm_get_user_custom_fields('');
      // } else {
        $status = $is_add_car_to_garage ? 'draft' : 'publish';
      // }

      // if ('pay' === $_POST['btn-type']) {
      //   $status = 'pending';
      // }

      $post_data = array(
        'post_type'   => apply_filters('stm_listings_post_type', 'listings'),
        'post_title'  => '',
        'post_status' => $status,
      );

      if (!empty($_POST['custom_listing_type'])) {
        $post_data['post_type'] = sanitize_text_field($_POST['custom_listing_type']);
        $slug                   = sanitize_text_field($_POST['custom_listing_type']);
      }

      if (!$update && apply_filters('stm_get_wpb_def_tmpl', false)) {
        $post_data['post_content'] = apply_filters('stm_get_wpb_def_tmpl', false);
      }

      foreach ($first_step as $taxonomy => $title_part) {
        $term                     = get_term_by('slug', $title_part, $taxonomy);
        $title                    = (empty($term)) ? $title_part : $term->name;
        $post_data['post_title'] .= $title . ' ';
      }

      if (!empty($generic_title)) {
        $post_data['post_title'] = $generic_title;
      }

      if (!$update) {
        $post_id = wp_insert_post(apply_filters('stm_listing_save_post_data', $post_data), true);

        if (!is_wp_error($post_id) && stm_get_wpb_def_tmpl()) {
          update_post_meta($post_id, '_wpb_vc_js_status', 'true');
        }
      }

      if (!is_wp_error($post_id)) {
        if ($update) {
          $ppl         = get_post_meta($post_id, 'pay_per_listing', true);
          $pp_order_id = get_post_meta($post_id, 'pay_per_order_id', true);

          if (!empty($ppl) && !empty($pp_order_id)) {
            $order      = new WC_Order($pp_order_id);
            $order_data = (object) $order->get_data();

            if ('completed' !== $order_data->status) {
              $status = 'pending';
            }
          } elseif (!empty($ppl) && empty($pp_order_id)) {
            $status = 'pending';
          }

          $post_data_update = array(
            'ID'          => $post_id,
            'post_status' => $status,
          );

          if (!empty($generic_title)) {
            $post_data_update['post_title'] = $generic_title;
          }

          wp_update_post(apply_filters('stm_listing_save_post_data', $post_data_update));
        }

        $terms = array();

        /*Set categories*/
        foreach ($first_step as $tax => $term) {
          $tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $tax);

          if (!empty($tax_info['numeric']) && $tax_info['numeric']) {
            update_post_meta($post_id, $tax, abs(sanitize_title($term)));
            $meta[$tax] = abs(sanitize_title($term));
          } else {
            wp_delete_object_term_relationships($post_id, $tax);
            wp_add_object_terms($post_id, $term, $tax);
            $terms[$tax] = $term;
            $meta[$tax]  = sanitize_title($term);
          }

          /**
           *  add parent child connections if parent exist
           *  !!! important - this part of code must be here not higher
           */
          if (array_key_exists('listing_taxonomy_parent', $tax_info) && ! empty($tax_info['listing_taxonomy_parent']) && array_key_exists($tax_info['listing_taxonomy_parent'], $first_step)) {
            $term   = get_term_by('slug', $term, $tax);
            $parent = $first_step[$tax_info['listing_taxonomy_parent']];

            if ($term && !empty($parent)) {
              update_term_meta($term->term_id, 'stm_parent', mb_convert_encoding($parent, 'Windows-1251', 'utf-8'));
            }
          }
        }

        /*Set categories*/
        foreach ($second_step as $tax => $term) {
          $term = apply_filters('stm_change_value', $term);

          if (!empty($tax)) {
            $tax_info = apply_filters('stm_vl_get_all_by_slug', array(), $tax);

            if (!empty($tax_info['numeric']) && $tax_info['numeric']) {
              update_post_meta($post_id, $tax, $term);
              $meta[$tax] = $term;
            } else {
              wp_delete_object_term_relationships($post_id, $tax);
              wp_add_object_terms($post_id, $term, $tax);

              $terms[$tax] = $term;
              $meta[$tax]  = $term;
            }
          }
        }

        $meta = array_merge(
          $meta,
          array(
            'stock_number'      => $post_id,
            'stm_car_user'      => $user['user_id'],
            'price'             => intval(str_replace(' ', '', $price)),
            'currency'          => $currency,
            // 'stm_genuine_price' => intval(str_replace(' ', '', $price)),
            'title'             => 'hide',
            'breadcrumbs'       => 'show',
          )
        );

        if (!empty($videos)) {
          $meta['gallery_video'] = $videos[0];

          if (count($videos) > 1) {
            array_shift($videos);
            $meta['gallery_videos'] = array_filter(array_unique($videos));
          }
        } else {
          $meta['gallery_video']  = '';
          $meta['gallery_videos'] = '';
        }

        $meta['vin_number']               = $vin;
        $meta['registration_date']        = $registered;
        $meta['history']                  = $history['label'];
        $meta['history_link']             = $history['link'];
        $meta['stm_car_location']         = $location['label'];
        $meta['stm_lat_car_admin']        = $location['lat'];
        $meta['stm_lng_car_admin']        = $location['lng'];
        $meta['stm_location_address']     = $location['address'];
        $meta['additional_features']      = implode(',', $car_features);
        $meta['stm_show_name'] = $show_name;
        $terms['stm_additional_features'] = $car_features;

        stm_sanitize_location_address_update($location['address'], $post_id);

        $regular_price_label = apply_filters('motors_vl_get_nuxy_mod', '', 'addl_price_label');

        if (!empty($regular_price_label)) {
          update_post_meta($post_id, 'regular_price_label', $regular_price_label);
        }

        $special_price_label = apply_filters('motors_vl_get_nuxy_mod', '', 'addl_sale_price_label');

        if (!empty($special_price_label)) {
          update_post_meta($post_id, 'special_price_label', $special_price_label);
        }

        $post_type = get_post_type($post_id);

        if (class_exists('STMMultiListing') && 'listings' !== $post_type) {
          $options = get_option('stm_motors_listing_types', array());

          if (isset($options[$slug . '_addl_sale_price_label']) && !empty($options[$slug . '_addl_sale_price_label'])) {
            $mlt_sale_price_label = $options[$slug . '_addl_sale_price_label'];
            $mlt_price_label      = $options[$slug . '_addl_price_label_text'];
          }

          update_post_meta($post_id, 'special_price_label', $mlt_sale_price_label ?? '');
          update_post_meta($post_id, 'regular_price_label', $mlt_price_label ?? '');
        }

        update_post_meta($post_id, 'price', $price);
        update_post_meta($post_id, 'currency', $currency);
        // update_post_meta($post_id, 'stm_genuine_price', intval(str_replace(' ', '', $price)));
        update_post_meta($post_id, 'listing_seller_note', $notes);

        if (!empty($price_label)) {
          update_post_meta($post_id, 'regular_price_label', $price_label);
        }

        if (!empty($sale_price_label)) {
          update_post_meta($post_id, 'special_price_label', $sale_price_label);
        }

        if (isset($location['car_price_form_label'])) {
          $meta['car_price_form_label'] = $location['car_price_form_label'];
        }

        if (isset($location['stm_car_sale_price']) && !empty($location['stm_car_sale_price'])) {
          $meta['sale_price']        = $location['stm_car_sale_price'];
          // $meta['stm_genuine_price'] = $location['stm_car_sale_price'];
        } else {
          $meta['sale_price'] = '';
        }

        update_post_meta($post_id, 'stm_show_name', $show_name);

        foreach ($stm_for_car_replacement_1 as $key => $value) {
          update_post_meta($post_id, $key, $value);
        }

        foreach ($stm_for_car_replacement_2 as $key => $value) {
          update_post_meta($post_id, $key, $value);
        }

        foreach ($stm_for_car_replacement_3 as $key => $value) {
          update_post_meta($post_id, $key, $value);
        }

        foreach ($stm_for_car_replacement_4 as $key => $value) {
          update_post_meta($post_id, $key, $value);
        }

        foreach ($stm_for_car_replacement_5 as $key => $value) {
          update_post_meta($post_id, $key, $value);
        }

        foreach (apply_filters('stm_listing_save_post_meta', $meta, $post_id, $update) as $key => $value) {
          update_post_meta($post_id, $key, $value);
        }

        foreach (apply_filters('stm_listing_save_post_terms', $terms, $post_id, $update) as $tax => $term) {
          wp_delete_object_term_relationships($post_id, $tax);
          wp_add_object_terms($post_id, $term, $tax);

          if (!empty($term) && is_string($term)) {
            update_post_meta($post_id, $tax, sanitize_title($term));
          } else {
            delete_post_meta($post_id, $tax);
          }
        }

        update_post_meta($post_id, 'title', 'hide');
        update_post_meta($post_id, 'breadcrumbs', 'show');
        update_post_meta($post_id, 'car_mark_as_sold', '');

        $response['post_id']       = $post_id;
        $response['redirect_type'] = sanitize_text_field($_POST['btn-type']);

        if ($update) {
          $response['message'] = esc_html__('Listing Updated, uploading photos', 'motors-child');
        } else {
          $response['message'] = esc_html__('Listing Added, uploading photos', 'motors-child');
        }

        if (!$update) {
          $title_from = apply_filters('motors_vl_get_nuxy_mod', '', 'listing_directory_title_frontend');

          if (!empty($title_from)) {
            wp_update_post(
              array(
                'ID'         => $post_id,
                'post_title' => apply_filters('stm_generate_title_from_slugs', get_the_title($post_id), $post_id),
              )
            );
          }
        }

        if (apply_filters('stm_is_multiple_plans', false) && 'pay' !== $_POST['btn-type']) {
          $plan_id = filter_var($_POST['selectedPlan'], FILTER_SANITIZE_NUMBER_INT);

          if ($update) {
            \MotorsVehiclesListing\Features\MultiplePlan::updatePlanMeta($plan_id, $post_id, $is_add_car_to_garage ? 'draft' : 'active');
          } else {
            \MotorsVehiclesListing\Features\MultiplePlan::addPlanMeta($plan_id, $post_id, $is_add_car_to_garage ? 'draft' : 'active');
          }
        }

        do_action('stm_after_listing_saved', $post_id, $response, $update);
      } else {
        $response['message'] = $post_id->get_error_message();
      }
    }

    wp_send_json(apply_filters('stm_filter_add_a_car', $response));
  }

  remove_action('wp_ajax_stm_ajax_add_a_car', 'stm_add_a_car');
  remove_action('wp_ajax_nopriv_stm_ajax_add_a_car', 'stm_add_a_car');
  add_action('wp_ajax_stmc_ajax_add_a_car', 'stmc_add_a_car');
  add_action('wp_ajax_nopriv_stmc_ajax_add_a_car', 'stmc_add_a_car');
}
