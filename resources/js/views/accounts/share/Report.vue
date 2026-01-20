<template lang="html">
    <Breadcrumb title="Report Share Payment" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Filter Card -->
            <v-card style="padding: 5px;">
                <div class="row">
                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-select v-model="depo" :items="depos" item-value="value" item-title="label"
                            label="Show Deposit For:" variant="outlined" density="compact" clearable />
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

            <v-card style="padding: 5px; margin-top: 15px;">

                <div class="row">
                    <div class="col-md-12 mb-2">
                        <div class="row">
                            <div class="col-md-4">
                                <!-- excel -->
                                <v-btn class="text-none text-white mr-2" color="green-darken-4" rounded="0"
                                    variant="flat">
                                    Excel
                                </v-btn>
                                <!-- print -->
                                <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0"
                                    variant="flat" @click="handlePrint">
                                    Print
                                </v-btn>
                                <!-- refresh -->
                                <v-btn @click.prevent="resetFilters" class="text-none text-white mr-2"
                                    color="red-darken-4" rounded="0" variant="flat">
                                    Reload
                                </v-btn>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <small>প্রিন্ট আইটেম :</small>
                                    <select class="form-control" style="width: 100px;" v-model="printPage">
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="500">500</option>
                                        <option value="1000">1000</option>
                                        <option value="all">All</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="search-wrapper">
                                    <v-text-field variant="outlined" density="compact" placeholder="Search..."
                                        v-model="search"></v-text-field>
                                    <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0"
                                        variant="flat" @click="fetchData">Search</v-btn>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table START -->

                    <v-table class="custom-bordered">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">ক্রম</th>
                                <th>তারিখ</th>
                                <th>নাম</th>
                                <th>সদস্য নম্বর</th>
                                <th>মোবাইল নম্বর</th>
                                <th>শেয়ার-(টি) </th>
                                <th>টাকা</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loading State with Vuetify Spinner -->
                            <tr v-if="loading">
                                <td colspan="8" class="text-center py-4">
                                    <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                    Loading...
                                </td>
                            </tr>

                            <!-- No Data -->
                            <tr v-else-if="!items.length">
                                <td colspan="8" class="text-center py-4">
                                    No records found.
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(item, index) in items" :key="item.id || index">
                                <td class="text-center">{{ index + 1 }}</td>
                                <td>{{ item.created_at_formatted }}</td>

                                <td>{{ item?.name ?? item?.voter?.name ?? 'N/A' }}</td>
                                <td>{{ item.member_number }}</td>
                                <td>{{ item?.mobile ?? item?.voter?.mobile ?? 'N/A' }}</td>

                                <td>{{ item?.share_qty ?? 0 }}</td>
                                <td>{{ item?.amount ?? 0 }}</td>
                            </tr>

                            <tr class="bg-light fw-bold">
                                <td colspan="5" class="text-end">Total:</td>

                                <!-- D.Point -->
                                <td>
                                    {{ totalShareQTY }}
                                </td>
                                <td>
                                    {{ totalShareAmount }}
                                </td>
                            </tr>

                        </tbody>
                    </v-table>
                    <!-- Data Table END -->
                    <BasePagination :current-page="pagination.page" :per-page="pagination.perPage"
                        :total="pagination.total" :last-page="pagination.lastPage" @page-change="changePage"
                        @per-page-change="changePerPage" />
                </div>
            </v-card>
        </div>
    </div>
</template>
<script setup>
import BasePagination from '@/components/common/BasePagination.vue';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';

const startDateMenu = ref(false)
const endDateMenu = ref(false)
const depos = [
    { value: '', label: '-- All --' },
    { value: 'old', label: 'Onward Old Share' },
    { value: 'new', label: 'Onward New Share' },
    { value: 'retrieved', label: 'Retrieved Share' },
];


const search = ref('');
const depo = ref('');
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
} = usePaginatedFetch('/apis/share-payment/report',
    { search, depo },
    { perPage: 25 }
)

const totalShareAmount = computed(() =>
    items.value.reduce((sum, item) => {
        return sum + (Number(item.amount) || 0)
    }, 0)
)

const totalShareQTY = computed(() =>
    items.value.reduce((sum, item) => {
        return sum + (Number(item.share_qty) || 0)
    }, 0)
)

// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/share-payment/report?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
