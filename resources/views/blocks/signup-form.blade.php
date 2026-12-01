{{--
    A signup form placed on a page. Always a black band, so it reads the same on
    strand and season pages (black throughout) and as a distinct section on
    light standard pages.

    Without an image the form sits centred; with one the block splits in half.
    Highlights take the page's accent colour where there is one (strands set
    @section('color')), otherwise the house yellow.

    Also rendered by the /signup-test page, which passes $form with no $layout.
--}}

@php
    $layout ??= null;
    $form ??= $layout?->form;
    $image = $layout?->image;
    $imageRight = $layout?->image_position === 'right';
    $accent = trim($__env->yieldContent('color')) ?: '#FFDA3D';
@endphp

@if ($form)
    <section id="{{ $layout?->menuAnchor() ?? 'signup' }}" class="scroll-mt-24 bg-black text-white"
        style="--signup-accent: {{ $accent }}">
        @if ($image)
            <div class="@if ($imageRight) lg:flex-row-reverse @endif flex flex-col lg:flex-row">
                <div class="relative bg-black-light lg:w-1/2">
                    <img src="{{ Storage::url($image) }}" alt=""
                        class="block aspect-[3/2] w-full object-cover lg:absolute lg:inset-0 lg:aspect-auto lg:h-full">
                </div>
                <div class="container flex items-center py-16 lg:w-1/2 lg:px-16 lg:py-28">
                    <livewire:signup-form :form="$form" :key="'signup-form-' . $form->id . '-' . ($layout?->key() ?? 'test')" />
                </div>
            </div>
        @else
            <div class="container py-20 lg:py-32">
                <livewire:signup-form :form="$form" :centred="true" :key="'signup-form-' . $form->id . '-' . ($layout?->key() ?? 'test')" />
            </div>
        @endif
    </section>
@endif
