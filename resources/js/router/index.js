import AppLayout from '@/layout/AuthenticatedLayout.vue';
import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from '@/stores/auth'
import { setToast } from "@/helpers/toast";

import { toast } from "vue3-toastify";

const routes = [


    {
        path: '/',
        name: 'login',
        component: () => import('@/views/Login.vue'),
        meta: {
            title: 'Login Account'
        }
    },

    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('@/views/NotFound.vue'),
        meta: {
            title: '404 - Not Found!'
        }
    },

    {
        path: '/admin-v2/permission',
        name: 'access_block',
        component: () => import('@/views/AccessBlock.vue'),
        meta: {
            title: '403 - Access Denied!'
        }
    },

    /* ========= protected route START ========= */
    {
        path: '/admin',
        component: AppLayout,
        meta: { requiresAuth: true },
        children: [
            {
                path: 'dashboard',
                name: 'admin_dashboard',
                component: () => import('@/views/Dashboard.vue'),
                meta: {
                    title: 'Dashboard',
                }
            },

            /* ================ Account Deposite ================ */
            // {
            //     path: 'deposit-pending-list',
            //     name: 'admin_deposit_pending_list',
            //     component: () => import('@/views/accounts/deposit/PendingList.vue'),
            //     meta: {
            //         title: 'Deposit - Pending List',
            //         permissions: ['account-deposit-pending-list']
            //     }
            // },

        ]
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(){
        return {
            top: 0
        }
    }
});


// title
router.afterEach((to) => {
    document.title = to.meta.title || 'Admin Dashboard'
})


router.beforeEach(async (to) => {
    const auth = useAuthStore()

    // Wait for auth check on first load, but only once
    if (!auth.authChecked) {
        try {
            await auth.checkAuth()
        } catch (err) {
            // checkAuth action already handles this
        }
    }

    // Protect routes that require auth
    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: 'login' } // redirect to login
    }

    // Redirect authenticated users away from login page
    if (to.name === 'login' && auth.isAuthenticated) {
        return { name: 'admin_dashboard' } // redirect to dashboard
    }

    // Check for permissions
    if (to.meta.permissions && auth.isAuthenticated) {
        const userPermissions = auth.user?.permissions?.map(p => p.name) || [];
        const hasPermission = to.meta.permissions.some(p => userPermissions.includes(p));

        if (!hasPermission) {
            setToast('error', "You don't have permission to access this page.");
            return { name: 'access_block' };
        }
    }

    // Otherwise, allow navigation
})


router.afterEach(() => {
  const toastData = sessionStorage.getItem("toast");
  if (toastData) {
    try {
      const { type, message } = JSON.parse(toastData);
      if (type && message && typeof toast[type] === "function") {
        toast[type](message, {
          autoClose: 3000,
          hideProgressBar: true,
          position: toast.POSITION.TOP_RIGHT,
        });
      } else {
        toast.success(message); // fallback
      }
    } catch (e) {
      toast.success(toastData); // fallback if parsing fails
    }
    sessionStorage.removeItem("toast");
  }
});


export default router;



