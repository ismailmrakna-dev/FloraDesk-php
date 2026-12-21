# Brief 2 Â· Guide pas Ã  pas

Dec 18, 2026 Â· @mohamed yassine bahajou

## Comment utiliser ce guide

Ce guide vous accompagne jour par jour sur le Brief 2 (FloraDesk Admin). Chaque jour a :

- un **objectif** : ce que vous devez avoir en fin de journÃ©e ;
- des **Ã©tapes** Ã  suivre dans lâ€™ordre, avec un temps indicatif ;
- une **liste de vÃ©rification** : cochez tout avant de partir.

Ne sautez pas dâ€™Ã©tape : chacune prÃ©pare la suivante.

**Avant le J1 :**

1. Votre base du Brief 1 passe sans erreur : `reset-db`, puis `run-sql schema.sql data.sql`.
2. PHP 8 est installÃ© : `php -v` affiche une version 8.
3. Lâ€™extension PDO MySQL est active : `php -m` affiche `pdo_mysql`.

## J1 Â· Structure, connexion et liste des plantes

**Objectif du jour :** le projet est organisÃ©, PHP se connecte Ã  la base, et la page dâ€™accueil affiche la liste des plantes (US1).

### Ã‰tape 1 Â· Lire le brief (30 min)

1. Lisez le brief en entier, sans rien noter.
2. Relisez chaque user story et remplissez ce tableau :

| US | Page(s) | Tables utilisÃ©es | Action : lire, ajouter, modifier, supprimer |
| --- | --- | --- | --- |
|  |  |  |  |

3. Notez vos questions et posez-les avant la fin de la journÃ©e.

### Ã‰tape 2 Â· La veille (environ 2h)

1. Ajoutez les 9 notions du brief Ã  votre fichier `veille.md`.
2. Pour chaque notion : une dÃ©finition avec vos mots, un exemple FloraDesk, un test en PHP si possible.
3. Expliquez-la Ã  voix haute en 30 secondes. Sinon, reprenez.

### Ã‰tape 3 Â· PrÃ©parer le dÃ©pÃ´t (20 min)

1. CrÃ©ez un dÃ©pÃ´t GitHub `floradesk-admin` et clonez-le.
2. Copiez `docker-compose.yml` Ã  la racine.
3. CrÃ©ez un dossier `database/` et copiez-y `schema.sql` et `data.sql` du Brief 1.
4. Lancez la base : `docker compose up -d`, puis `docker compose exec db run-sql database/schema.sql database/data.sql`.
5. Premier commit et push.

### Ã‰tape 4 Â· Organiser les fichiers (20 min)

CrÃ©ez cette structure (fichiers vides pour lâ€™instant) :

```
floradesk-admin/
â”œâ”€â”€ config.php            la connexion Ã  la base
â”œâ”€â”€ src/                  les fonctions d'accÃ¨s aux donnÃ©es (une par table)
â”œâ”€â”€ includes/             header.php et footer.php (le haut et le bas des pages)
â”œâ”€â”€ index.php             la liste des plantes
â”œâ”€â”€ database/
â””â”€â”€ docker-compose.yml
```

RÃ¨gle : le SQL est **uniquement** dans les fichiers de `src/`. Les pages appellent des fonctions.

### Ã‰tape 5 Â· La connexion PDO (45 min)

Dans `config.php` :

1. CrÃ©ez un objet `PDO` avec :
   - le DSN `mysql:host=127.0.0.1;port=3307;dbname=floradesk;charset=utf8mb4` ;
   - lâ€™utilisateur `root` et le mot de passe `root`.
2. Ajoutez lâ€™option qui transforme les erreurs SQL en exceptions : `PDO::ERRMODE_EXCEPTION`.
3. Ajoutez lâ€™option qui renvoie les lignes en tableaux associatifs : `PDO::FETCH_ASSOC`.
4. Mettez la connexion dans un `try` / `catch` : en cas dâ€™Ã©chec, affichez un message simple et arrÃªtez le script.
5. Testez : une page qui fait `require 'config.php'` et affiche Â« Connexion OK Â».

### Ã‰tape 6 Â· La premiÃ¨re fonction (45 min)

Dans `src/plantes.php` :

1. Ã‰crivez une fonction qui reÃ§oit la connexion `$pdo` en paramÃ¨tre.
2. Dans la fonction, Ã©crivez la requÃªte qui donne les plantes avec le nom de leur catÃ©gorie, triÃ©es par nom. Testez-la dâ€™abord dans phpMyAdmin.
3. ExÃ©cutez-la et renvoyez toutes les lignes (`fetchAll`).

### Ã‰tape 7 Â· La page de liste (1h)

Dans `index.php` :

1. `require` de `config.php`, de `src/plantes.php` et de `includes/header.php`.
2. Appelez la fonction et gardez le rÃ©sultat dans une variable.
3. Affichez un tableau HTML : une ligne par plante avec un `foreach`.
4. Chaque valeur affichÃ©e passe par `htmlspecialchars`.
5. Si `stock <= seuil`, ajoutez une classe CSS Ã  la ligne pour la mettre en Ã©vidence.
6. Lancez le serveur PHP Ã  la racine du projet : `php -S localhost:8000`, puis ouvrez http://localhost:8000.

### VÃ©rification avant de partir

- [ ] Le tableau des user stories est rempli.
- [ ] Jâ€™ai une ligne de veille pour chacune des 9 notions.
- [ ] `config.php` se connecte et les erreurs SQL sâ€™affichent en exceptions.
- [ ] La liste des plantes sâ€™affiche, avec la catÃ©gorie et le stock critique en Ã©vidence.
- [ ] Aucun SQL dans `index.php`.
- [ ] Commit et push : Â« J1 : structure + liste des plantes Â».

## J2 Â· Ajouter et modifier une plante

**Objectif du jour :** on peut ajouter et modifier une plante, avec une validation cÃ´tÃ© serveur et des messages clairs (US3, US4).

### Ã‰tape 1 Â· Les fonctions dâ€™accÃ¨s (45 min)

1. Dans `src/categories.php` : une fonction qui renvoie toutes les catÃ©gories, triÃ©es par nom.
2. Dans `src/plantes.php`, ajoutez :
   - une fonction qui renvoie **une** plante Ã  partir de son `id` (`fetch`, pas `fetchAll`) ;
   - une fonction qui ajoute une plante ;
   - une fonction qui modifie une plante.
3. Dans chaque fonction qui reÃ§oit une donnÃ©e : `prepare`, puis `execute` avec un tableau de paramÃ¨tres. Jamais de variable collÃ©e dans le texte SQL.

### Ã‰tape 2 Â· Le formulaire dâ€™ajout (45 min)

1. CrÃ©ez la page dâ€™ajout avec un formulaire en `method="post"`.
2. Un champ par colonne : nom, prix, stock, seuil.
3. Pour la catÃ©gorie : une liste dÃ©roulante remplie avec un `foreach` sur les catÃ©gories de la base. La valeur de chaque option est lâ€™`id`, le texte est le nom.
4. Ajoutez un lien vers cette page depuis la liste.

### Ã‰tape 3 Â· La validation (1h)

En haut de la page, avant le HTML :

1. Si la requÃªte est en `POST`, rÃ©cupÃ©rez chaque champ avec `trim`.
2. CrÃ©ez un tableau `$erreurs` vide.
3. Pour chaque rÃ¨gle, ajoutez un message dans `$erreurs` si elle nâ€™est pas respectÃ©e :
   - le nom est vide ;
   - le prix nâ€™est pas un nombre, ou nâ€™est pas supÃ©rieur Ã  0 ;
   - le stock ou le seuil nâ€™est pas un entier, ou est nÃ©gatif ;
   - la catÃ©gorie choisie nâ€™existe pas.
4. Mettez cette validation dans une fonction : elle servira aussi pour la modification.

### Ã‰tape 4 Â· AprÃ¨s la validation (45 min)

**Sâ€™il nâ€™y a pas dâ€™erreur :**

1. appelez la fonction dâ€™ajout ;
2. mettez un message de confirmation dans `$_SESSION` (pensez Ã  `session_start()` en haut de chaque page) ;
3. redirigez vers la liste avec `header('Location: ...')`, puis `exit`.

**Sâ€™il y a des erreurs :**

1. affichez la liste des messages au-dessus du formulaire ;
2. remettez les valeurs saisies dans chaque champ (`value`), toujours avec `htmlspecialchars` ;
3. gardez la catÃ©gorie choisie sÃ©lectionnÃ©e (`selected`).

**Sur la liste :** si un message existe dans `$_SESSION`, affichez-le, puis supprimez-le (il ne doit apparaÃ®tre quâ€™une fois).

### Ã‰tape 5 Â· La modification (1h)

1. Ajoutez un lien Â« Modifier Â» sur chaque ligne de la liste, avec lâ€™`id` dans lâ€™URL.
2. Dans la page de modification, rÃ©cupÃ©rez lâ€™`id` et vÃ©rifiez que câ€™est un entier.
3. Chargez la plante. Si elle nâ€™existe pas, affichez un message et arrÃªtez.
4. Affichez le mÃªme formulaire, prÃ©-rempli avec les valeurs de la plante.
5. Mettez lâ€™`id` dans un champ cachÃ© du formulaire.
6. En `POST` : la mÃªme validation, puis la fonction de modification, le message et la redirection.

### Ã‰tape 6 Â· Tester (20 min)

Essayez chaque cas et vÃ©rifiez le comportement :

1. formulaire vide â†’ tous les messages dâ€™erreur ;
2. prix nÃ©gatif, prix en lettres â†’ un message, les autres champs gardÃ©s ;
3. nom `<b>Test</b>` â†’ affichÃ© tel quel dans la liste, pas en gras ;
4. ajout correct â†’ retour Ã  la liste, message une seule fois, plante visible ;
5. modification avec un `id` qui nâ€™existe pas dans lâ€™URL â†’ message propre.

### VÃ©rification avant de partir

- [ ] Lâ€™ajout et la modification fonctionnent.
- [ ] La validation est cÃ´tÃ© serveur, dans une fonction rÃ©utilisÃ©e.
- [ ] En cas dâ€™erreur : messages + valeurs conservÃ©es.
- [ ] En cas de succÃ¨s : redirection + message affichÃ© une seule fois.
- [ ] Toutes les requÃªtes avec une donnÃ©e sont prÃ©parÃ©es.
- [ ] Commit et push : Â« J2 : ajout + modification Â».

## J3 Â· SÃ©curitÃ©, suppression, filtre et recherche

**Objectif du jour :** le CRUD des plantes est complet et sÃ»r, avec la suppression, le filtre et la recherche (US2, US5).

### Ã‰tape 1 Â· VÃ©rifier la sÃ©curitÃ© du code (30 min)

1. Cherchez dans tout le projet chaque `query(` et chaque `prepare(`.
2. Pour chacun, demandez-vous : la requÃªte contient-elle une donnÃ©e venant de lâ€™utilisateur (`$_GET`, `$_POST`) ? Si oui, elle doit Ãªtre prÃ©parÃ©e, avec des paramÃ¨tres.
3. Cherchez chaque `echo` et chaque `<?=`. Toute donnÃ©e affichÃ©e doit passer par `htmlspecialchars`.
4. Corrigez ce qui manque, puis commit.

### Ã‰tape 2 Â· La suppression (1h30)

1. Dans la liste, ajoutez sur chaque ligne un **petit formulaire** en `POST` (pas un lien) avec :
   - lâ€™`id` de la plante dans un champ cachÃ© ;
   - un bouton Â« Supprimer Â» ;
   - une confirmation avant lâ€™envoi (`onsubmit` avec `confirm(...)`).
2. CrÃ©ez la page qui traite la suppression :
   - si la requÃªte nâ€™est pas en `POST`, redirigez vers la liste ;
   - rÃ©cupÃ©rez lâ€™`id` et vÃ©rifiez que câ€™est un entier ;
   - appelez la fonction de suppression.
3. La fonction de suppression : si la plante a des fournisseurs, supprimez dâ€™abord ses lignes dans la table de liaison avec les fournisseurs, puis la plante. Faites les deux dans une transaction.
4. Si la plante a dÃ©jÃ  Ã©tÃ© commandÃ©e, la base refuse (clÃ© Ã©trangÃ¨re) : PDO lance une `PDOException`.
5. Attrapez-la avec `try` / `catch`, annulez la transaction avec `rollBack()` (les liens avec les fournisseurs reviennent), et mettez un message clair en session : Â« Impossible de supprimer cette plante : elle a dÃ©jÃ  Ã©tÃ© commandÃ©e. Â»
6. Dans tous les cas : message, puis redirection vers la liste.

### Ã‰tape 3 Â· Le filtre et la recherche (1h30)

1. Au-dessus de la liste, ajoutez un formulaire en `GET` avec :
   - une liste dÃ©roulante des catÃ©gories, avec une option Â« Toutes Â» ;
   - un champ texte pour le nom ;
   - un bouton Â« Filtrer Â».
2. Dans la fonction qui liste les plantes, ajoutez deux paramÃ¨tres facultatifs : la catÃ©gorie et le texte cherchÃ©.
3. Construisez la requÃªte petit Ã  petit :
   - partez de la requÃªte de base, sans filtre ;
   - prÃ©parez un tableau de conditions vide et un tableau de paramÃ¨tres vide ;
   - si une catÃ©gorie est choisie, ajoutez une condition et son paramÃ¨tre ;
   - si un texte est saisi, ajoutez une condition avec `LIKE`. Les `%` vont dans la **valeur du paramÃ¨tre**, pas dans le SQL ;
   - sâ€™il y a des conditions, ajoutez `WHERE` puis les conditions reliÃ©es par `AND` ;
   - ajoutez lâ€™`ORDER BY` Ã  la fin.
4. Gardez les valeurs choisies dans le formulaire aprÃ¨s le filtrage.

### Ã‰tape 4 Â· Tester les attaques (20 min)

1. Dans la recherche, tapez ` ' OR 1=1 --  ` â†’ aucune plante en plus, aucune erreur SQL.
2. Ajoutez une plante nommÃ©e `<script>alert(1)</script>` â†’ le texte sâ€™affiche, aucune fenÃªtre ne sâ€™ouvre.
3. Ouvrez la page de suppression directement dans le navigateur (en `GET`) â†’ rien nâ€™est supprimÃ©.
4. Supprimez une plante dÃ©jÃ  commandÃ©e â†’ message clair, la plante est toujours lÃ .

### VÃ©rification avant de partir

- [ ] Toutes les requÃªtes avec une donnÃ©e sont prÃ©parÃ©es.
- [ ] Toutes les donnÃ©es affichÃ©es passent par `htmlspecialchars`.
- [ ] La suppression se fait en `POST`, avec confirmation.
- [ ] Une plante commandÃ©e ne peut pas Ãªtre supprimÃ©e, avec un message clair.
- [ ] Le filtre et la recherche fonctionnent, seuls et ensemble.
- [ ] Les 4 tests dâ€™attaque passent.
- [ ] Commit et push : Â« J3 : CRUD complet Â».

## J4 Â· Commandes et tableau de bord

**Objectif du jour :** la liste des commandes, le dÃ©tail dâ€™une commande et le tableau de bord fonctionnent (US6, US7, US8).

Le matin : mise en situation SQL de 20 minutes. Avant votre passage, relisez vos requÃªtes du Brief 1 (jointures, `GROUP BY`, `HAVING`, `UPDATE`).

### Ã‰tape 1 Â· La liste des commandes (1h)

1. Ã‰crivez la requÃªte dans phpMyAdmin dâ€™abord :
   - les commandes avec le nom du client (jointure) ;
   - le total de chaque commande (somme de quantitÃ© Ã— prix unitaire des lignes) ;
   - les plus rÃ©centes en premier.
2. VÃ©rifiez un total Ã  la main sur une commande.
3. Mettez la requÃªte dans une fonction de `src/commandes.php`.
4. CrÃ©ez la page : un tableau avec le numÃ©ro, la date, le client, le statut, le total, et un lien Â« DÃ©tail Â».

### Ã‰tape 2 Â· Le dÃ©tail dâ€™une commande (1h)

1. RÃ©cupÃ©rez lâ€™`id` dans lâ€™URL et vÃ©rifiez que câ€™est un entier.
2. PremiÃ¨re fonction : la commande et les informations du client. Si elle nâ€™existe pas, message et arrÃªt.
3. DeuxiÃ¨me fonction : les lignes de la commande avec le nom de chaque plante, la quantitÃ©, le prix unitaire et le sous-total (calculÃ© en SQL).
4. Le total : calculÃ© en SQL lui aussi, pas avec une boucle PHP.
5. Affichez le tout, avec un lien de retour vers la liste.

### Ã‰tape 3 Â· Le tableau de bord (1h30)

1. Listez les chiffres Ã  afficher et, pour chacun, la requÃªte qui le calcule. Testez chaque requÃªte dans phpMyAdmin.
2. Pour le chiffre dâ€™affaires : seulement les commandes livrÃ©es.
3. Si une somme peut Ãªtre vide (aucune commande livrÃ©e), utilisez `COALESCE(..., 0)` pour afficher 0 au lieu de rien.
4. Mettez les requÃªtes dans `src/dashboard.php` : une fonction par chiffre, ou une fonction qui renvoie tout.
5. CrÃ©ez la page : une carte par chiffre, puis la liste des plantes en stock critique.
6. Formatez les montants pour lâ€™affichage avec `number_format`.

### Ã‰tape 4 Â· La navigation (20 min)

1. Dans `includes/header.php`, ajoutez un menu : Tableau de bord Â· Plantes Â· Commandes.
2. VÃ©rifiez que chaque page inclut le header et le footer.

### Bonus Â· Prendre une commande (US9)

1. Un formulaire : un client, puis des plantes avec leur quantitÃ©.
2. Validez : client existant, au moins une plante, quantitÃ©s â‰¥ 1.
3. `beginTransaction()`.
4. InsÃ©rez la commande et rÃ©cupÃ©rez son `id` avec `lastInsertId()`.
5. Pour chaque plante : vÃ©rifiez le stock, insÃ©rez la ligne avec le prix du jour, baissez le stock.
6. Si un stock est insuffisant : `rollBack()` et un message. Sinon : `commit()`.

### VÃ©rification avant de partir

- [ ] La liste des commandes affiche le bon client et le bon total.
- [ ] Le dÃ©tail affiche les lignes, les sous-totaux et le total, calculÃ©s en SQL.
- [ ] Les chiffres du tableau de bord sont justes (vÃ©rifiÃ©s Ã  la main sur une partie).
- [ ] Le menu permet dâ€™aller sur chaque page.
- [ ] Commit et push : Â« J4 : commandes + tableau de bord Â».

## J5 Â· Finitions, README, prÃ©sentation et rendu

**Objectif du jour :** le projet est sur GitHub avant 12h, il sâ€™installe avec le README, et vous Ãªtes prÃªt pour la prÃ©sentation et le quiz.

La matinÃ©e est courte : suivez les temps indiquÃ©s.

### Ã‰tape 1 Â· Le test complet (30 min)

1. Clonez votre dÃ©pÃ´t dans un **nouveau** dossier, comme le fera le correcteur.
2. Suivez votre README, rien dâ€™autre : dÃ©marrer la base, charger les scripts, lancer PHP.
3. Testez chaque user story, une par une, et cochez celles qui marchent.
4. Notez ce qui manque ou ce qui casse, et corrigez en prioritÃ© ce qui bloque lâ€™installation.

### Ã‰tape 2 Â· Le README (30 min)

ComplÃ©tez `README.md` avec ces sections :

```markdown
# FloraDesk Admin

## Le projet
En 2 ou 3 phrases : le besoin de la pÃ©piniÃ¨re.

## Installation
1. docker compose up -d
2. Charger la base (database/schema.sql puis database/data.sql)
3. php -S localhost:8000
4. Ouvrir http://localhost:8000

## FonctionnalitÃ©s
La liste des user stories, avec âœ… si faite, âŒ sinon.

## SÃ©curitÃ©
Ce que vous avez mis en place : requÃªtes prÃ©parÃ©es, htmlspecialchars, validation, POST.

## Captures d'Ã©cran
La liste, un formulaire avec erreurs, le tableau de bord.
```

### Ã‰tape 3 Â· Le rendu (avant 12h)

1. Commit et push.
2. Ouvrez votre dÃ©pÃ´t sur GitHub et vÃ©rifiez que tous les fichiers sont lÃ , y compris `database/`.
3. DÃ©posez le lien sur Simplonline **avant 12h**.

### Ã‰tape 4 Â· PrÃ©parer la prÃ©sentation (30 min)

10 minutes au total :

1. **3 diapositives (2 min)** : lâ€™introduction (le besoin), la planification (ce que vous avez fait chaque jour), les outils et technologies.
2. **La dÃ©mo (4 min)** : un scÃ©nario dans lâ€™ordre :
   - le tableau de bord ;
   - ajouter une plante avec une erreur, puis la corriger ;
   - modifier une plante ;
   - essayer de supprimer une plante commandÃ©e ;
   - filtrer, rechercher ;
   - ouvrir le dÃ©tail dâ€™une commande.
3. **La revue de code (4 min)** : prÃ©parez 3 morceaux de code Ã  montrer et Ã  expliquer :
   - la connexion PDO ;
   - une fonction avec une requÃªte prÃ©parÃ©e ;
   - la validation dâ€™un formulaire.

RÃ©pÃ©tez une fois Ã  voix haute, avec un chronomÃ¨tre.

### Ã‰tape 5 Â· Le quiz

1. Relisez votre `veille.md` du J1.
2. Pour chaque notion, dites Ã  voix haute une dÃ©finition et un exemple FloraDesk.
3. Revoyez en prioritÃ© les notions que vous nâ€™arrivez pas Ã  expliquer.

### VÃ©rification finale

- [ ] Le projet sâ€™installe depuis un dossier vide en suivant le README.
- [ ] Les user stories US1 Ã  US8 fonctionnent.
- [ ] Le README est complet, avec des captures.
- [ ] Le lien est sur Simplonline avant 12h.
- [ ] La prÃ©sentation tient en 10 minutes.

## Si vous bloquez

**La rÃ¨gle des 20 minutes :** cherchez seul pendant 20 minutes. Si vous Ãªtes toujours bloquÃ©, demandez de lâ€™aide. Nâ€™attendez pas la fin de la journÃ©e.

Avant de demander :

1. affichez les erreurs PHP : en haut de la page, `ini_set('display_errors', 1);` et `error_reporting(E_ALL);` ;
2. lisez le message en entier : il donne le fichier et la ligne ;
3. regardez ce que contient une variable avec `var_dump($variable);` ;
4. pour une erreur SQL, copiez la requÃªte et testez-la dans phpMyAdmin ;
5. page blanche aprÃ¨s une redirection ? VÃ©rifiez quâ€™aucun `echo` ou espace nâ€™est envoyÃ© avant `header()`.

| Message | Cause probable |
| --- | --- |
| `could not find driver` | Lâ€™extension `pdo_mysql` nâ€™est pas active |
| `Connection refused` | La base ne tourne pas, ou le port nâ€™est pas `3307` |
| `Access denied for user` | Mauvais utilisateur ou mot de passe dans `config.php` |
| `Unknown column` / `Table doesn't exist` | Un nom mal Ã©crit dans la requÃªte |
| `SQLSTATE[HY093] Invalid parameter number` | Le nombre de paramÃ¨tres ne correspond pas aux `?` ou aux `:nom` |
| `Cannot modify header information` | Du texte est envoyÃ© avant `header()` |
| `Undefined array key` | Le champ nâ€™existe pas dans `$_POST` ou `$_GET` : vÃ©rifiez le `name` du champ |

Pour demander sur Discord, envoyez ces 4 choses :

- **ce que je veux faire** ;
- **ce que jâ€™ai Ã©crit** : le morceau de code ;
- **ce qui se passe** : le message dâ€™erreur complet, ou une capture ;
- **ce que jâ€™ai dÃ©jÃ  essayÃ©.**
