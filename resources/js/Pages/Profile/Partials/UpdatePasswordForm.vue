<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-xl font-black text-white uppercase tracking-widest italic">Безопасность</h2>
            <p class="mt-1 text-sm text-slate-500 font-medium italic">Обновите код доступа к вашему узлу в системе.</p>
        </header>

        <form @submit.prevent="updatePassword" class="space-y-6">
            <div>
                <InputLabel for="current_password" value="Текущий пароль" class="text-slate-400 font-black uppercase text-[10px] mb-2 px-2" />
                <TextInput id="current_password" ref="currentPasswordInput" v-model="form.current_password" type="password" class="w-full bg-white/5 border-white/10 text-white rounded-xl focus:ring-indigo-500" />
                <InputError :message="form.errors.current_password" class="mt-2" />
            </div>

            <div>
                <InputLabel for="password" value="Новый пароль" class="text-slate-400 font-black uppercase text-[10px] mb-2 px-2" />
                <TextInput id="password" ref="passwordInput" v-model="form.password" type="password" class="w-full bg-white/5 border-white/10 text-white rounded-xl focus:ring-indigo-500" />
                <InputError :message="form.errors.password" class="mt-2" />
            </div>

            <div>
                <InputLabel for="password_confirmation" value="Подтверждение" class="text-slate-400 font-black uppercase text-[10px] mb-2 px-2" />
                <TextInput id="password_confirmation" v-model="form.password_confirmation" type="password" class="w-full bg-white/5 border-white/10 text-white rounded-xl focus:ring-indigo-500" />
                <InputError :message="form.errors.password_confirmation" class="mt-2" />
            </div>

            <div class="flex items-center gap-6 pt-4 border-t border-white/5">
                <PrimaryButton :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-500 shadow-xl shadow-indigo-600/20 px-8 py-3 rounded-xl font-black uppercase text-xs tracking-widest transition">
                    Сменить код доступа
                </PrimaryButton>
                <Transition leave-to-class="opacity-0" class="transition duration-1000">
                    <p v-if="form.recentlySuccessful" class="text-xs font-black uppercase tracking-widest text-emerald-500 italic">Шифр обновлен ✨</p>
                </Transition>
            </div>
        </form>
    </section>
</template>
