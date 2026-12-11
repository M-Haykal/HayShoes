import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

let scene, camera, renderer, controls, shoeGroup;
const partMaterials = {};
const gltfLoader = new GLTFLoader();

function initShoe3D(initialColors) {
    const container = document.getElementById('shoe-3d-canvas');
    if (!container || container.dataset.initialized === 'true') return;
    container.dataset.initialized = 'true';

    scene = new THREE.Scene();
    scene.background = new THREE.Color('#f5f5f7');

    const width = container.clientWidth || 600;
    const height = container.clientHeight || 440;

    camera = new THREE.PerspectiveCamera(38, width / height, 0.1, 100);
    camera.position.set(3.2, 1.8, 3.6);

    renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    container.appendChild(renderer.domElement);

    controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.minDistance = 2.2;
    controls.maxDistance = 6.5;
    controls.maxPolarAngle = Math.PI / 2 + 0.12;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 1.2;

    // Studio 3-Point Lighting
    const ambientLight = new THREE.AmbientLight('#ffffff', 0.9);
    scene.add(ambientLight);

    const keyLight = new THREE.DirectionalLight('#ffffff', 1.45);
    keyLight.position.set(4, 6, 4);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(1024, 1024);
    scene.add(keyLight);

    const fillLight = new THREE.DirectionalLight('#e5e5ea', 0.7);
    fillLight.position.set(-4, 3, -3);
    scene.add(fillLight);

    const rimLight = new THREE.DirectionalLight('#ffffff', 0.55);
    rimLight.position.set(0, 4, -5);
    scene.add(rimLight);

    // Soft Studio Floor Shadow Receiver
    const floor = new THREE.Mesh(
        new THREE.CircleGeometry(3.2, 64),
        new THREE.ShadowMaterial({ opacity: 0.14 })
    );
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -0.62;
    floor.receiveShadow = true;
    scene.add(floor);

    // Materials for the 4 Customizable Parts
    partMaterials.body = new THREE.MeshStandardMaterial({
        color: initialColors.body,
        roughness: 0.55,
        metalness: 0.06,
    });
    partMaterials.tongue = new THREE.MeshStandardMaterial({
        color: initialColors.tongue,
        roughness: 0.65,
        metalness: 0.04,
    });
    partMaterials.sole = new THREE.MeshStandardMaterial({
        color: initialColors.sole,
        roughness: 0.72,
        metalness: 0.05,
    });
    partMaterials.laces = new THREE.MeshStandardMaterial({
        color: initialColors.laces,
        roughness: 0.8,
        metalness: 0.02,
    });

    // Use the procedural model as the primary customizer asset. Each group uses
    // its own material, so color changes remain independent and predictable.
    shoeGroup = buildSneakerModel(partMaterials);
    scene.add(shoeGroup);

    window.addEventListener('resize', () => {
        if (!container || !renderer || !camera) return;
        const w = container.clientWidth;
        const h = container.clientHeight;
        if (w === 0 || h === 0) return;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    });

    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    animate();
}

function loadSampleShoe(initialColors) {
    gltfLoader.load(
        '/models/shoes/sample-shoe.glb',
        (gltf) => {
            const model = gltf.scene;
            const bounds = new THREE.Box3().setFromObject(model);
            const size = bounds.getSize(new THREE.Vector3());
            const center = bounds.getCenter(new THREE.Vector3());
            const largestDimension = Math.max(size.x, size.y, size.z) || 1;
            const scale = 2.8 / largestDimension;

            model.position.set(-center.x * scale, -center.y * scale, -center.z * scale);
            model.scale.setScalar(scale);
            model.rotation.y = -0.35;

            model.traverse((child) => {
                if (!child.isMesh) return;
                child.castShadow = true;
                child.receiveShadow = true;

                const material = child.material?.clone?.() || new THREE.MeshStandardMaterial({ color: initialColors.body });
                child.material = material;
                const meshName = `${child.name} ${material.name || ''}`.toLowerCase();
                const part = meshName.includes('sole') || meshName.includes('outsole')
                    ? 'sole'
                    : meshName.includes('lace') || meshName.includes('string')
                        ? 'laces'
                        : meshName.includes('tongue')
                            ? 'tongue'
                            : 'body';

                if (!partMaterials[part] || part === 'body') {
                    partMaterials[part] = material;
                }
            });

            scene.remove(shoeGroup);
            shoeGroup = model;
            scene.add(shoeGroup);

            // Apply the selected defaults to the imported model immediately.
            Object.entries(initialColors).forEach(([part, color]) => {
                if (partMaterials[part]) partMaterials[part].color.set(color);
            });
        },
        undefined,
        (error) => {
            console.warn('Sample shoe GLB could not be loaded; using procedural fallback.', error);
        }
    );
}

function buildSneakerModel(mats) {
    const group = new THREE.Group();

    // 1. SOLE (Midsole + Heel Cushion)
    const soleGroup = new THREE.Group();
    const soleShape = new THREE.Shape();
    soleShape.moveTo(-1.35, -0.34);
    soleShape.quadraticCurveTo(-1.42, 0, -1.32, 0.34);
    soleShape.lineTo(0.85, 0.40);
    soleShape.quadraticCurveTo(1.42, 0.36, 1.46, 0.0);
    soleShape.quadraticCurveTo(1.42, -0.36, 0.85, -0.40);
    soleShape.closePath();

    const soleGeo = new THREE.ExtrudeGeometry(soleShape, {
        depth: 0.24,
        bevelEnabled: true,
        bevelThickness: 0.05,
        bevelSize: 0.04,
        bevelSegments: 5,
    });
    soleGeo.rotateX(Math.PI / 2);
    const midsole = new THREE.Mesh(soleGeo, mats.sole);
    midsole.position.y = -0.32;
    midsole.castShadow = true;
    midsole.receiveShadow = true;
    soleGroup.add(midsole);

    const heelPod = new THREE.Mesh(
        new THREE.CylinderGeometry(0.42, 0.45, 0.22, 32),
        mats.sole
    );
    heelPod.position.set(-0.92, -0.42, 0);
    heelPod.scale.set(1.15, 1, 0.92);
    heelPod.castShadow = true;
    soleGroup.add(heelPod);

    // Distinct outsole tread makes the bottom read as a real sneaker sole.
    for (let i = -4; i <= 4; i++) {
        const tread = new THREE.Mesh(
            new THREE.BoxGeometry(0.18, 0.045, 0.48),
            mats.sole
        );
        tread.position.set(i * 0.24, -0.53, 0);
        tread.rotation.y = i % 2 === 0 ? 0.12 : -0.12;
        tread.castShadow = true;
        soleGroup.add(tread);
    }
    group.add(soleGroup);

    // 2. BODY / UPPER (Vamp + Toe Box + Heel Counter + Side Panels)
    const bodyGroup = new THREE.Group();
    const upperGeo = new THREE.BoxGeometry(2.15, 0.62, 0.82, 16, 8, 8);
    const pos = upperGeo.attributes.position;
    for (let i = 0; i < pos.count; i++) {
        const x = pos.getX(i);
        const y = pos.getY(i);
        const z = pos.getZ(i);
        if (x > 0.25 && y > 0) {
            pos.setY(i, y * (1 - (x - 0.25) * 0.48));
        }
        const zScale = x > 0.6 ? 0.82 : 1.0;
        pos.setZ(i, z * zScale);
    }
    upperGeo.computeVertexNormals();
    const upperMesh = new THREE.Mesh(upperGeo, mats.body);
    upperMesh.position.set(-0.08, 0.02, 0);
    upperMesh.castShadow = true;
    bodyGroup.add(upperMesh);

    const toeMesh = new THREE.Mesh(new THREE.SphereGeometry(0.42, 32, 24), mats.body);
    toeMesh.position.set(0.95, -0.14, 0);
    toeMesh.scale.set(1.25, 0.56, 0.94);
    toeMesh.castShadow = true;
    bodyGroup.add(toeMesh);

    const heelMesh = new THREE.Mesh(new THREE.CylinderGeometry(0.40, 0.42, 0.72, 32), mats.body);
    heelMesh.position.set(-0.94, 0.12, 0);
    heelMesh.scale.set(1.08, 1, 0.96);
    heelMesh.castShadow = true;
    bodyGroup.add(heelMesh);

    [-1, 1].forEach((side) => {
        const panel = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.36, 0.06), mats.body);
        panel.position.set(-0.18, 0.02, side * 0.41);
        panel.rotation.z = -0.08;
        panel.castShadow = true;
        bodyGroup.add(panel);
    });

    // A contrasting side stripe gives the upper a recognizable sneaker profile.
    const sideStripeMaterial = new THREE.MeshStandardMaterial({
        color: '#ffffff',
        roughness: 0.48,
        metalness: 0.02,
    });
    [-1, 1].forEach((side) => {
        const stripe = new THREE.Mesh(new THREE.BoxGeometry(0.92, 0.07, 0.025), sideStripeMaterial);
        stripe.position.set(-0.2, 0.12, side * 0.445);
        stripe.rotation.z = -0.22;
        stripe.castShadow = true;
        bodyGroup.add(stripe);
    });
    group.add(bodyGroup);

    // 3. TONGUE (Lidah Sepatu)
    const tongueGroup = new THREE.Group();
    const tongueMesh = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.14, 0.50), mats.tongue);
    tongueMesh.position.set(-0.02, 0.38, 0);
    tongueMesh.rotation.z = 0.58;
    tongueMesh.castShadow = true;
    tongueGroup.add(tongueMesh);

    const tongueTop = new THREE.Mesh(
        new THREE.CylinderGeometry(0.24, 0.24, 0.14, 24),
        mats.tongue
    );
    tongueTop.rotation.x = Math.PI / 2;
    tongueTop.rotation.z = 0.58;
    tongueTop.position.set(-0.28, 0.56, 0);
    tongueTop.scale.set(1, 0.5, 1.04);
    tongueTop.castShadow = true;
    tongueGroup.add(tongueTop);
    group.add(tongueGroup);

    // 4. LACES (Tali Sepatu)
    const lacesGroup = new THREE.Group();
    const lacePositions = [
        { x: 0.42, y: 0.14 },
        { x: 0.26, y: 0.22 },
        { x: 0.10, y: 0.30 },
        { x: -0.06, y: 0.38 },
        { x: -0.22, y: 0.45 },
    ];

    lacePositions.forEach((p) => {
        [-1, 1].forEach((side) => {
            const eyelet = new THREE.Mesh(
                new THREE.TorusGeometry(0.035, 0.012, 8, 16),
                mats.laces
            );
            eyelet.position.set(p.x, p.y, side * 0.22);
            eyelet.rotation.x = Math.PI / 2;
            lacesGroup.add(eyelet);
        });

        const bar = new THREE.Mesh(new THREE.CylinderGeometry(0.024, 0.024, 0.52, 12), mats.laces);
        bar.rotation.x = Math.PI / 2;
        bar.position.set(p.x, p.y, 0);
        bar.castShadow = true;
        lacesGroup.add(bar);

        const cross = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 0.54, 10), mats.laces);
        cross.rotation.x = Math.PI / 2;
        cross.rotation.y = 0.25;
        cross.position.set(p.x - 0.05, p.y + 0.02, 0);
        lacesGroup.add(cross);
    });

    [-1, 1].forEach((side) => {
        const loop = new THREE.Mesh(new THREE.TorusGeometry(0.08, 0.018, 10, 24), mats.laces);
        loop.position.set(-0.24, 0.50, side * 0.09);
        loop.rotation.y = side * 0.5;
        loop.rotation.x = 0.4;
        lacesGroup.add(loop);
    });
    group.add(lacesGroup);

    group.rotation.y = -0.35;
    return group;
}

window.shoeCustomizer = function (defaults) {
    return {
        activePart: 'body',
        autoRotate: true,
        selectedSize: 42,
        orderConfirmed: false,
        defaults: { ...defaults },
        colors: { ...defaults },
        parts: [
            { key: 'body', label: 'Badan' },
            { key: 'tongue', label: 'Lidah' },
            { key: 'sole', label: 'Sol' },
            { key: 'laces', label: 'Tali' },
        ],
        swatches: [
            { name: 'Obsidian', hex: '#1d1d1f' },
            { name: 'Pure White', hex: '#ffffff' },
            { name: 'Chalk', hex: '#f5f5f7' },
            { name: 'Graphite', hex: '#48484a' },
            { name: 'Silver', hex: '#d2d2d7' },
            { name: 'Sand', hex: '#d6cfc7' },
            { name: 'Crimson', hex: '#b8332a' },
            { name: 'Forest', hex: '#2b4c3f' },
        ],
        sizes: [38, 39, 40, 41, 42, 43, 44],

        get activePartLabel() {
            const found = this.parts.find((p) => p.key === this.activePart);
            return found ? found.label : '';
        },

        init() {
            this.$nextTick(() => {
                initShoe3D(this.colors);
            });
        },

        setPartColor(part, hex) {
            this.colors[part] = hex;
            this.orderConfirmed = false;
            if (partMaterials[part]) {
                partMaterials[part].color.set(hex);
            }
        },

        resetColors() {
            Object.keys(this.defaults).forEach((key) => {
                this.setPartColor(key, this.defaults[key]);
            });
        },

        toggleAutoRotate() {
            this.autoRotate = !this.autoRotate;
            if (controls) {
                controls.autoRotate = this.autoRotate;
            }
        },

        resetCamera() {
            if (camera && controls) {
                camera.position.set(3.2, 1.8, 3.6);
                controls.target.set(0, 0, 0);
                controls.update();
            }
        },
    };
};
