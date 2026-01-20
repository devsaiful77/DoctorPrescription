<template lang="html">
    <Breadcrumb title="Edit Press Release News" buttonText="Back Press Release News"
        :buttonLink="{ name: 'admin_press' }" buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <h4>Edit News</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <label class="form-label" for="heading">Heading <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.heading">
                                    <div v-if="errors.heading" class="error-msg">{{ errors.heading }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="source">Source <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.source">
                                    <div v-if="errors.source" class="error-msg">{{ errors.source }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Publish Date (dd/mm/yyy) <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.publish_date">
                                    <div v-if="errors.publish_date" class="error-msg">{{ errors.publish_date }}</div>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label class="form-label" for="name">Attachment <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" ref="imageInput" class="form-control"
                                                @change="handleImage" />
                                            <div v-if="errors.attachment" class="error-msg">{{ errors.attachment }}
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <img :src="image_path + 'press/' + showImage" alt="Not Found!!">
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
    heading: '',
    source: '',
    publish_date: '',
    attachment: null,
})

const showImage = ref('');
const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.attachment = e.target.files[0]
}

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/press/update/${route.params.id}`, 'post')
        if (resp && resp.status == true) {
            setToast('success', resp.message)
            router.push({ name: 'admin_press' })
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/press/show/${route.params.id}`)
        if (resp.data.status == true) {
            let form_data = resp.data.data

            form.heading = form_data.heading
            form.source = form_data.source
            form.publish_date = form_data.publish_date

            showImage.value = form_data.attachment
        }
    } catch (e) {
        console.error(e)
    }
}


onMounted(() => {
    handleEditData()
})
</script>
