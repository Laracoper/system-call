<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    article: Object,
    hubs: Array,
});

const form = useForm({
    _method: 'patch', // Важно для передачи файлов (обложки)
    title: props.article.title,
    body: props.article.body,
    hubs: props.article.hubs.map(h => h.id), // Берем ID текущих хабов
    cover_image: null,
});

const submit = () => {
    form.post(route('articles.update', props.article.slug), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Правка вызова" />

    <MainLayout>
        <div class="py-12 px-4 max-w-4xl mx-auto">
            <div class="mb-10">
                <h1 class="text-3xl md:text-5xl font-black text-white uppercase tracking-tighter italic">
                    Коррекция <span class="text-indigo-500">Данных</span>
                </h1>
            </div>

            <form @submit.prevent="submit" class="space-y-8 bg-white/5 backdrop-blur-2xl p-6 md:p-12 rounded-[3rem] border border-white/10 shadow-2xl">
                
                <!-- Заголовок -->
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Заголовок</label>
                    <input v-model="form.title" type="text" class="w-full bg-white/5 border-white/10 rounded-2xl text-white font-black text-xl p-5 focus:ring-indigo-500" />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>

                <!-- Хабы -->
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Потоки (Хабы)</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <label v-for="hub in hubs" :key="hub.id" class="cursor-pointer">
                            <input type="checkbox" :value="hub.id" v-model="form.hubs" class="hidden peer">
                            <div class="p-3 text-center rounded-xl border border-white/5 bg-white/5 text-[10px] font-black uppercase text-slate-500 peer-checked:bg-indigo-600 peer-checked:text-white">
                                {{ hub.name }}
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Обложка -->
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Обновить обложку</label>
                    <input type="file" @input="form.cover_image = $event.target.files[0]" class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-600 file:text-white" />
                </div>

                <!-- Текст -->
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Контент</label>
                    <textarea v-model="form.body" rows="15" class="w-full bg-white/5 border-white/10 rounded-[2rem] text-slate-300 p-6 focus:ring-indigo-500"></textarea>
                    <InputError class="mt-2" :message="form.errors.body" />
                </div>

                <button type="submit" :disabled="form.processing" class="w-full bg-indigo-600 text-white py-5 rounded-[2rem] font-black uppercase tracking-widest hover:bg-indigo-500 shadow-2xl">
                    Применить изменения
                </button>
            </form>
        </div>
    </MainLayout>
</template>
