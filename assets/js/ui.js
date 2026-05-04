// Small UI utilities: toasts, modal, simple spinner
(function(){
  function ensureToastWrap(){
    let wrap = document.querySelector('.toast-wrap');
    if(!wrap){
      wrap = document.createElement('div');
      wrap.className = 'toast-wrap';
      document.body.appendChild(wrap);
    }
    return wrap;
  }

  window.showToast = function(message, opts={type:'info',duration:3600}){
    const wrap = ensureToastWrap();
    const t = document.createElement('div');
    t.className = 'toast';
    t.innerHTML = `<div style="font-weight:700">${opts.type==='error'? '⚠️': (opts.type==='success'? '✅':'')}</div><div style="margin-left:6px">${message}</div>`;
    wrap.appendChild(t);
    setTimeout(()=>{t.style.opacity=0;t.style.transform='translateY(8px)';setTimeout(()=>t.remove(),300)}, opts.duration||3000);
  };

  // simple modal
  window.showModal = function(html){
    const backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop';
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = html + '<div style="text-align:right;margin-top:12px"><button class="btn btn-primary" onclick="(this.closest(\'.modal-backdrop\')).remove();">Close</button></div>';
    backdrop.appendChild(modal);
    document.body.appendChild(backdrop);
  };

  // spinner helper
  window.createSpinner = function(){
    const s = document.createElement('span');
    s.className = 'skeleton';
    s.style.width='32px';s.style.height='12px';s.style.borderRadius='6px';
    return s;
  };
})();
