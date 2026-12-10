/*
 * ProSearch backend views: embedding status/statistics and the licence's bluebot Wallet.
 *
 * CSP compatible: no inline scripts/styles, configuration in data-ps-embeddings, DOM built with
 * createElement/textContent only (no HTML from API answers). All bluebot requests go through the
 * Contao back end routes (the API keys never reach the browser).
 */
(function () {
    'use strict';

    var I18N = {
        de: {
            title: 'Embeddings',
            subtitle: 'Vektoren für die hybride Suche über bluebot AI Cloud',
            walletTitle: 'Wallet',
            walletSubtitle: 'Guthaben, Pakete und Konto bei bluebot AI Cloud',
            settings: 'Zu den Such-Zugangsdaten',
            refresh: 'Aktualisieren',
            loading: 'Wird geladen …',
            timeout: 'Der Server hat nicht rechtzeitig geantwortet. Bitte erneut versuchen.',
            checkoutPreparing: 'Checkout wird vorbereitet …',
            error: 'Fehler',
            model: '{d} Dimensionen',
            noAccess: 'Noch kein Zugang zu bluebot AI Cloud',
            noAccessText: 'Für Embeddings wird ein Konto bei bluebot AI Cloud benötigt. Seiteninhalte und Suchanfragen werden dafür an bluebot und von dort an OVHcloud (EU) übertragen.',
            enterKey: 'Vorhandenen API-Key in den Zugangsdaten eintragen',
            register: 'Konto direkt anlegen',
            noManage: 'Zum Anlegen eines Kontos fehlt die Berechtigung („Wallet verwalten“).',
            email: 'E-Mail-Adresse',
            customerType: 'Kundentyp',
            consumer: 'Privat',
            business: 'Geschäftlich',
            name: 'Name',
            company: 'Firma',
            vatId: 'USt-IdNr.',
            line1: 'Straße und Hausnummer',
            line2: 'Adresszusatz',
            postalCode: 'PLZ',
            city: 'Ort',
            country: 'Land (ISO-Code, z. B. DE)',
            acceptTerms: 'Ich akzeptiere die AGB von bluebot AI Cloud.',
            acceptPrivacy: 'Ich habe die Datenschutzerklärung von bluebot AI Cloud gelesen.',
            terms: 'AGB',
            privacy: 'Datenschutzerklärung',
            submitRegister: 'Konto anlegen',
            codeSent: 'Wir haben einen Bestätigungscode an {e} gesendet (falls die Adresse noch nicht registriert ist). Bitte den Code aus der E-Mail eingeben.',
            code: 'Code aus der E-Mail',
            verify: 'Bestätigen',
            resend: 'Code erneut senden',
            resent: 'Der Code wurde erneut gesendet.',
            verified: 'Konto angelegt. Der API-Key wurde verschlüsselt gespeichert und Embeddings sind aktiviert.',
            accountExists: 'Für {e} gibt es bereits ein Konto bei bluebot AI Cloud. Sie können es mit einem Code per E-Mail verbinden, die API-Keys werden danach automatisch gespeichert.',
            recoverButton: 'Bestehendes Konto verbinden',
            recoverTitle: 'Ich habe bereits ein Konto',
            recoverText: 'Wir senden einen Code an die E-Mail-Adresse des Kontos. Nach Eingabe des Codes werden die API-Keys automatisch gespeichert, bestehende Keys bleiben gültig.',
            recoverSubmit: 'Code anfordern',
            recoverSent: 'Wir haben einen Code an {e} gesendet (falls dort ein aktives Konto existiert). Bitte den Code aus der E-Mail eingeben.',
            connected: 'Konto verbunden. Der API-Key wurde verschlüsselt gespeichert und Embeddings sind aktiviert.',
            credit: 'Guthaben',
            available: 'Verfügbar',
            reserved: 'Reserviert',
            state: 'Status',
            active: 'aktiv',
            blocked: 'gesperrt',
            none: 'keiner',
            net: 'netto',
            lots: 'Guthaben-Posten',
            purchased: 'Gekauft',
            original: 'Betrag',
            remaining: 'Rest',
            source: 'Herkunft',
            lowCredit: 'Das Guthaben liegt unter der Benachrichtigungsschwelle ({p} % verbraucht).',
            blockedCredit: 'Embeddings pausiert: kein Guthaben. Dokumente werden ohne Vektoren übertragen (Volltextsuche funktioniert weiter) und nach dem Kauf automatisch nachgeholt.',
            blockedAuth: 'Embeddings pausiert: bluebot hat den API-Key abgelehnt. Bitte die Zugangsdaten prüfen.',
            unreadableKey: 'Ein gespeicherter API-Key kann nicht entschlüsselt werden (PROSEARCH_SECRET_KEY bzw. kernel.secret geändert). Bitte die Keys in den Zugangsdaten neu eintragen.',
            disabled: 'Embeddings sind in den Zugangsdaten ausgeschaltet. Die Suche ist reine Volltextsuche.',
            noSearchKey: 'Für die hybride Suche fehlt ein eigener API-Key (Indexierung und Suche nutzen getrennte Keys, damit eine Indexierung die Suche nicht ausbremst).',
            createSearchKey: 'Such-Key erzeugen',
            searchKeyCreated: 'Such-Key erzeugt und verschlüsselt gespeichert.',
            pending: '{n} Dokumente warten auf ihre Embeddings.',
            catchUp: 'Jetzt nachholen',
            caughtUp: '{n} Dokumente wurden erneut in die Warteschlange gestellt.',
            usage: 'Verbrauch',
            p7d: '7 Tage',
            p30d: '30 Tage',
            pmonth: 'Aktueller Monat',
            p12m: '12 Monate',
            tokens: 'Tokens',
            cost: 'Kosten (€)',
            requests: 'Requests',
            costShort: 'Kosten',
            split: 'Aufteilung',
            indexing: 'Indexierung',
            search: 'Suche',
            other: 'Andere Keys',
            splitUnavailable: 'Die Aufteilung nach Indexierung und Suche ist verfügbar, sobald die Key-IDs bekannt sind (Scope keys:manage).',
            local: 'Kennzahlen dieser Installation',
            chunks: 'Chunk-Texte gesamt',
            withVector: 'mit Vektor',
            missing: 'ohne Vektor',
            cachedVectors: 'Vektoren im Cache',
            pendingDocs: 'Dokumente ausstehend',
            searches30: 'Suchen (30 Tage)',
            hitRate: 'Trefferquote Query-Cache',
            measured: 'gemessen',
            estimated: 'geschätzt',
            bookings: 'Buchungen',
            topups: 'Aufladungen',
            date: 'Datum',
            package: 'Paket',
            amount: 'Betrag',
            status: 'Status',
            invoice: 'Rechnung',
            openInvoice: 'Rechnung öffnen',
            noTopups: 'Noch keine Aufladungen.',
            ledger: 'Kontobewegungen',
            type: 'Art',
            service: 'Dienst',
            services: {embedding: 'Embeddings (Suche)', chat: 'Chat (KI-Antwort)'},
            balance: 'Saldo',
            more: 'Mehr laden',
            buy: 'Guthaben kaufen',
            buyHint: 'Beträge netto zzgl. USt. Das Guthaben verfällt nicht. Der Kauf läuft über Paddle in einem neuen Tab.',
            recommended: 'Empfohlen',
            buyButton: 'Kaufen',
            noBuy: 'Zum Kaufen fehlt die Berechtigung („Guthaben kaufen“).',
            checkoutOpened: 'Der Checkout wurde in einem neuen Tab geöffnet. Status: {s}',
            checkoutLink: 'Checkout öffnen',
            checkoutBlocked: 'Der Browser hat das neue Fenster blockiert:',
            checkStatus: 'Status prüfen',
            topupCompleted: 'Zahlung abgeschlossen, das Guthaben wurde gutgeschrieben.',
            topupFailed: 'Die Zahlung wurde nicht abgeschlossen ({s}).',
            topupWaiting: 'Warte auf die Zahlung …',
            topupTimeout: 'Noch keine Bestätigung. Nach Abschluss der Zahlung „Status prüfen“ klicken.',
            calc: 'So wird die Empfehlung berechnet',
            oneTime: 'Einmalig (Chunks ohne Vektor)',
            monthlyContent: 'Pro Monat: geänderte Inhalte',
            monthlySearch: 'Pro Monat: Suchanfragen',
            months: 'Gültigkeit',
            totalNeed: 'Bedarf für {m} Monate',
            minusCredit: 'abzüglich verfügbarem Guthaben',
            remainingNeed: 'Noch zu decken',
            factor: 'Faktor Tokenizer → abgerechnete Tokens: {f} ({s})',
            factorDefault: 'Standardwert, noch keine Messwerte',
            assumedContent: 'Installation jünger als 30 Tage: 20 % Änderungen pro Monat angenommen.',
            searchesInfo: '{n} Suchen/Monat × {t} Tokens × (1 − {h} % Cache-Treffer)',
            monthlyChat: 'Pro Monat: KI-Antworten',
            chatInfo: '{n} Antworten/Monat × (1 − {h} % Cache-Treffer) × {c} pro Antwort',
            chatEstimated: 'geschätzt (noch wenige Antworten)',
            chatMeasured: 'gemessen (letzte 30 Tage)',
            chatPriceUnknown: 'Preis des Chat-Modells nicht verfügbar, nicht eingerechnet',
            totalWithChat: '{t} Tokens = {e} + KI-Antworten {c} = {s}',
            searchesPerPackageChat: 'ca. {n} Suchen inkl. KI-Antworten',
            coveredNote: 'Das verfügbare Guthaben deckt den geschätzten Bedarf der nächsten {m} Monate. Ein Kauf ist derzeit nicht nötig.',
            smallNote: 'Der Bedarf ist sehr klein: Schon das kleinste Paket reicht für deutlich mehr als 12 Monate. Das Guthaben verfällt nicht.',
            largestNote: 'Der geschätzte Bedarf übersteigt das größte Paket. Mehrere Pakete kaufen oder die Dimensionen reduzieren.',
            priceUnknown: 'Der Preis konnte nicht von bluebot gelesen werden, deshalb gibt es keine Empfehlung.',
            reach: 'Reichweite mit diesem Paket: {m} Monate (Guthaben verfällt nicht)',
            noCredit: 'Kein Embedding-Guthaben: Suchanfragen laufen als reine Volltextsuche, neue Inhalte werden ohne Vektoren übertragen und nach dem Kauf automatisch nachgeholt.',
            searchesPerPackage: 'ca. {n} Suchen',
            price: 'Preis: {p} € netto pro 1 Mio. Tokens',
            notifications: 'Benachrichtigungen',
            threshold: 'Warnen, wenn dieser Anteil verbraucht ist (%)',
            notifyZero: 'Bei leerem Guthaben benachrichtigen',
            notifyEmail: 'E-Mail für Benachrichtigungen',
            save: 'Speichern',
            saved: 'Gespeichert.',
            noManageNotifications: 'Zum Ändern fehlt die Berechtigung („Wallet verwalten“).',
            statuses: {pending: 'ausstehend', completed: 'abgeschlossen', failed: 'fehlgeschlagen', refunded: 'erstattet', partially_refunded: 'teilweise erstattet'},
            ledgerTypes: {topup: 'Aufladung', usage: 'Verbrauch', usage_summary: 'Verbrauch (Monatssumme)', adjustment: 'Korrektur', expiry: 'Verfall', refund: 'Erstattung', chargeback: 'Rückbuchung'}
        },
        en: {
            title: 'Embeddings',
            subtitle: 'Vectors for the hybrid search via bluebot AI Cloud',
            walletTitle: 'Wallet',
            walletSubtitle: 'Credit, packages and your bluebot AI Cloud account',
            settings: 'Back to search credentials',
            refresh: 'Refresh',
            loading: 'Loading …',
            timeout: 'The server did not respond in time. Please try again.',
            checkoutPreparing: 'Preparing checkout …',
            error: 'Error',
            model: '{d} dimensions',
            noAccess: 'No access to bluebot AI Cloud yet',
            noAccessText: 'Embeddings require an account at bluebot AI Cloud. Page contents and search queries are sent to bluebot and from there to OVHcloud (EU).',
            enterKey: 'Enter an existing API key in the credentials',
            register: 'Create an account',
            noManage: 'You are not allowed to create an account ("Manage Wallet").',
            email: 'E-mail address',
            customerType: 'Customer type',
            consumer: 'Private',
            business: 'Business',
            name: 'Name',
            company: 'Company',
            vatId: 'VAT ID',
            line1: 'Street and number',
            line2: 'Address line 2',
            postalCode: 'Postal code',
            city: 'City',
            country: 'Country (ISO code, e.g. DE)',
            acceptTerms: 'I accept the terms of bluebot AI Cloud.',
            acceptPrivacy: 'I have read the privacy policy of bluebot AI Cloud.',
            terms: 'Terms',
            privacy: 'Privacy policy',
            submitRegister: 'Create account',
            codeSent: 'We sent a verification code to {e} (if the address is not registered yet). Please enter the code from the e-mail.',
            code: 'Code from the e-mail',
            verify: 'Verify',
            resend: 'Send code again',
            resent: 'The code was sent again.',
            verified: 'Account created. The API key was stored encrypted and embeddings are enabled.',
            accountExists: 'There is already a bluebot AI Cloud account for {e}. You can connect it with a code sent by e-mail; the API keys are then saved automatically.',
            recoverButton: 'Connect existing account',
            recoverTitle: 'I already have an account',
            recoverText: 'We send a code to the e-mail address of the account. After entering the code the API keys are saved automatically; existing keys stay valid.',
            recoverSubmit: 'Request code',
            recoverSent: 'We sent a code to {e} (if there is an active account). Please enter the code from the e-mail.',
            connected: 'Account connected. The API key was stored encrypted and embeddings are enabled.',
            credit: 'Credit',
            available: 'Available',
            reserved: 'Reserved',
            state: 'State',
            active: 'active',
            blocked: 'blocked',
            none: 'none',
            net: 'net',
            lots: 'Credit lots',
            purchased: 'Purchased',
            original: 'Amount',
            remaining: 'Remaining',
            source: 'Source',
            lowCredit: 'The credit is below the notification threshold ({p} % used).',
            blockedCredit: 'Embeddings paused: no credit. Documents are transferred without vectors (the full-text search keeps working) and caught up automatically after a purchase.',
            blockedAuth: 'Embeddings paused: bluebot rejected the API key. Please check the credentials.',
            unreadableKey: 'A stored API key can not be decrypted (PROSEARCH_SECRET_KEY or kernel.secret changed). Please enter the keys again in the credentials.',
            disabled: 'Embeddings are disabled in the credentials. The search is a pure full-text search.',
            noSearchKey: 'The hybrid search needs its own API key (indexing and search use separate keys so that an indexing never slows down the search).',
            createSearchKey: 'Create search key',
            searchKeyCreated: 'Search key created and stored encrypted.',
            pending: '{n} documents are waiting for their embeddings.',
            catchUp: 'Catch up now',
            caughtUp: '{n} documents were queued again.',
            usage: 'Usage',
            p7d: '7 days',
            p30d: '30 days',
            pmonth: 'Current month',
            p12m: '12 months',
            tokens: 'Tokens',
            cost: 'Cost (€)',
            requests: 'Requests',
            costShort: 'Cost',
            split: 'Split',
            indexing: 'Indexing',
            search: 'Search',
            other: 'Other keys',
            splitUnavailable: 'The split by indexing and search is available as soon as the key ids are known (scope keys:manage).',
            local: 'Key figures of this installation',
            chunks: 'Chunk texts total',
            withVector: 'with vector',
            missing: 'without vector',
            cachedVectors: 'Cached vectors',
            pendingDocs: 'Pending documents',
            searches30: 'Searches (30 days)',
            hitRate: 'Query cache hit rate',
            measured: 'measured',
            estimated: 'estimated',
            bookings: 'Bookings',
            topups: 'Top-ups',
            date: 'Date',
            package: 'Package',
            amount: 'Amount',
            status: 'Status',
            invoice: 'Invoice',
            openInvoice: 'Open invoice',
            noTopups: 'No top-ups yet.',
            ledger: 'Ledger',
            type: 'Type',
            service: 'Service',
            services: {embedding: 'Embeddings (search)', chat: 'Chat (AI answer)'},
            balance: 'Balance',
            more: 'Load more',
            buy: 'Buy credit',
            buyHint: 'Net amounts plus VAT. The credit does not expire. The purchase runs via Paddle in a new tab.',
            recommended: 'Recommended',
            buyButton: 'Buy',
            noBuy: 'You are not allowed to buy credit ("buy credit").',
            checkoutOpened: 'The checkout was opened in a new tab. Status: {s}',
            checkoutLink: 'Open checkout',
            checkoutBlocked: 'The browser blocked the new window:',
            checkStatus: 'Check status',
            topupCompleted: 'Payment completed, the credit has been added.',
            topupFailed: 'The payment was not completed ({s}).',
            topupWaiting: 'Waiting for the payment …',
            topupTimeout: 'No confirmation yet. Click "Check status" after the payment.',
            calc: 'How the recommendation is calculated',
            oneTime: 'One-time (chunks without vector)',
            monthlyContent: 'Per month: changed content',
            monthlySearch: 'Per month: search queries',
            months: 'Validity',
            totalNeed: 'Need for {m} months',
            minusCredit: 'minus available credit',
            remainingNeed: 'Still to cover',
            factor: 'Factor tokenizer → billed tokens: {f} ({s})',
            factorDefault: 'default value, no measurements yet',
            assumedContent: 'Installation younger than 30 days: 20 % changes per month assumed.',
            searchesInfo: '{n} searches/month × {t} tokens × (1 − {h} % cache hits)',
            monthlyChat: 'Per month: AI answers',
            chatInfo: '{n} answers/month × (1 − {h} % cache hits) × {c} per answer',
            chatEstimated: 'estimated (few answers so far)',
            chatMeasured: 'measured (last 30 days)',
            chatPriceUnknown: 'price of the chat model not available, not included',
            totalWithChat: '{t} tokens = {e} + AI answers {c} = {s}',
            searchesPerPackageChat: 'about {n} searches incl. AI answers',
            coveredNote: 'The available credit covers the estimated need of the next {m} months. No purchase is needed right now.',
            smallNote: 'The need is very small: the smallest package lasts well beyond 12 months. The credit does not expire.',
            largestNote: 'The estimated need exceeds the largest package. Buy several packages or reduce the dimensions.',
            priceUnknown: 'The price could not be read from bluebot, so there is no recommendation.',
            reach: 'Range with this package: {m} months (credit does not expire)',
            noCredit: 'No embedding credit: search queries run as pure full-text search, new content is transferred without vectors and caught up automatically after a purchase.',
            searchesPerPackage: 'about {n} searches',
            price: 'Price: € {p} net per 1M tokens',
            notifications: 'Notifications',
            threshold: 'Warn when this share is used (%)',
            notifyZero: 'Notify when the credit is empty',
            notifyEmail: 'E-mail for notifications',
            save: 'Save',
            saved: 'Saved.',
            noManageNotifications: 'You are not allowed to edit these settings ("Manage Wallet").',
            statuses: {pending: 'pending', completed: 'completed', failed: 'failed', refunded: 'refunded', partially_refunded: 'partially refunded'},
            ledgerTypes: {topup: 'Top-up', usage: 'Usage', usage_summary: 'Usage (monthly total)', adjustment: 'Adjustment', expiry: 'Expiry', refund: 'Refund', chargeback: 'Chargeback'}
        },
        fr: {
            "title": "Recherche sémantique",
            "subtitle": "Vecteurs pour la recherche hybride via bluebot AI Cloud",
            "walletTitle": "Crédit",
            "walletSubtitle": "Crédit, offres et votre compte bluebot AI Cloud",
            "settings": "Retour aux identifiants",
            "refresh": "Actualiser",
            "loading": "Chargement …",
            "timeout": "Le serveur n’a pas répondu à temps. Veuillez réessayer.",
            "checkoutPreparing": "Préparation du paiement …",
            "error": "Erreur",
            "model": "{d} dimensions",
            "noAccess": "Pas encore d’accès à bluebot AI Cloud",
            "noAccessText": "La recherche sémantique nécessite un compte chez bluebot AI Cloud. Les contenus des pages et les requêtes sont transmis à bluebot, puis à OVHcloud (UE).",
            "enterKey": "Saisir une clé API existante dans les identifiants",
            "register": "Créer un compte",
            "noManage": "Vous n’êtes pas autorisé à créer un compte (« Gérer le compte »).",
            "email": "Adresse e-mail",
            "customerType": "Type de client",
            "consumer": "Particulier",
            "business": "Entreprise",
            "name": "Nom",
            "company": "Société",
            "vatId": "N° de TVA",
            "line1": "Rue et numéro",
            "line2": "Complément d’adresse",
            "postalCode": "Code postal",
            "city": "Ville",
            "country": "Pays (code ISO, p. ex. FR)",
            "acceptTerms": "J’accepte les conditions de bluebot AI Cloud.",
            "acceptPrivacy": "J’ai lu la politique de confidentialité de bluebot AI Cloud.",
            "terms": "Conditions",
            "privacy": "Politique de confidentialité",
            "submitRegister": "Créer le compte",
            "codeSent": "Nous avons envoyé un code de vérification à {e} (si l’adresse n’est pas encore enregistrée). Veuillez saisir le code reçu par e-mail.",
            "code": "Code reçu par e-mail",
            "verify": "Vérifier",
            "resend": "Renvoyer le code",
            "resent": "Le code a été renvoyé.",
            "verified": "Compte créé. La clé API a été enregistrée chiffrée et la recherche sémantique est activée.",
            "accountExists": "Il existe déjà un compte bluebot AI Cloud pour {e}. Vous pouvez le connecter avec un code envoyé par e-mail ; les clés API sont alors enregistrées automatiquement.",
            "recoverButton": "Connecter un compte existant",
            "recoverTitle": "J’ai déjà un compte",
            "recoverText": "Nous envoyons un code à l’adresse e-mail du compte. Après saisie du code, les clés API sont enregistrées automatiquement ; les clés existantes restent valables.",
            "recoverSubmit": "Demander un code",
            "recoverSent": "Nous avons envoyé un code à {e} (si un compte actif existe). Veuillez saisir le code reçu par e-mail.",
            "connected": "Compte connecté. La clé API a été enregistrée chiffrée et la recherche sémantique est activée.",
            "credit": "Crédit",
            "available": "Disponible",
            "reserved": "Réservé",
            "state": "État",
            "active": "actif",
            "blocked": "bloqué",
            "none": "aucun",
            "net": "HT",
            "lots": "Lots de crédit",
            "purchased": "Acheté",
            "original": "Montant",
            "remaining": "Restant",
            "source": "Source",
            "lowCredit": "Le crédit est sous le seuil de notification ({p} % utilisés).",
            "blockedCredit": "Recherche sémantique en pause : crédit épuisé. Les documents sont transférés sans vecteurs (la recherche plein texte continue) et rattrapés automatiquement après un achat.",
            "blockedAuth": "Recherche sémantique en pause : bluebot a refusé la clé API. Veuillez vérifier les identifiants.",
            "unreadableKey": "Une clé API enregistrée ne peut pas être déchiffrée (PROSEARCH_SECRET_KEY ou kernel.secret modifié). Veuillez ressaisir les clés dans les identifiants.",
            "disabled": "La recherche sémantique est désactivée dans les identifiants. La recherche est uniquement en plein texte.",
            "noSearchKey": "La recherche hybride nécessite sa propre clé API (indexation et recherche utilisent des clés distinctes, pour qu’une indexation ne ralentisse jamais la recherche).",
            "createSearchKey": "Créer la clé de recherche",
            "searchKeyCreated": "Clé de recherche créée et enregistrée chiffrée.",
            "pending": "{n} documents attendent leurs vecteurs.",
            "catchUp": "Rattraper maintenant",
            "caughtUp": "{n} documents ont été remis en file d’attente.",
            "usage": "Consommation",
            "p7d": "7 jours",
            "p30d": "30 jours",
            "pmonth": "Mois en cours",
            "p12m": "12 mois",
            "tokens": "Jetons",
            "cost": "Coût (€)",
            "requests": "Requêtes",
            "costShort": "Coût",
            "split": "Répartition",
            "indexing": "Indexation",
            "search": "Recherche",
            "other": "Autres clés",
            "splitUnavailable": "La répartition entre indexation et recherche est disponible dès que les identifiants des clés sont connus (droit keys:manage).",
            "local": "Chiffres clés de cette installation",
            "chunks": "Passages de texte au total",
            "withVector": "avec vecteur",
            "missing": "sans vecteur",
            "cachedVectors": "Vecteurs en cache",
            "pendingDocs": "Documents en attente",
            "searches30": "Recherches (30 jours)",
            "hitRate": "Taux de cache des requêtes",
            "measured": "mesuré",
            "estimated": "estimé",
            "bookings": "Écritures",
            "topups": "Recharges",
            "date": "Date",
            "package": "Offre",
            "amount": "Montant",
            "status": "Statut",
            "invoice": "Facture",
            "openInvoice": "Ouvrir la facture",
            "noTopups": "Aucune recharge pour l’instant.",
            "ledger": "Mouvements",
            "type": "Type",
            "service": "Service",
            "services": {
                "embedding": "Recherche sémantique",
                "chat": "Chat (réponse IA)"
            },
            "balance": "Solde",
            "more": "Afficher plus",
            "buy": "Acheter du crédit",
            "buyHint": "Montants HT, TVA en sus. Le crédit n’expire pas. L’achat s’effectue via Paddle dans un nouvel onglet.",
            "recommended": "Recommandé",
            "buyButton": "Acheter",
            "noBuy": "Vous n’êtes pas autorisé à acheter du crédit (« Acheter du crédit »).",
            "checkoutOpened": "Le paiement a été ouvert dans un nouvel onglet. Statut : {s}",
            "checkoutLink": "Ouvrir le paiement",
            "checkoutBlocked": "Le navigateur a bloqué la nouvelle fenêtre :",
            "checkStatus": "Vérifier le statut",
            "topupCompleted": "Paiement effectué, le crédit a été ajouté.",
            "topupFailed": "Le paiement n’a pas abouti ({s}).",
            "topupWaiting": "En attente du paiement …",
            "topupTimeout": "Pas encore de confirmation. Cliquez sur « Vérifier le statut » après le paiement.",
            "calc": "Comment la recommandation est calculée",
            "oneTime": "Ponctuel (passages sans vecteur)",
            "monthlyContent": "Par mois : contenus modifiés",
            "monthlySearch": "Par mois : recherches",
            "months": "Validité",
            "totalNeed": "Besoin pour {m} mois",
            "minusCredit": "moins le crédit disponible",
            "remainingNeed": "Reste à couvrir",
            "factor": "Facteur tokeniseur → jetons facturés : {f} ({s})",
            "factorDefault": "valeur par défaut, pas encore de mesures",
            "assumedContent": "Installation de moins de 30 jours : 20 % de modifications par mois supposées.",
            "searchesInfo": "{n} recherches/mois × {t} jetons × (1 − {h} % de cache)",
            "monthlyChat": "Par mois : réponses de l’IA",
            "chatInfo": "{n} réponses/mois × (1 − {h} % de cache) × {c} par réponse",
            "chatEstimated": "estimé (encore peu de réponses)",
            "chatMeasured": "mesuré (30 derniers jours)",
            "chatPriceUnknown": "prix du modèle de chat indisponible, non inclus",
            "totalWithChat": "{t} jetons = {e} + réponses IA {c} = {s}",
            "searchesPerPackageChat": "env. {n} recherches, réponses IA incluses",
            "coveredNote": "Le crédit disponible couvre le besoin estimé des {m} prochains mois. Aucun achat n’est nécessaire pour l’instant.",
            "smallNote": "Le besoin est très faible : la plus petite offre dure bien au-delà de 12 mois. Le crédit n’expire pas.",
            "largestNote": "Le besoin estimé dépasse la plus grande offre. Achetez plusieurs offres ou réduisez les dimensions.",
            "priceUnknown": "Le prix n’a pas pu être lu chez bluebot, il n’y a donc pas de recommandation.",
            "reach": "Autonomie avec cette offre : {m} mois (le crédit n’expire pas)",
            "noCredit": "Pas de crédit : les recherches se font uniquement en plein texte, les nouveaux contenus sont transférés sans vecteurs et rattrapés automatiquement après un achat.",
            "searchesPerPackage": "env. {n} recherches",
            "price": "Prix : {p} € HT par million de jetons",
            "notifications": "Notifications",
            "threshold": "Avertir quand cette part est utilisée (%)",
            "notifyZero": "Avertir quand le crédit est épuisé",
            "notifyEmail": "E-mail pour les notifications",
            "save": "Enregistrer",
            "saved": "Enregistré.",
            "noManageNotifications": "Vous n’êtes pas autorisé à modifier ces paramètres (« Gérer le compte »).",
            "statuses": {
                "pending": "en attente",
                "completed": "terminé",
                "failed": "échec",
                "refunded": "remboursé",
                "partially_refunded": "partiellement remboursé"
            },
            "ledgerTypes": {
                "topup": "Recharge",
                "usage": "Consommation",
                "usage_summary": "Consommation (total mensuel)",
                "adjustment": "Ajustement",
                "expiry": "Expiration",
                "refund": "Remboursement",
                "chargeback": "Rétrofacturation"
            }
        },
        es: {
            "title": "Búsqueda semántica",
            "subtitle": "Vectores para la búsqueda híbrida mediante bluebot AI Cloud",
            "walletTitle": "Saldo",
            "walletSubtitle": "Saldo, paquetes y su cuenta de bluebot AI Cloud",
            "settings": "Volver a las credenciales",
            "refresh": "Actualizar",
            "loading": "Cargando …",
            "timeout": "El servidor no respondió a tiempo. Inténtelo de nuevo.",
            "checkoutPreparing": "Preparando el pago …",
            "error": "Error",
            "model": "{d} dimensiones",
            "noAccess": "Aún sin acceso a bluebot AI Cloud",
            "noAccessText": "La búsqueda semántica requiere una cuenta en bluebot AI Cloud. Los contenidos de las páginas y las búsquedas se envían a bluebot y de ahí a OVHcloud (UE).",
            "enterKey": "Introducir una clave API existente en las credenciales",
            "register": "Crear una cuenta",
            "noManage": "No tiene permiso para crear una cuenta («Gestionar la cuenta»).",
            "email": "Correo electrónico",
            "customerType": "Tipo de cliente",
            "consumer": "Particular",
            "business": "Empresa",
            "name": "Nombre",
            "company": "Empresa",
            "vatId": "NIF-IVA",
            "line1": "Calle y número",
            "line2": "Dirección, línea 2",
            "postalCode": "Código postal",
            "city": "Ciudad",
            "country": "País (código ISO, p. ej. ES)",
            "acceptTerms": "Acepto las condiciones de bluebot AI Cloud.",
            "acceptPrivacy": "He leído la política de privacidad de bluebot AI Cloud.",
            "terms": "Condiciones",
            "privacy": "Política de privacidad",
            "submitRegister": "Crear cuenta",
            "codeSent": "Hemos enviado un código de verificación a {e} (si la dirección aún no está registrada). Introduzca el código del correo.",
            "code": "Código del correo",
            "verify": "Verificar",
            "resend": "Reenviar el código",
            "resent": "Se ha reenviado el código.",
            "verified": "Cuenta creada. La clave API se ha guardado cifrada y la búsqueda semántica está activada.",
            "accountExists": "Ya existe una cuenta de bluebot AI Cloud para {e}. Puede conectarla con un código enviado por correo; las claves API se guardarán automáticamente.",
            "recoverButton": "Conectar una cuenta existente",
            "recoverTitle": "Ya tengo una cuenta",
            "recoverText": "Enviamos un código a la dirección de correo de la cuenta. Tras introducirlo, las claves API se guardan automáticamente; las claves existentes siguen siendo válidas.",
            "recoverSubmit": "Solicitar código",
            "recoverSent": "Hemos enviado un código a {e} (si existe una cuenta activa). Introduzca el código del correo.",
            "connected": "Cuenta conectada. La clave API se ha guardado cifrada y la búsqueda semántica está activada.",
            "credit": "Saldo",
            "available": "Disponible",
            "reserved": "Reservado",
            "state": "Estado",
            "active": "activo",
            "blocked": "bloqueado",
            "none": "ninguno",
            "net": "neto",
            "lots": "Lotes de saldo",
            "purchased": "Comprado",
            "original": "Importe",
            "remaining": "Restante",
            "source": "Origen",
            "lowCredit": "El saldo está por debajo del umbral de aviso ({p} % usado).",
            "blockedCredit": "Búsqueda semántica en pausa: sin saldo. Los documentos se transfieren sin vectores (la búsqueda de texto completo sigue funcionando) y se completan automáticamente tras una compra.",
            "blockedAuth": "Búsqueda semántica en pausa: bluebot ha rechazado la clave API. Revise las credenciales.",
            "unreadableKey": "No se puede descifrar una clave API guardada (cambió PROSEARCH_SECRET_KEY o kernel.secret). Vuelva a introducir las claves en las credenciales.",
            "disabled": "La búsqueda semántica está desactivada en las credenciales. La búsqueda es solo de texto completo.",
            "noSearchKey": "La búsqueda híbrida necesita su propia clave API (indexación y búsqueda usan claves distintas para que una indexación nunca ralentice la búsqueda).",
            "createSearchKey": "Crear clave de búsqueda",
            "searchKeyCreated": "Clave de búsqueda creada y guardada cifrada.",
            "pending": "{n} documentos esperan sus vectores.",
            "catchUp": "Completar ahora",
            "caughtUp": "Se han vuelto a poner en cola {n} documentos.",
            "usage": "Consumo",
            "p7d": "7 días",
            "p30d": "30 días",
            "pmonth": "Mes actual",
            "p12m": "12 meses",
            "tokens": "Tokens",
            "cost": "Coste (€)",
            "requests": "Peticiones",
            "costShort": "Coste",
            "split": "Reparto",
            "indexing": "Indexación",
            "search": "Búsqueda",
            "other": "Otras claves",
            "splitUnavailable": "El reparto entre indexación y búsqueda está disponible en cuanto se conocen los ID de las claves (permiso keys:manage).",
            "local": "Indicadores de esta instalación",
            "chunks": "Fragmentos de texto en total",
            "withVector": "con vector",
            "missing": "sin vector",
            "cachedVectors": "Vectores en caché",
            "pendingDocs": "Documentos pendientes",
            "searches30": "Búsquedas (30 días)",
            "hitRate": "Tasa de aciertos de la caché",
            "measured": "medido",
            "estimated": "estimado",
            "bookings": "Movimientos",
            "topups": "Recargas",
            "date": "Fecha",
            "package": "Paquete",
            "amount": "Importe",
            "status": "Estado",
            "invoice": "Factura",
            "openInvoice": "Abrir factura",
            "noTopups": "Aún no hay recargas.",
            "ledger": "Movimientos de saldo",
            "type": "Tipo",
            "service": "Servicio",
            "services": {
                "embedding": "Búsqueda semántica",
                "chat": "Chat (respuesta de IA)"
            },
            "balance": "Saldo",
            "more": "Cargar más",
            "buy": "Comprar saldo",
            "buyHint": "Importes netos más IVA. El saldo no caduca. La compra se realiza con Paddle en una pestaña nueva.",
            "recommended": "Recomendado",
            "buyButton": "Comprar",
            "noBuy": "No tiene permiso para comprar saldo («Comprar saldo»).",
            "checkoutOpened": "El pago se ha abierto en una pestaña nueva. Estado: {s}",
            "checkoutLink": "Abrir el pago",
            "checkoutBlocked": "El navegador ha bloqueado la ventana nueva:",
            "checkStatus": "Comprobar estado",
            "topupCompleted": "Pago completado, el saldo se ha añadido.",
            "topupFailed": "El pago no se ha completado ({s}).",
            "topupWaiting": "Esperando el pago …",
            "topupTimeout": "Aún sin confirmación. Pulse «Comprobar estado» tras el pago.",
            "calc": "Cómo se calcula la recomendación",
            "oneTime": "Único (fragmentos sin vector)",
            "monthlyContent": "Por mes: contenidos modificados",
            "monthlySearch": "Por mes: búsquedas",
            "months": "Validez",
            "totalNeed": "Necesidad para {m} meses",
            "minusCredit": "menos el saldo disponible",
            "remainingNeed": "Pendiente de cubrir",
            "factor": "Factor tokenizador → tokens facturados: {f} ({s})",
            "factorDefault": "valor por defecto, aún sin mediciones",
            "assumedContent": "Instalación de menos de 30 días: se suponen 20 % de cambios al mes.",
            "searchesInfo": "{n} búsquedas/mes × {t} tokens × (1 − {h} % de aciertos en caché)",
            "monthlyChat": "Por mes: respuestas de IA",
            "chatInfo": "{n} respuestas/mes × (1 − {h} % de aciertos en caché) × {c} por respuesta",
            "chatEstimated": "estimado (aún pocas respuestas)",
            "chatMeasured": "medido (últimos 30 días)",
            "chatPriceUnknown": "precio del modelo de chat no disponible, no incluido",
            "totalWithChat": "{t} tokens = {e} + respuestas de IA {c} = {s}",
            "searchesPerPackageChat": "aprox. {n} búsquedas con respuestas de IA",
            "coveredNote": "El saldo disponible cubre la necesidad estimada de los próximos {m} meses. Ahora mismo no hace falta comprar.",
            "smallNote": "La necesidad es muy pequeña: el paquete más pequeño dura mucho más de 12 meses. El saldo no caduca.",
            "largestNote": "La necesidad estimada supera el paquete más grande. Compre varios paquetes o reduzca las dimensiones.",
            "priceUnknown": "No se pudo leer el precio de bluebot, por lo que no hay recomendación.",
            "reach": "Duración con este paquete: {m} meses (el saldo no caduca)",
            "noCredit": "Sin saldo: las búsquedas son solo de texto completo, los contenidos nuevos se transfieren sin vectores y se completan automáticamente tras una compra.",
            "searchesPerPackage": "aprox. {n} búsquedas",
            "price": "Precio: {p} € netos por millón de tokens",
            "notifications": "Notificaciones",
            "threshold": "Avisar cuando se use este porcentaje (%)",
            "notifyZero": "Avisar cuando el saldo se agote",
            "notifyEmail": "Correo para notificaciones",
            "save": "Guardar",
            "saved": "Guardado.",
            "noManageNotifications": "No tiene permiso para modificar estos ajustes («Gestionar la cuenta»).",
            "statuses": {
                "pending": "pendiente",
                "completed": "completado",
                "failed": "fallido",
                "refunded": "reembolsado",
                "partially_refunded": "reembolsado en parte"
            },
            "ledgerTypes": {
                "topup": "Recarga",
                "usage": "Consumo",
                "usage_summary": "Consumo (total mensual)",
                "adjustment": "Ajuste",
                "expiry": "Caducidad",
                "refund": "Reembolso",
                "chargeback": "Contracargo"
            }
        },
        it: {
            "title": "Ricerca semantica",
            "subtitle": "Vettori per la ricerca ibrida tramite bluebot AI Cloud",
            "walletTitle": "Credito",
            "walletSubtitle": "Credito, pacchetti e il tuo account bluebot AI Cloud",
            "settings": "Torna alle credenziali",
            "refresh": "Aggiorna",
            "loading": "Caricamento …",
            "timeout": "Il server non ha risposto in tempo. Riprovare.",
            "checkoutPreparing": "Preparazione del pagamento …",
            "error": "Errore",
            "model": "{d} dimensioni",
            "noAccess": "Nessun accesso a bluebot AI Cloud",
            "noAccessText": "La ricerca semantica richiede un account presso bluebot AI Cloud. I contenuti delle pagine e le ricerche vengono inviati a bluebot e da lì a OVHcloud (UE).",
            "enterKey": "Inserire una chiave API esistente nelle credenziali",
            "register": "Crea un account",
            "noManage": "Non hai il permesso di creare un account («Gestire l’account»).",
            "email": "Indirizzo e-mail",
            "customerType": "Tipo di cliente",
            "consumer": "Privato",
            "business": "Azienda",
            "name": "Nome",
            "company": "Azienda",
            "vatId": "Partita IVA",
            "line1": "Via e numero civico",
            "line2": "Indirizzo, riga 2",
            "postalCode": "CAP",
            "city": "Città",
            "country": "Paese (codice ISO, ad es. IT)",
            "acceptTerms": "Accetto le condizioni di bluebot AI Cloud.",
            "acceptPrivacy": "Ho letto l’informativa sulla privacy di bluebot AI Cloud.",
            "terms": "Condizioni",
            "privacy": "Informativa sulla privacy",
            "submitRegister": "Crea account",
            "codeSent": "Abbiamo inviato un codice di verifica a {e} (se l’indirizzo non è ancora registrato). Inserire il codice ricevuto via e-mail.",
            "code": "Codice ricevuto via e-mail",
            "verify": "Verifica",
            "resend": "Invia di nuovo il codice",
            "resent": "Il codice è stato inviato di nuovo.",
            "verified": "Account creato. La chiave API è stata salvata cifrata e la ricerca semantica è attiva.",
            "accountExists": "Esiste già un account bluebot AI Cloud per {e}. Puoi collegarlo con un codice inviato via e-mail; le chiavi API verranno salvate automaticamente.",
            "recoverButton": "Collega un account esistente",
            "recoverTitle": "Ho già un account",
            "recoverText": "Inviamo un codice all’indirizzo e-mail dell’account. Dopo aver inserito il codice, le chiavi API vengono salvate automaticamente; le chiavi esistenti restano valide.",
            "recoverSubmit": "Richiedi il codice",
            "recoverSent": "Abbiamo inviato un codice a {e} (se esiste un account attivo). Inserire il codice ricevuto via e-mail.",
            "connected": "Account collegato. La chiave API è stata salvata cifrata e la ricerca semantica è attiva.",
            "credit": "Credito",
            "available": "Disponibile",
            "reserved": "Riservato",
            "state": "Stato",
            "active": "attivo",
            "blocked": "bloccato",
            "none": "nessuno",
            "net": "netto",
            "lots": "Lotti di credito",
            "purchased": "Acquistato",
            "original": "Importo",
            "remaining": "Residuo",
            "source": "Origine",
            "lowCredit": "Il credito è sotto la soglia di avviso ({p} % usato).",
            "blockedCredit": "Ricerca semantica in pausa: credito esaurito. I documenti vengono trasferiti senza vettori (la ricerca full-text continua a funzionare) e recuperati automaticamente dopo un acquisto.",
            "blockedAuth": "Ricerca semantica in pausa: bluebot ha rifiutato la chiave API. Verificare le credenziali.",
            "unreadableKey": "Impossibile decifrare una chiave API salvata (PROSEARCH_SECRET_KEY o kernel.secret modificati). Inserire di nuovo le chiavi nelle credenziali.",
            "disabled": "La ricerca semantica è disattivata nelle credenziali. La ricerca è solo full-text.",
            "noSearchKey": "La ricerca ibrida richiede una chiave API propria (indicizzazione e ricerca usano chiavi separate, così un’indicizzazione non rallenta mai la ricerca).",
            "createSearchKey": "Crea chiave di ricerca",
            "searchKeyCreated": "Chiave di ricerca creata e salvata cifrata.",
            "pending": "{n} documenti attendono i loro vettori.",
            "catchUp": "Recupera ora",
            "caughtUp": "{n} documenti sono stati rimessi in coda.",
            "usage": "Consumo",
            "p7d": "7 giorni",
            "p30d": "30 giorni",
            "pmonth": "Mese corrente",
            "p12m": "12 mesi",
            "tokens": "Token",
            "cost": "Costo (€)",
            "requests": "Richieste",
            "costShort": "Costo",
            "split": "Ripartizione",
            "indexing": "Indicizzazione",
            "search": "Ricerca",
            "other": "Altre chiavi",
            "splitUnavailable": "La ripartizione tra indicizzazione e ricerca è disponibile appena sono noti gli ID delle chiavi (permesso keys:manage).",
            "local": "Indicatori di questa installazione",
            "chunks": "Passaggi di testo in totale",
            "withVector": "con vettore",
            "missing": "senza vettore",
            "cachedVectors": "Vettori in cache",
            "pendingDocs": "Documenti in sospeso",
            "searches30": "Ricerche (30 giorni)",
            "hitRate": "Tasso di cache delle ricerche",
            "measured": "misurato",
            "estimated": "stimato",
            "bookings": "Registrazioni",
            "topups": "Ricariche",
            "date": "Data",
            "package": "Pacchetto",
            "amount": "Importo",
            "status": "Stato",
            "invoice": "Fattura",
            "openInvoice": "Apri fattura",
            "noTopups": "Ancora nessuna ricarica.",
            "ledger": "Movimenti",
            "type": "Tipo",
            "service": "Servizio",
            "services": {
                "embedding": "Ricerca semantica",
                "chat": "Chat (risposta IA)"
            },
            "balance": "Saldo",
            "more": "Carica altri",
            "buy": "Acquista credito",
            "buyHint": "Importi netti più IVA. Il credito non scade. L’acquisto avviene tramite Paddle in una nuova scheda.",
            "recommended": "Consigliato",
            "buyButton": "Acquista",
            "noBuy": "Non hai il permesso di acquistare credito («Acquistare credito»).",
            "checkoutOpened": "Il pagamento è stato aperto in una nuova scheda. Stato: {s}",
            "checkoutLink": "Apri il pagamento",
            "checkoutBlocked": "Il browser ha bloccato la nuova finestra:",
            "checkStatus": "Verifica stato",
            "topupCompleted": "Pagamento completato, il credito è stato aggiunto.",
            "topupFailed": "Il pagamento non è stato completato ({s}).",
            "topupWaiting": "In attesa del pagamento …",
            "topupTimeout": "Nessuna conferma finora. Dopo il pagamento fare clic su «Verifica stato».",
            "calc": "Come viene calcolato il consiglio",
            "oneTime": "Una tantum (passaggi senza vettore)",
            "monthlyContent": "Al mese: contenuti modificati",
            "monthlySearch": "Al mese: ricerche",
            "months": "Validità",
            "totalNeed": "Fabbisogno per {m} mesi",
            "minusCredit": "meno il credito disponibile",
            "remainingNeed": "Ancora da coprire",
            "factor": "Fattore tokenizer → token fatturati: {f} ({s})",
            "factorDefault": "valore predefinito, ancora nessuna misurazione",
            "assumedContent": "Installazione con meno di 30 giorni: si assumono modifiche del 20 % al mese.",
            "searchesInfo": "{n} ricerche/mese × {t} token × (1 − {h} % di cache)",
            "monthlyChat": "Al mese: risposte dell’IA",
            "chatInfo": "{n} risposte/mese × (1 − {h} % di cache) × {c} per risposta",
            "chatEstimated": "stimato (ancora poche risposte)",
            "chatMeasured": "misurato (ultimi 30 giorni)",
            "chatPriceUnknown": "prezzo del modello di chat non disponibile, non incluso",
            "totalWithChat": "{t} token = {e} + risposte IA {c} = {s}",
            "searchesPerPackageChat": "circa {n} ricerche incluse le risposte IA",
            "coveredNote": "Il credito disponibile copre il fabbisogno stimato dei prossimi {m} mesi. Al momento non serve acquistare.",
            "smallNote": "Il fabbisogno è molto basso: il pacchetto più piccolo dura ben oltre 12 mesi. Il credito non scade.",
            "largestNote": "Il fabbisogno stimato supera il pacchetto più grande. Acquistare più pacchetti o ridurre le dimensioni.",
            "priceUnknown": "Impossibile leggere il prezzo da bluebot, quindi non c’è alcun consiglio.",
            "reach": "Durata con questo pacchetto: {m} mesi (il credito non scade)",
            "noCredit": "Nessun credito: le ricerche sono solo full-text, i nuovi contenuti vengono trasferiti senza vettori e recuperati automaticamente dopo un acquisto.",
            "searchesPerPackage": "circa {n} ricerche",
            "price": "Prezzo: {p} € netti per milione di token",
            "notifications": "Notifiche",
            "threshold": "Avvisare quando questa quota è usata (%)",
            "notifyZero": "Avvisare quando il credito è esaurito",
            "notifyEmail": "E-mail per le notifiche",
            "save": "Salva",
            "saved": "Salvato.",
            "noManageNotifications": "Non hai il permesso di modificare queste impostazioni («Gestire l’account»).",
            "statuses": {
                "pending": "in sospeso",
                "completed": "completato",
                "failed": "non riuscito",
                "refunded": "rimborsato",
                "partially_refunded": "rimborsato in parte"
            },
            "ledgerTypes": {
                "topup": "Ricarica",
                "usage": "Consumo",
                "usage_summary": "Consumo (totale mensile)",
                "adjustment": "Rettifica",
                "expiry": "Scadenza",
                "refund": "Rimborso",
                "chargeback": "Storno"
            }
        }
    };

    var POLL_INTERVAL = 4000;
    var POLL_MAX = 180000;
    var REQUEST_TIMEOUT = 30000;

    function h(tag, attrs, children) {
        var el = document.createElement(tag);

        Object.keys(attrs || {}).forEach(function (key) {
            var value = attrs[key];

            if (null === value || undefined === value || false === value) {
                return;
            }

            if ('text' === key) {
                el.textContent = String(value);
            } else if ('class' === key) {
                el.className = value;
            } else if (0 === key.indexOf('on') && 'function' === typeof value) {
                el.addEventListener(key.substring(2), value);
            } else {
                el.setAttribute(key, true === value ? '' : String(value));
            }
        });

        (children || []).forEach(function (child) {
            if (null === child || undefined === child || false === child) {
                return;
            }

            el.appendChild('string' === typeof child || 'number' === typeof child ? document.createTextNode(String(child)) : child);
        });

        return el;
    }

    function App(root) {
        this.root = root;
        this.config = JSON.parse(root.getAttribute('data-ps-embeddings') || '{}');
        // Old cached pages had no view marker and still use the legacy combined endpoints.
        this.view = this.config.view || 'legacy';
        this.t = I18N[this.config.language] || I18N.en;
        this.locale = {de: 'de-DE', en: 'en-GB', fr: 'fr-FR', es: 'es-ES', it: 'it-IT'}[this.config.language] || 'en-GB';
        // decimal separator of the back end language (comma in de, fr, es, it)
        this.decimalComma = 'en' !== this.config.language;
        this.period = '30d';
        this.chart = null;
        this.overview = null;
        this.ledgerItems = [];
        this.ledgerCursor = null;
        this.polling = null;
    }

    App.prototype.tr = function (key, values) {
        var text = String(this.t[key] || key);

        Object.keys(values || {}).forEach(function (name) {
            text = text.split('{' + name + '}').join(String(values[name]));
        });

        return text;
    };

    App.prototype.money = function (value, digits) {
        var number = parseFloat(value || 0);

        return number.toLocaleString(this.locale, {minimumFractionDigits: digits || 2, maximumFractionDigits: digits || 2}) + ' €';
    };

    App.prototype.number = function (value) {
        return Math.round(parseFloat(value || 0)).toLocaleString(this.locale);
    };

    App.prototype.date = function (value) {
        if (!value) {
            return '–';
        }

        var date = new Date(value);

        return isNaN(date.getTime()) ? String(value) : date.toLocaleDateString(this.locale);
    };

    App.prototype.request = function (method, endpoint, params, body) {
        var url = endpoint;

        if (params) {
            var query = new URLSearchParams();

            Object.keys(params).forEach(function (key) {
                if (null !== params[key] && undefined !== params[key] && '' !== params[key]) {
                    query.set(key, params[key]);
                }
            });

            if (query.toString()) {
                url += (url.indexOf('?') >= 0 ? '&' : '?') + query.toString();
            }
        }

        var headers = {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'};
        var options = {method: method, credentials: 'same-origin', headers: headers};

        if ('GET' !== method) {
            headers['Content-Type'] = 'application/json';
            headers['X-CSRF-Token'] = this.config.token;
            options.body = JSON.stringify(body || {});
        }

        var t = this.t;
        var controller = window.AbortController ? new AbortController() : null;
        var timer = null;

        if (controller) {
            options.signal = controller.signal;
            timer = setTimeout(function () {
                controller.abort();
            }, REQUEST_TIMEOUT);
        }

        var done = function () {
            if (timer) {
                clearTimeout(timer);
            }
        };

        return fetch(url, options).catch(function (error) {
            done();

            if (error && 'AbortError' === error.name) {
                var timeout = new Error(t.timeout);
                timeout.status = 0;
                throw timeout;
            }

            throw error;
        }).then(function (response) {
            done();

            return response.json().catch(function () {
                return {error: 'HTTP ' + response.status};
            }).then(function (data) {
                if (!response.ok) {
                    var error = new Error(data.error || ('HTTP ' + response.status));
                    error.data = data;
                    error.status = response.status;
                    throw error;
                }

                return data;
            });
        });
    };

    App.prototype.endpoint = function (name, id) {
        return String(this.config.endpoints[name]).replace('__ID__', encodeURIComponent(id || ''));
    };

    App.prototype.notice = function (text, type, extra) {
        return h('div', {class: 'ps-emb__notice' + (type ? ' ps-emb__notice--' + type : ''), role: 'error' === type ? 'alert' : null}, [h('p', {text: text})].concat(extra || []));
    };

    App.prototype.errorNotice = function (error) {
        var data = (error && error.data) || {};
        var items = [];

        Object.keys(data.fields || {}).forEach(function (field) {
            items.push(h('li', {text: field + ': ' + data.fields[field].join(' ')}));
        });

        return this.notice((error && error.message) || String(error), 'error', items.length ? [h('ul', {}, items)] : []);
    };

    App.prototype.start = function () {
        this.root.textContent = '';
        var wallet = 'wallet' === this.view;
        this.header = h('div', {class: 'ps-emb__header'}, [
            h('div', {}, [
                h('h1', {class: 'ps-emb__title', text: wallet ? this.t.walletTitle : this.t.title}),
                h('p', {class: 'ps-emb__subtitle', text: wallet ? this.t.walletSubtitle : this.t.subtitle}),
                this.config.credentialsUrl ? h('p', {}, [h('a', {href: this.config.credentialsUrl, text: this.t.settings})]) : null
            ]),
            h('button', {type: 'button', class: 'tl_submit', onclick: this.load.bind(this, true), text: this.t.refresh})
        ]);
        this.status = h('div', {class: 'ps-emb__status', 'aria-live': 'polite'});
        this.body = h('div', {});
        this.root.appendChild(this.header);
        this.root.appendChild(this.status);
        this.root.appendChild(this.body);
        this.load(false);
    };

    App.prototype.load = function (refresh) {
        var self = this;
        this.status.textContent = this.t.loading;

        return this.request('GET', this.config.endpoints.overview, refresh ? {refresh: 1} : null).then(function (data) {
            self.overview = data;
            self.status.textContent = '';
            self.render(refresh);
        }).catch(function (error) {
            self.status.textContent = '';
            self.body.textContent = '';
            self.body.appendChild(self.errorNotice(error));
        });
    };

    App.prototype.render = function (refresh) {
        var data = this.overview;
        this.body.textContent = '';

        if ('embeddings' === this.view) {
            this.body.appendChild(h('p', {class: 'ps-emb__muted', text: this.tr('model', {m: data.model, d: data.dimensions})}));
            this.body.appendChild(this.renderState());

            if (data.account) {
                this.body.appendChild(this.renderUsageSection(refresh));
            } else {
                this.body.appendChild(this.notice(this.t.noAccess));
                this.body.appendChild(this.renderLocal());
            }

            return;
        }

        if (!data.account) {
            this.body.appendChild(this.renderNoAccess());

            return;
        }

        if ('legacy' === this.view) {
            this.body.appendChild(h('p', {class: 'ps-emb__muted', text: this.tr('model', {m: data.model, d: data.dimensions}) + (data.price && null !== data.price.per_million ? ' · ' + this.tr('price', {p: String(data.price.per_million).replace('.', this.decimalComma ? ',' : '.')}) : '')}));
        }
        this.body.appendChild(this.renderState());
        this.body.appendChild(this.renderCredit());
        if ('legacy' === this.view) {
            this.body.appendChild(this.renderUsageSection(refresh));
        }
        this.body.appendChild(this.renderPackages());
        this.body.appendChild(this.renderBookings(refresh));
        this.body.appendChild(this.renderNotifications());
    };

    App.prototype.renderState = function () {
        var data = this.overview;
        var box = h('div', {});
        var self = this;

        if (data.unreadable_key) {
            box.appendChild(this.notice(this.t.unreadableKey, 'error'));
        }

        if ('wallet' !== this.view && !data.enabled) {
            box.appendChild(this.notice(this.t.disabled));
        }

        if ('credit' === data.blocked) {
            box.appendChild(this.notice(this.t.blockedCredit, 'error'));
        } else if ('auth' === data.blocked) {
            box.appendChild(this.notice(this.t.blockedAuth + (data.blocked_message ? ' (' + data.blocked_message + ')' : ''), 'error', this.config.credentialsUrl ? [h('p', {}, [h('a', {href: this.config.credentialsUrl, text: this.t.enterKey})])] : []));
        }

        if (data.account && !data.separate_keys) {
            var extra = [];

            if (this.config.endpoints.search_key && data.permissions && data.permissions.manage) {
                var button = h('button', {type: 'button', class: 'tl_submit', text: this.t.createSearchKey});
                var status = h('span', {class: 'ps-emb__status', 'aria-live': 'polite'});
                button.addEventListener('click', function () {
                    button.disabled = true;
                    self.request('POST', self.config.endpoints.search_key).then(function () {
                        status.textContent = self.t.searchKeyCreated;
                        self.load(true);
                    }).catch(function (error) {
                        button.disabled = false;
                        status.textContent = error.message;
                    });
                });
                extra.push(h('div', {class: 'ps-emb__buttons'}, [button, status]));
            }

            box.appendChild(this.notice(this.t.noSearchKey, null, extra));
        }

        var pending = (data.local && data.local.pending_documents) || 0;

        if (pending > 0 && this.config.endpoints.catch_up) {
            var catchUp = h('button', {type: 'button', class: 'tl_submit', text: this.t.catchUp});
            var catchStatus = h('span', {class: 'ps-emb__status', 'aria-live': 'polite'});
            catchUp.addEventListener('click', function () {
                catchUp.disabled = true;
                self.request('POST', self.config.endpoints.catch_up).then(function (result) {
                    catchStatus.textContent = result.message || self.tr('caughtUp', {n: result.requeued || 0});
                }).catch(function (error) {
                    catchStatus.textContent = error.message;
                }).then(function () {
                    catchUp.disabled = false;
                });
            });
            box.appendChild(this.notice(this.tr('pending', {n: pending}), null, [h('div', {class: 'ps-emb__buttons'}, [catchUp, catchStatus])]));
        }

        return box;
    };

    App.prototype.sectionError = function (section) {
        var error = (this.overview.errors || {})[section];

        return error ? this.notice(error.message + (error.scope ? ' (scope ' + error.scope + ')' : ''), 'error') : null;
    };

    App.prototype.renderCredit = function () {
        var wallet = this.overview.wallet || {};
        var t = this.t;
        var self = this;
        var section = h('section', {class: 'ps-emb__section', 'aria-labelledby': 'ps-emb-credit'}, [h('h2', {id: 'ps-emb-credit', text: t.credit})]);
        var error = this.sectionError('wallet');

        if (error) {
            section.appendChild(error);

            return section;
        }

        section.appendChild(h('div', {class: 'ps-emb__tiles'}, [
            this.tile(t.available, this.money(wallet.available), t.net, wallet.blocked || parseFloat(wallet.available || 0) <= 0 ? 'ps-emb__bad' : 'ps-emb__good'),
            this.tile(t.reserved, this.money(wallet.reserved), t.net),
            this.tile(t.state, wallet.blocked || parseFloat(wallet.available || 0) <= 0 ? t.blocked : t.active, null, wallet.blocked || parseFloat(wallet.available || 0) <= 0 ? 'ps-emb__bad' : 'ps-emb__good')
        ]));

        // warnings: no credit, credit below the notification threshold (credit does not expire)
        var notices = h('div', {});

        if ('credit' !== this.overview.blocked && (wallet.blocked || parseFloat(wallet.available || 0) <= 0)) {
            notices.appendChild(this.notice(this.t.noCredit, 'error'));
        }

        var notifications = this.overview.notifications || {};
        var base = parseFloat(wallet.balance_after_last_topup || wallet.threshold_base || 0);

        if (base > 0 && notifications.threshold_percent && parseFloat(wallet.available || 0) <= base * (1 - notifications.threshold_percent / 100)) {
            notices.appendChild(this.notice(this.tr('lowCredit', {p: notifications.threshold_percent})));
        }

        section.appendChild(notices);

        if ((wallet.lots || []).length) {
            section.appendChild(h('h3', {text: t.lots}));
            section.appendChild(this.table([t.purchased, t.source, t.original, t.remaining], (wallet.lots || []).map(function (lot) {
                return [self.date(lot.purchased_at), lot.source || '', {num: self.money(lot.original_amount)}, {num: self.money(lot.remaining_amount)}];
            })));
        }

        return section;
    };

    App.prototype.tile = function (label, value, sub, cls) {
        return h('div', {class: 'ps-emb__tile'}, [
            h('span', {class: 'ps-emb__tile-label', text: label}),
            h('span', {class: 'ps-emb__tile-value' + (cls ? ' ' + cls : ''), text: value}),
            sub ? h('span', {class: 'ps-emb__tile-sub', text: sub}) : null
        ]);
    };

    App.prototype.table = function (headers, rows) {
        return h('div', {class: 'ps-emb__table-wrap'}, [h('table', {class: 'ps-emb__table'}, [
            h('thead', {}, [h('tr', {}, headers.map(function (header) {
                return h('th', {scope: 'col', text: header});
            }))]),
            h('tbody', {}, rows.map(function (row) {
                return h('tr', {}, row.map(function (cell) {
                    if (cell instanceof Node) {
                        return h('td', {}, [cell]);
                    }

                    if (cell && 'object' === typeof cell && 'num' in cell) {
                        return h('td', {class: 'ps-emb__num', text: cell.num});
                    }

                    return h('td', {text: null === cell || undefined === cell ? '' : cell});
                }));
            }))
        ])]);
    };

    App.prototype.renderUsageSection = function (refresh) {
        var t = this.t;
        var self = this;
        var section = h('section', {class: 'ps-emb__section', 'aria-labelledby': 'ps-emb-usage'}, [h('h2', {id: 'ps-emb-usage', text: t.usage})]);
        var buttons = ['7d', '30d', 'month', '12m'].map(function (period) {
            return h('button', {type: 'button', class: 'tl_submit ps-emb__period', 'aria-pressed': period === self.period ? 'true' : 'false', 'data-period': period, text: t['p' + period]});
        });
        var content = h('div', {'aria-live': 'polite'});

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                self.period = button.getAttribute('data-period');
                buttons.forEach(function (b) {
                    b.setAttribute('aria-pressed', b === button ? 'true' : 'false');
                });
                self.loadUsage(content, false);
            });
        });

        section.appendChild(h('div', {class: 'ps-emb__periods', role: 'group', 'aria-label': t.usage}, buttons));
        section.appendChild(content);
        section.appendChild(this.renderLocal());
        this.loadUsage(content, refresh);

        return section;
    };

    App.prototype.loadUsage = function (content, refresh) {
        var self = this;
        var t = this.t;
        content.textContent = t.loading;

        this.request('GET', this.config.endpoints.usage, {period: this.period, refresh: refresh ? 1 : null}).then(function (usage) {
            content.textContent = '';

            var canvas = h('canvas', {role: 'img', 'aria-label': t.usage + ': ' + t.tokens + ' / ' + t.cost});
            content.appendChild(h('div', {class: 'ps-emb__chart'}, [canvas]));
            content.appendChild(h('div', {class: 'ps-emb__tiles'}, [
                self.tile(t.requests, self.number(usage.totals.requests)),
                self.tile(t.tokens, self.number(usage.totals.tokens)),
                self.tile(t.costShort, self.money(usage.totals.cost, 4), t.net)
            ]));

            if (usage.split_available) {
                var rows = [];

                ['indexing', 'search', 'other'].forEach(function (part) {
                    var value = usage.split[part];

                    if (value) {
                        rows.push([t[part], {num: self.number(value.requests)}, {num: self.number(value.tokens)}, {num: self.money(value.cost, 4)}]);
                    }
                });

                if (rows.length) {
                    content.appendChild(h('h3', {text: t.split}));
                    content.appendChild(self.table(['', t.requests, t.tokens, t.costShort], rows));
                }
            } else {
                content.appendChild(h('p', {class: 'ps-emb__muted', text: t.splitUnavailable}));
            }

            self.drawChart(canvas, usage.series, usage.granularity);
        }).catch(function (error) {
            content.textContent = '';
            content.appendChild(self.errorNotice(error));
        });
    };

    App.prototype.drawChart = function (canvas, series, granularity) {
        if ('undefined' === typeof window.Chart) {
            return;
        }

        if (this.chart) {
            this.chart.destroy();
        }

        var style = getComputedStyle(this.root);
        var accent = style.getPropertyValue('--ps-accent').trim() || '#f47c00';
        var focus = style.getPropertyValue('--ps-focus').trim() || '#006494';
        var text = style.getPropertyValue('color') || '#222';
        var self = this;

        this.chart = new window.Chart(canvas, {
            type: 'bar',
            data: {
                labels: series.map(function (row) {
                    // 12 months come per month (bluebot keeps older months only as monthly totals)
                    return 'month' === granularity
                        ? new Date(row.day + 'T00:00:00').toLocaleDateString(self.locale, {month: 'short', year: 'numeric'})
                        : self.date(row.day + 'T00:00:00');
                }),
                datasets: [
                    {label: this.t.tokens, data: series.map(function (row) { return row.tokens; }), backgroundColor: accent, yAxisID: 'y'},
                    {label: this.t.cost, type: 'line', data: series.map(function (row) { return row.cost; }), borderColor: focus, backgroundColor: focus, yAxisID: 'y1', tension: .2, pointRadius: 2}
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                interaction: {mode: 'index', intersect: false},
                plugins: {legend: {labels: {color: text}}},
                scales: {
                    x: {ticks: {color: text, maxRotation: 0, autoSkip: true}},
                    y: {beginAtZero: true, position: 'left', ticks: {color: text}},
                    y1: {beginAtZero: true, position: 'right', grid: {drawOnChartArea: false}, ticks: {color: text}}
                }
            }
        });
    };

    App.prototype.renderLocal = function () {
        var local = this.overview.local || {};
        var t = this.t;
        var searches = local.searches || {};

        return h('div', {}, [
            h('h3', {text: t.local}),
            h('div', {class: 'ps-emb__tiles'}, [
                this.tile(t.chunks, this.number((local.embedded || 0) + (local.missing || 0)), this.number(local.embedded || 0) + ' ' + t.withVector + ' · ' + this.number(local.missing || 0) + ' ' + t.missing),
                this.tile(t.cachedVectors, this.number(local.cached || 0), this.number(local.cached_tokens || 0) + ' ' + t.tokens),
                this.tile(t.pendingDocs, this.number(local.pending_documents || 0)),
                this.tile(t.searches30, this.number(searches.last_30_days || 0)),
                this.tile(t.hitRate, Math.round((searches.hit_rate || 0) * 100) + ' %', 'measured' === searches.hit_rate_source ? t.measured : t.estimated)
            ])
        ]);
    };

    App.prototype.renderPackages = function () {
        var data = this.overview;
        var t = this.t;
        var self = this;
        var rec = data.recommendation || {};
        var section = h('section', {class: 'ps-emb__section', 'aria-labelledby': 'ps-emb-buy'}, [h('h2', {id: 'ps-emb-buy', text: t.buy}), h('p', {class: 'ps-emb__muted', text: t.buyHint})]);
        var error = this.sectionError('packages');

        if (error) {
            section.appendChild(error);

            return section;
        }

        var note = {covered: this.tr('coveredNote', {m: rec.months || 12}), small_need: t.smallNote, exceeds_largest: t.largestNote, price_unknown: t.priceUnknown}[rec.note];

        if (note) {
            section.appendChild(this.notice(note, 'covered' === rec.note ? 'ok' : null));
        }

        var grid = h('div', {class: 'ps-emb__packages'});

        (data.packages || []).forEach(function (pkg) {
            var recommended = rec.recommended === pkg.id;
            var searches = rec.searches_per_package && rec.searches_per_package[pkg.id];
            var button = null;
            // status directly above the clicked button, so the result is not missed further down the page
            var status = null;

            if (data.permissions && data.permissions.buy) {
                button = h('button', {type: 'button', class: 'tl_submit', text: t.buyButton + ' (' + self.money(pkg.amount, 0) + ')'});
                status = h('div', {class: 'ps-emb__status ps-emb__package-status', 'aria-live': 'polite'});
                button.addEventListener('click', function () {
                    self.buy(pkg, button, status);
                });
            }

            grid.appendChild(h('div', {class: 'ps-emb__package' + (recommended ? ' ps-emb__package--recommended' : '')}, [
                recommended ? h('span', {class: 'ps-emb__badge', text: t.recommended}) : null,
                h('span', {class: 'ps-emb__package-amount', text: self.money(pkg.amount, 0)}),
                h('span', {class: 'ps-emb__muted', text: t.net + ' · ' + (pkg.validity_months || 12) + ' Mon.'}),
                searches ? h('span', {class: 'ps-emb__muted', text: self.tr(rec.chat_monthly_cost > 0 ? 'searchesPerPackageChat' : 'searchesPerPackage', {n: self.number(searches)})}) : null,
                recommended && null !== rec.reach_months ? h('span', {class: 'ps-emb__muted', text: self.tr('reach', {m: rec.reach_months > 120 ? '> 120' : '~ ' + String(rec.reach_months).replace('.', self.decimalComma ? ',' : '.')})}) : null,
                status,
                button
            ]));
        });

        section.appendChild(grid);

        if (!(data.permissions && data.permissions.buy)) {
            section.appendChild(h('p', {class: 'ps-emb__muted', text: t.noBuy}));
        }

        section.appendChild(this.renderCalculation(rec));

        return section;
    };

    App.prototype.renderCalculation = function (rec) {
        var t = this.t;
        var price = rec.price_per_million;
        var self = this;
        var cost = function (tokens) {
            return null === price || undefined === price ? '' : ' = ' + self.money(tokens * price / 1000000, 4);
        };

        if (undefined === rec.total_tokens) {
            return h('div', {});
        }

        var rows = [
            [t.oneTime, this.number(rec.one_time_tokens) + ' ' + t.tokens + cost(rec.one_time_tokens)],
            [t.monthlyContent, this.number(rec.monthly_content_tokens) + ' ' + t.tokens + cost(rec.monthly_content_tokens) + (rec.monthly_content_assumed ? ' – ' + t.assumedContent : '')],
            [t.monthlySearch, this.number(rec.monthly_search_tokens) + ' ' + t.tokens + cost(rec.monthly_search_tokens) + ' (' + this.tr('searchesInfo', {n: this.number(rec.monthly_searches), t: rec.query_tokens, h: Math.round((rec.cache_hit_rate || 0) * 100)}) + ')'],
            [this.tr('totalNeed', {m: rec.months}), rec.chat_monthly_cost > 0 && null !== rec.total_cost ? this.tr('totalWithChat', {
                t: this.number(rec.total_tokens),
                e: this.money(rec.total_tokens * price / 1000000, 4),
                c: this.money(rec.chat_monthly_cost * rec.months, 4),
                s: this.money(rec.total_cost, 4)
            }) : this.number(rec.total_tokens) + ' ' + t.tokens + cost(rec.total_tokens)],
            [t.minusCredit, this.money(rec.available, 4)],
            [t.remainingNeed, null === rec.need ? '–' : this.money(rec.need, 4)]
        ];

        if (rec.chat_source) {
            rows.splice(3, 0, [t.monthlyChat, null === rec.chat_cost_per_answer || undefined === rec.chat_cost_per_answer ? t.chatPriceUnknown : this.money(rec.chat_monthly_cost, 4) + ' (' + this.tr('chatInfo', {
                n: this.number(rec.chat_monthly_answers),
                h: Math.round((rec.chat_cache_rate || 0) * 100),
                c: this.money(rec.chat_cost_per_answer, 5)
            }) + ') – ' + ('measured' === rec.chat_source ? t.chatMeasured : t.chatEstimated)]);
        }

        var list = h('dl', {class: 'ps-emb__calc'});

        rows.forEach(function (row) {
            list.appendChild(h('dt', {text: row[0]}));
            list.appendChild(h('dd', {text: row[1]}));
        });

        list.appendChild(h('dd', {class: 'ps-emb__muted', text: this.tr('factor', {f: this.decimalComma ? String(rec.token_factor).replace('.', ',') : rec.token_factor, s: rec.token_factor_measured ? t.measured : t.factorDefault})}));

        return h('details', {}, [h('summary', {text: t.calc}), list]);
    };

    App.prototype.uuid = function () {
        if (window.crypto && window.crypto.randomUUID) {
            return window.crypto.randomUUID();
        }

        var bytes = new Uint8Array(16);
        window.crypto.getRandomValues(bytes);

        return Array.prototype.map.call(bytes, function (b) {
            return ('0' + b.toString(16)).slice(-2);
        }).join('');
    };

    App.prototype.buy = function (pkg, button, status) {
        var self = this;
        var t = this.t;
        var buttons = this.body.querySelectorAll('.ps-emb__package .tl_submit');

        // guard against double clicks: one idempotency key per click, all buy buttons disabled
        Array.prototype.forEach.call(buttons, function (b) {
            b.disabled = true;
        });

        // only the clicked package shows a state
        Array.prototype.forEach.call(this.body.querySelectorAll('.ps-emb__package-status'), function (el) {
            el.textContent = '';
        });

        if (this.polling) {
            clearTimeout(this.polling);
            this.polling = null;
        }

        // open the tab within the click (pop-up blockers), the checkout URL follows
        var tab = window.open('', '_blank');

        if (tab) {
            // a blank tab looks like "nothing happens": show what is going on until the checkout loads
            try {
                tab.document.title = t.checkoutPreparing;
                tab.document.body.style.font = '16px/1.5 system-ui, sans-serif';
                tab.document.body.style.padding = '2em';
                tab.document.body.textContent = t.checkoutPreparing;
            } catch (e) {
                // ignore: the tab is only a placeholder
            }
        }

        status.textContent = t.loading;

        this.request('POST', this.config.endpoints.buy, null, {package_id: pkg.id, idempotency_key: this.uuid()}).then(function (topup) {
            status.textContent = '';

            if (!topup.checkout_url) {
                throw new Error('No checkout URL.');
            }

            if (tab && !tab.closed) {
                tab.opener = null;
                tab.location.href = topup.checkout_url;
                status.appendChild(document.createTextNode(self.tr('checkoutOpened', {s: (t.statuses[topup.status] || topup.status)}) + ' '));
            } else {
                status.appendChild(document.createTextNode(t.checkoutBlocked + ' '));
            }

            status.appendChild(h('a', {href: topup.checkout_url, target: '_blank', rel: 'noopener noreferrer', text: t.checkoutLink}));
            self.poll(topup.id, status);
        }).catch(function (error) {
            if (tab && !tab.closed) {
                tab.close();
            }

            status.textContent = '';
            status.appendChild(self.errorNotice(error));
        }).then(function () {
            Array.prototype.forEach.call(buttons, function (b) {
                b.disabled = false;
            });
        });
    };

    App.prototype.poll = function (id, status) {
        var self = this;
        var t = this.t;
        var started = Date.now();
        var line = h('p', {text: t.topupWaiting});
        status.appendChild(line);

        if (this.polling) {
            clearTimeout(this.polling);
        }

        var check = function (manual) {
            self.request('GET', self.endpoint('topup', id)).then(function (topup) {
                if ('completed' === topup.status) {
                    var message = t.topupCompleted + (topup.catch_up && topup.catch_up.requeued ? ' ' + self.tr('caughtUp', {n: topup.catch_up.requeued}) : '');
                    line.textContent = message;
                    // the reload re-renders the packages, so the message moves to the page status
                    self.load(true).then(function () {
                        self.status.textContent = message;
                    });

                    return;
                }

                if ('pending' !== topup.status) {
                    line.textContent = self.tr('topupFailed', {s: t.statuses[topup.status] || topup.status});

                    return;
                }

                if (!manual && Date.now() - started < POLL_MAX) {
                    self.polling = setTimeout(check, POLL_INTERVAL);

                    return;
                }

                line.textContent = t.topupTimeout + ' ';
                var again = h('button', {type: 'button', class: 'tl_submit', text: t.checkStatus});
                again.addEventListener('click', function () {
                    line.textContent = t.topupWaiting;
                    check(true);
                });
                line.appendChild(again);
            }).catch(function (error) {
                line.textContent = error.message;
            });
        };

        this.polling = setTimeout(check, POLL_INTERVAL);
    };

    App.prototype.renderBookings = function (refresh) {
        var t = this.t;
        var self = this;
        var section = h('section', {class: 'ps-emb__section', 'aria-labelledby': 'ps-emb-bookings'}, [h('h2', {id: 'ps-emb-bookings', text: t.bookings})]);
        var topups = h('div', {}, [t.loading]);
        var ledger = h('div', {}, [t.loading]);

        section.appendChild(h('h3', {text: t.topups}));
        section.appendChild(topups);
        section.appendChild(h('h3', {text: t.ledger}));
        section.appendChild(ledger);

        this.request('GET', this.config.endpoints.topups, refresh ? {refresh: 1} : null).then(function (list) {
            topups.textContent = '';

            if (!(list.data || []).length) {
                topups.appendChild(h('p', {class: 'ps-emb__muted', text: t.noTopups}));

                return;
            }

            topups.appendChild(self.table([t.date, t.package, t.amount, t.status, t.invoice], list.data.map(function (topup) {
                var cell = 'completed' === topup.status || 'refunded' === topup.status || 'partially_refunded' === topup.status ? self.invoiceButton(topup.id) : '';
                return [self.date(topup.created_at), topup.package_id, {num: self.money(topup.amount)}, t.statuses[topup.status] || topup.status, cell];
            })));
        }).catch(function (error) {
            topups.textContent = '';
            topups.appendChild(self.errorNotice(error));
        });

        this.ledgerItems = [];
        this.ledgerCursor = null;
        this.loadLedger(ledger, refresh);

        return section;
    };

    App.prototype.invoiceButton = function (id) {
        var self = this;
        var button = h('button', {type: 'button', class: 'tl_submit', text: this.t.openInvoice});

        // the link is valid for an hour: only fetched on click
        button.addEventListener('click', function () {
            var tab = window.open('', '_blank');
            button.disabled = true;

            self.request('GET', self.endpoint('invoice', id)).then(function (invoice) {
                if (tab && !tab.closed) {
                    tab.opener = null;
                    tab.location.href = invoice.url;
                } else {
                    button.parentNode.appendChild(h('a', {href: invoice.url, target: '_blank', rel: 'noopener noreferrer', text: self.t.openInvoice}));
                }
            }).catch(function (error) {
                if (tab && !tab.closed) {
                    tab.close();
                }

                button.parentNode.appendChild(h('span', {class: 'ps-emb__fielderror', text: error.message}));
            }).then(function () {
                button.disabled = false;
            });
        });

        return button;
    };

    App.prototype.loadLedger = function (container, refresh) {
        var self = this;
        var t = this.t;

        this.request('GET', this.config.endpoints.ledger, {cursor: this.ledgerCursor, refresh: refresh ? 1 : null}).then(function (page) {
            self.ledgerItems = self.ledgerItems.concat(page.data || []);
            self.ledgerCursor = page.has_more ? page.next_cursor : null;
            container.textContent = '';
            container.appendChild(self.table([t.date, t.type, t.service, t.amount, t.balance], self.ledgerItems.map(function (entry) {
                return [self.date(entry.created_at), t.ledgerTypes[entry.type] || entry.type, t.services[entry.service] || entry.service || '—', {num: self.money(entry.amount, 6)}, {num: self.money(entry.balance_after, 6)}];
            })));

            if (self.ledgerCursor) {
                var more = h('button', {type: 'button', class: 'tl_submit', text: t.more});
                more.addEventListener('click', function () {
                    more.disabled = true;
                    self.loadLedger(container, false);
                });
                container.appendChild(h('div', {class: 'ps-emb__buttons'}, [more]));
            }
        }).catch(function (error) {
            container.textContent = '';
            container.appendChild(self.errorNotice(error));
        });
    };

    App.prototype.renderNotifications = function () {
        var t = this.t;
        var self = this;
        var settings = this.overview.notifications || {};
        var canManage = this.overview.permissions && this.overview.permissions.manage;
        var section = h('section', {class: 'ps-emb__section', 'aria-labelledby': 'ps-emb-notifications'}, [h('h2', {id: 'ps-emb-notifications', text: t.notifications})]);
        var error = this.sectionError('notifications');

        if (error) {
            section.appendChild(error);

            return section;
        }

        var threshold = h('input', {type: 'number', id: 'ps-emb-threshold', class: 'tl_text', min: 1, max: 99, value: settings.threshold_percent || 80, disabled: !canManage});
        var zero = h('input', {type: 'checkbox', id: 'ps-emb-zero', class: 'tl_checkbox', disabled: !canManage});
        zero.checked = !!settings.notify_on_zero;
        var email = h('input', {type: 'email', id: 'ps-emb-email', class: 'tl_text', value: settings.email || '', disabled: !canManage, autocomplete: 'email'});
        var status = h('span', {class: 'ps-emb__status', 'aria-live': 'polite'});
        var form = h('form', {class: 'ps-emb__form', novalidate: true}, [
            h('div', {class: 'ps-emb__field'}, [h('label', {for: 'ps-emb-threshold', text: t.threshold}), threshold]),
            h('div', {class: 'ps-emb__field'}, [h('label', {for: 'ps-emb-email', text: t.notifyEmail}), email]),
            h('div', {class: 'ps-emb__field ps-emb__field--wide ps-emb__check'}, [zero, h('label', {for: 'ps-emb-zero', text: t.notifyZero})])
        ]);

        section.appendChild(form);

        if (canManage) {
            var save = h('button', {type: 'submit', class: 'tl_submit', text: t.save});
            form.appendChild(h('div', {class: 'ps-emb__buttons ps-emb__field--wide'}, [save, status]));
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                save.disabled = true;
                status.textContent = '';
                self.request('POST', self.config.endpoints.notifications, null, {threshold_percent: parseInt(threshold.value, 10), notify_on_zero: zero.checked, email: email.value}).then(function () {
                    status.textContent = t.saved;
                }).catch(function (error) {
                    status.textContent = '';
                    status.appendChild(self.errorNotice(error));
                }).then(function () {
                    save.disabled = false;
                });
            });
        } else {
            section.appendChild(h('p', {class: 'ps-emb__muted', text: t.noManageNotifications}));
        }

        return section;
    };

    App.prototype.renderNoAccess = function () {
        var t = this.t;
        var section = h('section', {class: 'ps-emb__section', 'aria-labelledby': 'ps-emb-access'}, [
            h('h2', {id: 'ps-emb-access', text: t.noAccess}),
            h('p', {text: t.noAccessText})
        ]);

        if (this.overview.unreadable_key) {
            section.appendChild(this.notice(t.unreadableKey, 'error'));
        }

        if (this.config.credentialsUrl) {
            section.appendChild(h('p', {}, [h('a', {href: this.config.credentialsUrl, text: '1. ' + t.enterKey})]));
        }

        section.appendChild(h('h3', {text: '2. ' + t.register}));

        if (!(this.overview.permissions && this.overview.permissions.manage)) {
            section.appendChild(h('p', {class: 'ps-emb__muted', text: t.noManage}));

            return section;
        }

        section.appendChild(this.registerForm());
        section.appendChild(h('h3', {text: '3. ' + t.recoverTitle}));
        section.appendChild(h('p', {class: 'ps-emb__muted', text: t.recoverText}));
        section.appendChild(this.recoverForm());

        return section;
    };

    /**
     * Requests the recovery code and replaces the given form with the code form.
     */
    App.prototype.startRecover = function (email, form, button, status) {
        var self = this;
        button.disabled = true;
        status.textContent = this.t.loading;

        return this.request('POST', this.config.endpoints.recover, null, {email: email}).then(function () {
            form.replaceWith(self.verifyForm(email, true));
        }).catch(function (error) {
            status.textContent = '';
            status.appendChild(self.errorNotice(error));
            button.disabled = false;
        });
    };

    App.prototype.recoverForm = function () {
        var t = this.t;
        var self = this;
        var email = h('input', {type: 'email', id: 'ps-emb-recover-email', name: 'email', class: 'tl_text', required: true, autocomplete: 'email', 'aria-describedby': 'ps-emb-recover-email-error'});
        var status = h('div', {class: 'ps-emb__status', 'aria-live': 'polite'});
        var submit = h('button', {type: 'submit', class: 'tl_submit', text: t.recoverSubmit});
        var form = h('form', {class: 'ps-emb__form', novalidate: true}, [
            this.field('ps-emb-recover-email', t.email, email),
            h('div', {class: 'ps-emb__buttons ps-emb__field--wide'}, [submit]),
            h('div', {class: 'ps-emb__field--wide'}, [status])
        ]);

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            self.startRecover(email.value.trim(), form, submit, status);
        });

        return form;
    };

    App.prototype.field = function (id, label, input, wide) {
        return h('div', {class: 'ps-emb__field' + (wide ? ' ps-emb__field--wide' : '')}, [h('label', {for: id, text: label}), input, h('span', {class: 'ps-emb__fielderror', id: id + '-error', 'aria-live': 'polite'})]);
    };

    App.prototype.registerForm = function () {
        var t = this.t;
        var self = this;
        var input = function (id, type, required, extra) {
            return h('input', Object.assign({type: type || 'text', id: 'ps-emb-' + id, name: id, class: 'tl_text', required: !!required, 'aria-describedby': 'ps-emb-' + id + '-error'}, extra || {}));
        };
        var type = h('select', {id: 'ps-emb-customer_type', name: 'customer_type', class: 'tl_select'}, [
            h('option', {value: 'business', text: t.business}),
            h('option', {value: 'consumer', text: t.consumer})
        ]);
        var terms = h('input', {type: 'checkbox', id: 'ps-emb-accept_terms', class: 'tl_checkbox', required: true});
        var privacy = h('input', {type: 'checkbox', id: 'ps-emb-accept_privacy', class: 'tl_checkbox', required: true});
        var link = function (url, text) {
            return url ? h('a', {href: url, target: '_blank', rel: 'noopener noreferrer', text: text}) : null;
        };
        var status = h('div', {class: 'ps-emb__status', 'aria-live': 'polite'});
        var submit = h('button', {type: 'submit', class: 'tl_submit', text: t.submitRegister});
        var company = this.field('ps-emb-company_name', t.company, input('company_name', 'text', false, {autocomplete: 'organization'}));
        var vat = this.field('ps-emb-vat_id', t.vatId, input('vat_id'));

        var form = h('form', {class: 'ps-emb__form', novalidate: true}, [
            this.field('ps-emb-email', t.email, input('email', 'email', true, {autocomplete: 'email'})),
            this.field('ps-emb-customer_type', t.customerType, type),
            this.field('ps-emb-name', t.name, input('name', 'text', true, {autocomplete: 'name'})),
            company,
            vat,
            this.field('ps-emb-line1', t.line1, input('line1', 'text', false, {autocomplete: 'address-line1'})),
            this.field('ps-emb-line2', t.line2, input('line2', 'text', false, {autocomplete: 'address-line2'})),
            this.field('ps-emb-postal_code', t.postalCode, input('postal_code', 'text', false, {autocomplete: 'postal-code'})),
            this.field('ps-emb-city', t.city, input('city', 'text', false, {autocomplete: 'address-level2'})),
            this.field('ps-emb-country_code', t.country, input('country_code', 'text', true, {maxlength: 2, value: 'DE', autocomplete: 'country'})),
            h('div', {class: 'ps-emb__field ps-emb__field--wide ps-emb__check'}, [terms, h('label', {for: 'ps-emb-accept_terms'}, [t.acceptTerms, ' ', link(this.config.termsUrl, t.terms)])]),
            h('div', {class: 'ps-emb__field ps-emb__field--wide ps-emb__check'}, [privacy, h('label', {for: 'ps-emb-accept_privacy'}, [t.acceptPrivacy, ' ', link(this.config.privacyUrl, t.privacy)])]),
            h('div', {class: 'ps-emb__buttons ps-emb__field--wide'}, [submit]),
            h('div', {class: 'ps-emb__field--wide'}, [status])
        ]);

        var toggle = function () {
            var business = 'business' === type.value;
            company.hidden = !business;
            vat.hidden = !business;
        };
        type.addEventListener('change', toggle);
        toggle();

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var value = function (name) {
                var el = form.querySelector('[name="' + name + '"]');
                return el ? el.value.trim() : '';
            };

            Array.prototype.forEach.call(form.querySelectorAll('.ps-emb__fielderror'), function (el) {
                el.textContent = '';
            });

            var payload = {
                email: value('email'),
                customer_type: type.value,
                name: value('name'),
                company_name: 'business' === type.value ? value('company_name') : '',
                vat_id: 'business' === type.value ? value('vat_id') : '',
                billing_address: {line1: value('line1'), line2: value('line2'), postal_code: value('postal_code'), city: value('city'), country_code: value('country_code').toUpperCase()},
                accept_terms: terms.checked,
                accept_privacy: privacy.checked
            };

            submit.disabled = true;
            status.textContent = t.loading;

            self.request('POST', self.config.endpoints.register, null, payload).then(function () {
                form.replaceWith(self.verifyForm(payload.email));
            }).catch(function (error) {
                status.textContent = '';

                if (error.data && 'account_exists' === error.data.code) {
                    var connect = h('button', {type: 'button', class: 'tl_submit', text: t.recoverButton});
                    var recoverStatus = h('div', {class: 'ps-emb__status', 'aria-live': 'polite'});
                    connect.addEventListener('click', function () {
                        self.startRecover(payload.email, form, connect, recoverStatus);
                    });
                    status.appendChild(self.notice(self.tr('accountExists', {e: payload.email}), null, [h('p', {}, [connect]), recoverStatus]));

                    return;
                }

                status.appendChild(self.errorNotice(error));
                var fields = (error.data && error.data.fields) || {};

                Object.keys(fields).forEach(function (field) {
                    var target = form.querySelector('#ps-emb-' + field.replace('billing_address.', '') + '-error');

                    if (target) {
                        target.textContent = fields[field].join(' ');
                    }
                });
            }).then(function () {
                submit.disabled = false;
            });
        });

        return form;
    };

    App.prototype.verifyForm = function (email, recover) {
        var t = this.t;
        var self = this;
        var code = h('input', {type: 'text', id: 'ps-emb-code', class: 'tl_text', required: true, autocomplete: 'one-time-code', inputmode: 'text'});
        var status = h('div', {class: 'ps-emb__status', 'aria-live': 'polite'});
        var submit = h('button', {type: 'submit', class: 'tl_submit', text: t.verify});
        var resend = h('button', {type: 'button', class: 'tl_submit', text: t.resend});
        var form = h('form', {class: 'ps-emb__form', novalidate: true}, [
            h('div', {class: 'ps-emb__field--wide'}, [this.notice(this.tr(recover ? 'recoverSent' : 'codeSent', {e: email}), 'ok')]),
            this.field('ps-emb-code', t.code, code),
            h('div', {class: 'ps-emb__buttons ps-emb__field--wide'}, [submit, resend]),
            h('div', {class: 'ps-emb__field--wide'}, [status])
        ]);

        resend.addEventListener('click', function () {
            resend.disabled = true;
            self.request('POST', recover ? self.config.endpoints.recover : self.config.endpoints.resend, null, {email: email}).then(function () {
                status.textContent = t.resent;
            }).catch(function (error) {
                status.textContent = error.message;
            }).then(function () {
                resend.disabled = false;
            });
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            submit.disabled = true;
            status.textContent = t.loading;

            self.request('POST', recover ? self.config.endpoints.recover_confirm : self.config.endpoints.verify, null, {token: code.value.trim()}).then(function (result) {
                var message = (recover ? t.connected : t.verified) + (result.message ? ' ' + result.message : '');
                status.textContent = message;
                // the reload renders the wallet instead of this form, so the message moves to the page status
                self.load(true).then(function () {
                    self.status.textContent = message;
                });
            }).catch(function (error) {
                status.textContent = '';
                status.appendChild(self.errorNotice(error));
                submit.disabled = false;
            });
        });

        return form;
    };

    function mountAll() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-ps-embeddings]'), function (root) {
            if (root.psEmbeddings) {
                return;
            }

            root.psEmbeddings = new App(root);
            root.psEmbeddings.start();
        });
    }

    window.PsEmbeddings = {mountAll: mountAll};

    if ('loading' === document.readyState) {
        document.addEventListener('DOMContentLoaded', mountAll);
    } else {
        mountAll();
    }
})();
