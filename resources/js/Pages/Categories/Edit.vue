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
    category: Object,
});

const form = useForm({
    category_name: props.category.category_name,
    category_description: props.category.category_description || '',
    priority: props.category.priority || '',
    category_status: props.category.category_status,
});

const errors = ref({});
const submitted = ref(false);

const submit = () => {
    submitted.value = true;
    // Validaciones del frontend
    const newErrors = {};

    if (!form.category_name || form.category_name.length < 3) {
        newErrors.category_name = 'El nombre debe tener al menos 3 caracteres';
    }
    if (form.category_name && form.category_name.length > 100) {
        newErrors.category_name = 'El nombre no puede exceder 100 caracteres';
    }
    if (form.category_description && form.category_description.length > 500) {
        newErrors.category_description = 'La descripción no puede exceder 500 caracteres';
    }
    if (form.priority && (form.priority < 1 || form.priority > 100)) {
        newErrors.priority = 'La prioridad debe estar entre 1 y 100';
    }

    errors.value = newErrors;

    // Si hay errores, no enviar
    if (Object.keys(newErrors).length > 0) {
        return;
    }

    // Enviar formulario
    form.put(route('categories.update', props.category.id_category), {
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
    <AppLayout title="Editar Categoría">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Categoría: {{ category.category_name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <!-- Nombre de la categoría -->
                        <div class="mb-4">
                            <InputLabel for="category_name" value="Nombre de la Categoría *" />
                            <TextInput
                                id="category_name"
                                v-model="form.category_name"
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Ej: Ficción, Terror, Educación..."
                                required
                            />
                            <InputError v-if="errors.category_name" :message="errors.category_name" class="mt-2" />
                            <span class="text-sm text-gray-500 mt-1">{{ form.category_name.length }}/100</span>
                        </div>

                        <!-- Descripción -->
                        <div class="mb-4">
                            <InputLabel for="category_description" value="Descripción" />
                            <textarea
                                id="category_description"
                                v-model="form.category_description"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-gray-100 disabled:cursor-default"
                                rows="4"
                                placeholder="Describe la categoría..."
                            ></textarea>
                            <InputError v-if="errors.category_description" :message="errors.category_description" class="mt-2" />
                            <span class="text-sm text-gray-500 mt-1">{{ form.category_description.length }}/500</span>
                        </div>

                        <!-- Prioridad -->
                        <div class="mb-4">
                            <InputLabel for="priority" value="Prioridad" />
                            <TextInput
                                id="priority"
                                v-model.number="form.priority"
                                type="number"
                                class="mt-1 block w-full"
                                placeholder="1-100"
                                min="1"
                                max="100"
                            />
                            <InputError v-if="errors.priority" :message="errors.priority" class="mt-2" />
                        </div>

                        <!-- Estado -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <Checkbox v-model:checked="form.category_status" />
                                <span class="ml-2 text-sm text-gray-600">Categoría activa</span>
                            </label>
                        </div>

                        <!-- Botones -->
                        <div class="flex gap-3">
                            <PrimaryButton type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Guardando...' : 'Actualizar Categoría' }}
                            </PrimaryButton>
                            <Link :href="route('categories.index')" class="inline-block px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                                Cancelar
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
