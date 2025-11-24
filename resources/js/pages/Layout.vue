<script setup>
    import { Head, Link } from '@inertiajs/vue3';
    import { usePage } from '@inertiajs/vue3'
</script>

<template>
    <main>
        <header class="bg-white border-b border-gray-200 p-6 shadow-md fixed top-0 right-0 left-0">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 flex">
                <Link href="/" class="font-bold">
                    <img class="h-8" :src="usePage().props.logo_url" />
                </Link>
            </div>
        </header>

        <div class="bg-nina-secondary pt-20">
            <slot ></slot>
        </div>
    </main>
</template>
