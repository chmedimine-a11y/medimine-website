# Medimine Health Asset Ownership (HAO) hub integration

Integration date: **15 October 2026, Asia/Dhaka**. Source-record review and later service additions: **14 October 2026**.

The entire new seven-page website belongs under **`https://medimine.com.bd/hao/`**. The main Medimine navigation button labelled **Health Asset Ownership (HAO)** opens this hub's `index.html`. Keep the existing main homepage and application in place; this integration adds a linked section and does not embed an iframe.

## Pages and source scope

Install these seven pages together with their shared `assets/` and `downloads/` folders:

| File | Purpose |
| --- | --- |
| `index.html` | HAO hub entry and navigation |
| `solutions.html` | Seven healthcare models and connected concepts |
| `services.html` | Seven service pathways |
| `programs.html` | Eight program concepts |
| `projects.html` | Three regional project structures and all nine components |
| `workflow.html` | Thirty-six task-specific review pathways |
| `research.html` | Source-linked findings and full applicability matrix |

The One Week Challenge spreadsheet supplied 34 task rows. **Health Record Profiling** and **Health Awareness Test** were added separately at the user's request on 14 October 2026, bringing the current service count to seven and pathway count to 36. Preserve that provenance. The retired Participate page and its navigation links are excluded.

The hub-wide HAO title does not change each task's legal classification. Keep the internal concept link `solutions.html#health-asset-ownership` and the specific review task `workflow.html#health-asset-ownership`; the main navigation button opens `/hao/`, rather than either individual anchor.

## Installation requirements

1. Copy the static package contents into `/var/www/medimine/hao/`, preserving the folder structure. Keep Sites source credentials, Git metadata, and hosting configuration out of the public directory.
2. Ensure `/hao` redirects to `/hao/`. The trailing slash lets relative links resolve within the hub. Apache's directory redirect must remain effective.
3. Serve each `.html` file and asset directly. The existing main application's file/directory exclusions allow a static folder, but verify the actual public response after installation.
4. Serve JavaScript modules with a supported JavaScript MIME type such as `text/javascript`; serve CSS as `text/css`. A missing module must return a proper missing-file response, rather than the main application's HTML fallback.
5. Add the **Health Asset Ownership (HAO)** navigation button linking to `/hao/`. Retain a clear link back to `https://medimine.com.bd/` within the hub.
6. Preserve relative page, image, stylesheet, script, module-import, PDF, and download references. No root-path rewrite is required when the complete package is served at `/hao/`.

## Review and transaction boundaries

These pages remain a review implementation. Registration and profiles use fictional information in browser memory; administrator controls simulate bank-credit verification. Receipt and certificate PDFs are watermarked specimens. They do not establish receipt of real funds, ownership, training completion, or issuer authority.

Retain review labels, specimen markings, illustrative-image captions, and `noindex,nofollow` while content and operational requirements are being approved. Moving the pages to the main domain does not activate real clinical profiles, payments, authentication, bank reconciliation, or legally authorised issuance. Approved beneficiary details, fees and terms, private record handling, a durable authenticated backend, and authorised document templates remain necessary for live operation. See `downloads/BACKEND-CONTRACT.md` for that implementation boundary.

## Deployment status and verification

As of this guide's preparation on **15 October 2026, Asia/Dhaka**, the connected VPS has `/var/www/medimine`, Apache and MariaDB are active, and `/hao/` has not yet been installed. The main application uses standard file/directory exclusions in its rewrite rules. No HAO navigation entry has yet been located in the inspected header/home templates.

After installation, verify `/hao/`, all seven pages, images, JavaScript module MIME types, local links, downloadable specimens and the integration archive. Exercise the mobile menu, program filters, task selection, and fictional registration-to-document pathway. Confirm that the main homepage and existing appointment/application routes still respond correctly. Source tests and specimen inspection do not replace those live checks.
