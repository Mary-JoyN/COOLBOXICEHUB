<!doctype html>
<html lang="en-NA">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#0b2b5b">
  <title>CoolerBox Express | Ice Delivery — The CoolerBox Ice Hub</title>
  <meta name="description"
    content="CoolerBox Express: get 5–20 kg of sealed ice cubes or gourmet ice delivered up to 10 km from your nearest CoolerBox shop in Ongwediva and Oshakati.">
  <link rel="icon" type="image/jpeg" href="/assets/logo-symbol-blue.jpeg">
  <link rel="stylesheet" href="/ice-company.css?v=20261209">
  <style>
    .express-shell {
      max-width: 920px;
      margin: 0 auto;
      display: grid;
      gap: 24px;
    }

    .express-badge {
      display: inline-block;
      background: #e59239;
      color: #0b2b5b;
      font-weight: 800;
      border-radius: 999px;
      padding: 4px 14px;
      font-size: 0.85rem;
      vertical-align: middle;
      margin-left: 8px;
      letter-spacing: 0.02em;
    }

    .express-hours {
      margin: 18px auto 0;
      max-width: 720px;
      padding: 12px 18px;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.24);
      color: #ffffff;
      font-size: 0.94rem;
      line-height: 1.55;
    }

    .express-card {
      background: #ffffff;
      border: 1px solid var(--cb-border, #d7e8f5);
      border-radius: 22px;
      padding: clamp(22px, 4vw, 34px);
      box-shadow: 0 12px 30px rgba(11, 43, 91, 0.06);
    }

    .express-card h2 {
      margin: 0 0 8px;
      color: var(--cb-navy, #0b2b5b);
      font-size: 1.5rem;
    }

    .express-card h3 {
      margin: 20px 0 6px;
      color: var(--cb-navy, #0b2b5b);
      font-size: 1.05rem;
    }

    .express-status {
      color: #415c76;
      margin: 0 0 14px;
      line-height: 1.55;
    }

    .express-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 14px;
    }

    .express-card label {
      display: block;
      font-weight: 700;
      color: var(--cb-navy, #0b2b5b);
      margin: 14px 0 0;
      font-size: 0.94rem;
    }

    .express-card label .price {
      font-weight: 500;
      color: #4f6b84;
    }

    .express-card input,
    .express-card select,
    .express-card textarea {
      font: inherit;
      display: block;
      width: 100%;
      min-height: 44px;
      padding: 10px 12px;
      margin-top: 6px;
      border: 1px solid #bfd7ea;
      border-radius: 10px;
      background: #fbfdff;
      color: var(--cb-navy, #0b2b5b);
    }

    .express-card input:focus,
    .express-card select:focus,
    .express-card textarea:focus {
      outline: 2px solid var(--cb-cyan, #00a3e0);
      outline-offset: 1px;
      border-color: var(--cb-cyan, #00a3e0);
      background: #ffffff;
    }

    .express-card .check {
      display: flex;
      gap: 10px;
      align-items: center;
      margin-top: 16px;
      cursor: pointer;
    }

    .express-card .check input {
      width: 20px;
      min-height: 20px;
      margin: 0;
      accent-color: var(--cb-cyan, #00a3e0);
    }

    .express-coverage {
      display: block;
      margin-top: 6px;
      color: #4f6b84;
      font-size: 0.86rem;
      line-height: 1.5;
    }

    .express-summary {
      margin: 18px 0 14px;
      padding: 16px 18px;
      background: #edf6fc;
      border: 1px solid #cce3f4;
      border-radius: 14px;
      color: var(--cb-navy, #0b2b5b);
      line-height: 1.7;
      font-size: 0.96rem;
    }

    .express-submit {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 13px 24px;
      background: linear-gradient(135deg, var(--cb-cyan, #00a3e0), #0086c3);
      color: #ffffff;
      font: inherit;
      font-weight: 700;
      border: 0;
      border-radius: 999px;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(0, 163, 224, 0.25);
      transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .express-submit:hover:not(:disabled) {
      transform: translateY(-1px);
    }

    .express-submit:disabled,
    .express-submit.is-muted {
      opacity: 0.72;
      box-shadow: none;
    }

    .express-card textarea[hidden] {
      display: none;
    }

    .express-feedback {
      margin: 10px 0 0;
      color: #b42318;
      font-weight: 600;
      font-size: 0.92rem;
    }

    .express-feedback.is-ok {
      color: var(--cb-navy, #0b2b5b);
    }

    .express-feedback a {
      color: var(--cb-cyan, #00a3e0);
      font-weight: 700;
    }

    .express-how ul {
      padding-left: 20px;
      margin: 12px 0;
      color: #365069;
      line-height: 1.7;
    }

    .express-how p {
      color: #365069;
      line-height: 1.65;
      margin-bottom: 0;
    }

    .express-how a {
      color: var(--cb-cyan, #00a3e0);
      font-weight: 700;
    }
  </style>
</head>

<body>
  <!-- Top Bar -->
  <div class="site-top-bar">
    <div class="site-top-inner">
      <div class="top-bar-location">
        <span>📍 Makalani Mall · Ongwediva, Namibia</span>
      </div>
      <div class="top-bar-contact">
        <a href="mailto:info@coolerboxicehub.com">✉ info@coolerboxicehub.com</a>
        <a href="https://wa.me/264852485426" target="_blank" rel="noopener">💬 WhatsApp +264 85 248 5426</a>
      </div>
    </div>
  </div>

  <!-- Header -->
  <header class="site-header">
    <div class="site-nav-container">
      <a class="site-brand" href="/" aria-label="CoolerBox Ice Hub Home">
        <img src="/assets/logo-primary.jpeg" alt="The CoolerBox — Ice, Water, Refreshment">
      </a>
      <ul class="site-nav-menu">
        <li><a class="site-nav-link" href="/">Home</a></li>
        <li><a class="site-nav-link" href="/products">Products</a></li>
        <li><a class="site-nav-link" href="/services">Business &amp; Events</a></li>
        <li><a class="site-nav-link" href="/contact">Contact</a></li>
        <li><a class="site-nav-link active" href="/express">Express</a></li>
      </ul>
      <div class="header-actions">
        <a class="btn-header-supplier" href="/supplier">Supplier</a>
        <a class="btn-header-order" href="/order">Order Now ↗</a>
        <span class="admin-secret-trigger" id="admin-secret-trigger" aria-hidden="true"></span>
        <a class="btn-header-admin" id="admin-login-tab" href="/admin" hidden>Admin Login ↗</a>
      </div>
      <button class="mobile-menu-toggle" id="menu-btn" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    </div>
    <div class="mobile-drawer" id="mobile-drawer">
      <a href="/">Home</a>
      <a href="/products">Products</a>
      <a href="/services">Business &amp; Events</a>
      <a href="/contact">Contact</a>
      <a class="active" href="/express">Express</a>
      <a href="/supplier">Supplier</a>
      <a href="/order" style="color:var(--cb-cyan);font-weight:700">Order Now ↗</a>
      <a id="mobile-admin-login-tab" href="/admin" hidden style="color:var(--cb-navy);font-weight:700">Admin Login ↗</a>
    </div>
  </header>

  <!-- Banner -->
  <section class="page-title-banner">
    <div class="page-title-inner">
      <span class="page-title-tag" id="where">MAKALANI · ONGWEDIVA · OSHAKATI</span>
      <h1>CoolerBox Express <span id="badge" class="express-badge" hidden>Coming soon</span></h1>
      <p>Running low on ice? Get 5–20 kg of sealed ice cubes or gourmet ice delivered from your nearest CoolerBox shop.</p>
      <div id="hours" class="express-hours"></div>
    </div>
  </section>

  <!-- Main Content -->
  <main class="content-section">
    <div class="express-shell">
      <form id="order" class="express-card">
        <h2>Build your order</h2>
        <p id="status" class="express-status"></p>

        <label>Deliver from<select name="shop" id="shop"></select></label>

        <h3>Ice cubes</h3>
        <div class="express-row" id="cubes"></div>

        <h3>Gourmet ice <small style="display:inline;font-weight:400;color:#4f6b84">(slow-melting, ideal for drinks)</small></h3>
        <div class="express-row" id="gourmet"></div>

        <label>Area or place name<input name="area" required maxlength="80" placeholder="e.g. suburb, street, lodge, shop or landmark"></label>
        <label>Delivery address or map pin<input name="location" required maxlength="250" autocomplete="street-address" placeholder="Enter your address or paste a map link"></label>
        <label>Road distance from the shop in km (optional)<input name="distance" type="number" min="0" max="999" step="0.1" placeholder="Enter km if known"></label>
        <small id="coverage" class="express-coverage"></small>

        <label class="check"><input name="priority" type="checkbox"> <span>Priority delivery <span class="price" id="prioPrice"></span></span></label>
        <label>How will you pay?<select name="payment" id="payment" required></select></label>
        <label>Any other details (optional)<textarea name="notes" rows="3" maxlength="300" placeholder="e.g. gate code, landmark, preferred delivery time, or special instructions"></textarea></label>
        <small class="express-coverage">Help us deliver smoothly — add any gate code, landmark, preferred delivery time, or special instructions.</small>

        <div id="summary" class="express-summary" aria-live="polite"></div>

        <p class="express-coverage" style="margin:0 0 14px;color:#0b2b5b;font-weight:600">📲 Send your proof of payment to WhatsApp (+264 85 248 5426) so your Express order can be started.</p>

        <button id="send" class="express-submit" type="submit">Copy order enquiry</button>
        <p id="feedback" class="express-feedback" role="status"></p>
        <textarea id="fallback" rows="9" style="width:100%;margin-top:10px" readonly hidden aria-label="Order enquiry to copy"></textarea>
      </form>

      <section class="express-card express-how">
        <h2>How it works</h2>
        <ul>
          <li>Choose your shop, ice and delivery place.</li>
          <li>The team confirms stock, total price and delivery time on WhatsApp.</li>
          <li>Pay by EFT, eWallet, BlueWallet, EasyWallet, Pay to Cell, card on delivery or cash on delivery. Payment details are sent with your confirmation — please send your proof of payment to WhatsApp (+264 85 248 5426) so your order can be started.</li>
          <li>You receive an order reference and updates until your ice arrives, sealed and cold.</li>
        </ul>
        <p>For orders over 20 kg, events or regular supply, request collection or scheduled delivery through the <a href="/">main CoolerBox website</a>.</p>
      </section>
    </div>
  </main>

  <!-- Global Footer -->
  <footer class="site-footer-new">
    <div class="footer-inner-grid">
      <div class="footer-col-brand">
        <img src="/assets/logo-primary.jpeg" alt="The CoolerBox Ice Hub">
        <p>Pure Ice. Everyday Water. Reliable Supply across Ongwediva &amp; Northern Namibia.</p>
        <p style="margin-top:12px;font-size:13px;color:#8dafc9">📍 Shop 14, Makalani Mall, Ongwediva</p>
      </div>
      <div class="footer-col">
        <h4>Navigation</h4>
        <ul>
          <li><a href="/">Home</a></li>
          <li><a href="/products">Products</a></li>
          <li><a href="/services">Business &amp; Events</a></li>
          <li><a href="/express">Express</a></li>
          <li><a href="/order">Order Now</a></li>
          <li><a href="/contact">Contact Us</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Help &amp; Info</h4>
        <ul>
          <li><a href="/questions">Questions &amp; Answers</a></li>
          <li><a href="/reviews">Customer Reviews</a></li>
          <li><a href="/privacy">Privacy Notice</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Direct Contact</h4>
        <ul>
          <li><a href="mailto:info@coolerboxicehub.com">✉ info@coolerboxicehub.com</a></li>
          <li><a href="https://wa.me/264852485426">💬 WhatsApp +264 85 248 5426</a></li>
          <li><a href="tel:+264852485426">📞 Phone: +264 85 248 5426</a></li>
          <li><span style="color:#8dafc9;font-size:13px">Deliveries: Thursdays 08:00–10:00 &amp; 16:00–17:00 (bulk contract clients only; all other orders pick up at agreed time once confirmed)</span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom-bar">
      <span>© 2026 The CoolerBox Ice Hub. All rights reserved. Makalani Mall, Ongwediva.</span>
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    const menuBtn = document.getElementById('menu-btn');
    const drawer = document.getElementById('mobile-drawer');
    if (menuBtn && drawer) {
      menuBtn.addEventListener('click', () => {
        const isOpen = drawer.classList.toggle('open');
        menuBtn.setAttribute('aria-expanded', String(isOpen));
        menuBtn.textContent = isOpen ? '✕' : '☰';
      });
      drawer.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          drawer.classList.remove('open');
          menuBtn.setAttribute('aria-expanded', 'false');
          menuBtn.textContent = '☰';
        });
      });
    }

    // ===== Settings: change these values only =====
    const settings={
     launched:false,                 // false = pre-launch interest only; set true when Express starts
     whatsapp:'264852485426',        // international digits only, no plus sign
     cubes:{2:15,3:22,5:35},         // N$ per bag
     gourmet:{2:18,3:null,5:null},   // N$ per bag; set 3 kg and 5 kg gourmet prices
     base:12,perKm:3,priority:10,    // N$ delivery fare: base + per km (rounded up) + weight charge
     shops:[
      {id:'makalani',label:'Makalani, Ongwediva',open:true,maxKm:10},
      {id:'oshakati',label:'Oshakati branch',open:false,maxKm:10}   // set open:true when the branch opens
     ],
     hours:{weekday:[9,20],weekend:[10,20]},lastOrderMins:30,
     payments:['EFT','eWallet','BlueWallet','EasyWallet','Pay to Cell','Card on delivery (POS)','Cash on delivery']
    };
    // ===== End of settings =====
    const sizes=[2,3,5],form=document.getElementById('order'),summary=document.getElementById('summary'),send=document.getElementById('send'),feedback=document.getElementById('feedback'),fallback=document.getElementById('fallback');
    const money=n=>'N$'+n.toFixed(2);
    const direct=/^264[0-9]{8,10}$/.test(settings.whatsapp);
    const el=(tag,props={},text)=>{const e=Object.assign(document.createElement(tag),props);if(text!==undefined)e.textContent=text;return e;};
    // Build inputs
    const maxBags={2:10,3:6,5:4};
    for(const [type,box] of [['cubes','cubes'],['gourmet','gourmet']]){
     const wrap=document.getElementById(box);
     sizes.forEach(s=>{const p=settings[type][s];const lab=el('label',{},`${s} kg bags `);lab.append(el('span',{className:'price'},p==null?'(price on confirmation)':`(${money(p)})`),el('input',{name:`${type}${s}`,type:'number',min:0,max:maxBags[s],step:1,value:0,required:true}));wrap.append(lab);});
    }
    const shopSel=document.getElementById('shop');
    settings.shops.forEach(s=>shopSel.append(el('option',{value:s.id,disabled:!s.open},s.open?s.label:`${s.label} (opening soon)`)));
    const paySel=document.getElementById('payment');
    paySel.append(el('option',{value:''},'Choose a payment method'));
    settings.payments.forEach(p=>paySel.append(el('option',{value:p},p)));
    document.getElementById('prioPrice').textContent=`(+${money(settings.priority)}, delivered first)`;
    document.getElementById('badge').hidden=settings.launched;
    document.getElementById('status').textContent=settings.launched?'The team confirms stock, total price and delivery time before payment.':'CoolerBox Express is launching soon. Send your order idea now and we will contact you as soon as delivery starts in your area.';
    // Opening hours in Namibian time
    function hoursNote(){
     const parts=Object.fromEntries(new Intl.DateTimeFormat('en-GB',{timeZone:'Africa/Windhoek',weekday:'short',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).formatToParts(new Date()).map(p=>[p.type,p.value]));
     const weekend=parts.weekday==='Sat'||parts.weekday==='Sun';
     const [open,close]=weekend?settings.hours.weekend:settings.hours.weekday;
     const now=Number(parts.hour)*60+Number(parts.minute),last=close*60-settings.lastOrderMins;
     const pad=m=>String(Math.floor(m/60)).padStart(2,'0')+':'+String(m%60).padStart(2,'0');
     const base=`Express hours: Mon–Fri ${pad(settings.hours.weekday[0]*60)}–${pad(settings.hours.weekday[1]*60)}, Sat, Sun and public holidays ${pad(settings.hours.weekend[0]*60)}–${pad(settings.hours.weekend[1]*60)}. Last order ${settings.lastOrderMins} minutes before closing.`;
     if(!settings.launched)return base;
     return (now>=open*60&&now<last?`Open now – last Express order today at ${pad(last)}. `:`Closed for Express right now – your order will be delivered from ${pad(open*60)} on our next trading day. `)+base;
    }
    document.getElementById('hours').textContent=hoursNote();
    function quote(){
     const q={};let kg=0,subtotal=0,priced=true;
     for(const type of ['cubes','gourmet'])for(const s of sizes){const n=Number(form.elements[type+s].value);q[type+s]=n;kg+=n*s;if(n){const p=settings[type][s];if(p==null)priced=false;else subtotal+=n*p;}}
     const shop=settings.shops.find(s=>s.id===shopSel.value)||settings.shops[0];
     const raw=form.elements.distance.valueAsNumber,km=Number.isFinite(raw)&&raw>=0?Math.max(1,Math.ceil(raw)):null;
     const inArea=km===null||km<=shop.maxKm;
     const prio=form.elements.priority.checked;
     const fare=km!==null&&inArea&&kg>=5&&kg<=20?settings.base+settings.perKm*km+(kg===20?10:kg>=10?5:0)+(prio?settings.priority:0):null;
     return {q,kg,subtotal:priced?subtotal:null,shop,km,inArea,prio,fare};
    }
    function show(){
     const r=quote();
     document.getElementById('coverage').textContent=`Express covers up to ${r.shop.maxKm} km by road from ${r.shop.label}. The team checks your location and fare before confirming.`;
     const allInts=Object.values(r.q).every(n=>Number.isInteger(n)&&n>=0);
     const valid=allInts&&r.kg>=5&&r.kg<=20&&r.inArea;
     const note=r.kg<5?'Add enough ice to reach 5 kg.':r.kg>20?'For more than 20 kg, choose scheduled delivery or collection.':!r.inArea?'Outside the Express area. Choose scheduled delivery or collection.':'The team confirms your order and route.';
     summary.replaceChildren(...[`${r.kg} kg selected. ${note}`,'Ice subtotal: '+(r.subtotal===null?'To be confirmed':money(r.subtotal)),'Delivery estimate: '+(r.fare===null?'To be confirmed':money(r.fare)+(r.km?` (${r.km} km${r.prio?', priority':''})`:'')),'Total estimate: '+(r.fare===null||r.subtotal===null?'To be confirmed':money(r.fare+r.subtotal))].map(s=>el('div',{},s)));
     send.disabled=false;
     send.classList.toggle('is-muted',!valid);
     send.textContent=direct?(settings.launched?'Continue on WhatsApp':'Register interest on WhatsApp'):'Copy order enquiry';
     return {...r,valid};
    }
    form.noValidate=true;
    form.addEventListener('input',()=>{feedback.textContent='';feedback.classList.remove('is-ok');show();});form.addEventListener('change',()=>{feedback.textContent='';feedback.classList.remove('is-ok');show();});
    form.addEventListener('submit',async e=>{
     e.preventDefault();const r=show();
     if(!r.valid){
      feedback.classList.remove('is-ok');
      const msg=r.kg<5?'Select at least 5 kg of ice (e.g. one 5 kg bag or three 2 kg bags) to continue.':r.kg>20?'Express covers 5–20 kg. Reduce your bags to 20 kg or less, or use Order / Quote for larger orders.':!r.inArea?`Express covers up to ${r.shop.maxKm} km from ${r.shop.label}.`:'Please enter whole numbers for bag quantities.';
      feedback.textContent=msg;
      return;
     }
     const area=form.elements.area.value.trim(),location=form.elements.location.value.trim(),payment=paySel.value,notes=form.elements.notes.value.trim();
     if(!area){feedback.classList.remove('is-ok');feedback.textContent='Enter the area or place name.';form.elements.area.focus();return;}
     if(!location){feedback.classList.remove('is-ok');feedback.textContent='Enter your delivery address or map pin.';form.elements.location.focus();return;}
     if(!payment){feedback.classList.remove('is-ok');feedback.textContent='Choose how you will pay.';paySel.focus();return;}
     const items=[];for(const type of ['cubes','gourmet'])for(const s of sizes){const n=r.q[type+s];if(n)items.push(`${type==='cubes'?'Ice cubes':'Gourmet ice'} ${s} kg × ${n}`);}
     const lines=[settings.launched?'CoolerBox Express order enquiry':'CoolerBox Express – pre-launch interest',`Deliver from: ${r.shop.label}`,...items,`Total weight: ${r.kg} kg`,`Area or place: ${area}`,`Address or pin: ${location}`,...(r.km?[`Distance: ${r.km} km`]:[]),...(r.prio?['Priority delivery: yes']:[]),`Payment: ${payment}`,...(notes?[`Notes: ${notes}`]:[]),...(r.subtotal===null?[]:[`Ice subtotal: ${money(r.subtotal)}`]),...(r.fare===null?[]:[`Estimated delivery: ${money(r.fare)}`]),settings.launched?'Please confirm availability, total price and delivery time. I will send proof of payment on WhatsApp (+264 85 248 5426) so my order can be started.':'Please let me know when Express delivery starts.'];
     const message=lines.join('\n');
     if(direct){
      const waUrl='https://wa.me/'+settings.whatsapp+'?text='+encodeURIComponent(message);
      feedback.classList.add('is-ok');
      feedback.replaceChildren(document.createTextNode('Opening WhatsApp… '),el('a',{href:waUrl,target:'_blank',rel:'noopener'},'Open WhatsApp chat ↗'));
      window.open(waUrl,'_blank','noopener');
      return;
     }
     try{await navigator.clipboard.writeText(message);feedback.textContent='Copied. Paste this into your CoolerBox WhatsApp chat.';}catch{fallback.value=message;fallback.hidden=false;fallback.select();feedback.textContent='Copy the text below and paste it into your CoolerBox WhatsApp chat.';}
    });
    show();
  </script>
<script>
(function(){
  const t = document.getElementById('admin-secret-trigger');
  const a = document.getElementById('admin-login-tab');
  const m = document.getElementById('mobile-admin-login-tab');
  if (t) {
    t.addEventListener('dblclick', () => {
      if (a) a.hidden = false;
      if (m) m.hidden = false;
      t.hidden = true;
    });
  }
})();
</script>
</body>

</html>
