<template>
    <AuthenticatedLayout>
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <Link href="/equipments" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Kembali ke Daftar</Link>
            </div>
            
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit Peralatan</h3>
                    
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Peralatan</label>
                            <div class="mt-1">
                                <input type="text" id="name" v-model="form.name" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" />
                            </div>
                            <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <div class="mt-1">
                                <textarea id="description" v-model="form.description" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border border-gray-300 rounded-md"></textarea>
                            </div>
                            <p v-if="form.errors.description" class="mt-2 text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select id="status" v-model="form.status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="available">Tersedia</option>
                                <option value="borrowed">Dipinjam</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-2 text-sm text-red-600">{{ form.errors.status }}</p>
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700">Foto Alat Baru (Biarkan kosong jika tidak ingin mengubah)</label>
                            
                            <div v-if="equipment.image_path" class="mt-2 mb-3">
                                <img :src="equipment.image_path" class="h-32 w-auto object-cover rounded-md border border-gray-200" alt="Current Image" />
                            </div>

                            <div class="mt-1">
                                <input type="file" id="image" @change="e => form.image = e.target.files[0]" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" accept="image/*" />
                            </div>
                            <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">{{ form.errors.image }}</p>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-200">
                            <button type="submit" :disabled="form.processing" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update Data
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
    equipment: Object,
});

const form = useForm({
    _method: 'put',
    name: props.equipment.name,
    description: props.equipment.description,
    status: props.equipment.status,
    image: null,
});

const submit = () => {
    form.post(`/equipments/${props.equipment.id}`, {
        forceFormData: true,
    });
};
</script>
