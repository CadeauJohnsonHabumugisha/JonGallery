(function(){
  function applyTheme(t){
    if(t==='dark') document.documentElement.classList.add('dark'), document.body.classList.add('dark');
    else document.documentElement.classList.remove('dark'), document.body.classList.remove('dark');
    try{ localStorage.setItem('jongellery_theme', t); }catch(e){}
  }
  var btn = document.getElementById('theme-toggle');
  if(btn){
    btn.addEventListener('click', function(){
      var cur = localStorage.getItem('jongellery_theme') || 'light';
      var next = cur==='light' ? 'dark' : 'light';
      applyTheme(next);
      btn.textContent = next==='dark' ? 'Light' : 'Dark';
    });
  }
  var pref = localStorage.getItem('jongellery_theme') || 'light';
  applyTheme(pref);
  if(btn) btn.textContent = pref==='dark' ? 'Light' : 'Dark';
})();
