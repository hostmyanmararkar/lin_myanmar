// Confirming before deleting
$('.del_prompt').click(() => {
    var conf = confirm('Are you sure?');
    if (conf === true) {
        window.location.href = $(this).attr('href');
    } else {
        return false;
    }
});

// Multiple carousel for video and image slides
$(() => {
    bootslide('#image-slides');
    bootslide('#video-slides');
});

function bootslide(elem) {
    $(elem).on('slide.bs.carousel', function (e) {
        var $e = $(e.relatedTarget);
        var idx = $e.index();
        var itemsPerSlide = 5;
        var totalItems = $(elem + ' .carousel-item').length;

        if (idx >= totalItems - (itemsPerSlide - 1)) {
            var it = itemsPerSlide - (totalItems - idx);
            for (var i = 0; i < it; i++) {
                // append slides to end
                if (e.direction == "left") {
                    $(elem + ' .carousel-item').eq(i).appendTo(elem + ' .carousel-inner');
                } else {
                    $(elem + ' .carousel-item').eq(0).appendTo(elem + ' .carousel-inner');
                }
            }
        }
    });
}