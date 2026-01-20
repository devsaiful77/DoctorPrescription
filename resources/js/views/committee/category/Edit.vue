<template lang="html">
    <Breadcrumb title="Edit Commitee Category" buttonText="Back Commitee Category"
        :buttonLink="{ name: 'admin_committee_category' }" buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <h4>Edit Commitee Category</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="form-group">
                                    <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" v-model="form.name">
                                    <div v-if="errors.name" class="error-msg">{{ errors.name }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                    <select class="form-control" v-model="form.is_show_menu">
                                        <option value="">Select One..</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                    <div v-if="errors.is_show_menu" class="error-msg">{{ errors.is_show_menu }}</div>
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
    name: '',
    is_show_menu: '',
})

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/commitee-category/update/${route.params.id}`, 'post')
        if (resp && resp.status == true) {
            setToast('success', resp.message)
            router.push({ name: 'admin_committee_category' })
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/commitee-category/show/${route.params.id}`)
        if (resp.data.status == true) {
            let form_data = resp.data.data

            form.name = form_data.name
            form.is_show_menu = form_data.is_show_menu
        }
    } catch (e) {
        console.error(e)
    }
}


onMounted(() => {
    handleEditData()
})
</script>
