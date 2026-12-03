// Configurazione di axios fornita da Laravel
import "./bootstrap";

// JavaScript di Bootstrap (dropdown, alert, modal...)
import "bootstrap";

// Icone ufficiali di Bootstrap (classi "bi bi-nome-icona")
import "bootstrap-icons/font/bootstrap-icons.css";

import { initImagePreview } from "./image-preview";

// Avvia gli script quando l'HTML della pagina è pronto
document.addEventListener("DOMContentLoaded", () => {
    initImagePreview();
});
