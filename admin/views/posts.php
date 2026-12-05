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

class FillItUpViewPosts
{
    public string $layout = 'posts';

    /** @var array<int, WP_Post_Type> */
    public array $postTypes = [];

    public string $imageSource = 'bundled';

    public function display(): void
    {
        $native = [];
        $postType = get_post_type_object('post');
        $pageType = get_post_type_object('page');
        if ($postType instanceof WP_Post_Type) {
            $native[] = $postType;
        }
        if ($pageType instanceof WP_Post_Type) {
            $native[] = $pageType;
        }

        $custom = get_post_types([
            'public' => true,
            '_builtin' => false,
        ], 'objects');

        $this->postTypes = array_merge($native, is_array($custom) ? array_values($custom) : []);
        $this->imageSource = (string) get_option('fillitup_image_source', 'bundled');

        $layout = FILLITUP_DIR . 'admin/layouts/' . $this->layout . '.php';
        ob_start();
        include $layout;
        $output = ob_get_clean();
        echo $output;
    }
}
