/* Medimine 3D buttons: tags real buttons by look, buttons-3d.css styles them. */
(function(){
function rgb(s){var m=(s||'').match(/[\d.]+/g);if(!m)return null;return{r:+m[0],g:+m[1],b:+m[2],a:m[3]===undefined?1:+m[3]}}
function hue(c){var r=c.r/255,g=c.g/255,b=c.b/255,mx=Math.max(r,g,b),mn=Math.min(r,g,b),d=mx-mn;if(d<.08)return -1;var h=mx===r?((g-b)/d)%6:mx===g?(b-r)/d+2:(r-g)/d+4;return(h*60+360)%360}
function lum(c){return(.299*c.r+.587*c.g+.114*c.b)/255}
function tag(){
 var els=document.querySelectorAll('a,button,input[type=submit],input[type=button]');
 for(var i=0;i<els.length;i++){var e=els[i];if(e.classList.contains('b3d')||e.closest('.tt-artwork,.design,.mm-pic,nav:not(.medimine-header-nav)'))continue;
  if(e.closest('.medimine-header-nav')&&!e.classList.contains('medimine-header-contact'))continue;
  var cs=getComputedStyle(e);if(cs.display==='inline'||cs.display==='none')continue;
  var w=e.offsetWidth,h=e.offsetHeight;if(!w||h<26||h>90||w>520)continue;
  if(parseFloat(cs.paddingLeft)<8)continue;
  var bg=rgb(cs.backgroundColor),bc=rgb(cs.borderTopColor),bw=parseFloat(cs.borderTopWidth)||0,fg=rgb(cs.color);
  var hasBg=bg&&bg.a>.5,hasBorder=bw>0&&bc&&bc.a>.3;
  if(!hasBg&&!hasBorder&&cs.backgroundImage==='none')continue;
  var cls;
  if(hasBg&&lum(bg)<.93){var hu=hue(bg);cls=(hu>=25&&hu<=65&&lum(bg)>.35)?'b3d-gold':(lum(bg)>.75?'b3d-ghost':'b3d-fill')}
  else if(!hasBg&&cs.backgroundImage!=='none'&&!hasBorder){cls='b3d-fill'}
  else cls=(fg&&lum(fg)>.8)?'b3d-ghost-dark':'b3d-ghost';
  e.classList.add('b3d',cls)}}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',tag);else tag();
window.addEventListener('load',tag);
})();
