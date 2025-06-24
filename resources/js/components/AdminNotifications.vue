<template>
    <div>
        <!--begin::Menu- wrapper-->
        <div
            class="btn btn-icon btn-active-light-primary position-relative w-30px h-30px w-md-40px h-md-40px"
            data-kt-menu-trigger="click"
            data-kt-menu-attach="parent"
            data-kt-menu-placement="bottom-end"
        >
            <div
                class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative"
            >
                <i
                    class="fa fa-solid fa-bell"
                    style="color: #545454; font-size: 20px !important"
                ></i>
                <span
                    v-show="notifications.length > 0"
                    class="badge badge-danger badge-circle fw-bolder remove_count"
                    style="
                        position: absolute;
                        height: 15px;
                        width: 15px;
                        font-size: 9px !important;
                        top: -5px;
                        right: -5px;
                        text-align: center;
                    "
                >
                    {{ notifications.length }}
                </span>
            </div>
        </div>

        <!--begin::Menu-->
        <div v-if="notifications"
            class="menu menu-sub menu-sub-dropdown menu-column w-350px w-lg-375px"
            data-kt-menu="true"
        >
            <!--begin::Heading-->
            <div
                class="d-flex justify-content-between align-items-center bgi-no-repeat rounded-top border-bottom"
            >
                <!--begin::Title-->
                <h3 class="text-dark fw-bold px-9 mt-10 mb-6">Benachrichtigungen</h3>
<!--                <button @click="readAll()" class="badge badge-light fs-8 read-btn">Read All</button>-->
                <!--end::Title-->
            </div>



            <!--end::Heading-->

            <!--begin::Tab panel-->
            <div class="tab-pane">
                <!--begin::Items-->
                <div class="scroll-y mh-325px my-5 px-8">
                    <!--begin::Item-->
                    <div
                        class="d-flex flex-stack py-4"
                        v-for="notify in notifications"
                        :key="notify"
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

					<div v-if="notifications.length == 0">
						Keine Benachrichtigungen gefunden!
					</div>
                    <!--end::Item-->
                </div>
                <!--end::Items-->
                <!--begin::View more-->
                <div class="py-3 text-center border-top">
                    <a
                        :href="
                            base_url + '/admin/notifications'
                        "
                        class="btn btn-color-gray-600 btn-active-color-primary"
                        >Alle ansehen
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr064.svg-->
                        <span class="svg-icon svg-icon-5">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                            >
                                <rect
                                    opacity="0.5"
                                    x="18"
                                    y="13"
                                    width="13"
                                    height="2"
                                    rx="1"
                                    transform="rotate(-180 18 13)"
                                    fill="black"
                                />
                                <path
                                    d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
                                    fill="black"
                                />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </a>
                </div>
                <!--end::View more-->
            </div>
            <!--end::Tab panel-->
        </div>
        <!--end::Menu-->
        <!--end::Menu wrapper-->

		<div class="alert fade" role="alert" id="notificationAlert">
			<span class="notification_message"></span>
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		</button>
		</div>


    </div>
</template>

<script>
import { Timeago } from "vue2-timeago";
import { ref, onMounted } from "vue";
import axios from 'axios';
import $ from 'jquery'

export default {
    props: ["user", "user_notifications", "base_url","audio"],
    components: {
        Timeago
    },
	data() {
		return {

		}
	},
	methods: {
		markAsRead(id){
			axios.get("/admin/notificaiton/mark-as-read/"+id).then(
                res => {
                   console.log(res)
                },
                error => {
                    console.log(error)
                }
            );
		},
        // readAll(){
        //     axios.get("/admin/notificaiton/read-all").then(
        //         res => {
        //             location.reload();
        //             console.log(res)
        //         },
        //         error => {
        //             console.log(error)
        //         }
        //     );
        // }
	},
    setup(props) {
        let notifications = ref([]);
        onMounted(() => {
            notifications.value = props.user_notifications;
        });

        Echo.private("all_admin_notification." + props.user.id).notification(
            (notification) => {
				notifications.value.unshift(notification.notification);

				$(".notification_message").html('<a class="text-dark" href="'+notification.notification.data.link+'">'+notification.notification.data.title+'</a>');

				$("#notificationAlert").fadeTo(10000, 10000).slideUp(10000, function(){
					$("#notificationAlert").slideUp(10000);
				});
            }
        );
        return {
            notifications,
        };
    },
};
</script>
<style>
	#notificationAlert{
		position: fixed;
		bottom: 30px;
		right: 30px;
		border-radius: unset;
		background: #ebebeb;
		border: 1px solid #ededed;
		color: #666666;
		height: 70px;
		z-index: 99999;
	}
	#notificationAlert button{
		background: #d5d5d5;
		border: none;
		margin: 10px;
	}
    .read-btn{
        border: none;
        margin-right: 10px;
        display: inline-block;
        position: relative;
        top: 7px;
    }
</style>
