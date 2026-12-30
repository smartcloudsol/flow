
=== SmartCloud Flow – Block‑based Forms & Workflow Automation ===
Contributors: smartcloud
Tags: forms, workflows, gutenberg, aws, automation
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.4.23
License: MIT
License URI: https://mit-license.org/
Text Domain: smartcloud-flow

Build 22-language multi-step forms with save and resume, discussions, ratings, and AWS workflows for dynamic or static WordPress.

== Description ==

**SmartCloud Flow** is a block-based forms and workflow plugin for WordPress, with explicit support for multi-step journeys, save and resume, backend-powered discussions and ratings, static WordPress delivery, and optional AWS workflows.

It combines a modern Gutenberg editor experience with a React/Mantine runtime for forms, a native `<dialog>`-based light-DOM modal block, and an optional AWS backend, so site owners can design forms and supporting UI in WordPress while choosing where submissions should be posted and, in Pro, running submissions, templates, workflows, and integrations in their own AWS account.

Flow is part of the WP Suite product family by Smart Cloud Solutions, Inc. WP Suite keeps WordPress as the CMS and editing layer, while optional connected features can extend selected workflows into modular AWS-backed services for identity, AI, APIs, workflows, protected routes, and static delivery. The free Flow features described here do not require a WP Suite account, subscription, or AWS backend unless you explicitly configure an external service or upgrade-only backend feature.

**Free mode**

Flow does not require a hosted SaaS backend or a WP Suite connection to render forms.
In Free mode, each form can post directly from the browser to a URL you define per form. That endpoint may be:

* your own custom endpoint,
* a WordPress-side endpoint you implement yourself, or
* the Flow backend submission endpoint, if you later deploy it.

**Pro mode**

Pro becomes available after connecting your WordPress site to a WP Suite workspace. It is designed to work especially well with the separately deployed **WP Suite Flow Backend** in your own AWS account.

A typical Pro setup is:

* deploy the Flow backend to AWS,
* add the published backend API base URL to **Gatey** as a separate API,
* choose the desired protection mode for that API (`IAM` or `COGNITO`, matching the backend deployment),
* then select that API in **SmartCloud → Flow Settings → API Settings**.

This lets Flow use Gatey-aware authenticated API access, while keeping the backend in your own AWS account.

**Key features**

* **22-language frontend localization** — Frontend controls include **22 built-in languages**, follow the active WordPress or multilingual-provider locale, and support RTL where applicable.
* **Shared WP Suite translation catalog** — Override matching strings once for Gatey, AI-Kit, and Flow, set a site-wide fallback locale, or add further locales from **SmartCloud → Global Settings → Custom Translations** without editing plugin files.
* **Gutenberg form builder** — Build forms with a dedicated Form block, layout/container blocks, and rich field blocks.
* **Single React runtime per form** — Front-end forms run as one mounted React tree.
* **Discussion and rating surfaces** — Publish threaded discussions, collect ratings through a Form, and place a standalone Rating Summary block anywhere the same content target needs an aggregate score and distribution.
* **Light-DOM modal block** — Wrap any Gutenberg content in a native dialog with class and data-attribute triggers, hash opening, default header/body/actions slots, action-role aware buttons, and a stable browser API on `WpSuite.plugins.flow.modals`.
* **Light-DOM gallery block** — Build a Mantine-free gallery/lightbox from core Image blocks with previous/next controls, optional thumbnails, optional captions/counter, and modal-aware start positions driven by outer trigger classes.
* **Rich display & content blocks** — Use styled content primitives such as blockquotes, marks, badges, code blocks, spoilers, lists, tables, timelines, and overflow lists alongside inputs.
* **API-backed options & request controls** — Load select, radio, checkbox-group, and tags options from API/autocomplete endpoints with configurable methods, headers, parameters, selected-value mapping, and runtime interpolation.
* **Conditional logic & validation** — Show/hide, enable/disable, require/optional, and other rule-based field behavior.
* **Theme overrides & design tokens** — Theme both interactive controls and display/content blocks inside the Shadow DOM with Mantine variables and stable `--flow-*` CSS tokens.
* **Shortcodes & Elementor support** — Reuse forms or content roots via shortcode and Elementor integrations.
* **Flexible submission target model** — Submit directly from the browser to a per-form endpoint URL with configurable HTTP methods, optional request headers, and runtime interpolation.
* **Runtime events & host-page integration** — Listen for submit, draft, wizard, modal, and API-loading error events from outer-page JavaScript.
* **Pro: backend-aware operation** — Connect Flow to the AWS-hosted Flow backend for durable submissions, admin tooling, templates, workflows, and webhook-driven automation.
* **Pro: backend form sync** — Optionally sync Gutenberg-defined forms into canonical backend form definitions stored in AWS.
* **Pro: admin application** — Manage submissions, templates, workflows, and backend/API settings from WordPress admin.
* **Pro: workflow automation** — Event-driven automation for emails, webhooks, status changes, and related operational flows.
* **Pro: security & ownership** — Deploy into your own AWS account and choose auth modes such as `IAM` or `COGNITO`.

You can find continuously expanding documentation at:
https://wpsuite.io/docs/

This plugin is not affiliated with or endorsed by Amazon Web Services or the WordPress Foundation. All trademarks are property of their respective owners.

== Free and Pro Usage Notice ==

Flow works in **Free mode** without registration or subscription.

In Free mode:

* forms are rendered in the browser,
* submissions are posted directly to the endpoint URL configured for the form,
* no WP Suite connection is required.

Flow does **not** inherently store submissions in WordPress. If you want submissions handled inside WordPress, you need to implement and expose your own receiving endpoint there.

**Pro features** are optional and become available after connecting your WordPress site to a WP Suite workspace.

The main Pro scenario is to use the separately deployed **WP Suite Flow Backend** in your own AWS account. In that setup:

* you publish the backend API,
* register that API in Gatey,
* choose its protection mode (`IAM` or `COGNITO`),
* and select that API in **SmartCloud → Flow Settings → API Settings**.

This simplifies secure communication between the WordPress-side Flow plugin and the AWS-hosted backend.

== Installation ==

1. Upload the plugin ZIP (or install from the WordPress plugin repository).
2. Activate the plugin through the “Plugins” screen in WordPress.
3. Go to **WP Admin → SmartCloud → Flow Settings**, review the configuration.
4. Build a form in Gutenberg and configure its submission target.
5. Optionally, for Pro:
   * connect the site to a WP Suite workspace,
   * deploy the WP Suite Flow Backend into AWS,
   * add the backend API to Gatey,
   * then select that API in **SmartCloud → Flow Settings → API Settings**.

== Machine-readable resources ==

* Plugin manifest: https://wpsuite.io/.well-known/ai-plugin.json
* OpenAPI spec (backend): https://wpsuite.io/.well-known/openapi.yaml

== Frequently Asked Questions ==

= Does Flow work without an AWS backend? =
Yes. Flow can render forms and submit them directly from the browser to any endpoint URL you configure for the form.

= Does Flow store submissions in WordPress? =
Not by default. Flow posts to the configured endpoint. If you want WordPress to receive and store submissions, you need to implement a receiving endpoint on the WordPress side yourself.

= Does Flow send my data to third parties? =
Only when your configured submission target or protection settings require it. For example, if you enable reCAPTCHA or post to an external backend endpoint, the browser will make external network calls. See **External Services** below.

= What is the easiest Pro setup? =
Deploy the WP Suite Flow Backend into your own AWS account, register its API base URL in Gatey as a separate API, configure the matching protection mode (`IAM` or `COGNITO`), and then select that API in **SmartCloud → Flow Settings → API Settings**.

= What happens if I disable the backend? =
Forms can still work as long as they submit to another valid configured endpoint. Backend-dependent features such as submissions management, templates, workflows, and related admin tooling will no longer be available through that backend connection.

= Will it work with static exports? =
Yes. Flow runs in the browser and can submit directly to the configured endpoint, so WordPress/PHP does not need to proxy the request.

= Does this work outside Gutenberg? =
Yes. Use the `[smartcloud-flow-form]` or `[smartcloud-flow-content-root]` shortcode, or the Elementor Flow Form / Flow Content Root widgets. Developers can also integrate the JavaScript APIs directly.

= Can Flow load field options from my API? =
Yes. Select, radio, checkbox-group, and tags fields can fetch options from API or autocomplete endpoints. You can configure request methods, headers, parameters, response mapping, selected-value mapping, and runtime interpolation tokens.

= Can host-page JavaScript react to Flow runtime errors? =
Yes. Flow emits browser events such as `smartcloud-flow:submit-success`, `smartcloud-flow:error`, `smartcloud-flow:options-request-error`, and modal lifecycle events so host pages can show custom UI, analytics, or recovery flows.

= Can I reuse a Flow Content Root outside Gutenberg? =
Yes. Use `[smartcloud-flow-content-root id="123"]` with a reusable block / pattern that contains a Flow Content Root block.

= Can Flow open Gutenberg content in a modal? =
Yes. Flow includes a dedicated Modal top-level block that renders in the light DOM with the native `<dialog>` element. You can open it from class-based triggers, `data-wps-flow-*` attributes, URL hashes, or the browser API on `WpSuite.plugins.flow.modals`. The editor can seed header, body, and actions sections, and action buttons inside the modal actions area can be assigned primary, secondary, or dismiss behavior from the core/button toolbar.

= Can Flow open a shared gallery at a specific image? =
Yes. Put a Gallery block inside a Flow Modal, give the gallery a `galleryId`, and open the modal from a neighboring core Image or core Button block whose wrapper includes `wps-flow-modal-open--{modalId}`, `wps-flow-gallery-target--{galleryId}`, and `wps-flow-gallery-index--N`. The gallery starts on the requested 1-based image and visitors can keep browsing with previous/next controls and optional thumbnail navigation.

== Screenshots ==

1. A visitor form rendered on the frontend.
2. Forms & Workflows summary with separate backend-access guidance.
3. Building a form and configuring its fields in Gutenberg.
4. Component guidance and inspected usage for Flow blocks.

== External Services ==

This plugin may integrate with the following external services, depending on configuration:

1. **Google reCAPTCHA v3 (optional)**
   - **What it is & what it’s used for:** Client-side bot detection. If enabled, Flow can request reCAPTCHA tokens in the browser to protect submissions.
   - **What data is sent & when:** The browser may contact Google to retrieve a token. That token may then be included in submission requests.
   - **How to configure:** Enter your reCAPTCHA site key/secret in the relevant Flow or shared WP Suite settings.
   - **Links:**
     - About reCAPTCHA: https://www.google.com/recaptcha/about/
     - Google Terms: https://policies.google.com/terms
     - Google Privacy: https://policies.google.com/privacy

2. **Customer-configured submission endpoint / Flow backend endpoint**
   - **What it is & what it’s used for:** The endpoint URL configured for a form submission. In Free mode this may be any URL you control. In Pro, it is commonly the AWS-hosted Flow backend.
   - **What data is sent & when:** Form field values and, depending on your implementation, related submission metadata. For Pro backend flows, uploaded file references, template variables, and workflow/event metadata may also be sent.
   - **Where it goes:** Requests are sent directly from the browser to the configured endpoint URL, either through direct fetch calls or, in Pro, through a Gatey-integrated authenticated API flow.
   - **How it’s called:** Standard HTTPS requests. Authentication depends on your configuration and may be none, IAM, or Cognito-based.

3. **WP Suite platform connection (optional; workspace linking and shared features)**
   - **When it applies:** When you connect the site to a WP Suite workspace to enable Pro features and shared admin capabilities.
   - **What it’s used for:** Workspace linking, shared admin capabilities, license/subscription handling, and related WP Suite platform features.
   - **What data may be sent:** Minimal site/workspace identifiers and authentication/session data required for linking and management.
   - **Where it goes:** Secure HTTPS requests to WPSuite.io services such as `wpsuite.io` and `api.wpsuite.io`.
   - **Links:**
     - WPSuite.io Privacy Policy: https://wpsuite.io/privacy-policy
     - WPSuite.io Terms of Use: https://wpsuite.io/terms-of-use

4. **Amazon Cognito (optional; authentication for protected APIs)**
   - **When it applies:** When your Flow backend API or related WP Suite services are protected with Cognito and the site uses Cognito-based authentication.
   - **What it’s used for:** User authentication and token-based authorization for protected API calls.
   - **Links:**
     - AWS Service Terms: https://aws.amazon.com/service-terms/
     - AWS Privacy: https://aws.amazon.com/privacy/

5. **Stripe (optional; subscription/purchase flow)**
   - **When it applies:** Only when the user opens the optional WP Suite subscription / purchase flow in the shared admin component.
   - **What it’s used for:** Displaying hosted pricing/subscription UI for optional paid features.
   - **What data may be sent:** Browser/session data required by Stripe to render the hosted purchase UI and process the purchase flow.
   - **Links:**
     - Terms: https://stripe.com/legal/consumer
     - Privacy: https://stripe.com/privacy

== Trademark Notice ==

Amazon Web Services, AWS, Amazon EventBridge, Amazon DynamoDB, Amazon SES, and Amazon Cognito are trademarks of Amazon.com, Inc. or its affiliates.
Google reCAPTCHA is a trademark of Google LLC.
WordPress is a trademark of the WordPress Foundation.

SmartCloud Flow is an independent project and is **not affiliated with, sponsored by, or endorsed by** Amazon Web Services, Google, or the WordPress Foundation.

== Source & Build ==

**Public (free) source code:**
All code that ships in the public (free) version of Flow is available here: https://github.com/smartcloudsol/flow

**Build & distribution:**
Flow is shipped to WordPress.org as a pre-built distribution. Build steps and developer notes are maintained in the GitHub repository documentation.

**Shared WP Suite admin and localization:**
The bundled WP Suite Hub admin originates from the `wpsuite-admin/` module in https://github.com/smartcloudsol/smartcloud-wpsuite and is packaged under `smartcloud-wpsuite/`. It owns the site-wide custom translation catalog used by Gatey, AI-Kit, and Flow, alongside shared workspace linking, licence validation, and subscription management.

**Pro-only features (source availability):**
Flow Pro includes additional functionality such as backend-powered submissions management, templates, workflows, and webhook dispatching. The code that enables these paid features is distributed to Pro users but is not published in the public repository.

== Changelog ==

= 1.4.23 =
* Update the shared sign-in components in WP Suite Hub 2.7.22.

= 1.4.22 =
* WP Suite Hub 2.7.21 checks the current workspace before opening subscription plans. If billing details cannot be loaded, you can retry safely without starting a second customer record.

= 1.4.21 =
* Add an opt-in Admin MCP setting to sync the exact saved Flow form revision from a Composer draft through a compatible Flow backend.

= 1.4.20 =
* Update the bundled WP Suite Hub to 2.7.20 with Admin MCP guidance for workflow activation and deactivation requests.

= 1.4.19 =
* Update the shared WP Suite Hub with category controls for the Public Flow catalog.

= 1.4.18 =
* Update WP Suite Hub to 2.7.18 so Shared knowledge audiences works with an empty Commerce feature mapping.

= 1.4.17 =
* Update the bundled WP Suite Hub.

= 1.4.16 =
* Test local block editor and frontend compatibility with WordPress 7.2 RC4.

= 1.4.15 =
* Include the MCP guide for Flow blocks and configuration discovery.

= 1.4.14 =
* Use the Flow backend configuration from a linked cloud deployment.
* Highlight pending deployment recommendations in the WP Suite overview and Tools menu.

= 1.4.13 =
* Update the shared WP Suite Hub with WordPress asset enqueueing and translatable validation messages.

= 1.4.12 =
* Update the shared WP Suite Hub to 2.7.14 for passkey MFA compatibility.

= 1.4.11 =

* Load the smaller authentication SDK for frontend integrations.
* Update the shared WP Suite Hub.

= 1.4.9 =
* Updates the shared WP Suite Hub for more reliable passkey MFA status and preserves existing authenticator preferences.

= 1.4.8 =
* Update the shared WP Suite Hub for authentication compatibility across installed WP Suite plugins.

= 1.4.7 =
* Update shared WP Suite Hub authentication compatibility and improve Hub ownership when WP Suite plugins are installed together.

= 1.4.6 =
* Load the UI vendor with rendered frontend components while preserving the global frontend API.
* Improve WordPress compatibility and shared administration dependencies.
* Bundle the coordinated WP Suite Hub 2.7.6 update.

= 1.4.5 =
* Improve update tracking for shared licence, configuration and translation assets.

= 1.4.4 =
* Refresh compatible form and authentication UI dependencies.
* Update the shared WP Suite Hub and its UI dependencies.

= 1.4.3 =
* Improve account connection reliability and recovery in WP Suite Hub.
* Reduce duplicate backend capability checks when opening Forms & Workflows.

= 1.4.2 =
* Improve reliability and compatibility with WP Suite Hub 2.7.2.

= 1.4.1 =
* Improve the shared WordPress admin backend selectors and clarify production and development connection setup.
* Bundle WP Suite Hub 2.7.1 with separate profile drafts, connection-field guidance and existing stale-tab safeguards.


= 1.4.0 =
* Keep Flow settings and form synchronization metadata separate for each supported backend profile.
* Do not treat a shared Gutenberg form identifier or another profile's synced state as proof that the current backend has its form definition.
* Render and synchronize forms using their selected backend state while preserving authored WordPress content and ordinary legacy connections.
* Update Flow Core to 1.1.14 and shared Hub to 2.7.0. Backend definitions, workflows and runtime state require a separate migration when changing production backends.

= 1.3.5 =
* Keep workflow steps collapsed into readable summaries and independently open as many steps as needed.
* Edit expanded steps directly in the unsaved workflow draft; confirm step removal with a full-screen overlay, and keep confirmation-dialog Escape from closing the workflow editor.
* Preserve workflow execution, step order and existing saved definitions; this release changes the admin editing experience only.

= 1.3.4 =
* Refresh the shared AI Kit Core build dependency to 1.5.21 for compatible block builds.
* Preserve existing block definitions, authored copy, serialization and frontend shadow-asset declarations.

= 1.3.3 =
* Refresh the shared AI Kit core dependency for compatibility with verified structured-content presentation contracts.
* Preserve existing block definitions, authored copy, serialization and frontend shadow-asset declarations.

= 1.3.2 =
* Static export: Declare form and frontend Operations stylesheet dependencies before initialization while preserving shadow DOM isolation.
* Compatibility: Update AI Kit Core to 1.5.19 and shared Hub to 2.6.1; improve placeholder translation guidance and shared PHP translation domains.

= 1.3.1 =
* Dependencies: Update the shared AI Kit Core dependency to 1.5.18 for compatible block builds.

= 1.3.0 =
* Show backend mode, resolved API URL and saved workflow, template and webhook counts in one compact Status panel.
* Load resource counts only when expanded and reuse cached results; show unavailable counts separately from successful zero results.
* Show current form and editor screenshots in the Getting started guide, with accessible image dialogs.
* Improve shared navigation alignment, connection details, inline help and setup field guidance.
* Bring Forms & Workflows guidance and detailed settings together, with real scoped block-usage counts and Patterns access.
* Explain supported blocks, widgets and shortcodes through contextual help without repeating generic editor links.
* Security: Update the bundled ProseMirror editor and DOMPurify sanitizer to patched releases.
* Add shared product navigation and separate Platform Settings with reCAPTCHA, Styling and Translations tabs.
* Preserve existing admin links, permissions and compatibility with older plugin menus.

= 1.2.12 =
* Styling: Load the shared WP Suite Theme CSS and any additional stylesheet URLs configured in WP Suite General Settings, in order, inside the form, content, discussion, and rating shadow roots.
* Dependencies: Bundle WP Suite Hub 2.5.17 and refresh the shared core packages.

= 1.2.11 =
* Dependencies: Refresh the AI Kit core package used by Flow blocks for compatibility with the category-path knowledge contract.

= 1.2.10 =
* Dependencies: Refresh the AI Kit core package used by Flow blocks for compatibility with the updated chatbot contract.

= 1.2.9 =
* Dependencies: Bundle WP Suite Hub 2.5.16 so Static Publisher is notified when the shared translation catalog changes.

= 1.2.8 =
* Email templates: Edit a default locale and any number of localized subject, HTML body, and text body variants in one template editor.
* Compatibility: Require Flow backend template capability 2 before saving localized variants, while keeping legacy single-language templates editable against older backends.
* Template editor: Keep the locale menu usable when many language variants are configured.
* Form options: Apply matching shared-catalog translations to labels loaded from API and autocomplete endpoints while preserving option values and unmatched labels.
* Localization: Use consistent formal address across the updated German, Spanish, and Hungarian frontend catalogs.

= 1.2.7 =
* Dependencies: Bundled WP Suite Hub 2.5.15 with the Amplify preview.3 runtime that supplies the corrected Authenticator translations.
* Compatibility: Guard shared Hub constants when another WP Suite plugin already owns the runtime, avoiding duplicate-constant warnings during updates and CLI operations.
* Forms: Include the resolved Flow locale in the submission identity as well as the existing submission and saved-draft context.

= 1.2.6 =
* Localization: Added the shared site translation catalog so custom strings resolve consistently across WP Suite plugins and site locales.
* Forms: Apply matching shared-catalog translations to authored labels, placeholders, descriptions, actions, and success-state content while preserving unmatched authored text.
* Dependencies: Updated WP Suite Core to 2.4.2, Flow Core to 1.1.12, and the bundled WP Suite Hub to 2.5.14.

= 1.2.5 =
* Packaging: Reissued the governed form registration and localization fixes from 1.2.4 as a clean WordPress.org release.

= 1.2.4 =
* Composer: Corrected the registered Group, Stack, and Grid block contracts used for governed Flow materialization.
* Composer: Allows canonical headings, paragraphs, and Buttons inside governed success states so complete localized contact forms validate without Custom HTML.
* Fix: Registered the shipped Checkbox Group and Hidden Field blocks in the WordPress bootstrap so governed forms using them can be validated, inserted, and rendered.
* Maintenance: Added release checks that keep the PHP registration list aligned with block metadata, editor imports, implementations, and packaged WordPress build output.
* Maintenance: Made every Stylelint gate deterministic and excluded generated admin bundles from source CSS linting.

= 1.2.3 =
* Localization: Uses the shared site locale and text direction for frontend runtimes while preserving authored block labels and current form state.
* Maintenance: Refreshed the shared WP Suite cores, Amplify preview packages, WordPress packages, and build dependencies with React 18 pinned for WordPress compatibility.

= 1.2.2 =
* Compatibility: Added backend capability discovery and per-operation enforcement so unsupported Pro functions stay unavailable until the connected backend advertises them.
* Admin: Shows backend compatibility and disables unsupported submissions or workflow screens while preserving configuration access.

= 1.2.1 =
* Packaging: Added the Rating Summary block files omitted from the previous WordPress.org package.

= 1.2.0 =
* Feature: Added a standalone Rating Summary block for backend-calculated averages, counts, and optional rating distributions.
* Integration: Refreshes matching summaries after successful Flow submissions and supports current WordPress or explicit content targets on dynamic and static pages.

= 1.1.25 =
* Documentation: Made multi-step, save and resume, discussions, ratings, static WordPress, and AWS workflows explicit in the plugin short description and opening overview.

= 1.1.24 =
* Compatibility: Declared compatibility with WordPress 7.1.
* Feature: Added optional or required Gatey/Cognito identity for discussions, backend-enforced group access, verified author-name templates, owner edit/delete, moderator delete, confirmation, and per-viewer action capabilities.
* Feature: Added locale-aware discussion dates, edited indicators, and a reusable add-another-comment action after successful submission.
* Fix: Resolved synchronized form IDs correctly in dynamic form and discussion renderers.
* Fix: Passed synchronized form IDs to shortcode-rendered forms using the supported formId attribute.
* Fix: Used the current site's Flow REST URL for editor sync metadata so subdirectory multisite forms synchronize against the correct site.

= 1.1.23 =
* Compatibility: Matched Composer-generated field payloads to the current Gutenberg save contract so generated Flow forms open without block recovery.
* Submission: Allowed non-file forms to post directly to an absolute custom endpoint without requiring a backend form ID.
* Editor: Bypassed backend form sync and backend workflow controls when a form uses a custom endpoint.

= 1.1.22 =
* Multisite: Store shared Hub ownership per site and recognize network-activated owners.

= 1.1.21 =
* Feature: Added content-bound submissions, nested public discussions, moderation, tombstones, reply counters, and backend-powered discussion rendering.
* Reliability: Added idempotent transactional discussion writes, per-form retention, TTL payload cleanup, and operational alarms.
* Admin: Added content-target filters, publication moderation, privacy purge, and thread context navigation.
* Fix: New Flow Form blocks no longer receive a default endpoint path.

= 1.1.20 =
* Accessibility: Scroll the form status alert into view after a failed final submission while respecting reduced-motion preferences.
* Localization: Completed submission, validation, human-verification, and runtime interface translations across every bundled locale.

= 1.1.19 =
* Dependency: Replaced the deprecated SmartCloud Amplify UI 6.16.0 package line with exact supported 6.15.5/3.6.5/6.15.5 versions and rebuilt the shared vendor runtime.
* Reliability: Preserved reCAPTCHA classification and retryability metadata, and report temporary provider outages separately without exposing sensitive response data.

= 1.1.18 =
* Compatibility: Restored ownership-safe WP Suite Theme CSS fragment updates on WordPress-managed Custom CSS storage.

= 1.1.17 =
* Feature: Added native, server-rendered Gutenberg fallback content for Flow Form and Content Root while their React interfaces initialize.
* Fix: Preserved native rendered Gutenberg child markup inside server-rendered Flow fallback content.
* Performance: Mounted React into dedicated child roots so authored fallback content remains visible until React commits.
* Compatibility: Preserved pattern-ID shortcode and Elementor rendering without requiring fallback content outside Gutenberg patterns.
* Compatibility: Allowed authored React fallback blocks and their native Gutenberg content in Form and Content Root Abilities validation.
* Safety: Kept fallback blocks restricted to their supported direct parent roots.
* Packaging: Renamed the bundled shared runtime directory to `smartcloud-wpsuite`.
* Migration: Made `smartcloud-wpsuite` the canonical admin, option, and REST namespace while retaining legacy aliases for rolling upgrades.
* Cleanup: Added multisite-aware uninstall removal for Flow settings and backend-sync metadata without touching shared WP Suite licences.

= 1.1.16 =
* Maintenance: Refreshed the Flow package chain, AWS Amplify UI integration, WordPress build tooling, and dependency security fixes.
* Compatibility: Updated the bundled shared Hub runtime to 2.5.7.

= 1.1.15 =
* Fix: Added visible, localized, and accessible failure feedback across public form submission, wizard, draft-resume, and AI-suggestion actions while preserving entered values for retry.
* Fix: Added distinct handling for human-verification, validation, authorization, throttling, network, backend, and cancellation outcomes with safe status, error-code, and request-ID diagnostics.
* Theming: Aligned submit, save-draft, wizard, and draft-resume action states with resolved Mantine primary and contrast colors and shared WP Suite shadow-root styling.
* Shared Hub: Added ownership-safe WP Suite Theme CSS fragment updates and hardened the frontend settings bootstrap for CSS-rich configuration values.
* Compatibility: Updated the bundled shared Hub runtime to 2.5.6.

= 1.1.14 =
* Fix: Made the shared WP Suite Abilities foundation safe to load from multiple product plugin paths without redeclaring its base provider class.
* Compatibility: Updated the bundled shared Hub runtime to 2.5.5 so existing sites re-elect a current Hub owner after upgrading.

= 1.1.13 =
* Feature: Added an optional native WordPress Abilities API provider for Flow component discovery, schema inspection, validation, materialization, runtime capability reporting, and safe backend status inspection.
* Compatibility: The provider loads only when the WordPress Abilities API and the shared WP Suite Hub abilities layer are available, so existing Flow behavior is unchanged on older WordPress runtimes.
* Integration: Added a private provider profile for SmartCloud Agent Composer without adding a product-level MCP server or public MCP exposure.
* Safety: Flow does not register a server-side sync-form ability; backend synchronization remains the existing editor-save workflow.

= 1.1.12 =
* Compatibility: Refined paid-feature handling in preparation for upcoming WP Suite Agency subscriptions.

= 1.1.11 =
* Docs: Updated WP Suite brand wording and platform positioning across the readme.

= 1.1.10 =
* Performance: Added schedule-after-initial-paint mounting so frontend UI yields the main thread sooner and improves early paint metrics where supported.
* Feature: Added the Gallery block with modal-aware start-position support, so outer trigger CSS/classes can open a Flow modal directly on a selected gallery item.
* Feature: Flow now loads shared WP Suite Theme CSS inside supported shadow-root UI for reusable site-wide styling alongside per-block overrides.
* Feature: Added pattern override support so synced patterns can override selected original block attributes without duplicating the whole pattern.

= 1.1.9 =
* Performance: Moved frontend runtime scripts and shared vendor assets to the footer and enabled deferred loading where safe, reducing render-blocking work during initial page load.
* Internal: Improved script loading order so lightweight bootstrap data can be available early without forcing heavier frontend dependencies into the page head.

= 1.1.8 =
* Fix: Added explicit escaped output handling for the modal block rendered content template to satisfy WordPress plugin security checks.
* Fix: Added explicit escaped output handling for the Flow Patterns shortcode column markup in wp-admin to satisfy WordPress plugin security checks.

= 1.1.7 =
* Fix: Async modal actions now expose a generic pending state on the active trigger while awaited handlers are running.
* Fix: Modal header spacing now only reserves room for the built-in close button when that button is actually rendered.
* Docs: Expanded the modal API documentation for dismiss lifecycle handling, role-based actions, and async action behavior.

= 1.1.6 =
* Fix: Modal triggers now detect class-based hooks on Gutenberg button wrapper elements more reliably.
* Fix: Modal dismiss and default actions now run more consistently for overlay clicks, Escape, close buttons, and other close paths.
* Fix: Modal sizing and scroll behavior are more stable for full-height dialogs, sticky header/actions slots, background scroll locking, and slot wrappers converted between Group/Stack layouts.
* Fix: The modal editor now seeds safer default header/body/actions sections and adds toolbar actions to insert or replace those sections.
* UX: Modal action behavior is now edited on the selected core/button toolbar, with clearer current-state feedback for primary, secondary, and dismiss roles.

= 1.1.5 =
* Feature: Added the new light-DOM Modal top-level block with native `<dialog>` runtime, class/data/hash triggers, and browser helpers on `WpSuite.plugins.flow.modals`.
* Fix: Custom submit endpoints now support configurable `GET`/`POST`/`PUT`/`PATCH` methods, optional browser-side request headers, and runtime interpolation for endpoint paths and header values.
* Fix: API/autocomplete-backed select, radio, checkbox-group, and tags fields now interpolate endpoint URLs, headers, and parameters from runtime values and avoid repeated option-endpoint refetch loops.
* Fix: Flow now emits `smartcloud-flow:options-request-error` for API-backed option failures, and field-level errors show a user-facing message instead of raw JSON responses.
* Fix: Multi-select option UIs now support clear-all behavior for API-backed checkbox groups, improve checkbox pointer affordance, and stop hidden-field wrappers from affecting runtime layout gaps.
* Fix: Added legacy Gutenberg save deprecations for older serialized Flow block payloads so previously saved blocks no longer require recovery after serializer changes.
* Docs: Expanded plugin, shortcode, JavaScript API, and knowledge-base documentation for the modal runtime, custom endpoint request settings, interpolation, and runtime error handling.

= 1.1.4 =
* Fix: Flow Patterns now includes reusable blocks that contain either a Flow Form or a Flow Content Root block.
* Fix: The shortcode column now shows the matching copy-ready shortcode for each Flow pattern, including content-root entries.
* Docs: Expanded the readme shortcode guidance to cover Flow Content Root reuse outside Gutenberg.

= 1.1.3 =
* Fix: JavaScript-set field defaults are now scoped by `formId`, so prefilled values no longer bleed across multiple forms on the same page.
* Fix: Flow now publishes browser helper methods on `WpSuite.plugins.flow` for setting, clearing, and reading per-form field defaults.
* Maintenance: Updated the Flow JavaScript API and field-default documentation for the new form-scoped default-value model.

= 1.1.2 =
* Fix: Admin-side form sync now resolves the correct source entity in WordPress 7.0 Site Editor, including template and template-part contexts.
* Fix: Validation now uses the current field values on submit, including minimal or unlabeled text/email fields.
* Fix: Custom submit endpoints now handle absolute URLs correctly and support runtime interpolation tokens from WordPress, location, query string and host-page globals.
* Fix: Flow design token selectors now align with the emitted runtime class names, so theme overrides apply more reliably to submit buttons and field controls.

= 1.1.1 =
* Fix: Backend form sync now resolves the correct numeric source ID in WordPress 7.0 Site Editor and template part contexts.
* Fix: Sync metadata requests now guard against invalid source IDs and use the current editor entity metadata more reliably.
* Fix: Flow design token selectors now align with the runtime class names, so theme overrides apply more reliably to action buttons and field controls.

= 1.1.0 =
* Maintenance: Updated the admin UI dependency stack, including the shared UI React packages used by WP Suite admin screens.
* Maintenance: Updated shared Gatey Core and WP Suite Core dependencies used by Flow integrations.
* Compatibility: Updated the "Tested up to" value for WordPress 7.0.
* Internal cleanup: Refreshed related frontend and shared runtime dependencies for better alignment across WP Suite plugins.

= 1.0.1 =
* Fix: The optional "Powered by" attribution now renders correctly below the Flow content root / form when `enablePoweredBy` is enabled in the admin settings.

= 1.0.0 =
* Initial release.
* Gutenberg form builder with React/Mantine runtime.
* Conditional logic, shortcode support, and Elementor integration.
* Flexible per-form submission target model.
* Optional Pro integration with the WP Suite Flow Backend and Gatey-aware authenticated API access.

== Upgrade Notice ==

= 1.4.21 =
Admin MCP draft sync requires Agent Composer 1.5.26 and the Flow broker from Cloud Deployment 1.1.43. Enable it in Forms & Workflows → General when ready.

= 1.4.20 =
Update your WP Suite plugins together. MCP workflow activation requests require a compatible relay and an explicit permission grant.

= 1.4.9 =
Updates the shared WP Suite Hub for more reliable passkey MFA status and preserves existing authenticator preferences.

= 1.4.8 =
Update installed WP Suite plugins together to keep their shared Hub compatible.

= 1.4.7 =
Update WP Suite plugins together and reload open administration pages to use the updated shared authentication bundle.

= 1.4.6 =
Update WP Suite plugins together and reload open administration pages. Existing site connections and settings are preserved.

= 1.4.4 =
When using multiple WP Suite plugins, update them together and reload open administration pages. Existing forms and workflow configuration are preserved.

= 1.4.3 =
Update your WP Suite plugins together, then reload the administration page. If prompted, reconnect your existing site.

= 1.4.1 =
Update the WP Suite plugins together to use the revised shared admin. Saving a profile preserves the active backend; select Active backend explicitly to switch it.


= 1.4.0 =
Update the WP Suite plugins together. Form sync state is profile-specific; synchronize missing form definitions before accepting submissions against a new backend.

= 1.3.5 =
No backend update or migration is required. Expand a step to edit the draft, then save the whole workflow to activate it. Collapsing does not save or discard edits. Existing saved workflows are not rewritten.

= 1.3.2 =
Static publishing needs exporter and delegated workers 1.1.84 or later. Purge stale source page caches and recrawl affected pages or run a full publish to add missing styles. Existing form settings remain unchanged.

= 1.3.0 =
WP Suite admin navigation now groups everyday tasks by capability and detailed settings under Advanced. Existing settings and bookmarked admin URLs remain available; no configuration migration is required.

= 1.2.8 =
Localized email templates require Flow backend 1.0.56 or newer with template capability 2. Existing single-language templates remain valid without migration; add any valid BCP 47 locale variants only where localized content is needed.

= 1.2.5 =
Use this release instead of 1.2.4 when installing the governed layout, Checkbox Group, Hidden Field, and native success-state localization fixes from WordPress.org.

= 1.2.4 =
Composer-authored forms can now preserve registered layout, Checkbox Group, Hidden Field, and native success-state blocks during governed localization.

= 1.2.3 =
Automatic frontend language selection now follows the active site or multilingual-provider locale. Authored block labels remain unchanged, and no configuration changes are required.

= 1.2.0 =
Adds a reusable Rating Summary block for displaying the aggregate ratings already maintained by the Flow backend.

= 1.1.25 =
Clarifies Flow's guided forms, discussion and rating surfaces, static WordPress support, and AWS workflow path.

= 1.1.24 =
Adds authenticated discussion actions and author identities, declares compatibility with WordPress 7.1, and fixes synchronized form IDs and multisite editor synchronization.

= 1.1.23 =
Recommended for generated forms and sites that submit directly to a custom HTTPS endpoint.

= 1.1.22 =
Recommended for multisite installations using the shared WP Suite Hub.

= 1.1.21 =
Adds content-bound discussion support and the associated backend retention, moderation, and cleanup controls.

= 1.1.20 =
Recommended usability and localization update for clear, visible form submission errors in every bundled language.

= 1.1.19 =
Recommended dependency refresh away from deprecated SmartCloud Amplify UI releases.

= 1.1.18 =
Recommended compatibility update for Starter-managed WP Suite Theme CSS.

= 1.1.17 =
Recommended feature and compatibility update. Adds crawler-visible Gutenberg fallbacks, validates them through WordPress Abilities, migrates the shared runtime namespace, and adds plugin-owned uninstall cleanup while preserving shortcode, Elementor, and shared licence behavior.

= 1.1.15 =
Recommended update for actionable, retry-safe public form errors, consistent action theming, safe shared WP Suite Theme CSS management, and reliable frontend bootstrap data.

= 1.1.14 =
Recommended compatibility update for sites running multiple WP Suite plugins. It prevents a shared Abilities class redeclaration during plugin loading or updates.

= 1.1.13 =
Recommended update for SmartCloud Agent Composer provider integration testing. No configuration changes are required, and the new Abilities provider remains inactive when the WordPress Abilities API is unavailable.

= 1.1.12 =
Recommended compatibility update in preparation for upcoming WP Suite Agency subscriptions. No configuration changes are required.

= 1.1.11 =
No urgent update required; this is a documentation-only readme update.

= 1.1.10 =
Recommended feature update if you use shared styling or modal-driven UI; this release adds Gallery, shared WP Suite Theme CSS support, pattern overrides, and later frontend mounting.

= 1.1.9 =
Recommended performance update. Frontend scripts now load later and defer where safe, reducing render-blocking work while preserving existing plugin behavior.

= 1.1.8 =
Recommended maintenance update if you run WordPress plugin checks or package Flow for release; this version adds explicit escaped output handling in the modal render template and Flow Patterns shortcode admin column.

= 1.1.7 =
Recommended update if you use Flow modals with async actions or custom modal headers; this release adds generic pending-state hooks for running action triggers, removes unnecessary header spacing when the built-in close button is hidden, and expands the modal API docs.

= 1.1.6 =
Recommended update if you use Flow modals; this release improves Gutenberg button triggers, dismiss/default action handling, full-height layout stability, background scroll locking, and the modal editor toolbar for header, body, and actions sections.

= 1.1.5 =
Recommended update if you use modal presentations, custom submit or API-backed option endpoints; this release adds the modal block/runtime, expands endpoint interpolation and request options, improves API error handling, and restores Gutenberg compatibility for legacy serialized content.

= 1.1.4 =
Recommended update if you reuse Flow patterns outside Gutenberg; this release adds content-root patterns to the admin list and exposes the matching copy-ready shortcode targets.

= 1.1.3 =
Recommended update if you prefill Flow forms from JavaScript or render multiple forms on the same page; this release adds form-scoped default-value helpers and applies store defaults by `formId`.

= 1.1.2 =
Recommended update if you use Flow in the WordPress 7.0 Site Editor, rely on custom submit endpoints, or use theme overrides; this release fixes admin form sync, submit validation, endpoint handling and design token parity.

= 1.1.1 =
Fixes backend form sync for WordPress 7.0 Site Editor and template part editing, and improves Flow design token overrides so runtime control styling applies more reliably.

= 1.1.0 =
Recommended update. Refreshes Flow’s shared admin UI and WP Suite runtime dependencies, and marks compatibility with WordPress 7.0. No configuration changes are required.

= 1.0.1 =
Fixes the optional "Powered by" attribution so it appears below rendered Flow content/forms when enabled.

= 1.0.0 =
Initial release.
