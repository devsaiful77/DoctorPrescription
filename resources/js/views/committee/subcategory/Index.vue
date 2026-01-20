<template lang="html">
    <Breadcrumb title="All Committee SubCategory" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <!-- Listing -->
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h4>All SubCategory</h4>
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
                                        <th class="text-left">
                                            Category
                                        </th>
                                        <th class="text-left">
                                            Name
                                        </th>
                                        <th class="text-left">
                                            Validity Date
                                        </th>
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
                                        <td>{{ item?.category?.name }}</td>
                                        <td>{{ item.name }}</td>
                                        <td>{{ item.validaty_date }}</td>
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
                                                            :to="{ name: 'admin_committee_subcategory_edit', params: { id: item.id } }"
                                                            class="menu-link">
                                                            Edit
                                                        </router-link>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a href="javascript:void(0)" @click="handleStatus(item.id)"
                                                            class="menu-link">
                                                            {{ item.status == 1 ? 'Make Inactive' : 'Make Active' }}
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
                    <!-- adding -->
                    <div class="col-md-5">
                        <h4>Add SubCategory</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-control" v-model="form.category_id">
                                        <option value="">Select One..</option>
                                        <option v-for="(item, index) in category_list" :key="index" :value="item.id">
                                            {{ item.name }}
                                        </option>
                                    </select>
                                    <div v-if="errors.category_id" class="error-msg">{{ errors.category_id }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.name">
                                    <div v-if="errors.name" class="error-msg">{{ errors.name }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Validity Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.validaty_date">
                                    <div v-if="errors.validaty_date" class="error-msg">{{ errors.validaty_date }}</div>
                                </div>

                                <div class="text-end mt-2">
                                    <v-btn type="submit" class="text-none text-white mr-2" color="blue-darken-4"
                                        rounded="0" variant="flat" :disabled="isSubmitting" :loading="isSubmitting">
                                        Submit
                                    </v-btn>
                                </div>
                            </form>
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
import { useStoreForm } from '@/composables/useStoreForm';
import { toast } from 'vue3-toastify';

// ================= Store Form =================
const {
    form,
    errors,
    isSubmitting,
    submit,
    resetForm,
} = useStoreForm({
    category_id: '',
    name: '',
    validaty_date: '',
})

const handleSubmit = async () => {
    const resp = await submit('/apis/commitee-subcategory/store', 'post')
    if (resp?.status) {
        toast.success(resp.message)
        resetForm()
        fetchData()
    }
}

const handleStatus = async (id) => {
    const res = await axios.get(`/apis/commitee-subcategory/status/${id}`)
    if (res.data?.status) {
        const item = items.value.find(item => item.id === id)
        if (item) {
            item.status = res.data.new_status
        }
        toast.success('Status updated successfully')
    }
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
} = usePaginatedFetch('/apis/commitee-subcategory', {
    search,
})

const category_list = ref([])
const getCategory = async () => {
    try {
        const resp = await axios.get('/apis/commitee-category/short-list')
        if (resp.data.status === true) {
            category_list.value = resp.data.category_list
        }
    } catch (error) {
        console.error(error)
    }
}

onMounted(() => {
    getCategory()
    fetchData()
})

</script>
