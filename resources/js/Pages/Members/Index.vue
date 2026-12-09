<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    members: {
        type: Array,
        default: () => [],
    },
});

/* ------------------------------------------------------------------ *
 * Demo placeholders.
 * Membership plan & subscription dates live in future `membership_plans`
 * / `subscriptions` tables, so they are mocked here until those exist.
 * ------------------------------------------------------------------ */
const planByCode = {
    'MEM-0001': 'Monthly',
    'MEM-0002': 'Monthly',
    'MEM-0003': 'Quarterly',
    'MEM-0004': 'Monthly',
    'MEM-0005': 'Annual',
    'MEM-0006': 'Weekly',
};

const startByCode = {
    'MEM-0001': 'Nov 30, 2026',
    'MEM-0002': 'Nov 25, 2026',
    'MEM-0003': 'Jun 20, 2026',
    'MEM-0004': 'Nov 28, 2026',
    'MEM-0005': 'Jun 15, 2026',
    'MEM-0006': 'Dec 05, 2026',
};

const expiryByCode = {
    'MEM-0001': 'Dec 30, 2026',
    'MEM-0002': 'Dec 25, 2026',
    'MEM-0003': 'Sep 20, 2026',
    'MEM-0004': 'Dec 28, 2026',
    'MEM-0005': 'Jun 15, 2027',
    'MEM-0006': 'Dec 12, 2026',
};

const demoPayments = [
    { date: 'Nov 30, 2026', amount: '₱1,000', method: 'Cash' },
    { date: 'Oct 30, 2026', amount: '₱1,000', method: 'GCash' },
    { date: 'Sep 30, 2026', amount: '₱1,000', method: 'Maya' },
];

/* ------------------------------------------------------------------ *
 * Helpers
 * ------------------------------------------------------------------ */
const fullName = (m) =>
    [m.first_name, m.middle_name, m.last_name].filter(Boolean).join(' ');

const avatar = (m) =>
    m.profile_picture
        ? `/storage/${m.profile_picture}`
        : `https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=${encodeURIComponent(
              `professional portrait photo of ${fullName(m)}, plain background, sharp focus`
          )}&image_size=square`;

const initials = (m) =>
    `${m.first_name?.[0] ?? ''}${m.last_name?.[0] ?? ''}`.toUpperCase();

const plan = (m) => planByCode[m.member_code] ?? 'Monthly';
const start = (m) => startByCode[m.member_code] ?? '—';
const expiry = (m) => expiryByCode[m.member_code] ?? '—';
const isActive = (m) => m.membership_status === 'active';

const formatDate = (value) => {
    if (!value) return '—';
    return new Date(value).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
};

const age = (value) => {
    if (!value) return null;
    const birth = new Date(value);
    const diff = Date.now() - birth.getTime();
    return Math.floor(diff / (365.25 * 24 * 60 * 60 * 1000));
};

/* ------------------------------------------------------------------ *
 * State
 * ------------------------------------------------------------------ */
const search = ref('');
const planFilter = ref('All Plans');
const statusFilter = ref('All Status');
const timeFilter = ref('All Time');

const filteredMembers = computed(() =>
    props.members.filter((m) => {
        const term = search.value.trim().toLowerCase();
        const matchesTerm =
            !term ||
            fullName(m).toLowerCase().includes(term) ||
            m.member_code.toLowerCase().includes(term) ||
            (m.phone ?? '').includes(term);

        const matchesPlan =
            planFilter.value === 'All Plans' || plan(m) === planFilter.value;

        const matchesStatus =
            statusFilter.value === 'All Status' ||
            (statusFilter.value === 'Active' ? isActive(m) : !isActive(m));

        return matchesTerm && matchesPlan && matchesStatus;
    })
);

const stats = computed(() => ({
    total: props.members.length,
    active: props.members.filter(isActive).length,
    expired: props.members.filter((m) => !isActive(m)).length,
    revenue: '₱48,750',
}));

const statCards = computed(() => [
    {
        key: 'total',
        value: stats.value.total,
        label: 'Total Members',
        accent: 'bg-blue-100 text-blue-600',
        faded: 'text-blue-200',
        icon: [
            'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        ],
    },
    {
        key: 'active',
        value: stats.value.active,
        label: 'Active Members',
        accent: 'bg-green-100 text-green-600',
        faded: 'text-green-200',
        icon: ['M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    },
    {
        key: 'expired',
        value: stats.value.expired,
        label: 'Expired Memberships',
        accent: 'bg-red-100 text-red-600',
        faded: 'text-red-200',
        icon: [
            'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        ],
    },
    {
        key: 'revenue',
        value: stats.value.revenue,
        label: 'Total Revenue (This Month)',
        accent: 'bg-violet-100 text-violet-600',
        faded: 'text-violet-200',
        icon: [
            'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
        ],
    },
]);

const planOptions = ['All Plans', 'Weekly', 'Monthly', 'Quarterly', 'Annual'];
const statusOptions = ['All Status', 'Active', 'Expired'];
const timeOptions = ['All Time', 'This Month', 'This Year'];

const resetFilters = () => {
    search.value = '';
    planFilter.value = 'All Plans';
    statusFilter.value = 'All Status';
    timeFilter.value = 'All Time';
};

/* ------------------------------------------------------------------ *
 * Member details drawer
 * ------------------------------------------------------------------ */
const selectedMember = ref(null);
const activeTab = ref('payments');

const openDetails = (member) => {
    selectedMember.value = member;
    activeTab.value = 'payments';
};

const closeDetails = () => {
    selectedMember.value = null;
};

/* ------------------------------------------------------------------ *
 * Register new member modal
 * ------------------------------------------------------------------ */
const showModal = ref(false);
const photoPreview = ref(null);
const editingMember = ref(null);

const form = useForm({
    first_name: '',
    last_name: '',
    phone: '',
    email: '',
    gender: '',
    address: '',
    status: 'active',
    membership_status: 'active',
    profile_picture: null,
});

const openModal = () => {
    editingMember.value = null;
    form.reset();
    form.clearErrors();
    photoPreview.value = null;
    showModal.value = true;
};

const openEditModal = (member) => {
    editingMember.value = member;
    form.clearErrors();
    form.first_name = member.first_name ?? '';
    form.last_name = member.last_name ?? '';
    form.phone = member.phone ?? '';
    form.email = member.email ?? '';
    form.gender = member.gender ?? '';
    form.address = member.address ?? '';
    form.status = member.status ?? 'active';
    form.membership_status = member.membership_status ?? 'active';
    form.profile_picture = null;
    photoPreview.value = member.profile_picture ? `/storage/${member.profile_picture}` : null;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingMember.value = null;
};

const onPhotoChange = (event) => {
    const file = event.target.files[0] ?? null;
    form.profile_picture = file;
    photoPreview.value = file ? URL.createObjectURL(file) : null;
};

const submit = () => {
    const options = {
        onSuccess: () => {
            closeModal();
            form.reset();
            photoPreview.value = null;
        },
    };

    if (editingMember.value) {
        form.post(route('members.update', editingMember.value.id), options);
    } else {
        form.post(route('members.store'), options);
    }
};

const memberToDelete = ref(null);

const deleteMember = (member) => {
    memberToDelete.value = member;
};

const cancelDelete = () => {
    memberToDelete.value = null;
};

const confirmDelete = () => {
    if (!memberToDelete.value) {
        return;
    }

    router.delete(route('members.destroy', memberToDelete.value.id), {
        preserveScroll: true,
        onFinish: () => {
            memberToDelete.value = null;
        },
    });
};
</script>

<template>
    <Head title="Members" />

    <AuthenticatedLayout>
        <div class="px-4 py-6 sm:px-6 lg:px-8">
            <!-- Page heading -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                            <path d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </span>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">Members</h1>
                        <p class="text-sm text-slate-500">Manage your gym members and their information.</p>
                    </div>
                </div>

                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    @click="openModal"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Register New Member
                </button>
            </div>

            <!-- Stat cards -->
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div
                    v-for="card in statCards"
                    :key="card.key"
                    class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5"
                >
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full" :class="card.accent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                            <path v-for="(d, i) in card.icon" :key="i" :d="d" />
                        </svg>
                    </span>
                    <div class="flex-1">
                        <div class="text-2xl font-bold text-slate-800">{{ card.value }}</div>
                        <div class="text-sm text-slate-500">{{ card.label }}</div>
                    </div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="h-10 w-10 shrink-0" :class="card.faded">
                        <path v-for="(d, i) in card.icon" :key="i" :d="d" />
                    </svg>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <div class="relative min-w-[220px] flex-1">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400">
                        <path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search name, phone, or member ID..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-700 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                    />
                </div>

                <select v-model="planFilter" class="rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-8 text-sm text-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                    <option v-for="option in planOptions" :key="option">{{ option }}</option>
                </select>

                <select v-model="statusFilter" class="rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-8 text-sm text-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                    <option v-for="option in statusOptions" :key="option">{{ option }}</option>
                </select>

                <select v-model="timeFilter" class="rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-8 text-sm text-slate-600 focus:border-indigo-500 focus:ring-indigo-500">
                    <option v-for="option in timeOptions" :key="option">{{ option }}</option>
                </select>

                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                    </svg>
                    Filter
                </button>

                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    @click="resetFilters"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                        <path d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Reset
                </button>
            </div>

            <!-- Members table -->
            <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[880px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-600">
                                <th class="px-4 py-4 font-semibold">#</th>
                                <th class="px-4 py-4 font-semibold">Photo</th>
                                <th class="px-4 py-4 font-semibold">Member Info</th>
                                <th class="px-4 py-4 font-semibold">Membership Plan</th>
                                <th class="px-4 py-4 font-semibold">Status</th>
                                <th class="px-4 py-4 font-semibold">Expiry Date</th>
                                <th class="px-4 py-4 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(member, index) in filteredMembers"
                                :key="member.id"
                                class="border-b border-slate-100 last:border-0 hover:bg-slate-50"
                            >
                                <td class="px-4 py-4 text-slate-500">{{ index + 1 }}</td>

                                <td class="px-4 py-4">
                                    <img :src="avatar(member)" :alt="fullName(member)" class="h-10 w-10 rounded-full object-cover" />
                                </td>

                                <td class="px-4 py-4">
                                    <div class="font-semibold text-slate-800">{{ fullName(member) }}</div>
                                    <div class="mt-0.5 flex items-center gap-1.5 text-slate-500">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                                            <path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                        {{ member.phone }}
                                    </div>
                                    <div class="mt-0.5 text-slate-400">#{{ member.member_code }}</div>
                                </td>

                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-700">
                                        {{ plan(member) }}
                                    </span>
                                </td>

                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold"
                                        :class="isActive(member) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full" :class="isActive(member) ? 'bg-green-500' : 'bg-red-500'"></span>
                                        {{ isActive(member) ? 'Active' : 'Expired' }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-slate-700">{{ expiry(member) }}</td>

                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white transition hover:bg-blue-700"
                                            @click="openDetails(member)"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                                <path d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </button>
                                        <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white transition hover:bg-blue-700" @click="openEditModal(member)">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                                <path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                            </svg>
                                        </button>
                                        <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-500 text-white transition hover:bg-red-600" @click="deleteMember(member)">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                                <path d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="filteredMembers.length === 0">
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400">No members found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer / pagination -->
                <div class="flex flex-col items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 sm:flex-row">
                    <p class="text-sm text-slate-500">
                        Showing 1 to {{ filteredMembers.length }} of {{ filteredMembers.length }} members
                    </p>
                    <div class="flex items-center gap-1">
                        <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                        </button>
                        <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-sm font-semibold text-white">1</button>
                        <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Member details drawer -->
        <div v-if="selectedMember" class="fixed inset-0 z-50 flex justify-end">
            <div class="absolute inset-0 bg-slate-900/40" @click="closeDetails"></div>

            <div class="relative flex h-full w-full max-w-[540px] flex-col bg-white shadow-xl">
                <!-- Drawer header -->
                <div class="flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-4 text-white">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                        <path d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                        <path d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                    </svg>
                    <h2 class="flex-1 text-lg font-semibold">Member Details</h2>
                    <button type="button" class="rounded-lg p-1 text-white/80 transition hover:bg-white/10 hover:text-white" @click="closeDetails">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Drawer body -->
                <div class="flex-1 overflow-y-auto px-5 py-5">
                    <div class="w-48">
                        <img :src="avatar(selectedMember)" :alt="fullName(selectedMember)" class="h-56 w-48 rounded-xl object-cover" />
                        <button type="button" class="mt-2 inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-slate-200 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <path d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                            Change Photo
                        </button>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <h3 class="text-2xl font-bold text-slate-800">{{ fullName(selectedMember) }}</h3>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold"
                            :class="isActive(selectedMember) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'"
                        >
                            <span class="h-1.5 w-1.5 rounded-full" :class="isActive(selectedMember) ? 'bg-green-500' : 'bg-red-500'"></span>
                            {{ isActive(selectedMember) ? 'Active' : 'Expired' }}
                        </span>
                    </div>

                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex items-center gap-3 text-slate-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-slate-400"><path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            <span>{{ selectedMember.phone }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-slate-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-slate-400"><path d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                            <span>{{ selectedMember.email ?? '—' }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-slate-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-slate-400"><path d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                            <span>{{ formatDate(selectedMember.birth_date) }}<span v-if="age(selectedMember.birth_date)"> ({{ age(selectedMember.birth_date) }} years old)</span></span>
                        </div>
                        <div class="flex items-center gap-3 text-slate-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-slate-400"><path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                            <span>{{ selectedMember.address ?? '—' }}</span>
                        </div>
                    </dl>

                    <hr class="my-5 border-slate-200" />

                    <!-- Membership information -->
                    <h4 class="flex items-center gap-2 text-base font-semibold text-indigo-600">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M12 2 3 7v10l9 5 9-5V7l-9-5Zm0 2.3 6.5 3.6L12 11.5 5.5 7.9 12 4.3Z" /></svg>
                        Membership Information
                    </h4>
                    <dl class="mt-3 space-y-2.5 text-sm">
                        <div class="flex items-center gap-4">
                            <dt class="w-24 text-slate-500">Plan:</dt>
                            <dd><span class="inline-flex rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-700">{{ plan(selectedMember) }}</span></dd>
                        </div>
                        <div class="flex items-center gap-4">
                            <dt class="w-24 text-slate-500">Start Date:</dt>
                            <dd class="font-medium text-slate-700">{{ start(selectedMember) }}</dd>
                        </div>
                        <div class="flex items-center gap-4">
                            <dt class="w-24 text-slate-500">Expiry Date:</dt>
                            <dd class="font-medium text-slate-700">{{ expiry(selectedMember) }}</dd>
                        </div>
                        <div class="flex items-center gap-4">
                            <dt class="w-24 text-slate-500">Status:</dt>
                            <dd>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold" :class="isActive(selectedMember) ? 'text-green-600' : 'text-red-600'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="isActive(selectedMember) ? 'bg-green-500' : 'bg-red-500'"></span>
                                    {{ isActive(selectedMember) ? 'Active' : 'Expired' }}
                                </span>
                            </dd>
                        </div>
                    </dl>

                    <!-- Tabs -->
                    <div class="mt-6 flex gap-6 border-b border-slate-200 text-sm font-medium">
                        <button type="button" class="flex items-center gap-1.5 border-b-2 pb-3 -mb-px" :class="activeTab === 'payments' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700'" @click="activeTab = 'payments'">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                            Payment History
                        </button>
                        <button type="button" class="flex items-center gap-1.5 border-b-2 pb-3 -mb-px" :class="activeTab === 'attendance' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700'" @click="activeTab = 'attendance'">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                            Attendance
                        </button>
                        <button type="button" class="flex items-center gap-1.5 border-b-2 pb-3 -mb-px" :class="activeTab === 'activity' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700'" @click="activeTab = 'activity'">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            Activity Log
                        </button>
                    </div>

                    <!-- Tab: payments -->
                    <div v-if="activeTab === 'payments'" class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-4 py-2.5 font-medium">Date</th>
                                    <th class="px-4 py-2.5 font-medium">Amount</th>
                                    <th class="px-4 py-2.5 font-medium">Method</th>
                                    <th class="px-4 py-2.5 font-medium">Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(payment, i) in demoPayments" :key="i" class="border-t border-slate-100">
                                    <td class="px-4 py-2.5 text-slate-600">{{ payment.date }}</td>
                                    <td class="px-4 py-2.5 font-medium text-slate-700">{{ payment.amount }}</td>
                                    <td class="px-4 py-2.5 text-slate-600">{{ payment.method }}</td>
                                    <td class="px-4 py-2.5">
                                        <button type="button" class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5"><path d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" /></svg>
                                            Print
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-else-if="activeTab === 'attendance'" class="mt-4 rounded-lg border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-400">
                        No attendance records yet.
                    </div>

                    <div v-else class="mt-4 rounded-lg border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-400">
                        No activity logged yet.
                    </div>
                </div>

                <!-- Drawer footer -->
                <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-5 py-4">
                    <button type="button" class="rounded-lg border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" @click="closeDetails">
                        Close
                    </button>
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" /></svg>
                        Edit Member
                    </button>
                </div>
            </div>
        </div>

        <!-- Register new member modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50" @click="closeModal"></div>

            <div class="relative flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">
                <!-- Modal header -->
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-800">{{ editingMember ? 'Edit Member' : 'Register New Member' }}</h2>
                    <button type="button" class="rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" @click="closeModal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Modal body -->
                <form class="flex-1 overflow-y-auto px-6 py-5" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">First Name <span class="text-red-500">*</span></label>
                            <input v-model="form.first_name" type="text" placeholder="Juan" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="form.errors.first_name" class="mt-1 text-xs text-red-500">{{ form.errors.first_name }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">Last Name <span class="text-red-500">*</span></label>
                            <input v-model="form.last_name" type="text" placeholder="Dela Cruz" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="form.errors.last_name" class="mt-1 text-xs text-red-500">{{ form.errors.last_name }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">Phone <span class="text-red-500">*</span></label>
                            <input v-model="form.phone" type="text" placeholder="0917-123-4567" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="form.errors.phone" class="mt-1 text-xs text-red-500">{{ form.errors.phone }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">Email</label>
                            <input v-model="form.email" type="email" placeholder="juan@email.com" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="form.errors.email" class="mt-1 text-xs text-red-500">{{ form.errors.email }}</p>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">Gender</label>
                            <select v-model="form.gender" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                            <p v-if="form.errors.gender" class="mt-1 text-xs text-red-500">{{ form.errors.gender }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">Status</label>
                            <select v-model="form.status" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-1 text-xs text-red-500">{{ form.errors.status }}</p>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-600">Membership Status</label>
                            <select v-model="form.membership_status" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <p v-if="form.errors.membership_status" class="mt-1 text-xs text-red-500">{{ form.errors.membership_status }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="mb-1 block text-sm font-medium text-slate-600">Address</label>
                        <textarea v-model="form.address" rows="2" placeholder="123 Fitness St., Tagum City" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        <p v-if="form.errors.address" class="mt-1 text-xs text-red-500">{{ form.errors.address }}</p>
                    </div>

                    <div class="mt-4">
                        <label class="mb-1 block text-sm font-medium text-slate-600">Profile Picture</label>
                        <div class="flex items-center gap-4">
                            <img v-if="photoPreview" :src="photoPreview" alt="Preview" class="h-16 w-16 rounded-full object-cover" />
                            <span v-else class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7">
                                    <path d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                    <path d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                                </svg>
                            </span>
                            <label class="cursor-pointer rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                                Choose Photo
                                <input type="file" accept="image/*" class="hidden" @change="onPhotoChange" />
                            </label>
                        </div>
                        <p v-if="form.errors.profile_picture" class="mt-1 text-xs text-red-500">{{ form.errors.profile_picture }}</p>
                    </div>
                </form>

                <!-- Modal footer -->
                <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-6 py-4">
                    <button type="button" class="rounded-lg border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50" @click="closeModal">
                        Cancel
                    </button>
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-60" :disabled="form.processing" @click="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        {{ form.processing ? 'Saving...' : (editingMember ? 'Update Member' : 'Register Member') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete member confirmation modal -->
        <div v-if="memberToDelete" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50" @click="cancelDelete"></div>

            <div class="relative w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">
                <div class="flex items-start gap-4 px-6 py-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                            <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </span>
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold text-slate-800">Delete Member</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Are you sure you want to delete
                            <span class="font-semibold text-slate-700">{{ memberToDelete ? fullName(memberToDelete) : '' }}</span>?
                            This action cannot be undone.
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-6 py-4">
                    <button type="button" class="rounded-lg border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50" @click="cancelDelete">
                        Cancel
                    </button>
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-red-500 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-600" @click="confirmDelete">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <path d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
