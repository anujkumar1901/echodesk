import './bootstrap';
import { createApp } from 'vue';

import LoginPage from './components/LoginPage.vue';
import SettingsForm from './components/SettingsForm.vue';
const app = createApp({});
app.component('login-page', LoginPage);
app.component('settings-form', SettingsForm);

app.mount('#app');
