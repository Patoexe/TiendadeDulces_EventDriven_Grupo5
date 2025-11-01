// Reveal elements on scroll
(function(){
  const els = Array.from(document.querySelectorAll('.reveal'));
  if (els.length === 0) return;
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('visible'); io.unobserve(e.target); } });
  }, {threshold: .16});
  els.forEach(el=>io.observe(el));
})();

// Smooth scroll for anchors
document.addEventListener('click', (e)=>{
  const a = e.target.closest('a[href^="#"]');
  if(!a) return;
  const el = document.querySelector(a.getAttribute('href'));
  if(el){ e.preventDefault(); el.scrollIntoView({behavior:'smooth', block:'start'}); }
});
