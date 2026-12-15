import { Head } from '@inertiajs/react';
import Shell from '../Components/Shell';
import Reveal from '../Components/Reveal';
import Split from '../Components/Split';

export default function Facilities() {
    return (
        <>
            <Head title="Fasilitas" />
            <section className="quote section-intro">
                <Reveal as="p" className="quote-text">
                    Ruang belajar, tempat berkumpul, dan hunian mahasiswa tersebar dalam satu kawasan hijau yang bisa dijangkau dengan berjalan kaki.
                </Reveal>
            </section>
            <Split
                side="left"
                eyebrow="HUNIAN"
                title="Asrama mahasiswa"
                text="Dua blok asrama berada di tengah kawasan kampus, dengan halaman terbuka dan jalur pejalan kaki menuju ruang kelas."
                href="/admisi"
                linkLabel="Informasi admisi"
                image="/images/campus/asrama-3.jpg"
            />
            <Split
                side="right"
                eyebrow="RUANG BERSAMA"
                title="Pendopo dan taman"
                text="Pendopo joglo dan taman teduh dipakai untuk diskusi kelompok, kegiatan organisasi, dan istirahat di sela kuliah."
                href="/kontak"
                linkLabel="Kunjungi kampus"
                image="/images/campus/joglo.jpg"
            />
            <Split
                side="left"
                eyebrow="IBADAH"
                title="Masjid kampus"
                text="Bangunan dua lantai dengan jendela berornamen, terbuka untuk mahasiswa, dosen, dan tamu kampus."
                href="/tentang"
                linkLabel="Tentang kampus"
                image="/images/campus/masjid-1.jpg"
            />
        </>
    );
}

Facilities.layout = (page) => <Shell>{page}</Shell>;
