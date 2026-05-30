(function(){
  const $ = (sel,root=document)=>root.querySelector(sel);
  const $$=(sel,root=document)=>Array.from(root.querySelectorAll(sel));
  const basePath = (()=>{ const p=location.pathname; const i=p.indexOf('/public/'); return i>=0 ? p.slice(0,i+8) : p.replace(/[^/]*$/,''); })();
  const url = (path)=> basePath + path.replace(/^\//,'');

  $$('.dropdown-btn').forEach(btn=>btn.addEventListener('click',e=>{e.preventDefault(); const p=btn.closest('.dropdown'); const open=!p.classList.contains('open'); $$('.dropdown').forEach(d=>d.classList.remove('open')); p.classList.toggle('open',open); btn.setAttribute('aria-expanded', open?'true':'false');}));
  document.addEventListener('click',e=>{if(!e.target.closest('.dropdown')) $$('.dropdown').forEach(d=>d.classList.remove('open'));});
  const navToggle=$('[data-menu-toggle]'); const nav=$('[data-public-nav]'); if(navToggle&&nav) navToggle.addEventListener('click',()=>nav.classList.toggle('open'));
  const sideToggle=$('[data-sidebar-toggle]'); const sidebar=$('[data-sidebar]'); if(sideToggle&&sidebar) sideToggle.addEventListener('click',()=>sidebar.classList.toggle('open'));
  const accessPanel=$('[data-accessibility-panel]'); $$('[data-accessibility]').forEach(btn=>btn.addEventListener('click',()=>accessPanel?.classList.toggle('open')));
  $('[data-big-text]')?.addEventListener('click',()=>document.body.classList.toggle('big-text'));
  $('[data-high-contrast]')?.addEventListener('click',()=>document.body.classList.toggle('high-contrast'));
  $('[data-reduce-motion]')?.addEventListener('click',()=>document.body.classList.toggle('reduce-motion'));
  $('[data-keyboard-help]')?.addEventListener('click',()=>alert('Keyboard help: Use Tab to move through links and forms. Press Enter or Space on buttons. Press Escape to close dropdowns or drawers.'));

  const palette=$('[data-command-palette]');
  $$('[data-command-open]').forEach(b=>b.addEventListener('click',()=>palette?.classList.add('open')));
  $('[data-command-close]')?.addEventListener('click',()=>palette?.classList.remove('open'));
  document.addEventListener('keydown',e=>{ if(e.key==='Escape'){ $$('.dropdown').forEach(d=>d.classList.remove('open')); accessPanel?.classList.remove('open'); palette?.classList.remove('open'); $$('.drawer-backdrop').forEach(d=>d.classList.remove('open')); } if((e.key==='/' && !['INPUT','TEXTAREA'].includes(document.activeElement.tagName)) || ((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k')){ e.preventDefault(); palette?.classList.add('open'); $('[data-command-input]')?.focus(); }});
  $('[data-command-input]')?.addEventListener('input',e=>{ const q=e.target.value.toLowerCase(); $$('.command-results a').forEach(a=>a.style.display=a.textContent.toLowerCase().includes(q)?'block':'none'); });

  setTimeout(()=>$$('.flash').forEach(f=>f.remove()),5200);
  $$('[data-demo-login]').forEach(btn=>btn.addEventListener('click',()=>{const role=btn.dataset.demoLogin; const map={learner:'learner@nuclicks.edu',faculty:'faculty@nuclicks.edu',admin:'admin@nuclicks.edu',partner:'partner@nuclicks.edu'}; $('#email').value=map[role]; $('#password').value='password123';}));

  const codeInput=$('[data-code-input]'); const codeResult=$('[data-code-result]');
  if(codeInput&&codeResult){ $('[data-code-check]')?.addEventListener('click',async()=>{ const code=codeInput.value.trim().toUpperCase(); codeResult.className='status neutral'; codeResult.textContent='Checking code...'; try{ const res=await fetch(url('api/registration-code.php?code='+encodeURIComponent(code))); const data=await res.json(); codeResult.className='status '+(data.valid?'good':'bad'); codeResult.textContent=data.message + (data.class_name ? ' Class: '+data.class_name+'. Program: '+(data.program_name||'NUCLICKS')+'.' : ''); const cont=$('[data-code-continue]'); if(cont&&data.valid){ cont.href=url('register.php?code='+encodeURIComponent(code)); cont.style.display='inline-flex'; } }catch(err){ codeResult.className='status bad'; codeResult.textContent='We could not check the code right now. Please try again or ask your coordinator for help.'; } }); }

  const wordBox=$('[data-word-count]'); const wordTarget=$('[data-word-target]'); if(wordBox&&wordTarget){const update=()=>{const words=wordBox.value.trim().split(/\s+/).filter(Boolean).length; wordTarget.textContent=words+' words';}; wordBox.addEventListener('input',update); update();}
  $$('[data-save-draft]').forEach(btn=>btn.addEventListener('click',()=>{const target=$(btn.dataset.saveDraft); if(target){localStorage.setItem('nuclicks_'+target.name,target.value); alert('Draft saved on this device.');}}));
  $$('textarea[data-load-draft], input[data-load-draft]').forEach(el=>{const v=localStorage.getItem('nuclicks_'+el.name); if(v) el.value=v;});
  const photoInput=$('[data-photo-input]'); const photoPreview=$('[data-photo-preview]'); if(photoInput&&photoPreview){photoInput.addEventListener('change',()=>{const file=photoInput.files?.[0]; if(!file) return; const reader=new FileReader(); reader.onload=e=>{photoPreview.src=e.target.result; localStorage.setItem('nuclicks_profile_preview',e.target.result)}; reader.readAsDataURL(file);}); const cached=localStorage.getItem('nuclicks_profile_preview'); if(cached) photoPreview.src=cached;}
  $$('[data-filter]').forEach(control=>control.addEventListener('input',()=>{const q=control.value.toLowerCase(); $$('[data-filter-card]').forEach(card=>{card.style.display=card.textContent.toLowerCase().includes(q)?'flex':'none';});}));

  $$('[data-table-search]').forEach(input=>input.addEventListener('input',()=>{ const q=input.value.toLowerCase(); const table=$(input.dataset.tableSearch); if(!table) return; $$('tbody tr',table).forEach(row=>row.style.display=row.textContent.toLowerCase().includes(q)?'':'none'); }));
  $$('[data-density]').forEach(btn=>btn.addEventListener('click',()=>{ const table=$(btn.dataset.density); table?.classList.toggle('compact'); }));
  $$('[data-card-view]').forEach(btn=>btn.addEventListener('click',()=>{ const table=$(btn.dataset.cardView); table?.classList.toggle('responsive'); }));
  $$('[data-print]').forEach(btn=>btn.addEventListener('click',()=>window.print()));
  $$('[data-export]').forEach(btn=>btn.addEventListener('click',()=>{ const table=$(btn.dataset.export); if(!table) return; const rows=$$('tr',table).filter(r=>r.style.display!=='none'); const csv=rows.map(row=>$$('th,td',row).map(c=>'"'+c.textContent.replace(/"/g,'""').trim()+'"').join(',')).join('\n'); const blob=new Blob([csv],{type:'text/csv'}); const a=document.createElement('a'); a.href=URL.createObjectURL(blob); a.download='nuclicks-export.csv'; a.click(); URL.revokeObjectURL(a.href); }));

  $$('[data-drawer-open]').forEach(btn=>btn.addEventListener('click',()=>{ const d=$(btn.dataset.drawerOpen); d?.classList.add('open'); }));
  $$('[data-drawer-close]').forEach(btn=>btn.addEventListener('click',()=>btn.closest('.drawer-backdrop')?.classList.remove('open')));
  $$('[data-edit-json]').forEach(btn=>btn.addEventListener('click',()=>{ const target=$(btn.dataset.target); if(!target) return; const data=JSON.parse(btn.dataset.editJson); Object.keys(data).forEach(k=>{ const field=target.querySelector('[name="'+k+'"]'); if(field) field.value=data[k] ?? ''; }); target.querySelector('[name="action"]').value='update'; target.closest('.drawer-backdrop')?.classList.add('open'); }));
  $$('[data-confirm]').forEach(form=>form.addEventListener('submit',e=>{ if(!confirm(form.dataset.confirm||'Are you sure?')) e.preventDefault(); }));
})();
