   const toggle = document.getElementById('toggleSidebar'); 
const sidebar = document.getElementById('sidebar'); 
const main = document.getElementById('mainContent'); 
if (toggle && sidebar && main) { toggle.addEventListener('click', () => { 
   if (window.innerWidth > 767) {
       sidebar.classList.toggle('hidden'); 
       main.classList.toggle('full'); } 
    else { sidebar.classList.toggle('active'); } }); }