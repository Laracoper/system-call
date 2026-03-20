<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    setTimeout(() => passwordInput.value.focus(), 250);
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.reset();
};
</script>

<template>
    <section>
        <header class="mb-8">
            <h2 class="text-xl font-black text-white uppercase tracking-widest italic">Удаление сущности</h2>
            <p class="mt-1 text-sm text-slate-500 font-medium italic">Полная деструктуризация всех данных из центрального узла.</p>
        </header>

        <DangerButton @click="confirmUserDeletion" class="px-8 py-3 rounded-xl font-black uppercase text-xs tracking-widest transition shadow-lg shadow-red-600/10">
            Инициировать удаление
        </DangerButton>

        <!-- Модальное окно (тоже в темном стиле) -->
        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="bg-slate-900 p-10 border border-white/10 rounded-[3rem]">
                <h2 class="text-2xl font-black text-white uppercase tracking-tighter italic">
                    Вы уверены?
                </h2>
                <p class="mt-4 text-sm text-slate-400 leading-relaxed">
                    После подтверждения все ваши статьи, комментарии и накопленная карма будут стерты без возможности восстановления. Пожалуйста, введите ваш шифр доступа.
                </p>

                <div class="mt-8">
                    <InputLabel for="password" value="Ваш пароль" class="sr-only" />
                    <TextInput id="password" ref="passwordInput" v-model="form.password" type="password" class="w-full bg-white/5 border-white/10 text-white rounded-xl focus:ring-red-500" placeholder="Подтвердите шифром" @keyup.enter="deleteUser" />
                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-8 flex justify-end gap-4">
                    <SecondaryButton @click="closeModal" class="bg-transparent text-slate-500 hover:text-white border-none font-black uppercase text-xs"> Отмена </SecondaryButton>
                    <DangerButton class="bg-red-600 hover:bg-red-500 px-8 py-3 rounded-xl font-black uppercase text-xs tracking-widest transition" :disabled="form.processing" @click="deleteUser">
                        Стереть данные
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
