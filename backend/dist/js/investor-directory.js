(function(){
    'use strict';
    var form=document.getElementById('investor-directory-filters');
    var results=document.getElementById('investor-directory-results');
    if(!form||!results||!window.fetch||!window.AbortController)return;
    var status=document.getElementById('directory-search-state');
    var count=document.getElementById('directory-total');
    var timer,controller,sequence=0;
    function formUrl(){var url=new URL(form.action,location.href);new FormData(form).forEach(function(value,key){url.searchParams.set(key,value);});return url;}
    async function load(url,updateHistory){
        if(controller)controller.abort();
        controller=new AbortController();var current=++sequence;
        results.setAttribute('aria-busy','true');status.classList.remove('ia-search-error');status.textContent='Searching…';
        try{
            var response=await fetch(url.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'},cache:'no-store',credentials:'same-origin',signal:controller.signal});
            if(!response.ok||response.redirected)throw new Error('Search is unavailable. Please reload and try again.');
            var html=await response.text();if(current!==sequence)return;
            var template=document.createElement('template');template.innerHTML=html;
            var data=template.content.querySelector('[data-directory-total]');
            if(!data)throw new Error('Please reload this page to sign in again.');
            results.replaceChildren(template.content);count.textContent=data.dataset.directoryTotal+' investors';
            status.textContent=data.dataset.directoryTotal+' investors found';if(updateHistory!==false)history.replaceState(null,'',url.pathname+url.search);
        }catch(error){if(current!==sequence||error.name==='AbortError')return;status.classList.add('ia-search-error');status.textContent=error.message;}
        finally{if(current===sequence)results.setAttribute('aria-busy','false');}
    }
    form.addEventListener('input',function(event){if(event.target.name!=='search')return;clearTimeout(timer);if(controller)controller.abort();sequence++;timer=setTimeout(function(){load(formUrl());},280);});
    form.addEventListener('change',function(event){if(event.target.tagName!=='SELECT')return;clearTimeout(timer);load(formUrl());});
    form.addEventListener('submit',function(event){event.preventDefault();clearTimeout(timer);load(formUrl());});
    results.addEventListener('click',function(event){var link=event.target.closest('.ia-pagination a');if(!link||event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)return;var url=new URL(link.href);if(url.origin!==location.origin)return;event.preventDefault();clearTimeout(timer);load(url);});
    window.addEventListener('popstate',function(){var url=new URL(location.href);['search','active','branch_id'].forEach(function(key){if(form.elements[key])form.elements[key].value=url.searchParams.get(key)||(key==='search'?'':key==='active'?'all':'0');});load(url,false);});
})();
