<?php

namespace AgentOS\Feedback;

/** Authorize and prepare a saved lesson as data for a temporary feedback conversation. */
class Context
{
    public static function prepare(?array $row, array $agent, int $postId, string $agentId, string $userKey, string $mode)
    {
        $denied = static function () {
            return new \WP_Error('feedback_chat_forbidden', __('This saved lesson is unavailable.', 'agentos'), ['status' => 403]);
        };
        if (empty($agent['feedback_chat_enabled']) || !$row || $userKey === '' ||
            !hash_equals((string) ($row['user_key'] ?? ''), $userKey) ||
            (int) ($row['post_id'] ?? 0) !== $postId || (string) ($row['agent_id'] ?? '') !== $agentId) {
            return $denied();
        }
        $configuredMode = (string) ($agent['feedback_chat_mode'] ?? 'text');
        if (!in_array($mode, ['text', 'voice'], true) || !in_array($configuredMode, [$mode, 'both'], true)) {
            return $denied();
        }
        $feedback = trim((string) ($row['analysis_feedback'] ?? ''));
        if (($row['analysis_status'] ?? '') !== 'succeeded' || $feedback === '' || !is_array($row['transcript'] ?? null)) {
            return new \WP_Error('feedback_not_ready', __('Feedback is not ready for this lesson.', 'agentos'), ['status' => 409]);
        }
        $turns = [];
        foreach ($row['transcript'] as $entry) {
            if (!is_array($entry) || !in_array($entry['role'] ?? '', ['user', 'assistant'], true)) continue;
            $text = trim((string) ($entry['text'] ?? ''));
            if ($text === '') continue;
            $turns[] = ['role' => $entry['role'], 'text' => $text, 'interrupted' => !empty($entry['interrupted']) || !empty($entry['partial'])];
        }
        if (!$turns) return new \WP_Error('feedback_empty_lesson', __('This lesson has no transcript.', 'agentos'), ['status' => 409]);
        $data = wp_json_encode(['transcript' => $turns, 'feedback' => $feedback], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!is_string($data) || strlen($data) > 80000) {
            return new \WP_Error('feedback_context_too_long', __('This lesson is too long to open as a feedback conversation.', 'agentos'), ['status' => 413]);
        }
        return [
            'instructions' => trim((string) ($agent['feedback_chat_system_prompt'] ?? '')),
            'lesson_data' => $data,
            'model' => $mode === 'voice'
                ? trim((string) ($agent['feedback_chat_realtime_model'] ?? ''))
                : (trim((string) ($agent['feedback_chat_text_model'] ?? '')) ?: trim((string) ($row['analysis_model'] ?? ''))),
        ];
    }
}
