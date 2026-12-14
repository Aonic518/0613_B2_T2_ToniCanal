# Mini MVC — Gestor de tasques

Aplicació web de gestió de tasques desenvolupada en **PHP natiu amb Programació Orientada a Objectes (POO)**, seguint el patró arquitectònic **Model-Vista-Controlador (MVC)**.

Aquest projecte correspon a la TASCA-02 de la unitat M613-B2 (POO) i implementa les operacions CRUD (Create, Read, Update i Delete) sobre una base de dades MySQL.

---

## 1. Informació del projecte

| Característica | Descripció |
|---|---|
| Projecte | Mini MVC – Gestor de tasques |
| Assignatura | M613 – Desenvolupament d'aplicacions web |
| Unitat | B2 – Programació Orientada a Objectes |
| Tasca | TASCA-02 |
| Llenguatge | PHP natiu |
| Arquitectura | Model-Vista-Controlador (MVC) |
| Base de dades | MySQL |
| Connexió | PDO |
| Patró de disseny | Singleton |
| Interfície | Bootstrap 5 |
| Icones | Bootstrap Icons |

**Repositori GitHub:**  
https://github.com/Aonic518/0613_B2_T2_ToniCanal.git

---

## 2. Objectiu de l'aplicació

L'objectiu és desenvolupar una aplicació web completa que permeta gestionar tasques mitjançant una interfície senzilla i intuïtiva.

L'aplicació permet:

- Consultar totes les tasques registrades.
- Visualitzar el nombre total de tasques.
- Crear tasques noves.
- Modificar tasques existents.
- Eliminar tasques amb confirmació.
- Validar les dades introduïdes als formularis.
- Gestionar errors i mostrar notificacions a l'usuari.

El desenvolupament segueix una arquitectura MVC per separar les responsabilitats de les dades, la presentació i la lògica de control.

---

## 3. Tecnologies utilitzades

- **PHP 8.0 o superior:** desenvolupament de la lògica de l'aplicació i programació orientada a objectes.
- **MySQL:** emmagatzematge de les tasques.
- **PDO:** connexió amb la base de dades i execució de consultes preparades.
- **Apache:** servidor web.
- **HTML5:** estructura de les pàgines.
- **CSS3:** personalització de la interfície.
- **Bootstrap 5.3.3:** disseny responsive i components visuals.
- **Bootstrap Icons 1.11.3:** icones de la interfície.
- **JavaScript:** confirmació de les eliminacions.
- **Git i GitHub:** control de versions i allotjament del codi font.

### Requisits del sistema

Per executar correctament el projecte necessites:

- PHP 8.0 o superior.
- Extensions PHP `pdo_mysql` i `mbstring`.
- MySQL 8.0 o compatible.
- Apache 2.4 o compatible.
- Mòdul Apache `mod_rewrite` activat.
- Permís `AllowOverride All` per al directori del projecte.
- Connexió a Internet per carregar Bootstrap, Bootstrap Icons i Google Fonts des dels seus CDN.

---

## 4. Estructura de carpetes

L'aplicació segueix l'estructura MVC especificada a l'enunciat:

```text
Tasca2/
│
├── config/
│   └── Database.php
│
├── controllers/
│   ├── HomeController.php
│   └── TaskController.php
│
├── models/
│   └── Tasca.php
│
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   │
│   ├── home/
│   │   ├── index.php
│   │   └── 404.php
│   │
│   └── tasques/
│       ├── index.php
│       ├── create.php
│       └── edit.php
│
├── helpers/
│   ├── FlashMessages.php
│   └── Validator.php
│
├── assets/
│   └── css/
│       └── style.css
│
├── .htaccess
├── Router.php
├── index.php
├── database.sql
└── README.md
```

### Descripció dels directoris i fitxers

**config/**

Conté la configuració i la connexió amb la base de dades.

- `Database.php`: gestiona la connexió PDO amb MySQL mitjançant el patró Singleton.

**controllers/**

Conté els controladors que gestionen les peticions i coordinen els models i les vistes.

- `HomeController.php`: gestiona la pàgina principal.
- `TaskController.php`: gestiona les operacions CRUD, la validació i les respostes de l'aplicació.

**models/**

Conté la lògica d'accés a les dades.

- `Tasca.php`: implementa les operacions necessàries per consultar, crear, modificar i eliminar tasques.

**views/**

Conté les plantilles de presentació.

- `layouts/`: capçalera i peu de pàgina compartits.
- `home/`: pàgina principal i pàgina d'error 404.
- `tasques/`: llistat, formulari de creació i formulari d'edició.

**helpers/**

Conté classes auxiliars per centralitzar funcionalitats.

- `FlashMessages.php`: gestiona les notificacions temporals.
- `Validator.php`: centralitza les validacions dels formularis i dels identificadors.

**assets/**

Conté els recursos estàtics de l'aplicació.

- `css/style.css`: estils personalitzats de la interfície.

**Fitxers principals**

- `Router.php`: gestiona les rutes HTTP i els paràmetres dinàmics.
- `index.php`: punt d'entrada de l'aplicació i registre de les rutes.
- `.htaccess`: redirigeix les peticions cap al controlador frontal.
- `database.sql`: crea la base de dades, la taula i les dades inicials.

---

## 5. Arquitectura MVC

L'aplicació implementa el patró Model-Vista-Controlador.

### Model

La classe `Tasca` gestiona les dades i les operacions sobre la taula `tasques`.

Implementa els mètodes obligatoris:

| Mètode | Funcionalitat |
|---|---|
| `getAll()` | Recupera totes les tasques. |
| `find(int $id)` | Busca una tasca pel seu identificador. |
| `create(string $nom)` | Insereix una tasca nova. |
| `update(int $id, string $nom)` | Actualitza una tasca existent. |
| `delete(int $id)` | Elimina una tasca. |

Les consultes SQL utilitzen sentències preparades amb PDO per evitar la injecció SQL.

### Vista

Les vistes són plantilles PHP encarregades de mostrar la informació.

Inclouen:

- Capçalera i navegació.
- Peu de pàgina.
- Pàgina principal.
- Llistat de tasques.
- Formulari de creació.
- Formulari d'edició.
- Pàgina d'error 404.

### Controlador

L'aplicació disposa de dues classes controladores:

**HomeController**

Gestiona la pàgina principal.

**TaskController**

Gestiona les operacions relacionades amb les tasques:

- Mostrar el llistat.
- Mostrar el formulari de creació.
- Processar la creació.
- Mostrar el formulari d'edició.
- Processar les actualitzacions.
- Processar les eliminacions.
- Validar els identificadors.
- Gestionar els errors 404.

---

## 6. Sistema de routing

L'aplicació incorpora un Router personalitzat que centralitza la gestió de les peticions HTTP.

Les rutes fixes es registren abans que les rutes dinàmiques per evitar conflictes.

### BasePath automàtic

El Router calcula automàticament el directori base de l'aplicació mitjançant `$_SERVER['SCRIPT_NAME']`.

Això permet instal·lar el projecte en diferents carpetes de localhost sense haver de modificar manualment les rutes.

També proporciona suport per generar URLs internes mitjançant el mètode estàtic `Router::url()`.

### Fitxer .htaccess

El fitxer `.htaccess` conté les regles de reescriptura necessàries:

```apache
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

RewriteRule ^ index.php [QSA,L]
```

Les peticions que no corresponen a fitxers o directoris reals es redirigeixen al controlador frontal `index.php`.

---

## 7. Rutes de l'aplicació

Les rutes implementades són les següents:

| Mètode HTTP | Ruta | Acció |
|---|---|---|
| GET | `/` | Mostra la pàgina principal. |
| GET | `/tasques` | Mostra el llistat de tasques. |
| GET | `/tasques/create` | Mostra el formulari de creació. |
| POST | `/tasques` | Processa la creació d'una tasca. |
| GET | `/tasques/{id}/edit` | Mostra el formulari d'edició. |
| POST | `/tasques/{id}` | Processa l'actualització d'una tasca. |
| POST | `/tasques/{id}/delete` | Elimina una tasca. |

Les rutes dinàmiques utilitzen l'identificador de la tasca com a paràmetre.

Si una ruta no existeix, el Router mostra la pàgina d'error 404.

---

## 8. Base de dades

L'aplicació utilitza MySQL amb una base de dades anomenada:

`mini_mvc`

El fitxer `database.sql` conté l'script necessari per crear la base de dades i inicialitzar-la amb dades d'exemple.

### Estructura de la taula

La taula s'anomena `tasques` i conté els camps següents:

| Camp | Tipus | Restriccions |
|---|---|---|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY |
| `nom` | VARCHAR(255) | NOT NULL |

La taula utilitza el motor InnoDB i el conjunt de caràcters UTF-8 (`utf8mb4`).

### Dades inicials

L'script SQL insereix cinc tasques d'exemple:

1. Comprar pa.
2. Estudiar PHP.
3. Fer exercici.
4. Fer una presentació.
5. Preparar la defensa del projecte.

### Connexió PDO i Singleton

La classe `Database` implementa el patró Singleton.

Les seues característiques són:

- Constructor privat.
- Instància estàtica privada.
- Mètode estàtic `getInstance()`.
- Connexió a MySQL mitjançant PDO.
- Gestió d'errors amb excepcions.
- Mode de preparació de consultes natives.

Aquest patró garanteix que l'aplicació utilitze una única instància de connexió a la base de dades durant l'execució.

### Gestió d'errors

Les operacions de base de dades utilitzen blocs `try/catch` per gestionar les possibles excepcions PDO.

Els errors tècnics es registren mitjançant `error_log()`.

---

## 9. Validació de dades

La classe `Validator` centralitza la validació de les dades introduïdes per l'usuari.

### Validació del nom

El camp `nom` ha de complir aquestes condicions:

- És obligatori.
- S'aplica `trim()` per eliminar els espais inicials i finals.
- No pot superar els 255 caràcters.
- No es permeten noms buits.

### Validació de l'identificador

El camp `id` ha de complir:

- Ser un enter positiu.
- No contindre caràcters no numèrics.
- Correspondrе a una tasca existent a la base de dades.

Si l'identificador no és vàlid o la tasca no existeix, es mostra la pàgina 404.

### Errors de validació

Quan les dades introduïdes no compleixen les regles:

- Es mostra un missatge d'error.
- Es retorna a l'usuari al formulari corresponent.
- Es conserva el valor introduït mitjançant la sessió.

---

## 10. Sistema de missatges Flash

La classe `FlashMessages` gestiona les notificacions temporals mitjançant les sessions PHP.

Admet quatre tipus de missatges:

| Tipus | Utilització |
|---|---|
| `success` | Operació realitzada correctament. |
| `error` | Error durant una operació. |
| `warning` | Avís a l'usuari. |
| `info` | Informació general. |

Els missatges es mostren mitjançant les alertes de Bootstrap i s'eliminen de la sessió després de mostrar-se una vegada.

S'utilitzen per informar l'usuari sobre el resultat de les operacions CRUD i els errors de validació.

---

## 11. Interfície d'usuari i disseny

La interfície està desenvolupada amb Bootstrap 5 i CSS personalitzat.

Inclou:

- Disseny responsive.
- Paleta de colors coherent.
- Navegació principal.
- Breadcrumbs a les pàgines interiors de gestió de tasques.
- Icones de Bootstrap Icons.
- Formularis de creació i edició.
- Taula de tasques.
- Alertes de confirmació.
- Estats buits quan no hi ha tasques.
- Peu de pàgina situat a la part inferior de la pantalla.

### Confirmació d'eliminació

Abans d'eliminar una tasca, JavaScript mostra una finestra de confirmació.

Si l'usuari cancel·la l'operació, el formulari no s'envia i la tasca es conserva.

---

## 12. Instal·lació i execució a Ubuntu

A continuació es descriu el procediment per executar l'aplicació en un entorn Ubuntu amb Apache i MySQL.

### 12.1. Actualitzar el sistema

```bash
sudo apt update
sudo apt upgrade -y
```

### 12.2. Instal·lar Apache, MySQL i PHP

```bash
sudo apt install apache2 mysql-server -y
```

Instal·lar PHP i les extensions necessàries:

```bash
sudo apt install php libapache2-mod-php php-mysql php-mbstring php-cli unzip -y
```

### 12.3. Activar mod_rewrite

```bash
sudo a2enmod rewrite
```

### 12.4. Iniciar els serveis

```bash
sudo systemctl enable apache2
sudo systemctl enable mysql

sudo systemctl start apache2
sudo systemctl start mysql
```

### 12.5. Copiar el projecte

Descomprimir `Tasca2.zip` i copiar la carpeta del projecte al directori públic d'Apache:

```bash
sudo cp -r Tasca2 /var/www/html/
```

La ruta final serà:

```text
/var/www/html/Tasca2/
```

### 12.6. Configurar Apache

Crear el fitxer de configuració:

```bash
sudo nano /etc/apache2/conf-available/tasca2.conf
```

Afegir:

```apache
<Directory /var/www/html/Tasca2>
    Options FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

Activar la configuració:

```bash
sudo a2enconf tasca2
```

Comprovar la configuració:

```bash
sudo apache2ctl configtest
```

El resultat esperat és:

```text
Syntax OK
```

Reiniciar Apache:

```bash
sudo systemctl restart apache2
```

### 12.7. Crear la base de dades

Executar l'script SQL inclòs al projecte:

```bash
sudo mysql < /var/www/html/Tasca2/database.sql
```

**Important:** aquest script elimina i recrea la base de dades `mini_mvc` si ja existeix. No s'ha d'executar si es volen conservar les dades anteriors.

### 12.8. Configurar les credencials de MySQL

Obrir una consola de MySQL:

```bash
sudo mysql
```

Crear un usuari específic per a l'aplicació:

```sql
CREATE USER 'tasca_user'@'localhost'
IDENTIFIED BY 'CanviaAquestaContrasenya!';
```

Concedir permisos:

```sql
GRANT ALL PRIVILEGES ON mini_mvc.*
TO 'tasca_user'@'localhost';

FLUSH PRIVILEGES;

EXIT;
```

Obrir el fitxer:

```bash
sudo nano /var/www/html/Tasca2/config/Database.php
```

Configurar les credencials:

```php
private string $host = 'localhost';
private string $dbname = 'mini_mvc';
private string $username = 'tasca_user';
private string $password = 'CanviaAquestaContrasenya!';
```

Cal utilitzar la mateixa contrasenya que s'ha definit en crear l'usuari MySQL.

### 12.9. Executar l'aplicació

Obrir el navegador i accedir a:

```text
http://localhost/Tasca2/
```

L'aplicació ja hauria d'estar disponible.

---

## 13. Proves de funcionament

Per comprovar el funcionament de l'aplicació es recomana executar les proves següents:

| Prova | Procediment | Resultat esperat |
|---|---|---|
| READ | Accedir al llistat de tasques. | Es mostren les tasques registrades i el total. |
| CREATE | Crear una tasca amb un nom vàlid. | La tasca apareix al llistat. |
| UPDATE | Modificar el nom d'una tasca existent. | El nom queda actualitzat. |
| DELETE | Eliminar una tasca i confirmar l'acció. | La tasca desapareix del llistat. |
| Cancel·lació | Cancel·lar la confirmació d'eliminació. | La tasca es conserva. |
| Validació | Enviar el formulari sense nom. | Es mostra un missatge d'error. |
| Validació | Introduir un nom superior a 255 caràcters. | Es rebutja el valor. |
| ID incorrecte | Accedir a una ruta amb un identificador no positiu o no numèric. | Es mostra la pàgina 404. |
| Tasca inexistent | Accedir a `/tasques/999/edit`. | Es mostra la pàgina 404. |
| Ruta inexistent | Accedir a una ruta que no existeix. | Es mostra la pàgina 404. |

També es pot comprovar directament el contingut de MySQL:

```sql
USE mini_mvc;

SELECT * FROM tasques;
```

---

## 14. Entregables

Els elements previstos per a l'entrega de la TASCA-02 són:

| Entregable | Fitxer o recurs |
|---|---|
| Repositori Git | GitHub del projecte |
| Codi font complet | Directori `Tasca2/` |
| Estructura MVC | `models/`, `views/` i `controllers/` |
| Connexió Singleton | `config/Database.php` |
| Validació | `helpers/Validator.php` |
| Missatges Flash | `helpers/FlashMessages.php` |
| Script de base de dades | `database.sql` |
| Configuració de routing | `.htaccess` |
| Documentació | `README.md` |
| Vídeo demostratiu | Vídeo de màxim 2 minuts, a lliurar separadament |

### Vídeo demostratiu

https://youtu.be/jieBJvjOT-c

---