import { definePlugin } from '@larahome/sdk'

export default definePlugin({
  id: 'tchoblond59/ssmotionsensor',
  widgets: { presence: () => import('./Widgets/SSMotionSensor.vue') },
  pages: { Settings: () => import('./Pages/Settings.vue') },
})
