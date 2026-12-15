import { useEffect, useRef, useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminShell from '../../../Components/AdminShell';
import Pagination from '../../../Components/Pagination';
import { ConfirmDelete, PageHead } from '../../../Components/AdminBits';

export default function Index({ items, filters, prodi }) {
    const [keyword, setKeyword] = useState(filters.q);
    const first = useRef(true);

    const go = (next) => router.get('/mata-kuliah', { ...filters, ...next }, { preserveState: true, replace: true });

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
            <Head title="Mata kuliah — Admin" />
            <section className="admin-main">
                <PageHead title="Mata kuliah" action={{ href: '/mata-kuliah/create', label: 'Tambah mata kuliah' }} />
                <div className="filters">
                    <input className="field-input" type="search" placeholder="Cari kode atau nama" value={keyword} onChange={(event) => setKeyword(event.target.value)} />
                    <select className="field-input" value={filters.prodi || ''} onChange={(event) => go({ prodi: event.target.value || undefined, page: undefined })}>
                        <option value="">Semua program studi</option>
                        {prodi.map((name) => (
                            <option key={name} value={name}>
                                {name}
                            </option>
                        ))}
                    </select>
                </div>
                <p className="table-count">{items.total.toLocaleString('id-ID')} mata kuliah</p>
                <div className="table-wrap">
                    <table className="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th className="num">SKS</th>
                                <th className="num">Smt</th>
                                <th>Dosen</th>
                                <th />
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.kode_mk}>
                                    <td>{item.kode_mk}</td>
                                    <td>{item.nama_mk}</td>
                                    <td>{item.prodi}</td>
                                    <td className="num">{item.sks}</td>
                                    <td className="num">{item.semester}</td>
                                    <td>{item.dosen}</td>
                                    <td className="row-actions">
                                        <Link href={`/mata-kuliah/${item.kode_mk}/edit`} className="link-btn">
                                            Ubah
                                        </Link>
                                        <ConfirmDelete href={`/mata-kuliah/${item.kode_mk}`} />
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
