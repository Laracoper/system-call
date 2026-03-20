<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <MainLayout>
        <Head title="Сообщество IT-специалистов" />
        <div class="max-w-7xl mx-auto px-6 pt-20 pb-32 text-center">
            <h1 class="text-5xl md:text-8xl font-black text-white leading-none mb-8 tracking-tighter">
                БОЛЬШЕ ЧЕМ ПРОСТО <br />
                <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-cyan-400 bg-clip-text text-transparent italic">СТРОЧКИ КОДА.</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-400 text-lg md:text-xl mb-12 leading-relaxed">
                Здесь ваш опыт превращается в наследие, а ошибки становятся уроками для тысяч коллег. 
                Вступайте в «Системный вызов».
            </p>
            <div class="flex flex-wrap justify-center gap-6">
                <Link :href="route('articles.index')" class="bg-indigo-600 text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-500 transition shadow-2xl shadow-indigo-600/30">
                    Читать ленту
                </Link>
                <Link v-if="!$page.props.auth.user" :href="route('register')" class="bg-slate-800 text-white border border-slate-700 px-10 py-5 rounded-2xl font-black uppercase tracking-widest hover:bg-slate-700 transition">
                    Присоединиться
                </Link>
            </div>
        </div>
    </MainLayout>
</template>
