import './bootstrap';
document.addEventListener('DOMContentLoaded',()=>{const t=document.querySelector('[data-nav-toggle]'),n=document.querySelector('[data-nav]');if(t&&n)t.addEventListener('click',()=>n.classList.toggle('open'));});
