<?php
require_once dirname(__DIR__) . '/src/Feedback/Context.php';
class WP_Error { public $code; public function __construct($code, $message, $data) { $this->code = $code; } }
function __($text, $domain = '') { return $text; }
function wp_json_encode($value, $flags = 0) { return json_encode($value, $flags); }
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); echo "PASS: $message\n"; }
$agent = ['feedback_chat_enabled' => true, 'feedback_chat_mode' => 'both', 'feedback_chat_system_prompt' => 'Help the learner'];
$row = ['user_key' => 'user_7', 'post_id' => 9, 'agent_id' => 'tutor', 'analysis_status' => 'succeeded', 'analysis_feedback' => 'Practice questions', 'transcript' => [['role' => 'user', 'text' => 'Hello'], ['role' => 'assistant', 'text' => 'Welcome', 'partial' => true]]];
$prepare = static fn($r, $a, $user, $mode = 'text') => \AgentOS\Feedback\Context::prepare($r, $a, 9, 'tutor', $user, $mode);
$result = $prepare($row, $agent, 'user_7');
check(is_array($result) && str_contains($result['lesson_data'], 'Practice questions') && str_contains($result['lesson_data'], 'Welcome'), 'authorized lesson includes transcript and feedback');
check(str_contains($result['lesson_data'], '"interrupted":true'), 'partial speech remains marked');
check($prepare($row, $agent, 'user_8')->code === 'feedback_chat_forbidden', 'another user cannot access the lesson');
$disabled = $agent; $disabled['feedback_chat_enabled'] = false;
check($prepare($row, $disabled, 'user_7')->code === 'feedback_chat_forbidden', 'disabled agent denies access');
$textOnly = $agent; $textOnly['feedback_chat_mode'] = 'text';
check($prepare($row, $textOnly, 'user_7', 'voice')->code === 'feedback_chat_forbidden', 'configured mode is enforced server side');
$pending = $row; $pending['analysis_status'] = 'pending';
check($prepare($pending, $agent, 'user_7')->code === 'feedback_not_ready', 'pending feedback cannot start a chat');
$long = $row; $long['analysis_feedback'] = str_repeat('x', 80001);
check($prepare($long, $agent, 'user_7')->code === 'feedback_context_too_long', 'oversized context is rejected rather than silently truncated');
