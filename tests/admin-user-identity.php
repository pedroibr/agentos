<?php
require_once dirname(__DIR__) . '/src/Admin/AdminController.php';

class WP_User
{
    public int $ID;
    public string $display_name;
    public string $user_login;
    public string $user_email;
    public function __construct(int $id, string $name, string $email)
    {
        $this->ID = $id;
        $this->display_name = $name;
        $this->user_login = 'login' . $id;
        $this->user_email = $email;
    }
}
function get_user_by($field, $id) { return $id === 1 ? new WP_User(1, 'Pedro', 'pedro@example.test') : false; }
function sanitize_text_field($value) { return trim((string) $value); }
function sanitize_textarea_field($value) { return trim((string) $value); }
function sanitize_email($value) { return trim((string) $value); }
function expectIdentity($condition, $message) { if (!$condition) { throw new RuntimeException($message); } echo "PASS: $message\n"; }

$class = new ReflectionClass(AgentOS\Admin\AdminController::class);
$controller = $class->newInstanceWithoutConstructor();
$resolve = $class->getMethod('resolveUserMeta');
$resolve->setAccessible(true);
$meta = $resolve->invoke($controller, 'user_1', []);
expectIdentity($meta['wp_user_id'] === 1 && $meta['name'] === 'Pedro' && $meta['email'] === 'pedro@example.test', 'WordPress identity is recovered from the user key');
$meta = $resolve->invoke($controller, 'user_1', ['name' => 'Custom', 'email' => 'custom@example.test', 'notes' => 'kept']);
expectIdentity($meta['name'] === 'Custom' && $meta['email'] === 'custom@example.test' && $meta['notes'] === 'kept', 'existing profile values take precedence');
$meta = $resolve->invoke($controller, 'user_1', ['wp_user_id' => 2]);
expectIdentity($meta['wp_user_id'] === 2 && $meta['name'] === '', 'explicit missing links do not fall back to another account');
foreach (['user_0', 'user_01', 'guest_1', 'user_1_extra'] as $key) {
    $meta = $resolve->invoke($controller, $key, []);
    expectIdentity($meta['wp_user_id'] === 0 && $meta['email'] === '', 'noncanonical key does not infer a WordPress account: ' . $key);
}
$merge = $class->getMethod('mergeUsers');
$merge->setAccessible(true);
$users = $merge->invoke($controller, [['user_key' => 'user_1', 'sessions' => 3]], [], 'pedro@example.test', 100);
expectIdentity(count($users) === 1 && $users[0]['sessions'] === 3 && $users[0]['meta']['email'] === 'pedro@example.test', 'user list can search resolved email and retain usage counts');
