<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';

defineProps({
    hubs: Array,
});

const form = useForm({
    title: '',
    body: '',
    hubs: [], 
    cover_image: null,
});

const submit = () => {
    // Используем forceFormData для корректной передачи файла
    form.post(route('articles.store'), {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Создать новый вызов" />

    <MainLayout>
        <div class="py-12 px-4">
            <div class="max-w-4xl mx-auto">
                
                <div class="mb-10">
                    <h1 class="text-3xl md:text-5xl font-black text-white leading-tight uppercase tracking-tighter italic">
                        Инициация <span class="text-indigo-500">Контента</span>
                    </h1>
                    <p class="text-slate-500 font-bold mt-2 uppercase text-[10px] tracking-[0.3em]">Развертывание новой трансляции в сеть</p>
                </div>

                <form @submit.prevent="submit" class="space-y-8 bg-white/5 backdrop-blur-2xl p-6 md:p-12 rounded-[3rem] border border-white/10 shadow-2xl">
                    
                    <!-- Обложка -->
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Визуальный идентификатор</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-white/10 rounded-[2rem] cursor-pointer bg-white/[0.02] hover:bg-white/[0.05] transition-all">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <span class="text-3xl mb-2">🖼️</span>
                                    <p class="text-xs text-slate-400 font-bold uppercase tracking-tighter">Загрузить изображение</p>
                                </div>
                                <input type="file" @input="form.cover_image = $event.target.files[0]" class="hidden" accept="image/*" />
                            </label>
                        </div>
                        <InputError class="mt-2" :message="form.errors.cover_image" />
                    </div>

                    <!-- Заголовок -->
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Заголовок</label>
                        <input v-model="form.title" type="text" placeholder="Название..." 
                            class="w-full bg-white/5 border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 text-white font-black text-xl p-5" />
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
                        <InputError class="mt-2" :message="form.errors.hubs" />
                    </div>

                    <!-- Контент -->
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-500 tracking-widest mb-4 px-2">Текст</label>
                        <textarea v-model="form.body" rows="12" class="w-full bg-white/5 border-white/10 rounded-[2rem] focus:ring-2 focus:ring-indigo-500 text-slate-300 p-6"></textarea>
                        <InputError class="mt-2" :message="form.errors.body" />
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="w-full bg-indigo-600 text-white py-5 rounded-[2rem] font-black uppercase tracking-widest hover:bg-indigo-500 shadow-2xl shadow-indigo-600/30">
                        Запустить трансляцию
                    </button>
                </form>
            </div>
        </div>
    </MainLayout>
</template>
