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
                    <p class="fillitup-subtitle"><?php esc_html_e('Mass generate dummy content and users in WordPress', 'kdk_fill_it_up'); ?></p>
                </div>
            </div>
            <nav class="fillitup-nav" aria-label="<?php esc_attr_e('Plugin navigation', 'kdk_fill_it_up'); ?>">
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-nav-link"><?php esc_html_e('Dashboard', 'kdk_fill_it_up'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-nav-link is-active"><?php esc_html_e('Generator', 'kdk_fill_it_up'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-nav-link"><?php esc_html_e('Settings', 'kdk_fill_it_up'); ?></a>
            </nav>
        </header>

        <section id="fillitup-form-container" class="fillitup-card">
            <div class="fillitup-card-header">
                <h2><?php esc_html_e('Content & User Generator', 'kdk_fill_it_up'); ?></h2>
                <p><?php esc_html_e('Choose your post type, media options, and user settings below.', 'kdk_fill_it_up'); ?></p>
            </div>
            <form method="post" id="fillitup-generate-form" class="fillitup-form">
                <div class="fillitup-card-body">
                    <div class="fillitup-form-grid">
                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-type"><?php esc_html_e('Post Type', 'kdk_fill_it_up'); ?></label>
                            <select id="fillitup-type" name="type" class="fillitup-select">
                                <?php foreach ($this->postTypes as $postType) : ?>
                                    <option value="<?php echo esc_attr($postType->name); ?>"><?php echo esc_html($postType->label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-total"><?php esc_html_e('Items to generate', 'kdk_fill_it_up'); ?></label>
                            <input id="fillitup-total" type="number" name="total" min="1" max="500" step="1" value="20" class="fillitup-input" />
                        </div>
                    </div>

                    <div class="fillitup-divider"></div>

                    <div class="fillitup-field">
                        <span class="fillitup-label"><?php esc_html_e('Media & Rich Content', 'kdk_fill_it_up'); ?></span>
                        <div class="fillitup-check-grid">
                            <label class="fillitup-check-card">
                                <input type="checkbox" name="images" value="1" checked />
                                <div>
                                    <strong><?php esc_html_e('Featured Images', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Attach high-res WebP featured images to each item.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="checkbox" name="galleries" value="1" checked />
                                <div>
                                    <strong><?php esc_html_e('Image Galleries', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Embed a WordPress gallery block inside post content.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="checkbox" name="videos" value="1" checked />
                                <div>
                                    <strong><?php esc_html_e('Embedded Videos', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Include YouTube oEmbed video links.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="checkbox" name="social" value="1" checked />
                                <div>
                                    <strong><?php esc_html_e('Social Embeds', 'kdk_fill_it_up'); ?></strong>
                                    <span><?php esc_html_e('Add X, Instagram, Facebook, or TikTok URLs on their own lines.', 'kdk_fill_it_up'); ?></span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="fillitup-divider"></div>

                    <div class="fillitup-form-grid">
                        <div class="fillitup-field">
                            <span class="fillitup-label"><?php esc_html_e('Generated Items Author', 'kdk_fill_it_up'); ?></span>
                            <div class="fillitup-radio-group">
                                <label class="fillitup-radio-option">
                                    <input type="radio" name="author" value="self" checked />
                                    <span><?php esc_html_e('Yourself (current user)', 'kdk_fill_it_up'); ?></span>
                                </label>
                                <label class="fillitup-radio-option">
                                    <input type="radio" name="author" value="random" />
                                    <span><?php esc_html_e('Random users', 'kdk_fill_it_up'); ?></span>
                                </label>
                            </div>
                        </div>

                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-users"><?php esc_html_e('New random users to create', 'kdk_fill_it_up'); ?></label>
                            <input id="fillitup-users" type="number" name="users" min="0" max="100" step="1" value="0" class="fillitup-input" />
                            <p class="fillitup-help"><?php esc_html_e('Includes AI-generated portrait avatars from this-person-does-not-exist.com.', 'kdk_fill_it_up'); ?></p>
                        </div>

                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-role"><?php esc_html_e('Role for generated users', 'kdk_fill_it_up'); ?></label>
                            <select id="fillitup-role" name="role" class="fillitup-select">
                                <?php wp_dropdown_roles('editor'); ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="fillitup-card-footer">
                    <button type="submit" id="fillitup-submit-btn" class="fillitup-btn fillitup-btn-primary">
                        <?php esc_html_e('Start Generating', 'kdk_fill_it_up'); ?>
                    </button>
                </div>

                <input type="hidden" name="offset" value="1" />
                <input type="hidden" name="definitions" value="" />
            </form>
        </section>

        <section id="fillitup-progress-container" class="fillitup-card" hidden>
            <div class="fillitup-card-header">
                <div class="fillitup-progress-head">
                    <div>
                        <h2><?php esc_html_e('Generating Content', 'kdk_fill_it_up'); ?></h2>
                        <p id="fillitup-status-text"><?php esc_html_e('Please keep this tab open until the process completes.', 'kdk_fill_it_up'); ?></p>
                    </div>
                    <div id="fillitup-percentage" class="fillitup-percentage">0%</div>
                </div>
            </div>
            <div class="fillitup-card-body">
                <div class="fillitup-progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="fillitup-progress-track">
                    <div id="fillitup-status-bar" class="fillitup-progress-bar"></div>
                </div>

                <div class="fillitup-stats-grid">
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Progress', 'kdk_fill_it_up'); ?></span>
                        <strong id="fillitup-stat-count" class="fillitup-stat-value">0 / 0</strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Elapsed', 'kdk_fill_it_up'); ?></span>
                        <strong id="fillitup-stat-elapsed" class="fillitup-stat-value">00:00</strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php esc_html_e('Est. Remaining', 'kdk_fill_it_up'); ?></span>
                        <strong id="fillitup-stat-eta" class="fillitup-stat-value">--:--</strong>
                    </div>
                </div>

                <div class="fillitup-log-wrap">
                    <div class="fillitup-log-header"><?php esc_html_e('Activity Log', 'kdk_fill_it_up'); ?></div>
                    <ul id="fillitup-activity-log" class="fillitup-activity-log"></ul>
                </div>

                <div id="fillitup-error-banner" class="fillitup-alert fillitup-alert-error" hidden></div>

                <div id="fillitup-completed-message" class="fillitup-completed" hidden>
                    <div class="fillitup-completed-actions">
                        <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-btn fillitup-btn-outline">
                            <?php esc_html_e('Back to Dashboard', 'kdk_fill_it_up'); ?>
                        </a>
                        <button type="button" id="fillitup-start-over-button" class="fillitup-btn fillitup-btn-primary">
                            <?php esc_html_e('Generate More', 'kdk_fill_it_up'); ?>
                        </button>
                    </div>
                    <img id="fillitup-success-img" src="<?php echo esc_url(FILLITUP_URL . 'admin/assets/images/sam_rockwell_yeah.gif'); ?>" alt="<?php esc_attr_e('Success!', 'kdk_fill_it_up'); ?>" />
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
