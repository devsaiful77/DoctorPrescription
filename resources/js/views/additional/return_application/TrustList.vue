<template lang="html">
    <Breadcrumb title="Trust Invest Return List" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <!-- Listing -->
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h4>Trust Invest Return List</h4>
                                    </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <div class="search-wrapper d-flex justify-end">
                                            <router-link :to="{ name: 'admin_return_application' }"
                                                class="btn btn-success">Return Application List</router-link>
                                            <a href="/invest-return" target="_blank" class="btn btn-info">Add New</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Data Table START -->
                            <v-table class="custom-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-left">
                                            #
                                        </th>
                                        <th>Name</th>
                                        <th>Member Number</th>
                                        <th>New Mobile</th>
                                        <th>Din</th>
                                        <th>Package Name</th>
                                        <th>Invest Amount</th>
                                        <th class="text-center">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- Loading State with Vuetify Spinner -->
                                    <tr v-if="loading">
                                        <td colspan="8" class="text-center py-4">
                                            <v-progress-linear indeterminate color="primary"
                                                size="30"></v-progress-linear>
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
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ item?.name || '' }}</td>
                                        <td>{{ item?.member_number || '' }}</td>
                                        <td>{{ item?.new_mobile || '' }}</td>
                                        <td>{{ item?.din || '' }}</td>
                                        <td>{{ item?.package_name || '' }}</td>
                                        <td>{{ item?.invest_amount || '' }}</td>
                                        <!-- actions -->
                                        <td class="text-center">
                                            <v-menu>
                                                <template v-slot:activator="{
                                                    props,
                                                }">
                                                    <button type="button" class="table-action-button" v-bind="props">
                                                        <i class="fa-solid fa-bars"></i>
                                                    </button>
                                                </template>
                                                <ul class="table-action-menu">
                                                    <li class="menu-item">
                                                        <a class="menu-link" :href="`/invest-return/${item.new_mobile}`"
                                                            target="_blank">
                                                            View
                                                        </a>
                                                    </li>

                                                    <li class="menu-item">
                                                        <a href="javascript:void(0)" @click="handleRestore(item.id)"
                                                            class="menu-link">
                                                            Restore
                                                        </a>
                                                    </li>
                                                </ul>
                                            </v-menu>
                                        </td>
                                    </tr>
                                </tbody>
                            </v-table>
                            <!-- Data Table END -->

                            <BasePagination :current-page="pagination.page" :per-page="pagination.perPage"
                                :total="pagination.total" :last-page="pagination.lastPage" @page-change="changePage"
                                @per-page-change="changePerPage" />

                        </div>
                    </div>
                </div>
            </v-card>
        </div>
    </div>

</template>
<script setup>
import BasePagination from '@/components/common/BasePagination.vue';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';
import { toast } from 'vue3-toastify';


const handleStatusUpdate = async (id, status) => {
    const res = await axios.get(`/apis/return-application-status/${id}/${status}`)
    if (res.data?.status) {
        const item = items.value.find(item => item.id === id)
        if (item) {
            item.status = res.data.new_status
        }
        toast.success('Status updated successfully')
    }
}

const handleRestore = async (id) => {
    if (!confirm('Are you sure?')) return
    await axios.get(`/apis/return-application-restore/${id}`)
    const index = items.value.findIndex(item => item.id === id)
    if (index !== -1) {
        items.value.splice(index, 1)
    }
    toast.success('Restore successfully')
}
/* ================ Listing ================ */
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
} = usePaginatedFetch('/apis/return-application-trash-list', {
    search,
})

onMounted(() => {
    fetchData()
})

</script>
