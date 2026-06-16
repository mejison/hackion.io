import {XM_Hexagon} from './xm_hexagon.min.js';

const app = {
    existsInDOM: function (selector) {
        return document.body.querySelectorAll(selector).length;
    },
    plugins: {
        createHexagon: function (options) {
            if (app.existsInDOM(options.container) || typeof options.containerElement !== 'undefined') {
                return new XM_Hexagon(options);
            }
        },
    }
};

function initHexagon() {
    app.plugins.createHexagon({
        container: '.user-hexagon-image',
        width: 30,
        height: 32,
        roundedCorners: true,
        roundedCornerRadius: 1,
        clip: true
    });

    const items = document.body.querySelectorAll('.user-hexagon-progress')
    for (let item of items) {
        app.plugins.createHexagon({
            container: item.dataset.hexagon,
            width: 40,
            height: 44,
            lineWidth: 3,
            roundedCorners: true,
            roundedCornerRadius: 1,
            gradient: {
                colors: ['#6A3EC0', '#0fe3ab']
            },
            scale: {
                start: 0,
                end: 1,
                stop: Number(item.dataset.progress)
            }
        });
    }

    app.plugins.createHexagon({
        container: '.user-hexagon-border',
        width: 40,
        height: 44,
        lineWidth: 3,
        roundedCorners: true,
        roundedCornerRadius: 1,
        lineColor: '#293249'
    });

    app.plugins.createHexagon({
        container: '.user-hexagon-badge',
        width: 22,
        height: 24,
        roundedCorners: true,
        roundedCornerRadius: 1,
        lineColor: '#282840',
        fill: true
    });

    app.plugins.createHexagon({
        container: '.user-hexagon-badge-dark',
        width: 16,
        height: 18,
        roundedCorners: true,
        roundedCornerRadius: 1,
        lineColor: '#282840',
        fill: true
    });

}

function initBigHexagon() {
    const config = {
        radius: 4,
        gradient: {
            from: '#6A3EC0',
            to: '#0fe3ab',
        },
        badge: {
            overlayBgColor: '#3c3b5b',
            bgColor: '#282840',
        }
    }

    const userHexagonImageBigElements = document.body.querySelectorAll('.user-hexagon-image-big')
    if (userHexagonImageBigElements.length) {
        for (let userHexagonImageBigElement of userHexagonImageBigElements) {
            app.plugins.createHexagon({
                containerElement: userHexagonImageBigElement,
                width: userHexagonImageBigElement.dataset.width,
                height: userHexagonImageBigElement.dataset.height,
                roundedCorners: true,
                roundedCornerRadius: config.radius,
                clip: true
            });
        }
    }

    const itemsBig = document.body.querySelectorAll('.user-hexagon-progress-big')
    for (let item of itemsBig) {
        const width = item.dataset.width ?? 84;
        const height = item.dataset.height ?? 92;
        const border = item.dataset.border ?? 3;
        const radius = item.dataset.radius ?? config.radius

        const wrapperElement = item.parentElement.parentElement;

        app.plugins.createHexagon({
            container: item.dataset.hexagon,
            width: width,
            height: height,
            lineWidth: border,
            roundedCorners: true,
            roundedCornerRadius: radius * 1,
            gradient: {
                colors: [config.gradient.from, config.gradient.to]
            },
            scale: {
                start: 0,
                end: 1,
                stop: Number(item.dataset.progress)
            }
        });

        const userHexagonBorderElement = wrapperElement.querySelector('.user-hexagon-border-big');
        if (userHexagonBorderElement) {
            app.plugins.createHexagon({
                containerElement: userHexagonBorderElement,
                width: width,
                height: height,
                lineWidth: border,
                roundedCorners: true,
                roundedCornerRadius: radius * 1,
                lineColor: '#293249'
            });
        }

        const userHexagonBadgeElement = wrapperElement.querySelector('.user-avatar-badge.big');
        if (userHexagonBadgeElement) {
            app.plugins.createHexagon({
                containerElement: userHexagonBadgeElement,
                width: 32,
                height: 34,
                roundedCorners: true,
                roundedCornerRadius: 1,
                lineColor: config.badge.overlayBgColor,
                fill: true
            });
        }

        const userHexagonBadgeDark = wrapperElement.querySelector('.user-hexagon-badge-dark.big');
        if (userHexagonBadgeDark) {
            app.plugins.createHexagon({
                containerElement: userHexagonBadgeDark,
                width: 26,
                height: 28,
                roundedCorners: true,
                roundedCornerRadius: 1,
                lineColor: config.badge.bgColor,
                fill: true
            });
        }
    }
}

window.initHexagon = initHexagon;
window.initBigHexagon = initBigHexagon;

window.initHexagon();
window.initBigHexagon();

window.addEventListener('profile-photo-change', () => {
    setTimeout(initBigHexagon);
});

window.addEventListener('photo-uploaded', () => {
    setTimeout(initBigHexagon);
});
