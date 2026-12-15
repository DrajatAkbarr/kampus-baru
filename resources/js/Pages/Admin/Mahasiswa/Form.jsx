import { Head, Link, useForm } from '@inertiajs/react';
import AdminShell from '../../../Components/AdminShell';
import { Field, PageHead } from '../../../Components/AdminBits';

export default function Form({ item, jurusan }) {
    const form = useForm({
        nim: item?.nim ?? '',
        nama: item?.nama ?? '',
        jurusan: item?.jurusan ?? jurusan[0] ?? '',
        angkatan: item?.angkatan ?? new Date().getFullYear(),
        kota_asal: item?.kota_asal ?? '',
        tanggal_lahir: item?.tanggal_lahir ?? '',
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) form.put(`/mahasiswa/${item.nim}`);
        else form.post('/mahasiswa');
    };

    return (
        <>
            <Head title={item ? 'Ubah mahasiswa' : 'Tambah mahasiswa'} />
            <section className="admin-main">
                <PageHead title={item ? 'Ubah mahasiswa' : 'Tambah mahasiswa'} />
                <form className="admin-form" onSubmit={submit}>
                    <Field label="NIM (12 digit)" error={form.errors.nim}>
                        <input className="field-input" value={form.data.nim} disabled={Boolean(item)} maxLength={12} onChange={(e) => form.setData('nim', e.target.value)} />
                    </Field>
                    <Field label="Nama" error={form.errors.nama}>
                        <input className="field-input" value={form.data.nama} maxLength={120} onChange={(e) => form.setData('nama', e.target.value)} />
                    </Field>
                    <div className="form-row">
                        <Field label="Jurusan" error={form.errors.jurusan}>
                            <select className="field-input" value={form.data.jurusan} onChange={(e) => form.setData('jurusan', e.target.value)}>
                                {jurusan.map((name) => (
                                    <option key={name} value={name}>
                                        {name}
                                    </option>
                                ))}
                            </select>
                        </Field>
                        <Field label="Angkatan" error={form.errors.angkatan}>
                            <input className="field-input" type="number" min="2000" max="2100" value={form.data.angkatan} onChange={(e) => form.setData('angkatan', e.target.value)} />
                        </Field>
                    </div>
                    <div className="form-row">
                        <Field label="Kota asal" error={form.errors.kota_asal}>
                            <input className="field-input" value={form.data.kota_asal} maxLength={60} onChange={(e) => form.setData('kota_asal', e.target.value)} />
                        </Field>
                        <Field label="Tanggal lahir" error={form.errors.tanggal_lahir}>
                            <input className="field-input" type="date" value={form.data.tanggal_lahir} onChange={(e) => form.setData('tanggal_lahir', e.target.value)} />
                        </Field>
                    </div>
                    <div className="form-actions">
                        <button type="submit" className="auth-submit" disabled={form.processing}>
                            Simpan
                        </button>
                        <Link href="/mahasiswa" className="link-btn">
                            Batal
                        </Link>
                    </div>
                </form>
            </section>
        </>
    );
}

Form.layout = (page) => <AdminShell>{page}</AdminShell>;
