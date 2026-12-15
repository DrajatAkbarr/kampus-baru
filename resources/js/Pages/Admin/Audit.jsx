import { Head, router } from '@inertiajs/react';
import AdminShell from '../../Components/AdminShell';
import Pagination from '../../Components/Pagination';
import { PageHead } from '../../Components/AdminBits';

const summary = (row) => {
    if (row.old || row.new) {
        return [row.old, row.new].filter(Boolean).join(' → ');
    }

    return row.detail ?? '';
};

export default function Audit({ rows, filters, actions, tables }) {
    const go = (next) => router.get('/audit', { ...filters, ...next, page: undefined }, { preserveState: true, replace: true });

    return (
        <>
            <Head title="Audit — Admin" />
            <section className="admin-main">
                <PageHead title="Audit perubahan data" />
                <div className="filters">
                    <select className="field-input" value={filters.aksi} onChange={(event) => go({ aksi: event.target.value || undefined })}>
                        <option value="">Semua aksi</option>
                        {actions.map((value) => (
                            <option key={value} value={value}>
                                {value}
                            </option>
                        ))}
                    </select>
                    <select className="field-input" value={filters.tabel} onChange={(event) => go({ tabel: event.target.value || undefined })}>
                        <option value="">Semua tabel</option>
                        {tables.map((value) => (
                            <option key={value} value={value}>
                                {value}
                            </option>
                        ))}
                    </select>
                </div>
                <p className="table-count">{rows.total} catatan</p>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Siapa</th>
                                <th>Aksi</th>
                                <th>Tabel</th>
                                <th className="num">ID</th>
                                <th>Perubahan</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((row) => (
                                <tr key={row.id}>
                                    <td>{row.at}</td>
                                    <td>{row.actor}</td>
                                    <td>{row.action}</td>
                                    <td>{row.table}</td>
                                    <td className="num">{row.record ?? '-'}</td>
                                    <td className="audit-change">{summary(row)}</td>
                                    <td>{row.ip}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <Pagination links={rows.links} />
            </section>
        </>
    );
}

Audit.layout = (page) => <AdminShell>{page}</AdminShell>;
