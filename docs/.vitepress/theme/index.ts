import { h } from 'vue'
import DefaultTheme from 'vitepress/theme'
import './style.css'
import './swiss-editorial.css'
import SupportTrigger from './components/SupportTrigger.vue'
import SupportLayer from './components/SupportLayer.vue'

export default {
  extends: DefaultTheme,
  Layout() {
    return h(DefaultTheme.Layout, null, {
      'nav-bar-content-after': () => h(SupportTrigger),
      'nav-screen-content-after': () => h(SupportTrigger, { block: true }),
      'layout-bottom': () => h(SupportLayer),
    })
  },
}
