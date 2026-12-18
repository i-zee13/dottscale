<style>
.home-video-3-section .container{max-width:100%;box-sizing:border-box}
.proof-bento{width:100%;max-width:100%;box-sizing:border-box;min-width:0}
@media (min-width:1024px){
  .proof-bento{
    grid-template-columns:minmax(0,1fr) minmax(0,1.05fr) minmax(0,1fr);
    grid-template-rows:200px 1fr;
    height:500px;
    grid-template-areas:
      "statL mid imgR"
      "imgL mid statR";
  }
  .proof-stat-left{grid-area:statL;order:unset!important;min-width:0}
  .proof-img-left{grid-area:imgL;order:unset!important;height:100%;min-width:0}
  .proof-mid{grid-area:mid;order:unset!important;height:100%;min-width:0}
  .proof-img-right{grid-area:imgR;order:unset!important;height:100%;min-width:0}
  .proof-stat-right{grid-area:statR;order:unset!important;min-width:0}
}
.svc-hover-card{
  transition:background .35s ease,border-color .35s ease,box-shadow .35s ease,transform .35s ease;
  cursor:pointer;
}
.svc-hover-card h2,
.svc-hover-card h3,
.svc-hover-card h4,
.svc-hover-card p,
.svc-hover-card img,
.svc-hover-card .text-secondary,
.svc-hover-card .plus-icon2,
.svc-hover-card>div>a,
.svc-hover-card a.group{
  transition:color .35s ease,opacity .35s ease,background .35s ease,filter .35s ease,fill .35s ease;
}
.svc-hover-card:hover{
  background:#FFB237!important;
  border-color:#FFB237!important;
  box-shadow:none!important;
  transform:translateY(-4px);
}
.svc-hover-card:hover h2,
.svc-hover-card:hover h3,
.svc-hover-card:hover h4,
.svc-hover-card:hover p,
.svc-hover-card:hover .text-secondary{
  color:#fff!important;
  opacity:1!important;
}
.svc-hover-card:hover .plus-icon2,
.svc-hover-card:hover svg{
  color:#fff!important;
  fill:#fff!important;
}
.svc-hover-card:hover img{
  filter:brightness(0) invert(1)!important;
  opacity:1!important;
}
.svc-hover-card:hover .partner-icon{
  background:rgba(255,255,255,0.22)!important;
}
.svc-hover-card:hover .partner-icon svg{
  fill:#fff!important;
  color:#fff!important;
}
.svc-hover-card:hover a.group{
  background:#080501!important;
}
.svc-hover-card:hover a.group svg{
  color:#FFB237!important;
  fill:#FFB237!important;
}
.industry-card.svc-hover-card:hover img{
  filter:none!important;
  opacity:1!important;
}
.industry-card.svc-hover-card:hover .industry-cta{
  background:#080501!important;
  color:#FFB237!important;
}
.svc-hover-card.svc-hover-black:hover{
  background:#080501!important;
  border-color:rgba(255,255,255,0.15)!important;
  box-shadow:inset 0 0 50px rgba(255,255,255,0.06)!important;
}
.svc-hover-card.svc-hover-black:hover h2,
.svc-hover-card.svc-hover-black:hover h3,
.svc-hover-card.svc-hover-black:hover h4,
.svc-hover-card.svc-hover-black:hover p{
  color:#fff!important;
}
.mac-window-bar{
  display:flex;
  align-items:center;
  gap:6px;
  padding:10px 12px;
  border-bottom:1px solid #E6E8EE;
  background:#F3F4F6;
}
.mac-window-bar .dot{
  width:12px;
  height:12px;
  border-radius:50%;
  flex-shrink:0;
}
.svc-ph{
  background:linear-gradient(135deg,#1a1f2a 0%,#2a3140 50%,#1a1f2a 100%);
  border:1px dashed rgba(255,178,55,0.35);
  display:flex;align-items:center;justify-content:center;
  color:rgba(255,255,255,0.55);font-size:11px;text-align:center;padding:12px;
  letter-spacing:0.04em;text-transform:uppercase;
}
/* homepage FAQ hover fill — services pages */
.faq .faq-item{
  position:relative;
  overflow:hidden;
  isolation:isolate;
  transition:border-color .35s ease;
}
.faq .faq-item::before{
  content:"";
  position:absolute;
  inset:0;
  background:#FFB237;
  transform:scaleX(0);
  transform-origin:left center;
  transition:transform .45s cubic-bezier(.22,1,.36,1);
  z-index:0;
  pointer-events:none;
}
.faq .faq-item:hover::before,
.faq .faq-item.active:hover::before{
  transform:scaleX(1);
}
.faq .faq-item:hover{
  border-color:#FFB237!important;
}
.faq .faq-item > *{
  position:relative;
  z-index:1;
}
.faq .faq-item:hover .faq-question,
.faq .faq-item:hover .faq-question svg,
.faq .faq-item:hover .faq-content p{
  color:#fff!important;
  transition:color .3s ease;
}
.faq .faq-question,
.faq .faq-content p{
  transition:color .3s ease;
}
/* overlay card: stack on mobile, sit on image from tablet/laptop up */
.svc-overlay-img{height:280px}
.svc-overlay-shade{display:none}
.svc-overlay-card{position:relative;margin-top:12px;width:100%}
.svc-overlay-card .svc-white-btn{width:100%}
.svc-overlay-title{font-size:22px}
.svc-overlay-card-inner{min-height:0}
@media (min-width:768px){
  .svc-overlay-img{height:600px}
  .svc-overlay-shade{display:block}
  .svc-overlay-card{
    position:absolute;
    margin-top:0;
    bottom:30px;
    left:30px;
    width:50%;
    max-width:420px;
  }
  .svc-overlay-card .svc-white-btn{width:max-content}
  .svc-overlay-title{font-size:36px}
  .svc-overlay-card-inner{min-height:300px}
}
@media (min-width:1024px){
  .svc-overlay-img{height:800px}
  .svc-overlay-card{width:35%;max-width:none}
}
@media (min-width:640px) and (max-width:767px){
  .svc-overlay-img{height:450px}
  .svc-overlay-shade{display:block}
  .svc-overlay-card{
    position:absolute;
    margin-top:0;
    bottom:30px;
    left:10px;
    width:50%;
  }
  .svc-overlay-card .svc-white-btn{width:max-content}
  .svc-overlay-title{font-size:28px}
}
.svc-trust-points{display:grid;grid-template-columns:1fr;gap:12px}
@media (min-width:640px){
  .svc-trust-points{grid-template-columns:1fr 1fr;gap:16px}
  .svc-trust-point-full{grid-column:1 / -1}
}
.svc-cta-actions{
  display:flex;
  flex-direction:column;
  flex-wrap:wrap;
  gap:12px;
}
.svc-cta-actions .svc-white-btn,
.svc-cta-actions .svc-ghost-btn{
  width:100%;
}
@media (min-width:768px){
  .svc-cta-actions{
    flex-direction:row;
    align-items:center;
  }
  .svc-cta-actions .svc-white-btn,
  .svc-cta-actions .svc-ghost-btn{
    width:max-content;
  }
}
a.svc-white-btn.red-arrow-btn,
.svc-white-btn{
  min-height:52px;
  height:auto!important;
  padding:16px 22px!important;
  padding-right:52px!important;
  line-height:1.35;
  box-sizing:border-box;
}
a.svc-white-btn.red-arrow-btn:hover,
a.svc-white-btn.red-arrow-btn:focus,
.svc-white-btn:hover,
.svc-white-btn:focus{
  padding-left:26px!important;
  padding-right:60px!important;
}
.svc-ghost-btn{
  min-height:52px;
  height:auto!important;
  padding:16px 22px!important;
  line-height:1.35;
  box-sizing:border-box;
}
@media (max-width:767px){
  .plus-icon1,
  .plus-icon2{
    display:none!important;
  }
  a.svc-white-btn.red-arrow-btn,
  .svc-white-btn,
  .svc-ghost-btn{
    min-height:56px;
    padding-top:18px!important;
    padding-bottom:18px!important;
    padding-left:22px!important;
  }
  a.svc-white-btn.red-arrow-btn,
  .svc-white-btn{
    padding-right:54px!important;
  }
}
</style>
