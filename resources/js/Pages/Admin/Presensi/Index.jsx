import { useEffect, useRef, useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminShell from '../../../Components/AdminShell';
import { PageHead } from '../../../Components/AdminBits';
import { formatDate } from '../../../lib/format';

export default function Index({ rows, filters, statuses }) {
    const [nim, setNim] = useState(filters.nim);
    const first = useRef(true);

    const go = (next) => router.get('/presensi', { ...filters, ...next }, { preserveState: true, replace: true });

    useEffect(() => {
        if (first.current) {
            first.current = false;
            return undefined;
        }
        const timer = setTimeout(() => go({ nim: nim || undefined, page: undefined }), 400);
        return () => clearTimeout(timer);
    }, [nim]);

    const change = (id, status) => router.patch(`/presensi/${id}`, { status }, { preserveScroll: true });

    return (
        <>
            <Head title="Presensi — Admin" />
            <section className="admin-main">
                <PageHead title="Presensi" />
                <div className="filters">
                    <input className="field-input" type="search" placeholder="Awalan NIM" value={nim} onChange={(event) => setNim(event.target.value)} />
                    <input className="field-input" type="text" placeholder="Kode MK (MK0010)" defaultValue={filters.kode_mk} onBlur={(event) => go({ kode_mk: event.target.value.trim().toUpperCase() || undefined, page: undefined })} />
                    <select className="field-input" value={filters.status || ''} onChange={(event) => go({ status: event.target.value || undefined, page: undefined })}>
                        <option value="">Semua status</option>
                        {statuses.map((name) => (
                            <option key={name} value={name}>
                                {name}
                            </option>
                        ))}
                    </select>
                    <input className="field-input" type="date" value={filters.dari || ''} onChange={(event) => go({ dari: event.target.value || undefined, page: undefined })} />
                    <input className="field-input" type="date" value={filters.sampai || ''} onChange={(event) => go({ sampai: event.target.value || undefined, page: undefined })} />
                </div>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>MK</th>
                                <th className="num">Pert.</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((row) => (
                                <tr key={row.id_presensi}>
                                    <td>{row.nim}</td>
                                    <td>{row.nama}</td>
                                    <td>{row.kode_mk}</td>
                                    <td className="num">{row.pertemuan_ke}</td>
                                    <td>{formatDate(row.tanggal)}</td>
                                    <td>
                                        <select className="field-input compact" value={row.status} onChange={(event) => change(row.id_presensi, event.target.value)}>
                                            {statuses.map((name) => (
                                                <option key={name} value={name}>
                                                    {name}
                                                </option>
                                            ))}
                                        </select>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <nav className="pagination" aria-label="Halaman">
                    {rows.prev ? (
                        <Link href={rows.prev} className="page-link" preserveState>
                            ‹ Sebelumnya
                        </Link>
                    ) : (
                        <span className="page-link is-off">‹ Sebelumnya</span>
                    )}
                    <span className="page-link is-active">{rows.page}</span>
                    {rows.next ? (
                        <Link href={rows.next} className="page-link" preserveState>
                            Berikutnya ›
                        </Link>
                    ) : (
                        <span className="page-link is-off">Berikutnya ›</span>
                    )}
                </nav>
            </section>
        </>
    );
}

Index.layout = (page) => <AdminShell>{page}</AdminShell>;
