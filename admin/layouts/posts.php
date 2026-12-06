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
                    <p class="fillitup-subtitle"><?php echo esc_html(fillitup_t('generator_subtitle')); ?></p>
                </div>
            </div>
            <nav class="fillitup-nav" aria-label="<?php echo esc_attr(fillitup_t('plugin_navigation')); ?>">
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-nav-link"><?php echo esc_html(fillitup_t('nav_dashboard')); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-generator')); ?>" class="fillitup-nav-link is-active"><?php echo esc_html(fillitup_t('nav_generator')); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup-settings')); ?>" class="fillitup-nav-link"><?php echo esc_html(fillitup_t('nav_settings')); ?></a>
            </nav>
        </header>

        <section id="fillitup-form-container" class="fillitup-card">
            <div class="fillitup-card-header">
                <h2><?php echo esc_html(fillitup_t('generator_card_title')); ?></h2>
                <p><?php echo esc_html(fillitup_t('generator_card_description')); ?></p>
            </div>
            <form method="post" id="fillitup-generate-form" class="fillitup-form">
                <div class="fillitup-card-body">
                    <div class="fillitup-form-grid">
                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-type"><?php echo esc_html(fillitup_t('generator_post_type')); ?></label>
                            <select id="fillitup-type" name="type" class="fillitup-select">
                                <?php foreach ($this->postTypes as $postType) : ?>
                                    <option value="<?php echo esc_attr($postType->name); ?>"><?php echo esc_html($postType->label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-total"><?php echo esc_html(fillitup_t('generator_items_count')); ?></label>
                            <input id="fillitup-total" type="number" name="total" min="1" max="500" step="1" value="20" class="fillitup-input" />
                        </div>
                    </div>

                    <div class="fillitup-divider"></div>

                    <div class="fillitup-field">
                        <span class="fillitup-label"><?php echo esc_html(fillitup_t('generator_media_section')); ?></span>
                        <div class="fillitup-check-grid">
                            <label class="fillitup-check-card">
                                <input type="checkbox" name="images" value="1" checked />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('generator_featured_images')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('generator_featured_images_desc')); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="checkbox" name="galleries" value="1" checked />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('generator_galleries')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('generator_galleries_desc')); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="checkbox" name="videos" value="1" checked />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('generator_videos')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('generator_videos_desc')); ?></span>
                                </div>
                            </label>

                            <label class="fillitup-check-card">
                                <input type="checkbox" name="social" value="1" checked />
                                <div>
                                    <strong><?php echo esc_html(fillitup_t('generator_social')); ?></strong>
                                    <span><?php echo esc_html(fillitup_t('generator_social_desc')); ?></span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="fillitup-divider"></div>

                    <div class="fillitup-form-grid">
                        <div class="fillitup-field">
                            <span class="fillitup-label"><?php echo esc_html(fillitup_t('generator_author')); ?></span>
                            <div class="fillitup-radio-group">
                                <label class="fillitup-radio-option">
                                    <input type="radio" name="author" value="self" checked />
                                    <span><?php echo esc_html(fillitup_t('generator_author_self')); ?></span>
                                </label>
                                <label class="fillitup-radio-option">
                                    <input type="radio" name="author" value="random" />
                                    <span><?php echo esc_html(fillitup_t('generator_author_random')); ?></span>
                                </label>
                            </div>
                        </div>

                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-users"><?php echo esc_html(fillitup_t('generator_users_count')); ?></label>
                            <input id="fillitup-users" type="number" name="users" min="0" max="100" step="1" value="0" class="fillitup-input" />
                            <p class="fillitup-help"><?php echo esc_html(fillitup_t('generator_users_help')); ?></p>
                        </div>

                        <div class="fillitup-field">
                            <label class="fillitup-label" for="fillitup-role"><?php echo esc_html(fillitup_t('generator_user_role')); ?></label>
                            <select id="fillitup-role" name="role" class="fillitup-select">
                                <?php wp_dropdown_roles('editor'); ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="fillitup-card-footer">
                    <button type="submit" id="fillitup-submit-btn" class="fillitup-btn fillitup-btn-primary">
                        <?php echo esc_html(fillitup_t('generator_submit')); ?>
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
                        <h2><?php echo esc_html(fillitup_t('progress_title')); ?></h2>
                        <p id="fillitup-status-text"><?php echo esc_html(fillitup_t('progress_keep_open')); ?></p>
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
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('progress_label')); ?></span>
                        <strong id="fillitup-stat-count" class="fillitup-stat-value">0 / 0</strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('progress_elapsed')); ?></span>
                        <strong id="fillitup-stat-elapsed" class="fillitup-stat-value">00:00</strong>
                    </div>
                    <div class="fillitup-stat-box">
                        <span class="fillitup-stat-label"><?php echo esc_html(fillitup_t('progress_remaining')); ?></span>
                        <strong id="fillitup-stat-eta" class="fillitup-stat-value">--:--</strong>
                    </div>
                </div>

                <div class="fillitup-log-wrap">
                    <div class="fillitup-log-header"><?php echo esc_html(fillitup_t('progress_activity_log')); ?></div>
                    <ul id="fillitup-activity-log" class="fillitup-activity-log"></ul>
                </div>

                <div id="fillitup-error-banner" class="fillitup-alert fillitup-alert-error" hidden></div>

                <div id="fillitup-completed-message" class="fillitup-completed" hidden>
                    <div class="fillitup-completed-actions">
                        <a href="<?php echo esc_url(admin_url('admin.php?page=fillitup')); ?>" class="fillitup-btn fillitup-btn-outline">
                            <?php echo esc_html(fillitup_t('progress_back_dashboard')); ?>
                        </a>
                        <button type="button" id="fillitup-start-over-button" class="fillitup-btn fillitup-btn-primary">
                            <?php echo esc_html(fillitup_t('progress_generate_more')); ?>
                        </button>
                    </div>
                    <img id="fillitup-success-img" src="<?php echo esc_url(FILLITUP_URL . 'admin/assets/images/sam_rockwell_yeah.gif'); ?>" alt="<?php echo esc_attr(fillitup_t('progress_success_alt')); ?>" />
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
