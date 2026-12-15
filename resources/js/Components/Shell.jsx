import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { SmoothScroll, useScrollLock } from '../lib/SmoothScroll';
import { PageTransition } from '../lib/PageTransition';
import Header, { menuLeft, menuRight } from './Header';
import Footer from './Footer';

function MobileMenu({ open, onClose }) {
    const items = [...menuLeft, ...menuRight];

    return (
        <div className={`mobile-menu${open ? ' is-open' : ''}`} aria-hidden={!open}>
            <button type="button" className="close-btn is-dark" onClick={onClose} aria-label="Tutup menu" />
            <ul>
                {items.map((item) => (
                    <li key={item.label}>
                        <Link href={item.href} onClick={onClose}>
                            {item.label}
                        </Link>
                    </li>
                ))}
            </ul>
        </div>
    );
}

function Frame({ children }) {
    const [menuOpen, setMenuOpen] = useState(false);

    useScrollLock(menuOpen);

    return (
        <>
            <Header onMenu={() => setMenuOpen(true)} />
            <div className="frame">{children}</div>
            <Footer />
            <MobileMenu open={menuOpen} onClose={() => setMenuOpen(false)} />
        </>
    );
}

export default function Shell({ children }) {
    return (
        <SmoothScroll>
            <PageTransition>
                <Frame>{children}</Frame>
            </PageTransition>
        </SmoothScroll>
    );
}
