# Medimine website pages

Seven responsive pages based on the One Week Challenge spreadsheet and two later user-requested services, including 36 interactive review pathways and a research page. The user has selected this complete site as the Health Asset Ownership (HAO) section within medimine.com.bd, with /hao/ as the integration path. Live installation is recorded separately after verification.

## Included pages

| File | Contents |
| --- | --- |
| index.html | HAO section home and navigation to the other pages |
| solutions.html | Seven healthcare models, including MHS and HAO |
| services.html | Seven health record profiling, awareness, consultancy, telemedicine, development, and training pathways |
| programs.html | Eight program concepts with category filters |
| projects.html | Arshinagar, Rajshahi, and Khulna, each with a diagnostic centre and two GP Health Points |
| workflow.html | Synthetic registration/profile/bank-verification/receipt/document paths for 34 spreadsheet tasks and two user-requested services |
| research.html | Research findings, primary sources, and the complete applicability matrix |

The original entries come from the spreadsheet. Health Record Profiling and Health Awareness Test were added directly at the user’s request on 14 October 2026. Descriptive text is proposed website copy for review; it does not independently establish service availability, operating status, approved benefits, or legal terms. The full project structures retain all nine named components.

## Use the static page package

1. Extract `medimine-pages.zip` into a separate preview directory. Keep the HTML files and `assets/` folder together.
2. Serve the directory from a static web server and open `index.html`. The workflow uses browser ES modules, so it needs HTTP hosting rather than opening `workflow.html` through a file URL. Links and asset paths are relative, so a directory such as `/medimine-preview/` can be used.
3. Review content and program/project details before incorporating them into the live site.

The ZIP contains seven generated HTML pages, shared CSS/JavaScript and workflow modules, images, research/matrix downloads, specimen PDFs, and this guide. It contains no Site credentials, Git metadata, private records, or hosting manifest. Its preview download link is removed so the package does not require a nested copy of itself.

## Integrate as the HAO section

The whole seven-page site is intended to open from the main website’s **Health Asset Ownership (HAO)** button at `/hao/`. Deploy the static files together under that directory; see `HAO-INTEGRATION.md` for the installation and verification contract. Retain the current main website outside this section. All internal assets and page links are relative.

### Optional template integration

The pages use plain HTML, CSS, and JavaScript with no framework or runtime dependency. They are not a CMS plugin or a production deployment.

- Copy the page-specific `<main id="main">...</main>` content into the appropriate application template. If using the existing Medimine header and footer, omit the draft header, preview bar, contact section, and footer from the exported page.
- Wrap the imported page content in an element with class `mm-site`, or add `mm-site` to the template's body. All styles use `mm-` names to reduce collisions. CSS variables are also prefixed.
- Include `assets/styles.css`, `assets/visuals.css`, `assets/workflows.css`, and `assets/app.js` once in the application layout. Load `assets/workflow-app.js` as a module only on the workflow page. Preserve its generated data, engine, and PDF module imports.
- Move the assets into the application's public assets directory and update relative `src`, stylesheet, and script references to match its asset helper.
- Replace `.html` navigation URLs with the application's final route names, including cross-page hash links such as `solutions.html#medimine-health-system`.
- Assign each page a unique title and description. Retain `noindex,nofollow` while reviewing. Remove it only when the final pages are intentionally made public and ready for indexing.
- Remove the draft preview bar, “Website page draft” text, and proposed-content labels only after the wording is approved. Keep captions for illustrative brand imagery where relevant.

## Content and feature review

Confirm the final descriptions, service availability, exact project addresses and stages, program eligibility and terms, role requirements, and contact destinations. The displayed phone number and appointment link were checked against the Medimine main website on 14 October 2026:

- https://medimine.com.bd/
- https://medimine.com.bd/form/appointment

The call and main-site links leave this preview. No real application or payment is submitted. The review workflow stores fictional data only in page memory, requires .invalid example emails, simulates quote and bank verification, and automatically produces watermarked specimen PDFs. Its public review buttons do not authenticate an administrator or verify funds. Use the downloadable BACKEND-CONTRACT.md for real authentication, private clinical records, bank reconciliation, durable ledgers and authorised issuance.

## Edit the source set

`content.js` contains the entry names, proposed descriptions, and detail text. `build.mjs` holds page structure and shared markup. `visuals.mjs` holds the five presentation-page semantic concept diagrams and photo sections. `workflow-catalogue.mjs` maps 34 source rows and the two user-requested service additions; `workflow-pages.mjs` holds the pathway and research page structures. `dist/assets/workflow-app.js`, `workflow-engine.js`, and `specimen-pdf.js` implement the fictional review interactions and generated PDFs. Run `node build.mjs` after editing content or markup, `node --test tests/*.test.mjs` for the workflow/document checks, and `node verify.mjs` for generated links and assets. Run `./export.ps1` to refresh the integration ZIP.

## Images and diagrams

Four new AI-generated brand illustrations show a consultation, school health awareness, healthcare collaboration, and a community clinic exterior. They complement the existing family and laboratory images. These are fictional illustrations and do not document Medimine's actual people, facilities, or active programs. All photo sections have descriptive alt text and illustrative-image captions. The full prompt set and original saved paths are recorded in `IMAGE-PROMPTS.md`.

Every page now contains imagery and a diagram. Home shows the four parts of the Medimine ecosystem and photo pathways; Solutions shows conceptual healthcare model relationships; Services shows an enquiry pathway and audience groups; Programs maps the eight entries by purpose; Projects compares the three regional structures. Pathways adds a task-specific five-stage progress diagram, while Research shows the bank-transfer and approval flow. Labels remain HTML text so they reflow on small screens. Decorative SVG connectors are hidden where they would not match the mobile layout.

To preview source locally, run `node server.mjs` and open http://127.0.0.1:4173/. Sites identity is stored in `.openai/hosting.json`; preserve that ID when revising this Site. The main domain remains a separate application.

## Verification

The original page set was checked at 390, 768, and 1280 pixel widths without horizontal overflow or broken images. Its mobile menu, filters, expandable details, and entry links were exercised in the browser. All four generated images were visually inspected. The current seven pages' local links, assets, anchors and headings are verified. Twenty-three meaningful workflow/PDF tests pass, covering mismatched and partial transfer gates, receipt idempotency, separate corporate approvals, training completion, and PDF structure. All four generated specimen PDFs were rendered and visually inspected. Browser automation was blocked by the browser security policy during the subsequent updates, so fresh desktop/mobile layout and interactive UI verification remain unverified. These source checks do not establish authenticated banking or production issuance.
