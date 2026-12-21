document.addEventListener('DOMContentLoaded',()=>{
 const c=document.getElementById('salesChart'); if(!c) return;
 const data=window.salesData&&window.salesData.length?window.salesData:[{m:'No orders yet',t:0}];
 const ctx=c.getContext('2d'); const W=c.width=c.offsetWidth*2,H=c.height=440; ctx.scale(1,1);
 const max=Math.max(...data.map(d=>+d.t),1),bw=W/(data.length*1.8);
 data.forEach((d,i)=>{const h=(+d.t/max)*(H-110),x=50+i*bw*1.8,y=H-60-h;
  ctx.fillStyle='#FF2D20';ctx.beginPath();ctx.roundRect(x,y,bw,h,14);ctx.fill();
  ctx.fillStyle='#171923';ctx.font='bold 24px system-ui';ctx.textAlign='center';
  ctx.fillText('₹'+Number(d.t).toLocaleString('en-IN'),x+bw/2,y-14);
  ctx.fillStyle='#8B91A1';ctx.font='22px system-ui';ctx.fillText(d.m,x+bw/2,H-22);});
});
