<?php
/*
Plugin Name: Like content
Plugin URI: https://wordpress.org/plugins/wp-ls-like-sysytem
Description: Like content plugin
Author: Mohsen Hooshangi
Version: 1.0.0
Licence: GPLv2 or Later
Author URI: http://mh-develop.local
*/
defined('ABSPATH') || exit;

define('LS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LS_PLUGIN_URL', plugin_dir_url(__FILE__));

function wp_ls_register_assets()
{
    //CSS
    wp_register_style('lp-style', LS_PLUGIN_URL . 'assets/css/front/style.css', '', '1.0.0');
    
    wp_enqueue_style('lp-style');
    //JS
    
    wp_register_script('toast-js', LS_PLUGIN_URL . 'assets/js/front/jquery.toast.js', ['jquery'], '1.0.0', 'true');
    wp_register_script('ls-main-js', LS_PLUGIN_URL . 'assets/js/front/main.js', ['jquery'], '1.0.0', 'true');
    
    wp_enqueue_script('ls-ajax-js', LS_PLUGIN_URL . 'assets/js/front/ajax.js', ['jquery'], '1.0.0', 'true');
    wp_localize_script('ls-ajax-js', 'ls_ajax', [
        'ls_ajaxurl' => admin_url('admin-ajax.php'),
        '_ls_nonce' => wp_create_nonce(),
        '_ls_user_id' => get_current_user_id()
    ]);
    
    
    wp_enqueue_script('toast-js');
    wp_enqueue_script('ls-main-js');
    
}

function wp_ls_register_assets_admin()
{
    //CSS
    wp_register_style('ls-admin-style', LS_PLUGIN_URL . 'assets/css/admin/admin-style.css', '', '1.0.0');
    wp_enqueue_style('ls-admin-style');
    //JS
    wp_register_script('ls_admin_main-js', LS_PLUGIN_URL . 'assets/js/admin/admin-js.js', ['jquery'], '1.0.0', 'true');
    wp_enqueue_script('ls_admin_main-js');
}

add_action('wp_enqueue_scripts', 'wp_ls_register_assets');
add_action('admin_enqueue_scripts', 'wp_ls_register_assets_admin');

//INC FILES
include_once LS_PLUGIN_DIR . 'view/front/like.php';
include_once LS_PLUGIN_DIR . '_inc/like/like-post.php';
include_once LS_PLUGIN_DIR . '_inc/like/unlike-post.php';
include_once LS_PLUGIN_DIR . '_inc/setting/menu.php';
function wp_ls_set_settings()
{
    $ls_settings = [
        '_ls_position_type' => 'fixed',
        '_ls_bg_color' => '#ffffff',
        '_ls_border_radius' => '5',
        '_ls_direction_x' => 'right:',
        '_ls_offset_x' => '325',
        '_ls_direction_y' => 'top:',
        '_ls_offset_y' => '437',
    ];
    add_option('_like_post', $ls_settings);
}
register_activation_hook(__FILE__, 'wp_ls_set_settings');
/*register_activation_hook(__FILE__,'wp_rp_set_settings');
register_deactivation_hook(__FILE__,'wp_rp_delete_settings');*/






