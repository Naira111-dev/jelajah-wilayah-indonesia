import { animate, inView, hover } from "https://cdn.jsdelivr.net/npm/motion@12/+esm";

const kurangiGerakan = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const kartuDiproses = new WeakSet();
const judulDiproses = new WeakSet();

function pecahJudul(elemen) {
    const pengambilTeks = document.createTreeWalker(elemen, NodeFilter.SHOW_TEXT);
    const simpulTeks = [];
    while (pengambilTeks.nextNode()) {
        if (pengambilTeks.currentNode.textContent.trim() !== "") simpulTeks.push(pengambilTeks.currentNode);
    }

    simpulTeks.forEach((simpul) => {
        const fragmen = document.createDocumentFragment();
        simpul.textContent.split(/(\s+)/).forEach((bagian) => {
            if (/^\s+$/.test(bagian)) {
                fragmen.append(document.createTextNode(bagian));
            } else if (bagian !== "") {
                const kata = document.createElement("span");
                const isi = document.createElement("span");
                kata.className = "kata";
                isi.className = "kata__isi";
                isi.textContent = bagian;
                kata.append(isi);
                fragmen.append(kata);
            }
        });
        simpul.replaceWith(fragmen);
    });
}

function prosesJudul() {
    document.querySelectorAll("[data-split-title]").forEach((judul) => {
        if (judulDiproses.has(judul)) return;
        judulDiproses.add(judul);
        pecahJudul(judul);
        gsap.fromTo(judul.querySelectorAll(".kata__isi"),
            { yPercent: 110, opacity: 0 },
            { yPercent: 0, opacity: 1, stagger: 0.06, duration: 0.8, ease: "power3.out",
                scrollTrigger: { trigger: judul, start: "top 85%", once: true } });
    });
}

function prosesKartu() {
    document.querySelectorAll("[data-card]").forEach((kartu) => {
        if (kartuDiproses.has(kartu)) return;
        kartuDiproses.add(kartu);
        const grup = kartu.parentElement;
        const urutan = grup ? Array.from(grup.querySelectorAll("[data-card]")).indexOf(kartu) : 0;
        inView(kartu, () => {
            animate(kartu, { opacity: [0, 1], y: [32, 0] }, {
                duration: 0.65,
                delay: Math.max(urutan, 0) * 0.08,
                easing: [0.22, 1, 0.36, 1]
            });
        });
        hover(kartu, (elemen) => {
            animate(elemen, { y: -6 }, { duration: 0.2, easing: "ease-out" });
            return () => animate(elemen, { y: 0 }, { duration: 0.2, easing: "ease-out" });
        });
    });
}

window.segarkanAnimasi = () => {
    if (!kurangiGerakan) {
        prosesJudul();
        prosesKartu();
    } else {
        document.querySelectorAll("[data-card]").forEach((kartu) => { kartu.style.opacity = "1"; });
    }
    if (window.ScrollTrigger) ScrollTrigger.refresh();
};

if (kurangiGerakan) {
    document.querySelectorAll("[data-card]").forEach((kartu) => { kartu.style.opacity = "1"; });
} else {
    gsap.registerPlugin(ScrollTrigger);
    const lenis = new Lenis();
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add((t) => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);

    document.addEventListener("click", (peristiwa) => {
        const tautan = peristiwa.target.closest('a[href^="#"]');
        if (!tautan || peristiwa.defaultPrevented || peristiwa.button !== 0 || peristiwa.metaKey || peristiwa.ctrlKey || peristiwa.shiftKey || peristiwa.altKey) return;
        const sasaran = document.querySelector(tautan.getAttribute("href"));
        if (!sasaran) return;
        peristiwa.preventDefault();
        lenis.scrollTo(sasaran);
    });
    window.segarkanAnimasi();
}
