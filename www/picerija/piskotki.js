// Izpolnimo podatke zadnje rezervacije, brez datuma in ure.
const poljaRezervacije = {
    ime_priimek: document.getElementById('res-name'),
    email: document.getElementById('res-email'),
    stevilo_oseb: document.getElementById('res-people')
};
const spremenjenaPolja = new Set();
const zacetneVrednosti = {};
for (const [kljuc, polje] of Object.entries(poljaRezervacije)) {
    if (!polje) continue;
    zacetneVrednosti[kljuc] = polje.value;
    polje.addEventListener('input', () => spremenjenaPolja.add(kljuc));
    polje.addEventListener('change', () => spremenjenaPolja.add(kljuc));
}
fetch('piskotki.php', { cache: 'no-store' })
    .then(odgovor => odgovor.ok ? odgovor.json() : null)
    .then(podatki => {
        if (!podatki) return;
        for (const [kljuc, polje] of Object.entries(poljaRezervacije)) {
            if (!polje || spremenjenaPolja.has(kljuc) || polje.value !== zacetneVrednosti[kljuc]) continue;
            const vrednost = podatki[kljuc];
            if (kljuc === 'stevilo_oseb') {
                if (Number.isInteger(vrednost) && vrednost >= 1 && vrednost <= 30) polje.value = vrednost;
            } else if (typeof vrednost === 'string') {
                polje.value = vrednost;
            }
        }
    })
    .catch(() => {});
