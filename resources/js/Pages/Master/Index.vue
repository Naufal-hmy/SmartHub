<template>
    <AuthenticatedLayout>
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Inventaris Peralatan</h1>
                <p class="mt-2 text-sm text-gray-600">Kelola dan pantau seluruh aset perlengkapan produksi.</p>
            </div>
            <div class="mt-4 sm:mt-0 flex gap-3" v-if="$page.props.auth.user.role === 'superadmin'">
                <Link href="/equipments/create" class="inline-flex items-center justify-center rounded-lg border border-transparent bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                    + Tambah Peralatan
                </Link>
            </div>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div v-for="equipment in equipments" :key="equipment.id" class="group bg-white rounded-xl shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 overflow-hidden flex flex-col">
                <!-- Image Container -->
                <div class="aspect-w-16 aspect-h-10 w-full overflow-hidden bg-gray-100 relative">
                    <img v-if="equipment.image_path" :src="equipment.image_path" :alt="equipment.name" class="w-full h-48 object-cover object-center group-hover:scale-105 transition-transform duration-500" />
                    <div v-else class="w-full h-48 flex items-center justify-center bg-gray-50 text-gray-400">
                        <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    
                    <!-- Status Badge overlay -->
                    <div class="absolute top-3 right-3">
                        <span :class="[
                            equipment.status === 'available' ? 'bg-green-500 text-white' : 'bg-rose-500 text-white',
                            'inline-flex items-center rounded-full px-3 py-1 text-xs font-bold shadow-sm'
                        ]">
                            {{ equipment.status === 'available' ? 'Tersedia' : 'Dipinjam' }}
                        </span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 mb-1 truncate" :title="equipment.name">
                        <Link :href="`/equipments/${equipment.id}`" class="hover:text-indigo-600 transition-colors">
                            {{ equipment.name }}
                        </Link>
                    </h3>
                    <p class="text-sm text-gray-500 line-clamp-2 mb-4 flex-1">{{ equipment.description }}</p>
                    
                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-auto">
                        <Link :href="`/equipments/${equipment.id}`" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                            Lihat Detail & Histori
                        </Link>
                        <div class="flex space-x-3" v-if="$page.props.auth.user.role === 'superadmin'">
                            <Link :href="`/equipments/${equipment.id}/edit`" class="text-gray-400 hover:text-indigo-600 transition-colors" title="Edit">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </Link>
                            <button @click="deleteEquipment(equipment.id)" class="text-gray-400 hover:text-red-600 transition-colors" title="Hapus">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="equipments.length === 0" class="text-center py-16 bg-white rounded-xl border border-gray-200 border-dashed">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada perlengkapan</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai tambahkan aset perlengkapan produksi Anda.</p>
            <div class="mt-6" v-if="$page.props.auth.user.role === 'superadmin'">
                <Link href="/equipments/create" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    Tambah Peralatan
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    equipments: Array,
});

const deleteEquipment = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        router.delete(`/equipments/${id}`);
    }
};
</script>
