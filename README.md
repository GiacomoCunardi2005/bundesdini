# Bundesdini

Questa repository contiene il sito recuperato dalla copia del server del 3 giugno 2026. La cartella `public/` include l’HTML, il bundle React già compilato, le immagini, il service worker OneSignal, il proxy PHP di test e le regole originali per Apache e Netlify. I sorgenti React e la configurazione originale di build non sono stati recuperati. Il bundle è pronto da servire.

## Avvio in locale

Avvia il sito dalla radice della repository con Docker Compose.

```bash
docker compose up --build
```

Apri <http://localhost:8080>. Se la porta è occupata, usa `PORT=8081 docker compose up --build` e apri <http://localhost:8081>.

Con PHP 8.4 puoi anche avviare direttamente il server.

```bash
php -S 127.0.0.1:8080 -t public router.php
```

Il router serve gli asset e permette di aprire direttamente pagine come `/dini-ut`, `/news` e `/login`. Per un hosting permanente, pubblica `public/` alla radice del dominio e configura il fallback su `index.html` per le route React. Il server PHP integrato è pensato per la prova locale.

## Servizi esterni

- **Firebase Authentication e Firestore.** Il bundle contiene la configurazione web pubblica del progetto originale. La copia locale si collega a quel progetto e usa i dati e i permessi esistenti. Per un ambiente indipendente servono un proprio progetto, le regole e i dati da migrare. Per alcuni flussi di accesso può essere necessario autorizzare il dominio dal pannello Firebase.
- **OneSignal.** L’ID pubblico dell’app è in `public/index.html`. L’iscrizione alle notifiche push richiede un’origine configurata in OneSignal. Il frontend delega l’invio al Cloudflare Worker `notifications.bundesdini.workers.dev`, gestito separatamente. `notification-proxy.php` è un endpoint di test.
- **Risorse web.** Tailwind e l’SDK OneSignal vengono caricati da CDN. Immagini e altri contenuti possono usare servizi esterni. Per usare i servizi collegati serve una connessione a Internet.
- **FantaDini.** Il sito collega il regolamento originale su Drive. L’accesso segue i permessi del documento. [FantaDini Bonus e Malus](https://docs.google.com/document/d/13eq_Ilc27NuSeHdr7-rD2PDC_p2e0_dvhWGjg8PZT2I/edit)

Le chiavi client già esposte dal sito sono incluse nel frontend. L’accesso amministrativo a Firebase, OneSignal e Cloudflare si concede tramite i rispettivi pannelli. Certificati, token di servizio e dati privati restano fuori dalla repository pubblica.
