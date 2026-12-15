import { Head, Link } from '@inertiajs/react';
import Shell from '../../Components/Shell';
import { formatNumber } from '../../lib/format';

function Progress({ value }) {
    return (
        <span className="dash-bar" aria-hidden="true">
            <span className="dash-bar-fill" style={{ width: `${value ?? 0}%` }} />
        </span>
    );
}

export default function Mahasiswa({ profile, periode, courses, summary }) {
    const persen = summary.total ? Math.round((1000 * summary.hadir) / summary.total) / 10 : null;

    return (
        <>
            <Head title="Dashboard" />
            <section className="dash">
                <header className="dash-head">
                    <p className="dash-eyebrow">Portal mahasiswa · {periode}</p>
                    <h1 className="dash-title">{profile.nama}</h1>
                    <p className="dash-sub">
                        {profile.nim} · {profile.jurusan} · angkatan {profile.angkatan}
                    </p>
                </header>

                <div className="dash-stats">
                    <div className="dash-stat">
                        <span className="dash-stat-value">{courses.length}</span>
                        <span className="dash-stat-label">mata kuliah</span>
                    </div>
                    <div className="dash-stat">
                        <span className="dash-stat-value">{summary.sks}</span>
                        <span className="dash-stat-label">sks diambil</span>
                    </div>
                    <div className="dash-stat">
                        <span className="dash-stat-value">{persen === null ? '-' : `${persen}%`}</span>
                        <span className="dash-stat-label">kehadiran keseluruhan</span>
                    </div>
                    <div className={`dash-stat${summary.peringatan ? ' is-warn' : ''}`}>
                        <span className="dash-stat-value">{summary.peringatan}</span>
                        <span className="dash-stat-label">peringatan alpa</span>
                    </div>
                </div>

                <h2 className="dash-section">Mata kuliah semester ini</h2>
                <div className="dash-cards">
                    {courses.map((course) => (
                        <Link key={course.kode} href={`/dashboard/kehadiran/${course.kode}`} className={`dash-card${course.alpa > 3 ? ' is-warn' : ''}`}>
                            <span className="dash-card-code">
                                {course.kode} · {course.sks} sks
                            </span>
                            <h3 className="dash-card-title">{course.nama}</h3>
                            <span className="dash-card-sub">{course.dosen}</span>
                            <Progress value={course.persen} />
                            <span className="dash-card-foot">
                                <span>{course.persen === null ? 'Belum ada presensi' : `${course.persen}% hadir`}</span>
                                <span>
                                    {formatNumber(course.hadir)}H · {course.izin}I · {course.sakit}S · {course.alpa}A
                                </span>
                            </span>
                            {course.alpa > 3 && <span className="dash-flag">Alpa lebih dari 3 kali</span>}
                        </Link>
                    ))}
                </div>
            </section>
        </>
    );
}

Mahasiswa.layout = (page) => <Shell>{page}</Shell>;
