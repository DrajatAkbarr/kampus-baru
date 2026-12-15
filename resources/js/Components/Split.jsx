import Reveal from './Reveal';
import ArrowLink from './ArrowLink';

export default function Split({ side, eyebrow, title, text, href, linkLabel, image, big }) {
    return (
        <section className={`split split-${side}`}>
            <Reveal className="split-text">
                {eyebrow && <p className="split-eyebrow">{eyebrow}</p>}
                <div className="split-mask">
                    <Reveal as="h2" kind="slide" className={`split-title${big ? ' is-big' : ''}`}>
                        {title}
                    </Reveal>
                </div>
                <p className="split-body">{text}</p>
                <ArrowLink href={href}>{linkLabel}</ArrowLink>
            </Reveal>
            <span className="split-line" />
            <div className="split-media">
                <Reveal kind="picture" className="split-picture">
                    <img src={image} alt="" loading="lazy" />
                </Reveal>
            </div>
        </section>
    );
}
