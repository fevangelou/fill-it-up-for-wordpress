<?php

declare(strict_types=1);

/*
 * Plugin Name:       Fill It Up (for WordPress)
 * Plugin URI:        https://github.com/fevangelou/fill-it-up-for-wordpress
 * Description:       Dummy content & user generator for WordPress
 * Version:           2.0.0
 * Requires PHP:      7.4
 * Author:            Nuevvo Webware P.C.
 * Author URI:        https://nuevvo.com
 * License:           GNU/GPL https://www.gnu.org/copyleft/gpl.html
 * Text Domain:       kdk_fill_it_up
 */

/**
 * @version    2.0.0
 * @package    Fill It Up (for WordPress)
 * @author     Nuevvo Webware P.C. - https://nuevvo.com
 * @copyright  Copyright (c) 2010 - 2026 Nuevvo Webware P.C. All rights reserved.
 * @license    GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

define('FILLITUP_VERSION', '2.0.0');
define('FILLITUP_DIR', plugin_dir_path(__FILE__));
define('FILLITUP_URL', plugin_dir_url(__FILE__));

class FillItUp
{
    public function __construct()
    {
        add_action('init', [$this, 'init']);
        add_action('admin_init', [$this, 'adminInit']);
        add_action('admin_menu', [$this, 'adminMenu']);
        add_action('admin_enqueue_scripts', [$this, 'adminEnqueueScripts']);
        add_action('wp_ajax_fillitup', [$this, 'ajax']);
        add_filter('pre_get_avatar_data', [$this, 'filterAvatarData'], 10, 2);
    }

    public function init(): void
    {
        load_plugin_textdomain('kdk_fill_it_up', false, dirname(plugin_basename(__FILE__)) . '/languages/');
    }

    public function adminMenu(): void
    {
        $iconPath = FILLITUP_DIR . 'admin/assets/images/fillitup.svg';
        $iconData = file_exists($iconPath)
            ? 'data:image/svg+xml;base64,' . base64_encode((string) file_get_contents($iconPath))
            : 'dashicons-database-add';

        add_menu_page(
            __('Fill It Up', 'kdk_fill_it_up'),
            __('Fill It Up', 'kdk_fill_it_up'),
            'manage_options',
            'fillitup',
            [$this, 'renderDashboard'],
            $iconData
        );

        add_submenu_page(
            'fillitup',
            __('Dashboard', 'kdk_fill_it_up'),
            __('Dashboard', 'kdk_fill_it_up'),
            'manage_options',
            'fillitup',
            [$this, 'renderDashboard']
        );

        add_submenu_page(
            'fillitup',
            __('Generator', 'kdk_fill_it_up'),
            __('Generator', 'kdk_fill_it_up'),
            'manage_options',
            'fillitup-generator',
            [$this, 'renderGenerator']
        );

        add_submenu_page(
            'fillitup',
            __('Settings', 'kdk_fill_it_up'),
            __('Settings', 'kdk_fill_it_up'),
            'manage_options',
            'fillitup-settings',
            [$this, 'renderSettings']
        );
    }

    public function adminInit(): void
    {
        register_setting('fillitup_settings', 'fillitup_image_source', [
            'type' => 'string',
            'sanitize_callback' => [$this, 'sanitizeImageSource'],
            'default' => 'bundled',
        ]);

        register_setting('fillitup_settings', 'definitionsUrl', [
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => '',
        ]);
    }

    public function sanitizeImageSource($value): string
    {
        $allowed = ['bundled', 'picsum', 'custom_url'];
        $value = is_string($value) ? $value : 'bundled';

        return in_array($value, $allowed, true) ? $value : 'bundled';
    }

    public function renderDashboard(): void
    {
        $this->dispatch('display', 'dashboard');
    }

    public function renderGenerator(): void
    {
        $this->dispatch('display', 'posts');
    }

    public function renderSettings(): void
    {
        $this->dispatch('display', 'settings');
    }

    public function adminEnqueueScripts(): void
    {
        $screen = get_current_screen();
        if (!$screen || strpos($screen->id, 'fillitup') === false) {
            return;
        }

        wp_enqueue_style(
            'fillitup',
            FILLITUP_URL . 'admin/assets/css/fillitup.css',
            [],
            FILLITUP_VERSION
        );

        wp_enqueue_script(
            'fillitup',
            FILLITUP_URL . 'admin/assets/js/fillitup.js',
            [],
            FILLITUP_VERSION,
            true
        );

        wp_localize_script('fillitup', 'FillItUpConfig', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('fillitup_ajax_nonce'),
            'strings' => [
                'invalidTotal' => __('Please enter at least 1 item to generate.', 'kdk_fill_it_up'),
                'leaveWarning' => __('Content generation is still in progress. Are you sure you want to leave?', 'kdk_fill_it_up'),
                'loadingDefinitions' => __('Preparing sample data definitions...', 'kdk_fill_it_up'),
                'generatingItem' => __('Generating item %1$d of %2$d...', 'kdk_fill_it_up'),
                'generatingUsers' => __('Creating categories & random users...', 'kdk_fill_it_up'),
                'completed' => __('All %d items generated successfully.', 'kdk_fill_it_up'),
                'errorPrefix' => __('Generation failed:', 'kdk_fill_it_up'),
                'elapsed' => __('Elapsed', 'kdk_fill_it_up'),
                'remaining' => __('Est. remaining', 'kdk_fill_it_up'),
                'confirmClear' => __('This will permanently delete all posts, media files, categories, tags, and users created by Fill It Up. Pre-existing site content will not be touched. Continue?', 'kdk_fill_it_up'),
                'clearing' => __('Clearing generated content...', 'kdk_fill_it_up'),
                'clearButton' => __('Clear All Generated Content', 'kdk_fill_it_up'),
            ],
        ]);
    }

    public function ajax(): void
    {
        $task = isset($_GET['task']) ? sanitize_key(wp_unslash($_GET['task'])) : '';
        $this->dispatch($task);
        wp_die();
    }

    /**
     * Serve generated local avatar URLs for users created by Fill It Up.
     *
     * @param array<string, mixed> $args
     * @param mixed                $idOrEmail
     * @return array<string, mixed>
     */
    public function filterAvatarData(array $args, $idOrEmail): array
    {
        $userId = 0;
        if (is_numeric($idOrEmail)) {
            $userId = (int) $idOrEmail;
        } elseif ($idOrEmail instanceof WP_User) {
            $userId = (int) $idOrEmail->ID;
        } elseif ($idOrEmail instanceof WP_Post) {
            $userId = (int) $idOrEmail->post_author;
        } elseif ($idOrEmail instanceof WP_Comment && !empty($idOrEmail->user_id)) {
            $userId = (int) $idOrEmail->user_id;
        } elseif (is_string($idOrEmail) && is_email($idOrEmail)) {
            $user = get_user_by('email', $idOrEmail);
            if ($user instanceof WP_User) {
                $userId = (int) $user->ID;
            }
        }

        if ($userId > 0) {
            $avatarUrl = get_user_meta($userId, '_fillitup_avatar_url', true);
            if (is_string($avatarUrl) && $avatarUrl !== '') {
                $args['url'] = esc_url_raw($avatarUrl);
                $args['found_avatar'] = true;
            }
        }

        return $args;
    }

    private function dispatch(string $task, ?string $defaultView = null): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'kdk_fill_it_up'), 403);
        }

        require_once FILLITUP_DIR . 'admin/controller.php';
        $controller = new FillItUpController();
        $controller->execute($task, $defaultView);
    }
}

new FillItUp();
