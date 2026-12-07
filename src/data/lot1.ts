/**
 * Contenus destinés aux pages publiques :
 * - Accès & contact (/infos-pratiques/)
 * - Prestations (/privatiser/prestations/)
 * - Découvrir > Le centre d'entraînement & activités (/decouvrir/centre-d-entrainement/)
 * - Visites guidées groupes (/visiter/groupes/)
 */

export interface Bilingual {
  fr: string;
  en: string;
}

export const PHOTO_CREDIT_GLOBAL: Bilingual = {
  fr: 'Crédit photographique : Jean-Luc Lamaere, Marie-Odile Colatrella, Christian Richard, Vanessa Barbaud, Ariane Ploussard - LeTROT ; Compagnie ActOr.',
  en: 'Photo credits: Jean-Luc Lamaere, Marie-Odile Colatrella, Christian Richard, Vanessa Barbaud, Ariane Ploussard - LeTROT; Compagnie ActOr.',
};

/* ============================================================================
 * 1. ACCÈS ET CONTACT — /infos-pratiques/
 * ========================================================================== */

export const infosPratiquesData = {
  eyebrow: {
    fr: 'Venir & nous joindre',
    en: 'Getting here & contact',
  },
  title: {
    fr: 'Accès et contact',
    en: 'Access & contact',
  },
  lead: {
    fr: 'Domaine privé de 400 hectares à 20 kilomètres de Paris : retrouvez les itinéraires d’accès, les consignes de sécurité du centre d’entraînement et les coordonnées dédiées à votre demande.',
    en: 'A 400-hectare private estate 20 km from Paris: find driving directions, safety rules inside the training centre, and the right contact for your enquiry.',
  },
  ctaProject: {
    fr: 'Confiez-nous votre projet',
    en: 'Entrust us with your project',
  },
  ctaVisit: {
    fr: 'Réserver une visite de groupe',
    en: 'Book a group tour',
  },
  anchors: {
    acces: { fr: 'Accès routier & transports', en: 'Road & public transport' },
    regles: { fr: 'Règles de circulation', en: 'On-site rules' },
    contact: { fr: 'Coordonnées', en: 'Contact details' },
    plan: { fr: 'Repères sur le domaine', en: 'Estate landmarks' },
  },
  roadAccess: {
    gpsLabel: {
      fr: 'Adresse d’accès routier et GPS',
      en: 'Road access & GPS address',
    },
    gpsAddress: '46 avenue de Grosbois, 94440 Marolles-en-Brie',
    homonymWarningTitle: {
      fr: 'Attention aux homonymes (GPS)',
      en: 'Homonym town warning (GPS)',
    },
    homonymWarningText: {
      fr: 'Il existe une autre commune nommée Marolles-en-Brie en Seine-et-Marne (77). Veillez à sélectionner le code postal 94440 (Val-de-Marne) pour rejoindre l’entrée du Domaine de Grosbois.',
      en: 'Another municipality named Marolles-en-Brie exists in Seine-et-Marne (77). Please make sure to enter postcode 94440 (Val-de-Marne).',
    },
    fromParisTitle: {
      fr: 'Depuis Paris',
      en: 'From Paris',
    },
    fromParisSteps: [
      {
        fr: 'Prendre l’A4 puis l’A86, sortie Bonneuil / Valenton.',
        en: 'Take the A4 then the A86, exit Bonneuil / Valenton.',
      },
      {
        fr: 'Suivre la N19 en direction de Provins / Troyes et traverser Boissy-Saint-Léger.',
        en: 'Follow the N19 towards Provins / Troyes and drive through Boissy-Saint-Léger.',
      },
      {
        fr: 'À Villecresnes, au niveau du magasin Carrefour Contact, tourner à gauche en direction du centre d’entraînement hippique de Grosbois.',
        en: 'In Villecresnes, at the Carrefour Contact store, turn left towards the Grosbois trotting training centre.',
      },
      {
        fr: 'Entrer dans Marolles-en-Brie : au rond-point du golf, l’entrée du domaine se situe à gauche.',
        en: 'Enter Marolles-en-Brie: at the golf roundabout, the estate entrance is on the left.',
      },
    ],
    fromProvinceTitle: {
      fr: 'Depuis la province',
      en: 'From outside Paris',
    },
    fromProvinceSteps: [
      {
        fr: 'Depuis la N104 (Francilienne), prendre la N19 en direction de Paris.',
        en: 'From the N104 (Francilienne), take the N19 towards Paris.',
      },
      {
        fr: 'Au feu, à Marolles-en-Brie, tourner à droite en direction de Paris.',
        en: 'At the traffic lights in Marolles-en-Brie, turn right towards Paris.',
      },
      {
        fr: 'Entrer dans Marolles-en-Brie : au rond-point du golf, l’entrée du domaine se situe à gauche.',
        en: 'Enter Marolles-en-Brie: at the golf roundabout, the estate entrance is on the left.',
      },
    ],
  },
  transitAndPedestrian: {
    title: {
      fr: 'Transports en commun & accès piéton',
      en: 'Public transport & pedestrian access',
    },
    items: [
      {
        label: { fr: 'RER A', en: 'RER A' },
        text: {
          fr: 'Depuis Châtelet-les-Halles en direction de Boissy-Saint-Léger (terminus).',
          en: 'From Châtelet-les-Halles towards Boissy-Saint-Léger (terminus).',
        },
      },
      {
        label: { fr: 'Bus 12', en: 'Bus 12' },
        text: {
          fr: 'Direction Marolles-en-Brie, arrêt Tournebride.',
          en: 'Towards Marolles-en-Brie, stop Tournebride.',
        },
      },
      {
        label: { fr: 'Bus 21 et bus 23', en: 'Bus 21 & bus 23' },
        text: {
          fr: 'Horaires et itinéraires sur le réseau Transdev :',
          en: 'Timetables and routes on Transdev:',
        },
        url: 'http://www.transdev-idf.com/',
        urlLabel: 'www.transdev-idf.com',
      },
      {
        label: { fr: 'Accès piéton (N19)', en: 'Pedestrian entrance (N19)' },
        text: {
          fr: 'Par le portillon situé à gauche de la grille sur la N19 : sonner auprès du gardien.',
          en: 'Use the pedestrian gate to the left of the main gate on the N19 and ring the gatekeeper.',
        },
      },
    ],
  },
  safetyRules: {
    eyebrow: {
      fr: 'Centre d’entraînement en activité',
      en: 'Active training centre',
    },
    title: {
      fr: 'Contrôle d’accès et règles de circulation',
      en: 'Entry check & on-site safety rules',
    },
    lead: {
      fr: 'Le Domaine de Grosbois héberge quotidiennement les chevaux trotteurs à l’entraînement. Pour la sécurité de tous, les consignes suivantes s’appliquent dès le franchissement des grilles :',
      en: 'Domaine de Grosbois is a working training centre for trotting horses. For everyone’s safety, the following rules apply upon entry:',
    },
    rules: [
      {
        fr: 'Ouverture et entrée dans le domaine après contrôle d’identité par le gardien.',
        en: 'Gate opening and entry into the estate after an identity check by the gatekeeper.',
      },
      {
        fr: 'Limitation de vitesse à 50 km/h dans toute l’enceinte du domaine.',
        en: 'Speed limit of 50 km/h throughout the estate.',
      },
      {
        fr: 'Priorité absolue aux chevaux à tout moment.',
        en: 'Horses have priority at all times.',
      },
      {
        fr: 'Interdiction de rouler ou de stationner sur les allées cavalières (en sable / sablonnées).',
        en: 'Do not drive or park on the sanded horse tracks and bridleways.',
      },
      {
        fr: 'Éviter les déplacements à pied à proximité ou sur les allées réservées aux chevaux.',
        en: 'Avoid walking on or near the lanes reserved for horses.',
      },
      {
        fr: 'Ne pas s’approcher des chevaux ni les toucher.',
        en: 'Do not approach or touch the horses.',
      },
      {
        fr: 'Interdiction de pénétrer dans les bois et la forêt, strictement réservés aux chevaux.',
        en: 'Do not enter the woods and forest, strictly reserved for horses.',
      },
      {
        fr: 'Rester à l’extérieur des clôtures qui entourent les pistes d’entraînement (certaines allées sont signalées « interdit au public »).',
        en: 'Stay outside the fences surrounding the training tracks (certain lanes are marked “closed to the public”).',
      },
    ],
  },
  contacts: {
    eyebrow: {
      fr: 'Contactez-nous',
      en: 'Contact us',
    },
    title: {
      fr: 'Coordonnées selon votre demande',
      en: 'Contacts by enquiry type',
    },
    lead: {
      fr: 'Retrouvez les coordonnées directes de nos équipes selon la nature de votre projet au Domaine de Grosbois.',
      en: 'Reach the dedicated team at Domaine de Grosbois according to your enquiry.',
    },
    addressesTitle: {
      fr: 'Nos adresses',
      en: 'Addresses',
    },
    addresses: [
      {
        role: { fr: 'Accès routier et GPS (visiteurs, livraisons, autocars)', en: 'Road & GPS entrance (visitors, coaches)' },
        lines: ['46 avenue de Grosbois', '94440 Marolles-en-Brie'],
      },
      {
        role: { fr: 'Adresse postale et administrative', en: 'Postal & administrative address' },
        lines: [
          'Régie SECF de Grosbois — Domaine de Grosbois',
          'Cour des Communs, 94470 Boissy-Saint-Léger',
        ],
      },
    ],
    channels: [
      {
        scope: {
          fr: 'Séminaires, réceptions & privatisation au Domaine',
          en: 'Seminars, receptions & venue hire at the Estate',
        },
        phoneDisplay: '01 49 77 15 22/24',
        phones: [
          { display: '01 49 77 15 22', href: 'tel:+33149771522' },
          { display: '01 49 77 15 24', href: 'tel:+33149771524' },
        ],
        email: 'events.grosbois@letrot.com',
        website: 'www.domainedegrosbois.com',
        ctaLabel: { fr: 'Confiez-nous votre projet', en: 'Request an event quote' },
        ctaHref: '/privatiser/demande-de-devis/',
      },
      {
        scope: {
          fr: 'Visites guidées groupes',
          en: 'Group guided tours',
        },
        contactName: 'Vanessa Lecuyer',
        phoneDisplay: '01 49 77 15 24',
        phones: [{ display: '01 49 77 15 24', href: 'tel:+33149771524' }],
        email: 'vanessa.lecuyer@letrot.com',
        ctaLabel: { fr: 'Réserver une visite de groupe', en: 'Book a group tour' },
        ctaHref: '/visiter/reserver/?type=visite-groupe',
      },
    ],
    hippodromesNote: {
      badge: {
        fr: 'Hippodromes LeTROT Entreprises',
        en: 'LeTROT Entreprises Racecourses',
      },
      title: {
        fr: 'Événements sur les hippodromes (Vincennes, Enghien, Caen, Cabourg)',
        en: 'Events at LeTROT racecourses (Vincennes, Enghien, Caen, Cabourg)',
      },
      text: {
        fr: 'Pour vos événements organisés sur les hippodromes de la Société du Trotteur Français (offres sur-mesure, 1 interlocuteur unique, devis en moins de 24 h), une équipe dédiée vous répond sur une ligne distincte du Domaine de Grosbois :',
        en: 'For corporate events hosted at Société du Trotteur Français racecourses (tailor-made offers, 1 dedicated contact, quote in under 24h), a separate team is available:',
      },
      phoneDisplay: '01 49 77 20 24',
      phoneHref: 'tel:+33149772024',
      externalUrl: 'https://entreprises.letrot.com/',
      externalLabel: 'entreprises.letrot.com',
    },
  },
  planSection: {
    eyebrow: {
      fr: 'Se repérer',
      en: 'Orientation',
    },
    title: {
      fr: 'Plan d’accès et pôles événementiels',
      en: 'Access map & event venues',
    },
    text: {
      fr: 'Quatre pôles bâtis structurent l’accueil des événements à proximité des zones de stationnement :',
      en: 'Four main areas welcome events near the designated parking zones:',
    },
    legend: [
      { color: '#d97724', label: { fr: 'L’Orangerie', en: 'The Orangery' } },
      { color: '#7c1d26', label: { fr: 'Le Château et le Musée du Trot', en: 'The Castle & Trotting Museum' } },
      { color: '#b8332a', label: { fr: 'L’Espace affaires', en: 'The Business Centre' } },
      { color: '#6b4c35', label: { fr: 'Le Manège couvert', en: 'The Covered Riding Hall' } },
    ],
  },
};

/* ============================================================================
 * 2. PRESTATIONS — /privatiser/prestations/
 * ========================================================================== */

export interface StudyFormula {
  id: string;
  name: Bilingual;
  badge?: Bilingual;
  prices: {
    amount: Bilingual;
    context?: Bilingual;
  }[];
  room: Bilingual;
  meal: Bilingual;
  extraNote?: Bilingual;
}

export const prestationsData = {
  eyebrow: {
    fr: 'Nos prestations, votre satisfaction',
    en: 'Our services, your satisfaction',
  },
  title: {
    fr: 'Prestations : journées d’étude & instants gourmands',
    en: 'Services: study days & gourmet breaks',
  },
  lead: {
    fr: 'Le Domaine de Grosbois organise votre évènement : pauses café, intermèdes gourmands, déjeuners, encadrement logistique et technique, activités ludiques et sportives. Confiez-nous votre projet ! Nos équipes vous apportent les meilleures solutions pour votre satisfaction.',
    en: 'Domaine de Grosbois organises your event: coffee breaks, gourmet interludes, lunches, technical and logistical support, and sporting or cultural activities. Entrust us with your project.',
  },
  anchors: {
    formules: { fr: 'Journées d’étude', en: 'Study-day packages' },
    conditions: { fr: 'Modalités & tarifs', en: 'Terms & pricing' },
    gourmands: { fr: 'Instants gourmands', en: 'Gourmet moments' },
  },
  studyDays: {
    eyebrow: {
      fr: 'Nos formules — de 15 à 200 personnes',
      en: 'Packages — 15 to 200 guests',
    },
    title: {
      fr: 'Nos journées d’étude',
      en: 'Study-day packages',
    },
    lead: {
      fr: 'Vous êtes de 15 à 200 personnes, nous vous proposons une offre de séminaire clef en main. Profitez pleinement du lieu et laissez nos équipes et prestataires s’occuper du reste.',
      en: 'For 15 to 200 guests, we offer turnkey seminar packages. Make the most of the estate while our teams and partners handle every detail.',
    },
    includedTitle: {
      fr: 'Inclus dans chacune des quatre formules',
      en: 'Included in all four packages',
    },
    includedItems: [
      {
        fr: 'Rendez-vous à 8 h 30 avec votre event manager',
        en: '8:30 am welcome meeting with your event manager',
      },
      {
        fr: 'Accueil café et viennoiseries',
        en: 'Morning coffee and pastries',
      },
      {
        fr: 'Salle équipée mise à disposition de 8 h 30 à 17 h 30 (au musée pour la formule Prestige)',
        en: 'Equipped meeting room from 8:30 am to 5:30 pm (in the museum for the Prestige package)',
      },
      {
        fr: 'Repas selon la formule retenue',
        en: 'Lunch according to the selected package',
      },
      {
        fr: 'Visite du musée du Trot (en visite libre ou sur réservation préalable selon l’espace)',
        en: 'Visit to the Trotting Museum (self-guided or by prior reservation depending on the venue)',
      },
    ],
    formulas: [
      {
        id: 'express',
        name: { fr: 'Formule Express', en: 'Express Package' },
        prices: [
          {
            amount: { fr: 'dès 105 € HT / pers.', en: 'from €105 excl. VAT / person' },
          },
        ],
        room: { fr: 'Salle de séminaire équipée (8 h 30 – 17 h 30)', en: 'Equipped seminar room (8:30 am – 5:30 pm)' },
        meal: { fr: 'Plateau-repas', en: 'Meal tray' },
      },
      {
        id: 'cocktail',
        name: { fr: 'Formule Cocktail', en: 'Cocktail Package' },
        prices: [
          {
            amount: { fr: 'dès 125 € HT / pers.', en: 'from €125 excl. VAT / person' },
            context: {
              fr: 'Espace affaires & Orangerie',
              en: 'Business Centre & Orangery',
            },
          },
          {
            amount: { fr: 'dès 139 € HT / pers.', en: 'from €139 excl. VAT / person' },
            context: {
              fr: 'Espaces du Musée du Trot',
              en: 'Trotting Museum spaces',
            },
          },
        ],
        room: { fr: 'Salle de séminaire équipée (8 h 30 – 17 h 30)', en: 'Equipped seminar room (8:30 am – 5:30 pm)' },
        meal: {
          fr: 'Cocktail déjeunatoire',
          en: 'Standing cocktail lunch',
        },
      },
      {
        id: 'banquet',
        name: { fr: 'Formule Banquet', en: 'Banquet Package' },
        prices: [
          {
            amount: { fr: 'dès 135 € HT / pers.', en: 'from €135 excl. VAT / person' },
            context: {
              fr: 'Espace affaires & Orangerie',
              en: 'Business Centre & Orangery',
            },
          },
          {
            amount: { fr: 'dès 149 € HT / pers.', en: 'from €149 excl. VAT / person' },
            context: {
              fr: 'Espaces du Musée du Trot',
              en: 'Trotting Museum spaces',
            },
          },
        ],
        room: { fr: 'Salle de séminaire équipée (8 h 30 – 17 h 30)', en: 'Equipped seminar room (8:30 am – 5:30 pm)' },
        meal: { fr: 'Repas servi à table', en: 'Seated lunch' },
      },
      {
        id: 'prestige',
        name: { fr: 'Formule Prestige', en: 'Prestige Package' },
        badge: { fr: 'Comités de direction', en: 'Executive committees' },
        prices: [
          {
            amount: { fr: 'dès 155 € HT / pers.', en: 'from €155 excl. VAT / person' },
          },
        ],
        room: { fr: 'Salle équipée au musée (8 h 30 – 17 h 30)', en: 'Equipped room inside the museum (8:30 am – 5:30 pm)' },
        meal: { fr: 'Déjeuner gastronomique ou plateau Prémium', en: 'Gourmet lunch or Premium tray' },
        extraNote: {
          fr: 'Conçue pour les comités de direction. En option : dîner de gala au château à un tarif préférentiel.',
          en: 'Designed for executive committees. Optional gala dinner at the castle at a preferential rate.',
        },
      },
    ] satisfies StudyFormula[],
    conditionsTitle: {
      fr: 'Modalités et conditions tarifaires',
      en: 'Terms & pricing conditions',
    },
    conditions: [
      {
        label: { fr: 'Minimums de participants selon l’espace', en: 'Minimum guests by venue' },
        text: {
          fr: 'Minimum de 20 personnes à l’Espace affaires et de 80 personnes (ou forfait équivalent) à l’Orangerie.',
          en: 'Minimum of 20 guests at the Business Centre and 80 guests (or equivalent package) at the Orangery.',
        },
      },
      {
        label: { fr: 'Réunions au Musée du Trot', en: 'Meetings inside the Trotting Museum' },
        text: {
          fr: 'Pour vos réunions dans les espaces du musée du Trot (rez-de-chaussée du château), prévoir un supplément de + 20 € HT par personne, ou les tarifs dédiés Musée de 139 € HT (Cocktail) et 149 € HT (Banquet).',
          en: 'For meetings held inside the Trotting Museum spaces on the ground floor of the castle, a +€20 excl. VAT supplement per person applies, or dedicated Museum rates of €139 excl. VAT (Cocktail) and €149 excl. VAT (Banquet).',
        },
      },
      {
        label: { fr: 'Heure supplémentaire', en: 'Additional hour' },
        text: {
          fr: 'Au-delà de la mise à disposition de 8 h 30 à 17 h 30, l’heure supplémentaire est facturée 75 €.',
          en: 'Beyond the standard 8:30 am – 5:30 pm slot, each additional hour is billed at €75.',
        },
      },
      {
        label: { fr: 'Expression des prix', en: 'Tax basis' },
        text: {
          fr: 'L’ensemble des formules séminaires est exprimé hors taxes (HT, TVA à 20 %).',
          en: 'All seminar package prices are stated excluding VAT (20% VAT applicable).',
        },
      },
    ],
  },
  gourmetMoments: {
    eyebrow: {
      fr: 'Restauration événementielle',
      en: 'Event catering',
    },
    title: {
      fr: 'Nos instants gourmands',
      en: 'Our gourmet moments',
    },
    lead: {
      fr: 'De la petite collation au festin de roi, faites confiance à notre sélection de traiteurs, chefs étoilés et boulangers pour agrémenter savoureusement votre évènement. Nous privilégions des maîtres artisans et prestataires locaux que nous sélectionnons sur la qualité de leurs produits et la fiabilité de leurs services.',
      en: 'From a light break to a royal banquet, rely on our selection of caterers, Michelin-starred chefs and local bakers chosen for the quality of their produce and the reliability of their service.',
    },
    items: [
      {
        id: 'cafe-gourmand',
        name: { fr: 'Café gourmand', en: 'Gourmet coffee break' },
        price: { fr: 'dès 15 € HT / pers.', en: 'from €15 excl. VAT / person' },
        description: {
          fr: 'Vous souhaitez faire un petit break entre deux séances de travail ou simplement prévoir un intermède gourmand et convivial pour votre groupe. Nous avons sélectionné pour vous le meilleur boulanger local.',
          en: 'Ideal for a break between two working sessions or a convivial gourmet interlude for your group, prepared with our selected local baker.',
        },
        details: {
          fr: 'Comprend : café ou thé, eau minérale, jus de fruits, 2 mini viennoiseries le matin, 2 pâtisseries l’après-midi.',
          en: 'Includes: coffee or tea, mineral water, fruit juice, 2 mini pastries in the morning, 2 sweet pastries in the afternoon.',
        },
      },
      {
        id: 'dejeuner-gastronomique',
        name: { fr: 'Déjeuner gastronomique', en: 'Gourmet lunch' },
        price: { fr: 'dès 50 € HT / pers.', en: 'from €50 excl. VAT / person' },
        description: {
          fr: 'Vous souhaitez faire de votre pause déjeuner un moment de détente à la fois convivial, savoureux et équilibré.',
          en: 'Turn your lunch break into a relaxing, convivial, flavourful and balanced moment.',
        },
        details: {
          fr: 'Format au choix : cocktail déjeunatoire ou repas servi à table.',
          en: 'Format: standing cocktail lunch or seated meal.',
        },
      },
      {
        id: 'diner-chateau',
        name: { fr: 'Dîner de château', en: 'Castle gala dinner' },
        price: { fr: 'dès 390 € HT / pers.', en: 'from €390 excl. VAT / person' },
        description: {
          fr: 'Passez une soirée inoubliable et savourez un menu de légende.',
          en: 'Spend an unforgettable evening and savour a legendary menu.',
        },
        details: {
          fr: 'Servi dans le salon de danse du château : entrée, plat, dessert, service à table.',
          en: 'Served in the castle ballroom (salon de danse): starter, main course, dessert, table service.',
        },
      },
    ],
    minimumNotice: {
      fr: 'Ces tarifs « dès » sont exprimés hors taxes (HT) et calculés sur la base d’un minimum de convives précisé sur devis selon la prestation retenue.',
      en: 'These “from” prices (excl. VAT) apply to a minimum number of guests confirmed upon quotation.',
    },
  },
  ctaBanner: {
    title: { fr: 'Confiez-nous votre projet !', en: 'Entrust us with your project!' },
    text: {
      fr: 'Journée d’étude clef en main ou réception sur mesure : nos équipes établissent votre proposition selon vos effectifs et vos espaces.',
      en: 'Turnkey study day or bespoke reception: our team prepares a tailored proposal for your group size and preferred venue.',
    },
    primary: { fr: 'Confiez-nous votre projet', en: 'Request a quote' },
    secondary: { fr: 'Découvrir nos activités', en: 'Explore our activities' },
  },
};

/* ============================================================================
 * 3. DÉCOUVRIR > LE CENTRE D'ENTRAÎNEMENT (+ ACTIVITÉS INTÉGRÉES)
 *    Route : /decouvrir/centre-d-entrainement/
 * ========================================================================== */

export interface ActivityCardItem {
  id: string;
  category: 'hippique' | 'nature';
  eyebrow: Bilingual;
  title: Bilingual;
  price: Bilingual;
  duration?: Bilingual;
  threshold?: Bilingual;
  description: Bilingual;
  groupRateNote?: Bilingual;
  groupLinkLabel?: Bilingual;
  quoteCta?: Bilingual;
}

export const centreEntrainementData = {
  eyebrow: {
    fr: 'Découvrir le Domaine',
    en: 'Discover the Estate',
  },
  title: {
    fr: 'Le centre d’entraînement de Grosbois',
    en: 'The Grosbois training centre',
  },
  lead: {
    fr: 'Pénétrez dans un domaine privé de 400 hectares, un site confidentiel et découvrez les coulisses des plus grandes courses au trot mais aussi un lieu chargé d’histoire et d’émotions à seulement 20 kilomètres de Paris.',
    en: 'Step inside a confidential 400-hectare private estate and discover behind the scenes of the greatest trotting races, steeped in history just 20 kilometres from Paris.',
  },
  anchors: {
    presentation: { fr: 'Le centre d’entraînement', en: 'The training centre' },
    hippiques: { fr: 'Activités hippiques', en: 'Equestrian activities' },
    nature: { fr: 'Nature & patrimoine', en: 'Nature & heritage' },
    consignes: { fr: 'Venir sur le centre', en: 'Visiting rules' },
  },
  presentation: {
    eyebrow: { fr: 'Depuis 1962', en: 'Since 1962' },
    title: { fr: 'Un site unique dédié aux trotteurs', en: 'A unique facility dedicated to trotters' },
    body: {
      fr: 'Acquis en 1962, le Domaine de Grosbois est transformé en centre d’entraînement de chevaux trotteurs et garantit à l’année un vivier de partants pour les courses de Vincennes. Il dispose à cet effet d’infrastructures et de services de pointe dédiés aux trotteurs : 4 pistes de vitesse, 40 km d’allées cavalières, un manège couvert, une clinique vétérinaire et un centre de formation. Il peut ainsi accueillir jusqu’à 1 500 chevaux pendant le Meeting d’Hiver et plus de 70 entraîneurs y vivent et y travaillent tous les jours pour assurer un spectacle de qualité.',
      en: 'Acquired in 1962, Domaine de Grosbois was transformed into a training centre for trotting horses, supplying runners year-round for the Vincennes races. It features state-of-the-art equine facilities: 4 speed tracks, 40 km of bridleways, a covered riding hall, an equine veterinary clinic and a training school. Up to 1,500 horses are stabled here during the Winter Meeting, with over 70 trainers living and working on site every day.',
    },
    highlights: [
      { value: '400 ha', label: { fr: 'Domaine privé à 20 km de Paris', en: 'Private estate 20 km from Paris' } },
      { value: '1 500', label: { fr: 'Chevaux accueillis pendant le Meeting d’Hiver', en: 'Horses during the Winter Meeting' } },
      { value: '+ 70', label: { fr: 'Entraîneurs présents au quotidien', en: 'Trainers living & working on site' } },
      { value: '40 km', label: { fr: 'D’allées cavalières & 4 pistes de vitesse', en: 'Of bridleways & 4 speed tracks' } },
    ],
    facilitiesTitle: {
      fr: 'Infrastructures et services du centre',
      en: 'Training facilities & services',
    },
    facilities: [
      { fr: '4 pistes de vitesse', en: '4 speed tracks' },
      { fr: '40 km d’allées cavalières', en: '40 km of bridleways' },
      { fr: 'Un manège couvert', en: 'A covered riding hall' },
      { fr: 'Une clinique vétérinaire', en: 'An equine veterinary clinic' },
      { fr: 'Un centre de formation', en: 'A professional training school' },
    ],
  },
  activitiesIntro: {
    eyebrow: {
      fr: 'Notre passion, votre divertissement',
      en: 'Our passion, your entertainment',
    },
    title: {
      fr: 'Activités hippiques, nature et patrimoine',
      en: 'Equestrian, nature & heritage activities',
    },
    lead: {
      fr: 'Le Domaine de Grosbois vous propose des animations adaptées pour faire de votre évènement une expérience unique, un moment riche en découvertes et en émotions. Avec son centre d’entraînement hippique, son manège couvert, son château et son parc de plus de 400 hectares, le Domaine de Grosbois dispose d’un riche potentiel d’activités tant en intérieur qu’en extérieur.',
      en: 'Domaine de Grosbois offers tailored activities to turn your event into a memorable experience. With its trotting training centre, covered riding hall, castle and 400-hectare park, the estate hosts a wide variety of indoor and outdoor experiences.',
    },
  },
  hippiqueSection: {
    eyebrow: { fr: 'Autour des trotteurs', en: 'Around the trotters' },
    title: { fr: 'Nos activités hippiques', en: 'Our equestrian activities' },
    lead: {
      fr: 'Pénétrez au paradis des trotteurs et profitez des nombreuses animations autour des chevaux pour agrémenter votre évènement !',
      en: 'Step into a trotting paradise and enrich your event with immersive horse-racing activities.',
    },
  },
  natureSection: {
    eyebrow: { fr: 'Château, parc & cohésion', en: 'Castle, parkland & team spirit' },
    title: { fr: 'Nos activités nature et patrimoine', en: 'Our nature & heritage activities' },
    lead: {
      fr: 'Profitez de notre offre d’activités ou faites-nous part de vos envies pour que nous donnions vie à vos idées. Notre équipe et nos prestataires sont là pour vous divertir.',
      en: 'Choose from our curated activities or share your wishes with our team and partners.',
    },
  },
  cards: [
    // --- 4 cartes hippiques ---
    {
      id: 'cafe-piste',
      category: 'hippique',
      eyebrow: { fr: 'Savourez Le TROT', en: 'Savour Le TROT' },
      title: { fr: 'Accueil café en bordure de piste', en: 'Trackside morning coffee' },
      price: { fr: '20 € HT / pers.', en: '€20 excl. VAT / person' },
      duration: { fr: '30 à 45 min', en: '30 to 45 min' },
      threshold: { fr: '15 personnes minimum — avec un guide', en: 'Minimum 15 guests — with a guide' },
      description: {
        fr: 'Dégustez votre café en assistant à l’entraînement des trotteurs au bord de la grande piste. Vous pourrez observer les champions ainsi que les plus grands drivers en pleine action et découvrir grâce à votre guide les ingrédients du succès.',
        en: 'Enjoy your morning coffee while watching trotters train along the main track. Observe champions and top drivers in action as your guide shares the keys to racing success.',
      },
    },
    {
      id: 'visite-centre',
      category: 'hippique',
      eyebrow: { fr: 'Découvrez Le TROT', en: 'Discover Le TROT' },
      title: { fr: 'Visite du centre d’entraînement', en: 'Training centre tour' },
      price: { fr: 'Forfait séminaire : 550 € HT', en: 'Seminar flat rate: €550 excl. VAT' },
      duration: { fr: '1 h à 1 h 30', en: '1 hr to 1 hr 30' },
      threshold: {
        fr: 'Avec 1 guide, hors transport',
        en: 'With 1 guide, transport excluded',
      },
      description: {
        fr: 'Parcourez ce vaste domaine privé lors d’une excursion dans les coulisses des plus grandes courses. Votre guide vous fera découvrir les principales infrastructures d’entraînement telles que le manège ou la piste couverte et le fonctionnement de ce site unique en France.',
        en: 'Explore this vast private estate behind the scenes of major trotting races. Your guide introduces key training facilities such as the riding hall or indoor track and how this unique site operates.',
      },
      groupRateNote: {
        fr: 'Pour les groupes adultes en autocar (20 à 60 personnes) : 10 € TTC / pers. + 175 € TTC de guidage (ou Pass combiné à 18 € TTC / pers.).',
        en: 'For adult groups arriving by coach (20–60 people): €10 incl. VAT / person + €175 incl. VAT guide fee (or Combined Pass at €18 incl. VAT / person).',
      },
      groupLinkLabel: {
        fr: 'Voir les visites guidées groupes',
        en: 'View group guided tours',
      },
    },
    {
      id: 'rencontre-pro',
      category: 'hippique',
      eyebrow: { fr: 'Infiltrez Le TROT', en: 'Go inside Le TROT' },
      title: { fr: 'Rencontre avec un professionnel', en: 'Meet a racing professional' },
      price: { fr: 'Forfait 550 € HT', en: '€550 excl. VAT flat rate' },
      duration: { fr: '45 min à 1 h', en: '45 min to 1 hr' },
      threshold: {
        fr: 'Clinique vétérinaire ou écurie de course',
        en: 'Veterinary clinic or racing stable',
      },
      description: {
        fr: 'Partez à la rencontre d’un professionnel du domaine et pénétrez au cœur de son activité. Il vous dévoilera sa pratique, ses équipements. Qu’il s’agisse de la clinique vétérinaire ou d’une écurie de course, le cheval sera au centre de toutes les attentions.',
        en: 'Meet an on-site professional at the heart of their daily work and equipment—whether inside the equine veterinary clinic or a racing stable.',
      },
    },
    {
      id: 'bapteme-roadcar',
      category: 'hippique',
      eyebrow: { fr: 'Expérimentez Le TROT', en: 'Experience Le TROT' },
      title: { fr: 'Baptême de roadcar', en: 'Roadcar ride experience' },
      price: { fr: '120 € HT / pers.', en: '€120 excl. VAT / person' },
      duration: { fr: '45 min à 1 h', en: '45 min to 1 hr' },
      threshold: { fr: 'Dès 15 personnes', en: 'From 15 guests' },
      description: {
        fr: 'Revêtez l’équipement et entrez dans la peau d’un driver professionnel. Encadré par un professionnel, vous préparez et attelez votre trotteur pour sa séance d’entraînement quotidienne. Une balade sensationnelle au milieu des cracks et des drivers de renom.',
        en: 'Put on the gear and step into the shoes of a professional driver. Supervised by a pro, help harness a trotter for its daily training session alongside champion horses and drivers.',
      },
    },

    // --- 4 cartes nature et patrimoine ---
    {
      id: 'visite-chateau-musee',
      category: 'nature',
      eyebrow: { fr: 'Découvrez L’Histoire', en: 'Discover History' },
      title: { fr: 'Visite privative château et musée du trot', en: 'Private tour of the castle & Trotting Museum' },
      price: { fr: 'Forfait séminaire : 550 € HT', en: 'Seminar flat rate: €550 excl. VAT' },
      duration: { fr: '1 h 30 à 2 h', en: '1 hr 30 to 2 hrs' },
      threshold: {
        fr: '30 personnes maximum — avec 1 guide',
        en: 'Maximum 30 guests — with 1 guide',
      },
      description: {
        fr: 'Venez découvrir les trésors inestimables du Château de Grosbois. À la suite de votre guide, entrez dans la demeure des princes de Wagram et parcourez, de salon en salon, plus de quatre siècles d’histoire de France, d’Henri IV à nos jours.',
        en: 'Discover the priceless treasures of Grosbois Castle. Follow your guide into the residence of the Princes of Wagram and walk from salon to salon through four centuries of French history, from Henry IV to today.',
      },
      groupRateNote: {
        fr: 'Pour les groupes constitués (20 à 30 personnes) : 10 € TTC / pers. + 190 € TTC de guidage, avec accès libre au musée (ou Pass combiné à 18 € TTC / pers.).',
        en: 'For adult groups (20–30 people): €10 incl. VAT / person + €190 incl. VAT guide fee with self-guided museum access (or Combined Pass at €18 incl. VAT / person).',
      },
      groupLinkLabel: {
        fr: 'Voir les visites guidées groupes',
        en: 'View group guided tours',
      },
    },
    {
      id: 'enquete-chateau',
      category: 'nature',
      eyebrow: { fr: 'Vivez L’Histoire', en: 'Live History' },
      title: { fr: 'Le château mène l’enquête...', en: 'Murder mystery at the castle' },
      price: { fr: 'Devis sur demande', en: 'Quote on request' },
      threshold: {
        fr: 'Avec un comédien en costume',
        en: 'With a costumed actor',
      },
      description: {
        fr: 'Accompagnés d’un comédien en costume, vous arpenterez les pièces du château. Entre comédie et enquête, vous vivrez comme jamais la découverte d’un lieu d’histoire. Vous vous plongerez dans une affaire criminelle afin de rendre votre verdict : alors accident, suicide ou meurtre… à vous de trancher.',
        en: 'Guided by a costumed actor, explore the rooms of the castle in an interactive period mystery. Investigate the case and deliver your verdict: accident, suicide or murder?',
      },
      quoteCta: { fr: 'Devis sur demande', en: 'Quote on request' },
    },
    {
      id: 'visite-nature',
      category: 'nature',
      eyebrow: { fr: 'Explorez La Nature', en: 'Explore Nature' },
      title: { fr: 'Visite nature et découverte', en: 'Nature & discovery walk' },
      price: { fr: 'Forfait 550 € HT', en: '€550 excl. VAT flat rate' },
      duration: {
        fr: 'Environ 1 h (parcours découverte) ou 1 h 30 à 2 h',
        en: 'Approx. 1 hr or 1 hr 30 to 2 hrs',
      },
      threshold: {
        fr: 'Avec un guide',
        en: 'With a guide',
      },
      description: {
        fr: 'Faites le plein d’air pur et partez pour une excursion pédestre d’environ une heure. Votre guide vous initiera à l’observation de la faune et de la flore, lors d’un cheminement contemplatif et participatif autour des milieux humides, des prairies, de la forêt et des paddocks.',
        en: 'Head out for a guided walk of about one hour to observe local flora and fauna across wetlands, meadows, forest and paddocks.',
      },
    },
    {
      id: 'coaching-equin',
      category: 'nature',
      eyebrow: { fr: 'Pensez cheval', en: 'Equine insight' },
      title: { fr: 'Coaching équin', en: 'Equine coaching & team-building' },
      price: { fr: 'Devis sur demande', en: 'Quote on request' },
      threshold: {
        fr: 'Encadré par des professionnels qualifiés',
        en: 'Led by qualified professionals',
      },
      description: {
        fr: 'Miroir des émotions humaines, le cheval est un outil remarquable tant en coaching personnalisé qu’en teambuilding. Ces séances sont conçues comme des challenges sportifs avec une succession d’épreuves et sont encadrées par des professionnels qualifiés.',
        en: 'Reflecting human emotions, the horse is a remarkable partner for individual coaching and team-building, structured as sporting challenges led by qualified professionals.',
      },
      quoteCta: { fr: 'Devis sur demande', en: 'Quote on request' },
    },
  ] satisfies ActivityCardItem[],
  visitingRules: {
    eyebrow: { fr: 'Sécurité sur le domaine', en: 'On-site safety' },
    title: { fr: 'Respecter la vie du centre d’entraînement', en: 'Respecting an active training centre' },
    lead: {
      fr: 'L’accès au centre d’entraînement s’effectue sur réservation ou invitation, après contrôle d’identité au poste de garde.',
      en: 'Access to the training centre is by prior booking or invitation, following an identity check at the gatehouse.',
    },
    rules: [
      { fr: 'Vitesse limitée à 50 km/h et priorité absolue aux chevaux.', en: '50 km/h speed limit and absolute priority to horses.' },
      { fr: 'Stationnement et circulation interdits sur les allées cavalières sablonnées.', en: 'No driving or parking on sanded bridleways.' },
      { fr: 'Interdiction de pénétrer dans les bois et à l’intérieur des clôtures des pistes.', en: 'Woods and fenced training tracks are strictly reserved for horses.' },
      { fr: 'Ne pas s’approcher des chevaux ni les toucher.', en: 'Do not approach or touch the horses.' },
    ],
    moreLinkLabel: {
      fr: 'Consulter les itinéraires et toutes les consignes d’accès',
      en: 'View directions & full access rules',
    },
  },
  ctaBanner: {
    title: { fr: 'Organiser une visite ou une animation', en: 'Plan a tour or corporate activity' },
    text: {
      fr: 'En séminaire d’entreprise ou en visite guidée de groupe, nos équipes vous accompagnent au cœur du Domaine de Grosbois.',
      en: 'Whether for a corporate seminar or an adult group tour, our teams welcome you to Domaine de Grosbois.',
    },
    primary: { fr: 'Confiez-nous votre projet', en: 'Entrust us with your project' },
    secondary: { fr: 'Visites guidées groupes', en: 'Group guided tours' },
  },
};

/* ============================================================================
 * 4. VISITES GUIDÉES GROUPES — /visiter/groupes/
 * ========================================================================== */

export const visitesGroupesData = {
  eyebrow: {
    fr: 'Groupes adultes sur réservation',
    en: 'Pre-booked adult groups',
  },
  title: {
    fr: 'Visites guidées groupes',
    en: 'Group guided tours',
  },
  lead: {
    fr: 'Trois formules sur réservation pour les groupes constitués à partir de 20 personnes : centre d’entraînement, château avec visite libre du musée du Trot, ou pass combinant les deux visites.',
    en: 'Three pre-booked tour options for groups of 20 or more: the training centre, the castle with self-guided access to the Trotting Museum, or the combined pass.',
  },
  anchors: {
    offres: { fr: 'Les trois offres', en: 'The three tours' },
    options: { fr: 'Options gourmandes', en: 'Refreshment options' },
    seminaires: { fr: 'Format séminaire', en: 'Corporate seminars' },
    contact: { fr: 'Contact & réservation', en: 'Contact & booking' },
  },
  offers: {
    centre: {
      badge: { fr: 'Offre 1', en: 'Option 1' },
      title: { fr: 'Visite guidée du centre d’entraînement', en: 'Guided tour of the training centre' },
      description: {
        fr: 'Parcourez ce vaste domaine privé lors d’une excursion dans les coulisses des plus grandes courses. Votre guide vous fera découvrir les principales infrastructures d’entraînement telles que le manège ou la piste couverte et le fonctionnement de ce site unique en France.',
        en: 'Explore this vast private estate behind the scenes of the greatest trotting races. Your guide shows you key training facilities such as the riding hall or indoor track and explains how this unique French site operates.',
      },
      details: [
        {
          label: { fr: 'Créneaux', en: 'Schedule' },
          value: {
            fr: 'Du lundi au samedi, de préférence le matin (9 h – 12 h)',
            en: 'Monday to Saturday, preferably in the morning (9:00 am – 12:00 pm)',
          },
        },
        {
          label: { fr: 'Durée', en: 'Duration' },
          value: { fr: '1 h 30 avec plusieurs arrêts', en: '1 hr 30 with several stops' },
        },
        {
          label: { fr: 'Effectif', en: 'Group size' },
          value: {
            fr: 'Groupe de 20 à 60 personnes (ou forfait équivalent ; prévoir un guide supplémentaire au-delà de 30 personnes)',
            en: '20 to 60 people (or equivalent flat fee; additional guide required above 30 people)',
          },
        },
        {
          label: { fr: 'Transport & équipement requis', en: 'Required transport & equipment' },
          value: {
            fr: 'Disposer d’un car / autocar, avec 1 place et 1 micro pour le guide',
            en: 'Group must come with a coach, providing 1 seat and 1 microphone for the guide',
          },
        },
      ],
      pricing: {
        entry: { fr: '10 € TTC / pers. (droit d’entrée)', en: '€10 incl. VAT / person (admission)' },
        guide: { fr: '+ 175 € TTC de frais de guidage', en: '+ €175 incl. VAT guide fee' },
        note: {
          fr: 'Option sur réservation : accueil café, viennoiseries à 18 € TTC / pers. (selon disponibilité, lieu d’accueil à définir).',
          en: 'Optional: welcome coffee & pastries at €18 incl. VAT / person (subject to availability, location to be defined).',
        },
      },
    },
    chateau: {
      badge: { fr: 'Offre 2', en: 'Option 2' },
      title: { fr: 'Visite guidée du château', en: 'Guided tour of the castle' },
      description: {
        fr: 'Venez découvrir les trésors inestimables du Château de Grosbois. À la suite de votre guide, entrez dans la demeure des princes de Wagram et parcourez, de salon en salon, plus de quatre siècles d’histoire de France, d’Henri IV à nos jours.',
        en: 'Discover the priceless treasures of Grosbois Castle. Follow your guide into the home of the Princes of Wagram and walk from salon to salon through more than four centuries of French history, from Henry IV to the present day.',
      },
      details: [
        {
          label: { fr: 'Musée inclus', en: 'Museum included' },
          value: {
            fr: 'Accès en visite libre au Musée du Trot',
            en: 'Self-guided access to the Trotting Museum',
          },
        },
        {
          label: { fr: 'Créneaux', en: 'Schedule' },
          value: {
            fr: 'Du lundi au samedi, entre 10 h et 17 h',
            en: 'Monday to Saturday, between 10:00 am and 5:00 pm',
          },
        },
        {
          label: { fr: 'Durée', en: 'Duration' },
          value: {
            fr: '1 h de visite du château + 20 à 30 min de visite libre du Musée du Trot',
            en: '1 hr guided castle tour + 20 to 30 min self-guided visit of the Trotting Museum',
          },
        },
        {
          label: { fr: 'Effectif', en: 'Group size' },
          value: {
            fr: 'Groupe de 20 à 30 personnes (ou forfait équivalent ; guide supplémentaire au-delà de 30 personnes)',
            en: '20 to 30 people (or equivalent flat fee; additional guide above 30 people)',
          },
        },
      ],
      pricing: {
        entry: {
          fr: '10 € TTC / pers. (droit d’entrée)',
          en: '€10 incl. VAT / person (admission)',
        },
        guide: {
          fr: '+ 190 € TTC de frais de guidage par visite',
          en: '+ €190 incl. VAT guide fee per tour',
        },
        note: {
          fr: 'Options sur réservation : accueil café, viennoiseries (18 € TTC / pers.) ou pause sucrée, pâtisseries (18 € TTC / pers.), selon disponibilité des prestataires et des lieux.',
          en: 'Optional: welcome coffee & pastries (€18 incl. VAT / person) or sweet pastry break (€18 incl. VAT / person), subject to availability.',
        },
      },
    },
    pass: {
      badge: { fr: 'Offre combinée', en: 'Combined Pass' },
      title: {
        fr: 'Pass centre d’entraînement + château',
        en: 'Combined Pass: training centre + castle',
      },
      details: [
        {
          label: { fr: 'Effectif', en: 'Group size' },
          value: {
            fr: 'Minimum 20 personnes',
            en: 'Minimum 20 people',
          },
        },
        {
          label: { fr: 'Transport & équipement requis', en: 'Required transport & equipment' },
          value: {
            fr: 'Disposer d’un autocar, avec 1 place et 1 micro pour le guide',
            en: 'Coach required, providing 1 seat and 1 microphone for the guide',
          },
        },
        {
          label: { fr: 'Durée', en: 'Duration' },
          value: {
            fr: '3 h',
            en: '3 hrs',
          },
        },
      ],
      pricing: {
        entry: { fr: '18 € TTC / pers. (droit d’entrée)', en: '€18 incl. VAT / person (admission)' },
        guide: {
          fr: '+ 175 € TTC et + 190 € TTC de frais de guidage*',
          en: '+ €175 incl. VAT and + €190 incl. VAT guide fees*',
        },
        asterisk: {
          fr: '* Par groupe de 30 personnes.',
          en: '* Per group of 30 people.',
        },
      },
    },
  },
  options: {
    eyebrow: { fr: 'Pauses sur réservation', en: 'Optional refreshments' },
    title: { fr: 'Options d’accueil et pause gourmande', en: 'Welcome coffee & sweet break options' },
    items: [
      {
        name: { fr: 'Accueil café, viennoiseries', en: 'Welcome coffee & pastries' },
        price: { fr: '18 € TTC / pers.', en: '€18 incl. VAT / person' },
        scope: {
          fr: 'Proposé sur les trois formules (visite du centre, visite du château, pass).',
          en: 'Available across all three tour options (training centre, castle, combined pass).',
        },
      },
      {
        name: { fr: 'Pause sucrée, pâtisseries', en: 'Sweet pastry break' },
        price: { fr: '18 € TTC / pers.', en: '€18 incl. VAT / person' },
        scope: {
          fr: 'Proposée avec la visite du château et le pass centre + château.',
          en: 'Available with the castle tour and the combined pass.',
        },
      },
    ],
    availabilityNote: {
      fr: 'Selon disponibilité des prestataires et des lieux (lieu de l’accueil café à définir).',
      en: 'Subject to provider and venue availability (welcome coffee location to be defined).',
    },
  },
  seminarComparison: {
    eyebrow: { fr: 'Séminaires & événements d’entreprise', en: 'Seminars & corporate events' },
    title: {
      fr: 'Visites privatives dans le cadre d’un séminaire',
      en: 'Private tours as part of a corporate seminar',
    },
    text: {
      fr: 'Dans le cadre d’un séminaire ou d’une réception d’entreprise au Domaine, la visite du centre d’entraînement (1 h à 1 h 30, 1 guide, hors transport) et la visite privative du château et du musée du Trot (1 h 30 à 2 h, 30 personnes max., 1 guide) sont également proposées sous forme de forfait à 550 € HT chacune.',
      en: 'As part of a corporate seminar or reception at the Estate, the training centre tour (1 hr–1 hr 30, 1 guide, transport excluded) and the private castle & museum tour (1 hr 30–2 hrs, max. 30 guests, 1 guide) are also available at a €550 excl. VAT flat rate each.',
    },
    linkLabel: {
      fr: 'Découvrir le centre d’entraînement et les activités séminaires',
      en: 'Discover the training centre & corporate activities',
    },
  },
  contact: {
    role: { fr: 'Votre interlocutrice visites de groupes', en: 'Group tours contact' },
    name: 'Vanessa Lecuyer',
    organisation: 'SETF LeTROT — Domaine de Grosbois',
    addressLines: ['Cour des Communs', '94470 Boissy-Saint-Léger'],
    roadAddress: {
      fr: 'Accès routier autocars : 46 avenue de Grosbois, 94440 Marolles-en-Brie',
      en: 'Coach road entrance: 46 avenue de Grosbois, 94440 Marolles-en-Brie',
    },
    phoneDisplay: '01 49 77 15 24',
    phoneHref: 'tel:+33149771524',
    email: 'vanessa.lecuyer@letrot.com',
    ctaLabel: { fr: 'Contactez-nous / Réserver', en: 'Contact us / Book a group tour' },
    accessLinkLabel: { fr: 'Consulter les itinéraires et règles d’accès', en: 'View directions & access rules' },
  },
};
