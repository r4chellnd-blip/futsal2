const r=document.documentElement,d=document.getElementById('dm'),t=document.getElementById('tg');
if(!r.dataset.bsTheme||r.dataset.bsTheme==='light')r.dataset.bsTheme='dark';
d&&d.addEventListener('click',()=>{const n=r.dataset.bsTheme=='dark'?'light':'dark';r.dataset.bsTheme=n;localStorage.setItem('theme',n);d.innerHTML=n=='dark'?'<i class="fa-solid fa-sun"></i>':'<i class="fa-solid fa-moon"></i>'});
t&&t.addEventListener('click',()=>document.getElementById('sb').classList.toggle('show'));
const pn=document.getElementById('publicNavToggle'),pl=document.getElementById('publicNavLinks');
pn&&pn.addEventListener('click',()=>pl.classList.toggle('show'));     
  