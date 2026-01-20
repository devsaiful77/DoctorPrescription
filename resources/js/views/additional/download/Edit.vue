<template lang="html">
    <Breadcrumb title="Edit Download" buttonText="Back Download" :buttonLink="{ name: 'admin_downloads' }"
        buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <h4>Edit Download</h4>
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
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label class="form-label" for="name">Image <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" ref="imageInput" class="form-control"
                                                @change="handleImage" />
                                            <div v-if="errors.image" class="error-msg">{{ errors.image }}</div>
                                        </div>
                                        <div class="col-md-4">
                                            <img :src="image_path + showImage" alt="Not Found!!">
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-2">
                                    <v-btn type="submit" class="text-none text-white mr-2" color="blue-darken-4"
                                        rounded="0" variant="flat" :disabled="isSubmitting" :loading="isSubmitting">
                                        Update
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
import { useStoreForm } from '@/composables/useStoreForm';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { setToast } from "@/helpers/toast";
import { useRouter, useRoute } from 'vue-router';

const router = useRouter();
const route = useRoute();
// ================= Store Form =================
const {
    form,
    errors,
    isSubmitting,
    submit,
} = useStoreForm({
    title: '',
    heading: '',
    image: null,
})

const showImage = ref('');
const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.image = e.target.files[0]
}

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/download-update/${route.params.id}`, 'post')
        if (resp && resp.status == true) {
            setToast('success', resp.message)
            router.push({ name: 'admin_downloads' })
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/download-show/${route.params.id}`)
        if (resp.data.status == true) {
            let form_data = resp.data.data
            form.title = form_data.title
            form.heading = form_data.heading
            showImage.value = form_data.image
        }
    } catch (e) {
        console.error(e)
    }
}


onMounted(() => {
    handleEditData()
})
</script>
