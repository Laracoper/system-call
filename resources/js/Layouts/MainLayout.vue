<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Footer from '@/Components/Footer.vue';

const page = usePage();
const auth = computed(() => page.props.auth);
const flash = computed(() => page.props.flash);

// Состояние мобильного меню
const isMobileMenuOpen = ref(false);
const toggleMenu = () => isMobileMenuOpen.value = !isMobileMenuOpen.value;
</script>

<template>
    <div class="min-h-screen bg-slate-900 text-slate-200 flex flex-col relative overflow-x-hidden font-sans">
        
        <!-- Шапка -->
        <nav class="relative z-[100] border-b border-white/5 bg-slate-900/80 backdrop-blur-xl sticky top-0">
            <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                
                <!-- Лого -->
                <Link :href="route('home')" class="text-xl font-black tracking-tighter text-white uppercase italic">
                    СИСТЕМНЫЙ<span class="text-indigo-500">ВЫЗОВ</span>
                </Link>

                <!-- Десктопное меню (скрывается на мобилках) -->
                <div class="hidden md:flex items-center gap-8">
                    <Link :href="route('articles.index')" class="text-xs font-black uppercase tracking-widest hover:text-indigo-400 transition">Лента</Link>
                    
                    <template v-if="auth.user">
                        <Link :href="route('dashboard')" class="flex items-center gap-3 bg-slate-800 border border-slate-700 px-4 py-2 rounded-xl text-[10px] font-black uppercase hover:bg-slate-700 transition">
                            <span>Панель</span>
                            <img v-if="auth.user.avatar_url" :src="auth.user.avatar_url" class="h-6 w-6 rounded-lg object-cover">
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="text-xs font-black uppercase hover:text-white transition">Войти</Link>
                        <Link :href="route('register')" class="bg-indigo-600 px-5 py-2 rounded-xl text-xs font-black uppercase hover:bg-indigo-500 transition shadow-lg">Регистрация</Link>
                    </template>
                </div>

                <!-- Кнопка Гамбургера (видна только на мобилках) -->
                <button @click="toggleMenu" class="md:hidden p-2 text-white outline-none">
                    <svg v-if="!isMobileMenuOpen" xmlns="http://www.w3.org" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Мобильное выпадающее меню -->
            <transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 -translate-y-4"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-4"
            >
                <div v-if="isMobileMenuOpen" class="md:hidden absolute top-20 left-0 w-full bg-slate-900 border-b border-white/10 p-6 space-y-6 shadow-2xl">
                    <Link @click="isMobileMenuOpen = false" :href="route('articles.index')" class="block text-center text-lg font-black uppercase tracking-widest text-white">Лента</Link>
                    
                    <div class="h-px bg-white/5 w-full"></div>

                    <div v-if="auth.user" class="space-y-4">
                        <Link @click="isMobileMenuOpen = false" :href="route('dashboard')" class="block text-center bg-slate-800 py-4 rounded-2xl font-black uppercase text-sm">Личный кабинет</Link>
                    </div>
                    <div v-else class="flex flex-col gap-4">
                        <Link @click="isMobileMenuOpen = false" :href="route('login')" class="text-center font-black uppercase text-sm">Войти</Link>
                        <Link @click="isMobileMenuOpen = false" :href="route('register')" class="bg-indigo-600 py-4 rounded-2xl text-center font-black uppercase text-sm">Регистрация</Link>
                    </div>
                </div>
            </transition>
        </nav>

        <!-- Контент -->
        <main class="relative z-10 flex-grow">
            <slot />
        </main>
        
        <!-- Футер как был... -->
         <Footer/>
    </div>
</template>
