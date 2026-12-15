import { Link } from '@inertiajs/react';

export default function Pagination({ links, preserve = {} }) {
    if (!links || links.length <= 3) {
        return null;
    }

    return (
        <nav className="pagination" aria-label="Halaman">
            {links.map((link, index) => {
                const label = link.label === 'Previous' || link.label.includes('Previous') ? '‹' : link.label.includes('Next') ? '›' : link.label;
                const className = `page-link${link.active ? ' is-active' : ''}${link.url ? '' : ' is-off'}`;

                if (!link.url) {
                    return (
                        <span key={index} className={className}>
                            {label}
                        </span>
                    );
                }

                return (
                    <Link key={index} href={link.url} className={className} preserveState {...preserve}>
                        {label}
                    </Link>
                );
            })}
        </nav>
    );
}
