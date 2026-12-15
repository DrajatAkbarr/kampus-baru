import { useEffect, useRef, useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import Shell from '../Components/Shell';

const rows = [
    {
        index: '01',
        lead: 'Teknologi',
        word: 'Informasi',
        href: '/dosen?prodi=Informatika',
        image: '/images/campus/rumah-kaca.jpg',
        rule: '14%',
    },
    {
        index: '02',
        lead: 'Rekayasa &',
        word: 'Industri',
        href: '/dosen?prodi=Teknik%20Elektro',
        image: '/images/campus/asrama-pohon.jpg',
        rule: '30%',
    },
    {
        index: '03',
        lead: 'Bisnis &',
        word: 'Desain',
        href: '/dosen?prodi=Manajemen%20Bisnis',
        image: '/images/campus/taman.jpg',
        rule: '24%',
    },
];

const FOLLOW = 0.14;

export default function Programs() {
    const [active, setActive] = useState(null);
    const orb = useRef(null);
    const pointer = useRef({ x: 0, y: 0 });
    const current = useRef({ x: 0, y: 0, scale: 0, opacity: 0 });
    const target = useRef({ scale: 0, opacity: 0 });
    const frame = useRef(0);
    const placed = useRef(false);

    useEffect(() => {
        const node = orb.current;

        const tick = () => {
            const c = current.current;
            const size = node.offsetWidth;

            c.x += (pointer.current.x - c.x) * FOLLOW;
            c.y += (pointer.current.y - c.y) * FOLLOW;
            c.scale += (target.current.scale - c.scale) * 0.16;
            c.opacity += (target.current.opacity - c.opacity) * 0.2;

            node.style.transform = `translate(${c.x - size / 2}px, ${c.y - size / 2}px) scale(${c.scale})`;
            node.style.opacity = c.opacity;
            frame.current = requestAnimationFrame(tick);
        };

        frame.current = requestAnimationFrame(tick);

        return () => cancelAnimationFrame(frame.current);
    }, []);

    const move = (event) => {
        pointer.current = { x: event.clientX, y: event.clientY };

        if (!placed.current) {
            current.current.x = event.clientX;
            current.current.y = event.clientY;
            placed.current = true;
        }
    };

    const enter = (index, event) => {
        move(event);
        setActive(index);
        target.current = { scale: 1, opacity: 1 };
    };

    const leave = () => {
        setActive(null);
        target.current = { scale: 0.6, opacity: 0 };
    };

    return (
        <>
            <Head title="Program Studi" />
            <section className={`menu-rows${active !== null ? ' has-active' : ''}`} onMouseMove={move}>
                {rows.map((row, index) => (
                    <Link
                        key={row.index}
                        href={row.href}
                        className={`menu-row${active === index ? ' is-active' : ''}`}
                        onMouseEnter={(event) => enter(index, event)}
                        onMouseLeave={leave}
                    >
                        <span className="menu-row-rule" style={{ width: row.rule }} />
                        <span className="menu-row-index">/ {row.index}</span>
                        <h2 className="menu-row-title">
                            <em>{row.lead}</em>
                            <span>{row.word}</span>
                        </h2>
                        <span className="menu-row-rule is-fill" />
                    </Link>
                ))}
            </section>
            <div ref={orb} className="menu-orb" aria-hidden="true">
                {rows.map((row, index) => (
                    <img key={row.index} src={row.image} alt="" className={active === index ? 'is-on' : ''} />
                ))}
            </div>
        </>
    );
}

Programs.layout = (page) => <Shell>{page}</Shell>;
