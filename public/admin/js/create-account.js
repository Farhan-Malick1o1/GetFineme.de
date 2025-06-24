//verification page stepper
$(document).ready(function () {
    var current_fs,
        next_fs,
        previous_fs,
        step = 1,
        progress = $(".progressbars").data("progress"); //fieldsets

    if (progress == 0) {
        $(".previous").hide();
    }
    if (progress == 7) {
        $(".next").hide();

    }
    $(".next").click(function () {
        $(this).attr("data-kt-indicator", "on");
        current_fs = $(".current");
        next_fs = current_fs.next();
        //send ajax submit request
        let step = current_fs.data("step");
        step = step.replace("step-", "");
        sendVerificationRequest(step, false);
    });

    $(".previous").click(function () {
        current_fs = $(".current");
        previous_fs = current_fs.prev();

        //update progress bar
        $(".completed-" + progress).removeClass("bg-primary");
        progress -= 1;
        if (progress == 0) {
            $(".previous").hide();
        } else {
            $(".next").show();
        }
        //hide the current fieldset with style
        current_fs.removeClass("current");
        //show the next fieldset
        previous_fs.addClass("current");
    });

    //click saveExit
    $(".saveExit").click(function () {
        $(this).attr("data-kt-indicator", "on");
        current_fs = $(".current");
        //send ajax submit request
        let step = current_fs.data("step");
        step = step.replace("step-", "");
        sendVerificationRequest(step, true);
    });

    $("#payment_confirm").click(function () {
        $(this).attr("data-kt-indicator", "on");
        current_fs = $(".current");
        //send ajax submit request
        let step = current_fs.data("step");
        next_fs = current_fs.next();
        step = step.replace("step-", "");
        sendVerificationRequest(step, false);
    });

    //ajax submit
    function sendVerificationRequest(step, exit) {
        // alert(step); return false;
        let current_step = step;
        // form validation
        var form = $("#kt_partner_verification_form");
        $(".with-errors").hide();
        let v_rules = {};
        let v_messages = {};
        if (step == 1) {
            v_rules = {
                category_id: {
                    required: true,
                },
            };
            v_messages = {
                category_id: {
                    required: multilang.get("category_id_required"),
                },
            };
        }
        if (step == 2) {
            v_rules = {
                name: {
                    required: true,
                },
                shop_name: {
                    required: true,
                },
                mobile: {
                    required: true,
                },
            };
            v_messages = {
                name: {
                    required: multilang.get("name_required"),
                },
                shop_name: {
                    required: multilang.get("shop_name_required"),
                },
                mobile: {
                    required: multilang.get("mobile_required"),
                },
            };
        }

        if (step == 5) {
            v_rules = {
                search_address: {
                    required: true,
                },
            };
            v_messages = {
                search_address: {
                    required: multilang.get("address_required"),
                },
            };
        }

        form.validate({
            // define validation rules
            rules: v_rules,
            messages: v_messages,
        });
        if (!form.valid()) {
            $(".next").removeAttr("data-kt-indicator");
            return;
        } else {
            setTimeout(function () {
                var formData = new FormData(
                    document.getElementById("kt_partner_verification_form")
                );
                formData.append("step", current_step);
                $.ajax({
                    type: "POST",
                    url: $("#kt_partner_verification_form").attr("action"),
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        $(".next").removeAttr("data-kt-indicator");
                        // alert(step);
                        // alert(progress);
                        if (step == 4){
                            $("#exampleModal").modal('hide');
                            $("#payment_confirm").attr("data-kt-indicator", "off");
                        }
                        if (data.success) {
                            if(data.redircet_url){
                                window.location.href = data.redircet_url;
                            }
                            if (exit) {
                                window.location.href = data.redirect;
                            }
                            if (step > 7) {
                                $(".next").hide();
                            }
                            //update progress bar
                            progress += 1;
                            $(".completed-" + progress).addClass("bg-primary");
                            //hide the current fieldset with style
                            current_fs.removeClass("current");
                            //show the next fieldset
                            next_fs.addClass("current");

                            if(progress == 3){
                                location.reload();
                            }
                            //show previous button
                            if (progress == 7) {
                                $(".next").hide();
                            }
                            $(".previous").show();
                        } else {
                            Swal.fire({
                                text: data.message,
                                icon: "error",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok!",
                                customClass: {
                                    confirmButton: "btn btn-light",
                                },
                            }).then(function () {
                                KTUtil.scrollTop();
                            });
                        }
                    },
                });
            }, 100);
        }
    }
});
