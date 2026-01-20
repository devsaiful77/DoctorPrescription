<template lang="html">
    <Breadcrumb title="References" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">

            <!-- Table Card -->
            <v-card style="padding: 5px; margin-top: 15px; margin-bottom: 15px;">
                <div class="row">
                    <div class="col-lg-2 col-md-6 col-sm-12 mb-2 p-1">
                        <v-menu v-model="startDateMenu" :close-on-content-click="false" transition="scale-transition"
                            location="bottom" offset-y>
                            <template #activator="{ props }">
                                <v-text-field v-model="filters.start_date" label="Date From"
                                    prepend-inner-icon="mdi-calendar" variant="outlined" density="comfortable" clearable
                                    readonly v-bind="props" />
                            </template>

                            <v-date-picker v-model="filters.start_date" @update:model-value="startDateMenu = false" />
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

                            <v-date-picker v-model="filters.end_date" @update:model-value="endDateMenu = false" />
                        </v-menu>
                    </div>

                    <div class="col-lg-1 col-md-12 col-sm-12 mb-2 p-1">
                        <v-btn class="text-none text-white" color="blue-darken-4" rounded="0" variant="flat"
                            @click="fetchData">
                            Filter
                        </v-btn>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p style="font-size: 18px;"><b>Acronyms:</b> (i) D.Point = Referral points earned by updating
                            members wih
                            Deposit, (ii)
                            S.Point =
                            Referral points
                            earned by selling DMCSL shares to members, (iii) T.Point = Total referral point summing D-
                            and S-Points;
                            (iv)
                            U.Point = Unused referral point available for taking FSL loan.
                        </p>
                    </div>
                </div>
            </v-card>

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
                                <th class="text-center">SL</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th class="text-nowrap">Member No.</th>
                                <th>DIN</th>
                                <th>D.Point</th>
                                <th>S.Point</th>
                                <th>T.Point</th>
                                <th>U.Point</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loading State with Vuetify Spinner -->
                            <tr v-if="loading">
                                <td colspan="10" class="text-center py-4">
                                    <v-progress-linear indeterminate color="primary" size="30"></v-progress-linear>
                                    Loading...
                                </td>
                            </tr>

                            <!-- No Data -->
                            <tr v-else-if="!items.length">
                                <td colspan="10" class="text-center py-4">
                                    No records found.
                                </td>
                            </tr>

                            <!-- Data Rows -->
                            <tr v-else v-for="(item, index) in items" :key="item.id || index">
                                <td>
                                    <router-link
                                        :to="{ name: 'admin_references_view', params: { mobile: item.mobile } }"
                                        class="btn btn-success">View</router-link>
                                </td>
                                <td>{{ index + 1 }}</td>
                                <td>{{ item.name }}</td>
                                <td>{{ item.mobile }}</td>
                                <td>{{ item.member_number }}</td>
                                <td>{{ item.din }}</td>
                                <td>{{ item.deposit_amount ? Number(item.deposit_amount).toLocaleString('en-US') : '0'
                                }}
                                </td>
                                <td>{{ item.share_amount ? Number(item.share_amount).toLocaleString('en-US') : '0'
                                }}
                                </td>
                                <td>{{
                                    (
                                        (Number(item.share_amount) || 0) +
                                        (Number(item.deposit_amount) || 0)
                                    ).toLocaleString('en-US')
                                }}</td>
                                <td>
                                    {{
                                        (
                                            (Number(item.share_amount) || 0) +
                                            (Number(item.deposit_amount) || 0) -
                                            (Number(item.used_amount) || 0)
                                        ).toLocaleString('en-US')
                                    }}
                                </td>
                            </tr>

                            <tr class="bg-light fw-bold">
                                <td colspan="6" class="text-end">Total</td>

                                <!-- D.Point -->
                                <td>
                                    {{ totalDeposit.toLocaleString('en-US') }}
                                </td>

                                <!-- S.Point -->
                                <td>
                                    {{ totalShare.toLocaleString('en-US') }}
                                </td>
                                <td colspan="2"></td>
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

</template>
<script setup>
import BasePagination from '@/components/common/BasePagination.vue';
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { useMainMember } from '@/composables/members/useMainMember';
import { usePaginatedFetch } from '@/composables/usePaginatedFetch';

const startDateMenu = ref(false);
const endDateMenu = ref(false);

const search = ref('');
const { printTable } = useMainMember()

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
} = usePaginatedFetch('/apis/reference/data',
    { search },
    { perPage: 25 }
)


const totalDeposit = computed(() =>
    items.value.reduce((sum, item) => {
        return sum + (Number(item.deposit_amount) || 0)
    }, 0)
)

const totalShare = computed(() =>
    items.value.reduce((sum, item) => {
        return sum + (Number(item.share_amount) || 0)
    }, 0)
)



// print
const printPage = ref(50);
const handlePrint = () => {
    const url = `/apis/printable/referral?perPage=${printPage.value}`;
    window.open(url, '_blank');
}

onMounted(() => {
    fetchData()
})

</script>
