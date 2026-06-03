<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Plus, Search, Edit2, Trash2, MapPin, FlaskConical, X } from '@lucide/vue';

interface Laboratorio {
    id: number;
    nombre: string;
    ubicacion: string;
    equipos_count: number;
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    laboratorios: Laboratorio[];
}>();

// Breadcrumbs definition for the layout wrapper
defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Laboratorios',
                href: '/laboratorios',
            },
        ],
    },
});

// Search functionality
const searchQuery = ref('');
const filteredLaboratorios = computed(() => {
    if (!searchQuery.value) return props.laboratorios;
    const query = searchQuery.value.toLowerCase();
    return props.laboratorios.filter(
        (lab) =>
            lab.nombre.toLowerCase().includes(query) ||
            lab.ubicacion.toLowerCase().includes(query)
    );
});

// Modal state
const isModalOpen = ref(false);
const modalMode = ref<'create' | 'edit'>('create');
const selectedLabId = ref<number | null>(null);

const form = useForm({
    nombre: '',
    ubicacion: '',
});

const openCreateModal = () => {
    form.reset();
    form.clearErrors();
    modalMode.value = 'create';
    selectedLabId.value = null;
    isModalOpen.value = true;
};

const openEditModal = (lab: Laboratorio) => {
    form.clearErrors();
    form.nombre = lab.nombre;
    form.ubicacion = lab.ubicacion;
    modalMode.value = 'edit';
    selectedLabId.value = lab.id;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const submitForm = () => {
    if (modalMode.value === 'create') {
        form.post('/laboratorios', {
            onSuccess: () => closeModal(),
        });
    } else if (modalMode.value === 'edit' && selectedLabId.value) {
        form.put(`/laboratorios/${selectedLabId.value}`, {
            onSuccess: () => closeModal(),
        });
    }
};

// Delete confirmation modal state
const isDeleteModalOpen = ref(false);
const labToDelete = ref<Laboratorio | null>(null);

const openDeleteModal = (lab: Laboratorio) => {
    labToDelete.value = lab;
    isDeleteModalOpen.value = true;
};

const closeDeleteModal = () => {
    isDeleteModalOpen.value = false;
    labToDelete.value = null;
};

const confirmDelete = () => {
    if (labToDelete.value) {
        form.delete(`/laboratorios/${labToDelete.value.id}`, {
            onSuccess: () => closeDeleteModal(),
        });
    }
};
</script>

<template>
    <Head title="Laboratorios" />

    <div class="space-y-6 p-6 max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                    <FlaskConical class="h-8 w-8 text-primary" />
                    Gestión de Laboratorios
                </h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">
                    Administra las áreas y laboratorios de tu facultad.
                </p>
            </div>
            
            <button
                @click="openCreateModal"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 shadow-md transition-all duration-200 gap-2 cursor-pointer active:scale-95"
            >
                <Plus class="h-4 w-4" />
                Nuevo Laboratorio
            </button>
        </div>

        <!-- Search and Statistics -->
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-4 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <div class="relative flex-1">
                <Search class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Buscar laboratorios por nombre o ubicación..."
                    class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white transition-all text-slate-900 dark:text-white"
                />
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-50 dark:bg-slate-950 rounded-xl border border-slate-100 dark:border-slate-800 text-sm text-slate-600 dark:text-slate-400 self-start md:self-auto">
                <span>Total laboratorios:</span>
                <span class="font-bold text-slate-900 dark:text-white">{{ laboratorios.length }}</span>
            </div>
        </div>

        <!-- Empty State -->
        <div
            v-if="filteredLaboratorios.length === 0"
            class="flex flex-col items-center justify-center text-center p-12 bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800"
        >
            <div class="p-4 bg-slate-50 dark:bg-slate-950 rounded-full text-slate-400 dark:text-slate-600">
                <FlaskConical class="h-12 w-12" />
            </div>
            <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">No se encontraron laboratorios</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400 max-w-sm">
                {{ searchQuery ? 'Intenta ajustar tus términos de búsqueda o filtros.' : 'Comienza registrando tu primer laboratorio en el sistema.' }}
            </p>
            <button
                v-if="!searchQuery"
                @click="openCreateModal"
                class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 shadow-md transition-all gap-2 cursor-pointer"
            >
                <Plus class="h-4 w-4" />
                Registrar Primer Laboratorio
            </button>
        </div>

        <!-- Laboratories Grid -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
                v-for="lab in filteredLaboratorios"
                :key="lab.id"
                class="group relative bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 hover:shadow-lg transition-all duration-300 flex flex-col justify-between overflow-hidden"
            >
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-slate-50 dark:bg-slate-950 rounded-full group-hover:scale-125 transition-transform duration-300 -z-0 opacity-40"></div>

                <div class="relative z-10 space-y-4">
                    <div class="flex items-start justify-between">
                        <div class="p-3 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white rounded-xl">
                            <FlaskConical class="h-6 w-6" />
                        </div>
                        <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <button
                                @click="openEditModal(lab)"
                                class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-lg transition-colors cursor-pointer"
                                title="Editar laboratorio"
                            >
                                <Edit2 class="h-4 w-4" />
                            </button>
                            <button
                                @click="openDeleteModal(lab)"
                                class="p-1.5 hover:bg-red-50 dark:hover:bg-red-950/30 text-red-600 rounded-lg transition-colors cursor-pointer"
                                title="Eliminar laboratorio"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                            {{ lab.nombre }}
                        </h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1.5 flex items-center gap-1">
                            <MapPin class="h-3.5 w-3.5 flex-shrink-0" />
                            {{ lab.ubicacion }}
                        </p>
                    </div>
                </div>

                <div class="relative z-10 mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Equipos</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300">
                        {{ lab.equipos_count }} registrados
                    </span>
                </div>
            </div>
        </div>

        <!-- Add / Edit Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div @click="closeModal" class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>
            
            <!-- Modal Box -->
            <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 w-full max-w-md rounded-2xl shadow-xl overflow-hidden z-10 transform transition-all p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ modalMode === 'create' ? 'Registrar Laboratorio' : 'Editar Laboratorio' }}
                    </h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 cursor-pointer">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                            Nombre del Laboratorio
                        </label>
                        <input
                            v-model="form.nombre"
                            type="text"
                            required
                            placeholder="Ej. Laboratorio de Física, Cómputo C"
                            class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white text-sm"
                        />
                        <p v-if="form.errors.nombre" class="text-xs text-red-500 mt-1">{{ form.errors.nombre }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                            Ubicación
                        </label>
                        <input
                            v-model="form.ubicacion"
                            type="text"
                            required
                            placeholder="Ej. Pabellón B - 2do Piso"
                            class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white text-sm"
                        />
                        <p v-if="form.errors.ubicacion" class="text-xs text-red-500 mt-1">{{ form.errors.ubicacion }}</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-4 py-2 text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 rounded-lg shadow transition-all cursor-pointer disabled:opacity-50"
                        >
                            {{ form.processing ? 'Guardando...' : 'Guardar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="isDeleteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div @click="closeDeleteModal" class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>
            
            <!-- Modal Box -->
            <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 w-full max-w-md rounded-2xl shadow-xl overflow-hidden z-10 transform transition-all p-6">
                <div class="flex items-center gap-3 text-red-600 mb-4">
                    <div class="p-2 bg-red-50 dark:bg-red-950/30 rounded-full">
                        <Trash2 class="h-6 w-6" />
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">¿Eliminar laboratorio?</h3>
                </div>

                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">
                    ¿Estás seguro de que deseas eliminar el laboratorio <span class="font-bold text-slate-800 dark:text-slate-200">"{{ labToDelete?.nombre }}"</span>? 
                    Esta acción también eliminará permanentemente todos sus equipos registrados. Esta acción no se puede deshacer.
                </p>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button
                        type="button"
                        @click="closeDeleteModal"
                        class="px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                    >
                        Cancelar
                    </button>
                    <button
                        type="button"
                        @click="confirmDelete"
                        :disabled="form.processing"
                        class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow transition-all cursor-pointer disabled:opacity-50"
                    >
                        {{ form.processing ? 'Eliminando...' : 'Eliminar' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
