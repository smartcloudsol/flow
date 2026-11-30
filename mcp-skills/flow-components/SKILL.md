---
name: flow-components
description: Inspect and prepare Flow components
---
# Inspect and prepare Flow components

Inspect the tools advertised by the connected site before invoking an ability. Use the exposed name and input schema for that connection; availability and permissions vary.

1. Call `smartcloud-flow/get-runtime-capabilities` and `smartcloud-flow/list-components` to inspect readiness and available components.
2. Call `smartcloud-flow/get-component-schema` with the selected `component`. Build `spec` from the returned semantic schema and current site configuration.
3. Call `smartcloud-flow/materialize-component` with `component` and `spec`, then `smartcloud-flow/validate-block-tree` with the returned candidate blocks when validation is needed. Materialization creates canonical blocks without saving a post. Use the site's existing governed draft workflow to place them; do not claim they were saved or published.

Respect missing requirements and validation errors. Do not invent component attributes or bypass site restrictions.

Components include form, discussion, content-root, success-state and modal-gallery. Use `smartcloud-flow/get-backend-status` with an optional post_id to inspect safe backend and editor synchronization status. Check component readiness and schema for supported fields and block dependencies.
