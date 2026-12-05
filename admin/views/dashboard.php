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

class FillItUpViewDashboard
{
    public string $layout = 'dashboard';

    /** @var array<string, mixed> */
    public array $info = [];

    /** @var array{posts: int, attachments: int, terms: int, users: int} */
    public array $counts = [
        'posts' => 0,
        'attachments' => 0,
        'terms' => 0,
        'users' => 0,
    ];

    public function display(): void
    {
        $gdVersion = false;
        $webpSupport = false;
        if (extension_loaded('gd')) {
            $gdInfo = gd_info();
            $gdVersion = $gdInfo['GD Version'] ?? true;
            $webpSupport = !empty($gdInfo['WebP Support']);
        }

        $this->info = [
            'php' => PHP_VERSION,
            'gd' => $gdVersion,
            'webp' => $webpSupport,
            'memory' => (string) ini_get('memory_limit'),
            'imageSource' => (string) get_option('fillitup_image_source', 'bundled'),
        ];

        $this->counts = FillItUpController::getGeneratedCounts();

        $layout = FILLITUP_DIR . 'admin/layouts/' . $this->layout . '.php';
        ob_start();
        include $layout;
        $output = ob_get_clean();
        echo $output;
    }
}
