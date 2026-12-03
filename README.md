# Ca' di Franco

Sito dimostrativo per un B&B, con camere e servizi letti dal database e un assistente conversazionale chiamato Franco.

È il mio primo progetto realizzato con un approccio di vibe coding, utilizzando Claude durante lo sviluppo. Il focus è sulla programmazione dell'agente e del suo tool; l'agente è configurato per usare Gemini.

## Funzionalità

- Consultazione delle camere attive e dei servizi, con filtri per capienza e caratteristiche.
- Chat Livewire collegata a un agente Laravel AI SDK. Il tool dell'agente interroga camere e servizi e può filtrare le camere per numero di ospiti.
- Messaggi testuali precedenti della sessione utilizzati come contesto per le risposte; le risposte possono includere link alle camere o di contatto.
- Tema chiaro/scuro e navigazione per dispositivi mobili.

La configurazione predefinita usa SQLite. Le pagine sono realizzate con Blade, CSS e JavaScript; Vite gestisce gli asset e GSAP le animazioni.

## Avvio locale

1. Installa le dipendenze con `composer install` e `npm install`.
2. Se necessario, copia `.env.example` in `.env`, genera la chiave con `php artisan key:generate` e configura l'URL dell'applicazione e la connessione al database.
3. Per usare la chat, configura `GEMINI_API_KEY` nel file `.env`. Non pubblicare la chiave.
4. Esegui `php artisan migrate` per applicare le eventuali migrazioni mancanti.
5. Se desideri caricare i dati dimostrativi in un database non ancora popolato, esegui `php artisan db:seed`.
6. Verifica che `public/storage` punti a `storage/app/public`; se manca, esegui `php artisan storage:link`.
7. Avvia Laravel e Vite con `composer run dev`, oppure compila gli asset con `npm run build`.

Non usare `migrate:fresh` o `migrate:refresh` su un database con dati da conservare. Il seeder contiene dati e prenotazioni di esempio e non è predisposto per essere rieseguito su tabelle già popolate.

Le foto delle tre camere presenti sono associate agli slug in `HomePageController`; una camera con uno slug diverso mostra un segnaposto. Il filtro balcone/giardino ricerca questi termini nel campo `caratteristiche`.

## Limitazioni

- La chat richiede un provider Gemini configurato. La cronologia testuale è legata alla sessione e non è una memoria permanente.
- Il pulsante nella sezione dedicata a Franco della homepage non è collegato alla chat; per aprirla si usa il pulsante flottante. I link telefonici `tel:` non vengono visualizzati nella chat.
- Il modulo contatti è presente, ma il controller invia l'email all'indirizzo inserito dall'utente, non a quello della struttura. Il flusso va verificato prima dell'uso.
- La tabella delle prenotazioni non è collegata a un sistema di disponibilità per date o di prenotazione online.
- I recapiti e i contenuti del sito sono dimostrativi e vanno verificati prima di un eventuale uso reale.

Per eseguire i test: `php artisan test --compact`.
