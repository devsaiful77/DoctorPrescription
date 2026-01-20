<template lang="html">
    <Breadcrumb title="All Members" />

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
                                <th>DIN</th>
                                <th>Mobile</th>
                                <th>Address</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loading State with Vuetify Spinner -->
                            <tr v-if="loading">
                                <td colspan="7" class="text-center py-4">
                                    <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                    Loading...
                                </td>
                            </tr>

                            <!-- No Data -->
                            <tr v-else-if="!items.length">
                                <td colspan="7" class="text-center py-4">
                                    No records found.
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(item, index) in items" :key="item.id || index">

                                <td class="text-center">{{ index + 1 }}</td>
                                <td>{{ item.name }}</td>
                                <td>{{ item.member_number }}</td>
                                <td>{{ item.din }}</td>
                                <td>{{ item.mobile }}</td>
                                <td>{{ item.p_address }}</td>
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

    <v-dialog max-width="1200" v-model="viewDialog">
        <div class="card">

            <!-- Header -->
            <div class="card-header bg-light d-flex justify-space-between align-items-center">
                <h4 class="mb-0">Update Member Information</h4>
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
                        <label class="form-label form-label-sm">১৩। মেম্বার নাম্বার</label>
                        <input class="form-control form-control-sm" v-model="form.member_number">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-sm">১৪। ভর্তির তারিখ (dd-mm-yyy)</label>
                        <input class="form-control form-control-sm" v-model="form.joining_date">
                    </div>
                </div>

                <!-- Documents -->
                <div class="row mt-3 mb-5">
                    <div class="col-md-4">
                        <label class="form-label form-label-sm">জাতীয় পরিচয়পত্রের কপি</label>
                        <input type="file" @change="handleFile($event, 'nid_photo')" class="form-control" />
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-sm">শেয়ারের মানি রিসিটের কপি</label>
                        <input type="file" @change="handleFile($event, 'money_rec_photo')" class="form-control" />
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-sm">ছবি</label>
                        <input type="file" @change="handleFile($event, 'photo')" class="form-control" />
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-sm">স্বাক্ষর</label>
                        <input type="file" @change="handleFile($event, 'sign')" class="form-control" />
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-sm">ডেসটিনি আইডি কার্ড</label>
                        <input type="file" @change="handleFile($event, 'din_doc')" class="form-control" />
                    </div>
                </div>


            </div>

            <div class="mb-5">
                <p><strong>Note: </strong> শুধু রেজিস্টার্ড নাম্বার হলে মোবাইল এবং মেম্বার নাম্বার আপডেট করতে পারবেন। আর
                    যদি
                    একটিভ মেম্বার্স হয় তাহলে আগে মোবাইল নাম্বার, পরে মেম্বার নাম্বার আপডেট করলে ভালো হবে. এতে কোন
                    অসুবিধা
                    হবে না আর যদি এক্টিভ মেম্বারদের জন্য দুইটা একই সাথে আপডেট করতে যান তাহলে প্রবলেম হবে।</p>
            </div>
            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between">

                <button class="btn btn-primary" :disabled="isSubmitting" @click="handleUpdate">
                    Update
                </button>

                <div>

                    <button class="btn btn-secondary" @click="viewDialog = false">
                        Close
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
import { useStoreForm } from '@/composables/useStoreForm';

// ================= Store Form =================
const {
    form,
    errors,
    isSubmitting,
    submit,
} = useStoreForm({
    id: '',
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
    member_number: '',
    joining_date: '',


    nid_photo: null,
    money_rec_photo: null,
    photo: null,
})

const handleFile = (event, field) => {
    form[field] = event.target.files[0]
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
} = usePaginatedFetch('/apis/all-member/lists',
    { search },
    { perPage: 25 }
)

const viewDialog = ref(false);
const handleView = async (id) => {
    try {
        const resp = await axios.get(`/apis/account-member/view/${id}`)
        if (resp.data.status === true) {
            Object.assign(form, resp.data.account)

            form.nid_photo = null,
                form.money_rec_photo = null,
                form.sign = null,
                form.photo = null,
                form.din_doc = null,

                viewDialog.value = true
        }
    } catch (e) {
        console.error(e)
    }


}


const handleUpdate = async () => {
    try {
        const resp = await submit(`/apis/account-member/update/${form.id}`, 'post')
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
    const url = `/apis/printable/register-member?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
