const metadata=JSON.parse(document.querySelector('#language-meta').textContent);
const content=document.querySelector('#site-content');
const bnDigits=n=>String(n).replace(/\d/g,d=>'০১২৩৪৫৬৭৮৯'[d]);
let language='bn';
function setLanguage(next,{persist=true,updateUrl=false,focus=false}={}){
 if(!['bn','en'].includes(next))return;
 const y=scrollY;
 content.innerHTML=document.querySelector('#content-'+next).innerHTML;
 document.querySelectorAll('.language-switch [data-language]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.language===next)));
language=next;document.documentElement.lang=next;document.body.dataset.language=next;
 document.title='Medimine Healthcare Ltd';document.querySelector('meta[name="description"]').content=metadata[next].description;
 document.body.classList.remove('dialog-open');
 if(persist)try{localStorage.setItem('medimine-language',next)}catch{}
 if(updateUrl){const url=new URL(location.href);url.searchParams.set('lang',next);history.replaceState(null,'',url)}
 if(focus){document.querySelector(`[data-language="${next}"]`).focus({preventScroll:true});scrollTo(0,y)}
}
let initial=new URL(location.href).searchParams.get('lang');
if(!['bn','en'].includes(initial))try{initial=localStorage.getItem('medimine-language')}catch{}
setLanguage(['bn','en'].includes(initial)?initial:'bn');
let lastFocus;
document.addEventListener('click',async event=>{
 const target=event.target.closest('button');
 if(target?.matches('[data-language]')){setLanguage(target.dataset.language,{updateUrl:true,focus:true});return}
 const directory=document.querySelector('#page-directory');
 if(target?.matches('.mobile-toggle')){const open=target.getAttribute('aria-expanded')!=='true';target.setAttribute('aria-expanded',String(open));document.querySelector('#main-nav').classList.toggle('is-open',open)}
 if(target?.matches('[data-open-directory]')){lastFocus=target;directory.showModal();document.body.classList.add('dialog-open');document.querySelector('#directory-search').focus()}
 if(target?.matches('.close-directory')||event.target===directory)directory.close();
 if(target?.matches('[data-filter]')){let count=0;document.querySelectorAll('[data-filter]').forEach(other=>other.setAttribute('aria-pressed',String(other===target)));document.querySelectorAll('[data-concept-category]').forEach(card=>{card.hidden=target.dataset.filter!=='all'&&card.dataset.conceptCategory!==target.dataset.filter;if(!card.hidden)count++});document.querySelector('.filter-status').textContent=language==='bn'?bnDigits(count)+(document.body.dataset.page==='services'?'টি সেবা দেখানো হচ্ছে':'টি কর্মসূচি দেখানো হচ্ছে'):`${count} concepts shown`}
 if(target?.matches('[data-copy-enquiry]')){const feedback=document.querySelector('#copy-feedback');try{await navigator.clipboard.writeText(target.dataset.copyEnquiry);feedback.textContent=language==='bn'?'বার্তা কপি হয়েছে। এটি এখনো পাঠানো হয়নি।':'Message copied. Nothing has been sent.';target.classList.add('copied')}catch{feedback.textContent=target.dataset.copyEnquiry+(language==='bn'?' যোগাযোগের জন্য বার্তাটি নির্বাচন করে কপি করুন।':' Select and copy this message to contact the team.')}}
});
document.addEventListener('close',event=>{if(event.target.id==='page-directory'){document.body.classList.remove('dialog-open');lastFocus?.focus()}},true);
document.addEventListener('input',event=>{if(event.target.id!=='directory-search')return;let count=0;const term=event.target.value.toLocaleLowerCase().trim();document.querySelectorAll('[data-directory-item]').forEach(item=>{item.hidden=!item.dataset.search.includes(term);if(!item.hidden)count++});document.querySelector('.directory-results').textContent=language==='bn'?(count?'মিল পাওয়া গেছে':'কোনো মিল পাওয়া যায়নি'):(count?'Matching pages':'No matching pages');document.querySelector('.directory-empty').hidden=count!==0});
