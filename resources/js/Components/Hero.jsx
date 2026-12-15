import { useCallback, useEffect, useRef, useState } from 'react';
import { Link } from '@inertiajs/react';

const DURATION = 9000;

export default function Hero({ slides }) {
    const [index, setIndex] = useState(0);
    const [progress, setProgress] = useState(0);
    const startRef = useRef(performance.now());

    const go = useCallback(
        (next) => {
            startRef.current = performance.now();
            setProgress(0);
            setIndex((next + slides.length) % slides.length);
        },
        [slides.length],
    );

    useEffect(() => {
        let frame = 0;
        const tick = (now) => {
            const elapsed = now - startRef.current;
            if (elapsed >= DURATION) {
                startRef.current = now;
                setProgress(0);
                setIndex((current) => (current + 1) % slides.length);
            } else {
                setProgress(elapsed / DURATION);
            }
            frame = requestAnimationFrame(tick);
        };
        frame = requestAnimationFrame(tick);
        return () => cancelAnimationFrame(frame);
    }, [slides.length]);

    const slide = slides[index];

    return (
        <section className="hero">
            <Link
                href={slide.href}
                className="hero-slide"
                style={{ backgroundImage: `url("${slide.image}")` }}
            >
                <span className="hero-content">
                    <h3>{slide.title}</h3>
                    <span className="hero-cta">{slide.cta}</span>
                </span>
            </Link>

            <div className="hero-controls">
                <button type="button" className="hero-zone hero-zone-prev" onClick={() => go(index - 1)} aria-label="Sebelumnya" />
                <button type="button" className="hero-zone hero-zone-next" onClick={() => go(index + 1)} aria-label="Berikutnya" />
            </div>

            <div className="hero-progress">
                {slides.map((item, position) => {
                    const fill = position < index ? 1 : position === index ? progress : 0;
                    return (
                        <button
                            key={item.title}
                            type="button"
                            className="hero-segment"
                            onClick={() => go(position)}
                            aria-label={`Gambar ${position + 1}`}
                        >
                            <span className="hero-track">
                                <span className="hero-inner" style={{ transform: `scaleX(${fill})` }} />
                            </span>
                        </button>
                    );
                })}
            </div>
        </section>
    );
}
