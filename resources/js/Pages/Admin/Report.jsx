import { Head, router } from '@inertiajs/react';
import AdminShell from '../../Components/AdminShell';
import { PageHead } from '../../Components/AdminBits';
import { formatNumber } from '../../lib/format';

export default function Report({ jurusan, alpa, matkul, bulanan, kode_mk, daftar_mk, periode }) {
    const months = [...new Set(bulanan.map((row) => row.bulan))];
    const count = (bulan, status) => bulanan.find((row) => row.bulan === bulan && row.status === status)?.jumlah ?? 0;

    return (
        <>
            <Head title="Laporan — Admin" />
            <section className="admin-main">
                <PageHead title={`Laporan ${periode}`} />

                <h2 className="admin-sub">Kehadiran per program studi</h2>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Program studi</th>
                                <th className="num">Catatan</th>
                                <th className="num">Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            {jurusan.map((row) => (
                                <tr key={row.jurusan}>
                                    <td>{row.jurusan}</td>
                                    <td className="num">{formatNumber(row.total)}</td>
                                    <td className="num">{row.persen_hadir}%</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <h2 className="admin-sub">Mata kuliah dengan alpa terbanyak</h2>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Mata kuliah</th>
                                <th className="num">Alpa</th>
                                <th className="num">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            {matkul.map((row) => (
                                <tr key={row.kode_mk}>
                                    <td>{row.kode_mk}</td>
                                    <td>{row.nama_mk}</td>
                                    <td className="num">{formatNumber(row.alpa)}</td>
                                    <td className="num">{row.persen_alpa}%</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <h2 className="admin-sub">Mahasiswa alpa lebih dari 3 kali</h2>
                <div className="filters">
                    <select className="field-input" value={kode_mk} onChange={(event) => router.get('/laporan', { kode_mk: event.target.value }, { preserveState: true })}>
                        {daftar_mk.map((mk) => (
                            <option key={mk.kode_mk} value={mk.kode_mk}>
                                {mk.kode_mk} · {mk.nama_mk}
                            </option>
                        ))}
                    </select>
                </div>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th className="num">Jumlah alpa</th>
                            </tr>
                        </thead>
                        <tbody>
                            {alpa.length === 0 && (
                                <tr>
                                    <td colSpan={3}>Tidak ada mahasiswa yang melewati batas.</td>
                                </tr>
                            )}
                            {alpa.map((row) => (
                                <tr key={row.nim}>
                                    <td>{row.nim}</td>
                                    <td>{row.nama}</td>
                                    <td className="num">{row.jumlah}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <h2 className="admin-sub">Status per bulan</h2>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                {['Hadir', 'Izin', 'Sakit', 'Alpa'].map((name) => (
                                    <th key={name} className="num">
                                        {name}
                                    </th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {months.map((bulan) => (
                                <tr key={bulan}>
                                    <td>{bulan}</td>
                                    {['Hadir', 'Izin', 'Sakit', 'Alpa'].map((name) => (
                                        <td key={name} className="num">
                                            {formatNumber(count(bulan, name))}
                                        </td>
                                    ))}
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </section>
        </>
    );
}

Report.layout = (page) => <AdminShell>{page}</AdminShell>;
