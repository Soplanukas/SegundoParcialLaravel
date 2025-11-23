<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    category: Object,
    books: Array,
});
</script>

<template>
    <AppLayout :title="category.category_name">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ category.category_name }}
                </h2>
                <Link :href="route('categories.index')" class="text-indigo-600 hover:text-indigo-900">
                    ← Volver
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Información de la Categoría -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6 p-6">
                    <h3 class="text-lg font-semibold mb-4">Información de la Categoría</h3>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600">ID:</label>
                            <p class="text-gray-900">{{ category.id_category }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Nombre:</label>
                            <p class="text-gray-900">{{ category.category_name }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-sm font-semibold text-gray-600">Descripción:</label>
                        <p class="text-gray-900">{{ category.category_description || '-' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Prioridad:</label>
                            <p class="text-gray-900">{{ category.priority || '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Estado:</label>
                            <p>
                                <span v-if="category.category_status" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    Activo
                                </span>
                                <span v-else class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    Inactivo
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Libros Asociados -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Libros Asociados ({{ books.length }})</h3>

                        <div v-if="books.length === 0" class="text-center py-8">
                            <p class="text-gray-500">No hay libros asociados a esta categoría.</p>
                        </div>

                        <div v-else class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Autor</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="book in books" :key="book.id_book" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ book.id_book }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ book.book_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ book.book_author_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ parseFloat(book.book_price).toFixed(2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ book.book_stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span v-if="book.book_status" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                                Activo
                                            </span>
                                            <span v-else class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                                Inactivo
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <Link :href="route('books.show', book.id_book)" class="text-indigo-600 hover:text-indigo-900">
                                                Ver
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
