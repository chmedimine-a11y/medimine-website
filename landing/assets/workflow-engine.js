// Public, synthetic review state only. This module does not authenticate an
// administrator, reconcile bank funds, or establish legal ownership. Production
// must enforce every approval and document event in an authenticated server.

const paymentPolicies = new Set(['none', 'conditional', 'review_required']);
const certificatePolicies = new Set(['none', 'share', 'investment_conditional', 'training']);
const approvalKeys = new Set([
  'issuerAuthorized', 'agreementApproved', 'allotmentRecorded',
  'memberRegisterUpdated', 'trainingCompleted', 'instrument',
]);
let fallbackSequence = 0;

function requireCondition(condition, message) {
  if (!condition) throw new Error(message);
}

function newId(prefix) {
  const suffix = globalThis.crypto?.randomUUID?.()
    ?? `${Date.now().toString(36)}-${(++fallbackSequence).toString(36)}`;
  return `DEMO-${prefix}-${suffix}`;
}

function copy(state) {
  return structuredClone(state);
}

function policy(task) {
  requireCondition(task && typeof task.id === 'string' && task.id.length > 0, 'Choose a review pathway.');
  requireCondition(paymentPolicies.has(task.payment), 'Unknown payment policy.');
  requireCondition(certificatePolicies.has(task.certificate), 'Unknown certificate policy.');
  return { audience: task.audience ?? 'general', payment: task.payment, certificate: task.certificate };
}

function requireTask(state, task) {
  const supplied = policy(task);
  requireCondition(state.taskId === task.id, 'The pathway does not match this review case.');
  requireCondition(Object.keys(supplied).every(key => supplied[key] === state.taskPolicy[key]),
    'The pathway policy changed. Start a new review case.');
}

function requireOpenFinancialState(state) {
  requireCondition(!state.receipt, 'The receipt has been issued. Financial and participant records are frozen; start a new review case.');
}

function requireProfile(state) {
  requireCondition(Boolean(state.registration), 'Complete registration first.');
  requireCondition(Boolean(state.profile?.consent), 'Complete the profile and consent first.');
  if (state.taskPolicy.audience === 'school') {
    requireCondition(state.profile.guardianConsent === true, 'Guardian consent is required for the school pathway.');
  }
}

function requirePaymentPath(state, task) {
  requireTask(state, task);
  requireCondition(task.payment !== 'none', 'Payment is not applicable to this pathway.');
  requireProfile(state);
  requireCondition(state.termsApproved === true, 'Approve the sample quote or offering terms in the review first.');
  requireCondition(Number.isSafeInteger(state.payment.expectedMinor) && state.payment.expectedMinor > 0,
    'The sample expected amount is invalid.');
  requireCondition(state.payment.currency === 'BDT', 'The review currency must be BDT.');
}

function demoReference(value, prefix = 'DEMO-') {
  requireCondition(typeof value === 'string' && value.startsWith(prefix) && value.length > prefix.length
    && value.length <= 120 && !/\s/.test(value), `Use a fictional ${prefix} reference.`);
  return value;
}

function money(value, allowZero = false) {
  requireCondition(Number.isSafeInteger(value) && (allowZero ? value >= 0 : value > 0),
    'Use an integer amount in minor units.');
  return value;
}

function requireVerifiedReceipt(state) {
  requireCondition(Boolean(state.receipt) && state.payment.status === 'verified',
    'A verified money receipt is required before this document.');
  requireCondition(state.receipt.amountMinor === state.payment.expectedMinor
    && state.receipt.amountMinor === state.payment.creditedMinor
    && state.receipt.currency === state.payment.currency
    && state.receipt.reference === state.payment.reference,
  'The receipt does not match the verified payment record.');
}

export function createCase(task) {
  const taskPolicy = policy(task);
  return {
    applicationId: newId('APP'),
    taskId: task.id,
    taskPolicy,
    registration: null,
    profile: null,
    termsApproved: false,
    termsApproval: null,
    payment: {
      status: 'not_started',
      expectedMinor: 100000, // Sample BDT 1,000.00, never a published fee or share price.
      currency: 'BDT',
      reference: null,
      creditedMinor: null,
    },
    receipt: null,
    certificate: null,
    approvals: {
      issuerAuthorized: false,
      agreementApproved: false,
      allotmentRecorded: false,
      memberRegisterUpdated: false,
      trainingCompleted: false,
      instrument: null,
    },
  };
}

export function registerCase(state, { name, email } = {}) {
  requireOpenFinancialState(state);
  requireCondition(!state.registration, 'This review case is already registered. Start a new case to change registration.');
  requireCondition(typeof name === 'string' && name.trim().length >= 2, 'Enter a sample name of at least two characters.');
  requireCondition(typeof email === 'string' && /^[^\s@]+@[^\s@]+\.invalid$/i.test(email.trim()),
    'Use a fictional email ending in .invalid for this review.');
  const next = copy(state);
  next.registration = { name: name.trim(), email: email.trim().toLowerCase(), registeredAt: new Date().toISOString() };
  return next;
}

export function saveProfile(state, { location, purpose, consent, guardianConsent = false } = {}) {
  requireOpenFinancialState(state);
  requireCondition(Boolean(state.registration), 'Complete registration first.');
  requireCondition(state.payment.status === 'not_started', 'Profile changes require a new case after payment evidence is submitted.');
  requireCondition(typeof location === 'string' && location.trim().length > 0, 'Enter a sample location.');
  requireCondition(typeof purpose === 'string' && purpose.trim().length > 0, 'Enter the sample purpose of participation.');
  requireCondition(consent === true, 'Profile consent is required.');
  requireCondition(typeof guardianConsent === 'boolean', 'Guardian consent must be a boolean.');
  requireCondition(state.taskPolicy.audience !== 'school' || guardianConsent === true,
    'Guardian consent is required for the school pathway.');
  const next = copy(state);
  next.profile = { location: location.trim(), purpose: purpose.trim(), consent: true, guardianConsent };
  // Changed profile information requires a fresh simulated terms review.
  next.termsApproved = false;
  next.termsApproval = null;
  return next;
}

export function approveTerms(state, task) {
  requireTask(state, task);
  requireOpenFinancialState(state);
  requireProfile(state);
  const next = copy(state);
  if (!next.termsApproved) {
    next.termsApproved = true;
    next.termsApproval = {
      id: newId('REVIEW'),
      reviewedAt: new Date().toISOString(),
      mode: 'synthetic_review',
      sampleAmountMinor: task.payment === 'none' ? null : next.payment.expectedMinor,
      currency: task.payment === 'none' ? null : next.payment.currency,
    };
  }
  return next;
}

export function submitProof(state, task, { reference, amountMinor, currency = 'BDT' } = {}) {
  requireOpenFinancialState(state);
  requirePaymentPath(state, task);
  const checkedReference = demoReference(reference);
  money(amountMinor);
  requireCondition(currency === state.payment.currency, 'The proof currency does not match the sample quote.');
  const next = copy(state);
  next.payment = {
    ...next.payment,
    status: 'pending',
    reference: checkedReference,
    creditedMinor: null,
    bankCreditId: null,
    proof: { reference: checkedReference, amountMinor, currency, submittedAt: new Date().toISOString() },
  };
  return next;
}

export function verifyTransfer(state, task, {
  outcome, creditedMinor = null, reference, bankCreditId = null, currency = 'BDT',
} = {}) {
  requireOpenFinancialState(state);
  requirePaymentPath(state, task);
  requireCondition(Boolean(state.payment.proof), 'Submit sample payment evidence first.');
  requireCondition(['matched', 'partial', 'not_found', 'rejected'].includes(outcome), 'Choose a supported review outcome.');
  demoReference(reference);
  requireCondition(reference === state.payment.reference && reference === state.payment.proof.reference,
    'The bank lookup reference does not match the submitted proof.');
  requireCondition(currency === state.payment.currency && currency === state.payment.proof.currency,
    'The bank credit currency does not match the quote and proof.');
  if (bankCreditId !== null) demoReference(bankCreditId, 'DEMO-CREDIT-');
  if (outcome === 'matched') {
    money(creditedMinor);
    requireCondition(Boolean(bankCreditId), 'A matched review requires a sample bank credit ID.');
    requireCondition(creditedMinor === state.payment.expectedMinor
      && creditedMinor === state.payment.proof.amountMinor,
    'A matched credit must equal both the sample expected amount and the submitted proof.');
  } else if (outcome === 'partial') {
    money(creditedMinor);
    requireCondition(Boolean(bankCreditId), 'A partial review requires a sample bank credit ID.');
    requireCondition(creditedMinor < state.payment.expectedMinor, 'A partial credit must be below the expected amount.');
  } else if (creditedMinor !== null) {
    money(creditedMinor, true);
    requireCondition(creditedMinor === 0, 'An unmatched or rejected review cannot record a verified credit.');
  }
  const next = copy(state);
  next.payment.status = { matched: 'verified', partial: 'partial', not_found: 'pending', rejected: 'rejected' }[outcome];
  next.payment.creditedMinor = outcome === 'matched' || outcome === 'partial' ? creditedMinor : null;
  next.payment.bankCreditId = outcome === 'matched' || outcome === 'partial' ? bankCreditId : null;
  next.payment.verification = { outcome, checkedAt: new Date().toISOString(), mode: 'synthetic_review' };
  return next;
}

export function issueReceipt(state, task) {
  requirePaymentPath(state, task);
  if (state.receipt) {
    requireVerifiedReceipt(state);
    return copy(state);
  }
  requireCondition(state.payment.status === 'verified' && Boolean(state.payment.bankCreditId),
    'Only a matched, verified transfer can produce a money receipt.');
  requireCondition(state.payment.creditedMinor === state.payment.expectedMinor
    && state.payment.proof?.amountMinor === state.payment.expectedMinor
    && state.payment.proof?.currency === state.payment.currency
    && state.payment.proof?.reference === state.payment.reference,
  'The verified credit, quote, and proof must match before receipt generation.');
  const next = copy(state);
  next.receipt = {
    id: newId('RCPT'), amountMinor: next.payment.creditedMinor,
    currency: next.payment.currency, reference: next.payment.reference,
    issuedAt: new Date().toISOString(),
  };
  return next;
}

export function approveDocument(state, patch = {}) {
  requireProfile(state);
  requireCondition(patch && typeof patch === 'object' && !Array.isArray(patch), 'Use a review approval object.');
  for (const [key, value] of Object.entries(patch)) {
    requireCondition(approvalKeys.has(key), 'Unknown document approval field.');
    requireCondition(key === 'instrument' ? value === null || ['share', 'contract'].includes(value) : typeof value === 'boolean',
      key === 'instrument' ? 'Choose a reviewed share or contract instrument.' : 'Review approvals must be booleans.');
    requireCondition(!state.certificate || state.approvals[key] === value,
      'An issued review certificate is frozen. Start a new case to change its approvals.');
  }
  const next = copy(state);
  next.approvals = { ...next.approvals, ...patch };
  return next;
}

export function issueCertificate(state, task) {
  requireTask(state, task);
  requireProfile(state);
  requireCondition(task.certificate !== 'none', 'No share, investment, or training certificate applies to this pathway.');
  let kind;
  if (task.certificate === 'training') {
    requireCondition(state.approvals.trainingCompleted === true, 'Training completion must be reviewed first.');
    if (task.payment !== 'none') requireVerifiedReceipt(state);
    kind = 'training';
  } else {
    requireVerifiedReceipt(state);
    requireCondition(state.approvals.issuerAuthorized && state.approvals.agreementApproved,
      'Issuer authorization and the approved agreement are required.');
    if (task.certificate === 'investment_conditional') {
      requireCondition(['share', 'contract'].includes(state.approvals.instrument),
        'Hold document generation until the legal instrument is reviewed.');
      kind = state.approvals.instrument === 'share' ? 'share' : 'investment';
    } else {
      kind = 'share';
    }
    if (kind === 'share') {
      requireCondition(state.approvals.allotmentRecorded && state.approvals.memberRegisterUpdated,
        'Share allotment and the member register entry are required.');
    }
  }
  const next = copy(state);
  if (next.certificate) {
    requireCondition(next.certificate.kind === kind, 'The issued document does not match this approved pathway.');
    return next;
  }
  next.certificate = { id: newId('CERT'), kind, issuedAt: new Date().toISOString() };
  return next;
}
