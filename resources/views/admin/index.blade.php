<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Absensi Siswa | SMPN 3 Kragilan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--navy:#142746;--navy-deep:#0e203b;--blue:#1268e8;--blue-light:#eaf3ff;--ink:#172943;--muted:#728198;--line:#e8edf4;--canvas:#f4f7fc;--side:250px}
        *{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}.icon{width:20px;height:20px;flex:0 0 20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        .sidebar{position:fixed;inset:0 auto 0 0;z-index:1040;width:var(--side);display:flex;flex-direction:column;padding:19px 13px;background:linear-gradient(180deg,var(--navy),var(--navy-deep));color:#fff;transition:width .22s ease,transform .22s ease;overflow:hidden}.brand{height:76px;display:flex;align-items:center;gap:12px;padding:0 9px;margin-bottom:19px;text-decoration:none;color:#fff;white-space:nowrap}.brand-logo-frame{position:relative;display:block;width:50px;height:50px;flex:0 0 50px;overflow:hidden;border:2px solid #ffffffd9;border-radius:50%;background:#071321;box-shadow:0 6px 17px #06152a70}.brand-logo-frame img{position:absolute;left:-25%;top:-25%;width:150%;height:150%;object-fit:cover}.brand-title{font-size:14px;font-weight:800;line-height:1.3}.brand-title small{display:block;margin-top:4px;color:#a9bfdf;font-size:10px;font-weight:550;letter-spacing:.12em}.nav-caption{padding:7px 12px 8px;color:#96aac8;font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;white-space:nowrap}.side-nav{display:grid;gap:4px}.side-link{display:flex;align-items:center;gap:12px;min-height:43px;padding:0 12px;border-radius:11px;color:#c6d4e8;text-decoration:none;font-size:12px;font-weight:620;white-space:nowrap;transition:background .16s,color .16s}.side-link:hover{background:#ffffff12;color:#fff}.side-link.active{background:linear-gradient(100deg,#1476ff,#0756d5);color:white;box-shadow:0 6px 17px #0955c655}.side-link .icon{width:18px;height:18px;flex-basis:18px}.sidebar-bottom{margin-top:auto;padding-top:13px;border-top:1px solid #ffffff20}.sidebar-bottom form{margin:0}.logout{width:100%;border:0;background:transparent;text-align:left}
        .app-main{min-height:100vh;margin-left:var(--side);transition:margin-left .22s ease}.topbar{position:sticky;top:0;z-index:1020;height:70px;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:0 clamp(16px,2vw,28px);border-bottom:1px solid var(--line);background:#ffffffed;backdrop-filter:blur(12px)}.top-left,.top-right{display:flex;align-items:center;gap:12px}.menu-toggle{display:grid;place-items:center;width:39px;height:39px;border:1px solid var(--line);border-radius:13px;background:#fff;color:#354762}.menu-toggle:hover{color:var(--blue);background:#f5f8ff}.menu-toggle .icon{width:21px;height:21px}.page-title{font-size:17px;font-weight:780;letter-spacing:-.025em;line-height:1.15}.page-kicker{margin-top:4px;color:#61718a;font-size:11px}.top-pill{display:flex;align-items:center;gap:8px;min-height:40px;padding:0 13px;border:1px solid #e8edf4;border-radius:999px;background:#fff;color:#34445c;font-size:11px;font-weight:700;white-space:nowrap}.top-pill .icon{width:16px;height:16px;flex-basis:16px;color:#63748d}.profile-wrap{position:relative}.profile-button{display:flex;align-items:center;gap:8px;min-height:42px;padding:3px 9px 3px 4px;border:1px solid #e8edf4;border-radius:999px;background:#fff;color:var(--ink);font-size:11px;font-weight:750}.avatar{display:grid;place-items:center;width:33px;height:33px;border-radius:50%;background:linear-gradient(145deg,#dff0ff,#75b8ff);color:#113767;font-weight:850}.profile-button .icon{width:14px;height:14px}.profile-menu{position:absolute;top:calc(100% + 7px);right:0;z-index:2;min-width:150px;padding:6px;border:1px solid var(--line);border-radius:11px;background:#fff;box-shadow:0 10px 28px #10274620}.profile-menu button{width:100%;padding:8px 10px;border:0;border-radius:7px;background:#fff;color:#a23b3b;text-align:left;font-size:12px}.profile-menu button:hover{background:#fff0f0}
        .content{max-width:1550px;margin:auto;padding:22px clamp(16px,2vw,28px) 44px}.hero{position:relative;min-height:166px;display:flex;align-items:center;overflow:hidden;margin-bottom:18px;padding:24px 30px;border-radius:21px;background:linear-gradient(105deg,#0866e9 0%,#2788ef 58%,#69b5f1 100%);color:#fff;box-shadow:0 12px 28px #1170da27}.hero:before,.hero:after{position:absolute;content:"";border-radius:50%;background:#ffffff10}.hero:before{width:300px;height:300px;right:10%;top:-190px}.hero:after{width:230px;height:230px;right:34%;bottom:-200px}.hero-copy{position:relative;z-index:1;max-width:660px}.hero-eyebrow{margin-bottom:8px;color:#d9ecff;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.hero h1{margin:0;font-size:clamp(24px,3vw,34px);font-weight:850;letter-spacing:-.035em}.hero p{margin:7px 0 0;color:#e8f4ff;font-size:13px}.hero-art{position:absolute;right:20px;bottom:0;width:min(40%,390px);height:160px;opacity:.98}.dashboard-grid{display:grid;grid-template-columns:minmax(290px,.95fr) minmax(0,1.45fr);gap:15px;align-items:stretch}.metric-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px;margin-bottom:14px}.analytics-grid{grid-template-columns:minmax(0,1.4fr) minmax(280px,.9fr)}.metric-card{min-height:130px;padding:15px 16px;border:1px solid #edf0f5;border-radius:17px;background:#fff;box-shadow:0 6px 20px #122b4e0b}.metric-icon{display:grid;place-items:center;width:35px;height:35px;margin-bottom:10px;border-radius:50%;background:#eaf3ff;color:#1470ec}.metric-icon.green{background:#e5f8ed;color:#11a65a}.metric-icon.amber{background:#fff3dc;color:#ec9d00}.metric-icon.red{background:#ffebeb;color:#e74343}.metric-value{font-size:25px;line-height:1.1;font-weight:850;letter-spacing:-.04em}.metric-label{margin-top:4px;color:#627189;font-size:11px}.panel{padding:17px;border:1px solid #edf0f5;border-radius:18px;background:#fff;box-shadow:0 6px 22px #122b4e0b}.panel-heading{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:13px}.panel-title{display:flex;align-items:center;gap:9px;margin:0;font-size:15px;font-weight:790;letter-spacing:-.02em}.panel-title .icon{color:#1672ed}.panel-subtitle{margin:4px 0 0 29px;color:var(--muted);font-size:10px}.view-all{display:inline-flex;align-items:center;gap:5px;color:#1369df;text-decoration:none;font-size:10px;font-weight:750;white-space:nowrap}.view-all:hover{text-decoration:underline}.table-responsive{border:1px solid #edf0f5;border-radius:11px}.table{margin:0}.table>:not(caption)>*>*{padding:9px 10px;border-bottom-color:#f0f2f6;vertical-align:middle}.table thead th{background:#f5f7fc;color:#62718a;font-size:9px;font-weight:800;white-space:nowrap}.table tbody td{font-size:10px}.table tbody tr:last-child td{border-bottom:0}.activity-dot{display:inline-block;width:7px;height:7px;margin-right:7px;border-radius:50%;background:#16b56a}.status-tag{display:inline-flex;padding:4px 8px;border-radius:999px;background:#def7e9;color:#078849;font-size:9px;font-weight:750}.status-tag.late{background:#fff2d8;color:#a35e00}.status-tag.other{background:#edf2fa;color:#50627a}.empty-state{padding:28px 10px!important;color:var(--muted);text-align:center}.section-anchor{scroll-margin-top:85px}.lower-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(300px,.85fr);gap:15px;margin-top:15px}.card-box{padding:19px;border:1px solid #edf0f5;border-radius:17px;background:white;box-shadow:0 6px 22px #122b4e09}.section-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:14px}.section-heading h2{margin:0;font-size:15px;font-weight:800}.section-heading p{margin:4px 0 0;color:var(--muted);font-size:11px}.form-control,.form-select{border-color:#dfe6ef;border-radius:8px;font-size:12px}.form-control:focus,.form-select:focus{border-color:#82b4ff;box-shadow:0 0 0 .18rem #1268e822}.form-label{margin-bottom:5px;color:#556783;font-size:10px;font-weight:700}.btn-primary{--bs-btn-bg:#1268e8;--bs-btn-border-color:#1268e8;--bs-btn-hover-bg:#0b57ca;--bs-btn-hover-border-color:#0b57ca}.btn{border-radius:8px;font-size:12px;font-weight:650}.student-editor{padding:11px 0;border-bottom:1px solid #edf0f5}.student-editor:last-child{border-bottom:0}.subtle{color:var(--muted)}.class-row{padding:11px 0;border-top:1px solid #edf0f5}.alert{border-radius:11px;font-size:12px}.search-form{max-width:400px}.qr-alert{display:flex;align-items:center;gap:15px;margin-bottom:15px;padding:14px;border:1px solid #d7eddf;border-radius:14px;background:#f0fff5;font-size:12px}
        body.sidebar-collapsed .sidebar{width:78px}body.sidebar-collapsed .app-main{margin-left:78px}body.sidebar-collapsed .brand{justify-content:center;padding:0}body.sidebar-collapsed .brand-title,body.sidebar-collapsed .nav-caption,body.sidebar-collapsed .side-link .link-label{display:none}body.sidebar-collapsed .side-link{justify-content:center;padding:0}
        .sidebar-backdrop{display:none}.loading-overlay{position:fixed;inset:0;z-index:2000;display:grid;place-items:center;background:#f5f8fdee;backdrop-filter:blur(5px);opacity:0;visibility:hidden;transition:opacity .24s ease,visibility .24s ease}.loading-card{display:grid;justify-items:center;gap:11px;padding:23px 28px;border:1px solid #e7edf5;border-radius:18px;background:#fff;box-shadow:0 18px 55px #102a5624;color:var(--ink);font-size:12px;font-weight:700}.loading-logo{width:54px;height:54px;border:2px solid #e8f0fb;border-radius:50%;object-fit:cover}.loading-spinner{width:25px;height:25px;border:3px solid #dce9fb;border-top-color:var(--blue);border-radius:50%;animation:spin .75s linear infinite}body.is-loading .loading-overlay{opacity:1;visibility:visible}.content{animation:page-fade .42s ease both}.section-transition{animation:section-fade .42s ease both}@keyframes spin{to{transform:rotate(360deg)}}@keyframes page-fade{from{opacity:0;transform:translateY(7px)}to{opacity:1;transform:translateY(0)}}@keyframes section-fade{from{opacity:.55;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
        @media(max-width:1050px){.metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-grid{grid-template-columns:1fr}.hero-art{width:38%}.lower-grid{grid-template-columns:1fr}}
        @media(max-width:767.98px){.sidebar{width:270px;transform:translateX(-100%);box-shadow:18px 0 40px #102a5630}.app-main,body.sidebar-collapsed .app-main{margin-left:0}.topbar{height:62px;padding:0 13px}.page-title{font-size:14px}.page-kicker{font-size:9px}.top-pill{min-height:35px;padding:0 8px;font-size:9px}.top-pill.date-pill{display:none}.profile-button{padding-right:7px}.profile-button .admin-label,.profile-button>.icon{display:none}.content{padding:15px 12px 30px}.hero{min-height:150px;padding:20px;border-radius:17px}.hero-art{right:-35px;width:50%;opacity:.68}.hero h1{max-width:250px;font-size:25px}.hero p{max-width:270px;font-size:11px}.metric-grid{gap:8px}.metric-card{min-height:115px;padding:13px}.metric-icon{width:31px;height:31px;margin-bottom:8px}.metric-value{font-size:23px}.panel{padding:13px}.table>:not(caption)>*>*{padding:8px 7px}.table tbody td{font-size:9px}.side-link.active:before{left:0}body.mobile-nav-open .sidebar{transform:translateX(0)}body.mobile-nav-open .sidebar-backdrop{position:fixed;inset:0;z-index:1030;display:block;background:#08172db0}body.sidebar-collapsed .sidebar{width:270px}body.sidebar-collapsed .brand{justify-content:flex-start;padding:0 9px}body.sidebar-collapsed .brand-title,body.sidebar-collapsed .nav-caption,body.sidebar-collapsed .side-link .link-label{display:block}body.sidebar-collapsed .side-link{justify-content:flex-start;padding:0 12px}}
        @media(max-width:390px){.top-right{gap:6px}.top-pill.time-pill{display:none}.hero-art{width:58%;right:-55px}.metric-label{font-size:10px}}
        [data-page-view][hidden]{display:none!important}.side-nav button.side-link{width:100%;border:0;background:transparent;font-family:inherit;text-align:left;cursor:pointer}.page-view-active{animation:section-fade .24s ease both}.lower-grid.one-page{grid-template-columns:minmax(0,1fr)}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition:none!important;animation-duration:.01ms!important;animation-iteration-count:1!important}}
    .calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));border-top:1px solid var(--line);border-left:1px solid var(--line);border-radius:10px;overflow:hidden}.calendar-weekday{padding:9px 10px;background:#f5f7fc;color:#61718a;text-align:center;font-size:10px;font-weight:800;border-right:1px solid var(--line);border-bottom:1px solid var(--line)}.calendar-cell{display:flex;flex-direction:column;gap:5px;min-height:82px;padding:8px;border:0;border-right:1px solid var(--line);border-bottom:1px solid var(--line);background:#fff;text-align:left;cursor:pointer}.calendar-cell.is-today{background:#f0f7ff;box-shadow:inset 0 0 0 2px #77adf2}.calendar-cell.has-national:not(.is-today){background:#fff1f1}.calendar-cell.has-school:not(.is-today){background:#fff6e8}.calendar-cell.has-national.has-school:not(.is-today){background:linear-gradient(135deg,#fff1f1 0 50%,#fff6e8 50%)}.calendar-cell.is-empty{background:#f9fbfe}.calendar-date{font-size:12px;font-weight:800;color:var(--ink)}.calendar-count{font-size:9px;font-weight:700;white-space:nowrap}.holiday-pill{display:block;max-width:100%;overflow:hidden;font-size:8px;font-weight:800;text-overflow:ellipsis;white-space:nowrap}.holiday-pill.holiday-national{color:#b42318}.holiday-pill.holiday-school{color:#b65d00}.holiday-summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:15px 0}.holiday-summary-card{padding:12px;border:1px solid #e7edf5;border-radius:12px;background:#f8fbff}.holiday-summary-card strong{display:block;font-size:18px}.holiday-summary-card span{color:var(--muted);font-size:10px}.holiday-legend{display:flex;flex-wrap:wrap;gap:13px;font-size:10px;color:var(--muted)}.holiday-legend i{display:inline-block;width:9px;height:9px;margin-right:5px;border-radius:50%}.holiday-row{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding:9px 0;border-bottom:1px solid #edf0f5;font-size:11px}.holiday-row:last-child{border-bottom:0}.holiday-national{color:#b42318}.holiday-school{color:#b65d00}@media(max-width:767.98px){.calendar-cell{min-height:64px;padding:5px 3px;gap:3px}.calendar-weekday{padding:7px 2px;font-size:9px}.calendar-count{font-size:7px}.calendar-date{font-size:10px}.holiday-pill{font-size:6px}.holiday-summary-grid{grid-template-columns:1fr}}
        .holiday-page{border:0!important;padding:0!important;background:transparent!important;box-shadow:none!important}.holiday-hero{position:relative;isolation:isolate;min-height:132px;display:flex;align-items:center;gap:20px;overflow:hidden;margin-bottom:16px;padding:22px 25px;border:1px solid #cbdcff;border-radius:19px;background:linear-gradient(100deg,#dceaff 0%,#e9f2ff 58%,#bfd9ff 100%);box-shadow:0 8px 20px #2a68c31a}.holiday-hero:after{position:absolute;z-index:-1;right:8%;bottom:-74px;width:380px;height:145px;content:"";background:linear-gradient(180deg,#ffffff00,#a8c8f5aa);clip-path:polygon(0 44%,15% 40%,22% 12%,29% 45%,45% 37%,54% 0,62% 42%,77% 35%,84% 9%,91% 41%,100% 35%,100% 100%,0 100%)}.holiday-hero-icon{display:grid;place-items:center;flex:0 0 92px;height:92px;border-radius:50%;background:#ffffffa8;color:#1165df}.holiday-hero-icon svg{width:52px;height:52px;fill:none;stroke:currentColor;stroke-width:2}.holiday-hero-copy{position:relative;z-index:1}.holiday-hero-copy h1{margin:0;color:#112b56;font-size:clamp(23px,2.5vw,34px);font-weight:850;letter-spacing:-.035em}.holiday-hero-copy p{margin:5px 0 0;color:#164782;font-size:16px}.holiday-hero-art{position:absolute;z-index:-1;right:15%;bottom:0;width:300px;height:100%;opacity:.35}.art-cloud{position:absolute;bottom:41px;width:74px;height:25px;border-radius:50px;background:#fff}.art-cloud:before,.art-cloud:after{position:absolute;bottom:5px;width:34px;height:34px;border-radius:50%;background:#fff;content:""}.art-cloud:before{left:12px}.art-cloud:after{left:35px;width:28px;height:28px}.cloud-one{left:5px}.cloud-two{right:10px;bottom:55px;transform:scale(.75)}.art-school{position:absolute;right:50px;bottom:-21px;width:170px;height:94px;border:8px solid #7aa9e8;border-bottom:0;color:#5b91dd;font-size:120px;font-weight:900;line-height:.64;text-align:center}.holiday-add-button{position:relative;z-index:1;display:inline-flex;align-items:center;gap:9px;margin-left:auto;padding:15px 21px;border-radius:13px;box-shadow:0 8px 17px #0756d533;font-size:14px}.holiday-add-button span{font-size:21px;line-height:1}.holiday-layout{display:grid;grid-template-columns:minmax(0,1.9fr) minmax(320px,.96fr);gap:13px;align-items:stretch}.holiday-calendar-card,.holiday-side-card{border:1px solid #e7edf7;border-radius:19px;background:#fff;box-shadow:0 7px 20px #123c7410}.holiday-calendar-card{padding:15px;min-width:0}.holiday-calendar-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 2px 13px}.holiday-month-controls{display:flex;align-items:center;gap:9px}.month-arrow{display:grid;place-items:center;width:44px;height:44px;border:1px solid #d5e1f7;border-radius:12px;background:#fff;color:#123b7a;text-decoration:none;font-size:27px;line-height:1;box-shadow:0 2px 5px #1537670d}.month-arrow:hover{background:#eef5ff;color:#075fe3}.holiday-month-form{display:flex;align-items:center;overflow:hidden;width:212px;height:44px;border:1px solid #d5e1f7;border-radius:13px;background:#fff;box-shadow:0 2px 5px #1537670d}.holiday-month-form input{width:100%;min-width:0;height:100%;padding:0 10px;border:0;background:transparent;color:#102c5b;font-size:17px;font-weight:750}.holiday-month-form input:focus{outline:0}.month-submit{width:38px;height:100%;border:0;background:#fff;color:#173e7c;font-size:24px}.holiday-legend{display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:14px;color:#243955;font-size:10px;font-weight:600}.holiday-legend>span{display:inline-flex;align-items:center;gap:6px;white-space:nowrap}.legend-dot,.list-dot{display:inline-block;width:13px;height:13px;border-radius:50%}.national-dot{background:#f04450}.school-dot{background:#ff9d1b}.today-dot{background:#1268e8}.holiday-calendar-grid{grid-template-rows:43px repeat(6,minmax(78px,1fr));border:1px solid #cfddf5;border-radius:14px;overflow:hidden}.holiday-calendar-grid .calendar-weekday{display:grid;place-items:center;padding:0;background:#eff4fc;color:#173769;font-size:13px;border-color:#d9e3f4}.holiday-calendar-grid .holiday-day{position:relative;display:flex;align-items:center;flex-direction:column;justify-content:flex-start;gap:3px;min-height:78px;padding:11px 5px 7px;border:0;border-right:1px solid #dfe7f4;border-bottom:1px solid #dfe7f4;border-radius:0;background:#fff;color:#10264c;text-align:center;cursor:pointer;transition:background .14s,box-shadow .14s}.holiday-calendar-grid .holiday-day:nth-child(7n){border-right:0}.holiday-calendar-grid .holiday-day:hover{z-index:1;background:#f5f9ff;box-shadow:inset 0 0 0 2px #81b1ff}.holiday-day .calendar-date{font-size:20px;font-weight:800;line-height:1.05}.holiday-day.is-outside{background:#fbfcff;color:#a4aec0}.holiday-day.is-outside .calendar-date{color:#a4aec0}.holiday-day.has-national:not(.is-today){background:linear-gradient(180deg,#fff0f2,#ffe6e9)}.holiday-day.has-school:not(.is-today){background:linear-gradient(180deg,#fff4e7,#ffecd7)}.holiday-day.has-national.has-school:not(.is-today){background:linear-gradient(135deg,#fff0f2 0 50%,#fff3e6 50%)}.holiday-day.is-today{z-index:1;background:#e4efff;box-shadow:inset 0 0 0 2px #8eb7ff;color:#0759d1}.holiday-day-label{max-width:100%;color:#af2028;font-size:10px;font-weight:700;line-height:1.2}.holiday-day-label.holiday-school{color:#bb5c00}.holiday-day.is-outside .holiday-day-label{display:none}.holiday-side-panels{display:grid;grid-template-rows:auto auto 1fr;gap:11px;min-width:0}.holiday-side-card{padding:15px 16px}.holiday-side-card h2{display:flex;align-items:center;gap:9px;margin:0 0 12px;color:#143a7b;font-size:17px;font-weight:800;letter-spacing:-.02em}.holiday-side-card h2 small{margin-left:auto;color:#7385a3;font-size:11px;font-weight:700}.side-panel-icon{display:grid;place-items:center;width:29px;height:29px;color:#1467df;font-size:25px;line-height:1}.nearest-holiday-content{display:flex;align-items:center;gap:14px;min-height:122px;padding:13px;border:1px solid #ffc7d0;border-radius:15px;background:linear-gradient(115deg,#fff0f3,#ffe2e7)}.nearest-holiday-content.nearest-school{border-color:#ffd6a0;background:linear-gradient(115deg,#fff6e9,#ffead1)}.nearest-date{display:flex;align-items:center;flex-direction:column;justify-content:center;flex:0 0 74px;min-height:92px;border:1px solid #ffd4da;border-radius:14px;background:#fff9fa;color:#173565}.nearest-date span{font-size:12px;font-weight:700}.nearest-date strong{font-size:31px;line-height:1.08}.nearest-copy{display:flex;flex-direction:column;align-items:flex-start;gap:4px;min-width:0}.nearest-copy strong{color:#152946;font-size:15px;line-height:1.25}.nearest-copy>span{color:#d12d37;font-size:12px;font-weight:650}.nearest-school .nearest-copy>span{color:#bd6508}.nearest-copy small{display:-webkit-box;overflow:hidden;color:#62728a;font-size:10px;line-height:1.3;-webkit-line-clamp:2;-webkit-box-orient:vertical}.nearest-copy em{margin-top:2px;padding:4px 10px;border-radius:99px;background:#fbd3da;color:#ad2635;font-size:10px;font-style:normal;font-weight:750}.holiday-summary-card-large .holiday-summary-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0;border:1px solid #e4eafa;border-radius:15px;overflow:hidden}.summary-holiday-type{display:flex;align-items:center;flex-direction:column;justify-content:center;min-height:146px;padding:10px}.summary-holiday-type+ .summary-holiday-type{border-left:1px solid #dce5f4}.summary-symbol{display:grid;place-items:center;width:44px;height:44px;margin-bottom:7px;border-radius:50%;background:#ff5964;color:#fff;font-size:25px}.school-summary .summary-symbol{border-radius:12px;background:transparent;color:#ff941a;font-size:42px}.summary-holiday-type strong{color:#152c52;font-size:29px;line-height:1.1}.summary-holiday-type>span:last-child{margin-top:4px;color:#203756;font-size:12px;font-weight:600;line-height:1.35;text-align:center}.month-holiday-card{min-height:190px}.month-holiday-list{border-top:1px solid #edf1f7}.month-holiday-row{display:flex;align-items:center;justify-content:space-between;gap:5px;min-height:39px;border-bottom:1px solid #e8edf5}.month-holiday-detail{display:flex;align-items:center;gap:8px;min-width:0;padding:5px 0;border:0;background:transparent;color:#172b4d;text-align:left;font-size:11px}.month-holiday-detail>span{flex:0 0 102px;font-weight:650;white-space:nowrap}.month-holiday-detail strong{overflow:hidden;font-size:11px;font-weight:650;text-overflow:ellipsis;white-space:nowrap}.list-dot{flex:0 0 11px;width:11px;height:11px}.month-holiday-actions{display:flex;align-items:center;gap:3px;opacity:.55}.month-holiday-actions button{width:23px;height:23px;padding:0;border:0;border-radius:6px;background:transparent;color:#30517d;font-size:15px}.month-holiday-actions button:hover{background:#eaf2ff;color:#075fe3}.month-holiday-actions form{display:flex}.month-holiday-actions form button{color:#b83a47}.holiday-manage-more summary{color:#1764c8;font-size:10px;font-weight:700;cursor:pointer}.holiday-filter-form{display:grid;grid-template-columns:1fr 1fr;gap:5px;margin:9px 0}.holiday-filter-form .form-control,.holiday-filter-form .form-select{font-size:10px}.filtered-holiday-list{max-height:220px;overflow:auto}.filtered-holiday-row{display:flex;align-items:center;justify-content:space-between;gap:5px;padding:6px 0;border-bottom:1px solid #edf1f7;font-size:10px}.filtered-holiday-row>button:first-child{display:flex;flex-direction:column;align-items:flex-start;min-width:0;border:0;background:transparent;color:#172b4d;text-align:left;font-weight:700}.filtered-holiday-row small{color:#718099;font-size:9px;font-weight:500}.filtered-holiday-row form button,.filtered-holiday-row>button:last-of-type{padding:3px 6px;border:0;border-radius:5px;background:#f1f5fb;color:#31527d;font-size:9px}.holiday-source-note{margin:9px 3px 0;color:#8190a5;font-size:9px}.holiday-hero~.holiday-layout{animation:page-fade .22s ease both}
        @media(max-width:1180px){.holiday-layout{grid-template-columns:minmax(0,1.55fr) minmax(290px,.9fr)}.holiday-calendar-toolbar{align-items:flex-start;flex-direction:column}.holiday-legend{justify-content:flex-start}}
        @media(max-width:900px){.holiday-layout{grid-template-columns:1fr}.holiday-side-panels{grid-template-columns:repeat(2,minmax(0,1fr));grid-template-rows:auto auto}.month-holiday-card{grid-column:1/-1}.holiday-calendar-grid{grid-template-rows:40px repeat(6,minmax(70px,1fr))}}
        @media(max-width:560px){.holiday-hero{min-height:116px;gap:10px;padding:16px}.holiday-hero-icon{flex-basis:54px;height:54px}.holiday-hero-icon svg{width:31px;height:31px}.holiday-hero-copy h1{font-size:19px}.holiday-hero-copy p{font-size:11px}.holiday-add-button{position:absolute;right:12px;bottom:11px;padding:8px 10px;font-size:10px}.holiday-hero-art{right:0;width:160px}.holiday-calendar-card{padding:9px}.holiday-month-controls{gap:5px}.month-arrow{width:34px;height:36px}.holiday-month-form{width:170px;height:36px}.holiday-month-form input{font-size:13px}.holiday-legend{gap:7px;font-size:8px}.legend-dot{width:9px;height:9px}.holiday-calendar-grid{grid-template-rows:31px repeat(6,minmax(52px,1fr))}.holiday-calendar-grid .calendar-weekday{font-size:9px}.holiday-calendar-grid .holiday-day{min-height:52px;padding:6px 2px 3px;gap:2px}.holiday-day .calendar-date{font-size:14px}.holiday-day-label{font-size:6px}.holiday-side-panels{grid-template-columns:1fr}.month-holiday-card{grid-column:auto}.holiday-side-card h2{font-size:15px}}
        .student-page{display:grid;gap:14px;min-width:0}.student-hero{position:relative;min-height:128px;display:flex;align-items:center;gap:20px;overflow:hidden;padding:20px 25px;border:1px solid #cbdcff;border-radius:19px;background:linear-gradient(105deg,#dbe9ff 0%,#edf4ff 58%,#c8ddff 100%);box-shadow:0 8px 20px #2a68c31a}.student-hero:after{position:absolute;right:10%;bottom:-80px;width:340px;height:150px;border-radius:50%;background:#ffffff30;content:""}.student-hero-icon{position:relative;z-index:1;display:grid;place-items:center;flex:0 0 78px;height:78px;border-radius:50%;background:#ffffffb8;color:#1268e8}.student-hero-icon svg{width:46px;height:46px;fill:currentColor;stroke:currentColor;stroke-width:1.3}.student-hero h1{margin:0;color:#102d63;font-size:clamp(24px,2.7vw,32px);font-weight:850;letter-spacing:-.035em}.student-hero p{margin:5px 0 0;color:#31517f;font-size:14px}.student-add-button{position:relative;z-index:1;display:flex;align-items:center;gap:8px;margin-left:auto;padding:13px 19px;border-radius:12px;box-shadow:0 7px 16px #0957d833;font-size:13px}.student-add-button span{font-size:21px;line-height:1}.student-list-card{padding:17px 18px;border:1px solid #e6edf8;border-radius:18px;background:#fff;box-shadow:0 7px 22px #173b7010}.student-toolbar{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:13px}.student-search-controls{display:flex;align-items:center;gap:8px;flex:1;min-width:0}.student-search-box{display:flex;align-items:center;gap:9px;flex:1;max-width:500px;height:42px;padding:0 12px;border:1px solid #dce5f2;border-radius:11px;background:#fff}.student-search-box:focus-within{border-color:#8bb7fa;box-shadow:0 0 0 3px #1976ed18}.student-search-box svg{width:19px;height:19px;flex:0 0 19px;fill:none;stroke:#385578;stroke-width:2}.student-search-box input{width:100%;min-width:0;border:0;outline:0;color:#172b4d;font-size:12px}.student-search-box input::placeholder{color:#8a98ad}.student-class-filter{width:175px;height:42px}.student-search-button{height:42px;padding:0 17px}.student-total{display:flex;align-items:baseline;gap:7px;padding:0 3px;color:#728198;white-space:nowrap}.student-total strong{color:#123a7b;font-size:24px;font-weight:850}.student-total span{font-size:11px}.student-table-wrap{border:1px solid #e5ebf5;border-radius:12px}.student-table{min-width:780px}.student-table thead th{height:48px;padding:10px 13px;background:#edf3ff;color:#183567;font-size:11px}.student-table tbody td{height:58px;padding:9px 13px;border-bottom:1px solid #e9eef7;color:#243958;font-size:11px}.student-table tbody tr:hover td{background:#f8fbff}.student-name,.student-nis{display:block}.student-name{color:#172b4d;font-size:12px;font-weight:750}.student-nis{margin-top:3px;color:#74839a;font-size:10px}.student-qr-button{display:flex;align-items:center;gap:5px;padding:6px 8px;border:1px solid #d8e6ff;border-radius:8px;background:#f3f8ff;color:#1765ce;font-size:10px;font-weight:700;white-space:nowrap}.student-qr-button svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.student-status{display:inline-flex;align-items:center;padding:5px 11px;border-radius:99px;font-size:10px;font-weight:750}.student-status.is-active{background:#ddf7e8;color:#138449}.student-status.is-inactive{background:#edf0f5;color:#66758b}.student-actions{display:flex;align-items:center;gap:7px}.student-actions form{margin:0}.student-action{display:grid;place-items:center;width:35px;height:35px;border:0;border-radius:9px;color:#fff}.student-action svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}.student-action.edit-student{background:#4388f5}.student-action.delete-student{background:#f06b72}.student-action:hover{filter:brightness(.94);transform:translateY(-1px)}.student-table-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:11px 2px 0;color:#647795;font-size:11px}.student-page-nav{display:flex;align-items:center;gap:8px}.student-page-arrow{display:grid;place-items:center;width:30px;height:30px;border:1px solid #e0e7f2;border-radius:8px;background:#fff;color:#33537e;text-decoration:none;font-size:20px;line-height:1}.student-page-arrow:hover{border-color:#b8d0f4;background:#f4f8ff;color:#1268e8}.student-page-arrow.is-disabled{color:#b8c2d1}.student-page-count{min-width:38px;text-align:center;color:#647795;font-variant-numeric:tabular-nums}.class-management-accordion{border:1px solid #e5ebf5;border-radius:14px;background:#fff;box-shadow:0 5px 16px #173b7008}.class-management-accordion>summary{display:flex;align-items:center;justify-content:space-between;padding:13px 17px;color:#1c3d72;font-size:12px;font-weight:750;cursor:pointer;list-style:none}.class-management-accordion>summary::-webkit-details-marker{display:none}.class-management-accordion>summary:after{content:"＋";color:#1768d8;font-size:18px}.class-management-accordion[open]>summary:after{content:"−"}.class-management-accordion>summary span{margin-left:auto;margin-right:10px;color:#8795aa;font-size:10px;font-weight:550}.class-management-content{padding:16px;border-top:1px solid #edf1f7}.student-qr-alert{margin:0!important}.student-modal .modal-dialog{max-width:550px}.student-modal .modal-content{overflow:hidden;border:1px solid #e3eaf4;border-radius:20px;box-shadow:0 24px 70px #102a5640}.student-modal .modal-header{padding:22px 24px 12px;border:0}.student-modal .modal-title{color:#142f65;font-size:20px;font-weight:820}.student-modal .modal-body{padding:8px 24px 18px}.student-modal .modal-footer{display:flex;justify-content:flex-end;gap:8px;padding:0 24px 22px;border:0}.student-modal .form-label{margin-bottom:6px;color:#334b6d;font-size:11px;font-weight:750}.student-modal .form-control,.student-modal .form-select{min-height:43px;border-color:#dce5f1;border-radius:10px;font-size:12px}.student-modal .gender-options{display:flex;gap:16px;align-items:center;min-height:43px}.student-modal .form-check{margin:0}.student-modal .form-check-label{color:#344966;font-size:12px}.student-modal .form-check-input:checked{border-color:#1268e8;background-color:#1268e8}.student-modal .modal-content{animation:student-modal-in .2s ease-out both}@keyframes student-modal-in{from{opacity:0;transform:translateY(9px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}.modal-backdrop.show{backdrop-filter:blur(4px);opacity:.58}.class-management-content .section-heading h2{font-size:14px}.student-page .alert{margin:0}
        @media(max-width:900px){.student-toolbar{align-items:flex-start;flex-direction:column}.student-search-controls{width:100%}.student-total{align-self:flex-end}.student-hero{min-height:110px}}
        @media(max-width:560px){.student-hero{gap:11px;padding:14px}.student-hero-icon{flex-basis:52px;height:52px}.student-hero-icon svg{width:31px;height:31px}.student-hero h1{font-size:20px}.student-hero p{max-width:190px;font-size:10px}.student-add-button{position:absolute;right:10px;bottom:9px;padding:7px 9px;font-size:10px}.student-search-controls{flex-wrap:wrap}.student-search-box{flex-basis:100%;max-width:none}.student-class-filter{flex:1}.student-list-card{padding:10px}.student-table-footer{align-items:flex-start;flex-direction:column}.student-modal .modal-dialog{margin:12px}.student-modal .modal-header{padding:18px 18px 9px}.student-modal .modal-body{padding:8px 18px 15px}.student-modal .modal-footer{padding:0 18px 18px}}
        .qr-export-page{display:grid;gap:15px;min-width:0}.qr-export-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 21px;border:1px solid #cbdcff;border-radius:17px;background:linear-gradient(105deg,#dfebff,#f0f6ff 60%,#d2e3ff);box-shadow:0 7px 20px #2a68c31a}.qr-export-heading>div{display:flex;align-items:center;gap:13px}.qr-export-heading h1{margin:0;color:#143366;font-size:22px;font-weight:830}.qr-export-heading p{margin:4px 0 0;color:#61718a;font-size:11px}.qr-export-heading>button{display:flex;align-items:center;gap:7px;white-space:nowrap}.qr-export-heading>button svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.qr-export-icon{display:grid;place-items:center;width:49px;height:49px;border-radius:14px;background:#ffffffb8;color:#1268e8}.qr-export-icon svg{width:27px;height:27px;fill:none;stroke:currentColor;stroke-width:1.7}.qr-export-card-box{padding:17px;border:1px solid #e6edf8;border-radius:17px;background:#fff;box-shadow:0 7px 22px #173b7010}.qr-export-toolbar{display:flex;align-items:center;gap:10px;margin-bottom:15px}.qr-export-search{display:flex;align-items:center;gap:8px;flex:1;max-width:460px;height:40px;padding:0 11px;border:1px solid #dce5f2;border-radius:10px}.qr-export-search svg{width:18px;height:18px;fill:none;stroke:#385578;stroke-width:2}.qr-export-search input{width:100%;border:0;outline:0;font-size:12px}.qr-export-toolbar select{width:180px;height:40px}.qr-export-count{margin-left:auto;color:#687a96;font-size:11px;font-weight:700;white-space:nowrap}.qr-export-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}.qr-export-student{display:flex;align-items:center;flex-direction:column;min-width:0;padding:13px 10px;border:1px solid #e7edf7;border-radius:13px;background:#fff;text-align:center;transition:border-color .15s,box-shadow .15s}.qr-export-student:hover{border-color:#bfd4f6;box-shadow:0 5px 15px #123c7410}.qr-export-code{display:grid;place-items:center;width:145px;height:145px;max-width:100%;margin-bottom:9px;border:1px solid #eef2f7;border-radius:9px;background:#fff}.qr-export-code canvas,.qr-export-code img{max-width:100%;height:auto}.qr-export-student strong{overflow:hidden;width:100%;color:#192f52;font-size:11px;text-overflow:ellipsis;white-space:nowrap}.qr-export-student>span{margin-top:3px;color:#63748d;font-size:10px}.qr-export-student>small{margin:2px 0 9px;color:#8390a3;font-size:9px}.qr-export-student .btn{margin-top:auto}.qr-export-empty{grid-column:1/-1}.qr-export-page .empty-state{border:0}.lower-grid.one-page{grid-template-columns:minmax(0,1fr)}
        @media(max-width:1150px){.qr-export-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:850px){.qr-export-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
        @media(max-width:560px){.qr-export-heading{align-items:flex-start;flex-direction:column}.qr-export-heading h1{font-size:19px}.qr-export-toolbar{flex-wrap:wrap}.qr-export-search{max-width:none;flex-basis:100%}.qr-export-toolbar select{flex:1;width:auto}.qr-export-count{margin-left:0}.qr-export-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.qr-export-code{width:120px;height:120px}}
        @media print{body{background:#fff!important}.sidebar,.topbar,.sidebar-backdrop,.loading-overlay,footer,.qr-export-heading>button,.qr-export-toolbar,.download-student-qr{display:none!important}.app-main{margin:0!important}.content{max-width:none!important;padding:0!important}.lower-grid{display:block!important;margin:0!important}.qr-export-page{display:block!important;padding:0!important;border:0!important;box-shadow:none!important}.qr-export-grid{grid-template-columns:repeat(4,1fr);gap:8px}.qr-export-student{break-inside:avoid;border:1px solid #ddd;box-shadow:none;padding:8px}.qr-export-code{width:120px;height:120px}}
        .qr-export-actions{display:flex;align-items:center;gap:8px}.qr-export-actions>.form-select{width:96px;height:40px;background-color:#fff}.qr-export-actions>.btn{display:flex;align-items:center;justify-content:center;gap:7px;min-height:40px}.qr-export-actions>.btn svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.qr-export-actions>.btn:disabled{opacity:.58}.qr-export-selection-tools{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:0 0 11px}.qr-export-selection-tools>strong{color:#19437f;font-size:11px}.qr-export-format-note{margin:0 0 12px;color:#7b8aa0;font-size:10px}.qr-export-student{position:relative}.qr-export-checkbox{position:absolute;top:9px;left:9px;z-index:2;display:flex;align-items:center;gap:5px;padding:4px 7px;border:1px solid #dce5f2;border-radius:7px;background:#ffffffed;color:#4b5f7b;font-size:9px;font-weight:700;cursor:pointer}.qr-export-checkbox input{width:14px;height:14px;margin:0;accent-color:#1268e8}.qr-export-student.is-selected{border-color:#3782ef;box-shadow:0 0 0 2px #3985f22b,0 5px 15px #123c7410}.qr-export-student.is-selected .qr-export-checkbox{border-color:#80b0fa;background:#edf5ff;color:#145fc2}.qr-export-format-note:empty{display:none}
        @media(max-width:560px){.qr-export-actions{width:100%}.qr-export-actions>.form-select{flex:0 0 88px}.qr-export-actions>.btn{flex:1;white-space:normal;font-size:10px}.qr-export-selection-tools{align-items:flex-start;flex-direction:column}}
        @media print{.qr-export-actions,.qr-export-selection-tools,.qr-export-format-note,.qr-export-toolbar,.qr-export-checkbox{display:none!important}.qr-export-student:not(.is-selected){display:none!important}.qr-export-student.is-selected{display:flex!important}.qr-export-grid{grid-template-columns:repeat(3,1fr);gap:8px}.qr-export-student.is-selected{break-inside:avoid}.qr-export-card-box{padding:0!important;border:0!important;box-shadow:none!important}}
</style>
</head>
<body>
<aside class="sidebar" id="adminSidebar" aria-label="Navigasi admin">
    <a href="{{ route('admin.index') }}" class="brand" data-page-target="dashboard" aria-label="Dashboard SMPN 3 Kragilan"><span class="brand-logo-frame"><img src="{{ asset('images/logo-smpn3.png') }}" alt="" width="50" height="50"></span><span class="brand-title">SMPN 3 KRAGILAN<small>{{ auth()->user()->is_admin ? 'ADMIN DASHBOARD' : 'GURU PIKET' }}</small></span></a>
    <div class="nav-caption">Menu utama</div>
    <nav class="side-nav" aria-label="Menu utama">
        <button class="side-link active" type="button" data-page-target="dashboard" aria-current="page" aria-label="Dashboard" title="Dashboard"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 11 9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/><path d="M9 21v-6h6v6"/></svg><span class="link-label">Dashboard</span></button>
        <div class="nav-caption">Data master</div>
        <button class="side-link" type="button" data-page-target="students" aria-label="Data siswa" title="Data siswa"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5.5a3.5 3.5 0 0 1 0 6.8M18 14a5.5 5.5 0 0 1 3.5 5.2"/></svg><span class="link-label">Data Siswa</span></button>
        <button class="side-link" type="button" data-page-target="qr-export" aria-label="Export QR Code" title="Export QR Code"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM19 14h2v2h-2zM19 19h2v2h-7v-2"/><path d="M6.5 6.5h.01M17.5 6.5h.01M6.5 17.5h.01"/></svg><span class="link-label">Export QR Code</span></button>
        <div class="nav-caption">Absensi</div>
        <button class="side-link" type="button" data-page-target="attendance" aria-label="Rekap absensi" title="Rekap absensi"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h7"/></svg><span class="link-label">Rekap Absensi</span></button>
        <button class="side-link" type="button" data-page-target="calendar" aria-label="Kalender absensi" title="Kalender"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h2M14 14h2M8 17h2M14 17h2"/></svg><span class="link-label">Kalender</span></button>
        @if(auth()->user()->canAccessDutyPanel())
            <a class="side-link" href="{{ route('duty.index') }}" aria-label="Izin dan sakit hari ini" title="Izin dan sakit hari ini"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h4"/></svg><span class="link-label">Izin dan Sakit</span></a>
        @endif
        <div class="nav-caption">Pengaturan</div>
        <button class="side-link" type="button" data-page-target="schedule" aria-label="Pengaturan jadwal" title="Pengaturan jadwal"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span class="link-label">Jam Absensi</span></button>
        <a class="side-link" href="{{ route('admin.duty.index') }}" aria-label="Guru Piket" title="Guru Piket"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 20v-2a7 7 0 0 1 14 0v2"/></svg><span class="link-label">Guru Piket</span></a>
    </nav>
    <div class="sidebar-bottom">
        
        <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="side-link logout" aria-label="Keluar" title="Keluar"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg><span class="link-label">Keluar</span></button></form>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-main">
    <header class="topbar">
        <div class="top-left"><button class="menu-toggle" id="sidebarToggle" type="button" aria-label="Buka navigasi" aria-controls="adminSidebar" aria-expanded="false"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><div><div class="page-title">Dashboard Absensi Siswa</div><div class="page-kicker">SMPN 3 Kragilan <span aria-hidden="true">–</span> Tahun Ajaran <span id="academicYear">{{ $currentAcademicYear }}</span></div></div></div>
        <div class="top-right"><div class="top-pill date-pill"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg><span id="currentDate">Hari ini</span></div><div class="top-pill time-pill"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span id="currentTime">--:--:--</span></div><div class="profile-wrap"><button class="profile-button" type="button" id="profileToggle" aria-expanded="false"><span class="avatar">{{ auth()->user()->is_admin ? 'A' : 'G' }}</span><span class="admin-label">{{ auth()->user()->is_admin ? 'Admin' : 'Guru Piket' }}</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg></button><div class="profile-menu d-none" id="profileMenu"><form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit">Keluar dari akun</button></form></div></div></div>
    </header>

    <main class="content">
        <section id="overview" class="section-anchor" data-page-view="dashboard">
            <div class="hero"><div class="hero-copy"><div class="hero-eyebrow">SMPN 3 Kragilan · {{ auth()->user()->is_admin ? 'Panel Admin' : 'Panel Guru Piket' }}</div><h1>Selamat Datang, {{ auth()->user()->is_admin ? 'Admin' : auth()->user()->name }}!</h1><p>Kelola dan pantau kehadiran siswa dengan mudah dan cepat.</p></div>
                <svg class="hero-art" viewBox="0 0 410 170" aria-hidden="true">
                    <circle cx="326" cy="33" r="23" fill="#fff4b8" opacity=".9"/><path d="M240 158h172V82l-86-51-86 51z" fill="#f7fbff" opacity=".97"/><path d="m227 84 99-63 101 63" fill="none" stroke="#d9eaff" stroke-width="10" stroke-linejoin="round"/><path d="M260 89h131v69H260z" fill="#dcecff"/><path d="M271 99h18v20h-18zM302 99h18v20h-18zM333 99h18v20h-18zM364 99h17v20h-17zM271 129h18v19h-18zM302 129h18v29h-18zM354 129h27v29h-27z" fill="#6fa9e8"/><path d="M319 158v-39a12 12 0 0 1 24 0v39" fill="#244f83"/><path d="M240 161h172" stroke="#fff" stroke-width="5" stroke-linecap="round"/><path d="M209 157c-8-30-5-48 6-58 8 12 10 28 5 46 8-21 20-30 33-30 0 16-9 31-31 43M397 157c3-25 11-39 23-43 4 15 0 29-13 43" fill="#2fbd83"/>
                    <g><path d="M38 168v-45a37 37 0 0 1 74 0v45" fill="#f5f9ff"/><path d="M35 122c1-27 17-44 39-44 18 0 34 10 40 32-14-6-21-16-23-27-11 20-29 31-56 33z" fill="#243451"/><circle cx="76" cy="119" r="27" fill="#f3c49d"/><path d="M51 116c6-25 22-36 43-31 12 3 18 12 21 25-15-2-27-10-34-20-7 14-17 22-30 26z" fill="#283751"/><path d="M46 168v-17a30 30 0 0 1 60 0v17" fill="#fff"/><path d="M68 147h17l8 21H60z" fill="#2469bf"/><path d="M45 133c-14 0-17-8-16-16 2-7 11-8 18 0M105 132c13-1 17-9 14-16-3-7-11-7-17 1" fill="none" stroke="#f3c49d" stroke-width="8" stroke-linecap="round"/></g>
                    <g><path d="M125 168v-40a33 33 0 0 1 66 0v40" fill="#fff"/><circle cx="158" cy="122" r="25" fill="#f2c49c"/><path d="M134 121c0-22 9-36 26-37 20-1 31 16 29 39-8-4-14-13-17-23-8 11-21 18-38 21z" fill="#303850"/><path d="M133 119c8 27 14 36 26 42 13-6 24-22 26-44l-12-11-30 5z" fill="#d8e9ff"/><path d="M149 168v-24l12-7 14 8v23" fill="#fff"/><path d="m160 145 8 8-8 7-8-7z" fill="#e9536d"/><path d="M135 136c-12-3-16-11-12-18 5-7 12-4 19 4M183 136c12-4 15-12 10-19-5-6-12-3-18 5" fill="none" stroke="#f2c49c" stroke-width="8" stroke-linecap="round"/></g>
                    <path d="m27 76 6 12 12 5-12 5-6 12-5-12-12-5 12-5zM199 50l4 8 9 4-9 3-4 9-4-9-8-3 8-4z" fill="#ffdc45"/>
                </svg>
            </div>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            <div class="metric-grid">
                <div class="metric-card"><div class="metric-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 11a3 3 0 1 0 0-6M18 14a5 5 0 0 1 3.5 4.5"/></svg></div><div class="metric-value">{{ $classes->sum('students_count') }}</div><div class="metric-label">Total Siswa</div></div>
                <div class="metric-card"><div class="metric-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M5 4v16h14V4M8 11h8M8 15h5"/></svg></div><div class="metric-value">{{ $classes->count() }}</div><div class="metric-label">Total Kelas</div></div>
                <div class="metric-card"><div class="metric-icon green"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/></svg></div><div class="metric-value">{{ $presentCount }}</div><div class="metric-label">Hadir hari ini</div></div>
                <div class="metric-card"><div class="metric-icon amber"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><div class="metric-value">{{ $lateCount }}</div><div class="metric-label">Terlambat hari ini</div></div>
                <div class="metric-card"><div class="metric-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></div><div class="metric-value">{{ $monthlyTotal }}</div><div class="metric-label">Rekap bulan ini</div></div>
                <div class="metric-card"><div class="metric-icon green"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/></svg></div><div class="metric-value">{{ $monthlyOnTimePercent }}%</div><div class="metric-label">Tepat waktu bulan ini</div></div>
                <div class="metric-card"><div class="metric-icon amber"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><div class="metric-value">{{ $monthlyLatePercent }}%</div><div class="metric-label">Terlambat bulan ini</div></div>
            </div>
            <div class="dashboard-grid analytics-grid mb-3">
                <section class="panel"><div class="panel-heading"><div><h2 class="panel-title">Grafik Kehadiran Harian</h2><p class="panel-subtitle">Jumlah scan per tanggal</p></div><form method="get" action="{{ route('admin.index') }}"><select class="form-select form-select-sm" name="chart_period" aria-label="Rentang grafik" onchange="this.form.submit()"><option value="7days" @selected($chartPeriod==='7days')>7 hari terakhir</option><option value="30days" @selected($chartPeriod==='30days')>30 hari terakhir</option><option value="month" @selected($chartPeriod==='month')>Bulan ini</option></select>@foreach($reportFilters as $key=>$value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach</form></div><div style="height:250px"><canvas id="dailyAttendanceChart" aria-label="Grafik hadir dan terlambat harian"></canvas></div></section>
                <section class="panel"><div class="panel-heading"><div><h2 class="panel-title">Perbandingan Per Kelas</h2><p class="panel-subtitle">Hadir dan terlambat hari ini</p></div></div><div style="height:250px"><canvas id="classAttendanceChart" aria-label="Grafik perbandingan kehadiran per kelas"></canvas></div></section>
            </div>
            <section class="panel"><div class="panel-heading"><div><h2 class="panel-title">Kehadiran Hari Ini per Kelas</h2><p class="panel-subtitle">Ringkasan jumlah dan persentase dari total siswa kelas</p></div></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kelas</th><th>Total Siswa</th><th>Hadir</th><th>Terlambat</th><th>Hadir %</th><th>Terlambat %</th></tr></thead><tbody>@forelse($classToday as $classRow)<tr><td class="fw-semibold">{{ $classRow->name }}</td><td>{{ $classRow->total_students }}</td><td class="text-success fw-semibold">{{ $classRow->present_count }}</td><td class="text-warning fw-semibold">{{ $classRow->late_count }}</td><td>{{ $classRow->present_percent }}%</td><td>{{ $classRow->late_percent }}%</td></tr>@empty<tr><td colspan="6" class="empty-state">Belum ada data kelas.</td></tr>@endforelse</tbody></table></div></section>
        </section>

        <section id="calendar" class="holiday-page section-anchor" data-page-view="calendar" hidden>
            <header class="holiday-hero">
                <div class="holiday-hero-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h2M14 14h2M8 17h2M14 17h2"/></svg></div>
                <div class="holiday-hero-copy"><h1>Kalender Hari Libur Sekolah</h1><p>Kelola hari libur nasional dan khusus sekolah</p></div>
                <div class="holiday-hero-art" aria-hidden="true"><span class="art-cloud cloud-one"></span><span class="art-cloud cloud-two"></span><span class="art-school">⌂</span></div>
                <button class="btn btn-primary holiday-add-button" type="button" id="addHolidayButton" data-bs-toggle="modal" data-bs-target="#holidayFormModal"><span aria-hidden="true">＋</span> Tambah Hari Libur</button>
            </header>

            <div class="holiday-layout">
                <section class="holiday-calendar-card" aria-label="Kalender bulanan">
                    <div class="holiday-calendar-toolbar">
                        <div class="holiday-month-controls">
                            <a class="month-arrow" href="{{ route('admin.index', ['calendar_month'=>$previousCalendarMonth]) }}" aria-label="Bulan sebelumnya">‹</a>
                            <form method="get" action="{{ route('admin.index') }}" class="holiday-month-form"><input type="month" name="calendar_month" value="{{ $calendarMonthValue }}" aria-label="Pilih bulan kalender" onchange="this.form.requestSubmit()"><button class="month-submit" type="submit" aria-label="Tampilkan bulan">⌄</button></form>
                            <a class="month-arrow" href="{{ route('admin.index', ['calendar_month'=>$nextCalendarMonth]) }}" aria-label="Bulan berikutnya">›</a>
                        </div>
                        <div class="holiday-legend"><span><i class="legend-dot national-dot"></i>Hari Libur Nasional</span><span><i class="legend-dot school-dot"></i>Libur Sekolah</span><span><i class="legend-dot today-dot"></i>Hari Ini</span></div>
                    </div>
                    <div class="calendar-grid holiday-calendar-grid" role="grid" aria-label="Kalender hari libur {{ $calendarMonthLabel }}">
                        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $weekday)
                            <div class="calendar-weekday" role="columnheader">{{ $weekday }}</div>
                        @endforeach
                        @foreach($calendarCells as $calendarCell)
                            @php
                                $hasNational = $calendarCell->holidays->contains('category', 'national');
                                $hasSchool = $calendarCell->holidays->contains('category', 'school');
                            @endphp
                            <button type="button" class="calendar-cell holiday-day {{ $calendarCell->is_today ? 'is-today' : '' }} {{ !$calendarCell->is_in_month ? 'is-outside' : '' }} {{ $hasNational ? 'has-national' : '' }} {{ $hasSchool ? 'has-school' : '' }}" role="gridcell" data-calendar-date="{{ $calendarCell->date }}" data-holidays="{{ $calendarCell->holidays->toJson() }}" data-present="{{ $calendarCell->present }}" data-late="{{ $calendarCell->late }}" aria-label="{{ $calendarCell->date }}{{ $calendarCell->holidays->isNotEmpty() ? ': '.$calendarCell->holidays->pluck('name')->implode(', ') : '' }}">
                                <span class="calendar-date">{{ $calendarCell->day }}</span>
                                @if($calendarCell->is_in_month)
                                    @foreach($calendarCell->holidays->take(2) as $dayHoliday)
                                        <span class="holiday-day-label {{ $dayHoliday['category'] === 'national' ? 'holiday-national' : 'holiday-school' }}">{{ $dayHoliday['name'] }}</span>
                                    @endforeach
                                    @if($calendarCell->holidays->count() > 2)<span class="holiday-day-label">+{{ $calendarCell->holidays->count() - 2 }} lainnya</span>@endif
                                @endif
                            </button>
                        @endforeach
                    </div>
                </section>

                <aside class="holiday-side-panels" aria-label="Ringkasan hari libur">
                    <section class="holiday-side-card nearest-holiday-card">
                        <h2><span class="side-panel-icon">♢</span>Hari Libur Terdekat</h2>
                        @if($upcomingHoliday)
                            @php $daysUntilHoliday = now('Asia/Jakarta')->startOfDay()->diffInDays($upcomingHoliday->start_date->startOfDay()); @endphp
                            <div class="nearest-holiday-content {{ $upcomingHoliday->category === 'national' ? 'nearest-national' : 'nearest-school' }}">
                                <div class="nearest-date"><span>{{ $upcomingHoliday->start_date->locale('id')->translatedFormat('D') }}</span><strong>{{ $upcomingHoliday->start_date->format('d') }}</strong><span>{{ $upcomingHoliday->start_date->locale('id')->translatedFormat('M') }}</span></div>
                                <div class="nearest-copy"><strong>{{ $upcomingHoliday->name }}</strong><span>{{ $upcomingHoliday->category === 'national' ? 'Hari Libur Nasional' : 'Hari Libur Khusus Sekolah' }}</span><small>{{ $upcomingHoliday->description ?: 'Kegiatan belajar mengajar dan absensi diliburkan.' }}</small><em>{{ $daysUntilHoliday === 0 ? 'Hari ini' : $daysUntilHoliday.' hari lagi' }}</em></div>
                            </div>
                        @else
                            <p class="small subtle mb-0">Belum ada hari libur mendatang yang aktif.</p>
                        @endif
                    </section>

                    <section class="holiday-side-card holiday-summary-card-large">
                        <h2><span class="side-panel-icon">▥</span>Ringkasan Hari Libur <small>{{ now('Asia/Jakarta')->year }}</small></h2>
                        <div class="holiday-summary-grid">
                            <div class="summary-holiday-type national-summary"><span class="summary-symbol">♙</span><strong>{{ number_format($holidaySummaryNational,0,',','.') }}</strong><span>Hari Libur<br>Nasional</span></div>
                            <div class="summary-holiday-type school-summary"><span class="summary-symbol">⌂</span><strong>{{ number_format($holidaySummarySchool,0,',','.') }}</strong><span>Hari Libur<br>Khusus Sekolah</span></div>
                        </div>
                    </section>

                    <section class="holiday-side-card month-holiday-card">
                        <h2><span class="side-panel-icon">♢</span>Daftar Hari Libur Bulan Ini</h2>
                        <div class="month-holiday-list">
                            @forelse($monthHolidays as $holiday)
                                <div class="month-holiday-row">
                                    <button type="button" class="month-holiday-detail holiday-detail" data-holiday="{{ $holiday->toJson() }}"><i class="list-dot {{ $holiday->category === 'national' ? 'national-dot' : 'school-dot' }}"></i><span>{{ $holiday->start_date->locale('id')->translatedFormat('j F Y') }}</span><strong>{{ $holiday->name }}</strong></button>
                                    <div class="month-holiday-actions"><button type="button" class="holiday-edit" data-holiday="{{ $holiday->toJson() }}" aria-label="Edit {{ $holiday->name }}">✎</button><form method="post" action="{{ route('admin.holidays.destroy',$holiday) }}" onsubmit="return confirm('Hapus hari libur ini?')">@csrf @method('DELETE')<button type="submit" aria-label="Hapus {{ $holiday->name }}">×</button></form></div>
                                </div>
                            @empty
                                <p class="small subtle mb-1">Tidak ada hari libur pada {{ $calendarMonthLabel }}.</p>
                            @endforelse
                        </div>
                        <details class="holiday-manage-more mt-2"><summary>Cari dan kelola hari lainnya</summary>
                            <form method="get" action="{{ route('admin.index') }}" class="holiday-filter-form">
                                <input type="hidden" name="calendar_month" value="{{ $calendarMonthValue }}">
                                <select name="holiday_year" class="form-select form-select-sm" aria-label="Filter tahun">@foreach(range(now('Asia/Jakarta')->year-1,now('Asia/Jakarta')->year+2) as $filterYear)<option value="{{ $filterYear }}" @selected($holidayYear===$filterYear)>{{ $filterYear }}</option>@endforeach</select>
                                <select name="holiday_category" class="form-select form-select-sm" aria-label="Filter kategori"><option value="">Semua kategori</option><option value="national" @selected($holidayCategory==='national')>Nasional</option><option value="school" @selected($holidayCategory==='school')>Khusus sekolah</option></select>
                                <input type="search" name="holiday_search" value="{{ $holidaySearch }}" class="form-control form-control-sm" placeholder="Cari nama hari libur" aria-label="Cari hari libur">
                                <button class="btn btn-sm btn-outline-primary" type="submit">Cari</button>
                            </form>
                            <div class="filtered-holiday-list">
                                @forelse($holidayRows as $holiday)
                                    <div class="filtered-holiday-row"><button type="button" class="holiday-detail" data-holiday="{{ $holiday->toJson() }}">{{ $holiday->name }} <small>{{ $holiday->start_date->format('d/m/Y') }} · {{ $holiday->is_active ? 'Aktif' : 'Nonaktif' }}</small></button><button type="button" class="holiday-edit" data-holiday="{{ $holiday->toJson() }}" aria-label="Edit {{ $holiday->name }}">Edit</button><form method="post" action="{{ route('admin.holidays.destroy',$holiday) }}" onsubmit="return confirm('Hapus hari libur ini?')">@csrf @method('DELETE')<button type="submit" aria-label="Hapus {{ $holiday->name }}">Hapus</button></form></div>
                                @empty
                                    <p class="small subtle mb-0">Tidak ada hasil yang cocok.</p>
                                @endforelse
                            </div>
                        </details>
                    </section>
                </aside>
            </div>
            <p class="holiday-source-note">Libur nasional mengikuti SKB 3 Menteri resmi. Hari khusus sekolah dikelola oleh admin.</p>
        </section>
        <div class="modal fade" id="holidayFormModal" tabindex="-1" aria-labelledby="holidayFormTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form id="holidayForm" method="post" action="{{ route('admin.holidays.store') }}">@csrf<input type="hidden" name="holiday_form" value="1"><input type="hidden" name="_method" id="holidayMethod" value="POST"><div class="modal-header"><h2 class="modal-title fs-5" id="holidayFormTitle">Tambah Hari Libur</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body">@if($errors->any() && old('holiday_form'))<div class="alert alert-danger py-2">@foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>@endif<div class="mb-3"><label class="form-label" for="holidayName">Nama hari libur</label><input id="holidayName" name="name" value="{{ old('name') }}" class="form-control" maxlength="160" required></div><div class="mb-3"><label class="form-label" for="holidayCategory">Kategori</label><select id="holidayCategory" name="category" class="form-select" required><option value="school" @selected(old('category','school')==='school' )>Khusus Sekolah</option><option value="national" @selected(old('category')==='national' )>Nasional</option></select></div><div class="row g-2 mb-3"><div class="col-6"><label class="form-label" for="holidayStart">Tanggal mulai</label><input id="holidayStart" type="date" name="start_date" value="{{ old('start_date', now('Asia/Jakarta')->toDateString()) }}" class="form-control" required></div><div class="col-6"><label class="form-label" for="holidayEnd">Tanggal selesai</label><input id="holidayEnd" type="date" name="end_date" value="{{ old('end_date', now('Asia/Jakarta')->toDateString()) }}" class="form-control" required></div></div><div class="mb-3"><label class="form-label" for="holidayDescription">Keterangan</label><textarea id="holidayDescription" name="description" class="form-control" rows="3" maxlength="2000">{{ old('description') }}</textarea></div><div class="mb-3" id="holidaySourceField"><label class="form-label" for="holidaySource">Tautan sumber resmi (.go.id)</label><input id="holidaySource" name="source_url" type="url" value="{{ old('source_url') }}" class="form-control" placeholder="https://...go.id/..." ><div class="form-text">Wajib untuk kategori nasional agar tanggal dapat ditelusuri ke sumber pemerintah.</div></div><div><label class="form-label" for="holidayActive">Status</label><select id="holidayActive" name="is_active" class="form-select"><option value="1" @selected(old('is_active','1')==='1')>Aktif</option><option value="0" @selected(old('is_active')==='0')>Nonaktif</option></select></div></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Hari Libur</button></div></form></div></div></div>
        <div class="modal fade" id="holidayDetailModal" tabindex="-1" aria-labelledby="holidayDetailTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title fs-5" id="holidayDetailTitle">Detail Hari Libur</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body" id="holidayDetailBody"></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button></div></div></div></div>

        <section id="todayAttendance" class="section-anchor" data-page-view="attendance" hidden>
            <div class="dashboard-grid">
                <div class="panel d-flex flex-column justify-content-center" style="background:linear-gradient(145deg,#fff,#fffbf0);border-color:#f5e5bd"><div class="d-flex align-items-center gap-3"><div class="metric-icon amber mb-0" style="width:43px;height:43px"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7z"/><path d="M12 8v5m0 3h.01"/></svg></div><div><h2 class="panel-title">Informasi</h2><p class="small subtle mb-0 mt-1">Pastikan siswa melakukan absensi sebelum jam pelajaran dimulai.</p></div></div><div class="small subtle mt-3">Batas waktu masuk sekolah: <strong>{{ substr($schedule,0,5) }}</strong></div></div>
                <div class="panel">
                    <div class="panel-heading"><div><h2 class="panel-title"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13a8 8 0 1 0 2-6M4 4v5h5M12 8v4l3 2"/></svg>Aktivitas Terbaru</h2><p class="panel-subtitle">Kehadiran siswa hari ini</p></div>@if(!$attendanceAll && $attendanceSearch === '')<a class="view-all" href="{{ route('admin.index', array_filter(['attendance_all' => 1, 'student_search' => $studentSearch ?: null])) }}">Lihat Semua <span aria-hidden="true">→</span></a>@elseif($attendanceAll)<a class="view-all" href="{{ route('admin.index', array_filter(['student_search' => $studentSearch ?: null])) }}">Tampilkan terbaru <span aria-hidden="true">→</span></a>@endif</div>
                    <form method="get" action="{{ route('admin.index') }}" class="input-group search-form mb-3"><input type="hidden" name="student_search" value="{{ $studentSearch }}"><input type="search" name="attendance_search" value="{{ $attendanceSearch }}" class="form-control" placeholder="Cari nama atau NIS siswa" aria-label="Cari absensi berdasarkan nama atau NIS"><button class="btn btn-primary" type="submit">Cari</button>@if($attendanceSearch !== '')<a class="btn btn-outline-secondary" href="{{ route('admin.index', array_filter(['attendance_all' => 1, 'student_search' => $studentSearch ?: null])) }}">Hapus</a>@endif</form>
                    <form method="post" action="{{ route('admin.attendance.store') }}" class="row g-2 align-items-end mb-3 p-3 rounded-3" style="background:#f6f9ff">@csrf<input type="hidden" name="attendance_form" value="1">
                        <div class="col-12"><strong class="small">Catat status siswa</strong><div class="small subtle">Pilih Hadir, Sakit, atau Izin. Catatan tanggal yang sama akan diperbarui.</div></div>
                        <div class="col-12 col-md-5"><label class="form-label small" for="attendanceStudent">Siswa</label><select id="attendanceStudent" name="student_id" class="form-select form-select-sm" required><option value="">Pilih siswa</option>@foreach($activeStudents as $studentOption)<option value="{{ $studentOption->id }}" @selected((string)old('student_id')===(string)$studentOption->id)>{{ $studentOption->nis }} · {{ $studentOption->name }}</option>@endforeach</select></div>
                        <div class="col-6 col-md-3"><label class="form-label small" for="attendanceDate">Tanggal</label><input id="attendanceDate" type="date" name="attendance_date" value="{{ old('attendance_date', now('Asia/Jakarta')->toDateString()) }}" max="{{ now('Asia/Jakarta')->toDateString() }}" class="form-control form-control-sm" required></div>
                        <div class="col-6 col-md-2"><label class="form-label small" for="attendanceStatus">Status</label><select id="attendanceStatus" name="status" class="form-select form-select-sm" required><option value="HADIR" @selected(old('status')==='HADIR')>Hadir</option><option value="TERLAMBAT" @selected(old('status')==='TERLAMBAT')>Terlambat</option><option value="SAKIT" @selected(old('status')==='SAKIT')>Sakit</option><option value="IZIN" @selected(old('status')==='IZIN')>Izin</option></select></div>
                        <div class="col-12 col-md-2"><button class="btn btn-sm btn-primary w-100">Simpan Status</button></div>
                        @if($errors->any() && old('attendance_form'))<div class="col-12"><div class="alert alert-danger py-2 mb-0">@foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div></div>@endif
                    </form>
                    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Nama Siswa</th><th>Kelas</th><th>Keterangan</th></tr></thead><tbody>
                        @forelse($attendance as $row)
                            <tr><td class="text-nowrap">{{ $row->attendance_date->format('d/m/Y') }}</td><td class="text-nowrap"><span class="activity-dot"></span>{{ substr($row->entry_time,0,5) }}</td><td class="text-nowrap">{{ $row->exit_time ? substr($row->exit_time,0,5) : '-' }}</td><td class="fw-semibold">{{ $row->student->name }}<div class="small subtle fw-normal">{{ $row->student->nis }}</div></td><td>{{ $row->student->schoolClass->name }}</td><td><div class="d-flex flex-wrap align-items-center gap-1"><span class="status-tag {{ $row->status==='TERLAMBAT'?'late':(!in_array($row->status,['HADIR','IZIN','SAKIT'])?'other':'') }}">{{ ucfirst(strtolower($row->status)) }}</span><form method="post" action="{{ route('admin.attendance.edit',$row) }}" class="d-flex gap-1">@csrf<select name="status" class="form-select form-select-sm" aria-label="Ubah status absensi" style="width:auto;min-width:100px"><option value="HADIR" @selected($row->status==='HADIR')>Hadir</option><option value="TERLAMBAT" @selected($row->status==='TERLAMBAT')>Terlambat</option><option value="SAKIT" @selected($row->status==='SAKIT')>Sakit</option><option value="IZIN" @selected($row->status==='IZIN')>Izin</option></select><button class="btn btn-sm btn-outline-primary">Simpan</button></form></div></td></tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">{{ $attendanceSearch !== '' ? 'Tidak ada absensi yang cocok dengan pencarian.' : 'Belum ada absensi hari ini.' }}</td></tr>
                        @endforelse
                    </tbody></table></div>
                    @if($attendanceSearch !== '')<div class="small subtle mt-2">{{ $attendance->count() }} hasil pencarian</div>@endif
                </div>
            </div>
        </section>

        <section id="attendance" class="panel section-anchor mt-3" data-page-view="attendance" hidden>
            <div class="panel-heading"><div><h2 class="panel-title">Rekap Absensi</h2><p class="panel-subtitle">{{ $reportRangeLabel }} · Ringkasan waktu scan tiap siswa</p></div><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.report', $reportFilters) }}">Export Excel</a><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.report.pdf', $reportFilters) }}">Export PDF</a><a class="btn btn-sm btn-primary" href="{{ route('admin.report.print', $reportFilters) }}" target="_blank" rel="noopener">Cetak Laporan</a></div></div>
            <form method="get" action="{{ route('admin.index') }}" class="row g-2 align-items-end mb-3">
                <input type="hidden" name="chart_period" value="{{ $chartPeriod }}">
                <div class="col-6 col-lg-2"><label class="form-label" for="reportClass">Kelas</label><select id="reportClass" name="report_class_id" class="form-select"><option value="">Semua kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected((string)$reportClassId===(string)$class->id)>{{ $class->name }}</option>@endforeach</select></div>
                <div class="col-6 col-lg-3"><label class="form-label" for="reportStudent">Siswa</label><select id="reportStudent" name="report_student_id" class="form-select"><option value="">Semua siswa</option>@foreach($reportStudentsForFilter as $studentOption)<option value="{{ $studentOption->id }}" data-class="{{ $studentOption->class_id }}" @selected((string)$reportStudentId===(string)$studentOption->id)>{{ $studentOption->nis }} · {{ $studentOption->name }}</option>@endforeach</select></div>
                <div class="col-6 col-lg-2"><label class="form-label" for="reportYear">Tahun ajaran</label><select id="reportYear" name="report_academic_year" class="form-select">@foreach($academicYearOptions as $yearValue=>$yearLabel)<option value="{{ $yearValue }}" @selected($reportAcademicYear===$yearValue)>{{ $yearLabel }}</option>@endforeach</select></div>
                <div class="col-6 col-lg-2"><label class="form-label" for="reportSemester">Semester</label><select id="reportSemester" name="report_semester" class="form-select"><option value="">Ganjil + Genap</option><option value="ganjil" @selected($reportSemester==='ganjil')>Ganjil</option><option value="genap" @selected($reportSemester==='genap')>Genap</option></select></div>
                <div class="col-6 col-lg-2"><label class="form-label" for="reportMonth">Bulan</label><input id="reportMonth" type="month" name="report_month" value="{{ $reportMonth }}" class="form-control"></div>
                <div class="col-6 col-lg-1 d-grid"><button class="btn btn-primary">Terapkan</button></div>
            </form>
            <div class="small subtle mb-2">{{ $reportRows->count() }} siswa · {{ $reportTotals['present'] }} catatan hadir · {{ $reportTotals['late'] }} catatan terlambat · Tepat waktu {{ $reportTotals['on_time_percent'] }}%</div>
            <div class="table-responsive"><table class="table align-middle"><thead><tr><th>No.</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Total Hadir</th><th>Total Terlambat</th><th>Tepat Waktu</th><th>Detail Riwayat</th></tr></thead><tbody>
                @forelse($reportRows as $index=>$reportRow)
                    <tr><td>{{ $index+1 }}</td><td>{{ $reportRow->nis }}</td><td class="fw-semibold">{{ $reportRow->name }}</td><td>{{ $reportRow->schoolClass?->name ?? '-' }}</td><td class="text-success fw-semibold">{{ $reportRow->present_count }}</td><td class="text-warning fw-semibold">{{ $reportRow->late_count }}</td><td>{{ $reportRow->on_time_percent }}%</td><td><details><summary class="view-all">{{ $reportRow->attendances->count() }} catatan</summary><div class="small mt-2" style="min-width:180px">@forelse($reportRow->attendances as $history)<div class="d-flex justify-content-between gap-2 border-bottom py-1"><span>{{ $history->attendance_date->format('d/m/Y') }} {{ substr($history->entry_time,0,5) }}@if($history->exit_time) · Pulang {{ substr($history->exit_time,0,5) }}@endif</span><span class="status-tag {{ $history->status==='TERLAMBAT'?'late':'' }}">{{ $history->status }}</span></div>@empty<span class="subtle">Belum ada catatan pada periode ini.</span>@endforelse</div></details></td></tr>
                @empty<tr><td colspan="8" class="empty-state">Tidak ada siswa yang sesuai filter.</td></tr>@endforelse
            </tbody></table></div>
        </section>

        <div class="lower-grid">
            <section id="students" class="student-page section-anchor" data-page-view="students" hidden>
                <header class="student-hero">
                    <div class="student-hero-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0M17 8a3 3 0 1 1 0 6M17 16a5 5 0 0 1 5 5"/></svg></div>
                    <div><h1>Data Siswa</h1><p>Kelola data siswa dan generate QR Code</p></div>
                    <button type="button" class="btn btn-primary student-add-button" id="addStudentButton"><span>＋</span> Tambah Siswa</button>
                </header>
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                <details class="student-list-card mb-3" @if($errors->studentImport->any()) open @endif>
                    <summary class="fw-semibold">Impor Siswa dari Excel</summary>
                    <form action="{{ route('admin.students.import') }}" method="post" enctype="multipart/form-data" class="row g-3 mt-1">
                        @csrf
                        <div class="col-12">
                            <p class="mb-1">Unggah Excel yang sudah ada. Lembar pertama perlu memuat kolom <strong>NIS</strong> dan <strong>Nama Siswa</strong>. Kolom <strong>Jenis Kelamin</strong> (L/P) opsional.</p>
                            <p class="small text-secondary mb-1">Format kolom NIS sebagai Teks agar angka nol di awal tetap tersimpan. Maksimal 100 siswa per file.</p>
                            <a href="{{ route('admin.students.import.template') }}">Unduh Contoh Excel</a>
                        </div>
                        @if($errors->studentImport->any())
                            <div class="col-12"><div class="alert alert-danger mb-0" role="alert">{{ $errors->studentImport->first() }}</div></div>
                        @endif
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="importClass">Kelas tujuan</label>
                            <select class="form-select" name="class_id" id="importClass" required>
                                <option value="">Pilih kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label" for="importFile">File Excel (.xlsx)</label>
                            <input type="file" class="form-control" name="file" id="importFile" accept=".xlsx" required>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">Impor dan Buat QR</button>
                        </div>
                    </form>
                </details>
                @if(session('qr_created'))
                    @php $qrData = explode('|', session('qr_created'), 2); @endphp
                    <div class="qr-alert student-qr-alert"><div id="studentQr" class="bg-white p-2 rounded-3 border"></div><div>QR untuk {{ $qrData[0] }} berhasil dibuat.<div class="small subtle">Gunakan tombol QR pada tabel untuk membuat ulang atau mengunduh.</div><button id="downloadQr" class="btn btn-sm btn-outline-primary mt-2">Unduh QR</button><div class="small mt-2">Token privat tersedia untuk administrasi.</div></div></div>
                    <span id="qrToken" class="d-none">{{ $qrData[1] }}</span><span id="qrStudentName" class="d-none">{{ $qrData[0] }}</span>
                @endif
                <section class="student-list-card">
                    <form method="get" action="{{ route('admin.index') }}" class="student-toolbar">
                        <div class="student-search-controls">
                            <label class="student-search-box"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><input type="search" name="student_search" value="{{ $studentSearch }}" placeholder="Cari nama, NIS, atau kelas..." aria-label="Cari nama, NIS, atau kelas"></label>
                            <select name="student_class_id" class="form-select student-class-filter" aria-label="Filter kelas"><option value="">Semua Kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected((string)$studentClassId===(string)$class->id)>{{ $class->name }}</option>@endforeach</select>
                            <button class="btn btn-primary student-search-button" type="submit">Cari</button>
                        </div>
                        <div class="student-total"><strong>{{ number_format($studentCount,0,',','.') }}</strong><span>Total siswa</span></div>
                    </form>
                    <div class="table-responsive student-table-wrap">
                        <table class="table align-middle student-table">
                            <thead><tr><th>No.</th><th>QR Code</th><th>Nama / NIS</th><th>Kelas</th><th>Jenis Kelamin</th><th>Status</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @forelse($students as $index => $student)
                                    <tr>
                                        <td>{{ $students->firstItem() + $index }}</td>
                                        <td><form method="post" action="{{ route('admin.students.qr',$student) }}">@csrf<button class="student-qr-button" type="submit" aria-label="Lihat QR {{ $student->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM19 14h2v2h-2zM19 19h2v2h-7v-2"/></svg><span>Lihat QR</span></button></form></td>
                                        <td><strong class="student-name">{{ $student->name }}</strong><span class="student-nis">NIS {{ $student->nis }}</span></td>
                                        <td>{{ $student->schoolClass?->name ?? '—' }}</td>
                                        <td>{{ $student->gender ?? '—' }}</td>
                                        <td><span class="student-status {{ $student->active ? 'is-active' : 'is-inactive' }}">{{ $student->active ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                                        <td><div class="student-actions"><button type="button" class="student-action edit-student" data-student="{{ $student->toJson() }}" aria-label="Edit {{ $student->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/></svg></button><form method="post" action="{{ route('admin.students.delete',$student) }}" onsubmit="return confirm('Nonaktifkan {{ $student->name }}? Data dan riwayat absensi tetap disimpan.')">@csrf @method('DELETE')<button type="submit" class="student-action delete-student" aria-label="Hapus {{ $student->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/></svg></button></form></div></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="empty-state">Tidak ada data siswa yang cocok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="student-table-footer">
                        <span>{{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} dari {{ number_format($students->total(),0,',','.') }} siswa</span>
                        @if($students->hasPages())
                            <nav class="student-page-nav" aria-label="Navigasi halaman siswa">
                                @if($students->onFirstPage())<span class="student-page-arrow is-disabled" aria-hidden="true">‹</span>@else<a class="student-page-arrow" href="{{ $students->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>@endif
                                <span class="student-page-count">{{ $students->currentPage() }} / {{ $students->lastPage() }}</span>
                                @if($students->hasMorePages())<a class="student-page-arrow" href="{{ $students->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>@else<span class="student-page-arrow is-disabled" aria-hidden="true">›</span>@endif
                            </nav>
                        @endif
                    </div>
                </section>
                <details class="class-management-accordion" id="classes"><summary>Kelola Kelas <span>{{ $classes->count() }} kelas</span></summary>
                    <div class="class-management-content"><div class="section-heading"><div><h2>Pengaturan Kelas</h2><p>Tambah kelas atau ubah kelas yang tersedia.</p></div></div>
                        <form method="post" action="{{ route('admin.classes.store') }}" class="row g-2 mb-3">@csrf<div class="col-5"><input name="name" class="form-control" placeholder="Nama kelas" aria-label="Nama kelas" required></div><div class="col-3"><select name="grade" class="form-select" aria-label="Tingkat kelas"><option>7</option><option>8</option><option>9</option></select></div><div class="col-4"><button class="btn btn-outline-primary w-100">Tambah kelas</button></div></form>
                        @foreach($classes as $class)<div class="class-row"><form method="post" action="{{ route('admin.classes.update',$class) }}" class="d-flex gap-2 mb-2">@csrf @method('PATCH')<input name="name" value="{{ $class->name }}" class="form-control form-control-sm" aria-label="Nama kelas {{ $class->name }}" required><select name="grade" class="form-select form-select-sm" style="max-width:76px" aria-label="Tingkat kelas">@foreach([7,8,9] as $grade)<option value="{{ $grade }}" @selected($class->grade === $grade)>{{ $grade }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary">Simpan</button></form><div class="d-flex justify-content-between align-items-center"><span class="small subtle">{{ $class->students_count }} siswa</span><form method="post" action="{{ route('admin.classes.delete', $class) }}" onsubmit="return confirm('Hapus kelas {{ $class->name }}? Kelas yang masih memiliki siswa tidak dapat dihapus.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" {{ $class->students_count > 0 ? 'disabled title=Pindahkan siswa terlebih dahulu' : '' }}>Hapus</button></form></div></div>@endforeach
                    </div>
                </details>
            </section>
            <section id="qrExport" class="card-box qr-export-page" data-page-view="qr-export" hidden>
                <header class="qr-export-heading"><div><span class="qr-export-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM19 14h2v2h-2zM19 19h2v2h-7v-2"/></svg></span><div><h1>Export QR Code</h1><p>Unduh atau cetak QR Code siswa aktif</p></div></div><div class="qr-export-actions"><select id="qrExportFormat" class="form-select" aria-label="Format export"><option value="pdf">PDF</option><option value="png">PNG</option></select><button type="button" class="btn btn-primary" id="exportQrCodes" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/></svg>Cetak / Simpan PDF (0 terpilih)</button></div></header>
                <section class="qr-export-card-box">
                    @if(session('imported_qr_class'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif
                    <div class="qr-export-toolbar"><label class="qr-export-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><input type="search" id="qrExportSearch" placeholder="Cari nama, NIS, atau kelas..." aria-label="Cari siswa untuk ekspor QR"></label><select id="qrExportClass" class="form-select" aria-label="Filter kelas QR"><option value="">Semua Kelas</option>@foreach($classes as $class)<option value="{{ $class->name }}">{{ $class->name }}</option>@endforeach</select><span id="qrExportCount" class="qr-export-count">{{ $qrExportStudents->count() }} QR Code</span></div>
                    <div class="qr-export-selection-tools"><div><button type="button" id="selectAllQr" class="btn btn-sm btn-outline-primary">Pilih Semua</button> <button type="button" id="clearQrSelection" class="btn btn-sm btn-outline-secondary">Batalkan Pilihan</button></div><strong id="qrSelectedCount" aria-live="polite">0 QR Code dipilih</strong></div>
                    <p class="qr-export-format-note" id="qrExportFormatNote">PDF akan memuat QR Code yang dicentang.</p>
                    <div class="qr-export-grid" id="qrExportGrid">
                        @forelse($qrExportStudents as $qrStudent)
                            <article class="qr-export-student" data-qr-search="{{ $qrStudent['name'] }} {{ $qrStudent['nis'] }} {{ $qrStudent['class'] }}" data-qr-class="{{ $qrStudent['class'] }}" data-student-name="{{ $qrStudent['name'] }}" data-student-nis="{{ $qrStudent['nis'] }}">
                                <label class="qr-export-checkbox"><input type="checkbox" class="qr-card-checkbox" aria-label="Pilih QR {{ $qrStudent['name'] }}"><span>Pilih</span></label>
                                <div class="qr-export-code" data-qr-token="{{ $qrStudent['qr_token'] }}" aria-label="QR Code {{ $qrStudent['name'] }}"></div>
                                <strong>{{ $qrStudent['name'] }}</strong><span>NIS {{ $qrStudent['nis'] }}</span><small>{{ $qrStudent['class'] }}</small>
                            </article>
                        @empty
                            <div class="empty-state qr-export-empty">Belum ada siswa aktif untuk diekspor.</div>
                        @endforelse
                    </div>
                    <div id="qrExportNoResults" class="empty-state d-none">Tidak ada siswa yang cocok dengan pencarian.</div>
                </section>
            </section>
            <div class="d-grid gap-3 align-content-start">
                <section id="schedule" class="card-box section-anchor" data-page-view="schedule" hidden>
                    <div class="section-heading">
                        <div><h2>Pengaturan Jam Absensi</h2><p>Atur jadwal absen masuk dan pulang dalam WIB.</p></div>
                        <span class="metric-icon amber mb-0"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                    </div>
                    <form method="post" action="{{ route('admin.schedule.save') }}" class="row g-2">
                        @csrf
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="scanStartTime">Mulai Absen Masuk</label>
                            <input id="scanStartTime" type="time" name="scan_start_time" value="{{ old('scan_start_time', substr($schedule->scan_start_time ?? '06:00:00', 0, 5)) }}" class="form-control" required>
                            @error('scan_start_time')<div class="small text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="onTimeCutoff">Batas Tepat Waktu</label>
                            <input id="onTimeCutoff" type="time" name="start_time" value="{{ old('start_time', substr($schedule->start_time ?? '07:00:00', 0, 5)) }}" class="form-control" required>
                            @error('start_time')<div class="small text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="checkoutStartTime">Mulai Absen Pulang</label>
                            <input id="checkoutStartTime" type="time" name="checkout_start_time" value="{{ old('checkout_start_time', \App\Models\Schedule::checkoutStart($schedule)) }}" class="form-control" required>
                            @error('checkout_start_time')<div class="small text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">Simpan Pengaturan</button>
                            <div class="small subtle mt-2">Absen masuk setelah batas tepat waktu tercatat terlambat.</div>
                        </div>
                    </form>
                </section>
            </div>
        </div>
        <footer class="text-center small subtle pt-4">SMPN 3 Kragilan · Sistem Absensi</footer>
    </main>
</div>

<div class="modal fade student-modal" id="studentModal" tabindex="-1" aria-labelledby="studentModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form id="studentForm" method="post" action="{{ route('admin.students.store') }}">
            @csrf
            <input type="hidden" name="_method" id="studentMethod" value="POST">
            <input type="hidden" name="student_form" value="1">
            <input type="hidden" name="student_id" id="studentId" value="{{ old('student_id') }}">
            <div class="modal-header"><h2 class="modal-title" id="studentModalTitle">Tambah Siswa</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                @if($errors->any() && old('student_form'))<div class="alert alert-danger py-2">@foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>@endif
                <div class="mb-3"><label class="form-label" for="studentNis">NIS</label><input id="studentNis" name="nis" value="{{ old('nis') }}" class="form-control" placeholder="Masukkan NIS" maxlength="40" required></div>
                <div class="mb-3"><label class="form-label" for="studentName">Nama Lengkap</label><input id="studentName" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama lengkap" maxlength="120" required></div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label d-block">Jenis Kelamin</label><div class="gender-options"><label class="form-check"><input class="form-check-input" type="radio" name="gender" value="Laki-laki" required @checked(old('gender','Laki-laki')==='Laki-laki')><span class="form-check-label">Laki-laki</span></label><label class="form-check"><input class="form-check-input" type="radio" name="gender" value="Perempuan" required @checked(old('gender')==='Perempuan')><span class="form-check-label">Perempuan</span></label></div></div>
                    <div class="col-md-6"><label class="form-label" for="studentClass">Kelas</label><select id="studentClass" name="class_id" class="form-select" required><option value="">Pilih Kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected((string)old('class_id')===(string)$class->id)>{{ $class->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label" for="studentActive">Status</label><select id="studentActive" name="active" class="form-select" required><option value="1" @selected(old('active','1')==='1')>Aktif</option><option value="0" @selected(old('active')==='0')>Tidak Aktif</option></select></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary" id="studentSaveButton">Simpan Data</button></div>
        </form>
    </div></div>
</div>
<div class="loading-overlay" id="pageLoader" role="status" aria-live="polite" aria-hidden="true"><div class="loading-card"><span class="brand-logo-frame"><img src="{{ asset('images/logo-smpn3.png') }}" alt="" width="50" height="50"></span><span class="loading-spinner" aria-hidden="true"></span><span>Memuat dashboard...</span></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    (() => {
        const body = document.body;
        const pageLoader = document.getElementById('pageLoader');
        let loaderFallback;
        function showLoader() { window.clearTimeout(loaderFallback); body.classList.add('is-loading'); pageLoader.setAttribute('aria-hidden','false'); }
        function hideLoader() { body.classList.remove('is-loading'); pageLoader.setAttribute('aria-hidden','true'); window.clearTimeout(loaderFallback); }
        showLoader();
        loaderFallback = window.setTimeout(hideLoader,1600);
        if (document.readyState === 'complete') window.setTimeout(hideLoader,220);
        else window.addEventListener('load',() => window.setTimeout(hideLoader,220),{once:true});
        window.addEventListener('pageshow',hideLoader);
        let currentPage = 'dashboard';
        document.addEventListener('submit',(event) => {
            if (event.target instanceof HTMLFormElement && event.target.checkValidity()) {
                const isLogout = new URL(event.target.action, window.location.href).pathname.endsWith('/admin/logout');
                if (!isLogout) { try { sessionStorage.setItem('admin-active-page', currentPage); } catch (_) {} }
                showLoader(); loaderFallback=window.setTimeout(hideLoader,8000);
            }
        });
        const toggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');
        const navLinks = [...document.querySelectorAll('[data-page-target]')];
        const pageViews = [...document.querySelectorAll('[data-page-view]')];
        const pageTitles = {dashboard:'Dashboard Absensi Siswa',students:'Data Siswa','qr-export':'Export QR Code',attendance:'Rekap Absensi',calendar:'Sistem Absensi Digital',schedule:'Pengaturan Jam Absensi'};
        const validPages = Object.keys(pageTitles);
        const mobileQuery = window.matchMedia('(max-width: 767.98px)');
        if (!mobileQuery.matches && localStorage.getItem('admin-sidebar-collapsed') === 'true') body.classList.add('sidebar-collapsed');
        function updateToggleState() {
            if (mobileQuery.matches) {
                const open = body.classList.contains('mobile-nav-open');
                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
            } else {
                const expanded = !body.classList.contains('sidebar-collapsed');
                toggle.setAttribute('aria-expanded', String(expanded));
                toggle.setAttribute('aria-label', expanded ? 'Ciutkan navigasi' : 'Perluas navigasi');
            }
        }
        function setMobileNav(open) { body.classList.toggle('mobile-nav-open', open); updateToggleState(); }
        updateToggleState();
        toggle.addEventListener('click', () => {
            if (mobileQuery.matches) return setMobileNav(!body.classList.contains('mobile-nav-open'));
            body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('admin-sidebar-collapsed', String(body.classList.contains('sidebar-collapsed')));
            updateToggleState();
        });
        backdrop.addEventListener('click', () => setMobileNav(false));
        function setActive(page) {
            navLinks.forEach((link) => { const active = link.dataset.pageTarget === page; link.classList.toggle('active', active); if (active) link.setAttribute('aria-current','page'); else link.removeAttribute('aria-current'); });
        }
        function showPage(page, options = {}) {
            if (!validPages.includes(page)) page = 'dashboard';
            currentPage = page;
            pageViews.forEach((view) => {
                const active = view.dataset.pageView === page;
                view.hidden = !active;
                view.classList.toggle('page-view-active', active);
            });
            document.querySelector('.lower-grid')?.classList.toggle('one-page', page === 'students' || page === 'schedule' || page === 'qr-export');
            document.querySelector('.page-title').textContent = pageTitles[page];
            setActive(page);
            if (mobileQuery.matches) setMobileNav(false);
            if (options.scroll !== false) window.scrollTo({top:0,left:0,behavior:'auto'});
        }
        navLinks.forEach((link) => link.addEventListener('click', (event) => {
            event.preventDefault();
            showPage(link.dataset.pageTarget);
        }));
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link || link.target === '_blank') return;
            const destination = new URL(link.href, window.location.href);
            if (destination.origin === window.location.origin && destination.pathname === window.location.pathname && destination.search && !destination.hash) {
                try { sessionStorage.setItem('admin-active-page', currentPage); } catch (_) {}
            }
        });
        const importedQrClass = @json(session('imported_qr_class'));
        try {
            const restoredPage = sessionStorage.getItem('admin-active-page');
            sessionStorage.removeItem('admin-active-page');
            const initialPage = importedQrClass ? 'qr-export' : validPages.includes(restoredPage) ? restoredPage : 'dashboard';
            showPage(initialPage, {scroll:false});
        } catch (_) { showPage(importedQrClass ? 'qr-export' : 'dashboard', {scroll:false}); }
        window.addEventListener('resize', () => { if (!mobileQuery.matches) setMobileNav(false); updateToggleState(); });
        const profileToggle = document.getElementById('profileToggle');
        const profileMenu = document.getElementById('profileMenu');
        profileToggle.addEventListener('click', () => { const open = profileMenu.classList.toggle('d-none') === false; profileToggle.setAttribute('aria-expanded', String(open)); });
        document.addEventListener('click', (event) => { if (!event.target.closest('.profile-wrap')) { profileMenu.classList.add('d-none'); profileToggle.setAttribute('aria-expanded','false'); } });

        const dateNode = document.getElementById('currentDate');
        const timeNode = document.getElementById('currentTime');
        const yearNode = document.getElementById('academicYear');
        const refreshClock = () => {
            const now = new Date();
            const format = (options) => new Intl.DateTimeFormat('id-ID', {...options,timeZone:'Asia/Jakarta'}).format(now);
            dateNode.textContent = format({weekday:'long',day:'numeric',month:'long',year:'numeric'});
            timeNode.textContent = `${format({hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false})} WIB`;
            const parts = new Intl.DateTimeFormat('en-US',{timeZone:'Asia/Jakarta',month:'numeric',year:'numeric'}).formatToParts(now);
            const month = Number(parts.find((part) => part.type==='month').value);
            const year = Number(parts.find((part) => part.type==='year').value);
            yearNode.textContent = month >= 7 ? `${year}/${year+1}` : `${year-1}/${year}`;
        };
        refreshClock();
        window.setInterval(refreshClock,1000);

        const token = document.getElementById('qrToken');
        if (token && window.QRCode) {
            new QRCode(document.getElementById('studentQr'),{text:token.textContent.trim(),width:190,height:190,colorDark:'#000000',colorLight:'#ffffff',correctLevel:QRCode.CorrectLevel.M});
            document.getElementById('downloadQr').onclick = () => { const source=document.querySelector('#studentQr canvas'); if(!source)return; const canvas=document.createElement('canvas'); const quietZone=24; canvas.width=source.width+quietZone*2; canvas.height=source.height+quietZone*2; const context=canvas.getContext('2d'); context.fillStyle='#fff'; context.fillRect(0,0,canvas.width,canvas.height); context.drawImage(source,quietZone,quietZone); const link=document.createElement('a'); link.href=canvas.toDataURL('image/png'); link.download='qr-'+document.getElementById('qrStudentName').textContent.trim().replace(/[^a-z0-9]+/gi,'-')+'.png'; link.click(); };
        }
        const qrExportCards = [...document.querySelectorAll('.qr-export-student')];
        if (qrExportCards.length && window.QRCode) {
            qrExportCards.forEach((card) => new QRCode(card.querySelector('.qr-export-code'), {text:card.querySelector('.qr-export-code').dataset.qrToken,width:256,height:256,colorDark:'#102b56',colorLight:'#ffffff',correctLevel:QRCode.CorrectLevel.M}));
        }
        const qrExportSearch = document.getElementById('qrExportSearch');
        const qrExportClass = document.getElementById('qrExportClass');
        if (importedQrClass) qrExportClass.value = importedQrClass;
        const qrExportFormat = document.getElementById('qrExportFormat');
        const exportQrButton = document.getElementById('exportQrCodes');
        const qrExportFormatNote = document.getElementById('qrExportFormatNote');
        const qrSelectedCount = document.getElementById('qrSelectedCount');
        const selectedQrCards = () => qrExportCards.filter((card) => card.querySelector('.qr-card-checkbox').checked);
        function updateQrExportActions() {
            const count = selectedQrCards().length;
            qrSelectedCount.textContent = `${count} QR Code dipilih`;
            exportQrButton.disabled = count === 0;
            if (qrExportFormat.value === 'png') {
                exportQrButton.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 5-5m-5 5-5-5M4 17v4h16v-4"/></svg>Unduh PNG (${count} terpilih)`;
                qrExportFormatNote.textContent = 'QR yang dipilih akan digabung dalam satu lembar PNG.';
            } else {
                exportQrButton.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/></svg>Cetak / Simpan PDF (${count} terpilih)`;
                qrExportFormatNote.textContent = 'PDF akan memuat hanya QR Code yang dicentang.';
            }
        }
        function filterQrExport() {
            const search = qrExportSearch.value.trim().toLocaleLowerCase('id-ID');
            const selectedClass = qrExportClass.value;
            let visible = 0;
            qrExportCards.forEach((card) => {
                const matches = card.dataset.qrSearch.toLocaleLowerCase('id-ID').includes(search) && (!selectedClass || card.dataset.qrClass === selectedClass);
                card.classList.toggle('d-none', !matches);
                if (matches) visible++;
            });
            document.getElementById('qrExportCount').textContent = `${visible} QR Code`;
            document.getElementById('qrExportNoResults').classList.toggle('d-none', visible > 0);
        }
        qrExportSearch.addEventListener('input', filterQrExport);
        qrExportClass.addEventListener('change', filterQrExport);
        document.querySelectorAll('.qr-card-checkbox').forEach((checkbox) => checkbox.addEventListener('change', () => {
            checkbox.closest('.qr-export-student').classList.toggle('is-selected', checkbox.checked);
            updateQrExportActions();
        }));
        document.getElementById('selectAllQr').addEventListener('click', () => {
            qrExportCards.forEach((card) => {
                const selected = !card.classList.contains('d-none');
                card.querySelector('.qr-card-checkbox').checked = selected;
                card.classList.toggle('is-selected', selected);
            });
            updateQrExportActions();
        });
        if (importedQrClass) {
            filterQrExport();
            document.getElementById('selectAllQr').click();
        }
        document.getElementById('clearQrSelection').addEventListener('click', () => {
            qrExportCards.forEach((card) => { card.querySelector('.qr-card-checkbox').checked = false; card.classList.remove('is-selected'); });
            updateQrExportActions();
        });
        qrExportFormat.addEventListener('change', updateQrExportActions);
        function exportSelectedQrPng() {
            const selected = selectedQrCards();
            if (!selected.length) return;
            const cardWidth = 260, cardHeight = 310, margin = 24;
            const columns = selected.length <= 6 ? Math.min(3, selected.length) : Math.ceil(Math.sqrt(selected.length * cardHeight / cardWidth));
            const rows = Math.ceil(selected.length / columns);
            const canvas = document.createElement('canvas');
            canvas.width = margin * 2 + columns * cardWidth;
            canvas.height = margin * 2 + rows * cardHeight;
            const context = canvas.getContext('2d');
            context.fillStyle = '#ffffff'; context.fillRect(0, 0, canvas.width, canvas.height);
            selected.forEach((card, index) => {
                const source = card.querySelector('.qr-export-code canvas');
                if (!source) return;
                const x = margin + (index % columns) * cardWidth;
                const y = margin + Math.floor(index / columns) * cardHeight;
                const qrSize = 200;
                context.fillStyle = '#ffffff'; context.strokeStyle = '#dce5f2'; context.lineWidth = 2;
                context.fillRect(x + 8, y + 8, cardWidth - 16, cardHeight - 16); context.strokeRect(x + 8, y + 8, cardWidth - 16, cardHeight - 16);
                context.drawImage(source, x + (cardWidth - qrSize) / 2, y + 16, qrSize, qrSize);
                context.textAlign = 'center'; context.fillStyle = '#172b4d'; context.font = 'bold 15px Arial';
                context.fillText(card.dataset.studentName, x + cardWidth / 2, y + 242, cardWidth - 24);
                context.fillStyle = '#61718a'; context.font = '12px Arial';
                context.fillText(`NIS ${card.dataset.studentNis} · ${card.dataset.qrClass}`, x + cardWidth / 2, y + 265, cardWidth - 24);
            });
            const link = document.createElement('a'); link.href = canvas.toDataURL('image/png'); link.download = 'qr-siswa-terpilih.png'; link.click();
        }
        exportQrButton.addEventListener('click', () => {
            @if(auth()->user()->canAccessDutyPanel() && !auth()->user()->is_admin)
                const count = document.querySelectorAll('.qr-card-checkbox:checked').length;
                if (count) {
                    fetch(@json(route('admin.qr.export')), {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json'},
                        body: JSON.stringify({format: qrExportFormat.value, count}),
                        keepalive: true
                    }).catch(() => {});
                }
            @endif
            if (qrExportFormat.value === 'png') exportSelectedQrPng();
            else window.print();
        });
        updateQrExportActions();
        const studentForm = document.getElementById('studentForm');
        const studentModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('studentModal'));
        const studentMethod = document.getElementById('studentMethod');
        const studentFormUrl = "{{ route('admin.students.store') }}";
        const studentUpdateUrl = "{{ route('admin.students.update', ['student' => '__STUDENT__']) }}";
        function resetStudentForm() {
            studentForm.reset();
            studentForm.action = studentFormUrl;
            studentMethod.value = 'POST';
            document.getElementById('studentId').value = '';
            document.getElementById('studentModalTitle').textContent = 'Tambah Siswa';
            document.getElementById('studentActive').value = '1';
            studentForm.querySelectorAll('[name="gender"]').forEach((radio) => { radio.checked = radio.value === 'Laki-laki'; });
        }
        document.getElementById('addStudentButton').addEventListener('click', () => { resetStudentForm(); studentModal.show(); });
        document.querySelectorAll('.edit-student').forEach((button) => button.addEventListener('click', () => {
            const student = JSON.parse(button.dataset.student);
            resetStudentForm();
            studentForm.action = studentUpdateUrl.replace('__STUDENT__', student.id);
            studentMethod.value = 'PATCH';
            document.getElementById('studentId').value = student.id;
            document.getElementById('studentModalTitle').textContent = 'Edit Data Siswa';
            document.getElementById('studentNis').value = student.nis;
            document.getElementById('studentName').value = student.name;
            document.getElementById('studentClass').value = student.class_id;
            document.getElementById('studentActive').value = student.active ? '1' : '0';
            studentForm.querySelectorAll('[name="gender"]').forEach((radio) => { radio.checked = radio.value === student.gender; });
            studentModal.show();
        }));
        @if($errors->any() && old('student_form'))
            const oldStudentId = document.getElementById('studentId').value;
            if (oldStudentId) { studentForm.action = studentUpdateUrl.replace('__STUDENT__', oldStudentId); studentMethod.value = 'PATCH'; document.getElementById('studentModalTitle').textContent = 'Edit Data Siswa'; }
            studentModal.show();
        @endif
        if (window.Chart) {
            const chartBase = {responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'bottom',labels:{usePointStyle:true,boxWidth:8,font:{size:10}}}}};
            new Chart(document.getElementById('dailyAttendanceChart'),{type:'bar',data:{labels:@json($chartLabels),datasets:[{label:'Hadir',data:@json($chartPresent),backgroundColor:'#18a66a',borderRadius:5},{label:'Terlambat',data:@json($chartLate),backgroundColor:'#ed9b2d',borderRadius:5}]},options:{...chartBase,scales:{x:{grid:{display:false},ticks:{maxRotation:0,autoSkip:true}},y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#edf1f6'}}}}});
            new Chart(document.getElementById('classAttendanceChart'),{type:'bar',data:{labels:@json($classToday->pluck('name')->values()),datasets:[{label:'Hadir',data:@json($classToday->pluck('present_count')->values()),backgroundColor:'#18a66a',borderRadius:5},{label:'Terlambat',data:@json($classToday->pluck('late_count')->values()),backgroundColor:'#ed9b2d',borderRadius:5}]},options:{...chartBase,scales:{x:{grid:{display:false}},y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#edf1f6'}}}}});
        }
        const holidayForm = document.getElementById('holidayForm');
        const holidayFormModalElement = document.getElementById('holidayFormModal');
        const holidayDetailModalElement = document.getElementById('holidayDetailModal');
        document.body.append(holidayFormModalElement, holidayDetailModalElement);
        const holidayFormModal = bootstrap.Modal.getOrCreateInstance(holidayFormModalElement);
        const holidayDetailModal = bootstrap.Modal.getOrCreateInstance(holidayDetailModalElement);
        const holidayMethod = document.getElementById('holidayMethod');
        const holidayCategoryInput = document.getElementById('holidayCategory');
        const holidaySourceInput = document.getElementById('holidaySource');
        const holidayFormBase = "{{ route('admin.holidays.store') }}";
        const holidayUpdateBase = "{{ route('admin.holidays.update', ['schoolHoliday' => '__HOLIDAY__']) }}";
        function syncHolidaySource() {
            const national = holidayCategoryInput.value === 'national';
            document.getElementById('holidaySourceField').classList.toggle('d-none', !national);
            holidaySourceInput.required = national;
        }
        function resetHolidayForm() {
            holidayForm.reset();
            holidayForm.action = holidayFormBase;
            holidayMethod.value = 'POST';
            document.getElementById('holidayFormTitle').textContent = 'Tambah Hari Libur';
            document.getElementById('holidayStart').value = "{{ now('Asia/Jakarta')->toDateString() }}";
            document.getElementById('holidayEnd').value = "{{ now('Asia/Jakarta')->toDateString() }}";
            document.getElementById('holidayActive').value = '1';
            syncHolidaySource();
        }
        document.getElementById('addHolidayButton').addEventListener('click', resetHolidayForm);
        holidayCategoryInput.addEventListener('change', syncHolidaySource);
        @if($errors->any() && old('holiday_form'))
            syncHolidaySource();
            holidayFormModal.show();
        @endif
        document.querySelectorAll('.holiday-edit').forEach((button) => button.addEventListener('click', () => {
            const holiday = JSON.parse(button.dataset.holiday);
            resetHolidayForm();
            holidayForm.action = holidayUpdateBase.replace('__HOLIDAY__', holiday.id);
            holidayMethod.value = 'PUT';
            document.getElementById('holidayFormTitle').textContent = 'Edit Hari Libur';
            document.getElementById('holidayName').value = holiday.name;
            holidayCategoryInput.value = holiday.category;
            document.getElementById('holidayStart').value = holiday.start_date.slice(0, 10);
            document.getElementById('holidayEnd').value = holiday.end_date.slice(0, 10);
            document.getElementById('holidayDescription').value = holiday.description || '';
            document.getElementById('holidayActive').value = holiday.is_active ? '1' : '0';
            holidaySourceInput.value = holiday.source_url || '';
            syncHolidaySource();
            holidayFormModal.show();
        }));
        function addDetailLine(parent, label, value) {
            const line = document.createElement('p');
            line.className = 'mb-2';
            const strong = document.createElement('strong');
            strong.textContent = label + ': ';
            line.append(strong, document.createTextNode(value || '—'));
            parent.appendChild(line);
        }
        document.querySelectorAll('.holiday-detail').forEach((button) => button.addEventListener('click', () => {
            const holiday = JSON.parse(button.dataset.holiday);
            const body = document.getElementById('holidayDetailBody');
            body.replaceChildren();
            addDetailLine(body, 'Nama hari libur', holiday.name);
            addDetailLine(body, 'Kategori', holiday.category === 'national' ? 'Nasional' : 'Khusus sekolah');
            addDetailLine(body, 'Tanggal', holiday.start_date.slice(0,10) + (holiday.end_date.slice(0,10) !== holiday.start_date.slice(0,10) ? ' – ' + holiday.end_date.slice(0,10) : ''));
            addDetailLine(body, 'Keterangan', holiday.description);
            addDetailLine(body, 'Status', holiday.is_active ? 'Aktif' : 'Nonaktif');
            if (holiday.source_url) {
                const source = document.createElement('a'); source.href = holiday.source_url; source.target = '_blank'; source.rel = 'noopener'; source.textContent = 'Buka sumber resmi'; body.appendChild(source);
            }
            document.getElementById('holidayDetailTitle').textContent = holiday.name;
            holidayDetailModal.show();
        }));
        document.querySelectorAll('[data-calendar-date]').forEach((cell) => cell.addEventListener('click', () => {
            const date = new Date(cell.dataset.calendarDate + 'T12:00:00');
            const body = document.getElementById('holidayDetailBody');
            body.replaceChildren();
            addDetailLine(body, 'Tanggal lengkap', new Intl.DateTimeFormat('id-ID', {weekday:'long',day:'numeric',month:'long',year:'numeric',timeZone:'Asia/Jakarta'}).format(date));
            const holidays = JSON.parse(cell.dataset.holidays || '[]');
            if (holidays.length) holidays.forEach((holiday) => {
                const card = document.createElement('div'); card.className = 'border rounded-3 p-3 mb-2';
                const title = document.createElement('strong'); title.textContent = holiday.name;
                card.appendChild(title);
                const category = document.createElement('div'); category.className = 'small subtle'; category.textContent = holiday.category === 'national' ? 'Hari Libur Nasional' : 'Hari Libur Khusus Sekolah'; card.appendChild(category);
                if (holiday.description) { const description = document.createElement('p'); description.className = 'small mb-0 mt-2'; description.textContent = holiday.description; card.appendChild(description); }
                body.appendChild(card);
            });
            else { addDetailLine(body, 'Hari libur', 'Tidak ada'); addDetailLine(body, 'Kehadiran', `${cell.dataset.present} hadir, ${cell.dataset.late} terlambat`); }
            document.getElementById('holidayDetailTitle').textContent = 'Informasi Tanggal';
            holidayDetailModal.show();
        }));
        syncHolidaySource();
    })();
</script>
</body>
</html>
