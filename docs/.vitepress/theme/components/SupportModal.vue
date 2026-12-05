<template>
  <Teleport to="body">
    <Transition name="support-fade">
      <div v-if="supportOpen" class="support-overlay" @click.self="closeSupport">
        <div
          ref="dialogEl"
          class="support-dialog"
          :class="{ 'is-dark': isDark }"
          role="dialog"
          aria-modal="true"
          aria-labelledby="support-title"
          aria-describedby="support-lead support-note"
        >
          <button ref="closeBtn" class="support-close" type="button" aria-label="Tutup dialog dukungan" @click="closeSupport">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" /></svg>
          </button>

          <div class="support-main">
            <div class="support-head">
              <span class="support-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M4.5 9.5h11v5.8a4.7 4.7 0 0 1-4.7 4.7H9.2a4.7 4.7 0 0 1-4.7-4.7V9.5Z" />
                  <path d="M15.5 11h1.6a2.5 2.5 0 0 1 0 5h-1.6" />
                  <path d="M7.4 6.6c0-1 1.1-1.2 1.1-2.2M10.6 6.6c0-1 1.1-1.2 1.1-2.2" />
                </svg>
              </span>
              <span class="support-eyebrow">DUKUNGAN <em>/ 01</em></span>
            </div>

            <h2 id="support-title" class="support-title">Traktir Mahendar kopi?</h2>
            <p id="support-lead" class="support-lead">
              Bahan ajar ini gratis dan tanpa iklan. Kalau situs ini membantumu, dukungan kecil membuatnya tetap hidup.
            </p>

            <div class="support-tabs-block">
              <span class="support-label">PILIH CARA MENDUKUNG</span>
              <div class="support-tabs" role="tablist" aria-label="Pilih penyedia dukungan">
                <button
                  v-for="(p, i) in providers"
                  :id="`support-tab-${p.id}`"
                  :key="p.id"
                  class="support-tab"
                  :class="{ 'is-active': active === i }"
                  type="button"
                  role="tab"
                  :aria-selected="active === i"
                  :aria-controls="`support-panel-${p.id}`"
                  :tabindex="active === i ? 0 : -1"
                  @click="active = i"
                  @keydown="onTabKey($event, i)"
                >
                  {{ p.label }}
                </button>
              </div>
            </div>

            <div
              :id="`support-panel-${provider.id}`"
              class="support-actions"
              role="tabpanel"
              :aria-labelledby="`support-tab-${provider.id}`"
            >
              <a class="support-cta" :href="provider.url" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 16.4S3.6 12.7 3.6 8.5a3.4 3.4 0 0 1 6.4-1.6 3.4 3.4 0 0 1 6.4 1.6c0 4.2-6.4 7.9-6.4 7.9Z" /></svg>
                Dukung via {{ provider.label }}
              </a>
              <button class="support-copy" type="button" @click="copyLink">
                <svg viewBox="0 0 20 20" aria-hidden="true">
                  <rect x="7" y="7" width="9" height="9" rx="1.6" />
                  <path d="M13 7V5.6A1.6 1.6 0 0 0 11.4 4H5.6A1.6 1.6 0 0 0 4 5.6v5.8A1.6 1.6 0 0 0 5.6 13H7" />
                </svg>
                {{ copied ? 'Tautan disalin' : 'Salin tautan' }}
              </button>
              <span class="support-sr" aria-live="polite">{{ copied ? `Tautan ${provider.label} disalin` : '' }}</span>
            </div>

            <a class="support-url" :href="provider.url" target="_blank" rel="noopener noreferrer">{{ provider.display }}</a>
          </div>

          <div class="support-qr">
            <a class="support-qr-frame" :href="provider.url" target="_blank" rel="noopener noreferrer">
              <img :src="withBase(provider.qr)" :alt="`Kode QR untuk mendukung via ${provider.label}`" width="220" height="220" />
            </a>
            <p class="support-qr-caption">Pindai untuk membuka {{ provider.label }}</p>
            <span class="support-thanks">TERIMA KASIH SUDAH MENDUKUNG.</span>
          </div>

          <p id="support-note" class="support-note">
            Dukungan diproses oleh penyedia pembayaran pilihanmu. Situs ini tidak menyimpan data pembayaran.
          </p>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useData, withBase } from 'vitepress'
import { closeSupport, openSupport, supportOpen } from './support-state'

const { isDark } = useData()

const providers = [
  {
    id: 'paypal',
    label: 'PayPal',
    url: 'https://paypal.me/hendartea',
    display: 'paypal.me/hendartea',
    qr: '/support/qr-paypal.svg',
  },
  {
    id: 'trakteer',
    label: 'Trakteer',
    url: 'https://trakteer.id/mahendar_dwi_payana',
    display: 'trakteer.id/mahendar_dwi_payana',
    qr: '/support/qr-trakteer.svg',
  },
  {
    id: 'saweria',
    label: 'Saweria',
    url: 'https://saweria.co/hendartea',
    display: 'saweria.co/hendartea',
    qr: '/support/qr-saweria.svg',
  },
] as const

const active = ref(0)
const copied = ref(false)
const dialogEl = ref<HTMLElement | null>(null)
const closeBtn = ref<HTMLButtonElement | null>(null)

let copyTimer: ReturnType<typeof setTimeout> | undefined
let lastFocused: HTMLElement | null = null
let previousOverflow = ''

const provider = computed(() => providers[active.value])

async function copyLink() {
  const url = provider.value.url
  try {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(url)
    } else {
      throw new Error('clipboard unavailable')
    }
  } catch {
    const area = document.createElement('textarea')
    area.value = url
    area.setAttribute('readonly', '')
    area.style.position = 'fixed'
    area.style.opacity = '0'
    document.body.appendChild(area)
    area.select()
    document.execCommand('copy')
    area.remove()
  }

  copied.value = true
  if (copyTimer) clearTimeout(copyTimer)
  copyTimer = setTimeout(() => {
    copied.value = false
  }, 2200)
}

function onTabKey(event: KeyboardEvent, index: number) {
  if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return
  event.preventDefault()
  const next =
    event.key === 'ArrowRight'
      ? (index + 1) % providers.length
      : (index - 1 + providers.length) % providers.length
  active.value = next
  nextTick(() => document.getElementById(`support-tab-${providers[next].id}`)?.focus())
}

function onKeydown(event: KeyboardEvent) {
  if (!supportOpen.value) return
  if (event.key === 'Escape') {
    event.preventDefault()
    closeSupport()
    return
  }
  if (event.key !== 'Tab' || !dialogEl.value) return

  const focusables = Array.from(
    dialogEl.value.querySelectorAll<HTMLElement>('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'),
  ).filter((el) => el.offsetParent !== null)
  if (!focusables.length) return

  const first = focusables[0]
  const last = focusables[focusables.length - 1]
  const current = document.activeElement as HTMLElement | null

  if (event.shiftKey && (current === first || !dialogEl.value.contains(current))) {
    event.preventDefault()
    last.focus()
  } else if (!event.shiftKey && current === last) {
    event.preventDefault()
    first.focus()
  }
}

watch(supportOpen, async (isOpen) => {
  if (typeof document === 'undefined') return
  if (isOpen) {
    lastFocused = document.activeElement instanceof HTMLElement ? document.activeElement : null
    previousOverflow = document.body.style.overflow
    document.body.style.overflow = 'hidden'
    active.value = 0
    copied.value = false
    await nextTick()
    closeBtn.value?.focus()
  } else {
    document.body.style.overflow = previousOverflow
    lastFocused?.focus?.()
  }
})

onMounted(() => {
  document.addEventListener('keydown', onKeydown)
  if (window.location.hash === '#dukungan' || new URLSearchParams(window.location.search).has('dukungan')) {
    openSupport()
  }
})

onBeforeUnmount(() => {
  document.removeEventListener('keydown', onKeydown)
  if (copyTimer) clearTimeout(copyTimer)
  document.body.style.overflow = previousOverflow
})
</script>

<style scoped>
.support-overlay {
  position: fixed;
  inset: 0;
  z-index: 400;
  display: grid;
  place-items: center;
  padding: 24px;
  background: rgba(17, 17, 17, 0.62);
  backdrop-filter: blur(4px);
}

.support-dialog {
  --sp-ink: #111111;
  --sp-soft: #3c3830;
  --sp-muted: #6b6459;
  --sp-line: #b8b09e;
  --sp-paper: #f7f1e3;
  --sp-card: #fffdf7;
  position: relative;
  display: grid;
  grid-template-columns: minmax(0, 1.12fr) 300px;
  column-gap: 52px;
  row-gap: 16px;
  width: min(1040px, 100%);
  max-height: calc(100vh - 48px);
  padding: 46px 54px 28px;
  overflow-y: auto;
  color: var(--sp-ink);
  background-color: var(--sp-paper);
  background-image: repeating-linear-gradient(
    to bottom,
    transparent 0 35px,
    rgba(17, 17, 17, 0.035) 35px 36px
  );
  border: 1.5px solid var(--sp-ink);
  border-radius: 20px;
  box-shadow: 0 30px 80px rgba(0, 0, 0, 0.38);
}

.support-close {
  position: absolute;
  top: 22px;
  right: 22px;
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  padding: 0;
  color: var(--sp-soft);
  background: rgba(255, 255, 255, 0.28);
  border: 1.5px dashed var(--sp-line);
  border-radius: 12px;
  cursor: pointer;
  transition: border-color 0.15s ease, color 0.15s ease;
}

.support-close:hover {
  color: var(--sp-ink);
  border-color: var(--sp-ink);
}

.support-close:focus-visible,
.support-tab:focus-visible,
.support-cta:focus-visible,
.support-copy:focus-visible,
.support-url:focus-visible {
  outline: 2px solid #c41e22;
  outline-offset: 2px;
}

.support-close svg {
  width: 16px;
  height: 16px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.6;
  stroke-linecap: round;
}

.support-head {
  display: flex;
  align-items: center;
  gap: 18px;
  margin-bottom: 6px;
}

.support-icon {
  display: grid;
  place-items: center;
  width: 64px;
  height: 64px;
  border: 1.5px solid var(--sp-muted);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.3);
}

.support-icon svg {
  width: 30px;
  height: 30px;
  fill: none;
  stroke: var(--sp-ink);
  stroke-width: 1.25;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.support-eyebrow {
  color: var(--sp-muted);
  font-family: "JetBrains Mono", ui-monospace, monospace;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.18em;
}

.support-eyebrow em {
  font-style: normal;
  opacity: 0.7;
}

.support-title {
  margin: 10px 0 14px;
  font-family: Georgia, "Times New Roman", serif;
  font-style: italic;
  font-size: clamp(34px, 4.2vw, 50px);
  font-weight: 700;
  line-height: 1.03;
  letter-spacing: -0.035em;
  color: var(--sp-ink);
}

.support-lead {
  max-width: 50ch;
  margin: 0 0 24px;
  font-family: Georgia, "Times New Roman", serif;
  font-style: italic;
  font-size: 17px;
  line-height: 1.55;
  color: var(--sp-soft);
}

.support-label {
  display: block;
  margin-bottom: 10px;
  color: var(--sp-muted);
  font-family: "JetBrains Mono", ui-monospace, monospace;
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 0.16em;
}

.support-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.support-tab {
  padding: 9px 14px;
  color: var(--sp-soft);
  background: transparent;
  border: 1.5px dashed var(--sp-line);
  border-radius: 6px;
  font-family: "JetBrains Mono", ui-monospace, monospace;
  font-size: 11px;
  font-weight: 700;
  cursor: pointer;
  transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}

.support-tab:hover {
  color: var(--sp-ink);
  border-color: var(--sp-ink);
}

.support-tab.is-active {
  color: var(--sp-paper);
  background: var(--sp-ink);
  border-color: var(--sp-ink);
  border-style: solid;
}

.support-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px;
  margin-top: 18px;
}

.support-cta,
.support-copy {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  min-height: 44px;
  padding: 0 18px;
  border-radius: 6px;
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 750;
  text-decoration: none;
  cursor: pointer;
  transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}

.support-cta {
  color: var(--sp-paper);
  background: var(--sp-ink);
  border: 1.5px solid var(--sp-ink);
}

.support-cta:hover {
  color: #f7f1e3;
  background: #c41e22;
  border-color: #c41e22;
}

.support-copy {
  color: var(--sp-ink);
  background: rgba(255, 255, 255, 0.28);
  border: 1.5px dashed var(--sp-line);
}

.support-copy:hover {
  border-color: var(--sp-ink);
}

.support-cta svg,
.support-copy svg {
  width: 16px;
  height: 16px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.45;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.support-url {
  display: inline-block;
  margin-top: 14px;
  color: var(--sp-soft);
  font-family: "JetBrains Mono", ui-monospace, monospace;
  font-size: 11.5px;
  line-height: 1.5;
  text-decoration: underline;
  text-decoration-style: dotted;
  text-underline-offset: 3px;
  overflow-wrap: anywhere;
}

.support-url:hover {
  color: #c41e22;
}

.support-qr {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  padding-left: 46px;
  border-left: 1.5px dashed var(--sp-line);
}

.support-qr-frame {
  display: block;
  width: 100%;
  max-width: 240px;
  padding: 14px;
  background: #ffffff;
  border: 1.5px dashed var(--sp-line);
  border-radius: 14px;
}

.support-qr-frame img {
  display: block;
  width: 100%;
  height: auto;
}

.support-qr-caption {
  margin: 0;
  color: var(--sp-soft);
  font-family: Georgia, "Times New Roman", serif;
  font-style: italic;
  font-size: 14px;
  line-height: 1.4;
  text-align: center;
}

.support-thanks {
  color: var(--sp-muted);
  font-family: "JetBrains Mono", ui-monospace, monospace;
  font-size: 8.5px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-align: center;
}

.support-note {
  grid-column: 1 / -1;
  margin: 6px 0 0;
  padding-top: 20px;
  color: var(--sp-muted);
  border-top: 1.5px dashed var(--sp-line);
  font-family: Georgia, "Times New Roman", serif;
  font-style: italic;
  font-size: 14px;
  line-height: 1.5;
}

.support-sr {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}

.support-fade-enter-active,
.support-fade-leave-active {
  transition: opacity 0.2s ease;
}

.support-fade-enter-active .support-dialog,
.support-fade-leave-active .support-dialog {
  transition: transform 0.24s cubic-bezier(0.16, 1, 0.3, 1);
}

.support-fade-enter-from,
.support-fade-leave-to {
  opacity: 0;
}

.support-fade-enter-from .support-dialog,
.support-fade-leave-to .support-dialog {
  transform: translateY(10px) scale(0.985);
}

.support-dialog.is-dark {
  --sp-ink: #f4f3ee;
  --sp-soft: #d6d2c6;
  --sp-muted: #a7a195;
  --sp-line: #4a463c;
  --sp-paper: #1b1a17;
  --sp-card: #fffdf7;
  background-image: repeating-linear-gradient(
    to bottom,
    transparent 0 35px,
    rgba(255, 255, 255, 0.035) 35px 36px
  );
}

.support-dialog.is-dark .support-close,
.support-dialog.is-dark .support-icon,
.support-dialog.is-dark .support-copy {
  background: rgba(255, 255, 255, 0.06);
}

.support-dialog.is-dark .support-tab.is-active {
  color: #1b1a17;
  background: #f4f3ee;
  border-color: #f4f3ee;
}

.support-dialog.is-dark .support-cta {
  color: #1b1a17;
  background: #f4f3ee;
  border-color: #f4f3ee;
}

.support-dialog.is-dark .support-cta:hover {
  color: #f7f1e3;
  background: #c41e22;
  border-color: #c41e22;
}

@media (max-width: 860px) {
  .support-overlay {
    padding: 12px;
  }

  .support-dialog {
    grid-template-columns: 1fr;
    column-gap: 0;
    row-gap: 14px;
    padding: 30px 22px 22px;
    max-height: calc(100vh - 24px);
  }

  .support-close {
    top: 14px;
    right: 14px;
  }

  .support-icon {
    width: 52px;
    height: 52px;
  }

  .support-icon svg {
    width: 25px;
    height: 25px;
  }

  .support-title {
    font-size: clamp(31px, 9vw, 38px);
    margin-top: 6px;
    padding-right: 34px;
  }

  .support-lead {
    margin-bottom: 18px;
    font-size: 16px;
  }

  .support-qr {
    padding-top: 22px;
    padding-left: 0;
    border-top: 1.5px dashed var(--sp-line);
    border-left: 0;
  }

  .support-qr-frame {
    max-width: 190px;
  }

  .support-note {
    padding-top: 16px;
  }
}
</style>
