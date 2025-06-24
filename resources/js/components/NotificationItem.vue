<template>
    <div v-if="notifications">
       <!--begin::Menu-->
        <div>
            <!--begin::Heading-->
            <div
                class="d-flex flex-column bgi-no-repeat rounded-top border-bottom"
            >
                <!--begin::Title-->
                <h3 class="text-dark fw-bold px-9 mt-10 mb-6">Alle Benachrichtigungen</h3>
                <!--end::Title-->
            </div>
            <!--end::Heading-->

            <!--begin::Tab panel-->
            <div class="">
                <!--begin::Items-->
                <div class="scroll-y mh-700px my-5 px-8">
                    <!--begin::Item-->
                    <div
                        v-for="notify in notifications"
                        :key="notify"
                        :class="`d-flex flex-stack py-4 ${notify.read_at != null ? '' : 'bg-light-dark'} p-5`"
                    >
                        <!--begin::Section-->
                        <div class="d-flex align-items-center">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-35px me-4">
                                <span class="symbol-label bg-light-primary">
                                    <!--begin::Svg Icon | path: icons/duotune/technology/teh008.svg-->
                                    <span
                                        class="svg-icon svg-icon-2 svg-icon-primary"
                                    >
                                        <i class="fa fa-solid fa-bell"></i>
                                    </span>
                                    <!--end::Svg Icon-->
                                </span>
                            </div>
                            <!--end::Symbol-->
                            <!--begin::Title-->
                            <div class="mb-0 me-2">
                                <a	@click="markAsRead(notify.id)"
                                    :href="notify.data.link"
                                    class="fs-6 text-gray-800 text-hover-primary"
                                    v-html="notify.data.title"
                                ></a>
                            </div>
                            <!--end::Title-->
                        </div>
                        <!--end::Section-->
                        <!--begin::Label-->
                        <span class="badge badge-light fs-8">
                            <Timeago locale="de" :datetime="notify.data.created_at" long />
                        </span>
                        <!--end::Label-->
                    </div>

                    <!--end::Item-->

                    <div class="d-flex flex-stack py-4 p-5" v-if="notifications.length == 0">
                        <p>Keine Benachrichtigungen gefunden!</p>
                    </div>
                </div>
                <!--end::Items-->
            </div>
            <!--end::Tab panel-->
        </div>
        <!--end::Menu-->
    </div>

</template>

<script>
import { Timeago } from "vue2-timeago";
import { ref, onMounted } from "vue";
import axios from 'axios';

export default {
    props: ["user", "user_notifications", "base_url"],
    components: {
        Timeago,
    },
	methods: {
		markAsRead(id){
			axios.get('/'+this.user.role_name+"/notificaiton/mark-as-read/"+id).then(
                res => {
                   console.log(res)
                },
                error => {
                    console.log(error)
                }
            );
		}
	},
    setup(props) {
        let notifications = ref([]);
        onMounted(() => {
            notifications.value = props.user_notifications;
        });
        Echo.private("all_notification." + props.user.id).notification(
            (notification) => {
                console.log(notification);
                notifications.value.unshift(notification.notification);
            }
        );
        return {
            notifications,
        };
    },
};
</script>
