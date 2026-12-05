<?php

declare(strict_types=1);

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

?>
<div class="wrap fillitup-wrap">
    <div class="fillitup-shell">
        <header class="fillitup-header">
            <div class="fillitup-brand">
                <img class="fillitup-logo" src="<?php echo esc_url(FILLITUP_URL . 'admin/assets/images/fillitup.svg'); ?>" alt="Fill It Up" width="28" height="24" />
                <div>
                    <div class="fillitup-title-row">
                        <h1><?php esc_html_e('Fill It Up', 'kdk_fill_it_up'); ?></h1>
                        <span class="fillitup-badge fillitup-badge-neutral">v<?php echo esc_html(FILLITUP_VERSION); ?></span>
                    </div>
                    <p class="fillitup-subtitle"><?php esc_html_e('Configure sample data & image sources', 'kdk_fill_it_up'); ?></p>
                </div>
            </div>
            <nav class="fillitup-nav" aria-label="<?php esc_attr_e('Plugin navigation', 'kdk_fill_it_up'); ?>">
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-nav-link"><?php esc_html_e('Dashboard', 'kdk_fill_it_up'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-nav-link"><?php esc_html_e('Generator', 'kdk_fill_it_up'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-nav-link is-active"><?php esc_html_e('Settings', 'kdk_fill_it_up'); ?></a>
            </nav>
        </header>

        <?php settings_errors(); ?>

        <section class="fillitup-card">
            <div class="fillitup-card-header">
                <h2><?php esc_html_e('Sample Data Settings', 'kdk_fill_it_up'); ?></h2>
                <p><?php esc_html_e('Choose where Fill It Up retrieves categories, tags, and WebP images during generation.', 'kdk_fill_it_up'); ?></p>
            </div>
            <form method="post" action="options.php" class="fillitup-form">
                <?php settings_fields('fillitup_settings'); ?>
                <div class="fillitup-card-body">
                    <div class="fillitup-field">
                        <span class="fillitup-label"><?php esc_html_e('Image & Content Source', 'kdk_fill_it_up'); ?></span>
                        <div class="fillitup-source-cards">
                            <label class="fillitup-check-card">
                                <input type="radio" name="fillitup_image_source" value="bundled" <?php checked($this->imageSource, 'bundled'); ?> />
                                <div>
                                    <strong><?php esc_html_e('Bundled WebP Sample Pack (Recommended)', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Fast & offline-ready. Uses 75 bundled 1920x1280 WebP images across 15 categories.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="radio" name="fillitup_image_source" value="picsum" <?php checked($this->imageSource, 'picsum'); ?> />
                                <div>
                                    <strong><?php esc_html_e('Dynamic Public API (Lorem Picsum)', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Fetches unique 1920x1280 WebP photography on the fly during generation.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="radio" name="fillitup_image_source" value="custom_url" <?php checked($this->imageSource, 'custom_url'); ?> />
                                <div>
                                    <strong><?php esc_html_e('Custom Remote Definitions URL (.json)', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Load your own curated JSON definitions file from a remote URL.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="fillitup-divider"></div>

                    <div class="fillitup-field" id="fillitup-custom-url-field">
                        <label class="fillitup-label" for="definitionsUrl"><?php esc_html_e('Custom Data Definitions URL', 'kdk_fill_it_up'); ?></label>
                        <input type="url" id="definitionsUrl" name="definitionsUrl" value="<?php echo esc_attr($this->definitionsUrl); ?>" placeholder="https://example.com/sample-data/definitions.json" class="fillitup-input" />
                        <p class="fillitup-help">
                            <?php esc_html_e('Only required when "Custom Remote Definitions URL" is selected. Must point to a valid .json file.', 'kdk_fill_it_up'); ?>
                        </p>
                    </div>
                </div>

                <div class="fillitup-card-footer">
                    <button type="submit" class="fillitup-btn fillitup-btn-primary">
                        <?php esc_html_e('Save Settings', 'kdk_fill_it_up'); ?>
                    </button>
                </div>
            </form>
        </section>

        <footer class="fillitup-footer">
            <a target="_blank" rel="noopener noreferrer" href="https://github.com/fevangelou/fill-it-up-for-wordpress">Fill It Up v<?php echo esc_html(FILLITUP_VERSION); ?></a>
            <span>&middot;</span>
            <span>Copyright &copy; 2010&ndash;<?php echo esc_html(gmdate('Y')); ?> <a target="_blank" rel="noopener noreferrer" href="https://nuevvo.com">Nuevvo Webware P.C.</a></span>
        </footer>
    </div>
</div>
