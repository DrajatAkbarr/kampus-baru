import { Head } from '@inertiajs/react';
import AdminShell from '../../Components/AdminShell';
import { PageHead } from '../../Components/AdminBits';
import { formatNumber } from '../../lib/format';

const STATUSES = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

export default function Dashboard({ stats, status, bulanan, periode }) {
    const total = stats.presensi || 1;

    return (
        <>
            <Head title="Dashboard — Admin" />
            <section className="admin-main">
                <PageHead title={`Ringkasan ${periode}`} />
                <div className="stat-grid">
                    {[
                        ['Mahasiswa', stats.mahasiswa],
                        ['Dosen', stats.dosen],
                        ['Mata kuliah', stats.mata_kuliah],
                        ['Catatan presensi', stats.presensi],
                    ].map(([label, value]) => (
                        <div key={label} className="stat">
                            <span className="stat-value">{formatNumber(value)}</span>
                            <span className="stat-label">{label}</span>
                        </div>
                    ))}
                </div>

                <h2 className="admin-sub">Komposisi status presensi</h2>
                <div className="split-bar" role="img" aria-label="Komposisi status presensi">
                    {STATUSES.map((name) => (
                        <span key={name} className={`split-bar-part badge-${name.toLowerCase()}`} style={{ width: `${(100 * (status[name] ?? 0)) / total}%` }} />
                    ))}
                </div>
                <ul className="legend">
                    {STATUSES.map((name) => (
                        <li key={name}>
                            <span className={`legend-dot badge-${name.toLowerCase()}`} />
                            {name}: {formatNumber(status[name] ?? 0)} ({((100 * (status[name] ?? 0)) / total).toFixed(1)}%)
                        </li>
                    ))}
                </ul>

                <h2 className="admin-sub">Kehadiran per bulan</h2>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th className="num">Catatan</th>
                                <th className="num">Hadir</th>
                                <th className="num">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            {bulanan.map((row) => (
                                <tr key={row.bulan}>
                                    <td>{row.bulan}</td>
                                    <td className="num">{formatNumber(row.total)}</td>
                                    <td className="num">{formatNumber(row.hadir)}</td>
                                    <td className="num">{((100 * row.hadir) / row.total).toFixed(1)}%</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </section>
        </>
    );
}

Dashboard.layout = (page) => <AdminShell>{page}</AdminShell>;
