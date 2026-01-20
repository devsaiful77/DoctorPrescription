<template>
    <Breadcrumb title="Import Data" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <v-card class="p-3">

                <!-- Alerts -->
                <div v-if="successMessage" class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> {{ successMessage }}
                </div>

                <div v-if="errorMessage" class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ errorMessage }}
                </div>

                <!-- Import Errors -->
                <div v-if="importErrors.length" class="alert alert-danger shadow-sm">
                    <h4 class="alert-heading">
                        <i class="fas fa-file-excel me-2"></i> Import Errors
                    </h4>
                    <ul style="max-height:300px; overflow-y:auto;">
                        <li v-for="(err, index) in importErrors" :key="index">
                            <strong>Row {{ err.row }}:</strong>
                            <ul>
                                <li v-for="(msg, i) in err.errors" :key="i">
                                    {{ msg }} ({{ err.attribute }})
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>

                <!-- Import Cards -->
                <div class="row mt-4">
                    <!-- Check Deposit Import -->
                     <div>
                        <h5 class="mb-2">Download Check Deposit Sample File <a :href="public_path + 'import/deposit_missing_check.xlsx'" download>
                            Download
                        </a></h5>

                     </div>
                    <!-- Check Deposit Import -->
                    <div class="col-lg-6 mb-4">
                        <ImportCard title="Import Check Deposit Data" heading="Check Deposite"
                            btnText="Import Check Deposit" btnClass="btn-dark"
                            endpoint="/apis/import/check/deposit/data" @completed="handleResponse" />
                    </div>
                </div>
            </v-card>
        </div>
    </div>
</template>

<script setup>
import Breadcrumb from '@/components/common/Breadcrumb.vue'
import ImportCard from './ImportCard.vue'
import { setToast } from '@/helpers/toast'


const successMessage = ref('')
const errorMessage = ref('')
const importErrors = ref([])

const { public_path } = usePaths();

const handleResponse = (resp) => {
    successMessage.value = ''
    errorMessage.value = ''
    importErrors.value = []

    if (resp.status === true) {
        successMessage.value = resp.message
        setToast('success', resp.message)

        if (resp.errors) {
            importErrors.value = resp.errors
        }
    } else {
        errorMessage.value = resp.message
        setToast('error', resp.message)
    }
}
</script>
