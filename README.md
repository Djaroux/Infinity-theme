# Infinity 2025 - WordPress Hybrid Starter Theme

> Thème WordPress ultra-flexible et performant pour tous types de projets

## 🎯 Caractéristiques

- ✅ Base totalement blanche sans design imposé
- ✅ Support Elementor, Gutenberg et code pur
- ✅ Composants modulaires réutilisables
- ✅ Build moderne avec Vite
- ✅ WooCommerce ready
- ✅ Internationalisé (i18n)
- ✅ Code propre et maintenable
- ✅ Performances optimisées

## 🚀 Installation

### 1. Installer les dépendances

```bash
# Installer Composer
composer install

# Installer NPM
npm install
```

### 2. Développement

```bash
# Lancer le serveur de développement Vite
npm run dev
```

Le serveur Vite sera accessible sur `http://localhost:3000` avec hot reload automatique.

### 3. Production

```bash
# Compiler les assets pour la production
npm run build
```

Les fichiers optimisés seront dans `assets/dist/`.

N'oubliez pas de passer `INFINITY_DEV_MODE` à `false` dans `config/constants.php`.

## 📂 Structure

```
infinity-2025/
├── assets/              # Assets sources et compilés
│   ├── src/            # Sources CSS/JS
│   └── dist/           # Fichiers compilés
├── blocks/             # Blocs Gutenberg custom
├── config/             # Fichiers de configuration
├── inc/                # Fonctions PHP du thème
├── template-parts/     # Composants de templates
├── woocommerce/        # Templates WooCommerce
└── languages/          # Fichiers de traduction
```

## 🛠️ Technologies

- **Build Tool**: Vite 5
- **PHP**: 8.0+
- **WordPress**: 6.0+
- **CSS**: Vanilla CSS avec variables natives
- **JS**: ES6+ moderne
- **Police**: Inter (Google Fonts)

## 📝 License

GPL-2.0-or-later

---

**Créé par Infinity Studio** | Version 1.0.0
