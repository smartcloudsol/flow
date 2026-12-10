<?php

namespace SmartCloud\WPSuite\Flow;

if (!defined('ABSPATH')) { exit; }

final class McpFormDraftSync
{
    private const RECEIPT_META = '_smartcloud_flow_mcp_draft_sync';
    private const MAX_SOURCE_BYTES = 192 * 1024;

    public static function enabled(): bool
    {
        return (bool) (FlowAdminSettings::fromMixed(get_option(BackendProfileState::optionName(SMARTCLOUD_FLOW_SLUG), false))->formsMcpDraftSyncEnabled ?? false);
    }

    public static function receipt(int $postId): array
    {
        $receipt = get_post_meta($postId, BackendProfileState::metaKey(self::RECEIPT_META), true);
        return is_array($receipt) ? $receipt : array();
    }

    public static function clearReceipt(int $postId): bool
    {
        return delete_post_meta($postId, BackendProfileState::metaKey(self::RECEIPT_META));
    }

    public static function prepare(\WP_Post $post, string $revision): array|\WP_Error
    {
        if (strlen($post->post_content) > self::MAX_SOURCE_BYTES) {
            return self::error('flow_form_source_too_large', 'Use editor sync for a draft of this size.');
        }
        $forms = array();
        $findForms = static function (array $blocks) use (&$findForms, &$forms): void {
            foreach ($blocks as $block) {
                if (($block['blockName'] ?? '') === 'smartcloud-flow/form') {
                    $forms[] = $block;
                }
                $findForms($block['innerBlocks'] ?? array());
            }
        };
        $findForms(parse_blocks($post->post_content));
        if (count($forms) !== 1) {
            return self::error('flow_form_source_unsupported', 'This operation requires exactly one saved Flow Form block in the draft.');
        }
        $attributes = self::attributes($forms[0]);
        $receipt = self::receipt($post->ID);
        if (!empty($attributes['endpointPath']) || (!empty($attributes['formId']) && $attributes['formId'] !== ($receipt['formId'] ?? null)) ||
            (FormSyncMeta::getEditorFormId($post->ID) !== null && FormSyncMeta::getEditorFormId($post->ID) !== ($receipt['formId'] ?? null))) {
            return self::error('flow_form_already_bound', 'Use the existing editor sync for a form with a custom destination or an existing editor-owned binding.');
        }
        $fields = self::fields($forms[0]['innerBlocks'] ?? array());
        if (is_wp_error($fields)) { return $fields; }
        if (!$fields) { return self::error('flow_form_empty', 'The saved form needs at least one field.'); }

        $name = trim((string) ($attributes['formName'] ?? '')) ?: 'Form #' . $post->ID;
        $settings = array_intersect_key($attributes, array_flip(array(
            'successMessage', 'errorMessage', 'submitLabel', 'colorMode', 'primaryColor', 'themeOverrides',
            'allowDrafts', 'showDraftResumePanel', 'draftExpiryDays', 'draftAllowDelete',
            'draftResumeTitle', 'draftResumeDescription', 'draftSaveSuccessMessage', 'workflowIds',
        )));
        $retentionMode = $attributes['submissionRetentionMode'] ?? 'inherit';
        if ($retentionMode === 'forever' || $retentionMode === 'days') {
            $settings['submissionRetentionDays'] = $retentionMode === 'forever' ? null : ($attributes['submissionRetentionDays'] ?? null);
        }
        $discussion = ($attributes['discussionEnabled'] ?? false) === true;
        $settings['contentBinding'] = array(
            'enabled' => $discussion || ($attributes['contentBindingEnabled'] ?? false) === true,
            'targetRequired' => $discussion || ($attributes['contentTargetRequired'] ?? false) === true,
        );
        if ($discussion) {
            return self::error('flow_form_source_unsupported', 'Use editor sync for a public discussion form.');
        }
        $settings['discussion'] = array('enabled' => false);
        return array(
            'postId' => $post->ID,
            'revision' => self::snapshot($post, $revision),
            'definition' => array(
                'name' => $name, 'fields' => $fields, 'settings' => $settings,
                'autoReplyTemplateKey' => (string) ($attributes['autoReplyTemplateKey'] ?? ''),
                'actions' => (array) ($attributes['actions'] ?? array()),
            ),
        );
    }

    public static function confirm(\WP_Post $post, string $revision, array $response): array|\WP_Error
    {
        $prepared = self::prepare($post, $revision);
        if (is_wp_error($prepared)) { return $prepared; }
        $formId = $response['formId'] ?? null;
        if (($response['revision'] ?? null) !== $prepared['revision'] || !is_string($formId) ||
            !preg_match('/^mcp:[a-zA-Z0-9_-]+:[a-zA-Z0-9_-]+:' . $post->ID . '$/D', $formId) || strlen($formId) > 128) {
            return self::error('flow_form_revision_conflict', 'The saved draft has changed. Read the current revision and sync again.');
        }
        $metaKey = BackendProfileState::metaKey(self::RECEIPT_META);
        $prior = self::receipt($post->ID);
        $next = array('formId' => $formId, 'revision' => $prepared['revision'], 'lastSynced' => gmdate('c'));
        if (($prior['revision'] ?? null) === $next['revision'] && ($prior['formId'] ?? null) === $formId) {
            return array('status' => 'synced-draft', 'formId' => $formId);
        }
        $written = $prior ? update_post_meta($post->ID, $metaKey, $next, $prior) : add_post_meta($post->ID, $metaKey, $next, true);
        return $written ? array('status' => 'synced-draft', 'formId' => $formId)
            : self::error('flow_form_sync_conflict', 'The synchronization state changed. Retry with the current draft revision.');
    }

    private static function snapshot(\WP_Post $post, string $revision): string
    {
        $profile = BackendProfileState::context();
        return hash('sha256', implode("\0", array(
            (string) get_current_blog_id(), (string) $post->ID,
            $profile['id'] ?? '', (string) ($profile['bindingRevision'] ?? ''), $revision, $post->post_content,
        )));
    }

    private static function attributes(array $block): array
    {
        $attributes = $block['attrs'] ?? array();
        $type = \WP_Block_Type_Registry::get_instance()->get_registered((string) ($block['blockName'] ?? ''));
        return $type ? $type->prepare_attributes_for_render($attributes) : $attributes;
    }

    private static function fields(array $nodes): array|\WP_Error
    {
        $result = array();
        $containers = array('fieldset', 'collapse', 'visuallyhidden', 'stack', 'group', 'grid', 'list', 'list-item',
            'table', 'table-row', 'table-th', 'table-td', 'timeline', 'timeline-item', 'overflow-list', 'overflow-list-item');
        $inputs = array('text', 'textarea', 'select', 'checkbox', 'checkbox-group', 'date', 'switch', 'number',
            'radio', 'password', 'pin', 'color', 'file', 'slider', 'range-slider', 'tags', 'rating', 'hidden');
        $renamed = array('range-slider' => 'rangeslider', 'visually-hidden' => 'visuallyhidden', 'table-tr' => 'table-row',
            'submit-button' => 'submit', 'save-draft-button' => 'save-draft');
        $display = array('title', 'blockquote', 'mark', 'badge', 'highlight', 'code', 'number-formatter', 'spoiler', 'image', 'text');
        foreach ($nodes as $node) {
            $blockName = $node['blockName'] ?? '';
            if ($blockName === '' || in_array($blockName, array('smartcloud-flow/success-state', 'smartcloud-flow/submission-meta'), true)) { continue; }
            if (!str_starts_with($blockName, 'smartcloud-flow/')) {
                return self::error('flow_form_source_unsupported', 'This form contains a referenced pattern or a block that requires editor sync.');
            }
            $slug = substr($blockName, strlen('smartcloud-flow/'));
            $type = $renamed[$slug] ?? $slug;
            if (in_array($slug, $display, true)) {
                $type = 'display-' . $slug;
            } elseif (str_ends_with($slug, '-field') && in_array(substr($slug, 0, -6), $inputs, true)) {
                $type = $renamed[substr($slug, 0, -6)] ?? substr($slug, 0, -6);
            } elseif (!isset($renamed[$slug]) && !in_array($slug, array_merge($containers, array('ai-suggestions', 'divider', 'wizard')), true)) {
                return self::error('flow_form_source_unsupported', 'This form contains a field that requires editor sync.');
            }
            $field = array_filter(self::attributes($node), static fn(string $key): bool =>
                !str_starts_with($key, '_') && !in_array($key, array('type', 'id', 'clientId', 'anchor', 'className', 'children', 'steps'), true), ARRAY_FILTER_USE_KEY);
            if (in_array($type, array('select', 'radio', 'checkbox-group', 'tags'), true)) {
                $optionsText = $field['optionsText'] ?? null;
                if (($field['optionsSource'] ?? 'static') === 'static' && is_string($optionsText)) {
                    $field['options'] = self::options($optionsText);
                }
                if ($type === 'checkbox-group' && (isset($field['manualOptionsText']) || isset($field['exclusiveValuesText']))) {
                    $field['manualOptions'] = self::options((string) ($field['manualOptionsText'] ?? ''));
                    $field['exclusiveValues'] = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) ($field['exclusiveValuesText'] ?? '')) ?: array()), 'strlen'));
                }
                unset($field['optionsText'], $field['manualOptionsText'], $field['exclusiveValuesText']);
            }
            if ($type === 'pin') { $field['inputType'] ??= self::attributes($node)['type'] ?? 'number'; }
            if (in_array($type, array('slider', 'rangeslider'), true)) {
                $marks = $field['marksData'] ?? null;
                if (!is_array($marks) && ($field['marks'] ?? false) === true && is_numeric($field['min'] ?? null) && is_numeric($field['max'] ?? null)) {
                    $marks = array(array('value' => $field['min']), array('value' => $field['max']));
                }
                unset($field['marksData'], $field['marks']);
                if (is_array($marks)) { $field['marks'] = $marks; }
            }
            if (in_array($type, $containers, true)) {
                $children = self::fields($node['innerBlocks'] ?? array());
                if (is_wp_error($children)) { return $children; }
                $field['children'] = $children;
            }
            if ($type === 'wizard') {
                $field['steps'] = array();
                foreach ($node['innerBlocks'] ?? array() as $step) {
                    if (($step['blockName'] ?? '') !== 'smartcloud-flow/wizard-step') { continue; }
                    $children = self::fields($step['innerBlocks'] ?? array());
                    if (is_wp_error($children)) { return $children; }
                    $field['steps'][] = array('children' => $children) + array_intersect_key(self::attributes($step), array_flip(array('title', 'description', 'hidden', 'conditionalLogic')));
                }
            }
            $result[] = array('type' => $type) + $field;
        }
        return $result;
    }

    private static function options(string $text): array
    {
        return array_values(array_map(static function (string $line): array {
            $parts = explode('|', $line);
            $label = trim($parts[0]);
            return array('label' => $label, 'value' => isset($parts[1]) ? trim($parts[1]) : $label);
        }, array_filter(array_map('trim', explode("\n", $text)), 'strlen')));
    }

    private static function error(string $code, string $message): \WP_Error
    {
        return new \WP_Error($code, $message, array('status' => 409));
    }
}
