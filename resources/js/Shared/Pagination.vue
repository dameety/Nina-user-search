<script setup>
    import { Link } from '@inertiajs/vue3';

    defineProps({
        prevPageUrl: String,
        nextPageUrl: String,
    });
</script>

<template>
    <div v-if="prevPageUrl || nextPageUrl" class="mt-6 flex items-center">
        <div class="inline-flex">
            <Link
                v-if="prevPageUrl"
                :href="prevPageUrl"
                class="inline-flex items-center rounded-l-full border border-gray-300 bg-white px-6 py-2 text-sm text-gray-700 hover:bg-rurikon-blue hover:text-white"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                </svg>
                Previous
            </Link>
            <Link
                v-if="nextPageUrl"
                :href="nextPageUrl"
                :class="[
                    'inline-flex items-center border border-gray-300 bg-white px-6 py-2 text-sm text-gray-700 hover:bg-rurikon-blue hover:text-white',
                    prevPageUrl ? 'rounded-r-full border-l-0' : 'rounded-full'
                ]"
            >
                Next
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ml-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                </svg>
            </Link>
        </div>
    </div>
</template>
