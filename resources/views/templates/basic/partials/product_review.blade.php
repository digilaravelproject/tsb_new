@forelse($reviews as $item)
    <div class="sinderella-review-card p-3 p-md-4 mb-3 rounded-3 border bg-white shadow-sm">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
                <div class="review-avatar-circle">
                    <span class="avatar-initials">{{ strtoupper(substr($item->user->fullname ?? 'U', 0, 1)) }}</span>
                </div>
                <div>
                    <h6 class="mb-0 fs-14 fw-bold text-dark d-flex align-items-center gap-2">
                        {{ @$item->user->fullname }}
                        <span class="badge bg-success-subtle text-success fs-11 py-1 px-2 rounded-pill fw-medium">
                            <i class="las la-check-circle me-1"></i>@lang('Verified Buyer')
                        </span>
                    </h6>
                    <div class="ratings text-warning fs-13 mt-1">@php echo displayRating($item->rating) @endphp</div>
                </div>
            </div>
            <span class="text-muted fs-12">{{ diffForHumans($item->created_at) }}</span>
        </div>

        <p class="review-text text-dark fs-14 mb-2 lh-base">
            @php echo nl2br(e($item->review)) @endphp
        </p>

        @if (!blank($item->productReviewImage))
            <div class="review--image d-flex flex-wrap gap-2 review-gallery mt-2" id="galleryParent{{ $item->id }}">
                @foreach ($item->productReviewImage as $productReviewImage)
                    <a href="{{ getImage(getFilePath('review') . '/' . $productReviewImage->image) }}" class="review-img-thumb rounded overflow-hidden border">
                        <img src="{{ getImage(getFilePath('review') . '/' . $productReviewImage->image) }}" alt="Customer Photo" style="width: 60px; height: 60px; object-fit: cover;">
                    </a>
                @endforeach
            </div>
        @endif

        @if (!blank($item->productReviewReply))
            @php
                $reply = $item->productReviewReply;
            @endphp
            <div class="review-reply-box mt-3 p-3 rounded-2 bg-light border-start border-3 border-danger">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <strong class="fs-13 text-dark d-flex align-items-center gap-1">
                        <i class="las la-crown text-warning"></i> {{ __(gs('site_name')) }} @lang('Response')
                    </strong>
                    <span class="text-muted fs-11">{{ diffForHumans($reply->updated_at) }}</span>
                </div>
                <p class="mb-0 fs-13 text-muted">@php echo nl2br(e($reply->comment)) @endphp</p>
            </div>
        @endif
    </div>
@empty
    <div class="luxury-empty-reviews text-center py-3 px-3 mt-2 rounded-2 bg-light border">
        <p class="text-muted fs-13 mb-0">
            <i class="las la-pen text-plum me-1"></i> @lang('Ordered this piece? Sign in to your account after delivery to submit your verified review.')
        </p>
    </div>
@endforelse

@if ($reviews->currentPage() != $reviews->lastPage())
    <div class="text-center mt-3">
        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-4" id="loadMoreBtn" data-url="{{ $reviews->nextPageUrl() }}">@lang('See More Reviews')</button>
    </div>
@endif
