# Phase 1 — Sources PDF, mode d’emploi

Ce dossier est une **extraction documentaire**. Il ne contient aucune page, aucun texte de site, aucun arbitrage entre sources contradictoires.

L’agent qui produit les pages ensuite doit traiter ces fichiers comme la matière première, pas comme un brief déjà validé.

## Sources lues

| Fichier | Pages | Nature |
|---|---|---|
| `Orangerie.pdf` | 2 | Fiche commerciale de location, Orangerie |
| `Muse_e_du_Trot.pdf` | 2 | Fiche commerciale de location, Musée du Trot |
| `GROSBOIS_BROCHURE_SEMINAIRE_RECEPTION.pdf` | 20 | Brochure « Séminaires & réceptions » |
| `Brochure_groupe_domaine_de_grosbois_2026.pdf` | 4 | Brochure « Visites guidées », groupes |

Le nom du quatrième fichier contient « 2026 ». Cette année n’est pas imprimée dans les pages. Les trois autres documents ne sont pas datés. En cas d’écart, **on ne peut pas dire lequel est le plus récent**. La brochure groupes décrit une offre de visites, pas la location séminaire. Les deux grilles restent côte à côte.

Les originaux ne sont pas copiés dans ce dossier. Les reprendre avant de figer un chiffre sensible (jauge, surface, tarif).

## Fichiers de ce dossier

| Fichier | Rôle |
|---|---|
| `00_README.md` | Ce mode d’emploi |
| `01_vision_et_objectifs.md` | Promesse, positionnement, messages |
| `02_audience_et_usages.md` | Publics et usages **tels que les PDF les laissent voir** |
| `03_structure_des_pages.md` | Découpage de pages **suggéré** à partir du sommaire |
| `04_contenus_par_page.md` | Titres, textes, accroches, CTA, visuels décrits |
| `05_donnees_chiffrees.md` | Surfaces, jauges, tarifs, faits datés, accès |
| `06_contraintes_et_regles.md` | Ton, conditions commerciales, sécurité, crédits |
| `07_questions_ouvertes.md` | Contradictions et trous, par ordre de blocage |

Chaque fichier se lit seul. Les chiffres détaillés et les conflits sont tenus dans `05` et `07`. Les autres fichiers y renvoient plutôt que de trancher.

## Légende de statut

Utilisée dans tous les fichiers :

| Marque | Sens |
|---|---|
| **Source** | Phrase ou fait présent dans le PDF |
| **Lecture** | Lu sur un rendu (tableau en image, plan, pictogramme). Absent de la couche texte, ou illisible dedans |
| **Contradictoire** | Deux passages ne disent pas la même chose. Aucun n’est choisi |
| **Déduction** | Classement fait pour le dossier, pas une consigne du client |
| **Absent** | Cherché dans les trois PDF, non trouvé |

## Ce que l’agent suivant ne doit pas faire

- Inventer un persona, un témoignage, un horaire, un tarif ou une jauge pour « compléter ».
- Choisir entre deux chiffres contradictoires sans validation. Les deux restent visibles, avec leur source.
- Corriger le français des citations. Les fautes de la source sont signalées, pas réécrites dans les extraits.
- Publier les hippodromes (Vincennes, Enghien, Caen, Cabourg) comme des pages du Domaine de Grosbois. Ils sont dans la brochure, au titre de l’offre LeTROT Entreprises. Leur place sur ce site n’est pas dite.
- Traiter ce dossier comme la carte du site déjà en code. Le prototype Astro a ses propres routes et ses propres JSON. Ce dossier ne les audite pas et ne les met pas à jour.

## Ordre de lecture conseillé

1. `07_questions_ouvertes.md` — pour savoir ce qui bloque une publication.
2. `03_structure_des_pages.md` — pour le périmètre.
3. `05_donnees_chiffrees.md` — avant toute fiche espace ou tout tarif.
4. `04_contenus_par_page.md` et `06_contraintes_et_regles.md` — au moment de rédiger.
5. `01` et `02` — pour le ton et les publics, sans les prendre pour une stratégie validée.

La brochure visites guidées est intégrée dans ces mêmes fichiers. Elle ne constitue pas un neuvième document.
