<template lang="html">
    <Breadcrumb title="Edit Return Application" buttonText="Back Return Application"
        :buttonLink="{ name: 'admin_return_application' }" buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <v-card style="padding: 5px; margin-top: 15px;">
                        <h4 class="mb-3">Edit Return Application</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">
                                <div class="row">
                                    <!-- Name -->
                                    <div class="col-md-6 mb-3">
                                        <label>১। সদস্য/বিনিয়োগকারীর নাম *</label>
                                        <input type="text" v-model="form.name" class="form-control from-border">
                                        <small v-if="errors.name" class="text-danger">{{ errors.name }}</small>
                                    </div>

                                    <!-- Member Number -->
                                    <div class="col-md-6 mb-3">
                                        <label>২। সোসাইটির সদস্য নম্বর *</label>
                                        <input type="text" v-model="form.member_number"
                                            class="form-control from-border">
                                        <small v-if="errors.member_number" class="text-danger">
                                            {{ errors.member_number }}
                                        </small>
                                    </div>

                                    <!-- DIN -->
                                    <div class="col-md-6 mb-3">
                                        <label>৩। ডিআইএন (DIN) নম্বর *</label>
                                        <input type="text" v-model="form.din" class="form-control from-border">
                                        <small v-if="errors.din" class="text-danger">{{ errors.din }}</small>
                                    </div>

                                    <!-- CID -->
                                    <div class="col-md-6 mb-3">
                                        <label>৪। সিআইডি (CID) নম্বর *</label>
                                        <input type="text" v-model="form.cid" class="form-control from-border">
                                        <small v-if="errors.cid" class="text-danger">{{ errors.cid }}</small>
                                    </div>

                                    <!-- Old Mobile -->
                                    <div class="col-md-6 mb-3">
                                        <label>৫। পূর্বের মোবাইল নম্বর *</label>
                                        <input type="text" v-model="form.old_mobile" class="form-control from-border">
                                        <small v-if="errors.old_mobile" class="text-danger">
                                            {{ errors.old_mobile }}
                                        </small>
                                    </div>

                                    <!-- New Mobile -->
                                    <div class="col-md-6 mb-3">
                                        <label>৬। বর্তমান মোবাইল নম্বর *</label>
                                        <input type="text" v-model="form.new_mobile" class="form-control from-border">
                                        <small v-if="errors.new_mobile" class="text-danger">
                                            {{ errors.new_mobile }}
                                        </small>
                                    </div>

                                    <!-- Package Name -->
                                    <div class="col-md-6 mb-3">
                                        <label>৭। প্যাকেজের নাম *</label>
                                        <input type="text" v-model="form.package_name" class="form-control from-border">
                                    </div>

                                    <!-- Package Quantity -->
                                    <div class="col-md-6 mb-3">
                                        <label>৮। প্যাকেজ সংখ্যা *</label>
                                        <input type="number" v-model="form.package_quantity"
                                            class="form-control from-border">
                                    </div>

                                    <!-- Package Value -->
                                    <div class="col-md-6 mb-3">
                                        <label>৯। প্রতি প্যাকেজ মূল্য *</label>
                                        <input type="number" v-model="form.package_value"
                                            class="form-control from-border">
                                    </div>

                                    <!-- Invest Amount -->
                                    <div class="col-md-6 mb-3">
                                        <label>১০। মোট বিনিয়োগ *</label>
                                        <input type="number" v-model="form.invest_amount"
                                            class="form-control from-border">
                                    </div>

                                    <!-- D2K -->
                                    <div class="col-md-6 mb-3">
                                        <label>১১। D2K গ্রুপ *</label>
                                        <input type="text" v-model="form.d2k" class="form-control from-border">
                                    </div>

                                    <!-- Reference -->
                                    <div class="col-md-6 mb-3">
                                        <label>১২। রেফারেন্স *</label>
                                        <input type="text" v-model="form.reference" class="form-control from-border">
                                    </div>

                                    <!-- NID -->
                                    <div class="col-md-6 mb-3">
                                        <label>জাতীয় পরিচয়পত্র *</label>
                                        <input type="file" class="form-control from-border"
                                            @change="e => form.nid_photo = e.target.files[0]">
                                        <img v-if="preview.nid_photo" :src="image_path + 'nid/' + preview.nid_photo"
                                            class="mt-2" width="100">
                                    </div>

                                    <!-- Money Receipt -->
                                    <div class="col-md-6 mb-3">
                                        <label>মানি রিসিট *</label>
                                        <input type="file" class="form-control from-border"
                                            @change="e => form.money_rec_photo = e.target.files[0]">
                                        <img v-if="preview.money_rec_photo"
                                            :src="image_path + 'recite/' + preview.money_rec_photo" class="mt-2"
                                            width="100">
                                    </div>

                                    <!-- Sign -->
                                    <div class="col-md-6 mb-3">
                                        <label>স্বাক্ষর *</label>
                                        <input type="file" class="form-control from-border"
                                            @change="e => form.sign = e.target.files[0]">
                                        <img v-if="preview.sign" :src="image_path + 'recite/' + preview.sign"
                                            class="mt-2" width="100">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>অন্যান্য প্রাসঙ্গিক ডকুমেন্টসমূহ</label>
                                        <input type="file" class="form-control from-border"
                                            @change="e => form.other = e.target.files[0]">
                                        <img v-if="preview.other" :src="image_path + 'other/' + preview.other"
                                            class="mt-2" width="100">
                                    </div>

                                </div>

                                <div class="mt-3">
                                    <v-btn type="submit" color="blue-darken-4" class="text-white"
                                        :loading="isSubmitting">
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
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Breadcrumb from '@/components/common/Breadcrumb.vue'
import { useStoreForm } from '@/composables/useStoreForm'
import { setToast } from '@/helpers/toast'

const route = useRoute()
const router = useRouter()
const { static_image_path, image_path } = usePaths();

const preview = ref({
    nid_photo: '',
    sign: '',
    money_rec_photo: '',
    other: '',
})

const {
    form,
    errors,
    isSubmitting,
    submit
} = useStoreForm({
    name: '',
    member_number: '',
    din: '',
    cid: '',
    old_mobile: '',
    new_mobile: '',
    package_name: '',
    package_quantity: '',
    package_value: '',
    invest_amount: '',
    d2k: '',
    reference: '',
    nid_photo: null,
    money_rec_photo: null,
    sign: null,
    other: null,
})

const handleSubmit = async () => {
    const resp = await submit(`/apis/return-application-update/${route.params.id}`, 'post')
    if (resp?.status) {
        setToast('success', resp.message)
        router.push({ name: 'admin_return_application' })
    }
}

const loadEditData = async () => {
    const { data } = await axios.get(`/apis/return-application-show/${route.params.id}`)
    Object.assign(form, data.data)

    preview.value.nid_photo = data.data.nid_photo
    preview.value.sign = data.data.sign
    preview.value.money_rec_photo = data.data.money_rec_photo
    preview.value.other = data.data.other
}

onMounted(loadEditData)
</script>
