let elements;

function initializeCreateCard(clientSecret) {
    elements = stripe.elements({
        clientSecret,
        appearance: {
            theme: 'stripe',

            variables: {
                colorPrimary: '#0570de',
                colorBackground: '#ffffff',
                colorText: '#30313d',
                colorDanger: '#df1b41',
                fontFamily: 'Ideal Sans, system-ui, sans-serif',
                spacingUnit: '2px',
                borderRadius: '4px',
                // See all possible variables below
            },
            rules: {
                '.Label': {
                    color: '#fff'
                },
            }
        }
    });

    const paymentElement = elements.create("payment", {
        layout: "tabs",
        captureMethod: 'manual',
    });

    paymentElement.mount("#payment-element");
}

function initializePayment(clientSecret) {
    elements = stripe.elements({
        clientSecret,
        appearance: {
            theme: 'stripe',

            variables: {
                colorPrimary: '#0570de',
                colorBackground: '#ffffff',
                colorText: '#30313d',
                colorDanger: '#df1b41',
                fontFamily: 'Ideal Sans, system-ui, sans-serif',
                spacingUnit: '2px',
                borderRadius: '4px',
                // See all possible variables below
            },
            rules: {
                '.Label': {
                    color: '#fff'
                },
            }
        }
    });

    const paymentElement = elements.create("payment", {
        layout: "tabs",
        paymentMethodOrder: ['card']
    });

    paymentElement.mount("#subscription-element");
}

async function handleCreateCardSubmit(e) {
    e.preventDefault();
    setLoading(true);

    const {error} = await stripe.confirmSetup({
        elements,
        confirmParams: {
            return_url: stripeSetupReturnUrl,
        },
    });

    if (error.type === "card_error" || error.type === "validation_error") {
        showMessage(error.message);
    } else {
        showMessage("An unexpected error occurred.");
    }

    setLoading(false);
}

async function handlePaymentSubmit(e) {
    e.preventDefault();
    setLoading(true);

    const {error} = await stripe.confirmPayment({
        elements,
        confirmParams: {
            return_url: stripePaymentReturnUrl,
        },
    });

    if (error.type === "card_error" || error.type === "validation_error") {
        showPaymentMessage(error.message);
    } else {
        showPaymentMessage("An unexpected error occurred.");
    }

    setLoading(false);
}

// Fetches the payment intent status after payment submission
async function checkStatus() {
    const clientSecret = new URLSearchParams(window.location.search).get(
        "payment_intent_client_secret"
    );

    if (!clientSecret) {
        return;
    }

    const {paymentIntent} = await stripe.retrievePaymentIntent(clientSecret);

    switch (paymentIntent.status) {
        case "succeeded":
            showMessage("Payment succeeded!");
            break;
        case "processing":
            showMessage("Your payment is processing.");
            break;
        case "requires_payment_method":
            showMessage("Your payment was not successful, please try again.");
            break;
        default:
            showMessage("Something went wrong.");
            break;
    }
}

// ------- UI helpers -------

function showMessage(messageText) {
    const messageContainer = document.querySelector("#payment-message");

    messageContainer.classList.remove("hidden");
    messageContainer.textContent = messageText;

    setTimeout(function () {
        messageContainer.classList.add("hidden");
        messageContainer.textContent = "";
    }, 4000);
}

function showPaymentMessage(messageText) {
    const messageContainer = document.querySelector("#subscription-message");

    messageContainer.classList.remove("hidden");
    messageContainer.textContent = messageText;

    setTimeout(function () {
        messageContainer.classList.add("hidden");
        messageContainer.textContent = "";
    }, 4000);
}

// Show a spinner on payment submission
function setLoading(isLoading) {
    if (isLoading) {
        // Disable the button and show a spinner
        document.querySelector("#paymentBtn").disabled = true;
        document.querySelector("#paymentSpinner").classList.remove("hidden");
        document.querySelector("#createCardBtn").disabled = true;
        document.querySelector("#spinner").classList.remove("hidden");
    } else {
        document.querySelector("#paymentBtn").disabled = false;
        document.querySelector("#paymentSpinner").classList.add("hidden");
        document.querySelector("#createCardBtn").disabled = false;
        document.querySelector("#spinner").classList.add("hidden");
    }
}

const stripe = Stripe(window.AppConfig.stripe.key);
const stripeSetupReturnUrl = window.AppConfig.stripe.setupReturnUrl;
const stripePaymentReturnUrl = window.AppConfig.stripe.paymentReturnUrl;

window.addEventListener('add-credit-card-stripe', ({detail}) => {
    const clientSecret = detail[0].clientSecret;

    setTimeout(() => {
        initializeCreateCard(clientSecret);
        checkStatus();
    }, 200);

    document.querySelector("#payment-form").addEventListener("submit", handleCreateCardSubmit);
});

window.addEventListener('plan-selected', ({detail}) => {
    const clientSecret = detail[0].clientSecret;

    setTimeout(() => {
        initializePayment(clientSecret);
    }, 200);

    document.querySelector("#subscription-form").addEventListener("submit", handlePaymentSubmit);
});