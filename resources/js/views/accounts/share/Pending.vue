<template lang="html">
    <Breadcrumb title="Pending Share Payment List" />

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
                                <th>Action</th>
                                <th>S/L</th>
                                <th>Name</th>
                                <th>M.Number</th>
                                <th>DIN</th>
                                <th>Mobile</th>
                                <th>S.Qty</th>
                                <th class="text-nowrap">Share Amt</th>
                                <th>Method</th>
                                <th>Trxn ID</th>
                                <th class="text-nowrap">Date</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loading State with Vuetify Spinner -->
                            <tr v-if="loading">
                                <td colspan="11" class="text-center py-4">
                                    <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                    Loading...
                                </td>
                            </tr>

                            <!-- No Data -->
                            <tr v-else-if="!items.length">
                                <td colspan="11" class="text-center py-4">
                                    No records found.
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(item, index) in items" :key="item.id || index">
                                <td class="text-center">

                                    <v-menu>
                                        <template v-slot:activator="{
                                            props,
                                        }">
                                            <button type="button" class="table-action-button" v-bind="props">
                                                <i class="fa-solid fa-bars"></i>
                                            </button>
                                        </template>
                                        <ul class="table-action-menu">
                                            <li class="menu-item">
                                                <a href="javascript:void(0)" @click="handleApprove(item.id)"
                                                    class="menu-link">
                                                    Approve
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="javascript:void(0)" @click="handleView(item.id)"
                                                    class="menu-link">
                                                    View Details
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="javascript:void(0)" @click="handleReject(item.id)"
                                                    class="menu-link">
                                                    Reject
                                                </a>
                                            </li>
                                            <li class="menu-item">
                                                <a href="javascript:void(0)" @click="handleDelete(item.id)"
                                                    class="menu-link">
                                                    Delete
                                                </a>
                                            </li>

                                        </ul>
                                    </v-menu>

                                </td>
                                <td class="text-center">{{ index + 1 }}</td>
                                <td>{{ item?.account?.name }}</td>
                                <td>{{ item.member_number }}</td>
                                <td>{{ item?.application_of_share?.din ?? item?.account?.din }}</td>
                                <td>{{ item.mobile }}</td>
                                <td>{{ item.share_qty }}</td>
                                <td>{{ item.total_share_amount }}</td>
                                <td>{{ item.payment_method }}</td>
                                <td>{{ item.tnx_id }}</td>
                                <td>{{ item.created_at_formatted }}</td>
                            </tr>

                            <tr class="bg-light fw-bold">
                                <td colspan="7" class="text-end">Total</td>

                                <!-- D.Point -->
                                <td>
                                    {{ totalShareAmount }}
                                </td>
                                <td colspan="3"></td>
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

    <!-- view modal START -->
    <v-dialog max-width="1200" v-model="viewDialog">
        <div class="card">

            <!-- Header -->
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Share Application Information</h4>
                <button class="btn btn-sm btn-secondary" @click="viewDialog = false">✕</button>
            </div>

            <!-- Body -->
            <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <td><b>1. Mobile</b></td>
                                <td>{{ sharePayment?.mobile ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>2. Share Qty</b></td>
                                <td>{{ sharePayment?.share_qty ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>3. Share Value</b></td>
                                <td>{{ sharePayment?.share_value ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>4. Total Share Amount</b></td>
                                <td>{{ sharePayment?.total_share_amount ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>5. Sub-Total</b></td>
                                <td>{{ sharePayment?.sub_total ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>6. Gateway Fee</b></td>
                                <td>{{ sharePayment?.gateway_fee ?? 'N/A' }}</td>
                            </tr>

                            <tr>
                                <td><b>7. Grand Total</b></td>
                                <td>{{ sharePayment?.grand_total ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>8. Invoice Number</b></td>
                                <td>{{ sharePayment?.invoice_number ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>9. Member Type</b></td>
                                <td>{{ sharePayment?.member_type ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>10. Method</b></td>
                                <td>{{ sharePayment?.payment_method ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>11. Tnx ID</b></td>
                                <td>{{ sharePayment?.tnx_id ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>18. Reference Mobile</b></td>
                                <td>{{ sharePayment?.reference_mobile ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>20. Deposit Amount</b></td>
                                <td>{{ sharePayment?.deposit_amount ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>21. Registration Charge</b></td>
                                <td>{{ sharePayment?.registration_charge ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>22. ID Card Charge</b></td>
                                <td>{{ sharePayment?.id_card_charge ?? '' }}</td>
                            </tr>

                            <tr>
                                <td><b>23. Attachment</b></td>
                                <td>
                                    <!-- <a v-if="sharePayment?.attachment" :href="shareDocUrl(sharePayment.attachment)"
                                        target="_blank">
                                        <img :src="shareDocUrl(sharePayment.attachment)" width="80" />
                                    </a> -->
                                </td>
                            </tr>

                            <!-- Account / Application fallback -->

                            <tr>
                                <td><b>১। নাম</b></td>
                                <td>
                                    {{ sharePayment?.account?.name ?? sharePayment?.application_of_share?.name }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>২। পিতার নাম</b></td>
                                <td>
                                    {{ sharePayment?.account?.f_name ?? sharePayment?.application_of_share?.f_name }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৩। মাতার নাম</b></td>
                                <td>
                                    {{ sharePayment?.account?.m_name ?? sharePayment?.application_of_share?.m_name }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৪। স্থায়ী ঠিকানা</b></td>
                                <td>
                                    {{ sharePayment?.account?.p_address ?? sharePayment?.application_of_share?.p_address
                                    }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৫। বর্তমান ঠিকানা</b></td>
                                <td>
                                    {{ sharePayment?.account?.c_address ?? sharePayment?.application_of_share?.c_address
                                    }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৬। মোবাইল নম্বর</b></td>
                                <td>
                                    {{ sharePayment?.account?.mobile ?? sharePayment?.application_of_share?.mobile }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৭। DIN</b></td>
                                <td>
                                    {{ sharePayment?.account?.din ?? sharePayment?.application_of_share?.din }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৮। জাতীয় পরিচয়পত্র নম্বর</b></td>
                                <td>
                                    {{ sharePayment?.account?.nid ?? sharePayment?.application_of_share?.nid }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>৯। জন্ম তারিখ</b></td>
                                <td>{{ sharePayment?.account?.dob ?? 'N/A' }}</td>
                            </tr>

                            <tr>
                                <td><b>১০। পেশা</b></td>
                                <td>
                                    {{ sharePayment?.account?.occupation ??
                                        sharePayment?.application_of_share?.occupation
                                    }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>১১। নমিনীর নাম</b></td>
                                <td>
                                    {{ sharePayment?.account?.nominee_name ??
                                        sharePayment?.application_of_share?.nominee_name }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>১২। নমিনীর সাথে সম্পর্ক</b></td>
                                <td>
                                    {{ sharePayment?.account?.nominee_rel ??
                                        sharePayment?.application_of_share?.nominee_rel
                                    }}
                                </td>
                            </tr>

                            <tr>
                                <td><b>ছবি</b></td>
                                <td>
                                    <!-- <a v-if="photo" :href="photo" target="_blank">
                                        <img :src="photo" width="80" />
                                    </a> -->
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between">
                <button class="btn btn-secondary" @click="viewDialog = false">
                    Close
                </button>

                <button v-if="sharePayment?.status != 1" class="btn btn-success" :disabled="isSubmitting"
                    @click="handleUpdate">
                    Approve
                </button>
            </div>

        </div>
    </v-dialog>
    <!-- view modal END -->



</template>
<script setup>
import BasePagination from '@/components/common/BasePagination.vue';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';
import { useConfirmAction } from '@/composables/useConfirmAction'

// rejection or delete confirmation composable
const { confirmAndRequest } = useConfirmAction()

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
} = usePaginatedFetch('/apis/share-payment/pending',
    { search },
    { perPage: 25 }
)

const totalShareAmount = computed(() =>
    items.value.reduce((sum, item) => {
        return sum + (Number(item.total_share_amount) || 0)
    }, 0)
)

const sharePayment = ref('');
const viewDialog = ref(false);
const handleView = async (id) => {
    try {
        const resp = await axios.get(`/apis/share-payment/view/${id}`)
        if (resp.data.status === true) {
            sharePayment.value = resp.data.sharePayment
            viewDialog.value = true
        }
    } catch (e) {
        console.error(e)
    }
}


// delete
const handleDelete = async (id) => {
    const success = await confirmAndRequest({
        action: 'delete',
        url: `/apis/share-payment/delete/${id}`,
        method: 'get',
    });

    if (success) {
        items.value = items.value.filter(item => item.id != id);
    }
}

// reject
const handleReject = async (id) => {
    const success = await confirmAndRequest({
        action: 'reject',
        url: `/apis/share-payment/reject/${id}`,
        method: 'get',
    });

    if (success) {
        items.value = items.value.filter(item => item.id != id);
    }
}

// approve
const isSubmitting = ref(false)
const handleApprove = async (id) => {
    isSubmitting.value = true;
    const success = await confirmAndRequest({
        action: 'approve',
        url: `/apis/share-payment/approve/${id}`,
        method: 'get',
    });


    if (success) {
        isSubmitting.value = false;
        items.value = items.value.filter(item => item.id != id);
    }
}





// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/loan-application?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
