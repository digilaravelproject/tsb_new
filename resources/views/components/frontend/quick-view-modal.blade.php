@props([
    'modalId' => 'quickView',
])

@once
    @push('style')
        <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/quick-view.css') }}?v={{ file_exists(public_path($activeTemplateTrue . 'css/quick-view.css')) ? filemtime(public_path($activeTemplateTrue . 'css/quick-view.css')) : '1' }}">
    @endpush
@endonce

<div class="modal fade" id="{{ $modalId }}" data-detail-base-url="{{ route('product.detail', '') }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <button type="button" class="close modal-close-btn" data-bs-dismiss="modal" aria-label="Close">
                <i class="las la-times"></i>
            </button>
            <div class="modal-body">
                <div class="ajax-loader-wrapper d-flex align-items-center justify-content-center">
                    <div class="spinner-border" role="status">
                        <span class="sr-only">@lang('Loading')...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('script')
        <script src="{{ asset($activeTemplateTrue . 'js/quick-view.js') }}?v={{ file_exists(public_path($activeTemplateTrue . 'js/quick-view.js')) ? filemtime(public_path($activeTemplateTrue . 'js/quick-view.js')) : '1' }}"></script>
    @endpush
@endonce
