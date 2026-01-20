import { useAuthStore } from '@/stores/auth'

export function usePermission() {
    const auth = useAuthStore()

    const can = (permissions = []) => {
        if (!permissions.length) return true

        // auth not ready yet
        if (!auth.user || !Array.isArray(auth.user.permissions)) {
            return false
        }

        // extract permission names
        const userPermissions = auth.user.permissions.map(p => p.name)

        return permissions.some(p => userPermissions.includes(p))
    }

    return { can }
}
