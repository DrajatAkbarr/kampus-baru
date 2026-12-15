import { usePage } from '@inertiajs/react';

const places = ['Surabaya — Indonesia', 'Sidoarjo — Indonesia', 'Malang — Indonesia'];

function UnderlineLink({ href = '#', children }) {
    return (
        <a href={href} onClick={href === '#' ? (event) => event.preventDefault() : undefined}>
            {children}
        </a>
    );
}

export default function Footer() {
    const { brand } = usePage().props;

    return (
        <footer className="site-footer">
            <div className="footer-top">
                <div>
                    <div className="footer-title">
                        {brand.name}<sup> ✦</sup>
                    </div>
                    <div className="footer-address">
                        <p style={{ margin: 0, maxWidth: 150 }}>Jl. Kampus Nusantara No. 1, Surabaya · Indonesia</p>
                        <ul className="footer-list">
                            <li>
                                T. <UnderlineLink href="tel:+623100000000">+62 31 0000 0000</UnderlineLink>
                            </li>
                            <li>
                                M. <UnderlineLink href="mailto:info@kampus.test">info@kampus.test</UnderlineLink>
                            </li>
                        </ul>
                    </div>
                </div>

                <div>
                    <div className="footer-title">Lokasi</div>
                    <ul className="footer-list">
                        {places.map((place) => (
                            <li key={place}>
                                <UnderlineLink>{place}</UnderlineLink>
                            </li>
                        ))}
                    </ul>
                </div>

                <div>
                    <div className="footer-title">Ikuti</div>
                    <ul className="footer-list">
                        <li>
                            <UnderlineLink>Instagram</UnderlineLink>
                        </li>
                        <li>
                            <UnderlineLink>Facebook</UnderlineLink>
                        </li>
                    </ul>
                </div>

                <div>
                    <div className="footer-title">Bahasa</div>
                    <ul className="footer-list">
                        <li>Indonesia</li>
                    </ul>
                </div>
            </div>

            <div className="footer-bottom">
                <p style={{ margin: 0 }}>© {brand.name} {new Date().getFullYear()}</p>
                <ul>
                    <li>
                        <UnderlineLink>Syarat</UnderlineLink>
                    </li>
                    <li>·</li>
                    <li>
                        <UnderlineLink>Aksesibilitas</UnderlineLink>
                    </li>
                    <li>·</li>
                    <li>
                        <UnderlineLink>Privasi</UnderlineLink>
                    </li>
                    <li>·</li>
                    <li>
                        <UnderlineLink>Cookie</UnderlineLink>
                    </li>
                </ul>
            </div>
        </footer>
    );
}
