import './bootstrap';
import { createApp } from 'vue';

import LoginPage from './components/LoginPage.vue';
import SettingsForm from './components/SettingsForm.vue';
import NotificationBell from './components/NotificationBell.vue'

const app = createApp({});
app.component('login-page', LoginPage);
app.component('settings-form', SettingsForm);
app.mount('#app');

const el = document.getElementById('notification-app');
if(el) createApp(NotificationBell).mount(el);

import ComposeNotificationForm from './components/notifications/ComposeNotificationForm.vue'
const composeEl = document.getElementById('compose-app')
if (composeEl) createApp(ComposeNotificationForm).mount(composeEl)

import AdminNotifications from './components/notifications/AdminNotifications.vue'
const adminEl = document.getElementById('admin-notifications-app')
if (adminEl) createApp(AdminNotifications).mount(adminEl)
