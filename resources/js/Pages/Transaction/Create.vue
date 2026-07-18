<template>
    <AuthenticatedLayout>
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <Link href="/bookings" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Kembali ke Daftar Transaksi</Link>
            </div>
            
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Buat Jadwal Peminjaman</h3>
                    
                    <form @submit.prevent="submit" class="space-y-6">
                        <div v-if="['superadmin', 'admin'].includes($page.props.auth.user.role)">
                            <label for="user_id" class="block text-sm font-medium text-gray-700">Peminjam</label>
                            <select id="user_id" v-model="form.user_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="" disabled>Pilih Peminjam</option>
                                <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }} ({{ user.role }})</option>
                            </select>
                            <p v-if="form.errors.user_id" class="mt-2 text-sm text-red-600">{{ form.errors.user_id }}</p>
                        </div>
                        <div v-else>
                            <input type="hidden" v-model="form.user_id" />
                        </div>

                        <div>
                            <label for="equipment_id" class="block text-sm font-medium text-gray-700">Peralatan</label>
                            <select id="equipment_id" v-model="form.equipment_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="" disabled>Pilih Peralatan</option>
                                <option v-for="eq in equipments" :key="eq.id" :value="eq.id">
                                    {{ eq.name }} - {{ eq.status === 'available' ? 'Tersedia' : 'Dipinjam' }}
                                </option>
                            </select>
                            <p v-if="form.errors.equipment_id" class="mt-2 text-sm text-red-600">{{ form.errors.equipment_id }}</p>
                        </div>

                        <div>
                            <label for="booking_date" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                            <input type="date" id="booking_date" v-model="form.booking_date" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" />
                            <p v-if="form.errors.booking_date" class="mt-2 text-sm text-red-600">{{ form.errors.booking_date }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_hour" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                                <input type="time" id="start_hour" v-model="form.start_hour" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" />
                                <p v-if="form.errors.start_hour" class="mt-2 text-sm text-red-600">{{ form.errors.start_hour }}</p>
                            </div>
                            <div>
                                <label for="end_hour" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                                <input type="time" id="end_hour" v-model="form.end_hour" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" />
                                <p v-if="form.errors.end_hour" class="mt-2 text-sm text-red-600">{{ form.errors.end_hour }}</p>
                            </div>
                        </div>
                        
                        <!-- General Error (Like Overlap Error) -->
                        <div v-if="form.errors.error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                            <span class="block sm:inline">{{ form.errors.error }}</span>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-200">
                            <button type="submit" :disabled="form.processing" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Ajukan Pinjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Daftar Alat yang Sedang Dipesan (Referensi) -->
            <div class="mt-8 bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Referensi: Jadwal yang Telah Disetujui</h3>
                    <ul role="list" class="divide-y divide-gray-200">
                        <li v-for="tb in takenBookings" :key="tb.id" class="py-4 flex">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ tb.equipment?.name }} (Oleh: {{ tb.user?.name }})</p>
                                <p class="text-sm text-gray-500">{{ new Date(tb.start_time).toLocaleString('id-ID') }} - {{ new Date(tb.end_time).toLocaleString('id-ID') }}</p>
                            </div>
                        </li>
                        <li v-if="takenBookings.length === 0" class="py-4 text-sm text-gray-500">Belum ada peminjaman disetujui.</li>
                    </ul>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { onMounted } from 'vue';

const props = defineProps({
    users: Array,
    equipments: Array,
    takenBookings: Array,
});

const page = usePage();

const form = useForm({
    user_id: ['superadmin', 'admin'].includes(page.props.auth.user.role) ? '' : page.props.auth.user.id,
    equipment_id: '',
    booking_date: '',
    start_hour: '',
    end_hour: '',
});

const submit = () => {
    form.post('/bookings');
};
</script>
