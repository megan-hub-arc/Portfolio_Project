<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <!-- The owner's round profile photo replaces the starter kit logo. -->
    <img
        src="/images/profile.jpg"
        alt="Megan Estores"
        :class="['rounded-full object-cover', className]"
        v-bind="$attrs"
    />
</template>
