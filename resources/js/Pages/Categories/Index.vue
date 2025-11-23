<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';
import { ref } from 'vue';

defineProps({
    categories: Object,
    search: String,
});

const confirmingDelete = ref(false);
const deletingCategory = ref(null);

const confirmDelete = (category) => {
    deletingCategory.value = category;
    confirmingDelete.value = true;
};

const deleteCategory = () => {
    if (deletingCategory.value) {
        // Usar el método destroy de inertia
        router.delete(route('categories.destroy', deletingCategory.value.id_category));
        confirmingDelete.value = false;
        deletingCategory.value = null;
    }
};

import { router } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout title="Categorías">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestión de Categorías
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Botón para crear nueva categoría -->
                <div class="mb-4 flex justify-between items-center">
                    <div class="flex-1">
                        <form method="get" class="flex gap-2">
                            <input 
                                type="text" 
                                name="search" 
                                :value="search"
                                placeholder="Buscar por nombre..." 
                                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Buscar
                            </button>
                        </form>
                    </div>
                    <Link :href="route('categories.create')" class="ml-4">
                        <PrimaryButton>+ Nueva Categoría</PrimaryButton>
                    </Link>
                </div>

                <!-- Tabla de categorías -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Libros</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="category in categories.data" :key="category.id_category" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ category.id_category }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ category.category_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ category.category_description?.substring(0, 50) || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ category.priority || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span v-if="category.category_status" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                        Activo
                                    </span>
                                    <span v-else class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                        Inactivo
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                        {{ category.books_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                                    <Link :href="route('categories.show', category.id_category)" class="text-indigo-600 hover:text-indigo-900">
                                        Ver
                                    </Link>
                                    <Link :href="route('categories.edit', category.id_category)" class="text-yellow-600 hover:text-yellow-900">
                                        Editar
                                    </Link>
                                    <button 
                                        @click="confirmDelete(category)" 
                                        class="text-red-600 hover:text-red-900"
                                    >
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Paginación -->
                    <div class="px-6 py-4 border-t">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Mostrando {{ categories.from }} a {{ categories.to }} de {{ categories.total }} categorías
                            </div>
                            <div class="flex gap-2">
                                <Link 
                                    v-if="categories.prev_page_url" 
                                    :href="categories.prev_page_url"
                                    class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50"
                                >
                                    Anterior
                                </Link>
                                <span v-else class="px-3 py-1 border border-gray-300 rounded text-gray-300 cursor-not-allowed">
                                    Anterior
                                </span>

                                <Link 
                                    v-if="categories.next_page_url" 
                                    :href="categories.next_page_url"
                                    class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50"
                                >
                                    Siguiente
                                </Link>
                                <span v-else class="px-3 py-1 border border-gray-300 rounded text-gray-300 cursor-not-allowed">
                                    Siguiente
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal de confirmación de eliminación -->
                <ConfirmationModal :show="confirmingDelete" @close="confirmingDelete = false">
                    <template #title>
                        Eliminar Categoría
                    </template>

                    <template #content>
                        ¿Estás seguro de que deseas eliminar la categoría "{{ deletingCategory?.category_name }}"?
                    </template>

                    <template #footer>
                        <button 
                            @click="confirmingDelete = false"
                            class="px-4 py-2 mr-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400"
                        >
                            Cancelar
                        </button>
                        <DangerButton @click="deleteCategory">
                            Eliminar
                        </DangerButton>
                    </template>
                </ConfirmationModal>
            </div>
        </div>
    </AppLayout>
</template>
