# Structure des pages

**Déduction.** Les PDF ne donnent pas d’arborescence de site. Le tableau ci-dessous regroupe le sommaire de la brochure et les deux fiches en pages éditables. Ce n’est pas une carte validée.

Le sommaire imprimé (brochure p. 3) est le seul plan fourni par la source :

1. Notre histoire, vos valeurs — LeTROT (p. 4) — Les hippodromes LeTROT Entreprises (p. 5) — Le Domaine de Grosbois (p. 6)
2. Nos espaces, vos besoins — Événement sur mesure (p. 7) — Descriptif et tarif des espaces (p. 8-9)
3. Nos prestations, votre satisfaction — Journées d’étude (p. 10) — Instants gourmands (p. 13)
4. Nos activités, votre divertissement — Hippiques (p. 14-15) — Nature et patrimoine (p. 16-17)
5. Références clients (p. 18)
6. Plan du domaine (p. 19)
7. Coordonnées (p. 20)

Les fiches Orangerie et Musée doublonnent une partie des p. 8 et 10, plus un plan d’accès que la brochure ne détaille qu’en p. 20.

## Pages que les sources permettent de rédiger

| Page suggérée | Rôle | Matière | Suffisance |
|---|---|---|---|
| Séminaires et réceptions | Page d’entrée de l’offre entreprise | Couverture, p. 7, promesse sur-mesure, renvois | Texte d’entrée court. Les preuves sont dans les pages filles |
| Le domaine | Histoire du lieu : entraînement, château, musée | Brochure p. 6 | Suffisant pour une page récit. Un conflit 3000 / 3500 ans |
| Le centre d’entraînement | Coulisses, infrastructures, règles | p. 6 et visite p. 15 | Le récit est là. La visite guidée a son tarif. Peu de description salle par salle |
| Le château | Demeure, salons, usages de réception | p. 6 et p. 9, visite p. 17 | Salons listés. Fourchette de location sans critère. Pas de texte par salon |
| Le musée du trot | Musée et lieu de réunion | p. 6, p. 8, fiche Musée | Riche, mais jauges, surfaces et tarifs journée divergent selon la source |
| Espace affaires | Séminaire petit groupe | p. 8, p. 11, tableau p. 7 | Tarif de location simple. Surfaces en conflit. Terrasse absente du tableau |
| Orangerie | Réception et séminaire grand format | Fiche complète + p. 8 et p. 12 | La fiche est la plus complète. Surfaces, jardin et jauge théâtre divergent |
| Manège | Très grand volume | p. 9 | Court. 1700 m² contre « près de 2000 m² ». Tarif incomplet |
| Formules journées d’étude | Quatre formules | p. 10 et les deux fiches | Textes clairs. Grille de prix en conflit avec les fiches Musée |
| Instants gourmands | Café, déjeuner, dîner de château | p. 13 | Trois offres. Minimum de convives non chiffré |
| Activités hippiques | Quatre animations cheval | p. 14-15 | Fiches complètes (durée, prix, minimum quand il existe) |
| Activités nature et patrimoine | Quatre animations | p. 16-17 | Deux prix, deux « sur devis ». Durée de la balade nature incohérente dans la même fiche |
| Références | Preuve sociale | p. 18 | Logos seuls. Pas de citation. Droits logo non traités |
| Plan du domaine | Se repérer | p. 19 | Plan image. Légende de couleurs fiable. Micro-libellés des pistes non retranscrits |
| Accès et contact | Venir, écrire, appeler | Fiches p. 2, brochure p. 20 | Deux adresses, deux téléphones, deux sites. Itinéraires rédigés |
| Demande de devis | Conversion | p. 10 « Confiez-nous votre projet », p. 20 | Aucun champ de formulaire dans les PDF |
| Visites guidées groupes | Offre groupes : centre, château, pass | Brochure visites guidées, 4 pages | Textes, jauges, horaires et tarifs TTC. En conflit avec les forfaits HT des animations séminaire |

## Pages que les sources ne portent pas assez

| Sujet | Ce qu’il y a | Ce qui manque pour une page |
|---|---|---|
| Tournages et shootings | Le mot « shooting » (p. 7) et les filigranes Shooting / Tournage (p. 18) | Aucune condition, aucun tarif, aucune contrainte de tournage |
| Hippodromes LeTROT | p. 5 entière, et le bloc gauche de la p. 20 | Contenus d’un autre site (`entreprises.letrot.com`). Quatre lieux hors domaine |
| Visiteurs individuels, scolaires, billetterie | Rien dans ces trois PDF | Ne pas les rédiger à partir de ce dossier |
| Mariage, privatisation particulier | Rien | Ne pas l’inférer du dîner de château |
| Témoignages | Logos seulement | Ne pas rédiger de citations |

## Hors de ce dossier

Le prototype du dépôt a déjà des routes (accueil, agenda, fiches espaces, devis, scolaires, infos pratiques). Ce tableau ne dit pas lesquelles remplacer. Il dit seulement quelles pages les PDF sont capables d’alimenter.

Repères de navigation déjà présents dans `src/data/navigation.json`, pour éviter un doublon de nom, **pas comme source de contenu** :

- Fiches déjà prévues : Espace affaires, Musée du trot, Château, Orangerie, Piste couverte, Espaces verts.
- Entrées sans lien dans ce fichier de navigation : Prestations, Tournages et shootings, Visiteurs individuels, Groupes adultes, Entreprises et team-building, pages Découvrir (château, centre, musée).

**Ambigu.** La brochure dit « manège » et, dans la visite, « le manège ou la piste couverte ». Le prototype sépare « Piste couverte » et ne nomme pas le manège. Les PDF ne disent pas si ce sont deux lieux. Ne pas fusionner ni renommer sans validation.

## Recommandation d’ordre — agent, pas source

À traiter après les questions bloquantes de `07`, pas avant.

1. **Accès et contact**, puis **formules**, **activités** et **visites guidées groupes**. Les textes tiennent debout. La brochure groupes donne une offre chiffrée en TTC. Elle ne remplace pas les forfaits 550 € HT de la brochure séminaires : tant que les deux grilles coexistent, une page visite n’affiche pas un seul des deux prix.
2. **Fiches espaces** (affaires, musée, orangerie, château, manège) ensuite, parce que la brochure et les fiches ne donnent pas les mêmes surfaces ni les mêmes jauges. Une fiche publiée avec un seul des deux tableaux serait un choix, pas une lecture.
3. **Pages récit** (domaine, château, musée, centre) : le ton est là, un seul conflit fort (3000 contre 3500 ans).
4. **Références** quand les logos incertains et le droit d’usage sont vérifiés.
5. **Hub séminaires** en dernier parmi les pages de ce lot : il n’est qu’une porte d’entrée, il dépend des filles.
6. **Ne pas produire** à partir de ces PDF : hippodromes, shootings, scolaires, individuels, mariages.

La page devis existe déjà comme formulaire dans le prototype. Ces PDF ne donnent que l’intention (« Confiez-nous votre projet », « Devis en - de 24h ») et les coordonnées. Ils ne décrivent pas les champs.
