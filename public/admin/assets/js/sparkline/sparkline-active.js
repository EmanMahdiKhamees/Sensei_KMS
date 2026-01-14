(function ($) {
    "use strict";

    const baseOptions = {
        type: 'bar',
        height: 36,
        barWidth: 2,
        barSpacing: 1,
        chartRangeClip: false // 👈 الحل السحري

    };

    if ($('.sparkline-bar-stats1')[0]) {
        $('.sparkline-bar-stats1').sparkline('html', {
            ...baseOptions,
            barColor: '#00c292'
        });
    }

    if ($('.sparkline-bar-stats2')[0]) {
        $('.sparkline-bar-stats2').sparkline('html', {
            ...baseOptions,
            barColor: '#fb9678'
        });
    }

    if ($('.sparkline-bar-stats3')[0]) {
        $('.sparkline-bar-stats3').sparkline('html', {
            ...baseOptions,
            barColor: '#01c0c8'
        });
    }

    if ($('.sparkline-bar-stats4')[0]) {
        $('.sparkline-bar-stats4').sparkline('html', {
            ...baseOptions,
            barColor: '#ab8ce4'
        });
    }

    if ($('.sparkline-bar-stats5')[0]) {
        $('.sparkline-bar-stats5').sparkline('html', {
            ...baseOptions,
            barColor: '#f59e0b'
        });
    }

})(jQuery);
