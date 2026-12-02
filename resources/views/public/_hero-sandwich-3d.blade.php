<div class="onyam-lift border-2 border-espresso bg-cocoa-soft overflow-hidden">
    <!-- Interactive Three.js 3D Stage -->
    <div id="onyam-3d-stage" class="relative w-full h-[260px] sm:h-[310px] bg-[radial-gradient(circle_at_50%_42%,#FFFDF9_0%,#FAF3EE_62%,#EDE0D2_100%)] select-none overflow-hidden">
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
        const { RoomEnvironment } = await import('three/addons/environments/RoomEnvironment.js');

        const width = stage.clientWidth || 480;
        const height = stage.clientHeight || 310;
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
        renderer.toneMappingExposure = 0.85;

        const scene = new THREE.Scene();

        const pmrem = new THREE.PMREMGenerator(renderer);
        scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
        scene.environmentIntensity = 0.28;

        const camera = new THREE.PerspectiveCamera(31, width / height, 0.1, 40);
        camera.position.set(2.35, 1.98, 3.8);

        const controls = new OrbitControls(camera, canvas);
        controls.enableDamping = true;
        controls.dampingFactor = 0.06;
        controls.enableZoom = false;
        controls.enablePan = false;
        controls.minPolarAngle = Math.PI * 0.2;
        controls.maxPolarAngle = Math.PI * 0.45;
        controls.autoRotate = !reducedMotion;
        controls.autoRotateSpeed = 1.05;
        controls.target.set(0, 0.43, 0);
        controls.update();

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

        // Culinary photography three-point lighting
        const hemiLight = new THREE.HemisphereLight(0xfff4e4, 0x703f23, 0.44);
        scene.add(hemiLight);

        const keyLight = new THREE.DirectionalLight(0xfff0da, 1.35);
        keyLight.position.set(3.8, 6.2, 4.1);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.set(1024, 1024);
        keyLight.shadow.camera.near = 1;
        keyLight.shadow.camera.far = 16;
        const d = 2.5;
        keyLight.shadow.camera.left = -d;
        keyLight.shadow.camera.right = d;
        keyLight.shadow.camera.top = d;
        keyLight.shadow.camera.bottom = -d;
        keyLight.shadow.bias = -0.0004;
        keyLight.shadow.normalBias = 0.015;
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xffd2a3, 0.68);
        rimLight.position.set(-4.2, 2.8, -3.5);
        scene.add(rimLight);

        const frontBounce = new THREE.DirectionalLight(0xfff1de, 0.24);
        frontBounce.position.set(0.4, 0.9, 4.5);
        scene.add(frontBounce);

        function mulberry32(seed) {
            return function () {
                let t = (seed += 0x6d2b79f5);
                t = Math.imul(t ^ (t >>> 15), t | 1);
                t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
                return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
            };
        }

        // Butter-toasted diagonal grill stripes for outer bread surface (ref: Chicken-Katsu-Sando & The Chloe)
        function makeBreadToastedTopMaps() {
            const size = 256;
            const c = document.createElement('canvas');
            const b = document.createElement('canvas');
            c.width = b.width = size;
            c.height = b.height = size;
            const ctx = c.getContext('2d');
            const bctx = b.getContext('2d');
            const rand = mulberry32(99);

            ctx.fillStyle = '#EED3A4';
            ctx.fillRect(0, 0, size, size);
            bctx.fillStyle = '#C8C8C8';
            bctx.fillRect(0, 0, size, size);

            // Soft diagonal toasted grill bands
            ctx.save();
            ctx.translate(size / 2, size / 2);
            ctx.rotate(-Math.PI / 5);
            for (let y = -size; y < size; y += 52) {
                const g = ctx.createLinearGradient(0, y, 0, y + 36);
                g.addColorStop(0, 'rgba(182, 108, 42, 0)');
                g.addColorStop(0.5, 'rgba(176, 98, 32, 0.56)');
                g.addColorStop(1, 'rgba(182, 108, 42, 0)');
                ctx.fillStyle = g;
                ctx.fillRect(-size, y, size * 2, 36);
            }
            ctx.restore();

            // Fine toasted crumb pores
            for (let i = 0; i < 650; i++) {
                const x = rand() * size;
                const y = rand() * size;
                const r = 0.7 + rand() * 2.2;
                ctx.fillStyle = rand() > 0.5 ? 'rgba(154, 92, 40, 0.22)' : 'rgba(255, 240, 210, 0.25)';
                ctx.beginPath();
                ctx.ellipse(x, y, r, r * 0.7, rand() * Math.PI, 0, Math.PI * 2);
                ctx.fill();

                bctx.fillStyle = 'rgba(55, 55, 55, 0.35)';
                bctx.beginPath();
                bctx.ellipse(x, y, r, r * 0.7, rand() * Math.PI, 0, Math.PI * 2);
                bctx.fill();
            }

            const map = new THREE.CanvasTexture(c);
            map.colorSpace = THREE.SRGBColorSpace;
            const bump = new THREE.CanvasTexture(b);
            return { map, bump };
        }

        // Porous shokupan cut cross-section with soft crust & inner sponge holes
        function makeBreadCrumbMaps() {
            const size = 256;
            const c = document.createElement('canvas');
            const b = document.createElement('canvas');
            c.width = b.width = size;
            c.height = b.height = size;
            const ctx = c.getContext('2d');
            const bctx = b.getContext('2d');
            const rand = mulberry32(101);

            ctx.fillStyle = '#F2DCBA';
            ctx.fillRect(0, 0, size, size);
            bctx.fillStyle = '#D0D0D0';
            bctx.fillRect(0, 0, size, size);

            const grad = ctx.createLinearGradient(0, 0, 0, size);
            grad.addColorStop(0, 'rgba(156, 86, 30, 0.72)');
            grad.addColorStop(0.16, 'rgba(218, 162, 92, 0.22)');
            grad.addColorStop(0.5, 'rgba(242, 220, 186, 0)');
            grad.addColorStop(0.84, 'rgba(218, 162, 92, 0.22)');
            grad.addColorStop(1, 'rgba(156, 86, 30, 0.72)');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, size, size);

            for (let i = 0; i < 820; i++) {
                const x = rand() * size;
                const y = rand() * size;
                const r = 0.7 + rand() * 2.4;
                ctx.fillStyle = `rgba(170, 120, 64, ${0.15 + rand() * 0.25})`;
                ctx.beginPath();
                ctx.ellipse(x, y, r, r * (0.55 + rand() * 0.7), rand() * Math.PI, 0, Math.PI * 2);
                ctx.fill();

                bctx.fillStyle = `rgba(38, 38, 38, ${0.25 + rand() * 0.45})`;
                bctx.beginPath();
                bctx.ellipse(x, y, r, r * (0.55 + rand() * 0.7), rand() * Math.PI, 0, Math.PI * 2);
                bctx.fill();
            }

            const map = new THREE.CanvasTexture(c);
            map.colorSpace = THREE.SRGBColorSpace;
            const bump = new THREE.CanvasTexture(b);
            return { map, bump };
        }

        // Curved wavy chicken katsu cross-section surrounded by bubbly fried panko crust (ref: chicken-kastsu-2 & Chicken-Katsu-Sando)
        function makeKatsuCutMaps() {
            const size = 256;
            const c = document.createElement('canvas');
            const b = document.createElement('canvas');
            c.width = b.width = size;
            c.height = b.height = size;
            const ctx = c.getContext('2d');
            const bctx = b.getContext('2d');
            const rand = mulberry32(202);

            // Outer deep-amber crispy panko background
            ctx.fillStyle = '#A84E10';
            ctx.fillRect(0, 0, size, size);
            bctx.fillStyle = '#E0E0E0';
            bctx.fillRect(0, 0, size, size);

            // Organic wavy inner juicy chicken breast fillet silhouette
            ctx.save();
            ctx.beginPath();
            const steps = 28;
            for (let i = 0; i <= steps; i++) {
                const t = i / steps;
                const x = 18 + t * (size - 36);
                const yTop = 36 + Math.sin(t * Math.PI * 2.2) * 10 + (rand() - 0.5) * 6;
                if (i === 0) ctx.moveTo(x, yTop);
                else ctx.lineTo(x, yTop);
            }
            for (let i = steps; i >= 0; i--) {
                const t = i / steps;
                const x = 18 + t * (size - 36);
                const yBot = size - 36 + Math.cos(t * Math.PI * 2.4) * 10 + (rand() - 0.5) * 6;
                ctx.lineTo(x, yBot);
            }
            ctx.closePath();
            ctx.fillStyle = '#F2D6B0';
            ctx.fill();

            // Fibrous muscle texture clipped inside fillet
            ctx.clip();
            for (let i = 0; i < 480; i++) {
                const x = rand() * size;
                const y = rand() * size;
                const w = 8 + rand() * 20;
                const h = 1.0 + rand() * 2.2;
                ctx.fillStyle = rand() > 0.48 ? 'rgba(202, 162, 114, 0.42)' : 'rgba(250, 236, 214, 0.45)';
                ctx.fillRect(x, y, w, h);
            }
            for (let i = 0; i < 45; i++) {
                ctx.fillStyle = 'rgba(72, 46, 28, 0.52)';
                ctx.beginPath();
                ctx.arc(24 + rand() * (size - 48), 44 + rand() * (size - 88), 0.9 + rand() * 1.1, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.restore();

            // Bubbly crispy panko crumbs along outer perimeter
            for (let i = 0; i < 550; i++) {
                const edge = Math.floor(rand() * 4);
                let x = rand() * size;
                let y = rand() * size;
                if (edge === 0) y = rand() * 38;
                else if (edge === 1) y = size - rand() * 38;
                else if (edge === 2) x = rand() * 26;
                else x = size - rand() * 26;

                const r = 1.4 + rand() * 3.8;
                ctx.fillStyle = rand() > 0.4 ? 'rgba(130, 56, 8, 0.65)' : 'rgba(232, 154, 52, 0.72)';
                ctx.beginPath();
                ctx.arc(x, y, r, 0, Math.PI * 2);
                ctx.fill();

                bctx.fillStyle = 'rgba(252, 252, 252, 0.78)';
                bctx.beginPath();
                bctx.arc(x, y, r, 0, Math.PI * 2);
                bctx.fill();
            }

            const map = new THREE.CanvasTexture(c);
            map.colorSpace = THREE.SRGBColorSpace;
            const bump = new THREE.CanvasTexture(b);
            return { map, bump };
        }

        function makePankoShellMaps() {
            const size = 256;
            const c = document.createElement('canvas');
            const b = document.createElement('canvas');
            c.width = b.width = size;
            c.height = b.height = size;
            const ctx = c.getContext('2d');
            const bctx = b.getContext('2d');
            const rand = mulberry32(303);

            ctx.fillStyle = '#BA5F16';
            ctx.fillRect(0, 0, size, size);
            bctx.fillStyle = '#808080';
            bctx.fillRect(0, 0, size, size);

            for (let i = 0; i < 1200; i++) {
                const x = rand() * size;
                const y = rand() * size;
                const r = 1.2 + rand() * 4.2;
                const pick = rand();
                ctx.fillStyle = pick < 0.35
                    ? 'rgba(118, 48, 8, 0.58)'
                    : pick < 0.75
                        ? 'rgba(220, 138, 44, 0.62)'
                        : 'rgba(242, 186, 94, 0.54)';
                ctx.beginPath();
                ctx.ellipse(x, y, r, r * (0.5 + rand() * 0.6), rand() * Math.PI, 0, Math.PI * 2);
                ctx.fill();

                const bVal = Math.floor(65 + rand() * 185);
                bctx.fillStyle = `rgb(${bVal},${bVal},${bVal})`;
                bctx.beginPath();
                bctx.ellipse(x, y, r, r * (0.5 + rand() * 0.6), rand() * Math.PI, 0, Math.PI * 2);
                bctx.fill();
            }

            const map = new THREE.CanvasTexture(c);
            map.wrapS = map.wrapT = THREE.RepeatWrapping;
            map.repeat.set(2, 2);
            map.colorSpace = THREE.SRGBColorSpace;

            const bump = new THREE.CanvasTexture(b);
            bump.wrapS = bump.wrapT = THREE.RepeatWrapping;
            bump.repeat.set(2, 2);
            return { map, bump };
        }

        function makeBeefMaps() {
            const size = 256;
            const c = document.createElement('canvas');
            const b = document.createElement('canvas');
            c.width = b.width = size;
            c.height = b.height = size;
            const ctx = c.getContext('2d');
            const bctx = b.getContext('2d');
            const rand = mulberry32(404);

            ctx.fillStyle = '#5B281B';
            ctx.fillRect(0, 0, size, size);
            bctx.fillStyle = '#7A7A7A';
            bctx.fillRect(0, 0, size, size);

            for (let i = 0; i < 1000; i++) {
                const x = rand() * size;
                const y = rand() * size;
                const r = 1.2 + rand() * 3.8;
                const roll = rand();
                ctx.fillStyle = roll < 0.35
                    ? 'rgba(40, 15, 10, 0.68)'
                    : roll < 0.72
                        ? 'rgba(128, 62, 42, 0.58)'
                        : 'rgba(170, 100, 76, 0.46)';
                ctx.beginPath();
                ctx.ellipse(x, y, r, r * (0.6 + rand() * 0.6), rand() * Math.PI, 0, Math.PI * 2);
                ctx.fill();

                const bVal = Math.floor(60 + rand() * 175);
                bctx.fillStyle = `rgb(${bVal},${bVal},${bVal})`;
                bctx.beginPath();
                bctx.ellipse(x, y, r, r * (0.6 + rand() * 0.6), rand() * Math.PI, 0, Math.PI * 2);
                bctx.fill();
            }

            ctx.fillStyle = 'rgba(32, 10, 6, 0.34)';
            for (let y = 24; y < size; y += 50) {
                ctx.fillRect(0, y, size, 10);
            }

            const map = new THREE.CanvasTexture(c);
            map.colorSpace = THREE.SRGBColorSpace;
            const bump = new THREE.CanvasTexture(b);
            return { map, bump };
        }

        function makeLettuceTexture() {
            const size = 256;
            const c = document.createElement('canvas');
            c.width = c.height = size;
            const ctx = c.getContext('2d');
            const rand = mulberry32(505);

            const grad = ctx.createLinearGradient(0, 0, 0, size);
            grad.addColorStop(0, '#448B2B');
            grad.addColorStop(0.55, '#68B442');
            grad.addColorStop(1, '#A7DB68');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, size, size);

            ctx.strokeStyle = 'rgba(218, 245, 166, 0.36)';
            ctx.lineWidth = 2;
            for (let i = 0; i < 16; i++) {
                ctx.beginPath();
                const sx = (i / 15) * size;
                ctx.moveTo(sx, size);
                ctx.quadraticCurveTo(sx + (rand() - 0.5) * 40, size * 0.5, sx + (rand() - 0.5) * 60, 0);
                ctx.stroke();
            }

            const tex = new THREE.CanvasTexture(c);
            tex.colorSpace = THREE.SRGBColorSpace;
            return tex;
        }

        function makeBadgeTexture() {
            const c = document.createElement('canvas');
            c.width = c.height = 256;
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

        const breadTopMaps = makeBreadToastedTopMaps();
        const breadMaps = makeBreadCrumbMaps();
        const katsuCutMaps = makeKatsuCutMaps();
        const pankoMaps = makePankoShellMaps();
        const beefMaps = makeBeefMaps();
        const lettuceTex = makeLettuceTexture();

        const matBreadTop = new THREE.MeshStandardMaterial({
            map: breadTopMaps.map,
            bumpMap: breadTopMaps.bump,
            bumpScale: 0.025,
            roughness: 0.84,
            metalness: 0.0,
        });
        const matCrumb = new THREE.MeshStandardMaterial({
            map: breadMaps.map,
            bumpMap: breadMaps.bump,
            bumpScale: 0.024,
            roughness: 0.9,
            metalness: 0.0,
        });
        const matCrust = new THREE.MeshStandardMaterial({
            color: 0xa85d26,
            bumpMap: breadMaps.bump,
            bumpScale: 0.032,
            roughness: 0.82,
            metalness: 0.02,
        });
        const matPanko = new THREE.MeshStandardMaterial({
            map: pankoMaps.map,
            bumpMap: pankoMaps.bump,
            bumpScale: 0.08,
            roughness: 0.64,
            metalness: 0.04,
        });
        const matChickenCut = new THREE.MeshPhysicalMaterial({
            map: katsuCutMaps.map,
            bumpMap: katsuCutMaps.bump,
            bumpScale: 0.035,
            roughness: 0.52,
            clearcoat: 0.14,
            clearcoatRoughness: 0.62,
        });
        const matBeefOuter = new THREE.MeshPhysicalMaterial({
            map: beefMaps.map,
            bumpMap: beefMaps.bump,
            bumpScale: 0.055,
            roughness: 0.44,
            clearcoat: 0.25,
            clearcoatRoughness: 0.45,
        });
        const matCheese = new THREE.MeshPhysicalMaterial({
            color: 0xf7b93e,
            roughness: 0.24,
            clearcoat: 0.45,
            clearcoatRoughness: 0.3,
        });
        const matLettuce = new THREE.MeshPhysicalMaterial({
            map: lettuceTex,
            roughness: 0.36,
            clearcoat: 0.22,
            clearcoatRoughness: 0.4,
            side: THREE.DoubleSide,
        });
        const matSlaw = new THREE.MeshStandardMaterial({
            color: 0xb7df7c,
            roughness: 0.45,
            side: THREE.DoubleSide,
        });
        const matTomato = new THREE.MeshPhysicalMaterial({
            color: 0xd93829,
            roughness: 0.16,
            clearcoat: 0.8,
            clearcoatRoughness: 0.18,
        });
        const matMayoSpread = new THREE.MeshPhysicalMaterial({
            color: 0xf4ae59,
            roughness: 0.16,
            clearcoat: 0.85,
            clearcoatRoughness: 0.18,
        });
        const matChiliSpread = new THREE.MeshPhysicalMaterial({
            color: 0xd43020,
            roughness: 0.14,
            clearcoat: 0.92,
            clearcoatRoughness: 0.12,
        });
        const matPaperWrap = new THREE.MeshStandardMaterial({
            color: 0xe6d2ba,
            bumpMap: breadMaps.bump,
            bumpScale: 0.01,
            roughness: 0.88,
            side: THREE.DoubleSide,
        });
        const matWood = new THREE.MeshStandardMaterial({
            color: 0xd6b07c,
            roughness: 0.72,
        });

        function organicDisplace(geo, amp = 0.018, freq = 9.0) {
            const pos = geo.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                const x = pos.getX(i);
                const y = pos.getY(i);
                const z = pos.getZ(i);
                const n = Math.sin(x * freq + y * 5.2) * Math.cos(z * freq - y * 4.1) * amp;
                pos.setY(i, y + n * 0.55);
                if (z < 0.45) {
                    pos.setX(i, x + n * 0.45);
                }
            }
            geo.computeVertexNormals();
        }

        function createSandoShape(w, d, r = 0.14) {
            const s = new THREE.Shape();
            const hw = w / 2;
            s.moveTo(-hw + r, 0);
            s.lineTo(hw - r, 0);
            s.quadraticCurveTo(hw, 0, hw - r * 0.55, r * 0.82);
            s.lineTo(r * 0.75, d - r * 0.45);
            s.quadraticCurveTo(0, d, -r * 0.75, d - r * 0.45);
            s.lineTo(-hw + r * 0.55, r * 0.82);
            s.quadraticCurveTo(-hw, 0, -hw + r, 0);
            return s;
        }

        function createBreadSlice(thickness = 0.16, w = 1.56, d = 1.05, isTop = false) {
            const g = new THREE.Group();
            const shape = createSandoShape(w, d, 0.14);
            const geo = new THREE.ExtrudeGeometry(shape, {
                depth: thickness,
                bevelEnabled: true,
                bevelThickness: 0.028,
                bevelSize: 0.026,
                bevelSegments: 5,
                curveSegments: 16,
            });
            geo.rotateX(-Math.PI / 2);
            geo.translate(0, 0, d * 0.5);

            const mesh = new THREE.Mesh(geo, [isTop ? matBreadTop : matCrumb, matCrust]);
            mesh.castShadow = true;
            mesh.receiveShadow = true;
            g.add(mesh);

            const cutFaceGeo = new THREE.PlaneGeometry(w - 0.12, thickness + 0.015, 16, 4);
            const cutFace = new THREE.Mesh(cutFaceGeo, matCrumb);
            cutFace.position.set(0, thickness / 2, d * 0.5 + 0.027);
            cutFace.receiveShadow = true;
            g.add(cutFace);

            return g;
        }

        function createKatsuPatty(w = 1.44, d = 0.96, thickness = 0.25) {
            const g = new THREE.Group();
            const outerShape = createSandoShape(w, d, 0.14);
            const outerGeo = new THREE.ExtrudeGeometry(outerShape, {
                depth: thickness,
                bevelEnabled: true,
                bevelThickness: 0.044,
                bevelSize: 0.04,
                bevelSegments: 5,
                curveSegments: 16,
            });
            outerGeo.rotateX(-Math.PI / 2);
            outerGeo.translate(0, 0, d * 0.5);
            organicDisplace(outerGeo, 0.022, 11.0);

            const patty = new THREE.Mesh(outerGeo, matPanko);
            patty.castShadow = true;
            patty.receiveShadow = true;
            g.add(patty);

            // Exposed curved organic chicken breast cross-section framed by crispy panko
            const cutGeo = new THREE.PlaneGeometry(w - 0.08, thickness + 0.03, 18, 6);
            organicDisplace(cutGeo, 0.008, 13.0);
            const cutFace = new THREE.Mesh(cutGeo, matChickenCut);
            cutFace.position.set(0, thickness / 2, d * 0.5 + 0.041);
            cutFace.receiveShadow = true;
            g.add(cutFace);

            // 84 crispy 3D panko crumbs clustered along fried outer edges
            const crumbGeo = new THREE.DodecahedronGeometry(0.023, 0);
            const crumbs = new THREE.InstancedMesh(crumbGeo, matPanko, 84);
            const dummy = new THREE.Object3D();
            const rand = mulberry32(888);
            for (let i = 0; i < 84; i++) {
                const side = rand();
                const t = rand();
                let x = (t - 0.5) * (w - 0.1);
                let z = d * 0.5 + 0.022;
                if (side < 0.5) {
                    x = (t < 0.5 ? -1 : 1) * (0.08 + rand() * (w * 0.42));
                    z = d * 0.5 - Math.abs(x) * 0.95 + (rand() - 0.5) * 0.05;
                }
                const y = rand() < 0.5 ? 0.01 : thickness - 0.01;
                dummy.position.set(x, y + (rand() - 0.5) * 0.03, z);
                dummy.rotation.set(rand() * 3, rand() * 3, rand() * 3);
                const s = 0.6 + rand() * 0.9;
                dummy.scale.set(s, s * 0.72, s);
                dummy.updateMatrix();
                crumbs.setMatrixAt(i, dummy.matrix);
            }
            crumbs.castShadow = true;
            g.add(crumbs);

            return g;
        }

        function createBeefPatty(w = 1.44, d = 0.96, thickness = 0.22) {
            const g = new THREE.Group();
            const outerShape = createSandoShape(w, d, 0.15);
            const outerGeo = new THREE.ExtrudeGeometry(outerShape, {
                depth: thickness,
                bevelEnabled: true,
                bevelThickness: 0.038,
                bevelSize: 0.036,
                bevelSegments: 5,
                curveSegments: 16,
            });
            outerGeo.rotateX(-Math.PI / 2);
            outerGeo.translate(0, 0, d * 0.5);
            organicDisplace(outerGeo, 0.025, 9.5);

            const patty = new THREE.Mesh(outerGeo, matBeefOuter);
            patty.castShadow = true;
            patty.receiveShadow = true;
            g.add(patty);

            // Melted cheddar cheese drape gently overhanging front cut seam
            const cheeseShape = createSandoShape(w - 0.06, d * 0.76, 0.12);
            const cheeseGeo = new THREE.ExtrudeGeometry(cheeseShape, {
                depth: 0.022,
                bevelEnabled: true,
                bevelThickness: 0.01,
                bevelSize: 0.01,
                bevelSegments: 3,
            });
            cheeseGeo.rotateX(-Math.PI / 2);
            cheeseGeo.translate(0, thickness + 0.015, d * 0.5 + 0.022);
            const cheeseMesh = new THREE.Mesh(cheeseGeo, matCheese);
            cheeseMesh.castShadow = true;
            g.add(cheeseMesh);

            const lip = new THREE.Mesh(new THREE.CylinderGeometry(0.021, 0.014, w - 0.22, 14), matCheese);
            lip.rotation.z = Math.PI / 2;
            lip.position.set(0, thickness + 0.01, d * 0.5 + 0.034);
            lip.castShadow = true;
            g.add(lip);

            return g;
        }

        function createRuffledLettuce(w = 1.58, d = 0.98) {
            const g = new THREE.Group();
            const geo = new THREE.PlaneGeometry(w, d, 28, 16);
            const pos = geo.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                const x = pos.getX(i);
                const y = pos.getY(i);
                const edgeBias = Math.max(0, 1 - y * 0.6);
                const wave = (Math.sin(x * 13.5) * 0.048 + Math.cos(y * 11.0 + x * 4.0) * 0.032) * (0.65 + edgeBias * 0.55);
                pos.setZ(i, wave);
            }
            geo.computeVertexNormals();
            const leaf = new THREE.Mesh(geo, matLettuce);
            leaf.rotation.x = -Math.PI / 2;
            leaf.position.z = 0.09;
            leaf.castShadow = true;
            leaf.receiveShadow = true;
            g.add(leaf);
            return g;
        }

        // Shredded crisp cabbage slaw ribbons packed cleanly along the cut seam (ref: 627de8401b462 & chicken-kastsu-2)
        function createShreddedSlaw(w = 1.38, d = 0.96, seed = 707) {
            const shredGeo = new THREE.BoxGeometry(0.16, 0.016, 0.032);
            const slaw = new THREE.InstancedMesh(shredGeo, matSlaw, 68);
            const dummy = new THREE.Object3D();
            const rand = mulberry32(seed);
            for (let i = 0; i < 68; i++) {
                const x = (rand() - 0.5) * w * 0.86;
                const y = (rand() - 0.5) * 0.04;
                const z = d * 0.5 + 0.015 - rand() * 0.14;
                dummy.position.set(x, y, z);
                dummy.rotation.set((rand() - 0.5) * 0.7, (rand() - 0.5) * Math.PI, (rand() - 0.5) * 0.5);
                const s = 0.7 + rand() * 0.7;
                dummy.scale.set(s, 1, 0.8 + rand() * 0.5);
                dummy.updateMatrix();
                slaw.setMatrixAt(i, dummy.matrix);
            }
            slaw.castShadow = true;
            return slaw;
        }

        // Smooth creamy sauce layer hugging the inner seam + subtle glossy drip beads
        function createSauceSeam(w = 1.36, d = 0.96) {
            const g = new THREE.Group();
            const bar = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.022, w - 0.18, 12), matMayoSpread);
            bar.rotation.z = Math.PI / 2;
            bar.position.set(0, 0, d * 0.5 + 0.022);
            g.add(bar);

            const chili = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.015, w - 0.34, 10), matChiliSpread);
            chili.rotation.z = Math.PI / 2;
            chili.position.set(0, 0.008, d * 0.5 + 0.029);
            g.add(chili);

            return g;
        }

        function createParchmentLiner() {
            const geo = new THREE.PlaneGeometry(2.15, 1.85, 18, 18);
            const pos = geo.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                const x = pos.getX(i);
                const y = pos.getY(i);
                const cornerLift = Math.max(0, (Math.hypot(x, y) - 0.85) * 0.055);
                const crinkle = Math.sin(x * 7.5 + y * 5.0) * 0.008;
                pos.setZ(i, cornerLift + crinkle);
            }
            geo.computeVertexNormals();
            const liner = new THREE.Mesh(geo, matPaperWrap);
            liner.rotation.x = -Math.PI / 2;
            liner.rotation.z = 0.24;
            liner.position.y = 0.057;
            liner.receiveShadow = true;
            return liner;
        }

        function buildSandoHalf(variant = 'katsu', withBrandPick = false, halfIdx = 0) {
            const half = new THREE.Group();
            const stack = new THREE.Group();

            // Bottom milk-bread slice
            const breadBottom = createBreadSlice(0.16, 1.56, 1.05, false);
            breadBottom.position.y = 0.02;
            stack.add(breadBottom);

            // Ruffled fresh lettuce bed + shredded cabbage slaw
            const lettuce1 = createRuffledLettuce();
            lettuce1.position.set(0, 0.21, 0.02);
            stack.add(lettuce1);

            if (variant === 'sausage') {
                const tomato1 = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.048, 28), matTomato);
                tomato1.position.set(-0.31, 0.24, 0.27);
                tomato1.castShadow = true;
                stack.add(tomato1);

                const tomato2 = tomato1.clone();
                tomato2.position.set(0.31, 0.24, 0.25);
                stack.add(tomato2);

                const beefPatty = createBeefPatty();
                beefPatty.position.set(0, 0.28, 0.02);
                stack.add(beefPatty);

                const sauceSeam = createSauceSeam(1.36, 0.96);
                sauceSeam.position.set(0, 0.55, 0.02);
                stack.add(sauceSeam);
            } else {
                const katsu = createKatsuPatty();
                katsu.position.set(0, 0.25, 0.02);
                stack.add(katsu);

                const slaw = createShreddedSlaw(1.38, 0.96, 707 + halfIdx * 31);
                slaw.position.set(0, 0.54, 0.02);
                stack.add(slaw);

                const sauceSeam = createSauceSeam(1.38, 0.96);
                sauceSeam.position.set(0, 0.57, 0.02);
                stack.add(sauceSeam);
            }

            // Upper lettuce layer & butter-toasted top bread slice
            const lettuce2 = createRuffledLettuce(1.52, 0.92);
            lettuce2.rotation.y = 0.08;
            lettuce2.position.set(0.02, 0.59, 0.03);
            stack.add(lettuce2);

            const breadTop = createBreadSlice(0.16, 1.56, 1.05, true);
            breadTop.position.y = 0.63;
            stack.add(breadTop);

            if (withBrandPick) {
                const pickGroup = new THREE.Group();
                const stick = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.011, 0.42, 12), matWood);
                stick.position.y = 0.21;
                pickGroup.add(stick);

                const badgeTex = makeBadgeTexture();
                const badgeMat = new THREE.MeshStandardMaterial({ map: badgeTex, roughness: 0.35 });
                const disc = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.24, 0.24, 0.024, 36),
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

        // Glazed ceramic serving plate anchored at y = 0
        const plateProfile = [
            new THREE.Vector2(0, 0),
            new THREE.Vector2(1.54, 0),
            new THREE.Vector2(1.8, 0.075),
            new THREE.Vector2(1.82, 0.125),
            new THREE.Vector2(1.68, 0.135),
            new THREE.Vector2(1.46, 0.052),
            new THREE.Vector2(0, 0.052),
        ];
        const plateGeo = new THREE.LatheGeometry(plateProfile, 64);
        const plateMat = new THREE.MeshPhysicalMaterial({
            color: 0xf7efe5,
            roughness: 0.28,
            clearcoat: 0.4,
            clearcoatRoughness: 0.25,
        });
        const plate = new THREE.Mesh(plateGeo, plateMat);
        plate.receiveShadow = true;
        scene.add(plate);

        const rimRing = new THREE.Mesh(
            new THREE.TorusGeometry(1.75, 0.017, 14, 72),
            new THREE.MeshStandardMaterial({ color: 0x2b1b12, roughness: 0.45 })
        );
        rimRing.rotation.x = Math.PI / 2;
        rimRing.position.y = 0.123;
        scene.add(rimRing);

        scene.add(createParchmentLiner());

        // Two clean V-arranged halves on plate
        const heroGroup = new THREE.Group();
        scene.add(heroGroup);

        function renderVariant(variant) {
            while (heroGroup.children.length > 0) {
                heroGroup.remove(heroGroup.children[0]);
            }
            const frontHalf = buildSandoHalf(variant, true, 0);
            frontHalf.position.set(-0.38, 0.064, 0.38);
            frontHalf.rotation.y = 0.32;
            heroGroup.add(frontHalf);

            const backHalf = buildSandoHalf(variant, false, 1);
            backHalf.position.set(0.55, 0.064, -0.32);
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

        renderer.render(scene, camera);
        canvas.style.opacity = '1';
        if (fallbackImg) fallbackImg.style.opacity = '0';
        if (hintBadge) hintBadge.classList.remove('hidden');

        let isStageVisible = true;
        if ('IntersectionObserver' in window) {
            const stageIo = new IntersectionObserver((entries) => {
                isStageVisible = entries.some((entry) => entry.isIntersecting);
            }, { threshold: 0.05 });
            stageIo.observe(stage);
        }

        const ro = new ResizeObserver(() => {
            const w = stage.clientWidth;
            const h = stage.clientHeight;
            if (!w || !h) return;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });
        ro.observe(stage);

        const clock = new THREE.Clock();
        function animate() {
            requestAnimationFrame(animate);
            if (!isStageVisible) return;
            if (!reducedMotion) {
                const t = clock.getElapsedTime();
                heroGroup.position.y = Math.sin(t * 1.45) * 0.016;
            }
            controls.update();
            renderer.render(scene, camera);
        }
        animate();
    }
</script>
@endpush
