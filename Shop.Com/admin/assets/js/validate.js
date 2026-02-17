// jQuery.validator.setDefaults({
//     debug: true,
//     success: "valid",
// });

$(".myform").validate({
    rules: {
        product_name: {
            required: true,
        },
        product_img: {
            required: true,
        },
        price: {
            required: true,
        },
        'product_images[]': {
            required: true,
        }
    },
    messages: {
        product_name: "Please Enter Product Name",
        product_img: "Please Enter your Product Image",
        price: "Please Enter your Product Price",
        'product_images[]': "Please Enter your Gallery Image"

    },
    submitHandler: function (form) {
        // some other code
        // maybe disabling submit button
        // then:
        // $(form).submit();
        $('.myform').submit(validate);
    }
});