<template lang="html">
    <Breadcrumb title="Edit Message" buttonText="Back Message" :buttonLink="{ name: 'admin_messages' }"
        buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <h4>Edit Message</h4>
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
                                    <label class="form-label" for="name">Message <span
                                            class="text-danger">*</span></label>
                                    <Editor v-model="form.message" :minHeight="200" />
                                    <!-- <ckeditor :editor="editor" v-model="form.message" :config="editorConfig" /> -->
                                    <div v-if="errors.designation" class="error-msg">{{ errors.designation }}</div>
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
import Editor from '@/components/common/Editor.vue';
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
    name: '',
    designation: '',
    image: null,
    message: ''
})

const showImage = ref('');
const { static_image_path, image_path } = usePaths();
const handleImage = (e) => {
    form.image = e.target.files[0]
}

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/message-update/${route.params.id}`, 'post')
        if (resp && resp.status == true) {
            setToast('success', resp.message)
            router.push({ name: 'admin_messages' })
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/message-show/${route.params.id}`)
        if (resp.data.status == true) {
            let form_data = resp.data.data

            form.name = form_data.name
            form.designation = form_data.designation
            form.message = form_data.message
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
