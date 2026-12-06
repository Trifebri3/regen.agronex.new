document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initRevealAnimations();
    initTerraModeSwitcher();
    initSystemExplorer();
    initBeforeAfterSliders();
    initModuleSimulators();
    initValidationMap();
    initFilterableCards();
    initModalTriggers();
    initCopyButtons();
    initAutoDemoTour();
    initWhatsAppBotShowcase();
});

function initNavigation() {
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const button = dropdown.querySelector('[data-dropdown-toggle]');
        const panel = dropdown.querySelector('[data-dropdown-panel]');
        if (!button || !panel) {
            return;
        }

        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const willOpen = panel.classList.contains('hidden');
            document.querySelectorAll('[data-dropdown-panel]').forEach((p) => p.classList.add('hidden'));
            if (willOpen) {
                panel.classList.remove('hidden');
                button.setAttribute('aria-expanded', 'true');
            } else {
                button.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-panel]').forEach((p) => p.classList.add('hidden'));
        document.querySelectorAll('[data-dropdown-toggle]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
    });

    const header = document.querySelector('[data-site-header]');
    if (header) {
        const updateHeader = () => {
            if (window.scrollY > 24) {
                header.classList.add('shadow-sm', 'bg-[#F8FAF7]/95', 'border-[#174D37]/10');
                header.classList.remove('bg-[#F8FAF7]/80', 'border-transparent');
            } else {
                header.classList.remove('shadow-sm', 'bg-[#F8FAF7]/95', 'border-[#174D37]/10');
                header.classList.add('bg-[#F8FAF7]/80', 'border-transparent');
            }
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }
}

function initRevealAnimations() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

function initTerraModeSwitcher() {
    document.querySelectorAll('[data-terra-switcher]').forEach((container) => {
        const buttons = container.querySelectorAll('[data-terra-btn]');
        const panels = container.querySelectorAll('[data-terra-panel]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-terra-btn');
                buttons.forEach((b) => {
                    const active = b.getAttribute('data-terra-btn') === target;
                    b.classList.toggle('bg-[#174D37]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('shadow-md', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-[#174D37]', !active);
                });
                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.getAttribute('data-terra-panel') !== target);
                });
            });
        });
    });
}

function initSystemExplorer() {
    document.querySelectorAll('[data-system-explorer]').forEach((root) => {
        const presets = {
            'drip-irrigation': {
                name: 'Smart Drip Irrigation',
                modules: ['soilsense', 'energy', 'terra', 'actuator'],
                desc: 'SoilSense membaca kelembapan zona akar, EnergySense menyuplai daya surya, Terra AI menghitung kebutuhan air, dan solenoid valve mengatur irigasi tetes terukur.',
                power: 'Panel Surya 50–150 Wp (sensor + solenoid valve / pompa DC)',
                benefit: 'Efisiensi air terukur & pencegahan pencucian nutrisi tanah.',
            },
            hydroponics: {
                name: 'Smart Hydroponics',
                modules: ['water', 'enviro', 'terra', 'actuator'],
                desc: 'WaterSense memantau pH, EC, suhu, dan tandon nutrisi; EnviroSense menjaga mikroklimat greenhouse; Terra AI mengendalikan sirkulasi dan dosing.',
                power: 'Listrik rendah 12V DC atau Panel Surya 100 Wp + Backup Baterai',
                benefit: 'Tervalidasi menghemat 14% air (uji awal Pesantren Khoerul Umam, Sumedang).',
            },
            microgreen: {
                name: 'Smart Microgreen',
                modules: ['enviro', 'water', 'terra', 'actuator'],
                desc: 'EnviroSense menjaga suhu, kelembapan, dan cahaya rak tanam; aktuator mengatur grow-light, kipas, dan misting untuk siklus panen 7–14 hari.',
                power: 'Adapter 12–24V DC hemat energi atau hybrid solar',
                benefit: 'Kualitas nutrisi seragam dengan risiko jamur minimal.',
            },
            'water-treatment': {
                name: 'Smart Water Treatment',
                modules: ['water', 'energy', 'actuator'],
                desc: 'WaterSense memantau pH, TDS, kekeruhan, dan DO sebelum dan sesudah filtrasi untuk menjamin mutu air irigasi dan konservasi lingkungan.',
                power: 'Panel Surya 100–300 Wp (sensor kualitas air + pompa filtrasi)',
                benefit: 'Melindungi lahan dari salinitas & menjaga kualitas air komunitas.',
            },
            greenhouse: {
                name: 'Smart Greenhouse',
                modules: ['enviro', 'soilsense', 'water', 'terra', 'actuator'],
                desc: 'Pemantauan menyeluruh tanah, air, dan mikroklimat VPD untuk mengendalikan exhaust fan, misting, dan irigasi presisi secara adaptif.',
                power: 'Hybrid Listrik / Panel Surya 200–500 Wp',
                benefit: 'Melindungi hortikultura bernilai tinggi dari cuaca ekstrem.',
            },
            agroforestry: {
                name: 'Regenerative Agroforestry',
                modules: ['soilsense', 'enviro', 'energy', 'terra'],
                desc: 'Multi-sensor bertenaga surya dan offline-ready memantau pemulihan tanah dan iklim mikro di bawah kanopi bertingkat kawasan hutan rakyat.',
                power: 'Panel Surya 20–50 Wp + LoRa Long-Range Offline-Ready',
                benefit: 'Memetakan pemulihan ekologi lahan jangka panjang secara berkelanjutan.',
            },
        };

        const moduleMeta = {
            soilsense: { name: 'SoilSense', tag: 'Tanah (pH, EC, Lengas, NPK)' },
            water: { name: 'WaterSense', tag: 'Air (pH, TDS, DO, Debit)' },
            enviro: { name: 'EnviroSense', tag: 'Mikroklimat (Suhu, RH, Cahaya, Hujan)' },
            energy: { name: 'EnergySense', tag: 'Panel Surya & Baterai Off-Grid' },
            terra: { name: 'Terra AI', tag: 'Analisis & Rekomendasi Kontekstual' },
            actuator: { name: 'Actuator & Control', tag: 'Pompa, Valve, Fan, Misting, Dosing' },
        };

        let activePreset = 'drip-irrigation';
        let selected = new Set(presets[activePreset].modules);

        const presetBtns = root.querySelectorAll('[data-explorer-app]');
        const modBtns = root.querySelectorAll('[data-explorer-mod]');
        const titleEl = root.querySelector('[data-explorer-title]');
        const countEl = root.querySelector('[data-explorer-count]');
        const listEl = root.querySelector('[data-explorer-list]');
        const descEl = root.querySelector('[data-explorer-desc]');
        const powerEl = root.querySelector('[data-explorer-power]');
        const benefitEl = root.querySelector('[data-explorer-benefit]');

        const render = () => {
            presetBtns.forEach((b) => {
                const isActive = b.getAttribute('data-explorer-app') === activePreset;
                b.classList.toggle('bg-[#174D37]', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('border-[#174D37]', isActive);
                b.classList.toggle('bg-white', !isActive);
                b.classList.toggle('text-[#13251D]', !isActive);
                b.classList.toggle('border-[#174D37]/15', !isActive);
            });

            modBtns.forEach((b) => {
                const id = b.getAttribute('data-explorer-mod');
                const isSelected = selected.has(id);
                b.classList.toggle('bg-[#EDF3EC]', isSelected);
                b.classList.toggle('border-[#174D37]', isSelected);
                b.classList.toggle('text-[#174D37]', isSelected);
                b.classList.toggle('bg-white', !isSelected);
                b.classList.toggle('border-[#174D37]/15', !isSelected);
                b.classList.toggle('text-[#4D6257]', !isSelected);
                const check = b.querySelector('[data-mod-check]');
                if (check) {
                    check.textContent = isSelected ? '✓' : '+';
                    check.classList.toggle('bg-[#174D37]', isSelected);
                    check.classList.toggle('text-white', isSelected);
                    check.classList.toggle('bg-[#E9E7DB]', !isSelected);
                    check.classList.toggle('text-[#174D37]', !isSelected);
                }
            });

            const preset = presets[activePreset];
            if (titleEl) {
                titleEl.textContent = preset.name;
            }
            if (countEl) {
                countEl.textContent = `${selected.size} modul aktif`;
            }
            if (descEl) {
                descEl.textContent = preset.desc;
            }
            if (powerEl) {
                powerEl.textContent = selected.has('energy')
                    ? preset.power
                    : 'Dapat ditambahkan modul EnergySense (Panel Surya) untuk operasi off-grid tanpa PLN.';
            }
            if (benefitEl) {
                benefitEl.textContent = preset.benefit;
            }
            if (listEl) {
                listEl.innerHTML = '';
                selected.forEach((id) => {
                    const meta = moduleMeta[id];
                    if (!meta) {
                        return;
                    }
                    const badge = document.createElement('div');
                    badge.className = 'flex items-center justify-between rounded-xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-sm';
                    badge.innerHTML = `<span class="font-semibold text-white">${meta.name}</span><span class="text-xs text-[#D7E6D5]">${meta.tag}</span>`;
                    listEl.appendChild(badge);
                });
                if (selected.size === 0) {
                    listEl.innerHTML = '<p class="text-sm text-[#D7E6D5]">Pilih minimal satu modul untuk menyusun konfigurasi ekosistem.</p>';
                }
            }

            // Sync live reactive SVG architecture schematic nodes & connectors
            root.querySelectorAll('[data-diagram-node]').forEach((node) => {
                const id = node.getAttribute('data-diagram-node');
                const active = selected.has(id);
                node.style.opacity = active ? '1' : '0.24';
            });
            root.querySelectorAll('[data-diagram-link]').forEach((link) => {
                const id = link.getAttribute('data-diagram-link');
                const active = selected.has(id) && (selected.has('terra') || id === 'energy');
                link.style.opacity = active ? '1' : '0.12';
            });
        };

        presetBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activePreset = btn.getAttribute('data-explorer-app');
                selected = new Set(presets[activePreset].modules);
                render();
            });
        });

        modBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-explorer-mod');
                if (selected.has(id)) {
                    selected.delete(id);
                } else {
                    selected.add(id);
                }
                render();
            });
        });

        render();
    });
}

function initBeforeAfterSliders() {
    document.querySelectorAll('[data-before-after]').forEach((wrapper) => {
        const range = wrapper.querySelector('[data-ba-range]');
        const overlay = wrapper.querySelector('[data-ba-overlay]');
        const divider = wrapper.querySelector('[data-ba-divider]');
        if (!range || !overlay || !divider) {
            return;
        }

        const update = (val) => {
            const pct = Math.min(100, Math.max(0, Number(val)));
            overlay.style.clipPath = `inset(0 ${100 - pct}% 0 0)`;
            divider.style.left = `${pct}%`;
        };

        update(range.value || 52);
        range.addEventListener('input', (e) => update(e.target.value));
    });
}

function initModuleSimulators() {
    const sim = document.querySelector('[data-module-simulator]');
    if (!sim) {
        return;
    }

    const type = sim.getAttribute('data-module-simulator');

    if (type === 'soilsense') {
        const phEl = sim.querySelector('[data-sim="ph"]');
        const moistEl = sim.querySelector('[data-sim="moisture"]');
        const ecEl = sim.querySelector('[data-sim="ec"]');
        const nEl = sim.querySelector('[data-sim="nitrogen"]');

        const updateSoil = () => {
            const ph = parseFloat(phEl.value);
            const moist = parseInt(moistEl.value, 10);
            const ec = parseInt(ecEl.value, 10);
            const n = parseInt(nEl.value, 10);

            sim.querySelector('[data-val="ph"]').textContent = ph.toFixed(1);
            sim.querySelector('[data-val="moisture"]').textContent = `${moist}%`;
            sim.querySelector('[data-val="ec"]').textContent = `${ec} µS/cm`;
            sim.querySelector('[data-val="nitrogen"]').textContent = `${n} mg/kg`;

            let score = 100;
            const actions = [];
            if (ph < 5.8) {
                score -= 22;
                actions.push('pH tanah cenderung masam: aplikasikan dolomit/kapur pertanian bertahap + kompos matang untuk menaikkan pH menuju 6,2–6,6.');
            } else if (ph > 7.4) {
                score -= 18;
                actions.push('pH tanah agak basa: tambahkan bahan organik terfermentasi dan mulsa daun untuk menyeimbangkan serapan hara mikro.');
            }
            if (moist < 35) {
                score -= 24;
                actions.push('Kelembapan zona perakaran rendah: aktifkan irigasi tetes terukur 15–20 menit dan pasang mulsa organik penahan evaporasi.');
            } else if (moist > 80) {
                score -= 16;
                actions.push('Kelembapan sangat tinggi: tunda penyiraman dan periksa drainase bedengan guna mencegah busuk akar.');
            }
            if (ec < 180) {
                score -= 18;
                actions.push('Konduktivitas listrik (EC) rendah menandakan ion nutrisi terbatas: tambahkan pupuk organik cair lokal atau dosis hara terukur.');
            } else if (ec > 1200) {
                score -= 20;
                actions.push('EC tinggi (indikasi akumulasi garam/pupuk): kurangi input kimia sintetis dan lakukan pembilasan air secara terukur.');
            }
            if (n < 30) {
                score -= 14;
                actions.push('Indikator Nitrogen rendah: pertimbangkan tumpang sari leguminosa, kompos hijau, atau pemupukan presisi dosis bertahap.');
            }

            if (actions.length === 0) {
                actions.push('Kondisi dasar tanah berada pada zona seimbang. Pertahankan penutup tanah (mulsa), pantau berkala, dan jadwalkan uji laboratorium karbon organik setiap 2 musim.');
            }

            score = Math.max(25, Math.min(98, score));
            renderSimulatorOutput(sim, score, score >= 78 ? 'Sehat / Stabil' : score >= 56 ? 'Perlu Pemulihan Bertahap' : 'Prioritas Intervensi Tanah', actions);
        };

        [phEl, moistEl, ecEl, nEl].forEach((el) => el && el.addEventListener('input', updateSoil));
        sim.querySelectorAll('[data-soil-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const preset = btn.getAttribute('data-soil-preset');
                if (preset === 'before-garut') {
                    phEl.value = '5.9';
                    moistEl.value = '30';
                    ecEl.value = '72';
                    nEl.value = '5';
                } else {
                    phEl.value = '6.4';
                    moistEl.value = '58';
                    ecEl.value = '455';
                    nEl.value = '56';
                }
                updateSoil();
            });
        });
        updateSoil();
    }

    if (type === 'water') {
        const phEl = sim.querySelector('[data-sim="wph"]');
        const tdsEl = sim.querySelector('[data-sim="tds"]');
        const turbEl = sim.querySelector('[data-sim="turbidity"]');
        const doEl = sim.querySelector('[data-sim="do"]');

        const updateWater = () => {
            const ph = parseFloat(phEl.value);
            const tds = parseInt(tdsEl.value, 10);
            const turb = parseInt(turbEl.value, 10);
            const doVal = parseFloat(doEl.value);

            sim.querySelector('[data-val="wph"]').textContent = ph.toFixed(1);
            sim.querySelector('[data-val="tds"]').textContent = `${tds} ppm`;
            sim.querySelector('[data-val="turbidity"]').textContent = `${turb} NTU`;
            sim.querySelector('[data-val="do"]').textContent = `${doVal.toFixed(1)} mg/L`;

            let score = 100;
            const actions = [];
            if (ph < 5.6 || ph > 7.2) {
                score -= 22;
                actions.push(`pH air (${ph.toFixed(1)}) di luar rentang ideal 5,8–6,8: aktifkan koreksi pH bertahap agar akar tetap menyerap nutrisi optimal.`);
            }
            if (tds > 1400) {
                score -= 20;
                actions.push('TDS/salinitas tinggi: lakukan pengenceran air tandon atau cek infiltrasi air payau pada sumber irigasi.');
            } else if (tds < 250) {
                score -= 10;
                actions.push('TDS sangat rendah (cocok untuk air baku irigasi; untuk hidroponik perlu dosing larutan nutrisi sesuai fase tanaman).');
            }
            if (turb > 40) {
                score -= 24;
                actions.push('Kekeruhan tinggi (>40 NTU): aktifkan pre-filter sedimen sebelum air masuk ke jaringan drip agar emitter tidak tersumbat.');
            }
            if (doVal < 5.0) {
                score -= 20;
                actions.push('Oksigen terlarut (DO) rendah: nyalakan pompa aerasi/sirkulasi tandon untuk mencegah akar kekurangan oksigen.');
            }
            if (actions.length === 0) {
                actions.push('Kualitas air optimal untuk irigasi presisi maupun sirkulasi smart hidroponik. Mode hemat air otomatis aktif.');
            }

            score = Math.max(25, Math.min(98, score));
            renderSimulatorOutput(sim, score, score >= 78 ? 'Air Optimal & Siap Sirkulasi' : score >= 56 ? 'Perlu Penyesuaian Kualitas' : 'Aktifkan Filtrasi / Koreksi', actions);
        };

        [phEl, tdsEl, turbEl, doEl].forEach((el) => el && el.addEventListener('input', updateWater));
        updateWater();
    }

    if (type === 'enviro') {
        const tempEl = sim.querySelector('[data-sim="temp"]');
        const rhEl = sim.querySelector('[data-sim="rh"]');
        const luxEl = sim.querySelector('[data-sim="lux"]');
        const rainEl = sim.querySelector('[data-sim="rain"]');

        const updateEnviro = () => {
            const temp = parseFloat(tempEl.value);
            const rh = parseInt(rhEl.value, 10);
            const lux = parseInt(luxEl.value, 10);
            const rain = parseInt(rainEl.value, 10);

            sim.querySelector('[data-val="temp"]').textContent = `${temp.toFixed(1)} °C`;
            sim.querySelector('[data-val="rh"]').textContent = `${rh}% RH`;
            sim.querySelector('[data-val="lux"]').textContent = `${lux.toLocaleString('id-ID')} Lux`;
            sim.querySelector('[data-val="rain"]').textContent = `${rain} mm/jam`;

            // Calculate Vapor Pressure Deficit (kPa)
            const svp = 0.6108 * Math.exp((17.27 * temp) / (temp + 237.3));
            const vpd = svp * (1 - rh / 100);
            const vpdBadge = sim.querySelector('[data-val="vpd"]');
            if (vpdBadge) {
                vpdBadge.textContent = `${vpd.toFixed(2)} kPa`;
            }

            let score = 100;
            const actions = [];
            if (temp > 32) {
                score -= 24;
                actions.push('Tekanan panas (heat stress): aktifkan exhaust fan & misting otomatis greenhouse serta pertimbangkan jaring paranet/naungan.');
            } else if (temp < 16) {
                score -= 14;
                actions.push('Suhu dingin dataran tinggi: tutup ventilasi greenhouse di malam hari untuk menjaga stabilitas metabolisme tanaman.');
            }
            if (rh > 85) {
                score -= 20;
                actions.push('Kelembapan udara tinggi (>85%): tingkatkan sirkulasi udara agar risiko jamur daun dan busuk buah berkurang.');
            } else if (rh < 45) {
                score -= 18;
                actions.push('Udara terlalu kering (VPD tinggi): aktifkan pengkabutan ringan agar transpirasi tanaman tidak berlebihan.');
            }
            if (rain >= 10) {
                actions.push('Curah hujan terdeteksi: tunda jadwal penyiraman otomatis untuk menghemat air dan cek saluran drainase lahan.');
            }
            if (lux < 8000) {
                score -= 10;
                actions.push('Intensitas cahaya rendah/mendung: nyalakan grow-light suplemen pada modul Smart Microgreen jika sedang fase vegetatif.');
            }
            if (actions.length === 0) {
                actions.push(`Mikroklimat stabil (VPD ${vpd.toFixed(2)} kPa) pada rentang ideal fotosintesis dan transpirasi sehat.`);
            }

            score = Math.max(25, Math.min(98, score));
            renderSimulatorOutput(sim, score, score >= 78 ? 'Mikroklimat Kondusif' : score >= 56 ? 'Adaptasi Iklim Aktif' : 'Peringatan Cekaman Iklim', actions);
        };

        [tempEl, rhEl, luxEl, rainEl].forEach((el) => el && el.addEventListener('input', updateEnviro));
        updateEnviro();
    }

    if (type === 'energy') {
        const profileEl = sim.querySelector('[data-sim="profile"]');
        const sunEl = sim.querySelector('[data-sim="sun"]');
        const daysEl = sim.querySelector('[data-sim="days"]');

        const profiles = {
            node: { label: 'Node Sensor AIoT (Soil + Enviro + LoRa)', wh: 45, note: 'Cocok untuk pemantauan 24/7 lahan terbuka dengan mode deep-sleep ESP32.' },
            drip: { label: 'AIoT + Solenoid Valve Irigasi Tetes', wh: 140, note: 'Menghidupkan sensor, gateway, dan aktuator katup irigasi otomatis harian.' },
            pump: { label: 'AIoT + Pompa Air DC Tenaga Surya (1 Ha)', wh: 620, note: 'Menyediakan pemompaan irigasi hemat energi tanpa BBM di kebun tanpa PLN.' },
            industrial: { label: 'Stasiun Gateway & Pompa Lahan >30 Ha', wh: 1350, note: 'Mengacu riset kolaboratif AIoT panel surya bersama Denrawit di Pamarican.' },
        };

        const updateEnergy = () => {
            const pKey = profileEl.value;
            const sunHours = parseFloat(sunEl.value);
            const backupDays = parseInt(daysEl.value, 10);
            const prof = profiles[pKey] || profiles.node;

            sim.querySelector('[data-val="sun"]').textContent = `${sunHours.toFixed(1)} jam/hari`;
            sim.querySelector('[data-val="days"]').textContent = `${backupDays} hari mendung`;

            const panelWp = Math.ceil((prof.wh / (sunHours * 0.72)) / 10) * 10;
            const batteryAh = Math.ceil(((prof.wh * backupDays) / (12.8 * 0.8)) / 5) * 5;
            const dailyYield = Math.round(panelWp * sunHours * 0.75);
            const surplusPct = Math.min(100, Math.round((dailyYield / prof.wh) * 70));

            sim.querySelector('[data-out="wh"]').textContent = `${prof.wh} Wh/hari`;
            sim.querySelector('[data-out="wp"]').textContent = `${panelWp} Wp`;
            sim.querySelector('[data-out="ah"]').textContent = `${batteryAh} Ah (12,8V LiFePO4)`;
            sim.querySelector('[data-out="yield"]').textContent = `~${dailyYield} Wh/hari`;

            const actions = [
                `Profil beban: ${prof.label}. ${prof.note}`,
                `Rekomendasi panel surya minimal ${panelWp} Wp dengan MPPT charge controller dan baterai LiFePO4 ${batteryAh} Ah untuk ketahanan ${backupDays} hari cuaca mendung.`,
                'Sistem tetap beroperasi offline (local edge processing) saat koneksi seluler terganggu di area pedesaan/pegunungan.',
            ];

            renderSimulatorOutput(sim, Math.max(60, Math.min(98, surplusPct)), 'Mandiri Energi Surya (Off-Grid)', actions);
        };

        [profileEl, sunEl, daysEl].forEach((el) => el && el.addEventListener('input', updateEnergy));
        [profileEl].forEach((el) => el && el.addEventListener('change', updateEnergy));
        updateEnergy();
    }
}

function renderSimulatorOutput(sim, score, statusLabel, actions) {
    const scoreEl = sim.querySelector('[data-sim-score]');
    const statusEl = sim.querySelector('[data-sim-status]');
    const barEl = sim.querySelector('[data-sim-bar]');
    const listEl = sim.querySelector('[data-sim-actions]');

    if (scoreEl) {
        scoreEl.textContent = `${score}`;
    }
    if (statusEl) {
        statusEl.textContent = statusLabel;
    }
    if (barEl) {
        barEl.style.width = `${score}%`;
    }
    if (listEl) {
        listEl.innerHTML = actions
            .map(
                (item) =>
                    `<li class="flex items-start gap-2.5 text-sm leading-relaxed text-[#263C31]"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#6F9D69]"></span><span>${item}</span></li>`
            )
            .join('');
    }
}

function initValidationMap() {
    document.querySelectorAll('[data-validation-map]').forEach((mapRoot) => {
        const rawData = mapRoot.getAttribute('data-sites');
        if (!rawData) {
            return;
        }

        let sites = [];
        try {
            sites = JSON.parse(rawData);
        } catch (e) {
            return;
        }

        if (sites.length === 0) {
            return;
        }

        const canvas = mapRoot.querySelector('[data-map-canvas]');
        const filterBtns = mapRoot.querySelectorAll('[data-map-filter]');
        const layerBtns = mapRoot.querySelectorAll('[data-map-layer]');
        const fitBtn = mapRoot.querySelector('[data-map-fit]');
        const searchInput = mapRoot.querySelector('[data-map-search]');
        const countEl = mapRoot.querySelector('[data-map-count]');
        const prevBtn = mapRoot.querySelector('[data-map-prev]');
        const nextBtn = mapRoot.querySelector('[data-map-next]');
        const siteList = mapRoot.querySelector('[data-map-list]');

        const detailName = mapRoot.querySelector('[data-detail="name"]');
        const detailType = mapRoot.querySelector('[data-detail="type"]');
        const detailNumber = mapRoot.querySelector('[data-detail="number-badge"]');
        const detailMetricsCount = mapRoot.querySelector('[data-detail="metrics-count"]');
        const detailMetrics = mapRoot.querySelector('[data-detail="metrics"]');
        const detailCoords = mapRoot.querySelector('[data-detail="coords"]');
        const detailGmaps = mapRoot.querySelector('[data-detail="gmaps"]');
        const detailRegion = mapRoot.querySelector('[data-detail="region"]');
        const detailStatus = mapRoot.querySelector('[data-detail="status"]');
        const detailSystem = mapRoot.querySelector('[data-detail="system"]');
        const detailActivity = mapRoot.querySelector('[data-detail="activity"]');
        const detailParameters = mapRoot.querySelector('[data-detail="parameters"]');
        const detailResult = mapRoot.querySelector('[data-detail="result"]');
        const detailDate = mapRoot.querySelector('[data-detail="date"]');
        const detailImg = mapRoot.querySelector('[data-detail="image"]');

        let currentFilter = 'all';
        let currentQuery = '';
        let filteredSites = [...sites];
        let activeSiteId = sites[0]?.id || null;
        let leafletMap = null;
        let streetLayer = null;
        let satelliteLayer = null;
        const markers = new Map();

        const escapeHtml = (str) =>
            String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

        const fitVisibleMarkers = () => {
            if (!leafletMap || filteredSites.length === 0) {
                return;
            }
            const bounds = window.L.latLngBounds(filteredSites.map((s) => [s.lat, s.lng]));
            leafletMap.fitBounds(bounds, { padding: [36, 36], maxZoom: 12 });
        };

        const selectSite = (site, shouldFly = true) => {
            if (!site) {
                return;
            }
            activeSiteId = site.id;

            if (detailName) detailName.textContent = site.name;
            if (detailType) detailType.textContent = site.type || 'Validasi Lapangan';
            if (detailNumber) detailNumber.textContent = `TITIK #${site.number || '01'}`;
            if (detailMetricsCount) detailMetricsCount.textContent = `${site.metrics_count || 1} metrics`;
            if (detailRegion) detailRegion.textContent = site.region;
            if (detailStatus) detailStatus.textContent = site.status;
            if (detailSystem) detailSystem.textContent = site.system;
            if (detailActivity) detailActivity.textContent = site.activity;
            if (detailParameters) detailParameters.textContent = site.parameters;
            if (detailResult) detailResult.textContent = site.result;
            if (detailDate) detailDate.textContent = site.date;
            if (detailCoords) {
                detailCoords.textContent = `${Number(site.lat).toFixed(6)}, ${Number(site.lng).toFixed(6)}`;
            }
            if (detailGmaps) {
                detailGmaps.href = `https://www.google.com/maps?q=${site.lat},${site.lng}`;
            }
            if (detailMetrics) {
                const items = Array.isArray(site.metrics) ? site.metrics : [];
                detailMetrics.innerHTML = items
                    .map(
                        (m) =>
                            `<span class="rounded-lg border border-[#174D37]/12 bg-white px-2.5 py-1 text-[11px] font-semibold text-[#174D37]">${escapeHtml(m)}</span>`
                    )
                    .join('');
            }
            if (detailImg && site.image) {
                detailImg.src = site.image;
                detailImg.alt = site.name;
            }

            if (siteList) {
                siteList.querySelectorAll('[data-site-card]').forEach((card) => {
                    const isActive = card.getAttribute('data-site-card') === site.id;
                    card.classList.toggle('border-[#174D37]', isActive);
                    card.classList.toggle('bg-[#EDF3EC]', isActive);
                    card.classList.toggle('border-[#174D37]/12', !isActive);
                    card.classList.toggle('bg-white', !isActive);
                });
            }

            if (leafletMap && markers.has(site.id)) {
                const targetMarker = markers.get(site.id);
                if (shouldFly) {
                    leafletMap.flyTo([site.lat, site.lng], 12, { duration: 0.65 });
                    targetMarker.openPopup();
                }
                markers.forEach((m, id) => {
                    const el = m.getElement()?.querySelector('.agronex-map-pin');
                    if (el) {
                        el.classList.toggle('is-active', id === site.id);
                    }
                });
            }
        };

        const renderListAndMarkers = (autoFit = false) => {
            const q = currentQuery.trim().toLowerCase();
            filteredSites = sites.filter((s) => {
                const matchFilter =
                    currentFilter === 'all' || (Array.isArray(s.categories) && s.categories.includes(currentFilter));
                const matchSearch =
                    !q ||
                    (s.name || '').toLowerCase().includes(q) ||
                    (s.type || '').toLowerCase().includes(q) ||
                    (s.region || '').toLowerCase().includes(q) ||
                    (s.system || '').toLowerCase().includes(q);
                return matchFilter && matchSearch;
            });

            if (countEl) {
                countEl.textContent = String(filteredSites.length);
            }

            if (siteList) {
                siteList.innerHTML = '';
                if (filteredSites.length === 0) {
                    siteList.innerHTML =
                        '<p class="col-span-2 rounded-2xl border border-dashed border-[#174D37]/20 bg-[#F8FAF7] p-4 text-center text-xs text-[#5A7165]">Tidak ada titik lokasi yang cocok dengan pencarian Anda.</p>';
                } else {
                    filteredSites.forEach((site) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.setAttribute('data-site-card', site.id);
                        btn.className =
                            'w-full text-left rounded-2xl border border-[#174D37]/12 bg-white p-3 transition hover:border-[#174D37]/45 cursor-pointer';
                        btn.innerHTML = `
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="rounded-md bg-[#174D37] px-1.5 py-0.5 font-mono text-[10px] font-extrabold text-white">${escapeHtml(site.number)}</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#6F9D69] truncate max-w-[140px]">${escapeHtml(site.region)}</span>
                                </span>
                                <span class="rounded-full bg-[#F7F1E3] px-2 py-0.5 font-mono text-[10px] font-bold text-[#8A6118] shrink-0">${site.metrics_count || 1}m</span>
                            </div>
                            <p class="mt-1.5 font-bold text-xs leading-snug text-[#13251D] line-clamp-2">${escapeHtml(site.name)}</p>
                            <p class="mt-0.5 text-[10px] text-[#4D6257] truncate">${escapeHtml(site.type || site.system)}</p>
                        `;
                        btn.addEventListener('click', () => selectSite(site, true));
                        siteList.appendChild(btn);
                    });
                }
            }

            if (leafletMap) {
                markers.forEach((marker) => leafletMap.removeLayer(marker));
                markers.clear();

                filteredSites.forEach((site) => {
                    const icon = window.L.divIcon({
                        className: 'agronex-pin-wrapper',
                        html: `<div class="agronex-map-pin ${site.id === activeSiteId ? 'is-active' : ''}" title="#${escapeHtml(site.number)} — ${escapeHtml(site.name)}"><span class="text-[11px] font-extrabold">${escapeHtml(site.number)}</span></div>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16],
                    });
                    const marker = window.L.marker([site.lat, site.lng], { icon }).addTo(leafletMap);
                    marker.bindPopup(
                        `<div style="min-width:210px;font-family:inherit;">
                            <div style="font-size:10px;font-weight:800;color:#174D37;text-transform:uppercase;letter-spacing:.05em;">TITIK #${escapeHtml(site.number)} · ${escapeHtml(site.type)}</div>
                            <div style="margin-top:3px;font-size:13px;font-weight:800;color:#13251D;line-height:1.3;">${escapeHtml(site.name)}</div>
                            <div style="margin-top:4px;font-size:11px;color:#4D6257;line-height:1.4;">${escapeHtml(site.result)}</div>
                            <div style="margin-top:6px;font-family:monospace;font-size:10px;color:#7A591C;">${Number(site.lat).toFixed(5)}, ${Number(site.lng).toFixed(5)}</div>
                        </div>`,
                        { maxWidth: 270 }
                    );
                    marker.on('click', () => selectSite(site, false));
                    markers.set(site.id, marker);
                });

                if (autoFit) {
                    fitVisibleMarkers();
                }
            }

            if (filteredSites.length > 0) {
                const match = filteredSites.find((s) => s.id === activeSiteId) || filteredSites[0];
                selectSite(match, false);
            }
        };

        if (canvas && typeof window.L !== 'undefined') {
            leafletMap = window.L.map(canvas, {
                scrollWheelZoom: false,
                center: [-7.2, 107.92],
                zoom: 9,
            });
            streetLayer = window.L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',
                {
                    attribution: 'Tiles &copy; Esri — Topographic Map',
                    maxZoom: 19,
                }
            ).addTo(leafletMap);

            satelliteLayer = window.L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                {
                    attribution: 'Tiles &copy; Esri',
                    maxZoom: 19,
                }
            );
        }

        layerBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!leafletMap || !streetLayer || !satelliteLayer) {
                    return;
                }
                const targetLayer = btn.getAttribute('data-map-layer');
                if (targetLayer === 'satellite') {
                    if (leafletMap.hasLayer(streetLayer)) leafletMap.removeLayer(streetLayer);
                    if (!leafletMap.hasLayer(satelliteLayer)) satelliteLayer.addTo(leafletMap);
                } else {
                    if (leafletMap.hasLayer(satelliteLayer)) leafletMap.removeLayer(satelliteLayer);
                    if (!leafletMap.hasLayer(streetLayer)) streetLayer.addTo(leafletMap);
                }
                layerBtns.forEach((b) => {
                    const active = b.getAttribute('data-map-layer') === targetLayer;
                    b.classList.toggle('bg-[#174D37]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-[#174D37]', !active);
                    b.classList.toggle('border', !active);
                });
            });
        });

        if (fitBtn) {
            fitBtn.addEventListener('click', () => fitVisibleMarkers());
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                currentQuery = searchInput.value || '';
                renderListAndMarkers(true);
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (filteredSites.length === 0) return;
                const idx = filteredSites.findIndex((s) => s.id === activeSiteId);
                const prev = filteredSites[(idx - 1 + filteredSites.length) % filteredSites.length];
                selectSite(prev, true);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                if (filteredSites.length === 0) return;
                const idx = filteredSites.findIndex((s) => s.id === activeSiteId);
                const next = filteredSites[(idx + 1) % filteredSites.length];
                selectSite(next, true);
            });
        }

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                currentFilter = btn.getAttribute('data-map-filter');
                filterBtns.forEach((b) => {
                    const active = b.getAttribute('data-map-filter') === currentFilter;
                    b.classList.toggle('bg-[#174D37]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-[#174D37]', !active);
                });
                renderListAndMarkers(true);
            });
        });

        renderListAndMarkers(true);
    });
}

function initFilterableCards() {
    document.querySelectorAll('[data-filter-group]').forEach((group) => {
        const btns = group.querySelectorAll('[data-filter-btn]');
        const items = group.querySelectorAll('[data-filter-item]');

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const value = btn.getAttribute('data-filter-btn');
                btns.forEach((b) => {
                    const active = b.getAttribute('data-filter-btn') === value;
                    b.classList.toggle('bg-[#174D37]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-[#174D37]', !active);
                });
                items.forEach((item) => {
                    const itemCat = item.getAttribute('data-filter-item');
                    item.classList.toggle('hidden', value !== 'all' && itemCat !== value);
                });
            });
        });
    });
}

function initModalTriggers() {
    const closeAllModals = () => {
        document.querySelectorAll('[data-modal]').forEach((modal) => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
        document.body.classList.remove('overflow-hidden');
    };

    const openModalById = (id) => {
        const modal = document.querySelector(`[data-modal="${id}"]`);
        if (!modal) {
            return;
        }
        closeAllModals();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        // Lazy-load any embedded PDF iframe or high-res WebP photo only when opened
        modal.querySelectorAll('iframe[data-pdf-src]').forEach((iframe) => {
            if (!iframe.getAttribute('src')) {
                iframe.setAttribute('src', iframe.getAttribute('data-pdf-src'));
            }
        });
        modal.querySelectorAll('img[data-full-src]').forEach((img) => {
            if (img.getAttribute('src') !== img.getAttribute('data-full-src')) {
                img.setAttribute('src', img.getAttribute('data-full-src'));
            }
        });
    };

    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const id = trigger.getAttribute('data-modal-open');
            if (id) {
                openModalById(id);
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', closeAllModals);
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeAllModals();
            }
        });
    });

    // Modal internal tab switcher (e.g., Ringkasan Visual vs PDF Asli)
    document.querySelectorAll('[data-modal-tabs]').forEach((group) => {
        const btns = group.querySelectorAll('[data-tab-btn]');
        const panels = group.querySelectorAll('[data-tab-panel]');
        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab-btn');
                btns.forEach((b) => {
                    const active = b.getAttribute('data-tab-btn') === target;
                    b.classList.toggle('bg-[#174D37]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-[#EDF3EC]', !active);
                    b.classList.toggle('text-[#174D37]', !active);
                });
                panels.forEach((panel) => {
                    const show = panel.getAttribute('data-tab-panel') === target;
                    panel.classList.toggle('hidden', !show);
                    if (show) {
                        panel.querySelectorAll('iframe[data-pdf-src]').forEach((iframe) => {
                            if (!iframe.getAttribute('src')) {
                                iframe.setAttribute('src', iframe.getAttribute('data-pdf-src'));
                            }
                        });
                    }
                });
            });
        });
    });

    // Keyboard Escape + ArrowLeft/ArrowRight navigation for active PPT slide modals
    document.addEventListener('keydown', (event) => {
        const activeModal = document.querySelector('[data-modal].flex');
        if (event.key === 'Escape') {
            closeAllModals();
            return;
        }
        if (!activeModal) {
            return;
        }
        if (event.key === 'ArrowRight') {
            const nextBtn = activeModal.querySelector('[data-slide-next]');
            if (nextBtn) {
                nextBtn.click();
            }
        } else if (event.key === 'ArrowLeft') {
            const prevBtn = activeModal.querySelector('[data-slide-prev]');
            if (prevBtn) {
                prevBtn.click();
            }
        }
    });
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text');
            if (!text || !navigator.clipboard) {
                return;
            }
            try {
                await navigator.clipboard.writeText(text);
                const original = btn.textContent;
                btn.textContent = 'Tersalin ✓';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1800);
            } catch (e) {
                // Clipboard unavailable in insecure context
            }
        });
    });
}

function initAutoDemoTour() {
    const dock = document.querySelector('[data-auto-demo-dock]');
    const fab = document.querySelector('[data-auto-demo-fab]');
    const startBtns = Array.from(document.querySelectorAll('[data-auto-demo-start]'));

    if (!dock) {
        return;
    }

    let routes = [];
    try {
        routes = JSON.parse(dock.getAttribute('data-demo-routes') || '[]');
    } catch (e) {
        return;
    }

    if (routes.length === 0) {
        return;
    }

    const STORAGE_KEY = 'agronex_auto_demo_v1';
    const SPEEDS = {
        slow: 68,
        normal: 118,
        fast: 195,
    };

    const normalizePath = (path) => {
        const clean = (path || '/').replace(/\/+$/, '');
        return clean === '' ? '/' : clean;
    };

    const findCurrentRouteIndex = () => {
        const current = normalizePath(window.location.pathname);
        const idx = routes.findIndex((r) => normalizePath(r.path) === current);
        return idx >= 0 ? idx : 0;
    };

    const loadState = () => {
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            if (!raw) {
                return { active: false, paused: false, speed: 'normal' };
            }
            const parsed = JSON.parse(raw);
            return {
                active: Boolean(parsed.active),
                paused: Boolean(parsed.paused),
                speed: SPEEDS[parsed.speed] ? parsed.speed : 'normal',
            };
        } catch (e) {
            return { active: false, paused: false, speed: 'normal' };
        }
    };

    const saveState = (nextState) => {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(nextState));
        } catch (e) {
            // sessionStorage unavailable
        }
    };

    let state = loadState();
    let currentRouteIndex = findCurrentRouteIndex();
    let rafId = null;
    let lastTime = null;
    let holdUntil = 0;
    let scrollAccumulator = 0;
    let transitionTimer = null;
    let transitionCountdownInterval = null;
    let isTransitioning = false;
    let demoWidgetsTriggered = new Set();

    const progressEl = dock.querySelector('[data-demo-progress]');
    const dotEl = dock.querySelector('[data-demo-dot]');
    const statusEl = dock.querySelector('[data-demo-status]');
    const pageIndexEl = dock.querySelector('[data-demo-page-index]');
    const pageTitleEl = dock.querySelector('[data-demo-page-title]');
    const sectionLabelEl = dock.querySelector('[data-demo-section-label]');
    const speedSelect = dock.querySelector('[data-demo-speed]');
    const prevBtn = dock.querySelector('[data-demo-prev]');
    const pauseBtn = dock.querySelector('[data-demo-pause]');
    const pauseIcon = dock.querySelector('[data-demo-pause-icon]');
    const pauseLabel = dock.querySelector('[data-demo-pause-label]');
    const nextBtn = dock.querySelector('[data-demo-next]');
    const stopBtn = dock.querySelector('[data-demo-stop]');
    const fsBtn = dock.querySelector('[data-demo-fullscreen]');
    const drawer = dock.querySelector('[data-demo-drawer]');
    const drawerToggle = dock.querySelector('[data-demo-drawer-toggle]');
    const drawerClose = dock.querySelector('[data-demo-drawer-close]');
    const jumpBtns = Array.from(dock.querySelectorAll('[data-demo-jump]'));

    const pad2 = (n) => String(n).padStart(2, '0');

    const clearTransitions = () => {
        if (transitionTimer) {
            clearTimeout(transitionTimer);
            transitionTimer = null;
        }
        if (transitionCountdownInterval) {
            clearInterval(transitionCountdownInterval);
            transitionCountdownInterval = null;
        }
        isTransitioning = false;
    };

    const updateDockUI = () => {
        const routeInfo = routes[currentRouteIndex] || routes[0];
        const isActive = state.active;

        dock.classList.toggle('hidden', !isActive);
        if (fab) {
            fab.classList.toggle('hidden', isActive);
        }

        if (pageIndexEl) {
            pageIndexEl.textContent = pad2(currentRouteIndex + 1);
        }
        if (pageTitleEl) {
            pageTitleEl.textContent = routeInfo.title;
        }
        if (speedSelect) {
            speedSelect.value = state.speed;
        }

        if (pauseIcon) {
            pauseIcon.textContent = state.paused ? '▶' : '⏸';
        }
        if (pauseLabel) {
            pauseLabel.textContent = state.paused ? 'Lanjut' : 'Jeda';
        }
        if (statusEl) {
            statusEl.textContent = state.paused ? 'AUTO DEMO DIJEDA' : 'AUTO DEMO AKTIF';
        }
        if (dotEl) {
            dotEl.classList.toggle('bg-[#7EE081]', !state.paused);
            dotEl.classList.toggle('animate-pulse', !state.paused);
            dotEl.classList.toggle('bg-[#E8D5B0]', state.paused);
        }

        jumpBtns.forEach((btn, idx) => {
            const active = idx === currentRouteIndex;
            btn.classList.toggle('border-[#C5A36A]', active);
            btn.classList.toggle('bg-[#174D37]', active);
            btn.classList.toggle('border-white/10', !active);
            btn.classList.toggle('bg-white/5', !active);
        });
    };

    const updateVisibleSectionCaption = () => {
        if (isTransitioning || !sectionLabelEl) {
            return;
        }
        const headings = Array.from(document.querySelectorAll('main h1, main h2'));
        if (headings.length === 0) {
            return;
        }

        const anchorY = window.innerHeight * 0.38;
        let currentHeading = headings[0];

        for (const h of headings) {
            const rect = h.getBoundingClientRect();
            if (rect.top <= anchorY) {
                currentHeading = h;
            } else {
                break;
            }
        }

        const text = (currentHeading.textContent || '').replace(/\s+/g, ' ').trim();
        if (text) {
            sectionLabelEl.textContent = `Menampilkan: ${text}`;
        }
    };

    const triggerVisibleInteractiveDemos = () => {
        // 1. Gently showcase Terra AI 3 modes when scrolled into view
        const terra = document.querySelector('[data-terra-switcher]');
        if (terra && !demoWidgetsTriggered.has('terra')) {
            const rect = terra.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.65 && rect.bottom > 120) {
                demoWidgetsTriggered.add('terra');
                const modeBtns = Array.from(terra.querySelectorAll('[data-terra-mode]'));
                if (modeBtns.length >= 3) {
                    setTimeout(() => state.active && !state.paused && modeBtns[1]?.click(), 1800);
                    setTimeout(() => state.active && !state.paused && modeBtns[2]?.click(), 3800);
                    setTimeout(() => state.active && !state.paused && modeBtns[0]?.click(), 5800);
                }
            }
        }

        // 2. Gently showcase key Impact Observatory GPS markers when scrolled into view
        const mapRoot = document.querySelector('[data-validation-map]');
        if (mapRoot && !demoWidgetsTriggered.has('map')) {
            const rect = mapRoot.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.65 && rect.bottom > 140) {
                demoWidgetsTriggered.add('map');
                const spotlightIds = ['marker-14', 'marker-18', 'marker-12', 'marker-21'];
                spotlightIds.forEach((markerId, idx) => {
                    setTimeout(() => {
                        if (!state.active || state.paused) {
                            return;
                        }
                        const btn = mapRoot.querySelector(`[data-site-card="${markerId}"]`);
                        btn?.click();
                    }, (idx + 1) * 2000);
                });
            }
        }
    };

    const navigateToRoute = (targetIdx) => {
        clearTransitions();
        const safeIdx = (targetIdx + routes.length) % routes.length;
        const target = routes[safeIdx];
        if (!target) {
            return;
        }
        saveState({ ...state, active: true });
        window.location.assign(target.url);
    };

    const scheduleNextPageTransition = () => {
        if (isTransitioning || !state.active) {
            return;
        }
        isTransitioning = true;
        const nextIdx = (currentRouteIndex + 1) % routes.length;
        const nextRoute = routes[nextIdx];
        let secondsLeft = 3;

        const renderCountdown = () => {
            if (sectionLabelEl && nextRoute) {
                sectionLabelEl.textContent = `Selesai halaman ini → Berpindah ke ${pad2(nextIdx + 1)}. ${nextRoute.title} (${secondsLeft} dtk)...`;
            }
        };

        renderCountdown();
        transitionCountdownInterval = setInterval(() => {
            if (!state.active || state.paused) {
                return;
            }
            secondsLeft -= 1;
            if (secondsLeft > 0) {
                renderCountdown();
            }
        }, 1000);

        transitionTimer = setTimeout(() => {
            if (state.active && !state.paused) {
                navigateToRoute(nextIdx);
            } else {
                clearTransitions();
            }
        }, 3000);
    };

    const tick = (timestamp) => {
        if (!state.active) {
            rafId = null;
            return;
        }

        if (lastTime === null) {
            lastTime = timestamp;
        }
        const deltaMs = Math.min(timestamp - lastTime, 100);
        lastTime = timestamp;

        const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        const progressPct = maxScroll > 0 ? Math.min(100, (window.scrollY / maxScroll) * 100) : 100;
        if (progressEl) {
            progressEl.style.width = `${progressPct.toFixed(2)}%`;
        }

        updateVisibleSectionCaption();
        triggerVisibleInteractiveDemos();

        const modalOpen = Boolean(document.querySelector('[data-modal].flex'));
        const canScroll = !state.paused && !isTransitioning && !modalOpen && !document.hidden && timestamp >= holdUntil;

        if (canScroll) {
            if (maxScroll <= 10 || window.scrollY >= maxScroll - 3) {
                scheduleNextPageTransition();
            } else {
                const pxPerSec = SPEEDS[state.speed] || SPEEDS.normal;
                scrollAccumulator += (pxPerSec * deltaMs) / 1000;
                if (scrollAccumulator >= 1) {
                    const step = Math.floor(scrollAccumulator);
                    scrollAccumulator -= step;
                    window.scrollBy(0, step);
                }
            }
        }

        rafId = window.requestAnimationFrame(tick);
    };

    const startDemo = (fromPageLoad = false) => {
        clearTransitions();
        currentRouteIndex = findCurrentRouteIndex();
        state = { ...state, active: true, paused: false };
        saveState(state);
        updateDockUI();

        const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        if (fromPageLoad || (maxScroll > 0 && window.scrollY >= maxScroll - 40)) {
            window.scrollTo({ top: 0, behavior: 'auto' });
        }

        lastTime = null;
        scrollAccumulator = 0;
        holdUntil = performance.now() + (fromPageLoad ? 1600 : 700);

        if (!rafId) {
            rafId = window.requestAnimationFrame(tick);
        }
    };

    const stopDemo = () => {
        clearTransitions();
        state = { ...state, active: false, paused: false };
        saveState(state);
        if (rafId) {
            window.cancelAnimationFrame(rafId);
            rafId = null;
        }
        if (drawer) {
            drawer.classList.add('hidden');
        }
        updateDockUI();
    };

    const togglePause = () => {
        if (!state.active) {
            return;
        }
        state = { ...state, paused: !state.paused };
        saveState(state);
        if (state.paused) {
            clearTransitions();
        } else {
            lastTime = null;
            holdUntil = performance.now() + 300;
        }
        updateDockUI();
    };

    // Start buttons (header icon + floating bottom-right button)
    startBtns.forEach((btn) => {
        btn.addEventListener('click', () => startDemo(false));
    });

    if (pauseBtn) {
        pauseBtn.addEventListener('click', togglePause);
    }
    if (stopBtn) {
        stopBtn.addEventListener('click', stopDemo);
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', () => navigateToRoute(currentRouteIndex - 1));
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', () => navigateToRoute(currentRouteIndex + 1));
    }

    if (speedSelect) {
        speedSelect.addEventListener('change', () => {
            if (SPEEDS[speedSelect.value]) {
                state = { ...state, speed: speedSelect.value };
                saveState(state);
            }
        });
    }

    if (drawerToggle && drawer) {
        drawerToggle.addEventListener('click', () => drawer.classList.toggle('hidden'));
    }
    if (drawerClose && drawer) {
        drawerClose.addEventListener('click', () => drawer.classList.add('hidden'));
    }

    jumpBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = parseInt(btn.getAttribute('data-demo-jump') || '0', 10);
            navigateToRoute(idx);
        });
    });

    if (fsBtn) {
        fsBtn.addEventListener('click', async () => {
            try {
                if (document.fullscreenElement) {
                    await document.exitFullscreen();
                } else if (document.documentElement.requestFullscreen) {
                    await document.documentElement.requestFullscreen();
                }
            } catch (e) {
                // Fullscreen blocked or unsupported
            }
        });
    }

    // Yield briefly if user manually scrolls with mouse wheel or touch
    const yieldForManualScroll = () => {
        if (!state.active || state.paused) {
            return;
        }
        clearTransitions();
        holdUntil = performance.now() + 2200;
    };
    window.addEventListener('wheel', yieldForManualScroll, { passive: true });
    window.addEventListener('touchmove', yieldForManualScroll, { passive: true });

    // Keyboard shortcuts while Auto Demo is active
    document.addEventListener('keydown', (event) => {
        if (!state.active) {
            return;
        }
        const activeModal = document.querySelector('[data-modal].flex');
        if (activeModal) {
            return;
        }
        const tag = event.target?.tagName;
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
            return;
        }
        if (event.key === ' ') {
            event.preventDefault();
            togglePause();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            navigateToRoute(currentRouteIndex + 1);
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            navigateToRoute(currentRouteIndex - 1);
        } else if (event.key === 'Escape') {
            stopDemo();
        } else if (event.key.toLowerCase() === 'f' && fsBtn) {
            event.preventDefault();
            fsBtn.click();
        }
    });

    // Resume automatically if Auto Demo was active before page navigation
    if (state.active) {
        updateDockUI();
        if (!state.paused) {
            startDemo(true);
        } else {
            rafId = window.requestAnimationFrame(tick);
        }
    }
}

function initWhatsAppBotShowcase() {
    document.querySelectorAll('[data-wa-bot-showcase]').forEach((root) => {
        const raw = root.getAttribute('data-wa-scenarios');
        if (!raw) {
            return;
        }

        let scenarios = [];
        try {
            scenarios = JSON.parse(raw);
        } catch (e) {
            return;
        }
        if (scenarios.length === 0) {
            return;
        }

        const chatBody = root.querySelector('[data-wa-chat-body]');
        const statusEl = root.querySelector('[data-wa-status]');
        const scenarioBtns = Array.from(root.querySelectorAll('[data-wa-scenario]'));
        const replayBtn = root.querySelector('[data-wa-replay]');
        const form = root.querySelector('[data-wa-form]');
        const input = root.querySelector('[data-wa-input]');

        let currentIdx = 0;
        let timers = [];
        let autoCycleTimer = null;
        let userInteracted = false;

        const escapeHtml = (str) =>
            String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

        const clearTimers = () => {
            timers.forEach((t) => clearTimeout(t));
            timers = [];
        };

        const scrollToBottom = () => {
            if (chatBody) {
                chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: 'smooth' });
            }
        };

        const highlightScenarioButton = (idx) => {
            scenarioBtns.forEach((btn, i) => {
                const active = i === idx;
                btn.classList.toggle('border-[#25D366]', active);
                btn.classList.toggle('bg-[#25D366]/18', active);
                btn.classList.toggle('shadow-lg', active);
                btn.classList.toggle('border-white/12', !active);
                btn.classList.toggle('bg-[#071E15]/80', !active);
            });
        };

        const appendTypingBubble = () => {
            const el = document.createElement('div');
            el.setAttribute('data-wa-typing', 'true');
            el.className =
                'wa-msg-pop mr-auto inline-flex items-center gap-1.5 rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 shadow-xs border border-[#174D37]/10';
            el.innerHTML = `
                <span class="wa-typing-dot h-2 w-2 rounded-full bg-[#174D37]"></span>
                <span class="wa-typing-dot h-2 w-2 rounded-full bg-[#25D366]"></span>
                <span class="wa-typing-dot h-2 w-2 rounded-full bg-[#C5A36A]"></span>
                <span class="ml-1 text-[10px] font-semibold text-[#5A7165]">Terra AI menyusun jawaban...</span>
            `;
            chatBody?.appendChild(el);
            scrollToBottom();
            return el;
        };

        const replyToCustomMessage = (text) => {
            const q = text.toLowerCase();
            let badge = 'TERRA AI';
            let title = 'Terra AI WhatsApp Assistant';
            let answer =
                'Terima kasih! Terra AI menggabungkan data SoilSense, WaterSense, EnviroSense, serta kearifan lokal lahan Anda. Untuk uji coba langsung dengan tim & sensor lapangan, klik tombol Chat WhatsApp di samping.';

            if (q.includes('ph') || q.includes('tanah') || q.includes('pupuk') || q.includes('ec')) {
                badge = 'SOILSENSE AI';
                title = 'Rekomendasi SoilSense & Pemulihan Tanah';
                answer =
                    'Untuk tanah masam/EC rendah, Terra AI menyarankan penambahan bahan organik matang lokal + penyesuaian pH bertahap serta pemupukan presisi (uji pilot Garut mencatat efisiensi pupuk 74%). Catatan: uji lab tetap dianjurkan untuk karbon organik.';
            } else if (q.includes('air') || q.includes('siram') || q.includes('irigasi') || q.includes('hidroponik') || q.includes('stop')) {
                badge = 'WATERSENSE';
                title = 'Kontrol WaterSense & Irigasi Aman';
                answer =
                    'WaterSense memantau pH air, TDS/EC, suhu, level tandon & debit irigasi dengan interlock fail-safe. Uji awal smart hidroponik Sumedang mencatat hemat air 14%. Ketik STOP kapan saja untuk mematikan pompa secara darurat.';
            } else if (q.includes('daun') || q.includes('hama') || q.includes('kuning') || q.includes('foto') || q.includes('organik')) {
                badge = 'VISION AI';
                title = 'Kamera Diagnosa Visual AI';
                answer =
                    'Kirim foto daun yang jelas di WhatsApp AI Bot AGRONEX—Vision AI akan menganalisis gejala stres hara/kelembapan bersama data mikroklimat EnviroSense dan menyarankan langkah organik preventif.';
            } else if (q.includes('surya') || q.includes('listrik') || q.includes('offline') || q.includes('baterai') || q.includes('cuaca')) {
                badge = 'ENERGYSENSE';
                title = 'EnergySense Panel Surya Off-Grid';
                answer =
                    'Node AGRONEX REGEN menggunakan panel surya + baterai LiFePO4 serta penyimpanan lokal Store-and-Forward, sehingga tetap bekerja stabil di lahan terpencil tanpa listrik PLN maupun saat sinyal internet terputus.';
            }

            if (statusEl) {
                statusEl.textContent = 'sedang mengetik balasan Terra AI...';
            }
            const typing = appendTypingBubble();

            const t = setTimeout(() => {
                typing.remove();
                if (statusEl) {
                    statusEl.textContent = 'online · Terra AI Regeneratif';
                }
                const now = new Date();
                const hhmm = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
                const botEl = document.createElement('div');
                botEl.className =
                    'wa-msg-pop mr-auto max-w-[92%] rounded-2xl rounded-tl-sm bg-white px-3 py-2.5 text-xs shadow-xs border border-[#174D37]/12';
                botEl.innerHTML = `
                    <div class="flex items-center gap-1.5">
                        <span class="rounded bg-[#174D37] px-1.5 py-0.5 font-mono text-[9px] font-extrabold text-white">${escapeHtml(badge)}</span>
                        <p class="text-[11px] font-extrabold text-[#174D37]">${escapeHtml(title)}</p>
                    </div>
                    <p class="mt-1.5 leading-relaxed text-[#263C31]">${escapeHtml(answer)}</p>
                    <p class="mt-1 text-right text-[9px] text-[#5A7165]">${hhmm}</p>
                `;
                chatBody?.appendChild(botEl);
                scrollToBottom();
            }, 1100);
            timers.push(t);
        };

        const playScenario = (idx) => {
            clearTimers();
            currentIdx = (idx + scenarios.length) % scenarios.length;
            highlightScenarioButton(currentIdx);
            const sc = scenarios[currentIdx];

            if (!chatBody) {
                return;
            }

            chatBody.innerHTML = `
                <div class="mx-auto w-fit rounded-full bg-white/85 px-3 py-0.5 text-[10px] font-semibold text-[#4D6257] shadow-2xs">
                    Hari ini · Terenkripsi End-to-End · ${escapeHtml(sc.short)}
                </div>
            `;

            if (statusEl) {
                statusEl.textContent = 'online · Terra AI Regeneratif';
            }

            // Step 1: Outgoing farmer message pops in
            timers.push(
                setTimeout(() => {
                    const photoHtml = sc.farmer_photo
                        ? `<div class="mt-1.5 overflow-hidden rounded-xl border border-[#174D37]/15"><img src="${escapeHtml(sc.farmer_photo)}" alt="Foto lapangan petani" class="h-28 w-full object-cover"></div>`
                        : '';
                    const farmerBubble = document.createElement('div');
                    farmerBubble.className =
                        'wa-msg-pop ml-auto max-w-[86%] rounded-2xl rounded-tr-sm bg-[#D9FDD3] px-3 py-2 text-xs shadow-xs';
                    farmerBubble.innerHTML = `
                        <p class="text-[10px] font-bold text-[#174D37]">${escapeHtml(sc.farmer_name)}</p>
                        ${photoHtml}
                        <p class="mt-1 leading-relaxed text-[#13251D]">${escapeHtml(sc.farmer_msg)}</p>
                        <p class="mt-1 text-right text-[9px] text-[#4D6257]">${escapeHtml(sc.time_in)} <span class="text-[#34B7F1] font-bold">✓✓</span></p>
                    `;
                    chatBody.appendChild(farmerBubble);
                    scrollToBottom();
                }, 180)
            );

            // Step 2: Live typing status + 3-dot animated bubble
            let typingBubble = null;
            timers.push(
                setTimeout(() => {
                    if (statusEl) {
                        statusEl.textContent = sc.status || 'sedang mengetik...';
                    }
                    typingBubble = appendTypingBubble();
                }, 780)
            );

            // Step 3: Rich structured AI Bot AGRONEX reply pops in
            timers.push(
                setTimeout(() => {
                    if (typingBubble) {
                        typingBubble.remove();
                    }
                    if (statusEl) {
                        statusEl.textContent = 'online · Terra AI Regeneratif';
                    }

                    const metricsHtml = (sc.bot_metrics || [])
                        .map(
                            (m) => `
                            <div class="rounded-lg bg-[#EDF3EC] px-2 py-1 border border-[#174D37]/10">
                                <span class="block text-[9px] font-bold text-[#5A7165]">${escapeHtml(m.k)}</span>
                                <span class="font-mono text-[10px] font-extrabold text-[#174D37]">${escapeHtml(m.v)}</span>
                            </div>`
                        )
                        .join('');

                    const bodyHtml = (sc.bot_body || [])
                        .map((line) => `<p class="leading-relaxed text-[#263C31]">• ${escapeHtml(line)}</p>`)
                        .join('');

                    const quickHtml = (sc.quick_replies || [])
                        .map(
                            (qr) =>
                                `<button type="button" data-wa-quick="${escapeHtml(qr)}" class="rounded-full border border-[#174D37]/20 bg-[#F8FAF7] px-2.5 py-1 text-[10px] font-bold text-[#174D37] transition hover:bg-[#174D37] hover:text-white cursor-pointer">${escapeHtml(qr)}</button>`
                        )
                        .join('');

                    const botBubble = document.createElement('div');
                    botBubble.className =
                        'wa-msg-pop mr-auto max-w-[94%] rounded-2xl rounded-tl-sm bg-white px-3 py-2.5 text-xs shadow-xs border border-[#174D37]/12 space-y-2';
                    botBubble.innerHTML = `
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded bg-[#174D37] px-1.5 py-0.5 font-mono text-[9px] font-extrabold text-white">${escapeHtml(sc.tag || 'TERRA AI')}</span>
                            <p class="text-[11px] font-extrabold text-[#174D37]">${escapeHtml(sc.bot_header)}</p>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5">${metricsHtml}</div>
                        <div class="space-y-1 text-[11px]">${bodyHtml}</div>
                        <div class="flex flex-wrap gap-1 pt-1 border-t border-[#174D37]/10">${quickHtml}</div>
                        <p class="text-right text-[9px] text-[#5A7165]">${escapeHtml(sc.time_out)} · Terra AI Verified</p>
                    `;
                    chatBody.appendChild(botBubble);

                    botBubble.querySelectorAll('[data-wa-quick]').forEach((qBtn) => {
                        qBtn.addEventListener('click', () => {
                            userInteracted = true;
                            const label = qBtn.getAttribute('data-wa-quick') || '';
                            const userTap = document.createElement('div');
                            userTap.className =
                                'wa-msg-pop ml-auto max-w-[80%] rounded-2xl rounded-tr-sm bg-[#D9FDD3] px-3 py-1.5 text-xs font-semibold text-[#13251D] shadow-xs';
                            userTap.innerHTML = `${escapeHtml(label)} <span class="ml-1 text-[9px] text-[#34B7F1] font-bold">✓✓</span>`;
                            chatBody.appendChild(userTap);
                            scrollToBottom();
                            replyToCustomMessage(label);
                        });
                    });

                    scrollToBottom();
                }, 1950)
            );
        };

        scenarioBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                userInteracted = true;
                if (autoCycleTimer) {
                    clearInterval(autoCycleTimer);
                    autoCycleTimer = null;
                }
                const idx = parseInt(btn.getAttribute('data-wa-scenario') || '0', 10);
                playScenario(idx);
            });
        });

        if (replayBtn) {
            replayBtn.addEventListener('click', () => playScenario(currentIdx));
        }

        if (form && input) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                const msg = input.value.trim();
                if (!msg) {
                    return;
                }
                userInteracted = true;
                if (autoCycleTimer) {
                    clearInterval(autoCycleTimer);
                    autoCycleTimer = null;
                }
                input.value = '';
                const now = new Date();
                const hhmm = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
                const userBubble = document.createElement('div');
                userBubble.className =
                    'wa-msg-pop ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-[#D9FDD3] px-3 py-2 text-xs shadow-xs';
                userBubble.innerHTML = `
                    <p class="leading-relaxed text-[#13251D]">${escapeHtml(msg)}</p>
                    <p class="mt-0.5 text-right text-[9px] text-[#4D6257]">${hhmm} <span class="text-[#34B7F1] font-bold">✓✓</span></p>
                `;
                chatBody?.appendChild(userBubble);
                scrollToBottom();
                replyToCustomMessage(msg);
            });
        }

        // Start smoothly when scrolled into view + auto-cycle scenarios while idle
        let started = false;
        const startShowcase = () => {
            if (started) {
                return;
            }
            started = true;
            playScenario(0);
            autoCycleTimer = setInterval(() => {
                if (!userInteracted && !document.hidden) {
                    playScenario(currentIdx + 1);
                }
            }, 9500);
        };

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            startShowcase();
                            io.disconnect();
                        }
                    });
                },
                { threshold: 0.2 }
            );
            io.observe(root);
        } else {
            startShowcase();
        }
    });
}
