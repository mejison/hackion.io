require('./../../vendor/prism/prism.js')
require('./../../vendor/prism/line-numbers.js')
require('./../../vendor/prism/prism-live.js')
require('./../../vendor/drag-auto-scroll.js')

// Lesson Countdown
const countdownCanvas = document.getElementById('countdown-canvas');
const countdownTime = document.getElementById('countdown-time');

function msToMinutesAndSeconds(ms) {
    var minutes = Math.floor(ms / 60000);
    var seconds = ((ms % 60000) / 1000).toFixed(0);
    return (
        seconds == 60 ?
            (minutes + 1) + ":00" :
            minutes + ":" + (seconds < 10 ? "0" : "") + seconds
    );
}

new CanvasCircularCountdown(countdownCanvas, {
    duration: window.lesson.duration * 1000,
    radius: 16,
    clockwise: true,
    progressBarWidth: 4,
    progressBarOffset: 0,
    circleBackgroundColor: 'transparent',
    emptyProgressBarBackgroundColor: '#8040f5',
    filledProgressBarBackgroundColor: '#4B3B60',
    showCaption: false
}, (percentage, time, instance) => {
    countdownTime.innerHTML = msToMinutesAndSeconds(time.remaining);
    window.lesson.secondsRemaining = Math.round(time.remaining / 1000);
    if (percentage == 0) {
        Livewire.dispatch('alert', {
            data: {
                message: window.AppConfig.messages.lesson_time_expired,
                type: 'danger',
                title: 'OOOPS!'
            }
        });
        setTimeout(() => {
            Livewire.dispatch('lesson-time-expired');
        }, 5000)
    }
}).start();


// Tooltips
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));


// Zones
let zones = document.querySelectorAll('.draggable-zone__item');

let dragAndDropAnswers = {};

window.onDragStart = function (event) {
    event.dataTransfer.setData('text/plain', event.target.id);
    event.target.classList.add('dragging');
}

window.onDragEnd = function (event) {
    event.target.classList.remove('dragging');

    zones.forEach(function (zone) {
        zone.classList.remove('over');
    });
}

window.onDragOver = function (event) {
    event.preventDefault();
    event.target.classList.add('over');
}

window.onDragLeave = function (event) {
    event.preventDefault();
    event.target.classList.remove('over');
}

window.onDrop = function (event) {
    event.preventDefault();
    const id = event.dataTransfer.getData('text');
    const draggableElement = document.getElementById(id);

    let dropzone = event.target;

    dragAndDropAnswers['a' + $(event.target).parent().prev().text().trim()] = $(draggableElement).text().trim();

    window.Livewire.dispatchTo('frontend.lessons.current-question', 'answers-updated', [dragAndDropAnswers])
    console.log('current-question', 'answers-updated', [dragAndDropAnswers])

    if (event.target.classList.contains("draggable-options__option")) {
        dropzone = event.target.parentElement;

        if (draggableElement.parentElement.classList.contains("draggable-options__holder")) {
            // prevent adding new option into filled area
            return
        }

        // swap me if the drag source has an option
        if (draggableElement.parentElement.classList.contains("draggable-zone")) {
            const firstOption = dropzone.children[0];
            draggableElement.parentElement.appendChild(firstOption);
        }
    }

    dropzone.appendChild(draggableElement);
    dropzone.classList.remove('over');
    dropzone.classList.add('filled');

    draggableElement.parentElement.classList.remove("filled");
    event.dataTransfer.clearData();
}

$(document).on('input', '#code-editor', function () {
    Livewire.dispatchTo('frontend.lessons.current-question', 'answers-updated', [[$(this).val()]])
});

window.addEventListener('questionChanged', event => {
    if ($('#editor-container').find('#prism-container').length) {
        $('#prism-container').appendTo($('body'));
        $('#prism-container').hide();
    }

    setTimeout(
        () => {
            if ($('#editor-container').length) {
                $('#prism-container').appendTo($('#editor-container'));
                $('#prism-container').show();
            }
        },
        500
    );
})
