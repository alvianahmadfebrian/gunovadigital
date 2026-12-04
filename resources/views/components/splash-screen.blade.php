@php
    $logoUrl = asset($brand['brand']['logo']);
    $splashEnabled = (bool) ($brand['splash']['enabled'] ?? true);
@endphp

@if ($splashEnabled)
    <div
        id="gunova-splash-screen"
        role="presentation"
        aria-hidden="true"
    >
        <div class="flex flex-col items-center justify-center px-6">
            {{-- Official GUNOVA DIGITAL Logo Layered Assembly Stage --}}
            <div class="gunova-splash-stage">
                <img
                    src="{{ $logoUrl }}"
                    alt=""
                    width="950"
                    height="184"
                    decoding="sync"
                    class="gunova-splash-layer gunova-slice-g-navy"
                >
                <img
                    src="{{ $logoUrl }}"
                    alt=""
                    width="950"
                    height="184"
                    decoding="sync"
                    class="gunova-splash-layer gunova-slice-g-blue"
                >
                <img
                    src="{{ $logoUrl }}"
                    alt=""
                    width="950"
                    height="184"
                    decoding="sync"
                    class="gunova-splash-layer gunova-slice-divider"
                >
                <img
                    src="{{ $logoUrl }}"
                    alt=""
                    width="950"
                    height="184"
                    decoding="sync"
                    class="gunova-splash-layer gunova-slice-gunova"
                >
                <img
                    src="{{ $logoUrl }}"
                    alt=""
                    width="950"
                    height="184"
                    decoding="sync"
                    class="gunova-splash-layer gunova-slice-digital"
                >
                <img
                    src="{{ $logoUrl }}"
                    alt="GUNOVA DIGITAL"
                    width="950"
                    height="184"
                    decoding="sync"
                    class="gunova-splash-layer gunova-slice-unified"
                >

                {{-- Diagonal Light Sweep constrained strictly to the official logo pixels --}}
                <div class="gunova-splash-sweep-mask">
                    <div class="gunova-splash-sweep-beam"></div>
                </div>
            </div>

            {{-- Subtle Intro Timing Indicator (no fake percentage) --}}
            <div class="gunova-splash-progress-track">
                <div class="gunova-splash-progress-bar"></div>
            </div>
        </div>
    </div>
@endif
