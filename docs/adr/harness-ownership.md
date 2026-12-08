---
title: "ADR — Harness e confine di ownership Trattoria"
type: decision
status: accepted
created: 2026-11-27
owner: Trattoria
qmd: "Trattoria harness owner ADR contracts documentazione"
issues:
  - "https://github.com/festionali/base_restaurant_fila5/issues/95"
---

# Ownership del harness in Trattoria

## Contesto

Trattoria documenta flussi Folio/CMS nel file `docs/customer-flows-contract.md`; la prima verifica E2E isolata ha rilevato 404/login non selezionabile (#93). Quell'esito non dimostra ancora un difetto di prodotto.

## Driver della decisione

- Distinguere il tema consumer dalle Action Restaurant e dalle route Folio/CMS.
- Tracciare i dati realmente esposti senza duplicare logica di dominio.
- Non promuovere screenshot diagnostici come manuale verificato.

## Alternative scartate

- **Catalogo centrale di business rules:** duplica contratti e perde il legame con il repository indipendente.
- **Nessuna decisione esplicita:** lascia gli agenti senza owner e senza una prova rintracciabile.
- **Copiatura indiscriminata dell'harness del workshop:** confligge con [Xot 0018](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md).

## Decisione

Trattoria possiede il contratto di presentazione e i suoi mapping Folio/CMS, documentati in `docs/contracts/README.md`; crea un behavioral contract solo se possiede realmente una Action. API QR e autorizzazione rimangono in Restaurant/root contract.

## Conseguenze

- La root registra solo il confine di integrazione, gli ADR e contratti di dominio vivono nell'owner.
- La Story BMAD del pacchetto è il Task Contract: nei task rischiosi dichiarare `scope`, `must_not_change`, `evidence`, `approval_required`.
- I controlli documentali non sostituiscono Pest, PHPStan o una verifica nel browser.

## Conferma

`docs/customer-flows-contract.md` è una specifica da confrontare con `route:list` e browser; E2E segnato **FAIL/da diagnosticare #93**, non PASS.

Vedi [indice ADR](README.md), [contratti owner](../contracts/README.md), [ADR root](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) e [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95).
