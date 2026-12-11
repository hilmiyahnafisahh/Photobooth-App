{{-- Logo EventBooth (inline SVG supaya font Space Grotesk ikut terpakai) --}}
<div class="flex items-center {{ $class ?? '' }}" role="img" aria-label="EventBooth · Digital Accounting">
  <span class="block h-14 w-auto [&>svg]:h-full [&>svg]:w-auto">{!! file_get_contents(public_path('images/eventbooth-logo.svg')) !!}</span>
</div>
