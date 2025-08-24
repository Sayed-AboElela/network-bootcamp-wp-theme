jQuery(function () {
    jQuery("form#contact-form").validate({
        invalidHandler: function (event, validator) {
            // jQuery(validator.currentForm).css('margin-bottom', '30px');
            jQuery("form .pg-form-group").css('margin-bottom', '25px');
            console.log('asdasdasd');

        },
        rules: {

            fullname: {
                required: true,
            },
            phone: {
                required: true,
                number: true,
                minlength: 10
            },
            email: {
                required: true,
                email: true
            },
            message: {
                required: true,
            },
        },
    });
    jQuery("form#register-form").validate({
        invalidHandler: function (event, validator) {
            jQuery("form .input-icon").css('margin-bottom', '35px');
        },
        rules: {

            full_name: {
                required: true,
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
            },
        },
    });
    jQuery("form#vf_cash").validate({
        invalidHandler: function (event, validator) {
            jQuery("form .input-icon").css('margin-bottom', '35px');
        },
        rules: {

            full_name: {
                required: true,
            },
            email: {
                required: true,
                email: true
            },
            vf_code: {
                required: true,
                minlength: 12,
                maxlength: 12
            },
        },
    });

    jQuery("form#reset_password-form").validate({
        invalidHandler: function (event, validator) {
            jQuery("form .input-icon").css('margin-bottom', '35px');
        },
        rules: {
            email: {
                required: true,
                email: true
            },
        },
    });

    jQuery("form#reset_password-done").validate({
        invalidHandler: function (event, validator) {
            jQuery("form .input-icon").css('margin-bottom', '35px');
        },
        rules: {
            password: {
                required: true,
            },
        },
    });

    jQuery("form#profile-form").validate({
        invalidHandler: function (event, validator) {
            jQuery("form .input-icon").css('margin-bottom', '35px');
        },
        rules: {
            full_name: {
                required: true,
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
            },
        },
    });
    jQuery("form#login-form").validate({
        invalidHandler: function (event, validator) {
            jQuery("form .input-icon").css('margin-bottom', '35px');
        },
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
            },
        },
    });
    jQuery("form#newsletter-form").validate({
        invalidHandler: function (event, validator) {
            // jQuery(validator.currentForm).css('margin-bottom', '30px');
            jQuery("form .pg-form-group").css('margin-bottom', '25px');
            console.log('asdasdasd');

        },
        rules: {

            newsletter: {
                required: true,
                email: true
            },
        },
    });

    jQuery("form#commentform").validate({
        invalidHandler: function (event, validator) {
            jQuery(validator.currentForm).css('margin-bottom', '30px');
            jQuery('.leaveComment .infoInpts').css('margin-bottom', '20px');
        },
        rules: {

            author: {
                required: true,
            },
            comment: {
                required: true,
            },
            email: {
                required: true,
                email: true
            },
        },
    });
});


