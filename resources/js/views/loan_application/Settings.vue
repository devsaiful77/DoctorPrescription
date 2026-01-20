<template lang="html">
    <Breadcrumb title="Loan Setting" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="mb-2">Loan Setting</h4>
                        <div class="form-box">
                            <form enctype="multipart/form-data" @submit.prevent="handleSubmit">

                                <div class="row">

                                    <!-- Loan Code -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Loan Code</label>
                                        <input type="text" class="form-control" placeholder="Loan Code"
                                            v-model="form.loan_code" />
                                        <small v-if="errors.loan_code" class="text-danger">
                                            {{ errors.loan_code }}
                                        </small>
                                    </div>

                                    <!-- Loan Service Charge -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Loan Service Charge (%)</label>
                                        <input type="number" class="form-control" placeholder="Loan Service Charge (%)"
                                            v-model="form.loan_service_charge" />
                                        <small v-if="errors.loan_service_charge" class="text-danger">
                                            {{ errors.loan_service_charge }}
                                        </small>
                                    </div>

                                    <!-- Min Loan -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Min: Loan Amount (taka)</label>
                                        <input type="number" class="form-control" placeholder="Min Loan Amount"
                                            v-model="form.min_loan" />
                                        <small v-if="errors.min_loan" class="text-danger">
                                            {{ errors.min_loan }}
                                        </small>
                                    </div>

                                    <!-- Max Loan -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Max: Loan Amount (taka)</label>
                                        <input type="number" class="form-control" placeholder="Max Loan Amount"
                                            v-model="form.max_loan" />
                                        <small v-if="errors.max_loan" class="text-danger">
                                            {{ errors.max_loan }}
                                        </small>
                                    </div>

                                    <!-- Guarantor Active -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Guarantor Status</label>
                                        <select class="form-control" v-model="form.is_guarantor">
                                            <option :value="1">Active</option>
                                            <option :value="0">Inactive</option>
                                        </select>
                                        <small v-if="errors.is_guarantor" class="text-danger">
                                            {{ errors.is_guarantor }}
                                        </small>
                                    </div>

                                    <!-- Loan Active -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Loan Status</label>
                                        <select class="form-control" v-model="form.loan_active">
                                            <option :value="1">Active</option>
                                            <option :value="0">Inactive</option>
                                        </select>
                                        <small v-if="errors.loan_active" class="text-danger">
                                            {{ errors.loan_active }}
                                        </small>
                                    </div>
                                </div>

                                <div class="text-center mt-5">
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
import { toast } from 'vue3-toastify';

// ================= Store Form =================
const {
    form,
    errors,
    isSubmitting,
    submit,
} = useStoreForm({
    loan_code: 'FSL',
    loan_service_charge: 1,
    min_loan: 5000,
    max_loan: 50000,
    is_guarantor: 1,
    loan_active: 1,
})


const handleSubmit = async () => {
    try {
        const resp = await submit(`/apis/loan-application/settings-update`, 'post')
        if (resp && resp.status == true) {
            toast('Successfully update settings')
        }
    } catch (e) {

    }
}

// handle edit data
const handleEditData = async () => {
    try {
        const resp = await axios.get(`/apis/loan-application/settings`)
        if (resp.data.status == true) {
            Object.assign(form, resp.data.setting)
        }
    } catch (e) {
        console.error(e)
    }
}


onMounted(() => {
    handleEditData()
})
</script>
