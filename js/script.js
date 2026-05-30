"use strict";
var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    function adopt(value) { return value instanceof P ? value : new P(function (resolve) { resolve(value); }); }
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : adopt(result.value).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};
// ============================================================================
// 1. ODKRYTÍ / SKRYTÍ HESLA
// ============================================================================
function toggleHeslo(inputId, okoId) {
    const input = document.getElementById(inputId);
    const okoSvg = document.getElementById(okoId);
    if (!input || !okoSvg)
        return;
    const okoSkryto = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />`;
    const okoZobrazeno = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />`;
    if (input.type === "password") {
        input.type = "text";
        okoSvg.innerHTML = okoZobrazeno;
    }
    else {
        input.type = "password";
        okoSvg.innerHTML = okoSkryto;
    }
}
// ============================================================================
// 2. PŘEPÍNÁNÍ FORMULÁŘE A TÉMATU
// ============================================================================
function prepniFormular(chceRegistraci) {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const formTitle = document.getElementById('form-title');
    if (!loginForm || !registerForm || !formTitle)
        return;
    if (chceRegistraci) {
        loginForm.classList.add('hidden');
        registerForm.classList.remove('hidden');
        formTitle.innerText = 'Nová registrace';
        formTitle.classList.replace('bg-cyan-500', 'bg-emerald-500');
    }
    else {
        registerForm.classList.add('hidden');
        loginForm.classList.remove('hidden');
        formTitle.innerText = 'Přihlášení uživatele';
        formTitle.classList.replace('bg-emerald-500', 'bg-cyan-500');
    }
}
function inicializujTema() {
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeRoot = document.getElementById('theme-root');
    if (!themeToggleBtn || !themeRoot)
        return;
    if (localStorage.getItem('color-theme') === 'dark') {
        themeRoot.classList.add('dark');
    }
    else {
        themeRoot.classList.remove('dark');
    }
    themeToggleBtn.addEventListener('click', () => {
        if (themeRoot.classList.contains('dark')) {
            themeRoot.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        }
        else {
            themeRoot.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        }
    });
}
// ============================================================================
// 3. LOGIKA KOŠÍKU
// ============================================================================
function nactiKosik() {
    return __awaiter(this, void 0, void 0, function* () {
        const obsah = document.getElementById('kosik-obsah');
        const badge = document.getElementById('kosik-pocet');
        if (!obsah)
            return;
        try {
            const response = yield fetch('get_kosik.php');
            const polozky = yield response.json();
            // 1. Výpočty
            const celkemKusu = polozky.reduce((sum, p) => sum + Number(p.mnozstvi), 0);
            const celkovaCena = polozky.reduce((sum, p) => sum + (Number(p.cena) * Number(p.mnozstvi)), 0);
            // 2. Aktualizace badge
            if (badge)
                badge.innerText = celkemKusu.toString();
            if (polozky.length === 0) {
                obsah.innerHTML = '<p class="text-slate-500 text-center mt-10">Košík je prázdný.</p>';
                return;
            }
            // 3. Vykreslení se součtem na konci
            obsah.innerHTML = `
            <button onclick="vycistitKosik()" class="text-red-500 text-sm hover:underline mb-4">🗑️ Vyčistit celý košík</button>
            ${polozky.map((p) => `
                <div class="flex items-center gap-4 mb-4 border-b border-slate-700 pb-2">
                    <img src="img/produkty/${p.obrazek}" class="w-16 h-16 object-cover rounded">
                    <div class="flex-grow">
                        <p class="font-bold text-sm">${p.nazev}</p>
                        <p class="text-cyan-500">${(Number(p.cena) * Number(p.mnozstvi)).toFixed(2)} Kč</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="zmenMnozstvi(${p.id}, 'minus')" class="bg-slate-600 px-2 rounded">◀</button>
                        <span class="font-bold">${p.mnozstvi}</span>
                        <button onclick="zmenMnozstvi(${p.id}, 'plus')" class="bg-slate-600 px-2 rounded">▶</button>
                        <button onclick="smazatPolozku(${p.id})" class="text-red-400 ml-2 font-bold">✕</button>
                    </div>
                </div>
            `).join('')}
            
            <div class="mt-6 pt-4 border-t-2 border-slate-700 text-right">
                <p class="text-slate-400 text-sm">Celkem k úhradě:</p>
                <p class="text-2xl font-black text-white">${celkovaCena.toFixed(2)} Kč</p>
                <button class="w-full mt-4 py-3 bg-cyan-500 hover:bg-cyan-600 text-white font-bold rounded-xl transition">
                    Přejít k pokladně
                </button>
            </div>
        `;
        }
        catch (e) {
            console.error(e);
        }
    });
}
// ============================================================================
// INICIALIZACE A EXPOZICE FUNKCÍ
// ============================================================================
document.addEventListener('DOMContentLoaded', () => {
    inicializujTema();
    const kosikBtn = document.getElementById('kosik-btn');
    const kosikDrawer = document.getElementById('kosik-drawer');
    const closeKosik = document.getElementById('close-kosik');
    if (kosikBtn && kosikDrawer) {
        kosikBtn.addEventListener('click', () => {
            kosikDrawer.classList.remove('translate-x-full');
            nactiKosik();
        });
        closeKosik === null || closeKosik === void 0 ? void 0 : closeKosik.addEventListener('click', () => {
            kosikDrawer.classList.add('translate-x-full');
        });
    }
});
window.toggleHeslo = toggleHeslo;
window.prepniFormular = prepniFormular;
window.nactiKosik = nactiKosik;
window.pridatDoKosiku = (produktId) => __awaiter(void 0, void 0, void 0, function* () {
    var _a;
    const formData = new FormData();
    formData.append('produkt_id', produktId.toString());
    yield fetch('pridat_do_kosiku.php', { method: 'POST', body: formData });
    nactiKosik();
    (_a = document.getElementById('kosik-drawer')) === null || _a === void 0 ? void 0 : _a.classList.remove('translate-x-full');
});
window.zmenMnozstvi = (id, akce) => __awaiter(void 0, void 0, void 0, function* () {
    yield fetch('update_kosik.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, akce })
    });
    nactiKosik();
});
window.vycistitKosik = () => __awaiter(void 0, void 0, void 0, function* () {
    if (!confirm('Opravdu chceš vyprázdnit celý košík?'))
        return;
    yield fetch('vycistit_kosik.php');
    nactiKosik();
});
window.smazatPolozku = (id) => __awaiter(void 0, void 0, void 0, function* () {
    yield fetch('smazat_polozku.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });
    nactiKosik();
});
