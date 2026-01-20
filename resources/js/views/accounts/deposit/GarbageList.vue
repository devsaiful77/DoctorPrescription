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
                        <div class="mt-2">
                            <!-- excel -->
                            <v-btn class="text-none text-white mr-2" color="green-darken-4" rounded="0" variant="flat">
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
                        <v-data-table-server class="custom-bordered" :headers="headers" :items="items"
                            :items-length="total" :loading="loading" :items-per-page="perPage" v-model:page="page"
                            @update:options="onOptionsUpdate">
                            <template #item.DT_RowIndex="{ index }">
                                {{ index + 1 + (page - 1) * perPage }}
                            </template>

                            <!-- Footer Slot -->

                            <template v-slot:tfoot>
                                <tr>
                                    <td colspan="5" style="text-align: right"><strong>Total Amount:</strong></td>
                                    <td>
                                        {{ totalAmount.toFixed(2) }}
                                    </td>
                                </tr>
                            </template>


                        </v-data-table-server>

                    </div>
                </div>
            </v-card>
        </div>
    </div>
</template>

<script setup>
import { useGarbageDeposit } from '@/composables/garbage-deposit/useGarbageDeposit';

const today = new Date().toISOString().substr(0, 10)
const startDateMenu = ref(false)
const endDateMenu = ref(false)

const {
    headers,
    items,
    total,
    loading,
    filters,
    selected,
    perPage,
    page,
    fetchData,
    reload,
    onOptionsUpdate,
    printTable,
    totalAmount
} = useGarbageDeposit()

onMounted(fetchData)


</script>

<style scoped>
.custom-view-table th,
td {
    padding: 10px;
    padding-left: 20px;
}

hr.v-divider.v-theme--light {
    display: none !important;
}
</style>
