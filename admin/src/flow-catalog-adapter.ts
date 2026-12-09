import { adminRequest, buildQuery } from "./api/backend-utils";
import type { ListResponse } from "./api/types";
import { __ } from "@wordpress/i18n";
import { TEXT_DOMAIN } from "@smart-cloud/flow-core";

const sources = {
  "process-map": { path: "/process-maps", key: "processMapId" },
  workflow: { path: "/workflows", key: "workflowId" },
  template: { path: "/templates", key: "templateKey" },
  webhook: { path: "/webhook-endpoints", key: "webhookKey" },
} as const;

const incompatibleText = /[<>\p{Cc}]|(?:[a-z][a-z0-9+.-]*:\/\/|\bwww\.)/iu;
const undetailedTitle = {
  "process-map": __("Flow process map", TEXT_DOMAIN),
  workflow: __("Flow workflow", TEXT_DOMAIN),
  template: __("Flow email template", TEXT_DOMAIN),
  webhook: __("Flow webhook integration", TEXT_DOMAIN),
};

function descriptionText(value: unknown, limit: number, privateValues: unknown[]) {
  if (typeof value !== "string") return "";
  const text = value.replace(/\s+/gu, " ").trim();
  if (incompatibleText.test(text) || privateValues.some(secret => typeof secret === "string" && secret.length > 0 && text.includes(secret))) return "";
  return text.slice(0, limit).trim();
}

async function list(kind: keyof typeof sources, accountId: string, siteId: string) {
  if (!Object.hasOwn(sources, kind) || !accountId || !siteId) throw new Error("Missing Flow catalogue binding");
  const { path, key } = sources[kind];
  const entries = new Map<string, { kind: typeof kind; title: string; description: string }>();
  const cursors = new Set<string>();
  let cursor: string | undefined;
  do {
    const result = await adminRequest<ListResponse<Record<string, unknown>>>(
      `${path}?${buildQuery({ accountId, siteId, limit: 50, cursor })}`,
    );
    if (!Array.isArray(result.items) || result.items.some(item => item.accountId !== accountId || item.siteId !== siteId)) {
      throw new Error("Flow catalogue binding changed");
    }
    for (const item of result.items) {
      const id = item[key];
      if (typeof id !== "string" || !id) throw new Error("Flow catalogue item has no identity");
      const webCredentials = kind === "webhook" ? [
        item.url, item.signingSecretParameterName, item.oauth2TokenEndpoint, item.oauth2ClientId, item.oauth2ClientSecretParameterName,
        ...Object.values(typeof item.headers === "object" && item.headers !== null ? item.headers : {}),
      ] : [];
      const privateValues = [id, ...webCredentials];
      const title = descriptionText(item.name, 100, privateValues) || undetailedTitle[kind];
      entries.set(id, { kind, title, description: descriptionText(item.description, 320, privateValues) });
      if (entries.size > 300) throw new Error("FLOW_CATALOG_TOO_LARGE");
    }
    cursor = result.cursor ?? undefined;
    if (cursor && (cursors.has(cursor) || cursors.size >= 19)) throw new Error("FLOW_CATALOG_TOO_LARGE");
    if (cursor) cursors.add(cursor);
  } while (cursor);
  return [...entries.values()];
}

(window as Window & { smartcloudFlowCatalogAdapter?: { list: typeof list } }).smartcloudFlowCatalogAdapter = { list };
