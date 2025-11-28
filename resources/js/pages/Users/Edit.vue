<script setup>
    import { Head, Link, useForm } from '@inertiajs/vue3';
    import Layout from '@/pages/Layout.vue';
    import UserForm from '@/components/UserForm.vue';
    import { toast } from 'vue-sonner';

    const props = defineProps({
        user: Object
    });

    const form = useForm({
        first_name: props.user.first_name,
        last_name: props.user.last_name,
        email: props.user.email,
        country: props.user.address?.country || '',
        city: props.user.address?.city || '',
        post_code: props.user.address?.post_code || '',
        street: props.user.address?.street || '',
    });

    const submit = () => {
        form.put(route('users.update', props.user.id), {
            onSuccess: () => {
                form.reset();
                toast.success('User updated successfully.');
            }
        })
    };
</script>

<template>
    <Head title="Edit User" />

    <Layout>
        <div class="min-h-screen py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl text-main font-bold font-heading">Edit User</h1>
                            <p class="mt-1 text-sm text-gray-500">
                                Update user information
                            </p>
                        </div>
                        <Link
                            :href="route('users.index')"
                            class="flex items-center rounded-full bg-white px-5 py-2 text-sm text-gray-700 ring-1 ring-gray-300 hover:bg-rurikon-blue hover:text-white"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                            </svg>
                            Back
                        </Link>
                    </div>
                </div>

                <div class="rounded-lg bg-white shadow">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <UserForm :form="form" />

                        <div class="flex items-center justify-end gap-3 pt-6">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-full bg-rurikon-blue px-6 py-3 text-sm font-medium text-white hover:bg-purple-blue cursor-pointer"
                            >
                                {{ form.processing ? 'Updating...' : 'Update User' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </Layout>
</template>
