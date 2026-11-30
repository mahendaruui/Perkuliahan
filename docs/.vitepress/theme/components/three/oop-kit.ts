/* Pure 2D OOP UML & Dynamic Dispatch Canvas renderer sharing StoryCanvas2D controls. */

import type { IsoScene } from './iso-kit'
import { PALETTE } from './iso-kit'

function clamp(v: number, a: number, b: number) {
  return Math.max(a, Math.min(b, v))
}

function easeOut(t: number) {
  const x = clamp(t, 0, 1)
  return 1 - Math.pow(1 - x, 3)
}

function rr(c: CanvasRenderingContext2D, x: number, y: number, w: number, h: number, r: number) {
  c.beginPath()
  c.roundRect(x, y, w, h, r)
}

function txt(
  c: CanvasRenderingContext2D,
  text: string,
  x: number,
  y: number,
  size = 11,
  weight = 600,
  color = PALETTE.ink,
  align: CanvasTextAlign = 'left',
  mono = false,
  maxW?: number,
) {
  c.save()
  c.fillStyle = color
  c.font = `${weight} ${size}px ${mono ? '"JetBrains Mono", monospace' : '"Plus Jakarta Sans", sans-serif'}`
  c.textAlign = align
  c.textBaseline = 'middle'
  if (maxW && maxW > 0) c.fillText(text, x, y, maxW)
  else c.fillText(text, x, y)
  c.restore()
}

function cardFrame(c: CanvasRenderingContext2D, x: number, y: number, w: number, h: number, title: string, badge?: string) {
  c.save()
  rr(c, x + 2, y + 3, w, h, 11)
  c.fillStyle = 'rgba(52,48,43,.07)'
  c.fill()

  rr(c, x, y, w, h, 11)
  c.fillStyle = PALETTE.cream
  c.fill()
  c.strokeStyle = PALETTE.ink
  c.lineWidth = 1.4
  c.stroke()

  c.strokeStyle = 'rgba(52,48,43,.16)'
  c.lineWidth = 1
  c.beginPath()
  c.moveTo(x + 1, y + 29)
  c.lineTo(x + w - 1, y + 29)
  c.stroke()

  const dots = ['#e0804f', '#efc368', '#6b9b58']
  dots.forEach((col, i) => {
    c.beginPath()
    c.arc(x + 14 + i * 11, y + 15, 3.2, 0, Math.PI * 2)
    c.fillStyle = col
    c.fill()
    c.strokeStyle = PALETTE.ink
    c.lineWidth = 0.8
    c.stroke()
  })

  txt(c, title, x + 48, y + 15.5, 10.5, 700, PALETTE.ink, 'left', true)
  if (badge) {
    txt(c, badge, x + w - 12, y + 15.5, 9.5, 600, PALETTE.ink2, 'right', true)
  }
  c.restore()
}

function classCard(
  c: CanvasRenderingContext2D,
  x: number,
  y: number,
  w: number,
  h: number,
  opts: {
    stereotype?: string
    title: string
    headerBg: string
    headerText?: string
    lines: string[]
    active?: boolean
    dashed?: boolean
  },
) {
  c.save()
  if (opts.active) {
    rr(c, x - 3, y - 3, w + 6, h + 6, 11)
    c.fillStyle = 'rgba(232,163,58,.18)'
    c.fill()
  }

  rr(c, x, y, w, h, 8)
  c.fillStyle = '#fffaf2'
  c.fill()
  c.strokeStyle = opts.active ? '#c97e1c' : PALETTE.ink
  c.lineWidth = opts.active ? 2 : 1.35
  if (opts.dashed) c.setLineDash([5, 3])
  c.stroke()
  c.setLineDash([])

  const headH = opts.stereotype ? 34 : 24
  c.save()
  rr(c, x, y, w, headH, [8, 8, 0, 0])
  c.fillStyle = opts.headerBg
  c.fill()
  c.restore()

  c.beginPath()
  c.moveTo(x, y + headH)
  c.lineTo(x + w, y + headH)
  c.strokeStyle = PALETTE.ink
  c.lineWidth = 1.1
  c.stroke()

  if (opts.stereotype) {
    txt(c, opts.stereotype, x + w / 2, y + 10, 8.2, 700, opts.headerText ?? PALETTE.ink2, 'center', true, w - 16)
    txt(c, opts.title, x + w / 2, y + 23.5, 10.5, 800, opts.headerText ?? PALETTE.ink, 'center', true, w - 14)
  } else {
    txt(c, opts.title, x + w / 2, y + 12.5, 10.2, 800, opts.headerText ?? PALETTE.ink, 'center', true, w - 14)
  }

  const bodyTop = y + headH + 11
  const rowStep = Math.min(15, (h - headH - 12) / Math.max(1, opts.lines.length))
  opts.lines.forEach((ln, idx) => {
    txt(c, ln, x + 9, bodyTop + idx * rowStep, 9.2, 600, PALETTE.ink2, 'left', true, w - 18)
  })
  c.restore()
}

function arrow(
  c: CanvasRenderingContext2D,
  x1: number,
  y1: number,
  x2: number,
  y2: number,
  opts: { color?: string; dashed?: boolean; active?: boolean; pulse?: number; label?: string } = {},
) {
  c.save()
  const col = opts.active ? '#c97e1c' : opts.color ?? PALETTE.ink2
  c.strokeStyle = col
  c.lineWidth = opts.active ? 2.2 : 1.35
  if (opts.dashed) c.setLineDash([5, 4])
  c.beginPath()
  c.moveTo(x1, y1)
  c.lineTo(x2, y2)
  c.stroke()
  c.setLineDash([])

  const ang = Math.atan2(y2 - y1, x2 - x1)
  const hs = 6.5
  c.beginPath()
  c.moveTo(x2, y2)
  c.lineTo(x2 - hs * Math.cos(ang - 0.45), y2 - hs * Math.sin(ang - 0.45))
  c.lineTo(x2 - hs * Math.cos(ang + 0.45), y2 - hs * Math.sin(ang + 0.45))
  c.closePath()
  c.fillStyle = col
  c.fill()

  if (typeof opts.pulse === 'number') {
    const px = x1 + (x2 - x1) * opts.pulse
    const py = y1 + (y2 - y1) * opts.pulse
    c.beginPath()
    c.arc(px, py, 4.2, 0, Math.PI * 2)
    c.fillStyle = '#efc368'
    c.fill()
    c.strokeStyle = PALETTE.ink
    c.lineWidth = 1.2
    c.stroke()
  }

  if (opts.label) {
    txt(c, opts.label, (x1 + x2) / 2, (y1 + y2) / 2 - 8, 8.6, 700, col, 'center', true)
  }
  c.restore()
}

// 1. Filosofi: Satu Antarmuka, Banyak Perilaku
function drawFilosofi(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Satu Antarmuka, Banyak Perilaku', 'What vs How')
  const p = easeOut(intro)
  const activeIdx = Math.floor((t * 0.7) % 3)
  const pulse = (t * 0.7) % 1

  c.save()
  c.globalAlpha = p
  const cx = x + w / 2
  const availH = h - 44
  const h1 = 42
  const h2 = 52
  const h3 = clamp(Math.floor(availH * 0.30), 48, 66)
  const free = Math.max(28, availH - h1 - h2 - h3)
  const g1 = Math.floor(free * 0.42)
  const g2 = free - g1
  const y1 = y + 36
  const y2 = y1 + h1 + g1
  const y3 = y2 + h2 + g2

  const clientW = Math.min(280, w - 40)
  classCard(c, cx - clientW / 2, y1, clientW, h1, {
    title: 'Client: $saluran->bayar()',
    headerBg: '#f6e6c9',
    lines: ['Kontrak umum (What to do)'],
  })

  const parentW = Math.min(310, w - 36)
  classCard(c, cx - parentW / 2, y2, parentW, h2, {
    stereotype: '«abstract»',
    title: 'SaluranPembayaran',
    headerBg: '#dbeafe',
    lines: ['+ bayar() · + hitungBiayaAdmin()'],
  })

  arrow(c, cx, y1 + h1, cx, y2, { active: true, pulse })

  const gap = 12
  const childW = Math.min(168, (w - 40 - gap * 2) / 3)
  const totalW = childW * 3 + gap * 2
  const startX = cx - totalW / 2
  const children = [
    { name: 'TransferBank', bg: '#dff0de', lines: ['Admin: Rp 4.000'] },
    { name: 'QrisInstant', bg: '#e7ddf5', lines: ['MDR: 0.7%'] },
    { name: 'EWalletGoPay', bg: '#fcdcbd', lines: ['Fee: Rp 1.000'] },
  ]

  children.forEach((ch, i) => {
    const bx = startX + i * (childW + gap)
    const isAct = i === activeIdx
    arrow(c, cx + (i - 1) * (parentW * 0.28), y2 + h2, bx + childW / 2, y3, {
      dashed: true,
      active: isAct,
      pulse: isAct ? pulse : undefined,
    })
    classCard(c, bx, y3, childW, h3, {
      title: ch.name,
      headerBg: ch.bg,
      lines: ch.lines,
      active: isAct,
    })
  })
  c.restore()
}

// 2. Taksonomi Cardelli & Wegner (1985)
function drawTaksonomi(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Taksonomi Cardelli & Wegner (1985)', '4 Jenis Polimorfisme')
  const p = easeOut(intro)
  const gap = 12
  const cw = (w - 36 - gap) / 2
  const ch = (h - 54 - gap) / 2
  const sx = x + 18
  const sy = y + 40
  const pulse = 0.5 + 0.5 * Math.sin(t * 2.5)

  const cells = [
    { title: '1. Subtyping (OOP)', sub: 'Fokus Utama PHP 8+', bg: '#dff0de', lines: ['Variabel tipe induk', 'menampung objek anak'], active: true },
    { title: '2. Parametric', sub: 'Generics / Template', bg: '#dbeafe', lines: ['Logika generik lintas', 'tipe data (List<T>)'], active: false },
    { title: '3. Ad-hoc', sub: 'Overloading', bg: '#f6e6c9', lines: ['Nama fungsi sama,', 'parameter berbeda'], active: false },
    { title: '4. Coercion', sub: 'Implicit Casting', bg: '#e7ddf5', lines: ['Konversi tipe otomatis', 'misal int → float'], active: false },
  ]

  c.save()
  c.globalAlpha = p
  cells.forEach((item, idx) => {
    const col = idx % 2
    const row = Math.floor(idx / 2)
    const bx = sx + col * (cw + gap)
    const by = sy + row * (ch + gap)
    classCard(c, bx, by, cw, ch, {
      stereotype: item.sub,
      title: item.title,
      headerBg: item.bg,
      lines: item.lines,
      active: item.active && pulse > 0.25,
    })
  })
  c.restore()
}

// 3. Zend Engine Dynamic Method Dispatch
function drawDispatch(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Zend Engine: Dynamic Method Dispatch', 'Resolusi Runtime')
  const p = easeOut(intro)
  const stage = Math.floor((t * 0.75) % 3)
  const pulse = (t * 0.75) % 1

  c.save()
  c.globalAlpha = p
  const bw = Math.min(210, (w - 64) / 3)
  const gap = (w - 36 - bw * 3) / 2
  const sx = x + 18
  const by = y + 66
  const bh = Math.min(130, h - 110)

  classCard(c, sx, by, bw, bh, {
    stereotype: '1. Panggilan',
    title: '$obj->bayar()',
    headerBg: '#f6e6c9',
    lines: ['Tipe hint:', 'SaluranPembayaran', 'Objek riil: Qris'],
    active: stage === 0,
  })

  classCard(c, sx + bw + gap, by, bw, bh, {
    stereotype: '2. Zend Class Entry',
    title: 'Cek Class Riil',
    headerBg: '#dbeafe',
    lines: ['Baca vtable milik', 'QrisInstant::class', 'Cari method bayar()'],
    active: stage === 1,
  })

  classCard(c, sx + (bw + gap) * 2, by, bw, bh, {
    stereotype: '3. Eksekusi',
    title: 'QrisInstant::bayar',
    headerBg: '#dff0de',
    lines: ['Ditemukan di child!', 'Jalankan override.', '(Fallback → parent)'],
    active: stage === 2,
  })

  arrow(c, sx + bw, by + bh / 2, sx + bw + gap, by + bh / 2, {
    active: stage === 0,
    pulse: stage === 0 ? pulse : undefined,
  })
  arrow(c, sx + bw * 2 + gap, by + bh / 2, sx + (bw + gap) * 2, by + bh / 2, {
    active: stage === 1,
    pulse: stage === 1 ? pulse : undefined,
  })

  txt(c, 'Resolusi terjadi saat runtime, bukan saat kompilasi.', x + w / 2, y + h - 20, 10, 600, PALETTE.ink2, 'center', true)
  c.restore()
}

// 4. Polymorphic Type Hinting
function drawTypeHint(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Polymorphic Type Hinting: prosesTransaksiKasir()', 'Parameter Tipe Induk')
  const p = easeOut(intro)
  const activeIdx = Math.floor((t * 0.7) % 3)
  const pulse = (t * 0.7) % 1

  c.save()
  c.globalAlpha = p
  const leftW = Math.min(200, w * 0.4)
  const rightW = Math.min(230, w * 0.45)
  const lx = x + 22
  const rx = x + w - rightW - 22

  const inputs = [
    { name: 'new TransferBank()', bg: '#dff0de', lines: ['Admin: Rp 4.000'] },
    { name: 'new QrisInstant()', bg: '#e7ddf5', lines: ['Admin: MDR 0.7%'] },
    { name: 'new EWalletGoPay()', bg: '#fcdcbd', lines: ['Admin: Rp 1.000'] },
  ]

  const boxH = Math.min(54, (h - 76) / 3)
  inputs.forEach((inp, i) => {
    const iy = y + 44 + i * (boxH + 10)
    const isAct = i === activeIdx
    classCard(c, lx, iy, leftW, boxH, {
      title: inp.name,
      headerBg: inp.bg,
      lines: inp.lines,
      active: isAct,
    })
    arrow(c, lx + leftW, iy + boxH / 2, rx, y + h / 2, {
      active: isAct,
      pulse: isAct ? pulse : undefined,
    })
  })

  classCard(c, rx, y + h / 2 - 58, rightW, 116, {
    stereotype: 'function',
    title: 'prosesTransaksiKasir',
    headerBg: '#dbeafe',
    lines: [
      '(SaluranPembayaran $s)',
      '$s->bayar();',
      '$s->hitungBiayaAdmin();',
      '// Tidak perlu diubah!',
    ],
    active: true,
  })
  c.restore()
}

// 5. Koleksi Polimorfik
function drawCollection(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Koleksi Polimorfik: SaluranPembayaran[]', 'Iterasi Tunggal foreach')
  const p = easeOut(intro)
  const activeIdx = Math.floor((t * 0.85) % 4)

  c.save()
  c.globalAlpha = p
  const items = [
    { idx: '[0]', name: 'TransferBank', val: 'Rp 504.000', bg: '#dff0de' },
    { idx: '[1]', name: 'QrisInstant', val: 'Rp 25.175', bg: '#e7ddf5' },
    { idx: '[2]', name: 'EWalletGoPay', val: 'Rp 76.000', bg: '#fcdcbd' },
    { idx: '[3]', name: 'QrisInstant', val: 'Rp 151.050', bg: '#e7ddf5' },
  ]

  const gap = 8
  const cw = (w - 40 - gap * 3) / 4
  const sx = x + 20
  const iy = y + 46
  const ch = 82

  items.forEach((it, i) => {
    const bx = sx + i * (cw + gap)
    const isAct = i === activeIdx
    classCard(c, bx, iy, cw, ch, {
      stereotype: it.idx,
      title: it.name,
      headerBg: it.bg,
      lines: [it.val],
      active: isAct,
    })
    arrow(c, bx + cw / 2, iy + ch, x + w / 2, y + h - 88, {
      active: isAct,
      pulse: isAct ? ((t * 0.85) % 1) : undefined,
    })
  })

  const loopW = Math.min(350, w - 40)
  classCard(c, x + (w - loopW) / 2, y + h - 88, loopW, 66, {
    stereotype: 'foreach ($antreanPembayaran as $tx)',
    title: 'prosesTransaksiKasir($tx)',
    headerBg: '#f6e6c9',
    lines: [`Menjalankan item [${activeIdx}] -> ${items[activeIdx].name}`],
    active: true,
  })
  c.restore()
}

// 6. Extends vs Interface
function drawExtendsVsImpl(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Class Inheritance (extends) vs Interface (implements)', 'Is-A vs Can-Do')
  const p = easeOut(intro)
  const gap = 14
  const cw = (w - 40 - gap) / 2
  const ch = h - 56
  const sx = x + 20
  const sy = y + 42
  const leftActive = Math.floor((t * 0.5) % 2) === 0

  c.save()
  c.globalAlpha = p
  classCard(c, sx, sy, cw, ch, {
    stereotype: 'extends (Is-A)',
    title: 'Pewarisan Class',
    headerBg: '#dbeafe',
    lines: [
      '• Mewarisi state & method',
      '• Single inheritance (1)',
      '• Cocok: hierarki entitas',
      '  dengan data bersama',
      '• Contoh: SaluranPembayaran',
    ],
    active: leftActive,
  })

  classCard(c, sx + cw + gap, sy, cw, ch, {
    stereotype: 'implements (Can-Do)',
    title: 'Kontrak Interface',
    headerBg: '#dff0de',
    lines: [
      '• Murni kontrak method',
      '• Multiple implementation',
      '• Lintas rumpun class',
      '• Standar Dependency Inj.',
      '• Contoh: NotifikasiInterface',
    ],
    active: !leftActive,
    dashed: true,
  })
  c.restore()
}

// 7. Type Narrowing instanceof vs Anti-Pattern
function drawInstanceOf(c: CanvasRenderingContext2D, _t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Type Narrowing (instanceof) vs Code Smell', 'Audit vs Logika Bisnis')
  const p = easeOut(intro)
  const gap = 14
  const cw = (w - 40 - gap) / 2
  const ch = h - 56
  const sx = x + 20
  const sy = y + 42

  c.save()
  c.globalAlpha = p
  classCard(c, sx, sy, cw, ch, {
    stereotype: 'ANTI-PATTERN (HINDARI)',
    title: 'if-elseif instanceof',
    headerBg: '#fee2e2',
    lines: [
      'if ($s instanceof Bank) ...',
      'elseif ($s instanceof QRIS)',
      'elseif ($s instanceof EWal)',
      '• Melanggar OCP!',
      '• Pindah ke method child',
    ],
  })

  classCard(c, sx + cw + gap, sy, cw, ch, {
    stereotype: 'TEPAT GUNA',
    title: 'LaporanAuditor::audit',
    headerBg: '#dff0de',
    lines: [
      '$s->bayar(); // Polimorfik',
      'if ($s instanceof Qris) {',
      '  // Cek signature BI',
      '}',
      '• Hanya untuk kasus khusus',
    ],
    active: true,
  })
  c.restore()
}

// 8. Praktikum NotifikasiManager & Open/Closed Principle (OCP)
function drawOcpNotif(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'NotifikasiManager & Open/Closed Principle (OCP)', 'Plug-and-Play')
  const p = easeOut(intro)
  const activeIdx = Math.floor((t * 0.75) % 4)
  const pulse = (t * 0.75) % 1
  const cx = x + w / 2

  c.save()
  c.globalAlpha = p
  const availH = h - 44
  const h1 = 44
  const h2 = 52
  const h3 = clamp(Math.floor(availH * 0.27), 46, 62)
  const free = Math.max(28, availH - h1 - h2 - h3)
  const g1 = Math.floor(free * 0.4)
  const g2 = free - g1
  const y1 = y + 36
  const y2 = y1 + h1 + g1
  const y3 = y2 + h2 + g2

  const topW = Math.min(310, w - 40)
  classCard(c, cx - topW / 2, y1, topW, h1, {
    title: 'NotifikasiManager',
    headerBg: '#f6e6c9',
    lines: ['broadcastPesan() · tertutup modifikasi'],
  })

  const intW = Math.min(270, w - 40)
  classCard(c, cx - intW / 2, y2, intW, h2, {
    stereotype: '«interface»',
    title: 'NotifikasiInterface',
    headerBg: '#dbeafe',
    lines: ['+ kirim(string $p, string $m): bool'],
    dashed: true,
  })

  arrow(c, cx, y1 + h1, cx, y2, { active: true, pulse })

  const gap = 8
  const cw = (w - 40 - gap * 3) / 4
  const sx = x + 20
  const channels = [
    { name: 'EmailNotif', bg: '#dff0de', desc: 'SMTP / Mail', plug: false },
    { name: 'WhatsApp', bg: '#e7ddf5', desc: 'Cloud API', plug: false },
    { name: 'PushFCM', bg: '#fcdcbd', desc: 'Device Token', plug: false },
    { name: '+ Telegram', bg: '#fef3c7', desc: 'Ekstensi Baru', plug: true },
  ]

  channels.forEach((ch, i) => {
    const bx = sx + i * (cw + gap)
    const isAct = i === activeIdx
    arrow(c, cx + (i - 1.5) * (intW * 0.22), y2 + h2, bx + cw / 2, y3, {
      dashed: true,
      active: isAct,
      pulse: isAct ? pulse : undefined,
    })
    classCard(c, bx, y3, cw, h3, {
      title: ch.name,
      headerBg: ch.bg,
      lines: [ch.desc],
      active: isAct,
      dashed: ch.plug,
    })
  })
  c.restore()
}


/* ------------------------------------------------------------------ */
/* Minggu 10 — Exception Handling & Robust Error Flow                  */
/* ------------------------------------------------------------------ */

function diamondShape(c: CanvasRenderingContext2D, cx: number, cy: number, w: number, h: number, fill = '#f6e6c9') {
  c.save()
  c.beginPath()
  c.moveTo(cx, cy - h / 2)
  c.lineTo(cx + w / 2, cy)
  c.lineTo(cx, cy + h / 2)
  c.lineTo(cx - w / 2, cy)
  c.closePath()
  c.fillStyle = fill
  c.fill()
  c.strokeStyle = PALETTE.ink
  c.lineWidth = 1.35
  c.stroke()
  c.restore()
}

function drawP10FailFast(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Fail-Fast vs Silent Failure', 'Exception Handling PHP 8+')
  const p = easeOut(intro)
  const cx = x + w / 2
  const topY = y + 40
  const aw = Math.min(340, w - 70)
  const colW = Math.min(330, (w - 74) / 2)
  const py = topY + 72
  const ph = Math.max(120, h - 132)

  c.save()
  c.globalAlpha = p
  classCard(c, cx - aw / 2, topY, aw, 42, {
    stereotype: 'anomali',
    title: 'Aturan bisnis dilanggar',
    headerBg: '#f6e6c9',
    lines: [],
  })
  arrow(c, cx - aw * 0.22, topY + 42, x + 26 + colW / 2, py, { dashed: true })
  arrow(c, cx + aw * 0.22, topY + 42, x + w - 26 - colW / 2, py, { dashed: true })

  classCard(c, x + 26, py, colW, ph, {
    stereotype: 'anti-pattern',
    title: 'Silent Failure',
    headerBg: '#fee2e2',
    lines: ['return false / -1', 'pemanggil lupa cek', 'data korup lanjut', 'bug tersembunyi', 'audit & refund mahal'],
  })
  classCard(c, x + w - 26 - colW, py, colW, ph, {
    stereotype: 'PHP 8+',
    title: 'Fail-Fast',
    headerBg: '#dff0de',
    lines: ['throw new Exception', 'wajib ditangani', 'transaksi dibatalkan', 'gagal terlihat & aman', 'log + request id'],
    active: true,
  })
  txt(c, 'Status code bisa diabaikan; exception memaksa keputusan.', cx, y + h - 16, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

function drawP10Hierarchy(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Pohon Throwable PHP 7+', 'Satu payung')
  const p = easeOut(intro)
  const cx = x + w / 2
  const topW = Math.min(240, w * 0.4)
  const childW = Math.min(300, (w - 80) / 2)
  const childY = y + 116
  const childH = 72
  const errX = x + 30
  const excX = x + w - 30 - childW
  const rtY = childY + childH + 26

  c.save()
  c.globalAlpha = p
  classCard(c, cx - topW / 2, y + 40, topW, 42, {
    stereotype: 'interface',
    title: 'Throwable',
    headerBg: '#dbeafe',
    lines: [],
  })
  arrow(c, cx, y + 82, errX + childW / 2, childY, { label: 'Error' })
  arrow(c, cx, y + 82, excX + childW / 2, childY, { label: 'Exception' })

  classCard(c, errX, childY, childW, childH, {
    stereotype: 'engine fatal',
    title: 'Error',
    headerBg: '#fee2e2',
    lines: ['TypeError · ValueError', 'DivisionByZeroError'],
  })
  classCard(c, excX, childY, childW, childH, {
    stereotype: 'kondisi aplikasi',
    title: 'Exception',
    headerBg: '#dff0de',
    lines: ['LogicException', 'RuntimeException'],
  })

  const rtW = Math.min(280, childW - 20)
  classCard(c, excX + 20, rtY, rtW, 52, {
    title: 'RuntimeException',
    headerBg: '#f6e6c9',
    lines: ['SaldoTidakCukupException'],
    active: true,
  })
  arrow(c, excX + childW / 2, childY + childH, excX + 20 + rtW / 2, rtY, { dashed: true })

  txt(c, 'Error = fatal engine · Exception = kondisi aplikasi', cx, y + h - 16, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

function drawP10Flow(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'try — catch — finally', 'Cleanup pasti jalan')
  const p = easeOut(intro)
  const cx = x + w / 2
  const cardW = Math.min(230, w * 0.28)
  const cardH = 64
  const topY = y + 46
  const dW = 112
  const dH = 58
  const dcx = cx
  const dcy = topY + cardH / 2
  const catchW = Math.min(240, w * 0.30)
  const botY = y + h - 104
  const finW = Math.min(260, w * 0.32)
  const resW = Math.min(230, w * 0.28)

  c.save()
  c.globalAlpha = p
  classCard(c, x + 26, topY, cardW, cardH, {
    stereotype: 'coba',
    title: 'try { ... }',
    headerBg: '#dbeafe',
    lines: ['$akun->tarik(1.5jt)'],
  })
  diamondShape(c, dcx, dcy, dW, dH)
  txt(c, 'throw?', dcx, dcy, 9.8, 800, PALETTE.ink, 'center', true)
  classCard(c, x + w - 26 - catchW, topY, catchW, cardH, {
    stereotype: 'tangkap',
    title: 'catch (SaldoTidakCukupException)',
    headerBg: '#fee2e2',
    lines: ['$e->getMessage()'],
  })
  classCard(c, x + 26, botY, finW, 56, {
    stereotype: 'selalu',
    title: 'finally',
    headerBg: '#f6e6c9',
    lines: ['tutup koneksi / file'],
  })
  classCard(c, x + w - 26 - resW, botY, resW, 56, {
    stereotype: 'response',
    title: '422 / 500',
    headerBg: '#dff0de',
    lines: ['pesan aman + log'],
  })

  arrow(c, x + 26 + cardW, topY + cardH / 2, dcx - dW / 2, dcy, { label: 'try' })
  arrow(c, dcx + dW / 2, dcy, x + w - 26 - catchW, topY + cardH / 2, { label: 'ya', active: true })
  arrow(c, dcx, dcy + dH / 2, x + 26 + finW / 2, botY, { label: 'tidak', dashed: true })
  arrow(c, x + w - 26 - catchW / 2, topY + cardH, x + w - 26 - resW / 2, botY, { label: 'lanjut' })
  arrow(c, x + 26 + finW, botY + 28, x + w - 26 - resW, botY + 28, { label: 'cleanup', dashed: true })
  c.restore()
}

function drawP10Order(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Urutan catch: spesifik → generik', 'Multi-catch PHP 8')
  const p = easeOut(intro)
  const colW = Math.min(360, (w - 74) / 2)
  const leftX = x + 26
  const rightX = x + w - 26 - colW
  const startY = y + 62
  const rowH = 38
  const gap = 7
  const left = [
    'catch (SaldoTidakCukupException)',
    'catch (InvalidArgumentException | DomainException)',
    'catch (Exception $e)',
    'catch (Throwable $e)',
  ]
  const right = [
    'catch (Throwable $e)',
    'catch (Exception $e)',
    'catch (InvalidArgumentException $e)',
    'catch (SaldoTidakCukupException)',
  ]

  c.save()
  c.globalAlpha = p
  txt(c, 'BENAR', leftX + colW / 2, y + 44, 9.2, 800, '#2f6f45', 'center', true)
  txt(c, 'SALAH — dead code', rightX + colW / 2, y + 44, 9.2, 800, '#a13b2d', 'center', true)

  left.forEach((line, i) => {
    const by = startY + i * (rowH + gap)
    classCard(c, leftX, by, colW, rowH, {
      title: line,
      headerBg: i === 0 ? '#dff0de' : '#f2f6ee',
      lines: [],
      active: i === 0,
    })
    if (i < left.length - 1) {
      arrow(c, leftX + colW / 2, by + rowH, leftX + colW / 2, by + rowH + gap, { active: i === 0 })
    }
  })

  right.forEach((line, i) => {
    const by = startY + i * (rowH + gap)
    classCard(c, rightX, by, colW, rowH, {
      title: line,
      headerBg: i === 0 ? '#fee2e2' : '#f1eee8',
      lines: [],
      dashed: i > 0,
    })
  })

  txt(c, 'Catch pertama yang cocok menang; sisanya dilewati.', x + w / 2, y + h - 16, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

function drawP10Modern(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'PHP 8.0+: throw Expression', 'Modern Syntax')
  const p = easeOut(intro)
  const gap = 18
  const colW = (w - 70 - gap) / 2
  const py = y + 50
  const ph = h - 120

  c.save()
  c.globalAlpha = p
  classCard(c, x + 26, py, colW, ph, {
    stereotype: 'throw expression',
    title: 'Null coalescing & match',
    headerBg: '#dbeafe',
    lines: [
      "$email = $payload['email']",
      '  ?? throw new InvalidArgumentException(...)',
      '',
      '$status = match($kode) {',
      "  'A' => 'aktif',",
      "  default => throw new UnhandledMatchError()",
      '};',
    ],
  })
  classCard(c, x + 26 + colW + gap, py, colW, ph, {
    stereotype: 'non-capturing catch',
    title: 'catch tanpa $e',
    headerBg: '#dff0de',
    lines: ['try {', '  $token = auth();', '} catch (JwtExpiredException) {', "  redirect('/login');", '}'],
    active: true,
  })
  txt(c, 'Throw tetap exception; bedanya kini bisa dipakai sebagai ekspresi.', x + w / 2, y + h - 16, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

function drawP10Custom(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Custom Domain Exception', 'Rich Context')
  const p = easeOut(intro)
  const lw = Math.min(370, w * 0.48)
  const rw = Math.min(290, w * 0.36)
  const py = y + 50
  const ph = h - 112

  c.save()
  c.globalAlpha = p
  classCard(c, x + 26, py, lw, ph, {
    stereotype: '«exception»',
    title: 'SaldoTidakCukupException',
    headerBg: '#fee2e2',
    lines: ['extends RuntimeException', '+ string nomorRekening', '+ float saldoTersedia', '+ float nominalDiminta', '+ int code = 400', '+ __construct(...)'],
    active: true,
  })
  classCard(c, x + w - 26 - rw, py, rw, ph, {
    stereotype: 'konteks',
    title: 'Data yang dibawa',
    headerBg: '#f6e6c9',
    lines: ['Rekening: UUI-ACC-1024', 'Saldo: Rp 1.000.000', 'Diminta: Rp 1.500.000', 'Kurang: Rp 500.000', 'HTTP 400'],
  })
  arrow(c, x + 26 + lw, py + ph / 2, x + w - 26 - rw, py + ph / 2, { label: 'throw', active: true })
  txt(c, 'Pesan manusiawi + data terstruktur untuk handler.', x + w / 2, y + h - 16, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

function drawP10Chaining(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Exception Chaining / Wrapping', 'previous: $e')
  const p = easeOut(intro)
  const gap = 40
  const cw = (w - 82 - gap * 2) / 3
  const ch = Math.min(96, h * 0.28)
  const py = y + 54

  c.save()
  c.globalAlpha = p
  classCard(c, x + 26, py, cw, ch, {
    stereotype: 'low-level',
    title: 'PDOException',
    headerBg: '#fee2e2',
    lines: ['query gagal', 'driver error'],
  })
  classCard(c, x + 26 + cw + gap, py, cw, ch, {
    stereotype: 'domain',
    title: 'TransferDanaException',
    headerBg: '#f6e6c9',
    lines: ['"Transfer gagal"', 'previous: $e'],
    active: true,
  })
  classCard(c, x + 26 + (cw + gap) * 2, py, cw, ch, {
    stereotype: 'handler',
    title: 'Global Handler',
    headerBg: '#dff0de',
    lines: ['log + request id', 'response aman'],
  })
  arrow(c, x + 26 + cw, py + ch / 2, x + 26 + cw + gap, py + ch / 2, { label: 'catch' })
  arrow(c, x + 26 + cw * 2 + gap, py + ch / 2, x + 26 + (cw + gap) * 2, py + ch / 2, { label: 'throw', active: true })

  const chainW = Math.min(560, w - 52)
  const chainY = y + h - 160
  classCard(c, x + (w - chainW) / 2, chainY, chainW, 54, {
    title: 'Root cause tetap terlacak',
    headerBg: '#eef2f8',
    lines: ['TransferDanaException ← SaldoTidakCukupException ← PDOException'],
    active: true,
  })
  arrow(c, x + 26 + cw + gap + cw / 2, py + ch, x + 26 + cw + gap + cw / 2, chainY, {
    label: 'previous',
    dashed: true,
    active: true,
  })
  c.restore()
}

function drawP10Global(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Global Exception Handler', 'Produksi Aman')
  const p = easeOut(intro)
  const gap = 18
  const colW = (w - 70 - gap) / 2
  const py = y + 50
  const ph = h - 118

  c.save()
  c.globalAlpha = p
  classCard(c, x + 26, py, colW, ph, {
    stereotype: 'server log',
    title: 'Detail lengkap',
    headerBg: '#dbeafe',
    lines: ['set_exception_handler()', 'error_log($e)', 'class · message · file:line', 'request_id: req-9f2', 'user: 1024 · route: /transfer', 'alert ke monitoring'],
  })
  classCard(c, x + 26 + colW + gap, py, colW, ph, {
    stereotype: 'response pengguna',
    title: 'Aman & generik',
    headerBg: '#dff0de',
    lines: ['HTTP 500', '"Terjadi kesalahan"', 'request_id: req-9f2', 'tanpa stack trace', 'tanpa SQL / kredensial', 'hubungi support'],
    active: true,
  })
  txt(c, 'Jangan pernah menampilkan raw trace, query SQL, atau kredensial.', x + w / 2, y + h - 16, 9.2, 700, '#a13b2d', 'center')
  c.restore()
}

function drawP10Case(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Studi Kasus: RekeningBank::tarik()', 'State Konsisten')
  const p = easeOut(intro)
  const cx = x + w / 2
  const topY = y + 46
  const reqW = Math.min(230, w * 0.28)
  const throwW = Math.min(250, w * 0.3)
  const dW = 110
  const dH = 56
  const dcy = topY + 30
  const catchW = Math.min(240, w * 0.28)
  const resW = Math.min(230, w * 0.27)
  const okW = Math.min(190, w * 0.22)
  const botY = y + h - 112

  c.save()
  c.globalAlpha = p
  classCard(c, x + 26, topY, reqW, 68, {
    stereotype: 'request',
    title: 'tarik()',
    headerBg: '#dbeafe',
    lines: ['Rp 1.500.000', 'saldo Rp 1.000.000'],
  })
  diamondShape(c, cx, dcy, dW, dH)
  txt(c, 'saldo cukup?', cx, dcy, 8.8, 800, PALETTE.ink, 'center', true)
  classCard(c, x + w - 26 - throwW, topY, throwW, 68, {
    stereotype: 'throw',
    title: 'SaldoTidakCukupException',
    headerBg: '#fee2e2',
    lines: ['nomor · saldo · nominal'],
    active: true,
  })
  classCard(c, x + w - 26 - catchW, botY, catchW, 66, {
    stereotype: 'catch',
    title: '422 + pesan aman',
    headerBg: '#f6e6c9',
    lines: ['request_id untuk lapor'],
  })
  classCard(c, x + 26, botY, okW, 66, {
    stereotype: 'ya · sukses',
    title: 'Saldo berkurang',
    headerBg: '#f1eee8',
    lines: ['nominal cukup'],
  })
  classCard(c, cx - resW / 2, botY, resW, 66, {
    stereotype: 'state',
    title: 'Saldo tetap',
    headerBg: '#dff0de',
    lines: ['Rp 1.000.000', 'tanpa partial update'],
    active: true,
  })

  arrow(c, x + 26 + reqW, topY + 34, cx - dW / 2, dcy, { label: 'validasi' })
  arrow(c, cx + dW / 2, dcy, x + w - 26 - throwW, topY + 30, { label: 'tidak', active: true })
  arrow(c, cx - dW * 0.18, dcy + dH / 2, x + 26 + okW / 2, botY, { label: 'ya', dashed: true })
  arrow(c, x + w - 26 - throwW / 2, topY + 68, x + w - 26 - catchW / 2, botY, { label: 'lempar' })
  arrow(c, x + w - 26 - catchW, botY + 33, cx + resW / 2, botY + 33)
  c.restore()
}

export function drawOopScene(
  c: CanvasRenderingContext2D,
  scene: IsoScene,
  t: number,
  w: number,
  h: number,
  opts: { intro?: number } = {},
) {
  c.clearRect(0, 0, w, h)
  const bg = c.createRadialGradient(w * 0.5, h * 0.45, 20, w * 0.5, h * 0.45, Math.max(w, h) * 0.72)
  bg.addColorStop(0, 'rgba(255,255,255,.72)')
  bg.addColorStop(0.55, 'rgba(252,251,249,.35)')
  bg.addColorStop(1, 'rgba(252,251,249,0)')
  c.fillStyle = bg
  c.fillRect(0, 0, w, h)

  const padX = w < 560 ? 14 : 24
  const padTop = h > 260 ? 12 : 8
  const padBottom = h > 280 ? 52 : 26
  const x = padX
  const y = padTop
  const cw = Math.max(240, w - padX * 2)
  const ch = Math.max(180, h - padTop - padBottom)
  const intro = opts.intro ?? 1

  const kind = scene.nodes[0]?.type ?? 'oop_filosofi'
  switch (kind) {
    case 'oop_filosofi':
      drawFilosofi(c, t, x, y, cw, ch, intro)
      break
    case 'oop_taksonomi':
      drawTaksonomi(c, t, x, y, cw, ch, intro)
      break
    case 'oop_dispatch':
      drawDispatch(c, t, x, y, cw, ch, intro)
      break
    case 'oop_typehint':
      drawTypeHint(c, t, x, y, cw, ch, intro)
      break
    case 'oop_collection':
      drawCollection(c, t, x, y, cw, ch, intro)
      break
    case 'oop_extends_impl':
      drawExtendsVsImpl(c, t, x, y, cw, ch, intro)
      break
    case 'oop_instanceof':
      drawInstanceOf(c, t, x, y, cw, ch, intro)
      break
    case 'oop_ocp_notif':
      drawOcpNotif(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_failfast':
      drawP10FailFast(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_hierarchy':
      drawP10Hierarchy(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_flow':
      drawP10Flow(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_order':
      drawP10Order(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_modern':
      drawP10Modern(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_custom':
      drawP10Custom(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_chaining':
      drawP10Chaining(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_global':
      drawP10Global(c, t, x, y, cw, ch, intro)
      break
    case 'oop_p10_case':
      drawP10Case(c, t, x, y, cw, ch, intro)
      break
    default:
      drawFilosofi(c, t, x, y, cw, ch, intro)
      break
  }
}
