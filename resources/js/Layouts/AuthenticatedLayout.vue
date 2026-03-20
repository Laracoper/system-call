<script setup>
import { ref, watch, onMounted } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage, router } from '@inertiajs/vue3'; // Добавили router

const showingNavigationDropdown = ref(false);
const showFlash = ref(false);
const page = usePage();

// Функция сброса уведомлений (гасит цифру 1)
const markRead = () => {
    if (page.props.auth.unread_count > 0) {
        router.post(route('notifications.markAllRead'), {}, {
            preserveScroll: true,
        });
    }
};

const startTimer = () => {
    showFlash.value = true;
    setTimeout(() => showFlash.value = false, 4000);
};

watch(() => page.props.flash.message, (message) => { if (message) startTimer(); });
onMounted(() => { if (page.props.flash.message) startTimer(); });
</script>

<template>
    <div
        class="min-h-screen bg-slate-900 text-slate-200 relative overflow-x-hidden w-full font-sans selection:bg-indigo-500 selection:text-white">

        <!-- ФОНОВЫЕ ЭФФЕКТЫ -->
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px]"></div>
        </div>

        <!-- ВСПЛЫВАЮЩЕЕ УВЕДОМЛЕНИЕ -->
        <Transition enter-active-class="transform ease-out duration-300 transition"
            enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
            leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
            leave-to-class="opacity-0">
            <div v-if="showFlash && $page.props.flash.message"
                class="fixed top-24 right-4 left-4 sm:left-auto sm:right-8 z-50 bg-indigo-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 border border-indigo-400 font-bold text-sm">
                <span class="text-xl">✨</span> {{ $page.props.flash.message }}
            </div>
        </Transition>

        <!-- НАВИГАЦИЯ -->
        <nav class="relative z-50 border-b border-white/5 bg-slate-900/60 backdrop-blur-xl sticky top-0 w-full">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 justify-between items-center">

                    <div class="flex items-center">
                        <div class="flex shrink-0 items-center">
                            <Link :href="route('home')"
                                class="font-black text-xl text-white uppercase italic tracking-tighter">
                                СИСТЕМНЫЙ<span class="text-indigo-500">ВЫЗОВ</span>
                            </Link>
                        </div>
                        <div class="hidden sm:-my-px sm:ms-10 sm:flex sm:space-x-8">
                            <Link :href="route('articles.index')"
                                class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-indigo-400 transition"
                                :class="route().current('articles.index') ? 'text-indigo-400' : 'text-slate-400'">Лента
                            </Link>
                            <Link :href="route('articles.create')"
                                class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-indigo-400 transition"
                                :class="route().current('articles.create') ? 'text-indigo-400' : 'text-slate-400'">
                                Написать</Link>
                            <Link :href="route('dashboard')"
                                class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-indigo-400 transition"
                                :class="route().current('dashboard') ? 'text-indigo-400' : 'text-slate-400'">Панель
                            </Link>
                        </div>
                    </div>

                    <div class="hidden sm:ms-6 sm:flex sm:items-center gap-6">

                        <!-- Колокольчик с авто-сбросом при клике -->
                        <div class="relative">
                            <Dropdown align="right" width="64">
                                <template #trigger>
                                    <button @click="markRead"
                                        class="p-2 text-slate-500 hover:text-indigo-400 transition relative focus:outline-none">
                                        <span class="text-xl">🔔</span>
                                        <span v-if="$page.props.auth.unread_count > 0"
                                            class="absolute top-1 right-1 bg-red-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-full border-2 border-slate-900">
                                            {{ $page.props.auth.unread_count }}
                                        </span>
                                    </button>
                                </template>
                                <template #content>
                                    <div
                                        class="bg-slate-800 border border-white/10 rounded-xl overflow-hidden shadow-2xl">
                                        <div
                                            class="px-4 py-3 border-b border-white/5 text-[10px] font-black uppercase text-slate-500 tracking-widest">
                                            Уведомления</div>
                                        <div v-if="$page.props.auth.notifications?.length > 0"
                                            class="max-h-64 overflow-y-auto">
                                            <div v-for="n in $page.props.auth.notifications" :key="n.id"
                                                class="px-4 py-4 hover:bg-white/5 text-xs border-b border-white/5 last:border-0 text-slate-300">
                                                <span class="font-bold text-indigo-400">@{{ n.data.author_name }}</span>
                                                {{ n.data.message }}
                                            </div>
                                        </div>
                                        <div v-else class="p-8 text-center text-slate-500 text-xs italic">Нет новых
                                            сигналов</div>
                                    </div>
                                </template>
                            </Dropdown>
                        </div>

                        <!-- Профиль -->
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button type="button"
                                    class="inline-flex items-center gap-3 rounded-2xl border border-white/5 bg-white/5 px-3 py-1.5 text-sm font-bold text-white transition hover:bg-white/10">
                                    <div
                                        class="h-8 w-8 rounded-xl overflow-hidden border border-white/10 shadow-sm shrink-0">
                                        <img v-if="$page.props.auth.user.avatar_url"
                                            :src="$page.props.auth.user.avatar_url" class="h-full w-full object-cover">
                                        <div v-else
                                            class="h-full w-full flex items-center justify-center text-[10px] font-black uppercase text-indigo-400 bg-slate-800">
                                            {{ $page.props.auth.user.username.substring(0, 2) }}
                                        </div>
                                    </div>
                                    <span
                                        class="hidden md:inline font-black text-xs uppercase tracking-widest text-slate-300">@{{
                                        $page.props.auth.user.username }}</span>
                                </button>
                            </template>
                            <template #content>
                                <div
                                    class="bg-slate-800 border border-white/10 rounded-xl overflow-hidden shadow-2xl p-1">
                                    <DropdownLink :href="route('profile.public', $page.props.auth.user.username)"
                                        class="rounded-lg text-slate-300 hover:bg-white/5">Моя страница</DropdownLink>
                                    <DropdownLink :href="route('profile.edit')"
                                        class="rounded-lg text-slate-300 hover:bg-white/5">Настройки</DropdownLink>
                                    <div class="h-px bg-white/5 my-1"></div>
                                    <DropdownLink :href="route('logout')" method="post" as="button"
                                        class="rounded-lg text-red-400 hover:bg-red-500/10 w-full text-left">Выйти
                                    </DropdownLink>
                                </div>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Гамбургер -->
                    <div class="flex items-center sm:hidden">
                        <button @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center rounded-xl p-2 text-slate-400 transition hover:bg-white/5">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                                <path
                                    :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Мобильное меню -->
            <Transition enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 -translate-y-4" enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in" leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-4">
                <div v-if="showingNavigationDropdown" class="sm:hidden bg-slate-900 border-t border-white/5 shadow-2xl">
                    <div class="space-y-1 pb-4 pt-4 px-4">
                        <Link @click="markRead" :href="route('articles.index')"
                            class="block w-full text-center py-4 rounded-2xl font-black uppercase text-xs tracking-[0.2em] bg-white/5">
                            Лента</Link>
                        <Link :href="route('articles.create')"
                            class="block w-full text-center py-4 rounded-2xl font-black uppercase text-xs tracking-[0.2em]">
                            Написать
                        </Link>
                        <Link :href="route('dashboard')"
                            class="block w-full text-center py-4 rounded-2xl font-black uppercase text-xs tracking-[0.2em]">
                            Панель
                        </Link>
                    </div>
                </div>
            </Transition>
        </nav>

        <!-- Контент -->
        <main class="relative z-10 flex-grow">
            <slot />
        </main>

        <header class="relative z-10 border-b border-white/5" v-if="$slots.header">
            <div class="mx-auto max-w-7xl px-6 py-10 sm:px-8">
                <slot name="header" />
            </div>
        </header>

        <footer class="relative z-10 bg-slate-950 border-t border-white/5 pt-20 pb-10 mt-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16">

                    <!-- Блок Брендинга -->
                    <div class="md:col-span-4 space-y-6">
                        <Link :href="route('home')"
                            class="text-2xl md:text-3xl font-black tracking-tighter text-white uppercase italic">
                            СИСТЕМНЫЙ<span class="text-indigo-500">ВЫЗОВ</span>
                        </Link>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-sm">
                            Первое независимое сообщество инженеров, где код — это искусство, а карма — мерило таланта.
                            Делимся
                            опытом, совершаем вызовы и строим будущее вместе.
                        </p>
                        <div class="flex gap-4">
                            <!-- Иконки соцсетей (просто кружки для стиля) -->
                            <a href="#"
                                class="h-10 w-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-indigo-600 transition group">
                                <span
                                    class="text-slate-400 group-hover:text-white text-xs font-bold uppercase">TG</span>
                            </a>
                            <a href="#"
                                class="h-10 w-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-indigo-600 transition group">
                                <span
                                    class="text-slate-400 group-hover:text-white text-xs font-bold uppercase">GH</span>
                            </a>
                        </div>
                    </div>

                    <!-- Блок Навигации -->
                    <div class="md:col-span-2 space-y-4">
                        <h4 class="text-white font-black uppercase text-[10px] tracking-[0.3em] mb-6">Контент</h4>
                        <ul class="space-y-3">
                            <li>
                                <Link :href="route('articles.index')"
                                    class="text-slate-500 hover:text-indigo-400 text-sm font-bold transition">Лента
                                    статей
                                </Link>
                            </li>
                            <li>
                                <Link :href="route('home')"
                                    class="text-slate-500 hover:text-indigo-400 text-sm font-bold transition">Хабы
                                </Link>
                            </li>
                            <li>
                                <Link :href="route('home')"
                                    class="text-slate-500 hover:text-indigo-400 text-sm font-bold transition">Авторы
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Блок Сообщества -->
                    <div class="md:col-span-3 space-y-4">
                        <h4 class="text-white font-black uppercase text-[10px] tracking-[0.3em] mb-6">Сообщество</h4>
                        <ul class="space-y-3">
                            <li>
                                <Link :href="route('register')"
                                    class="text-slate-500 hover:text-indigo-400 text-sm font-bold transition">
                                    Присоединиться
                                </Link>
                            </li>
                            <li><a href="#"
                                    class="text-slate-500 hover:text-indigo-400 text-sm font-bold transition">Правила
                                    системы</a></li>
                            <li><a href="#"
                                    class="text-slate-500 hover:text-indigo-400 text-sm font-bold transition">Помощь
                                    проекту</a></li>
                        </ul>
                    </div>

                    <!-- Блок Технологий -->
                    <div class="md:col-span-3 space-y-4">
                        <h4 class="text-white font-black uppercase text-[10px] tracking-[0.3em] mb-6">Стек узла</h4>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">Laravel
                                11</span>
                            <span
                                class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">Vue
                                3</span>
                            <span
                                class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">Inertia.js</span>
                            <span
                                class="px-3 py-1 bg-white/5 border border-white/10 rounded-lg text-[9px] font-black text-slate-500 uppercase">Tailwind
                                4</span>
                        </div>
                        <p class="text-[10px] text-slate-600 font-bold leading-tight mt-4 uppercase italic">
                            Развернуто в среде <span class="text-indigo-500">WSL2 / Docker Sail</span>
                        </p>
                    </div>
                </div>

                <!-- Нижняя плашка -->
                <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-4">
                        <div class="h-2 w-2 bg-indigo-500 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-black text-slate-600 uppercase tracking-[0.4em]">Система
                            стабильна:
                            v1.0.4</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-700 uppercase tracking-widest">
                        © {{ new Date().getFullYear() }} SYSTEM_CALL_MEDIA_GROUP. No Rights Reserved. Just Code.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>
