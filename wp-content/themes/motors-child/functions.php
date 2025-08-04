<?php
define('STMC_LISTINGS_PATH', dirname(__FILE__));

// add_action('after_setup_theme', 'remove_actions', 0);
// function remove_actions() {
//   remove_action('butterbean_enqueue_scripts', 'enqueue');
//   remove_action('wp_ajax_stm_custom_register', 'stm_custom_register');
//   remove_action('wp_ajax_nopriv_stm_custom_register', 'stm_custom_register');
//   remove_action('wp_ajax_stm_listings_ajax_save_user_data', 'stm_listings_ajax_save_user_data');
//   remove_action('butterbean_register', 'stm_listings_register_manager', 10);
//   remove_action('wp', 'stm_edit_delete_user_car');
//   // remove_action('wp', 'stm_listings_template_actions');
// }

add_action('butterbean_enqueue_scripts', 'stmc_enqueue');
function stmc_enqueue() {
  // CSS
  wp_enqueue_style('jquery-ui-theme', get_stylesheet_directory_uri() . '/assets/css/jquery-ui.min.css');

  // JS
  wp_enqueue_script('stm-butterbean', get_stylesheet_directory_uri() . '/assets/js/butterbean/stm_butterbean_fields.js', array('butterbean'), '', true);
}

add_action('wp_enqueue_scripts', 'custom_scripts');
function custom_scripts() {
  // CSS
  wp_enqueue_style('jquery-ui-theme', get_stylesheet_directory_uri() . '/assets/css/jquery-ui.min.css');

  wp_enqueue_style('carswap-child-theme-custom', get_stylesheet_directory_uri() . '/assets/css/custom.css');

  // JS
  wp_dequeue_script('listings-init');
  wp_deregister_script('listings-init');
  wp_enqueue_script('listings-init', get_stylesheet_directory_uri() . '/assets/js/frontend/init.js', array('jquery', 'jquery-ui-slider'), STM_LISTINGS_V, true);

  wp_dequeue_script('stm-theme-scripts');
  wp_deregister_script('stm-theme-scripts');
  wp_enqueue_script('stm-theme-scripts', get_stylesheet_directory_uri() . '/assets/js/app.js', array('jquery', 'bootstrap'), STM_THEME_VERSION, true);

  wp_dequeue_script('stm-theme-scripts-ajax');
  wp_deregister_script('stm-theme-scripts-ajax');
  wp_enqueue_script('stm-theme-scripts-ajax', get_stylesheet_directory_uri() . '/assets/js/app-ajax.js', array('jquery', 'jquery-cookie'), STM_THEME_VERSION, true);

  wp_dequeue_script('app-select2');
  wp_deregister_script('app-select2');
  wp_enqueue_script('app-select2', get_stylesheet_directory_uri() . '/assets/js/frontend/app-select2.js', 'stmselect2', STM_LISTINGS_V, true);

  wp_dequeue_script('listings-filter');
  wp_deregister_script('listings-filter');
  wp_enqueue_script('listings-filter', get_stylesheet_directory_uri() . '/assets/js/frontend/filter.js', array('listings-init'), STM_LISTINGS_V, true);

  /* Add a car */
  wp_dequeue_script('motors-add-listing');
  wp_deregister_script('motors-add-listing');
  // wp_enqueue_script('motors-add-listing', get_stylesheet_directory_uri() . '/assets/js/frontend/add-listing.js', array('jquery', 'jquery-ui-droppable'), STM_LISTINGS_V, true);
  do_action('stmc_listings_add_car_script');

  wp_dequeue_script('stm-cascadingdropdown');
  wp_deregister_script('stm-cascadingdropdown');
  wp_enqueue_script('stm-cascadingdropdown', get_stylesheet_directory_uri() . '/assets/js/frontend/jquery.cascadingdropdown.js', array(), STM_LISTINGS_V, false);

  wp_dequeue_script('motors-login-register');
  wp_deregister_script('motors-login-register');
  wp_enqueue_script('motors-login-register', get_stylesheet_directory_uri() . '/assets/js/motors-login-register.js', array('jquery'), STM_LISTINGS_V, true);

  wp_enqueue_script('carswap-child-theme-custom', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('jquery'), '', true);
}

// User
require_once 'inc/user-extra.php';

// STM Ajax
require_once 'inc/stm-ajax.php';

// Helpers
require_once 'inc/Helpers/Helper.php';
// require_once 'includes/class/Loader.php';

// User Model and Controller
require_once 'includes/class/User/Model/UserListingsModel.php';
require_once 'includes/class/User/UserListingsController.php';

// Filter Helper
require_once 'includes/class/Helper/FilterHelper.php';

// Multiple Plan
if (!function_exists('stmc_is_woocommerce_activated')) {
  function stmc_is_woocommerce_activated() {
    return class_exists('Woocommerce');
  }

  // require_once 'inc/woocommerce_setups.php';
}

// Custom code for woocommerce modifying
if (stmc_is_woocommerce_activated()) {
  if (class_exists('Subscriptio') || class_exists('RP_SUB')) {
    require_once 'inc/MultiplePlan.php';
  }
}

// Add languages
// add_action('after_setup_theme', 'load_language');
// function load_language() {
//   load_theme_textdomain('motors-child', get_template_directory() . '/languages');
// }

// Send trade offer of select car my car function to advertiser
add_action('wp_ajax_stm_ajax_send_trade_offer_to_advertiser', 'stm_ajax_send_trade_offer_to_advertiser');
add_action('wp_ajax_nopriv_stm_ajax_send_trade_offer_to_advertiser', 'stm_ajax_send_trade_offer_to_advertiser');
function stm_ajax_send_trade_offer_to_advertiser() {
  check_ajax_referer('stm_security_nonce', 'security');

  $stm_errors = array();
  $args = array();

  $required_fields = array(
    'select-car-from-my-garage-value' => __('Selected car from your garage', 'motors-child'),
    'car_from_my_garage_first_name' => __('First name', 'motors-child'),
    'car_from_my_garage_last_name' => __('Last name', 'motors-child'),
    'car_from_my_garage_email' => __('Email address', 'motors-child'),
    'car_from_my_garage_phone' => __('Phone number', 'motors-child'),
  );

  // Sanitize required fields.
  foreach ($required_fields as $key => $field) {
    // Check default fields.
    if (!empty($_POST[$key])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
      $args[$key] = sanitize_text_field($_POST[$key]); // phpcs:ignore WordPress.Security
    } else {
      $stm_errors[$key] = __('Please fill', 'motors-child') . ' ' . $field . ' ' . __('field', 'motors-child') . '<br/>';
    }
  }

  // Check email.
  if (!empty($_POST['car_from_my_garage_email']) && is_email(sanitize_email(wp_unslash($_POST['car_from_my_garage_email'])))) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $args['car_from_my_garage_email'] = sanitize_email(wp_unslash($_POST['car_from_my_garage_email'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
  } else {
    $stm_errors['car_from_my_garage_email'] = __('Your email address is invalid', 'motors-child') . '<br/>';
  }

  // Check phone.
  if (!empty($_POST['car_from_my_garage_phone']) && is_numeric($_POST['car_from_my_garage_phone'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $args['car_from_my_garage_phone'] = sanitize_text_field(wp_unslash($_POST['car_from_my_garage_phone'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
  } else {
    $stm_errors['car_from_my_garage_phone'] = __('Your phone is invalid', 'motors-child') . '<br/>';
  }

  $non_required_fields = array(
    'car_from_my_garage_comments' => __('Comments', 'motors-child'),
  );

  // Non required fields.
  foreach ($non_required_fields as $key => $field) {
    if (!empty($_POST[$key])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
      $args[$key] = sanitize_text_field($_POST[$key]); // phpcs:ignore WordPress.Security
    }
  }

  if (!empty($_POST) && !wp_verify_nonce($_POST['_wpnonce'], 'stm_trade_in_nonce')) {
    $stm_errors['nonce'] = __('Nonce is expired', 'motors') . '<br/>';
  }

  if (!empty($stm_errors)) {
    wp_send_json_error();
  }

  $select_car_from_my_garage_value = isset($_POST['select-car-from-my-garage-value']) && !empty($_POST['select-car-from-my-garage-value']) ? sanitize_text_field($_POST['select-car-from-my-garage-value']) : '';
  $car = get_post($select_car_from_my_garage_value);

  $id = isset($_POST['ID']) ? intval($_POST['ID']) : '';
  $advertiser_data = get_userdata(get_post_field('post_author', $id));
  $to = $advertiser_data->user_email;

  $first_name = isset($_POST['car_from_my_garage_first_name']) && !empty($_POST['car_from_my_garage_first_name']) ? sanitize_text_field($_POST['car_from_my_garage_first_name']) : '';
  $last_name = isset($_POST['car_from_my_garage_last_name']) && !empty($_POST['car_from_my_garage_last_name']) ? sanitize_text_field($_POST['car_from_my_garage_last_name']) : '';
  $email_address = isset($_POST['car_from_my_garage_email']) && !empty($_POST['car_from_my_garage_email']) ? sanitize_text_field($_POST['car_from_my_garage_email']) : '';
  $phone_number = isset($_POST['car_from_my_garage_phone']) && !empty($_POST['car_from_my_garage_phone']) ? sanitize_text_field($_POST['car_from_my_garage_phone']) : '';
  $comment = isset($_POST['car_from_my_garage_comments']) && !empty($_POST['car_from_my_garage_comments']) ? sanitize_text_field($_POST['car_from_my_garage_comments']) : '';

  $stm_blogname = wp_specialchars_decode(get_option('blogname'), ENT_QUOTES);

  $subject = 'Autó beszámítási kérelem';

  $message = 'Kedves Hirdető!<br /><br />';
  $message .= 'Az egyik érdeklődő szeretné felajánlani Önnek egy kedvező autócsere lehetőséget, amely magában foglalja a beszámítási lehetőséget is.<br /><br />';
  $message .= 'Részleteket itt talál az autó ajánlatáról: ' . $car->guid . '<br /><br />';
  $message .= 'Amennyiben érdekli az ajánlat, kérem, vegye fel vele az alábbi kapcsolatot, hogy további részleteket egyeztethessenek.<br /><br />';
  $message .= '<table>';
  $message .= '<tbody>';
  $message .= '<tr>';
  $message .= '<td>Vezetéknév:</td>';
  $message .= '<td>' . $last_name . '</td>';
  $message .= '</tr>';
  $message .= '<tr>';
  $message .= '<td>Keresztnév:</td>';
  $message .= '<td>' . $first_name . '</td>';
  $message .= '</tr>';
  $message .= '<tr>';
  $message .= '<td>E-mail cím:</td>';
  $message .= '<td>' . $email_address . '</td>';
  $message .= '</tr>';
  $message .= '<tr>';
  $message .= '<td>Telefonszám:</td>';
  $message .= '<td>' . $phone_number . '</td>';
  $message .= '</tr>';
  $message .= '<tr>';
  $message .= '<td>Megjegyzés:</td>';
  $message .= '<td>' . $comment . '</td>';
  $message .= '</tr>';
  $message .= '</tbody>';
  $message .= '</table>';
  $message .= '<br /><br />';
  $message .= 'Üdvözlettel:<br /><br />';
  $message .= $stm_blogname;

  $wp_email = 'wordpress@' . preg_replace('#^www\.#', '', strtolower(apply_filters('stm_get_global_server_val', 'SERVER_NAME')));
  $headers[] = 'Content-Type: text/html; charset=UTF-8';
  $headers[] = 'From: ' . $stm_blogname . ' <' . $wp_email . '>' . "\r\n";

  wp_mail($to, $subject, $message, $headers);

  wp_send_json_success();

  wp_die();
}

// Cannot be deactivated the stm_get_user_custom_fields function, so need to create this stmc_get_user_user_custom_fields
if (!function_exists('stmc_get_user_custom_fields')) {
  function stmc_get_user_custom_fields($user_id) {
    $response = array();

    if (empty($user_id)) {
      $user_current = wp_get_current_user();
      $user_id      = $user_current->ID;
    }

    $user_phone     = get_the_author_meta('stm_phone', $user_id);
    $has_whatsapp   = get_the_author_meta('stm_whatsapp_number', $user_id);
    $has_viber      = get_the_author_meta('stm_viber_number', $user_id);
    $user_mail      = get_the_author_meta('email', $user_id);
    $user_show_mail = get_the_author_meta('stm_show_email', $user_id);
    $user_name      = get_the_author_meta('first_name', $user_id);
    $user_last_name = get_the_author_meta('last_name', $user_id);
    $user_image     = get_the_author_meta('stm_user_avatar', $user_id);
    $socials        = array('facebook', 'instagram', 'youtube');
    $user_socials   = array();
    foreach ($socials as $social) {
      $user_soc = get_the_author_meta('stm_user_' . $social, $user_id);
      if (!empty($user_soc)) {
        $user_socials[$social] = $user_soc;
      }
    }

    $response['user_id']             = $user_id;
    $response['phone']               = $user_phone;
    $response['stm_whatsapp_number'] = $has_whatsapp;
    $response['stm_viber_number']    = $has_viber;
    $response['image']               = $user_image;
    $response['name']                = $user_name;
    $response['last_name']           = $user_last_name;
    $response['socials']             = $user_socials;
    $response['email']               = $user_mail;
    $response['show_mail']           = $user_show_mail;

    /*Dealer fields*/
    $logo                = get_the_author_meta('stm_dealer_logo', $user_id);
    $dealer_image        = get_the_author_meta('stm_dealer_image', $user_id);
    $license             = get_the_author_meta('stm_company_license', $user_id);
    $website             = get_the_author_meta('stm_website_url', $user_id);
    $location            = get_the_author_meta('stm_dealer_location', $user_id);
    $location_lat        = get_the_author_meta('stm_dealer_location_lat', $user_id);
    $location_lng        = get_the_author_meta('stm_dealer_location_lng', $user_id);
    $stm_company_name    = get_the_author_meta('stm_company_name', $user_id);
    $stm_company_license = get_the_author_meta('stm_company_license', $user_id);
    $stm_message_to_user = get_the_author_meta('stm_message_to_user', $user_id);
    $stm_sales_hours     = get_the_author_meta('stm_sales_hours', $user_id);
    $stm_seller_notes    = get_the_author_meta('stm_seller_notes', $user_id);
    $stm_payment_status  = get_the_author_meta('stm_payment_status', $user_id);
    $stm_show_name = get_the_author_meta('stm_show_name', $user_id);

    $response['logo']                = $logo;
    $response['dealer_image']        = $dealer_image;
    $response['license']             = $license;
    $response['website']             = $website;
    $response['location']            = $location;
    $response['location_lat']        = $location_lat;
    $response['location_lng']        = $location_lng;
    $response['stm_company_name']    = $stm_company_name;
    $response['stm_company_license'] = $stm_company_license;
    $response['stm_message_to_user'] = $stm_message_to_user;
    $response['stm_sales_hours']     = $stm_sales_hours;
    $response['stm_seller_notes']    = $stm_seller_notes;
    $response['stm_payment_status']  = $stm_payment_status;
    $response['stm_show_name'] = $stm_show_name;

    return $response;
  }
}

// Deactivate and replace stm_custom_register action with stmc_custom_register
if (!function_exists('stmc_custom_register')) {
  // registration from header dropdown or add listing page bottom
  function stmc_custom_register() {
    $response = array();
    $errors   = array();

    // if (empty($_POST['stm_nickname'])) {
    //   $errors['stm_nickname'] = true;
    // } else {
    //   $user_login = sanitize_text_field($_POST['stm_nickname']);
    // }
add_filter( 'stm_theme_enable_elementor', 'get_motors_theme_enable_elementor' );

function get_motors_theme_enable_elementor() {
    return true;
}

	  
    if (empty($_POST['stm_user_first_name'])) {
      $errors['stm_user_first_name'] = true;
    } else {
      $user_name = sanitize_text_field($_POST['stm_user_first_name']);
    }

    if (empty($_POST['stm_user_last_name'])) {
      $errors['stm_user_last_name'] = true;
    } else {
      $user_lastname = sanitize_text_field($_POST['stm_user_last_name']);
    }

    $recaptcha_enabled    = apply_filters('motors_vl_get_nuxy_mod', 0, 'enable_recaptcha');
    $recaptcha_secret_key = apply_filters('motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key');

    if ($recaptcha_enabled && isset($_POST['g-recaptcha-response']) && !stm_motors_check_recaptcha($recaptcha_secret_key, $_POST['g-recaptcha-response'])) {
      $errors['captcha']   = true;
      $response['message'] = esc_html__('Please, enter captcha', 'stm_vehicles_listing');
    }

    if (empty($_POST['stm_user_phone']) || strlen($_POST['stm_user_phone']) !== 12) {
      $errors['stm_user_phone'] = true;
    } else {
      $user_phone = sanitize_text_field($_POST['stm_user_phone']);
    }

    if (!is_email($_POST['stm_user_mail'])) {
      $errors['stm_user_mail'] = true;
    } else {
      $user_mail = sanitize_email($_POST['stm_user_mail']);
    }

    $part_of_email = explode('@', $user_mail);
    $user_login = $part_of_email[0];
    $check_username = username_exists($user_login);

    if (!empty($check_username)) {
      $suffix = 2;

      while (!empty($check_username)) {
        $alt_username = $user_login . '-' . $suffix;
        $check_username = username_exists($alt_username);
        $suffix++;
      }

      $user_login = $alt_username;
    }

    if (empty($_POST['stm_user_password'])) {
      $errors['stm_user_password'] = true;
    } else {
      $user_pass = $_POST['stm_user_password'];
    }

    if (!empty($_POST['redirect']) && 'disable' === $_POST['redirect']) {
      $redirect = false;
    } else {
      $redirect = true;
    }

    $demo = apply_filters('stm_site_demo_mode', false);

    if ($demo) {
      $errors['demo'] = true;
    }

    if (empty($errors)) {
      $user_data = array(
        'user_login' => $user_login,
        'user_pass'  => $user_pass,
        'first_name' => $user_name,
        'last_name'  => $user_lastname,
        'user_email' => $user_mail,
        'user_phone' => $user_phone,
      );

      if (!empty($_POST['register_as_dealer']) && 1 === (int) $_POST['register_as_dealer']) {
        $user_data['role'] = 'stm_dealer';
      }

      $is_user_phone = get_users(array('meta_key' => 'stm_phone', 'meta_value' => $user_data['user_phone']));

      if ($is_user_phone) {
        // $response['message'] = esc_html__('Sorry, this phone number is already in use.', 'motors-child');
        $response['message'] = 'Sajnáljuk, ez a telefonszám már használatban van.';

        wp_send_json($response);
      }

      $user_id = wp_insert_user($user_data);

      if (!is_wp_error($user_id) && apply_filters('motors_vl_get_nuxy_mod', false, 'enable_email_confirmation')) {
        $user_data['user_phone'] = $user_phone;

        stm_handle_premoderation($user_id, $user_data);

        $response['message'] = esc_html__('Please confirm your email', 'stm_vehicles_listing');

        wp_send_json($response);
      }

      if (!is_wp_error($user_id)) {
        update_user_meta($user_id, 'stm_phone', $user_phone);
        update_user_meta($user_id, 'stm_show_email', 'on');

        // number has whatsapp
        if (!empty($_POST['stm_whatsapp_number']) && 'on' === $_POST['stm_whatsapp_number']) {
          update_user_meta($user_id, 'stm_whatsapp_number', 'on');
        } else {
          update_user_meta($user_id, 'stm_whatsapp_number', '');
        }

        // number has viber
        if (!empty($_POST['stm_viber_number']) && 'on' === $_POST['stm_viber_number']) { //phpcs:ignore
          update_user_meta($user_id, 'stm_viber_number', 'on');
        } else {
          update_user_meta($user_id, 'stm_viber_number', '');
        }

        // When using caching plugins user sessions are not working properly
        // deleting user meta cache should solve this issue
        wp_cache_delete($user_id, 'user_meta');

        wp_set_current_user($user_id, $user_login);

        wp_set_auth_cookie($user_id);

        do_action('wp_login', $user_login, new WP_User($user_id));

        if ($redirect) {
          $response['message']      = esc_html__('Congratulations! You have been successfully registered. Redirecting to your account profile page.', 'stm_vehicles_listing');
          $response['redirect_url'] = get_author_posts_url($user_id);
        } else {
          ob_start();
          stm_add_a_car_user_info($user_login, $user_name, $user_lastname, $user_id);
          $restricted   = false;
          $restrictions = apply_filters(
            'stm_get_post_limits',
            array(
              'premoderation' => true,
              'posts_allowed' => 0,
              'posts'         => 0,
              'images'        => 0,
              'role'          => 'user',
            ),
            $user_id
          );

          $response['user_html'] = ob_get_clean();

          if (apply_filters('motors_vl_get_nuxy_mod', false, 'enable_plans') && apply_filters('stm_is_multiple_plans', false)) {
            $multi = new \MotorsVehiclesListing\Features\MultiplePlan();
            $multi::$currentUser = $user->ID;
            $multi->buildPlansMeta();
            $multi->disableExpiredListings();
            $plans = $multi::getPlans();

            if (!empty($plans['total_quota'])) {
              $restrictions['posts'] = intval($plans['total_quota']);
            }

            $response['plans_select']  = '<div class="user-plans-list" >';
            $response['plans_select'] .= '<select name="selectedPlan">';
            $response['plans_select'] .= '<option value="">' . esc_html__('Select Plan', 'stm_vehicles_listing') . '</option>';

            foreach ($plans['plans'] as $plan) {
              $disabled = '';

              if ($plan['used_quota'] === $plan['total_quota']) {
                $disabled = 'disabled';
              }

              $response['plans_select'] .= '<option value="' . esc_attr($plan['plan_id']) . '" ' . esc_attr($disabled) . '>';
              $response['plans_select'] .= sprintf(('%s %s / %s'), $plan['label'], $plan['used_quota'], $plan['total_quota']);
              $response['plans_select'] .= '</option>';
            }

            $response['plans_select'] .= '</select>';
            $response['plans_select'] .= '</div>';
          }

          if ($restrictions['posts'] < 1) {
            $restricted = true;
          }

          $response['restricted'] = $restricted;
        }

        // AUTH
        do_action('stm_register_new_user', $user_id);

        if ((int) get_option('users_can_register')) {
          $response['message'] = esc_html__('Congratulations! You have been successfully registered. Please, activate your account', 'stm_vehicles_listing');
        } else {
          wp_set_current_user($user_id, $user_login);

          wp_set_auth_cookie($user_id);

          do_action('wp_login', $user_login, new WP_User($user_id));

          if ($redirect) {
            $response['message']      = esc_html__('Congratulations! You have been successfully registered. Redirecting to your account profile page.', 'stm_vehicles_listing');
            $response['redirect_url'] = get_author_posts_url($user_id);
          } else {
            ob_start();
            stm_add_a_car_user_info($user_login, $user_name, $user_lastname, $user_id);
            $restricted   = false;
            $restrictions = apply_filters(
              'stm_get_post_limits',
              array(
                'premoderation' => true,
                'posts_allowed' => 0,
                'posts'         => 0,
                'images'        => 0,
                'role'          => 'user',
              ),
              $user_id
            );

            if ($restrictions['posts'] < 1 && apply_filters('motors_vl_get_nuxy_mod', false, 'dealer_pay_per_listing')) {
              $restricted = true;
            }

            $response['restricted'] = $restricted;
            $response['user_html']  = ob_get_clean();
          }
        }

        add_filter('wp_mail_content_type', 'stm_set_html_content_type_mail');

        /*Mail admin*/
        $to      = get_bloginfo('admin_email');
        $subject = apply_filters('get_generate_subject_view', '', 'new_user', array('user_login' => $user_login));
        $body    = apply_filters('get_generate_template_view', '', 'new_user', array('user_login' => $user_login));

        wp_mail($to, $subject, $body);

        /*Mail user*/
        $email_subject = apply_filters('get_generate_subject_view', '', 'welcome', array('user_login' => $user_login));
        $email_body    = apply_filters('get_generate_template_view', '', 'welcome', array('user_login' => $user_login));

        wp_mail($user_mail, $email_subject, $email_body);

        remove_filter('wp_mail_content_type', 'stm_set_html_content_type_mail');
      } else {
        $response['message'] = $user_id->get_error_message();
        $response['user']    = $user_id;
      }
    } else {

      if ($demo) {
        $response['message'] = esc_html__('Site is on demo mode', 'stm_vehicles_listing');
      } else {
        $response['message'] = esc_html__('Please fill required fields', 'stm_vehicles_listing');
      }
    }

    $response['errors'] = $errors;

    wp_send_json(apply_filters('stm_filter_custom_register', $response));
  }

  add_action('wp_ajax_stmc_custom_register', 'stmc_custom_register');
  add_action('wp_ajax_nopriv_stmc_custom_register', 'stmc_custom_register');
}

if (!function_exists('stmc_custom_login')) {
  // login from header dropdown or add listing page bottom
  function stmc_custom_login() {
    $errors = array();

    if (empty($_POST['stm_user_mail'])) {
      $errors['stm_user_mail'] = true;
    } else {
      $email = sanitize_email($_POST['stm_user_mail']);
    }

    if (empty($_POST['stm_user_password'])) {
      $errors['stm_user_password'] = true;
    } else {
      $password = $_POST['stm_user_password'];
    }

    if (isset($_POST['redirect_path'])) {
      $redirect_path = $_POST['redirect_path'];
    }

    $remember = false;

    if (!empty($_POST['stm_remember_me']) && 'on' === $_POST['stm_remember_me']) {
      $remember = true;
    }

    if (!empty($_POST['redirect']) && 'disable' === $_POST['redirect']) {
      $redirect = false;
    } else {
      $redirect = true;
    }

    // authenticate user
    $errors = apply_filters('stm_user_mail', $errors, $email);

    if (empty($errors)) {
      if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $user = get_user_by('email', $email);
      }
      // } else {
      //   $user = get_user_by('login', $username);
      // }

      if ($user) {
        $username = $user->data->user_login;
      }

      wp_clear_auth_cookie();

      $creds                  = array();
      $creds['user_login']    = $username;
      $creds['user_password'] = $password;
      $creds['remember']      = $remember;
      $secure_cookie          = is_ssl() ? true : false;

      $user = wp_signon($creds, $secure_cookie);

      if (is_wp_error($user)) {
        // $response['message'] = esc_html__('Wrong Email or password', 'motors-child');
        $response['message'] = 'Rossz e-mail cím vagy jelszó!';
      } else {
        // enable other functions to discover current user before next page reload
        wp_set_current_user($user->ID);

        if (function_exists('stm_force_favourites')) {
          stm_force_favourites($user->ID);
        }

        if ($redirect) {
          $response['message'] = esc_html__('Successfully logged in. Redirecting...', 'stm_vehicles_listing');

          $wpml_url = (!empty($redirect_path)) ? $redirect_path : get_author_posts_url($user->ID);

          if (class_exists('SitePress') && isset($_POST['current_lang'])) {
            $wpml_url = apply_filters('wpml_permalink', $wpml_url, $_POST['current_lang'], true);
          }

          $response['redirect_url'] = $wpml_url;
        } else {
          ob_start();

          stm_add_a_car_user_info('', '', '', $user->ID);

          $restricted            = false;
          $restrictions          = apply_filters(
            'stm_get_post_limits',
            array(
              'premoderation' => true,
              'posts_allowed' => 0,
              'posts'         => 0,
              'images'        => 0,
              'role'          => 'user',
            ),
            $user->ID
          );

          $response['user_html'] = ob_get_clean();

          // if logged in from add car page, fetch user's available plans
          $logged_in_from_add_car = false;

          if (isset($_POST['fetch_plans']) && 'true' === $_POST['fetch_plans']) {
            $logged_in_from_add_car = true;
          }

          if (apply_filters('motors_vl_get_nuxy_mod', false, 'enable_plans') && apply_filters('stm_is_multiple_plans', false) && $logged_in_from_add_car) {
            $multi = new \MotorsVehiclesListing\Features\MultiplePlan();
            $multi::$currentUser = $user->ID;
            $multi->buildPlansMeta();
            $multi->disableExpiredListings();
            $plans = $multi::getPlans();

            if (!empty($plans['total_quota'])) {
              $restrictions['posts'] = intval($plans['total_quota']);
            }

            $response['plans_select']  = '<div class="user-plans-list" >';
            $response['plans_select'] .= '<select name="selectedPlan">';
            $response['plans_select'] .= '<option value="">' . esc_html__('Select Plan', 'stm_vehicles_listing') . '</option>';

            foreach ($plans['plans'] as $plan) {
              $disabled = '';

              if ($plan['plan_id'] === 'free') {
                $plan['label'] = 'Ingyenes';
              }

              if ($plan['used_quota'] === $plan['total_quota']) {
                $disabled = 'disabled';
              }

              $response['plans_select'] .= '<option value="' . esc_attr($plan['plan_id']) . '" ' . esc_attr($disabled) . '>';
              $response['plans_select'] .= sprintf(('%s %s / %s'), $plan['label'], $plan['used_quota'], $plan['total_quota']);
              $response['plans_select'] .= '</option>';
            }

            $response['plans_select'] .= '</select>';
            $response['plans_select'] .= '</div>';
          }

          if ($restrictions['posts'] < 1) {
            $restricted = true;
          }

          $response['restricted'] = $restricted;
        }
      }
    } else {
      $response['message'] = esc_html__('Please fill required fields', 'stm_vehicles_listing');
    }

    $response['errors'] = $errors;

    wp_send_json(apply_filters('stm_filter_custom_login', $response));
  }

  add_action('wp_ajax_stmc_custom_login', 'stmc_custom_login');
  add_action('wp_ajax_nopriv_stmc_custom_login', 'stmc_custom_login');
}

// Deactivate and replace stm_listings_ajax_save_user_data action with stmc_listings_ajax_user_data
if (!function_exists('stmc_listings_ajax_save_user_data')) {
  function stmc_listings_ajax_save_user_data() {
    $response = array();
    $errors = array();

    if (!is_user_logged_in()) {
      die('You are not logged in');
    }

    $got_error_validation = false;
    // $response['message'] = esc_html__('Settings saved.', 'motors-child');
    $response['message'] = 'Beállítások mentve.';
    $response['success'] = true;

    $user_current = wp_get_current_user();
    $user_id      = $user_current->ID;
    $user         = stm_get_user_custom_fields($user_id);

    /* Get current editing values */
    $user_mail = apply_filters('stm_listings_input', $user['email'], 'stm_email');
    $user_mail = sanitize_email($user_mail);

    /* Socials */
    $socs    = array('facebook', 'instagram', 'youtube');
    $socials = array();

    if (empty($_POST['stm_first_name'])) {
      $errors['stm_first_name'] = true;
    }

    if (empty($_POST['stm_last_name'])) {
      $errors['stm_last_name'] = true;
    }

    if (empty($_POST['stm_phone']) || strlen($_POST['stm_phone']) !== 12) {
      $errors['stm_phone'] = true;
    } else {
      $phone = sanitize_text_field($_POST['stm_phone']);
    }

    if (empty($user['socials'])) {
      $user['socials'] = array();
    }

    foreach ($socs as $soc) {
      if (empty($user['socials'][$soc])) {
        $user['socials'][$soc] = '';
      }

      $socials[$soc] = apply_filters('stm_listings_input', $user['socials'][$soc], 'stm_user_' . $soc);
    }

    $password_check = false;

    if (empty(get_user_meta($user_id, 'wsl_current_provider', true))) {
      if (!empty($_POST['stm_confirm_password'])) {
        $password_check = wp_check_password($_POST['stm_confirm_password'], $user_current->data->user_pass, $user_id);
      }

      if (!$password_check && !empty($_POST['stm_confirm_password'])) {
        $got_error_validation = true;
        $response['message'] = esc_html__('Confirmation password is wrong', 'stm_vehicles_listing');
      }
    } else {
      $password_check = true;
    }

    $demo = stm_is_site_demo_mode();

    if (empty($errors)) {
      $is_current_user_by_phone = get_user_meta($user_id, 'stm_phone', true);
      $is_user_phone = get_users(array('meta_key' => 'stm_phone', 'meta_value' => $phone));

      if ($phone !== $is_current_user_by_phone && $is_user_phone) {
        // $response['message'] = esc_html__('Sorry, this phone number is already in use.', 'motors-child');
        $response['message'] = 'Sajnáljuk, ez a telefonszám már használatban van.';
        $response['success'] = false;

        wp_send_json($response);
      }

      if ($password_check && !$demo) {
        // Editing/adding user filled fields
        /* Image changing */
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF');
        if (!empty($_FILES['stm-avatar'])) {
          $file = $_FILES['stm-avatar'];

          if (is_array($file) && !empty($file['name'])) {
            $ext = pathinfo($file['name']);
            $ext = $ext['extension'];

            if (in_array($ext, $allowed, true)) {

              $upload_dir  = wp_upload_dir();
              $upload_url  = $upload_dir['url'];
              $upload_path = $upload_dir['path'];

              /*Upload full image*/
              if (!function_exists('wp_handle_upload')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
              }

              $original_file = wp_handle_upload($file, array('test_form' => false));

              if (!is_wp_error($original_file)) {
                $image_user = $original_file['file'];

                /*Crop image to square from full image*/
                $image_cropped = image_make_intermediate_size($image_user, 160, 160, true);

                /*Delete full image*/
                if (file_exists($image_user)) {
                  unlink($image_user);
                }

                if (!$image_cropped) {
                  $got_error_validation = true;
                  $response['message'] = esc_html__('Error, please try again', 'stm_vehicles_listing');
                } else {
                  /*Get path and url of cropped image*/
                  $user_new_image_url  = $upload_url . '/' . $image_cropped['file'];
                  $user_new_image_path = $upload_path . '/' . $image_cropped['file'];

                  /*Delete from site old avatar*/
                  $user_old_avatar = get_the_author_meta('stm_user_avatar_path', $user_id);

                  if (!empty($user_old_avatar) && $user_new_image_path !== $user_old_avatar && file_exists($user_old_avatar)) {
                    /*Check if prev avatar exists in another users except current user*/
                    $args     = array(
                      'meta_key'     => 'stm_user_avatar_path',
                      'meta_value'   => $user_old_avatar,
                      'meta_compare' => '=',
                      'exclude'      => array($user_id),
                    );

                    $users_db = get_users($args);

                    if (empty($users_db)) {
                      unlink($user_old_avatar);
                    }
                  }

                  /*Set new image tmp*/
                  $user['image'] = $user_new_image_url;

                  /*Update user meta path and url image*/
                  update_user_meta($user_id, 'stm_user_avatar', $user_new_image_url);
                  update_user_meta($user_id, 'stm_user_avatar_path', $user_new_image_path);

                  $response               = array();
                  $response['new_avatar'] = $user_new_image_url;
                }
              }
            } else {
              $got_error_validation = true;
              $response['message'] = esc_html__('Please load image with right extension (jpg, jpeg, png and gif)', 'stm_vehicles_listing');
            }
          }
        }

        /* Check if delete */
        if (empty($_FILES['stm-avatar']['name'])) {
          if (!empty($_POST['stm_remove_img']) && 'delete' === $_POST['stm_remove_img']) {
            $user_old_avatar = get_the_author_meta('stm_user_avatar_path', $user_id);
            /* Check if prev avatar exists in another users except current user */
            $args = array(
              'meta_key'     => 'stm_user_avatar_path',
              'meta_value'   => $user_old_avatar,
              'meta_compare' => '=',
              'exclude'      => array($user_id),
            );

            $users_db = get_users($args);

            if (empty($users_db)) {
              unlink($user_old_avatar);
            }

            update_user_meta($user_id, 'stm_user_avatar', '');
            update_user_meta($user_id, 'stm_user_avatar_path', '');

            $response['new_avatar'] = '';
          }
        }

        /* Change email */
        $new_user_data = array(
          'ID'         => $user_id,
          'user_email' => $user_mail,
        );

        /* Change email visiblity */
        if (!empty($_POST['stm_show_mail']) && 'on' === $_POST['stm_show_mail']) { //phpcs:ignore
          update_user_meta($user_id, 'stm_show_email', 'on');
        } else {
          update_user_meta($user_id, 'stm_show_email', '');
        }

        // number has whatsapp
        if (!empty($_POST['stm_whatsapp_number']) && 'on' === $_POST['stm_whatsapp_number']) { //phpcs:ignore
          update_user_meta($user_id, 'stm_whatsapp_number', 'on');
        } else {
          update_user_meta($user_id, 'stm_whatsapp_number', '');
        }

        // number has viber
        if (!empty($_POST['stm_viber_number']) && 'on' === $_POST['stm_viber_number']) { //phpcs:ignore
          update_user_meta($user_id, 'stm_viber_number', 'on');
        } else {
          update_user_meta($user_id, 'stm_viber_number', '');
        }

        if (!empty($_POST['stm_new_password']) && !empty($_POST['stm_new_password_confirm'])) {
          if ($_POST['stm_new_password_confirm'] === $_POST['stm_new_password']) {
            $new_user_data['user_pass'] = $_POST['stm_new_password'];
          } else {
            $got_error_validation = true;
            $response['message'] = esc_html__('New password not saved, because of wrong confirmation.', 'stm_vehicles_listing');
          }
        }

        $user_error = wp_update_user($new_user_data);

        if (is_wp_error($user_error)) {
          $got_error_validation = true;
          $response['message'] = $user_error->get_error_message();
        }

        /* Change fields with secondary privilegy */
        /* POST key => user_meta_key */
        $changed_info = array(
          'stm_first_name'    => 'first_name',
          'stm_last_name'     => 'last_name',
          'stm_phone'         => 'stm_phone',
          'stm_user_facebook' => 'stm_user_facebook',
          'stm_user_instagram' => 'stm_user_instagram',
          'stm_user_youtube'  => 'stm_user_youtube',
        );

        $changed_info_empty = array(
          'stm_first_name'    => 'first_name',
          'stm_last_name'     => 'last_name',
          'stm_phone'         => 'stm_phone',
          'stm_user_facebook' => 'stm_user_facebook',
          'stm_user_instagram' => 'stm_user_instagram',
          'stm_user_youtube'  => 'stm_user_youtube',
        );

        foreach ($changed_info as $change_to_key => $change_info) {
          if (!empty($_POST[$change_to_key]) || $changed_info_empty[$change_to_key]) {
            $escaped_value = sanitize_text_field($_POST[$change_to_key]);

            update_user_meta($user_id, $change_info, $escaped_value);
          }
        }
      } else {
        if ($demo) {
          $response['message'] = esc_html__('Site is on demo mode', 'stm_vehicles_listing');
          $got_error_validation = true;
        }
      }

      $response['error'] = $got_error_validation;
    } else {
      if ($demo) {
        $response['message'] = esc_html__('Site is on demo mode', 'stm_vehicles_listing');
      } else {
        $response['message'] = esc_html__('Please fill required fields', 'stm_vehicles_listing');
      }

      $response['success'] = false;
    }

    $response['errors'] = $errors;

    wp_send_json($response);
  }

  add_action('wp_ajax_stmc_listings_ajax_save_user_data', 'stmc_listings_ajax_save_user_data');
  add_action('wp_ajax_nopriv_stmc_listings_ajax_save_user_data', 'stmc_listings_ajax_save_user_data');
}

if (!function_exists('stmc_get_category_by_slug_all')) {
  function stmc_get_category_by_slug_all($result, $slug = false, $is_add_car = false, $show_count = false) {
    $$result = null;

    if (!empty($slug)) {
      $terms_args = array(
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => (!$is_add_car) ? true : false,
        'fields'     => 'all',
        'pad_counts' => apply_filters('stm_get_term_pad_counts', true),
      );

      $terms = get_terms($slug, $terms_args);

      if (!is_wp_error($terms)) {
        $result = apply_filters('motors_get_category_by_slug_all', $terms, $slug, $is_add_car, $show_count);
      }
    }

    return $result;
  }

  add_filter('stmc_get_category_by_slug_all', 'stmc_get_category_by_slug_all', 10, 4);
}

if (!function_exists('stmc_listings_register_manager')) {
  function stmc_listings_register_manager($butterbean, $post_type) {
    $listings = apply_filters('stm_listings_post_type', 'listings');

    // Register managers, sections, controls, and settings here.
    if ($post_type !== $listings) {
      return;
    }

    $butterbean->register_manager(
      'stm_car_manager',
      array(
        'label'     => esc_html__('Listing manager', 'stm_vehicles_listing'),
        'post_type' => $listings,
        'context'   => 'normal',
        'priority'  => 'high',
      )
    );

    $manager = $butterbean->get_manager('stm_car_manager');

    /*Register sections*/
    $manager->register_section(
      'stm_options',
      array(
        'label' => esc_html__('Details', 'stm_vehicles_listing'),
        'icon'  => 'fas fa-list-ul',
      )
    );

    $manager->register_section(
      'stm_features',
      array(
        'label' => esc_html__('Options', 'stm_vehicles_listing'),
        'icon'  => 'fa fa-dashboard',
      )
    );

    $manager->register_section(
      'stm_additional_features',
      array(
        'label' => esc_html__('Features', 'stm_vehicles_listing'),
        'icon'  => 'fa-regular fa-square-check',
      )
    );

    $manager->register_section(
      'stm_price',
      array(
        'label' => esc_html__('Prices', 'stm_vehicles_listing'),
        'icon'  => 'fa fa-dollar',
      )
    );

    $manager->register_section(
      'special_offers',
      array(
        'label' => esc_html__('Specials', 'stm_vehicles_listing'),
        'icon'  => 'fa fa-bookmark',
      )
    );

    $manager->register_section(
      'stm_media',
      array(
        'label' => esc_html__('Images', 'stm_vehicles_listing'),
        'icon'  => 'fa fa-image',
      )
    );

    $manager->register_section(
      'stm_video',
      array(
        'label' => esc_html__('Videos', 'stm_vehicles_listing'),
        'icon'  => 'fa fa-video-camera',
      )
    );

    $manager->register_section(
      'stm_document',
      array(
        'label' => esc_html__('Documents', 'motors-child'),
        'icon' => 'fa-regular fa-file-lines',
      ),
    );

    $manager->register_section(
      'motors_listing_info',
      array(
        'label' => esc_html__('Specifications', 'stm_vehicles_listing'),
        'icon'  => 'fa fa-th-list',
      )
    );

    $manager->register_section(
      'stm_for_car_replacement_1',
      array(
        'label' => esc_html__('Car replacement 1', 'motors-child'),
        'icon' => 'fa-solid fa-right-left',
      )
    );

    $manager->register_section(
      'stm_for_car_replacement_2',
      array(
        'label' => esc_html__('Car replacement 2', 'motors-child'),
        'icon' => 'fa-solid fa-right-left',
      )
    );

    $manager->register_section(
      'stm_for_car_replacement_3',
      array(
        'label' => esc_html__('Car replacement 3', 'motors-child'),
        'icon' => 'fa-solid fa-right-left',
      )
    );

    $manager->register_section(
      'stm_for_car_replacement_4',
      array(
        'label' => esc_html__('Car replacement 4', 'motors-child'),
        'icon' => 'fa-solid fa-right-left',
      )
    );

    $manager->register_section(
      'stm_for_car_replacement_5',
      array(
        'label' => esc_html__('Car replacement 5', 'motors-child'),
        'icon' => 'fa-solid fa-right-left',
      )
    );

    /**
     * Register settings from selected demo
     */
    do_action('listing_settings_register_section', $manager);

    /*Registering controls*/

    /*Special Cars*/

    $manager->register_control(
      'special_car',
      array(
        'type'        => 'checkbox',
        'section'     => 'special_offers',
        'value'       => 'on',
        'label'       => esc_html__('Special offer', 'stm_vehicles_listing'),
        'preview'     => 'special',
        'description' => esc_html__('Show this item in \'special offers carousel\' module and Featured Listing', 'stm_vehicles_listing'),
        'attr'        => array('class' => 'widefat'),
      )
    );

    $manager->register_control(
      'badge_text',
      array(
        'type'    => 'text',
        'section' => 'special_offers',
        'preview' => 'special_label',
        'label'   => esc_html__('Enable badge', 'stm_vehicles_listing'),
        'attr'    => array(
          'data-dep'    => 'special_car',
          'data-value'  => 'true',
          'placeholder' => esc_html__('Enter badge text', 'stm_vehicles_listing'),
          'class'       => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'badge_bg_color',
      array(
        'type'    => 'color',
        'section' => 'special_offers',
        'label'   => esc_html__('Badge background color', 'stm_vehicles_listing'),
      )
    );

    do_action('special_tab_options', $manager);

    /*Media*/
    $manager->register_control(
      'gallery',
      array(
        'type'        => 'gallery',
        'section'     => 'stm_media',
        'label'       => 'Image Gallery',
        'description' => esc_html__('Create photo gallery for listing item here', 'stm_vehicles_listing'),
        'size'        => 'stm-img-398-x-2',
      )
    );

    /*Video*/
    $manager->register_control(
      'video_preview',
      array(
        'type'        => 'image',
        'section'     => 'stm_video',
        'label'       => 'Video Preview',
        'description' => esc_html__('Image for video preview. Please note that video will start playing in a pop-up window.', 'stm_vehicles_listing'),
        'size'        => 'stm-img-398-x-2',
      )
    );

    $manager->register_control(
      'gallery_video',
      array(
        'type'    => 'text',
        'section' => 'stm_video',
        'label'   => esc_html__('Gallery Video (Embed video URL)', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'gallery_videos',
      array(
        'type'    => 'repeater',
        'section' => 'stm_video',
        'label'   => esc_html__('Additional videos (Embed video URL)', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'gallery_videos_posters',
      array(
        'type'        => 'gallery',
        'section'     => 'stm_video',
        'label'       => 'Additional video posters',
        'description' => esc_html__('Used in STM Boat Videos module', 'stm_vehicles_listing'),
        'size'        => 'stm-img-398-x-2',
      )
    );

    /*Additional features*/
    $manager->register_control(
      'additional_features',
      array(
        'type'    => (!empty(apply_filters('motors_vl_get_nuxy_mod', array(), 'fs_user_features'))) ? 'grouped_checkboxes' : 'checkbox_repeater',
        'section' => 'stm_additional_features',
        'label'   => esc_html__('Additional features', 'stm_vehicles_listing'),
        'preview' => 'features',
      )
    );

    /*Price*/
    $manager->register_control(
      'price',
      array(
        'type'    => 'text',
        'section' => 'stm_price',
        'label'   => esc_html__('Price', 'stm_vehicles_listing') . ' (' . apply_filters('stm_get_price_currency', '') . ')',
        'preview' => 'price_msrp',
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'sale_price',
      array(
        'type'    => 'number',
        'section' => 'stm_price',
        'preview' => 'price',
        'label'   => esc_html__('Sale Price', 'stm_vehicles_listing') . ' (' . apply_filters('stm_get_price_currency', '') . ')',
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'currency',
      array(
        'type' => 'select',
        'section' => 'stm_price',
        'label'   => esc_html__('Currency', 'stm_vehicles_listing'),
        'description' => 'Idegen pénznem esetén automatikusan átkonvertálja a megadott árat a hirdetésben, ennek ellenére hagyd üresen.',
        // 'description' => esc_html__('In the case of a foreign currency, the given price in the advertisement will be automatically converted, nevertheless, please leave it empty.', 'stm_vehicles_listing'),
        'choices' => stmc_listings_get_currency_list(),
        'attr'    => array(
          'class' => 'widefat',
        ),
      ),
    );

    /**
     * Register price controls from selected demo
     */
    do_action('listing_price_register_control', $manager);

    $manager->register_control(
      'stm_genuine_price',
      array(
        'type'    => 'hidden',
        'section' => 'stm_price',
        'preview' => 'price',
        'label'   => esc_html__('Genuine Price', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'regular_price_label',
      array(
        'type'    => 'text',
        'section' => 'stm_price',
        'label'   => esc_html__('Regular price label', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'regular_price_description',
      array(
        'type'    => 'text',
        'section' => 'stm_price',
        'label'   => esc_html__('Regular price description', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'special_price_label',
      array(
        'type'    => 'text',
        'section' => 'stm_price',
        'label'   => esc_html__('Special price label', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'instant_savings_label',
      array(
        'type'    => 'text',
        'section' => 'stm_price',
        'label'   => esc_html__('Instant savings label', 'stm_vehicles_listing'),
        'preview' => 'price_instant',
        'attr'    => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'car_price_form_label',
      array(
        'type'        => 'text',
        'section'     => 'stm_price',
        'label'       => esc_html__('Custom label', 'stm_vehicles_listing'),
        'preview'     => 'price_request',
        'description' => esc_html__('This text will appear instead of price', 'stm_vehicles_listing'),
        'attr'        => array(
          'class' => 'widefat',
        ),
      )
    );

    $manager->register_control(
      'car_price_form',
      array(
        'type'        => 'checkbox',
        'section'     => 'stm_price',
        'value'       => 'on',
        'label'       => esc_html__('Listing price form', 'stm_vehicles_listing'),
        'description' => esc_html__('Enable/Disable \'Request a price\' form', 'stm_vehicles_listing'),
        'attr'        => array('class' => 'widefat'),
      )
    );

    do_action('add_pro_butterbean_fields', $manager);

    if (apply_filters('motors_vl_get_nuxy_mod', false, 'enable_woo_online')) {
      $manager->register_control(
        'car_mark_woo_online',
        array(
          'type'        => 'checkbox',
          'section'     => 'stm_price',
          'value'       => 'on',
          'label'       => esc_html__('Sell a car Online', 'stm_vehicles_listing'),
          'description' => esc_html__('Enable/Disable Sell a car Online', 'stm_vehicles_listing'),
          'attr'        => array(
            'data-dep'   => 'car_mark_as_sold',
            'data-value' => 'false',
            'class'      => 'widefat',
          ),
        )
      );

      $manager->register_control(
        'stm_car_stock',
        array(
          'type'    => 'number',
          'section' => 'stm_price',
          'value'   => '1',
          'label'   => esc_html__('Car Stock', 'stm_vehicles_listing'),
          'attr'    => array(
            'data-dep'    => 'car_mark_woo_online',
            'data-value'  => 'true',
            'placeholder' => esc_html__('Enter amount in stock', 'stm_vehicles_listing'),
            'class'       => 'widefat',
          ),
        )
      );
    }

    /*Options*/
    $manager->register_control(
      'automanager_id',
      array(
        'type'    => 'hidden',
        'section' => 'stm_options',
        'label'   => esc_html__('Listing ID', 'stm_vehicles_listing'),
        'attr'    => array('class' => 'widefat'),
      )
    );

    /**
     * Register stock/serial number controls from selected demo
     */
    do_action('listing_stock_number_register_control', $manager);

    $manager->register_control(
      'stm_car_location',
      array(
        'type'    => 'location',
        'section' => 'stm_options',
        'label'   => esc_html__('Listing location', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
          'id'    => 'stm_car_location',
        ),
      )
    );

    $manager->register_control(
      'stm_lat_car_admin',
      array(
        'type'    => 'text',
        'section' => 'stm_options',
        'label'   => esc_html__('Latitude', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
          'id'    => 'stm_lat_car_admin',
        ),
      )
    );

    $manager->register_control(
      'stm_lng_car_admin',
      array(
        'type'    => 'text',
        'section' => 'stm_options',
        'label'   => esc_html__('Longitude', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
          'id'    => 'stm_lng_car_admin',
        ),
      )
    );

    $manager->register_control(
      'stm_location_address',
      array(
        'type'    => 'hidden',
        'section' => 'stm_options',
        'label'   => esc_html__('Address Components', 'stm_vehicles_listing'),
        'attr'    => array(
          'class' => 'widefat',
          'id'    => 'stm_location_address',
        ),
      )
    );

    do_action('add_classified_fields', $manager);

    do_action('listing_settings_register_controls', $manager);

    $manager->register_control(
      'registration_date',
      array(
        'type'    => 'datepicker',
        'section' => 'stm_options',
        'label'   => esc_html__('Vehicle Production Date', 'stm_vehicles_listing'),
        'preview' => 'regist',
        'attr'    => array('class' => 'widefat'),
      )
    );

    $manager->register_control(
      'history',
      array(
        'type'    => 'text',
        'section' => 'stm_options',
        'label'   => esc_html__('Certificate name', 'stm_vehicles_listing'),
        'attr'    => array('class' => 'widefat'),
        'preview' => 'history-txt',
      )
    );

    $manager->register_control(
      'history_link',
      array(
        'type'    => 'text',
        'section' => 'stm_options',
        'label'   => esc_html__('Certificate 1 Link', 'stm_vehicles_listing'),
        'attr'    => array('class' => 'widefat'),
      )
    );

    $manager->register_control(
      'certified_logo_1',
      array(
        'type'    => 'image',
        'section' => 'stm_options',
        'label'   => esc_html__('Certified 1 Logo', 'stm_vehicles_listing'),
        'size'    => 'thumbnail',
        'preview' => 'CERT1',
      )
    );

    $manager->register_control(
      'certified_logo_2_link',
      array(
        'type'    => 'text',
        'section' => 'stm_options',
        'label'   => esc_html__('Certificate 2 Link', 'stm_vehicles_listing'),
        'attr'    => array('class' => 'widefat'),
      )
    );

    $manager->register_control(
      'certified_logo_2',
      array(
        'type'    => 'image',
        'section' => 'stm_options',
        'label'   => esc_html__('Certified 2 Logo', 'stm_vehicles_listing'),
        'size'    => 'thumbnail',
        'preview' => 'CERT2',
      )
    );

    $manager->register_control(
      'car_brochure',
      array(
        'type'    => 'file',
        'section' => 'stm_options',
        'label'   => esc_html__('Brochure (.pdf)', 'stm_vehicles_listing'),
        'preview' => 'pdf',
        'attr'    => array(
          'class'     => 'widefat',
          'data-type' => 'application/pdf',
        ),
      )
    );

    $manager->register_control(
      'stm_car_user',
      array(
        'type'    => 'select',
        'section' => 'stm_options',
        'label'   => __('Created by', 'stm_vehicles_listing'),
        'choices' => stm_listings_get_user_list(),
        'attr'    => array('class' => 'widefat'),
      )
    );

    $manager->register_control(
      'stm_car_views',
      array(
        'type'        => 'text',
        'section'     => 'stm_options',
        'label'       => esc_html__('Amount of Car Views', 'stm_vehicles_listing'),
        'description' => __('Visible for item author', 'stm_vehicles_listing'),
        'attr'        => array(
          'class'    => 'widefat',
          'readonly' => 'readonly',
          'reset'    => 'all',
        ),
      )
    );

    $manager->register_control(
      'stm_phone_reveals',
      array(
        'type'        => 'text',
        'section'     => 'stm_options',
        'label'       => esc_html__('Amount of Phone Views', 'stm_vehicles_listing'),
        'description' => __('Visible for item author', 'stm_vehicles_listing'),
        'attr'        => array(
          'class'    => 'widefat',
          'readonly' => 'readonly',
          'reset'    => 'all',
        ),
      )
    );

    do_action('listing_settings_register_controls_end', $manager);

    /*Registering Setting*/

    /*Special Cars*/

    $manager->register_setting(
      'special_car',
      array(
        'sanitize_callback' => 'stm_listings_validate_checkbox',
      )
    );

    $manager->register_setting(
      'special_text',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'special_image',
      array('sanitize_callback' => 'stm_listings_validate_image')
    );

    $manager->register_setting(
      'badge_text',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'badge_bg_color',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    /*Media*/

    $manager->register_setting(
      'gallery',
      array('sanitize_callback' => 'stm_listings_validate_gallery')
    );

    /*Video*/
    $manager->register_setting(
      'video_preview',
      array('sanitize_callback' => 'stm_listings_validate_image')
    );

    $manager->register_setting(
      'gallery_video',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'gallery_videos',
      array('sanitize_callback' => 'stm_listings_validate_repeater_videos')
    );

    $manager->register_setting(
      'gallery_videos_posters',
      array('sanitize_callback' => 'stm_gallery_videos_posters')
    );

    /*Price*/
    $manager->register_setting(
      'price',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'sale_price',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'currency',
      array(
        'sanitize_callback' => 'sanitize_key',
      ),
    );

    $manager->register_setting(
      'stm_genuine_price',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'regular_price_label',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'regular_price_description',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'special_price_label',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'instant_savings_label',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'car_price_form',
      array(
        'sanitize_callback' => 'stm_listings_validate_checkbox',
      )
    );

    $manager->register_setting(
      'car_mark_woo_online',
      array(
        'sanitize_callback' => 'stm_listings_validate_checkbox',
      )
    );

    $manager->register_setting(
      'stm_car_stock',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'car_mark_as_sold',
      array(
        'sanitize_callback' => 'stm_listings_validate_checkbox',
      )
    );

    $manager->register_setting(
      'car_price_form_label',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    /*Options*/
    $manager->register_setting(
      'automanager_id',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'stm_car_user',
      array('sanitize_callback' => 'sanitize_key')
    );

    $manager->register_setting(
      'stm_car_views',
      array('sanitize_callback' => 'sanitize_key')
    );

    $manager->register_setting(
      'stm_phone_reveals',
      array('sanitize_callback' => 'sanitize_key')
    );

    $manager->register_setting(
      'stock_number',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'serial_number',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'registration_number',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'stm_car_location',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'stm_lat_car_admin',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'stm_lng_car_admin',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'stm_location_address',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'vin_number',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'city_mpg',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'highway_mpg',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'home_charge_time',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'fast_charge_time',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'registration_date',
      array('sanitize_callback' => 'wp_filter_nohtml_kses')
    );

    $manager->register_setting(
      'history',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'history_link',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'certified_logo_1',
      array('sanitize_callback' => 'stm_listings_validate_image')
    );

    $manager->register_setting(
      'certified_logo_2_link',
      array(
        'sanitize_callback' => 'wp_filter_nohtml_kses',
      )
    );

    $manager->register_setting(
      'certified_logo_2',
      array('sanitize_callback' => 'stm_listings_validate_image')
    );

    $manager->register_setting(
      'car_brochure',
      array('sanitize_callback' => 'stm_listings_validate_image')
    );

    $manager->register_setting(
      'additional_features',
      array('sanitize_callback' => 'stm_listings_validate_repeater')
    );

    $manager->register_setting(
      'listing_specifications',
      array('sanitize_callback' => 'stm_listings_validate_repeater_specifications')
    );

    /*Features*/
    $options = get_option('stm_vehicle_listing_options');

    if (!empty($options)) {
      $args = array(
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => false,
        'fields'     => 'all',
        'pad_counts' => false,
      );

      /*Add multiselects*/
      foreach ($options as $key => $option) {
        if ('price' === $option['slug'] || (stm_is_multilisting() && isset($option['listing_price_field']) && true === $option['listing_price_field'])) {
          continue;
        }

        $terms = get_terms($option['slug'], $args);

        $single_term = array(
          '' => 'None',
        );

        foreach ($terms as $tax_key => $taxonomy) {
          if (! empty($taxonomy)) {
            $single_term[$taxonomy->slug] = $taxonomy->name;
          }
        }

        if (empty($option['numeric'])) {
          $parent = array_key_exists('listing_taxonomy_parent', $option) ? $option['listing_taxonomy_parent'] : '';
          $manager->register_control(
            $option['slug'],
            array(
              // 'type'    => 'multiselect',
              'type'    => 'select',
              'section' => 'stm_features',
              // 'label'   => $option['plural_name'],
              'label'   => $option['single_name'],
              'choices' => $single_term,
              'attr'    => array('data-parent' => $parent),
            )
          );

          $manager->register_setting(
            $option['slug'],
            array(
              'sanitize_callback' => 'stm_listings_multiselect',
            )
          );
        } else { /*Add number fields*/
          $manager->register_control(
            $option['slug'],
            array(
              'type'    => 'text',
              'section' => 'stm_features',
              'label'   => $option['single_name'],
              'attr'    => array('class' => 'widefat'),
            )
          );

          $manager->register_setting(
            $option['slug'],
            array(
              'sanitize_callback' => 'wp_filter_nohtml_kses',
            )
          );
        }
      }
    }

    /**************************************************/

    /* Document */
    $manager->register_control(
      'document',
      array(
        'type'        => 'gallery',
        'section'     => 'stm_document',
        'label'       => 'Document gallery',
        'description' => esc_html__('Create document gallery for listing item here', 'motors-child'),
        'size'        => 'stm-img-398-x-2',
      )
    );

    $manager->register_setting(
      'document',
      array('sanitize_callback' => 'stm_listings_validate_gallery')
    );

    /* Car replacement */
    $car_replacement_options = array(
      array(
        'single_name' => __('Make', 'motors-child'),
        'plural_name' => __('Makes', 'motors-child'),
        'slug' => 'make',
        'numeric' => '',
        'required_filed' => '',
        'listing_taxonomy_parent' => '',
      ),
      array(
        'single_name' => __('Model', 'motors-child'),
        'plural_name' => __('Models', 'motors-child'),
        'slug' => 'serie',
        'numeric' => '',
        'required_filed' => 1,
        'listing_taxonomy_parent' => 'make',
      ),
      array(
        'single_name' => __('Body', 'motors-child'),
        'plural_name' => __('Bodies', 'motors-child'),
        'slug' => 'body',
        'numeric' => '',
        'required_filed' => '',
        'listing_taxonomy_parent' => '',
      ),
      array(
        // 'single_name' => __('Year', 'motors-child'),
        // 'plural_name' => __('Years', 'motors-child'),
        'single_name' => __('Min year', 'motors-child'),
        'plural_name' => __('Min years', 'motors-child'),
        'slug' => 'ca-year',
        'numeric' => '',
        'required_filed' => '',
        'listing_taxonomy_parent' => '',
      ),
      array(
        'single_name' => __('Fuel', 'motors-child'),
        'plural_name' => __('Fuels', 'motors-child'),
        'slug' => 'fuel',
        'numeric' => '',
        'required_filed' => '',
        'listing_taxonomy_parent' => '',
      ),
      array(
        'single_name' => __('Transmission', 'motors-child'),
        'plural_name' => __('Transmissions', 'motors-child'),
        'slug' => 'transmission',
        'numeric' => '',
        'required_filed' => '',
        'listing_taxonomy_parent' => '',
      ),
      array(
        'single_name' => __('Engine', 'motors-child'),
        'plural_name' => __('Engines', 'motors-child'),
        'slug' => 'engine',
        'numeric' => 1,
'required_field' => false,
        'listing_taxonomy_parent' => '',
      ),
      array(
        'single_name' => __('Drive', 'motors-child'),
        'plural_name' => __('Drives', 'motors-child'),
        'slug' => 'drive',
        'numeric' => '',
        'required_filed' => '',
        'listing_taxonomy_parent' => '',
      ),
    );

    if (!empty($car_replacement_options)) {
      $args = array(
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => false,
        'fields'     => 'all',
        'pad_counts' => false,
      );

      /*Add multiselects*/
      foreach ($car_replacement_options as $option) {
        if ('price' === $option['slug'] || (stm_is_multilisting() && isset($option['listing_price_field']) && true === $option['listing_price_field'])) {
          continue;
        }

        $terms = get_terms($option['slug'], $args);

        $single_term = array(
          '' => __('None', 'motors-child'),
        );

        $filter = apply_filters('stm_listings_filter_func', null);
        $engines = $filter['options']['engine'];

        foreach ($engines as $key => $value) :
          if ($key === '') :
            unset($engines[$key]);
          endif;
        endforeach;

        foreach ($terms as $tax_key => $taxonomy) {
          if (!empty($taxonomy)) {
            if ($taxonomy->taxonomy === 'engine') {
              foreach ($engines as $key => $value) :
                $single_term[$value['option']] = $value['label'];
              endforeach;
            } else {
              $single_term[$taxonomy->slug] = $taxonomy->name;
            }
          }
        }

        if (empty($option['numeric'])) {
          $parent = array_key_exists('listing_taxonomy_parent', $option) ? $option['listing_taxonomy_parent'] : '';

          // Car replacement 1
          $manager->register_control(
            'stm_for_car_replacement_1_' . $option['slug'],
            array(
              'type'    => 'select',
              'section' => 'stm_for_car_replacement_1',
              'label'   => $option['single_name'],
              'choices' => $single_term,
              'attr'    => array('data-parent' => $parent),
            )
          );

          $manager->register_setting(
            'stm_for_car_replacement_1_' . $option['slug'],
            array(
              'sanitize_callback' => 'stm_listings_multiselect',
            )
          );

          // Car replacement 2
          $manager->register_control(
            'stm_for_car_replacement_2_' . $option['slug'],
            array(
              'type'    => 'select',
              'section' => 'stm_for_car_replacement_2',
              'label'   => $option['single_name'],
              'choices' => $single_term,
              'attr'    => array('data-parent' => $parent),
            )
          );

          $manager->register_setting(
            'stm_for_car_replacement_2_' . $option['slug'],
            array(
              'sanitize_callback' => 'stm_listings_multiselect',
            )
          );

          // Car replacement 3
          $manager->register_control(
            'stm_for_car_replacement_3_' . $option['slug'],
            array(
              'type'    => 'select',
              'section' => 'stm_for_car_replacement_3',
              'label'   => $option['single_name'],
              'choices' => $single_term,
              'attr'    => array('data-parent' => $parent),
            )
          );

          $manager->register_setting(
            'stm_for_car_replacement_3_' . $option['slug'],
            array(
              'sanitize_callback' => 'stm_listings_multiselect',
            )
          );

          // Car replacement 4
          $manager->register_control(
            'stm_for_car_replacement_4_' . $option['slug'],
            array(
              'type'    => 'select',
              'section' => 'stm_for_car_replacement_4',
              'label'   => $option['single_name'],
              'choices' => $single_term,
              'attr'    => array('data-parent' => $parent),
            )
          );

          $manager->register_setting(
            'stm_for_car_replacement_4_' . $option['slug'],
            array(
              'sanitize_callback' => 'stm_listings_multiselect',
            )
          );

          // Car replacement 5
          $manager->register_control(
            'stm_for_car_replacement_5_' . $option['slug'],
            array(
              'type'    => 'select',
              'section' => 'stm_for_car_replacement_5',
              'label'   => $option['single_name'],
              'choices' => $single_term,
              'attr'    => array('data-parent' => $parent),
            )
          );

          $manager->register_setting(
            'stm_for_car_replacement_5_' . $option['slug'],
            array(
              'sanitize_callback' => 'stm_listings_multiselect',
            )
          );
        } else { /*Add number fields*/
          if ($option['slug'] === 'engine') {
            // Car replacement 1
            $manager->register_control(
              'stm_for_car_replacement_1_' . $option['slug'],
              array(
                'type'    => 'select',
                'section' => 'stm_for_car_replacement_1',
                'label'   => $option['single_name'],
                'choices' => $single_term,
                'attr'    => array('data-parent' => $parent),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_1_' . $option['slug'],
              array(
                'sanitize_callback' => 'stm_listings_multiselect',
              )
            );

            // Car replacement 2
            $manager->register_control(
              'stm_for_car_replacement_2_' . $option['slug'],
              array(
                'type'    => 'select',
                'section' => 'stm_for_car_replacement_2',
                'label'   => $option['single_name'],
                'choices' => $single_term,
                'attr'    => array('data-parent' => $parent),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_2_' . $option['slug'],
              array(
                'sanitize_callback' => 'stm_listings_multiselect',
              )
            );

            // Car replacement 3
            $manager->register_control(
              'stm_for_car_replacement_3_' . $option['slug'],
              array(
                'type'    => 'select',
                'section' => 'stm_for_car_replacement_3',
                'label'   => $option['single_name'],
                'choices' => $single_term,
                'attr'    => array('data-parent' => $parent),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_3_' . $option['slug'],
              array(
                'sanitize_callback' => 'stm_listings_multiselect',
              )
            );

            // Car replacement 4
            $manager->register_control(
              'stm_for_car_replacement_4_' . $option['slug'],
              array(
                'type'    => 'select',
                'section' => 'stm_for_car_replacement_4',
                'label'   => $option['single_name'],
                'choices' => $single_term,
                'attr'    => array('data-parent' => $parent),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_4_' . $option['slug'],
              array(
                'sanitize_callback' => 'stm_listings_multiselect',
              )
            );

            // Car replacement 5
            $manager->register_control(
              'stm_for_car_replacement_5_' . $option['slug'],
              array(
                'type'    => 'select',
                'section' => 'stm_for_car_replacement_5',
                'label'   => $option['single_name'],
                'choices' => $single_term,
                'attr'    => array('data-parent' => $parent),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_5_' . $option['slug'],
              array(
                'sanitize_callback' => 'stm_listings_multiselect',
              )
            );
          } else {
            // Car replacement 1
            $manager->register_control(
              'stm_for_car_replacement_1_' . $option['slug'],
              array(
                'type'    => 'text',
                'section' => 'stm_for_car_replacement_1',
                'label'   => $option['single_name'],
                'attr'    => array('class' => 'widefat'),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_1_' . $option['slug'],
              array(
                'sanitize_callback' => 'wp_filter_nohtml_kses',
              )
            );

            // Car replacement 2
            $manager->register_control(
              'stm_for_car_replacement_2_' . $option['slug'],
              array(
                'type'    => 'text',
                'section' => 'stm_for_car_replacement_2',
                'label'   => $option['single_name'],
                'attr'    => array('class' => 'widefat'),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_2_' . $option['slug'],
              array(
                'sanitize_callback' => 'wp_filter_nohtml_kses',
              )
            );

            // Car replacement 3
            $manager->register_control(
              'stm_for_car_replacement_3_' . $option['slug'],
              array(
                'type'    => 'text',
                'section' => 'stm_for_car_replacement_3',
                'label'   => $option['single_name'],
                'attr'    => array('class' => 'widefat'),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_3_' . $option['slug'],
              array(
                'sanitize_callback' => 'wp_filter_nohtml_kses',
              )
            );

            // Car replacement 4
            $manager->register_control(
              'stm_for_car_replacement_4_' . $option['slug'],
              array(
                'type'    => 'text',
                'section' => 'stm_for_car_replacement_4',
                'label'   => $option['single_name'],
                'attr'    => array('class' => 'widefat'),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_4_' . $option['slug'],
              array(
                'sanitize_callback' => 'wp_filter_nohtml_kses',
              )
            );

            // Car replacement 5
            $manager->register_control(
              'stm_for_car_replacement_5_' . $option['slug'],
              array(
                'type'    => 'text',
                'section' => 'stm_for_car_replacement_5',
                'label'   => $option['single_name'],
                'attr'    => array('class' => 'widefat'),
              )
            );

            $manager->register_setting(
              'stm_for_car_replacement_5_' . $option['slug'],
              array(
                'sanitize_callback' => 'wp_filter_nohtml_kses',
              )
            );
          }
        }
      }
    }

    $manager->register_control(
      'stm_show_name',
      array(
        'type' => 'checkbox',
        'section' => 'stm_options',
        'value' => 'on',
        'label' => esc_html__('Show user name'),
        'attr' => array('class' => 'widefat'),
      )
    );

    $manager->register_setting(
      'stm_show_name',
      array(
        'sanitize_callback' => 'stm_listings_validate_checkbox',
      )
    );
  }

  add_action('butterbean_register', 'stmc_listings_register_manager', 10, 2);
}

/**
 * Locate template in listings scope
 *
 * @param string|array $templates Single or array of template files
 *
 * @return string
 */
function stmc_listings_locate_template($templates) {
  $located = false;

  foreach ((array) $templates as $template) {
    if (substr($template, -4) !== '.php') {
      $template .= '.php';
    }

    // $located = locate_template('listings/' . $template);

    // if (!($located)) {
    $located = STMC_LISTINGS_PATH . '/templates/' . $template;
    // }

    if (file_exists($located)) {
      break;
    }
  }

  return apply_filters('stmc_listings_locate_template', $located, $templates);
}

/**
 * Load template
 *
 * @param $__template
 * @param array $__vars
 */
function stmc_listings_load_template($__template, $__vars = array()) {
  extract($__vars);
  include stmc_listings_locate_template($__template);
}
add_action('stmc_listings_load_template', 'stmc_listings_load_template', 10, 2);

if (!function_exists('stmc_data_binding')) {
  function stmc_data_binding($data = array(), $allowAll = false, $is_add_car = false) {
    $attributes = apply_filters('stm_get_car_parent_exist', array());

    $bind_tax   = array();
    $depends    = array();

    foreach ($attributes as $attr) {
      $parent = $attr['listing_taxonomy_parent'];
      $slug   = $attr['slug'];

      $depends[] = array(
        'parent' => $parent,
        'dep'    => $slug,
      );

      if (!isset($bind_tax[$parent])) {
        $bind_tax[$parent] = array();
      }

      $bind_tax[$slug] = array(
        'dependency' => $parent,
        'allowAll'   => $allowAll,
        'options'    => array(),
      );

      /** @var WP_Term $term */

      // $terms_args = array(
      //   'taxonomy' => $slug,
      //   'orderby' => 'name',
      //   'order' => 'ASC',
      //   'hide_empty' => (!$is_add_car) ? true : false,
      // );

      // $terms = get_terms($terms_args);

      // foreach ($terms as $term) {
      foreach (apply_filters('stmc_get_category_by_slug_all', array(), $slug, $is_add_car, $allowAll) as $term) {
        $deps = array_values(array_filter((array) get_term_meta($term->term_id, 'stm_parent')));

        $bind_tax[$slug]['options'][] = array(
          'value' => $term->slug,
          'label' => $term->name,
          'count' => $term->count,
          'deps'  => $deps,
        );
      }
    }

    $sort_dependencies = array();
    $dependency_count  = count($depends);

    for ($q = 0; $q < $dependency_count; $q++) {
      if (0 === $q) {
        $sort_dependencies[] = $depends[$q]['parent'];
        $sort_dependencies[] = $depends[$q]['dep'];
      } else {
        if (in_array($depends[$q]['dep'], $sort_dependencies, true)) {
          array_splice($sort_dependencies, array_search($depends[$q]['dep'], $sort_dependencies, true), 0, $depends[$q]['parent']);
        } elseif (in_array($depends[$q]['parent'], $sort_dependencies, true)) {
          array_splice($sort_dependencies, array_search($depends[$q]['parent'], $sort_dependencies, true) + 1, 0, $depends[$q]['dep']);
        } elseif (!in_array($depends[$q]['parent'], $sort_dependencies, true)) {
          array_splice($sort_dependencies, 0, 0, $depends[$q]['parent']);
          array_splice($sort_dependencies, count($sort_dependencies), 0, $depends[$q]['dep']);
        }
      }
    }

    $new_tax_bind = array();

    foreach ($sort_dependencies as $val) {
      $new_tax_bind[$val] = $bind_tax[$val];
    }

    return apply_filters('stmc_data_binding', $new_tax_bind);
  }

  add_filter('stmc_data_binding_func', 'stmc_data_binding', 10, 3);
}

if (!function_exists('stmc_get_car_data_for_replacement')) {
  function stmc_get_car_data_for_replacement($post_id) {
    $taxonomy_for_car_replacement = array('make', 'serie', 'body', 'ca-year', 'fuel', 'engine', 'transmission', 'drive');
    $data = array();
    $car_replacement_all_index = 5;

    if (!empty($taxonomy_for_car_replacement)) {
      foreach ($taxonomy_for_car_replacement as $tax) {
        for ($i = 1; $i <= $car_replacement_all_index; $i++) {
          if ($tax === 'ca-year' || $tax === 'engine') {
            $data[$i][$tax] = get_post_meta($post_id, 'stm_for_car_replacement_' . $i . '_' . $tax, true);
          } else {
            $post_meta = get_post_meta($post_id, 'stm_for_car_replacement_' . $i . '_' . $tax, true);
            $data[$i][$tax] = get_term_by('slug', $post_meta, $tax)->name;
          }
        }
      }
    }

    $data =  array_filter($data, function ($var) {
      return array_filter($var);
    });

    return $data;
  }

  add_filter('stmc_get_car_data_for_replacement', 'stmc_get_car_data_for_replacement', 10, 3);
}

// Media upload limit
if (!function_exists('stmc_filter_media_upload_size')) {
  function stmc_filter_media_upload_size($size) {
    $size = apply_filters('stm_me_get_nuxy_mod', '10', 'user_image_size_limit') * 1024 * 1024;

    return $size;
  }

  add_filter('stmc_listing_media_upload_size', 'stmc_filter_media_upload_size');
}

if (!function_exists('stmc_ajax_add_a_car_images')) {
  function stmc_ajax_add_a_car_images() {
    check_ajax_referer('stm_security_nonce', 'security');

    if (apply_filters('stm_site_demo_mode', false)) {
      wp_send_json(array('message' => esc_html__('Site is on demo mode', 'stm_vehicles_listing')));
      exit;
    }

    $post_id         = (isset($_POST['post_id'])) ? intval($_POST['post_id']) : '';
    $user_id         = get_current_user_id();
    $attachments_ids = (isset($_POST['attachments']) && !empty($attachments_ids)) ? array_map('sanitize_text_field', array_values(explode(',', $_POST['attachments']))) : array();

    if (!empty($post_id)) {
      if (intval(get_post_meta($post_id, 'stm_car_user', true)) !== intval($user_id)) {
        /*User tries to add info to another car*/
        wp_send_json(array('message' => esc_html__('You are trying to add car to another car user, or your session has expired, please sign in first', 'stm_vehicles_listing')));
        exit;
      }
    }

    $error    = true;
    $response = array(
      'message'    => esc_html__('Some error occurred, try again later', 'stm_vehicles_listing'),
      'post'       => $post_id,
      'attachment' => false,
    );

    if (!empty($_FILES)) {
      $limits = apply_filters(
        'stm_get_post_limits',
        array(
          'premoderation' => true,
          'posts_allowed' => 0,
          'posts'         => 0,
          'images'        => 0,
          'role'          => 'user',
        ),
        $user_id
      );

      $_thumbnail_id = 0;

      if (!empty($post_id)) {
        $_thumbnail_id = get_post_thumbnail_id($post_id);

        if (empty($attachments_ids)) {
          $attachments_ids = get_post_meta($post_id, 'gallery', true);
        }
      }

      if (empty($attachments_ids) || !is_array($attachments_ids)) {
        $attachments_ids = array();
      }

      if (!empty($_thumbnail_id)) {
        array_unshift($attachments_ids, $_thumbnail_id);
      }

      $attachments_ids = array_values($attachments_ids);
      $max_file_size   = apply_filters('stmc_listing_media_upload_size', 1024 * 1024 * 10); /*10 MB is highest media upload here*/
      $max_uploads     = intval($limits['images']);
      $files           = $_FILES['files'];

      if (count($attachments_ids) > $max_uploads) {
        $response['message'] = sprintf(
          /* translators: %d: images limit */
          esc_html__('Sorry, you can upload only %d images per add', 'motors-child'),
          $max_uploads
        );
      } else {
        // Check if user is trying to upload more than the allowed number of images for the current post
        $file_index      = 0;
        $name            = $files['name'][$file_index];
        $file_error      = $files['error'][$file_index];
        $type            = $files['type'][$file_index];
        $tmp_name        = $files['tmp_name'][$file_index];
        $size            = $files['size'][$file_index];
        $check_file_type = wp_check_filetype($name);

        if (!$check_file_type['ext']) {
          $response['message'] = esc_html__('Sorry, you are trying to upload the wrong image format', 'motors-child') . ': ' . $name;
        } elseif (UPLOAD_ERR_OK !== $file_error) {
          $response['message'] = $file_error . ': ' . $name;
        } else {
          // Check if the file being uploaded is in the allowed file types
          $check_image = getimagesize($tmp_name);
          if ($size > $max_file_size) {
            $response['message'] = esc_html__('Sorry, image is too large', 'motors-child') . ': ' . $name;
          } elseif (empty($check_image)) {
            $response['message'] = esc_html__('Sorry, image has invalid format', 'motors-child') . ': ' . $name;
          } else {
            require_once ABSPATH . 'wp-admin/includes/image.php';

            $file     = array(
              'tmp_name' => $tmp_name,
              'error'    => $file_error,
              'type'     => $type,
              'size'     => $size,
              'name'     => $name,
            );

            $uploaded = wp_handle_upload($file, array('action' => 'stmc_ajax_add_a_car_images'));

            if ($uploaded || empty($uploaded['error'])) {
              $filetype = wp_check_filetype(basename($uploaded['file']), null);

              // Insert attachment to the database
              $attach_id = wp_insert_attachment(
                array(
                  'guid'           => $uploaded['url'],
                  'post_mime_type' => $filetype['type'],
                  'post_title'     => preg_replace('/\.[^.]+$/', '', basename($uploaded['file'])),
                  'post_content'   => '',
                  'post_status'    => 'inherit',
                ),
                $uploaded['file'],
                $post_id,
                true
              );

              if (is_wp_error($attach_id)) {
                $response['message'] = $attach_id->get_error_message();
              } else {
                // Generate meta data
                wp_update_attachment_metadata($attach_id, wp_generate_attachment_metadata($attach_id, $uploaded['file']));

                update_post_meta($attach_id, 'stm_attachment_cron_timestamp', (time() + HOUR_IN_SECONDS));

                $response['attachment'] = array(
                  'id'      => $attach_id,
                  // 'url'     => wp_get_attachment_image_url($attach_id, 'stm-img-796-466'),
                  'url'     => wp_get_attachment_image_url($attach_id),
                  'message' => esc_html__('Successfully image upload', 'motors-child'),
                );
              }
            } else {
              $response['message'] = $uploaded['error'];
            }
          }
        }
      }
    }

    wp_send_json($response);

    exit;
  }

  add_action('wp_ajax_stmc_ajax_add_a_car_images', 'stmc_ajax_add_a_car_images');
  add_action('wp_ajax_nopriv_stmc_ajax_add_a_car_images', 'stmc_ajax_add_a_car_images');
}

if (!function_exists('stmc_ajax_add_a_car_documents')) {
  function stmc_ajax_add_a_car_documents() {
    check_ajax_referer('stm_security_nonce', 'security');

    if (apply_filters('stm_site_demo_mode', false)) {
      wp_send_json(array('message' => esc_html__('Site is on demo mode', 'stm_vehicles_listing')));
      exit;
    }

    $post_id         = (isset($_POST['post_id'])) ? intval($_POST['post_id']) : '';
    $user_id         = get_current_user_id();
    $attachments_ids = (isset($_POST['attachments']) && !empty($attachments_ids)) ? array_map('sanitize_text_field', array_values(explode(',', $_POST['attachments']))) : array();

    if (!empty($post_id)) {
      if (intval(get_post_meta($post_id, 'stm_car_user', true)) !== intval($user_id)) {
        /*User tries to add info to another car*/
        wp_send_json(array('message' => esc_html__('You are trying to add car to another car user, or your session has expired, please sign in first', 'stm_vehicles_listing')));
        exit;
      }
    }

    $error    = true;
    $response = array(
      'message'    => esc_html__('Some error occurred, try again later', 'stm_vehicles_listing'),
      'post'       => $post_id,
      'attachment' => false,
    );

    if (!empty($_FILES)) {
      $limits = apply_filters(
        'stm_get_post_limits',
        array(
          'premoderation' => true,
          'posts_allowed' => 0,
          'posts'         => 0,
          'images'        => 0,
          'role'          => 'user',
        ),
        $user_id
      );

      $_thumbnail_id = 0;

      if (!empty($post_id)) {
        $_thumbnail_id = get_post_thumbnail_id($post_id);

        if (empty($attachments_ids)) {
          $attachments_ids = get_post_meta($post_id, 'document', true);
        }
      }

      if (empty($attachments_ids) || !is_array($attachments_ids)) {
        $attachments_ids = array();
      }

      if (!empty($_thumbnail_id)) {
        array_unshift($attachments_ids, $_thumbnail_id);
      }

      $attachments_ids = array_values($attachments_ids);
      $max_file_size   = apply_filters('stmc_listing_media_upload_size', 1024 * 1024 * 10); /*10 MB is highest media upload here*/
      $max_uploads     = intval($limits['images']);
      $files           = $_FILES['files'];

      if (count($attachments_ids) > $max_uploads) {
        $response['message'] = sprintf(
          /* translators: %d: images limit */
          esc_html__('Sorry, you can upload only %d images per add', 'motors-child'),
          $max_uploads
        );
      } else {
        // Check if user is trying to upload more than the allowed number of images for the current post
        $file_index      = 0;
        $name            = $files['name'][$file_index];
        $file_error      = $files['error'][$file_index];
        $type            = $files['type'][$file_index];
        $tmp_name        = $files['tmp_name'][$file_index];
        $size            = $files['size'][$file_index];
        $check_file_type = wp_check_filetype($name);

        if (!$check_file_type['ext']) {
          $response['message'] = esc_html__('Sorry, you are trying to upload the wrong image format', 'motors-child') . ': ' . $name;
        } elseif (UPLOAD_ERR_OK !== $file_error) {
          $response['message'] = $file_error . ': ' . $name;
        } else {
          // Check if the file being uploaded is in the allowed file types
          // $check_image = getimagesize($tmp_name);
          $check_file = filesize($tmp_name);
          if ($size > $max_file_size) {
            $response['message'] = esc_html__('Sorry, image is too large', 'motors-child') . ': ' . $name;
          } elseif (empty($check_file)) {
            $response['message'] = esc_html__('Sorry, image has invalid format', 'motors-child') . ': ' . $name;
          } else {
            require_once ABSPATH . 'wp-admin/includes/image.php';

            $file     = array(
              'tmp_name' => $tmp_name,
              'error'    => $file_error,
              'type'     => $type,
              'size'     => $size,
              'name'     => $name,
            );

            $uploaded = wp_handle_upload($file, array('action' => 'stmc_ajax_add_a_car_documents'));

            if ($uploaded || empty($uploaded['error'])) {
              $filetype = wp_check_filetype(basename($uploaded['file']), null);

              // Insert attachment to the database
              $attach_id = wp_insert_attachment(
                array(
                  'guid'           => $uploaded['url'],
                  'post_mime_type' => $filetype['type'],
                  'post_title'     => preg_replace('/\.[^.]+$/', '', basename($uploaded['file'])),
                  'post_content'   => '',
                  'post_status'    => 'inherit',
                ),
                $uploaded['file'],
                $post_id,
                true
              );

              if (is_wp_error($attach_id)) {
                $response['message'] = $attach_id->get_error_message();
              } else {
                // Generate meta data
                wp_update_attachment_metadata($attach_id, wp_generate_attachment_metadata($attach_id, $uploaded['file']));

                update_post_meta($attach_id, 'stm_attachment_cron_timestamp', (time() + HOUR_IN_SECONDS));

                $response['attachment'] = array(
                  'id'      => $attach_id,
                  // 'url'     => wp_get_attachment_image_url($attach_id, 'stm-img-796-466'),
                  'url' => wp_get_attachment_url($attach_id),
                  'message' => esc_html__('Successfully document upload', 'motors-child'),
                );
              }
            } else {
              $response['message'] = $uploaded['error'];
            }
          }
        }
      }
    }

    wp_send_json($response);

    exit;
  }

  add_action('wp_ajax_stmc_ajax_add_a_car_documents', 'stmc_ajax_add_a_car_documents');
  add_action('wp_ajax_nopriv_stmc_ajax_add_a_car_documents', 'stmc_ajax_add_a_car_documents');
}

if (!function_exists('stmc_ajax_add_a_car_media')) {
  /**
   * Car media
   */
  function stmc_ajax_add_a_car_media() {
    if (apply_filters('stm_site_demo_mode', false)) {
      wp_send_json(array('message' => esc_html__('Site is on demo mode', 'stm_vehicles_listing')));
      exit;
    }

    $redirect_type = (isset($_POST['redirect_type'])) ? $_POST['redirect_type'] : '';
    $post_id       = intval($_POST['post_id']);

    if (!$post_id) {
      /*No id passed from first ajax Call?*/
      wp_send_json(array('message' => esc_html__('Some error occurred, try again later', 'stm_vehicles_listing')));

      exit;
    }

    $user_id  = get_current_user_id();
    $updating = !empty($_POST['stm_edit']) && 'update' === $_POST['stm_edit'];

    if (intval(get_post_meta($post_id, 'stm_car_user', true)) !== intval($user_id)) {
      /*User tries to add info to another car*/
      wp_send_json(array('message' => esc_html__('You are trying to add car to another car user, or your session has expired, please sign in first', 'stm_vehicles_listing')));

      exit;
    }

    $image_attachments_ids = array();
    $document_attachments_ids = array();

    foreach ($_POST as $get_media_keys => $get_media_values) {
      // if (strpos($get_media_keys, 'media_position_') !== false) {
      //   $attachments_ids[str_replace('media_position_', '', $get_media_keys)] = intval($get_media_values);
      // }

      if (strpos($get_media_keys, 'image_position_') !== false) {
        $image_attachments_ids[str_replace('image_position_', '', $get_media_keys)] = intval($get_media_values);
      }

      if (strpos($get_media_keys, 'document_position_') !== false) {
        $document_attachments_ids[str_replace('document_position_', '', $get_media_keys)] = intval($get_media_values);
      }
    }

    $response = array(
      'message' => '',
      'post'    => $post_id,
      'errors'  => array(),
    );

    $current_attachments = get_posts(
      array(
        'fields'                 => 'ids',
        'post_type'              => 'attachment',
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
        'no_found_rows'          => true,
        'posts_per_page'         => -1,
        'post_parent'            => $post_id,
      )
    );

    $_thumbnail_id       = get_post_thumbnail_id($post_id);

    if ($_thumbnail_id) {
      $current_attachments = array_unique((array) array_unshift($current_attachments, $_thumbnail_id), SORT_NUMERIC);
    }

    if (!empty($current_attachments)) {
      $delete_image_attachments = array_diff($current_attachments, $image_attachments_ids);

      if (!empty($delete_image_attachments)) {
        foreach ($delete_image_attachments as $_attachment_id) {
          stm_delete_media($_attachment_id);
        }
      }

      $delete_document_attachments = array_diff($current_attachments, $document_attachments_ids);

      if (!empty($delete_document_attachments)) {
        foreach ($delete_document_attachments as $_attachment_id) {
          stm_delete_media($_attachment_id);
        }
      }
    }

    if (!empty($image_attachments_ids)) {
      $image_attachments_ids = array_unique($image_attachments_ids);
      ksort($image_attachments_ids);

      $new_attachments = array_diff($image_attachments_ids, $current_attachments);

      foreach ($new_attachments as $_attachment_id) {
        delete_post_meta($_attachment_id, 'stm_attachment_cron_timestamp');
      }
    } else {
      stm_delete_media($_thumbnail_id);
    }

    set_post_thumbnail($post_id, reset($image_attachments_ids));
    update_post_meta($post_id, 'gallery', $image_attachments_ids);

    do_action('stm_after_listing_gallery_saved', $post_id, $image_attachments_ids);

    if (!empty($document_attachments_ids)) {
      $document_attachments_ids = array_unique($document_attachments_ids);
      ksort($document_attachments_ids);

      $new_attachments = array_diff($document_attachments_ids, $current_attachments);

      foreach ($new_attachments as $_attachment_id) {
        delete_post_meta($_attachment_id, 'stm_attachment_cron_timestamp');
      }
    }
    // } else {
    //   stm_delete_media($_thumbnail_id);
    // }

    // set_post_thumbnail($post_id, reset($document_attachments_ids));
    update_post_meta($post_id, 'document', $document_attachments_ids);

    do_action('stm_after_listing_gallery_saved', $post_id, $document_attachments_ids);

    $post_status = get_post_status($post_id);

    if ($updating) {
      if ('publish' === $post_status) {
        $response['message'] = esc_html__('Car updated, redirecting to your listing', 'stm_vehicles_listing');
      } else {
        $response['message'] = esc_html__('Car updated, redirecting to your account profile', 'stm_vehicles_listing');
      }

      // $to = get_bloginfo('admin_email');
      $user = get_userdata($user_id);
      $to    = $user->user_email;

      $args = array(
        'user_id' => $user_id,
        'car_id'  => $post_id,
      );

      $subject = apply_filters('get_generate_subject_view', '', 'update_a_car', $args);
      $body    = apply_filters('get_generate_template_view', '', 'update_a_car', $args);

      if ('edit-ppl' === $redirect_type) {
        $args    = array(
          'user_id'       => $user_id,
          'car_id'        => $post_id,
          'revision_link' => getRevisionLink($post_id),
        );
        $subject = apply_filters('get_generate_subject_view', '', 'update_a_car_ppl', $args);
        $body    = apply_filters('get_generate_template_view', '', 'update_a_car_ppl', $args);
      }
    } else {
      if ('publish' === $post_status) {
        $response['message'] = esc_html__('Listing added, redirecting to your listing', 'stm_vehicles_listing');
      } else {
        $response['message'] = esc_html__('Car updated, redirecting to your account profile', 'stm_vehicles_listing');
      }

      // $to      = get_bloginfo('admin_email');
      $user = get_userdata($user_id);
      $to    = $user->user_email;

      $args    = array(
        'user_id' => $user_id,
        'car_id'  => $post_id,
      );
      $subject = apply_filters('get_generate_subject_view', '', 'add_a_car', $args);
      $body    = apply_filters('get_generate_template_view', '', 'add_a_car', $args);
    }

    add_filter('wp_mail_content_type', 'stm_set_html_content_type_mail');
    if (apply_filters('stm_listings_notify_updated', true)) {
      wp_mail($to, $subject, apply_filters('stm_listing_saved_email_body', $body, $post_id, $updating));

      if (apply_filters('motors_vl_get_nuxy_mod', false, 'send_email_to_user') && ! $updating && 'pending' === get_post_status($post_id)) {
        $user = get_userdata($user_id);
        $to = $user->user_email;

        $args = array(
          'car_id'    => $post_id,
          'car_title' => get_the_title($post_id),
        );

        $subject = apply_filters('get_generate_subject_view', '', 'user_listing_wait', $args);
        $body    = apply_filters('get_generate_template_view', '', 'user_listing_wait', $args);

        wp_mail($to, $subject, $body);
      }
    }
    remove_filter('wp_mail_content_type', 'stm_set_html_content_type_mail');

    $response['success'] = true;

    $checkout_url = '';

    // multilisting
    $current_listing_type  = get_post_type($post_id);
    $dealer_ppl            = apply_filters('motors_vl_get_nuxy_mod', false, 'dealer_pay_per_listing');
    $pay_per_listing_price = apply_filters('motors_vl_get_nuxy_mod', 0, 'pay_per_listing_price');

    if (stm_is_multilisting()) {
      if (apply_filters('stm_listings_post_type', 'listings') !== $current_listing_type) {
        $ml = new STMMultiListing();

        if ($ml->stm_get_listing_type_settings('inventory_custom_settings', $current_listing_type) === true) {

          $custom_dealer_ppl = $ml->stm_get_listing_type_settings('dealer_pay_per_listing', $current_listing_type);
          $custom_ppl_price  = $ml->stm_get_listing_type_settings('pay_per_listing_price', $current_listing_type);

          if ($custom_dealer_ppl) {
            $dealer_ppl = $custom_dealer_ppl;
          }

          if (! empty($custom_ppl_price)) {
            $pay_per_listing_price = $custom_ppl_price;
          }
        }
      }
    }

    if (class_exists('WooCommerce') && $dealer_ppl && ! $updating && ! empty($redirect_type) && 'pay' === $redirect_type) {
      update_post_meta($post_id, '_price', $pay_per_listing_price);
      update_post_meta($post_id, 'pay_per_listing', 'pay');

      $checkout_url = esc_url(add_query_arg('add-to-cart', $post_id, wc_get_checkout_url()));
    }

    if ('publish' === $post_status) {
      $redirect_link = get_the_permalink($post_id);
    } else {
      $redirect_link = get_author_posts_url($user_id);
    }

    $response['url'] = (! empty($redirect_type) && 'pay' === $redirect_type) ? $checkout_url : esc_url($redirect_link);
    if (! empty($redirect_type) && 'pay' === $redirect_type && ! $updating) {
      $response['message'] = esc_html__('Listing added, redirecting to checkout', 'stm_vehicles_listing');
    }

    wp_send_json(apply_filters('stm_filter_add_car_media', $response));
    exit;
  }

  add_action('wp_ajax_stmc_ajax_add_a_car_media', 'stmc_ajax_add_a_car_media');
  add_action('wp_ajax_nopriv_stmc_ajax_add_a_car_media', 'stmc_ajax_add_a_car_media');
}

if (!function_exists('stmc_ajax_delete_profile')) {
  function stmc_ajax_delete_profile() {
    check_ajax_referer('stm_security_nonce', 'security');

    $is_profile_deleted = wp_delete_user($_POST['id']);

    wp_send_json($is_profile_deleted);
    exit;
  }

  add_action('wp_ajax_stmc_ajax_delete_profile', 'stmc_ajax_delete_profile');
  add_action('wp_ajax_nopriv_stmc_ajax_delete_profile', 'stmc_ajax_delete_profile');
}

if (!function_exists('stmc_edit_delete_user_car')) {
  function stmc_edit_delete_user_car() {
    $demo = apply_filters('stm_site_demo_mode', false);

    if (!$demo && is_user_logged_in() && isset($_GET['_wpnonce'])) {
      $listings_post_types = array(apply_filters('stm_listings_post_type', 'listings'));

      if (class_exists('STMMultiListing')) {
        $slugs = STMMultiListing::stm_get_listing_type_slugs();

        if (!empty($slugs)) {
          $listings_post_types = array_merge($listings_post_types, $slugs);
        }
      }

      if (isset($_GET['stm_make_featured']) && !empty($_GET['stm_make_featured']) && is_numeric($_GET['stm_make_featured']) && wp_verify_nonce($_GET['_wpnonce'], 'stm_make_featured')) {
        /*
      	 * status level:
      	 *  in_cart - user make featured
      	 *  processing - checkout complete
      	 *  complete - admin approved
      	 *
      	*/

        $featured_payment_enabled = apply_filters('motors_vl_get_nuxy_mod', false, 'dealer_payments_for_featured_listing');
        $featured_listing_price = apply_filters('motors_vl_get_nuxy_mod', 0, 'featured_listing_price');

        // multilisting compatibility
        if (stm_is_multilisting()) {
          $post_type = get_post_type($_GET['stm_make_featured']);

          if (apply_filters('stm_listings_post_type', 'listings') !== $post_type) {
            $ml = new STMMultiListing();

            if ($ml->stm_get_listing_type_settings('inventory_custom_settings', $post_type) === true) {

              $custom_dealer_ppl = $ml->stm_get_listing_type_settings('dealer_payments_for_featured_listing', $post_type);

              if (! empty($custom_dealer_ppl)) {
                $featured_payment_enabled = $custom_dealer_ppl;
              }

              $custom_price = $ml->stm_get_listing_type_settings('featured_listing_price', $post_type);

              if (! empty($custom_price)) {
                $featured_listing_price = $custom_price;
              }
            }
          }
        }

        if (class_exists('WooCommerce') && $featured_payment_enabled) {
          update_post_meta($_GET['stm_make_featured'], '_price', $featured_listing_price);
          update_post_meta($_GET['stm_make_featured'], 'car_make_featured_status', 'in_cart');

          $checkout_url = wc_get_checkout_url() . '?add-to-cart=' . $_GET['stm_make_featured'] . '&make_featured=yes';

          wp_safe_redirect($checkout_url);
          die();
        }
      }

      if ((isset($_GET['stmc_unmark_as_special_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stmc_unmark_as_special_car')) || (isset($_GET['stmc_mark_as_special_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stmc_mark_as_special_car'))) {
        $post_id = (isset($_GET['stmc_unmark_as_special_car'])) ? $_GET['stmc_unmark_as_special_car'] : $_GET['stmc_mark_as_special_car'];

        if (in_array(get_post_type($post_id), $listings_post_types, true)) {
          update_post_meta($post_id, 'special_car', isset($_GET['stmc_mark_as_special_car']) ? 'on' : '');
        }
      }

      if ((isset($_GET['stm_unmark_as_sold_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stm_unmark_as_sold_car')) || (isset($_GET['stm_mark_as_sold_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stm_mark_as_sold_car'))) {
        $post_id = (isset($_GET['stm_unmark_as_sold_car'])) ? $_GET['stm_unmark_as_sold_car'] : $_GET['stm_mark_as_sold_car'];

        if (in_array(get_post_type($post_id), $listings_post_types, true)) {
          update_post_meta($post_id, 'car_mark_as_sold', isset($_GET['stm_mark_as_sold_car']) ? 'on' : '');
        }
      }

      if (!empty($_GET['stmc_disable_user_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stmc_disable_user_car')) {
        $car    = intval($_GET['stmc_disable_user_car']);
        $author = get_post_meta($car, 'stm_car_user', true);
        $user   = wp_get_current_user();

        if (current_user_can('manage_options') || (! empty($author) && intval($user->ID) !== 0 && intval($author) === intval($user->ID))) {
          if (in_array(get_post_type($car), $listings_post_types, true)) {
            $status = get_post_status($car);

            if ('publish' === $status) {
              // $disabled_car = array(
              //   'ID'          => $car,
              //   'post_status' => 'draft',
              // );

              if (class_exists('\MotorsVehiclesListing\Features\MultiplePlan')) {
                \MotorsVehiclesListing\Features\MultiplePlan::updateListingStatus($car, 'draft');
              }

              // wp_update_post($disabled_car, true);

              global $wpdb;
              $wpdb->update($wpdb->prefix . 'posts', ['post_status' => 'draft'], ['ID' => $car]);

              wp_redirect($_SERVER['HTTP_REFERER']);
            }
          }
        }
      }

      if (!empty($_GET['stmc_enable_user_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stmc_enable_user_car')) {
        $car = intval($_GET['stmc_enable_user_car']);
        $author = get_post_meta($car, 'stm_car_user', true);
        $user   = wp_get_current_user();

        if (current_user_can('manage_options') || (!empty($author) && intval($user->ID) !== 0 && intval($author) === intval($user->ID))) {
          if (in_array(get_post_type($car), $listings_post_types, true)) {
            $status = get_post_status($car);

            if ('draft' === $status) {
              // $disabled_car = array(
              //   'ID'          => $car,
              //   'post_status' => 'publish',
              // );

              $can_update = true;

              $user_limits = apply_filters(
                'stm_get_post_limits',
                array(
                  'premoderation' => true,
                  'posts_allowed' => 0,
                  'posts'         => 0,
                  'images'        => 0,
                  'role'          => 'user',
                ),
                $user->ID,
                'edit_delete'
              );

              if (apply_filters('motors_vl_get_nuxy_mod', false, 'enable_plans') && apply_filters('stm_is_multiple_plans', false)) {
                $multi           = new \MotorsVehiclesListing\Features\MultiplePlan();
                $plan_slot_exist = $multi->existSlotByPlanId($car, $user->ID);

                if (!$plan_slot_exist) {
                  $can_update = false;
                }
              }

              if (apply_filters('stm_pricing_enabled', false)) {
                $user_limits = apply_filters(
                  'stm_get_post_limits',
                  array(
                    'premoderation' => true,
                    'posts_allowed' => 0,
                    'posts'         => 0,
                    'images'        => 0,
                    'role'          => 'user',
                  ),
                  $user->ID,
                  'edit_delete'
                );

                if (! $user_limits['posts']) {
                  $can_update = false;
                }
              }

              if ('pay' === get_post_meta($car, 'pay_per_listing', true)) {
                $can_update = true;
              }

              if ($can_update) {
                if (class_exists('\MotorsVehiclesListing\Features\MultiplePlan')) {
                  \MotorsVehiclesListing\Features\MultiplePlan::updateListingStatus($car, 'active');
                }

                // wp_update_post($disabled_car);

                global $wpdb;
                $wpdb->update($wpdb->prefix . 'posts', ['post_status' => 'publish'], ['ID' => $car]);

                wp_redirect($_SERVER['HTTP_REFERER']);
              } else {
                add_action('wp_enqueue_scripts', 'stm_user_out_of_limit');
                function stm_user_out_of_limit() {
                  $field_limit  = 'jQuery(document).ready(function(){';
                  $field_limit .= 'jQuery(".stm-no-available-adds-overlay, .stm-no-available-adds").removeClass("hidden");';
                  $field_limit .= 'jQuery(".stm-no-available-adds-overlay").click(function(){';
                  $field_limit .= 'jQuery(".stm-no-available-adds-overlay, .stm-no-available-adds").addClass("hidden")';
                  $field_limit .= '});';
                  $field_limit .= '});';
                  wp_add_inline_script('stm-theme-scripts', $field_limit);
                }
              }
            }
          }
        }
      }

      if (!empty($_GET['stmc_move_trash_car']) && wp_verify_nonce($_GET['_wpnonce'], 'stmc_move_trash_car')) {
        $car = intval($_GET['stmc_move_trash_car']);
        $author = get_post_meta($car, 'stm_car_user', true);
        $user   = wp_get_current_user();

        if (current_user_can('manage_options') || (!empty($author) && intval($user->ID) !== 0 && intval($author) === intval($user->ID))) {
          if (in_array(get_post_type($car), $listings_post_types, true)) {
            do_action('remove_car_from_all', $car);

            if ('draft' === get_post_status($car) || 'pending' === get_post_status($car)) {
              if (class_exists('\MotorsVehiclesListing\Features\MultiplePlan')) {
                \MotorsVehiclesListing\Features\MultiplePlan::updateListingStatus($car, 'trash');
              }

              // wp_trash_post($car, false);

              global $wpdb;
              $wpdb->update($wpdb->prefix . 'posts', ['post_status' => 'trash'], ['ID' => $car]);

              wp_redirect($_SERVER['HTTP_REFERER']);
            }
          }
        }
      }
    }
  }

  add_action('wp', 'stmc_edit_delete_user_car');
}

function stmc_butterbean_save_post($post_id) {
 //var_dump($_POST).die();
  $post_types = [apply_filters('stm_listings_post_type', 'listings')];
  $post_type = get_post_type($post_id);

  if (stm_is_multilisting()) {
    $slugs = STMMultiListing::stm_get_listing_type_slugs();

    if (!empty($slugs)) {
      $post_types = array_merge($post_types, $slugs);
    }
  }

  // stop if not saving STM listing
  if (!in_array($post_type, $post_types)) {
    return;
  }

  do_action('motors_butterbean_save_post', $post_id);

  // multilisting ready post type slug fix for car manager
  $manager_slug = 'stm_car';

  if ($post_type != apply_filters('stm_listings_post_type', 'listings')) {
    $manager_slug = $post_type;
  }

  // prettify butterbean post requests
  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_price'])) {
    $request_real_price = $_POST['butterbean_' . $manager_slug . '_manager_setting_price'];
  }

  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_sale_price'])) {
    $request_sale_price = $_POST['butterbean_' . $manager_slug . '_manager_setting_sale_price'];
  }

  // if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_currency'])) {
  //   $request_currency = $_POST['butterbean_' . $manager_slug . '_manager_setting_currency'];
  // }

  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_rent_price'])) {
    $request_rent_price = $_POST['butterbean_' . $manager_slug . '_manager_setting_rent_price'];
  }

  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_sale_rent_price'])) {
    $reqeust_rent_sale_price = $_POST['butterbean_' . $manager_slug . '_manager_setting_sale_rent_price'];
  }

  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_stm_car_views'])) {
    $request_car_views = $_POST['butterbean_' . $manager_slug . '_manager_setting_stm_car_views'];
  }

  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_stm_phone_reveals'])) {
    $request_phone_reveals = $_POST['butterbean_' . $manager_slug . '_manager_setting_stm_phone_reveals'];
  }

  if (isset($_POST['butterbean_' . $manager_slug . '_manager_setting_stm_car_user'])) {
    $request_car_manager = $_POST['butterbean_' . $manager_slug . '_manager_setting_stm_car_user'];
  }

  if (!empty($request_real_price) || !empty($request_sale_price)) {
    $price = (!empty($request_sale_price)) ? $request_sale_price : $request_real_price;
  }

  // when listing saved from frontend
  if (!empty($_POST['stm_car_sale_price']) || !empty($_POST['stm_car_price'])) {
    $price = (!empty($_POST['stm_car_sale_price'])) ? $_POST['stm_car_sale_price'] : $_POST['stm_car_price'];
  }

  // rent price is only for motors rental layouts
  if (!empty($request_rent_price)) {
    $rent_price = $request_rent_price;
  }

  if (!empty($reqeust_rent_sale_price)) {
    $rent_sale_price = $reqeust_rent_sale_price;
  }

  // genuine prices are used programmatically, in things like sorting and filtering
  if (!empty($price)) {
    // update_post_meta($post_id, 'stm_genuine_price', $price);
    // update_post_meta($post_id, 'stm_genuine_price', intval(str_replace(' ', '', $price)));

    // if (!empty($request_currency)) {
    // if (!empty($_POST['stmc_currency'])) {
    if (!empty($_POST['stmc_currency'])) {
      $price = apply_filters('convert_price_to_default_currency', intval(str_replace(' ', '', $price)), $_POST['stmc_currency']);

      update_post_meta($post_id, 'stm_genuine_price', $price);
      // } else if (!empty($request_currency)) {
      //   $price = apply_filters('convert_price_to_default_currency', intval(str_replace(' ', '', $price)), $request_currency);

      //   update_post_meta($post_id, 'price', $price);
      //   update_post_meta($post_id, 'stm_genuine_price', $price);
    } else {
      update_post_meta($post_id, 'stm_genuine_price', intval(str_replace(' ', '', $price)));
    }
  }

  if (!empty($rent_price)) {
    update_post_meta($post_id, 'rent_price', $rent_price);
  }

  if (!empty($rent_sale_price)) {
    update_post_meta($post_id, 'sale_rent_price', $rent_sale_price);
  }

  // manage resetting car views
//   if (empty($request_car_views)) {
//     stm_delete_statistics_data($post_id, 'car');
//   }

  // manage resetting phone views
//   if (empty($request_phone_reveals)) {
//     stm_delete_statistics_data($post_id, 'phone');
//   }

  // change author when owner changed
  if (!empty($request_car_manager)) {
    $author_id = get_post_field('post_author', $post_id);
    if ($author_id != $request_car_manager) {
      wp_update_post(['ID' => $post_id, 'post_author' => $request_car_manager]);
    }
  }
	// by MH 
	if (!empty($_POST['stm_f_s']['make'])) {
    $make = sanitize_text_field($_POST['stm_f_s']['make']);
	 update_post_meta($post_id, "brand", $make);
    }
	if (!empty($_POST['stm_f_s']['serie'])) {
    $serie = sanitize_text_field($_POST['stm_f_s']['serie']);
	 update_post_meta($post_id, "model", $serie);
    }
	if (!empty($_POST['stm_f_s']['body'])) {
    $body = sanitize_text_field($_POST['stm_f_s']['body']);
	 update_post_meta($post_id, "design", $body);
    }
	if (!empty($_POST['stm_f_s']['ca_pre_year'])) {
    $ca_pre_year = sanitize_text_field($_POST['stm_f_s']['ca_pre_year']);
	 update_post_meta($post_id, "year", $ca_pre_year);
    }
	if (!empty($_POST['stm_f_s']['mileage'])) {
    $mileage = sanitize_text_field($_POST['stm_f_s']['mileage']);
	 update_post_meta($post_id, "mileage", $mileage);
    }
	if (!empty($_POST['stm_f_s']['fuel'])) {
    $fuel = sanitize_text_field($_POST['stm_f_s']['fuel']);
	 update_post_meta($post_id, "fuel_type", $fuel);
    }
	if (!empty($_POST['stm_f_s']['engine'])) {
    $engine = sanitize_text_field($_POST['stm_f_s']['engine']);
	 update_post_meta($post_id, "engine", $engine);
    }
	if (!empty($_POST['stm_f_s']['performance'])) {
    $performance = sanitize_text_field($_POST['stm_f_s']['performance']);
	 update_post_meta($post_id, "power", $performance);
    }
	if (!empty($_POST['stm_f_s']['transmission'])) {
    $transmission = sanitize_text_field($_POST['stm_f_s']['transmission']);
	 update_post_meta($post_id, "transmission", $transmission);
    }
	if (!empty($_POST['stm_f_s']['drive'])) {
    $drive = sanitize_text_field($_POST['stm_f_s']['drive']);
	 update_post_meta($post_id, "drive", $drive);
    }
	if (!empty($_POST['stm_f_s']['exterior_pre_color'])) {
    $exterior_pre_color = sanitize_text_field($_POST['stm_f_s']['exterior_pre_color']);
	 update_post_meta($post_id, "exterior_pre_color", $exterior_pre_color);
    }
	if (!empty($_POST['stm_f_s']['interior_pre_color'])) {
    $interior_pre_color = sanitize_text_field($_POST['stm_f_s']['interior_pre_color']);
	 update_post_meta($post_id, "interior_pre_color", $interior_pre_color);
    }
// 		if (!empty($_POST['stm_f_s']['document-type'])) {
//     $document_type = sanitize_text_field($_POST['stm_f_s']['document-type']);
// 	 update_post_meta($post_id, "document-type", $document_type);
//     }
	// Ensure this only runs for the 'listings' post type
    $post_types = [apply_filters('stm_listings_post_type', 'listings')];
    $post_type = get_post_type($post_id);

//     if (in_array($post_type, $post_types) && !(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)) {
//           $current_title = get_the_title($post_id);

//     // Add custom text before or after the current title
//     $new_title = $current_title . ' - Special Offer test'; // Append text


//     // Update the post title in the database
//     wp_update_post([
//         'ID' => $post_id,
//         'post_title' => $new_title,
//     ]);
//     }

	
}
add_action('save_post', 'stmc_butterbean_save_post', 100, 1);

function stmc_save_genuine_price($post_id) {
  $post_type = get_post_type($post_id);

  if (stm_listings_post_type() != $post_type) {
    return;
  }

  $price = $sale_price = '';

  if (isset($_POST['butterbean_stm_car_manager_setting_price'])) {
    $price = sanitize_text_field($_POST['butterbean_stm_car_manager_setting_price']);
  }

  if (isset($_POST['butterbean_stm_car_manager_setting_sale_price'])) {
    $sale_price = sanitize_text_field($_POST['butterbean_stm_car_manager_setting_sale_price']);
  }

  // if (isset($_POST['butterbean_stm_car_manager_setting_currency'])) {
  //   $currency = sanitize_text_field($_POST['butterbean_stm_car_manager_setting_currency']);
  // }

  if (!empty($sale_price)) {
    $price = $sale_price;
  }

  if (!empty($price)) {
    // update_post_meta($post_id, 'stm_genuine_price', intval(str_replace(' ', '', $price)));

    if (!empty($_POST['stmc_currency'])) {
      $price = apply_filters('convert_price_to_default_currency', intval(str_replace(' ', '', $price)), $_POST['stmc_currency']);

      update_post_meta($post_id, 'stm_genuine_price', $price);
      // } else if (!empty($currency)) {
      //   $price = apply_filters('convert_price_to_default_currency', intval(str_replace(' ', '', $price)), $currency);

      //   update_post_meta($post_id, 'price', $price);
      //   update_post_meta($post_id, 'stm_genuine_price', $price);
    } else {
      update_post_meta($post_id, 'stm_genuine_price', intval(str_replace(' ', '', $price)));
    }
  }
}
add_action('save_post', 'stmc_save_genuine_price', 100, 1);

function stmc_listings_add_car_script() {
  wp_register_style('motors-add-listing', STM_LISTINGS_URL . '/assets/css/frontend/add-listing.css', null, STM_LISTINGS_V);
  // wp_register_script('motors-add-listing', STM_LISTINGS_URL . '/assets/js/frontend/add-listing.js', array('jquery', 'jquery-ui-droppable'), STM_LISTINGS_V, true);
  wp_register_script('motors-add-listing', get_stylesheet_directory_uri() . '/assets/js/frontend/add-listing.js', array('jquery', 'jquery-ui-droppable'), STM_LISTINGS_V, true);

  $max_file_size = apply_filters('stm_listing_media_upload_size', 1024 * 1024 * 10); // 10 MB is the highest media upload here
  $limits        = apply_filters(
    'stm_get_post_limits',
    array(
      'premoderation' => true,
      'posts_allowed' => 0,
      'posts'         => 0,
      'images'        => 0,
      'role'          => 'user',
    ),
    get_current_user_id()
  );
  $crop          = apply_filters('stm_me_get_nuxy_mod', false, 'user_image_crop_checkbox');
  $width         = apply_filters('stm_me_get_nuxy_mod', 800, 'gallery_image_width');
  $height        = apply_filters('stm_me_get_nuxy_mod', 600, 'gallery_image_height');

  // $_image_upload_script = "
  //       var stm_image_upload_settings = {
  //           messages: {
  //               ajax_error: '" . esc_html__('Some error occurred, try again later', 'motors-child') . "',
  //               wait_upload: '" . sprintf(
  //   /* translators: %s: uploading image dotted */
  //   esc_html__('Wait, uploading image %s', 'motors-child'),
  //   '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  // ) . "',
  //               format: '" . esc_html__('Sorry, you are trying to upload the wrong image format:', 'motors-child') . "',
  //               large: '" . esc_html__('Sorry, image is too large:', 'motors-child') . "',
  //               rendering: '" . sprintf(
  //   /* translators: %s: rendering image dotted */
  //   esc_html__('Wait, rendering image %s', 'motors-child'),
  //   '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  // ) . "',
  //               optimizing_image: '" . sprintf(
  //   /* translators: %s: optimized image dotted */
  //   esc_html__('Wait, the image is being optimized %s', 'motors-child'),
  //   '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  // ) . "',
  //               limit: '" . sprintf(
  //   /* translators: %d: images limit */
  //   esc_html__('Sorry, you can upload only %d images per add', 'motors-child'),
  //   $limits['images']
  // ) . "'
  //           },
  //           size: '" . $max_file_size . "',
  //           upload_limit: {
  //               max: '" . absint($limits['images']) . "',
  //           },
  //           cropping: {
  //               enable: '" . $crop . "',
  //               width: '" . $width . "',
  //               height: '" . $height . "',
  //           }
  //       }
  //   ";

  $_image_upload_script = "
        var stm_image_upload_settings = {
            messages: {
                ajax_error: 'Valamilyen hiba történt, próbáld meg később újra!',
                wait_upload: '" . sprintf(
    /* translators: %s: uploading image dotted */
    'Várj, a(z) %s kép feltöltése folyamatban van',
    '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  ) . "',
                format: 'Sajnáljuk, a képformátum nem megfelelő a feltöltéshez:',
                large: 'Sajnáljuk, a kép túl nagy:',
                rendering: '" . sprintf(
    /* translators: %s: rendering image dotted */
    'Várj, a kép feldolgozása folyamatban: %s',
    '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  ) . "',
                optimizing_image: '" . sprintf(
    /* translators: %s: optimized image dotted */
    'Várj, a kép optimalizálása folyamatban van: %s',
    '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  ) . "',
                limit: '" . sprintf(
    /* translators: %d: images limit */
    'Sajnáljuk, csak %d képet tölthetsz fel hirdetésenként.',
    $limits['images']
  ) . "'
            },
            size: '" . $max_file_size . "',
            upload_limit: {
                max: '" . absint($limits['images']) . "',
            },
            cropping: {
                enable: '" . $crop . "',
                width: '" . $width . "',
                height: '" . $height . "',
            }
        }
    ";

  wp_add_inline_script('motors-add-listing', $_image_upload_script, 'before');

  // $_document_upload_script = "
  //       var stm_document_upload_settings = {
  //           pdfIcon: '" . get_stylesheet_directory_uri() . '/assets/images/pdfIcon.png' . "',
  //           messages: {
  //               ajax_error: '" . esc_html__('Some error occurred, try again later', 'motors-child') . "',
  //               wait_upload: '" . sprintf(
  //   /* translators: %s: uploading document dotted */
  //   esc_html__('Wait, uploading document %s', 'motors-child'),
  //   '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  // ) . "',
  //               format: '" . esc_html__('Sorry, you are trying to upload the wrong document format:', 'motors-child') . "',
  //               large: '" . esc_html__('Sorry, document is too large:', 'motors-child') . "',
  //               rendering: '" . sprintf(
  //   /* translators: %s: rendering document dotted */
  //   esc_html__('Wait, rendering document %s', 'motors-child'),
  //   '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  // ) . "',
  //               optimizing_image: '" . sprintf(
  //   /* translators: %s: optimized document dotted */
  //   esc_html__('Wait, the document is being optimized %s', 'motors-child'),
  //   '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  // ) . "',
  //               limit: '" . sprintf(
  //   /* translators: %d: documents limit */
  //   esc_html__('Sorry, you can upload only %d documents per add', 'motors-child'),
  //   $limits['images']
  // ) . "'
  //           },
  //           size: '" . $max_file_size . "',
  //           upload_limit: {
  //               max: '" . absint($limits['images']) . "',
  //           },
  //           cropping: {
  //               enable: '" . $crop . "',
  //               width: '" . $width . "',
  //               height: '" . $height . "',
  //           }
  //       }
  //   ";

  $_document_upload_script = "
        var stm_document_upload_settings = {
            pdfIcon: '" . get_stylesheet_directory_uri() . '/assets/images/pdfIcon.png' . "',
            messages: {
                ajax_error: 'Valamilyen hiba történt, próbáld meg később újra!',
                wait_upload: '" . sprintf(
    /* translators: %s: uploading document dotted */
    'Várj, a dokumentum feltöltése folyamatban van: %s',
    '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  ) . "',
                format: 'Sajnáljuk, a dokumentumformátum nem megfelelő a feltöltéshez:',
                large: 'Sajnáljuk, a dokumentum túl nagy:',
                rendering: '" . sprintf(
    /* translators: %s: rendering document dotted */
    'Várj, a dokumentum feldolgozása folyamatban: %s',
    '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  ) . "',
                optimizing_image: '" . sprintf(
    /* translators: %s: optimized document dotted */
    'Várj, a dokumentum optimalizálása folyamatban van: %s',
    '<strong class="stm-progress-bar__dotted"><span>.</span><span>.</span><span>.</span></strong>'
  ) . "',
                limit: '" . sprintf(
    /* translators: %d: documents limit */
    'Sajnáljuk, csak %d dokumentumot tölthetsz fel hirdetésenként.',
    $limits['images']
  ) . "'
            },
            size: '" . $max_file_size . "',
            upload_limit: {
                max: '" . absint($limits['images']) . "',
            },
            cropping: {
                enable: '" . $crop . "',
                width: '" . $width . "',
                height: '" . $height . "',
            }
        }
    ";

  wp_add_inline_script('motors-add-listing', $_document_upload_script, 'before');

  //Progressbar
  wp_register_style('progress', STM_LISTINGS_URL . '/assets/css/progress.css', array('motors-add-listing'), STM_LISTINGS_V);
  wp_register_script('progressbar-layui', STM_LISTINGS_URL . '/assets/js/progressbar/layui.min.js', array('jquery', 'motors-add-listing'), STM_LISTINGS_V, true);
  wp_register_script('progressbar', STM_LISTINGS_URL . '/assets/js/progressbar/jquery-progress-lgh.js', array('progressbar-layui'), STM_LISTINGS_V, true);
}
add_action('stmc_listings_add_car_script', 'stmc_listings_add_car_script');

if (!function_exists('stmc_get_sort_options_html')) {
  function stmc_get_sort_options_html() {
    $default_sort       = apply_filters('stm_get_default_sort_option', 'date_high');
    $currently_selected = apply_filters('stm_listings_input', $default_sort, 'sort_order');
    // $sort_args          = apply_filters('stm_get_sort_options_array', array());

    $newest_first_label = 'legújabb elöl';
    $oldest_first_label = 'legrégebbi elöl';
    $least_first_label = 'legkevesebb elöl';
    $most_first_label = 'legtöbb elöl';

    $sort_args['price_high'] = __('Price', 'motors-child') . ': ' . $most_first_label;
    $sort_args['price_low'] = __('Price', 'motors-child') . ': ' . $least_first_label;

    $sort_args['mileage_high'] = __('Mileage', 'motors-child') . ': ' . $most_first_label;
    $sort_args['mileage_low'] = __('Mileage', 'motors-child') . ': ' . $least_first_label;

    $sort_args['ca-year_high'] = __('Year', 'motors-child') . ': ' . $newest_first_label;
    $sort_args['ca-year_low'] = __('Year', 'motors-child') . ': ' . $oldest_first_label;

    $sort_args['date_high'] = 'Dátum: ' . $newest_first_label;
    $sort_args['date_low'] = 'Dátum: ' . $oldest_first_label;

    $html = '';

    foreach ($sort_args as $slug => $label) {
      $selected = ($slug === $currently_selected) ? ' selected' : '';
      $html .= '<option value="' . $slug . '" ' . $selected . '>' . $label . '</option>';
    }

    return $html;
  }

  add_filter('stmc_get_sort_options_html', 'stmc_get_sort_options_html');
}

// if (!function_exists('getConvertPrice')) {
//   function getConvertPrice($price) {
//     if (isset($_COOKIE['stm_current_currency'])) {
//       $cookie = explode('-', sanitize_text_field($_COOKIE['stm_current_currency']));
//       $conversion_rate = (!empty($cookie[1])) ? $cookie[1] : 1;
//       $conversion_rate = str_replace(',', '.', $conversion_rate);

//       if (is_string($price)) {
//         $price = (int) $price;
//       }

//       if (is_string($conversion_rate)) {
//         $conversion_rate = (float) $conversion_rate;
//       }

//       if (is_numeric($price) && is_numeric($conversion_rate)) {
//         $price = ($price * $conversion_rate);
//       }

//       $price = number_format((float) $price, 0, '.', '');
//     }

//     return $price;
//   }

//   add_filter('get_convert_price', 'getConvertPrice');
// }

// add_action('wp', 'stmc_listings_template_actions');
function stmc_listings_template_actions() {
  $action = apply_filters('stm_listings_input', null, 'ajax_action');

  if ($action) {
    check_ajax_referer('stm_security_nonce', 'security');

    define('DOING_AJAX', true);

    switch ($action) {
      case 'listings-result':
        $nav_type = (!empty($_GET['navigation_type'])) ? $_GET['navigation_type'] : null;
        $source   = (!empty($_GET['posts_per_page'])) ? array('posts_per_page' => $_GET['posts_per_page']) : null;

        // if request is for multilisting post types
        if (stm_is_multilisting() && !empty($_GET['posttype']) && !in_array($_GET['posttype'], array('undefined', apply_filters('stm_listings_post_type', 'listings')), true)) {
          set_query_var('listings_type', $_GET['posttype']);
          HooksMultiListing::stm_listings_attributes_filter(array('slug' => $_GET['posttype']));
        }

        stm_listings_ajax_results($source, null, $nav_type);

        break;
      case 'listings-result-load':
        $nav_type = (!empty($_GET['navigation_type'])) ? $_GET['navigation_type'] : null;
        $source   = (!empty($_GET['posts_per_page'])) ? array('posts_per_page' => $_GET['posts_per_page']) : null;
        $source   = (!empty($_GET['offset'])) ? array('offset' => ($_GET['offset'] * $_GET['posts_per_page'])) : $source;

        stmc_listings_items_ajax_results($source, null, $nav_type);

        break;
      case 'listings-sold':
        stm_listings_ajax_results(array('sold_car' => 'on'), 'sold_car', null);
        break;
      case 'listings-binding':
        stmc_listings_binding_results();
        // stm_listings_binding_results();
        break;
      case 'listings-items':
        stm_listings_items();
        break;
      case 'stm_load_dealers_list':
        stm_load_dealers_list();
        break;
    }
  }
}

function stmc_listings_binding_results() {
  $r = apply_filters('stmc_listings_filter_func', null);

  $fragments = apply_filters('stm_listings_input', null, 'fragments');

  if (!empty($fragments)) {
    $fragments = array_filter(explode(',', $fragments));
  }

  $r = apply_filters('stmc_listings_binding_results', $r);

  if ($fragments) {
    $r = array_intersect_key($r, array_flip($fragments));
  }

  wp_send_json($r, 200);
  exit;
}

if (!function_exists('stmc_listings_filter_config')) {
  function stmc_listings_filter($source = null, $hide_empty = false) {
    $query = stmc_listings_query($source);

    $total   = $query->found_posts;
    $filters = \MotorsVehiclesListing\Helper\OptionsHelper::get_all_listing_categories_by_option(array('use_on_car_filter' => true), true);

    $filter_helper = new \MotorsVehiclesListing\Helper\FilterHelper();
    $options       = $filter_helper->get_all_filter_data_with_options($hide_empty);

    $url     = '';
    $compact = compact('options', 'filters', 'total', 'url');

    if (isset($_GET['listing_type']) && 'with_review' === $_GET['listing_type']) {
      $listings = array();
      foreach ($query->posts as $listing) {
        $listings[] = $listing->ID;
      }
      $compact = compact('options', 'filters', 'total', 'url', 'listings');
    }

    if (isset($_GET['result_with_posts'])) {
      $filter_params = explode(',', $_GET['filter-params']);
      $fp            = '';
      foreach ($filter_params as $k => $val) {
        $get = (true === apply_filters('stm_is_listing_price_field', $val)) ? 'max_' . $val : $val;
        if (isset($_GET[$get]) && ! empty($_GET[$get])) {

          if (empty($fp)) {
            $fp .= $filters[$val]['single_name'];
          } elseif (!empty($fp) && 0 !== $k && (count($filter_params) - 1) !== $k) {
            $fp .= ', ' . $filters[$val]['single_name'];
          } elseif ($k >= 1 && !empty($fp)) {
            $fp .= esc_html__(' and ', 'stm_vehicles_listing') . $filters[$val]['single_name'];
          }
        }
      }

      if (! empty($fp)) {
        $fp = esc_html__('By ', 'stm_vehicles_listing') . $fp;
      }

      $posts   = add_review_info_to_listing($query->posts);
      $compact = compact('options', 'filters', 'total', 'url', 'posts', 'fp');
    }

    if (isset($_GET['offset'])) {
      $result_count = count($query->get_posts());
      $offset       = $_GET['offset'] + 1;
      if ($offset * $_GET['posts_per_page'] <= $total) {
        $offset = ($offset * $_GET['posts_per_page'] >= $total) ? 0 : $offset;

        $compact = compact('options', 'filters', 'total', 'url', 'posts', 'offset', 'fp', 'result_count');
      }
    }

    return apply_filters('stmc_listings_filter', $compact);
  }

  add_filter('stmc_listings_filter_func', 'stmc_listings_filter', 10, 2);
}

function stmc_listings_query($source = null) {
  $new_query = '';

  if (isset($GLOBALS['listings_query']) && is_null($source)) {
    $new_query = $GLOBALS['listings_query'];
  } else {
    $query_attr = _stmc_listings_build_query_args(
      array(
        'paged' => stm_listings_paged_var(),
      ),
      $source
    );

    if (!empty($source)) {
      foreach ($source as $k => $val) {
        $query_attr[$k] = $val;
      }
    }

    $new_query = new WP_Query($query_attr);

    $GLOBALS['listings_query'] = $new_query;
  }

  return $new_query;
}

add_filter('stmc_listings_query', 'stmc_listings_query', 10, 1);

function _stmc_listings_build_query_args($args = null, $source = null) {
  $listing_atts = stm_listings_attributes(array('key_by' => 'slug'));
  $sanitized    = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  if (!empty($sanitized['taxonomy']) && !empty($listing_atts[$sanitized['taxonomy']])) {
    $sanitized[$sanitized['taxonomy']] = $sanitized['term'];
    unset($sanitized['taxonomy']);
    unset($sanitized['term']);
  }

  if (empty($source)) {
    $source = $sanitized;
  } else {
    if (!empty($sanitized)) {
      $source = array_merge($source, $sanitized);
    }
  }

  $args['post_type'] = apply_filters('stm_listings_post_type', 'listings');

  $args['order']   = 'DESC';
  $args['orderby'] = 'date';

  foreach ($listing_atts as $attribute => $filter_option) {
    if ($filter_option['numeric']) {
      // Compatibility for min_
      if (!empty($source['min_' . $attribute])) {
        $source[$attribute] = array('min' => $source['min_' . $attribute]);
      }

      // Compatibility for max_
      if (!empty($source['max_' . $attribute])) {
        $maxArr = array('max' => $source['max_' . $attribute]);
        $source[$attribute] = (isset($source[$attribute]['min'])) ? array_merge($source[$attribute], $maxArr) : $maxArr;
      }
    }

    if (empty($source[$attribute])) {
      continue;
    }

    $_value = $source[$attribute];

    if (!is_array($_value) && $filter_option['numeric']) {
      if (strpos(trim($_value, '-'), '-') !== false) {
        $_value = explode('-', $_value);
        $_value = array(
          'min' => $_value[0],
          'max' => $_value[1],
        );
      } elseif (strpos($_value, '>') === 0) {
        $_value = array(
          'min' => str_replace('>', '', $_value),
        );
      } elseif (strpos($_value, '<') === 0) {
        $_value = array(
          'max' => str_replace('<', '', $_value),
        );
      }
    }

    if (!is_array($_value)) {
      // Exact value
      $args['tax_query'][] = array(
        'taxonomy' => $attribute,
        'field'    => 'slug',
        'terms'    => (array) $_value,
      );
      continue;
    }

    if (!empty($_value['min']) || !empty($_value['max'])) {
      $between = array(0, 9999999999);

      if ('price' === $attribute || (isset($filter_option['listing_price_field']) && !empty($filter_option['listing_price_field']))) {
        if (isset($_value['min'])) {
          $between[0] = stm_convert_to_normal_price($_value['min']);
        }

        if (isset($_value['max'])) {
          $between[1] = stm_convert_to_normal_price($_value['max']);
        }

        $args['meta_query'][] = array(
          array(
            'key'     => 'stm_genuine_price',
            'value'   => $between,
            'type'    => 'DECIMAL',
            'compare' => 'BETWEEN',
          ),
        );

        continue;
      }

      if (isset($_value['min'])) {
        $between[0] = $_value['min'];
      }

      if (isset($_value['max'])) {
        $between[1] = $_value['max'];
      }

      // Range condition
      $args['meta_query'][] = array(
        'key'     => $attribute,
        'value'   => $between,
        'type'    => 'DECIMAL',
        'compare' => 'BETWEEN',
      );
    } elseif (array_filter($_value)) {
      // Multiple values
      $args['tax_query'][] = array(
        'taxonomy' => $attribute,
        'terms'    => $_value,
        'field'    => 'slug',
      );
    }
  }

  $enable_distance = apply_filters('motors_vl_get_nuxy_mod', true, 'enable_distance_search');

  if (!$enable_distance) {
    $location_field_key = 'stm_location_address';

    if (!isset($source[$location_field_key]) && isset($_COOKIE[$location_field_key])) {
      if (!empty($source['ca_location']) && !empty($source['stm_lat']) && !empty($source['stm_lng'])) {
        $source[$location_field_key] = $_COOKIE[$location_field_key];
      }
    }

    if (isset($source[$location_field_key]) && ! isset($source['enable_distance_search'])) {
      $location_address = stm_sanitize_location_address($source[$location_field_key]);

      if (!empty($location_address)) {
        $meta_query = array();

        foreach ($location_address as $_item) {
          $meta_query[] = array(
            'key'   => sanitize_key('stm_listing_' . $_item['key']),
            'value' => sanitize_text_field($_item['value']),
          );
        }

        if (isset($args['meta_query']) && count($args['meta_query']) > 1) {
          $args['meta_query'] = array_merge($meta_query, $args['meta_query']);
        } else {
          $args['meta_query'] = $meta_query;
        }
      }
    }
  }

  if (isset($args['meta_query']) && count($args['meta_query']) > 1) {
    $args['meta_query'] = array_merge(array('relation' => 'AND'), $args['meta_query']);
  }

  if (! empty($source['popular']) && 'true' === $source['popular']) {
    $args['order']    = 'DESC';
    $args['orderby']  = 'meta_value_num';
    $args['meta_key'] = 'stm_car_views';
  }

  $metaKey = '';

  $default_sort = apply_filters('stm_get_default_sort_option', 'date_high');
  $sort_by      = (! empty($source['sort_order'])) ? $source['sort_order'] : $default_sort;

  if (sort_distance_nearby()) {
    $sort_by = 'distance_nearby';
  }

  $custom_sort_order  = '';
  $custom_meta_key    = '';
  $custom_price_field = false;

  if (strpos($sort_by, '_high') !== false) {
    $custom_sort_order = 'DESC';
    $custom_meta_key   = str_replace('_high', '', $sort_by);
    $custom_suffix     = 'high';
  } else {
    $custom_sort_order = 'ASC';
    $custom_meta_key   = str_replace('_low', '', $sort_by);
    $custom_suffix     = 'low';
  }

  if (stm_is_multilisting() && ! empty($custom_meta_key)) {
    $current_slug = STMMultiListing::stm_get_current_listing_slug();
    if (! empty($current_slug)) {
      $data = (array) get_option("stm_{$current_slug}_options", array());
      if (! empty($data)) {
        foreach ($data as $key => $arr) {
          if ($custom_meta_key === $arr['slug'] && true === $arr['listing_price_field']) {
            $sort_by = 'price_' . $custom_suffix;
          }
        }
      }
    }
  }

  if (! empty($sort_by)) {
    switch ($sort_by) {
      case 'price_low':
        $metaKey          = 'stm_genuine_price';
        $args['meta_key'] = 'stm_genuine_price';
        $args['orderby']  = 'meta_value_num';
        $args['order']    = 'ASC';
        break;
      case 'price_high':
        $metaKey          = 'stm_genuine_price';
        $args['meta_key'] = 'stm_genuine_price';
        $args['orderby']  = 'meta_value_num';
        $args['order']    = 'DESC';
        break;
      case 'date_low':
        $args['order']   = 'ASC';
        $args['orderby'] = 'date';
        break;
      case 'date_high':
        $args['order']   = 'DESC';
        $args['orderby'] = 'date';
        break;
      case 'mileage_low':
        $metaKey          = 'mileage';
        $args['order']    = 'ASC';
        $args['orderby']  = 'meta_value_num';
        $args['meta_key'] = 'mileage';
        break;
      case 'mileage_high':
        $metaKey          = 'mileage';
        $args['order']    = 'DESC';
        $args['orderby']  = 'meta_value_num';
        $args['meta_key'] = 'mileage';
        break;
      case 'distance_nearby':
        $args['order']   = 'ASC';
        $args['orderby'] = 'stm_distance';
        break;
      default:
        $args['meta_key'] = $custom_meta_key;
        $args['orderby']  = 'meta_value_num';
        $args['order']    = $custom_sort_order;
    }
  }

  $args['sold_car'] = 'off';

  if (apply_filters('stm_sold_status_enabled', false)) {
    $_sold_meta_key   = 'car_mark_as_sold';
    $_sold_meta_query = array(
      array(
        'key'     => $_sold_meta_key,
        'value'   => 'on',
        'compare' => '=',
      ),
    );
    $_listing_status  = (!empty($source['listing_status'])) ? $source['listing_status'] : '';
    $show_sold        = apply_filters('motors_vl_get_nuxy_mod', false, 'show_sold_listings');

    if (!empty($source['sold_car'])) {
      $args['sold_car'] = 'on';
    } elseif ('active' === $_listing_status || empty($_listing_status)) {
      $_sold_meta_query = reset($_sold_meta_query);

      $_sold_meta_query['value'] = '';

      $_sold_meta_query = array(
        'relation' => 'OR',
        $_sold_meta_query,
        array(
          'key'         => $_sold_meta_key,
          'compare_key' => 'NOT EXISTS',
        ),
      );
    }

    if ($show_sold && empty($_listing_status) && empty($source['sold_car'])) {
      $_sold_meta_query = array();
    }

    if (!empty($_sold_meta_query)) {
      $args['meta_query'][] = $_sold_meta_query;
    }
  }

  $args['meta_query_count'][] = (isset($args['meta_query'])) ? $args['meta_query'] : array();

  if (!empty($source['listing_type']) && 'with_review' === $source['listing_type']) {
    $args['meta_query'][] = array(
      array(
        'key'     => 'has_review_car',
        'compare' => 'EXISTS',
      ),
    );
  }

  if (! empty($source['posts_per_page'])) {
    $args['posts_per_page'] = $source['posts_per_page'];
  }

  if (! empty($source['offset']) && ! empty($source['posts_per_page'])) {
    $args['offset'] = $source['offset'] * $source['posts_per_page'];
  }

  // Enables adding location conditions
  $args['filter_location'] = true;

  $blog_id = get_current_blog_id();

  // later used in STM Inventory Search Results shortcode

  // search results back link
  $link_get = $sanitized;

  if (isset($link_get['ajax_action']) && ! empty($link_get['ajax_action'])) {
    unset($link_get['ajax_action']);
  }

  $inventory_link = add_query_arg($link_get, get_the_permalink(apply_filters('stm_listings_user_defined_filter_page', '')));

  if (isset($_COOKIE['stm_visitor_' . $blog_id])) {
    $fake_id         = $_COOKIE['stm_visitor_' . $blog_id];
    $query_post_type = (! empty($source['posttype']) && 'listings' !== $source['posttype'] && 'undefined' !== $source['posttype']) ? $source['posttype'] . '_' : '';
    set_transient('stm_last_query_args_' . $query_post_type . $fake_id, $args, HOUR_IN_SECONDS);
    set_transient('stm_last_query_link_' . $query_post_type . $fake_id, $inventory_link, HOUR_IN_SECONDS);
  }

  $args['stm_keywords']         = sanitize_text_field(apply_filters('stm_listings_input', null, 'stm_keywords'));
  $args['stm_location_address'] = sanitize_text_field(apply_filters('stm_listings_input', null, 'stm_location_address'));

  return apply_filters('stmc_listings_build_query_args', $args, $source);
}

add_filter('_stmc_listings_build_query_args', '_stmc_listings_build_query_args', 10, 2);


// if (!function_exists('stmc_convert_to_normal_price')) {
//   function stmc_convert_to_normal_price($price) {
//     if (isset($_COOKIE['stm_current_currency'])) {
//       $default_currency = get_option('price_currency', '$');
//       $cookie = explode('-', $_COOKIE['stm_current_currency']);
//       $conversion_rate = (!empty($cookie[1])) ? $cookie[1] : 1;
//       $conversion_rate = str_replace(',', '.', $conversion_rate);

//       if (is_string($price)) {
//         $price = (int) $price;
//       }

//       if (is_string($conversion_rate)) {
//         $conversion_rate = (float) $conversion_rate;
//       }

//       if ($cookie[0] !== $default_currency) {
//         return $price / $conversion_rate;
//       }
//     }

//     return $price;
//   }
// }

if (!function_exists('stmc_output_multiple_currency_html')) {
  function stmc_output_multiple_currency_html() {
    $currency_list = apply_filters('motors_vl_get_nuxy_mod', '', 'currency_list');

    if (!empty($currency_list) && is_array($currency_list)) {
      $current_currency = '';

      if (isset($_COOKIE['stm_current_currency'])) {
        $mc               = explode('-', sanitize_text_field($_COOKIE['stm_current_currency']));
        $current_currency = $mc[0];
      }

      $currency[0] = apply_filters('motors_vl_get_nuxy_mod', 'USD', 'price_currency_name');
      $symbol[0]   = apply_filters('motors_vl_get_nuxy_mod', '$', 'price_currency');
      $to[0]       = '1';

      if (!empty($currency_list)) {
        foreach ($currency_list as $val) {
          if (!empty($val['currency']) && !empty($val['symbol']) && !empty($val['to'])) {
            $currency[] = trim($val['currency']);
            $symbol[]   = $val['symbol'];
            $to[]       = trim($val['to']);
          }
        }
      }

      // translators: %s: Selected currency.
      $currency_switcher_class = apply_filters('stm_currency_switcher_class', 'relative d-inline currency-switcher');
      $select_html             = '<div class="' . $currency_switcher_class . '">';
      $select_html            .= "<div class='stm-multiple-currency-wrap'>";
      $select_html            .= "<select data-class='stm-multi-currency' name='stm-multi-currency'>";
      $count_currency          = count($currency);

      for ($q = 0; $q < $count_currency; $q++) {
        $selected      = ($symbol[$q] === $current_currency) ? 'selected' : '';
        $val           = html_entity_decode($symbol[$q]) . '-' . $to[$q];
        $currencyTitle = $currency[$q];

        if (!isset($_COOKIE['stm_current_currency']) && 0 === $q || !empty($selected)) {
          $currencyTitle = $currency[$q];
        }

        $select_html .= "<option value='{$val}' " . $selected . ">{$currencyTitle}</option>";
      }

      $select_html .= '</select>';
      $select_html .= '</div>';
      $select_html .= '</div>';

      if (count($currency) > 1) {
        return wp_kses(
          $select_html,
          array(
            'select' => array(
              'data-translate' => array(),
              'data-class'     => array(),
              'name'           => array(),
            ),
            'option' => array(
              'value'    => array(),
              'selected' => array(),
            ),
            'div'    => array(
              'class' => array(),
            ),
          )
        );
      }
    }

    return false;
  }

  add_filter('stmc_output_multiple_currency_html', 'stmc_output_multiple_currency_html');
  add_shortcode('stmc_output_multiple_currency_html', 'stmc_output_multiple_currency_html');
}

if (!function_exists('convert_price_to_default_currency')) {
  function convert_price_to_default_currency($price, $currency) {
    if (empty($currency)) {
      return $price;
    }

    $currency_list = apply_filters('motors_vl_get_nuxy_mod', '', 'currency_list');

    if (!empty($currency_list)) {
      foreach ($currency_list as $list) {
        $list['currency'] = strtolower($list['currency']);

        if ($list['currency'] === $currency) {
          $conversion_rate = str_replace(',', '.', $list['to']);

          if (is_string($price)) {
            $price = (int) $price;
          }

          if (is_string($conversion_rate)) {
            $conversion_rate = (float) $conversion_rate;
          }

          $price = $price / $conversion_rate;
        }
      }
    }

    return (int) $price;
  }

  add_filter('convert_price_to_default_currency', 'convert_price_to_default_currency', 10, 2);
}

if (!function_exists('convert_price_to_specified_currency')) {
  function convert_price_to_specified_currency($price, $currency) {
    if (empty($currency)) {
      return $price;
    }

    $currency_list = apply_filters('motors_vl_get_nuxy_mod', '', 'currency_list');

    if (!empty($currency_list)) {
      foreach ($currency_list as $list) {
        $list['currency'] = strtolower($list['currency']);

        if ($list['currency'] === $currency) {
          $conversion_rate = str_replace(',', '.', $list['to']);

          if (is_string($price)) {
            $price = (int) $price;
          }

          if (is_string($conversion_rate)) {
            $conversion_rate = (float) $conversion_rate;
          }

          $price = $price * $conversion_rate;
        }
      }
    }

    return (int) $price;
  }

  add_filter('convert_price_to_specified_currency', 'convert_price_to_specified_currency', 10, 2);
}


if (!function_exists('convert_currency_symbol')) {
  function convert_currency_symbol($currency) {
    if (empty($currency)) {
      return $currency;
    }

    $symbol = '';
    $currency_list = apply_filters('motors_vl_get_nuxy_mod', '', 'currency_list');

    if (!empty($currency_list)) {
      foreach ($currency_list as $list) {
        $list['currency'] = strtolower($list['currency']);

        if ($list['currency'] === $currency) {
          $symbol = $list['symbol'];
        }
      }
    }

    return $symbol;
  }

  add_filter('convert_currency_symbol', 'convert_currency_symbol', 10, 2);
}

function stmc_listings_get_currency_list() {
  $currency_list = apply_filters('motors_vl_get_nuxy_mod', '', 'currency_list');

  $currencies = array(
    '' => '',
  );

  foreach ($currency_list as $currency) {
    $currencies[strtolower($currency['currency'])] = $currency['symbol'];
  }

  return $currencies;
}

// by MH
// add_filter('the_title', 'customize_listing_title', 10, 2);
// function customize_listing_title($title, $post_id) {
//     if ('listings' === get_post_type($post_id) && is_admin() === false) {
//         $make = get_post_meta($post_id, 'make', true);
//         $model = get_post_meta($post_id, 'model', true);
//         $year = get_post_meta($post_id, 'year', true);
//         $mileage = get_post_meta($post_id, 'mileage', true);

//         $title = "{$year} {$make} {$model} - {$mileage} miles";
//     }
//     return $title;
// }
add_filter('wp_insert_post_data', 'set_ad_to_pending', 10, 2);
function set_ad_to_pending($data, $postarr) {
    // Ensure this applies only to 'listings' post type
    if ($data['post_type'] === 'listings') {
        // Check if the current user is an admin
        if (!current_user_can('administrator')) {
            // If not an admin and trying to publish, set to pending
            if ($data['post_status'] === 'publish') {
                $data['post_status'] = 'pending';
            }
        }
    }

    return $data;
}
add_action('save_post_listings', 'notify_admin_on_new_ad', 10, 3);

function notify_admin_on_new_ad($post_id, $post, $update) {
    // Prevent triggering on updates or autosaves
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if ($update) {
        return;
    }

    // Prepare email details
    $admin_email = get_option('admin_email');
    $post_title = $post->post_title;
    $post_edit_link = get_edit_post_link($post_id);

    $subject = 'New Ad Submitted for Approval';
    $message = "A new ad has been submitted for approval:\n\n";
    $message .= "Title: $post_title\n";
    $message .= "Edit the ad: $post_edit_link\n";

    // Send email to admin
    wp_mail($admin_email, $subject, $message);
}
// code by uh 
function add_document_upload_field() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let registrationField = document.querySelector(".stm_registration_date");

            if (registrationField) {
                let docField = document.createElement("div");
                docField.classList.add("stm-form-1-quarter","stm_document_type");
                docField.innerHTML = `
                    <label for="document_type" class="stm-label">Okmány típusa <span style="color:red;">*</span></label>
                    <select name="document-type" id="document_type" required>
                        <option value="">Válassza ki az okmány típusát</option>
                        <option value="ervenyes-magyar-okmanyok">Érvényes magyar okmányok</option>
                        <option value="ervenyes-kulfoldi-okmanyok">Érvényes külföldi okmányok</option>
                        <option value="lejart-magyar-okmanyok">Lejárt magyar okmányok</option>
                        <option value="lejart-kulfoldi-okmanyok">Lejárt külföldi okmányok</option>
                        <option value="okmanyok-nelkul">Okmányok nélkül</option>
                        <option value="forgalombol-kivonva">Forgalomból kivonva</option>
                    </select>
                `;
                
                // Insert after .stm_registration_date div
                registrationField.insertAdjacentElement("afterend", docField);
            }
        });
    </script>
    <?php
}
add_action('wp_footer', 'add_document_upload_field');
// save document_type field for the new add creation 
function save_vehicle_document_type($post_id) {
    // Prevent WordPress auto-saves from overriding values
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // targeting only listing page form
    if (get_post_type($post_id) !== 'listings') return;

    // Verify user permission 
    if (is_user_logged_in() && !current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['document-type'])) {
        $document_type = sanitize_text_field($_POST['document-type']); 
        update_post_meta($post_id, 'document-type', $document_type); 
    }
}
add_action('save_post', 'save_vehicle_document_type');

// code by uh
function custom_inline_script() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
    const fuelDropdown = document.querySelector("select[name='stm_f_s[fuel]']");
    const engineDiv = document.getElementById("engine"); // Target the div

    if (fuelDropdown && engineDiv) {
        const engineInput = engineDiv.querySelector("input"); // Get input inside div
        const asteriskSup = engineDiv.querySelector(".stm-label sup");
// console.log(asteriskSup);
        jQuery(fuelDropdown).on("select2:select", function () {  
            if (fuelDropdown.value === "elektromos") {
				                    engineInput.setAttribute("disabled", "disabled");
                engineInput.removeAttribute("required");
                engineInput.required = false;
                   if (asteriskSup) {
                    asteriskSup.style.display = "none"; // Hide the asterisk
                   }
    
    engineInput.setCustomValidity("");
            } else {
				engineInput.removeAttribute("disabled");
                engineInput.setAttribute("required", "required");
                engineInput.required = true;
            }
        });
    }
});

    </script>
    <?php
}
add_action('wp_footer', 'custom_inline_script');
//code by uh
// code to show the document_type 
function add_document_type() {
    if (is_singular('listings')) { // Check if it's a single listing page
        global $post;
        $selected_value = get_post_meta($post->ID, 'document-type', true);
// define mapping array to show the data
$document_types = [
    'ervenyes-magyar-okmanyok'  => 'Érvényes magyar okmányok',
    'ervenyes-kulfoldi-okmanyok' => 'Érvényes külföldi okmányok',
    'lejart-magyar-okmanyok'     => 'Lejárt magyar okmányok',
    'lejart-kulfoldi-okmanyok'   => 'Lejárt külföldi okmányok',
    'okmanyok-nelkul'            => 'Okmányok nélkül',
    'forgalombol-kivonva'        => 'Forgalomból kivonva'
];
$document_label = $document_types[$selected_value] ?? '';
        ?>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let documentType = "<?php echo esc_js($document_label ?: 'Not specified'); ?>";
                let dataList = document.querySelector(".data-list-item"); // Find the existing list
                if (dataList) {
                    let newLi = document.createElement("li");
                    newLi.classList.add("data-list-item");
                    newLi.innerHTML = `
                        <span class="item-label">
                            <i class="stm-service-icon-vin_check"></i>
                            Okmány típusa
                        </span>
                        <span class="heading-font">${documentType}</span>
                    `;

                    // Append new `<li>` after the existing one
                    dataList.parentNode.appendChild(newLi);
                }
            });
        </script>
        <?php
    }
}
add_action('wp_footer', 'add_document_type'); // Inject JavaScript into footer
// code by uh 
// add document_field on comparison page

function add_document_type_row() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            setTimeout(function () {
                // Select the first .stm-compare-row and its first .compare-options div
                let firstCompareOptions = document.querySelector(".stm-compare-row .compare-options");

                    let tableBody = firstCompareOptions.querySelector("table tbody");
                        // Check if the row already exists to avoid duplication
                        if (!tableBody.querySelector(".compare-document-row")) {
                            tableBody.innerHTML += `
                                <tr class="compare-document-row">
                                    <td class="compare-value-hover compare-value-document"
                                        data-value="compare-value-document">
                                        <span>Okmány típusa</span>
                                    </td>
                                </tr>
                                    <tr class="compare-expiry-row">
                                    <td class="compare-value-hover compare-value-expiry"
                                        data-value="compare-value-expiry">
                                        <span>Műszaki lejárati dátuma</span>
                                    </td>
                                    </tr>
                            `;
                        
                        } else {
                        console.log("Table body not found inside first compare-options.");
		                }
            }, 1000); // Delay to ensure elements are loaded
        });
    </script>
    <?php
}
add_action('wp_footer', 'add_document_type_row');
// code to show value on comparison page 
function get_post_meta_ajax() {
    if (isset($_GET['post_id'])) {
        $post_id = intval($_GET['post_id']);
//         $meta_key = 'document_type'; // Change this to your actual meta key
//         $meta_value = get_post_meta($post_id, $meta_key, true);
        
//         if (empty($meta_value)) {
//             $meta_value = 'Nincs'; // Default if not found
//         }
        
//         wp_send_json_success(['document_type' => $meta_value]);
// Meta keys
        $meta_keys = ['document-type', 'registration_date'];
        $meta_values = [];

        foreach ($meta_keys as $key) {
            $meta_values[$key] = get_post_meta($post_id, $key, true);
            if (empty($meta_values[$key])) {
                $meta_values[$key] = 'Nincs'; // Default value if not found
            }
        }
        
        wp_send_json_success($meta_values);
    } else {
        wp_send_json_error(['message' => 'Post ID is missing']);
    }
}
add_action('wp_ajax_get_post_meta_ajax', 'get_post_meta_ajax');
add_action('wp_ajax_nopriv_get_post_meta_ajax', 'get_post_meta_ajax'); // Allow non-logged-in users
// adding function to call the post meta 
function inject_compare_values_script() {
    if (is_page('osszehasonlitas')) {
        ?>
        <script>
            function fetchPostMetaData() {
                console.log("Fetching post meta data...");

                let compareCols = document.querySelectorAll("[class*='compare-col-stm-']");
               
                compareCols.forEach(compareCol => {
                    let match = compareCol.className.match(/compare-col-stm-(\d+)/);
                    if (match && match[1]) {
                        let postId = match[1];

                        fetch(`/wp-admin/admin-ajax.php?action=get_post_meta_ajax&post_id=${postId}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    let documentType = data.data["document-type"] || 'Nincs';
                                    let stmRegistered = data.data["registration_date"] || 'Nincs';
// console.log(stmRegistered);
// console.log(documentType);
                                    let tbody = compareCol.querySelector(".compare-values table tbody");
                                    if (tbody) {
                                        let newRow = document.createElement("tr");
                                        newRow.innerHTML = `
                                    <td class="compare-value-hover compare-value-document"
                                        data-value="compare-value-document">
                                        <div class="h5" data-option="Okmány típusa">
                                       ${documentType}</div>            
                                          </td>
                                      
                                        `;
                                        tbody.appendChild(newRow);
                                        // Add stm_registered row
                                        let regRow = document.createElement("tr");
                                        regRow.innerHTML = `
                                            <td class="compare-value-hover compare-value-registered"
                                                data-value="compare-value-registered">
                                                <div class="h5" data-option="Regisztrációs állapot">
                                                    ${stmRegistered}
                                                </div>            
                                            </td>
                                        `;
                                        tbody.appendChild(regRow);
//                                         console.log("Added new row for Post ID:", postId);
                                    } else {
                                        console.warn("No tbody found inside .compare-values for Post ID:", postId);
                                    }
                                } else {
                                    console.error("Error fetching post meta:", data.message);
                                }
                            })
                            .catch(error => console.error("AJAX request failed:", error));
                    }
                });
            }

            document.addEventListener("DOMContentLoaded", fetchPostMetaData);
        </script>
        <?php
    }
}
add_action('wp_footer', 'inject_compare_values_script');





// end code by uh

// start sr code 

function fix_disabled_options_script() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function enableOptions() {
                let selectField = document.querySelector('select[name="document-type"]');

                if (selectField) {
                    let options = selectField.querySelectorAll("option[disabled]");
                    options.forEach(option => {
                        option.disabled = false; // Explicitly set disabled to false
                    });
                }
            }

            // Run the function once on page load
            enableOptions();

            // Monitor changes to the dropdown (handles Select2 refresh)
            let selectField = document.querySelector('select[name="document-type"]');
            if (selectField) {
                new MutationObserver(enableOptions).observe(selectField, { childList: true, subtree: true });

                // Also trigger when selection changes
                selectField.addEventListener("change", enableOptions);
            }
        });
    </script>
    <?php
}
add_action('wp_footer', 'fix_disabled_options_script');


//end sr code

add_action('wp_footer', function () {
    if (is_single()) { // Run only on single post pages
        global $post;
        $post_id = $post->ID;
        $post_data = get_post_meta($post_id);

        // Get the author's email
        $author_id = get_post_field('post_author', $post_id);
        $author_email = get_the_author_meta('user_email', $author_id);

        // Add author's email and post ID to post data
        $post_data['author_email'] = $author_email;
        $post_data['post_id'] = $post_id; // Include Post ID

        // Encode data to JSON safely
        $post_data_json = wp_json_encode($post_data);
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let post = <?php echo $post_data_json ?: '{}'; ?>;
                console.log('📌 Post Data:', post);
                console.log('📌 Post ID:', post.post_id);
            });
        </script>
        <?php
    }
});

//code by mk

function add_textarea_after_phone_input() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let form = document.querySelector("#request-test-drive-form");

        if (form) {
            let phoneInput = form.querySelector('input[name="phone"]');

            if (phoneInput) {
                let wrapper = document.createElement("div");
                wrapper.style.display = "flex";
                wrapper.style.flexDirection = "column";
                wrapper.style.marginTop = "10px";

                let label = document.createElement("label");
                label.setAttribute("for", "uzenet");
                label.textContent = "Üzenet";
                label.style.fontWeight = "bold";
                label.style.marginBottom = "5px";
                label.style.color = "#888"; // Set text color to #888

                let textarea = document.createElement("textarea");
                textarea.setAttribute("name", "uzenet");
                textarea.setAttribute("id", "uzenet");
                textarea.setAttribute("maxlength", "200");
                textarea.style.width = "100%";
                textarea.style.padding = "8px";

                wrapper.appendChild(label);
                wrapper.appendChild(textarea);

                phoneInput.parentNode.insertBefore(wrapper, phoneInput.nextSibling);
            }
        }
    });
    </script>
    <?php
}
add_action('wp_footer', 'add_textarea_after_phone_input');



// code by uh 
function hide_trade_in_action_div() {
    if (is_single()) { // Run only on single post pages
        global $post;
        $sale_method = get_post_meta($post->ID, 'sale-method', true);

        if ($sale_method === 'elado') {
            echo '<script>
                document.addEventListener("DOMContentLoaded", function () {
                    let tradeInDiv = document.getElementById("stm-trade-in-actions");
                    if (tradeInDiv && tradeInDiv.firstElementChild) {
                        tradeInDiv.firstElementChild.style.display = "none";
                    }
                });
            </script>';
        }
    }
}
add_action('wp_footer', 'hide_trade_in_action_div');

function reorder_form_fields_script() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".stm-form-1-end-unit.clearfix").forEach(function(parent) {
                let firstChild = parent.querySelector(".stm-form-1-quarter"); // Select only the first child
                if (firstChild) {
                    let input = firstChild.querySelector("input");
                    let label = firstChild.querySelector(".stm-label");
                    if (input && label) {
                        firstChild.insertBefore(label, input); // Move label above input
                    }
                }
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'reorder_form_fields_script');
function get_posts_ids_script() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let compareIds = [];

        document.querySelectorAll('.stm-isotope-sorting-list > div').forEach(post => {
            let compareElement = post.querySelector('.single-car-actions ul li[data-compare-id]');
            if (compareElement) {
                let compareId = compareElement.getAttribute('data-compare-id');
                compareIds.push(compareId);
            }
        });

//         console.log(compareIds); // Output the extracted data-compare-id values
    });
    </script>
    <?php
}
add_action('wp_footer', 'get_posts_ids_script');
function enqueue_custom_click_script() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.stm-schedule').forEach(button => {
            button.addEventListener("click", function (event) {
                event.preventDefault(); // Prevent default action

                let parentDiv = this.closest('.listing-list-loop');
                if (parentDiv) {
                    let compareElement = parentDiv.querySelector('.single-car-actions ul li[data-compare-id]');
                    if (compareElement) {
                        let compareId = compareElement.getAttribute('data-compare-id'); // Post ID

                        if (compareId) {
                            // Send AJAX request to get author email
                            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: new URLSearchParams({
                                    action: 'get_author_email',
                                    post_id: compareId
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
//                                 console.log("Received Response:", data); // Debugging

                                if (data.success) {
                                    let authorEmail = data.data.email;
//                                     console.log("Correct Author Email:", authorEmail);

                                    // Find the form
                                    let form = document.querySelector("#request-test-drive-form");
                                    
                                    if (form) {
                                        // Check if hidden input already exists
                                        let existingInput = form.querySelector("input[name='author_email']");
                                        
                                        if (!existingInput) {
                                            let hiddenInput = document.createElement("input");
                                            hiddenInput.type = "hidden";
                                            hiddenInput.name = "author_email";
                                            hiddenInput.value = authorEmail;
                                            form.appendChild(hiddenInput);
                                        } else {
                                            existingInput.value = authorEmail;
                                        }
                                    } else {
                                        console.error("Form not found!");
                                    }
                                } else {
                                    console.error("Error:", data.message);
                                }
                            })
                            .catch(error => console.error("AJAX Error:", error));
                        }
                    }
                }
            });
        });

        // Handle form submission when submit button is clicked
        document.querySelector("#request-test-drive-form").addEventListener("submit", function (event) {
            event.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            formData.append("action", "send_test_drive_email"); // Add action for AJAX

            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                console.log("Email Sent Response:", result);
                if (result.success) {
//                     alert("Test Drive Request Sent Successfully!");
                   location.reload();
                } else {
                    alert("Error Sending Request: " + result.message);
                }
            })
            .catch(error => console.error("Form Submission Error:", error));
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'enqueue_custom_click_script');

// Fetch Author Email
function get_author_email_ajax() {
    if (!isset($_POST['post_id'])) {
        wp_send_json_error(['message' => 'Post ID is missing']);
    }

    $post_id = intval($_POST['post_id']);
    $author_id = get_post_field('post_author', $post_id);
    $author_email = get_the_author_meta('user_email', $author_id);

    if ($author_email) {
        wp_send_json_success(['email' => $author_email]);
    } else {
        wp_send_json_error(['message' => 'Author email not found']);
    }
}

// Send Email on Form Submission
function send_test_drive_email() {
    if (!isset($_POST['author_email']) || empty($_POST['author_email'])) {
        wp_send_json_error(['message' => 'Author email is missing']);
    }

    $author_email = sanitize_email($_POST['author_email']);
    $customer_name = sanitize_text_field($_POST['name']);
    $vehicle_name = sanitize_text_field($_POST['auto-name']);
    $customer_phone = sanitize_text_field($_POST['phone']);
    $customer_email = sanitize_text_field($_POST['email']);
    $customer_message = sanitize_textarea_field($_POST['uzenet']);
    $customer_date = sanitize_textarea_field($_POST['date']);
    

    $subject = "Érkezett egy új megtekintési kérelem a járművére. ";
    $message = "Érkezett egy új megtekintési kérelem a járművére.\n\n";
    $message .= "Név: " . $customer_name . "\n";
    $message .= "Jármű: " . $vehicle_name . "\n";
    $message .= "Telefonszám: " . $customer_phone . "\n";
    $message .= "Email: " . $customer_email . "\n";
    $message .= "Időpont: " . $customer_date . "\n";
    $message .= "Üzenet: " . $customer_message . "\n";

    $headers = array('Content-Type: text/plain; charset=UTF-8', 'From: Carswap.hu <admin@carswap.hu>');

    if (wp_mail($author_email, $subject, $message, $headers)) {
        wp_send_json_success(['message' => 'Email sent successfully']);
        
    } else {
        wp_send_json_error(['message' => 'Failed to send email']);
    }
}

// Register AJAX Actions
add_action('wp_ajax_get_author_email', 'get_author_email_ajax');
add_action('wp_ajax_nopriv_get_author_email', 'get_author_email_ajax');
add_action('wp_ajax_send_test_drive_email', 'send_test_drive_email');
add_action('wp_ajax_nopriv_send_test_drive_email', 'send_test_drive_email');

function add_custom_js_to_footer() {
    ?>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll("a.car-action-unit.stm-schedule").forEach(function (link) {
                link.addEventListener("click", function (event) {
                    event.preventDefault();

                    // Find the closest `.listing-list-loop` (parent container)
                    let listing = this.closest(".listing-list-loop");
                    if (!listing) {
//                         console.log("Error: Parent `.listing-list-loop` not found!");
                        return;
                    }

                    // Find the car name inside the same listing
                    let titleElement = listing.querySelector(".title.heading-font a");
                    let carName = titleElement ? titleElement.childNodes[0].textContent.trim() : null;


                    // Log extracted car name for debugging
//                     console.log("Extracted Car Name:", carName);

                    // Wait for the modal to appear
                    setTimeout(function () {
                        let form = document.querySelector("#request-test-drive-form");
                        if (form) {
                            // Check if the hidden input already exists
                            let hiddenInput = form.querySelector("input[name='auto-name']");
                            if (!hiddenInput) {
                                hiddenInput = document.createElement("input");
                                hiddenInput.type = "hidden";
                                hiddenInput.name = "auto-name";
                                form.appendChild(hiddenInput);
                            }
                            
                            // Set the extracted car name as the value
                            hiddenInput.value = carName;

                            // Log confirmation that the value was set in the hidden input
//                             console.log("Hidden input updated:", hiddenInput);
                        } else {
//                             console.log("Form #request-test-drive-form not found!");
                        }
                    }, 500); // Adjust delay if needed
                });
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'add_custom_js_to_footer');


//code by mk
function custom_footer_script() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var element = document.querySelector(".stm-location-input-wrap.stm-lng");
            if (element) {
                element.style.display = "none";
            }
        });
    </script>
    <?php
}
function fix_disabled_components_script() {
       if (is_page('hirdetes-feladasa')) {
           ?>
           <script>
           document.addEventListener("DOMContentLoaded", function() {
               const disabledElements = document.querySelectorAll('select.add_a_car-select');
               disabledElements.forEach(element => {
                   element.removeAttribute('disabled');
                   element.classList.remove('select2-hidden-accessible');
                   // If there's a parent select2 wrapper, make it enabled too
                   const select2Container = element.closest('.select2-container');
                   if (select2Container) {
                       select2Container.classList.remove('select2-container--disabled');
                   }
               });
           });
           </script>
           <?php
       }
   }
add_action('wp_footer', 'custom_footer_script', 100);
add_action('wp_footer', 'fix_disabled_components_script', 100);
function custom_script() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var elements = document.querySelectorAll(".stm-location-input-wrap.stm-lng");
            elements.forEach(function(element) {
                element.style.display = "none";
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'custom_script', 100);



// Add script to footer to ensure jQuery is loaded
function enable_register_button() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            function enableButton() {
                $('.stm-register-form input[type="submit"]').prop('disabled', false);
                $('.stm-register-form input[type="submit"]').removeAttr('disabled');
            }
            
            // Run multiple times to ensure it works
            enableButton();
            setTimeout(enableButton, 1000);
            setInterval(enableButton, 500);
        });
    </script>
    <?php
}
add_action('wp_footer', 'enable_register_button', 99);

// Disable reCAPTCHA
function disable_recaptcha_settings($value, $key) {
    if ($key === 'enable_recaptcha') {
        return false;
    }
    return $value;
}
add_filter('motors_vl_get_nuxy_mod', 'disable_recaptcha_settings', 10, 2);




