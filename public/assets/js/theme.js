// Gestion du thème
class ThemeManager {
    constructor() {
        this.theme = localStorage.getItem('theme') || 'light';
        this.init();
    }

    init() {
        this.applyTheme(this.theme);
        this.createToggleButton();
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        this.theme = theme;
        
        // Mettre à jour l'icône du bouton
        this.updateToggleIcon(theme);
    }

    toggle() {
        const newTheme = this.theme === 'light' ? 'dark' : 'light';
        this.applyTheme(newTheme);
    }

    createToggleButton() {
        // Ajouter le bouton dans la topbar
        const topbar = document.querySelector('.navbar');
        if (topbar) {
            const toggleHtml = `
                <div class="theme-toggle ms-3">
                    <button class="btn btn-sm btn-outline-light" id="themeToggleBtn">
                        <i class="mdi mdi-theme-light-dark"></i>
                        <span id="themeText">${this.theme === 'light' ? 'Dark' : 'Light'}</span>
                    </button>
                </div>
            `;
            topbar.insertAdjacentHTML('beforeend', toggleHtml);
            
            // Ajouter l'événement
            document.getElementById('themeToggleBtn').addEventListener('click', () => this.toggle());
        }
    }

    updateToggleIcon(theme) {
        const themeText = document.getElementById('themeText');
        if (themeText) {
            themeText.textContent = theme === 'light' ? 'Dark' : 'Light';
        }
    }
}

// Initialiser au chargement
document.addEventListener('DOMContentLoaded', () => {
    new ThemeManager();
});