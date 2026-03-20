<script setup>
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <footer class="relative z-10 bg-slate-950 border-t border-white/5 pt-24 pb-12 mt-auto w-full">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Основная сетка -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-16 mb-20">
                
                <!-- Блок Брендинга (4 колонки) -->
                <div class="md:col-span-5 space-y-8">
                    <Link :href="route('home')" class="text-2xl md:text-4xl font-black tracking-tighter text-white uppercase italic block">
                        СИСТЕМНЫЙ<span class="text-indigo-500">ВЫЗОВ</span>
                    </Link>
                    <p class="text-slate-500 text-base leading-relaxed max-w-md">
                        Независимая площадка для обмена опытом в IT. Мы верим, что качественный контент и конструктивная дискуссия двигают индустрию вперед. Стань частью системы.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="h-12 w-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-indigo-600 transition-all group shadow-xl">
                            <span class="text-slate-400 group-hover:text-white text-xs font-black uppercase">TG</span>
                        </a>
                        <a href="#" class="h-12 w-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-indigo-600 transition-all group shadow-xl">
                            <span class="text-slate-400 group-hover:text-white text-xs font-black uppercase">GH</span>
                        </a>
                        <a href="#" class="h-12 w-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-indigo-600 transition-all group shadow-xl">
                            <span class="text-slate-400 group-hover:text-white text-xs font-black uppercase">YT</span>
                        </a>
                    </div>
                </div>

                <!-- Навигация (2 колонки) -->
                <div class="md:col-span-2 space-y-6">
                    <h4 class="text-white font-black uppercase text-[10px] tracking-[0.4em] opacity-40">Навигация</h4>
                    <ul class="space-y-4">
                        <li><Link :href="route('articles.index')" class="text-slate-400 hover:text-indigo-400 text-sm font-bold transition">Лента статей</Link></li>
                        <li><Link :href="route('home')" class="text-slate-400 hover:text-indigo-400 text-sm font-bold transition">Популярные хабы</Link></li>
                        <li><Link :href="route('home')" class="text-slate-400 hover:text-indigo-400 text-sm font-bold transition">Рейтинг авторов</Link></li>
                    </ul>
                </div>

                <!-- Сообщество (2 колонки) -->
                <div class="md:col-span-2 space-y-6">
                    <h4 class="text-white font-black uppercase text-[10px] tracking-[0.4em] opacity-40">Поддержка</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-slate-400 hover:text-indigo-400 text-sm font-bold transition">Правила</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-indigo-400 text-sm font-bold transition">Помощь</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-indigo-400 text-sm font-bold transition">API</a></li>
                    </ul>
                </div>

                <!-- Стек (3 колонки) -->
                <div class="md:col-span-3 space-y-6">
                    <h4 class="text-white font-black uppercase text-[10px] tracking-[0.4em] opacity-40">Технологии</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">Laravel 11.x</span>
                        <span class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">Inertia / Vue 3</span>
                        <span class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">WSL2 & Docker</span>
                    </div>
                    <div class="pt-4">
                        <div class="flex items-center gap-3">
                            <div class="h-2 w-2 bg-emerald-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(16,185,129,0.6)]"></div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Все системы в норме</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Нижняя полоса -->
            <div class="pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-8">
                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.5em] text-center md:text-left leading-relaxed">
                    © {{ new Date().getFullYear() }} <span class="text-slate-400">SYSTEM_CALL_MEDIA_GROUP</span>. <br class="md:hidden" /> 
                    Built for the next generation of engineers.
                </p>
                <div class="flex gap-10">
                    <a href="#" class="text-slate-600 hover:text-white transition text-[10px] font-black uppercase tracking-widest">Privacy</a>
                    <a href="#" class="text-slate-600 hover:text-white transition text-[10px] font-black uppercase tracking-widest">Terms</a>
                    <a href="#" class="text-slate-600 hover:text-white transition text-[10px] font-black uppercase tracking-widest">GitHub</a>
                </div>
            </div>
        </div>
    </footer>
</template>
