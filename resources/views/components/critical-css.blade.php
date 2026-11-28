<style>
*,::before,::after{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
body{margin:0;background:#FFFFFF;color:#1c1c1c;-webkit-font-smoothing:antialiased;font-family:Nunito,system-ui,-apple-system,sans-serif;letter-spacing:.06em;line-height:1.5}
@media(max-width:767px){body{padding-bottom:{{ request()->routeIs('products.show') ? '9rem' : '6rem' }}}}
@media(min-width:768px){body{padding-bottom:0}}
img,picture,video{display:block;max-width:100%}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.font-display,.logo-wordmark,h1,h2,h3{font-family:"Instrument Sans",system-ui,-apple-system,sans-serif}
header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.96);backdrop-filter:blur(12px);border-bottom:1px solid #dddddd}
header>div:first-child{max-width:80rem;margin:0 auto;padding:0 1.25rem;height:4.5rem;display:flex;align-items:center;justify-content:space-between;gap:.75rem;position:relative}
.header-search{display:none;flex:1;max-width:28rem;margin:0 1rem;overflow:hidden;border-radius:.5rem;border:1px solid #dddddd;background:#fff}
@media(min-width:768px){.header-search{display:flex}}
.header-search input{flex:1;min-width:0;border:0;background:transparent;padding:.5rem .75rem;font-size:.875rem;color:#1c1c1c}
.header-search button{flex-shrink:0;padding:0 .75rem;color:#7b7b7b;background:transparent;border:0;cursor:pointer}
.logo-wordmark{font-size:1.125rem;font-weight:400;letter-spacing:.18em;text-transform:uppercase;color:#1c1c1c;text-decoration:none}
.store-logo{display:inline-flex;align-items:center;line-height:0}
.store-logo img{display:block;height:2.25rem;width:auto}
.bottom-nav{position:fixed;bottom:1rem;left:50%;transform:translateX(-50%);z-index:50;background:#fff;border-radius:9999px;box-shadow:0 5px 30px rgba(0,0,0,.05);padding:.375rem .5rem;display:flex;align-items:center;gap:.125rem;border:1px solid #dddddd}
@media(min-width:768px){.bottom-nav{display:none}}
.bottom-nav-item{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;width:3.5rem;height:3rem;border-radius:9999px;color:#7b7b7b}
.bottom-nav-item.active{background:#1c1c1c;color:#fff}
.bottom-nav-label{font-family:"Instrument Sans",system-ui,sans-serif;font-size:9px;letter-spacing:.18em;text-transform:uppercase;margin-top:.125rem;line-height:1;color:#7b7b7b}
.bottom-nav-item.active .bottom-nav-label{color:#fff}
.hero-full{position:relative;width:100%;min-height:min(78svh,720px);display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden;background:#efefef}
.hero-full-copy{position:relative;z-index:10;padding:6rem 1.5rem 3rem;color:#fff;max-width:48rem}
@media(min-width:640px){.hero-full-copy{padding-left:2.5rem;padding-right:2.5rem}}
@media(min-width:1024px){.hero-full-copy{padding-left:4rem;padding-bottom:4rem}}
.hero-full-media{position:absolute;inset:0}
.hero-full-media img,.hero-full-media picture img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center}
.btn-primary{display:inline-flex;align-items:center;justify-content:center;background:#1c1c1c;color:#fff;font-family:"Instrument Sans",system-ui,sans-serif;font-size:.75rem;letter-spacing:.18em;text-transform:uppercase;padding:.875rem 2rem;border-radius:.5rem;text-decoration:none}
.catalog-hero{background:#1c1c1c;color:#fff;padding:2.5rem 1.25rem}
@media(min-width:768px){.catalog-hero{padding:3.5rem 1.25rem}}
.btn-icon-circle{width:2.5rem;height:2.5rem;border-radius:9999px;background:#fff;border:1px solid #dddddd;display:inline-flex;align-items:center;justify-content:center;color:#1c1c1c}
</style>
