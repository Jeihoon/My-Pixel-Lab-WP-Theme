jQuery(document).ready(function($) {
    // YouTube/Vimeo Lightbox
    $('.video-popup').on('click', function(e) {
        e.preventDefault();
        const videoUrl = $(this).attr('href');

        if (typeof basicLightbox !== 'undefined') {
            const instance = basicLightbox.create(`
                <div class="video-popup-wrap">
                    <span class="video-close">&times;</span>
                    <iframe 
                        src="${videoUrl}?autoplay=1" 
                        frameborder="0" 
                        allowfullscreen 
                        allow="autoplay" 
                        style="width:90vw; height:50vw; max-width:1280px; max-height:720px;">
                    </iframe>
                </div>
            `);
            instance.show();

            // Close icon handler
            $(document).on('click', '.video-close', function() {
                instance.close();
            });
        }
    });

    // Self-hosted video
    $('.self-hosted-trigger').on('click', function(e) {
        e.preventDefault();
        const videoSrc = $(this).data('video-src');

        if (typeof basicLightbox !== 'undefined') {
            const instance = basicLightbox.create(`
                <div class="video-popup-wrap">
                    <span class="video-close">&times;</span>
                    <video 
                        controls autoplay 
                        style="width:90vw; height:auto; max-width:1280px; border-radius: 10px;">
                        <source src="${videoSrc}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            `);
            instance.show();

            // Close icon handler
            $(document).on('click', '.video-close', function() {
                instance.close();
            });
        }
    });
});
