if (document.getElementById('hero-typing-text')) {
    class TextScramble {
        constructor(el) {
            this.el = el;
            this.chars = "!<>-_\\/[]{}—=+*^?#________";
            this.update = this.update.bind(this);
        }

        setText(newText) {
            const oldText = this.el.innerText;
            const length = Math.max(oldText.length, newText.length);
            const promise = new Promise((resolve) => (this.resolve = resolve));
            this.queue = [];
            for (let i = 0; i < length; i++) {
                const from = oldText[i] || "";
                const to = newText[i] || "";
                const start = Math.floor(Math.random() * 40);
                const end = start + Math.floor(Math.random() * 40);
                this.queue.push({from, to, start, end});
            }
            cancelAnimationFrame(this.frameRequest);
            this.frame = 0;
            this.update();
            return promise;
        }

        update() {
            let output = "";
            let complete = 0;
            for (let i = 0, n = this.queue.length; i < n; i++) {
                let {from, to, start, end, char} = this.queue[i];
                if (this.frame >= end) {
                    complete++;
                    output += to;
                } else if (this.frame >= start) {
                    if (!char || Math.random() < 0.1) {
                        char = this.randomChar();
                        this.queue[i].char = char;
                    }
                    output += `<span class="dud">${char}</span>`;
                } else {
                    output += from;
                }
            }
            this.el.innerHTML = output;
            if (complete === this.queue.length) {
                this.resolve();
            } else {
                this.frameRequest = requestAnimationFrame(this.update);
                this.frame++;
            }
        }

        randomChar() {
            return this.chars[Math.floor(Math.random() * this.chars.length)];
        }
    }

    const phrases = [
        "Hacking web",
        "Sistemas operativos",
        "Pentesting",
        "Scripting"
    ];

    const el = document.querySelector("#hero-typing-text");
    const fx = new TextScramble(el);

    let counter = 0;
    const next = () => {
        fx.setText(phrases[counter]).then(() => {
            setTimeout(next, 3000);
        });
        counter = (counter + 1) % phrases.length;
    };

    next();
}

// Pricing Plan Switch
if (document.querySelector('.radio-switch-pricing')) {
    const pricingSwitch = document.querySelector('.radio-switch-pricing');
    const pricingSwitchAnnually = document.getElementById('radio-1');
    const pricingSwitchMonthly = document.getElementById('radio-2');
    const pricingAnnually = document.querySelector('.pricing-annually');
    const pricingMonthly = document.querySelector('.pricing-monthly');

    pricingSwitch.onclick = () => {
        if (pricingSwitchAnnually.checked) {
            pricingMonthly.classList.add('d-none');
            pricingAnnually.classList.remove('d-none');
        }

        if (pricingSwitchMonthly.checked) {
            pricingAnnually.classList.add('d-none');
            pricingMonthly.classList.remove('d-none');
        }
    }
}


if (document.getElementById('learning-activity-canvas')) {
    // Chartjs: Learning Activity
    Chart.defaults.borderColor = '#4B3B60';
    Chart.defaults.font.size = 12;
    Chart.defaults.font.family = "'Open Sans', sans-serif";

    const learningActivityData = {
        type: 'line',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [{
                label: 'Exp Points',
                fill: false,
                lineTension: 0,
                borderWidth: 4,
                backgroundColor: "#00fe5b",
                borderColor: "#00fe5b",
                borderCapStyle: 'butt',
                borderDashOffset: 0.0,
                borderJoinStyle: 'bevel',
                pointRadius: 6,
                pointBorderWidth: 6,
                pointBackgroundColor: "#fff",
                pointHoverRadius: 5,
                pointHoverBackgroundColor: "#fff",
                pointHoverBorderColor: "#00fe5b",
                pointHoverBorderWidth: 5,
                pointHitRadius: 10,
                data: [300, 440, 270, 367, 562, 420, 468, 290, 444, 343, 420, 592],
                spanGaps: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    titleMarginBottom: 4,
                    displayColors: false,
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#A59CAE',
                        beginAtZero: true,
                    },
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#A59CAE',
                        beginAtZero: true
                    }
                }
            }
        }
    };

    const learningActivityChartEl = document.getElementById('learning-activity-canvas');
    const learningActivityChart = new Chart(learningActivityChartEl, learningActivityData);
}


function displayErrors(errors, prefix) {
    prefix = prefix || '';
    $.each(errors, function (key, value) {
        var inputId = '#' + prefix + key;
        var errorId = '#' + prefix + key + 'Error';

        // Display error message below the input
        $(errorId).text(value).show();

        // Add Bootstrap 'is-invalid' class to the input field
        $(inputId).addClass('is-invalid');
    });
}

window.displayErrors = displayErrors;

$('[data-favourite]').on('click', function () {
    const removeElement = $(this).data('remove');
    const that = $(this);

    $.ajax({
        data: {
            parent: $(this).data('parent'),
            id: $(this).data('id')
        },
        url: window.AppConfig.favouritesToggleUrl,
        success: (response) => {
            if (removeElement) {
                that.closest('.card').remove();
            } else {
                that.toggleClass('btn-danger');
                that.toggleClass(that.data('active-class'))

                if (that.data('type') === 'text') {
                    that.text(!that.hasClass('btn-danger') ? that.data('active-text') : that.data('default-text'))
                }
            }
        }
    })
});

$(document).ready(function () {
    const query = new URLSearchParams(window.location.search);
    if (query.get('verified')) {
        window.history.replaceState({}, '', '/');
        setTimeout(() => {
            Livewire.dispatch('alert', {
                data: {
                    message: "{{ __('notifications.you_have_successfully_confirmed_your_email') }}",
                    type: 'success',
                }
            })
        })
    }
});
