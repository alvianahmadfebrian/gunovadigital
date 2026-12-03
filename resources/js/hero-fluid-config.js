/**
 * Centralized configuration for the GUNOVA DIGITAL Hero Interactive Fluid Background.
 * Adjust palette, motion dynamics, cursor physics, and adaptive rendering quality here.
 */
export const HERO_FLUID_CONFIG = {
    colors: {
        pureWhite: '#FFFFFF',
        offWhite: '#F8FAFF',
        iceBlue: '#DCEEFF',
        softBlue: '#8AC9FF',
        skyBlue: '#4DA6FF',
        electricBlue: '#007BFF',
        deepBlue: '#003D98',
        midnightNavy: '#06112D',
    },

    animation: {
        flowSpeed: 0.16,
        warpSpeed: 0.11,
        gradientIntensity: 0.88,
        glowIntensity: 0.56,
        noiseIntensity: 0.018,
    },

    interaction: {
        cursorSensitivity: 1.0,
        cursorRadius: 0.34,
        distortionStrength: 0.28,
        inertia: 0.085,
        damping: 0.91,
        recoverySpeed: 0.045,
        velocityBoost: 1.65,
        maxVelocity: 0.09,
    },

    rendering: {
        maxDpr: 2.0,
        mobileDpr: 1.25,
        mobileBreakpointPx: 768,
        mobileQualityScale: 0.72,
        lowPowerCoresThreshold: 4,
    },
};

/**
 * Convert a #RRGGBB hex string to normalized [r, g, b] floats for WebGL uniforms.
 */
export function hexToRgbNormalized(hex) {
    const clean = hex.replace('#', '');
    const value = parseInt(clean, 16);

    return [
        ((value >> 16) & 255) / 255,
        ((value >> 8) & 255) / 255,
        (value & 255) / 255,
    ];
}
