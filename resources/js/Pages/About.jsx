import { Head } from '@inertiajs/react';
import Shell from '../Components/Shell';
import Reveal from '../Components/Reveal';
import Split from '../Components/Split';
import { formatNumber } from '../lib/format';

export default function About({ stats }) {
    const figures = [
        [stats.mahasiswa, 'mahasiswa'],
        [stats.dosen, 'dosen'],
        [stats.mata_kuliah, 'mata kuliah'],
        [stats.prodi, 'program studi'],
    ];

    return (
        <>
            <Head title="Tentang" />
            <section className="quote section-intro">
                <Reveal as="p" className="quote-text">
                    Kami percaya kampus yang baik tahu siapa yang hadir, siapa yang perlu dibantu, dan kapan harus bertindak.
                </Reveal>
            </section>
            <Split
                side="left"
                eyebrow="TENTANG KAMI"
                title="Satu kampus, satu catatan"
                text="Institut Nusantara menyatukan data akademik, jadwal, dan presensi dalam satu sistem. Dosen mengisi kehadiran setiap pertemuan, mahasiswa memantau rekapnya, dan pengelola membaca laporan yang sama."
                href="/fasilitas"
                linkLabel="Lihat fasilitas"
                image="/images/campus/asrama-2.jpg"
            />
            <section className="figures">
                {figures.map(([value, label]) => (
                    <Reveal key={label} as="div" className="figure">
                        <span className="figure-value">{formatNumber(value)}</span>
                        <span className="figure-label">{label}</span>
                    </Reveal>
                ))}
            </section>
        </>
    );
}

About.layout = (page) => <Shell>{page}</Shell>;
