# Medimine health profiles and verified bank-transfer workflow

Research checked on 14 October 2026. Sources below are official Bangladesh government/regulator publications and OWASP guidance. This document supports the review prototype and later backend integration; it does not establish that Medimine has a clinical-platform licence, approved prices, a receiving bank account, or an investment allotment authority. The spreadsheet-specific task mapping is documented separately by the main research task.

## Recommended pathway

**Registration → appropriate private profile → approved bank-transfer instructions → transfer evidence submitted → administrator independently confirms beneficiary credit → automatically generated money receipt → applicable document.**

The last document depends on the transaction. Paid services and training use a booking/enrolment confirmation. Contributions use an acknowledgement. Investment/share workflows require a separate approved agreement/allotment decision before a certificate can be issued. Receiving money alone does not establish share ownership. Free enquiries, advisor applications and general information need no payment step unless an approved charge exists.

These are proposed product and accounting controls, not a claim that every diagram arrow is prescribed by one statute.

## 1. Patient identity, consent and doctor information

BMDC's official July 2020 guideline requires identified patients and doctors, explicit recorded telemedicine consent, and consultation of a minor alongside an identified adult. It describes verifying name, age, address, contact or appropriate identification; it does not impose an NID upload on every visitor. Platforms should check doctors before listing them and show their name, qualifications, registration number and contact details. Consultation/prescription records and receipts must be retained as applicable. Emergency cases require prompt in-person referral. [BMDC Telemedicine Guidelines, sections 5.2, 5.4, 5.8 and 7, printed pp. 11–12, 16–17, 25–26](https://www.bmdc.org.bd/docs/BMDC_Telemedicine_Guidelines_July2020.pdf)

**Proposed fields:** basic account name/contact; patient name and age/date of birth; guardian name, relationship and verified authority where needed; only clinically relevant history requested for the selected service; consultation consent with version, time and withdrawal route. Keep marketing consent separate. Display the attending doctor's verified credentials before a clinical session. Registration consent does not automatically authorize all later clinical consultations.

## 2. Current DGHS guidance and hosting implications

DGHS now lists a **National Telehealth Guideline for Bangladesh**, published 8 April 2026. Its linked PDF covers provider/patient authentication, health records, organizational confidentiality, and licensing of independent clinical web applications. Pages 15 and 27 contain Bangladesh patient-data hosting/location provisions. The consent wording includes expressed or implied consent in some programs; BMDC's explicit-consent requirement remains the conservative choice for doctor–patient telemedicine. The text also addresses declared/approved service pricing. [Official DGHS publication page](https://dghs.gov.bd/pages/publications/national-telehealth-guideline-for-bangladesh-pag7eb-6a2abe744bbf12a41ac7369e), [current linked guideline, printed pp. 15, 18, 20–21, 27–28](https://objectstorage.ap-dcc-gazipur-1.oraclecloud15.com/n/axvjbnqprylg/b/V2Ministry/o/office-dghs/2026/5/652e4061-8b91-4243-85d2-db03d70c005f.pdf)

**Implementation implication:** use synthetic patients in Sites. Before enabling real clinical profiles/uploads, verify the deployment location, vendors, licence/marketplace status and clinical governance with the responsible Medimine team. A visual preview must not collect real medical reports or pretend to provide active clinical services. This is a clinical-launch dependency, not a requirement that every public informational page contain medical record modules.

The official Digital Health Strategy page links a document titled **2023–2027**; the newer telehealth guideline refers to **2023–2028**. Record this edition/date discrepancy rather than silently treating them as the same version. The scanned strategy PDF could be opened but had no extracted text in the web tool; detailed requirements above were verified in the readable current guideline. [DGHS Digital Health Strategy page](https://dghs.gov.bd/pages/static-pages/6922dfd6933eb65569e243cd)

## 3. Personal data law: current source, not the superseded draft

Bangladesh's **Personal Data Protection Act 2026**, Act 63 of 10 April 2026, replaces the 2025 ordinance. Section 2 includes health data as sensitive data and includes personal information collected during healthcare registration/payment. Section 5 addresses clear, voluntary, specific, withdrawable consent and disclosure of purpose, retention, transfer and withdrawal; other lawful bases also exist. Section 9 addresses parental/legal-guardian/authorized-representative consent for children or incapacity. Sections 11–13 address access, correction and withdrawal/deletion, subject to conditions. Section 1 has staged commencement exceptions for section 23 and sections 31–35; do not state that every clause was immediately operative. [Official Act, sections 1–2, 5, 7, 9, 11–13 and 44](https://bdlaws.minlaw.gov.bd/act-print-1692.html)

**Proposed privacy design:** collect data for a stated role and purpose; provide account/profile correction and a privacy request channel; store consent evidence; define approved retention rather than unlimited storage; keep sensitive information out of public QR verification pages. Finance reviewers should see payment details without routine access to clinical histories. A person's investor profile should not expose their patient profile.

## 4. Bank-transfer evidence and administrator reconciliation

Bangladesh Bank's BEFTN v2.0 rules distinguish the originating customer's instruction, bank/network settlement and credit to the receiving account. They also provide for erroneous entries, returns and reversals. Therefore, a payer's screenshot/reference is an input to reconciliation, not independent proof of Medimine receiving funds. [Bangladesh Bank BEFTN Operating Rules v2.0, printed pp. 10–11, 20–21, 31 and 40](https://www.bb.org.bd/mediaroom/circulars/psd/oct282020psd08e.pdf)

**Proposed administrator procedure:**

1. Create an order/application with an immutable purpose, approved amount/currency, terms version and unique reference.
2. Show only Medimine-approved beneficiary name, account, bank, branch/routing information and instructions. Withhold transfer instructions when these are unconfigured.
3. Accept transfer date, amount, payer name, sending bank and transfer reference, with optional safe proof upload. Do not request banking passwords, PINs or OTPs.
4. A finance verifier uses Medimine's own bank statement/portal or direct bank confirmation to match beneficiary credit, amount/currency, date/value date and reference. Record the statement entry/reference and verifier, without exposing the full statement to the payer.
5. Detect duplicate evidence/reference claims and bank-entry reuse. Handle partial/overpayments as reconciliation exceptions, not automatic full payment.
6. After successful reconciliation, commit payment confirmation and receipt generation atomically. A refund/reversal creates linked accounting/status entries; it must not silently delete the original receipt.

**State model:** `awaiting_transfer → evidence_submitted → under_review → verified → receipt_issued`. Exceptions: `needs_information`, `rejected`, `partially_paid`, `overpaid`, `refund_pending`, `refunded`, `reversed`. Payment verification and agreement/allotment approval are different decisions.

## 5. Money receipt versus statutory tax invoice

NBR's official VAT FAQ identifies VAT-6.3/Mushak-6.3 as a tax invoice for taxable supply, with prescribed information such as invoice number, supplier BIN, purchaser details, supply, quantity, value and tax. A general money receipt showing received funds should not be presented as a compliant VAT invoice merely because it is generated automatically. Tax treatment and any invoice obligations depend on Medimine's registration and the transaction's actual classification. No VAT rate or exemption is assumed here. [NBR VAT FAQ, account maintenance/tax invoice sections](https://nbr.gov.bd/faq/vat-faq/eng)

**Proposed money receipt snapshot:** unique receipt number; issuing legal entity; payer/profile and order reference; actual amount received and currency; transaction purpose; bank-transfer reference with appropriate masking; credited/value date and verified/issued timestamps; verified-by record; applicable remaining balance; document status and verification URL. Generate from the committed verified payment, never from editable browser fields. Use a separate approved tax invoice template where required. Retention and tax classification need accountant confirmation.

## 6. Security requirements for the later backend

**Access:** deny by default and authorize every request, including document/download endpoints and records whose IDs can be guessed. Authentication alone does not grant access to another person's profile. [OWASP Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)

**Transaction state:** enforce approvals and allowed transitions on the server. Protect transaction data from alteration between authorization and execution; client flags cannot confer a verified status. [OWASP Transaction Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Transaction_Authorization_Cheat_Sheet.html)

**Uploads:** allow only necessary safe types; check extension, MIME/content signature and size; generate storage names; scan where possible; require authentication/authorization and CSRF protection; store outside the public web root and serve through authorized download handling. [OWASP File Upload Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)

**Proposed architecture:** participants access their own records; clinicians access assigned care records; finance reviewers reconcile payments; authorized corporate officers approve investment/allotment documents. A database transaction and unique constraints should make re-click/retry produce one receipt per confirmed payment. Audit changes with actor, time, reason and previous/new state. Use immutable issued-document snapshots, versioned correction/replacement, and opaque verification tokens that disclose only issuer, document number/type, issue date and current validity. Keep documents private and never include patient diagnosis or complete identity/bank data in a public QR result.

## 7. Acceptance conditions for integration

- Submitting proof leaves payment awaiting administrator review.
- The participant cannot change payment verification, approved price or certificate approval by manipulating JavaScript/storage/requests.
- The verifier can reject, request clarification and record independently matched credit.
- Double-click/retry does not create duplicate payment postings or receipts.
- Services/contributions do not accidentally issue share certificates.
- Refund/reversal changes validity/status without erasing accounting history.
- Real patient data is enabled only after hosting and clinical-platform requirements are resolved.

The review pages can demonstrate these states with fictional records. They cannot claim real bank reconciliation, statutory invoicing, identity verification, clinical licensing or corporate allotment until the corresponding production backend and approvals exist.
