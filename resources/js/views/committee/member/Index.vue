<template lang="html">
    <Breadcrumb title="All Commitee Member" buttonText="Add New" :buttonLink="{ name: 'admin_committee_member_add' }"
        buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <!-- Listing -->
                    <div class="col-md-2"></div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h4>All Committee Member</h4>
                                    </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <div class="search-wrapper">
                                            <v-text-field variant="outlined" density="compact" placeholder="Search..."
                                                v-model="filters.search"></v-text-field>
                                            <v-btn type="button" @click="fetchData" class="text-none text-white mr-2"
                                                color="blue-darken-4" rounded="0" variant="flat">Search</v-btn>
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
                                        <th>Committee</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th class="text-center">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- Loading State with Vuetify Spinner -->
                                    <tr v-if="loading">
                                        <td colspan="6" class="text-center py-4">
                                            <v-progress-linear indeterminate color="primary"
                                                size="30"></v-progress-linear>
                                            Loading...
                                        </td>
                                    </tr>

                                    <!-- No Data -->
                                    <tr v-else-if="!items.length">
                                        <td colspan="6" class="text-center py-4">
                                            No records found.
                                        </td>
                                    </tr>

                                    <!-- Data Rows -->
                                    <tr v-else v-for="(item, index) in items" :key="item.id || index">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ item?.committee?.name }}</td>
                                        <td>
                                            <img class="table-image"
                                                :src="image_path + 'commitee-profile/' + item.image" alt="Not Found!..">
                                        </td>
                                        <td>{{ item.name }}</td>
                                        <td>{{ item.designation }}</td>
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
                                                        <router-link
                                                            :to="{ name: 'admin_committee_member_edit', params: { id: item.id } }"
                                                            class="menu-link">
                                                            Edit
                                                        </router-link>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="javascript:void(0)" @click="handleDestroy(item.id)"
                                                            class="menu-link">
                                                            Destroy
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


const { static_image_path, image_path } = usePaths();

const handleDestroy = async (id) => {
    if (!confirm('Are you sure?')) return
    await axios.get(`/apis/commitee-member/destroy/${id}`)
    const index = items.value.findIndex(item => item.id === id)
    if (index !== -1) {
        items.value.splice(index, 1)
    }
    toast.success('Deleted successfully')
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
} = usePaginatedFetch('/apis/commitee-member', {
    search,
})

onMounted(() => {
    fetchData()
})

</script>
