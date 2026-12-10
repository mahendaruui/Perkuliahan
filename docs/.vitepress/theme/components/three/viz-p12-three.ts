/* Three.js isometric 3D stage for the Visualisasi Data P12 canvas. */

type V3 = [number, number, number]

export type P12Stage = {
  setStep: (index: number) => void
  setPaused: (paused: boolean) => void
  replay: () => void
  resize: () => void
  dispose: () => void
}

const COLORS = {
  ink: 0x2f2b26,
  ink2: 0x55504a,
  cream: 0xfbf6ee,
  paper: 0xf4ebe0,
  raw: 0xa9a2b6,
  rawDark: 0x817a72,
  process: 0x4f9fda,
  processDark: 0x2f74a8,
  output: 0xe0a52e,
  outputDark: 0xa9741b,
  danger: 0xdd7048,
  dangerDark: 0xa94a2b,
  violet: 0xb9a5da,
  green: 0x86bd63,
  greenDark: 0x598b41,
  blueSoft: 0xbcd8ee,
  goldSoft: 0xf0d489,
  redSoft: 0xefb39c,
}

function clamp(value: number, min: number, max: number) {
  return Math.max(min, Math.min(max, value))
}

function easeOut(value: number) {
  const t = clamp(value, 0, 1)
  return 1 - Math.pow(1 - t, 3)
}

function hash(n: number) {
  const x = Math.sin(n * 12.9898 + 78.233) * 43758.5453
  return x - Math.floor(x)
}

export function createP12Stage(canvas: HTMLCanvasElement, THREE: any): P12Stage {
  const C = COLORS
  const renderer = new THREE.WebGLRenderer({
    canvas,
    antialias: true,
    alpha: true,
    powerPreference: 'high-performance',
  })
  renderer.setPixelRatio(Math.min(2, window.devicePixelRatio || 1))
  renderer.setClearColor(0x000000, 0)
  renderer.shadowMap.enabled = true
  renderer.shadowMap.type = THREE.PCFSoftShadowMap
  if ('outputEncoding' in renderer) renderer.outputEncoding = THREE.sRGBEncoding

  const scene = new THREE.Scene()
  const camera = new THREE.OrthographicCamera(-8, 8, 6.5, -6.5, 0.1, 120)
  const root = new THREE.Group()
  scene.add(root)

  // Ground / drawing surface
  const ground = new THREE.Mesh(
    new THREE.PlaneGeometry(60, 60),
    new THREE.MeshStandardMaterial({ color: 0xf7efe2, roughness: 1, metalness: 0 }),
  )
  ground.rotation.x = -Math.PI / 2
  ground.position.y = -0.02
  ground.receiveShadow = true
  scene.add(ground)

  const grid = new THREE.GridHelper(30, 30, 0xd7cbb9, 0xe7ddd0)
  grid.position.y = 0
  const gridMat = grid.material as any
  gridMat.transparent = true
  gridMat.opacity = 0.3
  scene.add(grid)

  // Lights
  scene.add(new THREE.AmbientLight(0xfff8ee, 0.66))
  const key = new THREE.DirectionalLight(0xfff4e2, 0.78)
  key.position.set(8, 15, 10)
  key.castShadow = true
  key.shadow.mapSize.width = 2048
  key.shadow.mapSize.height = 2048
  key.shadow.camera.left = -14
  key.shadow.camera.right = 14
  key.shadow.camera.top = 14
  key.shadow.camera.bottom = -14
  key.shadow.camera.near = 1
  key.shadow.camera.far = 40
  scene.add(key)
  const fill = new THREE.DirectionalLight(0xcfe0ff, 0.28)
  fill.position.set(-8, 6, -8)
  scene.add(fill)

  const animated: any[] = []
  let running = true
  let paused = false
  let raf = 0
  let last = performance.now()
  let elapsed = 0
  let intro = 0
  let step = 0

  const target = new THREE.Vector3(0, 2.2, 0)
  const goal = new THREE.Vector3(0, 2.2, 0)
  let zoom = 1
  let goalZoom = 1
  let baseZoom = 1
  let yaw = Math.PI / 4
  let pitch = 0.56
  let drag: { x: number; y: number; yaw: number; pitch: number } | null = null

  function material(color: number, extra: any = {}) {
    return new THREE.MeshStandardMaterial({
      color,
      roughness: 0.82,
      metalness: 0.02,
      flatShading: true,
      ...extra,
    })
  }

  function disposeObject(object: any) {
    object.traverse((child: any) => {
      if (child.geometry) child.geometry.dispose()
      if (child.material) {
        const mats = Array.isArray(child.material) ? child.material : [child.material]
        mats.forEach((mat: any) => {
          if (mat.map) mat.map.dispose()
          mat.dispose()
        })
      }
    })
  }

  function clearRoot() {
    for (const child of [...root.children]) {
      root.remove(child)
      disposeObject(child)
    }
    animated.length = 0
  }

  function box(w: number, h: number, d: number, color: number, x: number, y: number, z: number, edge = true) {
    const geometry = new THREE.BoxGeometry(w, h, d)
    const mesh = new THREE.Mesh(geometry, material(color))
    mesh.position.set(x, y, z)
    mesh.castShadow = true
    mesh.receiveShadow = true
    if (edge) {
      const outline = new THREE.LineSegments(
        new THREE.EdgesGeometry(geometry),
        new THREE.LineBasicMaterial({ color: C.ink, transparent: true, opacity: 0.55 }),
      )
      mesh.add(outline)
    }
    root.add(mesh)
    return mesh
  }

  function sphere(r: number, color: number, x: number, y: number, z: number) {
    const mesh = new THREE.Mesh(new THREE.SphereGeometry(r, 14, 10), material(color))
    mesh.position.set(x, y, z)
    mesh.castShadow = true
    mesh.receiveShadow = true
    const outline = new THREE.Mesh(
      new THREE.SphereGeometry(r * 1.14, 14, 10),
      new THREE.MeshBasicMaterial({ color: C.ink, side: THREE.BackSide }),
    )
    outline.renderOrder = -1
    mesh.add(outline)
    root.add(mesh)
    return mesh
  }

  function cylinder(rt: number, rb: number, h: number, color: number, x: number, y: number, z: number, segments = 16) {
    const mesh = new THREE.Mesh(new THREE.CylinderGeometry(rt, rb, h, segments), material(color))
    mesh.position.set(x, y, z)
    mesh.castShadow = true
    mesh.receiveShadow = true
    root.add(mesh)
    return mesh
  }

  function line(points: V3[], color: number, opacity = 1, dashed = false) {
    const geometry = new THREE.BufferGeometry().setFromPoints(points.map(([x, y, z]) => new THREE.Vector3(x, y, z)))
    const mat = dashed
      ? new THREE.LineDashedMaterial({ color, dashSize: 0.16, gapSize: 0.12, transparent: true, opacity })
      : new THREE.LineBasicMaterial({ color, transparent: true, opacity })
    const shape = new THREE.Line(geometry, mat)
    if (dashed) shape.computeLineDistances()
    root.add(shape)
    return shape
  }

  function tube(points: V3[], color: number, radius = 0.045) {
    const curve = new THREE.CatmullRomCurve3(points.map(([x, y, z]) => new THREE.Vector3(x, y, z)))
    const mesh = new THREE.Mesh(new THREE.TubeGeometry(curve, 48, radius, 6, false), material(color))
    mesh.castShadow = true
    root.add(mesh)
    return mesh
  }

  function arrow(from: V3, to: V3, color: number, radius = 0.035) {
    const a = new THREE.Vector3(...from)
    const b = new THREE.Vector3(...to)
    const dir = b.clone().sub(a)
    const len = dir.length()
    if (len < 0.001) return
    const shaft = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, len, 8), material(color))
    shaft.position.copy(a).add(b).multiplyScalar(0.5)
    shaft.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), dir.clone().normalize())
    shaft.castShadow = true
    root.add(shaft)
    const head = new THREE.Mesh(new THREE.ConeGeometry(radius * 2.7, radius * 7, 8), material(color))
    head.position.copy(b)
    head.quaternion.copy(shaft.quaternion)
    root.add(head)
  }

  function roundRectPath(ctx: CanvasRenderingContext2D, x: number, y: number, w: number, h: number, radius: number) {
    const r = Math.min(radius, w / 2, h / 2)
    ctx.beginPath()
    ctx.moveTo(x + r, y)
    ctx.arcTo(x + w, y, x + w, y + h, r)
    ctx.arcTo(x + w, y + h, x, y + h, r)
    ctx.arcTo(x, y + h, x, y, r)
    ctx.arcTo(x, y, x + w, y, r)
    ctx.closePath()
  }

  function addLabel(
    text: string,
    x: number,
    y: number,
    z: number,
    opts: { h?: number; bg?: number; fg?: number; size?: number } = {},
  ) {
    const size = opts.size ?? 26
    const padX = 20
    const padY = 12
    const font = `700 ${size}px "JetBrains Mono", ui-monospace, monospace`
    const probe = document.createElement('canvas').getContext('2d')
    if (!probe) return null
    probe.font = font
    const textW = Math.ceil(probe.measureText(text).width)
    const label = document.createElement('canvas')
    label.width = textW + padX * 2
    label.height = size + padY * 2
    const ctx = label.getContext('2d')
    if (!ctx) return null
    const bg = `#${(opts.bg ?? C.cream).toString(16).padStart(6, '0')}`
    const fg = `#${(opts.fg ?? C.ink).toString(16).padStart(6, '0')}`
    roundRectPath(ctx, 2, 2, label.width - 4, label.height - 4, (label.height - 4) / 2)
    ctx.fillStyle = bg
    ctx.fill()
    ctx.lineWidth = 4
    ctx.strokeStyle = '#34302b'
    ctx.stroke()
    ctx.font = font
    ctx.fillStyle = fg
    ctx.textAlign = 'center'
    ctx.textBaseline = 'middle'
    ctx.fillText(text, label.width / 2, label.height / 2 + 1)

    const texture = new THREE.CanvasTexture(label)
    if ('encoding' in texture) texture.encoding = THREE.sRGBEncoding
    texture.minFilter = THREE.LinearFilter
    const sprite = new THREE.Sprite(
      new THREE.SpriteMaterial({ map: texture, transparent: true, depthTest: false }),
    )
    const h = (opts.h ?? 0.44) * 1.25
    sprite.scale.set((h * label.width) / label.height, h, 1)
    sprite.position.set(x, y, z)
    sprite.renderOrder = 40
    root.add(sprite)
    return sprite
  }

  function chartTexture(draw: (ctx: CanvasRenderingContext2D, size: number) => void) {
    const size = 512
    const canvas = document.createElement('canvas')
    canvas.width = size
    canvas.height = size
    const ctx = canvas.getContext('2d')
    if (!ctx) return new THREE.CanvasTexture(canvas as any)
    draw(ctx, size)
    const texture = new THREE.CanvasTexture(canvas)
    texture.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy())
    if ('encoding' in texture) texture.encoding = THREE.sRGBEncoding
    return texture
  }

  function chartPanel(
    draw: (ctx: CanvasRenderingContext2D, size: number) => void,
    x: number,
    y: number,
    z: number,
    w = 4.2,
    h = 4.2,
  ) {
    const group = new THREE.Group()
    group.position.set(x, y, z)
    group.rotation.y = Math.PI / 4
    const backing = new THREE.Mesh(new THREE.BoxGeometry(w + 0.16, h + 0.16, 0.14), material(C.cream))
    backing.castShadow = true
    backing.receiveShadow = true
    group.add(backing)
    const face = new THREE.Mesh(
      new THREE.PlaneGeometry(w, h),
      new THREE.MeshBasicMaterial({ map: chartTexture(draw) }),
    )
    face.position.z = 0.075
    group.add(face)
    root.add(group)
    return group
  }

  function drawChartFrame(ctx: CanvasRenderingContext2D, size: number, title: string, xLabel: string, yLabel: string) {
    ctx.fillStyle = '#fbf6ee'
    ctx.fillRect(0, 0, size, size)
    const pad = 66
    const plot = size - pad * 2
    ctx.fillStyle = '#2f2b26'
    ctx.font = '700 38px "JetBrains Mono", monospace'
    ctx.textAlign = 'left'
    ctx.fillText(title, pad, 46)
    ctx.strokeStyle = '#d8cdbd'
    ctx.lineWidth = 2
    for (let i = 0; i <= 4; i++) {
      const p = pad + (plot / 4) * i
      ctx.beginPath()
      ctx.moveTo(p, pad)
      ctx.lineTo(p, pad + plot)
      ctx.stroke()
      ctx.beginPath()
      ctx.moveTo(pad, p)
      ctx.lineTo(pad + plot, p)
      ctx.stroke()
    }
    ctx.strokeStyle = '#2f2b26'
    ctx.lineWidth = 3
    ctx.beginPath()
    ctx.moveTo(pad, pad)
    ctx.lineTo(pad, pad + plot)
    ctx.lineTo(pad + plot, pad + plot)
    ctx.stroke()
    ctx.fillStyle = '#55504a'
    ctx.font = '600 27px "JetBrains Mono", monospace'
    ctx.textAlign = 'right'
    ctx.fillText(xLabel, size - 14, size - 16)
    ctx.save()
    ctx.translate(28, pad + plot - 4)
    ctx.rotate(-Math.PI / 2)
    ctx.textAlign = 'left'
    ctx.fillText(yLabel, 0, 0)
    ctx.restore()
    return { pad, plot }
  }

  function glowDot(ctx: CanvasRenderingContext2D, x: number, y: number, color: string) {
    ctx.beginPath()
    ctx.arc(x, y, 11, 0, Math.PI * 2)
    ctx.fillStyle = 'rgba(251,246,238,0.9)'
    ctx.fill()
    ctx.beginPath()
    ctx.arc(x, y, 7, 0, Math.PI * 2)
    ctx.fillStyle = color
    ctx.fill()
    ctx.lineWidth = 2
    ctx.strokeStyle = '#2f2b26'
    ctx.stroke()
  }

  function tag(obj: any, phase: number, bob = 0.05, spin = 0) {
    obj.userData.phase = phase
    obj.userData.bob = bob
    obj.userData.spin = spin
    obj.userData.baseY = obj.position.y
    animated.push(obj)
  }

  /* ------------------------------------------------------------------ */
  /* Scene builders                                                     */
  /* ------------------------------------------------------------------ */

  function sceneDimensions() {
    const size = 6.6
    const cube = new THREE.LineSegments(
      new THREE.EdgesGeometry(new THREE.BoxGeometry(size, size, size)),
      new THREE.LineBasicMaterial({ color: C.ink, transparent: true, opacity: 0.45 }),
    )
    cube.position.set(0, size / 2 + 0.5, 0)
    root.add(cube)

    const palette = [C.process, C.output, C.green]
    for (let i = 0; i < 72; i++) {
      const x = (hash(i * 3 + 1) - 0.5) * size * 0.86
      const y = hash(i * 7 + 2) * size * 0.86 + 0.8
      const z = (hash(i * 11 + 3) - 0.5) * size * 0.86
      tag(sphere(0.13, palette[i % 3], x, y, z), i * 0.55, 0.045)
    }

    arrow([0, 0.6, 0], [4.2, 0.6, 0], C.danger)
    arrow([0, 0.6, 0], [0, 4.8, 0], C.processDark)
    arrow([0, 0.6, 0], [0, 0.6, 4.2], C.greenDark)
    addLabel('64 fitur', 0, 8.2, 0, { h: 0.55 })
    addLabel('satu titik = satu observasi', 0, 7.35, 0, { h: 0.36, bg: C.blueSoft })
    addLabel('x₁', 4.5, 1.6, 0, { h: 0.34 })
    addLabel('x₂', 0, 5.15, 0, { h: 0.34 })
    addLabel('x₃', 0, 1.6, 4.5, { h: 0.34 })

    goal.set(0, 3.85, 0)
    goalZoom = 1.06
    baseZoom = 1.06
  }

  function scenePca() {
    const plane = new THREE.Mesh(
      new THREE.PlaneGeometry(9, 9),
      new THREE.MeshStandardMaterial({
        color: C.process,
        transparent: true,
        opacity: 0.12,
        side: THREE.DoubleSide,
        roughness: 1,
      }),
    )
    plane.rotation.x = -Math.PI / 2
    plane.position.y = 0.58
    plane.receiveShadow = true
    root.add(plane)

    const planeGrid = new THREE.GridHelper(9, 9, C.process, C.process)
    planeGrid.position.y = 0.6
    const pgMat = planeGrid.material as any
    pgMat.transparent = true
    pgMat.opacity = 0.3
    root.add(planeGrid)

    const palette = [C.process, C.output, C.green]
    for (let i = 0; i < 34; i++) {
      const x = (hash(i * 5 + 2) - 0.5) * 6.8
      const z = (hash(i * 9 + 7) - 0.5) * 6.8
      const y = 2.35 + hash(i * 13 + 4) * 2.3 + Math.sin(x * 1.5 + z) * 0.28
      const color = palette[i % 3]
      const point = sphere(0.17, color, x, y, z)
      tag(point, i * 0.4, 0.04)
      line([[x, y, z], [x, 0.63, z]], color, 0.42)
      cylinder(0.09, 0.09, 0.025, color, x, 0.64, z, 14)
    }

    arrow([0, 0.66, 0], [4.25, 0.66, 0], C.processDark, 0.03)
    arrow([0, 0.66, 0], [0, 0.66, 4.25], C.outputDark, 0.03)
    addLabel('PC1', 4.55, 1.15, 0, { h: 0.34, bg: C.blueSoft })
    addLabel('PC2', 0, 1.15, 3.45, { h: 0.34, bg: C.goldSoft })
    addLabel('PCA · proyeksi linear', 0, 7.2, 0, { h: 0.52 })
    addLabel('95% variansi', 3.4, 5.65, 0, { h: 0.4, bg: C.goldSoft })

    goal.set(0, 3.3, 0)
    goalZoom = 1.08
    baseZoom = 1.08
  }

  function sceneTsne() {
    const clusters = [
      { cx: -2.85, cz: 0.8, color: C.process, label: 'klaster A' },
      { cx: 2.85, cz: 0.8, color: C.output, label: 'klaster B' },
      { cx: 0, cz: -2.1, color: C.green, label: 'klaster C' },
    ]

    clusters.forEach((cluster, ci) => {
      const disc = new THREE.Mesh(
        new THREE.CylinderGeometry(1.45, 1.45, 0.05, 40),
        material(cluster.color, { transparent: true, opacity: 0.3 }),
      )
      disc.position.set(cluster.cx, 0.03, cluster.cz)
      disc.receiveShadow = true
      root.add(disc)

      for (let i = 0; i < 14; i++) {
        const angle = hash(i * 7 + ci * 19) * Math.PI * 2
        const radius = 0.26 + hash(i * 3 + ci * 11) * 0.95
        const x = cluster.cx + Math.cos(angle) * radius
        const z = cluster.cz + Math.sin(angle) * radius
        const p = sphere(0.15, cluster.color, x, 0.26 + hash(i + ci) * 0.5, z)
        tag(p, i * 0.6 + ci, 0.05)
      }

      addLabel(cluster.label, cluster.cx, 1.55, cluster.cz, { h: 0.38 })
    })

    const ring = new THREE.Mesh(new THREE.TorusGeometry(1.08, 0.035, 8, 56), material(C.ink2))
    ring.rotation.x = -Math.PI / 2
    ring.position.set(-2.85, 0.12, 0.8)
    root.add(ring)
    addLabel('tetangga lokal', -2.85, 0.72, 2.05, { h: 0.3, bg: C.goldSoft })

    addLabel('t-SNE / UMAP · struktur lokal', 0, 5.0, 0, { h: 0.52 })
    addLabel('jarak antar klaster ≠ makna', 0, 4.15, 0, { h: 0.38, bg: C.redSoft })

    goal.set(0, 2.05, 0)
    goalZoom = 1.04
    baseZoom = 1.04
  }

  function sceneMatrix() {
    const cells = [
      { x: -2.55, z: -2.55, h: 2.4, color: C.green, label: 'TP 154' },
      { x: 2.55, z: -2.55, h: 0.65, color: C.danger, label: 'FP 8' },
      { x: -2.55, z: 2.55, h: 0.95, color: C.danger, label: 'FN 9' },
      { x: 2.55, z: 2.55, h: 1.9, color: C.green, label: 'TN 99' },
    ]

    box(7.7, 0.12, 7.7, C.cream, 0, 0.06, 0)

    cells.forEach((cell) => {
      box(2.7, 0.14, 2.7, C.cream, cell.x, 0.18, cell.z)
      box(2.2, cell.h, 2.2, cell.color, cell.x, cell.h / 2 + 0.25, cell.z)
      const isBackCell = cell.h > 2
      addLabel(cell.label, cell.x, isBackCell ? 2.85 : cell.h + 0.85, isBackCell ? cell.z + 1.05 : cell.z, {
        h: 0.38,
      })
    })

    addLabel('AKTUAL', -4.35, 1.35, 0, { h: 0.34, bg: C.blueSoft })
    addLabel('PREDIKSI', 0, 1.35, 4.3, { h: 0.34, bg: C.blueSoft })
    addLabel('Confusion matrix', 0, 6.5, 0, { h: 0.54 })
    addLabel('akurasi saja tidak cukup', 0, 5.75, 0, { h: 0.4, bg: C.goldSoft })

    goal.set(0, 2.5, 0)
    goalZoom = 1.08
    baseZoom = 1.08
  }

  function sceneCurves() {
    const yawRight = [Math.cos(Math.PI / 4), -Math.sin(Math.PI / 4)]

    const rocDraw = (ctx: CanvasRenderingContext2D, size: number) => {
      const { pad, plot } = drawChartFrame(ctx, size, 'ROC · AUC 0.99', 'FPR →', 'TPR ↑')
      ctx.setLineDash([8, 8])
      ctx.strokeStyle = '#b9ad9c'
      ctx.lineWidth = 2
      ctx.beginPath()
      ctx.moveTo(pad, pad + plot)
      ctx.lineTo(pad + plot, pad)
      ctx.stroke()
      ctx.setLineDash([])
      ctx.strokeStyle = '#2f74a8'
      ctx.lineWidth = 7
      ctx.lineJoin = 'round'
      ctx.beginPath()
      for (let i = 0; i <= 30; i++) {
        const u = i / 30
        const x = pad + u * plot
        const y = pad + plot - (1 - Math.pow(1 - u, 2.7)) * plot
        i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y)
      }
      ctx.stroke()
      glowDot(ctx, pad + 0.64 * plot, pad + plot - 0.97 * plot, '#2f74a8')
      ctx.fillStyle = '#2f2b26'
      ctx.font = '600 23px "JetBrains Mono", monospace'
      ctx.textAlign = 'left'
      ctx.fillText('thr 0.64', pad + 0.68 * plot, pad + plot - 0.8 * plot)
      ctx.fillStyle = '#2f74a8'
      ctx.font = '700 29px "JetBrains Mono", monospace'
      ctx.fillText('AUC 0.99', pad + 0.06 * plot, pad + 0.14 * plot)
    }

    const prDraw = (ctx: CanvasRenderingContext2D, size: number) => {
      const { pad, plot } = drawChartFrame(ctx, size, 'PR · AP 0.995', 'Recall →', 'Precision ↑')
      const baseline = pad + plot - 0.62 * plot
      ctx.setLineDash([9, 8])
      ctx.strokeStyle = '#b9ad9c'
      ctx.lineWidth = 2
      ctx.beginPath()
      ctx.moveTo(pad, baseline)
      ctx.lineTo(pad + plot, baseline)
      ctx.stroke()
      ctx.setLineDash([])
      ctx.fillStyle = '#55504a'
      ctx.font = '600 23px "JetBrains Mono", monospace'
      ctx.fillText('baseline 0,62', pad + 0.52 * plot, baseline - 12)
      ctx.strokeStyle = '#a9741b'
      ctx.lineWidth = 7
      ctx.lineJoin = 'round'
      ctx.beginPath()
      for (let i = 0; i <= 30; i++) {
        const u = i / 30
        const x = pad + u * plot
        const y = pad + plot - (1 - Math.pow(u, 0.55)) * plot
        i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y)
      }
      ctx.stroke()
      ctx.fillStyle = '#a9741b'
      ctx.font = '700 28px "JetBrains Mono", monospace'
      ctx.fillText('AP 0.995', pad + 0.5 * plot, pad + 0.18 * plot)
    }

    chartPanel(rocDraw, -1.91, 3.1, 1.91, 5, 5)
    chartPanel(prDraw, 1.91, 3.1, -1.91, 5, 5)

    addLabel('Dua kurva, dua cerita', 0, 7.0, 0, { h: 0.56 })
    addLabel('PR lebih jujur saat kelas langka', 0, 6.15, 0, { h: 0.4, bg: C.redSoft })

    goal.set(0, 3.1, 0)
    goalZoom = 1.14
    baseZoom = 1.14
  }

  function sceneImportance() {
    const names = ['radius', 'tekstur', 'area', 'halus', 'cekung', 'keliling']
    const heights = [1.05, 1.55, 2.15, 2.7, 3.35, 4.05]
    const spacing = 1.5
    const startX = (-spacing * (names.length - 1)) / 2

    box(spacing * names.length + 0.9, 0.14, 2.05, C.cream, 0, 0.07, 0)

    names.forEach((name, i) => {
      const x = startX + i * spacing
      const color = i === names.length - 1 ? C.output : C.process
      box(0.98, heights[i], 0.98, color, x, heights[i] / 2 + 0.14, 0)
      const lift = i % 2 === 0 ? 0.5 : 1.05
      addLabel(name, x, heights[i] + 0.14 + lift, 0, { h: 0.3 })
    })

    addLabel('Feature importance', 0, 6.45, 0, { h: 0.54 })
    addLabel('global · permutasi', 0, 5.7, 0, { h: 0.4, bg: C.goldSoft })

    goal.set(0, 2.55, 0)
    goalZoom = 1.1
    baseZoom = 1.1
  }

  function sceneResidual() {
    const zero = new THREE.Mesh(
      new THREE.PlaneGeometry(10.4, 6.2),
      new THREE.MeshStandardMaterial({
        color: C.process,
        transparent: true,
        opacity: 0.09,
        side: THREE.DoubleSide,
        roughness: 1,
      }),
    )
    zero.rotation.x = -Math.PI / 2
    zero.position.y = 0.5
    zero.receiveShadow = true
    root.add(zero)

    for (let i = 0; i < 62; i++) {
      const x = -4.7 + hash(i * 3 + 2) * 9.4
      const spread = 0.32 + Math.abs(x) * 0.21
      const residual = (hash(i * 7 + 5) - 0.5) * 2 * spread
      const z = -1.8 + hash(i * 11 + 3) * 4.1
      const p = sphere(0.13, residual >= 0 ? C.process : C.danger, x, 0.5 + residual, z)
      tag(p, i * 0.35, 0.03)
    }

    const frontZ = 2.45
    tube([[-5.1, 0.5, frontZ], [5.1, 0.5, frontZ]], C.ink2, 0.018)
    tube([[-4.9, 0.5, frontZ], [4.9, 2.85, frontZ]], C.dangerDark, 0.022)
    tube([[-4.9, 0.5, frontZ], [4.9, -1.85, frontZ]], C.dangerDark, 0.022)

    addLabel('fitted →', 4.15, 1.9, frontZ, { h: 0.32, bg: C.blueSoft })
    addLabel('residual ↑', -4.2, 2.85, frontZ, { h: 0.32, bg: C.blueSoft })
    addLabel('Residual vs fitted', 0, 5.35, 0, { h: 0.54 })
    addLabel('corong = heteroskedastisitas', 0, 4.6, 0, { h: 0.4, bg: C.redSoft })

    goal.set(0, 2.45, 0)
    goalZoom = 1.1
    baseZoom = 1.1
  }

  function sceneShap() {
    const contributions = [0.22, 0.14, -0.09, 0.06, -0.04]
    const startX = -4.4
    let value = 0.55

    box(1.1, 0.55, 1.1, C.raw, startX, 0.28, 0)
    addLabel('base 0.55', startX, 1.15, 0, { h: 0.3 })

    contributions.forEach((delta, i) => {
      const x = startX + 0.95 + i * 1.18
      const height = Math.abs(delta) * 4.4
      const bottom = delta >= 0 ? value : value + delta
      box(0.78, height, 0.78, delta >= 0 ? C.process : C.danger, x, bottom + height / 2, 0)
      addLabel(`${delta > 0 ? '+' : ''}${delta.toFixed(2)}`, x, bottom + height + 0.35, 0, { h: 0.27 })
      if (i < contributions.length - 1) {
        line([[x + 0.4, value + delta, 0.02], [x + 0.78, value + delta, 0.02]], C.ink2, 0.4)
      }
      value += delta
    })

    const finalX = startX + 0.95 + contributions.length * 1.18
    box(1.1, value, 1.1, C.output, finalX, value / 2, 0)
    addLabel(`prediksi ${value.toFixed(2)}`, finalX, value + 0.5, 0, { h: 0.34, bg: C.goldSoft })

    addLabel('SHAP · kontribusi fitur', 0, 4.95, 0, { h: 0.5 })
    addLabel('model ≠ kausalitas', 0, 4.15, 0, { h: 0.36, bg: C.redSoft })

    goal.set(0, 2.35, 0)
    goalZoom = 1.16
    baseZoom = 1.16
  }

  function build(index: number) {
    clearRoot()
    intro = 0
    step = index

    switch (index) {
      case 0:
        sceneDimensions()
        break
      case 1:
        scenePca()
        break
      case 2:
        sceneTsne()
        break
      case 3:
        sceneMatrix()
        break
      case 4:
        sceneCurves()
        break
      case 5:
        sceneImportance()
        break
      case 6:
        sceneResidual()
        break
      case 7:
        sceneShap()
        break
      default:
        sceneDimensions()
        break
    }
  }

  function updateCamera() {
    const distance = 30
    const cosPitch = Math.cos(pitch)
    camera.position.set(
      target.x + distance * Math.sin(yaw) * cosPitch,
      target.y + distance * Math.sin(pitch),
      target.z + distance * Math.cos(yaw) * cosPitch,
    )
    camera.lookAt(target)
    camera.zoom = zoom
    camera.updateProjectionMatrix()
  }

  function resize() {
    const parent = canvas.parentElement
    const rect = parent ? parent.getBoundingClientRect() : canvas.getBoundingClientRect()
    const width = Math.max(2, rect.width)
    const height = Math.max(2, rect.height)
    renderer.setPixelRatio(Math.min(2, window.devicePixelRatio || 1))
    renderer.setSize(width, height, false)
    const aspect = width / height
    const viewHeight = Math.max(10.4, 11.2 / Math.max(0.2, aspect))
    camera.left = (-viewHeight * aspect) / 2
    camera.right = (viewHeight * aspect) / 2
    camera.top = viewHeight / 2
    camera.bottom = -viewHeight / 2
    updateCamera()
  }

  function animate(now: number) {
    if (!running) return
    raf = requestAnimationFrame(animate)
    const delta = Math.min(0.05, (now - last) / 1000 || 0)
    last = now
    if (!paused) elapsed += delta
    intro = Math.min(1, intro + delta * 1.8)
    target.lerp(goal, 0.1)
    zoom += (goalZoom - zoom) * 0.1
    root.scale.setScalar(0.94 + 0.06 * easeOut(intro))
    animated.forEach((obj) => {
      obj.position.y = obj.userData.baseY + Math.sin(elapsed * 1.2 + obj.userData.phase) * obj.userData.bob
      if (obj.userData.spin) obj.rotation.y += obj.userData.spin * delta
    })
    updateCamera()
    renderer.render(scene, camera)
  }

  function resetView() {
    yaw = Math.PI / 4
    pitch = 0.56
    zoom = baseZoom
    target.copy(goal)
    updateCamera()
  }

  function onPointerDown(event: PointerEvent) {
    drag = { x: event.clientX, y: event.clientY, yaw, pitch }
    canvas.setPointerCapture(event.pointerId)
    canvas.style.cursor = 'grabbing'
  }

  function onPointerMove(event: PointerEvent) {
    if (!drag) return
    yaw = drag.yaw - (event.clientX - drag.x) * 0.006
    pitch = clamp(drag.pitch - (event.clientY - drag.y) * 0.004, 0.18, 1.05)
    updateCamera()
  }

  function onPointerUp(event: PointerEvent) {
    drag = null
    canvas.style.cursor = 'grab'
    if (canvas.hasPointerCapture(event.pointerId)) canvas.releasePointerCapture(event.pointerId)
  }

  function onWheel(event: WheelEvent) {
    event.preventDefault()
    zoom = clamp(zoom * (1 - event.deltaY * 0.0012), baseZoom * 0.65, baseZoom * 1.7)
    updateCamera()
  }

  canvas.addEventListener('pointerdown', onPointerDown)
  canvas.addEventListener('pointermove', onPointerMove)
  canvas.addEventListener('pointerup', onPointerUp)
  canvas.addEventListener('pointercancel', onPointerUp)
  canvas.addEventListener('wheel', onWheel, { passive: false })
  canvas.addEventListener('dblclick', resetView)
  canvas.style.cursor = 'grab'

  resize()
  build(0)
  last = performance.now()
  raf = requestAnimationFrame(animate)

  return {
    setStep(index: number) {
      build(index)
    },
    setPaused(value: boolean) {
      paused = value
      last = performance.now()
    },
    replay() {
      elapsed = 0
      build(step)
    },
    resize,
    dispose() {
      running = false
      cancelAnimationFrame(raf)
      canvas.removeEventListener('pointerdown', onPointerDown)
      canvas.removeEventListener('pointermove', onPointerMove)
      canvas.removeEventListener('pointerup', onPointerUp)
      canvas.removeEventListener('pointercancel', onPointerUp)
      canvas.removeEventListener('wheel', onWheel)
      canvas.removeEventListener('dblclick', resetView)
      clearRoot()
      renderer.dispose()
    },
  }
}
