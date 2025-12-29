import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import { aliases, mdi } from 'vuetify/iconsets/mdi-svg'
import { mdiCart, mdiAccount, mdiStore, mdiHome, mdiLogout, mdiLogin, mdiCheck } from '@mdi/js'

const vapor = {
  dark: true,
  colors: {
    background: '#0f1023',
    surface: '#15173a',
    primary: '#ff71ce',
    secondary: '#b967ff',
    info: '#01cdfe',
    success: '#05ffa1',
    warning: '#fffb96',
    error: '#ff4d6d',
  }
}

export const vuetify = createVuetify({
  theme: {
    defaultTheme: 'vapor',
    themes: { vapor }
  },
  icons: {
    defaultSet: 'mdi',
    aliases: { ...aliases, cart: mdiCart, account: mdiAccount, store: mdiStore, home: mdiHome, logout: mdiLogout, login: mdiLogin, check: mdiCheck },
    sets: { mdi }
  }
})
