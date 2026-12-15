import { Head, Link } from '@inertiajs/react';
import Shell from '../Components/Shell';
import Reveal from '../Components/Reveal';
import Pagination from '../Components/Pagination';

export default function Lecturers({ lecturers, prodi, filters }) {
    return (
        <>
            <Head title="Dosen" />
            <section className="quote section-intro">
                <Reveal as="p" className="quote-text">
                    Pengajar yang mendampingi mahasiswa di setiap mata kuliah, dari kelas pertama sampai tugas akhir.
                </Reveal>
            </section>
            <nav className="lect-filter" aria-label="Filter program studi">
                <Link href="/dosen" className={`lect-chip${filters.prodi === '' ? ' is-active' : ''}`}>
                    Semua
                </Link>
                {prodi.map((name) => (
                    <Link key={name} href={`/dosen?prodi=${encodeURIComponent(name)}`} className={`lect-chip${filters.prodi === name ? ' is-active' : ''}`}>
                        {name}
                    </Link>
                ))}
            </nav>
            <section className="card-grid">
                {lecturers.data.map((lecturer) => (
                    <Reveal key={lecturer.id} as="article" className="info-card">
                        <span className="info-card-meta">{lecturer.prodi}</span>
                        <h3 className="info-card-title">{lecturer.nama}</h3>
                        <span className="info-card-foot">{lecturer.kelas} mata kuliah</span>
                    </Reveal>
                ))}
            </section>
            <Pagination links={lecturers.links} />
        </>
    );
}

Lecturers.layout = (page) => <Shell>{page}</Shell>;
