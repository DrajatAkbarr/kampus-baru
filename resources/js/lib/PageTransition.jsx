import { createContext, useCallback, useContext, useMemo, useRef } from 'react';
import { router } from '@inertiajs/react';

const TransitionContext = createContext({ go: (href) => router.visit(href) });

const ENTER_MS = 850;
const EXIT_MS = 950;
const EASING = 'cubic-bezier(0.65, 0, 0.35, 1)';

const ARC_PATH_TOP = 'M0 10 Q50 -10 100 10 Z';
const ARC_PATH_BOTTOM = 'M0 0 H100 V10 Q50 -10 0 10 Z';

export function usePageTransition() {
    return useContext(TransitionContext);
}

export function PageTransition({ children }) {
    const curtain = useRef(null);
    const cap = useRef(null);
    const busy = useRef(false);

    const go = useCallback((href) => {
        const node = curtain.current;

        if (!node || busy.current || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            router.visit(href);
            return;
        }

        busy.current = true;
        const height = window.innerHeight;
        const arc = cap.current.getBoundingClientRect().height;

        node.style.visibility = 'visible';
        node.style.pointerEvents = 'all';

        const enter = node.animate(
            [{ transform: `translateY(${height}px)` }, { transform: `translateY(${-arc}px)` }],
            { duration: ENTER_MS, easing: EASING, fill: 'forwards' },
        );

        const leave = () => {
            const exit = node.animate(
                [{ transform: `translateY(${-arc}px)` }, { transform: `translateY(${-(height + arc * 2)}px)` }],
                { duration: EXIT_MS, easing: EASING, fill: 'forwards' },
            );

            exit.onfinish = () => {
                node.style.visibility = 'hidden';
                node.style.pointerEvents = 'none';
                node.getAnimations().forEach((animation) => animation.cancel());
                busy.current = false;
            };
        };

        enter.onfinish = () => {
            router.visit(href, { onFinish: leave });
        };
    }, []);

    const value = useMemo(() => ({ go }), [go]);

    return (
        <TransitionContext.Provider value={value}>
            {children}
            <div ref={curtain} className="curtain" aria-hidden="true">
                <svg ref={cap} className="curtain-cap" viewBox="0 0 100 10" preserveAspectRatio="none">
                    <path d={ARC_PATH_TOP} />
                </svg>
                <div className="curtain-body" />
                <svg className="curtain-cap" viewBox="0 0 100 10" preserveAspectRatio="none">
                    <path d={ARC_PATH_BOTTOM} />
                </svg>
            </div>
        </TransitionContext.Provider>
    );
}
