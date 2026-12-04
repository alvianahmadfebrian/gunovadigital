import { ArrowRight, BookOpen, Code2, Play, Rocket } from 'lucide-react';
import { COPY, HIGHLIGHTS } from './config';
import { MagneticButton } from './magnetic-button';

const HIGHLIGHT_ICONS = {
    rocket: Rocket,
    code: Code2,
    book: BookOpen,
} as const;

const rise = (delay: number) => ({ style: { animationDelay: `${delay}s` } });

export const HeroCopy = ({
    productsUrl,
    demoUrl,
}: {
    productsUrl: string;
    demoUrl: string;
}) => (
    <div className="flex flex-col justify-center">
        <p
            {...rise(0.08)}
            data-splash-reveal
            className="core-rise inline-flex w-fit items-center gap-2.5 border border-[color:var(--hero-line)] bg-[color:var(--hero-page)] px-3 py-1.5 text-xs font-semibold tracking-wider uppercase text-[color:var(--hero-ink)] rounded-xs"
        >
            <span aria-hidden className="core-dot size-2 bg-[color:var(--hero-accent)]" />
            <span>{COPY.eyebrow}</span>
        </p>

        <h1
            id="core-hero-title"
            {...rise(0.16)}
            data-splash-reveal
            className="core-rise core-h1 font-display mt-6 font-bold text-[color:var(--hero-ink)]"
        >
            {COPY.headline.map((line, i) => (
                <span key={line} className="block">
                    {line}
                    {i === COPY.headline.length - 1 && (
                        <span className="text-[color:var(--hero-accent)]"> {COPY.accentWord}</span>
                    )}
                </span>
            ))}
        </h1>

        <p
            {...rise(0.28)}
            data-splash-reveal
            className="core-rise mt-5 max-w-[32rem] text-base leading-relaxed text-[color:var(--hero-grey)] sm:text-[17px]"
        >
            {COPY.body}
        </p>

        <div {...rise(0.38)} data-splash-reveal className="core-rise mt-8 flex flex-wrap items-center gap-4">
            <MagneticButton
                label={COPY.primaryCta}
                variant="primary"
                href={productsUrl}
                icon={<ArrowRight className="size-[17px]" strokeWidth={1.9} />}
                iconPosition="right"
                iconClassName="core-magnetic-arrow"
            />

            <MagneticButton
                label={COPY.secondaryCta}
                variant="secondary"
                href={demoUrl}
                icon={<Play className="size-4 fill-transparent" strokeWidth={1.85} />}
                iconPosition="left"
                iconClassName="core-magnetic-play"
            />
        </div>

        <dl
            {...rise(0.52)}
            data-splash-reveal
            className="core-rise mt-10 grid grid-cols-1 gap-4 border-t border-[color:var(--hero-line)] pt-6 sm:grid-cols-3"
        >
            {HIGHLIGHTS.map(({ title, subtitle, icon }) => {
                const Icon = HIGHLIGHT_ICONS[icon];

                return (
                    <div key={title} className="flex items-start gap-2.5">
                        <Icon
                            className="mt-0.5 size-4 shrink-0 text-[color:var(--hero-accent)]"
                            strokeWidth={1.8}
                            aria-hidden
                        />
                        <div>
                            <dt className="font-display text-sm font-bold text-[color:var(--hero-ink)]">
                                {title}
                            </dt>
                            <dd className="text-xs text-[color:var(--hero-grey)]">{subtitle}</dd>
                        </div>
                    </div>
                );
            })}
        </dl>
    </div>
);
