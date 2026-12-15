import { Link } from '@inertiajs/react';

export default function ArrowLink({ href, children, light = false }) {
    return (
        <Link href={href} className={`cta${light ? ' cta-light' : ''}`}>
            <span>{children}</span>
            <svg viewBox="0 0 119.9 51.4" aria-hidden="true">
                <path d="M0 25.7H117.5M92.5 1.2l25 24.5-25 24.5" vectorEffect="non-scaling-stroke" />
            </svg>
        </Link>
    );
}
