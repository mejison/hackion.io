import Rating from "./rating.js";

window.Rating = Rating;

// Rating function
(function () {
    //initialize the Rating objects
    var ratings = document.getElementsByClassName('js-rating');
    if (ratings.length > 0) {
        for (var i = 0; i < ratings.length; i++) {
            (function (i) {
                new Rating(ratings[i]);
            })(i);
        }
    }
    ;
}());

window.addEventListener('reviewCreated', event => {
    document.getElementsByClassName('create-review-close-btn')[0].click();
    setTimeout(() => {
        new Rating(document.getElementsByClassName('js-rating')[0]);
    }, 1000);
})
