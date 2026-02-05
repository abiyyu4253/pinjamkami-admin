
(function(){
  try{
    // Patch treeview clicking (avoid "muter" reload loops / dead '#' links)
    if (window.jQuery) {
      var $ = window.jQuery;
      $(document).off('click','.nav-sidebar a'); $(document).off('click','.nav-link');
      $('[data-widget="treeview"]').Treeview && $('[data-widget="treeview"]').Treeview('init');
      $('.nav-sidebar').on('click','a.nav-link',function(e){
        var href=(this.getAttribute('href')||'').trim();
        if(!href || href==='#' || href.toLowerCase().startsWith('javascript:')) return;
        e.preventDefault(); window.location.href=href;
      });
    }

    // UI preferences (shared across pages)
    var PREF_KEY='uiPrefs';
    var prefs={}; try{ prefs=JSON.parse(localStorage.getItem(PREF_KEY)||'{}'); }catch(e){ prefs={}; }
    function save(){ localStorage.setItem(PREF_KEY, JSON.stringify(prefs)); }
    function setSidebarColor(name){
      var gradients={ black:'linear-gradient(180deg,#2b2f33 0%, #212427 100%)', blue:'linear-gradient(180deg,#23324a 0%, #1a2230 100%)', green:'linear-gradient(180deg,#214033 0%, #162b24 100%)', yellow:'linear-gradient(180deg,#403a21 0%, #2b2716 100%)', red:'linear-gradient(180deg,#402121 0%, #2b1616 100%)' };
      document.documentElement.style.setProperty('--sidebar-bg', gradients[name]||gradients.black);
      prefs.sidebarColor=name; save();
    }
    function setSidebarType(type){
      document.body.classList.remove('sidebar-type-dark','sidebar-type-transparent','sidebar-type-white');
      document.body.classList.add('sidebar-type-'+(type||'dark'));
      var qs=document.querySelectorAll('#typeRow [data-type]'); 
      if(qs) qs.forEach(function(b){ b.classList.toggle('active', b.getAttribute('data-type')===type); });
      prefs.sidebarType=type; save();
    }
    function applyPrefs(p){
      var navFixed=document.getElementById('swNavFixed');
      var mini=document.getElementById('swMini');
      var dark=document.getElementById('swDark');
      if(navFixed){ navFixed.checked=!!p.navFixed; document.body.classList.toggle('layout-navbar-fixed',!!p.navFixed); }
      if(mini){ mini.checked=!!p.sidebarMini; document.body.classList.toggle('sidebar-collapse',!!p.sidebarMini); }
      if(dark){ dark.checked=!!p.dark; document.body.classList.toggle('dark-mode',!!p.dark); }
      setSidebarType(p.sidebarType||'dark'); setSidebarColor(p.sidebarColor||'black');
    }
    // Wire controls if exist
    var colorRow=document.getElementById('colorRow');
    if(colorRow){ colorRow.querySelectorAll('[data-color]').forEach(function(b){ b.addEventListener('click', function(){ setSidebarColor(b.getAttribute('data-color')); }); }); }
    var typeRow=document.getElementById('typeRow');
    if(typeRow){ typeRow.querySelectorAll('[data-type]').forEach(function(b){ b.addEventListener('click', function(){ setSidebarType(b.getAttribute('data-type')); }); }); }
    var swNF=document.getElementById('swNavFixed'); if(swNF) swNF.addEventListener('change',function(e){ prefs.navFixed=e.target.checked; save(); applyPrefs(prefs); });
    var swMini=document.getElementById('swMini'); if(swMini) swMini.addEventListener('change',function(e){ prefs.sidebarMini=e.target.checked; save(); applyPrefs(prefs); });
    var swDark=document.getElementById('swDark'); if(swDark) swDark.addEventListener('change',function(e){ prefs.dark=e.target.checked; save(); applyPrefs(prefs); });
    applyPrefs(prefs);

    // Logout sweet modal if present
    var logoutModal=document.getElementById('logoutModalSweet');
    var btnLogout=document.getElementById('btnLogout');
    var doLogout=document.getElementById('doLogout');
    function closeLogout(){ if(logoutModal){ logoutModal.classList.remove('open'); document.body.classList.remove('modal-open'); } }
    if(btnLogout && logoutModal){
      btnLogout.addEventListener('click', function(e){ e.preventDefault(); logoutModal.classList.add('open'); document.body.classList.add('modal-open'); });
    }
    if(doLogout){
      doLogout.addEventListener('click', function(){ window.location.replace('login_multipage.php?act=logout'); });
    }
    if(logoutModal){
      logoutModal.addEventListener('click', function(e){ if(e.target===logoutModal){ closeLogout(); } });
      document.querySelectorAll('[data-close-logout]').forEach(function(b){ b.addEventListener('click', closeLogout); });
      document.addEventListener('keydown', function(e){ if(e.key==='Escape' && logoutModal.classList.contains('open')) closeLogout(); });
    }

    // Navbar icon modals if present
    var bn=document.getElementById('btnNotif'); if(bn) bn.addEventListener('click', function(e){ e.preventDefault(); $('#notifModal').modal('show'); });
    var bm=document.getElementById('btnMsg');   if(bm) bm.addEventListener('click', function(e){ e.preventDefault(); $('#msgModal').modal('show'); });
    var bd=document.getElementById('btnDown');  if(bd) bd.addEventListener('click', function(e){ e.preventDefault(); $('#dlModal').modal('show');  });
  }catch(err){ /* swallow to keep pages running */ }
})();
