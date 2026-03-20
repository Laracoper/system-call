<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    user: Object,
    articles: Array,
});
</script>

<template>
    <MainLayout>
        <Head :title="`Профиль @${user.username}`" />
        <div class="py-12 px-4 max-w-4xl mx-auto relative z-10">
            <div class="bg-white/5 backdrop-blur-2xl border border-white/10 rounded-[3rem] overflow-hidden mb-12 shadow-2xl">
                <div class="h-40 bg-gradient-to-r from-indigo-900/50 via-slate-800 to-purple-900/50 border-b border-white/5"></div>
                <div class="px-8 pb-10">
                    <div class="relative flex justify-between items-end -mt-16 mb-8">
                        <div class="h-32 w-32 bg-slate-900 rounded-[2rem] shadow-2xl flex items-center justify-center border-4 border-slate-900 overflow-hidden shrink-0">
                            <img v-if="user.avatar_url" :src="user.avatar_url" class="h-full w-full object-cover">
                            <div v-else class="h-full w-full flex items-center justify-center text-4xl font-black text-indigo-500 bg-white/5 uppercase">
                                {{ user.username.substring(0, 2) }}
                            </div>
                        </div>
                        <div class="bg-indigo-600/20 px-6 py-3 rounded-2xl border border-indigo-500/30">
                            <span class="block text-[10px] uppercase font-black text-indigo-400 tracking-widest mb-1 text-center">Карма</span>
                            <span class="text-3xl font-black text-white italic leading-none">{{ user.karma }}</span>
                        </div>
                    </div>
                    <div class="mb-8">
                        <h1 class="text-3xl font-black text-white tracking-tighter">{{ user.name }}</h1>
                        <p class="text-indigo-500 font-mono text-sm uppercase font-bold">@{{ user.username }}</p>
                    </div>
                    <div class="bg-white/[0.02] p-8 rounded-[2rem] border border-white/5 text-slate-400 text-base leading-relaxed italic">
                        {{ user.bio || 'Этот участник системы пока не оставил свой манифест.' }}
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
