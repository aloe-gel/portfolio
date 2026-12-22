<script setup lang="ts">
import { AlertDialogRoot, AlertDialogPortal, AlertDialogOverlay, AlertDialogContent, AlertDialogTitle, AlertDialogDescription, AlertDialogCancel, AlertDialogAction } from 'reka-ui';
import Button from './Button.vue';

defineProps<{ open: boolean; title: string; description: string }>();
defineEmits<{ 'update:open': [value: boolean]; confirm: [] }>();
</script>

<template>
    <AlertDialogRoot :open="open" @update:open="$emit('update:open', $event)">
        <AlertDialogPortal>
            <AlertDialogOverlay class="fixed inset-0 z-40 bg-black/70" />
            <AlertDialogContent class="dialog panel">
                <AlertDialogTitle class="text-xl font-semibold">{{ title }}</AlertDialogTitle>
                <AlertDialogDescription class="muted mt-3">{{ description }}</AlertDialogDescription>
                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <AlertDialogCancel as-child><Button variant="outline">Cancel</Button></AlertDialogCancel>
                    <AlertDialogAction as-child><Button variant="destructive" @click="$emit('confirm')">Delete</Button></AlertDialogAction>
                </div>
            </AlertDialogContent>
        </AlertDialogPortal>
    </AlertDialogRoot>
</template>
