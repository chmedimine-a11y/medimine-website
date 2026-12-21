# Bangladesh legal research for Medimine participation workflows

Research checked on 14 October 2026 (Asia/Dhaka). Primary sources: the official Laws of Bangladesh site, Bangladesh Securities and Exchange Commission (BSEC), and Bangladesh Bank. This document identifies implementation gates; it does not determine Medimine's legal status, approvals, or entitlement to accept a particular type of funding. No company incorporation documents, share register, board approvals, financial-product agreements, or licences were supplied for verification.

## Findings that change the workflow

### 1. A payment receipt and a share certificate represent different events

Companies Act 1994 section 31 makes a company's share certificate prima facie evidence of the shares described. Section 32 provides that a person agreeing to become a member and entered in the register becomes a member. Section 34 requires a members' register containing identity/address, shares and identifying numbers, amounts paid, and membership dates. A gateway success screen alone therefore cannot establish the corporate events behind a share certificate. [Section 31](https://bdlaws.minlaw.gov.bd/act-788/section-32855.html), [section 32](https://bdlaws.minlaw.gov.bd/act-788/section-32856.html), [section 34](https://bdlaws.minlaw.gov.bd/act-788/section-32858.html).

Section 151 requires the prescribed allotment return and applicable supporting documents to be filed with the Registrar within 60 days after allotment, with a statutory extension mechanism. Section 158 normally requires certificates to be prepared and ready for delivery within 90 days of allotment or registration of transfer, unless issue terms provide otherwise. These clocks start from the relevant corporate event, not an arbitrary website payment date. [Section 151](https://bdlaws.minlaw.gov.bd/act-print-788/section-print-33367.html), [section 158](https://bdlaws.minlaw.gov.bd/act-print-788/section-print-33470.html).

Implementation inference: issue an automatic money receipt after independently verified receipt of funds. Issue a genuine share certificate only from an approved allotment/registered holding and authorized issuer process. Record the required filing status and deadlines. Requiring a filing reference before release can be a conservative company policy; these sources do not establish that the Registrar must first approve every certificate.

### 2. Private-company public invitations need careful review

The current Bengali text of Companies Act section 2(1), clause (ট), describes a private company as restricting share transfers, prohibiting invitations to the public to subscribe for shares/debentures, and limiting members to 50 subject to stated exceptions. A general public website that invites anyone to buy company shares deserves review against the issuer's actual incorporation status and offering structure. Calling the form an application does not by itself cure a prohibited solicitation. [Section 2](https://bdlaws.minlaw.gov.bd/act-788/section-32006.html).

Implementation recommendation: keep financial participation as an expression of interest until the company secretary/legal reviewer approves who may receive an offer, on what terms, and under what company structure. No promised return, valuation, ownership percentage, or share quantity should be invented for the preview.

### 3. Do not apply the historical Tk 10 crore exemption as a current universal rule

The official BSEC Order BSEC/CMRRCD/2009-193/223/Admin/94 dated 20 June 2019, published in the Gazette on 1 August 2019, grants an exemption from Securities and Exchange Ordinance section 2A(2)(a) for capital raised through equity securities by all issuers/companies except issuers of listed equity securities. It expressly repeals the earlier 2001 and 2004 orders associated with historical capital thresholds, together with specified 2016/2018 orders. The research located this order on BSEC's current official site. Its scope is specific; it is not a blanket approval for every financial product or public solicitation. [2019 BSEC equity exemption order](https://sec.gov.bd/slaws/Order_20.06.2019.pdf).

The Ordinance separately addresses public offers under section 2A(2)(b), consideration for securities under section 2C, and the Commission's exemption powers under section 2D. The precise interaction of applicable exemptions, securities type, public/private offering, and Medimine's facts remains for a qualified legal reviewer to establish. [Ordinance, Chapter IA](https://bdlaws.minlaw.gov.bd/act-355/act-chapter-print-662.html).

BSEC's current equity page identifies the Public Offer of Equity Securities Rules 2025 and other route-specific rules. Its debt page states that debt securities through private or public offers fall under the Debt Securities Rules 2021 together with a 7 April 2026 amendment. A short-term investment or scheme must not be assumed to be exempt simply because it is private or called an investment. [Current equity routes](https://sec.gov.bd/equity-securities), [current debt routes and 2026 amendment reference](https://sec.gov.bd/debt-securities).

Unresolved: Medimine's listed/unlisted and public/private status; instrument classification; any later order modifying the 2019 exemption; and the precise requirements for the intended offer. Do not hard-code old monetary thresholds. The company's reviewer should record the specific legal basis/approval/exemption reference used for each live program. BSEC has a [Capital Issue Department](https://www.sec.gov.bd/capital-issue-department) for route-specific enquiries; this research did not contact it.

### 4. Genuine healthcare service advances differ from deposit-taking

Finance Company Act 2023 section 2 defines financing business and deposit; the deposit definition expressly excludes share capital and advances/partial payments under contracts for supply of goods or services, along with other specified categories. Section 4 prohibits conducting financing business without the requisite Bangladesh Bank licence. The label on a web page does not determine whether the actual agreement fits an exclusion. [Section 2](https://bdlaws.minlaw.gov.bd/act-1478/section-53704.html), [Finance Company Act 2023, sections 2 and 4](https://bdlaws.minlaw.gov.bd/act-print-1478.html).

Bangladesh Bank's current description confirms that finance companies are licensed under the 2023 Act and supervised by it. [Bangladesh Bank: banks and finance companies](https://www.bb.org.bd/en/index.php/financialactivity/bankfi).

Bank Company Act 1991 section 5 defines banking business around public deposits for lending/investment, repayable and withdrawable as described. Section 31 requires the relevant licence for banking business. A healthcare company's general registration must not be presented as a banking licence. [Section 5 definition](https://bdlaws.minlaw.gov.bd/act-751/part-details-391.html?lang=bn), [section 31](https://bdlaws.minlaw.gov.bd/act-751/act-part-print-392.html).

Implementation inference: review Advance Health Deposit and Monthly DPS against their actual use, repayment/return terms, and operator. If genuinely prepayment for defined services, display service entitlement, redemption/refund terms, provider, and service-credit documents. If a savings/deposit/return-bearing scheme, do not activate collection until the required classification, permissions, and licensed-partner arrangement are established. Merely changing the name is insufficient. No finding is made that Medimine is licensed or unlicensed.

### 5. Automatic generation still needs authorized execution

The current Companies Act section 128 permits a company to authorize an attorney in writing to execute documents on its behalf. Section 31's current text reflects a 2020 amendment removing older seal wording. Do not copy an outdated mandatory-common-seal template, and do not treat a decorative signature or QR code as legal execution. [Section 128](https://bdlaws.minlaw.gov.bd/act-788/section-33279.html), [current section 31](https://bdlaws.minlaw.gov.bd/act-788/section-32855.html).

Implementation recommendation: the company secretary should approve the certificate template, authorized signatory process, and whether electronic delivery/signature or an original executed document is required. Store the approval and register links. A QR lookup supports record verification; it does not grant ownership or cure missing authorization.

## Pathway by participation type

These are recommended product decisions inferred from the legal distinctions above, subject to approval of actual terms.

| Participation type | Registration/profile | Payment gate | Automatic payment document | Final document |
| --- | --- | --- | --- | --- |
| Patient services, consultancy, telemedicine, health checks | Patient/participant or organization profile, appropriate consent | Approved booking/quote and service availability | Verified money receipt | Booking, package entitlement, or service-credit statement; no ownership certificate |
| HIDP training | Learner profile and admission review | Approved fee/session | Verified money receipt | Enrollment confirmation; completion certificate only after completion requirements |
| Company advisor / Branch advisor | Advisor application and approved professional profile | Only a specifically approved fee, if any | Receipt only when a real fee is received | Appointment/engagement acknowledgment; no share certificate because of advisor status |
| Social Responsibility Payment | Contributor profile and chosen purpose | Approved contribution/donation terms and lawful recipient | Contribution receipt | Contribution acknowledgment; no equity, investment return, or tax-deductibility claim without basis |
| Genuine advance healthcare payment | Participant profile and identified service contract | Defined services, redemption/refund conditions | Service advance money receipt | Service-credit/entitlement statement |
| Monthly DPS / deposit-like program | Expression of interest and program review | Disabled pending product classification, permission/partner verification | None before authorized collection | Defined by the approved legal product; never automatically a share certificate |
| Company/branch shareholder | Applicant profile, issuer/eligibility review and approved offer | Executed subscription terms and compliance gate | Verified money receipt | Share certificate after authorized allotment/registered holding and relevant compliance process |
| Short-term investment / SHIP / HAO / project participation | Investor or participant profile, project and instrument review | Approved agreement, issuer and legal classification | Verified money receipt | Investment agreement acknowledgment if appropriate; actual equity certificate only if shares were lawfully issued |

Branch/project participation must identify the actual contracting/issuing entity. A branch or project name alone does not establish a separate company, share capital, land title, asset ownership, or a right to a certificate. HAO requires a defined legal structure before any ownership representation.

## Production decisions and record requirements

1. Identify issuer/operator: exact registered name, incorporation number, registered address, public/private and listed/unlisted status, articles, authorized/issued capital, and which entity operates each branch/project.
2. Approve each offering: service terms, price/quote, refund conditions, contribution purpose, or an investment/subscription agreement. Determine regulatory classification and document any approval/exemption or licensed partner.
3. Separate permissions: customer can apply and view their own records; finance staff verifies funds; an authorized corporate officer approves allotment/certificate issue. Customer confirmation and browser local storage are not evidence of cleared funds or corporate authorization.
4. Receipt evidence: immutable number, participant/order identity, purpose, amount/currency, payment date, provider/bank reference, verified payment status, issuer identity, and any adjustment/refund cross-reference. A money receipt records payment; an accountant must map any applicable invoice, VAT, withholding, or other tax-document requirements separately.
5. Share certificate record: issuer, certificate number, holder/member identifier, approved allotment or transfer reference/date, share class/count, distinctive numbers, nominal value, paid-up amount, register entry, required filing status, and authorized execution. Never infer quantities by dividing by an invented share price.
6. Investment acknowledgment record: actual agreement reference, contracting parties, instrument/program and amount, effective date, approved terms, and authorization. Clearly identify it as an acknowledgment of that agreement, with no unintended equity or title representation.
7. Before live use, implement authenticated server records, reconciled bank/provider verification, duplicate-event protection, controlled document generation, private document access, audit history, and revocation/reissue/refund handling. These are engineering recommendations, not claims that a prototype meets statutory compliance.

## Remaining evidence to obtain before activating financial collection

- Medimine incorporation documents and current articles/register/capital details.
- Exact adviser/shareholder eligibility and offering route.
- Approved terms and actual legal classification for Advance Health Deposit, Monthly DPS, SHIP, Short Term/Scheme Investment, and HAO.
- Who owns/issues any branch/project participation rights, and whether those rights are equity, debt, contractual services, or a separately documented asset interest.
- Payment merchant/provider setup, reconciled receipt process, refund/dispute rules, and document signatory authority.
- The company's legal reviewer/accountant confirmation of current regulatory, execution, and tax-document requirements. Research did not resolve all applicability from a planning spreadsheet alone.
