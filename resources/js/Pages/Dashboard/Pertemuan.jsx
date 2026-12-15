import { Head, Link, useForm } from '@inertiajs/react';
import Shell from '../../Components/Shell';
import { formatDate } from '../../lib/format';

const STATUSES = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

export default function Pertemuan({ course, meeting, students }) {
    const form = useForm({ status: Object.fromEntries(students.map((s) => [s.nim, s.status])) });

    const set = (nim, status) => form.setData('status', { ...form.data.status, [nim]: status });
    const setAll = (status) => form.setData('status', Object.fromEntries(students.map((s) => [s.nim, status])));

    const counts = STATUSES.map((name) => [name, Object.values(form.data.status).filter((v) => v === name).length]);

    const submit = (event) => {
        event.preventDefault();
        form.post(`/dashboard/kelas/${course.kode_mk}/pertemuan/${meeting.ke}`);
    };

    return (
        <>
            <Head title={`Presensi pertemuan ${meeting.ke}`} />
            <section className="dash">
                <header className="dash-head">
                    <Link href={`/dashboard/kelas/${course.kode_mk}`} className="dash-back">
                        ← {course.nama_mk}
                    </Link>
                    <p className="dash-eyebrow">
                        Pertemuan {meeting.ke} · {formatDate(meeting.tanggal)}
                    </p>
                    <h1 className="dash-title">Presensi {course.kode_mk}</h1>
                    <p className="dash-sub">
                        {counts.map(([name, n]) => `${name} ${n}`).join(' · ')}
                    </p>
                </header>

                <form onSubmit={submit}>
                    <div className="dash-tools">
                        <span>Tandai semua:</span>
                        {STATUSES.map((name) => (
                            <button key={name} type="button" className="link-btn" onClick={() => setAll(name)}>
                                {name}
                            </button>
                        ))}
                    </div>
                    {form.errors.status && <p className="field-error">{form.errors.status}</p>}
                    <div className="table-wrap">
                        <table className="table">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {students.map((student) => (
                                    <tr key={student.nim}>
                                        <td>{student.nim}</td>
                                        <td>{student.nama}</td>
                                        <td>
                                            <span className="seg">
                                                {STATUSES.map((name) => (
                                                    <label key={name} className={`seg-item${form.data.status[student.nim] === name ? ' is-on' : ''}`}>
                                                        <input type="radio" name={student.nim} checked={form.data.status[student.nim] === name} onChange={() => set(student.nim, name)} />
                                                        {name}
                                                    </label>
                                                ))}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <div className="form-actions">
                        <button type="submit" className="auth-submit" disabled={form.processing}>
                            Simpan presensi
                        </button>
                        <Link href={`/dashboard/kelas/${course.kode_mk}`} className="link-btn">
                            Batal
                        </Link>
                    </div>
                </form>
            </section>
        </>
    );
}

Pertemuan.layout = (page) => <Shell>{page}</Shell>;
