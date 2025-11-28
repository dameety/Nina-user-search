<script setup>
    import { Head, Link } from '@inertiajs/vue3';
    import Layout from '@/pages/Layout.vue';
    import Pagination from '@/Shared/Pagination.vue';
    import UserSearch from '@/components/UserSearch.vue';
    import { router } from '@inertiajs/vue3'

    defineProps({
        users: Object,
    });
</script>

<template>
    <Head title="Users" />

    <Layout>
        <div class="min-h-screen py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <h1 class="text-2xl text-main font-bold font-heading">Users</h1>
                </div>

                <div class="flex justify-between items-center mb-4">
                    <UserSearch />

                    <Link
                        :href="route('users.create')"
                                class="inline-flex items-center rounded-full bg-btn-primary px-6 py-2 text-sm font-medium text-white hover:bg-btn-hover underline"
                    >
                        Create User +
                    </Link>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow" v-if="users.data.length > 0">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        Name
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        Email
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        Address
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        Joined
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr
                                    v-for="user in users.data"
                                    :key="user.id"
                                    @click="router.visit(route('users.edit', user.id))"
                                    class="hover:bg-gray-50 cursor-pointer"
                                >
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-medium text-gray-700">
                                            {{ user.first_name }} {{ user.last_name }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm text-gray-700">{{ user.email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div v-if="user.address" class="text-xs text-gray-900">
                                            <div>{{ user.address.street }}</div>
                                            <div class="text-gray-500">
                                                {{ user.address.city }}, {{ user.address.post_code }}, {{ user.address.country }}
                                            </div>
                                        </div>
                                        <div v-else class="text-sm text-gray-400">No address</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                        {{ new Date(user.created_at).toLocaleDateString() }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <Link
                                            :href="route('users.edit', user.id)"
                                            class="inline-flex items-center justify-center text-gray-500"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                            </svg>
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-else class="flex flex-col items-center justify-center py-32 text-center text-gray-500 bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-12">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>

                    <p class="text-lg font-medium text-gray-700 mb-1">No users yet</p>
                </div>

                <Pagination :prev-page-url="users.prev_page_url" :next-page-url="users.next_page_url" />

            </div>
        </div>
    </Layout>
</template>
