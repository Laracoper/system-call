<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({ articles: Array, hubs: Array, filters: Object });
const search = ref(props.filters.search || '');

watch(search, debounce(value => {
    router.get(route('articles.index'), { search: value, hub: props.filters.hub }, { preserveState: true, replace: true });
}, 300));

const vote = (slug, type) => {
    router.post(route('articles.vote', slug), { type }, { preserveScroll: true });
};
</script>

<template>
    <MainLayout>
        <Head title="Лента статей" />
        <div class="max-w-4xl mx-auto px-4 py-12">
            <!-- Поиск -->
            <div class="mb-12 relative">
                <input v-model="search" type="text" placeholder="Поиск по вызовам..." 
                    class="w-full pl-14 pr-6 py-5 rounded-[2.5rem] border-white/5 bg-white/5 backdrop-blur-md text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 shadow-2xl" />
                <div class="absolute left-6 top-5 text-slate-500">
                    <svg xmlns="http://www.w3.org" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
            </div>

            <!-- Хабы -->
            <div class="mb-12 flex flex-wrap gap-3 justify-center">
                <Link :href="route('articles.index')" class="px-5 py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all" 
                      :class="!filters.hub ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'bg-slate-800 text-slate-500 hover:text-white'">Все</Link>
                <Link v-for="hub in hubs" :key="hub.id" :href="route('articles.index', { hub: hub.slug })" 
                      class="px-5 py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all" 
                      :class="filters.hub === hub.slug ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'bg-slate-800 text-slate-500 hover:text-white'">{{ hub.name }}</Link>
            </div>

            <!-- Список -->
            <div v-if="articles.length > 0" class="space-y-8">
                <div v-for="article in articles" :key="article.id" class="bg-white/5 border border-white/5 rounded-[2.5rem] overflow-hidden hover:border-indigo-500/50 transition-all duration-500 group backdrop-blur-sm">
                    <div v-if="article.cover_url" class="h-56 w-full overflow-hidden border-b border-white/5">
                        <img :src="article.cover_url" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    </div>
                    <div class="p-8 md:p-10">
                        <div class="flex gap-3 mb-4">
                            <span v-for="hub in article.hubs" :key="hub.id" class="text-[9px] font-black text-indigo-400 uppercase tracking-[0.2em]">#{{ hub.name }}</span>
                        </div>
                        <Link :href="route('articles.show', article.slug)">
                            <h3 class="text-2xl md:text-3xl font-black text-white mb-4 leading-tight group-hover:text-indigo-400 transition">{{ article.title }}</h3>
                        </Link>
                        <p class="text-slate-400 text-sm mb-8 line-clamp-2 leading-relaxed">{{ article.excerpt }}</p>
                        
                        <div class="flex items-center justify-between pt-6 border-t border-white/5">
                            <div class="flex items-center gap-4">
                                <img :src="article.author.avatar_url || '/default.png'" class="h-10 w-10 rounded-xl object-cover border border-white/10">
                                <div class="flex flex-col">
                                    <Link :href="route('profile.public', article.author.username)" class="text-sm font-bold text-white hover:text-indigo-400">@{{ article.author.username }}</Link>
                                    <span class="text-[10px] text-slate-500 uppercase font-bold">{{ new Date(article.created_at).toLocaleDateString() }}</span>
                                </div>
                            </div>
                            <div class="flex items-center bg-white/5 rounded-2xl p-1.5 border border-white/5">
                                <button @click.prevent="vote(article.slug, 1)" class="p-2 hover:text-indigo-400 transition text-slate-500 font-bold">▲</button>
                                <span class="px-3 font-black text-sm" :class="article.rating >= 0 ? 'text-indigo-400' : 'text-red-500'">{{ article.rating }}</span>
                                <button @click.prevent="vote(article.slug, -1)" class="p-2 hover:text-red-500 transition text-slate-500 font-bold">▼</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
