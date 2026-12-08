import * as THREE from 'three';

const $ = (id) => document.getElementById(id);
const stage = $('wayang-stage');

let renderer, scene, camera, clock;
let animationFrame;
let puppets = [];
let musicPlaying = false;

// ---------- MATERIALS & GEOMETRY HELPERS ----------
const mat = (color, metalness = 0.35, roughness = 0.48) =>
    new THREE.MeshStandardMaterial({ color, metalness, roughness });

const gold = mat(0xe0b85e, 0.82, 0.25);
const paleGold = mat(0xffdf91, 0.72, 0.22);
const darkGold = mat(0x80501e, 0.75, 0.34);
const black = mat(0x21100a, 0.25, 0.45);
const red = mat(0x9e2920, 0.3, 0.4);
const ivory = mat(0xf0d9a6, 0.25, 0.42);

function addMesh(parent, geometry, material, position = [0,0,0], rotation = [0,0,0]) {
    const mesh = new THREE.Mesh(geometry, material);
    mesh.position.set(...position);
    mesh.rotation.set(...rotation);
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    parent.add(mesh);
    return mesh;
}

function cylinderBetween(parent, a, b, radius, material, radiusTop = radius) {
    const start = new THREE.Vector3(...a);
    const end = new THREE.Vector3(...b);
    const direction = new THREE.Vector3().subVectors(end, start);
    const mesh = new THREE.Mesh(
        new THREE.CylinderGeometry(radiusTop, radius, direction.length(), 12),
        material
    );
    mesh.position.copy(start).add(end).multiplyScalar(0.5);
    mesh.quaternion.setFromUnitVectors(new THREE.Vector3(0,1,0), direction.normalize());
    mesh.castShadow = true;
    parent.add(mesh);
    return mesh;
}

function joint(parent, radius = 0.105) {
    const pivot = new THREE.Group();
    parent.add(pivot);
    addMesh(pivot, new THREE.SphereGeometry(radius, 16, 12), paleGold);
    return pivot;
}

function extrudedShape(parent, points, depth, material, position = [0,0,0]) {
    const shape = new THREE.Shape();
    shape.moveTo(points[0][0], points[0][1]);
    points.slice(1).forEach(([x,y]) => shape.lineTo(x,y));
    shape.closePath();
    const geometry = new THREE.ExtrudeGeometry(shape, {
        depth, bevelEnabled: true, bevelSegments: 2,
        steps: 1, bevelSize: 0.035, bevelThickness: 0.035
    });
    geometry.center();
    return addMesh(parent, geometry, material, position);
}

// ---------- ORNAMENTAL WAYANG PUPPET ----------
function createPuppet(x, facing, palette, scale = 1) {
    const root = new THREE.Group();
    root.position.set(x, -1.15, 0.2);
    root.scale.setScalar(scale);
    scene.add(root);

    const body = new THREE.Group();
    root.add(body);

    // Main torso: tapered traditional puppet silhouette, with real depth.
    extrudedShape(body, [
        [-0.42,0.62],[-0.53,0.2],[-0.40,-0.45],[0.40,-0.45],
        [0.53,0.2],[0.42,0.62],[0.22,0.78],[-0.22,0.78]
    ], 0.22, palette.body, [0,0.05,0]);

    // Chest medallion and layered chest ornaments.
    addMesh(body, new THREE.SphereGeometry(0.23, 24, 16), gold, [0,0.32,0.16]);
    addMesh(body, new THREE.TorusGeometry(0.19,0.035,8,32), paleGold, [0,0.32,0.22]);
    for (let i=0;i<5;i++) {
        addMesh(body, new THREE.SphereGeometry(0.035,10,8), paleGold,
            [-0.23+i*0.115,0.08,0.18]);
    }

    // Waist belt and layered lower costume.
    addMesh(body, new THREE.BoxGeometry(0.86,0.13,0.28), gold, [0,-0.43,0]);
    extrudedShape(body, [
        [-0.36,-0.45],[-0.55,-1.12],[-0.30,-1.28],[0,-1.05],
        [0.30,-1.28],[0.55,-1.12],[0.36,-0.45]
    ], 0.2, palette.sarong, [0,-0.02,0]);
    for (let i=0;i<5;i++) {
        cylinderBetween(body, [-0.36+i*0.18,-0.55,0.13],
            [-0.27+i*0.135,-1.08,0.13], 0.012, paleGold);
    }

    // Head and neck pivot.
    const neck = new THREE.Group();
    neck.position.set(0,0.82,0);
    body.add(neck);
    cylinderBetween(neck,[0,-0.05,0],[0,0.12,0],0.11,gold);
    addMesh(neck, new THREE.SphereGeometry(0.29,24,20), palette.skin, [0,0.38,0]);
    // Stylized nose, brow and eyes on front side.
    addMesh(neck, new THREE.ConeGeometry(0.095,0.25,8), palette.skin,
        [facing*0.23,0.38,0.06],[0,0,Math.PI/2]);
    for (const eyeX of [-0.105,0.105]) {
        addMesh(neck, new THREE.SphereGeometry(0.035,12,10), black,[eyeX,0.43,0.245]);
        addMesh(neck, new THREE.SphereGeometry(0.012,8,8), paleGold,[eyeX+0.01,0.44,0.27]);
    }
    addMesh(neck, new THREE.TorusGeometry(0.16,0.025,8,24,Math.PI), black,
        [0,0.26,0.24],[0,0,Math.PI]);

    // Crown: stacked tiers, finial and side ornaments.
    addMesh(neck, new THREE.CylinderGeometry(0.19,0.27,0.12,8), gold,[0,0.68,0]);
    addMesh(neck, new THREE.ConeGeometry(0.25,0.55,8), palette.crown,[0,1.0,0]);
    addMesh(neck, new THREE.TorusGeometry(0.20,0.035,8,24), paleGold,[0,0.83,0]);
    addMesh(neck, new THREE.SphereGeometry(0.075,16,12), paleGold,[0,1.30,0]);
    for (let i=0;i<3;i++) {
        const feather = addMesh(neck,new THREE.ConeGeometry(0.045,0.38,7),gold,
            [(i-1)*0.13,1.35,0],[0,0,(i-1)*-0.22]);
    }
    // Ear ornaments.
    for (const side of [-1,1]) {
        addMesh(neck,new THREE.TorusGeometry(0.09,0.025,8,20),paleGold,
            [side*0.30,0.30,0.02]);
        addMesh(neck,new THREE.SphereGeometry(0.06,12,10),gold,
            [side*0.30,0.18,0.02]);
    }

    // Arms with shoulder, elbow, wrist pivots; mirrored for opposite sides.
    const arms = [];
    for (const side of [-1,1]) {
        const shoulder = joint(body,0.12);
        shoulder.position.set(side*0.43,0.48,0.02);

        const upperEnd = [side*0.48,-0.16,0];
        cylinderBetween(shoulder,[0,0,0],upperEnd,0.105,palette.sleeve,0.14);

        const elbow = joint(shoulder,0.09);
        elbow.position.set(...upperEnd);

        const foreEnd = [side*0.43,-0.12,0];
        cylinderBetween(elbow,[0,0,0],foreEnd,0.075,gold,0.105);

        const wrist = joint(elbow,0.065);
        wrist.position.set(...foreEnd);
        cylinderBetween(wrist,[0,0,0],[side*0.13,-0.10,0],0.055,palette.skin,0.07);

        // Palm and five stylized fingers.
        const palm = addMesh(wrist,new THREE.SphereGeometry(0.105,14,12),
            palette.skin,[side*0.16,-0.12,0]);
        for (let f=0;f<4;f++) {
            const offset = (f-1.5)*0.045;
            cylinderBetween(wrist,[side*0.19,-0.16,0],
                [side*(0.22+Math.abs(offset)*0.2),-0.29+Math.abs(offset)*0.35,0],
                0.018,palette.skin);
        }
        arms.push({side,shoulder,elbow,wrist});
    }

    // Legs and pointed traditional shoes.
    const legs = [];
    for (const side of [-1,1]) {
        const hip = new THREE.Group();
        hip.position.set(side*0.20,-0.95,0);
        body.add(hip);
        cylinderBetween(hip,[0,0,0],[side*0.05,-0.42,0],0.09,black);
        addMesh(hip,new THREE.SphereGeometry(0.10,12,10),gold,[side*0.05,-0.43,0]);
        extrudedShape(hip,[
            [side*0.05,-0.42],[side*0.02,-0.58],
            [side*0.33,-0.61],[side*0.48,-0.55],
            [side*0.20,-0.49]
        ],0.13,palette.shoe,[0,0,0.03]);
        legs.push(hip);
    }

    // Shoulder cape / back silhouette.
    extrudedShape(body,[
        [-0.48,0.58],[-0.78,0.22],[-0.68,-0.28],
        [-0.42,-0.08],[-0.30,0.42]
    ],0.10,gold,[-0.04,0,-0.14]);
    extrudedShape(body,[
        [0.48,0.58],[0.78,0.22],[0.68,-0.28],
        [0.42,-0.08],[0.30,0.42]
    ],0.10,gold,[0.04,0,-0.14]);

    // Front-facing ornament dots.
    for(let i=0;i<7;i++){
        addMesh(body,new THREE.SphereGeometry(0.025,8,8),paleGold,
            [(i-3)*0.105,-0.75,0.16]);
    }

    // Orientation and small puppet support ornament.
    root.rotation.y = facing < 0 ? Math.PI : 0;
    return {root,body,neck,arms,legs,facing,phase:x<0?0:Math.PI};
}

// ---------- 3D KERATON SET ----------
function createPalace() {
    const architecture = new THREE.Group();
    scene.add(architecture);

    const stone = mat(0x38271a,0.35,0.72);
    const wood = mat(0x4a2512,0.35,0.48);
    const roofMat = mat(0x21100a,0.55,0.4);
    const wall = mat(0x5b3a20,0.25,0.7);

    // Platform and broad ceremonial stairs.
    addMesh(architecture,new THREE.BoxGeometry(15,0.35,7),stone,[0,-1.65,-1.1]);
    for(let i=0;i<5;i++){
        addMesh(architecture,new THREE.BoxGeometry(6.5,0.12,0.48),darkGold,
            [0,-1.86+i*0.12,2.25+i*0.42]);
    }
    // Pendopo columns.
    for(const x of [-5.3,-2.7,2.7,5.3]){
        for(const z of [-2.7,0.1]){
            addMesh(architecture,new THREE.CylinderGeometry(0.16,0.22,3.6,12),
                wood,[x,0.1,z]);
            addMesh(architecture,new THREE.CylinderGeometry(0.29,0.29,0.13,12),
                gold,[x,1.88,z]);
            addMesh(architecture,new THREE.CylinderGeometry(0.25,0.25,0.12,12),
                gold,[x,-1.65,z]);
            addMesh(architecture,new THREE.TorusGeometry(0.19,0.035,8,20),
                paleGold,[x,1.5,z]);
        }
    }
    // Roof tiers and beams.
    for(let level=0;level<3;level++){
        const w=7.5-level*1.15;
        const roof = addMesh(architecture,new THREE.ConeGeometry(w*0.78,0.9,4),
            roofMat,[0,2.0+level*0.55,-1.2]);
        roof.rotation.y=Math.PI/4;
        addMesh(architecture,new THREE.BoxGeometry(w,0.12,4.5-level*0.65),
            gold,[0,1.55+level*0.55,-1.2]);
    }
    addMesh(architecture,new THREE.ConeGeometry(0.24,0.8,8),gold,[0,4.15,-1.2]);
    // Rear wall panels and carved-looking relief strips.
    addMesh(architecture,new THREE.BoxGeometry(12,2.6,0.35),wall,[0,0,-4.1]);
    for(let x=-5.5;x<=5.5;x+=0.55){
        addMesh(architecture,new THREE.BoxGeometry(0.035,2.2,0.06),gold,[x,0,-3.89]);
    }
    // Decorative central gate: two pillars and lintel.
    for(const x of [-1.8,1.8]){
        addMesh(architecture,new THREE.BoxGeometry(0.38,3.2,0.5),darkGold,[x,0.0,-3.5]);
        addMesh(architecture,new THREE.BoxGeometry(0.65,0.22,0.75),gold,[x,1.65,-3.5]);
        addMesh(architecture,new THREE.ConeGeometry(0.34,0.55,4),wood,[x,2.02,-3.5]);
    }
    addMesh(architecture,new THREE.BoxGeometry(4.1,0.25,0.6),gold,[0,1.72,-3.5]);
    // Lanterns.
    for(const x of [-4.1,4.1]){
        const lantern = new THREE.Group();
        lantern.position.set(x,0.45,0.3);
        architecture.add(lantern);
        addMesh(lantern,new THREE.CylinderGeometry(0.10,0.13,0.42,8),gold);
        addMesh(lantern,new THREE.ConeGeometry(0.18,0.2,8),gold,[0,0.30,0]);
        addMesh(lantern,new THREE.SphereGeometry(0.10,12,10),
            new THREE.MeshBasicMaterial({color:0xffc56a}),[0,-0.03,0]);
        const light=new THREE.PointLight(0xffb95c,18,5);
        light.position.set(0,-0.03,0);lantern.add(light);
    }
    // Floor medallion ring.
    addMesh(architecture,new THREE.TorusGeometry(2.3,0.035,10,100),
        paleGold,[0,-1.43,0],[Math.PI/2,0,0]);
    addMesh(architecture,new THREE.TorusGeometry(2.55,0.018,8,100),
        darkGold,[0,-1.42,0],[Math.PI/2,0,0]);
}

// ---------- SCENE ----------
function initScene() {
    if (!stage) return;
    scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x170d07,0.035);

    camera = new THREE.PerspectiveCamera(38,1,0.1,100);
    camera.position.set(0,2.15,11.8);
    camera.lookAt(0,0.25,-0.6);

    renderer = new THREE.WebGLRenderer({antialias:true,alpha:true});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio,2));
    renderer.shadowMap.enabled=true;
    renderer.shadowMap.type=THREE.PCFSoftShadowMap;
    renderer.outputColorSpace=THREE.SRGBColorSpace;
    renderer.toneMapping=THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure=1.25;
    stage.appendChild(renderer.domElement);

    scene.add(new THREE.HemisphereLight(0xffdfad,0x241006,2.0));
    const key=new THREE.DirectionalLight(0xffd18a,3.2);
    key.position.set(-4,8,6);key.castShadow=true;
    key.shadow.mapSize.set(2048,2048);scene.add(key);
    const fill=new THREE.PointLight(0xffa83e,75,22);
    fill.position.set(4,3,4);scene.add(fill);
    const rim=new THREE.PointLight(0x9b4e20,55,18);
    rim.position.set(-5,2,-3);scene.add(rim);

    createPalace();

    const malePalette={
        body:mat(0x35170f,0.45,0.4),sarong:mat(0x8f261c,0.4,0.42),
        sleeve:mat(0xb47a31,0.55,0.35),skin:mat(0xb87943,0.2,0.5),
        crown:mat(0x9b5c1d,0.75,0.28),shoe:black
    };
    const femalePalette={
        body:mat(0x47121c,0.45,0.38),sarong:mat(0x7c1d35,0.45,0.38),
        sleeve:mat(0xc18b42,0.55,0.32),skin:mat(0xd39a69,0.2,0.48),
        crown:mat(0xd0a044,0.8,0.24),shoe:black
    };

    puppets=[
        createPuppet(-1.35,1,malePalette,0.92),
        createPuppet(1.35,-1,femalePalette,0.92)
    ];

    // Ambient floating gold dust.
    const count=450, positions=new Float32Array(count*3);
    for(let i=0;i<count;i++){
        positions[i*3]=(Math.random()-0.5)*13;
        positions[i*3+1]=Math.random()*7-2;
        positions[i*3+2]=(Math.random()-0.5)*7-2;
    }
    const dustGeo=new THREE.BufferGeometry();
    dustGeo.setAttribute('position',new THREE.BufferAttribute(positions,3));
    const dust=new THREE.Points(dustGeo,new THREE.PointsMaterial({
        color:0xffd58a,size:0.035,transparent:true,opacity:0.78
    }));
    scene.add(dust);

    clock=new THREE.Clock();
    resize();
    window.addEventListener('resize',resize);
    animate(dust);
    stage.querySelector('.stage-loading')?.remove();
}

function animate(dust) {
    animationFrame=requestAnimationFrame(()=>animate(dust));
    const t=clock.getElapsedTime();

    puppets.forEach((p,index)=>{
        const phase=t*1.65+p.phase;
        // Gentle breathing and ceremonial body sway.
        p.body.position.y=Math.sin(phase*0.7)*0.045;
        p.body.rotation.z=Math.sin(phase*0.55)*0.035;

        // Head nod and subtle turn toward their partner.
        p.neck.rotation.z=Math.sin(phase*0.8+0.5)*0.075;
        p.neck.rotation.y=Math.sin(t*0.65+index)*0.13;

        // Full arm choreography: shoulder, elbow, wrist all animated.
        p.arms.forEach((arm,armIndex)=>{
            const side=arm.side;
            const wave=Math.sin(phase+armIndex*1.5);
            arm.shoulder.rotation.z=side*(0.35+0.42*Math.sin(phase*1.1+armIndex));
            arm.shoulder.rotation.x=0.18*Math.cos(phase+armIndex);
            arm.elbow.rotation.z=side*(0.30+0.42*Math.sin(phase*1.4+armIndex+1));
            arm.wrist.rotation.z=side*0.25*Math.sin(phase*2+armIndex);
        });

        // Small alternating leg/hip movement.
        p.legs.forEach((leg,i)=>{
            leg.rotation.z=Math.sin(phase+i*Math.PI)*0.035;
        });

        // Couple turns slightly inward and performs a synchronized bow.
        const bow=Math.max(0,Math.sin(t*0.48-0.9))*0.07;
        p.root.rotation.z=(index===0?-1:1)*bow;
    });

    dust.rotation.y=t*0.018;
    dust.position.y=Math.sin(t*0.25)*0.12;
    renderer.render(scene,camera);
}

function resize(){
    if(!renderer||!stage)return;
    const width=stage.clientWidth||window.innerWidth;
    const height=stage.clientHeight||window.innerHeight;
    camera.aspect=width/height;
    camera.updateProjectionMatrix();
    renderer.setSize(width,height,false);
}

// ---------- OPENING / MUSIC ----------
$('openInvitation')?.addEventListener('click',()=>{
    $('opening').classList.add('closed');
    $('invitation').classList.remove('is-hidden');
    const audio=$('bgMusic');
    audio?.play().then(()=>{musicPlaying=true;}).catch(()=>{});
    initScene();
});
$('musicToggle')?.addEventListener('click',()=>{
    const audio=$('bgMusic');
    if(!audio)return;
    if(musicPlaying){audio.pause();musicPlaying=false;}
    else{audio.play().then(()=>musicPlaying=true).catch(()=>{});}
});

// ---------- COUNTDOWN ----------
const WEDDING_DATE=new Date('2026-12-20T08:00:00+07:00').getTime();
function updateCountdown(){
    const distance=WEDDING_DATE-Date.now();
    if(distance<=0){
        $('countdown').innerHTML='<p>Hari bahagia telah tiba ✨</p>';
        clearInterval(countdownTimer);return;
    }
    $('days').textContent=Math.floor(distance/86400000);
    $('hours').textContent=Math.floor(distance/3600000)%24;
    $('minutes').textContent=Math.floor(distance/60000)%60;
    $('seconds').textContent=Math.floor(distance/1000)%60;
}
updateCountdown();
const countdownTimer=setInterval(updateCountdown,1000);

// ---------- RSVP TO LARAVEL ----------
$('rsvpForm')?.addEventListener('submit',async(event)=>{
    event.preventDefault();
    const form=event.currentTarget;
    const status=$('rsvpStatus');
    const button=form.querySelector('button[type="submit"]');
    button.disabled=true;button.textContent='Mengirim...';status.textContent='';
    try{
        const response=await fetch('/rsvp',{
            method:'POST',
            headers:{
                'Accept':'application/json',
                'Content-Type':'application/json',
                'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
            },
            body:JSON.stringify(Object.fromEntries(new FormData(form).entries()))
        });
        const data=await response.json();
        if(!response.ok)throw new Error(data.message||'Periksa kembali data yang diisi.');
        status.textContent=data.message;form.reset();
    }catch(error){status.textContent=error.message||'Gagal mengirim konfirmasi.';}
    finally{button.disabled=false;button.textContent='Kirim Konfirmasi';}
});
