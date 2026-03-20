<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="border-white/10 bg-white/5 text-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm"
        v-model="model"
        ref="input"
    />
</template>

