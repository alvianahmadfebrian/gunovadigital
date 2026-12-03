import { HERO_FLUID_CONFIG, hexToRgbNormalized } from './hero-fluid-config.js';
import { HERO_VERTEX_SHADER, HERO_FRAGMENT_SHADER } from './hero-fluid-shader.js';

export class HeroFluidBackground {
    constructor(sectionEl, canvasEl, userConfig = {}) {
        this.section = sectionEl;
        this.canvas = canvasEl;
        this.config = this.mergeConfig(HERO_FLUID_CONFIG, userConfig);

        this.gl = null;
        this.ctx2d = null;
        this.program = null;
        this.positionBuffer = null;
        this.uniforms = {};

        this.mode = 'initializing';
        this.rafId = null;
        this.isDestroyed = false;
        this.isInViewport = true;
        this.isPageVisible = !document.hidden;
        this.reducedMotion = false;
        this.isTouchDevice = false;

        this.lastFrameTime = 0;
        this.elapsedTime = 0;
        this.qualityScale = 1.0;

        // Cursor state (normalized 0..1 with Y flipped for WebGL UV space)
        this.mouseTarget = { x: 0.68, y: 0.52 };
        this.mouseSmooth = { x: 0.68, y: 0.52 };
        this.mousePrev = { x: 0.68, y: 0.52 };
        this.velocity = { x: 0.0, y: 0.0 };
        this.interactionTarget = 0.0;
        this.interactionSmooth = 0.0;

        this.reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.coarsePointerQuery = window.matchMedia('(pointer: coarse)');

        this.boundHandlers = {};
        this.resizeObserver = null;
        this.intersectionObserver = null;

        this.init();
    }

    mergeConfig(base, overrides) {
        return {
            colors: { ...base.colors, ...(overrides.colors || {}) },
            animation: { ...base.animation, ...(overrides.animation || {}) },
            interaction: { ...base.interaction, ...(overrides.interaction || {}) },
            rendering: { ...base.rendering, ...(overrides.rendering || {}) },
        };
    }

    init() {
        this.reducedMotion = this.reducedMotionQuery.matches;
        this.isTouchDevice = this.coarsePointerQuery.matches || ('ontouchstart' in window && navigator.maxTouchPoints > 0 && window.innerWidth < 1024);

        const forceFallback = this.section.dataset.forceFallback === 'true';

        if (!forceFallback && this.initWebGL()) {
            this.mode = this.reducedMotion ? 'webgl-reduced-motion' : 'webgl';
        } else if (this.initCanvas2DFallback()) {
            this.mode = this.reducedMotion ? 'canvas2d-reduced-motion' : 'canvas2d-fallback';
        } else {
            this.mode = 'css-fallback';
        }

        this.bindEvents();
        this.resize(false);
        this.renderSingleFrame();

        if (!this.reducedMotion && this.mode !== 'css-fallback') {
            this.startLoop();
        }

        this.exposeDebugHandle();
    }

    initWebGL() {
        const contextOptions = {
            alpha: false,
            antialias: false,
            depth: false,
            stencil: false,
            powerPreference: 'high-performance',
            preserveDrawingBuffer: false,
        };

        const gl =
            this.canvas.getContext('webgl2', contextOptions) ||
            this.canvas.getContext('webgl', contextOptions) ||
            this.canvas.getContext('experimental-webgl', contextOptions);

        if (!gl) {
            return false;
        }

        const vertexShader = this.compileShader(gl, gl.VERTEX_SHADER, HERO_VERTEX_SHADER);
        const fragmentShader = this.compileShader(gl, gl.FRAGMENT_SHADER, HERO_FRAGMENT_SHADER);

        if (!vertexShader || !fragmentShader) {
            return false;
        }

        const program = gl.createProgram();
        gl.attachShader(program, vertexShader);
        gl.attachShader(program, fragmentShader);
        gl.linkProgram(program);

        if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
            console.warn('[GUNOVA HeroFluid] Program link failed:', gl.getProgramInfoLog(program));
            gl.deleteProgram(program);
            gl.deleteShader(vertexShader);
            gl.deleteShader(fragmentShader);
            return false;
        }

        gl.deleteShader(vertexShader);
        gl.deleteShader(fragmentShader);

        const buffer = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
        gl.bufferData(
            gl.ARRAY_BUFFER,
            new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]),
            gl.STATIC_DRAW
        );

        const positionAttr = gl.getAttribLocation(program, 'a_position');
        gl.enableVertexAttribArray(positionAttr);
        gl.vertexAttribPointer(positionAttr, 2, gl.FLOAT, false, 0, 0);

        this.gl = gl;
        this.program = program;
        this.positionBuffer = buffer;

        gl.useProgram(program);

        const uniformNames = [
            'u_time', 'u_resolution', 'u_mouse', 'u_mouseSmooth', 'u_velocity', 'u_interaction',
            'u_flowSpeed', 'u_warpSpeed', 'u_gradientIntensity', 'u_glowIntensity',
            'u_cursorRadius', 'u_distortionStrength', 'u_noiseIntensity', 'u_quality',
            'u_colorPureWhite', 'u_colorOffWhite', 'u_colorIceBlue', 'u_colorSoftBlue',
            'u_colorSkyBlue', 'u_colorElectricBlue', 'u_colorDeepBlue', 'u_colorMidnightNavy',
        ];

        this.uniforms = {};
        uniformNames.forEach((name) => {
            this.uniforms[name] = gl.getUniformLocation(program, name);
        });

        this.applyStaticUniforms();

        return true;
    }

    compileShader(gl, type, source) {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);

        if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
            console.warn('[GUNOVA HeroFluid] Shader compile error:', gl.getShaderInfoLog(shader));
            gl.deleteShader(shader);
            return null;
        }

        return shader;
    }

    applyStaticUniforms() {
        const gl = this.gl;
        if (!gl || !this.program) {
            return;
        }

        const { colors, animation, interaction } = this.config;

        gl.useProgram(this.program);
        gl.uniform1f(this.uniforms.u_flowSpeed, animation.flowSpeed);
        gl.uniform1f(this.uniforms.u_warpSpeed, animation.warpSpeed);
        gl.uniform1f(this.uniforms.u_gradientIntensity, animation.gradientIntensity);
        gl.uniform1f(this.uniforms.u_glowIntensity, animation.glowIntensity);
        gl.uniform1f(this.uniforms.u_cursorRadius, interaction.cursorRadius);
        gl.uniform1f(this.uniforms.u_distortionStrength, interaction.distortionStrength);
        gl.uniform1f(this.uniforms.u_noiseIntensity, animation.noiseIntensity);

        gl.uniform3fv(this.uniforms.u_colorPureWhite, hexToRgbNormalized(colors.pureWhite));
        gl.uniform3fv(this.uniforms.u_colorOffWhite, hexToRgbNormalized(colors.offWhite));
        gl.uniform3fv(this.uniforms.u_colorIceBlue, hexToRgbNormalized(colors.iceBlue));
        gl.uniform3fv(this.uniforms.u_colorSoftBlue, hexToRgbNormalized(colors.softBlue));
        gl.uniform3fv(this.uniforms.u_colorSkyBlue, hexToRgbNormalized(colors.skyBlue));
        gl.uniform3fv(this.uniforms.u_colorElectricBlue, hexToRgbNormalized(colors.electricBlue));
        gl.uniform3fv(this.uniforms.u_colorDeepBlue, hexToRgbNormalized(colors.deepBlue));
        gl.uniform3fv(this.uniforms.u_colorMidnightNavy, hexToRgbNormalized(colors.midnightNavy));
    }

    initCanvas2DFallback() {
        const ctx = this.canvas.getContext('2d');
        if (!ctx) {
            return false;
        }
        this.ctx2d = ctx;
        this.section.dataset.fluidMode = 'canvas2d';
        return true;
    }

    bindEvents() {
        this.boundHandlers.onPointerMove = (e) => {
            if (this.reducedMotion || this.isTouchDevice || e.pointerType === 'touch') {
                return;
            }
            const rect = this.section.getBoundingClientRect();
            if (rect.width <= 0 || rect.height <= 0) {
                return;
            }

            const nx = Math.min(1, Math.max(0, (e.clientX - rect.left) / rect.width));
            const ny = Math.min(1, Math.max(0, 1 - (e.clientY - rect.top) / rect.height));

            this.mouseTarget.x = nx;
            this.mouseTarget.y = ny;
            this.interactionTarget = 1.0;
        };

        this.boundHandlers.onPointerLeave = () => {
            this.interactionTarget = 0.0;
        };

        this.boundHandlers.onVisibilityChange = () => {
            this.isPageVisible = !document.hidden;
            if (this.isPageVisible && !this.reducedMotion) {
                this.lastFrameTime = performance.now();
                this.startLoop();
            } else {
                this.stopLoop();
            }
        };

        this.boundHandlers.onReducedMotionChange = (e) => {
            this.reducedMotion = e.matches;
            if (this.reducedMotion) {
                this.stopLoop();
                this.interactionTarget = 0.0;
                this.interactionSmooth = 0.0;
                this.velocity.x = 0;
                this.velocity.y = 0;
                this.mode = this.gl ? 'webgl-reduced-motion' : 'canvas2d-reduced-motion';
                this.renderSingleFrame();
            } else {
                this.mode = this.gl ? 'webgl' : 'canvas2d-fallback';
                this.lastFrameTime = performance.now();
                this.startLoop();
            }
            this.exposeDebugHandle();
        };

        this.boundHandlers.onContextLost = (e) => {
            e.preventDefault();
            this.stopLoop();
        };

        this.boundHandlers.onContextRestored = () => {
            if (this.initWebGL()) {
                this.resize();
                if (!this.reducedMotion) {
                    this.startLoop();
                } else {
                    this.renderSingleFrame();
                }
            }
        };

        this.section.addEventListener('pointermove', this.boundHandlers.onPointerMove, { passive: true });
        this.section.addEventListener('pointerleave', this.boundHandlers.onPointerLeave, { passive: true });
        document.addEventListener('visibilitychange', this.boundHandlers.onVisibilityChange);
        this.reducedMotionQuery.addEventListener('change', this.boundHandlers.onReducedMotionChange);
        this.canvas.addEventListener('webglcontextlost', this.boundHandlers.onContextLost);
        this.canvas.addEventListener('webglcontextrestored', this.boundHandlers.onContextRestored);

        if ('ResizeObserver' in window) {
            this.resizeObserver = new ResizeObserver(() => this.resize());
            this.resizeObserver.observe(this.section);
        } else {
            this.boundHandlers.onResize = () => this.resize();
            window.addEventListener('resize', this.boundHandlers.onResize, { passive: true });
        }

        if ('IntersectionObserver' in window) {
            this.intersectionObserver = new IntersectionObserver(
                (entries) => {
                    const entry = entries[0];
                    if (!entry) {
                        return;
                    }
                    this.isInViewport = entry.isIntersecting;
                    if (this.isInViewport && !this.reducedMotion && this.isPageVisible) {
                        this.lastFrameTime = performance.now();
                        this.startLoop();
                    } else if (!this.isInViewport) {
                        this.stopLoop();
                    }
                },
                { threshold: 0.01 }
            );
            this.intersectionObserver.observe(this.section);
        }
    }

    resize(renderOnReduced = true) {
        const rect = this.section.getBoundingClientRect();
        const width = Math.max(1, Math.floor(rect.width));
        const height = Math.max(1, Math.floor(rect.height));

        const { maxDpr, mobileDpr, mobileBreakpointPx, mobileQualityScale, lowPowerCoresThreshold } = this.config.rendering;
        const isMobileWidth = width < mobileBreakpointPx;
        const isLowPowerDevice = (navigator.hardwareConcurrency || 8) <= lowPowerCoresThreshold;

        const targetDpr = isMobileWidth || isLowPowerDevice
            ? Math.min(window.devicePixelRatio || 1, mobileDpr)
            : Math.min(window.devicePixelRatio || 1, maxDpr);

        this.qualityScale = isMobileWidth || isLowPowerDevice ? mobileQualityScale : 1.0;

        const pixelWidth = Math.max(1, Math.floor(width * targetDpr));
        const pixelHeight = Math.max(1, Math.floor(height * targetDpr));

        if (this.canvas.width !== pixelWidth || this.canvas.height !== pixelHeight) {
            this.canvas.width = pixelWidth;
            this.canvas.height = pixelHeight;
        }

        if (this.gl) {
            this.gl.viewport(0, 0, pixelWidth, pixelHeight);
        }

        if (this.reducedMotion && renderOnReduced) {
            this.renderSingleFrame();
        }
    }

    updatePhysics(dtSeconds) {
        const { inertia, damping, recoverySpeed, sensitivity, cursorSensitivity, velocityBoost, maxVelocity } = this.config.interaction;
        const frameScale = Math.min(dtSeconds * 60, 2.5);
        const lerpAlpha = 1 - Math.pow(1 - inertia, frameScale);
        const recoveryAlpha = 1 - Math.pow(1 - recoverySpeed, frameScale);
        const dampFactor = Math.pow(damping, frameScale);

        this.mousePrev.x = this.mouseSmooth.x;
        this.mousePrev.y = this.mouseSmooth.y;

        this.mouseSmooth.x += (this.mouseTarget.x - this.mouseSmooth.x) * lerpAlpha;
        this.mouseSmooth.y += (this.mouseTarget.y - this.mouseSmooth.y) * lerpAlpha;

        const sens = cursorSensitivity ?? sensitivity ?? 1.0;
        const dx = (this.mouseSmooth.x - this.mousePrev.x) * velocityBoost * sens;
        const dy = (this.mouseSmooth.y - this.mousePrev.y) * velocityBoost * sens;

        this.velocity.x = this.velocity.x * dampFactor + dx;
        this.velocity.y = this.velocity.y * dampFactor + dy;

        const velMag = Math.hypot(this.velocity.x, this.velocity.y);
        if (velMag > maxVelocity) {
            const scale = maxVelocity / velMag;
            this.velocity.x *= scale;
            this.velocity.y *= scale;
        }

        this.interactionSmooth += (this.interactionTarget - this.interactionSmooth) * recoveryAlpha;
    }

    renderSingleFrame() {
        if (this.isDestroyed) {
            return;
        }

        if (this.gl && this.program) {
            const gl = this.gl;
            gl.useProgram(this.program);
            gl.uniform1f(this.uniforms.u_time, this.elapsedTime);
            gl.uniform2f(this.uniforms.u_resolution, this.canvas.width, this.canvas.height);
            gl.uniform2f(this.uniforms.u_mouse, this.mouseTarget.x, this.mouseTarget.y);
            gl.uniform2f(this.uniforms.u_mouseSmooth, this.mouseSmooth.x, this.mouseSmooth.y);
            gl.uniform2f(this.uniforms.u_velocity, this.velocity.x, this.velocity.y);
            gl.uniform1f(this.uniforms.u_interaction, this.interactionSmooth);
            gl.uniform1f(this.uniforms.u_quality, this.qualityScale);
            gl.drawArrays(gl.TRIANGLES, 0, 6);
            return;
        }

        if (this.ctx2d) {
            this.renderCanvas2DFallback();
        }
    }

    renderCanvas2DFallback() {
        const ctx = this.ctx2d;
        const w = this.canvas.width;
        const h = this.canvas.height;
        const t = this.elapsedTime * 0.25;
        const { colors } = this.config;

        ctx.fillStyle = colors.offWhite;
        ctx.fillRect(0, 0, w, h);

        const waves = [
            {
                x: w * (0.68 + Math.sin(t * 0.8) * 0.08 + (this.mouseSmooth.x - 0.5) * 0.09 * this.interactionSmooth),
                y: h * (0.42 + Math.cos(t * 0.6) * 0.09 + (0.5 - this.mouseSmooth.y) * 0.09 * this.interactionSmooth),
                r: Math.max(w, h) * 0.52,
                color: 'rgba(77, 166, 255, 0.28)',
            },
            {
                x: w * (0.82 + Math.cos(t * 0.5) * 0.07 - this.velocity.x * 1.4),
                y: h * (0.68 + Math.sin(t * 0.7) * 0.07 + this.velocity.y * 1.4),
                r: Math.max(w, h) * 0.44,
                color: 'rgba(0, 123, 255, 0.20)',
            },
            {
                x: w * (0.54 + Math.sin(t * 0.4 + 1.5) * 0.06),
                y: h * (0.28 + Math.cos(t * 0.5 + 1.1) * 0.08),
                r: Math.max(w, h) * 0.48,
                color: 'rgba(220, 238, 255, 0.75)',
            },
        ];

        waves.forEach((wave) => {
            const grad = ctx.createRadialGradient(wave.x, wave.y, 0, wave.x, wave.y, wave.r);
            grad.addColorStop(0, wave.color);
            grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, w, h);
        });
    }

    startLoop() {
        if (this.rafId !== null || this.isDestroyed || this.reducedMotion) {
            return;
        }
        this.lastFrameTime = performance.now();

        const tick = (now) => {
            if (this.isDestroyed || !this.isInViewport || !this.isPageVisible || this.reducedMotion) {
                this.rafId = null;
                return;
            }

            const dt = Math.min(0.05, Math.max(0.001, (now - this.lastFrameTime) / 1000));
            this.lastFrameTime = now;
            this.elapsedTime += dt;

            this.updatePhysics(dt);
            this.renderSingleFrame();

            this.rafId = requestAnimationFrame(tick);
        };

        this.rafId = requestAnimationFrame(tick);
    }

    stopLoop() {
        if (this.rafId !== null) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
    }

    exposeDebugHandle() {
        this.section.dataset.fluidMode = this.mode;
        window.__gunovaHeroFluid = {
            getState: () => ({
                mode: this.mode,
                running: this.rafId !== null,
                reducedMotion: this.reducedMotion,
                isTouchDevice: this.isTouchDevice,
                elapsedTime: Number(this.elapsedTime.toFixed(3)),
                mouseTarget: { ...this.mouseTarget },
                mouseSmooth: { ...this.mouseSmooth },
                velocity: { ...this.velocity },
                interactionSmooth: Number(this.interactionSmooth.toFixed(4)),
            }),
        };
    }

    destroy() {
        this.isDestroyed = true;
        this.stopLoop();

        this.section.removeEventListener('pointermove', this.boundHandlers.onPointerMove);
        this.section.removeEventListener('pointerleave', this.boundHandlers.onPointerLeave);
        document.removeEventListener('visibilitychange', this.boundHandlers.onVisibilityChange);
        this.reducedMotionQuery.removeEventListener('change', this.boundHandlers.onReducedMotionChange);
        this.canvas.removeEventListener('webglcontextlost', this.boundHandlers.onContextLost);
        this.canvas.removeEventListener('webglcontextrestored', this.boundHandlers.onContextRestored);

        if (this.boundHandlers.onResize) {
            window.removeEventListener('resize', this.boundHandlers.onResize);
        }
        this.resizeObserver?.disconnect();
        this.intersectionObserver?.disconnect();

        if (this.gl) {
            if (this.positionBuffer) {
                this.gl.deleteBuffer(this.positionBuffer);
            }
            if (this.program) {
                this.gl.deleteProgram(this.program);
            }
        }
    }
}

export function initHeroFluidBackground() {
    const section = document.getElementById('hero-section');
    const canvas = document.getElementById('hero-fluid-canvas');

    if (!section || !canvas) {
        return null;
    }

    return new HeroFluidBackground(section, canvas);
}
