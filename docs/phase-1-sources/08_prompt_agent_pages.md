# Prompt — organisation et création des pages (lot 1)

Copier le bloc ci-dessous dans un nouvel agent.

---

Tu travailles dans le dépôt Astro du Domaine de Grosbois (`Astro + Tailwind`). Le serveur de dev est en général déjà lancé sur http://localhost:4321/.

Ta mission est d’organiser la navigation, puis de créer ou compléter uniquement le premier lot de pages. Tu ne produis pas les fiches espaces, les pages récit, les références, ni le hub séminaires dans ce passage.

## Sources, dans cet ordre

1. `docs/phase-1-sources/00_README.md`
2. `docs/phase-1-sources/07_questions_ouvertes.md`
3. `docs/phase-1-sources/03_structure_des_pages.md`
4. `docs/phase-1-sources/06_contraintes_et_regles.md`
5. `docs/phase-1-sources/04_contenus_par_page.md`
6. `docs/phase-1-sources/05_donnees_chiffrees.md`
7. `docs/phase-1-sources/01_vision_et_objectifs.md` et `02_audience_et_usages.md` pour le ton seulement

Les PDF ne sont pas à relire tant que le dossier suffit. S’il manque une phrase exacte, rouvre le PDF cité, sans compléter par toi-même.

Le contenu déjà présent dans `src/content/` et `src/i18n/` n’est pas une source. S’il contredit le dossier phase 1, tu gardes le dossier et tu ne « corriges » pas un chiffre contradictoire en choisissant l’une des deux valeurs.

## Règles de contenu

- Français, vouvoiement, registre des brochures. Tu cites, tu n’inventes pas un témoignage, un menu, un horaire, un tarif, une jauge ou un persona.
- Quand deux sources divergent, la page montre les deux valeurs avec leur document, ou elle omet le chiffre. Elle ne tranche pas.
- Cas à traiter ainsi, sans exception :
  - visites du centre et du château : forfait 550 € HT (brochure séminaires) et grille TTC de la brochure visites guidées (10 € + 175 € ou 190 €, pass 18 € + 175 € + 190 €) ;
  - formules Cocktail / Banquet : 125 € et 135 € HT en brochure, 139 € et 149 € HT sur la fiche Musée ;
  - téléphone : `01 49 77 15 22/24` (séminaires), `01 49 77 15 24` (visites groupes), `01 49 77 20 24` (hippodromes seulement, ne pas le présenter comme le standard du domaine) ;
  - e-mails : `events.grosbois@letrot.com` et `vanessa.lecuyer@letrot.com` ;
  - adresses : 46 avenue de Grosbois, 94440 Marolles-en-Brie, et Régie SECF, Cour des Communs, 94470 Boissy-Saint-Léger ;
  - balade nature : « environ une heure » dans le texte, « 1 h 30 à 2 h » en bas de carte.
- Les prix séminaire restent HT. Les prix visites groupes restent TTC. Tu ne convertis pas.
- Tu ne publies pas les phrases cassées (« ainsi autour d’une même passion », « sur sur la N19 », « toits d’ardoise ») sans les signaler. Tu réécris seulement ce qui est déjà clair, sans ajouter d’information.
- Tu ne crées pas de pages hippodromes, shootings, mariages, visiteurs individuels, scolaires ou billetterie à partir de ce dossier.
- Tu ne fusionnes pas le manège et la piste couverte. Tu n’y touches pas dans ce lot.
- Tu ne génères pas d’images. Cadre neutre existant si le fichier manque. Crédit photo seulement si tu affiches une photo concernée : Jean-Luc Lamaere, Marie-Odile Colatrella, Christian Richard, Vanessa Barbaud, Ariane Ploussard - LeTROT ; Compagnie ActOr. Sans attribuer une photo à un nom.

## Organisation à figer avant de coder

Lis `src/data/navigation.json`. Branche les entrées encore vides qui correspondent à ce lot, sans inventer d’autres rubriques.

Cible de routes, à respecter pour ne pas doubler l’existant :

| Page | Route | État actuel |
|---|---|---|
| Accès et contact | `/infos-pratiques/` | Gabarit vide. Jumelle `/en/infos-pratiques/` |
| Prestations : formules journées d’étude + instants gourmands | `/privatiser/prestations/` | Entrée « Prestations » sans href |
| Activités hippiques et nature | `/privatiser/activites/` | À créer. L’entrée « Entreprises & team-building » peut pointer ici |
| Visites guidées groupes | `/visiter/groupes/` | Entrée « Groupes adultes » sans href |

Le devis existe déjà : `/privatiser/demande-de-devis/` et `/visiter/reserver/`. Tu ne le réécris pas. Tu y envoies les CTA « Confiez-nous votre projet », « Contactez-nous », « Devis sur demande ».

Pages EN : suis le gabarit déjà utilisé par les routes `/en/`. Ne traduis pas librement les brochures. Si la page EN ne fait que reprendre les clés i18n, ajoute les clés manquantes en français côté `fr` et une traduction fidèle, courte, côté `en`, limitée au texte réellement affiché. Pas de nouvelle offre en anglais.

Navigation, fil d’Ariane, titre et description passent par les mécanismes déjà en place (`BaseLayout`, `Breadcrumb`, `src/i18n/fr.json` et `en.json`). Réutilise les composants de section existants (`Hero`, `SectionHeading`, `CtaBanner`, grilles) avant d’en créer.

## Pages à créer, dans cet ordre

### 1. Accès et contact — `/infos-pratiques/`

Contenu autorisé : itinéraires Paris et province, RER A jusqu’à Boissy-Saint-Léger, bus 12 arrêt Tournebride, bus 21 et 23 avec uniquement l’URL Transdev (pas d’itinéraire inventé), portillon N19 et gardien, 50 km/h, priorité aux chevaux, allées cavalières, bois et pistes interdits. Avertissement : un autre Marolles-en-Brie existe en Seine-et-Marne (77).

Bloc contact : les deux adresses, les deux e-mails, les téléphones avec le périmètre de chacun. Les trois promesses « devis en moins de 24 h », « 1 interlocuteur unique », « offres sur-mesure » restent attribuées à la colonne Hippodromes de la brochure. Tu peux les mentionner comme arguments LeTROT Entreprises, pas comme un engagement vérifié du standard Grosbois.

### 2. Prestations — `/privatiser/prestations/`

Deux parties.

Journées d’étude, de 15 à 200 personnes. Quatre formules : Express 105 € HT, Cocktail, Banquet, Prestige 155 € HT. Pour Cocktail et Banquet, affiche la grille brochure (125 € et 135 € HT) et la grille fiche Musée (139 € et 149 € HT), plus la note « + 20 € HT par personne » au musée, sans calculer un troisième prix. Inclus : rendez-vous 8 h 30, café viennoiseries, salle 8 h 30–17 h 30, visite du musée. Repas selon la formule. Minimum 20 personnes à l’Espace affaires, 80 à l’Orangerie. Heure supplémentaire 75 € seulement si tu précises qu’elle vient des fiches et que HT ou TTC n’y est pas écrit. Prestige : comités de direction, salle au musée, option dîner de gala « à tarif préférentiel » sans montant.

Instants gourmands : café dès 15 € HT, déjeuner dès 50 € HT, dîner de château dès 390 € HT, contenus écrits dans `04`. Le minimum de convives n’est pas chiffré : tu le dis, tu n’inventes pas le nombre.

CTA vers le devis.

### 3. Activités — `/privatiser/activites/`

Huit cartes maximum, textes de `04`.

Avec prix unique : café en bordure de piste (20 € HT, 15 pers. min., 30 à 45 min), baptême de roadcar (120 € HT, dès 15 pers., 45 min à 1 h), rencontre professionnel et visite du centre en forfait séminaire 550 € HT. Pour le centre et le château, la carte activité séminaire ne remplace pas la page groupes : un lien vers `/visiter/groupes/` signale l’autre grille.

Nature : visite château 550 € HT et 30 pers. max dans cette brochure-ci ; balade nature avec les deux durées visibles ; enquête et coaching en « devis sur demande », sans prix ni jauge inventés.

### 4. Visites guidées groupes — `/visiter/groupes/`

Trois offres : centre, château, pass. Conditions, horaires, car ou autocar, place et micro du guide, guide supplémentaire au-delà de 30 personnes, musée en visite libre pour le château. Tarifs TTC de `05`, y compris les écarts internes (TTC écrit ou non, « car » contre « autocar », durée du pass « 3 h » lue sur le rendu et absente de la couche texte, astérisque « par groupe de 30 personnes »).

Options : café 18 € TTC, pause sucrée 18 € TTC, « selon disponibilité des prestataires et lieux ». Contact de cette brochure : Vanessa Lecuyer, `vanessa.lecuyer@letrot.com`, `01 49 77 15 24`.

Le pass n’a pas de texte marketing dans la source. Tu n’en écris pas un. Tu listes les conditions et les prix.

## Hors de ce lot

Tu ne modifies pas les JSON d’espaces pour y faire entrer une jauge ou une surface tant que `07` n’est pas tranché. Tu ne crées pas les pages Découvrir (château, centre, musée comme récit), ni les références logos, ni la page d’entrée « Séminaires & réceptions ».

## Fin de tâche

- Branche les href du menu et le footer si une entrée existante doit mener à ces routes.
- Vérifie dans le navigateur chaque page créée : contenu, liens vers le devis, cohérence du menu, mobile et desktop. Un seul screenshot ne suffit pas.
- `npm run build` doit passer.
- Ne crée pas de commit.
- Dans ta réponse : routes livrées, chiffres volontairement doubles, et ce que tu n’as pas publié parce que la source ne le permettait pas.
---
