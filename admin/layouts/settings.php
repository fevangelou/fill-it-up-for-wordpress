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
                <img class="fillitup-logo" src="<?php echo esc_url(FILLITUP_URL . 'admin/assets/images/fillitup.svg'); ?>" alt="<?php echo esc_attr(fillitup_t('plugin_name')); ?>" width="28" height="24" />
                <div>
                    <div class="fillitup-title-row">
                        <span class="fillitup-title"><?php echo esc_html(fillitup_t('plugin_name')); ?></span>
                        <span class="fillitup-badge fillitup-badge-neutral">v<?php echo esc_html(FILLITUP_VERSION); ?></span>
                    </div>
                    <p class="fillitup-subtitle"><?php echo esc_html(fillitup_t('settings_subtitle')); ?></p>
                </div>
            </div>
            <nav class="fillitup-nav" aria-label="<?php echo esc_attr(fillitup_t('plugin_navigation')); ?>">
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-nav-link"><?php echo esc_html(fillitup_t('nav_dashboard')); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-nav-link"><?php echo esc_html(fillitup_t('nav_generator')); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-nav-link is-active"><?php echo esc_html(fillitup_t('nav_settings')); ?></a>
            </nav>
        </header>

        <?php
        $settingsErrors = get_settings_errors();
if (!empty($settingsErrors)) :
    foreach ($settingsErrors as $err) :
        $isError = isset($err['type']) && $err['type'] === 'error';
        $alertClass = $isError ? 'fillitup-alert-error' : 'fillitup-alert-success';
        ?>
                <div class="fillitup-alert <?php echo esc_attr($alertClass); ?>" role="status">
                    <?php echo esc_html((string) ($err['message'] ?? fillitup_t('settings_saved'))); ?>
                </div>
                <?php
    endforeach;
elseif (!empty($_GET['settings-updated'])) :
    ?>
            <div class="fillitup-alert fillitup-alert-success" role="status">
                <?php echo esc_html(fillitup_t('settings_saved')); ?>
            </div>
        <?php endif; ?>

        <section class="fillitup-card">
            <div class="fillitup-card-header">
                <h2><?php echo esc_html(fillitup_t('settings_card_title')); ?></h2>
                <p><?php echo esc_html(fillitup_t('settings_card_description')); ?></p>
            </div>
            <form method="post" action="options.php" class="fillitup-form">
                <?php settings_fields('fillitup_settings'); ?>
                <div class="fillitup-card-body">
                    <div class="fillitup-field">
                        <span class="fillitup-label"><?php echo esc_html(fillitup_t('settings_source_label')); ?></span>
                        <div class="fillitup-source-cards">
                            <label class="fillitup-check-card">
                                <input type="radio" name="fillitup_image_source" value="bundled" <?php checked($this->imageSource, 'bundled'); ?> />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('settings_source_bundled')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('settings_source_bundled_desc')); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="radio" name="fillitup_image_source" value="picsum" <?php checked($this->imageSource, 'picsum'); ?> />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('settings_source_picsum')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('settings_source_picsum_desc')); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="radio" name="fillitup_image_source" value="custom_url" <?php checked($this->imageSource, 'custom_url'); ?> />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('settings_source_custom')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('settings_source_custom_desc')); ?></span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="fillitup-divider"></div>

                    <div class="fillitup-field" id="fillitup-custom-url-field">
                        <label class="fillitup-label" for="definitionsUrl"><?php echo esc_html(fillitup_t('settings_custom_url_label')); ?></label>
                        <input type="url" id="definitionsUrl" name="definitionsUrl" value="<?php echo esc_attr($this->definitionsUrl); ?>" placeholder="https://example.com/sample-data/definitions.json" class="fillitup-input" />
                        <p class="fillitup-help">
                            <?php echo esc_html(fillitup_t('settings_custom_url_help')); ?>
                        </p>
                    </div>
                </div>

                <div class="fillitup-card-footer">
                    <button type="submit" class="fillitup-btn fillitup-btn-primary">
                        <?php echo esc_html(fillitup_t('settings_save')); ?>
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
