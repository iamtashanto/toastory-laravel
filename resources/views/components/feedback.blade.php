@once
    <link rel="stylesheet" href="{{ asset('vendor/toastory/ios-glass.css') }}">
    <script type="module" src="{{ asset('vendor/toastory/feedback.js') }}"></script>
@endonce
<script type="application/json" data-toastory-feedback>{!! json_encode(app(\TAShanto\Toastory\Toastory::class)->pull(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
