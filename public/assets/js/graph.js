/*
| UPTIME CHART (components/why-choose.blade.php, home page)
| Draws the "uptime" line chart on <canvas id="uptimeChart">. The data points are
| defined below in this file (illustrative, not live monitoring data).
| Styles: public/assets/css/why-choose.css.
*/
document.addEventListener("DOMContentLoaded", function () {

    const canvas = document.getElementById("uptimeChart");

    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    const uptimeData = [
        98.72,
        98.85,
        98.81,
        99.02,
        99.48,
        99.72,
        99.68
    ];

    const labels = [
        "Mon",
        "Tue",
        "Wed",
        "Thu",
        "Fri",
        "Sat",
        "Sun"
    ];

    const gradient = ctx.createLinearGradient(
        0,
        0,
        0,
        180
    );

    gradient.addColorStop(
        0,
        "rgba(19, 139, 234, 0.12)"
    );

    gradient.addColorStop(
        1,
        "rgba(19, 139, 234, 0)"
    );


    new Chart(ctx, {

        type: "line",

        data: {

            labels: labels,

            datasets: [

                {
                    label: "Uptime",

                    data: uptimeData,

                    borderColor: "#138bea",

                    backgroundColor: gradient,

                    borderWidth: 2.5,

                    fill: true,

                    tension: 0.35,

                    pointRadius: 3,

                    pointHoverRadius: 6,

                    pointBackgroundColor: "#ffffff",

                    pointBorderColor: "#138bea",

                    pointBorderWidth: 2,

                    pointHoverBackgroundColor: "#138bea",

                    pointHoverBorderColor: "#ffffff",

                    pointHoverBorderWidth: 3
                }

            ]
        },


        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {

                mode: "index",

                intersect: false
            },


            plugins: {

                legend: {

                    display: false
                },


                tooltip: {

                    enabled: true,

                    backgroundColor: "#071a3a",

                    titleColor: "#ffffff",

                    bodyColor: "#ffffff",

                    borderColor: "#e2e8f0",

                    borderWidth: 1,

                    padding: 12,

                    displayColors: false,

                    cornerRadius: 8,

                    callbacks: {

                        title: function (items) {

                            return items[0].label;

                        },

                        label: function (context) {

                            return " Uptime: "
                                + context.parsed.y.toFixed(2)
                                + "%";

                        }
                    }
                }
            },


            scales: {

                x: {

                    grid: {

                        display: false
                    },

                    border: {

                        display: false
                    },

                    ticks: {

                        color: "#71839c",

                        font: {

                            size: 11
                        }
                    }
                },


                y: {

                    min: 97,

                    max: 100,

                    ticks: {

                        stepSize: 1,

                        color: "#71839c",

                        font: {

                            size: 11
                        },

                        callback: function (value) {

                            return value + "%";

                        }
                    },

                    grid: {

                        color: "#edf1f5",

                        drawTicks: false
                    },

                    border: {

                        display: false
                    }
                }
            },


            animation: {

                duration: 900,

                easing: "easeOutQuart"
            }
        }
    });

});