<!-- filtur.html -->
<style>
  .si-wrap{font-family:system-ui,-apple-system,Segoe UI,Roboto,Inter,Arial,sans-serif;color:#1f2937}
  .si-muted{color:#6b7280}
  .si-group{margin:14px 0 18px}
  .si-title{font-weight:800;font-size:18px;margin:0 0 10px}
  .si-row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
  .si-color{width:32px;height:32px;border-radius:999px;border:0;cursor:pointer;box-shadow:0 1px 0 rgba(0,0,0,.06)}
  .si-color[data-color="#e91e63"]{background:#e91e63}
  .si-color[data-color="#111827"]{background:#111827}
  .si-color[data-color="#2563eb"]{background:#2563eb}
  .si-color[data-color="#16a34a"]{background:#16a34a}
  .si-color[data-color="#f59e0b"]{background:#f59e0b}
  .si-color[data-color="#ef4444"]{background:#ef4444}
  .si-type{padding:10px 14px;border-radius:10px;border:1px solid #e6eef7;background:#fff;font-weight:800;cursor:pointer}
  .si-type.active{background:#213244;color:#fff;border-color:#213244}
  .si-switch{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #eef2f7}
  .si-switch label{font-weight:800}
  .toggle{appearance:none;width:44px;height:24px;border-radius:999px;background:#cbd5e1;position:relative;outline:none;cursor:pointer;transition:background .2s}
  .toggle:after{content:"";position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;transition:left .2s}
  .toggle:checked{background:#213244}
  .toggle:checked:after{left:23px}
  .si-center{text-align:center}
  .si-small{color:#94a3b8;font-weight:700}
  .si-actions{display:flex;gap:10px;justify-content:center;margin-top:10px}
  .si-btn{display:inline-block;padding:10px 14px;border-radius:10px;background:#213244;color:#fff;text-decoration:none;font-weight:800}
</style>

<div class="si-wrap">
  <p class="si-muted">Sesuaikan tampilan aplikasi anda.</p>

  <div class="si-group">
    <h3 class="si-title">Warna Sidebar</h3>
    <div class="si-row">
      <button class="si-color" data-color="#e91e63" title="Pink"></button>
      <button class="si-color" data-color="#111827" title="Black"></button>
      <button class="si-color" data-color="#2563eb" title="Blue"></button>
      <button class="si-color" data-color="#16a34a" title="Green"></button>
      <button class="si-color" data-color="#f59e0b" title="Orange"></button>
      <button class="si-color" data-color="#ef4444" title="Red"></button>
    </div>
  </div>

  <div class="si-group">
    <h3 class="si-title">Tipe Sidebar</h3>
    <div class="si-row">
      <button class="si-type" data-type="dark">DARK</button>
      <button class="si-type" data-type="transparent">TRANSPARENT</button>
      <button class="si-type" data-type="white">WHITE</button>
    </div>
  </div>

  <div class="si-group">
    <div class="si-switch">
      <label>Navbar Fixed</label>
      <input class="toggle si-toggle" data-toggle="navbarFixed" type="checkbox">
    </div>
    <div class="si-switch">
      <label>Sidebar Mini</label>
      <input class="toggle si-toggle" data-toggle="sidebarMini" type="checkbox">
    </div>
    <div class="si-switch">
      <label>Mode Malam</label>
      <input class="toggle si-toggle" data-toggle="darkMode" type="checkbox">
    </div>
  </div>

  <div class="si-group si-center">
    <div class="si-small">Have a nice day</div>
    <div class="si-actions">
      <a class="si-btn" href="#">DEMO APP</a>
      <a class="si-btn" href="#">FACEBOOK</a>
    </div>
  </div>
</div>
