document.addEventListener('DOMContentLoaded', function(){
    const img = document.getElementById('cuerpo-img');
    const canvas = document.getElementById('cuerpo-canvas');
    const toggle = document.getElementById('toggle-outline');

    function resizeCanvas(){
        // Ajustar el lienzo al tamaño de la imagen mostrada
        canvas.width = img.clientWidth;
        canvas.height = img.clientHeight;
        canvas.style.width = img.clientWidth + 'px';
        canvas.style.height = img.clientHeight + 'px';
        canvas.style.left = img.offsetLeft + 'px';
        canvas.style.top = img.offsetTop + 'px';
        draw();
    }

    function draw(){
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0,0,canvas.width,canvas.height);
        if(!toggle.checked) return;
        const map = document.querySelector('map[name="cuerpo"]');
        if(!map) return;
        const areas = map.querySelectorAll('area');
        ctx.lineWidth = 2;
        areas.forEach(area=>{
            const coords = area.coords.split(',').map(Number);
            const shape = (area.shape || 'poly').toLowerCase();
            ctx.beginPath();
            if(shape === 'poly'){
                for(let i=0;i<coords.length;i+=2){
                    const x = coords[i] * (img.clientWidth / img.naturalWidth);
                    const y = coords[i+1] * (img.clientHeight / img.naturalHeight);
                    if(i===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
                }
                ctx.closePath();
            } else if(shape==='rect'){
                const x1=coords[0], y1=coords[1], x2=coords[2], y2=coords[3];
                const x = x1 * (img.clientWidth / img.naturalWidth);
                const y = y1 * (img.clientHeight / img.naturalHeight);
                const w = (x2-x1) * (img.clientWidth / img.naturalWidth);
                const h = (y2-y1) * (img.clientHeight / img.naturalHeight);
                ctx.rect(x,y,w,h);
            } else if(shape==='circle'){
                const cx = coords[0] * (img.clientWidth / img.naturalWidth);
                const cy = coords[1] * (img.clientHeight / img.naturalHeight);
                const r = coords[2] * (img.clientWidth / img.naturalWidth);
                ctx.arc(cx,cy,r,0,Math.PI*2);
            }
            ctx.strokeStyle = 'rgba(255,0,0,0.9)';
            ctx.fillStyle = 'rgba(255,0,0,0.08)';
            ctx.stroke();
            ctx.fill();

            const title = area.getAttribute('title') || area.alt || '';
            if(title){
                // Calcular el centroide para la colocación básica de etiquetas
                let cx=0, cy=0, count=0;
                for(let i=0;i<coords.length;i+=2){ cx += coords[i]; cy += coords[i+1]; count++; }
                if(count){ cx = (cx/count) * (img.clientWidth / img.naturalWidth); cy = (cy/count) * (img.clientHeight / img.naturalHeight); }
                ctx.font = '12px sans-serif';
                ctx.fillStyle = 'rgba(0,0,0,0.7)';
                ctx.fillText(title, cx+4, cy-4);
            }
        });
    }

    // Dibujar cuando la imagen se cargue y al redimensionar
    if(img.complete){ resizeCanvas(); } else { img.onload = resizeCanvas; }
    window.addEventListener('resize', resizeCanvas);
    toggle.addEventListener('change', draw);
});