<template>
    <AuthenticatedLayout>
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <Link href="/bookings" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Kembali ke Daftar Peminjaman</Link>
            </div>
            
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit Data Peminjaman</h3>
                    
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700">Peminjam</label>
                            <select id="user_id" v-model="form.user_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }} ({{ user.role }})</option>
                            </select>
                            <p v-if="form.errors.user_id" class="mt-2 text-sm text-red-600">{{ form.errors.user_id }}</p>
                        </div>

                        <div>
                            <label for="equipment_id" class="block text-sm font-medium text-gray-700">Peralatan</label>
                            <select id="equipment_id" v-model="form.equipment_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option v-for="eq in equipments" :key="eq.id" :value="eq.id">
                                    {{ eq.name }} - {{ eq.status === 'available' ? 'Tersedia' : 'Dipinjam' }}
                                </option>
                            </select>
                            <p v-if="form.errors.equipment_id" class="mt-2 text-sm text-red-600">{{ form.errors.equipment_id }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_time" class="block text-sm font-medium text-gray-700">Waktu Mulai</label>
                                <input type="datetime-local" id="start_time" v-model="form.start_time" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" />
                                <p v-if="form.errors.start_time" class="mt-2 text-sm text-red-600">{{ form.errors.start_time }}</p>
                            </div>
                            <div>
                                <label for="end_time" class="block text-sm font-medium text-gray-700">Waktu Selesai</label>
                                <input type="datetime-local" id="end_time" v-model="form.end_time" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" />
                                <p v-if="form.errors.end_time" class="mt-2 text-sm text-red-600">{{ form.errors.end_time }}</p>
                            </div>
                        </div>

                        <!-- General Error (Like Overlap Error) -->
                        <div v-if="form.errors.equipment_id" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                            <span class="block sm:inline">{{ form.errors.equipment_id }}</span>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-200">
                            <button type="submit" :disabled="form.processing" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    booking: Object,
    users: Array,
    equipments: Array,
});

const formatDatetimeLocal = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    date.setMinutes(date.getMinutes() - date.getTimezoneOffset());
    return date.toISOString().slice(0, 16);
};

const form = useForm({
    user_id: props.booking.user_id,
    equipment_id: props.booking.equipment_id,
    start_time: formatDatetimeLocal(props.booking.start_time),
    end_time: formatDatetimeLocal(props.booking.end_time),
});

const submit = () => {
    form.put(`/bookings/${props.booking.id}`);
};
</script>
