@php
    $rc = $reviewsConfig ?? \App\Support\HomePageSettings::reviewsConfig();
    $reviewItems = old('home_reviews_items_list', $rc['items'] ?? []);
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <input type="hidden" name="home_reviews_present" value="1">

    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Customer Reviews</h2>
            <p class="text-sm text-ink-muted mt-1">Manage heading, subtitle, and review cards shown in the testimonials slider.</p>
        </div>
        <button type="button" onclick="hpAddReviewCard()"
                class="h-9 px-3 rounded-lg border border-plum/25 bg-plum-soft hover:bg-plum hover:text-white text-plum text-xs font-semibold transition-colors cursor-pointer">
            + Add Review
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="home_reviews_heading" class="block text-xs font-medium text-ink-muted mb-1">Heading Text</label>
            <input id="home_reviews_heading" type="text" name="home_reviews_heading"
                   value="{{ old('home_reviews_heading', $rc['heading']) }}" maxlength="60"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
        <div>
            <label for="home_reviews_heading_accent" class="block text-xs font-medium text-ink-muted mb-1">Accent Word</label>
            <input id="home_reviews_heading_accent" type="text" name="home_reviews_heading_accent"
                   value="{{ old('home_reviews_heading_accent', $rc['heading_accent']) }}" maxlength="60"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
        <div class="sm:col-span-2">
            <label for="home_reviews_subtitle" class="block text-xs font-medium text-ink-muted mb-1">Subtitle</label>
            <textarea id="home_reviews_subtitle" name="home_reviews_subtitle" rows="2" maxlength="300"
                      class="w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">{{ old('home_reviews_subtitle', $rc['subtitle']) }}</textarea>
        </div>
    </div>

    <div id="hpReviewRows" class="space-y-3">
        @foreach($reviewItems as $rIdx => $rev)
            <div class="hp-review-row rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-medium text-ink-muted mb-1">Customer Name</label>
                        <input type="text" name="home_reviews_items_list[{{ $rIdx }}][name]" value="{{ $rev['name'] ?? '' }}" maxlength="80"
                               class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-ink-muted mb-1">Location / Role</label>
                        <input type="text" name="home_reviews_items_list[{{ $rIdx }}][designation]" value="{{ $rev['designation'] ?? '' }}" maxlength="80"
                               class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-ink-muted mb-1">Rating</label>
                        <select name="home_reviews_items_list[{{ $rIdx }}][rating]"
                                class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                            @for($star = 5; $star >= 1; $star--)
                                <option value="{{ $star }}" @selected((int) ($rev['rating'] ?? 5) === $star)>{{ $star }} Star{{ $star > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                    <div class="flex-1 w-full">
                        <label class="block text-[11px] font-medium text-ink-muted mb-1">Review Quote</label>
                        <textarea name="home_reviews_items_list[{{ $rIdx }}][text]" rows="2" maxlength="500"
                                  class="w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">{{ $rev['text'] ?? '' }}</textarea>
                    </div>
                    <button type="button" onclick="this.closest('.hp-review-row').remove()"
                            class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer shrink-0">
                        Remove
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
window.hpAddReviewCard = function () {
    const wrap = document.getElementById('hpReviewRows');
    if (!wrap) return;
    const idx = Date.now() + Math.floor(Math.random() * 100);
    const row = document.createElement('div');
    row.className = 'hp-review-row rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-3';
    row.innerHTML = `
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Customer Name</label>
                <input type="text" name="home_reviews_items_list[${idx}][name]" placeholder="Ananya S." maxlength="80"
                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Location / Role</label>
                <input type="text" name="home_reviews_items_list[${idx}][designation]" value="Mumbai" maxlength="80"
                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Rating</label>
                <select name="home_reviews_items_list[${idx}][rating]"
                        class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                    <option value="5" selected>5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>
                </select>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
            <div class="flex-1 w-full">
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Review Quote</label>
                <textarea name="home_reviews_items_list[${idx}][text]" rows="2" maxlength="500" placeholder="Write review text..."
                          class="w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none"></textarea>
            </div>
            <button type="button" onclick="this.closest('.hp-review-row').remove()"
                    class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer shrink-0">Remove</button>
        </div>
    `;
    wrap.appendChild(row);
};
</script>
