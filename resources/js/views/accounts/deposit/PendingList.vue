<template>
    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <!-- Filter Card -->
            <v-card style="padding: 5px;">
                <div class="row">
                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-text-field v-model="filters.mobile" variant="outlined" density="compact"
                            label="Mobile / Member No:" />
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12 mb-2 p-1">
                        <v-text-field v-model="filters.trnxId" variant="outlined" density="compact" label="Trnx Id:" />
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-text-field v-model="filters.payment_method" variant="outlined" density="compact"
                            label="Payment Method:" />
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-menu v-model="startDateMenu" :close-on-content-click="false" transition="scale-transition"
                            location="bottom" offset-y>
                            <template #activator="{ props }">
                                <v-text-field v-model="filters.start_date" label="Date From"
                                    prepend-inner-icon="mdi-calendar" variant="outlined" density="comfortable" clearable
                                    readonly v-bind="props" />
                            </template>

                            <v-date-picker :max="today" v-model="filters.start_date"
                                @update:model-value="startDateMenu = false" />
                        </v-menu>
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-menu v-model="endDateMenu" :close-on-content-click="false" transition="scale-transition"
                            location="bottom" offset-y>
                            <template #activator="{ props }">
                                <v-text-field v-model="filters.end_date" label="Date To"
                                    prepend-inner-icon="mdi-calendar" variant="outlined" density="comfortable" clearable
                                    readonly v-bind="props" />
                            </template>

                            <v-date-picker :max="today" v-model="filters.end_date"
                                @update:model-value="endDateMenu = false" />
                        </v-menu>
                    </div>

                    <div class="col-lg-1 col-md-12 col-sm-12 mb-2 p-1">
                        <v-btn class="text-none text-white" color="blue-darken-4" rounded="0" variant="flat"
                            @click="fetchData">
                            Filter
                        </v-btn>
                    </div>
                </div>
            </v-card>

            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px;">
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <v-btn class="text-none text-white" color="blue-darken-4" rounded="0" variant="flat"
                            @click="approveSelected">
                            Approve Selected
                        </v-btn>

                        <div class="mt-2">
                            <!-- excel -->
                            <v-btn class="text-none text-white mr-2" color="green-darken-4" rounded="0" variant="flat"
                                @click="approveSelected">
                                Excel
                            </v-btn>
                            <!-- print -->
                            <v-btn class="text-none text-white mr-2" color="blue-darken-4" rounded="0" variant="flat"
                                @click="printTable">
                                Print
                            </v-btn>
                            <!-- refresh -->
                            <v-btn class="text-none text-white mr-2" color="red-darken-4" rounded="0" variant="flat"
                                @click="reload">
                                Reload
                            </v-btn>

                        </div>

                    </div>

                    <!-- Data Table -->
                    <div class="col-md-12 mt-2">
                        <v-data-table-server :headers="headers" :items="items" :items-length="total" :loading="loading"
                            show-select item-value="id" v-model:selected="selected" :items-per-page="perPage"
                            v-model:page="page" @update:options="onOptionsUpdate">
                            <template #item.DT_RowIndex="{ index }">
                                {{ index + 1 + (page - 1) * perPage }}
                            </template>

                            <template #item.action="{ item }">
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
                                            <a href="javascript:void(0)" class="menu-link"
                                                @click.prevent="openEditModal(item)"> <i class="fa fa-edit"></i>
                                                Edit
                                            </a>
                                        </li>

                                        <li class="menu-item">
                                            <a href="javascript:void(0)" class="menu-link" @click="approved(item.id)">✅
                                                Approve
                                            </a>
                                        </li>

                                        <li class="menu-item">
                                            <a href="javascript:void(0)" class="menu-link"
                                                @click.prevent="openViewModal(item)">👁️ View
                                            </a>
                                        </li>

                                        <li class="menu-item">
                                            <a href="javascript:void(0)" @click.prevent="handleReject(item.id)"
                                                class="menu-link">❌ Reject
                                            </a>
                                        </li>


                                        <li class="menu-item">
                                            <a href="javascript:void(0)" @click="handleDelete(item.id)"
                                                class="menu-link"><i class="fa fa-trash"></i> Delete
                                            </a>
                                        </li>





                                    </ul>
                                </v-menu>


                            </template>
                        </v-data-table-server>
                    </div>
                </div>
            </v-card>
        </div>
    </div>


    <!-- edit modal START -->
    <v-dialog max-width="700" v-model="editDialog">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-space-between align-items-center">
                    <h4>সঞ্চয় আমানত এডিট</h4>
                    <button class="btn btn-sm btn-success text-white" type="button" @click="closeEditModal"><i
                            class="fa-regular fa-circle-xmark"></i></button>
                </div>
            </div>

            <div class="card-body">
                <form @submit.prevent="handleSubmitEdit">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">আপনার মোবাইল নম্বর</label>
                                <input type="text" v-model="editForm.mobile" class="form-control">
                                <div class="error-msg" v-if="editForm.errors.has('mobile')"
                                    v-html="editForm.errors.get('mobile')" />
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">রেফেরেন্সকারীর মোবাইল</label>
                                <input type="text" v-model="editForm.reference_mobile" class="form-control">
                                <div class="error-msg" v-if="editForm.errors.has('reference_mobile')"
                                    v-html="editForm.errors.get('reference_mobile')" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">পেমেন্ট মেথড সিলেক্ট করুন</label>
                                <!-- Payment Method START -->
                                <div class="d-flex gap-3 mt-2">
                                    <div class="form-check" v-for="method in paymentMethods" :key="method.value">
                                        <input class="form-check-input" type="radio" :id="method.value"
                                            :value="method.value" v-model="editForm.paymentOption" />
                                        <label class="form-check-label" :for="method.value">
                                            {{ method.label }}
                                        </label>
                                    </div>
                                </div>
                                <div class="error-msg" v-if="editForm.errors.has('paymentOption')"
                                    v-html="editForm.errors.get('paymentOption')" />
                                <!-- Payment Method END -->
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">ট্রানজ্যাকশন আইডি</label>
                                <input type="text" v-model="editForm.tnx_id" class="form-control">
                                <div class="error-msg" v-if="editForm.errors.has('tnx_id')"
                                    v-html="editForm.errors.get('tnx_id')" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">নবায়ন ফি (টাকা)</label>
                                <input type="number" v-model="editForm.amount" class="form-control" placeholder="1000">
                                <div class="error-msg" v-if="editForm.errors.has('amount')"
                                    v-html="editForm.errors.get('amount')" />
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">পেমেন্ট গেটওয়ে ফি (টাকা)</label>
                                <input type="number" v-model="editForm.gateway_fee" class="form-control"
                                    placeholder="1000">
                                <div class="error-msg" v-if="editForm.errors.has('gateway_fee')"
                                    v-html="editForm.errors.get('gateway_fee')" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="from-group">
                                <label for="" class="form-label">মোট টাকার পরিমাণ</label>
                                <input type="number" v-model="editForm.grand_total" class="form-control"
                                    placeholder="1000">
                                <div class="error-msg" v-if="editForm.errors.has('grand_total')"
                                    v-html="editForm.errors.get('grand_total')" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="form-control btn btn-success text-white"
                                :disabled="editForm.busy">
                                <i class="fa fa-spin fa-spinner" v-if="editForm.busy"></i>
                                <i class="fas fa-paper-plane me-2" v-else></i> সাবমিট করুন
                            </button>
                        </div>
                    </div>
                </form>
            </div>


        </div>
    </v-dialog>
    <!-- edit modal END -->

    <!-- edit modal START -->
    <v-dialog max-width="700" v-model="viewDialog">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-space-between align-items-center">
                    <h4>Deposit Details</h4>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <table class="table table-bordered custom-view-table">
                            <tbody>
                                <tr>
                                    <th width="50%">Member Number</th>
                                    <td width="50%">{{ viewForm.member_number }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Name</th>
                                    <td width="50%">{{ viewForm.name }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Mobile</th>
                                    <td width="50%">{{ viewForm.mobile }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Payment Method</th>
                                    <td width="50%">{{ viewForm.paymentOption }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Amount</th>
                                    <td width="50%">{{ viewForm.amount }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Gateway fee</th>
                                    <td width="50%">{{ viewForm.gateway_fee }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Grand Total</th>
                                    <td width="50%">{{ viewForm.grand_total }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Transaction ID</th>
                                    <td width="50%">{{ viewForm.tnx_id }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Reference Mobile</th>
                                    <td width="50%">{{ viewForm.reference_mobile }}</td>
                                </tr>
                                <tr>
                                    <th width="50%">Deposit Date</th>
                                    <td width="50%">{{ viewForm.create_date }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>


            </div>

            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button type="button" class="btn btn-success text-white" @click="closeViewModal">Close</button>
                    </div>
                </div>
            </div>


        </div>
    </v-dialog>
    <!-- edit modal END -->


</template>

<script setup>
import { useEditDeposit } from '@/composables/pending-deposit/useEditDeposit'
import { useListDeposit } from '@/composables/pending-deposit/useListDeposit'
import { useViewDeposit } from '@/composables/pending-deposit/useViewDeposit'
import { useConfirmAction } from '@/composables/useConfirmAction'

// rejection or delete confirmation composable
const { confirmAndRequest } = useConfirmAction()

// edit composable
const {
    editForm,
    editDialog,
    paymentMethods,
    openEditModal,
    submitEditDeposit,
    closeEditModal,
} = useEditDeposit()

// view composable
const {
    viewForm,
    viewModalVisible,
    viewDialog,
    selectedDeposit,
    openViewModal,
    closeViewModal
} = useViewDeposit()

// list composable
const {
    today,
    filters,
    headers,
    items,
    total,
    loading,
    perPage,
    page,
    startDateMenu,
    endDateMenu,
    selected,
    fetchData,
    onOptionsUpdate,
    approveSelected,
    approved,
    reload,
    printTable,

} = useListDeposit()

fetchData()

// const handleSubmitEdit = async () => {
//     await submitEditDeposit(() => {
//         fetchData() // refresh list after successful edit
//     })
// }

const handleSubmitEdit = async () => {
    const updatedRow = await submitEditDeposit()

    if (!updatedRow) return

    const index = items.value.findIndex(
        item => item.id === updatedRow.id
    )

    if (index !== -1) {
        items.value[index] = {
            ...items.value[index],
            ...updatedRow,
        }
    }
}



// reject
const handleReject = async (id) => {
    const success = await confirmAndRequest({
        action: 'reject',
        url: `/apis/pending-deposit-reject/${id}`,
        method: 'get',
    });


    if (success) {
        items.value = items.value.filter(item => item.id != id);
    }
}

// delete
const handleDelete = async (id) => {
    const success = await confirmAndRequest({
        action: 'delete',
        url: `/apis/pending-deposit-delete/${id}`,
        method: 'get',
    });


    if (success) {
        items.value = items.value.filter(item => item.id != id);
    }
}


</script>

<style scoped>
.custom-view-table th,
td {
    padding: 10px;
    padding-left: 20px;
}
</style>
