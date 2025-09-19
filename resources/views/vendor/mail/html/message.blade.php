<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')" style="text-align: center;">
            @isset($logoCid)
                <img src="{{ $logoCid }}" alt="Digital Media X" style="height: 50px; display:block; margin: 0 auto;">
            @endisset
            <div style="font-size: 16px; font-weight: bold; margin-top: 5px;">
                Digital Media X Mailer
            </div>
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {!! $slot !!}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {!! $subcopy !!}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            <div style="text-align: center; font-size: 12px; line-height: 1.4;">
                <p style="margin: 0 0 6px 0; font-weight: bold;">Digital Media X</p>
                <p style="margin: 0;">Phone: +49 123 456 789</p>
                <p style="margin: 0;">Email: <a href="mailto:info@digitalmediax.de">info@digitalmediax.de</a></p>
                <p style="margin: 0;">Web: <a href="https://digitalmediax.de" target="_blank">https://digitalmediax.de</a></p>
                <br>
                <p style="margin: 0;">© {{ date('Y') }} Digital Media X. All rights reserved.</p>
                <p style="margin: 0; font-size: 11px; color: #666;">
                    Geschäftsführer: Max Mustermann · HRB 12345 Ulm · USt-IdNr.: DE123456789
                </p>
            </div>
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
