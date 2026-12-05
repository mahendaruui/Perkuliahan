import { ref } from 'vue'

export const supportOpen = ref(false)

export function openSupport() {
  supportOpen.value = true
}

export function closeSupport() {
  supportOpen.value = false
}
