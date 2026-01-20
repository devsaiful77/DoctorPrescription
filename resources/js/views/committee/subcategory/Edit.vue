<template lang="html">
    <Breadcrumb title="Edit Commitee SubCategory" buttonText="Back Commitee SubCategory"
        :buttonLink="{ name: 'admin_committee_subcategory' }" buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <h4 class="mb-3">Edit SubCategory</h4>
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
    category_id: '',
    name: '',
    validaty_date: '',
})

const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/commitee-subcategory/update/${route.params.id}`, 'post')
        if (resp && resp.status == true) {
            setToast('success', resp.message)
            router.push({ name: 'admin_committee_subcategory' })
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/commitee-subcategory/show/${route.params.id}`)
        if (resp.data.status == true) {
            let form_data = resp.data.data
            // ===============
            form.category_id = form_data.category_id ?? ''
            form.name = form_data.name
            form.validaty_date = form_data.validaty_date
        }
    } catch (e) {
        console.error(e)
    }
}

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
    handleEditData()
    getCategory()
})
</script>
