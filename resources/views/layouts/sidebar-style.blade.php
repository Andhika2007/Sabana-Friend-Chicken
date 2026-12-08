<style>
/* Shared Sabana navigation — matches dashboard */
:root{--red:#D35A5A;--red-dark:#B34545;--cream:#FDF8F5;--ink:#333333;--muted:#8F8790;--line:#F0E8E4}
body{background:var(--cream);font-family:Poppins,sans-serif;color:var(--ink);font-size:.88rem}
a{text-decoration:none}
.sidebar{width:255px;position:fixed;top:0;bottom:0;left:0;background:white;border-right:1px solid var(--line);z-index:1020;display:flex;flex-direction:column;padding:26px 16px;overflow-y:auto}
.brand{font-size:1.65rem;font-weight:800;letter-spacing:-1px;color:var(--red)}.brand span{color:var(--ink)}
.sidebar-label{font-size:.67rem;text-transform:uppercase;letter-spacing:1.6px;color:#A9A2A2;font-weight:700;padding:0 14px;margin:24px 0 10px}
.side-link{color:#746D6D;border-radius:12px;display:flex;align-items:center;gap:12px;padding:12px 14px;font-weight:600;margin-bottom:4px;transition:.2s}
.side-link i{font-size:1.15rem}.side-link.active,.side-link:hover{background:#FFF0F0;color:var(--red-dark)}
.sidebar-bottom{margin-top:auto;border-top:1px solid var(--line);padding-top:14px}
.logout-button{border:0;background:transparent;width:100%;text-align:left;cursor:pointer}
.main-area{margin-left:255px;min-height:100vh;padding:25px 32px 42px}
.avatar{width:42px;height:42px;flex-shrink:0;background:#FFE5E5;border-radius:14px;display:grid;place-items:center;color:var(--red-dark);font-weight:800}
.muted{color:var(--muted)}.tiny{font-size:.72rem}
.mobile-header{display:none}.offcanvas{--bs-offcanvas-width:255px}.offcanvas .side-link{font-size:.9rem}
@media(max-width:991px){.sidebar{display:none}.main-area{margin:0;padding:15px 14px 32px}.mobile-header{display:flex}}
</style>
