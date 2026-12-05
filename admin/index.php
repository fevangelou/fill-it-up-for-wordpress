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

$task = isset($_GET['task']) ? sanitize_key(wp_unslash($_GET['task'])) : '';

require_once FILLITUP_DIR . 'admin/controller.php';
$controller = new FillItUpController();
$controller->execute($task);
