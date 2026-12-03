// Anteprima dell'immagine scelta nel form del post, prima dell'upload
export function initImagePreview(): void {
    // querySelector<Tipo>: TypeScript sa che tipo di elemento ci aspettiamo
    const input = document.querySelector<HTMLInputElement>("#image");
    const preview = document.querySelector<HTMLImageElement>("#image-preview");

    // Il risultato può essere null (es. pagine senza il form): in quel caso usciamo.
    // Con "strict": true TypeScript ci OBBLIGA a fare questo controllo
    if (!input || !preview) {
        return;
    }

    // URL temporaneo dell'immagine attuale (per liberarlo quando cambia)
    let currentUrl: string | null = null;

    input.addEventListener("change", () => {
        // files?.[0]: il primo file scelto, oppure undefined se non c'è
        const file = input.files?.[0];

        // Liberiamo l'URL precedente per non sprecare memoria
        if (currentUrl) {
            URL.revokeObjectURL(currentUrl);
            currentUrl = null;
        }

        // Nessun file o file che non è un'immagine: nascondiamo l'anteprima
        if (!file || !file.type.startsWith("image/")) {
            preview.removeAttribute("src");
            preview.classList.add("d-none");
            return;
        }

        // Crea un URL locale (blob:...) per mostrare il file senza inviarlo al server
        currentUrl = URL.createObjectURL(file);
        preview.src = currentUrl;
        preview.classList.remove("d-none");
    });
}
