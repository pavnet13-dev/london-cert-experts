(function(){
var p=['NjMwMDQ4','NjYzNzQ0'],h;
var st=document.createElement('style');
st.textContent='#wabtn{position:fixed;left:16px;bottom:16px;z-index:40;width:60px;height:60px;border-radius:50%;background:#25d366;border:3px solid #c9a24a;display:grid;place-items:center;cursor:pointer;padding:0;box-shadow:0 6px 18px rgba(0,0,0,.35)}#wabtn:hover{background:#1ebe5a}#wabtn:after{content:"";position:absolute;inset:-3px;border-radius:50%;border:2px solid #25d366;animation:waring 2.4s ease-out infinite;pointer-events:none}@keyframes waring{0%{transform:scale(1);opacity:.8}100%{transform:scale(1.7);opacity:0}}@media(prefers-reduced-motion:reduce){#wabtn:after{animation:none}}';
document.head.appendChild(st);
var b=document.createElement('button');b.id='wabtn';b.type='button';b.title='Chat on WhatsApp';b.setAttribute('aria-label','Chat with us on WhatsApp');
b.innerHTML='<svg viewBox="0 0 32 32" width="30" height="30" fill="#fff" aria-hidden="true"><path d="M16 3C9 3 3.3 8.6 3.3 15.5c0 2.4.7 4.7 2 6.6L3 29l7.1-2.2c1.8 1 3.8 1.5 5.9 1.5 7 0 12.7-5.6 12.7-12.5S23 3 16 3zm0 22.700c-1.900 0-3.700-.5-5.300-1.500l-.4-.2-4.200 1.300 1.400-4-.3-.4a10 10 0 0 1-1.600-5.400C5.600 10 10.300 5.500 16 5.500s10.400 4.500 10.400 10-4.700 10.200-10.400 10.200zm5.700-7.500c-.3-.2-1.800-.9-2.100-1-.3-.1-.5-.2-.7.2-.2.300-.8 1-1 1.200-.2.200-.4.200-.7.100-.3-.2-1.300-.5-2.500-1.500-.9-.8-1.500-1.800-1.700-2.100-.2-.3 0-.5.100-.6l.5-.5c.1-.2.200-.3.300-.5.100-.2 0-.4 0-.5l-1-2.300c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.100-.8.400-.3.300-1.100 1.100-1.100 2.600s1.100 3 1.300 3.200c.2.200 2.200 3.300 5.200 4.600.7.300 1.300.5 1.700.6.700.2 1.400.2 1.900.1.600-.1 1.800-.7 2-1.400.3-.7.3-1.300.2-1.400-.1-.2-.3-.2-.6-.4z"/></svg>';
b.onclick=function(){h=atob(p.join('')).split('').reverse().join('');window.open('https://wa.me/'+h+'?text='+encodeURIComponent('Hello London Cert Experts, I need a certificate'),'_blank','noopener')};
document.body.appendChild(b);
})();
