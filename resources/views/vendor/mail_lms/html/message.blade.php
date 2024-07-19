@component('mail::layout')
  {{-- Header --}}
  @slot('header')
    @component('mail::header')
    @endcomponent
  @endslot

  {{-- Subcopy --}}
  @slot('subcopy')
    @component('mail::subcopy')
      
    @endcomponent
  @endslot

  {{-- Top Header --}}
  @slot('top')
    @component('mail::top')
    @endcomponent
  @endslot

  {{-- Body --}}
  {{ $slot }}

  @slot('bottom')
    @component('mail::bottom')
    @endcomponent
  @endslot

  {{-- Footer --}}
  @slot('footer')
    @component('mail::footer')
    @endcomponent
  @endslot
@endcomponent