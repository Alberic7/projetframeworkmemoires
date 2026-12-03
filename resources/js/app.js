import Alpine from "alpinejs";
import registerUi from "./ui";

window.Alpine = Alpine;

// Dropdown simple handler pour la sidebar et l'en-tête
Alpine.data("dropdown", () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    close() {
        this.open = false;
    }
}));

// Enregistrer les composants UI de TailAdmin
registerUi(Alpine);

Alpine.start();

// Graphiques Chart.js : chargés uniquement sur la page des statistiques
if (document.querySelector('canvas[data-chart]')) {
    import('./graphiques');
}
