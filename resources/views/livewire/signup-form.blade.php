{{--
    Field styling follows the footer newsletter form: underline-only inputs with
    floating labels, round tick boxes. Highlights use --signup-accent, set by the
    block wrapper (blocks/signup-form).
--}}

@php
    $uid = $form->id . '-' . substr($this->getId(), 0, 8);
    $field =
        'peer block w-full border-0 border-b border-gray-medium bg-transparent px-0 pb-2 pt-1 text-white transition focus:border-[color:var(--signup-accent)] focus:outline-none focus:ring-0 autofill:shadow-[inset_0_0_0_1000px_#000] [&:-webkit-autofill]:[-webkit-text-fill-color:#fff]';
    $label =
        'absolute left-0 top-1 -z-10 origin-[0] -translate-y-6 scale-75 transform text-gray-light duration-200 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-white';
    $tick =
        'mt-0.5 h-5 w-5 flex-none cursor-pointer appearance-none rounded-full border border-gray-medium bg-transparent transition checked:border-[color:var(--signup-accent)] checked:bg-[color:var(--signup-accent)] hover:border-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-black';
    $error = 'mt-2 text-sm text-[color:var(--signup-accent)]';
@endphp

<div class="{{ $centred ? 'mx-auto max-w-xl' : 'max-w-xl' }} w-full">
    <div class="{{ $centred ? 'text-center' : '' }}">
        @if ($form->heading)
            <h2 class="type-regular lg:type-medium">{{ $form->heading }}</h2>
        @endif

        @if ($form->intro)
            <p class="{{ $centred ? 'mx-auto' : '' }} mt-4 max-w-md text-gray-light lg:mt-6">
                {!! nl2br(e($form->intro)) !!}</p>
        @endif
    </div>

    <div aria-live="polite">
        @if ($submitted)
            <div role="status"
                class="{{ $centred ? 'flex-col items-center text-center' : 'items-start' }} mt-12 flex gap-6 border-t border-gray-dark pt-10">
                @svg('tick', 'h-12 w-12 flex-none rounded-full bg-[color:var(--signup-accent)] p-3 text-black')
                <p class="type-regular">
                    {{ $form->success_message ?: 'Thanks — you’re signed up.' }}</p>
            </div>
        @endif
    </div>

    @unless ($submitted)
        <form wire:submit="submit" class="mt-12 lg:mt-16" novalidate>
            <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2">
                <div class="relative z-0">
                    <input type="text" wire:model="firstName" id="firstName-{{ $uid }}" placeholder=" "
                        autocomplete="given-name" maxlength="255" required
                        @error('firstName') aria-invalid="true" aria-describedby="firstName-{{ $uid }}-error" @enderror
                        class="{{ $field }}">
                    <label for="firstName-{{ $uid }}" class="{{ $label }}">First name</label>
                    @error('firstName')
                        <p id="firstName-{{ $uid }}-error" class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative z-0">
                    <input type="text" wire:model="lastName" id="lastName-{{ $uid }}" placeholder=" "
                        autocomplete="family-name" maxlength="255" required
                        @error('lastName') aria-invalid="true" aria-describedby="lastName-{{ $uid }}-error" @enderror
                        class="{{ $field }}">
                    <label for="lastName-{{ $uid }}" class="{{ $label }}">Last name</label>
                    @error('lastName')
                        <p id="lastName-{{ $uid }}-error" class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative z-0 sm:col-span-2">
                    <input type="email" wire:model="email" id="email-{{ $uid }}" placeholder=" "
                        autocomplete="email" maxlength="255" required
                        @error('email') aria-invalid="true" aria-describedby="email-{{ $uid }}-error" @enderror
                        class="{{ $field }}">
                    <label for="email-{{ $uid }}" class="{{ $label }}">Email address</label>
                    @error('email')
                        <p id="email-{{ $uid }}-error" class="{{ $error }}">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if ($tags->isNotEmpty())
                <fieldset class="mt-12">
                    <legend class="type-xs-mono mb-5 text-gray-light">
                        {{ $form->tags_heading ?: 'I’m interested in…' }}</legend>
                    <div class="space-y-4">
                        @foreach ($tags as $tag)
                            <label for="tag-{{ $uid }}-{{ $tag->id }}"
                                class="flex cursor-pointer items-start gap-3">
                                <input type="checkbox" wire:model="selectedTags" value="{{ $tag->id }}"
                                    id="tag-{{ $uid }}-{{ $tag->id }}" class="{{ $tick }}">
                                <span>{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            @if ($statements->isNotEmpty())
                <fieldset class="mt-12">
                    <legend class="type-xs-mono mb-5 text-gray-light">
                        {{ $form->statements_heading ?: 'How would you like to hear from us?' }}</legend>
                    <div class="space-y-4">
                        @foreach ($statements as $statement)
                            <label for="statement-{{ $uid }}-{{ $statement->id }}"
                                class="flex cursor-pointer items-start gap-3">
                                <input type="checkbox" wire:model="selectedStatements" value="{{ $statement->id }}"
                                    id="statement-{{ $uid }}-{{ $statement->id }}" class="{{ $tick }}">
                                <span>{{ $statement->text }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            @if ($formError)
                <p role="alert" class="mt-10 border-l-2 border-[color:var(--signup-accent)] pl-4">{{ $formError }}</p>
            @endif

            <div class="mt-12 flex flex-row items-center justify-between gap-6 border-t border-gray-dark pt-6">
                <p class="max-w-[16rem] text-xs text-gray-light">
                    We’ll look after your details in line with our
                    <a href="/privacy" target="_blank" class="underline hover:text-white">privacy policy</a>.
                </p>

                <button type="submit"
                    class="type-xs-mono group flex flex-none flex-row items-center gap-3 text-[color:var(--signup-accent)] disabled:opacity-50"
                    wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">{{ $form->button_label ?: 'Sign up' }}</span>
                    {{-- Hidden by class rather than wire:loading alone: Livewire's
                         injected stylesheet, which hides wire:loading elements up
                         front, isn't present on this site's pages. --}}
                    <span class="hidden" wire:loading.class.remove="hidden" wire:target="submit">Signing you up…</span>
                    @svg('arrow-right', 'h-10 w-10 -rotate-45 rounded-full border border-gray-medium p-2.5 text-white transition group-hover:border-white group-hover:bg-white group-hover:text-black')
                </button>
            </div>
        </form>
    @endunless
</div>
