jQuery(document).ready(function () {
    jQuery('body').on('click','.like-button', function (e) {
        e.preventDefault();
        let el = jQuery(this);
        let post_id = el.data('post-id');
        let user_id = el.data('user-id');
        jQuery.ajax({
            url: ls_ajax.ls_ajaxurl,
            type: 'POST',
            dataType: 'JSON',
            data: {
                action: 'wp_ls_like_post',
                post_id: post_id,
                user_id: user_id,
                _nonce: ls_ajax._ls_nonce
            },
            success: function (response) {
                if (response) {
                    jQuery.toast({
                        text: response.message,
                        icon: 'success',
                        loader: true,        // Change it to false to disable loader
                        position: 'top-left',
                        bgColor: '#2ed573',
                        textColor: 'white',
                        textAlign: 'right',
                        loaderBg: '#7bed9f',  // To change the background
                        allowToastClose: false
                    });
                    jQuery('.like-counter').text(response.like_number);
                    el.removeClass('like-button').addClass('unlike-button');
                }
            },
            error: function (error) {
                if (error) {
                    /* alert(error.responseJSON.message);*/
                    jQuery.toast({
                        /*    heading: 'خطا',*/
                        text: error.responseJSON.message,
                        icon: 'error',
                        loader: true,        // Change it to false to disable loader
                        position: 'top-left',
                        bgColor: '#ff4757',
                        textColor: 'white',
                        textAlign: 'right',
                        loaderBg: '#ff6b81', // To change the background
                        allowToastClose: false
                    })
                }
            }

        })
    })
    jQuery('body').on('click','.unlike-button', function (e) {
    /*    alert('unlike');*/
        e.preventDefault();
        let el = jQuery(this);
        let post_id = el.data('post-id');
        let user_id = el.data('user-id');
        jQuery.ajax({
            url: ls_ajax.ls_ajaxurl,
            type: 'POST',
            dataType: 'JSON',
            data: {
                action: 'wp_ls_unlike_post',
                post_id: post_id,
                user_id: user_id,
                _nonce: ls_ajax._ls_nonce
            },
            success: function (response) {
                if (response) {
                    jQuery.toast({
                        text: response.message,
                        icon: 'success',
                        loader: true,        // Change it to false to disable loader
                        position: 'top-left',
                        bgColor: '#2ed573',
                        textColor: 'white',
                        textAlign: 'right',
                        loaderBg: '#7bed9f',  // To change the background
                        allowToastClose: false
                    });
                    jQuery('.like-counter').text(response.like_number);
                    el.removeClass('unlike-button').addClass('like-button');
                }
            },
            error: function (error) {
                if (error) {
                    /* alert(error.responseJSON.message);*/
                    jQuery.toast({
                        /*    heading: 'خطا',*/
                        text: error.responseJSON.message,
                        icon: 'error',
                        loader: true,        // Change it to false to disable loader
                        position: 'top-left',
                        bgColor: '#ff4757',
                        textColor: 'white',
                        textAlign: 'right',
                        loaderBg: '#ff6b81', // To change the background
                        allowToastClose: false
                    })
                }
            }

        })
    })
})