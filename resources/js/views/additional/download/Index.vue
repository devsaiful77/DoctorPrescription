<template lang="html">
    <Breadcrumb title="All Download" />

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
                                        <h4>All Download</h4>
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
                                            Title
                                        </th>
                                        <th class="text-left">
                                            Heading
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
                                        <td>{{ item.title }}</td>
                                        <td>{{ item.heading }}</td>
                                        <td>
                                            <v-menu v-if="item.image" :id="`file-menu-${item.id}`" offset-y>
                                                <template v-slot:activator="{ props }">
                                                    <button type="button" class="table-action-button" v-bind="props">
                                                        <i class="fa-solid fa-circle-chevron-down"></i>
                                                    </button>
                                                </template>

                                                <ul class="table-action-menu">
                                                    <li class="menu-item">
                                                        <a class="menu-link" :href="`/uploads/gallery/${item.image}`"
                                                            target="_blank">
                                                            <i class="fas fa-eye mr-1"></i> View
                                                        </a>
                                                    </li>
                                                    <li class="menu-item">
                                                        <a class="menu-link" :href="`/uploads/gallery/${item.image}`"
                                                            download>
                                                            <i class="fas fa-download mr-1"></i> Download
                                                        </a>
                                                    </li>
                                                </ul>
                                            </v-menu>

                                            <span v-else>--</span>
                                        </td>
                                        <!-- actions -->
                                        <td class="text-center">
                                            <v-menu :id="`action-menu-${item.id}`">
                                                <template v-slot:activator="{ props }">
                                                    <button type="button" class="table-action-button" v-bind="props">
                                                        <i class="fa-solid fa-bars"></i>
                                                    </button>
                                                </template>

                                                <ul class="table-action-menu">
                                                    <li class="menu-item">
                                                        <router-link
                                                            :to="{ name: 'admin_download_edit', params: { id: item.id } }"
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
                        <h4>Add Download</h4>
                        <div class="form-box">

                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <label class="form-label" for="title">Title <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.title">
                                    <div v-if="errors.title" class="error-msg">{{ errors.title }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Heading <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.heading">
                                    <div v-if="errors.heading" class="error-msg">{{ errors.heading }}</div>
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
} = useStoreForm({
    title: '',
    heading: '',
    image: null,
})

const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.image = e.target.files[0]
}

const handleSubmit = async () => {
    const resp = await submit('/apis/download-store', 'post')
    if (resp?.status) {
        toast.success(resp.message)
        resetForm()
        fetchData()
    }
}


const handleDestroy = async (id) => {
    if (!confirm('Are you sure?')) return
    await axios.get(`/apis/download-delete/${id}`)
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
} = usePaginatedFetch('/apis/download-list', {
    search,
})

onMounted(() => {
    fetchData()
})

</script>
