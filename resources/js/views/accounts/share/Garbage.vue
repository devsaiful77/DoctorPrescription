<template lang="html">
    <Breadcrumb title="Pending Share Payment List" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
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
                                <th>S/L</th>
                                <th>M.Number</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Qty</th>
                                <th class="text-nowrap">Amount</th>
                                <th>Trxn ID</th>
                                <th class="text-nowrap">Date</th>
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
                                <td>{{ item.member_number }}</td>
                                <td>{{ item?.account?.name }}</td>
                                <td>{{ item?.account?.mobile }}</td>
                                <td>{{ item.share_qty }}</td>
                                <td>{{ item.total_share_amount }}</td>
                                <td>{{ item.tnx_id }}</td>
                                <td>{{ item.created_at_formatted }}</td>
                            </tr>

                            <tr class="bg-light fw-bold">
                                <td colspan="5" class="text-end">Total Amount:</td>

                                <!-- D.Point -->
                                <td>
                                    {{ totalShareAmount }}
                                </td>
                                <td colspan="2"></td>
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
} = usePaginatedFetch('/apis/share-payment/garbage',
    { search },
    { perPage: 25 }
)

const totalShareAmount = computed(() =>
    items.value.reduce((sum, item) => {
        return sum + (Number(item.total_share_amount) || 0)
    }, 0)
)

// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/share-payment/garbage?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
