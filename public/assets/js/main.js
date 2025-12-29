(function(){
  const carousels = document.querySelectorAll('[data-carousel]');
  carousels.forEach(c => {
    const slides = c.querySelector('.slides');
    const prev = c.querySelector('[data-prev]');
    const next = c.querySelector('[data-next]');
    let index = 0;
    function update(){ slides.style.transform = `translateX(-${index*100}%)`; }
    prev.addEventListener('click', ()=>{ index = (index+2)%3; update(); });
    next.addEventListener('click', ()=>{ index = (index+1)%3; update(); });
    setInterval(()=>{ index = (index+1)%3; update(); }, 5000);
  });
})();