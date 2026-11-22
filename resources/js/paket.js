const rupiah = (value) =>
    `Rp${new Intl.NumberFormat("id-ID", { maximumFractionDigits: 0 }).format(value)}`;
const formatBerat = new Intl.NumberFormat("id-ID", {
    maximumFractionDigits: 6,
});
// Gunakan perseratus cm agar ambang pembulatan sama dengan server.
const pembagiVolume = 6_000_000_000n;
const zonaLabels = {
    1: "Zona 1 — Bandung Raya",
    2: "Zona 2 — Jawa Barat lainnya",
    3: "Zona 3 — Luar Jawa Barat",
};

function initializePaketForm(form) {
    const city = form.elements.kota_tujuan;
    const manualSelect = form.elements.zona;
    const manualContainer = form.querySelector("[data-zona-manual]");
    const checkButton = form.querySelector("[data-cek-zona]");
    const zoneLabel = form.querySelector("[data-zona-label]");
    const status = form.querySelector("[data-zona-status]");
    const tarifs = JSON.parse(form.dataset.tarifs || "{}");
    const dimensions = [...form.querySelectorAll("[data-dimensi]")];
    const insurance = form.elements.asuransikan;
    const itemValue = form.elements.nilai_barang;
    const itemValueContainer = form.querySelector("[data-nilai-barang]");
    let manual = form.dataset.manualZona === "true";
    let automaticZone = null;
    let lastCheckedCity = "";
    let checkingCity = "";
    let version = 0;
    let controller = null;

    const show = (name, value) => {
        form.querySelector(`[data-preview="${name}"]`).textContent = value;
    };

    function preview() {
        const zone = manual ? Number(manualSelect.value) : automaticZone;
        const rate = Number(tarifs[zone]);
        const weight = Number(form.elements.berat_kg.value);
        const cod = Number(form.elements.nilai_cod.value);
        const express = form.elements.layanan.value === "express";
        const validWeight = form.elements.berat_kg.validity.valid && weight > 0;
        const validCod = Number.isInteger(cod) && cod >= 0 && cod <= 2147483647;
        const usesDimensions = dimensions.some(
            (input) => input.value !== "" || input.validity.badInput,
        );
        dimensions.forEach((input) => {
            input.required = usesDimensions;
        });
        const validDimensions = dimensions.every(
            (input) => input.validity.valid,
        );
        const volume =
            usesDimensions && validDimensions
                ? dimensions.reduce(
                      (result, input) =>
                          result *
                          BigInt(Math.round(input.valueAsNumber * 100)),
                      1n,
                  )
                : null;
        const actualScaled = validWeight
            ? BigInt(Math.round(weight * 100)) * (pembagiVolume / 100n)
            : null;
        const usesVolume =
            volume !== null && actualScaled !== null && volume > actualScaled;
        const basis = usesVolume ? volume : actualScaled;
        const chargedWeight =
            basis !== null && validDimensions
                ? Math.max(
                      1,
                      Number((basis + pembagiVolume - 1n) / pembagiVolume),
                  )
                : null;
        const codFee = validCod
            ? cod > 0
                ? Math.max(2000, Math.ceil((cod * 2) / 100))
                : 0
            : null;
        itemValueContainer.hidden = !insurance.checked;
        itemValue.disabled = !insurance.checked;
        itemValue.required = insurance.checked;
        let insuranceFee = 0;
        if (insurance.checked) {
            insuranceFee = itemValue.validity.valid
                ? Math.ceil(itemValue.valueAsNumber / 200)
                : null;
        }
        const shippingEstimate =
            chargedWeight !== null && Number.isFinite(rate) && rate >= 0
                ? Math.ceil(chargedWeight * rate * (express ? 1.5 : 1))
                : null;
        const shipping =
            shippingEstimate !== null && shippingEstimate <= 2147483647
                ? shippingEstimate
                : null;
        zoneLabel.textContent = zonaLabels[zone]
            ? `${zonaLabels[zone]}${manual ? " (manual)" : ""}`
            : "Belum ditentukan";
        show(
            "volumetrik",
            volume === null
                ? "—"
                : `${formatBerat.format(Number(volume) / Number(pembagiVolume))} kg`,
        );
        show(
            "berat",
            chargedWeight === null
                ? "—"
                : `${chargedWeight} kg (${usesVolume ? "volumetrik" : "aktual"})`,
        );
        show("tarif", Number.isFinite(rate) && rate >= 0 ? rupiah(rate) : "—");
        show("layanan", express ? "Express (+50%)" : "Reguler");
        show("ongkir", shipping === null ? "—" : rupiah(shipping));
        show("cod", codFee === null ? "—" : rupiah(codFee));
        show("asuransi", insuranceFee === null ? "—" : rupiah(insuranceFee));
        show(
            "total",
            shipping === null || codFee === null || insuranceFee === null
                ? "—"
                : rupiah(shipping + codFee + insuranceFee),
        );
    }

    function enableManual(message) {
        automaticZone = null;
        manual = true;
        manualContainer.hidden = false;
        manualSelect.disabled = false;
        manualSelect.required = true;
        status.textContent = message;
        preview();
    }

    function resetCity() {
        version += 1;
        controller?.abort();
        controller = null;
        automaticZone = null;
        checkingCity = "";
        lastCheckedCity = "";
        manual = false;
        manualSelect.value = "";
        manualSelect.disabled = true;
        manualSelect.required = false;
        manualContainer.hidden = true;
        checkButton.disabled = false;
        checkButton.textContent = "Cek Zona";
        status.textContent = city.value.trim()
            ? "Kota berubah. Cek zona pengiriman kembali."
            : "Isi kota tujuan untuk mengecek zona pengiriman.";
        preview();
    }

    async function checkZone() {
        const requestedCity = city.value.trim();
        if (!requestedCity) {
            status.textContent = "Isi kota tujuan terlebih dahulu.";
            city.focus();
            return;
        }
        if (checkingCity === requestedCity || requestedCity === lastCheckedCity)
            return;
        controller?.abort();
        controller = new AbortController();
        const requestVersion = ++version;
        checkingCity = requestedCity;
        checkButton.disabled = true;
        checkButton.textContent = "Memeriksa…";
        status.textContent = "Mengecek zona pengiriman…";
        const url = new URL(form.dataset.zonaUrl, window.location.origin);
        url.searchParams.set("kota", requestedCity);
        try {
            const response = await fetch(url, {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
                signal: controller.signal,
            });
            if (!response.ok) throw new Error("Zone lookup failed");
            const result = await response.json();
            if (
                requestVersion !== version ||
                city.value.trim() !== requestedCity
            )
                return;
            lastCheckedCity = requestedCity;
            if (
                result.zona !== null &&
                [1, 2, 3].includes(Number(result.zona))
            ) {
                automaticZone = Number(result.zona);
                manual = false;
                manualSelect.value = "";
                manualSelect.disabled = true;
                manualSelect.required = false;
                manualContainer.hidden = true;
                status.textContent =
                    result.pesan || "Zona otomatis dari Pusat Wilayah.";
                preview();
            } else {
                enableManual(
                    result.pesan ||
                        "Zona tidak ditemukan. Pilih zona secara manual.",
                );
            }
        } catch (error) {
            if (error.name === "AbortError" || requestVersion !== version)
                return;
            enableManual(
                "Zona belum dapat diperiksa. Pilih zona manual; sistem akan mengecek kembali saat disimpan.",
            );
        } finally {
            if (requestVersion === version) {
                checkingCity = "";
                checkButton.disabled = false;
                checkButton.textContent = "Cek Zona";
            }
        }
    }

    city.addEventListener("input", resetCity);
    city.addEventListener("change", checkZone);
    city.addEventListener("blur", () => {
        if (city.value.trim()) checkZone();
    });
    checkButton.addEventListener("click", () => {
        lastCheckedCity = "";
        checkZone();
    });
    manualSelect.addEventListener("change", preview);
    form.elements.berat_kg.addEventListener("input", preview);
    dimensions.forEach((input) => input.addEventListener("input", preview));
    form.elements.nilai_cod.addEventListener("input", preview);
    insurance.addEventListener("change", preview);
    itemValue.addEventListener("input", preview);
    form.querySelectorAll('[name="layanan"]').forEach((input) =>
        input.addEventListener("change", preview),
    );
    form.addEventListener("submit", () => {
        const submit = form.querySelector('[type="submit"]');
        submit.disabled = true;
        submit.textContent = "Menyimpan…";
    });
    preview();
    if (city.value.trim() && !manual) checkZone();
}

document.querySelectorAll("[data-paket-form]").forEach(initializePaketForm);
document.querySelectorAll("[data-print-struk]").forEach((button) => {
    button.addEventListener("click", () => window.print());
});
