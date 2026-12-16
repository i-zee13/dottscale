@include('frontend.services._shared.styles')
@foreach(($cfg['order'] ?? []) as $key)
    @if(!empty($cfg['sections'][$key]))
        @include('frontend.services._shared.sections.'.$key, ['s' => $cfg['sections'][$key]])
    @endif
@endforeach
