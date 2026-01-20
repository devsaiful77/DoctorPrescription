<template>
    <!-- Menu Bar -->
    <v-navigation-drawer v-model="drawer" class="navigation__drawer">
        <div class="sidebar__header">
            <img :src="static_image_path + 'default-logo.png'" alt="Logo" />
            <div class="identity">
                <p><span class="badge rounded-pill bg-success">{{ auth.user.role }}</span></p>
            </div>
        </div>
        <!-- sidebar body -->
        <v-list dense>
            <!-- menu start -->

            <v-list-item class="">
                <router-link :to="{ name: 'admin_dashboard' }" class="custom_router_link">
                    <span class="sidebar-menu-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    Dashboard
                </router-link>
            </v-list-item>




            <v-list-item class="">
                <button type="button" @click="logoutAccount" class="custom_router_link">
                    <span class="sidebar-menu-icon">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </span>
                    Logout
                </button>
            </v-list-item>


            <!-- menu end -->
        </v-list>
        <!-- sidebar body -->
    </v-navigation-drawer>

    <!-- =========================================== header part =========================================== -->
    <v-app-bar>
        <div class="header_toggle_icon">
            <i class="fa-solid fa-bars" @click="drawer = !drawer"></i>
        </div>

        <div class="header_right_side_wrapper">

            <div class="custom_header_top_company_content">

                <v-menu>
                    <template v-slot:activator="{ props }">
                        <div class="app-bar-menu-icon">
                            <span v-bind="props">
                                <div class="d-flex justify-center">

                                    <div class="mt-2 mr-2">
                                        {{ auth.user.name }}
                                    </div>


                                    <img :src="static_image_path + 'avatar.jpg'" alt="Profile" />

                                </div>
                            </span>
                        </div>
                    </template>

                    <div class="menu-list">
                        <ul>
                            <li>
                                <a href="/admin/profile">Profile</a>
                            </li>
                            <li>
                                <button type="button" @click="logoutAccount">Logout</button>
                            </li>
                        </ul>
                    </div>
                </v-menu>
            </div>
        </div>
    </v-app-bar>
    <!-- =========================================== header part =========================================== -->


</template>

<script setup>
import { setToast } from "@/helpers/toast";
import { useAuthStore } from '@/stores/auth';
import { useRouter } from 'vue-router';
import { usePermission } from '@/composables/usePermission'
const { can } = usePermission()

// drawer state
const drawer = ref(null)
const { static_image_path } = usePaths();

const auth = useAuthStore()
const router = useRouter()

const logoutAccount = async () => {
    try {
        await auth.logout()
        setToast('success', 'Successfully Logout Account!')
        router.push({ name: 'admin_login' })
    } catch (err) {
        setToast('error', err)
        console.log(err);
    }
}
</script>

<style scoped>
.header_right_side_wrapper {
    display: flex;
    align-items: center;
}

.custom_header_top_language_content {
    padding-right: 15px;
}

.__custom__header__top__language {
    background-color: #ecedfd;
    border-radius: 30px;
    display: flex;
    align-items: center;
}

.__custom__header__top__language__english {
    font-size: 12px;
    padding: 1px 5px;
}

.__custom__header__top__language__bangla {
    font-size: 12px;
    padding: 1px 5px;
}

.language__select__active {
    background-color: #464deb;
    color: #ffffff;
    border-radius: 30px;
}

.custom_header_top_company_content {
    border-left: 1px solid #dddddd;
    text-align: center;
    padding-left: 15px;
}

p.custom-divider {
    color: #fff;
    border-bottom: 1px solid;
    margin: 7px 0;
    padding: 7px 0 7px 10px;
}

a.router-link-active.router-link-exact-active {
    background: #000;
}
</style>
