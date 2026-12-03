export const HERO_VERTEX_SHADER = `
    attribute vec2 a_position;
    varying vec2 v_uv;

    void main() {
        v_uv = a_position * 0.5 + 0.5;
        gl_Position = vec4(a_position, 0.0, 1.0);
    }
`;

export const HERO_FRAGMENT_SHADER = `
    precision highp float;

    varying vec2 v_uv;

    uniform float u_time;
    uniform vec2 u_resolution;
    uniform vec2 u_mouse;
    uniform vec2 u_mouseSmooth;
    uniform vec2 u_velocity;
    uniform float u_interaction;

    uniform float u_flowSpeed;
    uniform float u_warpSpeed;
    uniform float u_gradientIntensity;
    uniform float u_glowIntensity;
    uniform float u_cursorRadius;
    uniform float u_distortionStrength;
    uniform float u_noiseIntensity;
    uniform float u_quality;

    uniform vec3 u_colorPureWhite;
    uniform vec3 u_colorOffWhite;
    uniform vec3 u_colorIceBlue;
    uniform vec3 u_colorSoftBlue;
    uniform vec3 u_colorSkyBlue;
    uniform vec3 u_colorElectricBlue;
    uniform vec3 u_colorDeepBlue;
    uniform vec3 u_colorMidnightNavy;

    // Simplex 2D Noise (Ashima Arts / Ian McEwan)
    vec3 mod289(vec3 x) {
        return x - floor(x * (1.0 / 289.0)) * 289.0;
    }

    vec2 mod289(vec2 x) {
        return x - floor(x * (1.0 / 289.0)) * 289.0;
    }

    vec3 permute(vec3 x) {
        return mod289(((x * 34.0) + 1.0) * x);
    }

    float snoise(vec2 v) {
        const vec4 C = vec4(
            0.211324865405187,
            0.366025403784439,
           -0.577350269189626,
            0.024390243902439
        );

        vec2 i  = floor(v + dot(v, C.yy));
        vec2 x0 = v - i + dot(i, C.xx);

        vec2 i1 = (x0.x > x0.y) ? vec2(1.0, 0.0) : vec2(0.0, 1.0);
        vec4 x12 = x0.xyxy + C.xxzz;
        x12.xy -= i1;

        i = mod289(i);
        vec3 p = permute(
            permute(i.y + vec3(0.0, i1.y, 1.0))
            + i.x + vec3(0.0, i1.x, 1.0)
        );

        vec3 m = max(0.5 - vec3(dot(x0, x0), dot(x12.xy, x12.xy), dot(x12.zw, x12.zw)), 0.0);
        m = m * m;
        m = m * m;

        vec3 x = 2.0 * fract(p * C.www) - 1.0;
        vec3 h = abs(x) - 0.5;
        vec3 ox = floor(x + 0.5);
        vec3 a0 = x - ox;

        m *= 1.79284291400159 - 0.85373472095314 * (a0 * a0 + h * h);

        vec3 g;
        g.x  = a0.x * x0.x + h.x * x0.y;
        g.yz = a0.yz * x12.xz + h.yz * x12.yw;
        return 130.0 * dot(m, g);
    }

    // Smooth Fractional Brownian Motion with subtle rotation between octaves
    float fbm(vec2 p) {
        float value = 0.0;
        float amplitude = 0.52;
        mat2 rot = mat2(0.80, 0.60, -0.60, 0.80);

        value += amplitude * snoise(p);
        p = rot * p * 1.95 + vec2(17.1, 31.7);
        amplitude *= 0.5;

        value += amplitude * snoise(p);
        p = rot * p * 2.03 + vec2(11.3, 47.9);
        amplitude *= 0.5;

        value += amplitude * snoise(p);

        if (u_quality > 0.85) {
            p = rot * p * 2.01 + vec2(23.4, 13.8);
            amplitude *= 0.5;
            value += amplitude * snoise(p);
        }

        return value;
    }

    float hash12(vec2 p) {
        vec3 p3  = fract(vec3(p.xyx) * 0.1031);
        p3 += dot(p3, p3.yzx + 33.33);
        return fract((p3.x + p3.y) * p3.z);
    }

    void main() {
        vec2 uv = v_uv;
        float aspect = u_resolution.x / max(u_resolution.y, 1.0);
        vec2 st = vec2(uv.x * aspect, uv.y);

        // Cursor coordinates in aspect-corrected space
        vec2 mouseSt = vec2(u_mouseSmooth.x * aspect, u_mouseSmooth.y);
        vec2 toCursor = st - mouseSt;
        float distSq = dot(toCursor, toCursor);
        float radiusSq = max(u_cursorRadius * u_cursorRadius, 0.01);

        // Smooth Gaussian fluid envelope & outer wake envelope
        float localEnvelope = exp(-distSq / radiusSq) * u_interaction;
        float wideEnvelope = exp(-distSq / (radiusSq * 2.6)) * u_interaction;

        // Curl-like rotational tangent + directional velocity drag
        vec2 tangent = vec2(-toCursor.y, toCursor.x);
        float speedMag = clamp(length(u_velocity) * 18.0, 0.0, 1.4);

        // Velocity pushes the domain space in the direction of cursor motion,
        // while the tangent swirls nearby liquid ribbons smoothly.
        vec2 fluidDrag = -u_velocity * (2.8 * wideEnvelope + 1.4 * localEnvelope);
        vec2 fluidSwirl = tangent * (0.45 + speedMag * 0.55) * localEnvelope;
        vec2 radialWave = toCursor * (sin(sqrt(distSq) * 8.0 - u_time * 1.4) * 0.06 * localEnvelope);

        vec2 cursorWarp = (fluidDrag + fluidSwirl + radialWave) * u_distortionStrength * 3.2;

        // Autonomous organic flow timers
        float tFlow = u_time * u_flowSpeed;
        float tWarp = u_time * u_warpSpeed;

        // Domain-warped coordinates (2-stage organic fBm distortion)
        vec2 domain = st * 1.15 + cursorWarp;

        vec2 q;
        q.x = fbm(domain + vec2(0.0, tFlow * 0.65) + vec2(1.7, 9.2));
        q.y = fbm(domain + vec2(tWarp * 0.85, -tFlow * 0.45) + vec2(8.3, 2.8));

        vec2 r;
        r.x = fbm(domain + 1.85 * q + vec2(1.9, 5.1) + vec2(tFlow * 0.55, tWarp * 0.35));
        r.y = fbm(domain + 1.75 * q + vec2(6.4, 3.3) + vec2(-tWarp * 0.48, tFlow * 0.62));

        float field = fbm(domain + 1.55 * r + cursorWarp * 0.65);

        // Normalize organic flow ridges and ribbons
        float flowBand = smoothstep(-0.55, 0.68, field);
        float ribbon = smoothstep(-0.15, 0.72, length(r) * 0.75 + q.x * 0.35);
        float crest = pow(clamp(0.5 + 0.5 * (r.y - q.x * 0.45), 0.0, 1.0), 2.1);

        // Asymmetric editorial composition:
        // Left zone remains lighter/calmer for crisp text legibility;
        // Right & diagonal zones hold richer liquid aurora depth behind the product preview.
        float compositionMask = smoothstep(0.02, 0.92, uv.x * 0.78 + (1.0 - uv.y) * 0.28);
        float rightDepth = smoothstep(0.28, 0.96, uv.x);

        // Layer 1: Pure White & Off-White canvas base
        vec3 color = mix(u_colorPureWhite, u_colorOffWhite, 0.65 + 0.35 * flowBand);

        // Layer 2: Soft Ice Blue & Soft Blue organic currents
        float softLayerMix = clamp((flowBand * 0.58 + ribbon * 0.32) * (0.34 + 0.66 * compositionMask) * u_gradientIntensity, 0.0, 1.0);
        color = mix(color, u_colorIceBlue, softLayerMix * 0.88);
        color = mix(color, u_colorSoftBlue, clamp(ribbon * (0.22 + 0.56 * compositionMask) * u_gradientIntensity, 0.0, 0.85));

        // Layer 3: Sky Blue & Electric Blue liquid aurora ribbons
        float auroraMask = smoothstep(0.28, 0.86, crest * 0.8 + flowBand * 0.42);
        auroraMask *= (0.20 + 0.80 * rightDepth + 0.35 * localEnvelope);
        color = mix(color, u_colorSkyBlue, clamp(auroraMask * 0.68 * u_glowIntensity, 0.0, 0.78));

        // Electric blue accent ridge stimulated by organic crest + cursor wake
        float electricRidge = smoothstep(0.45, 0.95, crest + speedMag * 0.22 * localEnvelope);
        float electricStrength = electricRidge * (0.16 + 0.48 * rightDepth + 0.36 * wideEnvelope) * u_glowIntensity;
        color = mix(color, u_colorElectricBlue, clamp(electricStrength, 0.0, 0.62));

        // Layer 4: Subtle Deep Blue & Midnight Navy atmospheric depth (strictly restrained)
        float deepPocket = smoothstep(0.52, 0.98, length(q) * 0.62 + r.x * 0.35) * rightDepth * (1.0 - uv.y * 0.45);
        color = mix(color, u_colorDeepBlue, clamp(deepPocket * 0.36 * u_gradientIntensity, 0.0, 0.36));

        float navyWhisper = smoothstep(0.66, 1.0, deepPocket + speedMag * 0.14 * localEnvelope) * rightDepth;
        color = mix(color, u_colorMidnightNavy, clamp(navyWhisper * 0.16, 0.0, 0.18));

        // Ambient specular highlight along warped flow boundaries near cursor velocity
        float wakeHighlight = localEnvelope * (0.25 + 0.75 * speedMag) * smoothstep(0.2, 0.85, crest);
        color = mix(color, u_colorPureWhite, clamp(wakeHighlight * 0.24, 0.0, 0.24));

        // Left-side readability protection veil (keeps H1/body text crisp at all times)
        float leftCalmVeil = (1.0 - smoothstep(0.05, 0.52, uv.x)) * 0.42;
        color = mix(color, u_colorPureWhite, leftCalmVeil);

        // Layer 5: Soft bottom transition into the next section (#F5F7FA / #FFFFFF boundary)
        float bottomFade = smoothstep(0.14, 0.0, uv.y) * 0.65;
        color = mix(color, u_colorOffWhite, bottomFade);

        // Micro-grain dithering to prevent gradient banding
        float grain = (hash12(gl_FragCoord.xy + fract(u_time) * 100.0) - 0.5) * u_noiseIntensity;
        color += grain;

        gl_FragColor = vec4(clamp(color, 0.0, 1.0), 1.0);
    }
`;
