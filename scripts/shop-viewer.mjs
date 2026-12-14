import * as T from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { HDRLoader } from 'three/addons/loaders/HDRLoader.js';
// Blender mesh names identify the moving assemblies and their finishes.
// Positions are in glTF coordinates (Y up). All motion is user initiated.
export async function createViewer(ui, showPhoto, unavailable) {
  const $ = (s) => ui.querySelector(s),
    canvas = $('canvas'),
    slider = $('input'),
    film = $('.film'),
    assembly = $('.assembly'),
    expand = $('.expand');
  const swatches = [...ui.querySelectorAll('.colors button')];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');

  const context = canvas.getContext('webgl2', {
    antialias: true,
    alpha: false,
    powerPreference: 'low-power',
  });
  if (!context) throw new Error('WebGL 2 unavailable');
  const renderer = new T.WebGLRenderer({ canvas, context, antialias: true, alpha: false });
  const resource = (name) => {
    const url = new URL(name, import.meta.url);
    url.search = new URL(import.meta.url).search;
    return url.href;
  };
  renderer.toneMapping = T.ACESFilmicToneMapping;
  const [asset, env] = await Promise.all([
    new GLTFLoader().loadAsync(resource('Leuchte.glb')),
    new HDRLoader().loadAsync(resource('studio.hdr')),
  ]).catch((error) => {
    renderer.dispose();
    throw error;
  });
  const scene = new T.Scene(),
    camera = new T.PerspectiveCamera(24, 1, 0.05, 60);
  env.mapping = T.EquirectangularReflectionMapping;
  scene.environment = env;
  scene.environmentRotation.y = 1.5;
  const lamp = asset.scene;
  scene.add(lamp);
  const parts = [];
  let lacquer, opal;
  lamp.traverse((m) => {
    if (!m.isMesh) return;
    if (m.material.name === 'Lack') {
      if (!lacquer)
        lacquer = new T.MeshPhysicalMaterial({
          color: 0xff5707,
          metalness: 0.27,
          roughness: 0.29,
          clearcoat: 0.58,
          clearcoatRoughness: 0.085,
        });
      m.material = lacquer;
    }
    if (m.material.name === 'Opal') opal = m.material;
    parts.push({ m, y: m.position.y, z: m.position.z });
  });
  const lip = new T.Mesh(
    new T.TorusGeometry(1.134, 0.026, 12, 120),
    new T.MeshStandardMaterial({ color: 0xffe6c6, roughness: 0.46 }),
  );
  lip.rotation.x = Math.PI / 2;
  lamp.add(lip);
  const base = lamp.getObjectByName('Sockel');
  base.material = lacquer.clone();
  base.material.userData.lightLevel = { value: 0 };
  base.material.onBeforeCompile = (shader) => {
    shader.uniforms.lightLevel = base.material.userData.lightLevel;
    shader.vertexShader =
      'varying float axial;\n' +
      shader.vertexShader.replace('#include <begin_vertex>', '#include <begin_vertex>\n axial=position.y;');
    shader.fragmentShader =
      'varying float axial; uniform float lightLevel;\n' +
      shader.fragmentShader.replace(
        '#include <emissivemap_fragment>',
        `#include <emissivemap_fragment>
    totalEmissiveRadiance+= lightLevel*vec3(1.,.35,.04)*(1.22*pow(clamp(axial/1.08,0.,1.),6.)+.08)*(.42+.75*diffuseColor.r);`,
      );
  };
  const fill = new T.HemisphereLight(0xfff7f0, 0x704128, 0.7),
    key = new T.DirectionalLight(0xffe6c6, 2.1);
  key.position.set(-5, 5, 3);
  const glow = new T.PointLight(0xffad48, 1, 3.8, 1.8);
  scene.add(fill, key, glow);
  // The ground plane is reconstructed from camera rays, so the contact
  // shadow, grain and pool of light stay in place as the camera orbits.
  const uniforms = {
    power: { value: 0 },
    lift: { value: 0 },
    eye: { value: new T.Vector3() },
    forward: { value: new T.Vector3() },
    right: { value: new T.Vector3() },
    up: { value: new T.Vector3() },
    offset: { value: new T.Vector2() },
    aspect: { value: 1 },
  };
  const studio = new T.Mesh(
    new T.PlaneGeometry(2, 2),
    new T.ShaderMaterial({
      uniforms,
      depthWrite: false,
      depthTest: false,
      vertexShader: `varying vec2 coord;
    void main(){coord=position.xy;gl_Position=vec4(position.xy,0.,1.);}`,
      fragmentShader: `varying vec2 coord;
  uniform float power,lift,aspect;
  uniform vec3 eye,forward,right,up;
  uniform vec2 offset;
  float random(vec2 p){return fract(sin(dot(mod(p,1000.),vec2(12.9898,78.233)))*43758.5453);}
  float noise(vec2 p){vec2 i=floor(p),f=fract(p); f=f*f*(3.-2.*f); return mix(mix(random(i),random(i+vec2(1,0)),f.x),mix(random(i+vec2(0,1)),random(i+1.),f.x),f.y);}
  void main(){
    vec2 uv=coord-offset;
    vec3 ray=forward+.21255656*(right*uv.x*aspect+up*uv.y);
    vec3 p=eye+ray*eye.y/max(.0001,-ray.y);
    vec2 q=vec2(dot(p,right),dot(p,normalize(vec3(forward.x,0.,forward.z))));
    float d=length(q);
    float wall=smoothstep(3.,7.,d);
    float sun=smoothstep(-.4,.15,coord.x*.46+coord.y-.4);
    vec3 day=mix(vec3(.92,.836,.737),vec3(.69,.58,.465),.48*sun+.34*wall+.15*coord.x);
    vec3 night=mix(vec3(.245,.14,.098),vec3(.07,.065,.09),.55*wall+.20+.23*coord.y);
    vec3 col=mix(day,night,power);
    float grain=random(gl_FragCoord.xy)-.5;
    float tex=noise(q*55.)*.02+noise(q*180.)*.03+noise(q*6.)*.01;
    col+=(tex-.03)*(1.-wall)*(.98-.6*power);
    float shade=1.-smoothstep(.72,1.28+lift*.5,length((q-vec2(1.33+lift,.7))*vec2(.73,1.)));
    float stem=1.-smoothstep(.31,.52,length(q-vec2(.88,.46)*clamp(dot(q,vec2(.88,.46)),0.,1.)));
    col*=1.-(1.-power)*.27*max(shade,stem);
    col+=pow(power,1.5)*vec3(1.,.64,.285)*(1.21*exp(-d*d*.67)+.1*exp(-d*.8));
    col+=vec3(.13,.044,.005)*exp(-d*2.4);
    col*=1.-.72*exp(-max(d-.394,0.)*19.)-.17*exp(-max(d-.4,0.)*3.);
    col*=1.-.075*dot(coord,coord);
    col+=grain*.024;
    gl_FragColor=vec4(col,1.);
  }`,
    }),
  );
  studio.renderOrder = -10;
  studio.frustumCulled = false;
  scene.add(studio);
  // Camera azimuth, elevation, light power, exploded view, zoom, finish.
  const state = { a: 0.38, h: 0.165, p: 0.15, e: 0, z: 1, c: 0 },
    goal = { ...state };
  const palette = [0xff5205, 0xf4deaf, 0x164637, 0x8e1220].map((c) => new T.Color(c));
  let width,
    height,
    raf = 0,
    prev = 0,
    playing = false,
    start = 0,
    pointer = null,
    spin = 0,
    big = false,
    visible = true;
  const color = palette[0].clone();
  function render() {
    const { a, p, e, z } = state;
    const h = Math.max(0.015, state.h - 0.14 * p * (1 - e));
    const ratio = width / height,
      landscape = big && height < 500 && ratio > 1.3;
    const span = (Math.max(3.62, 2.94 / ratio) * (1 + 0.47 * e + Math.max(0, 480 - height) / 900)) / z;
    const radius = span / 0.42511312;
    const cy = 0.94 + 0.75 * e;
    const dx = landscape ? 0.21 : 0,
      dy = landscape ? 0 : Math.min(0.12, Math.max(0.045, 55 / height));
    camera.aspect = ratio;
    camera.setViewOffset(width, height, width * dx, height * dy, width, height);
    camera.position.set(
      radius * Math.sin(a) * Math.cos(h),
      cy + radius * Math.sin(h),
      radius * Math.cos(a) * Math.cos(h),
    );
    camera.lookAt(0, cy, 0);
    camera.updateMatrixWorld();
    uniforms.eye.value.copy(camera.position);
    camera.getWorldDirection(uniforms.forward.value);
    uniforms.right.value.setFromMatrixColumn(camera.matrixWorld, 0);
    uniforms.up.value.setFromMatrixColumn(camera.matrixWorld, 1);
    uniforms.aspect.value = ratio;
    uniforms.offset.value.set(-dx * 2, dy * 2);
    uniforms.lift.value = e;
    uniforms.power.value = p;
    scene.environmentIntensity = 1.02 - 0.82 * p;
    key.intensity = 2.15 * (1 - p);
    fill.intensity = 0.63 - 0.43 * p;
    renderer.toneMappingExposure = 1.04 - 0.16 * p;
    glow.position.set(0, 1.065 + e * 0.72, 0);
    glow.intensity = 0.45 * p;
    base.material.userData.lightLevel.value = p * (1 - e * 0.85);
    base.material.color.copy(color);
    lip.position.y = 1.077 + 1.52 * e;
    lip.material.emissive.set(0xff9d2b).multiplyScalar(p * 5 * (1 - e));
    opal.emissive.set(0xffae4b).multiplyScalar(p * 4.4);
    lacquer.color.copy(color);
    for (const { m, y, z: base } of parts) {
      if (m.name.startsWith('Haube')) m.position.y = y + e * 1.52;
      if (m.name.startsWith('Glas')) m.position.y = y + e * 0.72;
      if (m.name === 'Skala') {
        m.position.x = 0.082 * Math.sin((p - 0.5) * 4.2);
        m.position.y = 0.355 + 0.082 * Math.cos((p - 0.5) * 4.2);
      }
      if (['Skala', 'Regler'].includes(m.name)) m.position.z = base + 0.18 * e;
    }
    renderer.render(scene, camera);
  }
  function tick(t) {
    raf = 0;
    if (!visible || ui.hidden) return;
    let dt = prev ? Math.min(0.08, (t - prev) / 1000) : 0.016;
    prev = t;
    if (playing) shot(Math.max(0, t - start) / 1000);
    let more = false;
    if (!pointer && Math.abs(spin) > 0.005) {
      goal.a += spin * dt;
      spin *= Math.exp(-5 * dt);
      more = true;
    }
    const k = reduced.matches || playing ? 1 : 1 - Math.exp(-dt * (pointer ? 35 : 10));
    for (let n of ['a', 'h', 'p', 'e', 'z']) {
      state[n] += (goal[n] - state[n]) * k;
      if (Math.abs(goal[n] - state[n]) > 0.0003) more = true;
      else state[n] = goal[n];
    }
    color.lerp(palette[goal.c], k);
    if (Math.abs(color.r - palette[goal.c].r) + Math.abs(color.g - palette[goal.c].g) > 0.001) more = true;
    render();
    if (more || playing) wake();
    else prev = 0;
  }
  function wake() {
    if (!raf && visible) raf = requestAnimationFrame(tick);
  }
  function resize() {
    if (ui.hidden || !ui.clientWidth || !ui.clientHeight) return;
    width = ui.clientWidth;
    height = ui.clientHeight;
    const scale = Math.min(devicePixelRatio, 2, Math.sqrt(1050000 / (width * height)));
    renderer.setSize(Math.round(width * scale), Math.round(height * scale), false);
    wake();
  }
  function stop() {
    playing = false;
    film.classList.remove('playing');
    film.querySelector('span').textContent = 'Film starten';
    spin = 0;
  }
  function updateLiftLabel(on) {
    if (assembly.getAttribute('aria-pressed') === String(on)) return;
    assembly.setAttribute('aria-pressed', String(on));
    assembly.querySelector('span').textContent = on ? 'Zusammenbauen' : 'Aufbau';
  }
  function setLift(on) {
    goal.e = +on;
    updateLiftLabel(on);
  }
  let intro;
  function shot(t) {
    const frames = [
      intro,
      [2.5, -0.88, 0.59, 0.08, 0, 1.2],
      [5, 0.32, 0.13, 0.98, 0, 1.03],
      [7.6, 1.78, 0.24, 0.63, 1, 0.98],
      [10.6, 4.26, 0.43, 0.38, 1, 1],
      [13, 5.92, 0.1, 1, 0, 1.06],
      [15, Math.PI * 2 + 0.38, 0.165, 0.15, 0, 1],
    ];
    let j = frames.findIndex((x) => x[0] > t);
    if (j < 0) {
      stop();
      goal.a = Math.PI * 2 + 0.38;
      goal.h = 0.165;
      goal.p = 0.15;
      goal.z = 1;
      setLift(false);
      slider.value = 15;
      return;
    }
    let l = frames[j - 1],
      r = frames[j],
      v = (t - l[0]) / (r[0] - l[0]);
    v = v * v * (3 - 2 * v);
    ['a', 'h', 'p', 'e', 'z'].forEach((n, i) => (goal[n] = T.MathUtils.lerp(l[i + 1], r[i + 1], v)));
    slider.value = Math.round(goal.p * 100);
    updateLiftLabel(goal.e > 0.5);
  }
  function interrupt() {
    if (playing) {
      stop();
      setLift(goal.e > 0.5);
      goal.z = 1;
    }
    spin = 0;
  }
  film.onclick = () => {
    if (playing) {
      interrupt();
      wake();
      return;
    }
    intro = [0, state.a % (Math.PI * 2), state.h, state.p, state.e, state.z];
    spin = 0;
    start = performance.now();
    playing = true;
    film.classList.add('playing');
    film.querySelector('span').textContent = 'Stopp';
    wake();
  };
  assembly.onclick = () => {
    interrupt();
    setLift(!goal.e);
    goal.h = goal.e ? 0.27 : 0.165;
    goal.a += goal.e ? 0.38 : -0.38;
    wake();
  };
  slider.oninput = () => {
    interrupt();
    goal.p = slider.value / 100;
    wake();
  };
  swatches.forEach(
    (s, i) =>
      (s.onclick = () => {
        interrupt();
        goal.c = i;
        swatches.forEach((b) => b.setAttribute('aria-pressed', String(b === s)));
        $('.names span').textContent = s.getAttribute('aria-label');
        wake();
      }),
  );
  canvas.onpointerdown = (ev) => {
    interrupt();
    canvas.setPointerCapture(ev.pointerId);
    pointer = { x: ev.clientX, y: ev.clientY, t: ev.timeStamp, id: ev.pointerId };
    wake();
  };
  canvas.onpointermove = (ev) => {
    if (!pointer || ev.pointerId !== pointer.id) return;
    let da = (-(ev.clientX - pointer.x) * 5) / width;
    goal.a += da;
    goal.h = T.MathUtils.clamp(goal.h + ((ev.clientY - pointer.y) * 2) / height, 0.045, 0.93);
    spin = reduced.matches
      ? 0
      : T.MathUtils.clamp((da * 1000) / Math.max(8, ev.timeStamp - pointer.t), -4, 4);
    pointer.x = ev.clientX;
    pointer.y = ev.clientY;
    pointer.t = ev.timeStamp;
    wake();
  };
  canvas.onlostpointercapture = (ev) => {
    if (pointer && ev.timeStamp - pointer.t > 100) spin = 0;
    pointer = null;
    wake();
  };
  canvas.onkeydown = (ev) => {
    if (!ev.key.startsWith('Arrow')) return;
    ev.preventDefault();
    interrupt();
    goal.a += ev.key === 'ArrowRight' ? 0.36 : ev.key === 'ArrowLeft' ? -0.36 : 0;
    goal.h = T.MathUtils.clamp(
      goal.h + (ev.key === 'ArrowUp' ? 0.12 : ev.key === 'ArrowDown' ? -0.12 : 0),
      0.045,
      0.93,
    );
    wake();
  };

  const home = ui.parentElement;
  const dialog = home.querySelector('dialog');
  const photoButton = $('.photo');
  function close() {
    big = false;
    ui.classList.remove('big');
    home.insertBefore(ui, dialog);
    expand.setAttribute('aria-label', 'Großansicht öffnen');
    if (!ui.hidden) expand.focus({ preventScroll: true });
    resize();
  }
  dialog.addEventListener('close', close);
  expand.onclick = () => {
    if (dialog.open) {
      dialog.close();
      return;
    }
    big = true;
    ui.classList.add('big');
    dialog.append(ui);
    expand.setAttribute('aria-label', 'Großansicht schließen');
    dialog.showModal();
    expand.focus({ preventScroll: true });
    resize();
  };
  photoButton.onclick = () => {
    if (dialog.open) dialog.close();
    showPhoto();
  };
  function pause() {
    interrupt();
    cancelAnimationFrame(raf);
    pointer = null;
    prev = raf = 0;
  }
  function show(focus) {
    resize();
    render();
    if (!reduced.matches && visible && !document.hidden) film.click();
    if (focus) film.focus({ preventScroll: true });
  }
  new ResizeObserver(resize).observe(ui);
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible || dialog.open) {
      visible = true;
      wake();
    } else pause();
  }).observe(home);
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) pause();
  });
  reduced.addEventListener('change', () => {
    if (reduced.matches) interrupt();
  });
  canvas.addEventListener(
    'webglcontextlost',
    () => {
      if (dialog.open) dialog.close();
      pause();
      renderer.dispose();
      unavailable();
    },
    { once: true },
  );
  return { show, pause };
}
