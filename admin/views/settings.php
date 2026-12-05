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

class FillItUpViewSettings
{
    public string $layout = 'settings';
    public string $imageSource = 'bundled';
    public string $definitionsUrl = '';

    public function display(): void
    {
        $this->imageSource = (string) get_option('fillitup_image_source', 'bundled');
        $this->definitionsUrl = (string) get_option('definitionsUrl', '');

        $layout = FILLITUP_DIR . 'admin/layouts/' . $this->layout . '.php';
        ob_start();
        include $layout;
        $output = ob_get_clean();
        echo $output;
    }
}
