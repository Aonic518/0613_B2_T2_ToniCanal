# Mini MVC — Gestor de tasques

Aplicació de la TASCA-02 de M613-B2 feta amb PHP natiu, POO, MVC, PDO i MySQL.

## Requisits
- PHP 8.0 o superior amb extensions `pdo_mysql` i `mbstring`.
- MySQL en funcionament (per exemple, des del XAMPP).
- Apache amb `mod_rewrite` per utilitzar `.htaccess`, o el servidor integrat de PHP.

## Instal·lació
1. Copia la carpeta `gestor_tasques` al directori del servidor local.
2. Obre phpMyAdmin i importa el fitxer `database.sql` (crea `mini_mvc` i insereix dades d'exemple).
3. Revisa les credencials de MySQL a `config/Database.php` (`host`, `dbname`, `username` i `password`).
4. Amb Apache, comprova que `mod_rewrite` està activat i que `.htaccess` està permès.
5. Obre l'aplicació al navegador. Si la carpeta és `gestor_tasques` dins de `htdocs`, habitualment serà `http://localhost/gestor_tasques/`.

### Alternativa amb el servidor integrat de PHP
Des de la carpeta del projecte executa:

```bash
php -S localhost:8000
```

I obre `http://localhost:8000/`. Amb aquest servidor integrat no cal `.htaccess`.

## Estructura
- `config/Database.php`: connexió PDO amb patró Singleton.
- `models/Tasca.php`: mètodes `getAll()`, `find()`, `create()`, `update()` i `delete()`.
- `controllers/`: controladors `HomeController` i `TaskController`.
- `views/`: plantilles, layouts, formularis, llistat i error 404.
- `helpers/`: classes `FlashMessages` i `Validator`.
- `Router.php`: rutes HTTP i paràmetres dinàmics; calcula automàticament el `basePath`.
- `index.php`: front controller i registre de rutes.
- `database.sql`: estructura i dades inicials.

## Rutes
| Mètode | Ruta | Acció |
|---|---|---|
| GET | `/` | Pàgina principal |
| GET | `/tasques` | Llistat |
| GET | `/tasques/create` | Formulari de creació |
| POST | `/tasques` | Crear |
| GET | `/tasques/{id}/edit` | Formulari d'edició |
| POST | `/tasques/{id}` | Actualitzar |
| POST | `/tasques/{id}/delete` | Eliminar |

## Proves recomanades
- Crear una tasca amb nom vàlid.
- Provar de crear o editar amb el nom buit.
- Editar una tasca existent.
- Eliminar una tasca i cancel·lar també una confirmació JavaScript.
- Visitar `/tasques/999/edit` i una ruta inventada per comprovar el 404.
- Provar un ID no positiu o no numèric.

Les consultes SQL utilitzen sentències preparades. Els errors tècnics es registren al log del servidor; els missatges per a l'usuari es mostren amb alertes flash.
