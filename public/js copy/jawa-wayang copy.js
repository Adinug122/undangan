// Wayang pengantin 3D prosedural (dari versi sebelumnya), dipakai di bagian "Pawiyatan Kasih".
export function makeWayang(THREE, container) {
    const gold = 0xd7b56f, wine = 0x5b1c27, cream = 0xf1dfb8;
    if (!container) return null;
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(33, 1, 0.1, 100);
    camera.position.set(0, 1.25, 9.8);
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.setSize(container.clientWidth || 500, container.clientHeight || 250);
    container.appendChild(renderer.domElement);
    scene.add(new THREE.AmbientLight(0xffffff, 2.0));
    const key = new THREE.DirectionalLight(0xffd99b, 3.2); key.position.set(-3, 5, 7); scene.add(key);
    const rim = new THREE.PointLight(0xc78a42, 22, 15); rim.position.set(4, 2, -2); scene.add(rim);

    const goldMat = new THREE.MeshStandardMaterial({color:gold, metalness:.78, roughness:.26});
    const lightMat = new THREE.MeshStandardMaterial({color:cream, metalness:.38, roughness:.35});
    const redMat = new THREE.MeshStandardMaterial({color:wine, metalness:.35, roughness:.4});
    const darkMat = new THREE.MeshStandardMaterial({color:0x26151a, metalness:.5, roughness:.4});
    const figures = [];

    function sphere(parent, x,y,z, sx,sy,sz, mat) {
        const m = new THREE.Mesh(new THREE.SphereGeometry(1,24,16),mat);
        m.position.set(x,y,z); m.scale.set(sx,sy,sz); parent.add(m); return m;
    }
    function cylinder(parent, a,b,r1,r2,mat) {
        const v1=new THREE.Vector3(...a), v2=new THREE.Vector3(...b), d=v2.clone().sub(v1);
        const m=new THREE.Mesh(new THREE.CylinderGeometry(r2,r1,d.length(),16),mat);
        m.position.copy(v1.add(v2).multiplyScalar(.5)); m.quaternion.setFromUnitVectors(new THREE.Vector3(0,1,0),d.normalize()); parent.add(m); return m;
    }
    function ornament(parent,x,y,z,s=1) {
        const g=new THREE.Group();g.position.set(x,y,z);g.scale.setScalar(s);parent.add(g);
        sphere(g,0,0,0,.13,.2,.07,goldMat);
        for(let i=0;i<5;i++){const a=i*Math.PI*2/5; sphere(g,Math.cos(a)*.19,Math.sin(a)*.22,0,.075,.12,.05,lightMat);}
        return g;
    }
    function createFigure(x, female=false) {
        const root=new THREE.Group();root.position.x=x;scene.add(root);
        // Torso and traditional layered costume
        sphere(root,0,.05,0,.43,.65,.23,redMat);
        const chest=sphere(root,0,.49,.02,.34,.36,.24,lightMat);
        sphere(root,0,.03,.02,.48,.22,.27,goldMat);
        // Batik-like gold bands and chest ornament
        for(let i=0;i<3;i++) {
            const band=new THREE.Mesh(new THREE.TorusGeometry(.38-i*.035,.025,8,48),goldMat);
            band.position.set(0,.22-i*.13,.17);root.add(band);
        }
        ornament(root,0,.47,.27,.8);
        // Head and stylized Javanese crown
        sphere(root,0,1.02,0,.27,.32,.23,lightMat);
        sphere(root,0,1.34,0,.12,.32,.11,goldMat);
        for(let i=0;i<5;i++) {
            const px=(i-2)*.105;
            cylinder(root,[px,1.27,0],[px*.72,1.63-Math.abs(i-2)*.09,0],.035,.008,goldMat);
            sphere(root,px*.72,1.63-Math.abs(i-2)*.09,0,.045,.055,.04,lightMat);
        }
        // Side crown ornaments
        ornament(root,-.29,1.08,0,.65); ornament(root,.29,1.08,0,.65);
        // Arms with pivot groups so the puppet really moves in 3D
        const arms=[];
        [-1,1].forEach((side,idx)=>{
            const pivot=new THREE.Group();pivot.position.set(side*.34,.55,0);root.add(pivot);
            cylinder(pivot,[0,0,0],[side*.38,-.32,.03],.095,.075,lightMat);
            sphere(pivot,side*.38,-.32,.03,.09,.09,.09,goldMat);
            cylinder(pivot,[side*.38,-.32,.03],[side*.52,-.65,.05],.075,.055,redMat);
            sphere(pivot,side*.52,-.65,.05,.08,.1,.07,goldMat);
            ornament(pivot,side*.48,-.18,.08,.35);
            arms.push(pivot);
        });
        // Broad decorative shoulder wings
        for(let side of [-1,1]){
            const wing=new THREE.Group();wing.position.set(side*.35,.55,-.02);root.add(wing);
            const w=sphere(wing,side*.25,.12,0,.28,.13,.08,goldMat);w.rotation.z=side*.35;
            for(let j=0;j<3;j++) sphere(wing,side*(.22+j*.09),.23+j*.055,.01,.045,.13,.035,lightMat);
        }
        // Lower garment and pointed front ornament
        const skirt=new THREE.Mesh(new THREE.ConeGeometry(.48,.85,8),redMat);skirt.position.y=-.66;root.add(skirt);
        const front=new THREE.Mesh(new THREE.ConeGeometry(.25,.95,6),goldMat);front.position.set(0,-.58,.22);front.rotation.x=.12;root.add(front);
        for(let i=0;i<7;i++) ornament(root,(i-3)*.105,-.45-Math.abs(i-3)*.035,.25,.24);
        // Female figure gets an elegant long shawl/crown accent
        if(female){
            const veil=sphere(root,0,.82,-.17,.34,.53,.07,goldMat);veil.rotation.z=.08;
            const pendant= new THREE.Mesh(new THREE.TorusGeometry(.18,.035,8,32),lightMat);pendant.position.set(0,.83,.24);root.add(pendant);
        }
        root.scale.setScalar(female?1.03:1);
        figures.push({root,arms,female,phase:Math.random()*Math.PI*2});
    }
    createFigure(-.85,false); createFigure(.85,true);

    // Floating gold dust / flower petals
    const particles=[];
    for(let i=0;i<36;i++){
        const p=new THREE.Mesh(new THREE.SphereGeometry(.018+Math.random()*.025,8,8),new THREE.MeshBasicMaterial({color:i%2?gold:cream,transparent:true,opacity:.65}));
        p.position.set((Math.random()-.5)*6,(Math.random()-.5)*3.5,(Math.random()-.5)*1.5);
        scene.add(p);particles.push({mesh:p,phase:Math.random()*6.28,speed:.35+Math.random()*.5});
    }
    const clock=new THREE.Clock();
    let raf=0, onScreen=true;
    const io=new IntersectionObserver(es=>{onScreen=es[0].isIntersecting;if(onScreen&&!raf)animate();});io.observe(container);
    function resize(){
        const w=container.clientWidth||500,h=container.clientHeight||250;
        camera.aspect=w/h;camera.updateProjectionMatrix();renderer.setSize(w,h);
    }
    const observer=new ResizeObserver(resize);observer.observe(container);
    function animate(){
        raf=0;
        if(!onScreen||document.hidden){return;}
        raf=requestAnimationFrame(animate);
        const t=clock.getElapsedTime();
        figures.forEach((f,i)=>{
            f.root.position.y=Math.sin(t*1.05+f.phase)*.055;
            f.root.rotation.y=Math.sin(t*.55+f.phase)*.12;
            f.arms[0].rotation.z=Math.sin(t*1.25+f.phase)*.13-.12;
            f.arms[1].rotation.z=-Math.sin(t*1.1+f.phase)*.15+.12;
            f.arms[0].rotation.x=Math.sin(t*.7)*.08;
            f.arms[1].rotation.x=-Math.sin(t*.7)*.08;
        });
        particles.forEach(p=>{p.mesh.position.y+=Math.sin(t*p.speed+p.phase)*.0008;p.mesh.position.x+=Math.cos(t*.25+p.phase)*.0007;});
        renderer.render(scene,camera);
    }
    animate();
    document.addEventListener('visibilitychange',()=>{if(!document.hidden&&onScreen&&!raf)animate();});
    return {dispose(){cancelAnimationFrame(raf);observer.disconnect();io.disconnect();renderer.dispose();}};
}
