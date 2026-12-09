<script setup>
defineProps({
    user: {
        type: Object,
        default: () => ({
            name: 'Juan Del Cruz',
            role: 'Admin',
            avatar: 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=professional%20headshot%20portrait%20of%20a%20smiling%20young%20man%20in%20business%20casual%20shirt%2C%20plain%20light%20background%2C%20sharp%20focus&image_size=square',
        }),
    },
    notificationCount: {
        type: Number,
        default: 3,
    },
    searchPlaceholder: {
        type: String,
        default: 'Search members, payments...',
    },
});

defineEmits(['toggle-sidebar']);
</script>

<template>
    <header class="sticky top-0 z-20 flex h-20 items-center gap-4 border-b border-slate-200 bg-white px-4 sm:px-6">
        <!-- Hamburger -->
        <button
            type="button"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
            @click="$emit('toggle-sidebar')"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Search -->
        <div class="relative w-full max-w-sm">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
            >
                <path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input
                type="search"
                :placeholder="searchPlaceholder"
                class="w-full rounded-lg border-0 bg-slate-100 py-2.5 pl-10 pr-4 text-sm text-slate-700 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500"
            />
        </div>

        <!-- Right side -->
        <div class="ml-auto flex items-center gap-3 sm:gap-5">
            <!-- Notifications -->
            <button
                type="button"
                class="relative flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                    <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
                <span
                    v-if="notificationCount > 0"
                    class="absolute right-1 top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold leading-none text-white"
                >
                    {{ notificationCount }}
                </span>
            </button>

            <!-- Profile -->
            <button type="button" class="flex items-center gap-3 rounded-lg py-1 pl-1 pr-2 transition hover:bg-slate-100">
                <img
                    :src="user.avatar"
                    :alt="user.name"
                    class="h-9 w-9 rounded-full object-cover ring-2 ring-white"
                />
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block text-sm font-semibold text-slate-800">{{ user.name }}</span>
                    <span class="block text-xs text-slate-500">{{ user.role }}</span>
                </span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-slate-400">
                    <path d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
        </div>
    </header>
</template>
