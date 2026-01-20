<template>
    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Filter Card -->
            <v-card style="padding: 5px;">
                <div class="row">
                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-select v-model="filters.depoFilter" :items="depos" item-value="value" item-title="label"
                            label="Show Deposit For:" variant="outlined" density="compact" clearable />
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-text-field v-model="filters.paymentMethodFilter" variant="outlined" density="compact"
                            label="Payment Method:" clearable />
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-menu v-model="startDateMenu" :close-on-content-click="false" transition="scale-transition"
                            location="bottom" offset-y>
                            <template #activator="{ props }">
                                <v-text-field v-model="filters.start_date" label="Date From"
                                    prepend-inner-icon="mdi-calendar" variant="outlined" density="comfortable" clearable
                                    readonly v-bind="props" />
                            </template>

                            <v-date-picker :max="today" v-model="filters.start_date"
                                @update:model-value="startDateMenu = false" />
                        </v-menu>
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-menu v-model="endDateMenu" :close-on-content-click="false" transition="scale-transition"
                            location="bottom" offset-y>
                            <template #activator="{ props }">
                                <v-text-field v-model="filters.end_date" label="Date To"
                                    prepend-inner-icon="mdi-calendar" variant="outlined" density="comfortable" clearable
                                    readonly v-bind="props" />
                            </template>

                            <v-date-picker :max="today" v-model="filters.end_date"
                                @update:model-value="endDateMenu = false" />
                        </v-menu>
                    </div>

                    <div class="col-lg-1 col-md-12 col-sm-12 mb-2 p-1">
                        <v-btn class="text-none text-white" color="blue-darken-4" rounded="0" variant="flat"
                            @click="fetchData">
                            Filter
                        </v-btn>
                    </div>
                </div>
            </v-card>

            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <div class="mt-2">
                            <!-- excel -->
                            <v-btn class="text-none text-white mr-2" color="green-darken-4" rounded="0" variant="flat">
                                Excel
                            </v-btn>
                            <!-- print -->
                            <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0" variant="flat"
                                @click="handlePrint">
                                Print
                            </v-btn>
                            <!-- refresh -->
                            <v-btn class="text-none text-white mr-2" color="red-darken-4" rounded="0" variant="flat"
                                @click.prevent="resetFilters">
                                Reload
                            </v-btn>
                        </div>

                    </div>

                    <!-- Data Table -->
                    <div class="col-md-12 mt-2">
                        <!-- Data Table START -->
                        <v-table class="custom-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">ক্রম</th>
                                    <th>তারিখ</th>
                                    <th>নাম</th>
                                    <th>সদস্য নাম্বার</th>
                                    <th>মোবাইল নাম্বার</th>
                                    <th>মাধ্যম</th>
                                    <th>টাকা</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Loading State with Vuetify Spinner -->
                                <tr v-if="loading">
                                    <td colspan="7" class="text-center py-4">
                                        <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                        Loading...
                                    </td>
                                </tr>
                                <!-- No Data -->
                                <tr v-else-if="!items.length">
                                    <td colspan="7" class="text-center py-4">
                                        No records found.
                                    </td>
                                </tr>
                                <!-- Data Rows -->
                                <tr v-else v-for="(item, index) in items" :key="item.id || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item.created_at }}</td>
                                    <td>{{ item.name }}</td>
                                    <td>{{ item.member_number }}</td>
                                    <td>{{ item.mobile }}</td>
                                    <td>{{ item.deposite_paymentOption }}</td>
                                    <td>{{ item.amount }}</td>
                                </tr>
                            </tbody>
                        </v-table>
                        <!-- Data Table END -->

                        <BasePagination :current-page="pagination.page" :per-page="pagination.perPage"
                            :total="pagination.total" :last-page="pagination.lastPage" @page-change="changePage"
                            @per-page-change="changePerPage" />
                    </div>
                </div>
            </v-card>
        </div>
    </div>
</template>

<script setup>
import { usePrintable } from '@/composables/usePrintable'
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';
import BasePagination from '@/components/common/BasePagination.vue';

const today = new Date().toISOString().substr(0, 10)
const startDateMenu = ref(false)
const endDateMenu = ref(false)

const depos = [
    { value: '', label: '-- All --' },
    { value: 'Depo-24-1p', label: 'Voter 2024 - Phase 1' },
    { value: 'Depo-24-2p', label: 'Voter 2024 - Phase 2' },
    { value: 'Depo-24-final', label: 'Voter 2024' },
    { value: 'Depo-25-1p', label: 'Voter 2025 - Phase 1' },
    { value: 'Depo-25-2p', label: 'Voter 2025 - Phase 2' },
    { value: 'Depo-25-final', label: 'Voter 2025' },
    { value: 'onward', label: '08.04.2025 - Onward' },
    { value: 'onwardNew', label: '08.04.2025 - Onward (new)' },
    { value: 'onwardOld', label: '08.04.2025 - Onward (old)' },
];















// print section START
const { printTable } = usePrintable()
const handlePrint = () => {
    if (!items.value.length) return
    printTable({
        title: 'সোসাইটির সক্রিয় সদস্যদের তালিকা',
        columns: [
            { label: 'ক্রম', key: 'index', align: 'center' },
            { label: 'তারিখ', key: 'created_at' },
            { label: 'নাম', key: 'name' },
            { label: 'সদস্য নাম্বার', key: 'member_number' },
            { label: 'মোবাইল নাম্বার', key: 'mobile' },
            { label: 'মাধ্যম', key: 'paymentOption' },
            { label: 'টাকা', key: 'amount' },
        ],
        items: items.value
    })
}
// print section END
const search = ref('');

const {
    items,
    loading,
    error,
    filters,
    pagination,
    fetchData,
    changePage,
    changePerPage,
    resetFilters,
} = usePaginatedFetch('/apis/deposit/reports', {
    search,
})

onMounted(() => {
    fetchData()
})



</script>
