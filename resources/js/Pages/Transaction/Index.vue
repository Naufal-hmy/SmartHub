<template>
    <AuthenticatedLayout>
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Peminjaman</h1>
                <p class="mt-2 text-sm text-gray-600">Daftar semua permohonan peminjaman dan alokasi perlengkapan.</p>
            </div>
            <div class="mt-4 sm:mt-0 flex gap-3">
                <Link href="/bookings/create" class="inline-flex items-center justify-center rounded-lg border border-transparent bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                    + Buat Peminjaman
                </Link>
            </div>
        </div>

        <div class="bg-white shadow-xl ring-1 ring-black ring-opacity-5 sm:rounded-2xl overflow-hidden border border-gray-100">
            <!-- Mobile View (Cards) -->
            <div class="block sm:hidden">
                <ul role="list" class="divide-y divide-gray-200">
                    <li v-for="booking in bookings" :key="booking.id" class="p-4 bg-white hover:bg-gray-50">
                        <div class="flex items-center justify-between space-x-4 mb-2">
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                                    {{ booking.user?.name ? booking.user.name.charAt(0) : '?' }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ booking.user?.name || '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ booking.equipment?.name || '-' }}</p>
                                </div>
                            </div>
                            <span :class="[
                                booking.status === 'pending' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : 
                                booking.status === 'approved' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-rose-100 text-rose-800 border-rose-200',
                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold border'
                            ]">
                                {{ booking.status === 'pending' ? 'MENUNGGU' : (booking.status === 'approved' ? 'DISETUJUI' : 'DITOLAK') }}
                            </span>
                        </div>
                        <div class="mt-2 text-xs text-gray-600 grid grid-cols-2 gap-2">
                            <div>
                                <span class="block text-gray-400 font-medium">Pinjam</span>
                                {{ formatDateOnly(booking.start_time) }} {{ formatTimeOnly(booking.start_time) }}
                            </div>
                            <div>
                                <span class="block text-gray-400 font-medium">Kembali</span>
                                {{ formatDateOnly(booking.end_time) }} {{ formatTimeOnly(booking.end_time) }}
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2 justify-end">
                            <!-- Mobile Aksi -->
                            <template v-if="booking.status === 'pending' && ['superadmin', 'admin'].includes($page.props.auth.user.role)">
                                <form @submit.prevent="approveBooking(booking.id)" class="m-0">
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700 shadow-sm">Setujui</button>
                                </form>
                                <form @submit.prevent="rejectBooking(booking.id)" class="m-0">
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-rose-600 hover:bg-rose-700 shadow-sm">Tolak</button>
                                </form>
                            </template>
                            
                            <template v-if="booking.status === 'approved' && ['superadmin', 'admin'].includes($page.props.auth.user.role)">
                                <form v-if="!booking.checked_in_at" @submit.prevent="checkIn(booking.id)" class="m-0">
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm">Check In</button>
                                </form>
                                <form v-else-if="!booking.checked_out_at" @submit.prevent="checkOut(booking.id)" class="m-0">
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700 shadow-sm">Check Out</button>
                                </form>
                            </template>
                            
                            <template v-if="$page.props.auth.user.role === 'superadmin'">
                                <Link :href="`/bookings/${booking.id}/edit`" class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 shadow-sm">Edit</Link>
                                <button @click="deleteBooking(booking.id)" class="inline-flex items-center px-3 py-1.5 border border-red-300 text-xs font-medium rounded text-red-700 bg-white hover:bg-red-50 shadow-sm">Hapus</button>
                            </template>
                        </div>
                    </li>
                    <li v-if="bookings.length === 0" class="p-4 text-center text-sm text-gray-500">
                        Belum ada peminjaman.
                    </li>
                </ul>
            </div>

            <!-- Desktop View (Table) -->
            <div class="hidden sm:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="py-4 pl-6 pr-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Peminjam</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Alat</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu Pinjam</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu Kembali</th>
                            <th scope="col" class="px-3 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="relative py-4 pl-3 pr-6">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-for="booking in bookings" :key="booking.id" class="hover:bg-gray-50 transition-colors">
                            <td class="whitespace-nowrap py-5 pl-6 pr-3">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                        {{ booking.user?.name ? booking.user.name.charAt(0) : '?' }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900">{{ booking.user?.name || '-' }}</div>
                                        <div class="text-sm text-gray-500">{{ booking.user?.division || 'Member' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-5 text-sm font-medium text-gray-900">
                                {{ booking.equipment?.name || '-' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-5 text-sm text-gray-600">
                                <div class="font-medium">{{ formatDateOnly(booking.start_time) }}</div>
                                <div class="text-xs text-gray-500">{{ formatTimeOnly(booking.start_time) }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-5 text-sm text-gray-600">
                                <div class="font-medium">{{ formatDateOnly(booking.end_time) }}</div>
                                <div class="text-xs text-gray-500">{{ formatTimeOnly(booking.end_time) }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-5 text-sm">
                                <span :class="[
                                    booking.status === 'pending' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : 
                                    booking.status === 'approved' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-rose-100 text-rose-800 border-rose-200',
                                    'inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border'
                                ]">
                                    {{ booking.status === 'pending' ? 'MENUNGGU' : (booking.status === 'approved' ? 'DISETUJUI' : 'DITOLAK') }}
                                </span>
                            </td>
                            <td class="relative whitespace-nowrap py-5 pl-3 pr-6 text-right text-sm font-medium flex justify-end items-center space-x-2">
                                <!-- Persetujuan (Hanya Admin / Superadmin yang bisa Approve/Reject) -->
                                <template v-if="booking.status === 'pending' && ['superadmin', 'admin'].includes($page.props.auth.user.role)">
                                    <form @submit.prevent="approveBooking(booking.id)" class="inline m-0">
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700 shadow-sm transition-colors">Setujui</button>
                                    </form>
                                    <form @submit.prevent="rejectBooking(booking.id)" class="inline m-0">
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition-colors">Tolak</button>
                                    </form>
                                </template>
                                
                                <!-- Opsi Check In & Check Out (Admin & Superadmin dapat melakukan ini untuk siapapun) -->
                                <template v-if="booking.status === 'approved' && ['superadmin', 'admin'].includes($page.props.auth.user.role)">
                                    <form v-if="!booking.checked_in_at" @submit.prevent="checkIn(booking.id)" class="inline m-0">
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">Check In</button>
                                    </form>
                                    <form v-else-if="!booking.checked_out_at" @submit.prevent="checkOut(booking.id)" class="inline m-0">
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-colors">Check Out</button>
                                    </form>
                                </template>
                                
                                <!-- Opsi Edit & Delete (Hanya Superadmin) -->
                                <template v-if="$page.props.auth.user.role === 'superadmin'">
                                    <Link :href="`/bookings/${booking.id}/edit`" class="text-indigo-600 hover:text-indigo-900 ml-2" title="Edit">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </Link>
                                    <button @click="deleteBooking(booking.id)" class="text-gray-400 hover:text-rose-600 ml-2 transition-colors" title="Hapus">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </template>
                            </td>
                        </tr>
                        <tr v-if="bookings.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada peminjaman</h3>
                                <p class="mt-1 text-sm text-gray-500">Buat permohonan peminjaman pertama Anda.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    bookings: Array,
});

const formatDateOnly = (timeString) => {
    if (!timeString) return '-';
    return new Date(timeString).toLocaleString('id-ID', { dateStyle: 'medium' });
};

const formatTimeOnly = (timeString) => {
    if (!timeString) return '-';
    return new Date(timeString).toLocaleString('id-ID', { timeStyle: 'short' });
};

const approveBooking = (id) => {
    if (confirm('Setujui permohonan peminjaman ini?')) {
        router.post(`/bookings/${id}/approve`);
    }
};

const rejectBooking = (id) => {
    if (confirm('Tolak permohonan peminjaman ini?')) {
        router.post(`/bookings/${id}/reject`);
    }
};

const deleteBooking = (id) => {
    if (confirm('Hapus permanen data peminjaman ini?')) {
        router.delete(`/bookings/${id}`);
    }
};

const checkIn = (id) => {
    if (confirm('Tandai sebagai Check-In (Sedang Dipinjam)?')) {
        router.post(`/check-in/${id}`);
    }
};

const checkOut = (id) => {
    if (confirm('Tandai sebagai Check-Out (Sudah Dikembalikan)?')) {
        router.post(`/check-out/${id}`);
    }
};
</script>
