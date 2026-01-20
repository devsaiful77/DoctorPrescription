<template lang="html">
    <Breadcrumb title="All Employees" />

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
                                        <h4>All Employees</h4>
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
                                            Name
                                        </th>
                                        <th class="text-left">
                                            Designation
                                        </th>
                                        <th class="text-left">
                                            Branch
                                        </th>
                                        <th class="text-left">
                                            Image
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
                                        <td>{{ item.name }}</td>
                                        <td>{{ item.designation }}</td>
                                        <td>{{ item.branch }}</td>
                                        <td>
                                            <img class="table-image" :src="image_path + item.image" alt="Not Found!..">
                                        </td>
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
                                                            :to="{ name: 'admin_employee_edit', params: { id: item.id } }"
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
                    <!-- adding -->
                    <div class="col-md-5">
                        <h4>Add Employee</h4>
                        <div class="form-box">

                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.name">
                                    <div v-if="errors.name" class="error-msg">{{ errors.name }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Designation <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.designation">
                                    <div v-if="errors.designation" class="error-msg">{{ errors.designation }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Branch <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.branch">
                                    <div v-if="errors.branch" class="error-msg">{{ errors.branch }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Image <span
                                            class="text-danger">*</span></label>
                                    <input type="file" ref="imageInput" class="form-control" @change="handleImage" />
                                    <div v-if="errors.image" class="error-msg">{{ errors.image }}</div>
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
    resetFileInput,
    imageInput
} = useStoreForm({
    name: '',
    designation: '',
    branch: '',
    image: null,
})

const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.image = e.target.files[0]
}

const handleSubmit = async () => {
    const resp = await submit('/apis/employee-store', 'post')
    if (resp?.status) {
        toast.success(resp.message)
        resetForm()
        fetchData()
        resetFileInput();
    }
}


const handleDestroy = async (id) => {
    if (!confirm('Are you sure?')) return
    await axios.get(`/apis/employee-delete/${id}`)
    toast.success('Deleted successfully')
    fetchData()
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
} = usePaginatedFetch('/apis/employee-list', {
    search,
})

onMounted(() => {
    fetchData()
})

</script>
