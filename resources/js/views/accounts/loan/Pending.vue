<template lang="html">
    <Breadcrumb title="Loan Application Pending List" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <v-card style="padding: 5px; margin-top: 15px;">

                <div class="row">
                    <div class="col-md-12 mb-2">
                        <div class="row">
                            <div class="col-md-4">
                                <!-- excel -->
                                <v-btn class="text-none text-white mr-2" color="green-darken-4" rounded="0"
                                    variant="flat">
                                    Excel
                                </v-btn>
                                <!-- print -->
                                <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0"
                                    variant="flat" @click="handlePrint">
                                    Print
                                </v-btn>
                                <!-- refresh -->
                                <v-btn @click.prevent="resetFilters" class="text-none text-white mr-2"
                                    color="red-darken-4" rounded="0" variant="flat">
                                    Reload
                                </v-btn>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <small>প্রিন্ট আইটেম :</small>
                                    <select class="form-control" style="width: 100px;" v-model="printPage">
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="500">500</option>
                                        <option value="1000">1000</option>
                                        <option value="all">All</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="search-wrapper">
                                    <v-text-field variant="outlined" density="compact" placeholder="Search..."
                                        v-model="search"></v-text-field>
                                    <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0"
                                        variant="flat" @click="fetchData">Search</v-btn>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table START -->

                    <v-table class="custom-bordered">
                        <thead>
                            <tr>
                                <th class="text-center">Action</th>
                                <th class="text-center">#</th>
                                <th class="text-nowrap text-center">Appl. ID</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th class="text-nowrap text-center">Req. Amt</th>
                                <th class="text-nowrap text-center">Elig. Amt</th>
                                <th class="text-nowrap text-center">Disb. No</th>
                                <th class="text-nowrap text-center">Appl. Date</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loading State with Vuetify Spinner -->
                            <tr v-if="loading">
                                <td colspan="9" class="text-center py-4">
                                    <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                    Loading...
                                </td>
                            </tr>

                            <!-- No Data -->
                            <tr v-else-if="!items.length">
                                <td colspan="9" class="text-center py-4">
                                    No records found.
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(item, index) in items" :key="item.id || index">

                                <td class="text-center">
                                    <button type="button" @click="handleApproveReject(item.id)"
                                        class="btn btn-success btn-sm text-white">Approve/Reject</button>
                                </td>
                                <td class="text-center">{{ index + 1 }}</td>
                                <td>{{ item.apply_id }}</td>
                                <td>{{ item?.account?.name }}</td>
                                <td class="text-center">{{ item.mobile }}</td>
                                <td class="text-center">{{ item.request_amount }}</td>
                                <td class="text-center">{{ item.total_eligible_amount }}</td>
                                <td class="text-center">{{ item.loan_disb_inst_num }}</td>
                                <td class="text-center">{{ item.created_at_formatted }}</td>
                            </tr>
                        </tbody>
                    </v-table>
                    <!-- Data Table END -->

                    <BasePagination :current-page="pagination.page" :per-page="pagination.perPage"
                        :total="pagination.total" :last-page="pagination.lastPage" @page-change="changePage"
                        @per-page-change="changePerPage" />

                </div>
            </v-card>

        </div>
    </div>


    <v-dialog max-width="600" v-model="loanDialog">
        <div class="card">

            <!-- Header -->
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Loan Application Information</h5>
                <button class="btn btn-sm btn-secondary" @click="loanDialog = false">✕</button>
            </div>

            <!-- Body -->
            <div class="card-body">
                <div class="row">

                    <!-- Approve Month -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label form-label-sm">
                            Approve Month <span class="text-danger">*</span>
                        </label>
                        <input type="month" class="form-control form-control-sm" v-model="form.month" />
                        <small v-if="errors.month" class="text-danger">
                            {{ errors.month }}
                        </small>
                    </div>

                    <!-- Comments -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label form-label-sm">
                            Comments <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-sm" v-model="form.comments" />
                        <small v-if="errors.comments" class="text-danger">
                            {{ errors.comments }}
                        </small>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between">
                <button class="btn btn-sm btn-secondary" @click="loanDialog = false">
                    Close
                </button>

                <div>
                    <button class="btn btn-sm btn-warning me-2" :disabled="isSubmitting"
                        @click="submitStatus('reject')">
                        Reject
                    </button>

                    <button v-if="loanStatus === 0" class="btn btn-sm btn-success" :disabled="isSubmitting"
                        @click="submitStatus('approve')">
                        Approve
                    </button>
                </div>
            </div>

        </div>
    </v-dialog>



</template>
<script setup>
import BasePagination from '@/components/common/BasePagination.vue';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';
import { useConfirmAction } from '@/composables/useConfirmAction'
import { useStoreForm } from '@/composables/useStoreForm';
import { toast } from 'vue3-toastify';

// rejection or delete confirmation composable
const { confirmAndRequest } = useConfirmAction()




// ================= Store Form =================
const {
    form,
    errors,
    isSubmitting,
    submit,
} = useStoreForm({
    id: '',
    month: '',
    comments: '',
    action: '',
})

const submitStatus = async (status) => {
    form.action = status
    try {
        const resp = await submit(`/apis/loan-payment/status-update`, 'post')
        if (resp && resp.status == true) {
            loanDialog.value = false
            fetchData()
            toast.success(resp.message)
        }
        if (resp && resp.status == false) {
            toast.warning(resp.message)
        }
    } catch (e) {
        toast.error(e)
    }
}

const search = ref('');
const {
    items,
    loading,
    error,
    filters,
    pagination,
    fetchData,
    changePage,
    changePerPage,
    resetFilters,
} = usePaginatedFetch('/apis/loan-payment/pending-list',
    { search },
    { perPage: 25 }
)

const loanDialog = ref(false)
const loanStatus = ref(0);
const handleApproveReject = async (id) => {
    try {
        const resp = await axios.get(`/apis/loan-payment/view/${id}`)
        if (resp.data && resp.data.status == true) {
            const form_data = resp.data.data

            form.id = form_data.id
            form.month = form_data.month
            form.comments = ''
            form.action = ''
            loanStatus.value = form_data.status

            loanDialog.value = true
        }
    } catch (e) {

    }
}

// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/loan-pending-list?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
