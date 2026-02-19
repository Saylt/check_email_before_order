document.addEventListener('focusout', function (event) {
    if (event.target && event.target.id === 'litecheckout_email') {
        if (event.target.value.length) {
            $.ceAjax('request', fn_url('checkout_check_email.check_email'), {
                method: 'post',
                data: {email: event.target.value},
                hidden: true
            });
        }
    }
});
