import { forwardRef, useEffect, useRef, useState } from 'react';

const Reveal = forwardRef(function Reveal({ as: Tag = 'div', kind = 'rise', className = '', children, ...rest }, outer) {
    const inner = useRef(null);
    const ref = (node) => {
        inner.current = node;
        if (typeof outer === 'function') outer(node);
        else if (outer) outer.current = node;
    };
    const [shown, setShown] = useState(false);

    useEffect(() => {
        const node = inner.current;
        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    setShown(true);
                    observer.disconnect();
                }
            },
            { rootMargin: '0px 0px -12% 0px' },
        );
        observer.observe(kind === 'slide' && node.parentElement ? node.parentElement : node);
        return () => observer.disconnect();
    }, [kind]);

    return (
        <Tag ref={ref} data-reveal={kind} className={`${className}${shown ? ' is-in' : ''}`} {...rest}>
            {children}
        </Tag>
    );
});

export default Reveal;
