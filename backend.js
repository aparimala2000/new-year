(()=>{
const $=id=>document.getElementById(id);
let VID='';
try{VID=localStorage.getItem('gcbVid')||''}catch(e){}
if(!VID){VID=Date.now().toString(36)+Math.random().toString(36).slice(2,10);try{localStorage.setItem('gcbVid',VID)}catch(e){}}

function send(action,extra){
  const d=new FormData();
  d.append('action',action);d.append('visitor',VID);
  for(const k in extra||{})d.append(k,extra[k]);
  fetch('api.php',{method:'POST',body:d,keepalive:!extra}).catch(()=>{});
}
const jpg=(canvas,file)=>new Promise(ok=>canvas.toBlob(b=>ok(b&&new File([b],file,{type:'image/jpeg'})),'image/jpeg',.85));

const note=document.createElement('p');
note.className='tip';
note.textContent='When you press Done, your name, photo and pass are saved by GCB.';
$('done').before(note);

send('visit');
$('start').addEventListener('click',()=>send('start'));
$('dlPass').addEventListener('click',()=>send('download'));
$('share').addEventListener('click',()=>send('share'));
$('done').addEventListener('click',async()=>{
  const name=$('name').value.trim(),cv=$('cv');
  note.hidden=true;
  send('done');
  // only the photo box (inside the gold border)
  const crop=document.createElement('canvas');
  crop.width=380;crop.height=410;
  crop.getContext('2d').drawImage(cv,135,695,380,410,0,0,380,410);
  const [photo,user]=await Promise.all([jpg(cv,'pass.jpg'),jpg(crop,'user.jpg')]);
  if(photo&&user)send('save',{name,photo,user});
});
})();
