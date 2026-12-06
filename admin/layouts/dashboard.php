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

$sourceLabels = [
    'bundled' => fillitup_t('settings_source_bundled'),
    'picsum' => fillitup_t('settings_source_picsum'),
    'custom_url' => fillitup_t('settings_source_custom'),
];
$currentSourceLabel = $sourceLabels[$this->info['imageSource']] ?? $sourceLabels['bundled'];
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
                    <p class="fillitup-subtitle"><?php echo esc_html(fillitup_t('plugin_tagline')); ?></p>
                </div>
            </div>
            <nav class="fillitup-nav" aria-label="<?php echo esc_attr(fillitup_t('plugin_navigation')); ?>">
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-nav-link is-active"><?php echo esc_html(fillitup_t('nav_dashboard')); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-nav-link"><?php echo esc_html(fillitup_t('nav_generator')); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-nav-link"><?php echo esc_html(fillitup_t('nav_settings')); ?></a>
            </nav>
        </header>

        <div class="fillitup-grid fillitup-grid-2">
            <section class="fillitup-card">
                <div class="fillitup-card-header">
                    <h2><?php echo esc_html(fillitup_t('about_title')); ?></h2>
                    <p><?php echo esc_html(fillitup_t('about_description')); ?></p>
                </div>
                <div class="fillitup-card-body">
                    <div class="fillitup-feature-list">
                        <div class="fillitup-feature-item">
                            <span class="fillitup-dot"></span>
                            <span><?php echo esc_html(fillitup_t('about_feature_1')); ?></span>
                        </div>
                        <div class="fillitup-feature-item">
                            <span class="fillitup-dot"></span>
                            <span><?php echo esc_html(fillitup_t('about_feature_2')); ?></span>
                        </div>
                        <div class="fillitup-feature-item">
                            <span class="fillitup-dot"></span>
                            <span><?php echo esc_html(fillitup_t('about_feature_3')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="fillitup-card-footer">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-btn fillitup-btn-primary">
                        <?php echo esc_html(fillitup_t('btn_generate_content')); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-btn fillitup-btn-outline">
                        <?php echo esc_html(fillitup_t('btn_configure_source')); ?>
                    </a>
                </div>
            </section>

            <section class="fillitup-card">
                <div class="fillitup-card-header">
                    <h2><?php echo esc_html(fillitup_t('env_title')); ?></h2>
                    <p><?php echo esc_html(fillitup_t('env_description')); ?></p>
                </div>
                <div class="fillitup-card-body">
                    <div class="fillitup-kv-list">
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php echo esc_html(fillitup_t('env_php_version')); ?></span>
                            <span class="fillitup-kv-val"><code><?php echo esc_html((string) $this->info['php']); ?></code></span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php echo esc_html(fillitup_t('env_gd_library')); ?></span>
                            <span class="fillitup-kv-val">
                                <?php if ($this->info['gd']) : ?>
                                    <span class="fillitup-badge fillitup-badge-success"><?php echo esc_html((string) $this->info['gd']); ?></span>
                                <?php else : ?>
                                    <span class="fillitup-badge fillitup-badge-warn"><?php echo esc_html(fillitup_t('status_disabled')); ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php echo esc_html(fillitup_t('env_webp_support')); ?></span>
                            <span class="fillitup-kv-val">
                                <?php if ($this->info['webp']) : ?>
                                    <span class="fillitup-badge fillitup-badge-success"><?php echo esc_html(fillitup_t('status_enabled')); ?></span>
                                <?php else : ?>
                                    <span class="fillitup-badge fillitup-badge-warn"><?php echo esc_html(fillitup_t('status_unavailable')); ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php echo esc_html(fillitup_t('env_memory_limit')); ?></span>
                            <span class="fillitup-kv-val"><code><?php echo esc_html((string) $this->info['memory']); ?></code></span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php echo esc_html(fillitup_t('env_active_source')); ?></span>
                            <span class="fillitup-kv-val"><?php echo esc_html($currentSourceLabel); ?></span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <section class="fillitup-card fillitup-mt">
            <div class="fillitup-card-header">
                <h2><?php echo esc_html(fillitup_t('cleanup_title')); ?></h2>
                <p><?php echo esc_html(fillitup_t('cleanup_description')); ?></p>
            </div>
            <div class="fillitup-card-body">
                <div class="fillitup-stats-grid fillitup-stats-grid-4">
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('cleanup_posts')); ?></span>
                        <strong id="fillitup-count-posts" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['posts']); ?></strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('cleanup_attachments')); ?></span>
                        <strong id="fillitup-count-attachments" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['attachments']); ?></strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('cleanup_terms')); ?></span>
                        <strong id="fillitup-count-terms" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['terms']); ?></strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('cleanup_users')); ?></span>
                        <strong id="fillitup-count-users" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['users']); ?></strong>
                    </div>
                </div>
                <div id="fillitup-clear-feedback" class="fillitup-alert" hidden></div>
            </div>
            <div class="fillitup-card-footer">
                <?php $hasGenerated = ($this->counts['posts'] + $this->counts['attachments'] + $this->counts['terms'] + $this->counts['users']) > 0; ?>
                <button type="button" id="fillitup-clear-btn" class="fillitup-btn fillitup-btn-destructive" <?php disabled(!$hasGenerated); ?>>
                    <?php echo esc_html(fillitup_t('cleanup_button')); ?>
                </button>
            </div>
        </section>

        <section class="fillitup-card fillitup-mt">
            <div class="fillitup-card-header">
                <h2><?php echo esc_html(fillitup_t('credits_title')); ?></h2>
            </div>
            <div class="fillitup-card-body">
                <div class="fillitup-table-wrap">
                    <table class="fillitup-table">
                        <thead>
                            <tr>
                                <th><?php echo esc_html(fillitup_t('credits_col_component')); ?></th>
                                <th><?php echo esc_html(fillitup_t('credits_col_purpose')); ?></th>
                                <th><?php echo esc_html(fillitup_t('credits_col_license')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong><?php echo esc_html(fillitup_t('credits_generator_name')); ?></strong></td>
                                <td><?php echo esc_html(fillitup_t('credits_generator_purpose')); ?></td>
                                <td><?php echo esc_html(fillitup_t('credits_generator_license')); ?></td>
                            </tr>
                            <tr>
                                <td><strong><a target="_blank" rel="noopener noreferrer" href="https://this-person-does-not-exist.com">This Person Does Not Exist</a></strong></td>
                                <td><?php echo esc_html(fillitup_t('credits_tpdne_purpose')); ?></td>
                                <td><?php echo esc_html(fillitup_t('credits_public_api')); ?></td>
                            </tr>
                            <tr>
                                <td><strong><a target="_blank" rel="noopener noreferrer" href="https://picsum.photos">Lorem Picsum</a></strong></td>
                                <td><?php echo esc_html(fillitup_t('credits_picsum_purpose')); ?></td>
                                <td><?php echo esc_html(fillitup_t('credits_public_api')); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <footer class="fillitup-footer">
            <a target="_blank" rel="noopener noreferrer" href="https://github.com/fevangelou/fill-it-up-for-wordpress">Fill It Up v<?php echo esc_html(FILLITUP_VERSION); ?></a>
            <span>&middot;</span>
            <span>Copyright &copy; 2010&ndash;<?php echo esc_html(gmdate('Y')); ?> <a target="_blank" rel="noopener noreferrer" href="https://nuevvo.com">Nuevvo Webware P.C.</a></span>
        </footer>
    </div>
</div>
