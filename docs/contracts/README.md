---
title: "Indice contratti — Trattoria"
type: index
owner: Trattoria
status: active
updated: 2026-11-27
qmd: "Trattoria harness contracts owner contract adr"
---

# Contratti — Trattoria

Indice della superficie posseduta dal pacchetto: nessun behavioral contract attestato da questo README; inventario delle Action e loro test da verificare.

<!-- harness:owner-map:v1 -->
## Harness — behavioral contracts e prove

Owner: **Themes/Trattoria** (repository Git potenzialmente indipendente). [Decisione root](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [Xot ADR harness 0018](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot governance 0012](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [#95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [Indice gemello](../adr/README.md).

Per Action che persistono, chiamano servizi o producono side effect: `docs/contracts/<action>.md` con sei sezioni Input/Output/Invarianti/Effetti collaterali/Errori/Non fa, docblock `@see` + `@contract`, ID invarianti stabili e `->group('<ID>')` in Pest. Per un tema presentation-only usare solo contratti UI fondati sul codice; non creare Action fittizie.

Esiste [customer-flows-contract](../customer-flows-contract.md) come specifica Folio/CMS. Il tema è consumer di Restaurant/Cms e non possiede le Action di dominio. Primo E2E diagnostico [#93](https://github.com/festionali/base_restaurant_fila5/issues/93): non verificato nel browser.

**Task contract:** Story BMAD dell'owner, con `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi. **Verifica documentale:** `php .harness/bin/verify` dal repository base; **prova funzionale:** test Pest dell'owner e browser E2E, indipendenti. Assenza di gruppo Pest oppure suite non eseguita = **NON DIMOSTRATO**, mai PASS presunto.
