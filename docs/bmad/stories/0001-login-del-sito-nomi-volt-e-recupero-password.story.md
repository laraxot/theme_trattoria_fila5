---
title: "Login del sito: si vede il modulo del tema e il recupero password è raggiungibile"
status: done
date: 2026-12-08
module: Trattoria
related:
  - ../../../../../tests/Unit/VoltFragmentNamesTest.php
  - ../../../../../tests/Feature/SiteLoginRecoveryTest.php
qmd: "theme trattoria login volt fragment collision password dimenticata Route::has folio"
---

# Login del sito: si vede il modulo del tema e il recupero password è raggiungibile

## Context and Problem Statement

La pagina di accesso mostrava il modulo di riserva del modulo User, perché un frammento `@volt` del tema aveva lo stesso nome di uno dei moduli. Il collegamento «Password dimenticata?» non compariva mai, perché era protetto da `Route::has()`, che per le pagine Folio risponde falso. Come far vedere al cliente il proprio login con il recupero password?

## Decision Drivers

- Il tema non deve modificare il modulo User, che è condiviso
- La correzione deve restare vera quando si aggiungono pagine

## Considered Options

- Cambiare l'ordine di registrazione delle viste Volt
- Dare ai frammenti del tema un prefisso proprio (`trattoria.auth.*`) e togliere la guardia

## Decision Outcome

Scelto: **prefisso del tema e collegamento sempre presente**, perché non dipende dall'ordine di caricamento.

### Consequences

- Bene: i nomi del tema non possono più collidere con quelli dei moduli.
- Male: se la pagina di recupero venisse rimossa il collegamento resterebbe, e il test lo segnalerebbe.

### Confirmation

Due test nella cartella `tests/` dell'applicazione: nomi `@volt` unici fra tema e moduli; la pagina di accesso contiene il collegamento al recupero.

## Acceptance Criteria

- [x] `/it/auth/login` mostra il modulo del tema
- [x] «Password dimenticata?» è visibile e porta al recupero
- [x] Un test fallisce se un nome `@volt` del tema coincide con quello di un modulo

## Esito

I due test passano. Il recupero password è stato provato su un'istanza isolata con utenti di fantasia. Le pagine dei moduli coperte dalla rotta generica del tema restano un problema a parte.
