const initializeAR = (canvas) => {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(50, canvas.clientWidth / canvas.clientHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    const geometry = new THREE.IcosahedronGeometry(1.4, 2);
    const material = new THREE.MeshStandardMaterial({
        color: 0x7c3aed,
        emissive: 0x0ff8ff,
        roughness: 0.35,
        metalness: 0.7,
        transparent: true,
        opacity: 0.95,
    });
    const mesh = new THREE.Mesh(geometry, material);
    const light = new THREE.PointLight(0x06b6d4, 1.5, 20);
    const rimLight = new THREE.PointLight(0xffffff, 0.7, 20);

    scene.add(mesh, light, rimLight);
    scene.add(new THREE.AmbientLight(0x666666, 0.9));
    mesh.position.set(0, 0.1, 0);
    camera.position.set(0, 0, 5);

    const onResize = () => {
        camera.aspect = canvas.clientWidth / canvas.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
    };

    const animate = () => {
        mesh.rotation.x += 0.008;
        mesh.rotation.y += 0.012;
        light.position.set(Math.sin(Date.now() * 0.001) * 4, 2, 5);
        rimLight.position.set(-4, 2, 5);
        renderer.render(scene, camera);
        requestAnimationFrame(animate);
    };

    renderer.setPixelRatio(window.devicePixelRatio);
    onResize();
    window.addEventListener('resize', onResize);
    animate();
};

const arCanvas = document.querySelector('#ar-canvas');

if (arCanvas) {
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/three@0.158.0/build/three.min.js';
    script.onload = () => initializeAR(arCanvas);
    document.head.appendChild(script);
}

    const menuToggle = document.querySelector('#menuToggle');
    const mobileMenu = document.querySelector('#mobileMenu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    }

    const userMenuBtn = document.querySelector('#userMenuBtn');
    const userMenu = document.querySelector('#userMenu');
    // user menu removed — header uses direct Dashboard link now
