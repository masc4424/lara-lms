'use strict';

$(function () {
    $('[data-end_time]').each(function () {
        const $el = $(this);
        const endTime = new Date($el.data('end_time')).getTime();
        const $countdown = $el.find('.countdown-text');

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = endTime - now;

            if (distance <= 0) {
                $countdown.text('Expired');
                clearInterval(timer);
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            $countdown.text(`Expires in ${days}d ${hours}h ${minutes}m ${seconds}s`);
        }

        updateCountdown();
        const timer = setInterval(updateCountdown, 1000);
    });
});
