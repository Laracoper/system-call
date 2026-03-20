<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <!-- Используем твой фирменный темный фон -->
    <div class="min-h-screen bg-slate-900 text-slate-200 flex flex-col items-center justify-center p-6 relative overflow-hidden">
        
        <!-- Твои фирменные фоновые блюры -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-indigo-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-blue-600/20 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">
            <!-- Логотип -->
            <div class="flex justify-center mb-10">
                <Link :href="route('home')" class="text-3xl font-black tracking-tighter text-white uppercase italic">
                    СИСТЕМНЫЙ<span class="text-indigo-500">ВЫЗОВ</span>
                </Link>
            </div>

            <!-- Карточка с формой -->
            <div class="bg-white/5 backdrop-blur-2xl border border-white/10 p-8 rounded-[2.5rem] shadow-2xl">
                <slot />
            </div>

            <!-- Дополнительная ссылка (футер формы) -->
            <div class="mt-8 text-center">
                <Link :href="route('home')" class="text-xs font-black uppercase tracking-widest text-slate-500 hover:text-white transition">
                    ← На главную
                </Link>
            </div>
        </div>
    </div>
</template>
