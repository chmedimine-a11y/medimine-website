const language='en';
const bnDigits=n=>String(n).replace(/\d/g,d=>'০১২৩৪৫৬৭৮৯'[d]);
let lastFocus;
document.addEventListener('click',async event=>{
 const target=event.target.closest('button');

 const directory=document.querySelector('#page-directory');
 if(target?.matches('.mobile-toggle')){const open=target.getAttribute('aria-expanded')!=='true';target.setAttribute('aria-expanded',String(open));document.querySelector('#main-nav').classList.toggle('is-open',open)}
 if(target?.matches('[data-open-directory]')){lastFocus=target;directory.showModal();document.body.classList.add('dialog-open');document.querySelector('#directory-search').focus()}
 if(target?.matches('.close-directory')||event.target===directory)directory.close();
 if(target?.matches('[data-filter]')){let count=0;document.querySelectorAll('[data-filter]').forEach(other=>other.setAttribute('aria-pressed',String(other===target)));document.querySelectorAll('[data-concept-category]').forEach(card=>{card.hidden=target.dataset.filter!=='all'&&card.dataset.conceptCategory!==target.dataset.filter;if(!card.hidden)count++});document.querySelector('.filter-status').textContent=language==='bn'?bnDigits(count)+(document.body.dataset.page==='services'?'টি সেবা দেখানো হচ্ছে':'টি কর্মসূচি দেখানো হচ্ছে'):`${count} concepts shown`}
 if(target?.matches('[data-copy-enquiry]')){const feedback=document.querySelector('#copy-feedback');try{await navigator.clipboard.writeText(target.dataset.copyEnquiry);feedback.textContent=language==='bn'?'বার্তা কপি হয়েছে। এটি এখনো পাঠানো হয়নি।':'Message copied. Nothing has been sent.';target.classList.add('copied')}catch{feedback.textContent=target.dataset.copyEnquiry+(language==='bn'?' যোগাযোগের জন্য বার্তাটি নির্বাচন করে কপি করুন।':' Select and copy this message to contact the team.')}}
});
document.addEventListener('close',event=>{if(event.target.id==='page-directory'){document.body.classList.remove('dialog-open');lastFocus?.focus()}},true);
document.addEventListener('input',event=>{if(event.target.id!=='directory-search')return;let count=0;const term=event.target.value.toLocaleLowerCase().trim();document.querySelectorAll('[data-directory-item]').forEach(item=>{item.hidden=!item.dataset.search.includes(term);if(!item.hidden)count++});document.querySelector('.directory-results').textContent=language==='bn'?(count?'মিল পাওয়া গেছে':'কোনো মিল পাওয়া যায়নি'):(count?'Matching pages':'No matching pages');document.querySelector('.directory-empty').hidden=count!==0});
