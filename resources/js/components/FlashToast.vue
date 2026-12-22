<script setup lang="ts">
import { onMounted, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Toaster, toast } from 'vue-sonner';
import 'vue-sonner/style.css';
import type { Shared } from '@/types';

const page = usePage<Shared>();
const message = () => page.props.flash?.success;
onMounted(() => {
    const success = message();
    if (success) toast.success(success);
});
watch(message, success => {
    if (success) toast.success(success);
});
</script>

<template>
    <Toaster position="bottom-right" rich-colors />
</template>
