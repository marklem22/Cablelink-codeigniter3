<?php
$editing = isset($editing) ? $editing : null;
$privacy_sections = isset($privacy_sections) && is_array($privacy_sections) ? $privacy_sections : array();
$privacy_seal_image = isset($privacy_seal_image) && $privacy_seal_image !== ''
    ? (string)$privacy_seal_image
    : 'assets/modern/images/privacypolicy/dpseal_2024.png';
$privacy_seal_url = base_url($privacy_seal_image);
$privacy_default_seal = 'assets/modern/images/privacypolicy/dpseal_2024.png';
$privacy_default_seal_url = base_url($privacy_default_seal);
$icon_options = array(
    'document' => 'Document',
    'balance' => 'Privacy principles',
    'person' => 'Person / information',
    'clipboard' => 'Processing / checklist',
    'shield' => 'Rights / protection',
    'lock' => 'Security / care',
    'archive' => 'Retention / archive',
    'mail' => 'Contact / email',
);

$privacy_icon_svg = function ($icon) {
    switch ((string)$icon) {
        case 'balance': return '<svg viewBox="0 0 24 24"><path d="M12 4v16M6 7h12"></path><path d="m7 7-3 5h6L7 7ZM17 7l-3 5h6l-3-5Z"></path><path d="M9 20h6"></path></svg>';
        case 'person': return '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"></circle><path d="M5 21c.6-4 3-6 7-6s6.4 2 7 6"></path></svg>';
        case 'clipboard': return '<svg viewBox="0 0 24 24"><rect height="16" rx="2" width="12" x="6" y="5"></rect><path d="M9 5V3h6v2M9 12l2 2 4-4M9 17h6"></path></svg>';
        case 'shield': return '<svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 4.7-2.9 8.8-7 10-4.1-1.2-7-5.3-7-10V6l7-3Z"></path><path d="M9 12.5 11 15l4-5"></path></svg>';
        case 'lock': return '<svg viewBox="0 0 24 24"><rect height="10" rx="2" width="14" x="5" y="10"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v2"></path></svg>';
        case 'archive': return '<svg viewBox="0 0 24 24"><path d="M5 8h14v11H5z"></path><path d="M8 8V5h8v3M9 13h6"></path></svg>';
        case 'mail': return '<svg viewBox="0 0 24 24"><rect height="12" rx="2" width="16" x="4" y="6"></rect><path d="m5 8 7 5 7-5"></path></svg>';
        case 'document':
        default: return '<svg viewBox="0 0 24 24"><path d="M7 3h7l3 3v15H7z"></path><path d="M14 3v4h4M10 12h4M10 16h4"></path></svg>';
    }
};
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* Visual Privacy editor: intentionally self-contained so it cannot interfere with the public theme. */
.pve{display:grid;gap:14px}.pve *{box-sizing:border-box}.pve button,.pve select,.pve input{font:inherit}
.pve__topbar{position:sticky;top:0;z-index:25;display:flex;align-items:center;justify-content:space-between;gap:14px;padding:11px 14px;border:1px solid #d9e2ec;border-radius:14px;background:#fff;box-shadow:0 8px 24px rgba(27,45,72,.08)}
.pve__topbar-left,.pve__topbar-right,.pve__publish{display:flex;align-items:center;gap:10px}.pve__topbar h2{margin:0;font-size:16px;color:#17243a}.pve__topbar small{display:block;margin-top:2px;color:#718096;font-size:11px}.pve__status{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:999px;background:#edf4fb;color:#58708b;font-size:11px;font-weight:800}.pve__status:before{content:"";width:7px;height:7px;border-radius:50%;background:#91a4b8}.pve__status.is-dirty{background:#fff6df;color:#8c6400}.pve__status.is-dirty:before{background:#f0a500}
.pve__publish{font-size:12px;font-weight:800;color:#394c63}.pve__publish input{width:17px;height:17px}.pve__button{border:1px solid #cbd7e4;background:#fff;color:#2d4158;border-radius:9px;min-height:38px;padding:8px 12px;font-weight:800;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:7px}.pve__button:hover{background:#f5f9fd}.pve__button--primary{border-color:#096cc6;background:#096cc6;color:#fff}.pve__button--primary:hover{background:#075ba8}.pve__button--danger{border-color:#efc6ca;color:#a51d2d}.pve__button:disabled{opacity:.45;cursor:not-allowed}
.pve__formatbar{position:sticky;top:74px;z-index:24;display:flex;align-items:center;gap:5px;flex-wrap:wrap;padding:8px 10px;border:1px solid #d9e2ec;border-radius:12px;background:#fff;box-shadow:0 5px 18px rgba(27,45,72,.06)}.pve__formatbar-label{font-size:11px;font-weight:800;color:#718096;margin-right:5px}.pve__formatbar button{border:1px solid #d7e0ea;background:#fff;color:#34495e;border-radius:7px;min-width:32px;height:32px;padding:0 8px;font-weight:800;cursor:pointer}.pve__formatbar button:hover:not(:disabled){background:#eef5fb}.pve__formatbar button:disabled{opacity:.35;cursor:not-allowed}.pve__formatbar .pve__format-separator{width:1px;height:22px;background:#e0e7ee;margin:0 3px}
.pve__workspace{display:grid;grid-template-columns:minmax(0,1fr) 270px;gap:14px;align-items:start}.pve__canvas-shell{min-width:0;padding:18px;border:1px solid #dbe4ed;border-radius:16px;background:#eef2f6;overflow:hidden}.pve__canvas{overflow:hidden;border-radius:14px;background:#f6f8fb;box-shadow:0 8px 24px rgba(30,50,80,.10);font-family:"Segoe UI",Arial,Helvetica,sans-serif;color:#26364a}
.pve__hero{position:relative;overflow:hidden;min-height:228px;padding:42px 58px;background:#086db8;color:#fff}.pve__hero:before,.pve__hero:after{content:"";position:absolute;border-radius:50%;border:1px solid rgba(255,255,255,.08)}.pve__hero:before{width:340px;height:340px;right:-90px;top:-180px}.pve__hero:after{width:220px;height:220px;left:34%;bottom:-175px}.pve__hero-inner{position:relative;z-index:1;max-width:780px}.pve__breadcrumb{display:flex;align-items:center;gap:9px;font-size:11px;color:rgba(255,255,255,.75);margin-bottom:20px}.pve__eyebrow{display:inline-block;padding:6px 12px;border-radius:999px;background:rgba(255,255,255,.13);font-size:10px;font-weight:900;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px}.pve__page-title{margin:0;max-width:760px;color:#fff;font-size:39px;line-height:1.08;font-weight:800;outline:none;border-radius:6px}.pve__page-title:focus{box-shadow:0 0 0 2px rgba(255,255,255,.65);background:rgba(255,255,255,.08)}.pve__page-title:after{content:".";color:#8bc63e}.pve__hero-description{max-width:720px;margin:12px 0 0;color:rgba(255,255,255,.82);font-size:14px;line-height:1.65}
.pve__document{padding:36px 52px 58px}.pve__stack{display:grid;gap:22px;max-width:1020px;margin:0 auto}.pve__card{background:#fff;border:1px solid #e0e6ed;border-radius:15px;box-shadow:0 5px 18px rgba(32,49,73,.07)}.pve__intro{padding:34px 38px}.pve__intro-grid{display:grid;grid-template-columns:minmax(0,1fr) 170px;gap:34px;align-items:start}.pve__tag{display:inline-block;padding:5px 10px;border-radius:999px;background:#eef5fb;color:#2674b7;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.06em;margin-bottom:11px}.pve__section-title{margin:0 0 16px;color:#1e2f43;font-family:inherit;font-size:23px;line-height:1.25;font-weight:800;letter-spacing:0;outline:none;border-radius:5px}.pve__section-title:focus{box-shadow:0 0 0 2px #98c8ef;background:#f5fbff}.pve__rich{outline:none;border-radius:7px;min-height:32px;color:#46586d;font-family:inherit;font-size:14px;line-height:1.68;font-weight:400;letter-spacing:0}.pve__rich:focus{box-shadow:0 0 0 2px #a9d2f3;background:#fbfdff}.pve__rich p{margin:0 0 14px;font:inherit;color:inherit}.pve__rich p:last-child{margin-bottom:0}.pve__rich ul,.pve__rich ol{margin:8px 0 15px;padding-left:24px;font:inherit}.pve__rich li{margin:6px 0;font:inherit;color:inherit}.pve__rich h3,.pve__rich h4{margin:19px 0 8px;color:#21354c;font-family:inherit;font-size:14px;line-height:1.45;font-weight:800}.pve__rich strong,.pve__rich b{font-weight:700}.pve__rich a{color:#0a66b7}.pve__seal{position:relative;margin:0;text-align:center;border-radius:12px;padding:8px;transition:background .15s,box-shadow .15s}.pve__seal:hover{background:#f6fbff;box-shadow:0 0 0 1px #b8d8f0}.pve__seal img{display:block;width:100%;max-width:145px;height:auto;margin:0 auto;cursor:pointer}.pve__seal-note{margin-top:8px;color:#75879a;font-size:10px;line-height:1.4}.pve__seal-replace{position:absolute;right:8px;top:8px;width:32px;height:32px;padding:0;border:1px solid #cbd9e6;border-radius:8px;background:#fff;color:#0b6fb8;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 3px 10px rgba(20,54,84,.10)}.pve__seal-replace svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.pve__details{padding:34px 38px}.pve__detail-list{display:grid;gap:0}.pve__section{position:relative;display:grid;grid-template-columns:38px minmax(0,1fr);gap:16px;padding:25px 0;border-bottom:1px solid #e5eaf0}.pve__section:last-child{border-bottom:0}.pve__topic-icon{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:7px;background:#096fbd;color:#fff}.pve__topic-icon svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.pve__section-main{min-width:0}.pve__section .pve__section-title{font-size:18px;line-height:1.3;margin:3px 0 11px}.pve__section.is-contact{margin:18px -13px 2px;padding:24px 26px;border:0;border-radius:10px;background:#096db8;color:#fff}.pve__section.is-contact .pve__topic-icon{background:rgba(255,255,255,.14)}.pve__section.is-contact .pve__section-title,.pve__section.is-contact .pve__rich,.pve__section.is-contact .pve__rich h3,.pve__section.is-contact .pve__rich a{color:#fff}.pve__section.is-contact .pve__rich{color:rgba(255,255,255,.92)}.pve__section.is-hidden{opacity:.48}.pve__section.is-hidden:after{content:"Hidden on public page";position:absolute;right:8px;top:8px;padding:4px 7px;border-radius:999px;background:#fff1d6;color:#8c6100;font-size:9px;font-weight:900}
.pve__editable{transition:box-shadow .15s,background .15s}.pve__editable:hover{box-shadow:0 0 0 1px #9cc8ea;background:#fbfdff}
/* The hero title receives the shared editable white background on hover, so switch its text to a readable dark color in that state. */
.pve__page-title.pve__editable:hover,.pve__page-title.pve__editable:focus{color:#17243a;background:#fbfdff;caret-color:#17243a}
/* Contact-card editors keep the dark-card treatment while editing. The generic editable focus/hover background is white, which would otherwise make the contact text appear to disappear. */
.pve__section.is-contact .pve__editable:hover,.pve__section.is-contact .pve__editable:focus{background:rgba(255,255,255,.08)!important;box-shadow:0 0 0 2px rgba(255,255,255,.40)!important;color:#fff!important}
.pve__section.is-contact .pve__rich:focus,.pve__section.is-contact .pve__section-title:focus{background:rgba(255,255,255,.08)!important;color:#fff!important}
.pve__section.is-contact .pve__rich:focus p,.pve__section.is-contact .pve__rich:focus li,.pve__section.is-contact .pve__rich:focus strong,.pve__section.is-contact .pve__rich:focus b,.pve__section.is-contact .pve__rich:focus h3,.pve__section.is-contact .pve__rich:focus h4,.pve__section.is-contact .pve__rich:focus a{color:#fff!important}
.pve__contact-fields{display:grid;gap:8px;margin-top:4px}.pve__contact-row{display:grid;grid-template-columns:minmax(210px,32%) minmax(0,1fr);gap:18px;align-items:start}.pve__contact-label{color:#fff;font-size:14px;line-height:1.5;font-weight:800;cursor:default;user-select:none}.pve__contact-value{display:block;min-height:26px;padding:2px 5px;margin:-2px -5px;border-radius:5px;color:#fff;font-size:14px;line-height:1.5;font-weight:400;outline:none;overflow-wrap:anywhere}.pve__contact-value:empty:before{content:'Click to enter value';color:rgba(255,255,255,.48)}.pve__contact-value:hover,.pve__contact-value:focus{background:rgba(255,255,255,.10)!important;box-shadow:0 0 0 2px rgba(255,255,255,.38)!important}.pve__contact-note{margin-top:18px;padding:2px 5px;margin-left:-5px;border-radius:5px;color:rgba(255,255,255,.78);font-size:13px;line-height:1.55;outline:none}.pve__contact-note:hover,.pve__contact-note:focus{background:rgba(255,255,255,.08)!important;box-shadow:0 0 0 2px rgba(255,255,255,.32)!important;color:#fff!important}
.pve__selected{outline:2px solid #1683d8;outline-offset:5px;border-radius:8px}.pve__section.pve__selected{outline-offset:3px}.pve__click-tip{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:14px;color:#718096;font-size:10px}.pve__click-tip:before{content:"✎";color:#0b76c5;font-weight:900}
.pve__add-row{display:flex;align-items:center;justify-content:center;padding:24px 0 2px}.pve__add-section{border:1px dashed #8eb9d9;background:#f7fbff;color:#0b6fb8;border-radius:10px;padding:10px 16px;font-weight:900;cursor:pointer}.pve__add-section:hover{background:#edf7ff}
.pve__inspector{position:sticky;top:127px;border:1px solid #d9e2ec;border-radius:14px;background:#fff;box-shadow:0 7px 20px rgba(27,45,72,.06);overflow:hidden}.pve__inspector-head{padding:14px 15px;border-bottom:1px solid #e6ebf0}.pve__inspector-head h3{margin:0;font-size:14px;color:#1f3044}.pve__inspector-head p{margin:4px 0 0;color:#7b8a9a;font-size:10px;line-height:1.45}.pve__inspector-body{display:grid;gap:13px;padding:14px 15px}.pve__field{display:grid;gap:6px}.pve__field>span{font-size:10px;font-weight:900;color:#53677d;text-transform:uppercase;letter-spacing:.04em}.pve__field select{width:100%;min-height:38px;padding:7px 9px;border:1px solid #cfd9e4;border-radius:8px;background:#fff;color:#253a52}.pve__switch{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:800;color:#33485f}.pve__switch input{width:17px;height:17px}.pve__move-row{display:grid;grid-template-columns:1fr 1fr;gap:7px}.pve__inspector-empty{padding:18px 15px;color:#7a8999;font-size:11px;line-height:1.55}.pve__help{padding:11px 13px;border-radius:10px;background:#f4f8fc;color:#5d7085;font-size:10px;line-height:1.55}.pve__media-panel{display:grid;gap:10px;padding:12px;border:1px solid #dbe5ef;border-radius:11px;background:#f8fbfe}.pve__media-title{font-size:10px;font-weight:900;color:#53677d;text-transform:uppercase;letter-spacing:.04em}.pve__media-preview{display:flex;align-items:center;gap:10px}.pve__media-preview img{width:58px;height:78px;object-fit:contain;border:1px solid #dce5ee;border-radius:8px;background:#fff}.pve__media-meta{min-width:0;display:grid;gap:4px}.pve__media-meta strong{font-size:11px;color:#2d435a}.pve__media-meta span{font-size:9px;color:#75879a;overflow-wrap:anywhere}.pve__media-actions{display:flex;gap:7px;flex-wrap:wrap}.pve__media-actions .pve__button{min-height:34px;padding:6px 9px;font-size:11px}.pve__button svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}.pve__hidden-inputs{display:none!important}
@media(max-width:1180px){.pve__workspace{grid-template-columns:1fr}.pve__inspector{position:static}.pve__inspector-body{grid-template-columns:repeat(2,minmax(0,1fr))}.pve__inspector-head,.pve__inspector-empty{grid-column:1/-1}}
@media(max-width:850px){.pve__contact-row{grid-template-columns:1fr;gap:2px}.pve__topbar{align-items:flex-start;flex-direction:column}.pve__topbar-right{width:100%;flex-wrap:wrap}.pve__formatbar{top:0;position:relative}.pve__canvas-shell{padding:8px}.pve__hero{padding:34px 24px}.pve__page-title{font-size:31px}.pve__document{padding:24px 14px 36px}.pve__intro,.pve__details{padding:24px 20px}.pve__intro-grid{grid-template-columns:1fr}.pve__seal{display:none}.pve__inspector-body{grid-template-columns:1fr}}

/* v3.3 visual-editor refinements */
:root{--pve-admin-header-height:60px}
#privacy-visual-form{display:grid;gap:14px}
.pve,.pve button,.pve select,.pve input,.pve textarea{font-family:"Montserrat",Arial,Helvetica,sans-serif}
.pve__canvas{font-family:"Montserrat",Arial,Helvetica,sans-serif}
.pve__topbar{height:var(--pve-admin-header-height);min-height:var(--pve-admin-header-height);padding-top:0;padding-bottom:0}
.pve__formatbar{top:calc(var(--pve-admin-header-height) + 14px);margin:0}
.pve__workspace{grid-template-columns:minmax(0,1fr)}
.pve__workspace.is-inspector-open{grid-template-columns:minmax(0,1fr) 270px}
.pve__inspector[hidden]{display:none!important}
.pve__inspector-head{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}
.pve__inspector-close{flex:0 0 32px;width:32px;height:32px;border:1px solid #d7e0ea;border-radius:8px;background:#fff;color:#486078;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
.pve__inspector-close:hover{background:#f1f6fb;color:#0b6fbd}
.pve__inspector-close svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}
.pve__move-row .pve__button{min-width:0;white-space:nowrap;padding-left:8px;padding-right:8px;gap:5px;font-size:11px;line-height:1}
.pve__move-row .pve__button span{display:block;white-space:nowrap}
.pve__move-row .pve__button svg{flex:0 0 15px;width:15px;height:15px}
.pve__seal-actions{position:absolute;right:8px;top:8px;display:flex;gap:6px;z-index:2}
.pve__seal-actions .pve__seal-replace{position:static;right:auto;top:auto}
/* Make list markers explicit because the admin theme resets list styles globally. */
.pve__rich ul,.pve__rich ol{display:block!important;margin:9px 0 16px!important;padding-left:28px!important;list-style-position:outside!important}
.pve__rich ul{list-style-type:disc!important}
.pve__rich ul ul{list-style-type:circle!important}
.pve__rich ul ul ul{list-style-type:square!important}
.pve__rich ol{list-style-type:decimal!important}
.pve__rich ol.privacy-policy__list--lettered{list-style-type:upper-alpha!important}
.pve__rich ol.privacy-policy__list--lettered ol{list-style-type:lower-alpha!important}
.pve__rich li{display:list-item!important;padding-left:2px!important}
.pve__rich li::marker{color:currentColor;font-weight:700}
.pve__section.is-contact .pve__rich li::marker{color:#fff}
@media(max-width:1180px){
  .pve__workspace,.pve__workspace.is-inspector-open{grid-template-columns:1fr}
  .pve__inspector{position:fixed;right:18px;top:calc(var(--pve-admin-header-height) + 18px);bottom:18px;width:min(350px,calc(100vw - 36px));max-height:calc(100vh - var(--pve-admin-header-height) - 36px);overflow:auto;z-index:80;box-shadow:0 18px 55px rgba(20,38,61,.22)}
  .pve__inspector-body{grid-template-columns:1fr}
}
@media(max-width:850px){
  #privacy-visual-form{gap:10px}
  .pve__topbar{height:auto;min-height:var(--pve-admin-header-height);padding:10px 12px}
  .pve__topbar-left,.pve__topbar-right{width:100%}
  .pve__topbar-right{display:grid;grid-template-columns:auto 1fr 1fr;align-items:center}
  .pve__topbar-right .pve__button{width:100%}
  .pve__formatbar{position:relative;top:auto;flex-wrap:nowrap;overflow-x:auto;overscroll-behavior-inline:contain;-webkit-overflow-scrolling:touch;padding:8px}
  .pve__formatbar>*{flex:0 0 auto}
  .pve__canvas-shell{padding:6px;border-radius:12px}
  .pve__hero{min-height:auto;padding:30px 20px}
  .pve__hero-description{font-size:12px}
  .pve__document{padding:18px 10px 30px}
  .pve__intro,.pve__details{padding:20px 16px}
  .pve__intro-grid{grid-template-columns:1fr}
  .pve__seal{display:block!important;max-width:170px;justify-self:center;margin-top:12px}
  .pve__section{grid-template-columns:32px minmax(0,1fr);gap:10px;padding:20px 0}
  .pve__section.is-contact{margin:12px -6px 2px;padding:18px 14px}
  .pve__contact-row{grid-template-columns:1fr;gap:3px}
  .pve__contact-label{font-size:12px}
  .pve__contact-value{font-size:13px}
}
@media(max-width:640px){
  .pve__topbar-left{align-items:flex-start;flex-wrap:wrap}
  .pve__topbar-left>div{min-width:0;flex:1 1 180px}
  .pve__status{flex:0 0 auto}
  .pve__topbar-right{grid-template-columns:1fr 1fr}
  .pve__publish{grid-column:1/-1}
  .pve__page-title{font-size:27px}
  .pve__section-title{font-size:20px}
  .pve__section .pve__section-title{font-size:16px}
  .pve__rich{font-size:13px;line-height:1.65}
  .pve__inspector{left:0;right:0;top:auto;bottom:0;width:100%;max-height:72vh;border-radius:18px 18px 0 0;border-bottom:0;z-index:100;box-shadow:0 -14px 45px rgba(20,38,61,.26)}
  .pve__inspector-head{position:sticky;top:0;z-index:2;background:#fff}
  .pve__move-row{grid-template-columns:1fr 1fr}
}


/* v3.4 responsive chrome + inspector polish */
:root{
  --pve-editor-topbar-height:60px;
  --pve-inspector-top:150px;
}

/* Keep the editor action bar clean at every width. */
.pve__topbar{
  min-width:0;
  gap:12px;
}
.pve__topbar-left{
  min-width:0;
  flex:1 1 auto;
}
.pve__topbar-left>div{
  min-width:0;
}
.pve__topbar h2{
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.pve__topbar small{
  font-size:12px;
  line-height:1.4;
}
.pve__topbar-right{
  flex:0 0 auto;
  min-width:0;
  flex-wrap:nowrap;
}
.pve__topbar-right .pve__button{
  min-height:40px;
  padding:9px 14px;
  font-size:13px;
  font-weight:700;
  line-height:1;
  white-space:nowrap;
  flex:0 0 auto;
}
.pve__topbar-right .pve__button--primary{
  min-width:118px;
}
.pve__publish{
  white-space:nowrap;
  font-size:13px;
}

/* Toolbar follows the measured editor bar height, including responsive wrapping. */
.pve__formatbar{
  top:calc(var(--pve-editor-topbar-height) + 14px);
}

/* Center the inspector heading while preserving an obvious close control. */
.pve__inspector-head{
  position:relative;
  display:block;
  padding:16px 48px 15px;
  text-align:center;
}
.pve__inspector-head h3{
  font-size:16px;
  line-height:1.3;
  font-weight:700;
}
.pve__inspector-head p{
  margin:6px auto 0;
  max-width:240px;
  font-size:12.5px;
  line-height:1.55;
  color:#64788e;
}
.pve__inspector-close{
  position:absolute;
  top:12px;
  right:12px;
}
.pve__help{
  padding:13px 14px;
  font-size:12.5px;
  line-height:1.6;
}
.pve__field>span{
  font-size:11px;
}
.pve__switch{
  font-size:13px;
}

/* Never allow the movement labels to break onto two lines. */
.pve__move-row{
  grid-template-columns:minmax(0,1fr) minmax(0,1fr);
}
.pve__move-row .pve__button{
  min-width:0;
  width:100%;
  height:40px;
  padding:8px 7px;
  font-size:10.5px;
  line-height:1;
  white-space:nowrap;
}
.pve__move-row .pve__button span{
  display:inline;
  white-space:nowrap;
}

/* Medium-width inspector floats below the formatting toolbar, not over it. */
@media (max-width:1180px) and (min-width:641px){
  .pve__inspector{
    top:var(--pve-inspector-top);
    bottom:18px;
    max-height:calc(100vh - var(--pve-inspector-top) - 18px);
  }
}

/* Content-area crowding happens well before a phone breakpoint because of the admin sidebar. */
@media(max-width:1320px){
  .pve__topbar{
    height:auto;
    min-height:var(--pve-admin-header-height);
    flex-wrap:wrap;
    padding:9px 12px;
  }
  .pve__topbar-left{
    flex:1 1 420px;
  }
  .pve__topbar-right{
    margin-left:auto;
  }
}

@media(max-width:1040px){
  .pve__topbar-left,
  .pve__topbar-right{
    width:100%;
  }
  .pve__topbar-right{
    justify-content:flex-end;
  }
  .pve__status{
    flex:0 0 auto;
  }
}

@media(max-width:850px){
  .pve__topbar{
    gap:9px;
    padding:10px;
  }
  .pve__topbar-left{
    align-items:center;
    flex-direction:row;
    flex-wrap:nowrap;
  }
  .pve__topbar h2{
    font-size:15px;
  }
  .pve__topbar small{
    font-size:11px;
  }
  .pve__topbar-right{
    display:flex;
    flex-wrap:nowrap;
    justify-content:flex-end;
    gap:7px;
  }
  .pve__topbar-right .pve__button{
    width:auto;
    min-width:0;
    padding:9px 12px;
  }
  .pve__topbar-right .pve__button--primary{
    min-width:112px;
  }
}

@media(max-width:640px){
  .pve__topbar-left{
    align-items:flex-start;
    flex-wrap:wrap;
  }
  .pve__topbar h2{
    white-space:normal;
  }
  .pve__topbar-right{
    display:grid;
    grid-template-columns:auto 1fr 1fr;
    width:100%;
    gap:7px;
  }
  .pve__publish{
    grid-column:auto;
    justify-self:start;
    align-self:center;
  }
  .pve__topbar-right .pve__button{
    width:100%;
    min-height:38px;
    padding:8px 9px;
    font-size:12px;
  }
  .pve__topbar-right .pve__button--primary{
    min-width:0;
  }
  .pve__inspector-head{
    padding:16px 52px 14px;
  }
  .pve__inspector-head p{
    max-width:280px;
    font-size:13px;
  }
  .pve__help{
    font-size:13px;
  }
}

@media(max-width:430px){
  .pve__topbar-right{
    grid-template-columns:1fr 1fr;
  }
  .pve__publish{
    grid-column:1/-1;
  }
}


/* v3.6: inspector layout, in-panel formatting and website-accurate admin brand support */
.ma-page-header .ma-page-actions{display:none!important}

/* Section settings card is centered as a card; its copy remains left-aligned. */
.pve__workspace.is-inspector-open{grid-template-columns:minmax(0,1fr) 300px}
.pve__inspector{
  width:100%;
  max-width:300px;
  justify-self:center;
  text-align:left;
}
.pve__inspector-head{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:14px;
  padding:15px 15px 14px;
  text-align:left;
}
.pve__inspector-head>div{min-width:0;flex:1 1 auto}
.pve__inspector-head h3{
  margin:0;
  font-size:15px;
  line-height:1.35;
  font-weight:700;
  text-align:left;
}
.pve__inspector-head p{
  margin:5px 0 0;
  max-width:none;
  font-size:12.5px;
  line-height:1.55;
  text-align:left;
}
.pve__inspector-close{position:static;top:auto;right:auto;flex:0 0 32px}
.pve__inspector-body{gap:14px;padding:14px 15px 15px}
.pve__help{font-size:12.5px;line-height:1.6}

/* Formatting controls now belong to Section settings instead of consuming page width. */
.pve__inspector .pve__formatbar{
  position:static;
  top:auto;
  z-index:auto;
  display:flex;
  align-items:center;
  gap:6px;
  flex-wrap:wrap;
  width:100%;
  margin:0 0 2px;
  padding:10px;
  border:1px solid #e0e7ef;
  border-radius:10px;
  background:#f7fafc;
  box-shadow:none;
}
.pve__inspector .pve__formatbar-label{
  flex:0 0 100%;
  width:100%;
  margin:0 0 2px;
  color:#53677d;
  font-size:10px;
  font-weight:900;
  letter-spacing:.04em;
  text-transform:uppercase;
}
.pve__inspector .pve__formatbar button{
  flex:1 1 34px;
  min-width:34px;
  height:32px;
  padding:0 7px;
  font-size:11px;
}
.pve__inspector .pve__formatbar .pve__format-separator{display:none}

/* Keep the inspector docked to the right on tablets so it does not cover the section being edited. */
@media (max-width:1180px) and (min-width:641px){
  .pve__workspace,.pve__workspace.is-inspector-open{grid-template-columns:1fr}
  .pve__inspector{
    left:auto;
    right:18px;
    top:var(--pve-inspector-top);
    bottom:18px;
    transform:none;
    width:min(360px,calc(100vw - 36px));
    max-width:360px;
    max-height:calc(100vh - var(--pve-inspector-top) - 18px);
    overflow:auto;
  }
}
@media(max-width:640px){
  .pve__inspector{
    left:50%;right:auto;top:auto;bottom:0;
    transform:translateX(-50%);
    width:min(100%,430px);
    max-width:430px;
    max-height:76vh;
  }
  .pve__inspector-head{padding:15px 15px 13px}
  .pve__inspector-head p,.pve__help{font-size:12.5px}
  .pve__inspector .pve__formatbar{padding:9px}
}


/* v3.7: floating bottom action bar + compact in-inspector formatting */
:root{
  --pve-floating-bar-height:64px;
  --pve-floating-bar-bottom:18px;
  --pve-floating-bar-left:18px;
  --pve-floating-bar-width:620px;
}

#privacy-visual-form{
  padding-bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 28px);
}

.pve__topbar{
  position:fixed!important;
  top:auto!important;
  bottom:var(--pve-floating-bar-bottom)!important;
  left:var(--pve-floating-bar-left)!important;
  right:auto!important;
  width:var(--pve-floating-bar-width)!important;
  max-width:calc(100vw - 32px)!important;
  height:auto!important;
  min-height:var(--pve-floating-bar-height)!important;
  z-index:92;
  margin:0!important;
  padding:9px 10px!important;
  border-radius:15px;
  justify-content:center;
  box-shadow:0 14px 38px rgba(15,37,64,.20);
}
.pve__topbar-left{display:none!important}
.pve__topbar-right{
  width:100%;
  display:flex!important;
  align-items:center;
  justify-content:center;
  gap:9px;
  flex-wrap:nowrap!important;
}
.pve__topbar-right .pve__button{
  flex:0 0 auto!important;
  width:auto!important;
  min-width:auto;
  min-height:40px;
  padding:9px 14px;
  font-size:13px;
  line-height:1;
  white-space:nowrap;
}
.pve__topbar-right .pve__button--primary{min-width:122px}
.pve__status,.pve__publish{flex:0 0 auto;white-space:nowrap}

.pve__inspector .pve__formatbar{
  display:flex;
  align-items:center;
  justify-content:flex-start;
  gap:6px;
  flex-wrap:wrap;
}
.pve__inspector .pve__formatbar button{
  flex:none!important;
  width:auto!important;
  min-width:34px!important;
  padding:0 9px!important;
}
.pve__inspector .pve__formatbar-label{flex:0 0 100%}

@media(min-width:1181px){
  .pve__workspace.is-inspector-open{grid-template-columns:minmax(0,1fr) 300px}
}

@media(max-width:1180px) and (min-width:641px){
  .pve__inspector{
    bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 14px)!important;
    max-height:calc(100vh - var(--pve-inspector-top) - var(--pve-floating-bar-height) - var(--pve-floating-bar-bottom) - 28px)!important;
  }
}

@media(max-width:640px){
  :root{--pve-floating-bar-bottom:10px}
  #privacy-visual-form{
    padding-bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 22px);
  }
  .pve__topbar{
    min-height:0!important;
    padding:8px!important;
    border-radius:13px;
  }
  .pve__topbar-right{
    display:grid!important;
    grid-template-columns:1fr 1fr;
    gap:7px;
  }
  .pve__status{display:none}
  .pve__publish{
    grid-column:1/-1;
    justify-self:start;
    font-size:12px;
  }
  .pve__topbar-right .pve__button{
    width:100%!important;
    min-height:38px;
    padding:8px 10px;
    font-size:12px;
  }
  .pve__topbar-right .pve__button--primary{min-width:0}
  .pve__inspector{
    bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 10px)!important;
    max-height:calc(100vh - var(--pve-admin-header-height) - var(--pve-floating-bar-height) - var(--pve-floating-bar-bottom) - 28px)!important;
  }
}
@media(max-width:430px){
  .pve__topbar-right{grid-template-columns:1fr 1fr!important}
  .pve__publish{grid-column:1/-1}
}



/* v3.8: wider, roomier floating action bar; publishing remains enabled implicitly */
:root{
  --pve-floating-bar-height:72px;
  --pve-floating-bar-bottom:20px;
  --pve-floating-bar-left:18px;
  --pve-floating-bar-width:920px;
}
#privacy-visual-form{
  padding-bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 34px);
}
.pve__topbar{
  min-height:var(--pve-floating-bar-height)!important;
  padding:12px 18px!important;
  border-radius:16px!important;
  justify-content:space-between!important;
  box-shadow:0 16px 42px rgba(15,37,64,.18)!important;
}
.pve__topbar-right{
  display:flex!important;
  width:100%!important;
  align-items:center!important;
  justify-content:space-between!important;
  gap:18px!important;
  flex-wrap:nowrap!important;
}
.pve__topbar-right .pve__status{
  margin-right:auto;
  flex:0 0 auto;
}
.pve__topbar-actions{
  margin-left:auto;
  display:flex;
  align-items:center;
  justify-content:flex-end;
  gap:10px;
  flex-wrap:nowrap;
}
.pve__topbar-actions .pve__button{
  flex:0 0 auto!important;
  width:auto!important;
  min-width:104px!important;
  min-height:44px!important;
  padding:10px 18px!important;
  font-size:13px!important;
  font-weight:700!important;
  line-height:1!important;
  white-space:nowrap!important;
}
.pve__topbar-actions .pve__button--primary{min-width:136px!important}
@media(max-width:850px){
  :root{--pve-floating-bar-bottom:14px}
  .pve__topbar{padding:10px 12px!important}
  .pve__topbar-right{gap:10px!important}
  .pve__topbar-actions{gap:8px}
  .pve__topbar-actions .pve__button{min-width:94px!important;padding:9px 13px!important}
  .pve__topbar-actions .pve__button--primary{min-width:124px!important}
}
@media(max-width:640px){
  :root{--pve-floating-bar-height:62px;--pve-floating-bar-bottom:10px}
  #privacy-visual-form{padding-bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 24px)}
  .pve__topbar{padding:8px 9px!important;border-radius:14px!important}
  .pve__topbar-right{display:flex!important;justify-content:space-between!important;gap:8px!important}
  .pve__topbar-right .pve__status{display:inline-flex!important;font-size:10px;padding:5px 8px;margin-right:auto}
  .pve__topbar-actions{gap:6px}
  .pve__topbar-actions .pve__button{min-width:0!important;min-height:40px!important;padding:8px 11px!important;font-size:11.5px!important}
  .pve__topbar-actions .pve__button--primary{min-width:112px!important}
  .pve__inspector{
    bottom:calc(var(--pve-floating-bar-height) + var(--pve-floating-bar-bottom) + 12px)!important;
    max-height:calc(100vh - var(--pve-admin-header-height) - var(--pve-floating-bar-height) - var(--pve-floating-bar-bottom) - 30px)!important;
  }
}
@media(max-width:430px){
  .pve__topbar-right .pve__status{display:none!important}
  .pve__topbar-actions{width:100%;justify-content:stretch}
  .pve__topbar-actions .pve__button{flex:1 1 0!important;width:auto!important}
  .pve__topbar-actions .pve__button--primary{flex:1.2 1 0!important}
}

/* v3.9: editor actions live at the bottom of Section settings. */
#privacy-visual-form{padding-bottom:0!important}
.pve__inspector-actions{display:grid;gap:9px;padding-top:14px;border-top:1px solid #e3eaf1}
.pve__inspector-actions-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px}
.pve__inspector-actions .pve__status{justify-self:start}
.pve__inspector-actions .pve__button{min-height:40px;padding:9px 12px;font-family:"Montserrat",Arial,Helvetica,sans-serif;font-size:13px;font-weight:700;line-height:1.2}
@media(max-width:1180px) and (min-width:641px){
  .pve__inspector{bottom:18px!important;max-height:calc(100vh - var(--pve-inspector-top) - 18px)!important}
}
@media(max-width:640px){
  .pve__inspector{bottom:0!important;max-height:76vh!important}
  .pve__inspector-actions-row{grid-template-columns:1fr}
  .pve__inspector-actions .pve__button{width:100%}
}
@media(min-width:1181px){
  .pve__inspector{
    position:fixed;
    top:50%;
    right:2rem;
    bottom:auto;
    transform:translateY(-50%);
    width:300px;
    max-height:calc(100vh - 2rem);
    overflow:auto;
    z-index:80;
  }
}

</style>

<section class="pve">
  <?php echo form_open_multipart('admin/privacy/save', array('id'=>'privacy-visual-form')); ?>
    <div class="pve__workspace">
      <div class="pve__canvas-shell">
        <div class="pve__canvas">
          <header class="pve__hero">
            <div class="pve__hero-inner">
              <div class="pve__breadcrumb"><span>Home</span><span>/</span><span>Privacy Policy</span></div>
              <span class="pve__eyebrow">Data Privacy</span>
              <h1 class="pve__page-title pve__editable" contenteditable="true" spellcheck="true" id="pve-page-title-editor"><?php echo html_escape($editing ? $editing->title : 'Cablelink Privacy Policy'); ?></h1>
              <p class="pve__hero-description">Learn how Cable Link &amp; Holdings Corporation protects and processes personal information in connection with its cable and internet services.</p>
            </div>
          </header>

          <main class="pve__document">
            <div class="pve__stack" id="pve-section-list">
              <?php foreach ($privacy_sections as $index=>$section):
                $type = isset($section->section_type) ? (string)$section->section_type : 'content';
                if (!in_array($type, array('intro','content','contact'), true)) $type='content';
                $icon = isset($section->icon) && isset($icon_options[(string)$section->icon]) ? (string)$section->icon : 'document';
                $shown = !isset($section->display) || (int)$section->display===1;
                $protected = $type==='intro';
              ?>
                <?php if ($protected): ?>
                <article class="pve__card pve__intro" data-pve-section data-protected="1">
                  <div class="pve__intro-grid">
                    <div>
                      <span class="pve__tag">Privacy Policy</span>
                      <h2 class="pve__section-title pve__editable" contenteditable="true" spellcheck="true" data-title-editor><?php echo html_escape(isset($section->title)?$section->title:'Your privacy matters to Cablelink'); ?></h2>
                      <div class="pve__rich pve__editable" contenteditable="true" spellcheck="true" data-rich-editor><?php echo isset($section->content)?$section->content:''; ?></div>
                    </div>
                    <figure class="pve__seal" id="pve-seal-canvas">
                      <div class="pve__seal-actions" aria-label="Privacy seal controls">
                        <button class="pve__seal-replace" type="button" id="pve-seal-choose-canvas" title="Replace privacy seal" aria-label="Replace privacy seal"><svg viewBox="0 0 24 24"><path d="M4 7h4l1.5-2h5L16 7h4v12H4z"></path><circle cx="12" cy="13" r="3.5"></circle></svg></button>
                        <button class="pve__seal-replace" type="button" id="pve-seal-reset-canvas" title="Use default privacy seal" aria-label="Use default privacy seal"><svg viewBox="0 0 24 24"><path d="M4 12a8 8 0 1 0 2.3-5.7L4 8.5"></path><path d="M4 4v4.5h4.5"></path></svg></button>
                      </div>
                      <img alt="Data Privacy seal" id="pve-seal-preview" src="<?php echo html_escape($privacy_seal_url); ?>">
                      <figcaption class="pve__seal-note">Click the image to replace the privacy seal.</figcaption>
                    </figure>
                  </div>
                  <div class="pve__click-tip">Click a title or paragraph to edit it</div>
                  <div class="pve__hidden-inputs">
                    <input type="hidden" name="sections[<?php echo (int)$index; ?>][section_type]" value="intro" data-field="section_type">
                    <input type="hidden" name="sections[<?php echo (int)$index; ?>][icon]" value="document" data-field="icon">
                    <input type="hidden" name="sections[<?php echo (int)$index; ?>][title]" value="<?php echo html_escape(isset($section->title)?$section->title:''); ?>" data-field="title">
                    <textarea name="sections[<?php echo (int)$index; ?>][content]" data-field="content"><?php echo html_escape(isset($section->content)?$section->content:''); ?></textarea>
                    <input type="hidden" name="sections[<?php echo (int)$index; ?>][display]" value="1" data-field="display">
                  </div>
                </article>
                <?php endif; ?>
              <?php endforeach; ?>

              <article class="pve__card pve__details" id="pve-details-card">
                <div class="pve__detail-list" id="pve-detail-list">
                  <?php foreach ($privacy_sections as $index=>$section):
                    $type = isset($section->section_type) ? (string)$section->section_type : 'content';
                    if ($type==='intro') continue;
                    if (!in_array($type, array('content','contact'), true)) $type='content';
                    $icon = isset($section->icon) && isset($icon_options[(string)$section->icon]) ? (string)$section->icon : 'document';
                    $shown = !isset($section->display) || (int)$section->display===1;
                  ?>
                  <section class="pve__section<?php echo $type==='contact'?' is-contact':''; ?><?php echo !$shown?' is-hidden':''; ?>" data-pve-section>
                    <span class="pve__topic-icon" data-icon-preview><?php echo $privacy_icon_svg($icon); ?></span>
                    <div class="pve__section-main">
                      <h2 class="pve__section-title pve__editable" contenteditable="true" spellcheck="true" data-title-editor><?php echo html_escape(isset($section->title)?$section->title:'Untitled section'); ?></h2>
                      <?php if ($type === 'contact'):
                        $contact = isset($section->contact_fields) && is_object($section->contact_fields) ? $section->contact_fields : (object) array();
                        $contact_name = isset($contact->corporation_name) ? $contact->corporation_name : 'Cable Link & Holdings Corporation';
                        $contact_address = isset($contact->office_address) ? $contact->office_address : '8210 Dr. A. Santos Ave. San Isidro Parañaque City';
                        $contact_number = isset($contact->contact_number) ? $contact->contact_number : '8825 6789';
                        $contact_email = isset($contact->dpo_email) ? $contact->dpo_email : 'clhc_dpo@cablelink.com.ph';
                        $contact_note = isset($contact->note) ? $contact->note : 'This Privacy Policy is effective on November 2, 2019. Revised on July 2024.';
                      ?>
                      <div class="pve__contact-fields" data-contact-fields>
                        <div class="pve__contact-row"><span class="pve__contact-label">Corporation's Name</span><span class="pve__contact-value pve__editable" contenteditable="true" spellcheck="true" data-contact-editor="contact_name"><?php echo html_escape($contact_name); ?></span></div>
                        <div class="pve__contact-row"><span class="pve__contact-label">Corporation's Office Address</span><span class="pve__contact-value pve__editable" contenteditable="true" spellcheck="true" data-contact-editor="contact_address"><?php echo html_escape($contact_address); ?></span></div>
                        <div class="pve__contact-row"><span class="pve__contact-label">Corporation's Contact Number</span><span class="pve__contact-value pve__editable" contenteditable="true" spellcheck="true" data-contact-editor="contact_number"><?php echo html_escape($contact_number); ?></span></div>
                        <div class="pve__contact-row"><span class="pve__contact-label">DPO Email Address</span><span class="pve__contact-value pve__editable" contenteditable="true" spellcheck="false" data-contact-editor="contact_email"><?php echo html_escape($contact_email); ?></span></div>
                      </div>
                      <div class="pve__contact-note pve__editable" contenteditable="true" spellcheck="true" data-contact-note-editor><?php echo nl2br(html_escape($contact_note)); ?></div>
                      <?php else: ?>
                      <div class="pve__rich pve__editable" contenteditable="true" spellcheck="true" data-rich-editor><?php echo isset($section->content)?$section->content:''; ?></div>
                      <?php endif; ?>
                    </div>
                    <div class="pve__hidden-inputs">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][section_type]" value="<?php echo html_escape($type); ?>" data-field="section_type">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][icon]" value="<?php echo html_escape($icon); ?>" data-field="icon">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][title]" value="<?php echo html_escape(isset($section->title)?$section->title:''); ?>" data-field="title">
                      <textarea name="sections[<?php echo (int)$index; ?>][content]" data-field="content"><?php echo html_escape(isset($section->content)?$section->content:''); ?></textarea>
                      <?php if ($type === 'contact'): ?>
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][contact_name]" value="<?php echo html_escape($contact_name); ?>" data-field="contact_name">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][contact_address]" value="<?php echo html_escape($contact_address); ?>" data-field="contact_address">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][contact_number]" value="<?php echo html_escape($contact_number); ?>" data-field="contact_number">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][contact_email]" value="<?php echo html_escape($contact_email); ?>" data-field="contact_email">
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][contact_note]" value="<?php echo html_escape($contact_note); ?>" data-field="contact_note">
                      <?php endif; ?>
                      <input type="hidden" name="sections[<?php echo (int)$index; ?>][display]" value="<?php echo $shown?'1':'0'; ?>" data-field="display">
                    </div>
                  </section>
                  <?php endforeach; ?>
                </div>
                <div class="pve__add-row"><button type="button" class="pve__add-section" id="pve-add-section">+ Add Privacy Section</button></div>
              </article>
            </div>
          </main>
        </div>
      </div>

      <aside class="pve__inspector" id="pve-inspector" hidden aria-label="Section settings">
        <div class="pve__inspector-head">
          <div><h3>Section settings</h3><p>Settings for the text section you are currently editing.</p></div>
          <button type="button" class="pve__inspector-close" id="pve-inspector-close" aria-label="Close section settings" title="Close section settings">
            <svg viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"></path></svg>
          </button>
        </div>
        <div class="pve__inspector-body" id="pve-inspector-body">
          <div class="pve__formatbar" id="pve-formatbar" aria-label="Text formatting toolbar">
          <span class="pve__formatbar-label">Text formatting</span>
          <button type="button" data-format="undo" title="Undo">↶</button>
          <button type="button" data-format="redo" title="Redo">↷</button>
          <span class="pve__format-separator"></span>
          <button type="button" data-format="bold" title="Bold"><strong>B</strong></button>
          <button type="button" data-format="italic" title="Italic"><em>I</em></button>
          <button type="button" data-format="underline" title="Underline"><u>U</u></button>
          <button type="button" data-format="formatBlock" data-format-value="h3" title="Subheading">H3</button>
          <span class="pve__format-separator"></span>
          <button type="button" data-format="insertUnorderedList" title="Bullet list">• List</button>
          <button type="button" data-format="insertOrderedList" title="Numbered list">1. List</button>
          <button type="button" data-format="letteredList" title="Lettered list">A. List</button>
          <button type="button" data-format="createLink" title="Add link">Link</button>
          <button type="button" data-format="removeFormat" title="Clear formatting">Clear</button>
          </div>
          <label class="pve__field"><span>Layout</span><select id="pve-layout-select"><option value="content">Standard section</option><option value="contact">Blue contact box</option></select></label>
          <label class="pve__field"><span>Icon</span><select id="pve-icon-select"><?php foreach($icon_options as $value=>$label): ?><option value="<?php echo html_escape($value); ?>"><?php echo html_escape($label); ?></option><?php endforeach; ?></select></label>
          <label class="pve__switch"><input type="checkbox" id="pve-visible-toggle"> Show on public page</label>
          <div class="pve__move-row">
            <button type="button" class="pve__button" id="pve-move-up" title="Move section up"><svg viewBox="0 0 24 24"><path d="m6 14 6-6 6 6"></path></svg><span>Move up</span></button>
            <button type="button" class="pve__button" id="pve-move-down" title="Move section down"><svg viewBox="0 0 24 24"><path d="m6 10 6 6 6-6"></path></svg><span>Move down</span></button>
          </div>
           <button type="button" class="pve__button pve__button--danger" id="pve-delete-section">Delete section</button>
           <div class="pve__help">These settings apply to the selected section. Text formatting is enabled while you are editing the section body.</div>
           <div class="pve__inspector-actions" aria-label="Privacy editor actions">
             <span class="pve__status" id="pve-status">Saved</span>
             <input type="hidden" name="display" value="1">
             <div class="pve__inspector-actions-row">
               <a class="pve__button" target="_blank" rel="noopener" href="<?php echo site_url('privacy'); ?>">Preview</a>
               <button class="pve__button" type="button" data-admin-editor-cancel>Cancel</button>
               <button class="pve__button pve__button--primary" type="submit">Save Changes</button>
             </div>
           </div>
         </div>
      </aside>
    </div>

    <input type="file" name="seal_image_file" id="pve-seal-file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" hidden>
    <input type="hidden" name="seal_image" id="pve-seal-path" value="<?php echo html_escape($privacy_seal_image); ?>">
    <input type="hidden" name="seal_image_reset" id="pve-seal-reset-source" value="0">
    <input type="hidden" name="title" id="pve-page-title-source" value="<?php echo html_escape($editing ? $editing->title : 'Cablelink Privacy Policy'); ?>">
  <?php echo form_close(); ?>
</section>

<template id="pve-section-template">
  <section class="pve__section" data-pve-section>
    <span class="pve__topic-icon" data-icon-preview><?php echo $privacy_icon_svg('document'); ?></span>
    <div class="pve__section-main">
      <h2 class="pve__section-title pve__editable" contenteditable="true" spellcheck="true" data-title-editor>New Privacy Section</h2>
      <div class="pve__rich pve__editable" contenteditable="true" spellcheck="true" data-rich-editor><p>Enter the section content here.</p></div>
    </div>
    <div class="pve__hidden-inputs">
      <input type="hidden" value="content" data-field="section_type">
      <input type="hidden" value="document" data-field="icon">
      <input type="hidden" value="New Privacy Section" data-field="title">
      <textarea data-field="content"><p>Enter the section content here.</p></textarea>
      <input type="hidden" value="1" data-field="display">
    </div>
  </section>
</template>

<script>
(function(){
  'use strict';
  var form=document.getElementById('privacy-visual-form');
  var detailList=document.getElementById('pve-detail-list');
  var addButton=document.getElementById('pve-add-section');
  var template=document.getElementById('pve-section-template');
  var pageTitleEditor=document.getElementById('pve-page-title-editor');
  var pageTitleSource=document.getElementById('pve-page-title-source');
  var status=document.getElementById('pve-status');
  var workspace=form?form.querySelector('.pve__workspace'):null;
  var inspector=document.getElementById('pve-inspector');
  var inspectorBody=document.getElementById('pve-inspector-body');
  var inspectorClose=document.getElementById('pve-inspector-close');
  var layoutSelect=document.getElementById('pve-layout-select');
  var iconSelect=document.getElementById('pve-icon-select');
  var visibleToggle=document.getElementById('pve-visible-toggle');
  var moveUp=document.getElementById('pve-move-up');
  var moveDown=document.getElementById('pve-move-down');
  var deleteButton=document.getElementById('pve-delete-section');
  var formatbar=document.getElementById('pve-formatbar');
  var sealFile=document.getElementById('pve-seal-file');
  var sealPath=document.getElementById('pve-seal-path');
  var sealResetSource=document.getElementById('pve-seal-reset-source');
  var sealPreview=document.getElementById('pve-seal-preview');
  var sealChooseCanvas=document.getElementById('pve-seal-choose-canvas');
  var sealCanvas=document.getElementById('pve-seal-canvas');
  var sealResetCanvas=document.getElementById('pve-seal-reset-canvas');
  var defaultSealPath=<?php echo json_encode($privacy_default_seal); ?>;
  var defaultSealUrl=<?php echo json_encode($privacy_default_seal_url); ?>;
  var currentSection=null,currentEditor=null,dirty=false;
  if(!form||!detailList)return;

  var chromeSyncFrame=0;
  function syncEditorChrome(){
    if(chromeSyncFrame)window.cancelAnimationFrame(chromeSyncFrame);
    chromeSyncFrame=window.requestAnimationFrame(function(){
      chromeSyncFrame=0;
      var adminTopbar=document.querySelector('.ma-topbar');
      var adminHeight=adminTopbar?Math.round(adminTopbar.getBoundingClientRect().height):60;
      if(adminHeight<48)adminHeight=60;
      document.documentElement.style.setProperty('--pve-admin-header-height',adminHeight+'px');

      document.documentElement.style.setProperty('--pve-inspector-top',(adminHeight+16)+'px');
    });
  }
  syncEditorChrome();
  window.addEventListener('resize',syncEditorChrome);
  window.addEventListener('scroll',syncEditorChrome,{passive:true});
  if(window.ResizeObserver){
    var pveChromeObserver=new ResizeObserver(syncEditorChrome);
    pveChromeObserver.observe(form);
  }

  var iconSvgs={
    document:'<?php echo addslashes($privacy_icon_svg('document')); ?>',
    balance:'<?php echo addslashes($privacy_icon_svg('balance')); ?>',
    person:'<?php echo addslashes($privacy_icon_svg('person')); ?>',
    clipboard:'<?php echo addslashes($privacy_icon_svg('clipboard')); ?>',
    shield:'<?php echo addslashes($privacy_icon_svg('shield')); ?>',
    lock:'<?php echo addslashes($privacy_icon_svg('lock')); ?>',
    archive:'<?php echo addslashes($privacy_icon_svg('archive')); ?>',
    mail:'<?php echo addslashes($privacy_icon_svg('mail')); ?>'
  };

  function markDirty(){dirty=true;if(status){status.textContent='Unsaved changes';status.classList.add('is-dirty');}}
  function field(section,name){return section?section.querySelector('[data-field="'+name+'"]'):null;}
  function syncSection(section){
    if(!section)return;
    var titleEditor=section.querySelector('[data-title-editor]'),richEditor=section.querySelector('[data-rich-editor]');
    var titleField=field(section,'title'),contentField=field(section,'content');
    if(titleEditor&&titleField)titleField.value=(titleEditor.textContent||'').replace(/\s+/g,' ').trim();

    var contactFields=section.querySelector('[data-contact-fields]');
    if(contactFields){
      var editors=section.querySelectorAll('[data-contact-editor]');
      for(var i=0;i<editors.length;i++){
        var name=editors[i].getAttribute('data-contact-editor'),target=field(section,name);
        if(target)target.value=(editors[i].textContent||'').replace(/\s+/g,' ').trim();
      }
      var noteEditor=section.querySelector('[data-contact-note-editor]'),noteField=field(section,'contact_note');
      if(noteEditor&&noteField)noteField.value=(noteEditor.innerText||noteEditor.textContent||'').replace(/\n{3,}/g,'\n\n').trim();
      return;
    }

    if(richEditor&&contentField)contentField.value=richEditor.innerHTML.trim();
  }
  function syncAll(){
    if(pageTitleEditor&&pageTitleSource)pageTitleSource.value=(pageTitleEditor.textContent||'').replace(/\s+/g,' ').replace(/\.$/,'').trim();
    var sections=form.querySelectorAll('[data-pve-section]');
    for(var i=0;i<sections.length;i++)syncSection(sections[i]);
    reindex();
  }
  function reindex(){
    var sections=form.querySelectorAll('[data-pve-section]');
    for(var i=0;i<sections.length;i++){
      var controls=sections[i].querySelectorAll('[data-field]');
      for(var j=0;j<controls.length;j++)controls[j].name='sections['+i+']['+controls[j].getAttribute('data-field')+']';
    }
  }
  function syncFormatbarState(){
    if(!formatbar)return;
    var buttons=formatbar.querySelectorAll('[data-format]');
    var enabled=!!currentEditor;
    for(var i=0;i<buttons.length;i++)buttons[i].disabled=!enabled;
  }
  function setSelected(section){
    var old=form.querySelectorAll('.pve__selected');for(var i=0;i<old.length;i++)old[i].classList.remove('pve__selected');
    currentSection=section||null;
    if(!currentSection){
      currentEditor=null;
      if(inspector)inspector.hidden=true;
      if(workspace)workspace.classList.remove('is-inspector-open');
      syncFormatbarState();
      syncEditorChrome();
      return;
    }
    currentSection.classList.add('pve__selected');
    if(inspector)inspector.hidden=false;
    if(workspace)workspace.classList.add('is-inspector-open');
    syncFormatbarState();
    syncEditorChrome();
    if(inspectorBody)inspectorBody.hidden=false;
    var protectedSection=currentSection.hasAttribute('data-protected');
    var type=field(currentSection,'section_type'),icon=field(currentSection,'icon'),display=field(currentSection,'display');
    layoutSelect.value=type?type.value:'content';iconSelect.value=icon?icon.value:'document';visibleToggle.checked=!display||display.value==='1';
    layoutSelect.disabled=protectedSection;iconSelect.disabled=protectedSection;deleteButton.disabled=protectedSection;moveUp.disabled=protectedSection;moveDown.disabled=protectedSection;
    if(!protectedSection)updateMoveButtons();
  }
  function updateMoveButtons(){
    if(!currentSection||currentSection.hasAttribute('data-protected'))return;
    var previous=currentSection.previousElementSibling,next=currentSection.nextElementSibling;
    moveUp.disabled=!previous;moveDown.disabled=!next;
  }
  function applySectionAppearance(section){
    if(!section)return;
    var type=field(section,'section_type'),display=field(section,'display'),icon=field(section,'icon');
    section.classList.toggle('is-contact',type&&type.value==='contact');
    section.classList.toggle('is-hidden',display&&display.value!=='1');
    var preview=section.querySelector('[data-icon-preview]');if(preview&&icon&&iconSvgs[icon.value])preview.innerHTML=iconSvgs[icon.value];
  }
  function wireSection(section){
    if(!section)return;
    var title=section.querySelector('[data-title-editor]'),rich=section.querySelector('[data-rich-editor]');
    if(title){title.addEventListener('focus',function(){currentEditor=null;setSelected(section);});title.addEventListener('input',function(){syncSection(section);markDirty();});title.addEventListener('keydown',function(ev){if(ev.key==='Enter'){ev.preventDefault();title.blur();}});}
    if(rich){rich.addEventListener('focus',function(){currentEditor=rich;setSelected(section);});rich.addEventListener('input',function(){syncSection(section);markDirty();});rich.addEventListener('paste',function(){setTimeout(function(){syncSection(section);markDirty();},0);});}

    var contactEditors=section.querySelectorAll('[data-contact-editor]');
    for(var i=0;i<contactEditors.length;i++){
      (function(editor){
        editor.addEventListener('focus',function(){currentEditor=null;setSelected(section);});
        editor.addEventListener('input',function(){syncSection(section);markDirty();});
        editor.addEventListener('keydown',function(ev){if(ev.key==='Enter'){ev.preventDefault();editor.blur();}});
        editor.addEventListener('paste',function(ev){
          ev.preventDefault();
          var text=(ev.clipboardData||window.clipboardData).getData('text/plain').replace(/\s+/g,' ');
          document.execCommand('insertText',false,text);
        });
      })(contactEditors[i]);
    }
    var contactNote=section.querySelector('[data-contact-note-editor]');
    if(contactNote){contactNote.addEventListener('focus',function(){currentEditor=null;setSelected(section);});contactNote.addEventListener('input',function(){syncSection(section);markDirty();});}
    applySectionAppearance(section);
  }

  var initial=form.querySelectorAll('[data-pve-section]');for(var i=0;i<initial.length;i++)wireSection(initial[i]);reindex();syncFormatbarState();
  if(pageTitleEditor){pageTitleEditor.addEventListener('focus',function(){setSelected(null);});pageTitleEditor.addEventListener('input',function(){if(pageTitleSource)pageTitleSource.value=(pageTitleEditor.textContent||'').replace(/\s+/g,' ').replace(/\.$/,'').trim();markDirty();});pageTitleEditor.addEventListener('keydown',function(ev){if(ev.key==='Enter'){ev.preventDefault();pageTitleEditor.blur();}});}
  if(inspectorClose)inspectorClose.addEventListener('click',function(){setSelected(null);});
  document.addEventListener('keydown',function(ev){if(ev.key==='Escape'&&inspector&&!inspector.hidden)setSelected(null);});

  if(formatbar)formatbar.addEventListener('mousedown',function(ev){
    var button=ev.target.closest('[data-format]');if(!button)return;ev.preventDefault();if(!currentEditor)return;
    currentEditor.focus();var command=button.getAttribute('data-format'),value=button.getAttribute('data-format-value');
    if(command==='createLink'){
      var url=window.prompt('Enter link URL (https://, mailto:, tel:, or site path):','https://');if(!url)return;document.execCommand('createLink',false,url);
    }else if(command==='formatBlock'){
      document.execCommand(command,false,value||'p');
    }else if(command==='letteredList'){
      document.execCommand('insertOrderedList',false,null);
      var selection=window.getSelection(),node=selection&&selection.anchorNode?selection.anchorNode:null;
      var element=node&&node.nodeType===1?node:(node?node.parentElement:null);
      var lettered=element&&element.closest?element.closest('ol'):null;
      if(lettered){lettered.classList.add('privacy-policy__list');lettered.classList.add('privacy-policy__list--lettered');}
    }else{
      document.execCommand(command,false,null);
      if(command==='insertOrderedList'){
        var numberedSelection=window.getSelection(),numberedNode=numberedSelection&&numberedSelection.anchorNode?numberedSelection.anchorNode:null;
        var numberedElement=numberedNode&&numberedNode.nodeType===1?numberedNode:(numberedNode?numberedNode.parentElement:null);
        var numberedOl=numberedElement&&numberedElement.closest?numberedElement.closest('ol'):null;
        if(numberedOl)numberedOl.classList.remove('privacy-policy__list--lettered');
      }
    }
    syncSection(currentSection);markDirty();
  });

  layoutSelect.addEventListener('change',function(){if(!currentSection)return;var f=field(currentSection,'section_type');if(f)f.value=layoutSelect.value;applySectionAppearance(currentSection);markDirty();});
  iconSelect.addEventListener('change',function(){if(!currentSection)return;var f=field(currentSection,'icon');if(f)f.value=iconSelect.value;applySectionAppearance(currentSection);markDirty();});
  visibleToggle.addEventListener('change',function(){if(!currentSection)return;var f=field(currentSection,'display');if(f)f.value=visibleToggle.checked?'1':'0';applySectionAppearance(currentSection);markDirty();});
  moveUp.addEventListener('click',function(){if(!currentSection)return;var prev=currentSection.previousElementSibling;if(prev){detailList.insertBefore(currentSection,prev);reindex();updateMoveButtons();markDirty();}});
  moveDown.addEventListener('click',function(){if(!currentSection)return;var next=currentSection.nextElementSibling;if(next){detailList.insertBefore(next,currentSection);reindex();updateMoveButtons();markDirty();}});
  deleteButton.addEventListener('click',function(){if(!currentSection||currentSection.hasAttribute('data-protected'))return;syncSection(currentSection);var title=field(currentSection,'title');var label=title&&title.value?title.value:'this section';var remove=function(){setSelected(null);currentSection.remove();reindex();markDirty();};var options={title:'Remove section?',message:'Remove "'+label+'"? The deletion becomes permanent after you save.',confirmLabel:'Remove section',danger:true};if(window.CablelinkAdminConfirm){window.CablelinkAdminConfirm(options).then(function(approved){if(approved)remove();});}else if(window.confirm(options.message)){remove();}});

  addButton.addEventListener('click',function(){
    var fragment=document.importNode(template.content,true);var section=fragment.querySelector('[data-pve-section]');detailList.appendChild(fragment);var added=detailList.lastElementChild;wireSection(added);reindex();markDirty();var title=added.querySelector('[data-title-editor]');if(title){title.focus();document.execCommand('selectAll',false,null);}
  });

  function chooseSeal(){if(sealFile)sealFile.click();}
  function updateSealPreview(url,name){
    if(sealPreview)sealPreview.src=url;
  }
  if(sealChooseCanvas)sealChooseCanvas.addEventListener('click',chooseSeal);
  if(sealCanvas)sealCanvas.addEventListener('dblclick',chooseSeal);
  if(sealPreview)sealPreview.addEventListener('click',chooseSeal);
  if(sealFile)sealFile.addEventListener('change',function(){
    if(!sealFile.files||!sealFile.files[0])return;
    var file=sealFile.files[0];
    if(!/^image\/(?:jpeg|png)$/i.test(file.type)){window.alert('Please choose a JPG or PNG image.');sealFile.value='';return;}
    if(file.size>8*1024*1024){window.alert('The privacy seal image must be 8 MB or smaller.');sealFile.value='';return;}
    var reader=new FileReader();
    reader.onload=function(ev){updateSealPreview(ev.target.result,file.name);};
    reader.readAsDataURL(file);
    if(sealResetSource)sealResetSource.value='0';
    markDirty();
  });
  if(sealResetCanvas)sealResetCanvas.addEventListener('click',function(){
    if(sealFile)sealFile.value='';
    if(sealPath)sealPath.value=defaultSealPath;
    if(sealResetSource)sealResetSource.value='1';
    updateSealPreview(defaultSealUrl,'dpseal_2024.png');
    markDirty();
  });

  form.addEventListener('submit',function(ev){syncAll();if(!pageTitleSource.value){ev.preventDefault();window.alert('Please enter a Privacy Policy page title.');pageTitleEditor.focus();return;}var sections=form.querySelectorAll('[data-pve-section]');for(var i=0;i<sections.length;i++){var t=field(sections[i],'title');if(!t||!t.value){ev.preventDefault();window.alert('Every privacy section needs a title.');var e=sections[i].querySelector('[data-title-editor]');if(e)e.focus();return;}}dirty=false;if(status){status.textContent='Saving…';status.classList.remove('is-dirty');}});
  window.addEventListener('beforeunload',function(ev){if(!dirty)return;ev.preventDefault();ev.returnValue='';});
})();
</script>
