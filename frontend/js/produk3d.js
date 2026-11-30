// Produk 3D: bentuk botol/kaleng dibuat dari siluet fotonya sendiri (diputar 360° = lathe),
// lalu foto HD-nya ditempel dari depan. Sisi belakang memakai foto yang sama, lebih gelap.
// Di sekitarnya ada gelembung soda 3D yang naik pelan dan menyembur saat pindah rasa.
import * as THREE from '../vendor/three.module.js';
import { RoomEnvironment } from '../vendor/RoomEnvironment.js';

const SEGMEN = 112;

function webgl2Ada() {
  try {
    const c = document.createElement('canvas');
    return !!c.getContext('webgl2');
  } catch {
    return false;
  }
}

/** Jari-jari per baris (dari profil.json) → geometri lathe dengan UV proyeksi dari depan. */
function geometriDariProfil(p, tinggi) {
  const n = p.r.length - 1;
  const titik = [new THREE.Vector2(0, -tinggi / 2)];
  for (let k = 0; k <= n; k++) {
    titik.push(new THREE.Vector2(Math.max(p.r[k] * tinggi, 0.0005), -tinggi / 2 + (k / n) * tinggi));
  }
  titik.push(new THREE.Vector2(0, tinggi / 2));
  const g = new THREE.LatheGeometry(titik, SEGMEN);

  const pos = g.attributes.position;
  const uv = g.attributes.uv;
  const warna = new Float32Array(pos.count * 3);
  for (let i = 0; i < pos.count; i++) {
    const x = pos.getX(i), y = pos.getY(i), z = pos.getZ(i);
    const px = p.sumbu + (x / tinggi) * p.h;
    uv.setXY(i, THREE.MathUtils.clamp(px / p.w, 0, 1), THREE.MathUtils.clamp((y + tinggi / 2) / tinggi, 0, 1));
    const r = Math.hypot(x, z);
    const depan = r > 1e-5 ? z / r : 1;
    const t = THREE.MathUtils.clamp((depan + 0.2) / 0.6, 0, 1);
    const c = 0.28 + 0.72 * t * t * (3 - 2 * t);
    warna[i * 3] = warna[i * 3 + 1] = warna[i * 3 + 2] = c;
  }
  uv.needsUpdate = true;
  g.setAttribute('color', new THREE.BufferAttribute(warna, 3));
  g.computeVertexNormals();
  return g;
}

export function bisa3D() {
  return webgl2Ada();
}

/**
 * @param {HTMLCanvasElement} kanvas
 * @param {Array} daftar rasa (urutan scene)
 * @param {object} profil isi data/profil.json
 * @param {(n:number)=>void} kemajuan dipanggil 0..1 saat tekstur dimuat
 */
export async function buatPanggung(kanvas, daftar, profil, kemajuan = () => {}) {
  const renderer = new THREE.WebGLRenderer({ canvas: kanvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.toneMapping = THREE.NoToneMapping;

  const scene = new THREE.Scene();
  const kamera = new THREE.PerspectiveCamera(22, 1, 0.1, 60);
  kamera.position.set(0, 0, 10);

  const pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
  pmrem.dispose();

  scene.add(new THREE.AmbientLight(0xffffff, 1.55));
  const kunci = new THREE.DirectionalLight(0xffffff, 1.1);
  kunci.position.set(-3, 4, 6);
  scene.add(kunci);
  const tepi = new THREE.DirectionalLight(0xfff3ee, 1.4);
  tepi.position.set(4, 1, -3);
  scene.add(tepi);

  // ---------- produk ----------
  const TINGGI = 2.8; // satuan dunia; dihitung ulang terhadap tinggi layar di ukuran()
  const loader = new THREE.TextureLoader();
  const anisotropi = renderer.capabilities.getMaxAnisotropy();
  const unik = [...new Set(daftar.map((r) => r.gambar))];
  let dimuat = 0;
  const tekstur = {};
  await Promise.all(unik.map((nama) => new Promise((ok) => {
    loader.load(`img/${nama}.webp`, (t) => {
      t.colorSpace = THREE.SRGBColorSpace;
      t.anisotropy = anisotropi;
      tekstur[nama] = t;
      kemajuan(++dimuat / unik.length);
      ok();
    }, undefined, () => { kemajuan(++dimuat / unik.length); ok(); });
  })));

  const objek = daftar.map((r) => {
    const p = profil[r.gambar];
    const grup = new THREE.Group();
    if (!p || !tekstur[r.gambar]) return { grup, bahan: null, tinggi: TINGGI };
    const bahan = new THREE.MeshPhysicalMaterial({
      map: tekstur[r.gambar],
      vertexColors: true,
      roughness: 0.34,
      metalness: 0.05,
      clearcoat: 1,
      clearcoatRoughness: 0.14,
      envMapIntensity: 0.55,
      transparent: true,
    });
    // Tinggi dunia mengikuti rasio foto supaya kaleng pendek tidak ikut ditarik setinggi botol.
    const tinggi = TINGGI * Math.min(1, (p.h / p.w) / 2.6 + 0.12);
    const mesh = new THREE.Mesh(geometriDariProfil(p, tinggi), bahan);
    grup.add(mesh);
    grup.visible = false;
    scene.add(grup);
    return { grup, bahan, tinggi };
  });

  // ---------- gelembung ----------
  const JUMLAH = 170;
  const bola = new THREE.SphereGeometry(1, 14, 10);
  const bahanBola = new THREE.MeshPhysicalMaterial({
    color: 0xffffff, roughness: 0.05, metalness: 0, transparent: true, opacity: 0.24, depthWrite: false,
    clearcoat: 1, envMapIntensity: 1.2,
  });
  const gelembung = new THREE.InstancedMesh(bola, bahanBola, JUMLAH);
  gelembung.instanceMatrix.setUsage(THREE.DynamicDrawUsage);
  const data = Array.from({ length: JUMLAH }, () => ({
    x: (Math.random() - 0.5) * 7,
    y: (Math.random() - 0.5) * 5,
    // Sebagian besar di belakang produk; yang di depan kecil saja supaya tidak menutupi kemasan.
    z: Math.random() < 0.8 ? -3.2 + Math.random() * 3 : 0.6 + Math.random() * 2,
    r: 0.008 + Math.random() ** 4 * 0.05,
    v: 0.12 + Math.random() * 0.35,
    goyang: Math.random() * Math.PI * 2,
  }));
  scene.add(gelembung);
  const m4 = new THREE.Matrix4();
  const q = new THREE.Quaternion();
  const s3 = new THREE.Vector3();
  const p3 = new THREE.Vector3();

  // ---------- ukuran ----------
  let lebar = 1, tinggiLayar = 1, skalaLayar = 1, geserX = 0, geserY = 0;
  function ukuran() {
    const r = kanvas.getBoundingClientRect();
    lebar = Math.max(1, r.width);
    tinggiLayar = Math.max(1, r.height);
    renderer.setSize(lebar, tinggiLayar, false);
    kamera.aspect = lebar / tinggiLayar;
    kamera.updateProjectionMatrix();
    const hDunia = 2 * kamera.position.z * Math.tan(THREE.MathUtils.degToRad(kamera.fov / 2));
    const hp = lebar < 720;
    // Produk mengisi ±74% tinggi layar di desktop, ±46% di HP (atas untuk nama, bawah untuk kalimat).
    skalaLayar = (hDunia * (hp ? 0.46 : 0.74)) / TINGGI;
    geserX = 0;
    geserY = hp ? hDunia * 0.025 : 0;
  }
  ukuran();

  // ---------- keadaan per frame ----------
  const keadaan = daftar.map(() => ({ tampak: 0, x: 0, y: 0, rx: 0, ry: 0, rz: 0, skala: 1 }));
  let semburan = 0;
  let aktif = true;
  let waktuLalu = performance.now();
  const kursor = { x: 0, y: 0, tx: 0, ty: 0 };
  const geraknyaPelan = window.matchMedia('(prefers-reduced-motion: reduce)');

  window.addEventListener('pointermove', (e) => {
    kursor.tx = (e.clientX / window.innerWidth - 0.5) * 2;
    kursor.ty = (e.clientY / window.innerHeight - 0.5) * 2;
  }, { passive: true });

  function render(sekarang) {
    if (!aktif) return;
    const dt = Math.min(0.05, (sekarang - waktuLalu) / 1000);
    waktuLalu = sekarang;
    const pelan = geraknyaPelan.matches;
    kursor.x += (kursor.tx - kursor.x) * 0.06;
    kursor.y += (kursor.ty - kursor.y) * 0.06;
    const t = sekarang / 1000;

    objek.forEach((o, i) => {
      const k = keadaan[i];
      if (!o.bahan) return;
      o.grup.visible = k.tampak > 0.002;
      if (!o.grup.visible) return;
      const ayun = pelan ? 0 : Math.sin(t * 0.9 + i) * 0.04;
      o.grup.position.set(geserX + k.x * skalaLayar, geserY + (k.y + ayun) * skalaLayar, 0);
      o.grup.rotation.set(
        k.rx + (pelan ? 0 : kursor.y * 0.08),
        k.ry + (pelan ? 0 : kursor.x * 0.22 + Math.sin(t * 0.5 + i) * 0.06),
        k.rz,
      );
      o.grup.scale.setScalar(skalaLayar * k.skala);
      o.bahan.opacity = k.tampak;
      o.bahan.depthWrite = k.tampak > 0.98;
    });

    semburan = Math.max(0, semburan - dt * 1.6);
    const laju = pelan ? 0 : 1 + semburan * 7;
    data.forEach((b, i) => {
      b.y += b.v * laju * dt;
      if (b.y > 2.8) { b.y = -2.8; b.x = (Math.random() - 0.5) * 7; }
      const r = b.z > 0.4 ? Math.min(b.r, 0.018) : b.r;
      const gx = pelan ? 0 : Math.sin(t * 1.3 + b.goyang) * 0.04;
      p3.set(b.x + gx, b.y, b.z);
      s3.setScalar(r * (1 + semburan * 0.6));
      m4.compose(p3, q, s3);
      gelembung.setMatrixAt(i, m4);
    });
    gelembung.instanceMatrix.needsUpdate = true;

    renderer.render(scene, kamera);
    requestAnimationFrame(render);
  }
  requestAnimationFrame(render);

  return {
    ukuran,
    /** Isi posisi/rotasi tiap produk (satuan: tinggi produk) untuk frame berikutnya. */
    atur(i, k) { Object.assign(keadaan[i], k); },
    sembur(kuat = 1) { semburan = Math.min(1.5, semburan + kuat); },
    warnaGelembung(hex, gelap) {
      bahanBola.color.set(gelap ? hex : 0xffffff);
      bahanBola.opacity = gelap ? 0.34 : 0.24;
    },
    jeda(ya) {
      if (ya === !aktif) return;
      aktif = !ya;
      if (aktif) { waktuLalu = performance.now(); requestAnimationFrame(render); }
    },
  };
}
