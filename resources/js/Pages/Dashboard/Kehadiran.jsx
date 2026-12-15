import { Head, Link } from '@inertiajs/react';
import Shell from '../../Components/Shell';
import { formatDate } from '../../lib/format';

export default function Kehadiran({ course, rows }) {
    return (
        <>
            <Head title={course.nama_mk} />
            <section className="dash">
                <header className="dash-head">
                    <Link href="/dashboard" className="dash-back">
                        ← Dashboard
                    </Link>
                    <p className="dash-eyebrow">
                        {course.kode_mk} · {course.sks} sks
                    </p>
                    <h1 className="dash-title">{course.nama_mk}</h1>
                    <p className="dash-sub">{course.dosen}</p>
                </header>

                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Pertemuan</th>
                                <th>Tanggal</th>
                                <th>Topik</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((row) => (
                                <tr key={row.ke}>
                                    <td>{row.ke}</td>
                                    <td>{formatDate(row.tanggal)}</td>
                                    <td>{row.topik}</td>
                                    <td>
                                        {row.status ? <span className={`badge badge-${row.status.toLowerCase()}`}>{row.status}</span> : <span className="badge">{row.selesai ? 'Tidak tercatat' : 'Belum berlangsung'}</span>}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </section>
        </>
    );
}

Kehadiran.layout = (page) => <Shell>{page}</Shell>;
