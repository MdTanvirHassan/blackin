@extends('frontend.layouts.app')

@section('content')
<div class="blk-editorial-page blk-all-categories-page">
    <div class="container">
        <div class="blk-all-cat-header">
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">{{ translate('Home') }}</a>
                </li>
                <li class="breadcrumb-item active">
                    {{ translate('All Categories') }}
                </li>
            </ul>
            <span class="blk-all-cat-eyebrow">{{ translate('The Directory') }}</span>
            <h1>{{ translate('All Categories') }}</h1>
        </div>

        @foreach ($categories as $key => $category)
            <div class="blk-cat-directory-card">
                <a href="{{ route('products.category', $category->slug) }}" class="blk-cat-directory-head">
                    <div class="d-flex align-items-center">
                        <div class="blk-cat-directory-thumb">
                            <img src="{{ uploaded_asset($category->banner) }}"
                                 alt="{{ $category->getTranslation('name') }}"
                                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        </div>
                        <div class="blk-cat-directory-title">
                            {{ $category->getTranslation('name') }}
                        </div>
                    </div>
                    <span class="blk-cat-directory-arrow" aria-hidden="true">
                        <i class="las la-arrow-right"></i>
                    </span>
                </a>

                @if ($category->childrenCategories->count() > 0)
                    <div class="blk-cat-directory-body">
                        <div class="row row-cols-xl-5 row-cols-md-3 row-cols-sm-2 row-cols-1 gutters-16">
                            @foreach ($category->childrenCategories as $child_category)
                                <div class="col text-left mb-3">
                                    <h6 class="mb-3">
                                        <a href="{{ route('products.category', $child_category->slug) }}">
                                            {{ $child_category->getTranslation('name') }}
                                        </a>
                                    </h6>

                                    <ul class="mb-2 list-unstyled has-transition mh-100 @if ($child_category->childrenCategories->count() > 5) less @endif">
                                        @foreach ($child_category->childrenCategories as $second_level_category)
                                            <li class="mb-2">
                                                <a href="{{ route('products.category', $second_level_category->slug) }}">
                                                    {{ $second_level_category->getTranslation('name') }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>

                                    @if ($child_category->childrenCategories->count() > 5)
                                        <a href="javascript:void(0)" class="show-hide-cetegoty fs-12 fw-600" style="color: var(--blk-gold);">
                                            {{ translate('More') }} <i class="las la-angle-down"></i>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('script')
    <script>
        $('.show-hide-cetegoty').on('click', function() {
            var el = $(this).siblings('ul');
            if (el.hasClass('less')) {
                el.removeClass('less');
                $(this).html('{{ translate('Less') }} <i class="las la-angle-up"></i>');
            } else {
                el.addClass('less');
                $(this).html('{{ translate('More') }} <i class="las la-angle-down"></i>');
            }
        });
    </script>
@endsection
