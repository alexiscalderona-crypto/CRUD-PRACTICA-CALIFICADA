<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Plus, Search, Edit2, Trash2, Microscope, X, Upload, Tag, RefreshCw, Layers } from '@lucide/vue';

interface Laboratorio {
    id: number;
    nombre: string;
    ubicacion: string;
}

interface Equipo {
    id: number;
    laboratorio_id: number;
    nombre: string;
    codigo: string;
    estado: 'Disponible' | 'En Mantenimiento' | 'Fuera de Servicio';
    imagen: string | null;
    imagen_url: string | null;
    laboratorio: Laboratorio;
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    equipos: Equipo[];
    laboratorios: Laboratorio[];
}>();

// Breadcrumbs definition for the layout wrapper
defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Equipos',
                href: '/equipos',
            },
        ],
    },
});

// Filters and search state
const searchQuery = ref('');
const filterLaboratorio = ref<string>('todos');
const filterEstado = ref<string>('todos');

const filteredEquipos = computed(() => {
    return props.equipos.filter((equipo) => {
        const matchesSearch =
            equipo.nombre.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            equipo.codigo.toLowerCase().includes(searchQuery.value.toLowerCase());
            
        const matchesLab =
            filterLaboratorio.value === 'todos' ||
            equipo.laboratorio_id.toString() === filterLaboratorio.value;
            
        const matchesEstado =
            filterEstado.value === 'todos' ||
            equipo.estado === filterEstado.value;
            
        return matchesSearch && matchesLab && matchesEstado;
    });
});

// Modal state
const isModalOpen = ref(false);
const modalMode = ref<'create' | 'edit'>('create');
const selectedEquipoId = ref<number | null>(null);

// Image preview state
const imagePreview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    laboratorio_id: '',
    nombre: '',
    codigo: '',
    estado: 'Disponible' as 'Disponible' | 'En Mantenimiento' | 'Fuera de Servicio',
    imagen: null as File | string | null,
});

const handleFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        form.imagen = file;
        
        // Generate preview URL
        const reader = new FileReader();
        reader.onload = (event) => {
            imagePreview.value = event.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const triggerFileInput = () => {
    fileInput.value?.click();
};

const removePreview = () => {
    form.imagen = null;
    imagePreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const openCreateModal = () => {
    form.reset();
    form.clearErrors();
    imagePreview.value = null;
    modalMode.value = 'create';
    selectedEquipoId.value = null;
    // Set default laboratory to first one if available
    if (props.laboratorios.length > 0) {
        form.laboratorio_id = props.laboratorios[0].id.toString();
    }
    isModalOpen.value = true;
};

const openEditModal = (equipo: Equipo) => {
    form.clearErrors();
    form.laboratorio_id = equipo.laboratorio_id.toString();
    form.nombre = equipo.nombre;
    form.codigo = equipo.codigo;
    form.estado = equipo.estado;
    form.imagen = equipo.imagen; // Keep original path string
    imagePreview.value = equipo.imagen_url;
    modalMode.value = 'edit';
    selectedEquipoId.value = equipo.id;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
    imagePreview.value = null;
};

const submitForm = () => {
    if (modalMode.value === 'create') {
        form.post('/equipos', {
            onSuccess: () => closeModal(),
        });
    } else if (modalMode.value === 'edit' && selectedEquipoId.value) {
        // Using POST with _method = PUT spoofing for file uploads
        form.transform((data) => ({
            ...data,
            _method: 'put'
        })).post(`/equipos/${selectedEquipoId.value}`, {
            onSuccess: () => closeModal(),
        });
    }
};

// Delete confirmation modal state
const isDeleteModalOpen = ref(false);
const equipoToDelete = ref<Equipo | null>(null);

const openDeleteModal = (equipo: Equipo) => {
    equipoToDelete.value = equipo;
    isDeleteModalOpen.value = true;
};

const closeDeleteModal = () => {
    isDeleteModalOpen.value = false;
    equipoToDelete.value = null;
};

const confirmDelete = () => {
    if (equipoToDelete.value) {
        form.delete(`/equipos/${equipoToDelete.value.id}`, {
            onSuccess: () => closeDeleteModal(),
        });
    }
};

// Status classes helper
const getStatusClasses = (estado: string) => {
    switch (estado) {
        case 'Disponible':
            return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/50';
        case 'En Mantenimiento':
            return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/50';
        case 'Fuera de Servicio':
            return 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/30 dark:text-rose-400 dark:border-rose-900/50';
        default:
            return 'bg-slate-50 text-slate-700 border-slate-200 dark:bg-slate-900 dark:text-slate-400';
    }
};
</script>

<template>
    <Head title="Equipos" />

    <div class="space-y-6 p-6 max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                    <Microscope class="h-8 w-8 text-primary" />
                    Inventario de Equipos
                </h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">
                    Controla el hardware, herramientas e instrumentos en cada laboratorio.
                </p>
            </div>
            
            <button
                v-if="laboratorios.length > 0"
                @click="openCreateModal"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 shadow-md transition-all duration-200 gap-2 cursor-pointer active:scale-95 animate-fade-in"
            >
                <Plus class="h-4 w-4" />
                Registrar Equipo
            </button>
            <div
                v-else
                class="text-xs bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 p-3 rounded-xl border border-amber-200 dark:border-amber-900/50 font-semibold"
            >
                Debes registrar al menos un laboratorio antes de agregar equipos.
            </div>
        </div>

        <!-- Search and Filters Section -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row gap-4">
                <!-- Search bar -->
                <div class="relative flex-1">
                    <Search class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Buscar equipos por nombre o código..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white transition-all text-slate-900 dark:text-white"
                    />
                </div>
                
                <!-- Filters dropdowns -->
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Laboratorio:</span>
                        <select
                            v-model="filterLaboratorio"
                            class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-850 dark:text-slate-350 text-sm rounded-xl px-3 py-2 focus:ring-2 focus:ring-slate-900 dark:focus:ring-white focus:outline-none"
                        >
                            <option value="todos">Todos</option>
                            <option v-for="lab in laboratorios" :key="lab.id" :value="lab.id.toString()">
                                {{ lab.nombre }}
                            </option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Estado:</span>
                        <select
                            v-model="filterEstado"
                            class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-850 dark:text-slate-350 text-sm rounded-xl px-3 py-2 focus:ring-2 focus:ring-slate-900 dark:focus:ring-white focus:outline-none"
                        >
                            <option value="todos">Todos</option>
                            <option value="Disponible">Disponible</option>
                            <option value="En Mantenimiento">En Mantenimiento</option>
                            <option value="Fuera de Servicio">Fuera de Servicio</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center justify-between text-xs text-slate-500 border-t border-slate-100 dark:border-slate-800 pt-3">
                <span class="flex items-center gap-1.5">
                    <Layers class="h-3.5 w-3.5" />
                    Mostrando {{ filteredEquipos.length }} de {{ equipos.length }} equipos
                </span>
            </div>
        </div>

        <!-- Empty State -->
        <div
            v-if="filteredEquipos.length === 0"
            class="flex flex-col items-center justify-center text-center p-12 bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800"
        >
            <div class="p-4 bg-slate-50 dark:bg-slate-950 rounded-full text-slate-400 dark:text-slate-600">
                <Microscope class="h-12 w-12" />
            </div>
            <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">No se encontraron equipos</h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400 max-w-sm">
                {{ searchQuery || filterLaboratorio.value !== 'todos' || filterEstado.value !== 'todos' ? 'Ajusta los filtros o limpia la búsqueda para encontrar lo que necesitas.' : 'Registra tus primeros equipos para verlos aquí.' }}
            </p>
            <button
                v-if="!searchQuery && filterLaboratorio === 'todos' && filterEstado === 'todos' && laboratorios.length > 0"
                @click="openCreateModal"
                class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 shadow shadow-md transition-all gap-2 cursor-pointer"
            >
                <Plus class="h-4 w-4" />
                Registrar Primer Equipo
            </button>
        </div>

        <!-- Equipments Grid -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
                v-for="equipo in filteredEquipos"
                :key="equipo.id"
                class="group bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl hover:shadow-lg transition-all duration-350 flex flex-col justify-between overflow-hidden relative"
            >
                <!-- Card Image/Placeholder Header -->
                <div class="relative h-48 bg-slate-50 dark:bg-slate-950 flex items-center justify-center overflow-hidden border-b border-slate-100 dark:border-slate-800/80">
                    <img
                        v-if="equipo.imagen_url"
                        :src="equipo.imagen_url"
                        :alt="equipo.nombre"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-350"
                    />
                    <div v-else class="flex flex-col items-center justify-center text-slate-300 dark:text-slate-700">
                        <Microscope class="h-16 w-16" />
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 mt-2">Sin imagen</span>
                    </div>
                    
                    <!-- Status Floating Badge -->
                    <span
                        :class="getStatusClasses(equipo.estado)"
                        class="absolute top-4 right-4 px-2.5 py-1 text-xs font-semibold rounded-full border shadow-sm"
                    >
                        {{ equipo.estado }}
                    </span>
                </div>

                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1 text-xs font-mono bg-slate-100 dark:bg-slate-850 px-2 py-0.5 text-slate-655 dark:text-slate-440 rounded border border-slate-200/40 dark:border-slate-800">
                                <Tag class="h-3 w-3" />
                                {{ equipo.codigo }}
                            </span>
                            
                            <span class="text-xs text-slate-400 font-medium">
                                {{ equipo.laboratorio.nombre }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-950 dark:text-white leading-tight">
                            {{ equipo.nombre }}
                        </h3>
                    </div>

                    <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex items-center justify-between">
                        <div class="text-xs text-slate-400">
                            Ubicado en: <span class="font-medium text-slate-700 dark:text-slate-300">{{ equipo.laboratorio.ubicacion }}</span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex items-center gap-1">
                            <button
                                @click="openEditModal(equipo)"
                                class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-lg transition-colors cursor-pointer"
                                title="Editar equipo"
                            >
                                <Edit2 class="h-4 w-4" />
                            </button>
                            <button
                                @click="openDeleteModal(equipo)"
                                class="p-2 hover:bg-red-50 dark:hover:bg-red-950/30 text-red-600 rounded-lg transition-colors cursor-pointer"
                                title="Eliminar equipo"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add / Edit Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div @click="closeModal" class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>
            
            <!-- Modal Box -->
            <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 w-full max-w-lg rounded-2xl shadow-xl overflow-hidden z-10 transform transition-all p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ modalMode === 'create' ? 'Registrar Equipo' : 'Editar Equipo' }}
                    </h3>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 cursor-pointer">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Nombre del Equipo
                            </label>
                            <input
                                v-model="form.nombre"
                                type="text"
                                required
                                placeholder="Ej. Osciloscopio Digital"
                                class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white text-sm"
                            />
                            <p v-if="form.errors.nombre" class="text-xs text-red-500 mt-1">{{ form.errors.nombre }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Código de Inventario
                            </label>
                            <input
                                v-model="form.codigo"
                                type="text"
                                required
                                placeholder="Ej. FIS-OSC-01"
                                class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white text-sm"
                            />
                            <p v-if="form.errors.codigo" class="text-xs text-red-500 mt-1">{{ form.errors.codigo }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Laboratorio Asignado
                            </label>
                            <select
                                v-model="form.laboratorio_id"
                                required
                                class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white text-sm"
                            >
                                <option v-for="lab in laboratorios" :key="lab.id" :value="lab.id.toString()">
                                    {{ lab.nombre }}
                                </option>
                            </select>
                            <p v-if="form.errors.laboratorio_id" class="text-xs text-red-500 mt-1">{{ form.errors.laboratorio_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Estado del Equipo
                            </label>
                            <select
                                v-model="form.estado"
                                required
                                class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-slate-900 dark:focus:ring-white text-sm"
                            >
                                <option value="Disponible">Disponible</option>
                                <option value="En Mantenimiento">En Mantenimiento</option>
                                <option value="Fuera de Servicio">Fuera de Servicio</option>
                            </select>
                            <p v-if="form.errors.estado" class="text-xs text-red-500 mt-1">{{ form.errors.estado }}</p>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                            Fotografía del Equipo
                        </label>
                        
                        <!-- File Input (Hidden) -->
                        <input
                            ref="fileInput"
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @change="handleFileChange"
                        />

                        <!-- Upload Area & Preview -->
                        <div
                            v-if="imagePreview"
                            class="relative h-44 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 group"
                        >
                            <img :src="imagePreview" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                <button
                                    type="button"
                                    @click="triggerFileInput"
                                    class="p-2 bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-white hover:bg-white rounded-lg transition shadow-md cursor-pointer"
                                >
                                    <RefreshCw class="h-4 w-4" />
                                </button>
                                <button
                                    type="button"
                                    @click="removePreview"
                                    class="p-2 bg-red-650 hover:bg-red-700 text-white rounded-lg transition shadow-md cursor-pointer"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                        <div
                            v-else
                            @click="triggerFileInput"
                            class="h-44 border-2 border-dashed border-slate-200 dark:border-slate-800 hover:border-slate-400 dark:hover:border-slate-650 rounded-xl flex flex-col items-center justify-center p-4 bg-slate-50/50 dark:bg-slate-950/20 cursor-pointer transition-colors"
                        >
                            <Upload class="h-8 w-8 text-slate-400 mb-2" />
                            <span class="text-sm font-semibold text-slate-600 dark:text-slate-400">Subir imagen</span>
                            <span class="text-xs text-slate-400 mt-1">PNG, JPG, JPEG hasta 2MB</span>
                        </div>
                        <p v-if="form.errors.imagen" class="text-xs text-red-500 mt-1">{{ form.errors.imagen }}</p>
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
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">¿Eliminar equipo?</h3>
                </div>

                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">
                    ¿Estás seguro de que deseas eliminar el equipo <span class="font-bold text-slate-800 dark:text-slate-200">"{{ equipoToDelete?.nombre }}"</span>? 
                    Esta acción no se puede deshacer y borrará también su foto del almacenamiento.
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
