import { Head, Link } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import ScrollReveal from '../HomeSections/ScrollReveal';

const FOTO_PORTADA = 'https://media.colsih.edu.co/ofertas_academicas/primaria.JPG';
const FOTO_APRENDIZAJE = '/valores/Respeto/IMG_8151.jpg';
const fuenteTitulos = { fontFamily: "'Bagel Fat One', 'Poppins', sans-serif" };

const areas = [
    {
        titulo: 'Pensamiento Lógico y STEM',
        desc: 'Desarrollo de la capacidad analítica, resolución de problemas prácticos y razonamiento cuantitativo mediante retos creativos.',
        clase: 'bg-[#003C8F] text-white sm:-rotate-2',
    },
    {
        titulo: 'Lectoescritura Creativa',
        desc: 'Fomento del pensamiento crítico a través de la producción de textos, debates de aula y amor por la literatura juvenil.',
        clase: 'bg-[#FBBF24] text-[#061826] sm:rotate-2',
    },
    {
        titulo: 'Inglés Intensivo',
        desc: 'Enfoque comunicativo práctico con estándares internacionales, fortaleciendo la conversación, lectura e interacción bilingüe.',
        clase: 'bg-[#E0F2FE] text-[#061826] sm:rotate-1',
    },
    {
        titulo: 'Conciencia Ambiental y Cuidado',
        desc: 'Proyectos ecológicos escolares de investigación y cuidado de la naturaleza orientados al compromiso con el entorno.',
        clase: 'bg-[#800A15] text-white sm:-rotate-1',
    },
];

const grados = [
    { num: '1°', nombre: 'Primero', edad: '6 - 7 Años', color: '#7DD3FC', texto: '#061826', enfoque: 'Consolidación de la lectoescritura fluida, iniciación al laboratorio de lógica y razonamiento numérico.' },
    { num: '2°', nombre: 'Segundo', edad: '7 - 8 Años', color: '#003C8F', texto: '#FFFFFF', enfoque: 'Comprensión lectora avanzada, operaciones matemáticas fundamentales y proyectos de aula interactivos.' },
    { num: '3°', nombre: 'Tercero', edad: '8 - 9 Años', color: '#FBBF24', texto: '#061826', enfoque: 'Desarrollo del pensamiento científico inicial, experiencias de laboratorio y trabajo en equipo.' },
    { num: '4°', nombre: 'Cuarto', edad: '9 - 10 Años', color: '#800A15', texto: '#FFFFFF', enfoque: 'Autonomía académica, informática aplicada, habilidades digitales y cultura de investigación.' },
    { num: '5°', nombre: 'Quinto', edad: '10 - 11 Años', color: '#001659', texto: '#FFFFFF', enfoque: 'Liderazgo escolar, investigación guiada, inglés avanzado y preparación integral para la secundaria.' },
];

// Silueta de nube (mismas medidas del diseño en Figma)
function Nube() {
    return (
        <>
            <rect x="40" y="170" width="820" height="510" rx="150" />
            <circle cx="130" cy="310" r="130" />
            <circle cx="315" cy="225" r="165" />
            <circle cx="540" cy="240" r="150" />
            <circle cx="715" cy="155" r="155" />
            <circle cx="790" cy="280" r="130" />
        </>
    );
}

function Estrella({ puntas = 5, interior = 0.45, color, className = '', borde }) {
    const d = Array.from({ length: puntas * 2 }, (_, i) => {
        const a = (Math.PI * i) / puntas - Math.PI / 2;
        const r = i % 2 ? 46 * interior : 46;
        return `${i ? 'L' : 'M'} ${(50 + r * Math.cos(a)).toFixed(1)} ${(50 + r * Math.sin(a)).toFixed(1)}`;
    }).join(' ');

    return (
        <svg viewBox="0 0 100 100" className={`absolute pointer-events-none ${className}`} aria-hidden="true">
            <path d={`${d} Z`} fill={color} stroke={borde} strokeWidth={borde ? 6 : 0} strokeLinejoin="round" />
        </svg>
    );
}

// Caja con borde ondulado tipo estampilla
function Estampilla({ color, className = '', children }) {
    const punto = `radial-gradient(circle, ${color} 8px, transparent 8.5px)`;
    const horizontal = { backgroundImage: punto, backgroundSize: '22px 16px', backgroundRepeat: 'round no-repeat' };
    const vertical = { backgroundImage: punto, backgroundSize: '16px 22px', backgroundRepeat: 'no-repeat round' };

    return (
        <div className={`relative ${className}`} style={{ backgroundColor: color }}>
            <span aria-hidden="true" className="absolute inset-x-0 -top-2 h-4" style={horizontal} />
            <span aria-hidden="true" className="absolute inset-x-0 -bottom-2 h-4" style={horizontal} />
            <span aria-hidden="true" className="absolute inset-y-0 -left-2 w-4" style={vertical} />
            <span aria-hidden="true" className="absolute inset-y-0 -right-2 w-4" style={vertical} />
            {children}
        </div>
    );
}

export default function Primaria() {
    return (
        <AppLayout>
            <Head title="Básica Primaria | Oferta Académica COLSIH">
                <link href="https://fonts.googleapis.com/css2?family=Bagel+Fat+One&display=swap" rel="stylesheet" />
            </Head>

            {/* 1. PORTADA CON FOTO EN FORMA DE NUBE */}
            <section className="relative bg-white overflow-hidden">
                <div className="relative bg-[#001659] px-6 pt-32 md:pt-32 text-center pb-[calc(min(100vw,945px)*0.34)]">
                    {/* Garabatos de fondo */}
                    <Estrella color="rgba(125,211,252,.16)" className="w-7 left-[6%] top-40" />
                    <Estrella color="rgba(125,211,252,.16)" className="w-7 right-[8%] top-60" />
                    <Estrella color="rgba(125,211,252,.16)" className="w-7 left-[12%] top-[420px] hidden md:block" />
                    <Estrella color="rgba(125,211,252,.16)" className="w-7 right-[20%] top-28 hidden md:block" />
                    <span aria-hidden="true" className="absolute left-[9%] top-[320px] w-6 h-6 rounded-full border-4 border-white/10" />
                    <span aria-hidden="true" className="absolute right-[18%] top-36 w-6 h-6 rounded-full border-4 border-white/10" />

                    <div className="relative z-10 max-w-[1300px] mx-auto">
                        <span className="inline-block px-6 py-2 rounded-full bg-[#7DD3FC]/15 text-[#7DD3FC] text-xs md:text-sm font-black uppercase tracking-wide">
                            Básica Primaria • Grados 1° a 5°
                        </span>
                        <h1 className="mt-6 text-4xl sm:text-5xl lg:text-[66px] leading-[1.1] text-white uppercase" style={fuenteTitulos}>
                            Explorar, aprender y liderar
                        </h1>
                        <p className="mt-6 max-w-[840px] mx-auto text-base md:text-[17px] font-medium leading-relaxed text-[#D6E8FC]">
                            Exploración y bases para aprender, indagar y liderar. Acompañamos el desarrollo del pensamiento crítico, la investigación científica y la convivencia juvenil de nuestros niños en un ambiente estimulante y fraterno.
                        </p>
                        <div className="mt-8 flex flex-wrap justify-center gap-4">
                            <Link href="/admisiones" className="px-8 py-4 rounded-full bg-[#FBBF24] text-[#061826] text-sm font-black hover:scale-105 transition-transform">
                                Iniciar Admisión Primaria →
                            </Link>
                            <a href="#grados" className="px-8 py-4 rounded-full bg-white text-[#001659] text-sm font-black hover:scale-105 transition-transform">
                                Ver Grados
                            </a>
                        </div>
                    </div>

                    {/* Borde inferior ondulado */}
                    <div
                        aria-hidden="true"
                        className="absolute inset-x-0 top-full h-6"
                        style={{ backgroundImage: 'radial-gradient(circle at 50% 0, #001659 23px, transparent 23.5px)', backgroundSize: '48px 24px', backgroundRepeat: 'round no-repeat' }}
                    />
                </div>

                <div className="relative z-10 max-w-[945px] mx-auto px-3">
                    <div className="relative -mt-[32%] pb-10">
                        <svg viewBox="-10 -30 965 720" className="block w-full h-auto overflow-visible" role="img" aria-label="Estudiantes de Primaria COLSIH">
                            <defs>
                                <clipPath id="nube-primaria">
                                    <Nube />
                                </clipPath>
                            </defs>
                            <g fill="#FBBF24" transform="translate(25 -20)">
                                <Nube />
                            </g>
                            <image href={FOTO_PORTADA} x="0" y="-393" width="920" height="1380" preserveAspectRatio="xMidYMid slice" clipPath="url(#nube-primaria)" />
                            <path d="M -38 206 C -18 106 72 26 212 16" fill="none" stroke="#FFFFFF" strokeWidth="12" strokeLinecap="round" />
                            <g stroke="#FBBF24" strokeWidth="12" strokeLinecap="round">
                                <path d="M 910 26 L 920 -30" />
                                <path d="M 940 52 L 980 7" />
                                <path d="M 955 78 L 1010 58" />
                            </g>
                        </svg>
                        <Estrella puntas={4} interior={0.55} color="#FBBF24" borde="#FFFFFF" className="w-16 md:w-24 -left-2 md:-left-20 top-0 rotate-12" />
                    </div>
                </div>

                <Estrella color="#7DD3FC" className="w-10 md:w-14 left-[5%] bottom-16 hidden sm:block" />
                <Estrella color="#800A15" className="w-8 md:w-11 right-[6%] bottom-10 hidden sm:block" />
            </section>

            {/* 2. LO QUE APRENDEN */}
            <section className="bg-white px-6 py-14 md:py-20">
                <ScrollReveal distance="translate-y-6">
                    <div className="max-w-[1200px] mx-auto drop-shadow-[0_12px_28px_rgba(0,23,64,0.10)]">
                        <Estampilla color="#F0F5FA" className="p-5 md:p-10 lg:p-12">
                            <div className="grid grid-cols-1 lg:grid-cols-[500px_1fr] gap-10 items-center">
                                <img
                                    src={FOTO_APRENDIZAJE}
                                    alt="Niños de primaria escribiendo en clase"
                                    loading="lazy"
                                    className="w-full h-[320px] sm:h-[440px] lg:h-[560px] object-cover rounded-[32px]"
                                />
                                <div className="text-center">
                                    <h2 className="text-3xl md:text-[40px] leading-[1.12] uppercase text-[#061826]" style={fuenteTitulos}>
                                        Lo que aprenden nuestros niños
                                    </h2>
                                    <p className="mt-4 text-sm md:text-[15px] font-medium text-slate-600">
                                        Áreas de enfoque y fortalezas de la Básica Primaria.
                                    </p>
                                    <div className="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-5 text-left">
                                        {areas.map((area) => (
                                            <article key={area.titulo} className={`rounded-[28px] p-5 sm:min-h-[190px] ${area.clase}`}>
                                                <h3 className="text-lg leading-tight" style={fuenteTitulos}>{area.titulo}</h3>
                                                <p className="mt-2 text-xs font-medium leading-relaxed opacity-90">{area.desc}</p>
                                            </article>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        </Estampilla>
                    </div>
                </ScrollReveal>
            </section>

            {/* 3. GRADOS */}
            <section id="grados" className="relative bg-white px-6 py-14 md:py-20 overflow-hidden scroll-mt-10">
                <svg viewBox="0 0 160 104" className="hidden lg:block absolute left-[7%] top-16 w-40 pointer-events-none" aria-hidden="true">
                    {[0, 1, 2, 3, 4].map((i) => (
                        <ellipse key={i} cx={33 + i * 22} cy="52" rx="31" ry="49" fill="none" stroke="#7DD3FC" strokeWidth="3" opacity=".8" />
                    ))}
                </svg>
                <Estrella puntas={4} interior={0.55} color="#FBBF24" className="hidden lg:block w-16 right-[7%] top-20" />

                <div className="relative max-w-[1200px] mx-auto">
                    <div className="text-center max-w-[900px] mx-auto">
                        <h2 className="text-3xl md:text-[44px] leading-tight uppercase text-[#061826]" style={fuenteTitulos}>
                            Grados de la Básica Primaria
                        </h2>
                        <p className="mt-4 max-w-[700px] mx-auto text-sm md:text-[15px] font-medium leading-relaxed text-slate-600">
                            Un recorrido continuo desde 1° hasta 5° grado que fortalece la autonomía, el trabajo en equipo y el pensamiento científico.
                        </p>
                    </div>

                    <div className="mt-12 flex flex-wrap justify-center items-stretch gap-6 lg:gap-5 lg:flex-nowrap">
                        {grados.map((g, i) => (
                            <div
                                key={g.nombre}
                                className={`flex w-full max-w-[280px] sm:w-[224px] lg:flex-1 drop-shadow-[0_10px_22px_rgba(0,23,64,0.12)] ${i % 2 ? 'lg:translate-y-6' : ''}`}
                            >
                                <Estampilla color="#F0F5FA" className="flex w-full p-3">
                                    <article className="relative flex w-full flex-col items-center rounded-lg bg-white px-3 pt-4 pb-4 text-center">
                                        <div className="relative w-28 h-28">
                                            <Estrella puntas={9} interior={0.82} color={g.color} className="inset-0 w-full h-full" />
                                            <span className="absolute inset-0 flex items-center justify-center text-4xl" style={{ ...fuenteTitulos, color: g.texto }}>
                                                {g.num}
                                            </span>
                                        </div>
                                        <h3 className="mt-2 text-[26px] text-[#061826]" style={fuenteTitulos}>{g.nombre}</h3>
                                        <span className="mt-2 rounded-full bg-[#E0F2FE] px-4 py-1 text-xs font-extrabold text-[#003C8F]">{g.edad}</span>
                                        <p className="mt-5 text-[12.5px] font-medium leading-relaxed text-slate-600">{g.enfoque}</p>
                                        <span className="mt-auto pt-6 text-[10px] font-bold text-[#003C8F]">✓ Formación Integral Salesiana</span>
                                    </article>
                                </Estampilla>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* 4. ADMISIONES */}
            <section className="bg-white px-6 pt-10 pb-16 md:pt-16">
                <div className="max-w-[1200px] mx-auto">
                    <Estampilla color="#800A15" className="px-6 py-14 md:py-20 text-center">
                        <Estrella puntas={16} interior={0.82} color="rgba(255,255,255,.12)" className="w-40 left-12 top-1/3 hidden md:block" />
                        <Estrella color="#FBBF24" className="w-10 md:w-14 right-10 md:right-24 top-6 md:top-16" />
                        <svg viewBox="-4 -4 116 28" className="absolute right-16 bottom-10 w-28 hidden md:block" aria-hidden="true">
                            <path d="M 0 20 L 18 0 L 36 20 L 54 0 L 72 20 L 90 0 L 108 20" fill="none" stroke="#FBBF24" strokeWidth="5" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>

                        <div className="relative max-w-[900px] mx-auto">
                            <h2 className="text-2xl md:text-[40px] leading-[1.15] uppercase text-white" style={fuenteTitulos}>
                                ¡Construye el futuro académico de tus hijos con la familia COLSIH!
                            </h2>
                            <p className="mt-6 text-sm md:text-base font-medium text-[#FEE4E7]">
                                Inscripciones abiertas con cupos disponibles para Primero (1°) y Segundo (2°).
                            </p>
                            <Link href="/admisiones" className="mt-8 inline-block px-8 py-4 rounded-full bg-[#FBBF24] text-[#061826] text-sm font-black hover:scale-105 transition-transform">
                                Solicitar Admisión a Primaria →
                            </Link>
                        </div>
                    </Estampilla>
                </div>
            </section>
        </AppLayout>
    );
}
