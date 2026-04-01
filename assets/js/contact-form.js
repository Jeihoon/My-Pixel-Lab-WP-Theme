jQuery(document).ready(function($) {
    $('.mypixellab-contact-form').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);
        var formData = form.serialize();

        $.post(mypixellab_ajax.ajax_url, {
            action: 'mypixellab_submit_contact_form',
            data: formData
        }, function(response) {
            var message = response.data.message || 'Something went wrong.';
            form.next('.form-response').html(message);

            if (response.success) {
                form[0].reset();
            }
        });
    });
});
