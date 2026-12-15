import { useEffect, useRef, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import { usePageTransition } from '../lib/PageTransition';

const left = [
    { label: 'Beranda', href: '/' },
    { label: 'Program Studi', href: '/program-studi' },
    { label: 'Fasilitas', href: '/fasilitas' },
    { label: 'Admisi', href: '/admisi' },
];

const right = [
    { label: 'Dosen', href: '/dosen' },
    { label: 'Tentang', href: '/tentang' },
    { label: 'Kontak', href: '/kontak' },
    { label: 'Portal', href: '/dashboard' },
];

const DRAW_DELAY = 700;

const ELLIPSE =
    'M16.7,13.4C26.8,6.9,42.7,2.7,60,2.7c29.7,0,55,12.2,55,27.3S90.4,57.3,60,57.3S5,44.9,5,30C5,23.8,9.4,18,16.7,13.4';

function Ellipse() {
    return (
        <svg viewBox="0 0 120 60" preserveAspectRatio="none" aria-hidden="true">
            <path d={ELLIPSE} vectorEffect="non-scaling-stroke" />
        </svg>
    );
}

function NavItem({ item, current, pending, onPick }) {
    const active = current === item.href || current.startsWith(`${item.href}/`) || current.startsWith(`${item.href}?`);
    const lit = active || pending === item.href;

    const handleClick = (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
        }

        event.preventDefault();

        if (!active && !pending) {
            onPick(item.href);
        }
    };

    return (
        <Link href={item.href} className={`nav-link${lit ? ' is-active' : ''}`} onClick={handleClick}>
            <Ellipse />
            {item.label}
        </Link>
    );
}

function Logo({ className = '' }) {
    const { brand } = usePage().props;
    const [first, ...rest] = brand.name.split(' ');

    return (
        <Link href="/" className={`logo ${className}`} aria-label={brand.name}>
            <span className="logo-top">{first.toUpperCase()}</span>
            <span className="logo-main">{rest.join(' ').toUpperCase()}</span>
            <span className="logo-sub">{brand.tagline}</span>
        </Link>
    );
}

export default function Header({ onMenu }) {
    const { url, props } = usePage();
    const user = props.auth.user;
    const transition = usePageTransition();
    const [pending, setPending] = useState(null);
    const timer = useRef(null);

    useEffect(() => {
        setPending(null);
    }, [url]);

    useEffect(() => () => clearTimeout(timer.current), []);

    const pick = (href) => {
        setPending(href);
        clearTimeout(timer.current);
        timer.current = setTimeout(() => transition.go(href), DRAW_DELAY);
    };

    return (
        <header className="site-header">
            <div className="header-side">
                <span className="lang-pin">
                    <svg viewBox="0 0 9 11" fill="currentColor" aria-hidden="true">
                        <path d="M4.5 0C2.2 0 .5 1.7.5 3.9c0 2.9 4 7.1 4 7.1s4-4.2 4-7.1C8.5 1.7 6.8 0 4.5 0Zm0 5.4a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z" />
                    </svg>
                    Id
                </span>
                <button type="button" className="burger" onClick={onMenu} aria-label="Buka menu">
                    <span />
                    <span />
                </button>
            </div>

            <nav className="header-nav" aria-label="Navigasi utama">
                <ul className="nav-list">
                    {left.map((item) => (
                        <li key={item.label}>
                            <NavItem item={item} current={url} pending={pending} onPick={pick} />
                        </li>
                    ))}
                </ul>
                <Logo />
                <ul className="nav-list">
                    {right.map((item) => (
                        <li key={item.label}>
                            <NavItem item={item} current={url} pending={pending} onPick={pick} />
                        </li>
                    ))}
                </ul>
            </nav>
            <Logo className="logo-mobile" />

            <div className="header-side">
                <div className="header-actions">
                    <Link
                        href={user ? '/dashboard' : '/masuk'}
                        className="account-btn"
                        aria-label={user ? 'Dashboard' : 'Masuk'}
                        title={user ? 'Dashboard' : 'Masuk'}
                    >
                        <svg viewBox="0 0 13 13" fill="none" stroke="currentColor" strokeWidth="1.1" aria-hidden="true">
                            <circle cx="6.5" cy="4" r="2.6" />
                            <path d="M1.5 12c.4-2.6 2.4-4 5-4s4.6 1.4 5 4" />
                        </svg>
                    </Link>
                    {user && (
                        <button
                            type="button"
                            className="account-btn"
                            onClick={() => router.post('/keluar')}
                            aria-label={`Keluar (${user.name})`}
                            title={`Keluar (${user.name})`}
                        >
                            <svg viewBox="0 0 13 13" fill="none" stroke="currentColor" strokeWidth="1.1" aria-hidden="true">
                                <path d="M5 1.5H1.5v10H5M8 4l2.5 2.5L8 9M10.5 6.5H4.5" />
                            </svg>
                        </button>
                    )}
                </div>
            </div>
        </header>
    );
}

export { left as menuLeft, right as menuRight };
