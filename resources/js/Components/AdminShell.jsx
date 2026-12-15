import { Link, router, usePage } from '@inertiajs/react';

const nav = [
    ['Dashboard', '/dashboard'],
    ['Mahasiswa', '/mahasiswa'],
    ['Mata kuliah', '/mata-kuliah'],
    ['Presensi', '/presensi'],
    ['Laporan', '/laporan'],
    ['Audit', '/audit'],
];

export default function AdminShell({ children }) {
    const { auth, urls, flash, errors, brand } = usePage().props;
    const { url } = usePage();

    return (
        <>
            <header className="site-header admin-header">
                <div className="header-side" />
                <div className="admin-bar">
                    <span className="logo-top">{brand.name.toUpperCase()}</span>
                    <span className="admin-bar-title">Panel Admin</span>
                    <span className="admin-bar-user">
                        {auth.user && (
                            <>
                                {auth.user.name} · {auth.user.role}
                                <button type="button" className="admin-logout" onClick={() => router.post('/keluar')}>
                                    Keluar
                                </button>
                            </>
                        )}
                    </span>
                </div>
                <div className="header-side" />
            </header>
            <div className="frame admin-frame">
                {auth.user && (
                    <nav className="admin-nav" aria-label="Menu admin">
                        {nav.map(([label, href]) => (
                            <Link key={href} href={href} className={`admin-nav-link${url.startsWith(href) ? ' is-active' : ''}`}>
                                {label}
                            </Link>
                        ))}
                    </nav>
                )}
                {flash?.status && <p className="admin-flash">{flash.status}</p>}
                {errors?.delete && <p className="admin-flash is-error">{errors.delete}</p>}
                {children}
            </div>
            <footer className="admin-foot">
                <a href={urls.public}>Lihat situs publik</a>
            </footer>
        </>
    );
}
