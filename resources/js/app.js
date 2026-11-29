//
import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Lecteur PDF.js : chargé uniquement sur la page de lecture
if (document.getElementById('pdf-viewer')) {
    import('./lecteur-pdf');
}

// Graphiques Chart.js : chargés uniquement sur la page des statistiques
if (document.querySelector('canvas[data-chart]')) {
    import('./graphiques');
}