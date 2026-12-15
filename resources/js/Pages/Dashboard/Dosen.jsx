import { Head, Link, usePage } from '@inertiajs/react';
import Shell from '../../Components/Shell';

export default function Dosen({ profile, periode, courses }) {
    const { flash } = usePage().props;

    return (
        <>
            <Head title="Dashboard" />
            <section className="dash">
                <header className="dash-head">
                    <p className="dash-eyebrow">Portal dosen · {periode}</p>
                    <h1 className="dash-title">{profile.nama}</h1>
                    <p className="dash-sub">
                        NIDN {profile.nidn} · {profile.prodi}
                    </p>
                </header>

                {flash?.status && <p className="admin-flash">{flash.status}</p>}

                <h2 className="dash-section">Kelas yang Anda ampu</h2>
                {courses.length === 0 && <p className="dash-sub">Belum ada kelas pada periode ini.</p>}
                <div className="dash-cards">
                    {courses.map((course) => (
                        <Link key={course.kode} href={`/dashboard/kelas/${course.kode}`} className="dash-card">
                            <span className="dash-card-code">
                                {course.kode} · {course.sks} sks
                            </span>
                            <h3 className="dash-card-title">{course.nama}</h3>
                            <span className="dash-card-sub">{course.prodi}</span>
                            <span className="dash-bar" aria-hidden="true">
                                <span className="dash-bar-fill" style={{ width: `${(100 * course.selesai) / course.total}%` }} />
                            </span>
                            <span className="dash-card-foot">
                                <span>
                                    {course.selesai} dari {course.total} pertemuan selesai
                                </span>
                                <span>{course.peserta} mahasiswa</span>
                            </span>
                        </Link>
                    ))}
                </div>
            </section>
        </>
    );
}

Dosen.layout = (page) => <Shell>{page}</Shell>;
