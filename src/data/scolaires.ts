/**
 * Offre scolaire 2026-2027.
 * Sources : brochure « Activités scolaires », e-mails types par niveau,
 * proposition de prestations du 12 novembre 2026.
 *
 * Bascule WordPress : ce module alimente le gabarit « Scolaires »
 * (`page-templates/scolaires.php`) et, plus tard, un type de contenu
 * « visite » dont chaque entrée devient une page enfant de Visiter.
 * Les textes restent bilingues ici, comme les fiches d’espaces.
 */
import type { ImageEntry, ImageKey } from '@/data/images';
import { bucketImages } from '@/data/bucket-images';
import type { Lang } from '@/lib/i18n';

export type CycleId = 'maternelle' | 'elementaire' | 'college' | 'lycee';
export type FormNiveau = 'maternelle' | 'primaire' | 'college' | 'lycee';

export interface LangText {
  fr: string;
  en: string;
}

export interface Atelier {
  titre: LangText;
  texte: LangText;
  duree: LangText;
  lieu: LangText;
  /** Tarif TTC par enfant, en plus de la visite. */
  tarif: number;
  public?: LangText;
}

export interface Activite {
  id: string;
  titre: LangText;
  sousTitre: LangText;
  resume: LangText;
  paragraphes: LangText[];
  cycles: CycleId[];
  niveaux: LangText;
  duree: LangText;
  lieu: LangText;
  type: LangText;
  themes: LangText[];
  /** Tarif TTC de la visite, par enfant. */
  tarif: number;
  image: ImageKey | ImageEntry;
  note?: LangText;
  alias?: LangText;
  ateliers: Atelier[];
  /** Préremplit le formulaire de réservation. */
  reservation?: { niveau: FormNiveau; visite?: string };
}

export interface EtapeJournee {
  titre: LangText;
  duree: LangText;
  texte: LangText;
}

export interface LieuDomaine {
  id: string;
  titre: LangText;
  texte: LangText;
  image: ImageKey;
}

export interface ActiviteLibre {
  titre: LangText;
  texte: LangText;
  tarif: number;
  image: ImageKey;
}

export const offreScolaire = {
  tarifVisite: 13.5,
  tarifLibre: 2,
  /** E-mails types : 1 accompagnateur offert pour 8 enfants. La proposition de prestation indique 1 pour 6. */
  accompagnateursPour: 8,
  effectif: { fr: '20 à 30 élèves', en: '20 to 30 pupils' } satisfies LangText,
};

export function formatTarif(value: number, lang: Lang): string {
  return new Intl.NumberFormat(lang === 'fr' ? 'fr-FR' : 'en-GB', {
    style: 'currency',
    currency: 'EUR',
  }).format(value);
}

export function reservationPath(activite?: Activite): string {
  const params = new URLSearchParams({ type: 'visite-scolaire' });
  if (activite) {
    params.set('visite', activite.id);
    if (activite.reservation?.niveau) params.set('niveau', activite.reservation.niveau);
  }
  return `/visiter/reserver/?${params.toString()}`;
}

export interface OptionFormulaire {
  id: string;
  label: string;
}

export interface VisiteFormulaire extends OptionFormulaire {
  ateliers: OptionFormulaire[];
}

/** Liste unique des visites scolaires pour le menu « visite souhaitée ». */
export function visitesFormulaire(lang: Lang): VisiteFormulaire[] {
  return activites.map((activite) => ({
    id: activite.id,
    label: pickLabel(activite.titre, lang),
    ateliers: activite.ateliers.map((atelier, index) => ({
      id: `${activite.id}-${index}`,
      label: atelier.public
        ? `${pickLabel(atelier.titre, lang)} (${pickLabel(atelier.public, lang)})`
        : pickLabel(atelier.titre, lang),
    })),
  }));
}

function pickLabel(value: LangText, lang: Lang): string {
  return (lang === 'en' ? value.en : '') || value.fr;
}

export const activites: Activite[] = [
  {
    id: 'marionnettes',
    titre: { fr: 'Marionnettes au château', en: 'Puppets at the castle' },
    sousTitre: { fr: 'Visite théâtralisée du château', en: 'Theatrical visit of the castle' },
    resume: {
      fr: 'Les enfants du maréchal Berthier reprennent vie le temps d’un parcours dans les salles, entre saynètes et comptines.',
      en: 'Marshal Berthier’s children come back to life for a walk through the rooms, with short scenes and old songs.',
    },
    paragraphes: [
      {
        fr: 'Deux marionnettistes de la Compagnie Bas-les-Pattes font revivre les enfants du maréchal Berthier, au début du XIXe siècle. Avec leur gouvernante et leur servante en costume d’époque, Alexandre et sa petite sœur Lina invitent la classe à suivre leurs rituels : le réveil, le petit déjeuner, les jeux.',
        en: 'Two puppeteers from the Compagnie Bas-les-Pattes bring Marshal Berthier’s children back to the early 19th century. With their governess and their maid in period dress, Alexandre and his little sister Lina invite the class to follow their rituals: waking up, breakfast, games.',
      },
      {
        fr: 'Le parcours traverse les salles du château. Il est ponctué de saynètes et de comptines anciennes : Frère Jacques, le Petit Lucas, l’Alouette sur la branche, Malbrough. Une immersion dans le quotidien d’une maison princière, pensée pour les enfants de 3 à 6 ans et les CP.',
        en: 'The route crosses the castle rooms. It is punctuated by short scenes and old songs: Frère Jacques, Le Petit Lucas, L’Alouette sur la branche, Malbrough. An immersion in daily life in a princely house, designed for children aged 3 to 6 and for first grade.',
      },
    ],
    cycles: ['maternelle', 'elementaire'],
    niveaux: { fr: 'PS à GS et CP', en: 'Preschool to year 1' },
    duree: { fr: '1 h', en: '1 hour' },
    lieu: { fr: 'Château de Grosbois', en: 'Grosbois castle' },
    type: { fr: 'Circuit pédestre, visite théâtralisée', en: 'Walking route, theatrical visit' },
    themes: [
      { fr: 'Vie quotidienne', en: 'Daily life' },
      { fr: 'Musique populaire', en: 'Popular song' },
      { fr: 'Histoire, XIXe siècle', en: 'History, 19th century' },
    ],
    tarif: 13.5,
    image: {
      src: bucketImages.marionnettes,
      alt: { fr: 'Marionnettes au château de Grosbois', en: 'Puppets at Grosbois castle' },
      ratio: '16/9',
    },
    ateliers: [
      {
        titre: { fr: 'Fabrique ta marionnette', en: 'Make your puppet' },
        texte: {
          fr: 'Chaque enfant fabrique sa marionnette, puis apprend à la manipuler pour lui donner vie. L’atelier relie les arts plastiques et le théâtre.',
          en: 'Each child makes a puppet, then learns how to work it and bring it to life. The workshop links visual art and theatre.',
        },
        duree: { fr: '45 min', en: '45 min' },
        lieu: { fr: 'Salle des gardes', en: 'Guard room' },
        tarif: 7,
      },
    ],
    reservation: { niveau: 'maternelle', visite: 'marionnettes' },
  },
  {
    id: 'supertrotteur',
    titre: { fr: 'À la rencontre d’un supertrotteur', en: 'Meet a super trotter' },
    sousTitre: { fr: 'Visite animée du musée du trot', en: 'Lively visit of the trotting museum' },
    resume: {
      fr: 'De la naissance d’un poulain aux allures du cheval de course, une visite sensorielle autour de la mascotte Éclair.',
      en: 'From a foal’s birth to the gaits of a racehorse, a sensory visit built around the mascot Éclair.',
    },
    paragraphes: [
      {
        fr: 'La visite commence par l’histoire d’un poulain à la robe baie, né dans une ferme de Normandie et destiné, comme sa mère, à devenir un cheval de course. Les élèves doivent s’assurer qu’il a l’étoffe d’un champion : le nourrir, le panser, le dresser, puis lui apprendre à trotter sans faute d’allure.',
        en: 'The visit opens with the story of a bay foal, born on a farm in Normandy and, like his dam, meant to become a racehorse. Pupils have to check whether he has the makings of a champion: feeding him, grooming him, training him, then teaching him to trot without breaking gait.',
      },
      {
        fr: 'De petites activités sollicitent la participation et tous les sens. Les enfants identifient la robe, les parties du corps et les outils de pansage, et distinguent les allures du cheval à l’oreille. La mascotte du parcours est un poneycycle nommé Éclair.',
        en: 'Short activities call on participation and on every sense. Children identify the coat, the parts of the body and the grooming tools, and tell the horse’s gaits apart by ear. The mascot of the route is a pedal pony named Éclair.',
      },
    ],
    cycles: ['maternelle', 'elementaire'],
    niveaux: { fr: 'PS à GS et CP', en: 'Preschool to year 1' },
    duree: { fr: '1 h', en: '1 hour' },
    lieu: { fr: 'Musée du trot, au château', en: 'Trotting museum, in the castle' },
    type: { fr: 'Circuit pédestre, visite sensorielle', en: 'Walking route, sensory visit' },
    themes: [
      { fr: 'Sport hippique', en: 'Harness racing' },
      { fr: 'Biologie', en: 'Biology' },
      { fr: 'Métiers', en: 'Trades' },
      { fr: 'Histoire, XIXe et XXe siècles', en: 'History, 19th and 20th centuries' },
    ],
    tarif: 13.5,
    image: 'musee.salle',
    ateliers: [
      {
        titre: { fr: 'À vos marques !', en: 'On your marks!' },
        texte: {
          fr: 'Course de relais en petit sulky à pédales, dans la cour du château. Un défi sportif pour se dégourdir les jambes et travailler la coordination.',
          en: 'A relay race on small pedal sulkies, in the castle courtyard. A sporting challenge to stretch the legs and work on coordination.',
        },
        duree: { fr: '1 h', en: '1 hour' },
        lieu: { fr: 'Cour du château', en: 'Castle courtyard' },
        tarif: 6,
      },
    ],
    reservation: { niveau: 'maternelle', visite: 'musee-trot' },
  },
  {
    id: 'vie-du-prince',
    titre: { fr: 'La vie du Prince', en: 'Life of the Prince' },
    sousTitre: { fr: 'Visite théâtralisée et costumée du château', en: 'Theatrical, costumed visit of the castle' },
    resume: {
      fr: 'Les élèves deviennent les invités du jeune Napoléon Berthier et se préparent à la remise de la Légion d’honneur.',
      en: 'Pupils become the guests of young Napoléon Berthier and prepare for the award of the Legion of Honour.',
    },
    paragraphes: [
      {
        fr: 'Une comédienne plonge la classe dans l’époque du prince de Wagram. Les élèves sont reçus comme des amis de son jeune fils, Napoléon Berthier, invités à assister à la cérémonie de la Légion d’honneur.',
        en: 'An actress drops the class into the age of the Prince of Wagram. Pupils are received as friends of his young son, Napoléon Berthier, invited to attend the Legion of Honour ceremony.',
      },
      {
        fr: 'Madame Gallien, gouvernante des enfants du prince, les initie aux usages de l’aristocratie sous l’Empire. Tour à tour, ils endossent un personnage : un accessoire, un mot, un geste. De saynète en saynète, ils découvrent le quotidien de ce ministre de Napoléon et se préparent à son élévation.',
        en: 'Madame Gallien, governess to the prince’s children, introduces them to aristocratic manners under the Empire. In turn, they take on a character: a prop, a phrase, a gesture. From scene to scene, they discover the daily life of this minister of Napoleon and prepare for his rise.',
      },
    ],
    cycles: ['elementaire'],
    niveaux: { fr: 'CP à CM2, conçue pour les CE1 et CE2', en: 'Years 1 to 5, designed for years 2 and 3' },
    duree: { fr: '1 h', en: '1 hour' },
    lieu: { fr: 'Château de Grosbois', en: 'Grosbois castle' },
    type: { fr: 'Circuit pédestre, visite théâtralisée et costumée', en: 'Walking route, theatrical and costumed visit' },
    themes: [
      { fr: 'Histoire, XIXe siècle', en: 'History, 19th century' },
      { fr: 'Art et culture', en: 'Art and culture' },
      { fr: 'Éducation civique', en: 'Civics' },
      { fr: 'Théâtre', en: 'Theatre' },
      { fr: 'Musique', en: 'Music' },
    ],
    tarif: 13.5,
    image: 'chateau.facade-cour',
    note: {
      fr: 'La visite est conçue pour les CE1 et les CE2. Elle convient aussi aux CP, et les CM1 et CM2 la suivent très bien.',
      en: 'The visit is designed for years 2 and 3. It also suits year 1, and years 4 and 5 follow it very well.',
    },
    ateliers: [
      {
        titre: { fr: 'Le rituel du repas', en: 'The ritual of the meal' },
        texte: {
          fr: 'Dans la continuité de la visite, le groupe reconstitue un repas à la française.',
          en: 'Following on from the visit, the group reconstructs a French-service meal.',
        },
        duree: { fr: '45 min', en: '45 min' },
        lieu: { fr: 'Salle à manger du château', en: 'Castle dining room' },
        tarif: 6,
      },
      {
        titre: { fr: 'Danse du Ier Empire', en: 'Dance of the First Empire' },
        texte: {
          fr: 'Une initiation à une danse de l’époque, dans le salon prévu pour cela.',
          en: 'An introduction to a dance of the period, in the room set aside for it.',
        },
        duree: { fr: '45 min', en: '45 min' },
        lieu: { fr: 'Salon de danse du château', en: 'Castle dance room' },
        tarif: 6,
      },
    ],
    reservation: { niveau: 'primaire', visite: 'prince' },
  },
  {
    id: 'art-et-symboles',
    titre: { fr: 'Art et symboles', en: 'Art and symbols' },
    sousTitre: { fr: 'Visite décryptée du château', en: 'A visit that decodes the castle' },
    resume: {
      fr: 'Chasse aux chiffres, couronnes, couleurs et armoiries, pour lire le langage caché du château et préparer son propre blason.',
      en: 'A hunt for numbers, crowns, colours and coats of arms, to read the castle’s hidden language and design a personal blazon.',
    },
    paragraphes: [
      {
        fr: 'Avec un animateur, les élèves explorent le château à l’affût du moindre symbole. Chiffres, couronnes, croix, fleurs de lys, couleurs et armoiries deviennent des signes à décrypter.',
        en: 'With a guide, pupils explore the castle on the lookout for every symbol. Numbers, crowns, crosses, fleurs-de-lis, colours and coats of arms become signs to decode.',
      },
      {
        fr: 'La visite se transforme en chasse aux symboles. Elle exerce l’observation et l’interprétation, et fait découvrir un langage qui se lit aussi bien sur une façade que sur un objet du quotidien : blason d’une ville, logo d’une marque. Ce vocabulaire de formes et de couleurs sert ensuite à concevoir un blason personnel.',
        en: 'The visit turns into a symbol hunt. It trains observation and interpretation, and reveals a language that can be read on a façade as well as on an everyday object: a city’s arms, a brand’s logo. This vocabulary of shapes and colours is then used to design a personal blazon.',
      },
    ],
    cycles: ['elementaire'],
    niveaux: { fr: 'CM1 et CM2', en: 'Years 4 and 5' },
    duree: { fr: '1 h', en: '1 hour' },
    lieu: { fr: 'Château de Grosbois', en: 'Grosbois castle' },
    type: { fr: 'Circuit pédestre, visite animée', en: 'Walking route, lively visit' },
    themes: [
      { fr: 'Histoire', en: 'History' },
      { fr: 'Symbolique', en: 'Symbolism' },
      { fr: 'État et pouvoir', en: 'State and power' },
      { fr: 'Art et culture', en: 'Art and culture' },
      { fr: 'Héraldique', en: 'Heraldry' },
    ],
    tarif: 13.5,
    image: 'chateau.facade-cour',
    ateliers: [
      {
        titre: { fr: 'Fabrique ton blason', en: 'Make your blazon' },
        texte: {
          fr: 'Les élèves réemploient le vocabulaire de la visite pour concevoir un blason ou un logo à leur image. Mis sous presse, il repart avec eux en badge à épingle.',
          en: 'Pupils reuse the vocabulary of the visit to design a blazon or a logo of their own. Once pressed, it leaves with them as a pin badge.',
        },
        duree: { fr: '45 min', en: '45 min' },
        lieu: { fr: 'Salle des gardes', en: 'Guard room' },
        tarif: 6,
      },
    ],
    reservation: { niveau: 'primaire', visite: 'symboles' },
  },
  {
    id: 'marengo',
    titre: { fr: 'Où est passé Marengo ?', en: 'Where has Marengo gone?' },
    sousTitre: { fr: 'Parcours escape game dans les douves', en: 'Escape-game route in the moat' },
    resume: {
      fr: 'Le cheval de Napoléon a disparu dans les douves. En équipe, les élèves résolvent les énigmes du livret pour ouvrir le coffre.',
      en: 'Napoleon’s horse has vanished into the moat. In teams, pupils solve the booklet’s puzzles to open the chest.',
    },
    paragraphes: [
      {
        fr: 'Marengo, le cheval de Napoléon, a disparu. On le soupçonne de s’être caché dans les douves du château. De la grande section au CM2, les élèves mènent l’enquête en équipe : énigmes, jeux d’observation et coopération, en plein air.',
        en: 'Marengo, Napoleon’s horse, has disappeared. He is thought to be hiding in the castle moat. From the last year of preschool to year 5, pupils investigate in teams: puzzles, observation games and cooperation, outdoors.',
      },
      {
        fr: 'Le livret donne accès à toutes les énigmes, y compris celles qui se jouent avec des objets à manipuler dans les douves. Pour ouvrir le coffre où se cache Marengo, il faut remplir la grille de mots croisés après avoir répondu à l’ensemble des questions.',
        en: 'The booklet unlocks every puzzle, including the ones played with objects to handle in the moat. To open the chest where Marengo is hiding, the crossword has to be completed after every question has been answered.',
      },
    ],
    cycles: ['maternelle', 'elementaire'],
    niveaux: { fr: 'GS à CM2', en: 'Last preschool year to year 5' },
    duree: { fr: '1 h à 1 h 30', en: '1 hour to 1 hour 30' },
    lieu: { fr: 'Douves du château', en: 'Castle moat' },
    type: { fr: 'Rallye en équipe, livret d’épreuves et d’énigmes', en: 'Team rally, booklet of tasks and puzzles' },
    themes: [
      { fr: 'Histoire', en: 'History' },
      { fr: 'Mathématiques', en: 'Mathematics' },
      { fr: 'Français', en: 'French' },
    ],
    tarif: 13.5,
    image: {
      src: bucketImages.marengo,
      alt: { fr: 'Enquête « Où est passé Marengo ? » dans les douves', en: '“Where has Marengo gone?” in the castle moat' },
      ratio: '16/9',
    },
    ateliers: [],
    reservation: { niveau: 'primaire', visite: 'marengo' },
  },
  {
    id: 'carriere-de-trotteur',
    titre: { fr: 'Carrière de trotteur', en: 'A trotter’s career' },
    sousTitre: { fr: 'Visite du musée du trot', en: 'Visit of the trotting museum' },
    resume: {
      fr: 'Les élèves se glissent dans la peau d’un entraîneur, de la sélection du cheval jusqu’à la tenue de driver.',
      en: 'Pupils step into a trainer’s role, from choosing the horse to putting on a driver’s silks.',
    },
    paragraphes: [
      {
        fr: 'La visite du musée est le prétexte pour suivre un trotteur, de la sélection aux premières grandes courses. Autour de lui, une équipe : éleveur, entraîneur, lad, maréchal-ferrant, driver. Autant de métiers et de savoir-faire à reconnaître.',
        en: 'The museum visit is a way to follow a trotter, from selection to the first big races. Around him, a team: breeder, trainer, lad, farrier, driver. So many trades and skills to recognise.',
      },
      {
        fr: 'Par de petites activités, les enfants identifient l’allure du cheval à l’oreille, distinguent les races et devinent la fonction de certains outils. Ils apprennent à nourrir, à panser et à entraîner leur cheval. Les apprentis drivers peuvent ensuite revêtir la tenue.',
        en: 'Through short activities, children identify the horse’s gait by ear, tell breeds apart and guess what certain tools are for. They learn to feed, groom and train their horse. Apprentice drivers can then put on the silks.',
      },
    ],
    cycles: ['elementaire'],
    niveaux: { fr: 'CE1 à CM2', en: 'Years 2 to 5' },
    duree: { fr: '1 h 30', en: '1 hour 30' },
    lieu: { fr: 'Musée du trot', en: 'Trotting museum' },
    type: { fr: 'Visite pédestre animée, avec de petites activités', en: 'Lively walking visit, with short activities' },
    themes: [
      { fr: 'Sport', en: 'Sport' },
      { fr: 'Métiers', en: 'Trades' },
      { fr: 'Biologie', en: 'Biology' },
      { fr: 'Races et sélection', en: 'Breeds and selection' },
      { fr: 'Histoire, XIXe et XXe siècles', en: 'History, 19th and 20th centuries' },
    ],
    tarif: 13.5,
    image: 'musee.salle',
    ateliers: [
      {
        titre: { fr: 'À vos marques !', en: 'On your marks!' },
        texte: {
          fr: 'Une course de relais en sulky à pédales.',
          en: 'A relay race on pedal sulkies.',
        },
        duree: { fr: '1 h à 1 h 15', en: '1 hour to 1 hour 15' },
        lieu: { fr: 'Musée du trot ou salle pédagogique', en: 'Trotting museum or classroom' },
        tarif: 6,
        public: { fr: 'Cycle 2', en: 'Ages 6 to 9' },
      },
      {
        titre: { fr: 'Dessine-moi un cheval', en: 'Draw me a horse' },
        texte: {
          fr: 'Un atelier de dessin qui s’appuie sur la géométrie.',
          en: 'A drawing workshop built on geometry.',
        },
        duree: { fr: '1 h à 1 h 15', en: '1 hour to 1 hour 15' },
        lieu: { fr: 'Musée du trot ou salle pédagogique', en: 'Trotting museum or classroom' },
        tarif: 6,
        public: { fr: 'Cycle 3', en: 'Ages 9 to 12' },
      },
    ],
    reservation: { niveau: 'primaire', visite: 'carriere' },
  },
  {
    id: 'entrainement',
    titre: { fr: 'L’entraînement des trotteurs', en: 'Training the trotters' },
    sousTitre: { fr: 'Visite du domaine hippique', en: 'Visit of the training estate' },
    resume: {
      fr: 'Le centre, base arrière de Vincennes, se découvre le matin : pistes, métiers du cheval et carrière d’un trotteur.',
      en: 'The centre, the home base of Vincennes, is best seen in the morning: tracks, horse trades and a trotter’s career.',
    },
    paragraphes: [
      {
        fr: 'Le centre d’entraînement accueille près de 1 500 trotteurs pendant le meeting d’hiver, la haute saison des courses à Vincennes. C’est la base arrière de l’hippodrome de Paris-Vincennes. Plus d’une soixantaine d’entraîneurs y vivent avec leur famille.',
        en: 'The training centre hosts nearly 1,500 trotters during the winter meeting, the high season of racing at Vincennes. It is the home base of the Paris-Vincennes racecourse. More than sixty trainers live here with their families.',
      },
      {
        fr: 'On y croise aussi les métiers du cheval, du sellier au vétérinaire, en passant par le palefrenier et le maréchal-ferrant. La visite suit ces athlètes, de la qualification sur la grande piste de Grosbois jusqu’au podium.',
        en: 'The horse trades are here too, from the saddler to the vet, by way of the groom and the farrier. The visit follows these athletes, from qualification on the main Grosbois track to the podium.',
      },
    ],
    cycles: ['elementaire', 'college', 'lycee'],
    niveaux: { fr: 'CM1, CM2, collège et lycée', en: 'Years 4 and 5, secondary school and sixth form' },
    duree: { fr: '1 h 30', en: '1 hour 30' },
    lieu: { fr: 'Domaine de Grosbois', en: 'Domaine de Grosbois' },
    type: { fr: 'Visite commentée, en autocar ou à pied', en: 'Commented visit, by coach or on foot' },
    themes: [
      { fr: 'Métiers', en: 'Trades' },
      { fr: 'Biologie', en: 'Biology' },
      { fr: 'Activité hippique', en: 'Harness racing' },
      { fr: 'Races et sélection', en: 'Breeds and selection' },
      { fr: 'Histoire, XIXe et XXe siècles', en: 'History, 19th and 20th centuries' },
    ],
    tarif: 13.5,
    image: 'centre.piste',
    note: {
      fr: 'De préférence en matinée, pendant la période d’activité du centre. Le parcours se fait avec l’autocar du groupe, ou à pied. Au lycée, la visite peut se prolonger par une rencontre avec un professionnel.',
      en: 'Preferably in the morning, while the centre is at work. The route uses the group’s coach, or goes on foot. For sixth form, the visit can continue with a meeting with a professional.',
    },
    ateliers: [
      {
        titre: { fr: 'Course aux indices', en: 'Hunt for clues' },
        texte: {
          fr: 'Avec un livret-jeu, les enfants forment des équipes et cherchent des indices dissimulés dans le musée du trot.',
          en: 'With a game booklet, children form teams and look for clues hidden in the trotting museum.',
        },
        duree: { fr: '30 à 45 min', en: '30 to 45 min' },
        lieu: { fr: 'Musée du trot', en: 'Trotting museum' },
        tarif: 6,
        public: { fr: 'Élémentaire', en: 'Primary' },
      },
      {
        titre: { fr: 'Le petit reporter du trot', en: 'The young trotting reporter' },
        texte: {
          fr: 'Visite d’une écurie de course et interview d’un professionnel du trot par les élèves.',
          en: 'A visit to a racing yard and an interview with a trotting professional, led by the pupils.',
        },
        duree: { fr: '30 à 45 min', en: '30 to 45 min' },
        lieu: { fr: 'Écurie du domaine', en: 'A yard on the estate' },
        tarif: 6,
        public: { fr: 'Collège', en: 'Secondary school' },
      },
      {
        titre: { fr: 'Rencontre avec un professionnel', en: 'Meeting a professional' },
        texte: {
          fr: 'Un temps d’échange avec un professionnel du centre, en prolongement de la visite.',
          en: 'Time to talk with a professional from the centre, as a follow-up to the visit.',
        },
        duree: { fr: 'Selon le format retenu', en: 'Depends on the format chosen' },
        lieu: { fr: 'Centre d’entraînement', en: 'Training centre' },
        tarif: 6,
        public: { fr: 'Lycée', en: 'Sixth form' },
      },
    ],
    reservation: { niveau: 'college', visite: 'centre' },
  },
  {
    id: 'en-quete-de-paysage',
    titre: { fr: 'En quête de paysage', en: 'Looking for the landscape' },
    sousTitre: { fr: 'Jeu de piste dans le parc', en: 'Treasure hunt in the park' },
    resume: {
      fr: 'Une marche le long de l’eau, pour lire une carte, observer le vivant et reconstituer le paysage parcouru.',
      en: 'A walk along the water, to read a map, watch living things and piece the landscape back together.',
    },
    paragraphes: [
      {
        fr: 'Encadrés par leur guide, les élèves partent à la recherche de médaillons qui permettent de reconstituer le paysage. Ils suivent le tracé de l’eau, qui modèle l’environnement, et apprennent à se repérer sur une carte ou une vue aérienne.',
        en: 'Led by their guide, pupils search for medallions that let them reconstruct the landscape. They follow the line of the water, which shapes the surroundings, and learn to find their way on a map or an aerial view.',
      },
      {
        fr: 'À chaque étape, ils observent les espèces, leurs stratégies d’adaptation, et mesurent l’espace avec le corps pour échelle. Le site se lit à la fois comme un milieu naturel et comme un paysage composé.',
        en: 'At each stop, they watch the species and their strategies of adaptation, and measure space with the body as a scale. The site reads both as a natural environment and as a composed landscape.',
      },
    ],
    cycles: ['elementaire', 'college'],
    niveaux: { fr: 'CE1 à CM2 et 6e', en: 'Years 2 to 5 and the first year of secondary' },
    duree: { fr: '1 h 30', en: '1 hour 30' },
    lieu: { fr: 'Parc de Grosbois', en: 'Grosbois park' },
    type: { fr: 'Jeu de piste, randonnée commentée', en: 'Treasure hunt, commented walk' },
    themes: [
      { fr: 'Paysage', en: 'Landscape' },
      { fr: 'Eau', en: 'Water' },
      { fr: 'Écologie', en: 'Ecology' },
      { fr: 'Patrimoine', en: 'Heritage' },
      { fr: 'Géographie', en: 'Geography' },
      { fr: 'Mathématiques', en: 'Mathematics' },
    ],
    tarif: 13.5,
    image: {
      src: bucketImages.paysage,
      alt: { fr: 'Jeu de piste « En quête de paysage » dans le parc', en: '“Looking for the landscape” trail in the park' },
      ratio: '16/9',
    },
    note: {
      fr: 'À privilégier aux beaux jours.',
      en: 'Best in fine weather.',
    },
    ateliers: [
      {
        titre: { fr: 'Un paysage en miniature', en: 'A landscape in miniature' },
        texte: {
          fr: 'Avec les matériaux ramassés pendant la marche, le groupe réalise une maquette, un paysage en miniature.',
          en: 'With materials gathered on the walk, the group builds a model, a landscape in miniature.',
        },
        duree: { fr: '1 h', en: '1 hour' },
        lieu: { fr: 'Salle pédagogique', en: 'Classroom' },
        tarif: 6,
      },
    ],
    reservation: { niveau: 'primaire', visite: 'paysage' },
  },
  {
    id: 'mort-suspecte',
    titre: { fr: '1815, une mort suspecte', en: '1815, a suspicious death' },
    sousTitre: { fr: 'Le château reprend l’enquête', en: 'The castle reopens the case' },
    resume: {
      fr: 'Alexandre Berthier est mort dans des circonstances troubles. Les élèves cherchent le lieu, l’arme et le coupable.',
      en: 'Alexandre Berthier has died in murky circumstances. Pupils look for the place, the weapon and the culprit.',
    },
    paragraphes: [
      {
        fr: 'Encadrée par un maître du jeu, la visite prend la forme d’une enquête. Le château vient d’apprendre la mort de son propriétaire, Alexandre Berthier, dans des circonstances mystérieuses. Peu après, son valet Philigore est retrouvé au fond des douves. Tout semble indiquer qu’il s’est défenestré, comme son maître. Le valet se disait pourtant menacé.',
        en: 'Led by a game master, the visit takes the form of an investigation. The castle has just learned of the death of its owner, Alexandre Berthier, in mysterious circumstances. Soon afterwards, his valet Philigore is found at the bottom of the moat. Everything suggests that he threw himself from a window, like his master. The valet had said he felt threatened.',
      },
      {
        fr: 'La classe doit établir ce qui s’est passé ce soir-là : le lieu, l’arme, et surtout le coupable.',
        en: 'The class has to establish what happened that evening: the place, the weapon, and above all the culprit.',
      },
    ],
    cycles: ['college'],
    niveaux: { fr: '6e, 5e et 4e', en: 'First three years of secondary school' },
    duree: { fr: '1 h', en: '1 hour' },
    lieu: { fr: 'Premier étage du château', en: 'First floor of the castle' },
    type: { fr: 'Circuit pédestre, jeu de déduction', en: 'Walking route, deduction game' },
    themes: [
      { fr: 'Histoire, XIXe siècle', en: 'History, 19th century' },
      { fr: 'Vie quotidienne', en: 'Daily life' },
      { fr: 'État et pouvoir', en: 'State and power' },
    ],
    tarif: 13.5,
    image: 'chateau.facade-cour',
    alias: {
      fr: 'Dans les échanges avec les enseignants, cette enquête est aussi appelée enquête Cluedo.',
      en: 'In correspondence with teachers, this investigation is also called the Cluedo inquiry.',
    },
    ateliers: [
      {
        titre: { fr: 'Match d’impro', en: 'Improv match' },
        texte: {
          fr: 'Les élèves jouent des personnages dans une situation donnée, à partir de leur propre expérience. Un exercice d’expression orale et corporelle.',
          en: 'Pupils play characters in a given situation, drawing on their own experience. An exercise in spoken and physical expression.',
        },
        duree: { fr: '45 min', en: '45 min' },
        lieu: { fr: 'Salon de danse', en: 'Dance room' },
        tarif: 6,
      },
    ],
    reservation: { niveau: 'college', visite: 'cluedo' },
  },
  {
    id: 'portraits',
    titre: { fr: 'Portraits de château', en: 'Portraits of the castle' },
    sousTitre: { fr: 'L’art du portrait dans tous ses états', en: 'The art of the portrait in every form' },
    resume: {
      fr: 'La galerie de portraits sert de fil : techniques, formats, portrait intime et portrait officiel.',
      en: 'The portrait gallery is the thread: techniques, formats, private portraits and official ones.',
    },
    paragraphes: [
      {
        fr: 'Accompagnés d’un guide, les élèves parcourent l’histoire du château à travers sa galerie de portraits. Les collections permettent d’explorer le genre sous toutes ses formes : peinture, gravure, sculpture, portrait en buste, en pied, collectif ou allégorique.',
        en: 'With a guide, pupils walk through the history of the castle by way of its portrait gallery. The collections open the genre in every form: painting, engraving, sculpture, bust, full length, group or allegory.',
      },
      {
        fr: 'Ils définissent le portrait, son rôle dans la société et sa place dans la hiérarchie des genres. Ils apprennent à décrire et à analyser une œuvre, en distinguant le portrait intime du portrait officiel.',
        en: 'They define the portrait, its role in society and its place in the hierarchy of genres. They learn to describe and analyse a work, telling an intimate portrait from an official one.',
      },
    ],
    cycles: ['college'],
    niveaux: { fr: '6e à 3e', en: 'All of secondary school' },
    duree: { fr: '1 h 30', en: '1 hour 30' },
    lieu: { fr: 'Premier étage du château', en: 'First floor of the castle' },
    type: { fr: 'Visite guidée', en: 'Guided visit' },
    themes: [
      { fr: 'Beaux-arts', en: 'Fine art' },
      { fr: 'Art et culture', en: 'Art and culture' },
      { fr: 'Histoire de l’art, XVIe au XIXe siècle', en: 'Art history, 16th to 19th century' },
      { fr: 'Art et pouvoir', en: 'Art and power' },
    ],
    tarif: 13.5,
    image: 'musee.salle',
    ateliers: [
      {
        titre: { fr: 'Le portrait numérique', en: 'The digital portrait' },
        texte: {
          fr: 'En petits groupes, les élèves réalisent un portrait collectif à l’appareil photo, en s’inspirant des œuvres vues pendant la visite. Un atelier buste d’argile peut être proposé à la place.',
          en: 'In small groups, pupils make a collective portrait with a camera, drawing on the works seen during the visit. A clay-bust workshop can be offered instead.',
        },
        duree: { fr: '1 h', en: '1 hour' },
        lieu: { fr: 'Salles du château', en: 'Castle rooms' },
        tarif: 6,
      },
    ],
    reservation: { niveau: 'college', visite: 'portrait' },
  },
  {
    id: 'big-wood',
    titre: { fr: 'Big Wood !', en: 'Big Wood!' },
    sousTitre: { fr: 'Visite en anglais du centre et du château', en: 'Visit of the centre and the castle, in English' },
    resume: {
      fr: 'Une visite conduite en anglais, entre le centre d’entraînement et le château, pour les lycées.',
      en: 'A visit conducted in English, between the training centre and the castle, for sixth form.',
    },
    paragraphes: [
      {
        fr: 'Big Wood ! est une visite pédagogique en anglais, qui relie le centre d’entraînement et le château. Le parcours exact, la durée et l’atelier éventuel se fixent avec l’équipe au moment de la réservation, selon le projet de la classe.',
        en: 'Big Wood! is a school visit in English, linking the training centre and the castle. The exact route, the length and any workshop are set with the team when you book, according to the class project.',
      },
    ],
    cycles: ['lycee'],
    niveaux: { fr: 'Lycée', en: 'Sixth form' },
    duree: { fr: 'Selon le parcours', en: 'Depends on the route' },
    lieu: { fr: 'Centre d’entraînement et château', en: 'Training centre and castle' },
    type: { fr: 'Visite guidée en anglais', en: 'Guided visit in English' },
    themes: [
      { fr: 'Anglais', en: 'English' },
      { fr: 'Patrimoine', en: 'Heritage' },
      { fr: 'Monde du trot', en: 'The world of trotting' },
    ],
    tarif: 13.5,
    image: 'centre.piste',
    ateliers: [],
    reservation: { niveau: 'lycee', visite: 'anglais' },
  },
];

export function activiteParId(id: string): Activite | undefined {
  return activites.find((item) => item.id === id);
}

export function activitesLiees(activite: Activite, limit = 3): Activite[] {
  return activites
    .filter((item) => item.id !== activite.id)
    .map((item) => ({
      item,
      shared: item.cycles.filter((cycle) => activite.cycles.includes(cycle)).length,
    }))
    .filter((entry) => entry.shared > 0)
    .sort((a, b) => b.shared - a.shared || activites.indexOf(a.item) - activites.indexOf(b.item))
    .slice(0, limit)
    .map((entry) => entry.item);
}

export const journee: EtapeJournee[] = [
  {
    titre: { fr: 'Stationnement', en: 'Parking' },
    duree: { fr: 'À l’arrivée', en: 'On arrival' },
    texte: {
      fr: 'L’autocar se gare ou dépose le groupe sur l’allée d’honneur qui mène au château.',
      en: 'The coach parks or drops the group on the honour drive leading to the castle.',
    },
  },
  {
    titre: { fr: 'Accueil', en: 'Welcome' },
    duree: { fr: '5 min', en: '5 min' },
    texte: {
      fr: 'Le guide accueille le groupe devant le château. Pour le centre d’entraînement, le rendez-vous est en général à l’entrée du domaine. Il présente le déroulé de la journée.',
      en: 'The guide meets the group in front of the castle. For the training centre, the meeting point is usually at the estate entrance. The shape of the day is explained then.',
    },
  },
  {
    titre: { fr: 'Vestiaires', en: 'Cloakroom' },
    duree: { fr: '10 à 15 min', en: '10 to 15 min' },
    texte: {
      fr: 'Une salle de la cour d’honneur est réservée aux groupes : sanitaires, porte-manteaux et caisses pour les sacs.',
      en: 'A room off the main courtyard is set aside for groups: toilets, coat pegs and crates for bags.',
    },
  },
  {
    titre: { fr: 'Introduction', en: 'Introduction' },
    duree: { fr: '5 min', en: '5 min' },
    texte: {
      fr: 'Les consignes de sécurité et de visite sont rappelées. Le guide présente le site, son activité, puis le thème de l’atelier ou de la visite.',
      en: 'Safety and visiting rules are repeated. The guide introduces the site, its work, then the theme of the workshop or the visit.',
    },
  },
  {
    titre: { fr: 'Visite', en: 'Visit' },
    duree: { fr: '45 min à 1 h 15', en: '45 min to 1 hr 15' },
    texte: {
      fr: 'Guides-conférenciers, médiateurs, paysagistes, comédiens, entraîneurs ou salariés d’écurie mènent l’activité.',
      en: 'Lecturer-guides, mediators, landscape designers, actors, trainers or yard staff lead the activity.',
    },
  },
  {
    titre: { fr: 'Atelier', en: 'Workshop' },
    duree: { fr: '45 min à 1 h 15', en: '45 min to 1 hr 15' },
    texte: {
      fr: 'L’atelier est en option. Il se réserve avec la visite, dont il prolonge un aspect, de façon concrète. Il sert aussi d’activité d’alternance quand plusieurs classes se succèdent.',
      en: 'The workshop is optional. It is booked with the visit, and takes one aspect of it further, in a hands-on way. It also serves as the alternating activity when several classes follow one another.',
    },
  },
  {
    titre: { fr: 'Parcours libre', en: 'Free route' },
    duree: { fr: '30 à 45 min', en: '30 to 45 min' },
    texte: {
      fr: 'Deux circuits pédagogiques sont accessibles en complément, sur demande. Un livret-jeu peut être confié à la classe, sous la conduite de l’enseignant.',
      en: 'Two learning routes are open as a complement, on request. A game booklet can be given to the class, under the teacher’s lead.',
    },
  },
  {
    titre: { fr: 'Départ', en: 'Departure' },
    duree: { fr: '10 min', en: '10 min' },
    texte: {
      fr: 'Les sacs sont récupérés, puis le groupe quitte le domaine.',
      en: 'Bags are collected, then the group leaves the estate.',
    },
  },
];

export const lieux: LieuDomaine[] = [
  {
    id: 'chateau',
    titre: { fr: 'Le château', en: 'The castle' },
    image: 'chateau.facade-cour',
    texte: {
      fr: 'Demeure de chasse élevée pour le ministre des finances d’Henri IV : façade de brique et de pierre blonde, hauts toits d’ardoise. Quatre siècles d’histoire de France s’y lisent, des salons classiques au mobilier Empire du maréchal Berthier, prince de Wagram.',
      en: 'A hunting lodge built for Henri IV’s finance minister: a façade of brick and pale stone, high slate roofs. Four centuries of French history can be read here, from the classical rooms to Marshal Berthier’s Empire furniture, Prince of Wagram.',
    },
  },
  {
    id: 'centre',
    titre: { fr: 'Le centre d’entraînement', en: 'The training centre' },
    image: 'centre.piste',
    texte: {
      fr: 'Acquis par LeTROT en 1962, le domaine est la base arrière de Paris-Vincennes. Quatre pistes de vitesse, 40 km d’allées cavalières, un manège couvert, une clinique vétérinaire, une maréchalerie, une sellerie et une école. Jusqu’à 1 500 chevaux au meeting d’hiver, et plus de 80 entraîneurs sur place.',
      en: 'Bought by LeTROT in 1962, the estate is the home base of Paris-Vincennes. Four speed tracks, 40 km of riding drives, an indoor school, a veterinary clinic, a farriery, a saddlery and a school. Up to 1,500 horses in the winter meeting, and more than 80 trainers on site.',
    },
  },
  {
    id: 'musee',
    titre: { fr: 'Le musée du trot', en: 'The trotting museum' },
    image: 'musee.salle',
    texte: {
      fr: 'Ouvert dans le château en 2010, c’est le plus important musée d’Europe consacré au trot, par sa taille et par ses collections. Il raconte 3 000 ans de courses attelées, des olympiades antiques à nos jours : chevaux, drivers, hippodromes, attelages et élevage.',
      en: 'Opened in the castle in 2010, it is the largest museum in Europe devoted to trotting, by its size and by its collections. It tells 3,000 years of harness racing, from the ancient Olympics to today: horses, drivers, racecourses, harness and breeding.',
    },
  },
  {
    id: 'douves',
    titre: { fr: 'Les douves', en: 'The moat' },
    image: 'chateau.grilles',
    texte: {
      fr: 'Une dizaine de dioramas de Claude Alexandre, maître orfèvre, composés de figurines miniatures. De la Révolution à la fin de l’Empire : la prise de la Bastille en 1789, le Sacre en 1804, la retraite de Russie, et des scènes de la vie quotidienne.',
      en: 'About ten dioramas by Claude Alexandre, a master goldsmith, made of miniature figures. From the Revolution to the end of the Empire: the storming of the Bastille in 1789, the Coronation in 1804, the retreat from Russia, and scenes of daily life.',
    },
  },
];

export const libres: ActiviteLibre[] = [
  {
    titre: { fr: 'Visite libre du musée du trot', en: 'Free visit of the trotting museum' },
    texte: {
      fr: 'Le musée se parcourt librement, en complément d’une visite réservée. Un livret-jeu peut être demandé pour la classe.',
      en: 'The museum can be walked freely, as a complement to a booked visit. A game booklet can be requested for the class.',
    },
    tarif: 2,
    image: 'musee.salle',
  },
  {
    titre: { fr: 'Dioramas des douves', en: 'Dioramas in the moat' },
    texte: {
      fr: 'Le parcours miniature se découvre librement, en descendant dans les douves, en plus de la visite encadrée.',
      en: 'The miniature route can be discovered freely, by going down into the moat, in addition to the led visit.',
    },
    tarif: 2,
    image: 'chateau.grilles',
  },
];

export const contactScolaire = {
  nom: 'Ariane Ploussard',
  telephone: [
    { display: '01 49 77 15 22', href: 'tel:+33149771522' },
    { display: '01 49 77 15 24', href: 'tel:+33149771524' },
  ],
  email: 'ariane.ploussard@letrot.com',
  horairesStandard: {
    fr: 'Du lundi au vendredi, de 9 h à 16 h.',
    en: 'Monday to Friday, 9 am to 4 pm.',
  } satisfies LangText,
  accueil: '46 avenue de Grosbois, 94440 Marolles-en-Brie',
  postal: ['Domaine de Grosbois', 'Administration SETF – LeTROT', '94470 Boissy-Saint-Léger'],
};

export const pratique = {
  horaires: {
    fr: 'Ouverture sur réservation, de janvier à décembre, de 9 h à 16 h, hors dimanches et jours fériés. Les visites pédagogiques se tiennent du lundi au samedi, de 9 h à 12 h et de 13 h 30 à 15 h 30.',
    en: 'Open by reservation, from January to December, 9 am to 4 pm, except Sundays and public holidays. School visits run Monday to Saturday, 9 am to 12 pm and 1:30 pm to 3:30 pm.',
  } satisfies LangText,
  acces: {
    fr: 'L’accueil se fait au 46 avenue de Grosbois, à Marolles-en-Brie. Le guide attend le groupe devant le château. Pour le centre d’entraînement, le rendez-vous est indiqué à l’entrée du domaine. Le stationnement des autocars se fait sur l’allée d’honneur.',
    en: 'Groups are met at 46 avenue de Grosbois, in Marolles-en-Brie. The guide waits in front of the castle. For the training centre, the meeting point is given at the estate entrance. Coaches park on the honour drive.',
  } satisfies LangText,
  aPrevoir: [
    {
      fr: 'Pour la maternelle et le CP, la visite dure environ 45 minutes à 1 heure : prévoir 1 h à 1 h 15 sur place. Pour les autres niveaux, prévoir 1 h 15 à 1 h 45.',
      en: 'For preschool and year 1, the visit lasts about 45 minutes to 1 hour: allow 1 hour to 1 hour 15 on site. For other years, allow 1 hour 15 to 1 hour 45.',
    },
    {
      fr: 'Arriver une dizaine de minutes en avance. En dessous de 20 minutes de retard, la visite est écourtée d’autant. Au-delà, elle est annulée.',
      en: 'Arrive about ten minutes early. Under 20 minutes late, the visit is shortened by the same amount. Beyond that, it is cancelled.',
    },
    {
      fr: 'Un guide accompagne un groupe d’environ 30 participants. Au-delà, un guide supplémentaire est à prévoir.',
      en: 'One guide accompanies a group of about 30. Beyond that, an extra guide is needed.',
    },
    {
      fr: 'Une même visite accueille un groupe à la fois. Avec plusieurs classes, les activités s’alternent et les horaires se décalent.',
      en: 'A given visit takes one group at a time. With several classes, activities alternate and the times are staggered.',
    },
    {
      fr: 'La journée sur place est possible. Pique-nique dans les espaces verts, ou en salle couverte dans la limite d’environ 45 personnes. Les repas au plateau se réservent directement auprès de l’AFASEC, au 01 45 69 63 29.',
      en: 'A full day on site is possible. Picnic on the lawns, or in the covered room for about 45 people. Tray meals are booked direct with AFASEC, on 01 45 69 63 29.',
    },
    {
      fr: 'Les visites du centre se font de préférence le matin, pendant la période d’activité. Les visites en extérieur se privilégient aux beaux jours. Prévoir des vêtements adaptés.',
      en: 'Training-centre visits are best in the morning, while the yard is at work. Outdoor visits are best in fine weather. Bring clothes for the conditions.',
    },
    {
      fr: 'Une réunion est proposée aux enseignants chaque année, à la mi-mai, pour découvrir les lieux et l’offre.',
      en: 'A meeting is offered to teachers each year, in mid-May, to see the site and the programme.',
    },
    {
      fr: 'Le domaine est privé. Les chevaux sont prioritaires : on reste à distance et on ne les touche pas. Les allées cavalières, les pistes et les bois ne se parcourent pas librement.',
      en: 'The estate is private. Horses have priority: keep your distance and do not touch them. The riding drives, the tracks and the woods are not open to wander.',
    },
  ] satisfies LangText[],
};
