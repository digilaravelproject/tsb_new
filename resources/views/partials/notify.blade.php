<link href="{{ asset('assets/global/css/iziToast.min.css') }}" rel="stylesheet">
<script src="{{ asset('assets/global/js/iziToast.min.js') }}"></script>

<style>
    .iziToast-wrapper.iziToast-wrapper-topRight {
        top: 18px !important;
        right: 18px !important;
        z-index: 99999 !important;
    }

    .iziToast {
        border-radius: 999px !important;
        background: #18181b !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22) !important;
        padding: 10px 38px 10px 16px !important;
        min-height: 40px !important;
        height: auto !important;
        font-family: inherit !important;
        display: inline-flex !important;
        align-items: center !important;
        width: auto !important;
        max-width: 380px !important;
    }

    .iziToast > .iziToast-body {
        margin: 0 !important;
        padding: 0 !important;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 10px !important;
        min-height: 20px !important;
    }

    .iziToast > .iziToast-body .iziToast-icon {
        width: 18px !important;
        height: 18px !important;
        line-height: 18px !important;
        font-size: 15px !important;
        position: static !important;
        transform: none !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: transparent !important;
    }

    .iziToast > .iziToast-body .iziToast-title {
        display: none !important;
    }

    .iziToast > .iziToast-body .iziToast-message {
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #ffffff !important;
        line-height: 1.35 !important;
        margin: 0 !important;
    }

    .iziToast > .iziToast-close {
        background: transparent !important;
        opacity: 0.6 !important;
        width: 24px !important;
        height: 24px !important;
        top: 50% !important;
        right: 10px !important;
        transform: translateY(-50%) !important;
        font-size: 0 !important;
    }

    .iziToast > .iziToast-close::before {
        content: '✕' !important;
        font-size: 11px !important;
        color: #ffffff !important;
        line-height: 24px !important;
        display: block !important;
        text-align: center !important;
    }

    .iziToast > .iziToast-close:hover {
        opacity: 1 !important;
    }

    .iziToast > .iziToast-progressbar {
        display: none !important;
    }
</style>

<script>
    "use strict";
    const colors = {
        success: '#34d399',
        error: '#fb7185',
        warning: '#fbbf24',
        info: '#60a5fa',
    }

    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-times-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle',
    }

    const notifications = @json(session('notify', []));
    const errors = @json(@$errors ? collect($errors->all())->unique() : []);


    const triggerToaster = (status, message) => {
        iziToast[status]({
            title: '',
            message: message,
            position: "topRight",
            backgroundColor: '#18181b',
            icon: icons[status],
            iconColor: colors[status],
            messageSize: '13px',
            messageColor: '#ffffff',
            timeout: 3500,
            progressBar: false,
            transitionIn: 'fadeInDown',
            transitionOut: 'fadeOutUp'
        });
    }

    if (notifications.length) {
        notifications.forEach(element => {
            triggerToaster(element[0], element[1]);
        });
    }

    if (errors.length) {
        errors.forEach(error => {
            triggerToaster('error', error);
        });
    }

    function notify(status, message) {
        if (typeof message == 'string') {
            triggerToaster(status, message);
        } else {
            $.each(message, (i, val) => triggerToaster(status, val));
        }
    }
</script>
