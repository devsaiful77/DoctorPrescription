// stores/auth.js
import axios from "axios";
import { defineStore } from "pinia";

// Helper function to compute and attach permissions
function processUserPermissions(user) {
    if (!user) return null;

    let all_permissions = [];
    if (user.roles && Array.isArray(user.roles)) {
        user.roles.forEach(role => {
            if (role.permissions && Array.isArray(role.permissions)) {
                all_permissions = [...all_permissions, ...role.permissions];
            }
        });
    }
    // Use a Map to get unique permissions based on permission name.
    user.permissions = [...new Map(all_permissions.map(item => [item['name'], item])).values()];
    return user;
}

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        isAuthenticated: false,
        authChecked: false,
    }),

    actions: {
        async login(email, password) {
            try {
                const res = await axios.post('/apis/login', { email, password })
                if (res.data.status) {
                    this.user = processUserPermissions(res.data.user);
                    this.isAuthenticated = true
                }
                return res.data
            } catch (err) {
                this.logout()
                return err.response.data
            }
        },
        async logout() {
            await axios.post('/apis/logout')
            this.user = null
            this.isAuthenticated = false
        },


        async checkAuth() {
            try {
                const res = await axios.get('/apis/user')
                if (res.data.status) {
                    this.user = processUserPermissions(res.data.user);
                    this.isAuthenticated = true
                } else {
                    this.isAuthenticated = false
                }
            } catch {
                this.isAuthenticated = false
            } finally {
                this.authChecked = true
            }
        }

    }


});
