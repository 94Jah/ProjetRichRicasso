# Rich Ricasso — Projet 03 (SPA)

## Architecture (conforme aux directives)
- **Frontend**: Vue 3 + **Vuetify** (SPA)
- **Backend**: **API REST PHP** (XAMPP)
- **Paiements**: Stripe Checkout (test) *(SDK via Composer)*
- **BD**: MySQL (phpMyAdmin)

## Démarrage (rapide)

### 1) Base de données
1. phpMyAdmin → **Importer** → `database.sql`
2. Vérifie que la BD **ricasso_db** existe et contient: `products`, `product_images`, `sizes`, `product_size_inventory`, etc.

### 2) Backend API (XAMPP)
1. Mets ce dossier dans `xampp/htdocs/` (ex: `htdocs/RichRicasso_SPA/`)
2. Modifie `config.php` (DB + Stripe keys).
3. Dans le dossier du projet, installe Stripe:
   ```bash
   composer install
   ```
4. Test API:
   - `GET http://localhost/RichRicasso_SPA/api/products`

### 3) Frontend (Vue/Vuetify)
1. Va dans `frontend/`
2. Copie `.env.example` → `.env` et ajuste:
   ```env
   VITE_API_BASE_URL=http://localhost/RichRicasso_SPA/api
   ```
3. Lance:
   ```bash
   npm install
   npm run dev
   ```
4. Ouvre: `http://localhost:5173`

### 4) Build SPA dans XAMPP (option)
```bash
npm run build
```
Copie `frontend/dist/*` vers `public/app/`.
Ensuite tu peux ouvrir: `http://localhost/RichRicasso_SPA/public/app/`

---

## Endpoints API
- `GET /api/products` (filters: `type`, `color`, `min_price`, `max_price`, `size_id`)
- `GET /api/products/:id`
- `GET /api/products/featured`
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me` (Bearer token)
- `POST /api/checkout/session`
- `GET /api/checkout/confirm?session_id=...`

## Notes sécurité / qualité
- Requêtes **préparées PDO**
- Validation min/max (pas de prix négatifs)
- Auth via token hashé dans `user_tokens`
- Stripe: prix calculés côté serveur
