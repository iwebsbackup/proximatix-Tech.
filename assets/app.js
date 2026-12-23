(function(){
  const menuBtn=document.querySelector('.menu-btn');
  const nav=document.querySelector('.nav-links');
  if(!menuBtn||!nav)return;
  menuBtn.addEventListener('click',function(){nav.classList.toggle('mobile-open');});
  document.querySelectorAll('.has-menu > a').forEach(function(link){
    link.addEventListener('click',function(e){
      if(window.innerWidth<=1000){
        e.preventDefault();
        link.parentElement.classList.toggle('open');
      }
    });
  });
  document.addEventListener('click',function(e){
    if(window.innerWidth<=1000 && !nav.contains(e.target) && !menuBtn.contains(e.target)) nav.classList.remove('mobile-open');
  });
  window.addEventListener('resize',function(){
    if(window.innerWidth>1000){
      nav.classList.remove('mobile-open');
      document.querySelectorAll('.has-menu').forEach(function(x){x.classList.remove('open');});
    }
  });
})();
