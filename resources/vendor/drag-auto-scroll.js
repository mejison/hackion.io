var stepScroll = 1;
var heightOfZone = 150;
var scrollSpeed = 20; // Adjust this value to control the scrolling speed. Higher values make it slower.

var stopAutoScroll = true;
var isFirefox = /Firefox/i.test(navigator.userAgent); // Check if the user agent contains "Firefox"x
document.addEventListener(isFirefox ? "dragover" : "drag", function (e) {
    stopAutoScroll = true;

    // console.log(e);
    const value = e.clientY;
    if (value < heightOfZone) {
        stopAutoScroll = false;
        scroll(-stepScroll);
    }

    if (value > window.innerHeight - heightOfZone) {
        stopAutoScroll = false;
        scroll(stepScroll);
    }
});

document.addEventListener("dragend", function (e) {
    stopAutoScroll = true;
});

var scroll = function (step) {
    var scrollY = document.documentElement.scrollTop || document.body.scrollTop;
    window.scrollTo({
        top: scrollY + step,
        behavior: "instant",
    });

    if (!stopAutoScroll) {
        setTimeout(function () {
            scroll(step);
        }, scrollSpeed); // Use scrollSpeed to control the scrolling speed
    }
};
