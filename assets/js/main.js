document.addEventListener('DOMContentLoaded',function(){
  const navLinks=document.querySelectorAll('.nav-link');
  const path=location.pathname.replace(/\/$/,'');
  navLinks.forEach(l=>{
    const href=new URL(l.href);
    if(href.pathname.replace(/\/$/,'')===path){ l.classList.add('active'); }
  });
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(!prefersReduced){
    const parallaxEls = document.querySelectorAll('.parallax-slow');
    let ticking=false;
    function onScroll(){
      if(!ticking){
        requestAnimationFrame(()=>{
          const offset = window.scrollY * 0.06;
          parallaxEls.forEach(el=>{
            el.style.transform = 'translateY(' + (-offset) + 'px)';
          });
          ticking=false;
        });
        ticking=true;
      }
    }
    window.addEventListener('scroll', onScroll, { passive:true });
    onScroll();
  }
  const modalEl = document.getElementById('galleryModal');
  const modalImg = document.getElementById('galleryModalImg');
  let galleryModal = null;
  if (modalEl && window.bootstrap) {
    galleryModal = new bootstrap.Modal(modalEl);
  }
  document.querySelectorAll('.gallery-item').forEach(item=>{
    item.addEventListener('click', function(e){
      e.preventDefault();
      const src = this.dataset.img || this.querySelector('img')?.src;
      if (src && modalImg && galleryModal) {
        modalImg.src = src;
        galleryModal.show();
      }
    });
  });
  document.querySelectorAll('img[data-fallback]').forEach(img=>{
    img.addEventListener('error', function(){
      const fb = this.getAttribute('data-fallback');
      if(fb && this.src !== fb){
        this.src = fb;
      }
    }, { once:true });
  });
});
