<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { ref } from 'vue';

const props = defineProps({
    book: Object,
    categories: Array,
});

const form = useForm({
    book_name: props.book.book_name,
    book_author_name: props.book.book_author_name,
    book_price: props.book.book_price,
    book_stock: props.book.book_stock,
    category_id: props.book.category_id,
    barcode: props.book.barcode || '',
    book_status: props.book.book_status,
});

const errors = ref({});
const submitted = ref(false);

const submit = () => {
    submitted.value = true;
    // Validaciones del frontend
    const newErrors = {};

    if (!form.book_name || form.book_name.length < 3) {
        newErrors.book_name = 'El nombre debe tener al menos 3 caracteres';
    }
    if (form.book_name && form.book_name.length > 100) {
        newErrors.book_name = 'El nombre no puede exceder 100 caracteres';
    }
    if (!form.book_author_name || form.book_author_name.length < 3) {
        newErrors.book_author_name = 'El autor debe tener al menos 3 caracteres';
    }
    if (form.book_author_name && form.book_author_name.length > 100) {
        newErrors.book_author_name = 'El autor no puede exceder 100 caracteres';
    }
    if (!form.book_price || parseFloat(form.book_price) < 0) {
        newErrors.book_price = 'El precio debe ser un número válido y positivo';
    }
    if (!form.book_stock || parseInt(form.book_stock) < 0) {
        newErrors.book_stock = 'El stock debe ser un número entero positivo';
    }
    if (!form.category_id) {
        newErrors.category_id = 'Debe seleccionar una categoría';
    }

    errors.value = newErrors;

    // Si hay errores, no enviar
    if (Object.keys(newErrors).length > 0) {
        return;
    }

    // Enviar formulario
    form.put(route('books.update', props.book.id_book), {
        onSuccess: () => {
            submitted.value = false;
        },
        onError: (err) => {
            errors.value = err;
        },
    });
};
</script>

<template>
    <AppLayout title="Editar Libro">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Libro: {{ book.book_name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <!-- Nombre del libro -->
                        <div class="mb-4">
                            <InputLabel for="book_name" value="Título del Libro *" />
                            <TextInput
                                id="book_name"
                                v-model="form.book_name"
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Ej: El Quijote..."
                                required
                            />
                            <InputError v-if="errors.book_name" :message="errors.book_name" class="mt-2" />
                            <span class="text-sm text-gray-500 mt-1">{{ form.book_name.length }}/100</span>
                        </div>

                        <!-- Autor -->
                        <div class="mb-4">
                            <InputLabel for="book_author_name" value="Autor *" />
                            <TextInput
                                id="book_author_name"
                                v-model="form.book_author_name"
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Ej: Miguel de Cervantes..."
                                required
                            />
                            <InputError v-if="errors.book_author_name" :message="errors.book_author_name" class="mt-2" />
                            <span class="text-sm text-gray-500 mt-1">{{ form.book_author_name.length }}/100</span>
                        </div>

                        <!-- Categoría -->
                        <div class="mb-4">
                            <InputLabel for="category_id" value="Categoría *" />
                            <select
                                id="category_id"
                                v-model="form.category_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >
                                <option value="">Selecciona una categoría</option>
                                <option v-for="category in categories" :key="category.id_category" :value="category.id_category">
                                    {{ category.category_name }}
                                </option>
                            </select>
                            <InputError v-if="errors.category_id" :message="errors.category_id" class="mt-2" />
                        </div>

                        <!-- Precio -->
                        <div class="mb-4">
                            <InputLabel for="book_price" value="Precio *" />
                            <TextInput
                                id="book_price"
                                v-model.number="form.book_price"
                                type="number"
                                step="0.01"
                                class="mt-1 block w-full"
                                placeholder="0.00"
                                required
                            />
                            <InputError v-if="errors.book_price" :message="errors.book_price" class="mt-2" />
                        </div>

                        <!-- Stock -->
                        <div class="mb-4">
                            <InputLabel for="book_stock" value="Stock *" />
                            <TextInput
                                id="book_stock"
                                v-model.number="form.book_stock"
                                type="number"
                                class="mt-1 block w-full"
                                placeholder="0"
                                required
                            />
                            <InputError v-if="errors.book_stock" :message="errors.book_stock" class="mt-2" />
                        </div>

                        <!-- Código de Barras -->
                        <div class="mb-4">
                            <InputLabel for="barcode" value="Código de Barras" />
                            <TextInput
                                id="barcode"
                                v-model="form.barcode"
                                type="text"
                                maxlength="13"
                                class="mt-1 block w-full"
                                placeholder="Opcional"
                            />
                            <InputError v-if="errors.barcode" :message="errors.barcode" class="mt-2" />
                        </div>

                        <!-- Estado -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <Checkbox v-model:checked="form.book_status" />
                                <span class="ml-2 text-sm text-gray-600">Libro activo</span>
                            </label>
                        </div>

                        <!-- Botones -->
                        <div class="flex gap-3">
                            <PrimaryButton type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Guardando...' : 'Actualizar Libro' }}
                            </PrimaryButton>
                            <Link :href="route('books.index')" class="inline-block px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                                Cancelar
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
