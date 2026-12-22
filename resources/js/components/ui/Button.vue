<script setup lang="ts">
import { Primitive } from 'reka-ui';
import { cva, type VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';

const variants = cva('button', {
    variants: {
        variant: { default: 'button-primary', outline: 'button-outline', ghost: 'button-ghost', destructive: 'button-danger' },
        size: { default: '', icon: 'button-icon', sm: 'button-sm' },
    },
    defaultVariants: { variant: 'default', size: 'default' },
});
type Variants = VariantProps<typeof variants>;
defineProps<{ variant?: Variants['variant']; size?: Variants['size']; asChild?: boolean; class?: string }>();
</script>

<template>
    <Primitive :as-child="asChild" as="button" :class="cn(variants({ variant, size }), $props.class)">
        <slot />
    </Primitive>
</template>
