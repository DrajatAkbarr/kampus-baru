import { Head, Link, usePage } from '@inertiajs/react';
import Shell from '../../Components/Shell';
import { formatDate } from '../../lib/format';

export default function Kelas({ course, peserta, meetings }) {
    const { flash } = usePage().props;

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
                    <p className="dash-sub">{peserta} mahasiswa terdaftar</p>
                </header>

                {flash?.status && <p className="admin-flash">{flash.status}</p>}

                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Pertemuan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th className="num">Hadir</th>
                                <th className="num">Alpa</th>
                                <th />
                            </tr>
                        </thead>
                        <tbody>
                            {meetings.map((meeting) => (
                                <tr key={meeting.ke}>
                                    <td>{meeting.ke}</td>
                                    <td>{formatDate(meeting.tanggal)}</td>
                                    <td>
                                        <span className={`badge ${meeting.status === 'selesai' ? 'badge-hadir' : ''}`}>{meeting.status}</span>
                                    </td>
                                    <td className="num">{meeting.terisi ? `${meeting.hadir}/${meeting.terisi}` : '-'}</td>
                                    <td className="num">{meeting.terisi ? meeting.alpa : '-'}</td>
                                    <td className="row-actions">
                                        <Link href={`/dashboard/kelas/${course.kode_mk}/pertemuan/${meeting.ke}`} className="link-btn">
                                            {meeting.status === 'selesai' ? 'Koreksi' : 'Isi presensi'}
                                        </Link>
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

Kelas.layout = (page) => <Shell>{page}</Shell>;
