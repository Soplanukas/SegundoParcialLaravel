<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard - Gestión de Libros y Categorías
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Categorías Card -->
                    <div class="bg-white overflow-hidden shadow-lg rounded-lg p-8 hover:shadow-xl transition">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-800">Categorías</h3>
                            <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-600 mb-6">Gestiona todas las categorías de libros disponibles en el sistema.</p>
                        <Link href="/categories" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                            Ir a Categorías
                        </Link>
                    </div>

                    <!-- Libros Card -->
                    <div class="bg-white overflow-hidden shadow-lg rounded-lg p-8 hover:shadow-xl transition">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-800">Libros</h3>
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17.25c0 5.105 3.07 9.772 7.5 11.787m0-13c5.5 0 10 4.745 10 10.997 0 5.368-3.776 9.93-8.5 11.787"></path>
                            </svg>
                        </div>
                        <p class="text-gray-600 mb-6">Administra el catálogo completo de libros disponibles en el sistema.</p>
                        <Link href="/books" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition">
                            Ir a Libros
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
