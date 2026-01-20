<template lang="html">
    <Breadcrumb title="Setting" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-8">
                    <v-card style="padding: 5px; margin-top: 15px;">
                        <h4>Setting</h4>
                        <div class="form-box">

                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="row">
                                    <!-- Brand Name -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Brand Name</label>
                                        <input type="text" v-model="form.business_name" class="form-control"
                                            placeholder="Enter name">
                                        <small v-if="errors.business_name" class="text-danger">
                                            {{ errors.business_name }}
                                        </small>
                                    </div>
                                    <!-- Email -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Contact Email</label>
                                        <input type="text" v-model="form.email" class="form-control"
                                            placeholder="Enter email">
                                        <small v-if="errors.email" class="text-danger">{{ errors.email }}</small>
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Office Address</label>
                                        <input type="text" v-model="form.address" class="form-control"
                                            placeholder="Enter address">
                                        <small v-if="errors.address" class="text-danger">{{ errors.address }}</small>
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Contact Mobile Number</label>
                                        <input type="text" v-model="form.phone" class="form-control"
                                            placeholder="Enter phone">
                                        <small v-if="errors.phone" class="text-danger">{{ errors.phone }}</small>
                                    </div>

                                    <!-- Facebook -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Facebook Page Link</label>
                                        <input type="text" v-model="form.fb_link" class="form-control"
                                            placeholder="Enter Facebook link">
                                        <small v-if="errors.fb_link" class="text-danger">{{ errors.fb_link }}</small>
                                    </div>

                                    <!-- YouTube -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">YouTube Channel Link</label>
                                        <input type="text" v-model="form.youtube_link" class="form-control"
                                            placeholder="Enter YouTube link">
                                        <small v-if="errors.youtube_link" class="text-danger">
                                            {{ errors.youtube_link }}
                                        </small>
                                    </div>

                                    <!-- Location -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Office Location Link</label>
                                        <input type="text" v-model="form.location_link" class="form-control"
                                            placeholder="Enter location link">
                                        <small v-if="errors.location_link" class="text-danger">
                                            {{ errors.location_link }}
                                        </small>
                                    </div>

                                    <!-- Logo Upload -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">Society Logo</label>
                                        <input type="file" class="form-control"
                                            @change="e => form.logo = e.target.files[0]">
                                        <small v-if="errors.logo" class="text-danger">{{ errors.logo }}</small>
                                    </div>

                                    <!-- Logo Preview -->
                                    <div class="col-md-2 mt-4">
                                        <img v-if="preview.logo" :src="image_path + 'logo/' + preview.logo" width="50"
                                            alt="Logo">
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-12 text-center mt-2">
                                        <v-btn type="submit" color="blue-darken-4" class="text-white"
                                            :loading="isSubmitting">
                                            <i class="fas fa-paper-plane me-2"></i> Update Info
                                        </v-btn>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </v-card>
                </div>
            </div>
        </div>
    </div>

</template>
<script setup>
import { useStoreForm } from '@/composables/useStoreForm';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { toast } from 'vue3-toastify';


// ================= Store Form =================
const preview = ref({
    logo: ''
})

const { image_path } = usePaths()
const {
    form,
    errors,
    isSubmitting,
    submit
} = useStoreForm({
    business_name: '',
    email: '',
    address: '',
    phone: '',
    fb_link: '',
    youtube_link: '',
    location_link: '',
    logo: null,
})

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/settings/update`, 'post')
        if (resp && resp.status == true) {
            toast.success(resp.message)
            await loadSettings()
        }
    } catch (e) {

    }
}

// handle edit data
const loadSettings = async () => {
    const { data } = await axios.get('/apis/settings')
    if (data.status) {
        Object.assign(form, data.data)
        preview.value.logo = data.data.logo
    }
}

onMounted(loadSettings)
</script>
