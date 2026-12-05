@extends('Template::layouts.master')

@section('content')
    <section class="py-60">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="mb-4" style="font-family: var(--font-serif, Georgia, serif); color: #1a1214;">
                        {{ $page->title ?? $pageTitle ?? 'Policy' }}
                    </h1>
                    <div class="policy-content text-muted" style="line-height: 1.8;">
                        {!! $page->content ?? ($policy->data_values->details ?? '') !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
