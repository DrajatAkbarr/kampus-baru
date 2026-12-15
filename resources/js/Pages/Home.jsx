import { Head } from '@inertiajs/react';
import Shell from '../Components/Shell';
import Hero from '../Components/Hero';
import Reveal from '../Components/Reveal';
import ArrowLink from '../Components/ArrowLink';
import Split from '../Components/Split';
import { formatNumber } from '../lib/format';

const slides = [
    { title: 'Kampus yang tumbuh bersama mahasiswanya', image: '/images/campus/hero-asrama.jpg', href: '/tentang', cta: 'Kenali kampus' },
    { title: 'Belajar bahasa di tengah taman', image: '/images/campus/hero-bahasa.jpg', href: '/fasilitas', cta: 'Lihat fasilitas' },
    { title: 'Asrama dekat dengan ruang kelas', image: '/images/campus/hero-menara.jpg', href: '/admisi', cta: 'Informasi admisi' },
    { title: 'Laboratorium di antara pepohonan', image: '/images/campus/hero-rumah-kaca.jpg', href: '/program-studi', cta: 'Program studi' },
];

const quote =
    'Institut Nusantara adalah kampus teknologi dan bisnis yang mencatat setiap pertemuan kelas dengan teliti. Kehadiran bukan sekadar angka: ia adalah cara kami memastikan setiap mahasiswa didampingi sampai lulus.';

export default function Home({ stats }) {
    const figures = [
        [stats.mahasiswa, 'mahasiswa'],
        [stats.dosen, 'dosen'],
        [stats.mata_kuliah, 'mata kuliah'],
        [stats.prodi, 'program studi'],
    ];

    return (
        <>
            <Head title="Beranda" />
            <Hero slides={slides} />

            <section className="quote">
                <Reveal as="p" className="quote-text">
                    {quote}
                </Reveal>
            </section>

            <Split
                side="left"
                title="Belajar dengan pendampingan yang tercatat"
                text="Setiap dosen mengisi presensi tiap pertemuan, dan setiap mahasiswa dapat melihat rekap kehadirannya sendiri kapan saja lewat portal."
                href="/masuk"
                linkLabel="Buka portal"
                image="/images/campus/asrama-1.jpg"
            />

            <Split
                side="right"
                eyebrow="ENAM PROGRAM STUDI"
                title="Program"
                big
                text="Dari informatika sampai desain komunikasi visual, setiap program memiliki dosen dan mata kuliah yang jelas."
                href="/program-studi"
                linkLabel="Jelajahi"
                image="/images/campus/joglo.jpg"
            />

            <section className="figures">
                {figures.map(([value, label]) => (
                    <Reveal key={label} as="div" className="figure">
                        <span className="figure-value">{formatNumber(value)}</span>
                        <span className="figure-label">{label}</span>
                    </Reveal>
                ))}
            </section>

            <section className="hero hero-single">
                <div className="hero-slide" style={{ backgroundImage: 'url("/images/campus/hero-asrama.jpg")' }}>
                    <span className="hero-content">
                        <h3>Penerimaan mahasiswa baru</h3>
                        <ArrowLink href="/admisi" light>
                            Selengkapnya
                        </ArrowLink>
                    </span>
                </div>
            </section>
        </>
    );
}

Home.layout = (page) => <Shell>{page}</Shell>;
