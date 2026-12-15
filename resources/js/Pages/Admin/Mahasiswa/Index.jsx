import { useEffect, useRef, useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminShell from '../../../Components/AdminShell';
import Pagination from '../../../Components/Pagination';
import { ConfirmDelete, PageHead } from '../../../Components/AdminBits';

export default function Index({ items, filters, jurusan, angkatan }) {
    const [keyword, setKeyword] = useState(filters.q);
    const first = useRef(true);

    const go = (next) => router.get('/mahasiswa', { ...filters, ...next }, { preserveState: true, replace: true });

    useEffect(() => {
        if (first.current) {
            first.current = false;
            return undefined;
        }
        const timer = setTimeout(() => go({ q: keyword || undefined, page: undefined }), 350);
        return () => clearTimeout(timer);
    }, [keyword]);

    return (
        <>
            <Head title="Mahasiswa — Admin" />
            <section className="admin-main">
                <PageHead title="Mahasiswa" action={{ href: '/mahasiswa/create', label: 'Tambah mahasiswa' }} />
                <div className="filters">
                    <input className="field-input" type="search" placeholder="Cari NIM atau nama" value={keyword} onChange={(event) => setKeyword(event.target.value)} />
                    <select className="field-input" value={filters.jurusan || ''} onChange={(event) => go({ jurusan: event.target.value || undefined, page: undefined })}>
                        <option value="">Semua jurusan</option>
                        {jurusan.map((name) => (
                            <option key={name} value={name}>
                                {name}
                            </option>
                        ))}
                    </select>
                    <select className="field-input" value={filters.angkatan || ''} onChange={(event) => go({ angkatan: event.target.value || undefined, page: undefined })}>
                        <option value="">Semua angkatan</option>
                        {angkatan.map((year) => (
                            <option key={year} value={year}>
                                {year}
                            </option>
                        ))}
                    </select>
                </div>
                <p className="table-count">{items.total.toLocaleString('id-ID')} mahasiswa</p>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th className="num">Angkatan</th>
                                <th>Kota asal</th>
                                <th />
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.nim}>
                                    <td>{item.nim}</td>
                                    <td>{item.nama}</td>
                                    <td>{item.jurusan}</td>
                                    <td className="num">{item.angkatan}</td>
                                    <td>{item.kota}</td>
                                    <td className="row-actions">
                                        <Link href={`/mahasiswa/${item.nim}/edit`} className="link-btn">
                                            Ubah
                                        </Link>
                                        <ConfirmDelete href={`/mahasiswa/${item.nim}`} />
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <Pagination links={items.links} />
            </section>
        </>
    );
}

Index.layout = (page) => <AdminShell>{page}</AdminShell>;
