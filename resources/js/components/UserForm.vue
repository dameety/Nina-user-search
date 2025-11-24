<script setup>
    defineProps({
        form: Object,
    });
</script>

<template>
    <div class="space-y-6">
        <div v-if="form.errors.error" class="rounded-md bg-red-50 p-4">
            <div class="flex">
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        {{ form.errors.error }}
                    </h3>
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-gray-700">
                        First Name
                    </label>
                    <input
                        type="text"
                        id="first_name"
                        v-model="form.first_name"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">
                        {{ form.errors.first_name }}
                    </div>
                </div>

                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700">
                        Last Name
                    </label>
                    <input
                        type="text"
                        id="last_name"
                        v-model="form.last_name"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">
                        {{ form.errors.last_name }}
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        v-model="form.email"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                        {{ form.errors.email }}
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Address</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="street" class="block text-sm font-medium text-gray-700">
                        Street
                    </label>
                    <input
                        type="text"
                        id="street"
                        v-model="form.street"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.street" class="mt-1 text-sm text-red-600">
                        {{ form.errors.street }}
                    </div>
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-gray-700">
                        City
                    </label>
                    <input
                        type="text"
                        id="city"
                        v-model="form.city"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.city" class="mt-1 text-sm text-red-600">
                        {{ form.errors.city }}
                    </div>
                </div>

                <div>
                    <label for="post_code" class="block text-sm font-medium text-gray-700">
                        Post Code
                    </label>
                    <input
                        type="text"
                        id="post_code"
                        v-model="form.post_code"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.post_code" class="mt-1 text-sm text-red-600">
                        {{ form.errors.post_code }}
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="country" class="block text-sm font-medium text-gray-700">
                        Country
                    </label>
                    <input
                        type="text"
                        id="country"
                        v-model="form.country"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-3 focus:border-btn-primary focus:ring-1 focus:ring-btn-primary focus:outline-none"
                        required
                    />
                    <div v-if="form.errors.country" class="mt-1 text-sm text-red-600">
                        {{ form.errors.country }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
