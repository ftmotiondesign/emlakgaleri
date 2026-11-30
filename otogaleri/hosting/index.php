<?php require __DIR__."/bootstrap.php"; $firma=business(); $allListings=listings(true); $quickListings=array_values(array_filter($allListings,fn($p)=>!empty($p["quick"])&&!empty($p["link"]))); $ilanlar=array_values(array_filter($allListings,fn($p)=>empty($p["quick"])||(!empty($p["resim"])&&!empty($p["featured"])))); ?>
<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#ffffff"><meta name="description" content="<?= h($firma["ad"]) ?> - öne çıkan gayrimenkuller, güncel ilan platformları ve kolay iletişim."><title><?= h($firma["ad"]) ?> | Otomotiv Alım & Satım</title><link rel="preconnect" href="https://images.unsplash.com"><style>
:root{--ink:#19242c;--muted:#687780;--orange:#c62d39;--light:#f6f8f8;--line:#e9eeef;--green:#20bb68;--shadow:0 15px 45px rgba(24,42,51,.075)}*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:95px}body{margin:0;background:#fff;color:var(--ink);font:15px/1.6 system-ui,-apple-system,'Segoe UI',sans-serif}a{text-decoration:none;color:inherit}button{font:inherit;cursor:pointer}.wrap{width:min(1120px,calc(100% - 38px));margin:auto}.top{height:75px;display:flex;align-items:center;justify-content:space-between}.brand{font-weight:850;font-size:22px;letter-spacing:-.8px}.brand span{color:var(--orange)}.brand small{display:block;font-weight:500;color:var(--muted);letter-spacing:1.6px;font-size:9px;line-height:1.2}.desktopnav{display:flex;gap:27px;align-items:center;font-size:13px;font-weight:650}.desktopnav a:hover{color:var(--orange)}.outline{border:1px solid var(--line);border-radius:99px;padding:9px 16px}.eyebrow{font-size:11px;font-weight:850;color:var(--orange);letter-spacing:2px;text-transform:uppercase}.intro{display:flex;justify-content:space-between;gap:15px;align-items:end;padding:36px 0 20px}.intro h1{font-size:clamp(30px,4vw,49px);letter-spacing:-1.9px;line-height:1.1;margin:8px 0}.intro p{margin:0;color:var(--muted);max-width:440px}.hero{border:1px solid var(--line);border-radius:24px;overflow:hidden;box-shadow:var(--shadow);background:#fff}.photo{height:clamp(250px,43vw,490px);position:relative;background:#e5e9e9}.photo img{width:100%;height:100%;object-fit:cover;display:block}.photo:after{content:"";position:absolute;inset:65% 0 0;background:linear-gradient(transparent,rgba(0,0,0,.28));pointer-events:none}.photo .tag{position:absolute;left:21px;top:20px;background:#fff;border-radius:100px;padding:7px 15px;font-size:12px;font-weight:750;z-index:1}.photo .arrows{position:absolute;bottom:20px;right:20px;display:flex;gap:8px;z-index:1}.circle{width:41px;height:41px;border:0;border-radius:50%;background:#fff;color:var(--ink);font-size:23px;box-shadow:0 3px 15px #0002}.circle:hover{background:var(--orange);color:white}.property{padding:23px 26px 25px;display:flex;justify-content:space-between;align-items:center;gap:18px}.property h2{font-size:clamp(20px,2.5vw,28px);letter-spacing:-.6px;margin:0 0 8px}.facts{display:flex;flex-wrap:wrap;gap:9px}.fact{background:#f3f6f6;color:#51616a;border-radius:8px;padding:5px 10px;font-size:12px;font-weight:650}.price{font-size:clamp(20px,2.5vw,28px);font-weight:850;white-space:nowrap;letter-spacing:-.6px}.cta{background:var(--ink);color:white;border:0;border-radius:12px;padding:12px 17px;font-weight:750;display:inline-flex;align-items:center;justify-content:center;gap:8px}.cta:hover{background:var(--orange)}.right{text-align:right}.dots{display:flex;justify-content:center;gap:7px;padding:15px}.dot{width:7px;height:7px;border-radius:50%;border:0;background:#d8dfdf;padding:0}.dot.active{background:var(--orange);width:25px;border-radius:10px}.section{padding:65px 0 10px}.sectionhead{text-align:center;margin-bottom:27px}.sectionhead h2{font-size:clamp(25px,3vw,34px);letter-spacing:-1px;margin:5px 0 7px}.sectionhead p{color:var(--muted);margin:0}.platforms{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}.platform{border:1px solid var(--line);border-radius:19px;padding:26px 18px;min-height:156px;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:15px;box-shadow:0 7px 30px #142b3210;transition:transform .2s,box-shadow .2s}.platform:hover{transform:translateY(-4px);box-shadow:var(--shadow)}.platform .wordmark{font-size:clamp(20px,2.5vw,29px);font-weight:900;letter-spacing:-1.2px}.platform .wordmark.sah{color:#282828}.platform .wordmark.sah b{background:#ffe600;border-radius:6px;padding:3px 5px}.platform .wordmark.hep{color:#f26a22}.platform .wordmark.jet{color:#df3060}.platform .sub{font-size:12px;color:var(--muted);font-weight:650}.help{background:var(--light);border-radius:26px;padding:38px 26px;margin-top:65px}.help .sectionhead{margin-bottom:24px}.choicegrid{display:grid;grid-template-columns:1fr 1fr;gap:17px}.choice{display:flex;align-items:center;gap:17px;background:#fff;border:1px solid var(--line);border-radius:18px;padding:14px;text-align:left;transition:transform .2s}.choice:hover{transform:translateY(-3px)}.choice img{width:126px;height:112px;object-fit:cover;border-radius:12px}.choice strong{display:block;font-size:19px;line-height:1.2}.choice small{display:block;color:var(--muted);margin:7px 0}.choice em{font-style:normal;font-weight:750;color:#159e57;font-size:12px}.aboutgrid{display:grid;grid-template-columns:1.2fr .8fr;gap:35px;align-items:center}.aboutgrid h2{font-size:clamp(25px,3vw,35px);line-height:1.2;letter-spacing:-1px}.aboutgrid p{color:var(--muted)}.aboutimg{width:100%;height:260px;object-fit:cover;border-radius:20px}.contact{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:95px}.contactcard{border:1px solid var(--line);border-radius:18px;padding:24px;background:#fff}.contactcard h3{margin:0 0 12px}.contactcard p{color:var(--muted);margin:7px 0}.links{display:flex;flex-wrap:wrap;gap:9px;margin-top:17px}.smallbtn{border:1px solid var(--line);border-radius:10px;padding:10px 14px;font-weight:700;font-size:13px}.smallbtn:hover{border-color:var(--orange)}footer{border-top:1px solid var(--line);padding:23px 0 105px;color:var(--muted);font-size:12px}footer .wrap{display:flex;justify-content:space-between;gap:10px}.bottomnav{position:fixed;bottom:0;left:0;right:0;z-index:20;display:none;justify-content:space-around;align-items:center;background:#fff;border-top:1px solid var(--line);padding:8px 7px calc(8px + env(safe-area-inset-bottom));box-shadow:0 -5px 25px #17252e13}.navitem{display:flex;flex-direction:column;align-items:center;gap:2px;min-width:55px;font-size:10px;font-weight:750;color:#607079}.navitem svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}.navitem.wa{position:relative;top:-12px;color:#159e57}.navitem.wa .waicon{width:57px;height:57px;background:var(--green);border:5px solid white;border-radius:50%;display:grid;place-items:center;box-shadow:0 4px 14px #20bb6860}.navitem.wa svg{stroke:white;width:27px;height:27px}.toast{position:fixed;left:50%;bottom:100px;transform:translateX(-50%);background:#1b2930;color:white;border-radius:12px;padding:12px 17px;z-index:40;font-size:13px;display:none;max-width:90vw;text-align:center}@media(max-width:720px){.desktopnav{display:none}.top{height:64px}.intro{padding:23px 0 17px}.intro p{font-size:13px}.hero{border-radius:18px}.photo{height:260px}.property{padding:18px;display:block}.property h2{font-size:21px}.right{text-align:left;margin-top:15px;display:flex;align-items:center;justify-content:space-between;gap:10px}.price{font-size:21px}.cta{padding:10px 13px;font-size:12px}.platforms{grid-template-columns:1fr;gap:10px}.platform{min-height:91px;flex-direction:row;justify-content:space-between;padding:18px 20px}.platform .wordmark{font-size:25px}.section{padding-top:45px}.help{margin-top:48px;padding:29px 17px;border-radius:20px}.choicegrid{grid-template-columns:1fr}.choice img{width:106px;height:95px}.aboutgrid,.contact{grid-template-columns:1fr}.aboutimg{height:190px}.bottomnav{display:flex}.contact{margin-bottom:30px}footer{padding-bottom:108px}}@media(max-width:370px){.navitem{min-width:48px;font-size:9px}.platform .wordmark{font-size:21px}.price{font-size:18px}}

/* Compact mobile first fold + app-style popup sheets */
.popup-close{display:none}.popup-backdrop{display:none}
@media(max-width:720px){
 html{scroll-padding-top:12px}
 .wrap{width:calc(100% - 32px)}
 .top{height:60px}.brand{font-size:20px}.brand small{font-size:8px;letter-spacing:1.2px}
 .intro{padding:10px 0 12px;display:block}.intro .eyebrow{font-size:9px;letter-spacing:1.35px}
 .intro h1{font-size:25px;letter-spacing:-.7px;line-height:1.15;margin:5px 0 0}.intro p{display:none}
 .hero{border-radius:17px}.photo{height:clamp(205px,57vw,300px)}
 .photo .tag{top:12px;left:12px;padding:5px 11px;font-size:11px}
 .photo .arrows{right:11px;bottom:11px}.circle{width:34px;height:34px;font-size:20px}
 .property{padding:13px 15px}.property h2{font-size:18px;margin-bottom:6px}
 .right{margin-top:9px}.price{font-size:19px}.fact{font-size:11px;padding:4px 7px}
 .dots{padding:10px}.section{padding-top:26px}.sectionhead{margin-bottom:17px}
 .sectionhead h2{font-size:24px}.sectionhead p{font-size:13px}
 .help{margin-top:28px;padding:22px 14px}.choice strong{font-size:16px}
 .popup-section{display:none!important;position:fixed!important;left:10px;right:10px;bottom:calc(76px + env(safe-area-inset-bottom));top:auto;z-index:31;max-height:min(75dvh,650px);overflow-y:auto;overscroll-behavior:contain;background:white;border-radius:22px;padding:24px 18px 20px!important;box-shadow:0 14px 65px #0004;margin:0!important}
 .popup-section.is-open{display:block!important}.popup-section.aboutgrid.is-open{display:block!important}
 .popup-section .aboutimg{display:none}.popup-section .sectionhead{margin-bottom:16px}
 .popup-section .contact{display:grid;grid-template-columns:1fr;gap:10px;margin:0}
 .popup-section .contactcard{padding:15px;border-radius:13px}.popup-section .contactcard h3{font-size:16px}
 .popup-section .contactcard p{font-size:13px}.popup-section .links{margin-top:10px}
 .popup-section .smallbtn{padding:9px 11px;font-size:12px}
 .popup-close{display:grid;place-items:center;position:absolute;right:14px;top:11px;border:0;border-radius:50%;width:32px;height:32px;background:#f1f3f4;font-size:24px;color:#34444c}
 .popup-backdrop.visible{display:block;position:fixed;inset:0;background:rgba(12,22,28,.42);z-index:29}
 body.popup-open{overflow:hidden}
 .bottomnav{z-index:35;padding:5px 7px calc(5px + env(safe-area-inset-bottom));box-shadow:0 -4px 20px #17252e12}
 .navitem.wa{top:-8px}.navitem.wa .waicon{width:52px;height:52px}
 footer{padding-bottom:100px}
}

.filterbar{display:flex;gap:8px;flex-wrap:wrap;margin:10px 0 15px}
.filterbtn{border:1px solid #e5eaea;background:#fff;border-radius:99px;padding:8px 15px;color:#50616b;font-weight:750;font-size:12px}
.filterbtn.selected{background:#19242c;color:#fff;border-color:#19242c}
.heroImgButton{border:0;padding:0;display:block;width:100%;height:100%;background:transparent;cursor:zoom-in}
.heroImgButton img{width:100%;height:100%;object-fit:cover}
.detail-backdrop{display:none;position:fixed;inset:0;background:#101b24b9;z-index:65;align-items:center;justify-content:center;padding:14px}
.detail-backdrop.open{display:flex}
.detail-panel{background:#fff;border-radius:22px;width:min(580px,100%);max-height:calc(100dvh - 28px);overflow-y:auto;position:relative;padding:16px}
.detail-panel h2{margin:9px 0;font-size:22px}
.detail-photo{width:100%;height:240px;object-fit:cover;border-radius:15px;cursor:zoom-in}
.detail-toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin:12px 0}
.detail-controls{display:flex;gap:8px}
.detail-controls button,.detail-close{border:1px solid #e2e7e8;background:#fff;border-radius:12px;padding:8px 13px}
.detail-close{font-size:20px}
.detail-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
.detail-actions a{padding:12px 15px;border-radius:12px;background:#1a2730;color:#fff;font-weight:750;font-size:13px}
.detail-actions a.green{background:#19aa5d}
.gallery-full{display:none;position:fixed;inset:0;z-index:80;background:#101519f5;align-items:center;justify-content:center;flex-direction:column;gap:15px;padding:18px}
.gallery-full.open{display:flex}
.gallery-full img{max-width:100%;max-height:77dvh;object-fit:contain;border-radius:8px}
.gallery-full button{background:#fff;border:0;border-radius:12px;padding:10px 16px;font-weight:750}
.admin-link{border:0;background:transparent;color:#7b8a92;text-decoration:underline;font-size:12px;cursor:pointer}
@media(max-width:720px){.detail-backdrop{align-items:flex-end;padding:0}.detail-panel{border-radius:22px 22px 0 0;width:100%;max-height:calc(100dvh - 72px - env(safe-area-inset-bottom));padding:15px 16px 22px;margin-bottom:calc(66px + env(safe-area-inset-bottom))}.detail-photo{height:205px}.filterbar{margin-top:4px}}

.menu-toggle{display:grid;place-items:center;width:42px;height:42px;border:1px solid var(--line);border-radius:13px;background:#fff;color:var(--ink);margin-left:15px;flex:none}
.menu-toggle svg{width:22px;height:22px;stroke:currentColor;stroke-width:2;fill:none;stroke-linecap:round}
.menu-overlay{position:fixed;inset:0;background:rgba(13,24,31,.48);z-index:95;opacity:0;visibility:hidden;transition:opacity .2s,visibility .2s}
.menu-overlay.open{opacity:1;visibility:visible}
.menu-drawer{position:absolute;right:0;top:0;bottom:0;width:min(390px,88vw);background:#fff;padding:24px 20px calc(28px + env(safe-area-inset-bottom));transform:translateX(105%);transition:transform .25s;overflow-y:auto;box-shadow:-12px 0 40px #0002}
.menu-overlay.open .menu-drawer{transform:translateX(0)}
.menu-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:22px}
.menu-head strong{font-size:19px;letter-spacing:-.6px}
.menu-head small{display:block;font-size:11px;color:var(--muted);font-weight:500}
.menu-close{width:38px;height:38px;border:1px solid var(--line);background:#fff;border-radius:12px;font-size:24px}
.menu-option{width:100%;border:1px solid #edf0f1;background:#fff;border-radius:14px;padding:15px 13px;margin:7px 0;display:flex;align-items:center;gap:13px;text-align:left;font-weight:750;color:#24333c}
.menu-option:hover{border-color:#c62d39;background:#fff9f4}
.menu-option .glyph{width:38px;height:38px;border-radius:11px;background:#f4f6f7;display:grid;place-items:center;font-size:19px}
.menu-option .arrow{margin-left:auto;color:#97a4aa}
.menu-hint{font-size:12px;color:var(--muted);margin:5px 2px 12px}
.menu-foot{font-size:11px;color:#829099;margin-top:20px}
@media(max-width:720px){.menu-toggle{margin-left:auto}}

/* Single-row property filters */
.filterbar{flex-wrap:nowrap!important;overflow-x:auto;scrollbar-width:none;-webkit-overflow-scrolling:touch;gap:6px!important;max-width:100%;padding:2px 0 8px}
.filterbar::-webkit-scrollbar{display:none}
.filterbtn{white-space:nowrap;flex:1 0 auto;padding:9px 12px!important}
/* Service request bottom sheet */
.request-overlay{position:fixed;inset:0;z-index:120;background:rgba(15,25,32,.55);display:none;align-items:flex-end;justify-content:center}
.request-overlay.open{display:flex}
.request-sheet{width:min(520px,100%);background:#fff;border-radius:24px 24px 0 0;padding:20px 20px calc(24px + env(safe-area-inset-bottom));max-height:92dvh;overflow-y:auto;box-shadow:0 -15px 55px #0002}
.request-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:6px}
.request-head h2{font-size:22px;margin:0;line-height:1.25}
.request-close{border:1px solid #e5e9ea;border-radius:12px;background:#fff;font-size:24px;width:38px;height:38px;flex:none}
.request-subtitle{font-size:13px;color:#64757e;margin:4px 0 16px}
.request-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px 12px}
.request-field{display:flex;flex-direction:column;gap:5px;min-width:0}
.request-field.wide{grid-column:1/-1}
.request-field label{font-size:12px;font-weight:750;color:#3a4a53}
.request-field input,.request-field select,.request-field textarea{width:100%;border:1px solid #dce3e6;border-radius:11px;padding:11px 10px;font:inherit;font-size:14px;color:#23313a;background:#fff;min-width:0}
.request-field textarea{resize:vertical;min-height:72px}
.request-submit{margin-top:18px;width:100%;border:0;border-radius:13px;background:#1eaf62;color:white;padding:14px;font-weight:800;font-size:15px}
.request-note{font-size:11px;color:#7c8990;margin:10px 0 0}
@media(min-width:721px){.request-overlay{align-items:center}.request-sheet{border-radius:22px;max-height:90dvh}}
@media(max-width:390px){.filterbtn{font-size:11px!important;padding:8px 10px!important}.request-grid{gap:9px}.request-sheet{padding:16px 15px calc(20px + env(safe-area-inset-bottom))}}

/* Mobil ilan vitrininde parmakla yatay kaydırma */
.photo{touch-action:pan-y;user-select:none;-webkit-user-select:none}
.heroImgButton,.heroImgButton img{-webkit-user-drag:none;user-select:none;-webkit-user-select:none}
.heroImgButton img{pointer-events:none}

.news-overlay{display:none;position:fixed;inset:0;z-index:110;background:rgba(15,25,32,.55);align-items:flex-end;justify-content:center}
.news-overlay.open{display:flex}.news-sheet{background:#fff;width:min(650px,100%);height:min(86dvh,860px);border-radius:22px 22px 0 0;padding:18px 18px calc(18px + env(safe-area-inset-bottom));overflow-y:auto;box-shadow:0 -15px 45px #0002}
.news-head{display:flex;align-items:center;justify-content:space-between;gap:12px}.news-head h2{font-size:23px;margin:0}.news-head p{margin:3px 0 0;font-size:12px;color:#77858c}.news-close{border:1px solid #e3e8e9;background:#fff;border-radius:12px;width:40px;height:40px;font-size:23px}.news-filters{display:flex;gap:8px;overflow-x:auto;white-space:nowrap;padding:16px 0;scrollbar-width:none}.news-filters button{border:1px solid #e3e8e9;background:white;border-radius:30px;padding:9px 13px;font-weight:700;color:#52626b}.news-filters button.active{background:#202b33;color:white}.news-card{border:1px solid #e6eaeb;border-radius:15px;padding:16px;margin:10px 0}.news-card h3{font-size:16px;line-height:1.4;margin:6px 0}.news-card p{font-size:12px;color:#6a7b84;margin:0 0 12px}.news-card a{font-size:13px;font-weight:750;color:#d56c31;text-decoration:none}.news-status{font-size:13px;color:#6c7b83;padding:10px 0}.news-empty{border-radius:15px;background:#f6f8f8;padding:18px;font-size:14px;color:#586872}.news-empty a{color:#bd5f27}.news-source{font-size:11px;color:#85929a}.news-warning{font-size:11px;color:#85929a;padding:12px 0}
@media(min-width:721px){.news-overlay{align-items:center}.news-sheet{height:min(80dvh,760px);border-radius:22px}}

/* Modern compact service drawer */
.menu-drawer{width:min(410px,92vw);padding:calc(22px + env(safe-area-inset-top)) 19px calc(22px + env(safe-area-inset-bottom));background:#f8fafb}
.menu-head{margin-bottom:18px;padding:4px 1px 16px;border-bottom:1px solid #e7ebee}
.menu-head strong{font-size:19px}.menu-head small{font-size:12px;margin-top:4px}
.menu-close{background:#fff;flex-shrink:0}
.menu-section-title{margin:16px 4px 8px;color:#89969e;font-size:10px;font-weight:850;letter-spacing:1.6px;text-transform:uppercase}
.menu-services{background:#fff;border:1px solid #e9eef0;border-radius:19px;overflow:hidden;box-shadow:0 7px 28px #1b293009}
.menu-services .menu-option{border:0;border-radius:0;margin:0;padding:12px 13px;gap:12px;min-height:70px}
.menu-services .menu-option+.menu-option{border-top:1px solid #eef1f3}
.menu-option .glyph{width:42px;height:42px;flex:none;background:#fff4eb;color:#d56e2c;border-radius:13px;font-size:20px}
.menu-option .arrow{font-size:23px;font-weight:400;color:#a5b0b7}
.menu-option:hover{background:#fffaf6}
.menu-option .menu-copy{display:flex;flex:1;flex-direction:column;gap:3px;min-width:0}
.menu-option .menu-name{font-size:13.5px;font-weight:800;line-height:1.3}
.menu-option .menu-desc{font-size:11px;line-height:1.35;color:#798790;font-weight:450}
.menu-foot{text-align:center;margin-top:20px}
@media(max-width:380px){.menu-drawer{padding-left:13px;padding-right:13px}.menu-services .menu-option{padding:11px}.menu-option .menu-name{font-size:12.5px}}

/* Modern, okunabilir ilan bilgi kartı */
.hero .property{display:block;padding:22px 26px 23px}
.property-kicker{color:#d77339;font-size:10px;font-weight:850;letter-spacing:1.65px;margin-bottom:5px}
.hero .property h2{font-size:clamp(21px,2.5vw,27px);line-height:1.2;letter-spacing:-.7px;margin:0 0 14px}
.hero .facts{gap:7px;margin:0 0 18px}
.hero .fact{display:inline-flex;align-items:center;gap:4px;background:#f4f6f7;border:1px solid #eef1f2;border-radius:9px;padding:6px 10px;font-size:12px;color:#53636c;font-weight:650}
.property-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;border-top:1px solid #edf0f1;padding-top:17px}
.hero .price{font-size:clamp(21px,2.6vw,29px);line-height:1.2;letter-spacing:-.7px;font-weight:850;color:#1a2932;white-space:normal}
.property-actions{display:flex;align-items:center;gap:9px;margin-left:auto}
.property-actions .cta{min-height:43px;padding:11px 16px;font-size:12px;white-space:nowrap;border-radius:11px;line-height:1.2;gap:7px}
.property-actions .secondary-cta{background:#fff;color:#23333b;border:1px solid #dce4e6}
.property-actions .secondary-cta:hover{background:#f5f7f8;border-color:#c4d0d4}
.property-actions .cta[hidden],.property-footer .price[hidden]{display:none!important}
@media(max-width:720px){
.hero .property{padding:17px 17px 19px}
.hero .property h2{font-size:21px;margin-bottom:12px}
.hero .facts{margin-bottom:15px;gap:6px}
.hero .fact{font-size:11px;padding:5px 8px}
.property-footer{display:block;padding-top:14px}
.hero .price{font-size:24px;margin-bottom:13px}
.property-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;width:100%}
.property-actions .cta{font-size:12px;padding:11px 7px;min-height:43px;white-space:normal;text-align:center}
.property-actions .cta:only-child{grid-column:1/-1}
}
@media(max-width:370px){.hero .price{font-size:21px}.property-actions .cta{font-size:11px}}
.property-actions .wa-property{background:#17a75c;color:white}.property-actions .wa-property:hover{background:#12864a}.property-actions .secondary-cta{font-weight:700}.property-actions:has(.secondary-cta[hidden]){grid-template-columns:1fr}@media(max-width:720px){.property-actions{grid-template-columns:1fr 1fr}.property-actions .cta{font-size:11px}}
/* Fiyat ve WhatsApp aynı yatay satırda; mobilde kompakt kart */
.hero .property-footer{display:flex;flex-direction:row;align-items:center;justify-content:space-between;gap:10px;padding-top:12px}
.hero .property-footer .price{flex:1;min-width:0;margin:0;font-size:clamp(17px,4.6vw,29px);white-space:nowrap}
.hero .property-footer .wa-property{flex:none;min-height:42px;background:#17a75c;color:white;border-radius:12px;padding:10px 14px;font-size:12px;white-space:nowrap;line-height:1.2}
.hero .property-footer .wa-property:hover{background:#12864a}
.portal-link{display:inline-block;margin-top:8px;color:#697982;font-size:11px;font-weight:650;text-decoration:underline;text-underline-offset:3px}
.portal-link[hidden]{display:none!important}
@media(max-width:720px){.hero .property{padding:12px 14px 13px}.hero .property h2{font-size:19px;margin-bottom:9px}.hero .facts{margin-bottom:10px}.hero .property-footer{padding-top:10px}.hero .property-footer .wa-property{padding:10px 11px;font-size:11px}.hero .photo{height:clamp(190px,48vw,245px)}.intro{padding:13px 0 10px}.intro h1{font-size:25px}.hero .property-kicker{font-size:9px}.dots{padding:9px}}
@media(max-width:360px){.hero .property-footer .price{font-size:16px}.hero .property-footer .wa-property{font-size:10px;padding:9px}}

/* Her sektör için ek bağlantılar */
.business-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:20px}.business-link{display:flex;align-items:center;gap:13px;padding:16px;border:1px solid #e5eaea;border-radius:16px;background:white;min-width:0;transition:transform .2s,border-color .2s}.business-link:hover{transform:translateY(-2px);border-color:#c62d39}.business-link-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:12px;background:#f3f6f6;font-size:22px;flex:none}.business-link-text{min-width:0;flex:1}.business-link-text strong{display:block;font-size:15px;overflow-wrap:anywhere}.business-link-text small{display:block;color:#687780;font-size:12px}.business-link-arrow{color:#c62d39;font-size:22px}.business-links-empty{color:#687780;text-align:center;padding:20px}.business-links-section{padding-top:35px}@media(max-width:720px){.business-links{grid-template-columns:1fr;gap:9px}.business-link{padding:12px 14px}.business-links-section{padding-top:24px}}
</style><style>:root{--orange:<?= h($firma["renk"]) ?>}</style><style>.corporate-hero{position:relative;isolation:isolate;overflow:hidden;border-radius:22px;min-height:340px;display:flex;align-items:flex-end;padding:34px;margin:18px 0 24px;background:#19242c;color:#fff}.corporate-hero>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2}.corporate-hero:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(12,24,33,.9),rgba(12,24,33,.28));z-index:-1}.corporate-hero h1{font-size:clamp(29px,4vw,48px);line-height:1.12;margin:10px 0;max-width:670px}.corporate-hero p{color:#fff;max-width:530px;margin:0 0 20px}.corporate-hero .eyebrow{color:#fff;opacity:.85}.lead-actions{display:flex;gap:10px;flex-wrap:wrap}.lead-actions button,.service-card{border:0;border-radius:12px;font-weight:700;padding:13px 18px;background:var(--orange);color:white}.lead-actions button+button{background:#fff;color:#19242c}.lead-services{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.service-card{text-align:left;background:white;color:var(--ink);border:1px solid var(--line);display:flex;align-items:center;gap:13px;min-height:80px}.service-card span{font-size:24px;color:var(--orange)}.service-card small{display:block;font-weight:400;color:var(--muted)}.service-card b{display:block}.corporate-platforms .platform[hidden],.optional-vitrine[hidden]{display:none!important}.corporate-platforms{padding-top:18px!important}.corporate-hero .eyebrow{letter-spacing:2px}.service-card:focus-visible,.lead-actions button:focus-visible{outline:3px solid var(--orange);outline-offset:3px}@media(max-width:720px){.corporate-hero{min-height:320px;padding:22px 18px;margin:10px 0 16px;border-radius:16px}.corporate-hero h1{font-size:30px}.corporate-hero:after{background:linear-gradient(0deg,rgba(12,24,33,.92),rgba(12,24,33,.15))}.lead-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px}.lead-actions button{font-size:13px;padding:12px 9px}.lead-services{grid-template-columns:1fr}.service-card{min-height:65px;padding:12px}.corporate-platforms{padding-top:10px!important}}</style><style>.corporate-platforms .platforms{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,245px),1fr));gap:15px}.corporate-platforms .platform{min-width:0;min-height:136px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;overflow-wrap:anywhere;padding:20px}.channel-logo{max-width:min(100%,190px);height:52px;object-fit:contain}.channel-name{font-size:clamp(18px,2.4vw,27px);font-weight:800;line-height:1.25}.channel-note{font-size:13px;color:var(--muted);margin-top:6px}.channel-cta{font-size:12px;color:var(--muted);margin-top:10px;font-weight:700}@media(max-width:720px){.corporate-platforms .platforms{grid-template-columns:repeat(auto-fit,minmax(min(100%,155px),1fr));gap:9px}.corporate-platforms .platform{min-height:105px;padding:12px}.channel-logo{height:38px;max-width:100%}.channel-name{font-size:17px}}</style><style>.custom-hero{min-height:var(--hero-height);color:var(--hero-text);align-items:flex-end}.custom-hero picture{position:absolute;inset:0;z-index:-2}.custom-hero picture img{width:100%;height:100%;object-fit:cover;object-position:var(--hero-position)}.custom-hero:after{background:#000;opacity:var(--hero-shade)}.custom-hero .hero-copy{width:100%;min-width:0}.custom-hero h1,.custom-hero p{max-width:none;overflow-wrap:anywhere}.custom-hero p,.custom-hero .eyebrow{color:inherit}.custom-hero .lead-actions{display:flex;flex-wrap:wrap}.custom-hero .lead-actions:empty{display:none}.custom-hero .lead-actions>*{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:12px;font-weight:700;padding:13px 18px;background:var(--orange);color:white}.custom-hero .lead-actions>*:nth-child(2){background:#fff;color:#19242c}.custom-hero .lead-actions>*:disabled{opacity:.6;cursor:not-allowed}@media(max-width:720px){.custom-hero{min-height:var(--hero-mobile-height)}.custom-hero .lead-actions>*{font-size:13px;padding:12px 10px}}</style><style>.custom-brand{display:flex;align-items:center;gap:10px;min-width:0;line-height:1.15}.custom-brand img{display:block;width:auto;height:auto;max-width:110px;max-height:46px;object-fit:contain;flex-shrink:0}.custom-brand.logo-only img{max-width:190px;max-height:58px}.custom-brand .brand-copy{min-width:0;overflow-wrap:anywhere}.custom-brand small{margin-top:4px;letter-spacing:1.2px;line-height:1.3}.aboutimg{height:auto;aspect-ratio:3/2;object-fit:cover;display:block}@media(max-width:720px){.custom-brand{gap:7px;max-width:calc(100% - 52px)}.custom-brand img{max-width:78px;max-height:38px}.custom-brand.logo-only img{max-width:160px;max-height:48px}.custom-brand small{letter-spacing:.7px;font-size:8px}}</style><style>.admin-footer-link{display:inline-flex;align-items:center;gap:4px;font-size:12px;opacity:.85}.admin-footer-link:hover,.admin-footer-link:focus-visible{opacity:1;text-decoration:underline}</style><style>:root{--orange:#c62d39;--ink:#131820;--light:#f1f2f4}.top{border-bottom:1px solid #e8eaee}.corporate-hero{border-radius:12px;min-height:420px}.corporate-hero h1{letter-spacing:-1.8px;font-weight:900}.corporate-platforms .platform{border-radius:12px;border-top:3px solid var(--orange)}.help{border-radius:12px;background:#141922;color:#fff}.help .sectionhead p{color:#b8bfca}.service-card{border-radius:8px;background:#fff;color:#171d26}.custom-hero{min-height:var(--hero-height,420px)}@media(max-width:720px){.corporate-hero{min-height:320px}.custom-hero{min-height:var(--hero-mobile-height,320px)}}</style><style>
/* Automotive editorial layout, independent of property theme */
body.auto-theme{background:#f2f3f5;color:#171b21;font-family:system-ui,-apple-system,sans-serif}.auto-theme .wrap{width:min(1280px,calc(100% - 64px))}.auto-theme .top{height:82px;background:#fff;width:100%;max-width:none;padding:0 max(32px,calc((100vw - 1280px)/2));border:0}.auto-theme .brand{font-size:23px;font-weight:900;letter-spacing:-.7px}.auto-theme .desktopnav{font-size:12px;text-transform:uppercase;letter-spacing:1px}.auto-theme .desktopnav .outline{background:#171b21;color:white;border-radius:2px;border:0}.auto-theme .corporate-hero{margin:0 calc((min(1280px,100vw - 64px) - 100vw)/2);border-radius:0;min-height:var(--hero-height,500px);padding:56px max(32px,calc((100vw - 1280px)/2)) 64px;align-items:flex-end;background:#10141b;box-shadow:none}.auto-theme .corporate-hero h1{font-size:clamp(40px,5.7vw,76px);line-height:1.02;letter-spacing:-.055em;max-width:750px;margin:14px 0 18px}.auto-theme .corporate-hero p{font-size:17px;max-width:620px}.auto-theme .corporate-hero .eyebrow{font-size:11px;letter-spacing:3px;border-left:3px solid var(--orange);padding-left:12px}.auto-theme .corporate-hero .lead-actions>*{border-radius:2px;padding:15px 23px}.auto-theme .custom-hero .hero-copy{max-width:100%}.auto-theme .custom-hero[style*="text-align:center"] h1,.auto-theme .custom-hero[style*="text-align:center"] p{margin-left:auto;margin-right:auto}.auto-theme .custom-hero[style*="text-align:right"] h1,.auto-theme .custom-hero[style*="text-align:right"] p{margin-left:auto}.auto-theme .auto-actions{position:relative;margin:0 0 45px;padding:32px 0 0}.auto-section-title>span{display:block;font-size:10px;color:var(--orange);font-weight:800;letter-spacing:2px}.auto-section-title h2{font-size:clamp(25px,3vw,38px);line-height:1.15;letter-spacing:-1px;margin:7px 0 20px}.auto-action-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));background:#1a2029;gap:1px}.auto-action-grid button{position:relative;display:flex;flex-direction:column;align-items:flex-start;text-align:left;min-height:184px;padding:24px 18px;border:0;border-radius:0;background:#fff;color:#171b21;transition:background .18s,color .18s}.auto-action-grid button:hover,.auto-action-grid button:focus-visible{background:#1a2029;color:white}.auto-action-grid svg{width:33px;height:33px;color:var(--orange);margin:7px 0 17px}.auto-action-number{font-size:10px;font-weight:800;color:#87909b;letter-spacing:1px}.auto-action-grid strong{font-size:19px;line-height:1.2}.auto-action-grid small{font-size:12px;color:#78828e;margin-top:7px;line-height:1.4;padding-right:12px}.auto-action-grid button:hover small{color:#d0d5dc}.auto-arrow{position:absolute;right:16px;top:22px;color:var(--orange);font-size:18px}.auto-theme .auto-market{padding:32px!important;background:#fff;border-left:4px solid var(--orange);margin:0 0 36px;display:grid;grid-template-columns:minmax(190px,1fr) minmax(0,2fr);align-items:center;gap:24px}.auto-theme .auto-market[hidden]{display:none!important}.auto-theme .auto-market .sectionhead{text-align:left;margin:0}.auto-theme .auto-market .sectionhead h2{line-height:1.12;margin:8px 0;font-size:30px}.auto-theme .auto-market .platforms{grid-template-columns:repeat(auto-fit,minmax(min(100%,170px),1fr))}.auto-theme .auto-market .platform{border-radius:0;box-shadow:none;border:1px solid #e0e3e7;min-height:105px;padding:15px;gap:4px}.auto-theme .auto-market .platform:hover{border-color:var(--orange);transform:none}.auto-theme footer{background:#171b21;color:#b5bdc8;padding:24px 0}.auto-theme .bottomnav{background:#fff;border-top:1px solid #dfe3e8}.auto-theme .bottomnav .waicon{border-radius:10px}.auto-theme .popup-section.is-open{background:white}.auto-theme .business-links-section{padding-top:25px}.auto-theme .optional-vitrine[hidden]{display:none!important}@media(max-width:850px){.auto-theme .wrap{width:calc(100% - 30px)}.auto-theme .top{width:100%;height:66px;padding:0 15px}.auto-theme .corporate-hero{margin:0 -15px;padding:28px 20px 32px;min-height:var(--hero-mobile-height,390px)}.auto-theme .corporate-hero h1{font-size:clamp(34px,9vw,52px);letter-spacing:-1.5px}.auto-theme .corporate-hero p{font-size:14px}.auto-theme .corporate-hero .lead-actions>*{padding:12px;font-size:12px}.auto-theme .auto-actions{padding-top:25px;margin-bottom:25px}.auto-action-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.auto-action-grid button{min-height:145px;padding:14px}.auto-action-grid button:last-child{grid-column:1/-1;min-height:108px;display:grid;grid-template-columns:42px 1fr;align-items:center;column-gap:10px}.auto-action-grid button:last-child .auto-action-number{grid-column:1/-1}.auto-action-grid button:last-child svg{grid-row:2/4;margin:0}.auto-action-grid button:last-child small{grid-column:2}.auto-action-grid svg{margin:4px 0 9px;width:28px;height:28px}.auto-action-grid strong{font-size:17px}.auto-theme .auto-market{grid-template-columns:1fr;padding:20px!important;gap:16px}.auto-theme .auto-market .sectionhead h2{font-size:25px}.auto-theme .auto-market .platforms{grid-template-columns:repeat(auto-fit,minmax(min(100%,130px),1fr))}.auto-theme .auto-market .platform{min-height:90px}.auto-theme footer{padding-bottom:100px}}
</style><style>
/* DRIVE: split editorial hero, dark showroom and concierge-style interaction */
body.drive-theme{background:#101216;color:#f2f3f5;--ink:#f2f3f5;--muted:#a7acb5;--line:#333842;--light:#191d23;--orange: <?=h($firma["renk"])?>;font-family:system-ui,-apple-system,sans-serif}.drive-theme .wrap{width:min(1240px,calc(100% - 80px))}.drive-theme .top{position:relative;width:100%;max-width:none;height:88px;padding:0 max(40px,calc((100vw - 1240px)/2));background:#101216;border-bottom:1px solid #2d3036;color:#fff}.drive-theme .brand{color:white;font-size:24px;letter-spacing:1.5px;font-weight:850}.drive-theme .brand small{color:#9da3ae}.drive-theme .desktopnav{color:#d5d8de;letter-spacing:.8px}.drive-theme .desktopnav .outline{border:1px solid #555b66;background:transparent;color:#fff;border-radius:30px}.drive-theme .menu-toggle{background:transparent;color:white;border-color:#444}.drive-theme .menu-toggle svg{stroke:currentColor}.drive-theme .drive-hero{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);isolation:isolate;min-height:var(--hero-height,470px);padding:0;margin:34px 0 0;background:#191d23;overflow:hidden;border:1px solid #2e333b;border-radius:18px;align-items:stretch;color:var(--hero-text,#fff)}.drive-theme .drive-hero>picture,.drive-theme .drive-hero>img{position:relative;grid-column:2;grid-row:1;inset:auto;width:100%;height:100%;min-height:100%;z-index:0;object-fit:cover}.drive-theme .drive-hero picture img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:var(--hero-position,center)}.drive-theme .drive-hero:after{display:none}.drive-theme .drive-hero .hero-copy{grid-column:1;grid-row:1;padding:48px 38px;align-self:center;position:relative;z-index:1;max-width:none;width:100%;background:rgba(0,0,0,var(--hero-shade,.0));height:100%;display:flex;flex-direction:column;justify-content:center}.drive-theme .drive-hero .eyebrow{font-size:10px;line-height:1.6;letter-spacing:1.8px;border:0;padding:0;color:inherit}.drive-theme .drive-hero h1{font-size:clamp(36px,4vw,61px);line-height:1.04;letter-spacing:-.055em;margin:18px 0;max-width:none;font-weight:760}.drive-theme .drive-hero p{font-size:15px;color:inherit;opacity:.78;margin-bottom:25px}.drive-theme .drive-hero .lead-actions{display:flex;gap:9px;flex-wrap:wrap}.drive-theme .drive-hero .lead-actions>*{border-radius:30px;padding:12px 17px;font-size:12px}.drive-theme .drive-photo-caption{position:absolute;bottom:14px;right:18px;background:#101216b3;color:#fff;font-size:10px;letter-spacing:2px;padding:7px 10px;border-radius:20px;z-index:2;pointer-events:none}.drive-theme .auto-market{display:grid;grid-template-columns:1fr 2fr;align-items:center;gap:28px;margin:28px 0 0;padding:24px 0 28px!important;background:transparent;border:0;border-bottom:1px solid #333842}.drive-theme .auto-market[hidden]{display:none!important}.drive-theme .auto-market .sectionhead{margin:0;text-align:left}.drive-theme .auto-market .sectionhead h2{font-size:26px;color:#f2f3f5;margin:4px 0}.drive-theme .auto-market .sectionhead p{font-size:13px;color:#a7acb5}.drive-theme .auto-market .platforms{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,175px),1fr));gap:10px}.drive-theme .auto-market .platform{position:relative;min-height:104px;border:1px solid #343942;border-radius:12px;background:#f8f9fa;color:#171b21;padding:17px 12px;box-shadow:none;gap:4px}.drive-theme .auto-market .platform:hover{background:#fff;border-color:var(--orange)}.drive-theme .channel-cta,.drive-theme .channel-note{color:#59616b}.drive-theme .drive-desk{display:grid;grid-template-columns:1fr 1.5fr;gap:44px;padding:65px 0 55px;align-items:start}.drive-kicker{color:var(--orange);font-size:10px;font-weight:800;letter-spacing:2px}.drive-desk-intro h2{font-size:clamp(34px,4vw,52px);line-height:1.06;letter-spacing:-2px;margin:14px 0;font-weight:750}.drive-desk-intro p{color:#a7acb5;max-width:330px}.drive-list{border-top:1px solid #3b404a}.drive-list button{display:flex;align-items:center;gap:20px;text-align:left;width:100%;min-height:85px;background:none;border:0;border-bottom:1px solid #3b404a;color:#fff;padding:17px 0;transition:padding .2s,background .2s}.drive-list button:hover,.drive-list button:focus-visible{padding-left:12px;background:#1c2129}.drive-index{font-size:12px;color:#888f9b;min-width:23px;font-variant-numeric:tabular-nums}.drive-label{flex:1;min-width:0}.drive-label strong{display:block;font-size:21px;font-weight:650;letter-spacing:-.4px;line-height:1.3}.drive-label small{display:block;color:#a7acb5;margin-top:4px;font-size:12px}.drive-go{display:grid;place-items:center;border-radius:50%;width:38px;height:38px;border:1px solid #4d5460;font-size:20px;color:var(--orange);margin-right:3px;flex-shrink:0}.drive-list button:hover .drive-go{background:var(--orange);color:white;border-color:var(--orange)}.drive-theme footer{border-top:1px solid #353943;background:#101216;color:#a7acb5}.drive-theme .bottomnav{background:#171b21;color:#e0e3e8;border-top:1px solid #3a3e46}.drive-theme .bottomnav .navitem{color:#d8dce3}.drive-theme .bottomnav .navitem svg{stroke:currentColor}.drive-theme .popup-section.is-open,.drive-theme .menu-drawer,.drive-theme .request-sheet,.drive-theme .news-sheet{background:#fff;color:#19242c;--ink:#19242c;--muted:#687780;--line:#e9eeef;--light:#f6f8f8}.drive-theme .business-links-section .business-link{background:#fff;color:#19242c;--muted:#687780}.drive-theme .optional-vitrine:not([hidden]) .hero{color:#19242c;--ink:#19242c;--muted:#687780}.drive-theme .optional-vitrine[hidden]{display:none!important}
@media(max-width:850px){.drive-theme .wrap{width:calc(100% - 32px)}.drive-theme .top{width:100%;height:70px;padding:0 16px}.drive-theme .drive-hero{margin:16px 0 0;display:flex;flex-direction:column;min-height:0;border-radius:14px}.drive-theme .drive-hero>picture,.drive-theme .drive-hero>img{height:clamp(215px,65vw,340px);min-height:0;order:0}.drive-theme .drive-hero .hero-copy{padding:24px 20px 30px;order:1;height:auto;min-height:max(0px,calc(var(--hero-mobile-height,320px) - 180px))}.drive-theme .drive-hero h1{font-size:clamp(33px,8vw,45px);margin:12px 0;letter-spacing:-1.6px}.drive-theme .drive-hero p{font-size:14px;margin-bottom:18px}.drive-theme .drive-photo-caption{top:12px;bottom:auto;right:12px;font-size:9px}.drive-theme .auto-market{display:block;margin-top:20px;padding:8px 0 24px!important}.drive-theme .auto-market .sectionhead{margin-bottom:15px}.drive-theme .auto-market .platforms{grid-template-columns:repeat(auto-fit,minmax(min(100%,135px),1fr))}.drive-theme .auto-market .platform{min-height:86px}.drive-theme .drive-desk{display:block;padding:35px 0}.drive-desk-intro h2{font-size:33px;margin:10px 0;letter-spacing:-1px}.drive-desk-intro p{font-size:14px;margin-bottom:25px}.drive-list button{gap:12px;min-height:82px}.drive-label strong{font-size:17px}.drive-label small{font-size:11px}.drive-go{width:33px;height:33px}.drive-theme footer{padding-bottom:100px}}
</style><style>
/* Contact cards: explicit contrast on light surfaces, including dark-theme modal. */
.drive-theme #iletisim .contactcard{background:#fff;color:#19242c;border:1px solid #dce1e6;--ink:#19242c;--muted:#536170;--line:#dce1e6}
.drive-theme #iletisim .contactcard h3{color:#19242c;font-weight:750}
.drive-theme #iletisim .contactcard p{color:#536170}
.drive-theme #iletisim .contactcard p a{color:#a32230;text-decoration:underline}
.drive-theme #iletisim .contactcard .smallbtn{background:#f4f6f8;color:#19242c;border:1px solid #c5cdd6;font-weight:700}
.drive-theme #iletisim .contactcard .smallbtn:hover,.drive-theme #iletisim .contactcard .smallbtn:focus-visible{background:#19242c;color:#fff;border-color:#19242c}
.drive-theme #iletisim .contactcard .smallbtn svg{stroke:currentColor}
</style></head><body class="auto-theme drive-theme">
<header class="wrap top"><a class="brand custom-brand<?=!empty($firma['logo'])&&!empty($firma['logo_only'])?' logo-only':''?>" href="#anasayfa" aria-label="<?=h($firma['ad'])?>"><?php if(!empty($firma['logo'])):?><img src="<?=h(hero_image($firma['logo']))?>" alt="<?=!empty($firma['logo_only'])?h($firma['ad']):''?>"><?php endif;?><?php if(empty($firma['logo'])||empty($firma['logo_only'])):?><div class="brand-copy"><?=h($firma['ad'])?><?php if(($firma['subtitle']??'OTOMOTİV ALIM & SATIM')!==''):?><small><?=h($firma['subtitle']??'OTOMOTİV ALIM & SATIM')?></small><?php endif;?></div><?php endif;?></a><nav class="desktopnav"><a href="#anasayfa">Ana Sayfa</a><a href="#ilanlar">Araçlarımız</a><a href="#hakkimizda">Hakkımızda</a><a href="#iletisim">İletişim</a><a class="outline" href="#yardim">Size nasıl yardımcı olabiliriz?</a></nav><button class="menu-toggle" id="menuToggle" aria-label="Ek hizmetler menüsünü aç" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button></header>
<main id="anasayfa"><div class="wrap drive-shell"><?php $hero=banner_settings($firma);$heroAlign=in_array($hero['align'],['left','center','right'],true)?$hero['align']:'left';$heroPos=in_array($hero['position'],['center','top','bottom','left','right'],true)?$hero['position']:'center'; if(!empty($hero['enabled'])): ?><section class="drive-hero corporate-hero custom-hero" style="--hero-height:<?=max(240,min(650,(int)$hero['height']))?>px;--hero-mobile-height:<?=max(240,min(550,(int)$hero['mobile_height']))?>px;--hero-shade:<?=max(0,min(90,(int)$hero['shade']))/100?>;--hero-text:<?=h(channel_color($hero['color']))?>;--hero-position:<?=h($heroPos)?>;text-align:<?=h($heroAlign)?>"><picture><?php if(hero_image($hero['mobile'])):?><source media="(max-width:720px)" srcset="<?=h(hero_image($hero['mobile']))?>"><?php endif;?><img src="<?=h(hero_image($hero['image']))?>" alt=""></picture><div class="hero-copy"><?php if($hero['eyebrow']!==''):?><div class="eyebrow"><?=h($hero['eyebrow'])?></div><?php endif;?><?php if($hero['heading']!==''):?><h1><?=h($hero['heading'])?></h1><?php endif;?><?php if($hero['description']!==''):?><p><?=nl2br(h($hero['description']))?></p><?php endif;?><div class="lead-actions" style="justify-content:<?=['left'=>'flex-start','center'=>'center','right'=>'flex-end'][$heroAlign]?>"><?php foreach($hero['buttons'] as $btn):if(empty($btn['enabled'])||empty($btn['label']))continue;$act=$btn['action'];$href='';if($act==='url')$href=url($btn['url']??'');elseif($act==='channels')$href='#ilanlar';elseif($act==='contact')$href='#iletisim';elseif($act==='whatsapp'){$num=preg_replace('/\\D/','',$firma['whatsapp']);if($num)$href='https://wa.me/'.$num.'?text='.rawurlencode($btn['message']?:'Merhaba, bilgi almak istiyorum.');} if($href):?><a class="hero-button" href="<?=h($href)?>" <?=str_starts_with($href,'https://')||str_starts_with($href,'http://')?'target="_blank" rel="noopener noreferrer"':''?>><?=h($btn['label'])?> ↗</a><?php elseif(in_array($act,['buyLead','sellLead','rentLead','valuation','appointment','portfolio','alert'],true)):?><button type="button" data-menu-wa="<?=h($act)?>"><?=h($btn['label'])?> ↗</button><?php elseif($act==='whatsapp'):?><button type="button" disabled title="WhatsApp numarası eklenmedi"><?=h($btn['label'])?></button><?php endif;endforeach;?></div></div><span class="drive-photo-caption" aria-hidden="true">01 — OTOMOTİV</span></section><?php endif;?><div class="optional-vitrine" <?= empty($firma["show_listings"])?"hidden":"" ?>><div class="intro"><div><div class="eyebrow"><?= h($firma["ad"]) ?> • İLAN VİTRİNİ</div><h1>Öne Çıkan Araçlar</h1></div><p>Seçili araçlarımızı keşfedin.</p></div><div class="filterbar" id="filterbar" aria-label="İlan filtreleri"><button class="filterbtn selected" data-filter="Tümü">Tümü</button><button class="filterbtn" data-filter="Satılık">Satılık</button><button class="filterbtn" data-filter="Ticari">Ticari</button><button class="filterbtn" data-filter="Otomobil">Otomobil</button><button class="filterbtn" data-filter="SUV">SUV</button></div><section class="hero" aria-label="Öne çıkan ilanlar"><div class="photo"><button class="heroImgButton" id="heroPhotoButton" aria-label="Fotoğraf galerisini aç"><img id="heroImg" alt="Öne çıkan araç" loading="eager"></button><span class="tag" id="heroType"></span><div class="arrows"><button class="circle" id="prev" aria-label="Önceki ilan">‹</button><button class="circle" id="next" aria-label="Sonraki ilan">›</button></div></div><div class="property"><div class="property-head"><div class="property-kicker">ÖNE ÇIKAN PORTFÖY</div><h2 id="heroTitle"></h2></div><div class="facts" id="heroFacts"></div><div class="property-footer"><div class="price" id="heroPrice"></div><button class="cta wa-property" id="heroAsk" type="button">WhatsApp’tan Sor <span aria-hidden="true">↗</span></button></div><a class="portal-link" id="heroLink" href="#">İlanı platformda görüntüle ↗</a></div></section><div class="dots" id="dots" aria-label="İlan seçimi"></div>
<?php if($quickListings): ?><section class="section" id="quickListings"><div class="sectionhead"><div class="eyebrow">GÜNCEL PORTFÖY</div><h2>İlan Bağlantılarımız</h2><p>İlanları yayınlandıkları platformda inceleyin.</p></div><div class="business-links"><?php foreach($quickListings as $p): $external=url($p['link']); if(!$external)continue; ?><a class="business-link" href="<?=h($external)?>" target="_blank" rel="noopener noreferrer"><?php if(!empty($p['resim'])): ?><img src="<?=h($p['resim'])?>" alt="" style="width:64px;height:52px;object-fit:cover;border-radius:8px"><?php else: ?><span class="business-link-icon" aria-hidden="true">↗</span><?php endif; ?><span class="business-link-text"><strong><?=h($p['baslik'])?></strong><small><?=h($p['platform']??'İlanı görüntüle')?><?=empty($p['fiyat'])?'':' · '.h($p['fiyat'])?></small></span><span class="business-link-arrow">↗</span></a><?php endforeach; ?></div></section><?php endif; ?></div><?php $publicChannels=array_values(array_filter(channels($firma),fn($p)=>!empty($p['active'])&&url($p['url']??'')));usort($publicChannels,fn($a,$b)=>($a['order']??0)<=>($b['order']??0)); ?><section class="section corporate-platforms auto-market" id="ilanlar" <?=empty($publicChannels)||!($firma['channel_show']??true)?'hidden':''?>><div class="sectionhead"><?php if(($firma['channel_eyebrow']??'ARAÇ PORTFÖYÜMÜZ')!==''):?><div class="eyebrow"><?=h($firma['channel_eyebrow']??'ARAÇ PORTFÖYÜMÜZ')?></div><?php endif;?><h2><?=h($firma['channel_title']??'Araçlarımızı Keşfedin')?></h2><?php if(($firma['channel_description']??'Tüm güncel portföyümüze tercih ettiğiniz platformdan ulaşın.')!==''):?><p><?=h($firma['channel_description']??'Tüm güncel portföyümüze tercih ettiğiniz platformdan ulaşın.')?></p><?php endif;?></div><div class="platforms"><?php foreach($publicChannels as $p):?><a class="platform" href="<?=h(url($p['url']))?>" target="_blank" rel="noopener noreferrer" aria-label="<?=h($p['name'].' - '.$p['button'])?>"><?php if(!empty($p['logo'])):?><img class="channel-logo" src="<?=h($p['logo'])?>" alt="<?=h($p['name'])?>"><?php else:?><span class="channel-name" style="color:<?=h(channel_color($p['color']??''))?>"><?=h($p['name'])?></span><?php endif;?><?php if(!empty($p['description'])):?><span class="channel-note"><?=h($p['description'])?></span><?php endif;?><span class="channel-cta"><?=h($p['button']??'Görüntüle')?> ↗</span></a><?php endforeach;?></div></section><section class="drive-desk" id="yardim"><div class="drive-desk-intro"><span class="drive-kicker">BİRLİKTE YOL ALALIM</span><h2>Nasıl yardımcı olabiliriz?</h2><p>İhtiyacınızı seçin. Talebinizi doğrudan WhatsApp üzerinden bize iletin.</p></div><div class="drive-list"><button type="button" data-menu-wa="buyLead"><span class="drive-index">01</span><span class="drive-label"><strong>Araç arıyorum</strong><small>Marka, model ve bütçenizi belirtin.</small></span><span class="drive-go" aria-hidden="true">↗</span></button><button type="button" data-menu-wa="sellLead"><span class="drive-index">02</span><span class="drive-label"><strong>Aracımı satacağım</strong><small>Aracınız için teklif alın.</small></span><span class="drive-go" aria-hidden="true">↗</span></button><button type="button" data-menu-wa="rentLead"><span class="drive-index">03</span><span class="drive-label"><strong>Takas düşünüyorum</strong><small>Mevcut aracınızla yeni bir araca geçin.</small></span><span class="drive-go" aria-hidden="true">↗</span></button><button type="button" data-menu-wa="valuation"><span class="drive-index">04</span><span class="drive-label"><strong>Fiyat öğrenmek istiyorum</strong><small>Araç değerleme talebi gönderin.</small></span><span class="drive-go" aria-hidden="true">↗</span></button><button type="button" data-menu-wa="appointment"><span class="drive-index">05</span><span class="drive-label"><strong>Galeriyi ziyaret edeceğim</strong><small>Test sürüşü veya görüşme talebi.</small></span><span class="drive-go" aria-hidden="true">↗</span></button></div><div hidden><a id="sell" href="#">Satış</a><a id="buy" href="#">Alış</a></div></section>
<section class="section business-links-section" id="baglantilar"><div class="sectionhead"><div class="eyebrow">TEK ADRESTE TÜM KANALLAR</div><h2>Bağlantılarımız</h2><p>Ürünlerimize, mağazalarımıza ve hizmetlerimize buradan ulaşabilirsiniz.</p></div><div class="business-links" id="businessLinks" aria-label="İşletme bağlantıları"></div></section>
<section class="section aboutgrid popup-section" id="hakkimizda"><button class="popup-close" type="button" aria-label="Kapat">×</button><div><div class="eyebrow">BİZ KİMİZ?</div><?php if(($firma['about_title']??'Araç alım ve satımında yanınızdayız.')!==''):?><h2><?=h($firma['about_title']??'Araç alım ve satımında yanınızdayız.')?></h2><?php endif;?><p><?=nl2br(h($firma['hakkimizda']))?></p><?php if(($firma['about_extra']??'Araçlarımızı inceleyebilir, sorularınız için bize kolayca ulaşabilirsiniz.')!==''):?><p><?=nl2br(h($firma['about_extra']??'Araçlarımızı inceleyebilir, sorularınız için bize kolayca ulaşabilirsiniz.'))?></p><?php endif;?></div><img class="aboutimg" src="<?=h(hero_image($firma['about_image']??'')?:'https://images.unsplash.com/photo-1562141961-b5d6d4a3e9c9?w=1000&q=80')?>" alt="<?=h($firma['ad'].' – Hakkımızda')?>"></section>
<section class="section popup-section" id="iletisim"><button class="popup-close" type="button" aria-label="Kapat">×</button><div class="sectionhead"><div class="eyebrow">BİZE ULAŞIN</div><h2>İletişim</h2><p>Sorularınızı yanıtlamaktan memnuniyet duyarız.</p></div><div class="contact"><div class="contactcard"><h3>İletişim Bilgileri</h3><p id="phoneText">Telefon bilgisi eklenecek</p><p id="addressText">Ofis adresi eklenecek</p><?php if(filter_var($firma["email"]??"",FILTER_VALIDATE_EMAIL)):?><p style="overflow-wrap:anywhere">E-posta: <a href="mailto:<?=h($firma["email"])?>"><?=h($firma["email"])?></a></p><?php endif;?><div class="links"><a class="smallbtn" id="callLink" href="#">☎ Telefon Et</a><a class="smallbtn" id="contactWa" href="#">WhatsApp ↗</a><?php if(filter_var($firma["email"]??"",FILTER_VALIDATE_EMAIL)):?><a class="smallbtn" href="mailto:<?=h($firma["email"])?>">✉ E-posta Gönder</a><?php endif;?></div></div><div class="contactcard"><h3>Konum & Yorumlar</h3><p>Ofisimizi ziyaret etmek veya Google üzerindeki değerlendirmelerimizi incelemek için:</p><div class="links"><a class="smallbtn" id="mapLink" href="#">⌖ Yol Tarifi</a><a class="smallbtn" id="reviewLink" href="#">☆ Google Yorumları</a></div></div></div></section></div></main>
<footer><div class="wrap"><span>© <span id="year"></span> <?= h($firma["ad"]) ?></span><span>Web çözümü: Tamburada<?php if($firma["show_admin_link"]??true):?> · <a class="admin-footer-link" href="admin.php"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Yönetici Girişi</a><?php endif;?></span></div></footer>
<div class="menu-overlay" id="menuOverlay"><aside class="menu-drawer" role="dialog" aria-modal="true" aria-label="Ek hizmetler menüsü"><div class="menu-head"><div><strong><?= h($firma["ad"]) ?></strong><small>Size nasıl yardımcı olabiliriz?</small></div><button class="menu-close" id="menuClose" aria-label="Menüyü kapat">×</button></div><div class="menu-section-title">Otomotiv Hizmetleri</div><div class="menu-services"><button class="menu-option" data-menu-wa="valuation"><span class="glyph" aria-hidden="true">🚘</span><span class="menu-copy"><span class="menu-name">Araç Değerleme</span><span class="menu-desc">Aracınızın piyasa değeri için teklif alın.</span></span><span class="arrow" aria-hidden="true">›</span></button><button class="menu-option" data-menu-wa="appointment"><span class="glyph" aria-hidden="true">📅</span><span class="menu-copy"><span class="menu-name">Randevu Oluştur</span><span class="menu-desc">Galeri ziyareti veya test sürüşü.</span></span><span class="arrow" aria-hidden="true">›</span></button><button class="menu-option" data-menu-wa="alert"><span class="glyph" aria-hidden="true">🔔</span><span class="menu-copy"><span class="menu-name">Yeni İlan Talebi</span><span class="menu-desc">Aradığınız aracı bize bildirin.</span></span><span class="arrow" aria-hidden="true">›</span></button><button class="menu-option" data-menu-wa="portfolio"><span class="glyph" aria-hidden="true">🤝</span><span class="menu-copy"><span class="menu-name">Aracınızı Satın Alalım</span><span class="menu-desc">Satmak istediğiniz aracı paylaşın.</span></span><span class="arrow" aria-hidden="true">›</span></button></div><div class="menu-section-title">Bilgi ve Bağlantılar</div><div class="menu-services"><a class="menu-option" id="drawerBusinessLinks" href="#baglantilar"><span class="glyph" aria-hidden="true">🔗</span><span class="menu-copy"><span class="menu-name">Tüm Bağlantılarımız</span><span class="menu-desc">Mağazalarımız ve diğer kanallarımız.</span></span><span class="arrow" aria-hidden="true">›</span></a><a class="menu-option" id="drawerReviews" href="#"><span class="glyph" aria-hidden="true">⭐</span><span class="menu-copy"><span class="menu-name">Google Yorumlarımız</span><span class="menu-desc">Müşteri değerlendirmelerini görüntüleyin.</span></span><span class="arrow" aria-hidden="true">›</span></a><button class="menu-option" id="newsMenu" type="button"><span class="glyph" aria-hidden="true">📰</span><span class="menu-copy"><span class="menu-name">Emlak Gündemi</span><span class="menu-desc">Güncel haberler ve bilgilendirmeler.</span></span><span class="arrow" aria-hidden="true">›</span></button></div><div class="menu-foot">Tamburada dijital web çözümleri</div></aside></div><div class="news-overlay" id="newsOverlay"><section class="news-sheet" role="dialog" aria-modal="true" aria-labelledby="newsTitle"><div class="news-head"><div><h2 id="newsTitle">Emlak Gündemi</h2><p>Gayrimenkul dünyasından haberler</p></div><button class="news-close" id="newsClose" aria-label="Kapat">×</button></div><div class="news-filters" id="newsFilters"><button type="button" class="active" data-news-filter="Tümü">Tümü</button><button type="button" data-news-filter="Konut Piyasası">Konut Piyasası</button><button type="button" data-news-filter="Tapu ve Mevzuat">Tapu ve Mevzuat</button><button type="button" data-news-filter="Kira">Kira</button></div><div class="news-status" id="newsStatus" aria-live="polite">Haberler yükleniyor...</div><div id="newsList"></div><div class="news-warning">Haber başlıkları ilgili kaynaklara aittir. Bağlantılar harici sitelerde açılır; bilgiler resmî hukuki danışmanlık değildir.</div></section></div><div class="request-overlay" id="requestOverlay" role="presentation"><section class="request-sheet" role="dialog" aria-modal="true" aria-labelledby="requestTitle"><div class="request-head"><h2 id="requestTitle">Talep Formu</h2><button class="request-close" id="requestClose" type="button" aria-label="Kapat">×</button></div><p class="request-subtitle" id="requestSubtitle"></p><form id="requestForm"><div class="request-grid" id="requestFields"></div><button class="request-submit" type="submit">WhatsApp'tan Gönder ↗</button><p class="request-note">Bilgileriniz WhatsApp mesajı olarak hazırlanır. Göndermeden önce mesajı inceleyebilirsiniz.</p></form></section></div><div class="detail-backdrop" id="detailBackdrop" role="dialog" aria-modal="true" aria-label="İlan detayları"><div class="detail-panel"><div class="detail-toolbar"><strong>İlan Detayları</strong><button class="detail-close" id="detailClose" aria-label="Kapat">×</button></div><img class="detail-photo" id="detailPhoto" alt="Araç fotoğrafı"><div class="detail-toolbar"><span id="detailCounter"></span><div class="detail-controls"><button id="galleryPrev" aria-label="Önceki fotoğraf">‹</button><button id="galleryNext" aria-label="Sonraki fotoğraf">›</button><button id="fullPhoto">Tam Ekran ⤢</button></div></div><h2 id="detailTitle"></h2><div class="price" id="detailPrice"></div><div class="facts" id="detailFacts"></div><p id="detailDescription"></p><div class="detail-actions"><a id="detailWhatsapp" class="green" href="#">WhatsApp'tan Bu İlanı Sor</a><a id="detailExternal" href="#">İlanı Platformda Aç ↗</a></div></div></div><div class="gallery-full" id="galleryFull" role="dialog" aria-modal="true" aria-label="Tam ekran fotoğraf"><button id="fullClose">✕ Kapat</button><img id="fullImg" alt="İlan fotoğrafı"><div class="detail-controls"><button id="fullPrev">‹ Önceki</button><button id="fullNext">Sonraki ›</button></div></div><div class="popup-backdrop" id="popupBackdrop"></div><nav class="bottomnav" aria-label="Mobil menü"><a class="navitem" href="#anasayfa"><svg viewBox="0 0 24 24"><path d="m3 11 9-8 9 8v9H3zM9 20v-7h6v7"/></svg>Ana Sayfa</a><a class="navitem" href="#ilanlar"><svg viewBox="0 0 24 24"><rect x="4" y="7" width="16" height="14" rx="1"/><path d="M8 7V3h8v4M8 11h3m2 0h3M8 15h3m2 0h3"/></svg>Araçlarımız</a><a class="navitem wa" id="mobileWa" href="#"><span class="waicon"><svg viewBox="0 0 24 24"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.4 7.6L3 20.5l1.4-4.9a8.5 8.5 0 1 1 16.1-4.1Z"/><path d="M8.5 8.5c.4 3 3.1 5.6 6.1 6.2l1.2-1.3 2 .8-.3 1.8c-4.3 2-10.4-4-9.8-8.3l1.8-.3.8 2Z"/></svg></span>WhatsApp</a><a class="navitem" href="#hakkimizda"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10v.5"/></svg>Hakkımızda</a><a class="navitem" href="#iletisim"><svg viewBox="0 0 24 24"><path d="M5 3h4l2 5-2 2a16 16 0 0 0 5 5l2-2 5 2v4c0 1-1 2-2 2A16 16 0 0 1 3 5c0-1 1-2 2-2Z"/></svg>İletişim</a></nav><div class="toast" id="toast" role="status"></div>
<script>
/* FİRMA BİLGİLERİNİ BURADAN DÜZENLEYİN. Boş alanlar gizlenir. */
const firma = <?= json_encode($firma, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE) ?>;
const ilanlar = <?= json_encode($ilanlar, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE) ?>;
const $=id=>document.getElementById(id);let active=0;let timer;function toast(s){$('toast').textContent=s;$('toast').style.display='block';clearTimeout(window.toastTimer);window.toastTimer=setTimeout(()=>$('toast').style.display='none',3300)}
function setLink(id,url,warning){const a=$(id);if(!a)return;if(url){a.href=url;a.target='_blank';a.rel='noopener noreferrer'}else{a.href='#';a.addEventListener('click',e=>{e.preventDefault();toast(warning||'Bu bağlantı henüz eklenmedi.')})}}
function show(i){active=(i+ilanlar.length)%ilanlar.length;const p=ilanlar[active];$('heroImg').src=p.resim;$('heroImg').alt=p.baslik||'Araç fotoğrafı';$('heroTitle').textContent=p.baslik||'Öne Çıkan Araç';$('heroType').textContent=p.tur||'';$('heroType').hidden=!p.tur;$('heroPrice').textContent=p.fiyat||'';$('heroPrice').hidden=!p.fiyat;$('heroFacts').replaceChildren();[['Yıl:',p.konum],['KM:',p.metrekare],['Vites:',p.kat]].forEach(([icon,value])=>{if(value){const el=document.createElement('span');el.className='fact';el.textContent=icon+' '+value;$('heroFacts').append(el)}});const link=$('heroLink');link.hidden=!p.link;if(p.link){link.href=p.link;link.target='_blank';link.rel='noopener noreferrer'}$('dots').replaceChildren();ilanlar.forEach((_,j)=>{const b=document.createElement('button');b.className='dot'+(j===active?' active':'');b.setAttribute('aria-label',(j+1)+'. ilan');b.onclick=()=>{show(j);restart()};$('dots').append(b)})}
function restart(){clearInterval(timer);if(ilanlar.length>1)timer=setInterval(()=>show(active+1),6500)}$('prev').onclick=()=>{show(active-1);restart()};$('next').onclick=()=>{show(active+1);restart()};if(ilanlar.length){show(0);restart()}
function waUrl(msg){const number=firma.whatsapp.replace(/\D/g,'');return number?'https://wa.me/'+number+'?text='+encodeURIComponent(msg):''}setLink('sell',waUrl('Merhaba, aracımı satmak istiyorum. Satış süreci ve hizmetleriniz hakkında bilgi alabilir miyim?'),'WhatsApp numarası henüz eklenmedi.');setLink('buy',waUrl('Merhaba, araç satın almak istiyorum. Uygun seçenekleriniz hakkında bilgi alabilir miyim?'),'WhatsApp numarası henüz eklenmedi.');setLink('mobileWa',waUrl(("Merhaba, "+firma.ad+" hakkında bilgi almak istiyorum.")),'WhatsApp numarası henüz eklenmedi.');setLink('contactWa',waUrl('Merhaba, bilgi almak istiyorum.'));$('phoneText').textContent=firma.telefon||'Telefon bilgisi eklenecek';$('addressText').textContent=firma.adres||'Ofis adresi eklenecek';setLink('callLink',firma.telefon?'tel:'+firma.telefon.replace(/[^+\d]/g,''):'');setLink('mapLink',firma.harita);setLink('reviewLink',firma.googleYorum);$('year').textContent=new Date().getFullYear();
const popupBackdrop=$('popupBackdrop');
function closePopup(){document.querySelectorAll('.popup-section.is-open').forEach(el=>el.classList.remove('is-open'));popupBackdrop.classList.remove('visible');document.body.classList.remove('popup-open')}
function openPopup(id){closePopup();const el=$(id);if(!el)return;el.classList.add('is-open');popupBackdrop.classList.add('visible');document.body.classList.add('popup-open');el.scrollTop=0}
document.querySelectorAll('.bottomnav a[href="#hakkimizda"],.bottomnav a[href="#iletisim"]').forEach(a=>a.addEventListener('click',e=>{if(window.matchMedia('(max-width:720px)').matches){e.preventDefault();openPopup(a.getAttribute('href').slice(1))}}));
document.querySelectorAll('.popup-close').forEach(b=>b.addEventListener('click',closePopup));popupBackdrop.addEventListener('click',closePopup);document.addEventListener('keydown',e=>{if(e.key==='Escape')closePopup()});
document.querySelectorAll('.bottomnav a[href^="#"]:not([href="#hakkimizda"]):not([href="#iletisim"])').forEach(a=>a.addEventListener('click',closePopup));

let currentFilter='Tümü',galleryIndex=0;
const visibleListings=()=>ilanlar.map((p,i)=>({...p,_index:i})).filter(p=>currentFilter==='Tümü'||(currentFilter==='Konut'?(p.kategori||'Konut')==='Konut':currentFilter==='Arsa'?p.kategori==='Arsa':p.tur===currentFilter));
const oldShow=show;
show=function(i){
 const visible=visibleListings();
 if(!visible.length){$('heroImg').removeAttribute('src');$('heroTitle').textContent='Bu kategoride ilan bulunmuyor';$('heroFacts').replaceChildren();$('heroPrice').textContent='';$('heroType').hidden=true;$('heroLink').hidden=true;$('heroAsk').hidden=true;$('dots').replaceChildren();return;}
 active=(i+visible.length)%visible.length;
 const idx=visible[active]._index;
 oldShow(idx); active=(i+visible.length)%visible.length;
 $('heroAsk').hidden=false;
 $('dots').replaceChildren();
 visible.forEach((p,j)=>{const b=document.createElement('button');b.className='dot'+(j===active?' active':'');b.setAttribute('aria-label',(j+1)+'. ilan');b.onclick=()=>{show(j);restart()};$('dots').append(b)});
};
restart=function(){clearInterval(timer);if(visibleListings().length>1)timer=setInterval(()=>show(active+1),6500)};
$('prev').onclick=()=>{show(active-1);restart()};
$('next').onclick=()=>{show(active+1);restart()};
document.querySelectorAll('.filterbtn').forEach(b=>b.addEventListener('click',()=>{
 currentFilter=b.dataset.filter;document.querySelectorAll('.filterbtn').forEach(x=>x.classList.toggle('selected',x===b));show(0);restart();
}));
const currentProperty=()=>visibleListings()[active];
const photos=p=>(Array.isArray(p.fotograflar)&&p.fotograflar.length?p.fotograflar:[p.resim]).filter(Boolean);
function displayPhoto(){
 const p=currentProperty();if(!p)return;const pics=photos(p);
 if(!pics.length)return;galleryIndex=(galleryIndex+pics.length)%pics.length;
 $('detailPhoto').src=pics[galleryIndex];$('detailCounter').textContent=(galleryIndex+1)+' / '+pics.length;
 $('fullImg').src=pics[galleryIndex];
}
function detailOpen(){
 const p=currentProperty();if(!p)return;galleryIndex=0;
 $('detailTitle').textContent=p.baslik||'Gayrimenkul';
 $('detailPrice').textContent=p.fiyat||'';$('detailPrice').hidden=!p.fiyat;
 $('detailDescription').textContent=p.aciklama||'';$('detailDescription').hidden=!p.aciklama;
 $('detailFacts').replaceChildren();
 [['Yıl:',p.konum],['KM:',p.metrekare],['Vites:',p.kat],['🚪',p.oda],['#',p.ilanNo]].forEach(([icon,value])=>{if(value){const e=document.createElement('span');e.className='fact';e.textContent=icon+' '+value;$('detailFacts').append(e)}});
 const message='Merhaba, '+(p.ilanNo?'#'+p.ilanNo+' numaralı ':'')+(p.baslik||'gayrimenkul')+' ilanınız hakkında bilgi almak istiyorum.'+(p.link?' İlan: '+p.link:'');
 const url=waUrl(message);$('detailWhatsapp').href=url||'#';
 $('detailWhatsapp').onclick=url?null:(e=>{e.preventDefault();toast('WhatsApp numarası henüz eklenmedi.')});
 $('detailExternal').hidden=!p.link;if(p.link){$('detailExternal').href=p.link;$('detailExternal').target='_blank';$('detailExternal').rel='noopener noreferrer'}
 displayPhoto();$('detailBackdrop').classList.add('open');document.body.classList.add('popup-open');
}
function detailClose(){$('detailBackdrop').classList.remove('open');$('galleryFull').classList.remove('open');document.body.classList.remove('popup-open')}
$('heroAsk').onclick=()=>{const p=currentProperty();if(!p)return;const msg='Merhaba, '+(p.ilanNo?'#'+p.ilanNo+' numaralı ':'')+(p.baslik||'gayrimenkul')+' ilanınız hakkında bilgi almak istiyorum.'+(p.link?' İlan bağlantısı: '+p.link:'');const url=waUrl(msg);if(url)window.open(url,'_blank','noopener,noreferrer');else toast('WhatsApp numarası henüz eklenmedi.')};$('heroPhotoButton').onclick=detailOpen;
$('detailClose').onclick=detailClose;
$('detailBackdrop').addEventListener('click',e=>{if(e.target===$('detailBackdrop'))detailClose()});
$('galleryPrev').onclick=()=>{galleryIndex--;displayPhoto()};
$('galleryNext').onclick=()=>{galleryIndex++;displayPhoto()};
$('fullPhoto').onclick=()=>{$('galleryFull').classList.add('open');displayPhoto()};
$('detailPhoto').onclick=()=>$('fullPhoto').click();
$('fullClose').onclick=()=>{$('galleryFull').classList.remove('open')};
$('fullPrev').onclick=()=>{galleryIndex--;displayPhoto()};
$('fullNext').onclick=()=>{galleryIndex++;displayPhoto()};
document.addEventListener('keydown',e=>{if(e.key==='Escape')detailClose()});
function refreshBusiness(){
 const number=(firma.whatsapp||'').replace(/\D/g,'');
 const assign=(id,url)=>{const a=$(id);if(!a)return;a.href=url||'#';a.onclick=url?null:(e=>{e.preventDefault();toast('Bu bağlantı henüz eklenmedi.')})};
 assign('sell',waUrl('Merhaba, aracımı satmak istiyorum. Satış süreci hakkında bilgi alabilir miyim?'));
 assign('buy',waUrl('Merhaba, araç satın almak istiyorum. Uygun seçenekleriniz hakkında bilgi alabilir miyim?'));
 assign('mobileWa',waUrl(("Merhaba, "+firma.ad+" hakkında bilgi almak istiyorum.")));
 assign('contactWa',waUrl('Merhaba, bilgi almak istiyorum.'));

 $('phoneText').textContent=firma.telefon||'Telefon bilgisi eklenecek';
 $('addressText').textContent=firma.adres||'Ofis adresi eklenecek';
 assign('callLink',firma.telefon?'tel:'+firma.telefon.replace(/[^+\d]/g,''):'');
 assign('mapLink',firma.harita);assign('reviewLink',firma.googleYorum);
}
refreshBusiness();if(ilanlar.length){show(0);restart();}


const menuMessages={
 valuation:'Merhaba, aracımın güncel piyasa değeri hakkında bilgi almak istiyorum. Yardımcı olabilir misiniz?',
 appointment:("Merhaba, "+firma.ad+" ile görüşme veya test sürüşü için randevu oluşturmak istiyorum. Uygun gün ve saatlerinizi öğrenebilir miyim?"),
 alert:'Merhaba, aradığım özelliklerde yeni araç ilanlarından haberdar olmak istiyorum. İhtiyaçlarımı paylaşabilir miyim?',
 portfolio:'Merhaba, satılık veya kiralık aracımı portföyünüze sunmak istiyorum. Süreç hakkında bilgi alabilir miyim?'
};
function menuOpen(){document.getElementById('menuOverlay').classList.add('open');document.getElementById('menuToggle').setAttribute('aria-expanded','true')}
function menuClose(){document.getElementById('menuOverlay').classList.remove('open');document.getElementById('menuToggle').setAttribute('aria-expanded','false')}
document.getElementById('menuToggle').addEventListener('click',menuOpen);
document.getElementById('menuClose').addEventListener('click',menuClose);
document.getElementById('menuOverlay').addEventListener('click',e=>{if(e.target.id==='menuOverlay')menuClose()});
document.addEventListener('keydown',e=>{if(e.key==='Escape')menuClose()});
const vehicleFields=[['marka','Marka / model','text'],['yil','Model yılı','number',null,false],['km','Kilometre','number',null,false],['yakit','Yakıt','select',['Belirtilmedi','Benzin','Dizel','Hibrit','Elektrik','LPG']],['vites','Vites','select',['Belirtilmedi','Otomatik','Manuel']],['not','Ek bilgi','textarea',null,false]];
const requestTypes={
buyLead:{title:'Araç Almak İstiyorum',subtitle:'Aradığınız aracı ve bütçenizi paylaşın.',fields:[['marka','Marka / model','text'],['butce','Bütçe (TL)','text',null,false],['yakit','Yakıt','select',['Fark etmez','Benzin','Dizel','Hibrit','Elektrik','LPG']],['vites','Vites','select',['Fark etmez','Otomatik','Manuel']],['not','Ek bilgi','textarea',null,false]]},
sellLead:{title:'Araç Satmak İstiyorum',subtitle:'Aracınız hakkında bilgi verin, görüşelim.',fields:vehicleFields},
rentLead:{title:'Takas Yapmak İstiyorum',subtitle:'Mevcut aracınızı ve almak istediğiniz aracı belirtin.',fields:[['marka','Mevcut marka / model','text'],['yil','Model yılı','number',null,false],['km','Kilometre','number',null,false],['hedef','Almak istediğiniz araç','text'],['not','Ek bilgi','textarea',null,false]]},
valuation:{title:'Araç Değerleme Talebi',subtitle:'Aracınız için fiyat teklifi isteyin.',fields:vehicleFields},
appointment:{title:'Randevu / Test Sürüşü Talebi',subtitle:'Tercih ettiğiniz gün ve saati paylaşın. Randevu galeri onayıyla kesinleşir.',fields:[['konu','Görüşme konusu','select',['Galeri ziyareti','Test sürüşü','Araç satışı','Takas']],['tarih','Tercih edilen tarih','date'],['saat','Tercih edilen saat','time'],['not','İlgilendiğiniz araç','textarea',null,false]]},
alert:{title:'Araç Arıyorum',subtitle:'Aradığınız özellikleri paylaşın.',fields:[['marka','Marka / model','text'],['butce','Bütçe (TL)','text',null,false],['not','Diğer tercihler','textarea',null,false]]},
portfolio:{title:'Aracınızı Bize Sunun',subtitle:'Satmak istediğiniz aracı tanıtın.',fields:vehicleFields}
};
let requestType=null;
function addRequestField(parent,key,label,type,options,required=true){
 const box=document.createElement('div');box.className='request-field'+(['konum','not','adsoyad','telefon'].includes(key)?' wide':'');
 const lbl=document.createElement('label');lbl.htmlFor='req_'+key;lbl.textContent=label+(required?' *':'');
 let el;
 if(type==='select'){el=document.createElement('select');options.forEach(option=>{const o=document.createElement('option');o.value=option;o.textContent=option;el.append(o)})}
 else if(type==='textarea'){el=document.createElement('textarea');el.maxLength=500}
 else{el=document.createElement('input');el.type=type;if(type==='number'){el.min='0';el.step='any'}}
 el.id='req_'+key;el.name=key;el.required=required;el.autocomplete=key==='adsoyad'?'name':key==='telefon'?'tel':'off';
 if(type==='text'&&key==='konum')el.placeholder='Örn. Çanakkale / Merkez';
 if(key==='telefon'){el.type='tel';el.inputMode='tel';el.placeholder='05xx xxx xx xx';el.pattern='[+0-9 ()-]{10,20}'}
 box.append(lbl,el);parent.append(box);
}
function requestOpen(type){
 const config=requestTypes[type];if(!config)return;
 requestType=type;menuClose();
 document.getElementById('requestTitle').textContent=config.title;
 document.getElementById('requestSubtitle').textContent=config.subtitle;
 const fields=document.getElementById('requestFields');fields.replaceChildren();
 addRequestField(fields,'adsoyad','Ad Soyad','text');
 addRequestField(fields,'telefon','Telefon','tel',null,false);
 config.fields.forEach(([key,label,kind,options,required])=>addRequestField(fields,key,label,kind,options,required!==false));
 document.getElementById('requestOverlay').classList.add('open');document.body.style.overflow='hidden';
 const hint=document.createElement('p');hint.className='request-field wide';hint.textContent='Bilgileriniz WhatsApp mesajına dönüştürülür; göndermeden önce kontrol edebilirsiniz.';fields.append(hint);fields.querySelector('input')?.focus({preventScroll:true});
}
function requestClose(){document.getElementById('requestOverlay').classList.remove('open');document.body.style.overflow=''}
document.querySelectorAll('[data-menu-wa]').forEach(button=>button.addEventListener('click',()=>requestOpen(button.dataset.menuWa)));
document.getElementById('requestClose').addEventListener('click',requestClose);
document.getElementById('requestOverlay').addEventListener('click',e=>{if(e.target.id==='requestOverlay')requestClose()});
document.addEventListener('keydown',e=>{if(e.key==='Escape')requestClose()});
document.getElementById('requestForm').addEventListener('submit',e=>{
 e.preventDefault();if(!requestType)return;
 const form=e.currentTarget;if(!form.reportValidity())return;
 const fields=new FormData(form);const cfg=requestTypes[requestType];
 const lines=['Merhaba, '+cfg.title+' için bilgi almak istiyorum.',''];
 [['adsoyad','Ad Soyad'],['telefon','Telefon'],...cfg.fields.map(x=>[x[0],x[1]])].forEach(([key,label])=>{
 const value=String(fields.get(key)||'').trim();if(value)lines.push(label+': '+value);
 });
 const url=waUrl(lines.join('\n'));
 if(!url){toast('Önce yönetim ekranından WhatsApp numarasını ekleyin.');return}
 const a=document.createElement('a');a.href=url;a.target='_blank';a.rel='noopener noreferrer';document.body.append(a);a.click();a.remove();requestClose();
});
document.getElementById('drawerReviews').addEventListener('click',e=>{
 const url=firma.googleYorum;
 if(!url){e.preventDefault();toast('Google yorum bağlantısı henüz eklenmedi.');return}
 e.currentTarget.href=url;e.currentTarget.target='_blank';e.currentTarget.rel='noopener noreferrer';menuClose();
});

// İlan fotoğrafında sağa/sola kaydırma; dikey sayfa kaydırmayı engellemez.
(()=>{
 const area=document.querySelector('.hero .photo');
 const imageButton=document.getElementById('heroPhotoButton');
 if(!area||!imageButton)return;
 let startX=0,startY=0,tracking=false,suppressClick=false;
 area.addEventListener('touchstart',e=>{
   if(e.touches.length!==1||e.target.closest('.arrows'))return;
   startX=e.touches[0].clientX;startY=e.touches[0].clientY;tracking=true;
 },{passive:true});
 area.addEventListener('touchend',e=>{
   if(!tracking||!e.changedTouches.length)return;
   tracking=false;
   const dx=e.changedTouches[0].clientX-startX;
   const dy=e.changedTouches[0].clientY-startY;
   if(Math.abs(dx)<45||Math.abs(dx)<Math.abs(dy)*1.25)return;
   suppressClick=true;
   if(visibleListings().length>1){show(active+(dx<0?1:-1));restart()}
   setTimeout(()=>{suppressClick=false},350);
 },{passive:true});
 area.addEventListener('touchcancel',()=>tracking=false,{passive:true});
 imageButton.addEventListener('click',e=>{
   if(suppressClick){e.stopImmediatePropagation();e.preventDefault();suppressClick=false}
 },true);
 // Masaüstünde de fareyle sürükleme desteklenir.
 let mouseX=null;
 area.addEventListener('mousedown',e=>{if(e.button===0&&!e.target.closest('.arrows'))mouseX=e.clientX});
 window.addEventListener('mouseup',e=>{
   if(mouseX===null)return;
   const dx=e.clientX-mouseX;mouseX=null;
   if(Math.abs(dx)<55)return;
   suppressClick=true;
   if(visibleListings().length>1){show(active+(dx<0?1:-1));restart()}
   setTimeout(()=>suppressClick=false,350);
 });
})();

// Emlak Gündemi: GitHub Actions tarafından üretilen yerel news.json dosyasını okur.
const newsOverlay=document.getElementById('newsOverlay');
let newsItems=[],newsFilter='Tümü';
function closeNews(){newsOverlay.classList.remove('open')}
function showNews(){
 const container=document.getElementById('newsList');container.replaceChildren();
 const filtered=newsItems.filter(n=>newsFilter==='Tümü'||n.category===newsFilter);
 document.getElementById('newsStatus').textContent=filtered.length?filtered.length+' haber gösteriliyor':'';
 if(!filtered.length){const empty=document.createElement('div');empty.className='news-empty';empty.textContent=newsItems.length?'Bu kategoride henüz haber bulunmuyor.':'Henüz güncel haber yüklenmedi. Yayınlanan sitede otomatik haber güncellemesini etkinleştirmek için GitHub Actions iş akışını çalıştırın.';container.append(empty);return}
 filtered.forEach(n=>{
  if(!n.title||!/^https:\/\//.test(n.url||''))return;
  const card=document.createElement('article');card.className='news-card';
  const meta=document.createElement('div');meta.className='news-source';meta.textContent=[n.category,n.source,n.date].filter(Boolean).join(' · ');
  const title=document.createElement('h3');title.textContent=n.title;
  const link=document.createElement('a');link.href=n.url;link.target='_blank';link.rel='noopener noreferrer';link.textContent='Haberin Kaynağına Git ↗';
  card.append(meta,title,link);container.append(card)
 });
}
async function openNews(){
 menuClose();newsOverlay.classList.add('open');document.getElementById('newsStatus').textContent='Haberler yükleniyor...';
 try{const response=await fetch('news.json',{cache:'no-store'});if(!response.ok)throw new Error('Haber dosyası yok');const data=await response.json();newsItems=Array.isArray(data.items)?data.items:[];showNews();if(data.updated_at)document.getElementById('newsStatus').textContent+=(newsItems.length?' · ':'')+'Son güncelleme: '+data.updated_at.slice(0,10)}
 catch(e){newsItems=[];showNews()}
}
document.getElementById('newsMenu').addEventListener('click',openNews);
document.getElementById('newsClose').addEventListener('click',closeNews);
newsOverlay.addEventListener('click',e=>{if(e.target===newsOverlay)closeNews()});
document.querySelectorAll('[data-news-filter]').forEach(btn=>btn.addEventListener('click',()=>{newsFilter=btn.dataset.newsFilter;document.querySelectorAll('[data-news-filter]').forEach(b=>b.classList.toggle('active',b===btn));showNews()}));
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeNews()});

// Yönetim ekranından tanımlanan çok sektörlü bağlantılar.
function renderBusinessLinks(){
 const root=document.getElementById('businessLinks');if(!root)return;root.replaceChildren();
 const items=Array.isArray(firma.baglantilar)?firma.baglantilar:[];
 const valid=items.filter(item=>{try{const u=new URL(item.url);return item.baslik&&['https:','http:'].includes(u.protocol)}catch(e){return false}});
 const section=document.getElementById('baglantilar');section.hidden=!valid.length;
 valid.forEach(item=>{const a=document.createElement('a');a.className='business-link';a.href=item.url;a.target='_blank';a.rel='noopener noreferrer';
 const icon=document.createElement('span');icon.className='business-link-icon';icon.textContent=item.ikon||'🔗';
 const copy=document.createElement('span');copy.className='business-link-text';const name=document.createElement('strong');name.textContent=item.baslik;const desc=document.createElement('small');desc.textContent=item.aciklama||'Bağlantıyı aç';copy.append(name,desc);
 const arrow=document.createElement('span');arrow.className='business-link-arrow';arrow.textContent='↗';a.append(icon,copy,arrow);root.append(a)});
 const drawer=document.getElementById('drawerBusinessLinks');if(drawer)drawer.hidden=!valid.length;
}
renderBusinessLinks();
document.getElementById('drawerBusinessLinks')?.addEventListener('click',()=>{if(typeof menuClose==='function')menuClose()});
</script></body></html>