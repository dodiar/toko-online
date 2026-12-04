import axios from 'axios';
import * as bootstrap from 'bootstrap';
import { createApp } from 'vue';
import RegionPicker from './components/RegionPicker.vue';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios = axios;
window.bootstrap = bootstrap;

for (const element of document.querySelectorAll('[data-region-picker]')) {
    createApp(RegionPicker, {
        initialProvince: element.dataset.province || '',
        initialCity: element.dataset.city || '',
        initialDistrict: element.dataset.district || '',
    }).mount(element);
}
