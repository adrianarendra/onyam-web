<div class="onyam-lift border-2 border-espresso bg-cocoa-soft overflow-hidden">
    <!-- Interactive Three.js 3D Stage -->
    <div id="onyam-3d-stage" class="relative w-full h-[250px] sm:h-[300px] bg-[radial-gradient(circle_at_50%_45%,#FFFDF9_0%,#FAF3EE_65%,#F0E0D2_100%)] select-none overflow-hidden">
        <img
            id="onyam-3d-fallback"
            src="{{ asset('images/menu/chicken-katsu-sandwich.jpg') }}"
            alt="Chicken Katsu Sandwich {{ $onyam['nama_usaha'] }}"
            class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 pointer-events-none"
        >
        <canvas id="onyam-3d-canvas" class="relative z-10 w-full h-full block cursor-grab active:cursor-grabbing opacity-0 transition-opacity duration-500" style="touch-action: pan-y;"></canvas>

        <div class="absolute top-3 left-3 z-20 inline-flex items-center gap-1 p-1 rounded-full border border-espresso bg-white/95">
            <button type="button" data-sandwich-variant="katsu" class="sandwich-pill px-2.5 py-0.5 rounded-full bg-espresso text-white text-[11px] font-bold transition-colors whitespace-nowrap">
                Chicken Katsu
            </button>
            <button type="button" data-sandwich-variant="sausage" class="sandwich-pill px-2.5 py-0.5 rounded-full text-espresso hover:bg-cocoa-soft text-[11px] font-bold transition-colors whitespace-nowrap">
                Sausage
            </button>
        </div>
        <div id="onyam-3d-hint" class="hidden absolute bottom-3 right-3 z-20 pointer-events-none inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-cocoa-border bg-white/90 text-[11px] font-medium text-zinc-700">
            <i class="ti ti-rotate-360 text-sm text-cocoa"></i>
            <span>Geser untuk putar</span>
        </div>
    </div>

    <!-- Compact Info Pre-Order Bar (Always Visible) -->
    <div class="border-t-2 border-espresso bg-white p-4 sm:p-5 space-y-3">
        <div class="flex items-center justify-between border-b border-cocoa-border pb-2.5">
            <h2 class="font-display text-base sm:text-lg font-bold text-espresso">Informasi Pre-Order</h2>
            <span class="px-2.5 py-0.5 rounded-full border border-espresso bg-cocoa-soft text-[11px] font-bold text-cocoa">Resmi</span>
        </div>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm">
            <div>
                <dt class="font-bold text-espresso text-xs">Jadwal PO</dt>
                <dd class="text-zinc-700 mt-0.5">{{ implode(' & ', (array) ($onyam['hari_po'] ?? [])) }}</dd>
            </div>
            <div>
                <dt class="font-bold text-espresso text-xs">Batas Pesan / Antar</dt>
                <dd class="text-zinc-700 font-mono mt-0.5">{{ $onyam['batas_jam_antar'] }} WIB</dd>
            </div>
            <div>
                <dt class="font-bold text-espresso text-xs">Titik Ambil Utama</dt>
                <dd class="text-zinc-700 mt-0.5 leading-snug">{{ implode(', ', $titikAmbil) }} (delivery sesuai jadwal)</dd>
            </div>
        </dl>
    </div>
</div>

@push('scripts')
<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
        "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
    }
}
</script>
<script type="module">
    const stage = document.getElementById('onyam-3d-stage');
    const canvas = document.getElementById('onyam-3d-canvas');
    const fallbackImg = document.getElementById('onyam-3d-fallback');
    const hintBadge = document.getElementById('onyam-3d-hint');

    if (stage && canvas) {
        initSandwichScene().catch(() => {
            if (fallbackImg) fallbackImg.style.opacity = '1';
        });
    }

    async function initSandwichScene() {
        const THREE = await import('three');
        const { OrbitControls } = await import('three/addons/controls/OrbitControls.js');

        const width = stage.clientWidth || 480;
        const height = stage.clientHeight || 300;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const renderer = new THREE.WebGLRenderer({
            canvas,
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(width, height, false);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.08;

        const scene = new THREE.Scene();

        const camera = new THREE.PerspectiveCamera(32, width / height, 0.1, 40);
        camera.position.set(2.45, 2.05, 3.95);

        const controls = new OrbitControls(camera, canvas);
        controls.enableDamping = true;
        controls.dampingFactor = 0.06;
        controls.enableZoom = false;
        controls.enablePan = false;
        controls.minPolarAngle = Math.PI * 0.22;
        controls.maxPolarAngle = Math.PI * 0.46;
        controls.autoRotate = !reducedMotion;
        controls.autoRotateSpeed = 1.15;
        controls.target.set(0, 0.42, 0);
        controls.update();

        // Preserve vertical page scrolling on mobile touch screens while horizontal swipe rotates 3D
        canvas.style.touchAction = 'pan-y';

        let idleTimer = null;
        controls.addEventListener('start', () => {
            controls.autoRotate = false;
            if (idleTimer) clearTimeout(idleTimer);
        });
        controls.addEventListener('end', () => {
            if (!reducedMotion) {
                idleTimer = setTimeout(() => {
                    controls.autoRotate = true;
                }, 2600);
            }
        });

        // Studio food lighting: warm sunlight key + Cocoa bounce + rim highlight
        const hemiLight = new THREE.HemisphereLight(0xfffaf3, 0x8c5230, 1.15);
        scene.add(hemiLight);

        const keyLight = new THREE.DirectionalLight(0xfff4e4, 2.25);
        keyLight.position.set(4.2, 6.4, 3.8);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.set(1024, 1024);
        keyLight.shadow.camera.near = 1;
        keyLight.shadow.camera.far = 16;
        const d = 2.6;
        keyLight.shadow.camera.left = -d;
        keyLight.shadow.camera.right = d;
        keyLight.shadow.camera.top = d;
        keyLight.shadow.camera.bottom = -d;
        keyLight.shadow.bias = -0.0005;
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xffe0bd, 1.05);
        rimLight.position.set(-4.0, 2.6, -3.4);
        scene.add(rimLight);

        const fillLight = new THREE.PointLight(0xfff1dc, 0.7, 10);
        fillLight.position.set(-2.2, 1.4, 3.0);
        scene.add(fillLight);

        // Procedural canvas textures for authentic food surfaces
        function makeNoiseTexture({ size = 256, base = [255, 240, 214], speckles = [], repeat = 1 }) {
            const c = document.createElement('canvas');
            c.width = size;
            c.height = size;
            const ctx = c.getContext('2d');
            ctx.fillStyle = `rgb(${base[0]},${base[1]},${base[2]})`;
            ctx.fillRect(0, 0, size, size);

            for (const sp of speckles) {
                ctx.fillStyle = sp.color;
                for (let i = 0; i < sp.count; i++) {
                    const x = Math.random() * size;
                    const y = Math.random() * size;
                    const r = sp.minR + Math.random() * (sp.maxR - sp.minR);
                    ctx.beginPath();
                    ctx.ellipse(x, y, r, r * (0.6 + Math.random() * 0.7), Math.random() * Math.PI, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(repeat, repeat);
            tex.colorSpace = THREE.SRGBColorSpace;
            return tex;
        }

        function makeBumpMap(size = 256, contrast = 32) {
            const c = document.createElement('canvas');
            c.width = size;
            c.height = size;
            const ctx = c.getContext('2d');
            const img = ctx.createImageData(size, size);
            for (let i = 0; i < img.data.length; i += 4) {
                const v = 128 + (Math.random() - 0.5) * contrast * 2;
                img.data[i] = img.data[i + 1] = img.data[i + 2] = Math.max(0, Math.min(255, v));
                img.data[i + 3] = 255;
            }
            ctx.putImageData(img, 0, 0);
            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.RepeatWrapping;
            return tex;
        }

        function makeBadgeTexture() {
            const c = document.createElement('canvas');
            c.width = 256;
            c.height = 256;
            const ctx = c.getContext('2d');

            ctx.fillStyle = '#FAF3EE';
            ctx.beginPath();
            ctx.arc(128, 128, 122, 0, Math.PI * 2);
            ctx.fill();

            ctx.lineWidth = 14;
            ctx.strokeStyle = '#8C5230';
            ctx.beginPath();
            ctx.arc(128, 128, 112, 0, Math.PI * 2);
            ctx.stroke();

            ctx.save();
            ctx.translate(128, 128);
            ctx.rotate(-Math.PI / 2);
            ctx.translate(-128, -128);

            ctx.fillStyle = '#2B1B12';
            ctx.font = 'bold 40px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('D.ONYAM', 128, 114);

            ctx.fillStyle = '#8C5230';
            ctx.font = 'bold 24px sans-serif';
            ctx.fillText('SANDWICH', 128, 158);
            ctx.restore();

            const tex = new THREE.CanvasTexture(c);
            tex.colorSpace = THREE.SRGBColorSpace;
            return tex;
        }

        const crumbTex = makeNoiseTexture({
            base: [255, 241, 214],
            speckles: [
                { color: 'rgba(222, 184, 135, 0.38)', count: 420, minR: 0.7, maxR: 2.3 },
                { color: 'rgba(255, 250, 240, 0.55)', count: 220, minR: 0.6, maxR: 1.6 },
            ],
            repeat: 2,
        });
        const crumbBump = makeBumpMap(256, 26);

        const crustTex = makeNoiseTexture({
            base: [198, 126, 62],
            speckles: [
                { color: 'rgba(135, 74, 28, 0.42)', count: 320, minR: 1.2, maxR: 4.5 },
                { color: 'rgba(229, 168, 99, 0.35)', count: 260, minR: 1.0, maxR: 3.2 },
            ],
            repeat: 2,
        });

        const pankoTex = makeNoiseTexture({
            base: [212, 122, 34],
            speckles: [
                { color: 'rgba(156, 75, 14, 0.55)', count: 650, minR: 1.0, maxR: 3.8 },
                { color: 'rgba(247, 186, 94, 0.62)', count: 520, minR: 0.8, maxR: 2.6 },
                { color: 'rgba(112, 48, 8, 0.35)', count: 180, minR: 1.2, maxR: 2.8 },
            ],
            repeat: 2,
        });
        const pankoBump = makeBumpMap(256, 72);

        const chickenInnerTex = makeNoiseTexture({
            base: [248, 232, 206],
            speckles: [
                { color: 'rgba(228, 198, 158, 0.45)', count: 340, minR: 1.0, maxR: 3.0 },
                { color: 'rgba(255, 248, 236, 0.6)', count: 240, minR: 0.7, maxR: 1.8 },
            ],
            repeat: 2,
        });

        // Shared materials
        const matCrumb = new THREE.MeshStandardMaterial({
            map: crumbTex,
            bumpMap: crumbBump,
            bumpScale: 0.015,
            roughness: 0.88,
            metalness: 0.0,
        });
        const matCrust = new THREE.MeshStandardMaterial({
            map: crustTex,
            bumpMap: crumbBump,
            bumpScale: 0.025,
            roughness: 0.78,
            metalness: 0.02,
        });
        const matPanko = new THREE.MeshStandardMaterial({
            map: pankoTex,
            bumpMap: pankoBump,
            bumpScale: 0.055,
            roughness: 0.72,
            metalness: 0.04,
        });
        const matChickenInner = new THREE.MeshStandardMaterial({
            map: chickenInnerTex,
            bumpMap: crumbBump,
            bumpScale: 0.012,
            roughness: 0.62,
        });
        const matLettuce = new THREE.MeshStandardMaterial({
            color: 0x5da83b,
            roughness: 0.42,
            metalness: 0.02,
            side: THREE.DoubleSide,
        });
        const matTomato = new THREE.MeshStandardMaterial({
            color: 0xd93829,
            roughness: 0.22,
            metalness: 0.04,
        });
        const matMayoSauce = new THREE.MeshStandardMaterial({
            color: 0xf6a64c,
            roughness: 0.18,
            metalness: 0.04,
        });
        const matChiliSauce = new THREE.MeshStandardMaterial({
            color: 0xd93829,
            roughness: 0.16,
            metalness: 0.05,
        });
        const matWood = new THREE.MeshStandardMaterial({
            color: 0xd6b07c,
            roughness: 0.75,
        });
        const beefOuterTex = makeNoiseTexture({
            base: [96, 46, 30],
            speckles: [
                { color: 'rgba(54, 22, 12, 0.65)', count: 480, minR: 1.0, maxR: 3.4 },
                { color: 'rgba(138, 72, 48, 0.45)', count: 320, minR: 0.8, maxR: 2.2 },
            ],
            repeat: 2,
        });
        const beefCutTex = makeNoiseTexture({
            base: [132, 68, 48],
            speckles: [
                { color: 'rgba(84, 38, 24, 0.55)', count: 520, minR: 0.9, maxR: 2.8 },
                { color: 'rgba(176, 102, 76, 0.45)', count: 340, minR: 0.7, maxR: 2.0 },
            ],
            repeat: 2,
        });
        const matBeefOuter = new THREE.MeshStandardMaterial({
            map: beefOuterTex,
            bumpMap: pankoBump,
            bumpScale: 0.04,
            roughness: 0.55,
            metalness: 0.04,
        });
        const matBeefCut = new THREE.MeshStandardMaterial({
            map: beefCutTex,
            bumpMap: crumbBump,
            bumpScale: 0.02,
            roughness: 0.48,
        });

        // Helper: right-triangle sando footprint in XZ plane (cut hypotenuse faces +Z cleanly)
        function createSandoShape(w, d, r = 0.11) {
            const s = new THREE.Shape();
            const hw = w / 2;
            s.moveTo(-hw + r, 0);
            s.lineTo(hw - r, 0);
            s.quadraticCurveTo(hw, 0, hw - r * 0.55, r * 0.8);
            s.lineTo(r * 0.7, d - r * 0.45);
            s.quadraticCurveTo(0, d, -r * 0.7, d - r * 0.45);
            s.lineTo(-hw + r * 0.55, r * 0.8);
            s.quadraticCurveTo(-hw, 0, -hw + r, 0);
            return s;
        }

        // Builds a horizontal triangular bread slice whose cut flat face sits cleanly at +Z
        function createBreadSlice(thickness = 0.16, w = 1.56, d = 1.05) {
            const g = new THREE.Group();
            const shape = createSandoShape(w, d, 0.13);
            const geo = new THREE.ExtrudeGeometry(shape, {
                depth: thickness,
                bevelEnabled: true,
                bevelThickness: 0.025,
                bevelSize: 0.025,
                bevelSegments: 4,
            });
            // Rotate from XY (extruded +Z) -> flat triangle in XZ pointing toward -Z, cut edge at +Z
            geo.rotateX(-Math.PI / 2);
            geo.translate(0, 0, d * 0.5);

            const mesh = new THREE.Mesh(geo, [matCrumb, matCrust]);
            mesh.castShadow = true;
            mesh.receiveShadow = true;
            g.add(mesh);

            // Exposed soft milk-bread cross-section strip across the +Z cut face
            const cutFaceGeo = new THREE.PlaneGeometry(w - 0.12, thickness + 0.01);
            const cutFace = new THREE.Mesh(cutFaceGeo, matCrumb);
            cutFace.position.set(0, thickness / 2, d * 0.5 + 0.027);
            cutFace.receiveShadow = true;
            g.add(cutFace);

            return g;
        }

        function createKatsuPatty(w = 1.44, d = 0.96, thickness = 0.25) {
            const g = new THREE.Group();
            const outerShape = createSandoShape(w, d, 0.13);
            const outerGeo = new THREE.ExtrudeGeometry(outerShape, {
                depth: thickness,
                bevelEnabled: true,
                bevelThickness: 0.04,
                bevelSize: 0.036,
                bevelSegments: 4,
            });
            outerGeo.rotateX(-Math.PI / 2);
            outerGeo.translate(0, 0, d * 0.5);

            const patty = new THREE.Mesh(outerGeo, matPanko);
            patty.castShadow = true;
            patty.receiveShadow = true;
            g.add(patty);

            // Crispy outer golden rim + exposed juicy white chicken breast cross-section facing +Z
            const meatCutGeo = new THREE.PlaneGeometry(w - 0.18, thickness - 0.05);
            const meatCut = new THREE.Mesh(meatCutGeo, matChickenInner);
            meatCut.position.set(0, thickness / 2, d * 0.5 + 0.039);
            meatCut.receiveShadow = true;
            g.add(meatCut);

            return g;
        }

        function createRuffledLettuce(w = 1.56, d = 0.96) {
            const g = new THREE.Group();
            const geo = new THREE.PlaneGeometry(w, d, 24, 14);
            const pos = geo.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                const x = pos.getX(i);
                const y = pos.getY(i);
                const wave = Math.sin(x * 12.5) * 0.042 + Math.cos(y * 10.5) * 0.028;
                pos.setZ(i, wave);
            }
            geo.computeVertexNormals();
            const leaf = new THREE.Mesh(geo, matLettuce);
            leaf.rotation.x = -Math.PI / 2;
            leaf.position.z = 0.08;
            leaf.castShadow = true;
            leaf.receiveShadow = true;
            g.add(leaf);
            return g;
        }

        function createSauceRibbon(points, radius, material) {
            const curve = new THREE.CatmullRomCurve3(points.map((p) => new THREE.Vector3(p[0], p[1], p[2])));
            const geo = new THREE.TubeGeometry(curve, 36, radius, 8, false);
            const mesh = new THREE.Mesh(geo, material);
            mesh.castShadow = true;
            return mesh;
        }

        function createBeefPatty(w = 1.44, d = 0.96, thickness = 0.22) {
            const g = new THREE.Group();
            const outerShape = createSandoShape(w, d, 0.14);
            const outerGeo = new THREE.ExtrudeGeometry(outerShape, {
                depth: thickness,
                bevelEnabled: true,
                bevelThickness: 0.036,
                bevelSize: 0.034,
                bevelSegments: 4,
            });
            outerGeo.rotateX(-Math.PI / 2);
            outerGeo.translate(0, 0, d * 0.5);

            const patty = new THREE.Mesh(outerGeo, matBeefOuter);
            patty.castShadow = true;
            patty.receiveShadow = true;
            g.add(patty);

            // Exposed juicy ground beef patty cross-section along +Z cut edge
            const cutGeo = new THREE.PlaneGeometry(w - 0.16, thickness - 0.04);
            const cutFace = new THREE.Mesh(cutGeo, matBeefCut);
            cutFace.position.set(0, thickness / 2, d * 0.5 + 0.036);
            cutFace.receiveShadow = true;
            g.add(cutFace);

            return g;
        }

        function buildSandoHalf(variant = 'katsu', withBrandPick = false) {
            const half = new THREE.Group();
            const stack = new THREE.Group();

            // Bottom bread slice
            const breadBottom = createBreadSlice(0.16);
            breadBottom.position.y = 0.02;
            stack.add(breadBottom);

            // Ruffled fresh lettuce bed
            const lettuce1 = createRuffledLettuce();
            lettuce1.position.set(0, 0.21, 0.02);
            stack.add(lettuce1);

            if (variant === 'sausage') {
                // Fresh tomato slices + seared beef patty + smooth top chili-mayo layer
                const tomato1 = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.05, 24), matTomato);
                tomato1.position.set(-0.3, 0.24, 0.26);
                tomato1.castShadow = true;
                stack.add(tomato1);

                const tomato2 = tomato1.clone();
                tomato2.position.set(0.3, 0.24, 0.24);
                stack.add(tomato2);

                const beefPatty = createBeefPatty();
                beefPatty.position.set(0, 0.28, 0.02);
                stack.add(beefPatty);

                const sauceMayo = createSauceRibbon(
                    [[-0.52, 0.54, 0.51], [-0.24, 0.56, 0.45], [0.02, 0.54, 0.53], [0.28, 0.56, 0.45], [0.52, 0.54, 0.5]],
                    0.022,
                    matMayoSauce
                );
                stack.add(sauceMayo);

                const sauceChili = createSauceRibbon(
                    [[-0.44, 0.55, 0.48], [-0.14, 0.56, 0.53], [0.16, 0.55, 0.48], [0.42, 0.56, 0.52]],
                    0.017,
                    matChiliSauce
                );
                stack.add(sauceChili);
            } else {
                // Pure Chicken Katsu + lettuce + creamy spicy mayo & chili tucked cleanly on top edge
                const katsu = createKatsuPatty();
                katsu.position.set(0, 0.25, 0.02);
                stack.add(katsu);

                const sauceMayo = createSauceRibbon(
                    [[-0.54, 0.54, 0.51], [-0.26, 0.56, 0.44], [0, 0.54, 0.53], [0.26, 0.56, 0.44], [0.54, 0.54, 0.5]],
                    0.024,
                    matMayoSauce
                );
                stack.add(sauceMayo);

                const sauceChili = createSauceRibbon(
                    [[-0.46, 0.55, 0.47], [-0.16, 0.57, 0.53], [0.16, 0.55, 0.47], [0.46, 0.56, 0.52]],
                    0.017,
                    matChiliSauce
                );
                stack.add(sauceChili);
            }

            // Upper lettuce layer & top bread slice
            const lettuce2 = createRuffledLettuce(1.5, 0.9);
            lettuce2.rotation.y = 0.08;
            lettuce2.position.set(0.02, 0.59, 0.03);
            stack.add(lettuce2);

            const breadTop = createBreadSlice(0.16);
            breadTop.position.y = 0.63;
            stack.add(breadTop);

            if (withBrandPick) {
                const pickGroup = new THREE.Group();
                const stick = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.011, 0.42, 10), matWood);
                stick.position.y = 0.21;
                pickGroup.add(stick);

                const badgeTex = makeBadgeTexture();
                const badgeMat = new THREE.MeshStandardMaterial({ map: badgeTex, roughness: 0.35 });
                const disc = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.24, 0.24, 0.024, 32),
                    [
                        new THREE.MeshStandardMaterial({ color: 0x8c5230, roughness: 0.45 }),
                        badgeMat,
                        badgeMat,
                    ]
                );
                disc.rotation.x = Math.PI / 2;
                disc.position.y = 0.44;
                disc.castShadow = true;
                pickGroup.add(disc);

                pickGroup.position.set(0.06, 0.81, 0.14);
                pickGroup.rotation.z = -0.1;
                pickGroup.rotation.y = 0.25;
                stack.add(pickGroup);
            }

            half.add(stack);
            return half;
        }

        // Ceramic serving plate anchored at y = 0
        const plateProfile = [
            new THREE.Vector2(0, 0),
            new THREE.Vector2(1.52, 0),
            new THREE.Vector2(1.78, 0.07),
            new THREE.Vector2(1.8, 0.12),
            new THREE.Vector2(1.66, 0.13),
            new THREE.Vector2(1.44, 0.05),
            new THREE.Vector2(0, 0.05),
        ];
        const plateGeo = new THREE.LatheGeometry(plateProfile, 48);
        const plateMat = new THREE.MeshStandardMaterial({
            color: 0xfffcf8,
            roughness: 0.34,
            metalness: 0.03,
        });
        const plate = new THREE.Mesh(plateGeo, plateMat);
        plate.receiveShadow = true;
        scene.add(plate);

        const rimRing = new THREE.Mesh(
            new THREE.TorusGeometry(1.73, 0.018, 12, 64),
            new THREE.MeshStandardMaterial({ color: 0x2b1b12, roughness: 0.5 })
        );
        rimRing.rotation.x = Math.PI / 2;
        rimRing.position.y = 0.118;
        scene.add(rimRing);

        // Two clean V-arranged halves on plate (both showing juicy cross-sections cleanly!)
        const heroGroup = new THREE.Group();
        scene.add(heroGroup);

        function renderVariant(variant) {
            while (heroGroup.children.length > 0) {
                heroGroup.remove(heroGroup.children[0]);
            }
            const frontHalf = buildSandoHalf(variant, true);
            frontHalf.position.set(-0.38, 0.05, 0.38);
            frontHalf.rotation.y = 0.32;
            heroGroup.add(frontHalf);

            const backHalf = buildSandoHalf(variant, false);
            backHalf.position.set(0.55, 0.05, -0.32);
            backHalf.rotation.y = -0.45;
            heroGroup.add(backHalf);
        }

        let activeVariant = 'katsu';
        renderVariant(activeVariant);

        const fallbackMap = {
            katsu: @json(asset('images/menu/chicken-katsu-sandwich.jpg')),
            sausage: @json(asset('images/menu/sausage-sandwich.jpg')),
        };

        document.querySelectorAll('.sandwich-pill').forEach((btn) => {
            btn.addEventListener('click', () => {
                const next = btn.dataset.sandwichVariant;
                if (!next || next === activeVariant) return;
                activeVariant = next;

                document.querySelectorAll('.sandwich-pill').forEach((p) => {
                    const isActive = p.dataset.sandwichVariant === activeVariant;
                    p.className = isActive
                        ? 'sandwich-pill px-2.5 py-0.5 rounded-full bg-espresso text-white text-[11px] font-bold transition-colors whitespace-nowrap'
                        : 'sandwich-pill px-2.5 py-0.5 rounded-full text-espresso hover:bg-cocoa-soft text-[11px] font-bold transition-colors whitespace-nowrap';
                });

                if (fallbackImg && fallbackMap[activeVariant]) {
                    fallbackImg.src = fallbackMap[activeVariant];
                }

                renderVariant(activeVariant);
                if (window.gsap && !reducedMotion) {
                    window.gsap.fromTo(
                        heroGroup.rotation,
                        { y: heroGroup.rotation.y - 0.55 },
                        { y: heroGroup.rotation.y, duration: 0.55, ease: 'back.out(1.4)' }
                    );
                    window.gsap.fromTo(
                        heroGroup.scale,
                        { x: 0.92, y: 0.92, z: 0.92 },
                        { x: 1, y: 1, z: 1, duration: 0.45, ease: 'back.out(1.8)' }
                    );
                }
            });
        });

        // First render + smooth crossfade from photo fallback to 3D canvas
        renderer.render(scene, camera);
        canvas.style.opacity = '1';
        if (fallbackImg) fallbackImg.style.opacity = '0';
        if (hintBadge) hintBadge.classList.remove('hidden');

        // Battery-friendly visibility pause via IntersectionObserver
        let isStageVisible = true;
        if ('IntersectionObserver' in window) {
            const stageIo = new IntersectionObserver((entries) => {
                isStageVisible = entries.some((entry) => entry.isIntersecting);
            }, { threshold: 0.05 });
            stageIo.observe(stage);
        }

        // Responsive resize
        const ro = new ResizeObserver(() => {
            const w = stage.clientWidth;
            const h = stage.clientHeight;
            if (!w || !h) return;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });
        ro.observe(stage);

        // Subtle vertical float + OrbitControls loop
        const clock = new THREE.Clock();
        function animate() {
            requestAnimationFrame(animate);
            if (!isStageVisible) return;
            if (!reducedMotion) {
                const t = clock.getElapsedTime();
                heroGroup.position.y = Math.sin(t * 1.45) * 0.018;
            }
            controls.update();
            renderer.render(scene, camera);
        }
        animate();
    }
</script>
@endpush
