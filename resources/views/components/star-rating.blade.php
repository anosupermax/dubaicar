@props(['name', 'label', 'value' => null])

@php
    preg_match('/\d+(?:\.\d+)?/', trim((string) $value), $matches);
    $currentValue = isset($matches[0]) ? min(5, max(1, (int) round((float) $matches[0]))) : 0;
    $ratingId = 'star-rating-'.str_replace('_', '-', $name);
@endphp

<div data-star-rating>
    <p id="{{ $ratingId }}-label" class="lbl">{{ $label }} *</p>
    <div class="flex items-center gap-1" role="radiogroup" aria-labelledby="{{ $ratingId }}-label" aria-required="true">
        @for($rating = 1; $rating <= 5; $rating++)
            <button
                type="button"
                role="radio"
                aria-label="{{ $rating }} out of 5 stars"
                aria-checked="{{ $currentValue === $rating ? 'true' : 'false' }}"
                tabindex="{{ $currentValue === $rating || ($currentValue === 0 && $rating === 1) ? '0' : '-1' }}"
                data-rating-value="{{ $rating }}"
                class="star-rating-button rounded p-1 text-4xl leading-none focus:outline-none focus:ring-2 focus:ring-amber-400 {{ $rating <= $currentValue ? 'text-amber-400' : 'text-slate-300 hover:text-amber-300' }}"
            >★</button>
        @endfor
    </div>
    <input type="hidden" name="{{ $name }}" value="{{ $currentValue ?: '' }}" data-rating-input>
    <p data-rating-label aria-live="polite" class="mt-1 text-sm text-slate-500">
        {{ $currentValue ? $currentValue.' / 5 selected' : 'Click a star to rate from 1 to 5.' }}
    </p>
    <p data-rating-error role="alert" class="mt-1 text-sm text-red-600" hidden>Please select a rating.</p>
</div>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-star-rating]').forEach((widget) => {
                const input = widget.querySelector('[data-rating-input]');
                const label = widget.querySelector('[data-rating-label]');
                const error = widget.querySelector('[data-rating-error]');
                const buttons = Array.from(widget.querySelectorAll('[data-rating-value]'));

                const selectRating = (rating) => {
                    input.value = String(rating);
                    label.textContent = `${rating} / 5 selected`;
                    error.hidden = true;

                    buttons.forEach((button) => {
                        const selected = Number(button.dataset.ratingValue) === rating;
                        button.setAttribute('aria-checked', String(selected));
                        button.tabIndex = selected ? 0 : -1;
                        button.classList.toggle('text-amber-400', Number(button.dataset.ratingValue) <= rating);
                        button.classList.toggle('text-slate-300', Number(button.dataset.ratingValue) > rating);
                    });
                };

                buttons.forEach((button, index) => {
                    button.addEventListener('click', () => selectRating(Number(button.dataset.ratingValue)));
                    button.addEventListener('keydown', (event) => {
                        let nextIndex = index;

                        if (event.key === 'ArrowRight' || event.key === 'ArrowDown') nextIndex = (index + 1) % buttons.length;
                        else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') nextIndex = (index - 1 + buttons.length) % buttons.length;
                        else if (event.key === 'Home') nextIndex = 0;
                        else if (event.key === 'End') nextIndex = buttons.length - 1;
                        else return;

                        event.preventDefault();
                        buttons[nextIndex].focus();
                        selectRating(Number(buttons[nextIndex].dataset.ratingValue));
                    });
                });

                widget.closest('form').addEventListener('submit', (event) => {
                    if (input.value) return;

                    event.preventDefault();
                    error.hidden = false;
                    buttons[0].focus();
                });
            });
        </script>
    @endpush
@endonce
