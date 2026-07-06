<style>
*,::before,::after{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
body{margin:0;background:#F8F6F2;color:#2B2B2B;-webkit-font-smoothing:antialiased;font-family:Inter,system-ui,-apple-system,sans-serif;line-height:1.5}
@media(max-width:767px){body{padding-bottom:{{ request()->routeIs('products.show') ? '9rem' : '6rem' }}}}
@media(min-width:768px){body{padding-bottom:0}}
img,picture,video{display:block;max-width:100%}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.font-display{font-family:"Playfair Display",Georgia,serif}
header{position:sticky;top:0;z-index:50;background:rgba(248,246,242,.9);backdrop-filter:blur(12px);border-bottom:1px solid rgba(43,43,43,.05)}
header>div{max-width:80rem;margin:0 auto;padding:0 1.25rem;height:4rem;display:flex;align-items:center;justify-content:space-between;position:relative}
.bottom-nav{position:fixed;bottom:1rem;left:50%;transform:translateX(-50%);z-index:50;background:#fff;border-radius:9999px;box-shadow:0 4px 24px rgba(15,15,15,.12);padding:.375rem .375rem;display:flex;align-items:center;gap:.125rem}
@media(min-width:768px){.bottom-nav{display:none}}
.bottom-nav-item{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;width:3.5rem;height:3rem;border-radius:9999px;color:rgba(43,43,43,.65)}
.bottom-nav-item.active{background:#0F0F0F;color:#fff}
.bottom-nav-label{font-size:9px;letter-spacing:.025em;margin-top:.125rem;line-height:1;color:rgba(43,43,43,.75)}
.bottom-nav-item.active .bottom-nav-label{color:#fff}
.hero-full{position:relative;width:100%;min-height:calc(100svh - 4rem);display:grid;overflow:hidden}
@media(min-width:768px){.hero-full{grid-template-columns:minmax(0,1fr) minmax(0,1.3fr)}}
.hero-full-copy{position:relative;z-index:10;display:flex;flex-direction:column;justify-content:center;padding:3rem 1.5rem;background:linear-gradient(180deg,#F8F6F2 0%,#EDE6DA 100%)}
@media(min-width:640px){.hero-full-copy{padding-left:2.5rem;padding-right:2.5rem}}
@media(min-width:768px){.hero-full-copy{padding:4rem 5rem;background:radial-gradient(ellipse 120% 100% at 0% 50%,#F8F6F2 0%,#EDE6DA 55%,#E5DDD0 100%);order:1}}
.hero-full-media{position:relative;min-height:45svh}
@media(min-width:640px){.hero-full-media{min-height:50svh}}
@media(min-width:768px){.hero-full-media{min-height:0;height:100%;order:2}}
.hero-full-media img,.hero-full-media picture img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center}
.hero-collage{position:absolute;inset:0;display:grid;grid-template-columns:repeat(2,1fr);gap:.25rem;padding:.5rem}
.hero-collage img{position:relative;width:100%;height:100%;object-fit:cover;border-radius:1rem}
.order-1{order:1}.order-2{order:2}
@media(min-width:768px){.md\:order-1{order:1}.md\:order-2{order:2}}
.trust-marquee{background:#0F0F0F;color:rgba(255,255,255,.8);padding:.75rem 0}
.btn-primary{display:inline-block;background:#0F0F0F;color:#fff;font-weight:500;padding:.875rem 2rem;border-radius:9999px;text-decoration:none}
.catalog-hero{background:#0F0F0F;color:#fff;padding:2.5rem 1.25rem}
@media(min-width:768px){.catalog-hero{padding:4rem 1.25rem}}
</style>
