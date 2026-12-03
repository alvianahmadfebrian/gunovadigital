<div
    class="pointer-events-none absolute inset-0 z-0 overflow-hidden bg-[#F8FAFF]"
    aria-hidden="true"
>
    {{-- Static fallback atmospheric gradient (always visible under canvas & if JS/WebGL disabled) --}}
    <div
        class="absolute inset-0"
        style="background: radial-gradient(75% 85% at 78% 36%, rgba(138, 201, 255, 0.38) 0%, rgba(220, 238, 255, 0.45) 42%, rgba(248, 250, 255, 0.96) 100%);"
    ></div>

    {{-- WebGL / Canvas2D Procedural Fluid Gradient Surface --}}
    <canvas
        id="hero-fluid-canvas"
        class="block w-full h-full"
    ></canvas>

    {{-- Soft bottom veil for seamless transition into the category band below --}}
    <div
        class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-b from-transparent to-[#F8FAFF]/80"
    ></div>
</div>
