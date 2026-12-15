import { createContext, useContext, useEffect, useRef } from 'react';
import Lenis from 'lenis';

const ScrollContext = createContext(null);

export function SmoothScroll({ children }) {
    const lenisRef = useRef(null);

    useEffect(() => {
        const lenis = new Lenis({
            duration: 1.25,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
        });
        lenisRef.current = lenis;

        let frame = requestAnimationFrame(function tick(time) {
            lenis.raf(time);
            frame = requestAnimationFrame(tick);
        });

        return () => {
            cancelAnimationFrame(frame);
            lenis.destroy();
            lenisRef.current = null;
        };
    }, []);

    return <ScrollContext.Provider value={lenisRef}>{children}</ScrollContext.Provider>;
}

export function useScrollLock(locked) {
    const lenisRef = useContext(ScrollContext);

    useEffect(() => {
        const lenis = lenisRef?.current;
        if (!lenis) return undefined;
        if (locked) {
            lenis.stop();
        } else {
            lenis.start();
        }
        return () => lenis.start();
    }, [locked, lenisRef]);
}
