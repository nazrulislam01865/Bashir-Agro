const slides=[...document.querySelectorAll('.hero-slide')];
let slideIndex=0;
let sliderTimer;
function showSlide(index){
  slideIndex=(index+slides.length)%slides.length;
  slides.forEach((slide,i)=>slide.classList.toggle('active',i===slideIndex));
}
function resetSliderTimer(){
  clearInterval(sliderTimer);
  sliderTimer=setInterval(()=>showSlide(slideIndex+1),5200);
}
document.querySelector('.slider-prev')?.addEventListener('click',()=>{showSlide(slideIndex-1);resetSliderTimer();});
document.querySelector('.slider-next')?.addEventListener('click',()=>{showSlide(slideIndex+1);resetSliderTimer();});
if(slides.length > 1) resetSliderTimer();

const header=document.getElementById('header');
const menuBtn=document.getElementById('menuBtn');
const navLinks=document.getElementById('navLinks');
window.addEventListener('scroll',()=>header.classList.toggle('scrolled',window.scrollY>40));
menuBtn.addEventListener('click',()=>navLinks.classList.toggle('open'));
document.querySelectorAll('.nav-links a').forEach(a=>a.addEventListener('click',()=>navLinks.classList.remove('open')));

const observer=new IntersectionObserver(entries=>entries.forEach(e=>{
  if(e.isIntersecting) e.target.classList.add('visible');
}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));

let counted=false;
const stats=document.querySelector('.stats');
const countObserver=new IntersectionObserver(entries=>{
  if(entries[0].isIntersecting && !counted){
    counted=true;
    document.querySelectorAll('[data-count]').forEach(el=>{
      const target=Number(el.dataset.count); let n=0; const step=Math.max(1,Math.ceil(target/45));
      const t=setInterval(()=>{n+=step;if(n>=target){n=target;clearInterval(t)}el.textContent=n+(el.dataset.suffix || '');},28);
    });
  }
},{threshold:.35});
if(stats) countObserver.observe(stats);

const lightbox=document.getElementById('lightbox');
document.querySelectorAll('.gitem img').forEach(img=>img.addEventListener('click',()=>{
  lightbox.querySelector('img').src=img.src; lightbox.classList.add('open');
}));
lightbox.addEventListener('click',e=>{if(e.target===lightbox||e.target.tagName==='BUTTON')lightbox.classList.remove('open')});

document.getElementById('year').textContent=new Date().getFullYear();
