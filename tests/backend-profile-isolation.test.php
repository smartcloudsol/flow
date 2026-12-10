<?php
declare(strict_types=1);

namespace SmartCloud\WPSuite\Flow {
    final class Logger { public static function debug(...$args): void {} public static function info(...$args): void {} public static function warning(...$args): void {} }
}
namespace {
    define('ABSPATH', __DIR__ . '/');
    define('SMARTCLOUD_FLOW_SLUG', 'smartcloud-flow');
    $profile = null; $meta = []; $checks = 0;
    $options = []; $blocks = [];
    final class WP_Post { public function __construct(public int $ID, public string $post_content) {} }
    final class WP_Error { public function __construct(public string $code, string $message, array $data) {} }
    final class WP_Block_Type_Registry {
        public static function get_instance(): self { return new self(); }
        public function get_registered(string $name): ?object { return null; }
    }
    function apply_filters(string $hook, mixed $value): mixed { return $hook === 'smartcloud_wpsuite_backend_profile_context' ? $GLOBALS['profile'] : $value; }
    function get_current_blog_id(): int { return 1; }
    function get_option(string $key, mixed $default): mixed { return $GLOBALS['options'][$key] ?? $default; }
    function parse_blocks(string $content): array { return $GLOBALS['blocks']; }
    function is_wp_error(mixed $value): bool { return $value instanceof WP_Error; }
    function get_post_meta(int $id, string $key, bool $single): mixed { return $GLOBALS['meta'][$id][$key] ?? ''; }
    function update_post_meta(int $id, string $key, mixed $value): bool { $GLOBALS['meta'][$id][$key] = $value; return true; }
    function add_post_meta(int $id, string $key, mixed $value, bool $unique): bool {
        return !isset($GLOBALS['meta'][$id][$key]) && update_post_meta($id, $key, $value);
    }
    function delete_post_meta(int $id, string $key): bool { unset($GLOBALS['meta'][$id][$key]); return true; }
    function check(bool $value, string $message): void { $GLOBALS['checks']++; if (!$value) throw new RuntimeException($message); }
    require __DIR__ . '/../admin/php/form-sync-meta.php';
    require __DIR__ . '/../admin/php/model.php';
    require __DIR__ . '/../includes/mcp-form-draft-sync.php';
    use SmartCloud\WPSuite\Flow\FormSyncMeta;
    use SmartCloud\WPSuite\Flow\BackendProfileState;
    use SmartCloud\WPSuite\Flow\McpFormDraftSync;

    FormSyncMeta::setFormId(10, 'existing-development-form');
    FormSyncMeta::setSyncHash(10, 'same-content-hash');
    FormSyncMeta::setSyncStatus(10, 'synced');
    $original = $meta;
    $profile = ['enabled' => true, 'id' => 'development', 'namespace' => '', 'bindingRevision' => 1, 'legacyStateOwner' => 'development'];
    check(FormSyncMeta::getFormId(10) === 'existing-development-form', 'Original state owner must preserve existing form identity.');
    $profile = ['enabled' => true, 'id' => 'production', 'namespace' => 'production', 'bindingRevision' => 2, 'legacyStateOwner' => 'development'];
    check(FormSyncMeta::getFormId(10) === null, 'Another backend must not reuse the original form ID.');
    check(FormSyncMeta::getSyncStatus(10) === null && FormSyncMeta::getSyncHash(10) === null, 'Equal content must not falsely skip sync against an empty backend.');
    FormSyncMeta::setFormId(10, 'production-form');
    FormSyncMeta::setSyncHash(10, 'same-content-hash');
    FormSyncMeta::setSyncStatus(10, 'synced');
    FormSyncMeta::setLastSynced(10, '2026-10-27T00:00:00Z');
    FormSyncMeta::setLastError(10, 'fixture-only');
    FormSyncMeta::setSourceKind(10, 'pattern');
    check(FormSyncMeta::getAllSyncMeta(10)['backendProfile'] === ['id' => 'production', 'bindingRevision' => 2], 'Editor sync response must identify its backend binding.');
    check($meta[10]['workflows_backend_form_id'] === 'existing-development-form', 'Production writes must preserve development state.');
    check(FormSyncMeta::withRenderSource(10, fn() => FormSyncMeta::getFormId(99)) === 'production-form', 'Shortcode rendering in another post must resolve its source pattern.');
    check(FormSyncMeta::getFormId(99) === null, 'Render source override must not escape its call.');
    try { FormSyncMeta::withRenderSource(10, fn() => throw new RuntimeException('fixture')); } catch (RuntimeException $error) {}
    check(FormSyncMeta::getFormId(99) === null, 'A failed render must restore prior source context.');
    FormSyncMeta::clearAllSyncMeta(10);
    check($meta === $original, 'Clearing the active profile must leave the original six meta keys exact.');
    check(BackendProfileState::optionName('smartcloud-flow') === 'wpsuite-profile/production/smartcloud-flow', 'Local product preferences require profile storage.');
    $profile['namespace'] = '../invalid';
    $rejected = false; try { BackendProfileState::metaKey('fixture'); } catch (RuntimeException $error) { $rejected = true; }
    check($rejected, 'Malformed enabled context must fail before reading another profile.');
    $profile = null;
    check(BackendProfileState::optionName('smartcloud-flow') === 'smartcloud-flow', 'Ordinary installations must keep exact legacy option names.');
    check(!isset(FormSyncMeta::getAllSyncMeta(10)['backendProfile']), 'Ordinary installations retain the original metadata response.');
    $profile = ['enabled' => true, 'id' => 'production', 'namespace' => 'production', 'bindingRevision' => 1];
    FormSyncMeta::setFormId(11, 'old-production-form');
    $oldMeta = $meta;
    $profile['bindingRevision'] = 2; $profile['stateNamespace'] = 'production/bindings/2';
    check(FormSyncMeta::getFormId(11) === null, 'Replacement binding inherited the old production form ID.');
    check(BackendProfileState::optionName('smartcloud-flow') === 'wpsuite-profile/production/bindings/2/smartcloud-flow', 'Replacement Flow option reused the old namespace.');
    FormSyncMeta::setFormId(11, 'new-production-form');
    check($meta[11]['workflows_backend_form_id__wpsuite_production'] === 'old-production-form', 'Replacement overwrote historical form metadata.');
    FormSyncMeta::clearAllSyncMeta(11);
    check($meta === $oldMeta, 'Replacement reset changed historical metadata.');

    check(!McpFormDraftSync::enabled(), 'The migration must leave MCP sync off by default.');
    $options[BackendProfileState::optionName(SMARTCLOUD_FLOW_SLUG)] = ['formsMcpDraftSyncEnabled' => true];
    check(McpFormDraftSync::enabled(), 'The active backend profile can opt in.');
    $blocks = [['blockName' => 'smartcloud-flow/form', 'attrs' => ['formName' => 'Contact'], 'innerBlocks' => [
        ['blockName' => 'smartcloud-flow/select-field', 'attrs' => ['name' => 'topic', 'optionsText' => "Sales|sales\nSupport|support"]],
    ]]];
    $draft = new WP_Post(12, 'first saved content');
    $revision = 'afb29d7c-532d-4c64-bd7d-31d47743060b';
    $snapshot = McpFormDraftSync::prepare($draft, $revision);
    check($snapshot['definition']['fields'][0]['options'][1] === ['label' => 'Support', 'value' => 'support'], 'The saved option must keep its exact label and value.');
    $receipt = ['formId' => 'mcp:account:site:12', 'revision' => $snapshot['revision']];
    check(FormSyncMeta::getFormId(12) === null, 'A draft snapshot alone must not create a binding.');
    $changed = new WP_Post(12, 'changed saved content');
    check(McpFormDraftSync::confirm($changed, $revision, $receipt) instanceof WP_Error, 'A receipt cannot bind different saved content.');
    check(McpFormDraftSync::confirm($draft, $revision, $receipt)['status'] === 'synced-draft', 'An exact successful receipt binds the form.');
    check(FormSyncMeta::getFormId(12) === $receipt['formId'], 'The editor can reuse the synced form ID.');
    $profile['bindingRevision'] = 3; $profile['stateNamespace'] = 'production/bindings/3';
    check(!McpFormDraftSync::enabled() && FormSyncMeta::getFormId(12) === null, 'Rebinding the profile cannot inherit the switch or form ID.');
    check(McpFormDraftSync::confirm($draft, $revision, $receipt) instanceof WP_Error, 'Rebinding invalidates a prior receipt.');
    $profile['bindingRevision'] = 2; $profile['stateNamespace'] = 'production/bindings/2';
    FormSyncMeta::clearAllSyncMeta(12);
    check(FormSyncMeta::getFormId(12) === null, 'Clearing the sync state must clear the draft receipt.');
    FormSyncMeta::setFormId(12, 'gutenberg-form');
    check(McpFormDraftSync::prepare($draft, $revision) instanceof WP_Error, 'A prior Gutenberg form cannot be taken over.');
    echo "Flow backend profile isolation: {$checks} checks PASS\n";
}
