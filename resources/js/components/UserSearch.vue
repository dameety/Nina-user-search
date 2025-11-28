<script setup>
    import { ref, watch } from 'vue';
    import { router } from '@inertiajs/vue3';

    const search = ref('');
    const results = ref([]);
    const facets = ref([]);
    const cachedFacets = ref([]);
    const selectedCountry = ref(null);
    const isLoading = ref(false);
    const showDropdown = ref(false);
    let debounceTimeout = null;

    const searchUsers = async (query, isFilterChange = false) => {
        if (!query || query.length < 2) {
            results.value = [];
            facets.value = [];
            cachedFacets.value = [];
            showDropdown.value = false;
            return;
        }

        isLoading.value = true;

        try {
            const params = new URLSearchParams({ q: query });

            if (selectedCountry.value) {
                params.append('country', selectedCountry.value);
            }

            const response = await fetch(route('users.search') + '?' + params.toString());
            const json = await response.json();

            results.value = json.data;

            if (!isFilterChange) {
                cachedFacets.value = json.facet_counts;
            }

            facets.value = cachedFacets.value;

            showDropdown.value = true;
        } catch (error) {
            results.value = [];
            facets.value = [];
        } finally {
            isLoading.value = false;
        }
    };

    const filterByCountry = (country) => {
        selectedCountry.value = selectedCountry.value === country ? null : country;
        searchUsers(search.value, true);
    };

    watch(search, (value) => {
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => {
            selectedCountry.value = null
            searchUsers(value);
        }, 500);
    });

    const hideDropdown = () => {
        setTimeout(() => {
            showDropdown.value = false;
        }, 200);
    };

    const clearSearch = () => {
        search.value = '';
        results.value = [];
        facets.value = [];
        cachedFacets.value = [];
        showDropdown.value = false;
    };
</script>

<template>
    <div class="relative w-1/2 shadow-lxl">
        <div class="relative">
            <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <input
                v-model="search"
                type="text"
                placeholder="Search by name, email, or address..."
                @focus="showDropdown = search.length >= 2 && results.length > 0"
                @blur="hideDropdown"
                @keydown.esc="showDropdown = false"
                class="block w-full rounded-full border-0 border-gray-300 pl-12 pr-12 py-3 text-sm focus:bg-white focus:ring-0 focus:outline-none focus:shadow-xl"
            />
            <div v-if="search && !isLoading" class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center">
                <button
                    @click="clearSearch"
                    type="button"
                    class="text-btn-primary hover:text-btn-hover focus:outline-none cursor-pointer flex items-center"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div v-if="isLoading" class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center">
                <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>

        <div
            v-if="showDropdown && results.length > 0"
            @mousedown.prevent
            class="absolute z-5 mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-[500px] overflow-y-auto"
        >
            <div v-if="facets.length > 0" class="sticky top-0 px-4 py-3 border-b border-gray-200 bg-gray-50 z-10">
                <div v-for="facet in facets" :key="facet.field_name" class="mb-2 last:mb-0">
                    <div class="text-xs font-semibold text-gray-700 mb-2">{{ facet.field_name.replace('address_', '').toUpperCase() }}</div>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="country in facet.counts.slice(0, 5)"
                            :key="country.value"
                            @click.stop="filterByCountry(country.value)"
                            :class="[
                                'px-3 py-1 text-xs rounded-full transition-colors',
                                selectedCountry === country.value
                                    ? 'bg-btn-primary text-white'
                                    : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-100'
                            ]"
                        >
                            {{ country.value }} ({{ country.count }})
                        </button>
                    </div>
                </div>
            </div>

            <div
                v-for="user in results"
                :key="user.id"
                @click="router.visit(route('users.edit', user.id))"
                class="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
            >
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="texts-sm fonts-medium text-grays-900">
                            <span class="text-sm font-medium text-gray-900" v-html="user.highlights?.first_name || user.first_name"></span>
                            <span class="text-sm text-gray-500" v-html="user.highlights?.last_name || user.last_name"></span>
                        </div>

                        <div class="text-sm text-gray-500" v-html="user.highlights?.email || user.email"></div>
                    </div>

                    <div v-if="user.address" class="text-xs text-gray-600 mt-1">
                        <span v-html="user.highlights?.address_street || user.address.address_street"></span> |
                        <span v-html="user.highlights?.address_city || user.address.city"></span>
                    </div>
                </div>
            </div>
        </div>

        <div
            v-if="showDropdown && !isLoading && search.length >= 2 && results.length === 0"
            class="absolute z-10 mt-2 w-full bg-white rounded-lg shadow-lg border border-gray-200 px-4 py-3"
        >
            <p class="text-sm text-gray-500">No users match the query : {{search}}</p>
        </div>
    </div>
</template>
