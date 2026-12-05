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
    'bundled' => __('Bundled WebP Assets (1920x1280)', 'fill-it-up'),
    'picsum' => __('Picsum Photos API (Dynamic WebP)', 'fill-it-up'),
    'custom_url' => __('Custom Remote Definitions URL', 'fill-it-up'),
];
$currentSourceLabel = $sourceLabels[$this->info['imageSource']] ?? $sourceLabels['bundled'];
?>
<div class="wrap fillitup-wrap">
    <div class="fillitup-shell">
        <header class="fillitup-header">
            <div class="fillitup-brand">
                <img class="fillitup-logo" src="<?php echo esc_url(FILLITUP_URL . 'admin/assets/images/fillitup.svg'); ?>" alt="Fill It Up" width="28" height="24" />
                <div>
                    <div class="fillitup-title-row">
                        <h1><?php esc_html_e('Fill It Up', 'fill-it-up'); ?></h1>
                        <span class="fillitup-badge fillitup-badge-neutral">v<?php echo esc_html(FILLITUP_VERSION); ?></span>
                    </div>
                    <p class="fillitup-subtitle"><?php esc_html_e('Dummy content & user generator for WordPress', 'fill-it-up'); ?></p>
                </div>
            </div>
            <nav class="fillitup-nav" aria-label="<?php esc_attr_e('Plugin navigation', 'fill-it-up'); ?>">
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-nav-link is-active"><?php esc_html_e('Dashboard', 'fill-it-up'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-nav-link"><?php esc_html_e('Generator', 'fill-it-up'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-nav-link"><?php esc_html_e('Settings', 'fill-it-up'); ?></a>
            </nav>
        </header>

        <div class="fillitup-grid fillitup-grid-2">
            <section class="fillitup-card">
                <div class="fillitup-card-header">
                    <h2><?php esc_html_e('About Fill It Up', 'fill-it-up'); ?></h2>
                    <p><?php esc_html_e('Prototype WordPress sites in seconds with realistic posts, WebP imagery, galleries, videos, and AI-generated user avatars.', 'fill-it-up'); ?></p>
                </div>
                <div class="fillitup-card-body">
                    <div class="fillitup-feature-list">
                        <div class="fillitup-feature-item">
                            <span class="fillitup-dot"></span>
                            <span><?php esc_html_e('15 curated categories with 1920px WebP imagery bundled out of the box.', 'fill-it-up'); ?></span>
                        </div>
                        <div class="fillitup-feature-item">
                            <span class="fillitup-dot"></span>
                            <span><?php esc_html_e('Supports posts, pages, and any public custom post type.', 'fill-it-up'); ?></span>
                        </div>
                        <div class="fillitup-feature-item">
                            <span class="fillitup-dot"></span>
                            <span><?php esc_html_e('Optional user generation with portraits from this-person-does-not-exist.com.', 'fill-it-up'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="fillitup-card-footer">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-btn fillitup-btn-primary">
                        <?php esc_html_e('Generate Content & Users', 'fill-it-up'); ?>
                    </a>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-btn fillitup-btn-outline">
                        <?php esc_html_e('Configure Source', 'fill-it-up'); ?>
                    </a>
                </div>
            </section>

            <section class="fillitup-card">
                <div class="fillitup-card-header">
                    <h2><?php esc_html_e('Environment & Status', 'fill-it-up'); ?></h2>
                    <p><?php esc_html_e('Runtime capabilities detected on this WordPress installation.', 'fill-it-up'); ?></p>
                </div>
                <div class="fillitup-card-body">
                    <div class="fillitup-kv-list">
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php esc_html_e('PHP Version', 'fill-it-up'); ?></span>
                            <span class="fillitup-kv-val"><code><?php echo esc_html((string) $this->info['php']); ?></code></span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php esc_html_e('GD Image Library', 'fill-it-up'); ?></span>
                            <span class="fillitup-kv-val">
                                <?php if ($this->info['gd']) : ?>
                                    <span class="fillitup-badge fillitup-badge-success"><?php echo esc_html((string) $this->info['gd']); ?></span>
                                <?php else : ?>
                                    <span class="fillitup-badge fillitup-badge-warn"><?php esc_html_e('Disabled', 'fill-it-up'); ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php esc_html_e('WebP Support', 'fill-it-up'); ?></span>
                            <span class="fillitup-kv-val">
                                <?php if ($this->info['webp']) : ?>
                                    <span class="fillitup-badge fillitup-badge-success"><?php esc_html_e('Enabled', 'fill-it-up'); ?></span>
                                <?php else : ?>
                                    <span class="fillitup-badge fillitup-badge-warn"><?php esc_html_e('Unavailable', 'fill-it-up'); ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php esc_html_e('Memory Limit', 'fill-it-up'); ?></span>
                            <span class="fillitup-kv-val"><code><?php echo esc_html((string) $this->info['memory']); ?></code></span>
                        </div>
                        <div class="fillitup-kv-row">
                            <span class="fillitup-kv-key"><?php esc_html_e('Active Image Source', 'fill-it-up'); ?></span>
                            <span class="fillitup-kv-val"><?php echo esc_html($currentSourceLabel); ?></span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <section class="fillitup-card fillitup-mt">
            <div class="fillitup-card-header">
                <h2><?php esc_html_e('Generated Content Cleanup', 'fill-it-up'); ?></h2>
                <p><?php esc_html_e('Safely remove only the posts, media attachments, categories, tags, and users created by Fill It Up, restoring your site to its pre-generation state.', 'fill-it-up'); ?></p>
            </div>
            <div class="fillitup-card-body">
                <div class="fillitup-stats-grid fillitup-stats-grid-4">
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Generated Posts', 'fill-it-up'); ?></span>
                        <strong id="fillitup-count-posts" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['posts']); ?></strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Media Files', 'fill-it-up'); ?></span>
                        <strong id="fillitup-count-attachments" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['attachments']); ?></strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Categories & Tags', 'fill-it-up'); ?></span>
                        <strong id="fillitup-count-terms" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['terms']); ?></strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Generated Users', 'fill-it-up'); ?></span>
                        <strong id="fillitup-count-users" class="fillitup-stat-value"><?php echo esc_html((string) $this->counts['users']); ?></strong>
                    </div>
                </div>
                <div id="fillitup-clear-feedback" class="fillitup-alert" hidden></div>
            </div>
            <div class="fillitup-card-footer">
                <?php $hasGenerated = ($this->counts['posts'] + $this->counts['attachments'] + $this->counts['terms'] + $this->counts['users']) > 0; ?>
                <button type="button" id="fillitup-clear-btn" class="fillitup-btn fillitup-btn-destructive" <?php disabled(!$hasGenerated); ?>>
                    <?php esc_html_e('Clear All Generated Content', 'fill-it-up'); ?>
                </button>
            </div>
        </section>

        <section class="fillitup-card fillitup-mt">
            <div class="fillitup-card-header">
                <h2><?php esc_html_e('Credits & Components', 'fill-it-up'); ?></h2>
            </div>
            <div class="fillitup-card-body">
                <div class="fillitup-table-wrap">
                    <table class="fillitup-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Component', 'fill-it-up'); ?></th>
                                <th><?php esc_html_e('Purpose', 'fill-it-up'); ?></th>
                                <th><?php esc_html_e('License / Source', 'fill-it-up'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong><?php esc_html_e('FillItUpGenerator', 'fill-it-up'); ?></strong></td>
                                <td><?php esc_html_e('Purpose-built lightweight PHP 7.4+ content & user generator', 'fill-it-up'); ?></td>
                                <td><?php esc_html_e('GNU/GPL (Built-in)', 'fill-it-up'); ?></td>
                            </tr>
                            <tr>
                                <td><strong><a target="_blank" rel="noopener noreferrer" href="https://this-person-does-not-exist.com">This Person Does Not Exist</a></strong></td>
                                <td><?php esc_html_e('AI-generated user avatar portraits', 'fill-it-up'); ?></td>
                                <td><?php esc_html_e('Public API', 'fill-it-up'); ?></td>
                            </tr>
                            <tr>
                                <td><strong><a target="_blank" rel="noopener noreferrer" href="https://picsum.photos">Lorem Picsum</a></strong></td>
                                <td><?php esc_html_e('Optional dynamic 1920px WebP photography', 'fill-it-up'); ?></td>
                                <td><?php esc_html_e('Public API', 'fill-it-up'); ?></td>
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
