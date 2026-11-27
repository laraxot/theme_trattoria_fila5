# ADR — tema Trattoria

<!-- harness:owner-map:v1 -->
## Harness — decisioni owner-local e prove

Owner: **Themes/Trattoria** (repository Git potenzialmente indipendente). [Decisione root](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [Xot ADR harness 0018](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot governance 0012](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [#95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [Indice gemello](../contracts/README.md).

Elencare scelte difficili da invertire in ADR MADR con Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma. Non sostituire le ADR esistenti.

Esiste [customer-flows-contract](../customer-flows-contract.md) come specifica Folio/CMS. Il tema è consumer di Restaurant/Cms e non possiede le Action di dominio. Primo E2E diagnostico [#93](https://github.com/festionali/base_restaurant_fila5/issues/93): non verificato nel browser.

**Task contract:** Story BMAD dell'owner, con `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi. **Verifica documentale:** `php .harness/bin/verify` dal repository base; **prova funzionale:** test Pest dell'owner e browser E2E, indipendenti. Assenza di gruppo Pest oppure suite non eseguita = **NON DIMOSTRATO**, mai PASS presunto.
