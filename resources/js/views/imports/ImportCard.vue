<template>
    <div class="card h-100 shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">{{ title }}</h5>
        </div>

        <div class="card-body">
            <p>Select the Excel/CSV file containing specific {{ heading }} data.</p>

            <label for="" class="form-label"><strong>{{ heading }} File (.xlsx, .xls, .csv)</strong></label>
            <input type="file" class="form-control" @change="handleFile" accept=".xlsx,.xls,.csv" />
        </div>

        <div class="card-footer text-end">
            <button class="btn" :class="btnClass" :disabled="isSubmitting" @click="handleSubmit">
                <i class="fas fa-upload me-2"></i>
                {{ btnText }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const props = defineProps({
    heading: String,
    title: String,
    endpoint: String,
    btnText: String,
    btnClass: String,
})

const emit = defineEmits(['completed'])

const file = ref(null)
const isSubmitting = ref(false)

const handleFile = (e) => {
    file.value = e.target.files[0]
}

const handleSubmit = async () => {
    if (!file.value) return

    const formData = new FormData()
    formData.append('file', file.value)

    isSubmitting.value = true

    try {
        const resp = await axios.post(props.endpoint, formData)
        emit('completed', resp.data)
    } catch (e) {
        emit('completed', {
            status: false,
            message: 'Upload failed'
        })
    } finally {
        isSubmitting.value = false
    }
}
</script>
