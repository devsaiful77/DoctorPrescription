<template lang="html">
    <Breadcrumb title="All Video Gallery" />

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
                                        <h4>All Video Gallery</h4>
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
                                        <th>#</th>
                                        <th>Thumbnail</th>
                                        <th>Video</th>
                                        <th>Caption</th>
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
                                        <td>
                                            <img class="table-image" :src="image_path + item.thumbnail"
                                                alt="Not Found!..">
                                        </td>
                                        <td>
                                            <iframe :src="item.link" frameborder="0" allowfullscreen
                                                style="width:100px; height:50px;">
                                            </iframe>
                                        </td>
                                        <td>{{ item.caption ?? '' }}</td>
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
                                                        <a v-if="item.status == 0" class="menu-link"
                                                            href="javascript:void(0)"
                                                            @click="handleStatusUpdate(item.id)">
                                                            Make Active
                                                        </a>
                                                        <a v-if="item.status == 1" class="menu-link"
                                                            href="javascript:void(0)"
                                                            @click="handleStatusUpdate(item.id)">
                                                            Make Inactive
                                                        </a>
                                                    </li>

                                                    <li class="menu-item">
                                                        <router-link
                                                            :to="{ name: 'admin_video_gallery_edit', params: { id: item.id } }"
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
                        <h4>Add Video Gallery</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <label class="form-label" for="name">Thumbnail <span
                                            class="text-danger">*</span></label>
                                    <input type="file" ref="imageInput" class="form-control" @change="handleImage" />
                                    <div v-if="errors.thumbnail" class="error-msg">{{ errors.thumbnail }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="link">Video Link <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.link"
                                        placeholder="Enter Video Source (e.g., YouTube, Vimeo)" required>
                                    <div v-if="errors.link" class="error-msg">{{ errors.link }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="caption">Caption <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.caption"
                                        placeholder="Enter Video Caption" required>
                                    <div v-if="errors.caption" class="error-msg">{{ errors.caption }}</div>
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
    link: '',
    caption: '',
    thumbnail: null,
})

const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.thumbnail = e.target.files[0]
}

const handleSubmit = async () => {
    const resp = await submit('/apis/video-store', 'post')
    if (resp?.status) {
        toast.success(resp.message)
        resetForm()
        fetchData()
        resetFileInput();
    }
}


const handleDestroy = async (id) => {
    if (!confirm('Are you sure?')) return
    await axios.get(`/apis/video-delete/${id}`)

    const index = items.value.findIndex(item => item.id === id)
    if (index !== -1) {
        items.value.splice(index, 1)
    }
    toast.success('Deleted successfully')
}

const handleStatusUpdate = async (id) => {
    const res = await axios.get(`/apis/video-status/${id}`)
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
    filters,
    pagination,
    fetchData,
    changePage,
    changePerPage,
} = usePaginatedFetch('/apis/video-list', {
    search,
})

onMounted(() => {
    fetchData()
})

</script>
