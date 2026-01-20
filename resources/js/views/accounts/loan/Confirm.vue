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
                                <th class="text-center">#</th>
                                <th>Name</th>
                                <th>M.Number</th>
                                <th>Mobile</th>
                                <th>Address</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loading State with Vuetify Spinner -->
                            <tr v-if="loading">
                                <td colspan="6" class="text-center py-4">
                                    <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                    Loading...
                                </td>
                            </tr>

                            <!-- No Data -->
                            <tr v-else-if="!items.length">
                                <td colspan="6" class="text-center py-4">
                                    No records found.
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(item, index) in items" :key="item.id || index">

                                <td class="text-center">{{ index + 1 }}</td>
                                <td>{{ item.name }}</td>
                                <td class="text-center">{{ item.member_number }}</td>
                                <td class="text-center">{{ item.mobile }}</td>
                                <td class="text-center">{{ item.p_address }}</td>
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
                                                <a href="javascript:void(0)" @click="handleView(item.id)"
                                                    class="menu-link">
                                                    View Details
                                                </a>
                                            </li>
                                        </ul>
                                    </v-menu>

                                </td>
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

    <!-- edit modal START -->
    <v-dialog max-width="1200" v-model="viewDialog">
        <div class="card">

            <!-- Header -->
            <div class="card-header bg-light d-flex justify-space-between align-items-center">
                <h4 class="mb-0">Share Application Information</h4>
                <button class="btn btn-sm btn-secondary" @click="viewDialog = false">✕</button>
            </div>

            <!-- Body -->
            <div class="card-body">
                <div class="row">

                    <!-- Name -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">১। নাম</label>
                        <input class="form-control form-control-sm" v-model="form.name">
                        <small v-if="errors.name" class="text-danger">{{ errors.name }}</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">২। পিতার নাম</label>
                        <input class="form-control form-control-sm" v-model="form.f_name">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৩। মাতার নাম</label>
                        <input class="form-control form-control-sm" v-model="form.m_name">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৪। স্থায়ী ঠিকানা</label>
                        <input class="form-control form-control-sm" v-model="form.p_address">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৫। বর্তমান ঠিকানা</label>
                        <input class="form-control form-control-sm" v-model="form.c_address">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৬। মোবাইল</label>
                        <input class="form-control form-control-sm" maxlength="11" v-model="form.mobile">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৭। DIN</label>
                        <input class="form-control form-control-sm" v-model="form.din">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৮। NID</label>
                        <input class="form-control form-control-sm" v-model="form.nid">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">৯। জন্ম তারিখ</label>
                        <input type="date" class="form-control form-control-sm" v-model="form.dob">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">১০। পেশা</label>
                        <input class="form-control form-control-sm" v-model="form.occupation">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">১১। নমিনীর নাম</label>
                        <input class="form-control form-control-sm" v-model="form.nominee_name">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">১২। সম্পর্ক</label>
                        <input class="form-control form-control-sm" v-model="form.nominee_rel">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">১৩। ভর্তির তারিখ</label>
                        <input class="form-control form-control-sm" v-model="form.joining_date">
                    </div>
                </div>

                <!-- Documents -->
                <hr>
                <div class="row text-center">
                    <div class="col-md-3">
                        <label>NID</label><br>
                        <!-- <img :src="img(form.nid_photo)" width="80"> -->
                    </div>
                    <div class="col-md-3">
                        <label>Photo</label><br>
                        <!-- <img :src="img(form.photo)" width="80"> -->
                    </div>
                    <div class="col-md-3">
                        <label>Signature</label><br>
                        <!-- <img :src="img(form.sign)" width="80"> -->
                    </div>
                    <div class="col-md-3">
                        <label>DIN Doc</label><br>
                        <!-- <img :src="img(form.din_doc)" width="80"> -->
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between">
                <button class="btn btn-secondary" @click="viewDialog = false">
                    Close
                </button>

                <div>

                    <button class="btn btn-primary" :disabled="isSubmitting" @click="handleUpdate">
                        Update
                    </button>
                </div>
            </div>

        </div>
    </v-dialog>

    <!-- edit modal END -->

</template>
<script setup>
import BasePagination from '@/components/common/BasePagination.vue';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';
import { useStoreForm } from '@/composables/useStoreForm';
import { toast } from 'vue3-toastify';


// ================= Update Form =================
const {
    form,
    errors,
    isSubmitting,
    submit,
} = useStoreForm({
    id: null,
    name: '',
    f_name: '',
    m_name: '',
    p_address: '',
    c_address: '',
    mobile: '',
    din: '',
    nid: '',
    dob: '',
    occupation: '',
    nominee_name: '',
    nominee_rel: '',
    joining_date: '',
    nid_photo: '',
    photo: '',
    sign: '',
    din_doc: '',
})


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
} = usePaginatedFetch('/apis/share-application/approve-list',
    { search },
    { perPage: 25 }
)



const viewDialog = ref(false)
const handleView = async (id) => {
    try {
        const resp = await axios.get(`/apis/share-application/view/${id}`)
        if (resp.data.status === true) {
            Object.assign(form, resp.data.applicationData)
            viewDialog.value = true
        }
    } catch (e) {
        console.error(e)
    }
}

const handleUpdate = async () => {
    try {
        const resp = await submit(`/apis/share-application/update`, 'post')
        if (resp && resp.status == true) {
            fetchData()
            toast.success(resp.message)
            viewDialog.value = false
        }
    } catch (e) {

    }
}


// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/share-confirm?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
