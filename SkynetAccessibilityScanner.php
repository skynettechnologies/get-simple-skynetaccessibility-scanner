<?php
/*
Plugin Name: SkynetAccessibility Scanner
Description: Scan, monitor, and identify website accessibility issues across WCAG 2.0, 2.1, 2.2, ADA, and EAA.
Version: 1.0
Author: Skynet Technologies USA LLC
Author URI: https://www.skynettechnologies.com
*/

if (!defined('IN_GS')) {
    die('You cannot load this file directly!');
}
 
global $SITEURL;
$thisfile = basename(__FILE__, ".php");

/* Register plugin */
register_plugin(
    $thisfile,
    'SkynetAccessibility Scanner',
    '1.0',
    'Skynet Technologies USA LLC',
    'https://www.skynettechnologies.com',
    'Scan, monitor, and identify website accessibility issues across WCAG 2.0, 2.1, 2.2, ADA, and EAA.',
    'plugins',
    'scanner_admin'
);

/* Sidebar */
add_action('plugins-sidebar', 'createSideMenu', [$thisfile, 'SkynetAccessibility Scanner']);

/* Admin Page */
function scanner_admin()
{
    include GSPLUGINPATH . 'SkynetAccessibilityScanner/settings.php';
}
