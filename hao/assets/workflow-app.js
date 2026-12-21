import { createCase, registerCase, saveProfile, approveTerms, submitProof, verifyTransfer, issueReceipt, approveDocument, issueCertificate } from './workflow-engine.js';
import { createSpecimenPDF } from './specimen-pdf.js';
import { workflowTasks as tasks } from './workflow-data.js';

const panel=document.getElementById('mm-workflow-panel');
const cases=new Map();
const fragment=()=>{try{return decodeURIComponent(location.hash.slice(1));}catch{return '';}};
let selected=tasks.find(t=>t.id===fragment())||tasks.find(t=>t.id==='patient-profile-consultancy');
const esc=value=>String(value).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const money=value=>`BDT ${(value/100).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2})}`;
const getState=()=>{if(!cases.has(selected.id))cases.set(selected.id,createCase(selected));return cases.get(selected.id);};
const actionButton=(action,label,disabled=false)=>`<button type="button" class="mm-button mm-flow-button" data-action="${action}" ${disabled?'disabled':''}>${label}</button>`;
const check=(name,text)=>`<label class="mm-flow-check"><input type="checkbox" name="${name}" required> <span>${text}</span></label>`;
const specLabel='<span class="mm-specimen-tag">SPECIMEN · NOT VALID</span>';

function render(){
 const s=getState();
 const unpaid=selected.payment==='none';
 const certType=selected.certificate;
 const needsCert=certType!=='none';
 const current=!s.registration?0:!s.profile?1:(!unpaid&&!s.receipt)?2:needsCert&&!s.certificate?4:-1;
 document.querySelectorAll('[data-task-link]').forEach(link=>{if(link.dataset.taskLink===selected.id)link.setAttribute('aria-current','true');else link.removeAttribute('aria-current');});
 const stages=[['Registration',s.registration,selected.registration==='optional'?'Optional enquiry':'Application'],['Profile',s.profile,'Purpose-specific'],['Ways of Payment',s.receipt,unpaid?'Not applicable':'Bank transfer / review'],['Money Receipt',s.receipt,unpaid?'Not applicable':'Auto after verification'],['Certificate',s.certificate,!needsCert?'Not applicable':certType==='training'?'After completion':'After issuer approval']];
 const registration=s.registration?`<div class="mm-flow-saved"><strong>${esc(s.registration.name)}</strong><span>${esc(s.registration.email)}</span><small>Sample application ${esc(s.applicationId)}</small></div>`:`<form id="mm-registration-form"><label>Fictional applicant name<input name="name" maxlength="80" value="Demo Participant" required minlength="2"></label><label>Fictional email<input name="email" type="email" maxlength="120" value="participant@example.invalid" required pattern="[^\\s@]+@[^\\s@]+\\.invalid"></label>${check('reviewConsent','I am using fictional information to review this pathway.')}<button class="mm-button" type="submit">Create sample registration ↗</button></form>`;
 const profile=!s.registration?`<p>Complete the sample registration to view the profile.</p>`:s.profile?`<div class="mm-flow-saved"><strong>Sample profile ready</strong><span>${esc(s.profile.location)}</span><p>${esc(s.profile.purpose)}</p><small>Consent recorded for the review. No clinical records are collected.</small></div>`:`<form id="mm-profile-form"><p class="mm-field-guidance">${esc(selected.profile)}</p><label>Sample location or organisation<input name="location" maxlength="100" value="Demo ${selected.audience==='organisation'?'organisation':'location'}, Bangladesh" required></label><label>Sample purpose<textarea name="purpose" rows="3" maxlength="350" required>Review the proposed ${esc(selected.title)} pathway.</textarea></label>${check('consent','I understand the proposed purpose of this sample profile. No actual medical, identity, or banking documents will be added here.')}${selected.audience==='school'?check('guardianConsent','The sample school activity includes guardian / authorised representative consent.'):''}<button class="mm-button" type="submit">Save sample profile ↗</button></form>`;
 const terms=!s.profile?'':unpaid?`<div class="mm-flow-status mm-flow-status-ready"><strong>No payment requested</strong><p>This pathway has no default fee or ownership document. Role / service review happens separately on the main system.</p></div>`:`<div class="mm-flow-terms"><strong>Quote & eligibility review</strong><p>${esc(selected.gate)}</p><p><b>Illustration amount: ${money(s.payment.expectedMinor)}</b> — a sample, not an approved price or share value.</p>${s.termsApproved?'<span class="mm-flow-status-ready">Sample terms review complete</span>':actionButton('approve-terms','Simulate approved quote / terms review')}</div>`;
 const reference=`DEMO-TRANSFER-${s.applicationId.slice(-12)}`;
 const statusLabel={not_started:'No transfer evidence',pending:'Awaiting independent bank verification',partial:'Partial credit — reconciliation needed',rejected:'Evidence rejected',verified:'Sample receiving-account credit matched'}[s.payment.status];
 const payment=unpaid?`<p>Bank transfer is not applicable to this enquiry / adviser pathway.</p>`:!s.profile?`<p>Complete the profile first. Bank details are provided only for an approved order or application.</p>`:`<div class="mm-bank-summary"><dl><div><dt>Route</dt><dd>Bank transfer with administrator verification</dd></div><div><dt>Beneficiary account</dt><dd>Not configured for live collection</dd></div><div><dt>Amount</dt><dd>${money(s.payment.expectedMinor)} · sample only</dd></div><div><dt>Review reference</dt><dd>${esc(reference)}</dd></div></dl><p>No real bank details, proof uploads, or transfer requests are enabled in this preview.</p></div><div class="mm-flow-status"><strong>${statusLabel}</strong><p>${s.payment.proof?'Sample proof is recorded; it does not establish receipt of funds.':'Add fictional transfer evidence to review the administrator’s reconciliation step.'}</p></div>${!s.receipt?actionButton('submit-proof','Add sample transfer evidence',!s.termsApproved):''}${s.payment.proof&&!s.receipt?`<details class="mm-review-panel" open><summary>Review-only administrator scenario</summary><p>A real finance verifier must match Medimine’s own bank credit. This control changes only the fictional example.</p><label>Independent bank-check outcome<select id="mm-verification-outcome"><option value="matched">Exact amount / reference matched</option><option value="partial">Partial credit</option><option value="not_found">No matching credit found</option><option value="rejected">Evidence rejected</option></select></label>${actionButton('verify-transfer','Run sample bank verification')}</details>`:''}`;
 const receipt=unpaid?`<p>No payment, so no money receipt is applicable.</p>`:s.receipt?`<div class="mm-flow-saved">${specLabel}<strong>Sample receipt generated automatically</strong><span>${esc(s.receipt.id)}</span><p>${money(s.receipt.amountMinor)} · ${esc(s.receipt.currency)} · matched sample credit</p>${actionButton('download-receipt','Download receipt specimen PDF')}</div>`:`<p>The receipt stays unavailable until the receiving-account credit has been independently verified and matched.</p>`;
 let documentPanel;
 if(!needsCert){documentPanel=`<p>This task does not issue shares or an investment certificate. A booking, engagement, enrolment, or contribution acknowledgement can be used where appropriate.</p>`;}
 else if(s.certificate){documentPanel=`<div class="mm-flow-saved">${specLabel}<strong>${esc(s.certificate.kind==='share'?'Share certificate':s.certificate.kind==='training'?'Training completion certificate':'Investment confirmation')} specimen generated</strong><span>${esc(s.certificate.id)}</span>${actionButton('download-certificate','Download certificate specimen PDF')}</div>`;}
 else if(!s.receipt){documentPanel=`<p>Applicable document issuance remains on hold until the payment receipt and the separate approval requirements are complete.</p>`;}
 else {
  const training=certType==='training';
  documentPanel=`<form id="mm-approval-form" class="mm-review-panel"><p>Fictional issuer / completion review only. These checkboxes confer no real authority, allocation, or ownership.</p>${training?check('trainingCompleted','Sample training requirements have been completed and reviewed.'):`${certType==='investment_conditional'?`<label>Reviewed instrument for this example<select name="instrument" id="mm-instrument"><option value="">Not yet classified — hold issuance</option><option value="contract">Approved contractual investment document</option><option value="share">Approved equity share instrument</option></select></label>`:''}${check('issuerAuthorized','The sample issuer and authorised execution process have been approved.')}${check('agreementApproved','The sample agreement and eligibility have been approved.')}<div id="mm-share-approvals" ${certType==='investment_conditional'?'hidden':''}>${check('allotmentRecorded','The sample allotment / share holding is recorded.')}${check('memberRegisterUpdated','The sample member register has been updated.')}</div>`}<button class="mm-button" type="submit">Simulate authorised issuance ↗</button></form>`;
 }
 panel.innerHTML=`<div class="mm-task-heading"><p class="mm-kicker">${esc(selected.category.toUpperCase())} · ${selected.sourceRow==null?'USER-REQUESTED SERVICE':'SOURCE ROW '+selected.sourceRow}</p><h2>${esc(selected.title)}</h2><p>${esc(selected.description)}</p><div class="mm-task-gate">${esc(selected.gate)}</div>${selected.id==='emergency-specialized-hospital'?'<p class="mm-urgent-note">Urgent care comes first. This administrative review must never delay emergency assessment or referral.</p>':''}<button class="mm-flow-reset" data-action="reset">Start a fresh sample</button></div><ol class="mm-flow-progress" aria-label="Pathway steps">${stages.map(([label,done,sub],i)=>`<li ${current===i?'aria-current="step"':''} class="${done?'mm-step-done':''}"><span>${done?'✓':i+1}</span><strong>${label}</strong><small>${sub}</small></li>`).join('')}</ol><p id="mm-flow-feedback" class="mm-flow-feedback" role="status"></p><section class="mm-flow-card"><h3>01 · Registration Form</h3>${registration}</section><section class="mm-flow-card"><h3>02 · Profile</h3>${profile}${terms}</section><section class="mm-flow-card"><h3>03 · Ways of Payment</h3>${payment}</section><section class="mm-flow-card"><h3>04 · Money Receipt — Auto Generated</h3>${receipt}</section><section class="mm-flow-card"><h3>05 · Applicable Certificate — Auto Generated</h3>${documentPanel}</section>`;
 const instrument=document.getElementById('mm-instrument');
 if(instrument)instrument.addEventListener('change',()=>{
   const share=document.getElementById('mm-share-approvals');share.hidden=instrument.value!=='share';share.querySelectorAll('input').forEach(input=>input.required=instrument.value==='share');
 });
 // Hidden conditional fields must not block contractual examples.
 document.querySelectorAll('#mm-share-approvals[hidden] input').forEach(input=>input.required=false);
}
function run(action){
 try{const next=action(getState());cases.set(selected.id,next);render();document.getElementById('mm-flow-feedback').textContent='Sample updated. No real payment or legal document has been issued.';}
 catch(error){document.getElementById('mm-flow-feedback').textContent=error.message;document.getElementById('mm-flow-feedback').classList.add('mm-flow-error');}
}
function download(type){
 const state=getState();const bytes=createSpecimenPDF({type,task:selected,state});const url=URL.createObjectURL(new Blob([bytes],{type:'application/pdf'}));const link=document.createElement('a');link.href=url;link.download=`medimine-${type}-SPECIMEN.pdf`;link.click();setTimeout(()=>URL.revokeObjectURL(url),30000);
}
panel.addEventListener('submit',event=>{
 event.preventDefault();const values=new FormData(event.target);
 if(event.target.id==='mm-registration-form')run(s=>registerCase(s,{name:values.get('name'),email:values.get('email')}));
 if(event.target.id==='mm-profile-form')run(s=>saveProfile(s,{location:values.get('location'),purpose:values.get('purpose'),consent:values.has('consent'),guardianConsent:values.has('guardianConsent')}));
 if(event.target.id==='mm-approval-form')run(s=>{
   const instrument=selected.certificate==='share'?'share':values.get('instrument');
   return issueCertificate(approveDocument(s,{issuerAuthorized:values.has('issuerAuthorized'),agreementApproved:values.has('agreementApproved'),allotmentRecorded:values.has('allotmentRecorded'),memberRegisterUpdated:values.has('memberRegisterUpdated'),trainingCompleted:values.has('trainingCompleted'),instrument:instrument||null}),selected);
 });
});
panel.addEventListener('click',event=>{
 const button=event.target.closest('[data-action]');if(!button)return;const s=getState();const action=button.dataset.action;
 if(action==='reset'){cases.delete(selected.id);render();}
 if(action==='approve-terms')run(state=>approveTerms(state,selected));
 if(action==='submit-proof')run(state=>submitProof(state,selected,{reference:`DEMO-TRANSFER-${state.applicationId.slice(-12)}`,amountMinor:state.payment.expectedMinor}));
 if(action==='verify-transfer'){
   const outcome=document.getElementById('mm-verification-outcome').value;
   run(state=>{let next=verifyTransfer(state,selected,{outcome,creditedMinor:outcome==='matched'?state.payment.expectedMinor:outcome==='partial'?Math.floor(state.payment.expectedMinor/2):0,reference:state.payment.reference,bankCreditId:`DEMO-CREDIT-${state.applicationId.slice(-12)}`});if(outcome==='matched')next=issueReceipt(next,selected);return next;});
 }
 if(action==='download-receipt'||action==='download-certificate'){
   try{download(action==='download-receipt'?'receipt':s.certificate.kind);}catch(error){document.getElementById('mm-flow-feedback').textContent=error.message;}
 }
});
document.getElementById('mm-task-directory').addEventListener('click',event=>{
 const link=event.target.closest('[data-task-link]');if(!link)return;event.preventDefault();selected=tasks.find(t=>t.id===link.dataset.taskLink);history.replaceState(null,'','#'+selected.id);render();panel.scrollIntoView({block:'start'});
});
window.addEventListener('hashchange',()=>{const task=tasks.find(t=>t.id===fragment());if(task){selected=task;render();}});
document.getElementById('mm-task-search').addEventListener('input',event=>{
 const query=event.target.value.trim().toLowerCase();let count=0;
 document.querySelectorAll('[data-task-item]').forEach(item=>{item.hidden=!item.textContent.toLowerCase().includes(query);if(!item.hidden)count++;});
 document.querySelectorAll('#mm-task-directory section').forEach(group=>group.hidden=![...group.querySelectorAll('[data-task-item]')].some(item=>!item.hidden));
 document.getElementById('mm-task-search-status').textContent=`${count} matching task${count===1?'':'s'}`;
});
render();
