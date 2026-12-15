import { Head, Link, useForm } from '@inertiajs/react';
import AdminShell from '../../../Components/AdminShell';
import { Field, PageHead } from '../../../Components/AdminBits';

export default function Form({ item, dosen, prodi }) {
    const form = useForm({
        kode_mk: item?.kode_mk ?? '',
        nama_mk: item?.nama_mk ?? '',
        sks: item?.sks ?? 3,
        prodi: item?.prodi ?? prodi[0] ?? '',
        dosen_id: item?.dosen_id ?? dosen[0]?.id ?? '',
        semester: item?.semester ?? 1,
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) form.put(`/mata-kuliah/${item.kode_mk}`);
        else form.post('/mata-kuliah');
    };

    return (
        <>
            <Head title={item ? 'Ubah mata kuliah' : 'Tambah mata kuliah'} />
            <section className="admin-main">
                <PageHead title={item ? 'Ubah mata kuliah' : 'Tambah mata kuliah'} />
                <form className="admin-form" onSubmit={submit}>
                    <Field label="Kode (contoh MK0157)" error={form.errors.kode_mk}>
                        <input className="field-input" value={form.data.kode_mk} disabled={Boolean(item)} maxLength={6} onChange={(e) => form.setData('kode_mk', e.target.value.toUpperCase())} />
                    </Field>
                    <Field label="Nama" error={form.errors.nama_mk}>
                        <input className="field-input" value={form.data.nama_mk} maxLength={120} onChange={(e) => form.setData('nama_mk', e.target.value)} />
                    </Field>
                    <div className="form-row">
                        <Field label="SKS" error={form.errors.sks}>
                            <input className="field-input" type="number" min="1" max="6" value={form.data.sks} onChange={(e) => form.setData('sks', e.target.value)} />
                        </Field>
                        <Field label="Semester" error={form.errors.semester}>
                            <input className="field-input" type="number" min="1" max="14" value={form.data.semester} onChange={(e) => form.setData('semester', e.target.value)} />
                        </Field>
                    </div>
                    <div className="form-row">
                        <Field label="Program studi" error={form.errors.prodi}>
                            <select className="field-input" value={form.data.prodi} onChange={(e) => form.setData('prodi', e.target.value)}>
                                {prodi.map((name) => (
                                    <option key={name} value={name}>
                                        {name}
                                    </option>
                                ))}
                            </select>
                        </Field>
                        <Field label="Dosen pengampu" error={form.errors.dosen_id}>
                            <select className="field-input" value={form.data.dosen_id} onChange={(e) => form.setData('dosen_id', e.target.value)}>
                                {dosen.map((d) => (
                                    <option key={d.id} value={d.id}>
                                        {d.nama} ({d.prodi})
                                    </option>
                                ))}
                            </select>
                        </Field>
                    </div>
                    <div className="form-actions">
                        <button type="submit" className="auth-submit" disabled={form.processing}>
                            Simpan
                        </button>
                        <Link href="/mata-kuliah" className="link-btn">
                            Batal
                        </Link>
                    </div>
                </form>
            </section>
        </>
    );
}

Form.layout = (page) => <AdminShell>{page}</AdminShell>;
