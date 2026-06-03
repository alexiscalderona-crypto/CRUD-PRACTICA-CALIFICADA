<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { 
    FlaskConical, 
    Microscope, 
    CheckCircle2, 
    AlertTriangle, 
    XCircle, 
    PlusCircle, 
    ArrowRight, 
    History,
    MapPin,
    Tag
} from '@lucide/vue';

interface Stats {
    total_laboratorios: number;
    total_equipos: number;
    equipos_disponibles: number;
    equipos_mantenimiento: number;
    equipos_fuera: number;
}

interface Laboratorio {
    id: number;
    nombre: string;
    ubicacion: string;
}

interface Equipo {
    id: number;
    nombre: string;
    codigo: string;
    estado: string;
    imagen_url: string | null;
    laboratorio: Laboratorio;
    created_at: string;
}

defineProps<{
    stats: Stats;
    recientes: Equipo[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const getStatusBadge = (estado: string) => {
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
    <Head title="Dashboard" />

    <div class="space-y-6 p-6 max-w-7xl mx-auto">
        <!-- Welcome Banner -->
        <div class="relative bg-slate-900 dark:bg-slate-950 text-white rounded-3xl p-6 md:p-8 overflow-hidden shadow-lg border border-slate-800">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/20 to-purple-500/20 mix-blend-multiply"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 space-y-2 max-w-2xl">
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold text-indigo-200 uppercase tracking-wider">
                    Sistema de Inventario
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                    ¡Bienvenido al Panel de Control!
                </h1>
                <p class="text-slate-350 text-sm md:text-base leading-relaxed">
                    Gestiona los laboratorios, equipos, estados e imágenes de tu facultad desde una plataforma integrada y responsiva.
                </p>
                <div class="pt-2 text-xs font-mono text-slate-400">
                    Estudiante: Calderon Anampa, Alexis Welmer
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Total Labs -->
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Laboratorios</span>
                    <div class="p-2.5 bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 rounded-xl">
                        <FlaskConical class="h-5 w-5" />
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ stats.total_laboratorios }}</span>
                    <p class="text-xs text-slate-400 mt-1">Registrados en total</p>
                </div>
            </div>

            <!-- Total Equipos -->
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Equipos</span>
                    <div class="p-2.5 bg-purple-50 dark:bg-purple-950/30 text-purple-600 dark:text-purple-400 rounded-xl">
                        <Microscope class="h-5 w-5" />
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ stats.total_equipos }}</span>
                    <p class="text-xs text-slate-400 mt-1">Items inventariados</p>
                </div>
            </div>

            <!-- Disponible -->
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Disponibles</span>
                    <div class="p-2.5 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl">
                        <CheckCircle2 class="h-5 w-5" />
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ stats.equipos_disponibles }}</span>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">Operativos</p>
                </div>
            </div>

            <!-- En Mantenimiento -->
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Mantenimiento</span>
                    <div class="p-2.5 bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 rounded-xl">
                        <AlertTriangle class="h-5 w-5" />
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ stats.equipos_mantenimiento }}</span>
                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">En revisión técnica</p>
                </div>
            </div>

            <!-- Fuera de Servicio -->
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Inactivos</span>
                    <div class="p-2.5 bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 rounded-xl">
                        <XCircle class="h-5 w-5" />
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ stats.equipos_fuera }}</span>
                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1">Fuera de servicio</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Activities -->
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <History class="h-5 w-5 text-slate-400" />
                        Equipos Agregados Recientemente
                    </h3>
                    <Link
                        href="/equipos"
                        class="text-xs font-bold text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white inline-flex items-center gap-1 transition"
                    >
                        Ver todos
                        <ArrowRight class="h-3 w-3" />
                    </Link>
                </div>

                <div v-if="recientes.length === 0" class="py-12 flex flex-col items-center justify-center text-center">
                    <Microscope class="h-10 w-10 text-slate-300 dark:text-slate-700" />
                    <h4 class="mt-2 text-sm font-bold text-slate-900 dark:text-white">No hay equipos registrados</h4>
                    <p class="text-xs text-slate-400 mt-1">Los equipos nuevos que registres aparecerán en este bloque.</p>
                </div>
                <div v-else class="divide-y divide-slate-100 dark:divide-slate-800/80 flex-1">
                    <div 
                        v-for="equipo in recientes" 
                        :key="equipo.id"
                        class="py-3 flex items-center justify-between gap-4 first:pt-0 last:pb-0"
                    >
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-xl bg-slate-100 dark:bg-slate-800 flex-shrink-0 overflow-hidden flex items-center justify-center border border-slate-200/20">
                                <img 
                                    v-if="equipo.imagen_url" 
                                    :src="equipo.imagen_url" 
                                    class="h-full w-full object-cover" 
                                />
                                <Microscope v-else class="h-6 w-6 text-slate-400" />
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate">
                                    {{ equipo.nombre }}
                                </h4>
                                <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-400">
                                    <span class="inline-flex items-center gap-0.5 font-mono">
                                        <Tag class="h-3 w-3" />
                                        {{ equipo.codigo }}
                                    </span>
                                    <span>•</span>
                                    <span class="inline-flex items-center gap-0.5">
                                        <MapPin class="h-3 w-3" />
                                        {{ equipo.laboratorio.nombre }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <span 
                            :class="getStatusBadge(equipo.estado)" 
                            class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border"
                        >
                            {{ equipo.estado }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-sm flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="border-b border-slate-100 dark:border-slate-800 pb-3">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Acciones Rápidas
                        </h3>
                        <p class="text-xs text-slate-400">Atajos rápidos para interactuar con el sistema.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3">
                        <Link
                            href="/laboratorios"
                            class="group p-4 bg-slate-50 dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800 hover:border-slate-400 dark:hover:border-slate-700 rounded-xl flex items-center justify-between transition cursor-pointer"
                        >
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 rounded-lg group-hover:scale-110 transition-transform">
                                    <FlaskConical class="h-5 w-5" />
                                </div>
                                <div class="text-left">
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Ir a Laboratorios</h4>
                                    <p class="text-xs text-slate-400">Ver y crear áreas.</p>
                                </div>
                            </div>
                            <ArrowRight class="h-4 w-4 text-slate-400 group-hover:translate-x-1 transition-transform" />
                        </Link>

                        <Link
                            href="/equipos"
                            class="group p-4 bg-slate-50 dark:bg-slate-950 border border-slate-200/60 dark:border-slate-800 hover:border-slate-400 dark:hover:border-slate-700 rounded-xl flex items-center justify-between transition cursor-pointer"
                        >
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-purple-50 dark:bg-purple-950/30 text-purple-600 dark:text-purple-400 rounded-lg group-hover:scale-110 transition-transform">
                                    <Microscope class="h-5 w-5" />
                                </div>
                                <div class="text-left">
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Ver Equipos</h4>
                                    <p class="text-xs text-slate-400">Revisar el inventario físico.</p>
                                </div>
                            </div>
                            <ArrowRight class="h-4 w-4 text-slate-400 group-hover:translate-x-1 transition-transform" />
                        </Link>
                    </div>
                </div>

                <div class="border-t border-slate-100 dark:border-slate-800 pt-4 mt-6 text-center text-xs text-slate-400 font-mono">
                    DAI - Evaluación Práctica
                </div>
            </div>
        </div>
    </div>
</template>
