import './bootstrap';

import { createApp } from 'vue'
import Contacts from './components/Contacts.vue';

/*createApp(Contacts).mount('#app')*/

const app = createApp ({})

app.component('contacts', Contacts)

createApp(Contacts).mount('#app');