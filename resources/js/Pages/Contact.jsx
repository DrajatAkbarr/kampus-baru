import { Head } from '@inertiajs/react';
import Shell from '../Components/Shell';
import Reveal from '../Components/Reveal';
import ArrowLink from '../Components/ArrowLink';

const hours = [
    ['Senin – Jumat', '08.00 – 16.00'],
    ['Sabtu', '08.00 – 12.00'],
];

export default function Contact() {
    return (
        <>
            <Head title="Kontak" />
            <section className="quote section-intro">
                <Reveal as="p" className="quote-text">
                    Ada pertanyaan tentang penerimaan, program studi, atau kerja sama? Hubungi kami.
                </Reveal>
            </section>
            <section className="contact">
                <Reveal as="div" className="contact-block">
                    <h2 className="contact-title">Alamat</h2>
                    <p>Jl. Kampus Nusantara No. 1</p>
                    <p>Surabaya, Indonesia</p>
                </Reveal>
                <Reveal as="div" className="contact-block">
                    <h2 className="contact-title">Hubungi</h2>
                    <p>
                        T. <a href="tel:+623100000000">+62 31 0000 0000</a>
                    </p>
                    <p>
                        M. <a href="mailto:info@kampus.test">info@kampus.test</a>
                    </p>
                </Reveal>
                <Reveal as="div" className="contact-block">
                    <h2 className="contact-title">Jam buka</h2>
                    {hours.map(([day, time]) => (
                        <p key={day}>
                            {day}: {time}
                        </p>
                    ))}
                </Reveal>
            </section>
            <div className="tour-cta">
                <ArrowLink href="/reservasi">Reservasi meja</ArrowLink>
            </div>
        </>
    );
}

Contact.layout = (page) => <Shell>{page}</Shell>;
