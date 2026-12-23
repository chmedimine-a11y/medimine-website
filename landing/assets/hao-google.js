(() => {
 const box=document.querySelector('[data-google-box]');if(!box||box.dataset.enabled!=='1')return;
 const target=box.querySelector('.google-target'),status=box.querySelector('.google-status'),password=box.querySelector('[name="link_password"]');
 const bn=box.dataset.lang==='bn';let inFlight=false;
 const script=document.createElement('script');script.src='https://accounts.google.com/gsi/client?hl='+box.dataset.lang;script.async=true;
 script.onerror=()=>{if(box.dataset.intent==='signup'){status.textContent=bn?'গুগল দিয়ে নিবন্ধন লোড হয়নি। পরে আবার চেষ্টা করুন।':'Google sign-up did not load. Please try again.';return;}status.textContent=bn?'গুগল দিয়ে প্রবেশ প্রস্তুত করা যায়নি। পরে চেষ্টা করুন অথবা ইমেইল ব্যবহার করুন।':'Google sign-in could not load. Try later or use email.';};
 script.onload=()=>{
  try{
   google.accounts.id.initialize({client_id:box.dataset.clientId,nonce:box.dataset.nonce,auto_select:false,ux_mode:'popup',context:box.dataset.intent==='signup'?'signup':'signin',callback:response=>{
    if(inFlight||!response.credential)return;
    if(password&&!password.checkValidity()){password.reportValidity();return;}
    inFlight=true;status.textContent=bn?'গুগলের পরিচিতি যাচাই হচ্ছে…':'Verifying your Google identity…';
    const form=document.createElement('form');form.method='post';form.action=box.dataset.endpoint;
    for(const [name,value]of Object.entries({credential:response.credential,google_nonce:box.dataset.nonce,hao_csrf:box.dataset.csrf,link_password:password?.value||''})){const input=document.createElement('input');input.type='hidden';input.name=name;input.value=value;form.appendChild(input)}
    document.body.appendChild(form);form.submit();
   }});
   target.replaceChildren();google.accounts.id.renderButton(target,{type:'standard',theme:'outline',size:'large',text:box.dataset.intent==='signup'?'signup_with':'signin_with',shape:'rectangular',width:document.body.classList.contains('hao-login')?Math.min(360,Math.max(200,target.clientWidth-24)):Math.min(240,Math.max(200,box.clientWidth)),locale:box.dataset.lang});status.textContent='';
  }catch{script.onerror()}
 };
 document.head.appendChild(script);
})();
