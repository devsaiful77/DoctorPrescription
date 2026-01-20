import { ref, reactive, watch } from 'vue'
import axios from 'axios'

export function usePaginatedFetch(url, initialFilters = {}, options = {}) {
    // data
    const items = ref([])
    const loading = ref(false)
    const error = ref(null)

    const {
        perPage = 15,
        page = 1,
    } = options

    // pagination
    const pagination = reactive({
        page,
        perPage,
        total: 0,
        lastPage: 1,
    })

    // filters
    const filters = reactive({
        ...initialFilters,
    })

    // fetch function
    const fetchData = async () => {
        loading.value = true
        error.value = null

        try {
            const response = await axios.get(url, {
                params: {
                    page: pagination.page,
                    perPage: pagination.perPage === 'All' ? 'all' : pagination.perPage,
                    ...filters,
                },
            })

            const res = response.data.data_list

            items.value = res.data
            pagination.total = res.total
            pagination.lastPage = res.last_page
            pagination.page = res.current_page
        } catch (err) {
            error.value = err
        } finally {
            loading.value = false
        }
    }

    // pagination helpers
    const changePage = (page) => {
        pagination.page = page
    }

    const changePerPage = (perPage) => {
        pagination.perPage = perPage
        pagination.page = 1
    }

    const resetFilters = () => {
        Object.keys(filters).forEach(key => {
            filters[key] = ''
        })
        // pagination.page = 1
        fetchData();
    }

    // auto refetch on page/perPage change
    watch(
        () => [pagination.page, pagination.perPage],
        fetchData
    )

    return {
        items,
        loading,
        error,

        filters,
        pagination,

        fetchData,
        changePage,
        changePerPage,
        resetFilters,
    }
}
