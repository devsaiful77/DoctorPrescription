<template lang="html">
    <Breadcrumb title="Edit Video Gallery" buttonText="Back Video Gallery"
        :buttonLink="{ name: 'admin_video_galleries' }" buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <v-card style="padding: 5px; margin-top: 15px;">
                        <h4>Edit Video Gallery</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label class="form-label" for="name">Thumbnail <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" ref="imageInput" class="form-control"
                                                @change="handleImage" />
                                            <div v-if="errors.thumbnail" class="error-msg">{{ errors.thumbnail }}</div>
                                        </div>
                                        <div class="col-md-4">
                                            <img :src="image_path + showImage" alt="Not Found!!">
                                        </div>
                                    </div>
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

                                <div class="text-center mt-2">
                                    <v-btn type="submit" class="text-none text-white mr-2" color="blue-darken-4"
                                        rounded="0" variant="flat" :disabled="isSubmitting" :loading="isSubmitting">
                                        Update
                                    </v-btn>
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
    link: '',
    caption: '',
    thumbnail: null,
})

const showImage = ref('');
const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.thumbnail = e.target.files[0]
}

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/video-update/${route.params.id}`, 'post')
        if (resp && resp.status == true) {
            setToast('success', resp.message)
            router.push({ name: 'admin_video_galleries' })
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/video-show/${route.params.id}`)
        if (resp.data.status == true) {
            let form_data = resp.data.data

            form.link = form_data.link
            form.caption = form_data.caption
            showImage.value = form_data.thumbnail
        }
    } catch (e) {
        console.error(e)
    }
}


onMounted(() => {
    handleEditData()
})
</script>
