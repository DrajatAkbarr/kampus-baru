import { Head, Link } from '@inertiajs/react';
import Shell from '../Components/Shell';
import Reveal from '../Components/Reveal';
import ArrowLink from '../Components/ArrowLink';

const paths = [
    { name: 'Jalur Prestasi', text: 'Seleksi berdasarkan nilai rapor dan prestasi akademik atau non-akademik.', info: 'Gelombang 1 · Januari – Maret' },
    { name: 'Jalur Tes Tulis', text: 'Tes kemampuan dasar dan bidang studi yang dipilih, dilaksanakan di kampus.', info: 'Gelombang 2 · April – Juni' },
];

export default function Admission() {
    return (
        <>
            <Head title="Admisi" />
            <section className="split split-right member-hero">
                <Reveal className="split-text">
                    <p className="split-eyebrow">Institut Nusantara · Admisi</p>
                    <div className="split-mask">
                        <Reveal as="h2" kind="slide" className="split-title is-big">
                            Calon Mahasiswa
                        </Reveal>
                    </div>
                    <p className="split-body">
                        Enam program studi menerima mahasiswa baru setiap tahun. Pilih jalur yang sesuai, lalu hubungi tim admisi untuk jadwal dan persyaratan terbaru.
                    </p>
                    <ArrowLink href="/kontak">Hubungi admisi</ArrowLink>
                </Reveal>
                <span className="split-line" />
                <div className="split-media">
                    <Reveal kind="picture" className="split-picture">
                        <img src="/images/campus/asrama-1.jpg" alt="Kawasan kampus dari atas" />
                    </Reveal>
                </div>
            </section>
            <section className="member-packs">
                <Reveal as="h2" className="member-packs-title">
                    Jalur Masuk
                </Reveal>
                <div className="member-packs-list">
                    {paths.map((path) => (
                        <Reveal key={path.name} className="member-pack">
                            <h3>{path.name}</h3>
                            <p>{path.text}</p>
                            <div className="member-pack-bar">
                                <span className="member-pack-price">{path.info}</span>
                                <Link href="/kontak" className="member-pack-link">
                                    Tanya
                                </Link>
                            </div>
                        </Reveal>
                    ))}
                </div>
            </section>
        </>
    );
}

Admission.layout = (page) => <Shell>{page}</Shell>;
