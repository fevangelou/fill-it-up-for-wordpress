<?php

declare(strict_types=1);

/**
 * English language strings for Fill It Up (for WordPress).
 *
 * Copy this file to `<locale>.php` (e.g. `el.php`, `fr_FR.php`, `de_DE.php`)
 * to add a translation.
 *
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

return [
    // General & Navigation
    'plugin_name' => 'Fill It Up',
    'plugin_tagline' => 'Dummy content & user generator for WordPress',
    'plugin_navigation' => 'Plugin navigation',
    'nav_dashboard' => 'Dashboard',
    'nav_generator' => 'Generator',
    'nav_settings' => 'Settings',
    'unauthorized' => 'Unauthorized.',
    'insufficient_permissions' => 'You do not have sufficient permissions to access this page.',

    // Dashboard - About
    'about_title' => 'About Fill It Up',
    'about_description' => 'Prototype WordPress sites in seconds with realistic posts, WebP imagery, galleries, videos, and AI-generated user avatars.',
    'about_feature_1' => '15 curated categories with 1920px WebP imagery bundled out of the box.',
    'about_feature_2' => 'Supports posts, pages, and any public custom post type.',
    'about_feature_3' => 'Optional user generation with portraits from this-person-does-not-exist.com.',
    'btn_generate_content' => 'Generate Content & Users',
    'btn_configure_source' => 'Configure Source',

    // Dashboard - Environment & Status
    'env_title' => 'Environment & Status',
    'env_description' => 'Runtime capabilities detected on this WordPress installation.',
    'env_php_version' => 'PHP Version',
    'env_gd_library' => 'GD Image Library',
    'env_webp_support' => 'WebP Support',
    'env_memory_limit' => 'Memory Limit',
    'env_active_source' => 'Active Image Source',
    'status_disabled' => 'Disabled',
    'status_enabled' => 'Enabled',
    'status_unavailable' => 'Unavailable',

    // Dashboard - Cleanup
    'cleanup_title' => 'Generated Content Cleanup',
    'cleanup_description' => 'Safely remove only the posts, media attachments, categories, tags, and users created by Fill It Up, restoring your site to its pre-generation state.',
    'cleanup_posts' => 'Generated Posts',
    'cleanup_attachments' => 'Media Files',
    'cleanup_terms' => 'Categories & Tags',
    'cleanup_users' => 'Generated Users',
    'cleanup_button' => 'Clear All Generated Content',
    'cleanup_confirm' => 'This will permanently delete all posts, media files, categories, tags, and users created by Fill It Up. Pre-existing site content will not be touched. Continue?',
    'cleanup_clearing' => 'Clearing generated content...',

    // Dashboard - Credits
    'credits_title' => 'Credits & Components',
    'credits_col_component' => 'Component',
    'credits_col_purpose' => 'Purpose',
    'credits_col_license' => 'License / Source',
    'credits_generator_name' => 'FillItUpGenerator',
    'credits_generator_purpose' => 'Purpose-built lightweight PHP 7.4+ content & user generator',
    'credits_generator_license' => 'GNU/GPL (Built-in)',
    'credits_tpdne_purpose' => 'AI-generated user avatar portraits',
    'credits_picsum_purpose' => 'Optional dynamic 1920px WebP photography',
    'credits_public_api' => 'Public API',

    // Generator Page
    'generator_subtitle' => 'Mass generate dummy content and users in WordPress',
    'generator_card_title' => 'Content & User Generator',
    'generator_card_description' => 'Choose your post type, media options, and user settings below.',
    'generator_post_type' => 'Post Type',
    'generator_items_count' => 'Items to generate',
    'generator_media_section' => 'Media & Rich Content',
    'generator_featured_images' => 'Featured Images',
    'generator_featured_images_desc' => 'Attach high-res WebP featured images to each item.',
    'generator_galleries' => 'Image Galleries',
    'generator_galleries_desc' => 'Embed a WordPress gallery block inside post content.',
    'generator_videos' => 'Embedded Videos',
    'generator_videos_desc' => 'Include YouTube oEmbed video links.',
    'generator_social' => 'Social Embeds',
    'generator_social_desc' => 'Add X, Instagram, Facebook, or TikTok URLs on their own lines.',
    'generator_author' => 'Generated Items Author',
    'generator_author_self' => 'Yourself (current user)',
    'generator_author_random' => 'Random users',
    'generator_users_count' => 'New random users to create',
    'generator_users_help' => 'Includes AI-generated portrait avatars from this-person-does-not-exist.com.',
    'generator_user_role' => 'Role for generated users',
    'generator_submit' => 'Start Generating',

    // Generator Progress & JS Strings
    'progress_title' => 'Generating Content',
    'progress_keep_open' => 'Please keep this tab open until the process completes.',
    'progress_label' => 'Progress',
    'progress_elapsed' => 'Elapsed',
    'progress_remaining' => 'Est. Remaining',
    'progress_activity_log' => 'Activity Log',
    'progress_back_dashboard' => 'Back to Dashboard',
    'progress_generate_more' => 'Generate More',
    'progress_success_alt' => 'Success!',
    'js_invalid_total' => 'Please enter at least 1 item to generate.',
    'js_leave_warning' => 'Content generation is still in progress. Are you sure you want to leave?',
    'js_loading_definitions' => 'Preparing sample data definitions...',
    'js_generating_item' => 'Generating item %1$d of %2$d...',
    'js_generating_users' => 'Creating categories & random users...',
    'js_completed' => 'All %d items generated successfully.',
    'js_error_prefix' => 'Generation failed:',

    // Settings Page
    'settings_subtitle' => 'Configure sample data & image sources',
    'settings_card_title' => 'Sample Data Settings',
    'settings_card_description' => 'Choose where Fill It Up retrieves categories, tags, and WebP images during generation.',
    'settings_source_label' => 'Image & Content Source',
    'settings_source_bundled' => 'Bundled WebP Sample Pack (Recommended)',
    'settings_source_bundled_desc' => 'Fast & offline-ready. Uses 75 bundled 1920x1280 WebP images across 15 categories.',
    'settings_source_picsum' => 'Dynamic Public API (Lorem Picsum)',
    'settings_source_picsum_desc' => 'Fetches unique 1920x1280 WebP photography on the fly during generation.',
    'settings_source_custom' => 'Custom Remote Definitions URL (.json)',
    'settings_source_custom_desc' => 'Load your own curated JSON definitions file from a remote URL.',
    'settings_custom_url_label' => 'Custom Data Definitions URL',
    'settings_custom_url_help' => 'Only required when "Custom Remote Definitions URL" is selected. Must point to a valid .json file.',
    'settings_save' => 'Save Settings',
    'settings_saved' => 'Settings saved.',

    // Controller & Content Sections
    'section_video' => 'Video',
    'section_social' => 'Social',
    'section_gallery' => 'Image Gallery',
    'err_bundled_missing' => 'Bundled sample definitions file not found.',
    'err_bundled_invalid' => 'Invalid bundled definitions file.',
    'err_invalid_definitions' => 'Invalid data definitions.',
    'err_invalid_post_type' => 'Invalid post type.',
    'err_invalid_total_offset' => 'Invalid total or offset.',
    'err_missing_definitions_url' => 'Make sure a data definitions URL has been set in Settings.',
    'err_fetch_definitions' => 'Could not fetch definitions file (%1$s): %2$s',
    'err_invalid_remote_json' => 'Invalid JSON in remote definitions file.',
    'err_fetch_archive' => 'Could not fetch archive of images (%1$s): %2$s',
    'err_create_upload_dir' => 'Could not create the required upload directories.',
];
