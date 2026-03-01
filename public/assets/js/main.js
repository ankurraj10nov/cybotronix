document.addEventListener('DOMContentLoaded',function(){
  const navLinks=document.querySelectorAll('.nav-link');
  const path=location.pathname.replace(/\/$/,'');
  navLinks.forEach(l=>{
    const href=new URL(l.href);
    if(href.pathname.replace(/\/$/,'')===path){ l.classList.add('active'); }
  });
});
