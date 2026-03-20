<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth.user;
const form = useForm({
    _method: 'patch',
    name: user.name,
    email: user.email,
    username: user.username,
    bio: user.bio || '',
    avatar: null,
});
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-xl font-black text-white uppercase tracking-widest italic">Личные данные</h2>
            <p class="mt-1 text-sm text-slate-500 font-medium">Обновите свой идентификатор и визуальный образ в сети.</p>
        </header>

        <form @submit.prevent="form.post(route('profile.update'), { forceFormData: true })" class="space-y-8">
            <!-- АВАТАР (Стекло) -->
            <div class="flex flex-col sm:flex-row items-center gap-8 p-8 bg-white/[0.02] rounded-[2.5rem] border border-white/5">
                <div class="relative group">
                    <div class="h-24 w-24 rounded-2xl overflow-hidden border-4 border-indigo-500/20 shadow-2xl shadow-indigo-500/10">
                        <img v-if="user.avatar_url" :src="user.avatar_url" class="h-full w-full object-cover">
                        <div v-else class="h-full w-full flex items-center justify-center bg-slate-800 text-indigo-400 font-black text-3xl uppercase">
                            {{ user.username.substring(0,2) }}
                        </div>
                    </div>
                </div>
                
                <div class="flex-1 w-full">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-3">Загрузить новый образ</label>
                    <input type="file" @input="form.avatar = $event.target.files[0]" 
                        class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 transition cursor-pointer">
                    <InputError class="mt-2" :message="form.errors.avatar" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Имя -->
                <div>
                    <InputLabel for="name" value="Имя в системе" class="text-slate-400 font-black uppercase text-[10px] mb-2 px-2" />
                    <TextInput id="name" v-model="form.name" type="text" class="w-full bg-white/5 border-white/10 text-white rounded-xl focus:ring-indigo-500" required />
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <!-- Никнейм -->
                <div>
                    <InputLabel for="username" value="Уникальный ID (Username)" class="text-slate-400 font-black uppercase text-[10px] mb-2 px-2" />
                    <TextInput id="username" v-model="form.username" type="text" class="w-full bg-white/5 border-white/10 text-indigo-400 font-mono rounded-xl focus:ring-indigo-500" required />
                    <InputError class="mt-2" :message="form.errors.username" />
                </div>
            </div>

            <!-- Био -->
            <div>
                <InputLabel for="bio" value="О себе (Manifesto)" class="text-slate-400 font-black uppercase text-[10px] mb-2 px-2" />
                <textarea v-model="form.bio" rows="4" class="w-full bg-white/5 border-white/10 text-slate-300 rounded-2xl focus:ring-indigo-500 placeholder-slate-600" placeholder="Кто вы в этом цифровом мире?"></textarea>
                <InputError class="mt-2" :message="form.errors.bio" />
            </div>

            <div class="flex items-center gap-6 pt-4 border-t border-white/5">
                <PrimaryButton :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-500 shadow-xl shadow-indigo-600/20 px-8 py-3 rounded-xl font-black uppercase text-xs tracking-widest transition">
                    Сохранить изменения
                </PrimaryButton>
                <Transition leave-to-class="opacity-0" class="transition duration-1000">
                    <p v-if="form.recentlySuccessful" class="text-xs font-black uppercase tracking-widest text-emerald-500 italic">Данные обновлены ✨</p>
                </Transition>
            </div>
        </form>
    </section>
</template>
