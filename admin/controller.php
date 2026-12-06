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

class FillItUpController
{
    public function execute(string $task, ?string $defaultView = null): bool
    {
        $task = $task !== '' ? strtolower($task) : 'display';
        $allowedTasks = ['display', 'definitions', 'generate', 'clear'];

        if (!in_array($task, $allowedTasks, true) || !method_exists($this, $task)) {
            status_header(404);
            return false;
        }

        if ($task === 'display') {
            return $this->display($defaultView);
        }

        return (bool) $this->$task();
    }

    public function display(?string $defaultView = null): bool
    {
        $requested = isset($_GET['view']) ? sanitize_key(wp_unslash($_GET['view'])) : '';
        $name = $requested !== '' ? $requested : ($defaultView ?? 'dashboard');
        $allowedViews = ['dashboard', 'posts', 'settings'];

        if (!in_array($name, $allowedViews, true)) {
            $name = 'dashboard';
        }

        $viewFile = FILLITUP_DIR . 'admin/views/' . $name . '.php';
        if (!file_exists($viewFile)) {
            status_header(404);
            return false;
        }

        require_once $viewFile;
        $class = 'FillItUpView' . ucfirst($name);
        $view = new $class();
        $view->display();

        return true;
    }

    public function definitions(): bool
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => fillitup_t('unauthorized')], 403);
        }

        check_ajax_referer('fillitup_ajax_nonce', 'nonce');

        $source = (string) get_option('fillitup_image_source', 'bundled');
        if (!in_array($source, ['bundled', 'picsum', 'custom_url'], true)) {
            $source = 'bundled';
        }

        if ($source === 'custom_url') {
            return $this->loadCustomDefinitions();
        }

        $localFile = FILLITUP_DIR . 'sample-data/definitions.json';
        if (!file_exists($localFile)) {
            wp_send_json_error(['message' => fillitup_t('err_bundled_missing')], 500);
        }

        $raw = file_get_contents($localFile);
        $definitions = json_decode((string) $raw);
        if (!is_array($definitions) || count($definitions) === 0) {
            wp_send_json_error(['message' => fillitup_t('err_bundled_invalid')], 500);
        }

        foreach ($definitions as $entry) {
            $entry->sourceMode = $source;
            if ($source === 'picsum') {
                $entry->images = 'picsum';
            }
        }

        wp_send_json_success(['definitions' => $definitions]);
        return true;
    }

    public function generate(): bool
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => fillitup_t('unauthorized')], 403);
        }

        check_ajax_referer('fillitup_ajax_nonce', 'nonce');

        $rawDefinitions = isset($_POST['definitions']) ? wp_unslash($_POST['definitions']) : '';
        $definitions = json_decode((string) $rawDefinitions);

        if (!is_array($definitions) || count($definitions) === 0) {
            wp_send_json_error(['message' => fillitup_t('err_invalid_definitions')], 409);
        }

        $type = isset($_POST['type']) ? sanitize_key(wp_unslash($_POST['type'])) : 'post';
        if (!post_type_exists($type)) {
            wp_send_json_error(['message' => fillitup_t('err_invalid_post_type')], 409);
        }

        $imagesFlag = !empty($_POST['images']);
        $videosFlag = !empty($_POST['videos']);
        $galleriesFlag = !empty($_POST['galleries']);
        $socialFlag = !empty($_POST['social']);
        $authorFlag = isset($_POST['author']) ? sanitize_key(wp_unslash($_POST['author'])) : 'self';

        $total = isset($_POST['total']) ? absint($_POST['total']) : 1;
        $offset = isset($_POST['offset']) ? absint($_POST['offset']) : 1;
        $users = isset($_POST['users']) ? absint($_POST['users']) : 0;
        $role = isset($_POST['role']) ? sanitize_key(wp_unslash($_POST['role'])) : 'editor';

        if ($total < 1 || $offset < 1) {
            wp_send_json_error(['message' => fillitup_t('err_invalid_total_offset')], 409);
        }

        require_once FILLITUP_DIR . 'admin/lib/Generator.php';
        $generator = new FillItUpGenerator();

        $usersCreated = 0;
        if ($offset === 1) {
            if (is_object_in_taxonomy($type, 'category')) {
                $this->generateCategories($definitions);
            }
            if ($users > 0) {
                $usersCreated = $this->generateUsers($users, $role, $generator);
            }
        }

        $category = $this->getRandomCategory($definitions);

        $row = [
            'post_type' => $type,
            'post_status' => 'publish',
        ];

        if (post_type_supports($type, 'title')) {
            $row['post_title'] = $generator->title();
        }

        if (post_type_supports($type, 'excerpt')) {
            $row['post_excerpt'] = $generator->sentence(14, 22);
        }

        if (post_type_supports($type, 'editor')) {
            $introParagraphs = $generator->paragraphs(random_int(1, 3));
            $bodyParagraphs = $generator->paragraphs(random_int(2, 5));

            $content = '<p>' . implode('</p><p>', $introParagraphs) . '</p>';
            $content .= '<!--more-->';
            $content .= '<p>' . implode('</p><p>', $bodyParagraphs) . '</p>';

            if ($videosFlag) {
                $mediaUrl = $this->getRandomMedia($category);
                if ($mediaUrl !== '') {
                    $content .= '<h3>' . esc_html(fillitup_t('section_video')) . '</h3>' . "\n\n" . $mediaUrl . "\n\n";
                }
            }

            if ($socialFlag) {
                $socialUrls = $this->getRandomSocialEmbeds();
                if (!empty($socialUrls)) {
                    $content .= '<h3>' . esc_html(fillitup_t('section_social')) . '</h3>' . "\n\n" . implode("\n\n", $socialUrls) . "\n\n";
                }
            }

            $row['post_content'] = $content;
        }

        if (post_type_supports($type, 'author') && $authorFlag === 'random') {
            $randomUserId = $this->getRandomUser();
            if ($randomUserId > 0) {
                $row['post_author'] = $randomUserId;
            }
        }

        $postId = wp_insert_post($row, true);
        if (is_wp_error($postId)) {
            wp_send_json_error(['message' => $postId->get_error_message()], 500);
        }

        add_post_meta($postId, '_fillitup_generated', '1', true);

        if (post_type_supports($type, 'editor') && $galleriesFlag) {
            $galleryMarkup = $this->generateGalleryBlock($postId, $category);
            if ($galleryMarkup !== '') {
                $updatedContent = ($row['post_content'] ?? '') . '<h3>' . esc_html(fillitup_t('section_gallery')) . '</h3>' . "\n\n" . $galleryMarkup . "\n\n";
                wp_update_post([
                    'ID' => $postId,
                    'post_content' => $updatedContent,
                ]);
            }
        }

        if (is_object_in_taxonomy($type, 'category') && !empty($category->id)) {
            wp_set_post_terms($postId, [(int) $category->id], 'category');
        }

        if (is_object_in_taxonomy($type, 'post_tag')) {
            $tags = $this->getRandomTags($category);
            if (!empty($tags)) {
                $this->ensureTags($tags);
                wp_set_post_terms($postId, $tags, 'post_tag');
            }
        }

        $hasThumbnail = false;
        if (post_type_supports($type, 'thumbnail') && $imagesFlag) {
            $thumbnailId = $this->attachFeaturedImage($postId, $category);
            $hasThumbnail = $thumbnailId > 0;
        }

        // Clean up temporary unzipped directories on the last item (for custom_url mode)
        if ($offset === $total) {
            $this->cleanupTempDirectories($definitions);
        }

        wp_send_json_success([
            'offset' => $offset,
            'total' => $total,
            'postId' => $postId,
            'postTitle' => $row['post_title'] ?? ('#' . $postId),
            'category' => $category->name ?? '',
            'hasThumbnail' => $hasThumbnail,
            'usersCreated' => $usersCreated,
            'definitions' => $definitions,
        ]);

        return true;
    }

    private function loadCustomDefinitions(): bool
    {
        $url = trim((string) get_option('definitionsUrl', ''));
        if ($url === '') {
            wp_send_json_error([
                'message' => fillitup_t('err_missing_definitions_url'),
            ], 409);
        }

        $response = wp_safe_remote_get($url, ['timeout' => 30]);
        if (is_wp_error($response)) {
            wp_send_json_error([
                'message' => fillitup_t('err_fetch_definitions', $url, $response->get_error_message()),
            ], 500);
        }
        if (wp_remote_retrieve_response_code($response) !== 200) {
            wp_send_json_error([
                'message' => fillitup_t('err_fetch_definitions', $url, 'HTTP ' . wp_remote_retrieve_response_code($response)),
            ], 500);
        }

        $json = json_decode(wp_remote_retrieve_body($response));
        if (!is_array($json) || count($json) === 0) {
            wp_send_json_error(['message' => fillitup_t('err_invalid_remote_json')], 409);
        }

        WP_Filesystem();
        global $wp_filesystem;

        $uploadDirectory = wp_upload_dir();

        foreach ($json as $entry) {
            $entry->sourceMode = 'custom_url';
            if (empty($entry->images) || !is_string($entry->images)) {
                continue;
            }

            $archiveUrl = $entry->images;
            $archive = wp_safe_remote_get($archiveUrl, ['timeout' => 30]);
            if (is_wp_error($archive)) {
                wp_send_json_error([
                    'message' => fillitup_t('err_fetch_archive', $archiveUrl, $archive->get_error_message()),
                ], 500);
            }
            if (wp_remote_retrieve_response_code($archive) !== 200) {
                wp_send_json_error([
                    'message' => fillitup_t('err_fetch_archive', $archiveUrl, 'HTTP ' . wp_remote_retrieve_response_code($archive)),
                ], 500);
            }

            $archiveUrlPath = (string) parse_url($archiveUrl, PHP_URL_PATH);
            $archiveFileName = wp_unique_filename($uploadDirectory['path'], sanitize_file_name(basename($archiveUrlPath !== '' ? $archiveUrlPath : 'archive.zip')));
            $zipPath = $uploadDirectory['path'] . '/' . $archiveFileName;
            file_put_contents($zipPath, wp_remote_retrieve_body($archive));

            $folder = uniqid('fillitup_', true);
            $target = $uploadDirectory['path'] . DIRECTORY_SEPARATOR . $folder;
            if (!wp_mkdir_p($target)) {
                $wp_filesystem->delete($zipPath);
                wp_send_json_error(['message' => fillitup_t('err_create_upload_dir')], 500);
            }

            $result = unzip_file($zipPath, $target);
            $wp_filesystem->delete($zipPath);
            if (is_wp_error($result)) {
                wp_send_json_error(['message' => $result->get_error_message()], 500);
            }

            $entry->images = $uploadDirectory['subdir'] . DIRECTORY_SEPARATOR . $folder;
            $entry->isTempDir = true;
        }

        wp_send_json_success(['definitions' => $json]);
        return true;
    }

    private function attachFeaturedImage(int $postId, object $category): int
    {
        $imported = $this->importCategoryImageToMediaLibrary($postId, $category);
        if ($imported === null) {
            return 0;
        }

        set_post_thumbnail($postId, $imported['id']);

        return $imported['id'];
    }

    /**
     * @return array{id: int, url: string}|null
     */
    private function importCategoryImageToMediaLibrary(int $postId, object $category, ?string $specificFile = null): ?array
    {
        $sourceMode = $category->sourceMode ?? 'bundled';
        $uploadDirectory = wp_upload_dir();
        $target = '';
        $filename = '';

        if ($sourceMode === 'picsum') {
            $seed = 'fillitup-' . ($category->slug ?? 'post') . '-' . $postId . '-' . random_int(1, 99999);
            $url = 'https://picsum.photos/seed/' . rawurlencode($seed) . '/1920/1280.webp';
            $response = wp_remote_get($url, ['timeout' => 25]);
            if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
                return null;
            }
            $buffer = wp_remote_retrieve_body($response);
            if ($buffer === '') {
                return null;
            }
            $filename = wp_unique_filename($uploadDirectory['path'], sanitize_file_name($seed . '.webp'));
            $target = $uploadDirectory['path'] . '/' . $filename;
            file_put_contents($target, $buffer);
        } else {
            $picked = $specificFile;
            if ($picked === null) {
                $images = $this->listCategoryImages($category);
                if (empty($images)) {
                    return null;
                }
                $picked = $images[array_rand($images)];
            }
            $filename = wp_unique_filename($uploadDirectory['path'], basename($picked));
            $target = $uploadDirectory['path'] . '/' . $filename;
            if (!copy($picked, $target)) {
                return null;
            }
        }

        if ($target === '' || !file_exists($target)) {
            return null;
        }

        require_once ABSPATH . 'wp-admin/includes/image.php';

        $filetype = wp_check_filetype($target);
        $title = preg_replace('/\.[^.]+$/', '', $filename);
        $content = '';

        $exif = @wp_read_image_metadata($target);
        if (is_array($exif)) {
            if (!empty($exif['title']) && trim((string) $exif['title']) !== '') {
                $title = (string) $exif['title'];
            }
            if (!empty($exif['caption']) && trim((string) $exif['caption']) !== '') {
                $content = (string) $exif['caption'];
            }
        }

        $url = $uploadDirectory['url'] . '/' . $filename;
        $attachment = [
            'post_mime_type' => $filetype['type'] ?: 'image/webp',
            'guid' => $url,
            'post_parent' => $postId,
            'post_title' => $title,
            'post_content' => $content,
            'post_status' => 'inherit',
        ];

        $attachmentId = wp_insert_attachment($attachment, $target, $postId);
        if (is_wp_error($attachmentId) || !$attachmentId) {
            return null;
        }

        $metadata = wp_generate_attachment_metadata($attachmentId, $target);
        if (is_array($metadata)) {
            wp_update_attachment_metadata($attachmentId, $metadata);
        }

        add_post_meta($attachmentId, '_fillitup_generated', '1', true);

        return [
            'id' => (int) $attachmentId,
            'url' => $url,
        ];
    }

    /**
     * @return array<int, string>
     */
    private function listCategoryImages(object $category): array
    {
        $sourceMode = $category->sourceMode ?? 'bundled';
        $uploadDirectory = wp_upload_dir();

        if ($sourceMode === 'bundled') {
            $baseDir = realpath(FILLITUP_DIR . 'sample-data/images');
            $relDir = isset($category->images) ? ltrim((string) $category->images, '/') : '';
            $resolvedDir = realpath(FILLITUP_DIR . $relDir);
            if ($baseDir === false || $resolvedDir === false || strpos($resolvedDir, $baseDir . DIRECTORY_SEPARATOR) !== 0) {
                return [];
            }
            $images = glob($resolvedDir . '/*.{webp,WEBP,jpg,jpeg,JPG,JPEG,png,PNG}', GLOB_BRACE);
            return is_array($images) ? $images : [];
        }

        if ($sourceMode === 'custom_url') {
            $baseDir = realpath($uploadDirectory['basedir']);
            $relFolder = isset($category->images) ? (string) $category->images : '';
            $resolvedDir = realpath($uploadDirectory['basedir'] . $relFolder);
            if ($baseDir === false || $resolvedDir === false || strpos($resolvedDir, $baseDir . DIRECTORY_SEPARATOR) !== 0) {
                return [];
            }
            $images = glob($resolvedDir . '/*.{webp,WEBP,jpg,jpeg,JPG,JPEG,png,PNG}', GLOB_BRACE);
            return is_array($images) ? $images : [];
        }

        return [];
    }

    private function generateUsers(int $count, string $role, FillItUpGenerator $generator): int
    {
        if (!get_role($role)) {
            $role = 'subscriber';
        }

        $created = 0;
        $uploadDirectory = wp_upload_dir();

        for ($i = 0; $i < $count; $i++) {
            $person = $generator->person();
            $userId = wp_create_user($person['username'], $person['password'], $person['email']);
            if (is_wp_error($userId) || !$userId) {
                continue;
            }

            wp_update_user([
                'ID' => $userId,
                'first_name' => $person['first_name'],
                'last_name' => $person['last_name'],
                'nickname' => $person['full_name'],
                'display_name' => $person['full_name'],
            ]);

            $user = new WP_User($userId);
            $user->set_role($role);
            update_user_meta($userId, '_fillitup_generated', '1');

            // Fetch AI-generated portrait from this-person-does-not-exist.com
            $avatar = $generator->fetchAvatar();
            if ($avatar !== null) {
                $filename = wp_unique_filename($uploadDirectory['path'], $avatar['filename']);
                $target = $uploadDirectory['path'] . '/' . $filename;
                if (file_put_contents($target, $avatar['body']) !== false) {
                    require_once ABSPATH . 'wp-admin/includes/image.php';
                    $attachment = [
                        'post_mime_type' => $avatar['mime_type'],
                        'guid' => $uploadDirectory['url'] . '/' . $filename,
                        'post_title' => $person['full_name'],
                        'post_status' => 'inherit',
                    ];
                    $attachId = wp_insert_attachment($attachment, $target);
                    if (!is_wp_error($attachId) && $attachId) {
                        $meta = wp_generate_attachment_metadata($attachId, $target);
                        if (is_array($meta)) {
                            wp_update_attachment_metadata($attachId, $meta);
                        }
                        add_post_meta($attachId, '_fillitup_generated', '1', true);
                        update_user_meta($userId, '_fillitup_avatar_id', (int) $attachId);
                        update_user_meta($userId, '_fillitup_avatar_url', $uploadDirectory['url'] . '/' . $filename);
                    }
                }
            }

            $created++;
        }

        return $created;
    }

    private function getRandomUser(): int
    {
        global $wpdb;
        $id = $wpdb->get_var("SELECT ID FROM {$wpdb->users} ORDER BY RAND() LIMIT 1");
        return $id ? (int) $id : 0;
    }

    /**
     * @param array<int, object> $definitions
     */
    private function generateCategories(array &$definitions): void
    {
        foreach ($definitions as $category) {
            if (empty($category->name)) {
                continue;
            }
            $name = (string) $category->name;
            $existing = term_exists($name, 'category');
            if ($existing) {
                $category->id = is_array($existing) ? (int) $existing['term_id'] : (int) $existing;
                continue;
            }
            $created = wp_insert_term($name, 'category');
            if (!is_wp_error($created) && !empty($created['term_id'])) {
                $termId = (int) $created['term_id'];
                add_term_meta($termId, '_fillitup_generated', '1', true);
                $category->id = $termId;
            }
        }
    }

    /**
     * @param array<int, string> $tags
     */
    private function ensureTags(array $tags): void
    {
        foreach ($tags as $tagName) {
            $tagName = trim((string) $tagName);
            if ($tagName === '' || term_exists($tagName, 'post_tag')) {
                continue;
            }
            $created = wp_insert_term($tagName, 'post_tag');
            if (!is_wp_error($created) && !empty($created['term_id'])) {
                add_term_meta((int) $created['term_id'], '_fillitup_generated', '1', true);
            }
        }
    }

    public function clear(): bool
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => fillitup_t('unauthorized')], 403);
        }

        check_ajax_referer('fillitup_ajax_nonce', 'nonce');

        $deletedPosts = 0;
        $deletedAttachments = 0;
        $deletedTerms = 0;
        $deletedUsers = 0;

        // 1. Delete generated attachments (and their physical files)
        $attachmentIds = get_posts([
            'post_type' => 'attachment',
            'post_status' => 'any',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
        ]);
        foreach ($attachmentIds as $attachmentId) {
            if (wp_delete_attachment((int) $attachmentId, true)) {
                $deletedAttachments++;
            }
        }

        // 2. Delete generated posts / pages / custom post types
        $postTypes = get_post_types([], 'names');
        unset($postTypes['attachment']);
        $postIds = get_posts([
            'post_type' => array_values($postTypes),
            'post_status' => 'any',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
        ]);
        foreach ($postIds as $postId) {
            if (wp_delete_post((int) $postId, true)) {
                $deletedPosts++;
            }
        }

        // 3. Delete generated categories & tags
        $terms = get_terms([
            'taxonomy' => ['category', 'post_tag'],
            'hide_empty' => false,
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
        ]);
        if (is_array($terms)) {
            foreach ($terms as $term) {
                if ($term instanceof WP_Term) {
                    $res = wp_delete_term((int) $term->term_id, $term->taxonomy);
                    if ($res === true) {
                        $deletedTerms++;
                    }
                }
            }
        }

        // 4. Delete generated users (never delete the current user)
        $currentUserId = get_current_user_id();
        $userIds = get_users([
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
            'fields' => 'ID',
        ]);
        if (!empty($userIds)) {
            require_once ABSPATH . 'wp-admin/includes/user.php';
            foreach ($userIds as $userId) {
                $uid = (int) $userId;
                if ($uid > 0 && $uid !== $currentUserId && wp_delete_user($uid)) {
                    $deletedUsers++;
                }
            }
        }

        wp_send_json_success([
            'deletedPosts' => $deletedPosts,
            'deletedAttachments' => $deletedAttachments,
            'deletedTerms' => $deletedTerms,
            'deletedUsers' => $deletedUsers,
        ]);

        return true;
    }

    /**
     * @return array{posts: int, attachments: int, terms: int, users: int}
     */
    public static function getGeneratedCounts(): array
    {
        $attachmentIds = get_posts([
            'post_type' => 'attachment',
            'post_status' => 'any',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
        ]);

        $postTypes = get_post_types([], 'names');
        unset($postTypes['attachment']);
        $postIds = get_posts([
            'post_type' => array_values($postTypes),
            'post_status' => 'any',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
        ]);

        $terms = get_terms([
            'taxonomy' => ['category', 'post_tag'],
            'hide_empty' => false,
            'fields' => 'ids',
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
        ]);

        $userIds = get_users([
            'meta_key' => '_fillitup_generated',
            'meta_value' => '1',
            'fields' => 'ID',
        ]);

        return [
            'posts' => is_array($postIds) ? count($postIds) : 0,
            'attachments' => is_array($attachmentIds) ? count($attachmentIds) : 0,
            'terms' => is_array($terms) ? count($terms) : 0,
            'users' => is_array($userIds) ? count($userIds) : 0,
        ];
    }

    /**
     * @param array<int, object> $definitions
     */
    private function getRandomCategory(array $definitions): object
    {
        $key = array_rand($definitions);
        return $definitions[$key];
    }

    /**
     * @return array<int, string>
     */
    private function getRandomTags(object $category): array
    {
        if (empty($category->tags) || !is_array($category->tags)) {
            return [];
        }

        $count = min(3, count($category->tags));
        $picked = array_rand(array_flip($category->tags), $count);

        return is_array($picked) ? $picked : [$picked];
    }

    private function getRandomMedia(object $category): string
    {
        if (empty($category->media) || !is_array($category->media)) {
            return '';
        }

        return (string) $category->media[array_rand($category->media)];
    }

    private function generateGalleryBlock(int $postId, object $category): string
    {
        if (!empty($category->galleries) && is_array($category->galleries)) {
            return (string) $category->galleries[array_rand($category->galleries)];
        }

        $importedItems = [];
        $sourceMode = $category->sourceMode ?? 'bundled';

        if ($sourceMode === 'picsum') {
            for ($i = 0; $i < 3; $i++) {
                $imported = $this->importCategoryImageToMediaLibrary($postId, $category);
                if ($imported !== null) {
                    $importedItems[] = $imported;
                }
            }
        } else {
            $images = $this->listCategoryImages($category);
            if (!empty($images)) {
                shuffle($images);
                $selected = array_slice($images, 0, min(3, count($images)));
                foreach ($selected as $imgPath) {
                    $imported = $this->importCategoryImageToMediaLibrary($postId, $category, $imgPath);
                    if ($imported !== null) {
                        $importedItems[] = $imported;
                    }
                }
            }
        }

        if (empty($importedItems)) {
            return '';
        }

        $figures = '';
        foreach ($importedItems as $item) {
            $figures .= sprintf(
                '<figure class="wp-block-image size-large"><img src="%s" alt="%s" class="wp-image-%d"/></figure>',
                esc_url($item['url']),
                esc_attr($category->name ?? 'Gallery image'),
                $item['id']
            );
        }

        return '<!-- wp:gallery {"linkTo":"none"} -->' . "\n"
            . '<figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $figures . '</figure>' . "\n"
            . '<!-- /wp:gallery -->';
    }

    /**
     * @return array<int, string>
     */
    private function getRandomSocialEmbeds(): array
    {
        $pool = [
            'https://x.com/WordPress/status/1848394851994820608',
            'https://x.com/vercel/status/1849479088253440196',
            'https://www.instagram.com/p/C-2z5yIuQ9v/',
            'https://www.instagram.com/p/DBeR8z_tA3k/',
            'https://www.facebook.com/WordPress/posts/pfbid02uL9yZ9vL4nJ2xH3yJ8c5xR7qW8nK4pL5mB6cV7dE8fG9hJ0kL1mN2oP3qR4sT5u',
            'https://www.tiktok.com/@wordpress/video/7381234567890123456',
            'https://www.tiktok.com/@nasa/video/7394567890123456789',
        ];

        shuffle($pool);
        $count = random_int(1, 2);

        return array_slice($pool, 0, $count);
    }

    /**
     * @param array<int, object> $definitions
     */
    private function cleanupTempDirectories(array $definitions): void
    {
        WP_Filesystem();
        global $wp_filesystem;

        $uploadDirectory = wp_upload_dir();
        $baseDir = realpath($uploadDirectory['basedir']);
        if ($baseDir === false) {
            return;
        }

        foreach ($definitions as $definition) {
            if (!empty($definition->isTempDir) && !empty($definition->images)) {
                $target = realpath($uploadDirectory['basedir'] . $definition->images);
                if ($target !== false && strpos($target, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_dir($target)) {
                    $wp_filesystem->delete($target, true);
                }
            }
        }
    }
}
