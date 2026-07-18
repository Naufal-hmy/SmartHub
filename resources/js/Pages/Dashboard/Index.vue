<template>
    <AuthenticatedLayout>
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="mt-2 text-sm text-gray-700">Selamat datang, {{ $page.props.auth.user.name }}. Kelola peminjaman alat Anda di sini.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Peminjaman Aktif & Disetujui (Membutuhkan Aksi Check-in/out) -->
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6 bg-gray-50">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Tugas Anda (Approved Bookings)</h3>
                    <p class="mt-1 text-sm text-gray-500">Alat yang harus Anda check-in atau check-out.</p>
                </div>
                <ul role="list" class="divide-y divide-gray-200">
                    <li v-for="booking in myBookings" :key="booking.id" class="p-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-indigo-600 truncate">{{ booking.equipment?.name }}</p>
                                <p class="mt-1 text-sm text-gray-500">
                                    Jadwal: {{ new Date(booking.start_time).toLocaleString('id-ID') }} - {{ new Date(booking.end_time).toLocaleString('id-ID') }}
                                </p>
                            </div>
                            <div class="ml-4 flex-shrink-0">
                                <form v-if="!booking.checked_in_at" @submit.prevent="checkIn(booking.id)">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        Check In
                                    </button>
                                </form>
                                <form v-else-if="!booking.checked_out_at" @submit.prevent="checkOut(booking.id)">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Check Out
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div v-if="booking.checked_in_at" class="mt-2 text-xs text-green-600 font-medium">
                            Status: Sedang Digunakan (Check-in pada {{ new Date(booking.checked_in_at).toLocaleTimeString('id-ID') }})
                        </div>
                    </li>
                    <li v-if="myBookings.length === 0" class="p-4 sm:px-6 text-sm text-gray-500 text-center">
                        Tidak ada tugas check-in / check-out saat ini.
                    </li>
                </ul>
            </div>

            <!-- Referensi Seluruh Peminjaman -->
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6 bg-gray-50">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Jadwal Alat Laboratorium</h3>
                    <p class="mt-1 text-sm text-gray-500">Informasi alat yang sedang / akan digunakan.</p>
                </div>
                <ul role="list" class="divide-y divide-gray-200">
                    <li v-for="booking in allBookings" :key="booking.id" class="p-4 sm:px-6">
                        <div class="flex flex-col">
                            <p class="text-sm font-medium text-gray-900">{{ booking.equipment?.name }}</p>
                            <p class="text-sm text-gray-500 mt-1">Peminjam: {{ booking.user?.name }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ new Date(booking.start_time).toLocaleString('id-ID') }} - {{ new Date(booking.end_time).toLocaleString('id-ID') }}
                            </p>
                        </div>
                    </li>
                    <li v-if="allBookings.length === 0" class="p-4 sm:px-6 text-sm text-gray-500 text-center">
                        Tidak ada jadwal alat yang aktif.
                    </li>
                </ul>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    myBookings: Array,
    allBookings: Array,
});

const checkIn = (id) => {
    if (confirm('Lakukan Check-In untuk alat ini?')) {
        router.post(`/check-in/${id}`);
    }
};

const checkOut = (id) => {
    if (confirm('Lakukan Check-Out untuk alat ini?')) {
        router.post(`/check-out/${id}`);
    }
};
</script>
