<template lang="html">
    <v-card class="dashboard-wrapper">
        <div class="card-header">
            <h4>Admin Dashboard</h4>
            <p>Welcome,{{ auth.user.name ?? 'Boss' }} !</p>
        </div>

        <div class="card-body">
            <div class="heading">
                <div class="step-1 d-flex gap-2">
                    <h5>Website Visitor Statistics, (Total Visitor ({{ Number(dash_data.visitor ||
                        0).toLocaleString('en-IN') }}))</h5>
                    <v-btn class="text-none text-white mr-2" color="green-darken-4" rounded="0" variant="flat">
                        <i class="fa-solid fa-arrows-rotate"></i> Reload
                    </v-btn>
                </div>
                <div class="step-2">
                    <div class="dropdown">
                        <v-select v-model="selectedDays" :items="dayOptions" item-title="label" item-value="value"
                            label="Select Duration" clearable variant="outlined" density="compact" />
                    </div>
                </div>
            </div>

            <!-- dashboard content body -->
            <div class="dashboard-content">
                <div class="row">
                    <div class="col-md-12 mb-6">
                        <VisitorChart :labels="visitorLabels" :data="visitorData" :days="selectedDays ?? 30" />
                    </div>
                    <div class="col-md-12 mb-6">
                        <DepositChart :labels="depositLabels" :data="depositData" title="Deposits (First to Last)" />
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Total Members" :value="total_member" icon="fa-solid fa-user-plus"
                            color="bg-success" to="/admin-v2/dashboard" />
                    </div>
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Registered Members" :value="dash_data['member']"
                            icon="fa-solid fa-user-plus" color="bg-yellow" to="/admin-v2/dashboard" />
                    </div>
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Active Members" :value="dash_data['activeMembers']"
                            icon="fa-solid fa-vote-yea" color="bg-primary" to="/admin-v2/dashboard" />
                    </div>
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Employees" :value="dash_data['employees']"
                            icon="fa-solid fa-user-plus" color="bg-success" to="/admin-v2/dashboard" />
                    </div>
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Today\'s Visitors" :value="dash_data['todayVisitor']"
                            icon="fa-solid fa-eye" color="bg-secondary" to="/admin-v2/dashboard" />
                    </div>
                    <!-- Total Visitors -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Total Visitors" :value="dash_data['visitor']" icon="fa-solid fa-eye"
                            color="bg-secondary" to="/admin-v2/dashboard" />
                    </div>

                    <!-- 2024 Voters -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Voters-2024" :value="dash_data['voters2024']"
                            icon="fa-solid fa-vote-yea" color="bg-primary" to="/admin-v2/dashboard" />
                    </div>

                    <!-- 2025 Voters -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Voters-2025"
                            :value="dash_data['voters2025'] + dash_data['voters2024']" icon="fa-solid fa-vote-yea"
                            color="bg-primary" to="/voter/list2025/final" />
                    </div>

                    <!-- Contact Messages -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Contact Messages" :value="dash_data['contact']"
                            icon="fa-solid fa-envelope" color="bg-success" to="/contact/list" />
                    </div>

                    <!-- Notice Items -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Notice Items" :value="dash_data['notice']" icon="fa-solid fa-bullhorn"
                            color="bg-primary" to="/notice/list" />
                    </div>

                    <!-- Press Items -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Press Items" :value="dash_data['press']" icon="fa-solid fa-bullhorn"
                            color="bg-success" to="/press/list" />
                    </div>

                    <!-- Gallery Items -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Gallery Items" :value="dash_data['galleries']"
                            icon="fa-solid fa-photo-video" color="bg-yellow" to="/gallery/list" />
                    </div>

                    <!-- Download Items -->
                    <div class="col-md-3 mb-5">
                        <DashboardStatCard title="Download Items" :value="dash_data['downloads']"
                            icon="fa-solid fa-download" color="bg-yellow" to="/download/list" />
                    </div>


                </div>
            </div>

        </div>

    </v-card>
</template>
<script setup>
import DashboardStatCard from '@/components/dashboard/DashboardStatCard.vue';
import VisitorChart from '@/components/dashboard/VisitorChart.vue';
import DepositChart from '@/components/dashboard/DepositChart.vue';
import { useAuthStore } from '@/stores/auth';

// properties
const auth = useAuthStore()

const selectedDays = ref(30)

const dayOptions = [
    { label: 'Last 7 Days', value: 7 },
    { label: 'Last 10 Days', value: 10 },
    { label: 'Last 15 Days', value: 15 },
    { label: 'Last 30 Days', value: 30 },
    { label: 'Last 90 Days', value: 90 },
]

const total_member = ref(854429)

const dash_data = ref({})

const visitorLabels = ref([])
const visitorData = ref([])
const chartTitle = ref(`Website Visitor Statistics (Last ${selectedDays.value} Days)`)

// Deposit chart reactive
const depositLabels = ref([])
const depositData = ref([])

// ---------- Actions ----------
const getVisitorData = (days) => {
    axios.get('/apis/dashboard-visitor/content', { params: { days } })
        .then(resp => {
            if (resp.data.status) {
                visitorLabels.value = resp.data.labels
                visitorData.value = resp.data.totalData
                chartTitle.value = `Website Visitor Statistics (Last ${days} Days)`
            }
        })
        .catch(err => console.log(err))
}


const getDashboardContent = () => {
    axios.get('/apis/dashboard-content')
        .then(resp => {
            if (resp.data.status) {
                dash_data.value = resp.data.data_content
                // Deposit chart
                depositLabels.value = dash_data.value.totalDeposits.map(i => i.date)
                depositData.value = dash_data.value.totalDeposits.map(i => i.count)
            }
        })
        .catch(err => console.log(err))
}

// ---------- Watchers ----------
watch(selectedDays, (newDays) => {
    getVisitorData(newDays)
})

// ---------- On Mounted ----------
onMounted(() => {
    getVisitorData(selectedDays.value)
    getDashboardContent()
})


</script>
<style scoped>
.dashboard-wrapper {
    margin: 15px 10px 10px;
    padding: 0 !important;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 15px;
    border-bottom: 1px solid #ddd;
    margin-bottom: 15px;
}

.card-header p {
    font-size: 18px;
    color: red;
    font-weight: 600;
}

.card-body {
    padding: 10px 15px;
}

.card-body .heading {
    display: flex;
    justify-content: space-between;
}

.step-2 {
    width: 300px;
}
</style>
