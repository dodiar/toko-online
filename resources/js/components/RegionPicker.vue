<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const props = defineProps(['initialProvince', 'initialCity', 'initialDistrict']);
const provinces = ref([]);
const cities = ref([]);
const districts = ref([]);
const province = ref(props.initialProvince);
const city = ref(props.initialCity);
const district = ref(props.initialDistrict);
const error = ref('');
const loading = ref(false);

async function loadCities() {
    city.value = '';
    district.value = '';
    cities.value = [];
    districts.value = [];
    if (!province.value) return;
    loading.value = true;
    error.value = '';
    try { cities.value = (await axios.get('/api/cities', { params: { province_id: province.value } })).data; }
    catch { error.value = 'Kota gagal dimuat. Pilih ulang provinsi untuk mencoba kembali.'; }
    finally { loading.value = false; }
}

async function loadDistricts() {
    district.value = '';
    districts.value = [];
    if (!city.value) return;
    loading.value = true;
    error.value = '';
    try { districts.value = (await axios.get('/api/districts', { params: { city_id: city.value } })).data; }
    catch { error.value = 'Kecamatan gagal dimuat. Pilih ulang kota untuk mencoba kembali.'; }
    finally { loading.value = false; }
}

onMounted(async () => {
    loading.value = true;
    try {
        provinces.value = (await axios.get('/api/provinces')).data;
        if (province.value) cities.value = (await axios.get('/api/cities', { params: { province_id: province.value } })).data;
        if (city.value) districts.value = (await axios.get('/api/districts', { params: { city_id: city.value } })).data;
    } catch { error.value = 'Wilayah gagal dimuat. Muat ulang halaman untuk mencoba kembali.'; }
    finally { loading.value = false; }
});
</script>

<template>
    <div>
        <label for="province_id" class="form-label">Provinsi</label>
        <select id="province_id" v-model="province" class="form-select mb-3" name="province_id" required :disabled="loading" @change="loadCities">
            <option value="">Pilih provinsi</option><option v-for="item in provinces" :key="item.id" :value="item.id">{{ item.name }}</option>
        </select>
        <label for="city_id" class="form-label">Kota / kabupaten</label>
        <select id="city_id" v-model="city" class="form-select mb-3" name="city_id" required :disabled="loading || !province" @change="loadDistricts">
            <option value="">Pilih kota</option><option v-for="item in cities" :key="item.id" :value="item.id">{{ item.name }}</option>
        </select>
        <label for="district_id" class="form-label">Kecamatan</label>
        <select id="district_id" v-model="district" class="form-select mb-3" name="district_id" required :disabled="loading || !city">
            <option value="">Pilih kecamatan</option><option v-for="item in districts" :key="item.id" :value="item.id">{{ item.name }}</option>
        </select>
        <p v-if="loading" role="status">Memuat wilayah…</p>
        <p v-if="error" class="text-danger" role="alert">{{ error }}</p>
    </div>
</template>
