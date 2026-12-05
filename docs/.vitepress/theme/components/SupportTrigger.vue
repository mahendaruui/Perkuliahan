<template>
  <button
    class="support-trigger"
    :class="{ 'is-block': block, 'is-floating': floating }"
    type="button"
    aria-haspopup="dialog"
    :aria-label="block || floating ? 'Dukung bahan ajar ini' : undefined"
    :title="floating ? 'Dukung bahan ajar ini' : undefined"
    @click="openSupport"
  >
    <svg class="support-trigger__icon" viewBox="0 0 20 20" aria-hidden="true">
      <path d="M4 7.5h8.5v4.8A3.7 3.7 0 0 1 8.8 16H7.7A3.7 3.7 0 0 1 4 12.3V7.5Z" />
      <path d="M12.5 9h1.2a1.9 1.9 0 0 1 0 3.8h-1.2" />
      <path d="M6.2 5.4c0-.8.9-1 .9-1.8M8.8 5.4c0-.8.9-1 .9-1.8" />
    </svg>
    <span class="support-trigger__label">Dukung</span>
  </button>
</template>

<script setup lang="ts">
import { openSupport } from './support-state'

defineProps<{ block?: boolean; floating?: boolean }>()
</script>

<style scoped>
.support-trigger {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  height: 28px;
  margin-left: 8px;
  padding: 0 10px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 6px;
  background: var(--vp-c-bg-elv);
  color: var(--vp-c-text-1);
  font-family: inherit;
  font-size: 12px;
  font-weight: 650;
  line-height: 1;
  cursor: pointer;
  transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
}

.support-trigger:hover {
  border-color: var(--vp-c-brand-1);
  color: var(--vp-c-brand-1);
}

.support-trigger:focus-visible {
  outline: 2px solid var(--vp-c-brand-1);
  outline-offset: 2px;
}

.support-trigger__icon {
  width: 15px;
  height: 15px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.35;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.support-trigger.is-block {
  width: 100%;
  height: 44px;
  margin: 12px 0 0;
  font-size: 14px;
  border-width: 1.5px;
}

.support-trigger.is-floating {
  position: fixed;
  right: 20px;
  bottom: 20px;
  z-index: 30;
  height: 40px;
  margin: 0;
  padding: 0 14px;
  gap: 7px;
  background: var(--vp-c-bg-elv);
  border: 1.5px solid var(--vp-c-text-1);
  border-radius: 999px;
  color: var(--vp-c-text-1);
  font-size: 12.5px;
  box-shadow: 0 8px 24px rgba(17, 17, 17, 0.18);
}

.support-trigger.is-floating:hover {
  color: #ffffff;
  background: #c41e22;
  border-color: #c41e22;
}

@media (min-width: 1440px) {
  .support-trigger.is-floating {
    display: none;
  }
}

@media (max-width: 640px) {
  .support-trigger.is-floating {
    width: 46px;
    height: 46px;
    padding: 0;
    justify-content: center;
  }
  .support-trigger.is-floating .support-trigger__label {
    display: none;
  }
}

@media (max-width: 1100px) {
  .support-trigger:not(.is-block):not(.is-floating) .support-trigger__label {
    display: none;
  }
  .support-trigger:not(.is-block):not(.is-floating) {
    width: 32px;
    padding: 0;
  }
}
</style>
