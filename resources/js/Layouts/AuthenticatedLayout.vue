<script setup>
import { ref } from 'vue';
import Sidebar from '@/Components/Sidebar.vue';
import Header from '@/Components/Header.vue';

const sidebarOpen = ref(typeof window !== 'undefined' ? window.innerWidth >= 1024 : true);
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <!-- Sidebar -->
        <Sidebar :open="sidebarOpen" @close="sidebarOpen = false" />

        <!-- Mobile overlay -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <!-- Main column -->
        <div class="flex min-h-screen flex-col transition-[padding] duration-200 ease-in-out" :class="sidebarOpen ? 'lg:pl-60' : 'lg:pl-0'">
            <Header @toggle-sidebar="sidebarOpen = !sidebarOpen" />

            <!-- Optional page heading -->
            <header v-if="$slots.header" class="border-b border-slate-200 bg-white">
                <div class="px-4 py-5 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1">
                <slot />
            </main>
        </div>
    </div>
</template>
