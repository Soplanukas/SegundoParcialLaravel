<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    book: Object,
});
</script>

<template>
    <AppLayout :title="book.book_name">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ book.book_name }}
                </h2>
                <Link :href="route('books.index')" class="text-indigo-600 hover:text-indigo-900">
                    ← Volver
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <!-- Información del Libro -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Información del Libro</h3>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600">ID:</label>
                            <p class="text-gray-900">{{ book.id_book }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Título:</label>
                            <p class="text-gray-900">{{ book.book_name }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Autor:</label>
                            <p class="text-gray-900">{{ book.book_author_name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Categoría:</label>
                            <p class="text-gray-900">
                                <Link v-if="book.category" :href="route('categories.show', book.category.id_category)" class="text-indigo-600 hover:text-indigo-900">
                                    {{ book.category.category_name }}
                                </Link>
                                <span v-else>-</span>
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Precio:</label>
                            <p class="text-gray-900">${{ parseFloat(book.book_price).toFixed(2) }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Stock:</label>
                            <p class="text-gray-900">{{ book.book_stock }} unidades</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Código de Barras:</label>
                            <p class="text-gray-900">{{ book.barcode || '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600">Estado:</label>
                            <p>
                                <span v-if="book.book_status" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    Activo
                                </span>
                                <span v-else class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    Inactivo
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex gap-2 mt-6 pt-6 border-t">
                        <Link :href="route('books.edit', book.id_book)" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                            Editar
                        </Link>
                        <Link :href="route('books.index')" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                            Volver al Listado
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
