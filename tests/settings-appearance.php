<?php
require_once __DIR__ . '/../src/Core/Config.php';
require_once __DIR__ . '/../src/Core/Settings.php';
function get_option($key, $default = []) { return $default; }
function wp_parse_args($args, $defaults) { return array_merge($defaults, $args); }
function sanitize_text_field($value) { return trim((string) $value); }
function sanitize_hex_color($value) { return preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $value) ? $value : null; }
$settings = new \AgentOS\Core\Settings();
$result = $settings->sanitize(['appearance_accent' => '#123456', 'appearance_background' => '#fff', 'appearance_surface' => 'red; color: black', 'appearance_text' => '']);
if ($result['appearance_accent'] !== '#123456' || $result['appearance_background'] !== '#fff' || $result['appearance_surface'] !== '' || $result['appearance_text'] !== '') {
    fwrite(STDERR, "Appearance color sanitization failed\n");
    exit(1);
}
echo "PASS: appearance colors accept hex and reject invalid CSS\n";
