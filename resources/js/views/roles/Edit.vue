<template lang="html">
    <Breadcrumb title="Edit Role" buttonText="Back Roles" :buttonLink="{ name: 'admin_roles' }" buttonIcon="list" />

    <div class="main-content-wrapper mt-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-8">
                    <v-card style="padding: 5px; margin: 15px 0px;">
                        <form @submit.prevent="handleSubmit">
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Role Name -->
                                    <div class="form-group">
                                        <label for="">Role Name:</label>
                                        <input type="text" class="form-control" v-model="form.name" required>
                                        <div v-if="errors.name" class="error-msg">{{ errors.name }}</div>
                                    </div>

                                    <!-- Permissions -->
                                    <div class="form-group mt-4">
                                        <label>Assign Permissions:</label>
                                        <div class="row">
                                            <div v-for="(groupPermissions, groupName) in groupedPermissions"
                                                :key="groupName" class="mb-3 col-md-4">
                                                <div class="d-flex align-items-center mb-1">
                                                    <input type="checkbox" :id="groupName + '-group'"
                                                        :checked="isGroupSelected(groupName)"
                                                        @change="toggleGroup(groupName, $event.target.checked)">
                                                    <label :for="groupName + '-group'"
                                                        class="ms-2 fw-bold text-primary">{{ groupName }}</label>
                                                </div>

                                                <div class="ms-4">
                                                    <div v-for="perm in groupPermissions" :key="perm.id"
                                                        class="form-check">
                                                        <input type="checkbox" class="form-check-input"
                                                            :id="'perm-' + perm.id" :value="perm.id"
                                                            v-model="form.permissions">
                                                        <label :for="'perm-' + perm.id" class="form-check-label">
                                                            {{ perm.name }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="errors.permissions" class="error-msg">{{ errors.permissions }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-12">
                                    <v-btn type="submit" class="text-none text-white mr-2" color="blue-darken-4"
                                        rounded="0" variant="flat" :disabled="isSubmitting" :loading="isSubmitting">
                                        Update
                                    </v-btn>
                                </div>
                            </div>
                        </form>
                    </v-card>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import Breadcrumb from '@/components/common/Breadcrumb.vue';
import { setToast } from "@/helpers/toast";
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const route = useRoute();

// Form state
const form = reactive({
    name: '',
    permissions: [],
});
const errors = reactive({});
const isSubmitting = ref(false);


// State for permissions
const allPermissions = ref([])

// Load role + permissions with one API
const loadRoleAndPermissions = async () => {
    try {
        const resp = await axios.get(`/apis/role/edit/${route.params.id}`)
        if (resp.data.status) {
            form.name = resp.data.role.name
            form.permissions = resp.data.role.permissions.map(p => p.id)
            allPermissions.value = resp.data.permissions
        }
    } catch (e) {
        console.error(e)
    }
}


const groupedPermissions = computed(() => {
    const groups = {}

    allPermissions.value.forEach(p => {
        const parts = p.name.split('-')

        // last part is action
        const action = parts.pop()

        // rest is group name
        const group = parts.join('-')

        if (!groups[group]) groups[group] = []
        groups[group].push(p)
    })


    return groups
})




// Check if group selected
const isGroupSelected = (groupName) => {
    const perms = groupedPermissions.value[groupName].map(p => p.id)
    return perms.every(id => form.permissions.includes(id))
}

// Toggle group
const toggleGroup = (groupName, checked) => {
    const perms = groupedPermissions.value[groupName].map(p => p.id)
    if (checked) {
        perms.forEach(id => { if (!form.permissions.includes(id)) form.permissions.push(id) })
    } else {
        form.permissions = form.permissions.filter(id => !perms.includes(id))
    }
}

const clearErrors = () => {
    for (const key in errors) {
        delete errors[key];
    }
};

// Submit updated role
const handleSubmit = async () => {
    isSubmitting.value = true;
    clearErrors();
    try {
        const resp = await axios.post(`/apis/role/update/${route.params.id}`, form);
        if (resp.data && resp.data.status) {
            setToast('success', resp.data.message);
            router.push({ name: 'admin_roles' });
        }
    } catch (e) {
        if (e.response && e.response.status === 422) {
            const respErrors = e.response.data.errors;
            if (respErrors) {
                for (const key in respErrors) {
                    errors[key] = respErrors[key].join(' ');
                }
            }
        } else {
            setToast('error', e.response?.data?.message || 'An unexpected error occurred.');
            console.error(e);
        }
    } finally {
        isSubmitting.value = false;
    }
}

onMounted(() => {
    loadRoleAndPermissions()
})
</script>

<style scoped>
.ms-2 {
    margin-left: 8px;
}

.ms-4 {
    margin-left: 16px;
}

.fw-bold {
    font-weight: 600;
}

.text-primary {
    color: #1976d2;
}
</style>
