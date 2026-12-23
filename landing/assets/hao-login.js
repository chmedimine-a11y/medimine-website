/* HAO sign-in and create account: the Center lights up floor by floor as the form is filled in, plus show/hide password. */
(()=>{
 const form=document.querySelector('[data-hao-login]');if(!form)return;
 const {email,password}=form.elements,show=form.querySelector('.hl-show'),body=document.body.classList;
 const contact=[form.elements.name,form.elements.phone,email].filter(field=>field instanceof HTMLInputElement);
 const light=()=>{body.toggle('hl-lit1',contact.every(field=>field.validity.valid));body.toggle('hl-lit2',form.checkValidity())};
 form.addEventListener('input',light);form.addEventListener('change',light);light();
 const hide=on=>{password.type=on?'password':'text';show.textContent=on?show.dataset.show:show.dataset.hide;show.setAttribute('aria-pressed',String(!on))};
 show.hidden=false;show.addEventListener('click',()=>{hide(password.type==='text');password.focus()});
 form.addEventListener('submit',()=>hide(true));
})();
