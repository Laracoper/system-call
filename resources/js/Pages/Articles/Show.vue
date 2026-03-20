<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ 
    article: Object, 
    auth: Object 
});

const commentForm = useForm({ 
    body: '' 
});

const submitComment = () => {
    commentForm.post(route('comments.store', props.article.slug), {
        onSuccess: () => commentForm.reset('body'),
        preserveScroll: true,
    });
};
</script>

<template>
    <MainLayout>
        <Head :title="article.title">
            <meta name="description" :content="article.excerpt" />
        </Head>

        <div class="py-12 px-4 max-w-4xl mx-auto w-full relative z-10">
            <!-- КАРТОЧКА СТАТЬИ -->
            <article class="bg-white/5 backdrop-blur-2xl rounded-[3rem] border border-white/10 overflow-hidden mb-12 shadow-2xl">
                
                <div v-if="article.cover_url" class="h-64 md:h-96 w-full overflow-hidden border-b border-white/10 bg-slate-800">
                    <img :src="article.cover_url" class="w-full h-full object-cover">
                </div>
                
                <div class="p-8 md:p-14">
                    <div class="flex flex-wrap gap-3 mb-8">
                        <Link v-for="hub in article.hubs" :key="hub.id" :href="route('articles.index', { hub: hub.slug })" 
                            class="bg-indigo-600/10 text-indigo-400 text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest border border-indigo-500/20">
                            #{{ hub.name }}
                        </Link>
                    </div>

                    <h1 class="text-3xl md:text-6xl font-black text-white mb-10 leading-tight tracking-tighter italic">
                        {{ article.title }}
                    </h1>
                    
                    <div class="flex items-center gap-5 mb-12 pb-12 border-b border-white/5">
                        <div class="h-14 w-14 rounded-2xl overflow-hidden shadow-xl shrink-0 border-2 border-white/10 bg-slate-800">
                            <img v-if="article.author.avatar_url" :src="article.author.avatar_url" class="h-full w-full object-cover">
                            <div v-else class="h-full w-full flex items-center justify-center text-indigo-500 font-black text-xl uppercase">
                                {{ article.author.username.substring(0,2) }}
                            </div>
                        </div>
                        <div>
                            <Link :href="route('profile.public', article.author.username)" class="font-black text-indigo-500 hover:text-white transition">@{{ article.author.username }}</Link>
                            <span class="block text-[10px] text-slate-500 font-black uppercase tracking-widest mt-1">{{ new Date(article.created_at).toLocaleDateString() }}</span>
                        </div>
                    </div>
                    
                    <div class="text-slate-300 leading-relaxed whitespace-pre-line text-lg md:text-xl">
                        {{ article.body }}
                    </div>
                </div>
            </article>

            <!-- КОММЕНТАРИИ -->
            <section class="max-w-3xl mx-auto pb-20">
                <h3 class="text-2xl font-black text-white mb-10 uppercase italic">
                    Дискуссия <span class="text-indigo-500">({{ article.comments?.length || 0 }})</span>
                </h3>
                
                <div v-if="auth.user" class="mb-16 bg-white/5 border border-white/10 p-8 rounded-[2.5rem]">
                    <form @submit.prevent="submitComment">
                        <textarea v-model="commentForm.body" 
                            class="w-full bg-transparent border-none focus:ring-0 text-white placeholder-slate-700 text-lg mb-4" 
                            rows="3" placeholder="Ваш ответ..." required></textarea>
                        <div class="flex justify-end pt-6 border-t border-white/5">
                            <button :disabled="commentForm.processing" class="bg-indigo-600 text-white px-10 py-3 rounded-2xl font-black uppercase tracking-widest text-xs">
                                Отправить
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <div v-for="comment in article.comments" :key="comment.id" class="bg-white/[0.03] border border-white/5 p-8 rounded-[2.5rem]">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="h-10 w-10 shrink-0 overflow-hidden rounded-xl bg-slate-800 border border-white/5">
                                <img v-if="comment.author.avatar_url" :src="comment.author.avatar_url" class="h-full w-full object-cover">
                                <div v-else class="h-full w-full flex items-center justify-center text-[10px] font-black text-slate-500 uppercase">{{ comment.author.username.substring(0,2) }}</div>
                            </div>
                            <div class="flex flex-col">
                                <Link :href="route('profile.public', comment.author.username)" class="text-sm font-bold text-indigo-400">@{{ comment.author.username }}</Link>
                                <span class="text-[10px] text-slate-600 font-black uppercase tracking-widest">{{ new Date(comment.created_at).toLocaleDateString() }}</span>
                            </div>
                        </div>
                        <p class="text-slate-300 text-base">{{ comment.body }}</p>
                    </div>
                </div>
            </section>
        </div>
    </MainLayout>
</template>
