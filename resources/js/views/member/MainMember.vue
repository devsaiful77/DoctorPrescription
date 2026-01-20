<template lang="html">
    <Breadcrumb title="Retrieved Member List" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">

            <!-- Table Card -->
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
                                    <v-text-field variant="outlined" density="compact"
                                        placeholder="Search..."></v-text-field>
                                    <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0"
                                        variant="flat">Search</v-btn>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table START -->
                    <DualScroll>

                        <v-table class="custom-bordered">
                            <thead>
                                <tr>
                                    <th>S/L</th>
                                    <th>M-Id</th>
                                    <th>DIN</th>
                                    <th>Name</th>
                                    <th>F.Name</th>
                                    <th>M.Name</th>
                                    <th>DOB</th>
                                    <th>Nationality</th>
                                    <th>DOJ</th>
                                    <th>Share</th>
                                    <th>Amount</th>
                                    <th>Nome: Name</th>
                                    <th>Relation</th>
                                    <th>Address</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>

                                <!-- Loading State with Vuetify Spinner -->
                                <tr v-if="loading">
                                    <td colspan="15" class="text-center py-4">
                                        <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                        Loading...
                                    </td>
                                </tr>

                                <!-- No Data -->
                                <tr v-else-if="!items.length">
                                    <td colspan="15" class="text-center py-4">
                                        No records found.
                                    </td>
                                </tr>

                                <!-- Data Rows -->
                                <tr v-else v-for="(item, index) in items" :key="item.id || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item.member_id }}</td>
                                    <td>{{ item.din_no }}</td>
                                    <td>{{ item.member_name }}</td>
                                    <td>{{ item.fathers_name }}</td>
                                    <td>{{ item.mothers_name }}</td>
                                    <td>{{ item.date_of_birth }}</td>
                                    <td>{{ item.nationality }}</td>
                                    <td>{{ item.date_of_joining }}</td>
                                    <td>{{ item.no_of_share }}</td>
                                    <td>{{ item.amount }}</td>
                                    <td>{{ item.nominee_name }}</td>
                                    <td>{{ item.relation }}</td>
                                    <td>{{ item.address }}</td>
                                    <td>{{ item.remarks }}</td>
                                </tr>
                            </tbody>
                        </v-table>
                    </DualScroll>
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
import DualScroll from '@/components/common/DualScroll.vue'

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
} = usePaginatedFetch('/apis/main-member/lists',
    { search },
    { perPage: 25 }
)

// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/retrieve-member?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
