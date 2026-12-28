<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Boarding Pass to 2027</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800&family=Playfair+Display:ital,wght@0,700;1,700&family=Nunito+Sans:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#050818;--panel:#0e1640;--line:#2b3a86;--gold:#f4cf6e;--ink:#fff6e0}
*{box-sizing:border-box}
html,body{margin:0}
body{min-height:100vh;min-height:100dvh;background:var(--bg);color:var(--ink);font:16px/1.5 'Nunito Sans',system-ui,sans-serif;display:flex;flex-direction:column;align-items:center;gap:10px;padding:10px 16px 14px}
h1{margin:0;font:700 20px/1.2 'Playfair Display',Georgia,serif;text-align:center}
canvas{display:block;width:auto;max-width:100%;max-height:calc(100vh - 230px);max-height:calc(100dvh - 230px);aspect-ratio:1080/1920;border-radius:16px;box-shadow:0 20px 50px -20px #000;touch-action:pan-y;background:#0d1550;cursor:pointer}
.stage{position:relative;max-width:100%;line-height:0}
.stage input.nameIn{position:absolute;left:12.04%;width:75.93%;top:60.94%;height:4.69%;padding:0;border:0;background:transparent;color:transparent;caret-color:#14204f;text-align:left;font:700 24px 'Playfair Display',Georgia,serif;line-height:normal}
.panel{width:100%;max-width:420px;display:flex;flex-direction:column;gap:8px}
.row{display:flex;gap:10px}
.row .btn{flex:1}
.btn{height:50px;border-radius:12px;border:1px solid var(--line);background:transparent;color:var(--ink);font:600 16px 'Nunito Sans',sans-serif;cursor:pointer}
.btn.gold{background:var(--gold);color:#2a1a05;border-color:var(--gold)}
.btn[disabled]{opacity:.4;cursor:not-allowed}
:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.zoom{display:flex;align-items:center;gap:12px;font-size:14px;color:#b4bfef}
.zoom input{flex:1;accent-color:var(--gold)}
.tip{margin:0;font-size:13px;line-height:1.35;color:#b4bfef;text-align:center}
.sheet{position:fixed;inset:0;z-index:10;background:rgba(0,0,0,.6);display:flex;align-items:flex-end;justify-content:center;padding:0 12px 12px}
.sheet .box{width:100%;max-width:420px;background:var(--panel);border:1px solid var(--line);border-radius:18px;padding:16px;display:flex;flex-direction:column;gap:10px}
.sheet p{margin:0 0 4px;text-align:center;font:700 18px 'Playfair Display',Georgia,serif}
.intro{position:fixed;inset:0;z-index:20;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;padding:24px;text-align:center;background:radial-gradient(120% 80% at 50% 20%,#1b0f45,#050818 70%);transition:opacity .6s}
.intro.out{opacity:0;pointer-events:none}
.intro h2{margin:0;font:italic 700 clamp(40px,12vw,64px)/1.1 'Playfair Display',Georgia,serif;color:var(--gold)}
.intro p{margin:0;max-width:320px;color:#d9defa}
.intro .btn{width:100%;max-width:300px}
.mute{position:fixed;top:12px;right:12px;z-index:9;width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:var(--panel);color:var(--ink);font-size:20px;cursor:pointer}
#fly{position:absolute;left:0;top:0;width:100%;height:100%;max-width:none;max-height:none;aspect-ratio:auto;border-radius:0;box-shadow:none;background:none;cursor:default;touch-action:none;pointer-events:none}
#fw{position:fixed;inset:0;width:100%;height:100%;max-width:none;max-height:none;aspect-ratio:auto;border-radius:0;box-shadow:none;background:none;cursor:default;touch-action:auto;pointer-events:none;z-index:25}
[hidden]{display:none!important}
</style>
</head>
<body>
<h1>Boarding Pass to 2027</h1>
<div class="stage" id="passStage">
  <canvas id="cv" width="1080" height="1920" tabindex="0" role="button" aria-label="Tap the photo box to add your photo"></canvas>
  <input type="text" id="name" class="nameIn" maxlength="24" autocomplete="given-name" autocapitalize="words" spellcheck="false" aria-label="Passenger name">
</div>
<div class="stage" id="skyStage" hidden>
  <canvas id="sky" width="1080" height="1920" role="img" aria-label="Your flight to 2027" style="cursor:default"></canvas>
</div>
<div class="panel">
  <input type="file" id="file" accept="image/*" hidden>
  <input type="file" id="cam" accept="image/*" capture="user" hidden>
  <p class="tip" id="tip">Tap the photo box to add your photo. Tap the passenger line to type your name. Then press Done.</p>
  <label class="zoom" id="zoomRow" hidden>Zoom <input type="range" id="zoom" min="1" max="3" step="0.01" value="1"></label>
  <button class="btn gold" id="done" type="button" disabled>Done</button>
  <div class="row" id="after" hidden>
    <button class="btn gold" id="dlPass" type="button">Download pass</button>
    <button class="btn" id="share" type="button" hidden>Share pass</button>
  </div>
</div>
<div class="sheet" id="sheet" hidden>
  <div class="box" role="dialog" aria-label="Add your photo">
    <p>Add your photo</p>
    <button class="btn gold" id="camBtn" type="button">Take a photo</button>
    <button class="btn" id="galBtn" type="button">Choose from gallery</button>
    <button class="btn" id="cancelBtn" type="button">Cancel</button>
  </div>
</div>

<div class="intro" id="intro">
  <h2>Happy New Year</h2>
  <p>Your boarding pass to 2027 is ready. Turn your sound on and tap to start.</p>
  <button class="btn gold" id="start" type="button">Tap to start</button>
</div>
<canvas id="fw" aria-hidden="true"></canvas>
<button class="mute" id="mute" type="button" aria-label="Sound on or off">&#128266;</button>

<script>
(()=>{
/* ====== EDIT THESE ====== */
const LOGO   = 'gcb-logo.png';
const BRAND  = 'GCB';
const FLIGHT = 'GCB 2027', GATE = 'Joy', SEAT = '1A', BOARDING = '12:00 AM';
const TOP    = 'Happy New Year';
const GREET  = 'Wishing you a year full of joy';
const SUB    = 'Thank you for flying with us';
const SOUND_FILE = '';
const SHARE_LINK = true;
const FLY_MS = 5000;               // flight time in milliseconds (bigger = slower)
/* ======================== */

const W=1080,H=1920,PX=90,PW=900,PY=290,PH=1260,NY=1290,NR=30;
const HX=130,HY=690,HW=390,HH=420;
const NAVY='#14204f',GRAY='#7f86a6',CREAM='#fff8e6',GOLD='#c8902a';
const $=id=>document.getElementById(id);
const cv=$('cv'),c=cv.getContext('2d');
let img=null,zoom=1,ox=0,oy=0,logo=null,locked=false,head=null;
if(LOGO){const l=new Image();l.onload=()=>{logo=l;if(!locked)draw()};l.src=LOGO}
const SERIF='"Playfair Display",Georgia,serif',SANS='"Montserrat","Arial Black",Arial,sans-serif',BODY='"Nunito Sans",Arial,sans-serif';
const rnd=s=>()=>(s=(s*1664525+1013904223)%4294967296)/4294967296;
function lg(x0,y0,x1,y1,stops){const g=c.createLinearGradient(x0,y0,x1,y1);stops.forEach((s,i)=>g.addColorStop(i/(stops.length-1),s));return g}
function rr(x,y,w,h,r){c.beginPath();c.moveTo(x+r,y);c.arcTo(x+w,y,x+w,y+h,r);c.arcTo(x+w,y+h,x,y+h,r);c.arcTo(x,y+h,x,y,r);c.arcTo(x,y,x+w,y,r);c.closePath()}
function star(x,y,s,a){c.save();c.globalAlpha=a;c.fillStyle='#fff6d0';c.shadowColor='#ffd166';c.shadowBlur=18;c.beginPath();
  for(let i=0;i<8;i++){const q=i%2?s*.22:s,t=i*Math.PI/4-Math.PI/2;c.lineTo(x+Math.cos(t)*q,y+Math.sin(t)*q)}c.closePath();c.fill();c.restore()}
function txt(t,x,y,font,fill,align,sp){c.font=font;c.fillStyle=fill;c.textAlign=align||'left';c.textBaseline='middle';c.letterSpacing=sp||'0px';c.fillText(t,x,y);c.letterSpacing='0px'}

function burst(x,y,rad,col,n,seed){
  const g=rnd(seed);c.lineCap='round';c.fillStyle=col;c.strokeStyle=col;
  for(let i=0;i<n;i++){
    const a=i/n*Math.PI*2,r0=rad*(.18+g()*.12),r1=rad*(.65+g()*.35),ca=Math.cos(a),sa=Math.sin(a);
    c.globalAlpha=.5;c.lineWidth=3+g()*3;c.beginPath();c.moveTo(x+ca*r0,y+sa*r0);c.lineTo(x+ca*r1,y+sa*r1);c.stroke();
    c.globalAlpha=.9;c.beginPath();c.arc(x+ca*r1,y+sa*r1,4+g()*3,0,7);c.fill();
  }
  c.globalAlpha=1;
}
function background(){
  c.fillStyle=lg(0,0,0,H,['#070b24','#0d1550','#1b0f45','#07091f']);c.fillRect(0,0,W,H);
  const r=rnd(5);
  for(let i=0;i<120;i++){c.fillStyle=`rgba(255,255,255,${.15+r()*.6})`;c.beginPath();c.arc(r()*W,r()*H,.8+r()*2.2,0,7);c.fill()}
  [[90,380,200,'#ff4fa3',34],[1000,330,190,'#4fd8ff',30],[60,1420,190,'#ffd166',30],[1020,1500,210,'#a78bfa',36]].forEach((b,i)=>burst(b[0],b[1],b[2],b[3],b[4],11+i));
}
function passPath(){
  const x=PX,y=PY,w=PW,h=PH,r=44;
  c.beginPath();c.moveTo(x+r,y);c.lineTo(x+w-r,y);c.arc(x+w-r,y+r,r,-Math.PI/2,0);
  c.lineTo(x+w,NY-NR);c.arc(x+w,NY,NR,-Math.PI/2,Math.PI/2,true);
  c.lineTo(x+w,y+h-r);c.arc(x+w-r,y+h-r,r,0,Math.PI/2);
  c.lineTo(x+r,y+h);c.arc(x+r,y+h-r,r,Math.PI/2,Math.PI);
  c.lineTo(x,NY+NR);c.arc(x,NY,NR,Math.PI/2,-Math.PI/2,true);
  c.lineTo(x,y+r);c.arc(x+r,y+r,r,Math.PI,Math.PI*1.5);c.closePath();
}
function plane(x,y){
  c.save();c.translate(x,y);c.fillStyle=GOLD;c.beginPath();
  [[50,0],[10,-10],[-10,-50],[-24,-50],[-12,-8],[-40,-8],[-50,-24],[-60,-24],[-52,0],[-60,24],[-50,24],[-40,8],[-12,8],[-24,50],[-10,50],[10,10]].forEach(p=>c.lineTo(p[0],p[1]));
  c.closePath();c.fill();c.restore();
}
function drawPass(name){
  c.save();c.shadowColor='rgba(0,0,0,.6)';c.shadowBlur=60;c.shadowOffsetY=28;c.fillStyle=CREAM;passPath();c.fill();c.restore();
  c.save();passPath();c.clip();
  c.fillStyle=lg(PX,0,PX+PW,0,['#14204f','#26358a']);c.fillRect(PX,PY,PW,150);
  c.fillStyle=GOLD;c.fillRect(PX,PY+150,PW,5);c.restore();
  if(logo){const f=logo.width/512,sx=72*f,sy=155*f,sw=368*f,sh=202*f,k=Math.min(420/sw,112/sh),w=sw*k,h=sh*k;c.drawImage(logo,sx,sy,sw,sh,PX+40,PY+75-h/2,w,h)}
  else txt(BRAND,PX+40,PY+75,`800 54px ${SANS}`,'#f4cf6e','left');
  txt('BOARDING PASS',PX+PW-40,PY+58,`800 30px ${SANS}`,'#f4cf6e','right','2px');
  txt('FLIGHT '+FLIGHT,PX+PW-40,PY+100,`600 26px ${BODY}`,'#d9defa','right','2px');
  txt('FROM',130,480,`600 24px ${BODY}`,GRAY,'left','3px');txt('TO',950,480,`600 24px ${BODY}`,GRAY,'right','3px');
  txt('2026',130,550,`800 100px ${SANS}`,NAVY,'left');txt('2027',950,550,`800 100px ${SANS}`,NAVY,'right');
  c.save();c.strokeStyle=GOLD;c.lineWidth=5;c.setLineDash([14,12]);c.beginPath();c.moveTo(420,550);c.lineTo(480,550);c.moveTo(600,550);c.lineTo(660,550);c.stroke();c.restore();
  plane(540,550);
  c.fillStyle='rgba(20,32,79,.12)';c.fillRect(130,640,820,3);
  c.save();rr(HX,HY,HW,HH,26);c.clip();
  if(img){
    const iw=img.width,ih=img.height,s=Math.max(HW/iw,HH/ih)*zoom,mx=(iw*s-HW)/2,my=(ih*s-HH)/2;
    ox=Math.max(-mx,Math.min(mx,ox));oy=Math.max(-my,Math.min(my,oy));
    c.drawImage(img,HX+HW/2-iw*s/2+ox,HY+HH/2-ih*s/2+oy,iw*s,ih*s);
  }else{
    c.fillStyle=lg(HX,HY,HX+HW,HY+HH,['#26358a','#4a1f7a']);c.fillRect(HX,HY,HW,HH);
    c.strokeStyle='rgba(255,246,224,.9)';c.lineWidth=9;c.lineCap='round';
    c.beginPath();c.moveTo(HX+HW/2-34,HY+130);c.lineTo(HX+HW/2+34,HY+130);c.moveTo(HX+HW/2,HY+96);c.lineTo(HX+HW/2,HY+164);c.stroke();
    txt('Tap to add',HX+HW/2,HY+238,`700 42px ${SERIF}`,'rgba(255,246,224,.95)','center');
    txt('your photo',HX+HW/2,HY+292,`700 42px ${SERIF}`,'rgba(255,246,224,.95)','center');
  }
  c.restore();
  c.strokeStyle=GOLD;c.lineWidth=7;rr(HX,HY,HW,HH,26);c.stroke();
  [['FLIGHT',FLIGHT],['GATE',GATE],['SEAT',SEAT],['BOARDING',BOARDING]].forEach((f,i)=>{
    txt(f[0],570,700+i*100,`600 24px ${BODY}`,GRAY,'left','3px');txt(f[1],570,744+i*100,`800 44px ${SANS}`,NAVY,'left');
  });
  txt('PASSENGER',130,1150,`600 24px ${BODY}`,GRAY,'left','3px');
  const empty=!name,t=empty?'Tap here to type your name':name;
  let fs=empty?46:80;
  do{c.font=`700 ${fs}px ${SERIF}`;fs-=2}while(c.measureText(t).width>820&&fs>28);
  txt(t,130,1215,c.font,empty?'rgba(20,32,79,.45)':NAVY,'left');
  c.fillStyle=GOLD;c.fillRect(130,1257,820,4);
  c.save();c.strokeStyle='rgba(20,32,79,.35)';c.lineWidth=3;c.setLineDash([12,10]);c.beginPath();c.moveTo(PX+NR+10,NY);c.lineTo(PX+PW-NR-10,NY);c.stroke();c.restore();
  const r=rnd(77);let bx=150;c.fillStyle=NAVY;
  while(bx<920){const bw=3+(r()*7|0);c.fillRect(bx,1335,bw,115);bx+=bw+3+(r()*6|0)}
  txt('GCB2027  -  HAPPY NEW YEAR',CX,1495,`600 22px ${BODY}`,GRAY,'center','4px');
}
const CX=540;
function words(){
  txt(TOP,CX,150,`italic 700 100px ${SERIF}`,lg(0,100,0,200,['#fff3c4','#f4cf6e']),'center');
  txt('Now boarding: 2027',CX,225,`600 38px ${BODY}`,'rgba(255,246,224,.85)','center');
  txt(GREET,CX,1650,`italic 700 62px ${SERIF}`,lg(0,1615,0,1685,['#fff3c4','#f4cf6e']),'center');
  txt(SUB,CX,1725,`600 36px ${BODY}`,'rgba(255,246,224,.85)','center');
}
function confetti(){
  const r=rnd(42),cols=['#ff4fa3','#4fd8ff','#ffd166','#a78bfa','#ff8a5c','#ffffff'];
  for(let i=0;i<80;i++){
    const px=r()*W,py=r()*H,w=10+r()*14,h=5+r()*6,a=r()*6.28,col=cols[r()*6|0];
    if(px>PX-10&&px<PX+PW+10&&py>PY-10&&py<PY+PH+10)continue;
    if((py>95&&py<245)||(py>1605&&py<1745))continue;
    c.save();c.translate(px,py);c.rotate(a);c.globalAlpha=.9;c.fillStyle=col;c.fillRect(-w/2,-h/2,w,h);c.restore();
  }
  star(110,110,26,.85);star(980,90,22,.85);star(70,250,18,.7);star(1010,250,20,.7);star(120,1700,24,.8);star(960,1790,28,.8);
}
/* ----- sound ----- */
const fx={ctx:null,on:true,noise:null,
  init(){if(this.ctx)return;try{const C=window.AudioContext||window.webkitAudioContext;this.ctx=new C();const n=this.ctx.sampleRate*2,b=this.ctx.createBuffer(1,n,this.ctx.sampleRate),d=b.getChannelData(0);for(let i=0;i<n;i++)d[i]=Math.random()*2-1;this.noise=b}catch(e){}},
  play(type,freq,dur,vol,delay=0){if(!this.on||!this.ctx)return;const x=this.ctx;if(x.state==='suspended')x.resume();const t=x.currentTime+delay,s=x.createBufferSource(),f=x.createBiquadFilter(),g=x.createGain();s.buffer=this.noise;f.type=type;f.frequency.value=freq;g.gain.setValueAtTime(vol,t);g.gain.exponentialRampToValueAtTime(.001,t+dur);s.connect(f).connect(g).connect(x.destination);s.start(t,Math.random()*1.5);s.stop(t+dur)},
  whistle(delay=0){if(!this.on||!this.ctx)return;const x=this.ctx,t=x.currentTime+delay,o=x.createOscillator(),g=x.createGain();o.type='sine';o.frequency.setValueAtTime(500,t);o.frequency.exponentialRampToValueAtTime(2200,t+.7);g.gain.setValueAtTime(.05,t);g.gain.exponentialRampToValueAtTime(.001,t+.75);o.connect(g).connect(x.destination);o.start(t);o.stop(t+.8)},
  pop(delay=0){this.play('bandpass',1200+Math.random()*1500,.09,.6,delay);this.play('lowpass',300,.15,.4,delay)},
  boom(delay=0){this.play('lowpass',220+Math.random()*180,1.4,.9,delay);this.play('bandpass',1600,.25,.25,delay);for(let i=0;i<10;i++)this.play('highpass',4500,.04,.1*Math.random(),delay+.5+Math.random()*1.2)},
  celebrate(){for(let i=0;i<14;i++)this.pop(i*.1+Math.random()*.05)}
};
function sayHNY(){
  if(!fx.on)return;
  if(SOUND_FILE){try{new Audio(SOUND_FILE).play()}catch(e){}return}
  if(!('speechSynthesis' in window))return;
  const u=new SpeechSynthesisUtterance('Happy New Year! Twenty twenty seven!');
  u.lang='en-IN';u.rate=.95;u.pitch=1.15;u.volume=1;
  speechSynthesis.cancel();speechSynthesis.speak(u);
}
/* ----- fireworks over the page ----- */
const fw=$('fw'),fc=fw.getContext('2d'),FP=[],FR=[];
let FW=0,FH=0,fwOn=false,fwUntil=0,fwLast=0,fwAuto=0,sound=false;
const PAL=[['#ff2d8a','#ffb000','#ff6a3d'],['#00b4ff','#7a5cff','#ff2d8a'],['#ffb000','#ff6a3d','#e8236b'],['#00c27a','#00b4ff','#ffb000'],['#e8236b','#ffb000','#7a5cff']];
function fwSize(){const d=Math.min(window.devicePixelRatio||1,2);FW=innerWidth;FH=innerHeight;fw.width=FW*d;fw.height=FH*d;fc.setTransform(d,0,0,d,0,0)}
function rocket(tx,ty){
  const sx=Math.max(20,Math.min(FW-20,tx+(Math.random()-.5)*FW*.4)),T=.8+Math.random()*.3;
  FR.push({x:sx,y:FH+10,vx:(tx-sx)/T,vy:(ty-FH-10)/T,t:T,pal:PAL[Math.random()*PAL.length|0]});
  if(sound)fx.whistle(0);
}
function fwBurst(x,y,pal){
  const S=Math.min(FW,FH)*(.55+Math.random()*.35);
  for(let i=0;i<110;i++){
    const a=Math.random()*6.283,s=S*(.3+.7*Math.sqrt(Math.random())),life=1.2+Math.random()*.9;
    FP.push({x,y,vx:Math.cos(a)*s,vy:Math.sin(a)*s,life,max:life,c:pal[Math.random()*pal.length|0],g:60,tw:Math.random()<.4});
  }
  if(sound)fx.boom();
}
function fwLoop(t){
  if(!fwOn)return;
  const dt=Math.min(.05,(t-fwLast)/1000);fwLast=t;
  fc.globalCompositeOperation='destination-out';fc.fillStyle='rgba(0,0,0,.2)';fc.fillRect(0,0,FW,FH);
  fc.globalCompositeOperation='source-over';
  if(t<fwUntil){fwAuto-=dt;if(fwAuto<=0){rocket(FW*(.15+Math.random()*.7),FH*(.1+Math.random()*.35));fwAuto=.4+Math.random()*.6}}
  for(let i=FR.length-1;i>=0;i--){
    const r=FR[i];r.t-=dt;r.x+=r.vx*dt;r.y+=r.vy*dt;
    fc.fillStyle='#ffb000';fc.beginPath();fc.arc(r.x,r.y,2.5,0,7);fc.fill();
    if(r.t<=0){fwBurst(r.x,r.y,r.pal);FR.splice(i,1)}
  }
  const k=Math.pow(.95,dt*60);fc.lineCap='round';
  for(let i=FP.length-1;i>=0;i--){
    const p=FP[i];p.life-=dt;if(p.life<=0){FP.splice(i,1);continue}
    const x0=p.x,y0=p.y;p.vx*=k;p.vy=p.vy*k+p.g*dt;p.x+=p.vx*dt;p.y+=p.vy*dt;
    const lf=p.life/p.max,a=Math.min(1,lf*1.6)*(p.tw&&lf<.6&&Math.random()<.4?.2:1);
    fc.globalAlpha=a;fc.strokeStyle=p.c;fc.lineWidth=2.4;fc.beginPath();fc.moveTo(x0,y0);fc.lineTo(p.x,p.y);fc.stroke();
    fc.fillStyle=p.c;fc.beginPath();fc.arc(p.x,p.y,2.2,0,7);fc.fill();
  }
  fc.globalAlpha=1;
  if(!FP.length&&!FR.length&&t>=fwUntil){fwOn=false;fc.clearRect(0,0,FW,FH);return}
  requestAnimationFrame(fwLoop);
}
function fwStart(ms){fwUntil=performance.now()+ms;if(!fwOn){fwOn=true;fwLast=performance.now();requestAnimationFrame(fwLoop)}}
fwSize();window.addEventListener('resize',fwSize);
const reduce=()=>window.matchMedia&&matchMedia('(prefers-reduced-motion:reduce)').matches;
if(!reduce())fwStart(1e9);

$('start').onclick=()=>{
  fx.init();sound=true;sayHNY();fx.celebrate();fwStart(9000);
  for(let i=0;i<6;i++)setTimeout(()=>rocket(FW*(.15+Math.random()*.7),FH*(.1+Math.random()*.35)),i*350);
  $('intro').classList.add('out');setTimeout(()=>{$('intro').hidden=true},650);
};
$('mute').onclick=()=>{
  fx.on=!fx.on;$('mute').innerHTML=fx.on?'&#128266;':'&#128263;';
  if(!fx.on&&'speechSynthesis' in window)speechSynthesis.cancel();
};
const nm=()=>$('name').value.trim();
function draw(){
  background();drawPass(nm());words();confetti();
  $('done').disabled=!(img&&nm());
  fitInput();
}
function fitInput(){$('name').style.fontSize=Math.max(16,80*cv.clientWidth/W)+'px'}
window.addEventListener('resize',fitInput);

/* ----- controls ----- */
async function loadPhoto(inp){
  const f=inp.files[0];if(!f||locked)return;
  inp.value='';
  let b=null;
  try{b=await createImageBitmap(f,{imageOrientation:'from-image'})}
  catch(e){b=await new Promise((ok,no)=>{const i=new Image();i.onload=()=>ok(i);i.onerror=no;i.src=URL.createObjectURL(f)}).catch(()=>null)}
  if(!b){alert('This photo could not be read. Please try another one.');return}
  img=b;zoom=1;ox=oy=0;$('zoom').value=1;
  $('zoomRow').hidden=false;$('tip').textContent='Drag the photo to move it, zoom if needed. Type your name, then press Done.';cv.style.touchAction='none';draw();
  if(fx.ctx){fx.pop();fx.pop(.12);fx.pop(.25)}
}
$('file').onchange=()=>loadPhoto($('file'));
$('cam').onchange=()=>loadPhoto($('cam'));
$('zoom').oninput=e=>{zoom=+e.target.value;draw()};
$('name').oninput=()=>{if(!locked)draw()};

let drag=null,down=null,moved=false;
const sheet=$('sheet');
const openPicker=()=>{if(locked)return;sheet.hidden=false;$('camBtn').focus()};
const closeSheet=()=>{sheet.hidden=true};
$('camBtn').onclick=()=>{closeSheet();$('cam').click()};
$('galBtn').onclick=()=>{closeSheet();$('file').click()};
$('cancelBtn').onclick=closeSheet;
sheet.onclick=e=>{if(e.target===sheet)closeSheet()};
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeSheet()});
const pt=e=>{const r=cv.getBoundingClientRect(),k=W/r.width;return{x:(e.clientX-r.left)*k,y:(e.clientY-r.top)*k,k}};
const inPhoto=p=>p.x>=HX&&p.x<=HX+HW&&p.y>=HY&&p.y<=HY+HH;
cv.onpointerdown=e=>{if(locked)return;moved=false;down={x:e.clientX,y:e.clientY};if(img&&inPhoto(pt(e)))drag={x:e.clientX,y:e.clientY,ox,oy};cv.setPointerCapture(e.pointerId)};
cv.onpointermove=e=>{
  if(!down||locked)return;
  if(Math.hypot(e.clientX-down.x,e.clientY-down.y)>8)moved=true;
  if(!drag||!moved)return;
  const k=pt(e).k;ox=drag.ox+(e.clientX-drag.x)*k;oy=drag.oy+(e.clientY-drag.y)*k;draw();
};
cv.onpointerup=cv.onpointercancel=()=>{drag=null;down=null};
cv.onclick=e=>{if(locked)return;if(moved){moved=false;return}if(inPhoto(pt(e)))openPicker()};
cv.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();openPicker()}};

/* ===== SKY SCENE: new screen, realistic flight with your face in the window ===== */
const sky=$('sky'),sc=sky.getContext('2d');
function sTxt(t,x,y,font,fill,align){sc.font=font;sc.fillStyle=fill;sc.textAlign=align||'center';sc.textBaseline='middle';sc.fillText(t,x,y)}
const mod=(v,m)=>((v%m)+m)%m,cl01=v=>Math.max(0,Math.min(1,v));
const CL=(()=>{const r=rnd(9),a=[];for(let i=0;i<12;i++)a.push({x:r()*1800,y:560+r()*1000,z:.6+r()*1.2,sp:.25+r()*1.0,al:.35+r()*.4});return a})();
const CF=[{x:300,y:1120,z:2.6,sp:2.8,al:.3},{x:1300,y:780,z:2.3,sp:3.4,al:.25}];
const CITY=(()=>{const r=rnd(3),a=[];let x=0;while(x<2400){const w=50+r()*50,h=70+r()*90,wins=[];for(let yy=12;yy<h-8;yy+=18)for(let xx=8;xx<w-10;xx+=16)if(r()<.45)wins.push([xx,yy]);a.push({x,w,h,wins});x+=w+(r()*10|0)}return{a,len:x}})();
const CONF=(()=>{const r=rnd(21),cols=['#ff4fa3','#4fd8ff','#ffd166','#a78bfa','#ff8a5c','#ffffff'],a=[];for(let i=0;i<70;i++)a.push({x:r()*W,y:r()*H,w:10+r()*14,h:5+r()*6,a:r()*6.28,s:.6+r()*.8,c:cols[r()*6|0]});return a})();
const SBURST=[[150,600,200,'#ff4fa3',.22],[940,560,190,'#4fd8ff',.38],[120,1380,180,'#ffd166',.54],[960,1420,200,'#a78bfa',.68],[540,690,160,'#ff8a5c',.84]];

// soft volumetric cloud: lit from above, warm sunrise tint underneath; blur>1 stretches it (motion blur)
function cloud(x,y,z,al,blur){
  sc.save();sc.translate(x,y);sc.scale(z*(blur||1),z);
  [[0,0,70],[70,-26,62],[135,2,78],[205,-12,58],[-62,10,54],[100,26,60],[30,28,56]].forEach(q=>{
    const g=sc.createRadialGradient(q[0],q[1]-q[2]*.25,q[2]*.1,q[0],q[1],q[2]);
    g.addColorStop(0,`rgba(255,255,255,${al})`);g.addColorStop(.55,`rgba(232,224,255,${al*.6})`);g.addColorStop(1,'rgba(255,170,140,0)');
    sc.fillStyle=g;sc.beginPath();sc.arc(q[0],q[1],q[2],0,7);sc.fill();
  });
  const u=sc.createRadialGradient(80,42,4,80,42,150);u.addColorStop(0,`rgba(255,175,120,${al*.4})`);u.addColorStop(1,'rgba(255,175,120,0)');
  sc.fillStyle=u;sc.beginPath();sc.ellipse(80,42,150,34,0,0,7);sc.fill();
  sc.restore();
}
// glowing firework: sparks fly out, trail and droop with gravity, then hang in the sky
function fire(x,y,rad,col,seed,q){
  if(q<=0)return;
  const g=rnd(seed),q0=Math.max(0,q-.06),ee=1-Math.pow(1-q,3),pe=1-Math.pow(1-q0,3);
  sc.save();sc.globalCompositeOperation='lighter';sc.lineCap='round';
  if(q<.25){const f=sc.createRadialGradient(x,y,0,x,y,rad*.55);f.addColorStop(0,`rgba(255,255,255,${.7*(1-q/.25)})`);f.addColorStop(1,'rgba(255,255,255,0)');sc.fillStyle=f;sc.beginPath();sc.arc(x,y,rad*.55,0,7);sc.fill()}
  const al=q<1?.55+.4*(1-q):.7;sc.shadowColor=col;sc.shadowBlur=10;
  for(let i=0;i<64;i++){
    const a=i/64*Math.PI*2+g()*.12,sp=rad*(.5+g()*.5),ca=Math.cos(a),sa=Math.sin(a);
    const x1=x+ca*sp*ee,y1=y+sa*sp*ee+70*q*q,x0=x+ca*sp*pe,y0=y+sa*sp*pe+70*q0*q0;
    sc.strokeStyle=i%4?col:'#fff3c4';sc.fillStyle=sc.strokeStyle;sc.globalAlpha=al;sc.lineWidth=3;
    sc.beginPath();sc.moveTo(x0,y0);sc.lineTo(x1,y1);sc.stroke();
    sc.beginPath();sc.arc(x1,y1,2.6,0,7);sc.fill();
  }
  sc.restore();
}
function bigPlane(x,y,ang,p,k){
  const S=3.4,flash=(p*40)%1<.08;
  sc.save();sc.translate(x,y);sc.rotate(ang);sc.scale(S,S);sc.lineJoin='round';sc.lineCap='round';
  let g;
  // landing light beam
  g=sc.createLinearGradient(116,8,340,70);g.addColorStop(0,'rgba(255,245,200,.35)');g.addColorStop(1,'rgba(255,245,200,0)');
  sc.fillStyle=g;sc.beginPath();sc.moveTo(116,8);sc.lineTo(340,30);sc.lineTo(330,115);sc.closePath();sc.fill();
  // engine contrail
  const L=700*(1-.55*k);
  g=sc.createLinearGradient(-45,0,-45-L,0);g.addColorStop(0,'rgba(255,255,255,.65)');g.addColorStop(1,'rgba(255,255,255,0)');
  sc.save();sc.shadowColor='rgba(255,255,255,.6)';sc.shadowBlur=14;sc.fillStyle=g;
  sc.beginPath();sc.moveTo(-42,47);sc.lineTo(-45-L,30);sc.lineTo(-45-L,66);sc.lineTo(-42,51);sc.closePath();sc.fill();sc.restore();
  sc.shadowColor='rgba(0,0,0,.4)';sc.shadowBlur=28;sc.shadowOffsetY=12;
  // tail fin
  g=sc.createLinearGradient(-150,-78,-80,-10);g.addColorStop(0,'#26358a');g.addColorStop(1,'#14204f');
  sc.fillStyle=g;sc.beginPath();sc.moveTo(-106,-8);sc.lineTo(-150,-80);sc.lineTo(-122,-80);sc.lineTo(-74,-18);sc.closePath();sc.fill();
  sc.shadowColor='transparent';
  sc.fillStyle=GOLD;sc.beginPath();sc.moveTo(-132,-44);sc.lineTo(-124,-60);sc.lineTo(-116,-52);sc.lineTo(-122,-38);sc.closePath();sc.fill();
  // stabilizer
  sc.fillStyle='#a3aecb';sc.beginPath();sc.moveTo(-108,4);sc.lineTo(-152,28);sc.lineTo(-130,31);sc.lineTo(-84,10);sc.closePath();sc.fill();
  // wing
  g=sc.createLinearGradient(-60,12,-20,86);g.addColorStop(0,'#f4cf6e');g.addColorStop(1,'#9a6a1c');
  sc.fillStyle=g;sc.strokeStyle='rgba(20,32,79,.6)';sc.lineWidth=1.2;
  sc.beginPath();sc.moveTo(-4,12);sc.lineTo(-92,82);sc.lineTo(-66,87);sc.lineTo(48,16);sc.closePath();sc.fill();sc.stroke();
  sc.fillStyle='#c8902a';sc.beginPath();sc.moveTo(-92,82);sc.lineTo(-96,64);sc.lineTo(-84,80);sc.closePath();sc.fill();
  // engine pylon + nacelle
  sc.fillStyle='#b4bdd6';sc.beginPath();sc.moveTo(-30,22);sc.lineTo(-26,42);sc.lineTo(-6,42);sc.lineTo(0,22);sc.closePath();sc.fill();
  g=sc.createLinearGradient(0,38,0,58);g.addColorStop(0,'#ffffff');g.addColorStop(1,'#8e9bc0');
  sc.fillStyle=g;sc.beginPath();sc.ellipse(-18,48,27,10.5,0,0,7);sc.fill();sc.stroke();
  sc.fillStyle='#1b2250';sc.beginPath();sc.ellipse(8,48,3.6,8.6,0,0,7);sc.fill();
  // fuselage (metallic white, shaded underneath)
  g=sc.createLinearGradient(0,-30,0,28);g.addColorStop(0,'#ffffff');g.addColorStop(.45,'#e9eef8');g.addColorStop(.8,'#b9c3dc');g.addColorStop(1,'#8e9bc0');
  const body=()=>{sc.beginPath();sc.moveTo(-122,-6);sc.bezierCurveTo(-60,-28,40,-31,92,-22);sc.bezierCurveTo(112,-16,122,-6,122,2);sc.bezierCurveTo(122,14,100,26,70,27);sc.bezierCurveTo(20,31,-70,24,-122,6);sc.closePath()};
  sc.fillStyle=g;body();sc.fill();
  sc.save();body();sc.clip();
  sc.fillStyle=NAVY;sc.fillRect(-125,8,260,6);sc.fillStyle=GOLD;sc.fillRect(-125,14,260,2.5);
  g=sc.createLinearGradient(0,6,0,30);g.addColorStop(0,'rgba(20,32,79,0)');g.addColorStop(1,'rgba(20,32,79,.35)');sc.fillStyle=g;sc.fillRect(-125,6,260,26);
  sc.fillStyle='rgba(255,255,255,.55)';sc.fillRect(-120,-22,230,1.6);
  const rim=sc.createLinearGradient(60,0,122,0);rim.addColorStop(0,'rgba(255,170,110,0)');rim.addColorStop(1,'rgba(255,170,110,.35)');sc.fillStyle=rim;sc.fillRect(60,-32,70,64);
  sc.restore();
  sc.strokeStyle='rgba(20,32,79,.55)';sc.lineWidth=1.2;body();sc.stroke();
  sc.font=`800 8px ${SANS}`;sc.fillStyle=NAVY;sc.textAlign='left';sc.textBaseline='middle';sc.fillText('GCB 2027',-96,3);
  // cabin windows
  for(let wx=-104;wx<=6;wx+=15){g=sc.createLinearGradient(0,-15,0,-5);g.addColorStop(0,'#2a3f8f');g.addColorStop(1,'#0f1a4a');sc.fillStyle=g;sc.beginPath();sc.roundRect?sc.roundRect(wx,-16,7,10,3):sc.rect(wx,-16,7,10);sc.fill()}
  // cockpit windows
  sc.fillStyle='#0f1a4a';sc.beginPath();sc.moveTo(80,-21);sc.lineTo(101,-17);sc.lineTo(99,-9);sc.lineTo(82,-9);sc.closePath();sc.fill();
  sc.fillStyle='rgba(255,255,255,.25)';sc.beginPath();sc.moveTo(84,-20);sc.lineTo(92,-18.5);sc.lineTo(88,-11);sc.lineTo(83,-11);sc.closePath();sc.fill();
  // the big window with the person's face
  const wx=44,wy=-4,wr=17,bob=Math.sin(p*22)*1.1;
  sc.fillStyle='#d3dae9';sc.beginPath();sc.arc(wx,wy,wr+4,0,7);sc.fill();
  sc.fillStyle=NAVY;sc.beginPath();sc.arc(wx,wy,wr+1.8,0,7);sc.fill();
  sc.save();sc.beginPath();sc.arc(wx,wy,wr,0,7);sc.clip();
  sc.fillStyle='#6f94d8';sc.fillRect(wx-wr,wy-wr,wr*2,wr*2);
  if(head)sc.drawImage(head,wx-wr-1.5,wy-wr-1.5+bob,wr*2+3,wr*2+3);
  sc.fillStyle='rgba(255,170,110,.10)';sc.fillRect(wx-wr,wy-wr,wr*2,wr*2);
  g=sc.createRadialGradient(wx,wy,wr*.6,wx,wy,wr);g.addColorStop(0,'rgba(0,0,30,0)');g.addColorStop(1,'rgba(0,0,30,.5)');sc.fillStyle=g;sc.fillRect(wx-wr,wy-wr,wr*2,wr*2);
  sc.fillStyle='rgba(255,255,255,.2)';sc.beginPath();sc.moveTo(wx-wr,wy-2);sc.lineTo(wx-3,wy-wr);sc.lineTo(wx+7,wy-wr);sc.lineTo(wx-wr,wy+9);sc.closePath();sc.fill();
  sc.restore();
  sc.strokeStyle='#8e9bc0';sc.lineWidth=1.2;sc.beginPath();sc.arc(wx,wy,wr+4,0,7);sc.stroke();
  // navigation lights + strobe
  sc.fillStyle=Math.sin(p*60)>0?'#ff3b3b':'#661010';sc.beginPath();sc.arc(-146,-78,2.6,0,7);sc.fill();
  sc.fillStyle='#35e07a';sc.beginPath();sc.arc(-94,70,2.4,0,7);sc.fill();
  if(flash){const f=sc.createRadialGradient(-124,-4,0,-124,-4,16);f.addColorStop(0,'rgba(255,255,255,.95)');f.addColorStop(1,'rgba(255,255,255,0)');sc.fillStyle=f;sc.beginPath();sc.arc(-124,-4,16,0,7);sc.fill()}
  sc.restore();
}
function cityLayer(p,sz,speed,fill,winCol){
  const len=CITY.len*sz,off=mod(p*speed,len);
  CITY.a.forEach((b,bi)=>[0,len].forEach(rep=>{
    const bx=b.x*sz+rep-off,bw=b.w*sz,bh=b.h*sz;if(bx>W||bx+bw<0)return;
    sc.fillStyle=fill;sc.fillRect(bx,H-bh,bw,bh);
    b.wins.forEach((w,wi)=>{sc.fillStyle=winCol.replace('A',(.55+.45*Math.sin(p*40+bi*3+wi)).toFixed(2));sc.fillRect(bx+w[0]*sz,H-bh+w[1]*sz,6*sz,8*sz)});
  }));
}
function scene(p){
  const c1=1.2,c3=c1+1,e=1+c3*Math.pow(p-1,3)+c1*Math.pow(p-1,2);   // plane arrives with a small overshoot
  const k=cl01((p-.82)/.18),sh=1-k;
  sc.save();
  sc.translate(Math.sin(p*83)*1.4*sh,Math.cos(p*61)*1.4*sh);        // light turbulence
  // sky + sunrise
  let g=sc.createLinearGradient(0,0,0,H);
  ['#03061a','#101a5c','#4d3390','#e9794f','#ffd29a'].forEach((q,i,a)=>g.addColorStop(i/(a.length-1),q));
  sc.fillStyle=g;sc.fillRect(-10,-10,W+20,H+20);
  g=sc.createRadialGradient(540,H,50,540,H,1150);g.addColorStop(0,`rgba(255,205,120,${.15+.55*p})`);g.addColorStop(1,'rgba(255,140,60,0)');
  sc.fillStyle=g;sc.fillRect(-10,-10,W+20,H+20);
  // stars fade toward the horizon
  [[5,90,40,1],[6,70,110,1.8]].forEach(L=>{
    const r=rnd(L[0]);
    for(let i=0;i<L[1];i++){const sx=mod(r()*W-p*L[2],W),sy=r()*H*.62,sr=(.8+r()*1.8)*L[3]*.8,tw=.7+.3*Math.sin(p*30+i),fade=1-sy/(H*.62);sc.fillStyle=`rgba(255,255,255,${(.2+r()*.6)*tw*fade})`;sc.beginPath();sc.arc(sx,sy,sr,0,7);sc.fill()}
  });
  // moon
  g=sc.createRadialGradient(880,640,10,880,640,150);g.addColorStop(0,'rgba(255,250,225,.35)');g.addColorStop(1,'rgba(255,250,225,0)');
  sc.fillStyle=g;sc.beginPath();sc.arc(880,640,150,0,7);sc.fill();
  g=sc.createRadialGradient(868,628,4,880,640,46);g.addColorStop(0,'#fffbe8');g.addColorStop(1,'#d6d0b2');
  sc.fillStyle=g;sc.beginPath();sc.arc(880,640,44,0,7);sc.fill();
  sc.fillStyle='rgba(0,0,0,.07)';[[866,652,9],[894,626,7],[890,656,5]].forEach(q=>{sc.beginPath();sc.arc(q[0],q[1],q[2],0,7);sc.fill()});
  // shooting stars
  [[.12,200,120],[.45,780,60],[.7,420,260]].forEach(s=>{
    const q=(p-s[0])/.1;if(q<0||q>1)return;
    const sx=s[1]+q*300,sy=s[2]+q*160;
    const gr=sc.createLinearGradient(sx-160,sy-85,sx,sy);gr.addColorStop(0,'rgba(255,255,255,0)');gr.addColorStop(1,'rgba(255,255,255,.95)');
    sc.strokeStyle=gr;sc.lineWidth=5;sc.lineCap='round';sc.beginPath();sc.moveTo(sx-160,sy-85);sc.lineTo(sx,sy);sc.stroke();
  });
  // fireworks
  SBURST.forEach((b,i)=>fire(b[0],b[1],b[2],b[3],11+i,cl01((p-b[4])/.2)));
  // far clouds
  CL.forEach(cl=>cloud(mod(cl.x-p*cl.sp*900,W+700)-350,cl.y,cl.z,cl.al));
  // plane
  const px=-560+(540+560)*e,py=950+Math.sin(p*14)*12,ang=-.06*Math.cos(Math.PI*p)+.015*Math.sin(p*20);
  bigPlane(px,py,ang,p,k);
  // fast, blurred clouds in front of the plane
  CF.forEach(cl=>cloud(mod(cl.x-p*cl.sp*900,W+900)-450,cl.y,cl.z,cl.al,2.2));
  // city at the bottom: two parallax layers, warm haze, twinkling windows
  g=sc.createLinearGradient(0,H-300,0,H);g.addColorStop(0,'rgba(255,170,100,0)');g.addColorStop(1,'rgba(255,170,100,.3)');
  sc.fillStyle=g;sc.fillRect(-10,H-300,W+20,300);
  cityLayer(p,.65,250,'#1b2467','rgba(255,210,122,A)');
  cityLayer(p,1,600,'#0a1033','rgba(255,214,130,A)');
  sc.restore();
  // soft vignette
  g=sc.createRadialGradient(540,960,500,540,960,1150);g.addColorStop(0,'rgba(0,0,0,0)');g.addColorStop(1,'rgba(0,0,12,.4)');
  sc.fillStyle=g;sc.fillRect(0,0,W,H);
  // confetti after landing
  if(k>0){CONF.forEach(f=>{const cy=mod(f.y+k*700*f.s,H);sc.save();sc.translate(f.x,cy);sc.rotate(f.a+k*4);sc.globalAlpha=.9*k;sc.fillStyle=f.c;sc.fillRect(-f.w/2,-f.h/2,f.w,f.h);sc.restore()})}
  // text
  sTxt(TOP,CX,150,`italic 700 100px ${SERIF}`,'#f4cf6e');
  const tt=cl01((p-.72)/.1);
  sc.save();sc.beginPath();sc.rect(0,215,W,235);sc.clip();
  if(k>0){sc.shadowColor='#ffcf4a';sc.shadowBlur=60*k}
  const sz=190*(1+.1*Math.sin(Math.PI*k));
  if(tt<1){sc.globalAlpha=1-tt;sTxt('2026',CX,330-tt*170,`800 ${sz}px ${SANS}`,'#fff3c4')}
  sc.globalAlpha=tt;sTxt('2027',CX,330+(1-tt)*170,`800 ${sz}px ${SANS}`,'#fff3c4');
  sc.restore();
  sTxt(k>0?'Welcome to 2027':'Now flying into 2027',CX,450,`600 40px ${BODY}`,'rgba(255,246,224,.9)');
  sc.save();sc.shadowColor='rgba(0,0,0,.5)';sc.shadowBlur=14;
  sTxt(nm(),CX,1560,`italic 700 78px ${SERIF}`,'#fff3c4');
  sTxt(GREET,CX,1645,`600 38px ${BODY}`,'rgba(255,246,224,.97)');
  sTxt(SUB,CX,1700,`600 30px ${BODY}`,'rgba(255,246,224,.85)');
  sc.restore();
}
let flying=false;
function flight(){
  return new Promise(res=>{
    if(flying){res();return}
    flying=true;let done=false;
    const fin=()=>{if(done)return;done=true;flying=false;try{scene(1)}catch(e){}res()};
    if(reduce()){fin();return}
    const t0=performance.now();
    try{fx.whistle()}catch(e){}
    const step=now=>{
      if(done)return;
      try{const p=Math.min(1,(now-t0)/FLY_MS);scene(p);if(p<1){requestAnimationFrame(step);return}}catch(err){}
      fin();
    };
    requestAnimationFrame(step);
    setTimeout(fin,FLY_MS+2500);
  });
}
$('done').onclick=async()=>{
  if(locked||!(img&&nm()))return;
  locked=true;
  try{
    fx.init();
    $('name').blur();
    // take the face from the photo box (keeps the zoom and position the user chose)
    head=document.createElement('canvas');head.width=head.height=256;
    head.getContext('2d').drawImage(cv,HX+20,HY+30,350,350,0,0,256,256);
    // new screen: the pass goes away, the sky scene opens
    $('passStage').hidden=true;$('skyStage').hidden=false;
    $('done').hidden=true;$('zoomRow').hidden=true;
    $('tip').textContent='Flying to 2027...';
    scene(0);
    await flight();
    try{fx.pop();fx.pop(.1);fx.pop(.2);fwStart(3500);
      for(let i=0;i<4;i++)setTimeout(()=>rocket(FW*(.15+Math.random()*.7),FH*(.1+Math.random()*.35)),i*260)}catch(e){}
    $('tip').textContent='Welcome to 2027! Download or share your boarding pass.';
    $('after').hidden=false;
    try{await mkFiles()}catch(e){}
  }catch(err){
    console.error(err);
    try{scene(1)}catch(e){}
    $('passStage').hidden=true;$('skyStage').hidden=false;$('done').hidden=true;$('after').hidden=false;
  }
};

let passFile=null;
const tag=()=>nm().replace(/[^a-zA-Z0-9]/g,'')||'card';
const blobOf=cn=>new Promise(ok=>cn.toBlob(ok,'image/png'));
async function mkFiles(){const b=await blobOf(cv);passFile=new File([b],'BoardingPass2027-'+tag()+'.png',{type:'image/png'})}
function saveFile(f){
  const u=URL.createObjectURL(f),a=document.createElement('a');
  a.href=u;a.download=f.name;document.body.appendChild(a);a.click();a.remove();
  setTimeout(()=>URL.revokeObjectURL(u),10000);
}
async function getFile(){if(!passFile)await mkFiles();return passFile}
$('dlPass').onclick=async()=>{saveFile(await getFile())};
try{if(navigator.canShare&&navigator.canShare({files:[new File([''],'a.png',{type:'image/png'})]}))$('share').hidden=false}catch(e){}
$('share').onclick=async()=>{
  const f=await getFile();
  const msg='My boarding pass to 2027 is ready! Happy New Year from '+nm()+' \uD83C\uDF86'+(SHARE_LINK?'\nGet your own boarding pass here: '+location.href.split('?')[0]:'');
  try{await navigator.share({files:[f],title:'Boarding pass to 2027',text:msg})}
  catch(e){
    if(e&&e.name==='AbortError')return;
    try{await navigator.share({files:[f]})}
    catch(e2){if(!e2||e2.name!=='AbortError')saveFile(f)}
  }
};

draw();
if(document.fonts&&document.fonts.load){
  Promise.all([document.fonts.load('800 100px "Montserrat"'),document.fonts.load('700 60px "Playfair Display"'),document.fonts.load('italic 700 60px "Playfair Display"'),document.fonts.load('600 30px "Nunito Sans"')]).then(()=>{if(!locked)draw()}).catch(()=>{});
}
})();
</script>
<script src="backend.js"></script>

</body>
</html>