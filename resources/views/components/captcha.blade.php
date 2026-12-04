@if (function_exists('loadCustomCaptcha') || function_exists('loadReCaptcha'))
    @include('partials.captcha')
@endif
