<script setup>
import SidebarLayout from '@/Components/SidebarLayout.vue';
</script>

<template>
    <SidebarLayout>
        <template #title>
            <slot name="header" />
        </template>

        <slot />
    </SidebarLayout>
</template>
