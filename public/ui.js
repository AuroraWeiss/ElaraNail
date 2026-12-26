'use strict';
const $=s=>document.querySelector(s), all=s=>Array.from(document.querySelectorAll(s));
$('#language').onchange=e=>location.search='?lang='+encodeURIComponent(e.target.value);
function menu(open){
 $('#nav').classList.toggle('open',open);
 $('#menu').setAttribute('aria-expanded',String(open));
}
$('#menu').onclick=()=>menu(!$('#nav').classList.contains('open'));
$('#nav').onclick=()=>menu(false);
for(const dialog of all('dialog')){
 const close=$('#dismiss').content.firstElementChild.cloneNode(true);
 close.onclick=()=>dialog.close();
 dialog.prepend(close);
}
for(const button of all('[data-open]'))button.onclick=()=>document.getElementById(button.dataset.open).showModal();
let month=new Date($('#month').dataset.start.slice(0,7)+'-01T12:00:00');
function calendar(step=0){
 month.setMonth(month.getMonth()+step);
 $('#month').textContent=month.toLocaleDateString(document.documentElement.lang,{month:'long',year:'numeric'});
 const key=month.getFullYear()+'-'+String(month.getMonth()+1).padStart(2,'0');
 const filter=$('#filter').value;
 for(const row of all('.event'))row.hidden=row.dataset.month!==key||Boolean(filter&&row.dataset.course!==filter);
 $('#empty').hidden=!!$('.event:not([hidden])');
}
$('#filter').onchange=()=>calendar();
calendar();
for(const b of all('[data-cat]'))b.onclick=()=>{
 for(const tab of all('[data-cat]'))tab.setAttribute('aria-pressed',String(tab===b));
 for(const item of all('[data-group]'))item.hidden=Boolean(b.dataset.cat&&b.dataset.cat!==item.dataset.group);
};
let photo;
function gallery(n){
 const images=all('[data-group]:not([hidden]) img');
 photo=images[(images.indexOf(photo)+n+images.length)%images.length];
 $('#photo img').src=photo.src;$('#photo img').alt=photo.alt;
 $('#photo span').textContent=photo.alt;
}
for(const b of all('[data-group]'))b.onclick=()=>{photo=b.firstElementChild;gallery(0);$('#photo').showModal()};
document.onkeydown=e=>{
 if(e.key==='Escape')menu(false);
 if($('#photo').open&&['ArrowLeft','ArrowRight'].includes(e.key))gallery(e.key==='ArrowLeft'?-1:1);
};
for(const b of all('[data-step]'))b.onclick=()=>{
 const group=b.dataset.target,n=Number(b.dataset.step);
 if(group==='calendar')return calendar(n);
 if(group==='gallery')return gallery(n);
 const items=all('[data-slide="'+group+'"]');
 if(!items.length)return;
 const index=(items.findIndex(el=>!el.hidden)+n+items.length)%items.length;
 items.forEach((el,i)=>{el.hidden=i!==index;el.querySelector('video')?.pause()});
 if(group==='hero')$('#count').textContent=String(index+1).padStart(2,'0');
};
const form=$('form'),fields=form.elements,out=$('output');
function dates(){
 for(const opt of all('option[data-course]')){
   opt.disabled=opt.hidden=opt.dataset.course!==fields.course.value;
   if(opt.disabled&&opt.selected)fields.slot.value='';
 }
}
fields.course.onchange=dates;dates();
for(const a of all('.book'))a.onclick=e=>{
 e.preventDefault();
 const params=new URL(a.href).searchParams;
 $('dialog[open]')?.close();
 fields.course.value=params.get('course');dates();fields.slot.value=params.get('slot');
 out.textContent='';$('#apply').scrollIntoView();
};
for(const b of all('[data-link]'))b.onclick=()=>{
 if(!form.reportValidity())return;
 const text=['course','slot','level'].map(k=>fields[k].selectedOptions[0].textContent)
 .concat(['fullname','phone','email','message'].map(k=>fields[k].value)).join('\n');
 location.href=b.dataset.link+(b.dataset.link.startsWith('mailto:')?'?body=':'?text=')+encodeURIComponent(text);
};
form.onsubmit=async e=>{
 e.preventDefault();
 const submit=form.querySelector('[type=submit]');
 if(!submit||submit.disabled)return;
 if(form.dataset.demo==='1'){out.textContent=$('#result200').textContent;return}
 submit.disabled=true;out.textContent='…';
 try{
   const response=await fetch(form.action,{method:'POST',headers:{Accept:'application/json'},body:new URLSearchParams(new FormData(form))});
   const result=await response.json();
   if(response.status===201&&result.pending){form.reset();dates()}
   fields.csrf.value=result.csrf;
   out.textContent=($('#result'+response.status)||$('#result503')).textContent;
 }catch{out.textContent=$('#result503').textContent}
 finally{submit.disabled=false}
};
