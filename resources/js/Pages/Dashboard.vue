<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    articles: Array,
    stats: Object,
});

const deleteArticle = (slug) => {
    if (confirm('Удалить этот вызов из системы? Это действие необратимо.')) {
        router.delete(route('articles.destroy', slug), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Панель управления" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-black text-3xl text-white leading-tight uppercase tracking-tighter italic">
                Мой <span class="text-indigo-500">Пульт</span> управления
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <!-- СЕКЦИЯ СТАТИСТИКИ (Карточки-стекло) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Кол-во статей -->
                    <div class="bg-white/5 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/10 shadow-2xl relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 text-indigo-500/10 text-8-xl font-black italic group-hover:scale-110 transition duration-700 select-none">#</div>
                        <div class="text-slate-500 text-[10px] uppercase font-black tracking-[0.2em] mb-2">Статей в системе</div>
                        <div class="text-5xl font-black text-white italic">{{ stats.count }}</div>
                    </div>

                    <!-- Карма -->
                    <div class="bg-white/5 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/10 shadow-2xl relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 text-emerald-500/10 text-8-xl font-black italic group-hover:scale-110 transition duration-700 select-none">+</div>
                        <div class="text-slate-500 text-[10px] uppercase font-black tracking-[0.2em] mb-2">Общая карма</div>
                        <div class="text-5xl font-black text-emerald-400 italic">{{ stats.karma >= 0 ? '+' : '' }}{{ stats.karma }}</div>
                    </div>

                    <!-- Кнопка действия -->
                    <Link :href="route('articles.create')"
                        class="bg-indigo-600 p-8 rounded-[2.5rem] shadow-2xl shadow-indigo-600/20 flex flex-col items-center justify-center text-white group hover:bg-indigo-500 transition duration-300 border border-indigo-400/30">
                        <span class="text-4xl mb-2 group-hover:scale-125 transition">✍️</span>
                        <span class="font-black uppercase tracking-widest text-xs">Создать новый вызов</span>
                    </Link>
                </div>

                <!-- СПИСОК ПУБЛИКАЦИЙ -->
                <div class="bg-white/5 backdrop-blur-xl overflow-hidden shadow-2xl rounded-[3rem] border border-white/10">
                    <div class="p-8 md:p-12">
                        <div class="flex justify-between items-center mb-10">
                            <h3 class="text-xl font-black text-white uppercase tracking-widest italic">Ваши публикации</h3>
                            <div class="h-px flex-grow mx-8 bg-white/5 hidden md:block"></div>
                        </div>

                        <div v-if="articles.length > 0" class="space-y-4">
                            <div v-for="article in articles" :key="article.id"
                                class="p-6 rounded-[2rem] bg-white/[0.02] border border-white/5 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 hover:bg-white/[0.05] hover:border-indigo-500/30 transition-all duration-300 group">
                                
                                <div class="flex-grow">
                                    <Link :href="route('articles.show', article.slug)"
                                        class="text-xl font-black text-slate-200 group-hover:text-indigo-400 transition leading-tight block mb-2">
                                        {{ article.title }}
                                    </Link>
                                    <div class="flex items-center gap-4 text-[10px] uppercase font-bold text-slate-500 tracking-widest">
                                        <span>{{ new Date(article.created_at).toLocaleDateString() }}</span>
                                        <span class="h-1 w-1 bg-slate-700 rounded-full"></span>
                                        <span class="text-emerald-500">Публичный доступ</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-6 w-full md:w-auto justify-between md:justify-end border-t md:border-none border-white/5 pt-4 md:pt-0">
                                    <Link :href="route('articles.edit', article.slug)"
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-white transition px-4 py-2 bg-white/5 rounded-xl border border-white/5">
                                        Правка
                                    </Link>

                                    <button @click="deleteArticle(article.slug)"
                                        class="text-[10px] font-black uppercase tracking-widest text-red-500/70 hover:text-red-400 transition px-4 py-2 bg-red-500/5 rounded-xl border border-red-500/10">
                                        Удалить
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Пустое состояние -->
                        <div v-else class="text-center py-20">
                            <div class="text-5xl mb-6 opacity-20">📡</div>
                            <p class="text-slate-500 font-bold italic tracking-wide">Эфир пуст. Самое время написать что-то легендарное.</p>
                            <Link :href="route('articles.create')" class="inline-block mt-8 text-indigo-400 font-black uppercase text-xs tracking-[0.3em] hover:text-white transition">
                                Начать трансляцию →
                            </Link>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
