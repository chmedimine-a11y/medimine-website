/**
 * Dependency-free, one-page specimen PDFs for the Medimine review workflow.
 * Only synthetic demonstration state should be passed to this module.
 * No signature, seal, legal issuer assertion or actual payment confirmation is created.
 */

const encoder = new TextEncoder();
const PAGE = { width: 595.28, height: 841.89 };
const COLOUR = {
  navy: [0.055, 0.145, 0.225],
  teal: [0.055, 0.455, 0.465],
  muted: [0.365, 0.435, 0.49],
  pale: [0.955, 0.975, 0.98],
  border: [0.82, 0.885, 0.90],
  white: [1, 1, 1]
};
const TITLES = {
  receipt: 'Money Receipt - SAMPLE',
  share: 'Share Certificate - SAMPLE',
  investment: 'Investment Document - SAMPLE',
  training: 'Training Certificate - SAMPLE'
};
const LIMITS = {
  receipt: 'This sample records an administrator verification step in a demonstration. It confirms no funds received and cannot be used as proof of payment.',
  share: 'This sample shows a certificate issuance workflow. It creates no shares, allotment, member-register entry or legal ownership.',
  investment: 'This instrument preview is not an executed contract. Rights, issuer authority and certificate type require approved legal documents.',
  training: 'This sample shows a completion-document workflow. It confirms no attendance, competence, accreditation or professional qualification.'
};

// Helvetica is a standard PDF font. Keep every content stream ASCII so the
// browser and Node produce identical byte offsets without embedded font files.
function ascii(value) {
  return String(value ?? '')
    .normalize('NFKD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[\u2010-\u2015\u2212]/g, '-')
    .replace(/[\u2018\u2019]/g, "'")
    .replace(/[\u201c\u201d]/g, '"')
    .replace(/\u2026/g, '...')
    .replace(/[\u2022\u00b7]/g, '-')
    .replace(/\u09f3/g, 'BDT ')
    .replace(/[\u0000-\u0020\u007f]+/g, ' ')
    .replace(/[^\x20-\x7e]/g, '?')
    .replace(/ +/g, ' ')
    .trim();
}

function literal(value) {
  return ascii(value).replace(/[\\()]/g, character => `\\${character}`);
}

// Conservative Helvetica advance estimates deliberately overestimate most
// glyphs. Even long tokens containing W, M, @ or % remain inside their column.
function widthOf(value, size) {
  return [...ascii(value)].reduce((total, character) => {
    const width = /[WMwm@%&]/.test(character) ? 1 : /[iIl!|'.,:;]/.test(character) ? 0.334 : 0.6;
    return total + width * size;
  }, 0);
}

function wrap(value, width, size, maxLines = Infinity) {
  const words = ascii(value).split(/ +/).filter(Boolean);
  const lines = [];
  let line = '';
  for (let word of words) {
    if (line && widthOf(`${line} ${word}`, size) <= width) {
      line += ` ${word}`;
      continue;
    }
    if (line) lines.push(line);
    line = '';
    while (widthOf(word, size) > width) {
      let split = 1;
      while (split < word.length && widthOf(word.slice(0, split + 1), size) <= width) split++;
      lines.push(word.slice(0, split));
      word = word.slice(split);
    }
    line = word;
  }
  if (line) lines.push(line);
  if (!lines.length) lines.push('Not provided - sample only');
  if (lines.length > maxLines) {
    lines.length = maxLines;
    let tail = lines[maxLines - 1];
    while (tail && widthOf(`${tail}...`, size) > width) tail = tail.slice(0, -1);
    lines[maxLines - 1] = `${tail}...`;
  }
  return lines;
}

function amountLabel(amountMinor) {
  if (amountMinor == null) return 'No sample payment configured';
  if (!Number.isSafeInteger(amountMinor) || amountMinor < 0) throw new TypeError('A specimen amount must use non-negative integer BDT minor units.');
  const whole = Math.floor(amountMinor / 100).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  return `BDT ${whole}.${String(amountMinor % 100).padStart(2, '0')}`;
}

function sampleDate(value) {
  if (!value) return 'Sample date not supplied';
  const parsed = new Date(value);
  return Number.isNaN(parsed.valueOf()) ? 'Sample date not supplied' : `${new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Dhaka',day:'2-digit',month:'short',year:'numeric'}).format(parsed)} (Asia/Dhaka; simulation)`;
}

function createDocument(content, title) {
  const streamLength = encoder.encode(content).length;
  const objects = [
    '<< /Type /Catalog /Pages 2 0 R >>',
    '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
    `<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${PAGE.width} ${PAGE.height}] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> /ExtGState << /GS1 7 0 R >> >> /Contents 6 0 R >>`,
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
    `<< /Length ${streamLength} >>\nstream\n${content}\nendstream`,
    '<< /Type /ExtGState /ca 0.09 /CA 0.09 >>',
    `<< /Title (${literal(`Medimine ${title}`)}) /Author (Medimine workflow preview) /Subject (Synthetic specimen - review only - not valid) >>`
  ];
  let document = '%PDF-1.4\n%MEDIMINE REVIEW SPECIMEN\n';
  const offsets = [0];
  objects.forEach((object, index) => {
    offsets.push(encoder.encode(document).length);
    document += `${index + 1} 0 obj\n${object}\nendobj\n`;
  });
  const xrefOffset = encoder.encode(document).length;
  document += `xref\n0 ${objects.length + 1}\n0000000000 65535 f \n`;
  document += offsets.slice(1).map(offset => `${String(offset).padStart(10, '0')} 00000 n \n`).join('');
  document += `trailer\n<< /Size ${objects.length + 1} /Root 1 0 R /Info 8 0 R >>\nstartxref\n${xrefOffset}\n%%EOF\n`;
  return encoder.encode(document);
}

/**
 * @param {{ type: 'receipt'|'share'|'investment'|'training', task: object, state: object }} input
 * @returns {Uint8Array} A valid A4 PDF containing one clearly marked specimen page.
 */
export function createSpecimenPDF({ type, task, state } = {}) {
  if (!Object.hasOwn(TITLES, type)) throw new TypeError('Unsupported specimen document type.');
  if (!task || typeof task.title !== 'string' || !state || typeof state !== 'object') throw new TypeError('A specimen requires its workflow task and demonstration state.');
  if (type === 'receipt' && (!state.receipt || typeof state.receipt !== 'object')) throw new Error('A sample receipt must exist before its PDF can be generated.');
  if (type !== 'receipt' && (!state.certificate || typeof state.certificate !== 'object')) throw new Error('A sample certificate must exist before its PDF can be generated.');
  if (type !== 'receipt' && state.certificate.kind !== type) throw new Error('The PDF document type must match the approved sample certificate kind.');
  const record = type === 'receipt' ? state.receipt : state.certificate;
  if (type === 'receipt' && state.receipt.amountMinor == null) throw new Error('A sample receipt requires its recorded amount in BDT minor units.');
  const currency = state.receipt?.currency ?? state.payment?.currency ?? 'BDT';
  if (currency !== 'BDT') throw new Error('This specimen template supports BDT only.');
  const amount = amountLabel(state.receipt?.amountMinor ?? state.payment?.expectedMinor);
  const registration = state.registration ?? {};
  const approvals = state.approvals ?? {};
  const recordId = record.id ?? 'SAMPLE-ID-NOT-SUPPLIED';
  const applicationId = state.applicationId ?? state.id ?? state.registration?.id ?? 'Sample application';
  const commands = [];
  const colour = value => value.join(' ');
  const n = value => Number(value.toFixed(2));
  const rect = (x, top, width, height, fill, stroke = null) => {
    commands.push('q', `${colour(fill)} rg`);
    if (stroke) commands.push(`${colour(stroke)} RG`, '0.6 w');
    commands.push(`${n(x)} ${n(PAGE.height - top - height)} ${n(width)} ${n(height)} re ${stroke ? 'B' : 'f'}`, 'Q');
  };
  const text = (value, x, baseline, size = 10, font = 'F1', fill = COLOUR.navy) => {
    commands.push(`BT /${font} ${size} Tf ${colour(fill)} rg 1 0 0 1 ${n(x)} ${n(PAGE.height - baseline)} Tm (${literal(value)}) Tj ET`);
  };
  const paragraph = (value, x, baseline, width, size = 10, leading = 14, font = 'F1', fill = COLOUR.navy, maxLines = Infinity) => {
    wrap(value, width, size, maxLines).forEach((line, index) => text(line, x, baseline + index * leading, size, font, fill));
  };
  const check = (checked, value, x, baseline, size = 10) => text(`${checked ? '[x]' : '[ ]'} ${value}`, x, baseline, size);

  // A restrained header keeps the sample status visible even in a small PDF preview.
  rect(0, 0, PAGE.width, 24, COLOUR.teal);
  text('REVIEW ONLY - NOT VALID', 44, 16, 10, 'F2', COLOUR.white);
  text('SYNTHETIC WORKFLOW DOCUMENT', 353, 16, 8, 'F1', COLOUR.white);
  rect(0, 24, PAGE.width, 112, COLOUR.navy);
  text('MEDIMINE', 44, 57, 21, 'F2', COLOUR.white);
  text('CARE. COMMUNITY. CONNECTION.', 44, 76, 8, 'F1', COLOUR.white);
  text(TITLES[type], 44, 110, 22, 'F2', COLOUR.white);

  text('SAMPLE DOCUMENT ID', 44, 161, 8, 'F2', COLOUR.teal);
  paragraph(recordId, 44, 178, 248, 8, 10, 'F1', COLOUR.navy, 1);
  text('APPLICATION / RECORD DATE', 315, 161, 8, 'F2', COLOUR.teal);
  paragraph(applicationId, 315, 178, 236, 7.5, 10, 'F1', COLOUR.navy, 1);
  paragraph(sampleDate(record.issuedAt), 315, 189, 236, 8, 10, 'F1', COLOUR.navy, 1);

  rect(44, 193, 507, 90, COLOUR.pale, COLOUR.border);
  text('SAMPLE APPLICANT', 60, 215, 8, 'F2', COLOUR.teal);
  paragraph(registration.name || 'Sample Applicant', 60, 238, 225, 13, 17, 'F2', COLOUR.navy, 2);
  text('SAMPLE EMAIL', 315, 215, 8, 'F2', COLOUR.teal);
  paragraph(registration.email || 'participant@sample.invalid', 315, 238, 220, 10, 14, 'F1', COLOUR.navy, 2);

  text('SELECTED MEDIMINE PATHWAY', 44, 309, 9, 'F2', COLOUR.teal);
  paragraph(task.title, 44, 335, 507, 14, 19, 'F2', COLOUR.navy, 3);
  text(`Source sheet row: ${Number.isInteger(task.sourceRow) ? task.sourceRow : 'not supplied'} | Task ID: ${ascii(task.id || 'sample-task')}`, 44, 399, 8, 'F1', COLOUR.muted);

  rect(44, 415, 507, 145, COLOUR.pale, COLOUR.border);
  if (type === 'receipt') {
    text('SIMULATED PAYMENT RECORD', 60, 437, 9, 'F2', COLOUR.teal);
    const amountSize = widthOf(amount, 25) <= 245 ? 25 : 17;
    paragraph(amount, 60, 473, 245, amountSize, 22, 'F2', COLOUR.navy, 1);
    text('BANK TRANSFER REFERENCE - SAMPLE', 60, 499, 8, 'F2', COLOUR.teal);
    paragraph(state.receipt.reference || state.payment?.reference || 'DEMO-REFERENCE-NOT-SUPPLIED', 60, 520, 270, 10, 13, 'F1', COLOUR.navy, 2);
    text('VERIFICATION WORKFLOW', 345, 437, 8, 'F2', COLOUR.teal);
    paragraph(`${state.payment?.status === 'verified' ? '[x]' : '[ ]'} Sample administrator review`, 345, 461, 190, 10, 14, 'F1', COLOUR.navy, 2);
    paragraph('No actual payment or funds are confirmed by this specimen.', 345, 505, 190, 9, 13, 'F1', COLOUR.muted, 3);
  } else if (type === 'share') {
    text('SAMPLE ALLOTMENT AND REGISTER WORKFLOW', 60, 437, 9, 'F2', COLOUR.teal);
    check(approvals.issuerAuthorized, 'Issuer authority reviewed', 60, 464);
    check(approvals.agreementApproved, 'Agreement reviewed', 60, 486);
    check(approvals.allotmentRecorded, 'Sample allotment recorded', 309, 464, 9);
    check(approvals.memberRegisterUpdated, 'Sample register updated', 309, 486, 9);
    paragraph(`Related sample payment: ${amount}`, 60, 518, 475, 10, 13, 'F1', COLOUR.navy, 1);
    paragraph(`Sample receipt ID: ${state.receipt?.id || 'No sample receipt supplied'}`, 60, 542, 475, 8, 11, 'F1', COLOUR.muted, 1);
  } else if (type === 'investment') {
    text('INSTRUMENT REVIEW PREVIEW', 60, 437, 9, 'F2', COLOUR.teal);
    text(`Sample instrument: ${approvals.instrument || 'classification pending'}`, 60, 463, 11, 'F2');
    check(approvals.issuerAuthorized, 'Issuer authority reviewed', 60, 486, 9);
    check(approvals.agreementApproved, 'Agreement reviewed', 309, 486, 9);
    paragraph('Contract or investment evidence does not automatically create shares.', 60, 511, 475, 10, 13, 'F1', COLOUR.navy, 2);
    paragraph(`Related sample payment: ${amount}`, 60, 544, 475, 8, 11, 'F1', COLOUR.muted, 1);
  } else {
    text('COMPLETION WORKFLOW SAMPLE', 60, 437, 9, 'F2', COLOUR.teal);
    check(approvals.trainingCompleted, 'Training completion reviewed', 60, 469, 11);
    paragraph('Issued only after the approved completion or assessment gate. Payment alone cannot establish completion.', 60, 497, 475, 10, 14, 'F1', COLOUR.navy, 2);
    paragraph(`Related sample payment: ${amount}`, 60, 544, 475, 8, 11, 'F1', COLOUR.muted, 1);
  }

  text('DOCUMENT LIMITS', 44, 592, 9, 'F2', COLOUR.teal);
  paragraph(LIMITS[type], 44, 614, 507, 11, 16, 'F1', COLOUR.navy, 4);
  paragraph('This PDF is a synthetic specimen for website review. It has no signature, seal or legal validity. Use only the approved Medimine system and authorised records for a real transaction or certificate.', 44, 692, 507, 9, 14, 'F1', COLOUR.muted, 4);

  rect(44, 788, 507, 2, COLOUR.teal);
  text('REVIEW ONLY - NOT VALID', 44, 811, 10, 'F2', COLOUR.teal);
  text('MEDIMINE | SAMPLE DATA ONLY | PAGE 1 OF 1', 44, 829, 8, 'F1', COLOUR.muted);

  // Transparent vector text leaves the large watermark visible over every panel.
  commands.push('q /GS1 gs', `${colour(COLOUR.navy)} rg`, 'BT /F2 79 Tf 0.866 0.5 -0.5 0.866 90 354 Tm (SPECIMEN) Tj ET', 'Q');
  return createDocument(`${commands.join('\n')}\n`, TITLES[type]);
}
