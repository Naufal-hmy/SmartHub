<template>
    <AuthenticatedLayout>
        <div class="mb-6">
            <Link href="/equipments" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Kembali ke Inventaris</Link>
        </div>

        <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden mb-8 flex flex-col md:flex-row">
            <!-- Bagian Gambar -->
            <div class="md:w-1/3 bg-gray-50 flex items-center justify-center p-6 border-b md:border-b-0 md:border-r border-gray-100">
                <img v-if="equipment.image_path" :src="equipment.image_path" :alt="equipment.name" class="w-full h-auto object-cover rounded-xl shadow-sm max-h-80" />
                <div v-else class="text-gray-400 flex flex-col items-center">
                    <svg class="h-16 w-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm font-medium">Tidak ada foto</span>
                </div>
            </div>

            <!-- Bagian Info -->
            <div class="md:w-2/3 p-8">
                <div class="flex justify-between items-start mb-4">
                    <h1 class="text-3xl font-extrabold text-gray-900">{{ equipment.name }}</h1>
                    <span :class="[
                        equipment.status === 'available' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-rose-100 text-rose-800 border-rose-200',
                        'inline-flex items-center rounded-full px-4 py-1 text-sm font-bold border'
                    ]">
                        {{ equipment.status === 'available' ? 'Status: Tersedia' : 'Status: Sedang Dipinjam' }}
                    </span>
                </div>
                
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Deskripsi Alat</h3>
                <p class="text-gray-600 leading-relaxed mb-6 whitespace-pre-line">{{ equipment.description }}</p>
                
                <div class="flex space-x-4 mt-8" v-if="$page.props.auth.user.role === 'superadmin'">
                    <Link :href="`/equipments/${equipment.id}/edit`" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                        Edit Data Alat
                    </Link>
                </div>
            </div>
        </div>

        <!-- Bagian Histori Peminjaman -->
        <template v-if="['superadmin', 'admin'].includes($page.props.auth.user.role)">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Riwayat Peminjaman (Log)</h2>
        <div class="bg-white shadow-sm ring-1 ring-black ring-opacity-5 rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Peminjam</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Divisi</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Waktu Pinjam</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Waktu Kembali</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <tr v-for="booking in history" :key="booking.id" :class="{'bg-rose-50': booking.status === 'rejected', 'bg-green-50': booking.status === 'approved' && booking.checked_in_at && !booking.checked_out_at}">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            {{ booking.user.name }}
                            <div class="text-xs text-gray-500 font-normal">{{ booking.user.email }}</div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{ booking.user.division || '-' }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{ new Date(booking.start_time).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{ new Date(booking.end_time).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            <span v-if="booking.status === 'pending'" class="bg-yellow-100 text-yellow-800 rounded-full px-2 py-1 text-xs font-semibold">Menunggu</span>
                            <span v-else-if="booking.status === 'rejected'" class="bg-rose-100 text-rose-800 rounded-full px-2 py-1 text-xs font-semibold">Ditolak</span>
                            <span v-else-if="booking.status === 'approved' && booking.checked_out_at" class="bg-gray-100 text-gray-800 rounded-full px-2 py-1 text-xs font-semibold">Selesai (Dikembalikan)</span>
                            <span v-else-if="booking.status === 'approved' && booking.checked_in_at" class="bg-green-100 text-green-800 rounded-full px-2 py-1 text-xs font-bold animate-pulse">Sedang Digunakan</span>
                            <span v-else class="bg-blue-100 text-blue-800 rounded-full px-2 py-1 text-xs font-semibold">Disetujui (Belum Check-in)</span>
                        </td>
                    </tr>
                    <tr v-if="history.length === 0">
                        <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-500">Belum ada riwayat peminjaman untuk alat ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        </template>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    equipment: Object,
    history: Array,
});
</script>
