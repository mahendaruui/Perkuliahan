/* Pure 2D multivariate & correlation visualization renderer for StoryCanvas2D. */

import type { IsoScene } from './iso-kit'
import { PALETTE } from './iso-kit'

function clamp(v: number, a: number, b: number) {
  return Math.max(a, Math.min(b, v))
}

function easeOut(x: number) {
  return 1 - Math.pow(1 - clamp(x, 0, 1), 3)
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
  weight: number | string = 600,
  color: string = PALETTE.ink,
  align: CanvasTextAlign = 'left',
  mono = false,
  maxW?: number,
) {
  c.save()
  c.font = `${weight} ${size}px ${mono ? '"Fira Code", "JetBrains Mono", monospace' : '"Plus Jakarta Sans", sans-serif'}`
  c.fillStyle = color
  c.textAlign = align
  c.textBaseline = 'middle'
  if (maxW && maxW > 0) c.fillText(text, x, y, maxW)
  else c.fillText(text, x, y)
  c.restore()
}

function hexRgb(hex: string) {
  const h = hex.replace('#', '')
  return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)] as const
}

function mixColor(a: string, b: string, t: number) {
  const [r1, g1, b1] = hexRgb(a)
  const [r2, g2, b2] = hexRgb(b)
  const k = clamp(t, 0, 1)
  return `rgb(${Math.round(r1 + (r2 - r1) * k)},${Math.round(g1 + (g2 - g1) * k)},${Math.round(b1 + (b2 - b1) * k)})`
}

function cardFrame(c: CanvasRenderingContext2D, x: number, y: number, w: number, h: number, title: string, subtitle: string) {
  c.save()
  c.fillStyle = 'rgba(52,48,43,.12)'
  rr(c, x + 5, y + 6, w, h, 14)
  c.fill()
  c.restore()

  rr(c, x, y, w, h, 14)
  c.fillStyle = PALETTE.cream
  c.fill()

  c.save()
  rr(c, x, y, w, h, 14)
  c.clip()
  c.fillStyle = PALETTE.paper
  c.fillRect(x, y, w, 34)
  c.restore()

  c.beginPath()
  c.moveTo(x + 1, y + 34)
  c.lineTo(x + w - 1, y + 34)
  c.strokeStyle = 'rgba(52,48,43,.18)'
  c.lineWidth = 1.1
  c.stroke()

  ;[PALETTE.green, PALETTE.output, PALETTE.danger].forEach((col, i) => {
    c.beginPath()
    c.arc(x + 16 + i * 11, y + 17, 3.3, 0, Math.PI * 2)
    c.fillStyle = col
    c.fill()
    c.strokeStyle = 'rgba(52,48,43,.65)'
    c.lineWidth = 0.8
    c.stroke()
  })

  txt(c, title, x + 52, y + 17.5, 11, 800, PALETTE.ink, 'left', true, w - 220)
  if (subtitle) txt(c, subtitle, x + w - 14, y + 17.5, 9.5, 600, PALETTE.ink2, 'right')

  rr(c, x, y, w, h, 14)
  c.strokeStyle = PALETTE.ink
  c.lineWidth = 1.65
  c.stroke()
}

function plotBox(c: CanvasRenderingContext2D, x: number, y: number, w: number, h: number, cols = 4, rows = 4) {
  c.save()
  c.strokeStyle = 'rgba(143,136,126,.22)'
  c.lineWidth = 1
  c.setLineDash([3, 5])
  for (let i = 1; i < rows; i++) {
    const gy = y + (h / rows) * i
    c.beginPath()
    c.moveTo(x, gy)
    c.lineTo(x + w, gy)
    c.stroke()
  }
  for (let i = 1; i < cols; i++) {
    const gx = x + (w / cols) * i
    c.beginPath()
    c.moveTo(gx, y)
    c.lineTo(gx, y + h)
    c.stroke()
  }
  c.restore()
  c.strokeStyle = 'rgba(52,48,43,.55)'
  c.lineWidth = 1.3
  c.beginPath()
  c.moveTo(x, y)
  c.lineTo(x, y + h)
  c.lineTo(x + w, y + h)
  c.stroke()
}

function polyline(c: CanvasRenderingContext2D, pts: Array<[number, number]>, color: string, width = 2, dashed = false) {
  if (pts.length < 2) return
  c.save()
  c.beginPath()
  pts.forEach(([px, py], i) => (i === 0 ? c.moveTo(px, py) : c.lineTo(px, py)))
  c.strokeStyle = color
  c.lineWidth = width
  c.lineJoin = 'round'
  c.lineCap = 'round'
  if (dashed) c.setLineDash([5, 4])
  c.stroke()
  c.restore()
}

function legend(c: CanvasRenderingContext2D, x: number, y: number, items: Array<{ label: string; color: string }>) {
  items.forEach((item, i) => {
    const ly = y + i * 16
    c.beginPath()
    c.arc(x, ly, 4.2, 0, Math.PI * 2)
    c.fillStyle = item.color
    c.fill()
    c.strokeStyle = PALETTE.ink
    c.lineWidth = 0.9
    c.stroke()
    txt(c, item.label, x + 10, ly, 8.8, 600, PALETTE.ink2)
  })
}

/* ------------------------------------------------------------------ */
/* 1. Scatter: arah & kekuatan korelasi                               */
/* ------------------------------------------------------------------ */

function drawScatter(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'tinggi_badan_vs_berat.csv', 'n = 120 · Pearson')
  const p = easeOut(intro)
  const gap = 18
  const pw = (w - 64 - gap) / 2
  const ph = h - 118
  const py = y + 52

  c.save()
  c.globalAlpha = p
  const panels = [
    { title: 'Korelasi positif', coef: 'r = +0.78', color: PALETTE.processDark, fill: PALETTE.process, dir: 1 },
    { title: 'Korelasi negatif', coef: 'r = −0.64', color: PALETTE.dangerDark, fill: PALETTE.danger, dir: -1 },
  ]

  panels.forEach((panel, pi) => {
    const px = x + 26 + pi * (pw + gap)
    txt(c, panel.title, px, py - 10, 9.2, 800, PALETTE.ink2)
    plotBox(c, px, py, pw, ph, 4, 4)
    const points = 13
    for (let i = 0; i < points; i++) {
      const u = (i + 0.6) / (points + 0.2)
      const noise = Math.sin(i * 2.3 + pi) * 0.075 + Math.cos(i * 1.1) * 0.035
      const vy = panel.dir > 0 ? 0.14 + 0.72 * u + noise : 0.86 - 0.62 * u + noise
      const ax = px + u * pw
      const ay = py + ph - clamp(vy, 0.04, 0.96) * ph
      const reveal = clamp(p * 1.4 - i * 0.035, 0, 1)
      if (reveal <= 0) continue
      c.beginPath()
      c.arc(ax, ay, 4.2 * reveal, 0, Math.PI * 2)
      c.fillStyle = panel.fill
      c.fill()
      c.strokeStyle = PALETTE.ink
      c.lineWidth = 1.1
      c.stroke()
    }
    const y1 = panel.dir > 0 ? py + ph - 0.16 * ph : py + ph - 0.85 * ph
    const y2 = panel.dir > 0 ? py + ph - 0.84 * ph : py + ph - 0.25 * ph
    polyline(c, [[px, y1], [px + pw, y2]], panel.color, 2.2)
    if (panel.dir > 0) txt(c, panel.coef, px + 8, py + 16, 12, 800, panel.color, 'left', true)
    else txt(c, panel.coef, px + pw - 8, py + 16, 12, 800, panel.color, 'right', true)
  })
  txt(c, 'r hanya mengukur hubungan linear — bukan bukti sebab-akibat.', x + w / 2, y + h - 20, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 2. Pearson vs Spearman vs Kendall                                  */
/* ------------------------------------------------------------------ */

function drawCoefficients(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Tiga koefisien korelasi', 'Asumsi & kekuatan')
  const p = easeOut(intro)
  const gap = 14
  const pw = (w - 64 - gap * 2) / 3
  const ph = h - 128
  const py = y + 54
  const specs = [
    { title: 'Pearson (r)', coef: '+0.86', color: PALETTE.processDark, kind: 'linear', note: 'linear · normal' },
    { title: 'Spearman (ρ)', coef: '+0.88', color: PALETTE.greenDark, kind: 'mono', note: 'monotonik · rank' },
    { title: 'Kendall (τ)', coef: '+0.58', color: PALETTE.dangerDark, kind: 'noisy', note: 'concordance · outlier' },
  ]

  c.save()
  c.globalAlpha = p
  specs.forEach((spec, si) => {
    const px = x + 26 + si * (pw + gap)
    txt(c, spec.title, px, py - 10, 9.4, 800, PALETTE.ink2)
    plotBox(c, px, py, pw, ph, 3, 3)
    const count = 12
    for (let i = 0; i < count; i++) {
      const u = (i + 0.5) / count
      let v: number
      if (spec.kind === 'linear') v = 0.14 + 0.7 * u + Math.sin(i * 1.7) * 0.05
      else if (spec.kind === 'mono') v = 0.08 + 0.8 * Math.sqrt(u) + Math.sin(i * 2.1) * 0.045
      else v = 0.12 + 0.62 * u + (i === count - 2 ? 0.32 : Math.sin(i * 3.1) * 0.14)
      const ax = px + u * pw
      const ay = py + ph - clamp(v, 0.03, 0.97) * ph
      c.beginPath()
      c.arc(ax, ay, 3.7, 0, Math.PI * 2)
      c.fillStyle = si === 2 ? PALETTE.danger : si === 1 ? PALETTE.green : PALETTE.process
      c.fill()
      c.strokeStyle = PALETTE.ink
      c.lineWidth = 1
      c.stroke()
    }
    if (spec.kind === 'mono') {
      const curve: Array<[number, number]> = []
      for (let i = 0; i <= 18; i++) {
        const u = i / 18
        curve.push([px + u * pw, py + ph - (0.08 + 0.8 * Math.sqrt(u)) * ph])
      }
      polyline(c, curve, spec.color, 1.8)
    } else {
      polyline(c, [[px, py + ph - 0.12 * ph], [px + pw, py + ph - 0.82 * ph]], spec.color, 1.8)
    }
    txt(c, spec.coef, px + pw - 5, py + 14, 11, 800, spec.color, 'right', true)
    txt(c, spec.note, px + pw / 2, py + ph + 14, 8.2, 600, PALETTE.ink2, 'center', true)
  })
  txt(c, 'Pilih koefisien sesuai bentuk hubungan dan distribusi data.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 3. Correlation heatmap + triangular mask                           */
/* ------------------------------------------------------------------ */

function drawHeatmap(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'corr_penguins · heatmap', 'Triangular mask')
  const p = easeOut(intro)
  const labels = ['bill L', 'bill D', 'flipper', 'mass', 'year']
  const matrix = [
    [1.0, 0.32, 0.66, 0.59, 0.05],
    [0.32, 1.0, -0.13, -0.47, -0.09],
    [0.66, -0.13, 1.0, 0.87, 0.05],
    [0.59, -0.47, 0.87, 1.0, 0.06],
    [0.05, -0.09, 0.05, 0.06, 1.0],
  ]
  const labelW = 58
  const availW = w - 220
  const availH = h - 104
  const cell = Math.max(22, Math.min(availW / 5, availH / 5))
  const groupW = labelW + cell * 5 + 60
  const gx = x + Math.max(26, (w - groupW) / 2) + labelW
  const gy = y + 52

  c.save()
  c.globalAlpha = p
  labels.forEach((lab, i) => {
    txt(c, lab, gx + i * cell + cell / 2, gy - 12, 8.2, 700, PALETTE.ink2, 'center', true)
    txt(c, lab, gx - 10, gy + i * cell + cell / 2, 8.2, 700, PALETTE.ink2, 'right', true)
  })

  for (let row = 0; row < 5; row++) {
    for (let col = 0; col < 5; col++) {
      const cx = gx + col * cell
      const cy = gy + row * cell
      const val = matrix[row][col]
      if (col > row) {
        c.fillStyle = 'rgba(244,235,224,.55)'
        c.fillRect(cx, cy, cell - 1.5, cell - 1.5)
        c.strokeStyle = 'rgba(143,136,126,.18)'
        c.lineWidth = 1
        c.strokeRect(cx + 0.5, cy + 0.5, cell - 2.5, cell - 2.5)
        continue
      }
      const strength = Math.abs(val)
      const base = val >= 0 ? PALETTE.process : PALETTE.danger
      c.fillStyle = val === 1 ? mixColor(PALETTE.cream, PALETTE.process, 0.35) : mixColor(PALETTE.cream, base, 0.18 + strength * 0.62)
      c.fillRect(cx, cy, cell - 1.5, cell - 1.5)
      c.strokeStyle = 'rgba(52,48,43,.28)'
      c.lineWidth = 0.9
      c.strokeRect(cx + 0.5, cy + 0.5, cell - 2.5, cell - 2.5)
      txt(c, val.toFixed(2).replace('0.', '.'), cx + cell / 2 - 0.75, cy + cell / 2, Math.max(8, cell * 0.2), 800, strength > 0.55 ? PALETTE.cream : PALETTE.ink, 'center', true)
    }
  }

  // colorbar
  const cbX = gx + cell * 5 + 20
  const cbY = gy
  const cbH = cell * 5
  for (let i = 0; i < 60; i++) {
    const v = 1 - (i / 59) * 2
    c.fillStyle = v >= 0 ? mixColor(PALETTE.cream, PALETTE.process, v) : mixColor(PALETTE.cream, PALETTE.danger, -v)
    c.fillRect(cbX, cbY + (i / 60) * cbH, 10, cbH / 60 + 1)
  }
  c.strokeStyle = PALETTE.ink2
  c.lineWidth = 1
  c.strokeRect(cbX, cbY, 10, cbH)
  txt(c, '+1', cbX + 16, cbY + 5, 8, 700, PALETTE.ink2, 'left', true)
  txt(c, '0', cbX + 16, cbY + cbH / 2, 8, 700, PALETTE.ink2, 'left', true)
  txt(c, '−1', cbX + 16, cbY + cbH - 5, 8, 700, PALETTE.ink2, 'left', true)

  txt(c, 'Segitiga atas dipotong: informasi simetris, data-ink lebih hemat.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 4. Bubble chart                                                    */
/* ------------------------------------------------------------------ */

function drawBubble(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'gapminder_2007 · bubble', '4 dimensi')
  const p = easeOut(intro)
  const px = x + 44
  const py = y + 54
  const pw = w - 190
  const ph = h - 112
  const groups = [
    { label: 'Asia', color: PALETTE.process, pts: [[0.18, 0.42, 0.9], [0.34, 0.55, 0.7], [0.5, 0.62, 0.55], [0.62, 0.48, 0.42], [0.76, 0.7, 0.3]] },
    { label: 'Afrika', color: PALETTE.output, pts: [[0.12, 0.28, 0.5], [0.26, 0.32, 0.4], [0.4, 0.24, 0.3], [0.55, 0.38, 0.24]] },
    { label: 'Eropa', color: PALETTE.green, pts: [[0.5, 0.82, 0.28], [0.64, 0.86, 0.22], [0.78, 0.8, 0.18]] },
    { label: 'Amerika', color: PALETTE.violet, pts: [[0.3, 0.74, 0.36], [0.46, 0.68, 0.3], [0.58, 0.76, 0.2]] },
  ]

  c.save()
  c.globalAlpha = p
  plotBox(c, px, py, pw, ph, 4, 4)
  groups.forEach((g) => {
    g.pts.forEach(([u, v, s]) => {
      const ax = px + u * pw
      const ay = py + ph - v * ph
      c.beginPath()
      c.arc(ax, ay, 5 + s * 17, 0, Math.PI * 2)
      c.fillStyle = g.color
      c.globalAlpha = p * 0.72
      c.fill()
      c.globalAlpha = p
      c.strokeStyle = PALETTE.ink
      c.lineWidth = 1
      c.stroke()
    })
  })

  txt(c, 'GDP per kapita →', px + pw / 2, py + ph + 16, 8.4, 700, PALETTE.ink2, 'center')
  c.save()
  c.translate(px - 14, py + ph / 2)
  c.rotate(-Math.PI / 2)
  txt(c, 'harapan hidup →', 0, 0, 8.4, 700, PALETTE.ink2, 'center')
  c.restore()

  legend(c, x + w - 130, y + 58, groups.map((g) => ({ label: g.label, color: g.color })))
  txt(c, 'ukuran = populasi', x + w - 130, y + 58 + 4 * 16 + 2, 8.2, 600, PALETTE.ink2)
  txt(c, 'warna = benua', x + w - 130, y + 58 + 4 * 16 + 15, 8.2, 600, PALETTE.ink2)

  txt(c, 'Empat variabel dalam satu bidang: x, y, ukuran, warna.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 5. Pair plot / scatter matrix                                      */
/* ------------------------------------------------------------------ */

function drawPairPlot(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'penguins · pair plot', '3 variabel · 3 spesies')
  const p = easeOut(intro)
  const vars = ['bill L', 'flipper', 'mass']
  const labelW = 42
  const topH = 18
  const gridW = w - 70 - labelW
  const gridH = h - 106 - topH
  const cell = Math.min(gridW / 3, gridH / 3)
  const gx = x + (w - cell * 3) / 2 - 22
  const gy = y + 50 + topH
  const species = [
    { color: PALETTE.process, seed: 0.9 },
    { color: PALETTE.output, seed: 2.1 },
    { color: PALETTE.green, seed: 3.7 },
  ]

  c.save()
  c.globalAlpha = p
  vars.forEach((v, i) => {
    txt(c, v, gx + i * cell + cell / 2, gy - 9, 8, 700, PALETTE.ink2, 'center', true)
    txt(c, v, gx - 8, gy + i * cell + cell / 2, 8, 700, PALETTE.ink2, 'right', true)
  })

  for (let row = 0; row < 3; row++) {
    for (let col = 0; col < 3; col++) {
      const cx = gx + col * cell
      const cy = gy + row * cell
      c.fillStyle = '#fffaf2'
      c.fillRect(cx + 1, cy + 1, cell - 2, cell - 2)
      c.strokeStyle = 'rgba(52,48,43,.22)'
      c.lineWidth = 0.9
      c.strokeRect(cx + 1, cy + 1, cell - 2, cell - 2)

      if (row === col) {
        species.forEach((sp, si) => {
          c.beginPath()
          for (let k = 0; k <= 20; k++) {
            const u = k / 20
            const bump = Math.exp(-Math.pow((u - (0.32 + si * 0.16)) * 3.4, 2))
            const bx = cx + 8 + u * (cell - 16)
            const by = cy + cell - 10 - bump * (cell - 26)
            if (k === 0) c.moveTo(bx, by)
            else c.lineTo(bx, by)
          }
          c.strokeStyle = sp.color
          c.lineWidth = 1.3
          c.stroke()
        })
      } else {
        species.forEach((sp, si) => {
          for (let k = 0; k < 9; k++) {
            const u = 0.12 + ((k * 0.093 + sp.seed * 0.07) % 0.76)
            const v = clamp(u * 0.62 + 0.12 + Math.sin(k * 2.7 + sp.seed + row * 2 + col) * 0.12, 0.06, 0.94)
            c.beginPath()
            c.arc(cx + 8 + u * (cell - 16), cy + cell - 8 - v * (cell - 16), 2.1, 0, Math.PI * 2)
            c.fillStyle = sp.color
            c.globalAlpha = p * 0.85
            c.fill()
            c.globalAlpha = p
          }
        })
      }
    }
  }

  legend(c, x + w - 94, y + 54, species.map((sp, i) => ({ label: ['Adelie', 'Chinstrap', 'Gentoo'][i], color: sp.color })))
  txt(c, 'Diagonal = distribusi; selain diagonal = hubungan pasangan.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 6. Parallel coordinates                                            */
/* ------------------------------------------------------------------ */

function drawParallel(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'parallel coordinates · penguins', 'profil lintas variabel')
  const p = easeOut(intro)
  const axes = ['bill L', 'bill D', 'flipper', 'mass']
  const left = x + 44
  const right = x + w - 38
  const top = y + 58
  const bottom = y + h - 48
  const axisX = axes.map((_, i) => left + (i / (axes.length - 1)) * (right - left))
  const species = [
    { color: PALETTE.process, seed: 0.8 },
    { color: PALETTE.output, seed: 2.4 },
    { color: PALETTE.green, seed: 4.1 },
  ]

  c.save()
  c.globalAlpha = p
  axes.forEach((label, i) => {
    c.strokeStyle = 'rgba(52,48,43,.55)'
    c.lineWidth = 1.2
    c.beginPath()
    c.moveTo(axisX[i], top)
    c.lineTo(axisX[i], bottom)
    c.stroke()
    txt(c, label, axisX[i], top - 10, 8.4, 800, PALETTE.ink2, 'center', true)
    for (let k = 0; k <= 4; k++) {
      c.beginPath()
      c.arc(axisX[i], top + (k / 4) * (bottom - top), 1.6, 0, Math.PI * 2)
      c.fillStyle = 'rgba(52,48,43,.4)'
      c.fill()
    }
  })

  species.forEach((sp, si) => {
    for (let line = 0; line < 4; line++) {
      const values = axes.map((_, ai) => {
        const base = 0.38 + si * 0.12
        return clamp(base + Math.sin(line * 1.9 + ai * 2.3 + sp.seed) * 0.22 + ai * 0.04, 0.08, 0.92)
      })
      const highlight = si === 0 && line === 0
      c.beginPath()
      values.forEach((v, ai) => {
        const ax = axisX[ai]
        const ay = bottom - v * (bottom - top)
        if (ai === 0) c.moveTo(ax, ay)
        else c.lineTo(ax, ay)
      })
      c.strokeStyle = sp.color
      c.globalAlpha = highlight ? p : p * 0.38
      c.lineWidth = highlight ? 2.6 : 1.3
      c.stroke()
    }
  })
  c.globalAlpha = p

  legend(c, x + w - 104, y + h - 70, species.map((sp, i) => ({ label: ['Adelie', 'Chinstrap', 'Gentoo'][i], color: sp.color })))
  txt(c, 'Urutan sumbu mengubah cerita — pilih urutan yang bermakna.', x + 26, y + h - 18, 9.2, 700, PALETTE.ink2, 'left')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 7. Anscombe's quartet                                              */
/* ------------------------------------------------------------------ */

function drawAnscombe(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, "Anscombe's quartet", 'statistik sama · bentuk beda')
  const p = easeOut(intro)
  const xs = [10, 8, 13, 9, 11, 14, 6, 4, 12, 7, 5]
  const ys = [
    [8.04, 6.95, 7.58, 8.81, 8.33, 9.96, 7.24, 4.26, 10.84, 4.82, 5.68],
    [9.14, 8.14, 8.74, 8.77, 9.26, 8.1, 6.13, 3.1, 9.13, 7.26, 4.74],
    [7.46, 6.77, 12.74, 7.11, 7.81, 8.84, 6.08, 5.39, 8.15, 6.42, 5.73],
    [6.58, 5.76, 7.71, 8.84, 8.47, 7.04, 5.25, 12.5, 5.56, 7.91, 6.89],
  ]
  const xs4 = [8, 8, 8, 8, 8, 8, 8, 19, 8, 8, 8]
  const gap = 12
  const pw = (w - 60 - gap) / 2
  const ph = (h - 100 - gap) / 2
  const ox = x + 26
  const oy = y + 46
  const colors = [PALETTE.process, PALETTE.green, PALETTE.danger, PALETTE.violet]
  const titles = ['I · linear', 'II · kurva', 'III · outlier', 'IV · leverage']

  c.save()
  c.globalAlpha = p
  for (let i = 0; i < 4; i++) {
    const px = ox + (i % 2) * (pw + gap)
    const py = oy + Math.floor(i / 2) * (ph + gap)
    c.fillStyle = '#fffaf2'
    c.fillRect(px, py, pw, ph)
    c.strokeStyle = 'rgba(52,48,43,.35)'
    c.lineWidth = 1
    c.strokeRect(px, py, pw, ph)
    txt(c, titles[i], px + 6, py + 10, 8.2, 800, PALETTE.ink2, 'left', true)

    const dataX = i === 3 ? xs4 : xs
    dataX.forEach((vx, k) => {
      const vy = ys[i][k]
      const ax = px + 10 + (vx / 20) * (pw - 20)
      const ay = py + ph - 10 - (vy / 14) * (ph - 22)
      c.beginPath()
      c.arc(ax, ay, 3, 0, Math.PI * 2)
      c.fillStyle = colors[i]
      c.fill()
      c.strokeStyle = PALETTE.ink
      c.lineWidth = 0.8
      c.stroke()
    })
    polyline(c, [[px + 10, py + ph - 10 - (3 / 14) * (ph - 22)], [px + pw - 10, py + ph - 10 - (13 / 14) * (ph - 22)]], PALETTE.ink2, 1.2, true)
  }

  txt(c, 'mean x = 9 · mean y = 7.5 · var x = 11 · r = 0.816 · garis y = 3 + 0.5x', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 8. Spurious correlation & Simpson's paradox                        */
/* ------------------------------------------------------------------ */

function drawSpurious(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'Dua jebakan statistik', 'konfounder & agregasi')
  const p = easeOut(intro)
  const gap = 18
  const pw = (w - 64 - gap) / 2
  const ph = h - 120
  const py = y + 54

  c.save()
  c.globalAlpha = p
  // Left: spurious time series
  const lx = x + 26
  txt(c, 'Korelasi semu', lx, py - 10, 9.4, 800, PALETTE.ink2)
  plotBox(c, lx, py, pw, ph, 4, 3)
  const months = 12
  const ice: Array<[number, number]> = []
  const drown: Array<[number, number]> = []
  for (let i = 0; i < months; i++) {
    const u = i / (months - 1)
    const ax = lx + u * pw
    const vy = 0.18 + 0.62 * u + Math.sin(i * 1.3) * 0.03
    const vy2 = 0.24 + 0.5 * u + Math.cos(i * 1.1) * 0.04
    ice.push([ax, py + ph - vy * ph])
    drown.push([ax, py + ph - vy2 * ph])
  }
  polyline(c, ice, PALETTE.processDark, 2.2)
  polyline(c, drown, PALETTE.dangerDark, 2.2, true)
  txt(c, 'es krim', lx + 6, py + 12, 8.2, 700, PALETTE.processDark)
  txt(c, 'tenggelam', lx + 58, py + 12, 8.2, 700, PALETTE.dangerDark)
  txt(c, 'confounder: suhu musim panas', lx + pw / 2, py + ph + 14, 8.2, 600, PALETTE.ink2, 'center')

  // Right: Simpson's paradox
  const rx = x + 26 + pw + gap
  txt(c, 'Paradoks Simpson', rx, py - 10, 9.4, 800, PALETTE.ink2)
  plotBox(c, rx, py, pw, ph, 4, 3)
  const groupA: Array<[number, number]> = []
  const groupB: Array<[number, number]> = []
  for (let i = 0; i < 6; i++) {
    const u = 0.08 + (i / 5) * 0.36
    groupA.push([rx + u * pw, py + ph - (0.55 + u * 0.5) * ph])
  }
  for (let i = 0; i < 6; i++) {
    const u = 0.5 + (i / 5) * 0.4
    groupB.push([rx + u * pw, py + ph - (0.05 + u * 0.45) * ph])
  }
  groupA.forEach(([ax, ay]) => {
    c.beginPath()
    c.arc(ax, ay, 3.2, 0, Math.PI * 2)
    c.fillStyle = PALETTE.process
    c.fill()
    c.strokeStyle = PALETTE.ink
    c.lineWidth = 0.8
    c.stroke()
  })
  groupB.forEach(([ax, ay]) => {
    c.beginPath()
    c.arc(ax, ay, 3.2, 0, Math.PI * 2)
    c.fillStyle = PALETTE.output
    c.fill()
    c.strokeStyle = PALETTE.ink
    c.lineWidth = 0.8
    c.stroke()
  })
  polyline(c, [[groupA[0][0], groupA[0][1]], [groupA[5][0], groupA[5][1]]], PALETTE.processDark, 1.8)
  polyline(c, [[groupB[0][0], groupB[0][1]], [groupB[5][0], groupB[5][1]]], PALETTE.outputDark, 1.8)
  polyline(c, [[groupA[0][0], groupA[0][1] + 8], [groupB[5][0], groupB[5][1] - 4]], PALETTE.dangerDark, 1.6, true)
  txt(c, 'agregat turun', rx + pw - 6, py + ph - 8, 8.2, 700, PALETTE.dangerDark, 'right')
  txt(c, 'dua kelompok naik', rx + pw / 2, py + ph + 14, 8.2, 600, PALETTE.ink2, 'center')

  txt(c, 'Selalu periksa variabel ketiga dan cara data dikelompokkan.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 9. Treemap                                                         */
/* ------------------------------------------------------------------ */

function drawTreemap(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'gapminder · treemap populasi', 'luas = besaran · warna = metrik')
  const p = easeOut(intro)
  const ox = x + 26
  const oy = y + 50
  const tw = w - 172
  const th = h - 94
  const colors = {
    Asia: PALETTE.process,
    Afrika: PALETTE.output,
    Eropa: PALETTE.green,
    Amerika: PALETTE.violet,
    Oseania: PALETTE.raw,
  }

  const block = (bx: number, by: number, bw: number, bh: number, color: string, label?: string, value?: string, sub?: boolean) => {
    c.fillStyle = color
    c.globalAlpha = p * (sub ? 0.72 : 0.82)
    c.fillRect(bx, by, bw, bh)
    c.globalAlpha = p
    c.strokeStyle = 'rgba(52,48,43,.4)'
    c.lineWidth = 1
    c.strokeRect(bx + 0.5, by + 0.5, bw - 1, bh - 1)
    if (label) txt(c, label, bx + 8, by + 16, 9.4, 800, PALETTE.ink, 'left', false, bw - 16)
    if (value) txt(c, value, bx + 8, by + 30, 8.4, 700, PALETTE.ink, 'left', true, bw - 16)
  }

  c.save()
  c.globalAlpha = p
  // Asia = 60% of the area
  const asiaW = tw * 0.6
  block(ox, oy, asiaW, th, colors.Asia, 'Asia', '4,7 M')
  block(ox, oy, asiaW, th * 0.55, colors.Asia, 'Tiongkok', '1,4 M', true)
  block(ox, oy + th * 0.55, asiaW, th * 0.45, colors.Asia, 'India', '1,3 M', true)

  // Right column: 40% split into Africa 35%, Americas 35%, Europe 26%, Oceania 4%
  const rx = ox + asiaW
  const rw = tw - asiaW
  block(rx, oy, rw, th * 0.35, colors.Afrika, 'Afrika', '1,2 M')
  block(rx, oy + th * 0.35, rw, th * 0.35, colors.Amerika, 'Amerika', '1,0 M')
  block(rx, oy + th * 0.70, rw, th * 0.26, colors.Eropa, 'Eropa', '0,75 M')
  block(rx, oy + th * 0.96, rw, th * 0.04, colors.Oseania)
  txt(c, 'Oseania 0,04 M', rx + 6, oy + th * 0.96 + th * 0.02, 7.6, 700, PALETTE.ink2, 'left', true, rw - 12)

  legend(c, x + w - 128, y + 52, [
    { label: 'Asia', color: colors.Asia },
    { label: 'Afrika', color: colors.Afrika },
    { label: 'Eropa', color: colors.Eropa },
    { label: 'Amerika', color: colors.Amerika },
    { label: 'Oseania', color: colors.Oseania },
  ])
  txt(c, 'Area membandingkan proporsi; label menjaga presisi.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */
/* 10. Sankey / funnel                                                */
/* ------------------------------------------------------------------ */

function drawSankey(c: CanvasRenderingContext2D, t: number, x: number, y: number, w: number, h: number, intro: number) {
  cardFrame(c, x, y, w, h, 'funnel_konversi · Sankey', 'aliran & drop-off')
  const p = easeOut(intro)
  const stages = [
    { label: 'Pengunjung', value: 10000, color: PALETTE.process },
    { label: 'Masuk keranjang', value: 3200, color: PALETTE.violet },
    { label: 'Checkout', value: 1800, color: PALETTE.output },
    { label: 'Pembayaran', value: 1200, color: PALETTE.green },
  ]
  const maxV = stages[0].value
  const top = y + 62
  const bottom = y + h - 58
  const maxH = bottom - top
  const colGap = (w - 80) / 3
  const x0 = x + 42
  const nodeW = Math.max(10, w * 0.016)

  c.save()
  c.globalAlpha = p
  // Bands
  for (let i = 0; i < stages.length - 1; i++) {
    const h1 = (stages[i].value / maxV) * maxH * 0.72
    const h2 = (stages[i + 1].value / maxV) * maxH * 0.72
    const x1 = x0 + i * colGap + nodeW
    const x2 = x0 + (i + 1) * colGap
    const y1 = top + (maxH - h1) / 2
    const y2 = top + (maxH - h2) / 2
    c.beginPath()
    c.moveTo(x1, y1)
    c.bezierCurveTo(x1 + colGap * 0.45, y1, x2 - colGap * 0.45, y2, x2, y2)
    c.lineTo(x2, y2 + h2)
    c.bezierCurveTo(x2 - colGap * 0.45, y2 + h2, x1 + colGap * 0.45, y1 + h1, x1, y1 + h1)
    c.closePath()
    c.fillStyle = mixColor(stages[i].color, stages[i + 1].color, 0.4)
    c.globalAlpha = p * 0.34
    c.fill()
    c.globalAlpha = p
  }

  // Nodes
  stages.forEach((stage, i) => {
    const hh = (stage.value / maxV) * maxH * 0.72
    const nx = x0 + i * colGap
    const ny = top + (maxH - hh) / 2
    c.fillStyle = stage.color
    c.fillRect(nx, ny, nodeW, hh)
    c.strokeStyle = PALETTE.ink
    c.lineWidth = 1.1
    c.strokeRect(nx, ny, nodeW, hh)
    txt(c, stage.label, nx + nodeW / 2, top - 18, 8.8, 800, PALETTE.ink2, 'center', false)
    txt(c, stage.value.toLocaleString('id-ID'), nx + nodeW / 2, bottom + 16, 9.2, 800, stage.color, 'center', true)
    if (i < stages.length - 1) {
      const pct = Math.round((stages[i + 1].value / stage.value) * 100)
      txt(c, `${pct}%`, nx + colGap * 0.52, top + maxH / 2 - 12, 8.6, 800, PALETTE.ink2, 'center', true)
      txt(c, `−${100 - pct}%`, nx + colGap * 0.52, top + maxH / 2 + 2, 8.2, 600, PALETTE.dangerDark, 'center', true)
    }
  })

  txt(c, 'Lebar pita = volume; selisih lebar = drop-off.', x + w / 2, y + h - 18, 9.2, 700, PALETTE.ink2, 'center')
  c.restore()
}

/* ------------------------------------------------------------------ */

export function drawMultivariateScene(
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

  const padX = w < 560 ? 18 : 28
  const padTop = h > 260 ? 12 : 8
  const padBottom = h > 280 ? 52 : 26
  const x = padX
  const y = padTop
  const cw = Math.max(240, w - padX * 2)
  const ch = Math.max(180, h - padTop - padBottom)
  const intro = opts.intro ?? 1

  const kind = scene.nodes[0]?.type ?? 'mv_scatter'
  switch (kind) {
    case 'mv_scatter':
      drawScatter(c, t, x, y, cw, ch, intro)
      break
    case 'mv_coeffs':
      drawCoefficients(c, t, x, y, cw, ch, intro)
      break
    case 'mv_heatmap':
      drawHeatmap(c, t, x, y, cw, ch, intro)
      break
    case 'mv_bubble':
      drawBubble(c, t, x, y, cw, ch, intro)
      break
    case 'mv_pairplot':
      drawPairPlot(c, t, x, y, cw, ch, intro)
      break
    case 'mv_parallel':
      drawParallel(c, t, x, y, cw, ch, intro)
      break
    case 'mv_anscombe':
      drawAnscombe(c, t, x, y, cw, ch, intro)
      break
    case 'mv_spurious':
      drawSpurious(c, t, x, y, cw, ch, intro)
      break
    case 'mv_treemap':
      drawTreemap(c, t, x, y, cw, ch, intro)
      break
    case 'mv_sankey':
      drawSankey(c, t, x, y, cw, ch, intro)
      break
    default:
      drawScatter(c, t, x, y, cw, ch, intro)
      break
  }
}
